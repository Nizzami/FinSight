<x-app-layout title="Kategori" subtitle="Analisis pengeluaran & pemasukan per kategori">
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2">
        <div class="seg">
            <a href="{{ request()->fullUrlWithQuery(['type' => 'expense']) }}" class="{{ $type === 'expense' ? 'on' : '' }}">💸 Pengeluaran</a>
            <a href="{{ request()->fullUrlWithQuery(['type' => 'income']) }}" class="{{ $type === 'income' ? 'on' : '' }}">💰 Pemasukan</a>
        </div>
        @include('partials.period-filter')
    </div>
    <button @click="$dispatch('open-modal', 'manage-cat')" class="btn-ghost">⚙ Kelola Kategori</button>
</div>

<div class="grid gap-5 xl:grid-cols-5">
    <div class="card xl:col-span-2">
        <div class="card-title">Komposisi {{ $type === 'expense' ? 'Pengeluaran' : 'Pemasukan' }}</div>
        <div class="muted text-xs">{{ $period->label() }} · total {{ rupiah($total) }}</div>
        @if ($rows->isEmpty())
            <div class="muted grid h-72 place-items-center text-sm">Tidak ada data pada periode ini</div>
        @else
            <div class="mx-auto mt-4 h-72 max-w-xs"><canvas id="pie"></canvas></div>
        @endif
    </div>
    <div class="card xl:col-span-3">
        <div class="card-title">Peringkat Kategori</div>
        <div class="muted text-xs">Dibandingkan periode sebelumnya</div>
        <div class="mt-4 space-y-4">
            @forelse ($rows as $i => $c)
                <div class="flex items-center gap-4">
                    <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl text-lg" style="background: {{ $c['color'] }}1f">{{ $c['icon'] }}</div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <a href="{{ route('transactions.index', $period->query() + ['category_id' => $c['category_id']]) }}" class="truncate font-semibold hover:text-indigo-500">{{ $c['name'] }}</a>
                            <span class="font-bold">{{ rupiah($c['total']) }}</span>
                        </div>
                        <div class="progress mt-1.5"><div style="width: {{ $c['percent'] }}%; background: {{ $c['color'] }}"></div></div>
                        <div class="muted mt-1 flex justify-between text-[11px]">
                            <span>{{ $c['percent'] }}% · {{ $c['count'] }} transaksi</span>
                            @if ($c['change'] !== null)
                                @php $up = $c['change'] > 0; $bad = $type === 'expense' ? $up : ! $up; @endphp
                                <span class="{{ $bad ? 'text-rose-500' : 'text-emerald-500' }} font-semibold">{{ $up ? '▲' : '▼' }} {{ abs($c['change']) }}% vs {{ rupiah($c['previous'], true) }}</span>
                            @else<span class="badge-indigo">baru</span>@endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="muted py-10 text-center text-sm">Belum ada data.</div>
            @endforelse
        </div>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-5">
    <div class="card xl:col-span-3">
        <div class="card-title">Tren 6 Bulan — Top 5 Kategori</div>
        <div class="mt-4 h-72"><canvas id="trend"></canvas></div>
    </div>
    <div class="card !p-0 xl:col-span-2">
        <div class="px-5 pt-5 card-title">{{ $type === 'expense' ? 'Pengeluaran' : 'Pemasukan' }} Terbesar</div>
        <div class="mt-3 divide-theme">
            @foreach ($largest as $t)
                <a href="{{ route('transactions.show', $t) }}" class="flex items-center gap-3 px-5 py-3 hover:bg-indigo-500/5">
                    <span class="text-lg">{{ $t->category->icon ?? '•' }}</span>
                    <div class="min-w-0 flex-1"><div class="truncate text-sm font-semibold">{{ $t->description }}</div><div class="muted text-[11px]">{{ $t->date->translatedFormat('d M') }} · {{ $t->category->name ?? '-' }}</div></div>
                    <span class="text-sm font-bold {{ $type === 'expense' ? 'amount-out' : 'amount-in' }}">{{ rupiah($t->amount, true) }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

<x-modal name="manage-cat" title="Kelola Kategori" width="max-w-2xl">
    <form method="POST" action="{{ route('categories.store') }}" class="grid grid-cols-12 gap-2">
        @csrf
        <input name="icon" class="input col-span-2 text-center" placeholder="🏷️" maxlength="4">
        <input name="name" class="input col-span-4" placeholder="Nama kategori" required>
        <select name="type" class="input col-span-3"><option value="expense">Pengeluaran</option><option value="income">Pemasukan</option></select>
        <input type="color" name="color" value="#6366f1" class="input col-span-1 !p-1 h-[42px]">
        <button class="btn-primary col-span-2">Tambah</button>
    </form>
    <div class="mt-5 max-h-96 overflow-y-auto divide-theme scrollbar-thin">
        @foreach ($allCategories as $c)
            <form method="POST" action="{{ route('categories.update', $c) }}" class="grid grid-cols-12 items-center gap-2 py-2">
                @csrf @method('PUT')
                <input name="icon" value="{{ $c->icon }}" class="input col-span-2 !py-1.5 text-center">
                <input name="name" value="{{ $c->name }}" class="input col-span-4 !py-1.5">
                <select name="type" class="input col-span-2 !py-1.5 text-xs"><option value="expense" @selected($c->type === 'expense')>Keluar</option><option value="income" @selected($c->type === 'income')>Masuk</option></select>
                <input type="color" name="color" value="{{ $c->color }}" class="input col-span-1 !p-1 h-9">
                <span class="muted col-span-1 text-center text-[11px]">{{ $c->transactions_count }}×</span>
                <button class="btn-ghost btn-sm col-span-1">💾</button>
                <button form="del-cat-{{ $c->id }}" class="btn-ghost btn-sm col-span-1 text-rose-500">🗑</button>
            </form>
            <form id="del-cat-{{ $c->id }}" method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori {{ $c->name }}?')" class="hidden">@csrf @method('DELETE')</form>
        @endforeach
    </div>
</x-modal>

@push('scripts')
<script type="module">
    const rows = @json($rows->values());
    const trend = @json($trend);
    if (rows.length) makeChart(document.getElementById('pie'), () => ({
        type: 'doughnut',
        data: { labels: rows.map(r => r.name), datasets: [{ data: rows.map(r => r.total), backgroundColor: rows.map(r => r.color), borderWidth: 0, hoverOffset: 8 }] },
        options: { maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: (c) => ` ${c.label}: ${rupiah(c.raw)} (${rows[c.dataIndex].percent}%)` } } } },
    }));
    makeChart(document.getElementById('trend'), () => ({
        type: 'bar',
        data: { labels: trend.labels, datasets: trend.datasets.map(d => ({ label: d.label, data: d.data, backgroundColor: d.color, borderRadius: 4, maxBarThickness: 36 })) },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'bottom' } }, scales: { x: { stacked: true, grid: { display: false } }, y: { ...moneyAxis, stacked: true } } },
    }));
</script>
@endpush
</x-app-layout>
