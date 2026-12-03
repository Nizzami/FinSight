<x-app-layout title="Transaksi" subtitle="Semua pemasukan, pengeluaran & transfer · {{ $period->label() }}">
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    @include('partials.period-filter')
    <div class="flex gap-2">
        <a href="{{ route('transactions.export', request()->query()) }}" class="btn-ghost">⬇ Excel</a>
        <a href="{{ route('receipts.scan') }}" class="btn-ghost">🧾 Scan Struk</a>
        <a href="{{ route('transactions.create') }}" class="btn-primary">+ Tambah</a>
    </div>
</div>

<div class="mb-5 grid gap-4 sm:grid-cols-3">
    <div class="card !py-4"><div class="muted text-xs font-semibold uppercase">Pemasukan</div><div class="amount-in mt-1 text-xl font-extrabold">{{ rupiah($totals['income'] ?? 0) }}</div></div>
    <div class="card !py-4"><div class="muted text-xs font-semibold uppercase">Pengeluaran</div><div class="amount-out mt-1 text-xl font-extrabold">{{ rupiah($totals['expense'] ?? 0) }}</div></div>
    <div class="card !py-4"><div class="muted text-xs font-semibold uppercase">Selisih</div><div class="mt-1 text-xl font-extrabold">{{ rupiah(($totals['income'] ?? 0) - ($totals['expense'] ?? 0)) }}</div></div>
</div>

<div class="card !p-0">
    <form method="GET" class="grid gap-3 border-b border-theme p-4 md:grid-cols-6">
        @foreach (['period', 'date', 'start', 'end'] as $k) @if (request($k))<input type="hidden" name="{{ $k }}" value="{{ request($k) }}">@endif @endforeach
        <div class="relative md:col-span-2">
            <input name="q" value="{{ request('q') }}" placeholder="Cari deskripsi, referensi, catatan…" class="input pl-9">
            <svg class="muted absolute left-3 top-3 h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/></svg>
        </div>
        <select name="type" class="input" onchange="this.form.submit()">
            <option value="">Semua jenis</option>
            @foreach (\App\Models\Transaction::TYPES as $k => $v)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option>@endforeach
        </select>
        <select name="category_id" class="input" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->icon }} {{ $c->name }} ({{ $c->type === 'income' ? 'masuk' : 'keluar' }})</option>@endforeach
        </select>
        <select name="account_id" class="input" onchange="this.form.submit()">
            <option value="">Semua rekening</option>
            @foreach ($accounts as $a)<option value="{{ $a->id }}" @selected(request('account_id') == $a->id)>{{ $a->name }}</option>@endforeach
        </select>
        <select name="payment_method" class="input" onchange="this.form.submit()">
            <option value="">Semua metode</option>
            @foreach (\App\Models\Transaction::PAYMENT_METHODS as $k => $v)<option value="{{ $k }}" @selected(request('payment_method') === $k)>{{ $v }}</option>@endforeach
        </select>
        <div class="flex items-center gap-4 md:col-span-6">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="has_attachment" value="1" @checked(request('has_attachment')) onchange="this.form.submit()"> Hanya yang ada bukti 📎</label>
            @if (request()->hasAny(['q', 'type', 'category_id', 'account_id', 'payment_method', 'has_attachment']))
                <a href="{{ route('transactions.index', $period->query()) }}" class="text-xs font-semibold text-rose-500">✕ Reset filter</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="table">
            <thead><tr><th>Transaksi</th><th>Tanggal</th><th>Metode</th><th>Bukti</th><th class="text-right">Jumlah</th><th></th></tr></thead>
            <tbody>
            @forelse ($transactions as $t)
                <tr>
                    <td>@include('partials.tx-row')</td>
                    <td class="whitespace-nowrap text-sm">{{ $t->date->translatedFormat('d M Y') }}</td>
                    <td><span class="badge-slate">{{ $t->payment_method_label }}</span>@if ($t->reference)<div class="muted mt-1 text-[11px]">{{ $t->reference }}</div>@endif</td>
                    <td>
                        @if ($t->attachment_path)
                            <a href="{{ $t->attachment_url }}" target="_blank" class="badge-indigo hover:underline">📎 {{ $t->attachment_is_image ? 'Foto' : 'PDF' }}</a>
                        @else<span class="muted text-xs">—</span>@endif
                    </td>
                    <td class="whitespace-nowrap text-right font-bold {{ $t->type === 'income' ? 'amount-in' : ($t->type === 'expense' ? 'amount-out' : 'text-sky-500') }}">{{ $t->type === 'income' ? '+' : ($t->type === 'expense' ? '−' : '') }}{{ rupiah($t->amount) }}</td>
                    <td class="whitespace-nowrap text-right">
                        <div x-data="{ o: false }" class="relative inline-block" @click.outside="o=false">
                            <button @click="o=!o" class="muted rounded-lg px-2 py-1 hover:bg-slate-500/10">⋯</button>
                            <div x-show="o" x-cloak x-transition class="card absolute right-0 z-10 mt-1 w-40 !p-1.5 text-left text-sm">
                                <a href="{{ route('transactions.show', $t) }}" class="block rounded-lg px-3 py-2 hover:bg-slate-500/10">Detail</a>
                                <a href="{{ route('transactions.edit', $t) }}" class="block rounded-lg px-3 py-2 hover:bg-slate-500/10">Edit</a>
                                <form method="POST" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')
                                    <button class="w-full rounded-lg px-3 py-2 text-left text-rose-500 hover:bg-rose-500/10">Hapus</button></form>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-16 text-center"><div class="text-4xl">🗂️</div><div class="mt-2 font-semibold">Tidak ada transaksi</div><div class="muted text-sm">Ubah filter atau periode, atau tambahkan transaksi baru.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-theme p-4">{{ $transactions->links() }}</div>
</div>
</x-app-layout>
