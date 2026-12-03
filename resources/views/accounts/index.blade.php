<x-app-layout title="Rekening" subtitle="Multi-account: bank, kas, e-wallet, investasi & kartu kredit">
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div><div class="muted text-xs font-semibold uppercase">Total Kekayaan Bersih</div><div class="text-3xl font-extrabold tracking-tight">{{ rupiah($total) }}</div></div>
    <div class="flex gap-2">
        <a href="{{ route('transactions.create', ['type' => 'transfer']) }}" class="btn-ghost">⇄ Transfer</a>
        <button @click="$dispatch('open-modal', 'acc-new')" class="btn-primary">+ Rekening</button>
    </div>
</div>

<div class="mb-5 grid gap-4 sm:grid-cols-3 xl:grid-cols-6">
    @foreach ($byType as $t)
        <div class="card !p-4"><div class="text-xl">{{ $t['icon'] }}</div><div class="muted mt-2 text-xs">{{ $t['label'] }} · {{ $t['count'] }}</div><div class="font-extrabold {{ $t['total'] < 0 ? 'amount-out' : '' }}">{{ rupiah($t['total'], true) }}</div></div>
    @endforeach
</div>

<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    @foreach ($accounts as $a)
        <div class="card group relative overflow-hidden {{ $a->is_active ? '' : 'opacity-60' }}">
            <div class="absolute inset-x-0 top-0 h-1" style="background: {{ $a->color }}"></div>
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <div class="grid h-12 w-12 place-items-center rounded-2xl text-2xl" style="background: {{ $a->color }}1f">{{ $a->icon }}</div>
                    <div><div class="font-bold">{{ $a->name }}</div><div class="muted text-xs">{{ $a->type_label }}{{ $a->institution ? ' · '.$a->institution : '' }}{{ $a->account_number ? ' · '.$a->account_number : '' }}</div></div>
                </div>
                @unless ($a->is_active)<span class="badge-slate">Nonaktif</span>@endunless
            </div>
            <div class="mt-5 text-2xl font-extrabold tracking-tight {{ $a->current_balance < 0 ? 'amount-out' : '' }}">{{ rupiah($a->current_balance) }}</div>
            @if ($a->low_balance_threshold && $a->current_balance < $a->low_balance_threshold)
                <div class="badge-amber mt-2">⚠ Di bawah minimum {{ rupiah($a->low_balance_threshold, true) }}</div>
            @endif
            <div class="mt-3 h-14"><canvas class="spark" data-color="{{ $a->color }}" data-values="{{ json_encode($spark[$a->id]) }}"></canvas></div>
            <div class="mt-3 flex gap-2 border-t border-theme pt-3">
                <a href="{{ route('transactions.index', ['account_id' => $a->id, 'period' => 'yearly']) }}" class="btn-ghost btn-sm flex-1">Mutasi</a>
                <button @click="$dispatch('open-modal', 'acc-{{ $a->id }}')" class="btn-ghost btn-sm flex-1">Edit</button>
                <form method="POST" action="{{ route('accounts.destroy', $a) }}" onsubmit="return confirm('Hapus/nonaktifkan rekening ini?')">@csrf @method('DELETE')<button class="btn-ghost btn-sm text-rose-500">🗑</button></form>
            </div>
        </div>
        <x-modal name="acc-{{ $a->id }}" title="Edit Rekening">
            <form method="POST" action="{{ route('accounts.update', $a) }}">@csrf @method('PUT') @include('accounts._form', ['a' => $a])<button class="btn-primary mt-5 w-full">Simpan</button></form>
        </x-modal>
    @endforeach
</div>

<x-modal name="acc-new" title="Rekening Baru">
    <form method="POST" action="{{ route('accounts.store') }}">@csrf @include('accounts._form')<button class="btn-primary mt-5 w-full">Tambah Rekening</button></form>
</x-modal>

@push('scripts')
<script type="module">
    document.querySelectorAll('canvas.spark').forEach(el => {
        const vals = JSON.parse(el.dataset.values), c = el.dataset.color;
        makeChart(el, () => ({ type: 'line', data: { labels: vals.map((_, i) => i), datasets: [{ data: vals, borderColor: c, backgroundColor: (x) => gradient(x, c, .25), fill: true, tension: .4, pointRadius: 0, borderWidth: 2 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { enabled: false } }, scales: { x: { display: false }, y: { display: false } } } }));
    });
</script>
@endpush
</x-app-layout>
