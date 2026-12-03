<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GoalController extends Controller
{
    public function index(Request $request)
    {
        $goals = $request->user()->goals()->with('account')->orderBy('deadline')->get();

        return view('goals.index', [
            'goals' => $goals,
            'accounts' => $request->user()->accounts()->where('is_active', true)->get(),
            'totalTarget' => $goals->where('type', '!=', 'profit')->sum('target_amount'),
            'totalProgress' => $goals->where('type', '!=', 'profit')->sum(fn ($g) => $g->progressAmount()),
        ]);
    }

    public function store(Request $request)
    {
        $request->user()->goals()->create($this->validated($request));

        return back()->with('success', 'Target keuangan dibuat.');
    }

    public function update(Request $request, Goal $goal)
    {
        owned($goal)->update($this->validated($request));

        return back()->with('success', 'Target diperbarui.');
    }

    public function contribute(Request $request, Goal $goal)
    {
        owned($goal);
        $data = $request->validate(['amount' => 'required|numeric|not_in:0']);
        $goal->update(['current_amount' => max(0, $goal->current_amount + $data['amount'])]);

        return back()->with('success', 'Progres target diperbarui.');
    }

    public function destroy(Goal $goal)
    {
        owned($goal)->delete();

        return back()->with('success', 'Target dihapus.');
    }

    private function validated(Request $request): array
    {
        $d = $request->validate([
            'name' => 'required|string|max:100',
            'type' => ['required', Rule::in(array_keys(Goal::TYPES))],
            'target_amount' => 'required|numeric|min:1',
            'current_amount' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date',
            'account_id' => ['nullable', Rule::exists('accounts', 'id')->where('user_id', $request->user()->id)],
            'color' => 'required|string|max:20',
            'notes' => 'nullable|string|max:500',
        ]);
        $d['current_amount'] ??= 0;
        if ($d['type'] === 'profit') {
            $d['account_id'] = null;
        }

        return $d;
    }
}
