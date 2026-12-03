<x-app-layout title="Detail Transaksi">
<div class="mx-auto grid max-w-5xl gap-5 lg:grid-cols-5">
    <div class="card lg:col-span-3">
        <div class="flex items-start justify-between gap-4">
            <div>
                <span class="{{ ['income' => 'badge-green', 'expense' => 'badge-red', 'transfer' => 'badge-blue'][$t->type] }}">{{ \App\Models\Transaction::TYPES[$t->type] }}</span>
                <h2 class="mt-3 text-2xl font-extrabold tracking-tight">{{ $t->description }}</h2>
                <div class="muted mt-1 text-sm">{{ $t->date->translatedFormat('l, d F Y') }}</div>
            </div>
            <div class="text-right text-3xl font-extrabold {{ $t->type === 'income' ? 'amount-in' : ($t->type === 'expense' ? 'amount-out' : 'text-sky-500') }}">{{ rupiah($t->amount) }}</div>
        </div>
        <dl class="mt-6 grid gap-4 sm:grid-cols-2">
            @foreach ([
                'Kategori' => $t->type === 'transfer' ? '—' : (($t->category->icon ?? '').' '.($t->category->name ?? 'Tanpa kategori')),
                'Rekening' => $t->account->name.($t->toAccount ? ' → '.$t->toAccount->name : ''),
                'Metode Pembayaran' => $t->payment_method_label,
                'No. Referensi' => $t->reference ?: '—',
                'Sumber' => $t->recurring ? '🔁 Otomatis dari "'.$t->recurring->description.'"' : 'Input manual',
                'Dicatat' => $t->created_at->translatedFormat('d M Y H:i'),
            ] as $k => $v)
                <div class="card-flat p-4"><dt class="muted text-xs font-semibold uppercase">{{ $k }}</dt><dd class="mt-1 font-semibold">{{ $v }}</dd></div>
            @endforeach
        </dl>
        @if ($t->notes)<div class="card-flat mt-4 whitespace-pre-line p-4 text-sm"><div class="muted mb-1 text-xs font-semibold uppercase">Catatan</div>{{ $t->notes }}</div>@endif
        <div class="mt-6 flex gap-2">
            <a href="{{ route('transactions.edit', $t) }}" class="btn-primary">Edit</a>
            <form method="POST" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')<button class="btn-ghost text-rose-500">Hapus</button></form>
            <a href="{{ route('transactions.index') }}" class="btn-ghost ml-auto">← Kembali</a>
        </div>
    </div>
    <div class="card lg:col-span-2">
        <div class="card-title">Bukti Transaksi</div>
        @if ($t->attachment_path)
            @if ($t->attachment_is_image)
                <a href="{{ $t->attachment_url }}" target="_blank"><img src="{{ $t->attachment_url }}" class="mt-4 w-full rounded-xl border border-theme"></a>
            @else
                <iframe src="{{ $t->attachment_url }}" class="mt-4 h-96 w-full rounded-xl border border-theme"></iframe>
            @endif
            <a href="{{ $t->attachment_url }}?download=1" class="btn-ghost mt-3 w-full">⬇ Unduh {{ $t->attachment_name }}</a>
        @else
            <div class="muted mt-4 grid h-64 place-items-center rounded-xl border-2 border-dashed border-theme text-center text-sm"><div><div class="text-3xl">📎</div>Belum ada lampiran<br><a href="{{ route('transactions.edit', $t) }}" class="font-semibold text-indigo-500">Unggah bukti</a></div></div>
        @endif
    </div>
</div>
</x-app-layout>
