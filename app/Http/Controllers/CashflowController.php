<?php

namespace App\Http\Controllers;

use App\Services\FinanceService;
use App\Services\Period;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CashflowController extends Controller
{
    public function __invoke(Request $request)
    {
        $fs = new FinanceService($request->user());
        $period = Period::fromRequest($request, 'monthly');
        $view = $request->input('view', 'auto'); // day, week, month, year, auto
        $gran = in_array($view, ['day', 'week', 'month', 'year']) ? $view : ($period->type === 'yearly' ? 'month' : $period->granularity());

        // rentang minimal agar granularitas besar tetap bermakna
        $start = $period->start->copy();
        if ($gran === 'year' && $start->diffInYears($period->end) < 2) {
            $start = $period->end->copy()->subYears(4)->startOfYear();
        }

        $seriesEnd = $period->end->isFuture() && $start->isPast() && $gran === 'day' ? now()->endOfDay() : $period->end;
        $series = $fs->cashflowSeries($start, $seriesEnd, $gran);
        $summary = $fs->summary($start, $period->end);

        // pola harian dalam seminggu (pengeluaran)
        $weekday = array_fill(0, 7, 0.0);
        foreach ($request->user()->transactions()->where('type', 'expense')->between($start, $period->end)->get(['amount', 'date']) as $t) {
            $weekday[$t->date->dayOfWeekIso - 1] += $t->amount;
        }

        $nets = collect($series['net']);

        return view('cashflow.index', [
            'period' => $period, 'gran' => $gran, 'series' => $series, 'summary' => $summary, 'start' => $start,
            'weekday' => $weekday,
            'best' => $nets->count() ? ['label' => $series['labels'][$nets->search($nets->max())], 'value' => $nets->max()] : null,
            'worst' => $nets->count() ? ['label' => $series['labels'][$nets->search($nets->min())], 'value' => $nets->min()] : null,
            'avgIn' => $nets->count() ? array_sum($series['income']) / $nets->count() : 0,
            'avgOut' => $nets->count() ? array_sum($series['expense']) / $nets->count() : 0,
            'opening' => $fs->totalBalance($start->copy()->subDay()->toDateString()),
            'closing' => $fs->totalBalance($period->end->toDateString()),
            'byAccount' => $request->user()->accounts()->get()->map(fn ($a) => [
                'name' => $a->name, 'color' => $a->color,
                'in' => (float) $a->transactions()->where('type', 'income')->between($start, $period->end)->sum('amount') + (float) $a->incomingTransfers()->between($start, $period->end)->sum('amount'),
                'out' => (float) $a->transactions()->whereIn('type', ['expense', 'transfer'])->between($start, $period->end)->sum('amount'),
            ]),
        ]);
    }
}
