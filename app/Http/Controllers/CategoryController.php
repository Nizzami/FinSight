<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\FinanceService;
use App\Services\Period;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $fs = new FinanceService($user);
        $period = Period::fromRequest($request);
        $prev = $period->previous();
        $type = $request->input('type', 'expense') === 'income' ? 'income' : 'expense';

        $current = $fs->categoryBreakdown($period->start, $period->end, $type);
        $before = $fs->categoryBreakdown($prev->start, $prev->end, $type)->keyBy('category_id');
        $current = $current->map(fn ($c) => $c + ['previous' => $before[$c['category_id']]['total'] ?? 0, 'change' => FinanceService::change($c['total'], $before[$c['category_id']]['total'] ?? 0)]);

        // tren 6 bulan untuk top 5 kategori
        $top = $current->take(5);
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonthsNoOverflow($i));
        $trend = [
            'labels' => $months->map(fn ($m) => $m->translatedFormat('M y'))->all(),
            'datasets' => $top->map(fn ($c) => [
                'label' => $c['name'], 'color' => $c['color'],
                'data' => $months->map(fn ($m) => (float) $user->transactions()->where('type', $type)->where('category_id', $c['category_id'])->between($m->copy()->startOfMonth(), $m->copy()->endOfMonth())->sum('amount'))->all(),
            ])->values()->all(),
        ];

        $largest = $user->transactions()->with('category')->where('type', $type)->between($period->start, $period->end)->orderByDesc('amount')->limit(8)->get();

        return view('categories.index', [
            'period' => $period, 'type' => $type, 'rows' => $current, 'trend' => $trend, 'largest' => $largest,
            'total' => $current->sum('total'),
            'allCategories' => $user->categories()->withCount('transactions')->orderBy('type')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->user()->categories()->create($this->validated($request));

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        owned($category)->update($this->validated($request));

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        owned($category)->delete();

        return back()->with('success', 'Kategori dihapus. Transaksi terkait menjadi "Tanpa Kategori".');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:60',
            'type' => ['required', Rule::in(['income', 'expense'])],
            'color' => 'required|string|max:20',
            'icon' => 'nullable|string|max:10',
        ]) + ['icon' => '•'];
    }
}
