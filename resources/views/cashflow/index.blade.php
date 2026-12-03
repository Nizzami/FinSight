<x-app-layout title="Cash Flow" subtitle="Pergerakan uang masuk & keluar">
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    @include('partials.period-filter')
    <div class="seg">
        <span class="px-2 py-1.5 text-[11px] font-semibold muted">Tampilan:</span>
        @foreach (['day' => 'Harian', 'week' => 'Mingguan', 'month' => 'Bulanan', 'year' => 'Tahunan'] as $k => $l)
            <a href="{{ request()->fullUrlWithQuery(['view' => $k]) }}" class="{{ $gran === $k ? 'on' : '' }}">{{ $l }}</a>
        @endforeach
    </div>
</div>

<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <x-stat label="Saldo Awal" :value="rupiah($opening)" tone="slate" icon="◐" :hint="$start->translatedFormat('d M Y')" />
    <x-stat label="Total Masuk" :value="rupiah($summary['income'])" tone="green" icon="↓" :hint="'rata-rata '.rupiah($avgIn, true).' / '.['day' => 'hari', 'week' => 'minggu', 'month' => 'bulan', 'year' => 'tahun'][$gran]" />
    <x-stat label="Total Keluar" :value="rupiah($summary['expense'])" tone="red" icon="↑" :hint="'rata-rata '.rupiah($avgOut, true).' / '.['day' => 'hari', 'week' => 'minggu', 'month' => 'bulan', 'year' => 'tahun'][$gran]" />
    <x-stat label="Saldo Akhir" :value="rupiah($closing)" tone="indigo" icon="◑" :change="\App\Services\FinanceService::change($closing, $opening)" />
</div>

<div class="card mt-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div><div class="card-title">Uang Masuk vs Keluar</div><div class="muted text-xs">Batang = arus kas, garis = arus bersih</div></div>
        <div class="flex gap-4 text-xs">
            @if ($best)<div><span class="muted">Terbaik:</span> <b class="amount-in">{{ $best['label'] }} ({{ rupiah($best['value'], true) }})</b></div>@endif
            @if ($worst)<div><span class="muted">Terendah:</span> <b class="amount-out">{{ $worst['label'] }} ({{ rupiah($worst['value'], true) }})</b></div>@endif
        </div>
    </div>
    <div class="mt-4 h-80"><canvas id="flowChart"></canvas></div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-2">
        <div class="card-title">Saldo Berjalan</div>
        <div class="muted text-xs">Total saldo seluruh rekening di akhir setiap {{ ['day' => 'hari', 'week' => 'minggu', 'month' => 'bulan', 'year' => 'tahun'][$gran] }}</div>
        <div class="mt-4 h-64"><canvas id="balChart"></canvas></div>
    </div>
    <div class="card">
        <div class="card-title">Pola Pengeluaran Mingguan</div>
        <div class="muted text-xs">Total pengeluaran per hari dalam seminggu</div>
        <div class="mt-4 h-64"><canvas id="dowChart"></canvas></div>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <div class="card xl:col-span-1">
        <div class="card-title">Arus per Rekening</div>
        <div class="mt-4 space-y-4">
            @php $maxAcc = max(1, $byAccount->max(fn ($a) => max($a['in'], $a['out']))); @endphp
            @foreach ($byAccount as $a)
                <div>
                    <div class="mb-1 flex justify-between text-sm"><span class="font-semibold">{{ $a['name'] }}</span><span class="{{ $a['in'] - $a['out'] >= 0 ? 'amount-in' : 'amount-out' }} text-xs font-bold">{{ rupiah($a['in'] - $a['out'], true) }}</span></div>
                    <div class="flex h-2 gap-1"><div class="rounded-full bg-emerald-500" style="width: {{ $a['in'] / $maxAcc * 50 }}%"></div><div class="rounded-full bg-rose-500" style="width: {{ $a['out'] / $maxAcc * 50 }}%"></div></div>
                    <div class="muted mt-1 flex justify-between text-[11px]"><span>Masuk {{ rupiah($a['in'], true) }}</span><span>Keluar {{ rupiah($a['out'], true) }}</span></div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card !p-0 xl:col-span-2">
        <div class="px-5 pt-5 card-title">Rincian per Periode</div>
        <div class="mt-3 max-h-[420px] overflow-auto scrollbar-thin">
            <table class="table">
                <thead class="sticky top-0"><tr><th>Periode</th><th class="text-right">Masuk</th><th class="text-right">Keluar</th><th class="text-right">Bersih</th><th class="text-right">Saldo</th></tr></thead>
                <tbody>
                @foreach (array_reverse(array_keys($series['labels'])) as $i)
                    @continue($series['income'][$i] == 0 && $series['expense'][$i] == 0)
                    <tr>
                        <td class="font-medium">{{ $series['labels'][$i] }}</td>
                        <td class="amount-in text-right">{{ rupiah($series['income'][$i]) }}</td>
                        <td class="amount-out text-right">{{ rupiah($series['expense'][$i]) }}</td>
                        <td class="text-right font-bold {{ $series['net'][$i] >= 0 ? 'amount-in' : 'amount-out' }}">{{ rupiah($series['net'][$i]) }}</td>
                        <td class="text-right">{{ rupiah($series['balance'][$i]) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script type="module">
    const s = @json($series);
    makeChart(document.getElementById('flowChart'), () => ({
        data: { labels: s.labels, datasets: [
            { type: 'bar', label: 'Masuk', data: s.income, backgroundColor: '#10b981', borderRadius: 6, maxBarThickness: 28 },
            { type: 'bar', label: 'Keluar', data: s.expense.map(v => -v), backgroundColor: '#f43f5e', borderRadius: 6, maxBarThickness: 28 },
            { type: 'line', label: 'Bersih', data: s.net, borderColor: '#6366f1', backgroundColor: '#6366f1', tension: .35, pointRadius: 2, borderWidth: 2.5 },
        ] },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'top', align: 'end' }, tooltip: { callbacks: { label: (c) => ` ${c.dataset.label}: ${rupiah(Math.abs(c.raw))}` } } },
            scales: { x: { stacked: true, grid: { display: false }, ticks: { maxTicksLimit: 16 } }, y: { ...moneyAxis, stacked: false } } },
    }));
    makeChart(document.getElementById('balChart'), () => ({
        type: 'line',
        data: { labels: s.labels, datasets: [{ label: 'Saldo', data: s.balance, borderColor: '#8b5cf6', backgroundColor: (c) => gradient(c, '#8b5cf6', .3), fill: true, tension: .35, pointRadius: 0, borderWidth: 2.5 }] },
        options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } }, y: moneyAxis } },
    }));
    makeChart(document.getElementById('dowChart'), () => ({
        type: 'bar',
        data: { labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'], datasets: [{ label: 'Pengeluaran', data: @json($weekday), backgroundColor: (c) => { const d = c.dataset.data; const m = Math.max(...d); return d[c.dataIndex] === m ? '#f43f5e' : '#f43f5e55'; }, borderRadius: 8 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: moneyAxis } },
    }));
</script>
@endpush
</x-app-layout>
