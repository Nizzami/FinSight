<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\AlertService;
use App\Services\Period;
use App\Services\ReportExporter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $period = Period::fromRequest($request, $request->has('period') ? 'monthly' : 'monthly');
        $q = $this->filtered($request, $period);

        $totals = (clone $q)->reorder()->selectRaw('type, SUM(amount) as total')->groupBy('type')->pluck('total', 'type');

        return view('transactions.index', [
            'transactions' => $q->with(['category', 'account', 'toAccount'])->paginate(20)->withQueryString(),
            'period' => $period,
            'totals' => $totals,
            'accounts' => $user->accounts()->orderBy('name')->get(),
            'categories' => $user->categories()->orderBy('type')->orderBy('name')->get(),
        ]);
    }

    private function filtered(Request $request, Period $period)
    {
        return $request->user()->transactions()
            ->between($period->start, $period->end)
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('account_id'), fn ($q) => $q->where(fn ($w) => $w->where('account_id', $request->account_id)->orWhere('to_account_id', $request->account_id)))
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('payment_method'), fn ($q) => $q->where('payment_method', $request->payment_method))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('description', 'like', "%{$request->q}%")->orWhere('reference', 'like', "%{$request->q}%")->orWhere('notes', 'like', "%{$request->q}%")))
            ->when($request->boolean('has_attachment'), fn ($q) => $q->whereNotNull('attachment_path'))
            ->latest('date')->latest('id');
    }

    public function create(Request $request)
    {
        return view('transactions.form', $this->formData($request, new Transaction([
            'date' => today(), 'type' => $request->input('type', 'expense'), 'payment_method' => 'transfer',
            'amount' => $request->input('amount'), 'description' => $request->input('description'),
            'category_id' => $request->input('category_id'), 'account_id' => $request->input('account_id'),
        ])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $data = $this->handleAttachment($request, $data);
        $t = Transaction::create($data);

        if ($t->type === 'expense') {
            (new AlertService($request->user()))->checkBudgets();
            (new AlertService($request->user()))->checkBalances();
        }

        return redirect($request->input('redirect_to', route('transactions.index')))->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(Transaction $transaction)
    {
        owned($transaction)->load(['category', 'account', 'toAccount', 'recurring']);

        return view('transactions.show', ['t' => $transaction]);
    }

    public function edit(Request $request, Transaction $transaction)
    {
        return view('transactions.form', $this->formData($request, owned($transaction)));
    }

    public function update(Request $request, Transaction $transaction)
    {
        owned($transaction);
        $data = $this->handleAttachment($request, $this->validated($request), $transaction);
        $transaction->update($data);
        (new AlertService($request->user()))->checkBudgets();

        return redirect()->route('transactions.index')->with('success', 'Transaksi diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        owned($transaction)->delete();

        return back()->with('success', 'Transaksi dihapus.');
    }

    public function export(Request $request, ReportExporter $exporter)
    {
        $period = Period::fromRequest($request);
        $rows = $this->filtered($request, $period)->with(['category', 'account', 'toAccount'])->get()->map(fn (Transaction $t) => [
            $t->date->format('d/m/Y'), Transaction::TYPES[$t->type], $t->description, $t->category->name ?? '-',
            $t->account->name.($t->toAccount ? ' → '.$t->toAccount->name : ''), $t->payment_method_label, $t->reference ?? '',
            $t->type === 'expense' ? -$t->amount : $t->amount,
        ])->all();

        return $exporter->excel(['Transaksi' => [
            'headers' => ['Tanggal', 'Jenis', 'Deskripsi', 'Kategori', 'Rekening', 'Metode', 'Referensi', 'Jumlah'],
            'rows' => $rows, 'money' => ['H'],
        ]], 'transaksi-'.$period->start->format('Ymd').'-'.$period->end->format('Ymd').'.xlsx', 'Daftar Transaksi '.$period->label());
    }

    private function formData(Request $request, Transaction $t): array
    {
        $u = $request->user();

        return [
            't' => $t,
            'accounts' => $u->accounts()->where('is_active', true)->orderBy('name')->get(),
            'categories' => $u->categories()->orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $uid = $request->user()->id;
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(Transaction::TYPES))],
            'amount' => 'required|numeric|min:0.01|max:999999999999',
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'account_id' => ['required', Rule::exists('accounts', 'id')->where('user_id', $uid)],
            'to_account_id' => ['nullable', 'required_if:type,transfer', 'different:account_id', Rule::exists('accounts', 'id')->where('user_id', $uid)],
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('user_id', $uid)],
            'payment_method' => ['required', Rule::in(array_keys(Transaction::PAYMENT_METHODS))],
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:2000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ], [], ['to_account_id' => 'rekening tujuan', 'account_id' => 'rekening']);

        if ($data['type'] === 'transfer') {
            $data['category_id'] = null;
        } else {
            $data['to_account_id'] = null;
        }
        unset($data['attachment']);

        return $data;
    }

    private function handleAttachment(Request $request, array $data, ?Transaction $existing = null): array
    {
        if ($request->hasFile('attachment')) {
            if ($existing?->attachment_path) {
                \Storage::disk('local')->delete($existing->attachment_path);
            }
            $f = $request->file('attachment');
            $data['attachment_path'] = $f->store('attachments/'.$request->user()->id, 'local');
            $data['attachment_name'] = $f->getClientOriginalName();
        } elseif ($request->filled('scanned_attachment') && str_starts_with($request->scanned_attachment, 'tmp/'.$request->user()->id.'/')) {
            $new = 'attachments/'.$request->user()->id.'/'.basename($request->scanned_attachment);
            if (\Storage::disk('local')->exists($request->scanned_attachment)) {
                \Storage::disk('local')->move($request->scanned_attachment, $new);
                $data['attachment_path'] = $new;
                $data['attachment_name'] = 'struk-'.basename($new);
            }
        } elseif ($request->boolean('remove_attachment') && $existing?->attachment_path) {
            \Storage::disk('local')->delete($existing->attachment_path);
            $data['attachment_path'] = $data['attachment_name'] = null;
        }

        return $data;
    }
}
