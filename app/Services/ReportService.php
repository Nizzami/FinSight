<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;

class ReportService
{
    private FinanceService $fs;

    public function __construct(public User $user)
    {
        $this->fs = new FinanceService($user);
    }

    public function profitLoss(Carbon $start, Carbon $end): array
    {
        $income = $this->fs->categoryBreakdown($start, $end, 'income');
        $expense = $this->fs->categoryBreakdown($start, $end, 'expense');
        $ti = (float) $income->sum('total');
        $te = (float) $expense->sum('total');

        return [
            'income' => $income, 'expense' => $expense,
            'total_income' => $ti, 'total_expense' => $te,
            'net' => $ti - $te, 'margin' => $ti > 0 ? round(($ti - $te) / $ti * 100, 1) : 0,
        ];
    }

    /** Neraca sederhana per tanggal. */
    public function balanceSheet(Carbon $asOf): array
    {
        $date = $asOf->toDateString();
        $assets = [];
        $liabilities = [];
        foreach ($this->user->accounts()->orderBy('type')->get() as $a) {
            $bal = $a->balance($date);
            if ($a->type === 'credit' || $bal < 0) {
                $liabilities[] = ['name' => $a->name.' ('.$a->type_label.')', 'amount' => abs($bal)];
            } else {
                $assets[] = ['name' => $a->name.' ('.$a->type_label.')', 'amount' => $bal, 'group' => $a->type === 'investment' ? 'Investasi' : 'Kas & Setara Kas'];
            }
        }

        $debts = $this->user->debts()->with('payments')->whereDate('issue_date', '<=', $date)->get();
        $open = fn ($type) => $debts->where('type', $type)->sum(fn ($d) => max(0, $d->amount - $d->payments->filter(fn ($p) => $p->date->lte($asOf))->sum('amount')));
        $recv = (float) $open('receivable');
        $pay = (float) $open('payable');
        if ($recv > 0) {
            $assets[] = ['name' => 'Piutang Usaha', 'amount' => $recv, 'group' => 'Piutang'];
        }
        if ($pay > 0) {
            $liabilities[] = ['name' => 'Utang Usaha', 'amount' => $pay];
        }

        $ta = array_sum(array_column($assets, 'amount'));
        $tl = array_sum(array_column($liabilities, 'amount'));

        return [
            'as_of' => $asOf, 'assets' => collect($assets)->groupBy('group'), 'liabilities' => $liabilities,
            'total_assets' => $ta, 'total_liabilities' => $tl, 'equity' => $ta - $tl,
        ];
    }

    public function cashFlow(Carbon $start, Carbon $end): array
    {
        $opening = $this->fs->totalBalance($start->copy()->subDay()->toDateString());
        $pl = $this->profitLoss($start, $end);

        // pisahkan aktivitas berdasarkan nama kategori
        $classify = function ($name) {
            $n = strtolower($name);
            if (str_contains($n, 'investasi') || str_contains($n, 'aset') || str_contains($n, 'peralatan')) {
                return 'investing';
            }
            if (str_contains($n, 'pinjaman') || str_contains($n, 'modal') || str_contains($n, 'dividen') || str_contains($n, 'cicilan')) {
                return 'financing';
            }

            return 'operating';
        };

        $sections = ['operating' => [], 'investing' => [], 'financing' => []];
        foreach ($pl['income'] as $r) {
            $sections[$classify($r['name'])][] = ['name' => 'Penerimaan '.$r['name'], 'amount' => $r['total']];
        }
        foreach ($pl['expense'] as $r) {
            $sections[$classify($r['name'])][] = ['name' => 'Pembayaran '.$r['name'], 'amount' => -$r['total']];
        }
        $totals = array_map(fn ($rows) => array_sum(array_column($rows, 'amount')), $sections);
        $net = array_sum($totals);

        return [
            'opening' => $opening, 'sections' => $sections, 'totals' => $totals,
            'net' => $net, 'closing' => $opening + $net,
        ];
    }
}
