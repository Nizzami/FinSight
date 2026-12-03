<x-app-layout title="Budgeting" subtitle="Anggaran per kategori vs pengeluaran aktual">
@php
    $chartRows = $rows->map(fn ($r) => ['name' => $r['budget']->category->name, 'budget' => $r['budget']->amount, 'spent' => $r['spent'], 'state' => $r['state']])->values();
    $pctAll = $totalBudget > 0 ? round($totalSpent / $totalBudget * 100, 1) : 0; @endphp
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex items-center gap-2"><input type="month" name="month" value="{{ $ref->format('Y-m') }}" class="input !w-auto" onchange="this.form.submit()"></form>
    <button @click="$dispatch('open-modal', 'budget-new')" class="btn-primary">+ Anggaran</button>
</div>

<div class="grid gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-1">
        <div class="card-title">Total Anggaran Bulanan</div>
        <div class="muted text-xs">{{ $ref->translatedFormat('F Y') }}</div>
        <div class="relative mx-auto mt-4 h-48 w-48"><canvas id="gauge"></canvas>
            <div class="pointer-events-none absolute inset-0 grid place-items-center pt-10 text-center"><div><div class="text-3xl font-extrabold">{{ $pctAll }}%</div><div class="muted text-xs">terpakai</div></div></div></div>
        <div class="mt-2 grid grid-cols-2 gap-3 text-center">
            <div class="card-flat p-3"><div class="muted text-[11px] uppercase">Terpakai</div><div class="font-bold">{{ rupiah($totalSpent, true) }}</div></div>
            <div class="card-flat p-3"><div class="muted text-[11px] uppercase">Sisa</div><div class="font-bold {{ $totalBudget - $totalSpent < 0 ? 'amount-out' : 'amount-in' }}">{{ rupiah($totalBudget - $totalSpent, true) }}</div></div>
        </div>
    </div>
    <div class="card xl:col-span-2">
        <div class="card-title">Anggaran vs Aktual</div>
        <div class="mt-4 h-72"><canvas id="bva"></canvas></div>
    </div>
</div>

<div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    @foreach ($rows as $r)
        @php $b = $r['budget']; $col = ['over' => '#f43f5e', 'warning' => '#f59e0b', 'safe' => '#10b981'][$r['state']]; @endphp
        <div class="card">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3"><div class="grid h-10 w-10 place-items-center rounded-xl text-lg" style="background: {{ $b->category->color }}1f">{{ $b->category->icon }}</div>
                    <div><div class="font-bold">{{ $b->category->name }}</div><div class="muted text-xs">{{ $b->period === 'monthly' ? 'Bulanan' : 'Tahunan' }} · alert {{ $b->alert_threshold }}%</div></div></div>
                <span class="{{ ['over' => 'badge-red', 'warning' => 'badge-amber', 'safe' => 'badge-green'][$r['state']] }}">{{ ['over' => 'Melebihi', 'warning' => 'Waspada', 'safe' => 'Aman'][$r['state']] }}</span>
            </div>
            <div class="mt-4 flex items-end justify-between"><div class="text-xl font-extrabold">{{ rupiah($r['spent']) }}</div><div class="muted text-sm">/ {{ rupiah($b->amount) }}</div></div>
            <div class="progress relative mt-2 !h-2.5">
                <div style="width: {{ min(100, $r['percent']) }}%; background: {{ $col }}"></div>
                <span class="absolute top-0 h-full w-0.5 bg-slate-400" style="left: {{ $b->alert_threshold }}%"></span>
            </div>
            <div class="mt-2 flex justify-between text-xs"><span class="font-semibold" style="color: {{ $col }}">{{ $r['percent'] }}%</span>
                <span class="muted">{{ $r['remaining'] >= 0 ? 'Sisa '.rupiah($r['remaining'], true) : 'Lebih '.rupiah(-$r['remaining'], true) }}</span></div>
            @if ($r['projected'] > $b->amount && $r['state'] !== 'over')
                <div class="mt-3 rounded-lg bg-amber-500/10 px-3 py-2 text-xs text-amber-700 dark:text-amber-300">📈 Proyeksi akhir periode {{ rupiah($r['projected'], true) }} — berisiko melebihi anggaran.</div>
            @endif
            <div class="mt-4 flex gap-2 border-t border-theme pt-3">
                <a href="{{ route('transactions.index', ['category_id' => $b->category_id, 'period' => $b->period === 'yearly' ? 'yearly' : 'monthly']) }}" class="btn-ghost btn-sm flex-1">Transaksi</a>
                <button @click="$dispatch('open-modal', 'budget-{{ $b->id }}')" class="btn-ghost btn-sm flex-1">Edit</button>
                <form method="POST" action="{{ route('budgets.destroy', $b) }}" onsubmit="return confirm('Hapus anggaran?')">@csrf @method('DELETE')<button class="btn-ghost btn-sm text-rose-500">🗑</button></form>
            </div>
        </div>
        <x-modal name="budget-{{ $b->id }}" title="Edit Anggaran {{ $b->category->name }}">
            <form method="POST" action="{{ route('budgets.update', $b) }}" class="space-y-4">@csrf @method('PUT')
                <input type="hidden" name="category_id" value="{{ $b->category_id }}">
                <div><label class="label">Jumlah</label><input type="number" name="amount" value="{{ $b->amount }}" class="input" required></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="label">Periode</label><select name="period" class="input"><option value="monthly" @selected($b->period === 'monthly')>Bulanan</option><option value="yearly" @selected($b->period === 'yearly')>Tahunan</option></select></div>
                    <div><label class="label">Alert pada (%)</label><input type="number" name="alert_threshold" value="{{ $b->alert_threshold }}" min="10" max="100" class="input"></div>
                </div>
                <button class="btn-primary w-full">Simpan</button>
            </form>
        </x-modal>
    @endforeach
</div>

@if ($unbudgeted->isNotEmpty())
    <div class="card mt-5">
        <div class="card-title">⚠ Pengeluaran Tanpa Anggaran</div>
        <div class="muted text-xs">Kategori ini punya pengeluaran bulan ini tetapi belum dianggarkan</div>
        <div class="mt-4 flex flex-wrap gap-3">
            @foreach ($unbudgeted as $u)
                <button @click="$dispatch('open-modal', 'budget-new')" class="card-flat flex items-center gap-2 px-4 py-2.5 text-sm hover:border-indigo-500">{{ $u['icon'] }} {{ $u['name'] }} <b>{{ rupiah($u['total'], true) }}</b></button>
            @endforeach
        </div>
    </div>
@endif

<x-modal name="budget-new" title="Anggaran Baru">
    <form method="POST" action="{{ route('budgets.store') }}" class="space-y-4" x-data="{ cat: '', suggest: @js($suggest) }">@csrf
        <div><label class="label">Kategori Pengeluaran</label><select name="category_id" x-model="cat" class="input" required><option value="">— pilih —</option>@foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->icon }} {{ $c->name }}</option>@endforeach</select></div>
        <div><label class="label">Jumlah</label><input type="number" name="amount" class="input" required x-ref="amt">
            <button type="button" x-show="cat && suggest[cat] > 0" @click="$refs.amt.value = suggest[cat]" class="mt-1.5 text-xs font-semibold text-indigo-500">💡 Gunakan rata-rata 3 bulan: <span x-text="rupiah(suggest[cat])"></span></button></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="label">Periode</label><select name="period" class="input"><option value="monthly">Bulanan</option><option value="yearly">Tahunan</option></select></div>
            <div><label class="label">Alert pada (%)</label><input type="number" name="alert_threshold" value="80" min="10" max="100" class="input"></div>
        </div>
        <button class="btn-primary w-full">Simpan Anggaran</button>
    </form>
</x-modal>

@push('scripts')
<script type="module">
    const rows = {!! json_encode($chartRows) !!};
    makeChart(document.getElementById('bva'), () => ({
        type: 'bar',
        data: { labels: rows.map(r => r.name), datasets: [
            { label: 'Anggaran', data: rows.map(r => r.budget), backgroundColor: '#6366f133', borderColor: '#6366f1', borderWidth: 1.5, borderRadius: 6, maxBarThickness: 30 },
            { label: 'Aktual', data: rows.map(r => r.spent), backgroundColor: rows.map(r => ({ over: '#f43f5e', warning: '#f59e0b', safe: '#10b981' })[r.state]), borderRadius: 6, maxBarThickness: 30 },
        ] },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'top', align: 'end' } }, scales: { x: { grid: { display: false } }, y: moneyAxis } },
    }));
    const p = {{ min(100, $pctAll) }};
    makeChart(document.getElementById('gauge'), () => ({
        type: 'doughnut',
        data: { datasets: [{ data: [p, 100 - p], backgroundColor: [p >= 100 ? '#f43f5e' : p >= 80 ? '#f59e0b' : '#6366f1', '#94a3b822'], borderWidth: 0 }] },
        options: { rotation: -90, circumference: 180, cutout: '78%', plugins: { legend: { display: false }, tooltip: { enabled: false } } },
    }));
</script>
@endpush
</x-app-layout>
