<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\Transaction;
use App\Services\FinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DebtController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $tab = $request->input('tab', 'receivable') === 'payable' ? 'payable' : 'receivable';
        $status = $request->input('status');

        $debts = $user->debts()->with('payments.account')->where('type', $tab)->orderBy('due_date')->get()
            ->when($status, fn ($c) => $c->filter(fn ($d) => $d->status === $status))
            ->sortBy(fn ($d) => ['overdue' => 0, 'unpaid' => 1, 'partial' => 1, 'paid' => 2][$d->status].$d->due_date->format('Ymd'))->values();

        $all = $user->debts()->get();
        $aging = fn ($type) => collect(['Belum jatuh tempo' => [null, -1], '1–30 hari' => [0, 30], '31–60 hari' => [31, 60], '61–90 hari' => [61, 90], '> 90 hari' => [91, 99999]])
            ->map(fn ($r) => (float) $all->where('type', $type)->filter(fn ($d) => $d->remaining > 0)->filter(function ($d) use ($r) {
                $late = -$d->days_to_due;
                return $r[0] === null ? $late <= 0 : ($late >= max(1, $r[0]) && $late <= $r[1]);
            })->sum('remaining'));

        return view('debts.index', [
            'tab' => $tab, 'status' => $status, 'debts' => $debts,
            'summary' => (new FinanceService($user))->debtSummary(),
            'aging' => $aging($tab),
            'accounts' => $user->accounts()->where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->attach($request, $data);
        $request->user()->debts()->create($data);

        return redirect()->route('debts.index', ['tab' => $data['type']])->with('success', ($data['type'] === 'receivable' ? 'Piutang' : 'Utang').' dicatat.');
    }

    public function update(Request $request, Debt $debt)
    {
        owned($debt);
        $data = $this->attach($request, $this->validated($request), $debt);
        $debt->update($data);

        return back()->with('success', 'Data diperbarui.');
    }

    public function destroy(Debt $debt)
    {
        owned($debt)->delete();

        return back()->with('success', 'Data dihapus.');
    }

    /** Catat pembayaran, sekaligus buat transaksi kas otomatis. */
    public function pay(Request $request, Debt $debt)
    {
        owned($debt);
        $data = $request->validate([
            'amount' => 'required|numeric|min:1|max:'.$debt->remaining,
            'date' => 'required|date',
            'account_id' => ['required', Rule::exists('accounts', 'id')->where('user_id', $request->user()->id)],
            'notes' => 'nullable|string|max:200',
        ]);

        DB::transaction(function () use ($debt, $data, $request) {
            $isRecv = $debt->type === 'receivable';
            $cat = $request->user()->categories()->where('type', $isRecv ? 'income' : 'expense')
                ->whereIn('name', $isRecv ? ['Pendapatan Jasa', 'Penjualan'] : ['Pembayaran Utang', 'Operasional'])->first();
            $tx = Transaction::create([
                'user_id' => $request->user()->id, 'account_id' => $data['account_id'], 'category_id' => $cat?->id,
                'type' => $isRecv ? 'income' : 'expense', 'amount' => $data['amount'], 'date' => $data['date'],
                'description' => ($isRecv ? 'Pelunasan piutang ' : 'Pembayaran utang ').$debt->contact_name.($debt->invoice_number ? " ({$debt->invoice_number})" : ''),
                'payment_method' => 'transfer', 'reference' => $debt->invoice_number, 'notes' => $data['notes'] ?? null,
            ]);
            $debt->payments()->create($data + ['transaction_id' => $tx->id]);
            $debt->increment('paid_amount', $data['amount']);
        });

        return back()->with('success', 'Pembayaran dicatat dan transaksi kas dibuat otomatis.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(['receivable', 'payable'])],
            'contact_name' => 'required|string|max:100',
            'invoice_number' => 'nullable|string|max:60',
            'description' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:1',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);
    }

    private function attach(Request $request, array $data, ?Debt $existing = null): array
    {
        unset($data['attachment']);
        if ($request->hasFile('attachment')) {
            if ($existing?->attachment_path) {
                Storage::disk('local')->delete($existing->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('attachments/'.$request->user()->id, 'local');
            $data['attachment_name'] = $request->file('attachment')->getClientOriginalName();
        }

        return $data;
    }
}
