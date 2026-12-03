<x-app-layout title="Laporan Keuangan" subtitle="Laba rugi, neraca, arus kas · ekspor PDF & Excel">
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    @include('partials.period-filter')
    <div class="flex gap-2">
        <a href="{{ route('reports.export', ['format' => 'pdf'] + $period->query()) }}" class="btn-ghost">📄 Ekspor PDF</a>
        <a href="{{ route('reports.export', ['format' => 'xlsx'] + $period->query()) }}" class="btn-success">📊 Ekspor Excel</a>
    </div>
</div>

<div class="seg mb-5">
    @foreach (['pl' => 'Laba Rugi', 'bs' => 'Neraca', 'cf' => 'Arus Kas'] as $k => $l)
        <a href="{{ request()->fullUrlWithQuery(['tab' => $k]) }}" class="{{ $tab === $k ? 'on' : '' }}">{{ $l }}</a>
    @endforeach
</div>

<div class="grid gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-2">
        <div class="mb-5 border-b border-theme pb-4 text-center">
            <div class="text-lg font-extrabold">{{ auth()->user()->company_name ?? auth()->user()->name }}</div>
            <div class="font-semibold">{{ ['pl' => 'Laporan Laba Rugi', 'bs' => 'Neraca', 'cf' => 'Laporan Arus Kas'][$tab] }}</div>
            <div class="muted text-sm">{{ $tab === 'bs' ? 'Per '.$bs['as_of']->translatedFormat('d F Y') : 'Periode '.$period->label() }}</div>
        </div>

        @if ($tab === 'pl')
            @include('reports._pl')
        @elseif ($tab === 'bs')
            <div class="grid gap-8 md:grid-cols-2">
                <div>
                    <div class="mb-2 text-xs font-bold uppercase tracking-wider text-indigo-500">Aset</div>
                    @foreach ($bs['assets'] as $group => $items)
                        <div class="mt-3 text-sm font-semibold">{{ $group }}</div>
                        @foreach ($items as $i)<div class="flex justify-between py-1 pl-3 text-sm"><span class="muted">{{ $i['name'] }}</span><span>{{ rupiah($i['amount']) }}</span></div>@endforeach
                    @endforeach
                    <div class="mt-3 flex justify-between border-t-2 border-theme pt-2 font-extrabold"><span>Total Aset</span><span>{{ rupiah($bs['total_assets']) }}</span></div>
                </div>
                <div>
                    <div class="mb-2 text-xs font-bold uppercase tracking-wider text-rose-500">Liabilitas</div>
                    @forelse ($bs['liabilities'] as $i)<div class="flex justify-between py-1 pl-3 text-sm"><span class="muted">{{ $i['name'] }}</span><span>{{ rupiah($i['amount']) }}</span></div>@empty<div class="muted text-sm">—</div>@endforelse
                    <div class="mt-3 flex justify-between border-t border-theme pt-2 font-bold"><span>Total Liabilitas</span><span>{{ rupiah($bs['total_liabilities']) }}</span></div>
                    <div class="mb-2 mt-6 text-xs font-bold uppercase tracking-wider text-emerald-500">Ekuitas</div>
                    <div class="flex justify-between py-1 pl-3 text-sm"><span class="muted">Modal & laba ditahan</span><span>{{ rupiah($bs['equity']) }}</span></div>
                    <div class="mt-3 flex justify-between border-t-2 border-theme pt-2 font-extrabold"><span>Total Liabilitas + Ekuitas</span><span>{{ rupiah($bs['total_liabilities'] + $bs['equity']) }}</span></div>
                </div>
            </div>
        @else
            @php $labels = ['operating' => 'Aktivitas Operasi', 'investing' => 'Aktivitas Investasi', 'financing' => 'Aktivitas Pendanaan']; @endphp
            <div class="flex justify-between py-2 text-sm font-semibold"><span>Saldo kas awal periode</span><span>{{ rupiah($cf['opening']) }}</span></div>
            @foreach ($labels as $k => $l)
                <div class="mt-4 text-xs font-bold uppercase tracking-wider text-indigo-500">{{ $l }}</div>
                @forelse ($cf['sections'][$k] as $i)<div class="flex justify-between py-1 pl-3 text-sm"><span class="muted">{{ $i['name'] }}</span><span class="{{ $i['amount'] < 0 ? 'amount-out' : 'amount-in' }}">{{ rupiah($i['amount']) }}</span></div>@empty<div class="muted pl-3 text-sm">—</div>@endforelse
                <div class="mt-1 flex justify-between border-t border-theme pt-2 text-sm font-bold"><span>Arus kas bersih {{ strtolower($l) }}</span><span>{{ rupiah($cf['totals'][$k]) }}</span></div>
            @endforeach
            <div class="mt-5 flex justify-between border-t-2 border-theme pt-3 font-bold"><span>Kenaikan (penurunan) kas</span><span class="{{ $cf['net'] >= 0 ? 'amount-in' : 'amount-out' }}">{{ rupiah($cf['net']) }}</span></div>
            <div class="flex justify-between py-2 text-base font-extrabold"><span>Saldo kas akhir periode</span><span>{{ rupiah($cf['closing']) }}</span></div>
        @endif
    </div>

    <div class="space-y-5">
        <div class="card">
            <div class="card-title">Ringkasan</div>
            <div class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between"><span class="muted">Pendapatan</span><b class="amount-in">{{ rupiah($pl['total_income']) }}</b></div>
                <div class="flex justify-between"><span class="muted">Beban</span><b class="amount-out">{{ rupiah($pl['total_expense']) }}</b></div>
                <div class="flex justify-between"><span class="muted">Laba bersih</span><b>{{ rupiah($pl['net']) }}</b></div>
                <div class="flex justify-between"><span class="muted">Margin</span><b>{{ $pl['margin'] }}%</b></div>
                <div class="flex justify-between border-t border-theme pt-3"><span class="muted">Total aset</span><b>{{ rupiah($bs['total_assets']) }}</b></div>
                <div class="flex justify-between"><span class="muted">Total liabilitas</span><b>{{ rupiah($bs['total_liabilities']) }}</b></div>
                <div class="flex justify-between"><span class="muted">Debt-to-asset</span><b>{{ $bs['total_assets'] > 0 ? round($bs['total_liabilities'] / $bs['total_assets'] * 100, 1) : 0 }}%</b></div>
            </div>
        </div>
        <div class="card">
            <div class="card-title">Komposisi Beban</div>
            <div class="mt-3 h-56"><canvas id="expPie"></canvas></div>
        </div>
        <div class="card-flat p-4 text-xs muted">📦 File Excel berisi 4 sheet: Laba Rugi, Neraca, Arus Kas, dan daftar Transaksi lengkap periode ini.</div>
    </div>
</div>

@push('scripts')
<script type="module">
    const e = @json($pl['expense']->values());
    if (e.length) makeChart(document.getElementById('expPie'), () => ({ type: 'pie', data: { labels: e.map(x => x.name), datasets: [{ data: e.map(x => x.total), backgroundColor: e.map(x => x.color), borderWidth: 0 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { position: 'right', labels: { font: { size: 10 } } }, tooltip: { callbacks: { label: (c) => ` ${c.label}: ${rupiah(c.raw)}` } } } } }));
</script>
@endpush
</x-app-layout>
