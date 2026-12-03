<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Budget;
use App\Models\Debt;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class FinanceService
{
    public function __construct(public User $user) {}

    public function totalBalance(?string $until = null): float
    {
        return round($this->user->accounts()->get()->sum(fn (Account $a) => $a->balance($until)), 2);
    }

    public function accountBalances(): Collection
    {
        return $this->user->accounts()->orderByDesc('is_active')->orderBy('name')->get()
            ->map(function (Account $a) {
                $a->current_balance = $a->balance();

                return $a;
            });
    }

    public function summary(Carbon $start, Carbon $end): array
    {
        $rows = $this->user->transactions()->between($start, $end)
            ->whereIn('type', ['income', 'expense'])
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as cnt')
            ->groupBy('type')->get()->keyBy('type');

        $income = (float) ($rows['income']->total ?? 0);
        $expense = (float) ($rows['expense']->total ?? 0);

        return [
            'income' => $income,
            'expense' => $expense,
            'profit' => $income - $expense,
            'margin' => $income > 0 ? round(($income - $expense) / $income * 100, 1) : 0,
            'count' => (int) (($rows['income']->cnt ?? 0) + ($rows['expense']->cnt ?? 0)),
        ];
    }

    /** Persentase perubahan aman untuk dibagi nol. */
    public static function change(float $now, float $before): ?float
    {
        if ($before == 0.0) {
            return $now == 0.0 ? 0.0 : null;
        }

        return round(($now - $before) / abs($before) * 100, 1);
    }

    /**
     * Seri arus kas per bucket (day|week|month|year) + saldo kumulatif.
     */
    public function cashflowSeries(Carbon $start, Carbon $end, string $granularity = 'day'): array
    {
        $tx = $this->user->transactions()->between($start, $end)
            ->whereIn('type', ['income', 'expense'])
            ->get(['type', 'amount', 'date']);

        $keyFn = match ($granularity) {
            'week' => fn (Carbon $d) => $d->copy()->startOfWeek()->toDateString(),
            'month' => fn (Carbon $d) => $d->format('Y-m'),
            'year' => fn (Carbon $d) => $d->format('Y'),
            default => fn (Carbon $d) => $d->toDateString(),
        };
        $labelFn = match ($granularity) {
            'week' => fn (Carbon $d) => 'Mg '.$d->copy()->startOfWeek()->translatedFormat('d M'),
            'month' => fn (Carbon $d) => $d->translatedFormat('M Y'),
            'year' => fn (Carbon $d) => $d->format('Y'),
            default => fn (Carbon $d) => $d->translatedFormat('d M'),
        };
        $step = match ($granularity) { 'week' => '1 week', 'month' => '1 month', 'year' => '1 year', default => '1 day' };
        $cursorStart = match ($granularity) {
            'week' => $start->copy()->startOfWeek(),
            'month' => $start->copy()->startOfMonth(),
            'year' => $start->copy()->startOfYear(),
            default => $start->copy()->startOfDay(),
        };

        $buckets = [];
        foreach (CarbonPeriod::create($cursorStart, $step, $end) as $d) {
            $buckets[$keyFn($d)] = ['label' => $labelFn($d), 'income' => 0.0, 'expense' => 0.0];
        }
        foreach ($tx as $t) {
            $k = $keyFn($t->date);
            if (isset($buckets[$k])) {
                $buckets[$k][$t->type] += $t->amount;
            }
        }

        $running = $this->totalBalance($start->copy()->subDay()->toDateString());
        $out = ['labels' => [], 'income' => [], 'expense' => [], 'net' => [], 'balance' => []];
        foreach ($buckets as $b) {
            $net = $b['income'] - $b['expense'];
            $running += $net;
            $out['labels'][] = $b['label'];
            $out['income'][] = round($b['income'], 2);
            $out['expense'][] = round($b['expense'], 2);
            $out['net'][] = round($net, 2);
            $out['balance'][] = round($running, 2);
        }

        return $out;
    }

    public function categoryBreakdown(Carbon $start, Carbon $end, string $type = 'expense'): Collection
    {
        $rows = $this->user->transactions()->between($start, $end)->where('transactions.type', $type)
            ->leftJoin('categories', 'categories.id', '=', 'transactions.category_id')
            ->selectRaw("COALESCE(categories.name, 'Tanpa Kategori') as name, COALESCE(categories.color, '#94a3b8') as color, COALESCE(categories.icon, '•') as icon, transactions.category_id, SUM(transactions.amount) as total, COUNT(*) as cnt")
            ->groupBy('transactions.category_id', 'categories.name', 'categories.color', 'categories.icon')
            ->orderByDesc('total')->get();

        $sum = (float) $rows->sum('total');

        return $rows->map(fn ($r) => [
            'category_id' => $r->category_id,
            'name' => $r->name,
            'color' => $r->color,
            'icon' => $r->icon,
            'total' => (float) $r->total,
            'count' => (int) $r->cnt,
            'percent' => $sum > 0 ? round($r->total / $sum * 100, 1) : 0,
        ]);
    }

    public function budgetStatus(?Carbon $ref = null): Collection
    {
        return $this->user->budgets()->with('category')->get()->map(function (Budget $b) use ($ref) {
            $spent = $b->spent($ref);
            $pct = $b->amount > 0 ? round($spent / $b->amount * 100, 1) : 0;
            [$s, $e] = $b->range($ref);
            $projected = $this->projectExpense($b->category_id, $s, $e, $spent);

            return [
                'budget' => $b,
                'spent' => $spent,
                'remaining' => $b->amount - $spent,
                'percent' => $pct,
                'projected' => $projected,
                'state' => $pct >= 100 ? 'over' : ($pct >= $b->alert_threshold ? 'warning' : 'safe'),
            ];
        })->sortByDesc('percent')->values();
    }

    /**
     * Proyeksi pengeluaran akhir periode: biaya variabel diekstrapolasi (setelah ≥7 hari data),
     * biaya terjadwal (recurring) dihitung dari jadwal yang tersisa, bukan dikalikan.
     */
    public function projectExpense(?int $categoryId, Carbon $s, Carbon $e, ?float $spent = null): float
    {
        $base = $this->user->transactions()->where('transactions.type', 'expense')->between($s, $e)
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId));
        $spent ??= (float) (clone $base)->sum('amount');
        if (now()->gt($e)) {
            return $spent;
        }
        $variable = (float) (clone $base)->whereNull('recurring_transaction_id')->sum('amount');
        $fixed = $spent - $variable;
        $elapsed = max(1, (int) $s->diffInDays(now()) + 1);
        $totalDays = (int) $s->diffInDays($e) + 1;
        $variableProj = $elapsed >= 7 ? $variable / $elapsed * $totalDays : $variable;

        $scheduled = 0.0;
        foreach ($this->user->recurringTransactions()->where('is_active', true)->where('type', 'expense')
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))->get() as $r) {
            $d = $r->next_run_date->copy();
            for ($g = 0; $d->lte($e) && $g < 400; $g++) {
                if ($r->end_date && $d->gt($r->end_date)) {
                    break;
                }
                $scheduled += $r->amount;
                $d = $r->advance($d);
            }
        }

        return round(max($spent, $fixed + $variableProj + $scheduled), 2);
    }

    /**
     * Skor kesehatan keuangan 0-100 berbasis rasio sederhana.
     */
    public function healthScore(): array
    {
        $start = now()->subMonths(3)->startOfMonth();
        $end = now()->subMonth()->endOfMonth();
        $s = $this->summary($start, $end);
        $monthlyExpense = $s['expense'] / 3 ?: 1;
        $balance = $this->totalBalance();

        $runway = $balance / $monthlyExpense; // bulan
        $savingsRate = $s['income'] > 0 ? ($s['income'] - $s['expense']) / $s['income'] : 0;
        $payable = (float) $this->user->debts()->where('type', 'payable')->get()->sum('remaining');
        $receivable = (float) $this->user->debts()->where('type', 'receivable')->get()->sum('remaining');
        $liquidity = $payable > 0 ? ($balance + $receivable) / $payable : 5;
        $budgets = $this->budgetStatus();
        $budgetOk = $budgets->count() ? $budgets->where('state', '!=', 'over')->count() / $budgets->count() : 1;

        $score = 0;
        $score += min(30, max(0, $runway / 6 * 30));          // runway 6 bulan = penuh
        $score += min(30, max(0, $savingsRate / 0.3 * 30));   // margin 30% = penuh
        $score += min(20, max(0, $liquidity / 2 * 20));       // aset lancar 2x utang = penuh
        $score += $budgetOk * 20;
        $score = (int) round($score);

        [$label, $color] = match (true) {
            $score >= 80 => ['Sangat Sehat', 'emerald'],
            $score >= 60 => ['Sehat', 'teal'],
            $score >= 40 => ['Perlu Perhatian', 'amber'],
            default => ['Kritis', 'rose'],
        };

        return [
            'score' => $score, 'label' => $label, 'color' => $color,
            'runway' => round($runway, 1), 'savings_rate' => round($savingsRate * 100, 1),
            'liquidity' => round($liquidity, 2), 'budget_ok' => round($budgetOk * 100),
            'avg_monthly_expense' => $monthlyExpense, 'avg_monthly_income' => $s['income'] / 3,
        ];
    }

    public function debtSummary(): array
    {
        $debts = $this->user->debts()->get();
        $open = $debts->filter(fn (Debt $d) => $d->remaining > 0);

        return [
            'receivable' => (float) $open->where('type', 'receivable')->sum('remaining'),
            'payable' => (float) $open->where('type', 'payable')->sum('remaining'),
            'overdue_receivable' => (float) $open->where('type', 'receivable')->where('status', 'overdue')->sum('remaining'),
            'overdue_payable' => (float) $open->where('type', 'payable')->where('status', 'overdue')->sum('remaining'),
            'upcoming' => $open->filter(fn ($d) => $d->days_to_due <= 14)->sortBy('due_date')->values(),
        ];
    }

    /** Ringkasan bulanan beberapa bulan terakhir (untuk AI dan laporan). */
    public function monthlyHistory(int $months = 6): Collection
    {
        return collect(range($months - 1, 0))->map(function ($i) {
            $m = now()->subMonthsNoOverflow($i);
            $s = $this->summary($m->copy()->startOfMonth(), $m->copy()->endOfMonth());

            return ['month' => $m->translatedFormat('M Y'), 'key' => $m->format('Y-m')] + $s;
        });
    }

    public function recentTransactions(int $limit = 8): Collection
    {
        return $this->user->transactions()->with(['category', 'account', 'toAccount'])
            ->latest('date')->latest('id')->limit($limit)->get();
    }
}
