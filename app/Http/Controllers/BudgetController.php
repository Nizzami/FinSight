<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Services\AlertService;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $ref = $request->filled('month') ? \Carbon\Carbon::parse($request->month.'-01') : now();
        $rows = (new FinanceService($user))->budgetStatus($ref);

        // kategori pengeluaran tanpa anggaran tapi ada pengeluaran bulan ini
        $budgeted = $rows->pluck('budget.category_id');
        $unbudgeted = (new FinanceService($user))->categoryBreakdown($ref->copy()->startOfMonth(), $ref->copy()->endOfMonth())
            ->filter(fn ($c) => $c['category_id'] && ! $budgeted->contains($c['category_id']));

        // rata-rata 3 bulan sebagai saran anggaran
        $suggest = $user->categories()->where('type', 'expense')->get()->mapWithKeys(fn ($c) => [$c->id => round((float) $user->transactions()->where('category_id', $c->id)->where('type', 'expense')->between(now()->subMonths(3)->startOfMonth(), now()->subMonth()->endOfMonth())->sum('amount') / 3, -3)]);

        return view('budgets.index', [
            'rows' => $rows, 'ref' => $ref, 'unbudgeted' => $unbudgeted, 'suggest' => $suggest,
            'categories' => $user->categories()->where('type', 'expense')->orderBy('name')->get(),
            'totalBudget' => $rows->where('budget.period', 'monthly')->sum('budget.amount'),
            'totalSpent' => $rows->where('budget.period', 'monthly')->sum('spent'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Budget::updateOrCreate(
            ['user_id' => $request->user()->id, 'category_id' => $data['category_id'], 'period' => $data['period']],
            $data,
        );
        (new AlertService($request->user()))->checkBudgets();

        return back()->with('success', 'Anggaran disimpan.');
    }

    public function update(Request $request, Budget $budget)
    {
        owned($budget)->update($this->validated($request));
        (new AlertService($request->user()))->checkBudgets();

        return back()->with('success', 'Anggaran diperbarui.');
    }

    public function destroy(Budget $budget)
    {
        owned($budget)->delete();

        return back()->with('success', 'Anggaran dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where('user_id', $request->user()->id)->where('type', 'expense')],
            'amount' => 'required|numeric|min:1',
            'period' => ['required', Rule::in(['monthly', 'yearly'])],
            'alert_threshold' => 'required|integer|min:10|max:100',
        ]);
    }
}
