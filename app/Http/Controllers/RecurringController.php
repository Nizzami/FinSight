<?php

namespace App\Http\Controllers;

use App\Models\RecurringTransaction;
use App\Models\Transaction;
use App\Services\RecurringProcessor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RecurringController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $items = $user->recurringTransactions()->with(['account', 'category'])->orderByDesc('is_active')->orderBy('next_run_date')->get();

        // jadwal 30 hari ke depan
        $upcoming = collect();
        foreach ($items->where('is_active', true) as $r) {
            $d = $r->next_run_date->copy();
            $g = 0;
            while ($d->lte(now()->addDays(30)) && $g++ < 40) {
                if ($r->end_date && $d->gt($r->end_date)) {
                    break;
                }
                $upcoming->push(['date' => $d->copy(), 'r' => $r]);
                $d = $r->advance($d);
            }
        }

        return view('recurring.index', [
            'items' => $items,
            'upcoming' => $upcoming->sortBy('date')->values(),
            'monthlyExpense' => $items->where('is_active', true)->where('type', 'expense')->sum(fn ($r) => $r->monthlyEquivalent()),
            'monthlyIncome' => $items->where('is_active', true)->where('type', 'income')->sum(fn ($r) => $r->monthlyEquivalent()),
            'accounts' => $user->accounts()->where('is_active', true)->get(),
            'categories' => $user->categories()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $d = $this->validated($request);
        $d['next_run_date'] = $d['start_date'];
        $r = $request->user()->recurringTransactions()->create($d);
        $n = (new RecurringProcessor)->run($request->user()->id);

        return back()->with('success', 'Transaksi berulang dibuat'.($n ? " dan {$n} transaksi yang sudah jatuh tempo dicatat otomatis." : '.'));
    }

    public function update(Request $request, RecurringTransaction $recurring)
    {
        owned($recurring);
        $d = $this->validated($request);
        if (Carbon::parse($d['start_date'])->ne($recurring->start_date)) {
            $d['next_run_date'] = max(Carbon::parse($d['start_date']), $recurring->next_run_date);
        }
        $d['is_active'] = $request->boolean('is_active', true);
        $recurring->update($d);

        return back()->with('success', 'Jadwal diperbarui.');
    }

    public function toggle(RecurringTransaction $recurring)
    {
        owned($recurring)->update(['is_active' => ! $recurring->is_active]);

        return back()->with('success', $recurring->is_active ? 'Jadwal diaktifkan.' : 'Jadwal dijeda.');
    }

    public function destroy(RecurringTransaction $recurring)
    {
        owned($recurring)->delete();

        return back()->with('success', 'Jadwal dihapus (transaksi yang sudah tercatat tetap ada).');
    }

    public function run(Request $request)
    {
        $n = (new RecurringProcessor)->run($request->user()->id);

        return back()->with('success', $n ? "{$n} transaksi rutin dicatat." : 'Tidak ada jadwal yang jatuh tempo.');
    }

    private function validated(Request $request): array
    {
        $uid = $request->user()->id;

        return $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
            'account_id' => ['required', Rule::exists('accounts', 'id')->where('user_id', $uid)],
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('user_id', $uid)],
            'payment_method' => ['required', Rule::in(array_keys(Transaction::PAYMENT_METHODS))],
            'frequency' => ['required', Rule::in(array_keys(RecurringTransaction::FREQUENCIES))],
            'interval' => 'required|integer|min:1|max:24',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);
    }
}
