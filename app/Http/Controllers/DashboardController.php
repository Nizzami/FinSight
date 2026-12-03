<?php

namespace App\Http\Controllers;

use App\Services\FinanceService;
use App\Services\Period;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $fs = new FinanceService($user);
        $period = Period::fromRequest($request);
        $prev = $period->previous();

        $summary = $fs->summary($period->start, $period->end);
        $prevSummary = $fs->summary($prev->start, $prev->end);
        $balance = $fs->totalBalance();
        $balancePrev = $fs->totalBalance($period->start->copy()->subDay()->toDateString());

        return view('dashboard', [
            'period' => $period,
            'summary' => $summary,
            'changes' => [
                'income' => FinanceService::change($summary['income'], $prevSummary['income']),
                'expense' => FinanceService::change($summary['expense'], $prevSummary['expense']),
                'profit' => FinanceService::change($summary['profit'], $prevSummary['profit']),
                'balance' => FinanceService::change($balance, $balancePrev),
            ],
            'balance' => $balance,
            'accounts' => $fs->accountBalances(),
            'series' => $fs->cashflowSeries($period->start, $period->end->isFuture() && $period->start->isPast() ? now()->endOfDay() : $period->end, $period->type === 'yearly' ? 'month' : $period->granularity()),
            'categories' => $fs->categoryBreakdown($period->start, $period->end)->take(6),
            'health' => $fs->healthScore(),
            'budgets' => $fs->budgetStatus()->take(4),
            'debts' => $fs->debtSummary(),
            'recent' => $fs->recentTransactions(7),
            'history' => $fs->monthlyHistory(6),
        ]);
    }
}
