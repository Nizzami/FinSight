<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Debt;
use App\Models\FinancialAlert;
use App\Models\User;

/**
 * Financial alert: anggaran terlampaui, jatuh tempo, saldo rendah, anomali.
 * Setiap alert punya "key" unik agar tidak dibuat dobel.
 */
class AlertService
{
    public function __construct(public User $user) {}

    public function refresh(): int
    {
        $before = $this->user->financialAlerts()->count();
        $this->checkBudgets();
        $this->checkDebts();
        $this->checkBalances();
        $this->checkAnomalies();

        return $this->user->financialAlerts()->count() - $before;
    }

    public function checkBudgets(): void
    {
        $fs = new FinanceService($this->user);
        foreach ($fs->budgetStatus() as $row) {
            $b = $row['budget'];
            $periodKey = $b->period === 'yearly' ? now()->format('Y') : now()->format('Y-m');
            $name = $b->category->name;
            if ($row['state'] === 'over') {
                $this->push("budget-over-{$b->id}-{$periodKey}", 'budget', 'danger',
                    "Anggaran {$name} terlampaui",
                    sprintf('Pengeluaran %s sudah Rp %s dari anggaran Rp %s (%s%%).', $name, $this->rp($row['spent']), $this->rp($b->amount), $row['percent']),
                    route('budgets.index'));
            } elseif ($row['state'] === 'warning') {
                $this->push("budget-warn-{$b->id}-{$periodKey}", 'budget', 'warning',
                    "Anggaran {$name} hampir habis",
                    sprintf('Sudah terpakai %s%% (Rp %s dari Rp %s). Sisa Rp %s.', $row['percent'], $this->rp($row['spent']), $this->rp($b->amount), $this->rp($row['remaining'])),
                    route('budgets.index'));
            }
        }
    }

    public function checkDebts(): void
    {
        foreach ($this->user->debts()->get() as $d) {
            /** @var Debt $d */
            if ($d->remaining <= 0) {
                continue;
            }
            $kind = $d->type === 'receivable' ? 'Piutang dari' : 'Utang ke';
            if ($d->status === 'overdue') {
                $this->push("debt-overdue-{$d->id}-".today()->format('Y-W'), 'due', 'danger',
                    "{$kind} {$d->contact_name} lewat jatuh tempo",
                    sprintf('Sisa Rp %s, jatuh tempo %s (%d hari lalu).', $this->rp($d->remaining), $d->due_date->translatedFormat('d M Y'), abs($d->days_to_due)),
                    route('debts.index'));
            } elseif ($d->days_to_due <= 7) {
                $this->push("debt-due-{$d->id}-{$d->due_date->toDateString()}", 'due', 'warning',
                    "{$kind} {$d->contact_name} jatuh tempo ".($d->days_to_due === 0 ? 'hari ini' : "{$d->days_to_due} hari lagi"),
                    sprintf('Sisa Rp %s, jatuh tempo %s.', $this->rp($d->remaining), $d->due_date->translatedFormat('d M Y')),
                    route('debts.index'));
            }
        }
    }

    public function checkBalances(): void
    {
        foreach ($this->user->accounts()->where('is_active', true)->whereNotNull('low_balance_threshold')->get() as $a) {
            /** @var Account $a */
            $bal = $a->balance();
            if ($bal < $a->low_balance_threshold) {
                $this->push("low-balance-{$a->id}-".today()->toDateString(), 'low_balance', 'warning',
                    "Saldo {$a->name} rendah",
                    sprintf('Saldo saat ini Rp %s, di bawah batas minimum Rp %s.', $this->rp($bal), $this->rp($a->low_balance_threshold)),
                    route('accounts.index'));
            }
        }
    }

    public function checkAnomalies(): void
    {
        foreach ((new AnomalyDetector($this->user))->detect(14)->where('severity', '!=', 'info')->take(5) as $a) {
            $key = 'anomaly-'.$a['type'].'-'.($a['transaction_id'] ?? ($a['category_id'] ?? 'x').'-'.now()->format('Y-m'));
            $this->push($key, 'anomaly', $a['severity'], $a['title'], $a['message'], route('assistant.index'));
        }
    }

    public function push(string $key, string $type, string $level, string $title, string $message, ?string $link = null): void
    {
        FinancialAlert::firstOrCreate(
            ['user_id' => $this->user->id, 'key' => $key],
            compact('type', 'level', 'title', 'message', 'link'),
        );
    }

    private function rp(float $v): string
    {
        return number_format($v, 0, ',', '.');
    }
}
