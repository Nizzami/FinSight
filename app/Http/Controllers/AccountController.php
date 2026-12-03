<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $fs = new FinanceService($request->user());
        $accounts = $fs->accountBalances();

        $byType = $accounts->groupBy('type')->map(fn ($g, $t) => ['label' => Account::TYPES[$t] ?? $t, 'icon' => Account::ICONS[$t] ?? '', 'total' => $g->sum('current_balance'), 'count' => $g->count()]);

        // tren saldo 30 hari per rekening
        $days = collect(range(29, 0))->map(fn ($i) => now()->subDays($i));
        $spark = $accounts->mapWithKeys(fn ($a) => [$a->id => $days->filter(fn ($d, $i) => $i % 3 === 0 || $i === 29)->map(fn ($d) => $a->balance($d->toDateString()))->values()]);

        return view('accounts.index', ['accounts' => $accounts, 'byType' => $byType, 'total' => $accounts->sum('current_balance'), 'spark' => $spark]);
    }

    public function store(Request $request)
    {
        $request->user()->accounts()->create($this->validated($request));

        return back()->with('success', 'Rekening ditambahkan.');
    }

    public function update(Request $request, Account $account)
    {
        owned($account)->update($this->validated($request));

        return back()->with('success', 'Rekening diperbarui.');
    }

    public function destroy(Account $account)
    {
        owned($account);
        if ($account->transactions()->exists() || $account->incomingTransfers()->exists()) {
            $account->update(['is_active' => false]);

            return back()->with('success', 'Rekening memiliki transaksi, sehingga dinonaktifkan (bukan dihapus).');
        }
        $account->delete();

        return back()->with('success', 'Rekening dihapus.');
    }

    private function validated(Request $request): array
    {
        $d = $request->validate([
            'name' => 'required|string|max:80',
            'type' => ['required', Rule::in(array_keys(Account::TYPES))],
            'institution' => 'nullable|string|max:80',
            'account_number' => 'nullable|string|max:40',
            'opening_balance' => 'nullable|numeric',
            'low_balance_threshold' => 'nullable|numeric|min:0',
            'color' => 'required|string|max:20',
        ]);
        $d['opening_balance'] ??= 0;
        $d['is_active'] = $request->boolean('is_active', true);

        return $d;
    }
}
