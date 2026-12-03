<!DOCTYPE html>
<html><head><meta charset="utf-8">
<style>
    @page { margin: 28px 34px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; }
    h1 { font-size: 18px; margin: 0; color: #312e81; }
    h2 { font-size: 13px; margin: 22px 0 6px; padding-bottom: 4px; border-bottom: 2px solid #4f46e5; color: #312e81; }
    .muted { color: #64748b; }
    table { width: 100%; border-collapse: collapse; }
    td, th { padding: 4px 6px; }
    th { background: #eef2ff; text-align: left; font-size: 9px; text-transform: uppercase; color: #4338ca; }
    .r { text-align: right; }
    .b { font-weight: bold; }
    .tot td { border-top: 1px solid #cbd5e1; font-weight: bold; }
    .grand td { border-top: 2px solid #1e293b; font-weight: bold; font-size: 11px; }
    .sec td { font-weight: bold; color: #4338ca; padding-top: 10px; }
    .in { color: #059669; } .out { color: #e11d48; }
    .header { border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; }
    .kpi td { width: 25%; background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px; }
    .kpi .v { font-size: 13px; font-weight: bold; }
    .small td { font-size: 8.5px; padding: 3px 5px; border-bottom: 1px solid #f1f5f9; }
    .page-break { page-break-before: always; }
</style></head>
<body>
@php $rp = fn ($v) => ($v < 0 ? '-' : '').'Rp '.number_format(abs($v), 0, ',', '.'); @endphp
<table class="header"><tr>
    <td><h1>{{ $user->company_name ?? $user->name }}</h1><div class="muted">Laporan Keuangan · {{ $period->label() }}</div></td>
    <td class="r muted">Dicetak {{ now()->translatedFormat('d F Y H:i') }}<br>{{ config('app.name') }}</td>
</tr></table>

<table class="kpi" style="margin-top:12px; border-spacing:6px; border-collapse:separate"><tr>
    <td><div class="muted">Pendapatan</div><div class="v in">{{ $rp($pl['total_income']) }}</div></td>
    <td><div class="muted">Beban</div><div class="v out">{{ $rp($pl['total_expense']) }}</div></td>
    <td><div class="muted">Laba Bersih</div><div class="v">{{ $rp($pl['net']) }}</div></td>
    <td><div class="muted">Margin</div><div class="v">{{ $pl['margin'] }}%</div></td>
</tr></table>

<h2>1. Laporan Laba Rugi</h2>
<table>
    <tr class="sec"><td colspan="3">PENDAPATAN</td></tr>
    @foreach ($pl['income'] as $r)<tr><td style="padding-left:16px">{{ $r['name'] }}</td><td class="r muted">{{ $r['percent'] }}%</td><td class="r">{{ $rp($r['total']) }}</td></tr>@endforeach
    <tr class="tot"><td>Total Pendapatan</td><td></td><td class="r in">{{ $rp($pl['total_income']) }}</td></tr>
    <tr class="sec"><td colspan="3">BEBAN</td></tr>
    @foreach ($pl['expense'] as $r)<tr><td style="padding-left:16px">{{ $r['name'] }}</td><td class="r muted">{{ $r['percent'] }}%</td><td class="r">({{ $rp($r['total']) }})</td></tr>@endforeach
    <tr class="tot"><td>Total Beban</td><td></td><td class="r out">({{ $rp($pl['total_expense']) }})</td></tr>
    <tr class="grand"><td>LABA (RUGI) BERSIH</td><td class="r muted">margin {{ $pl['margin'] }}%</td><td class="r">{{ $rp($pl['net']) }}</td></tr>
</table>

<h2>2. Neraca <span class="muted" style="font-size:10px">per {{ $bs['as_of']->translatedFormat('d F Y') }}</span></h2>
<table><tr><td style="width:50%; vertical-align:top">
    <table>
        <tr class="sec"><td colspan="2">ASET</td></tr>
        @foreach ($bs['assets'] as $g => $items)
            <tr><td class="b" colspan="2">{{ $g }}</td></tr>
            @foreach ($items as $i)<tr><td style="padding-left:14px">{{ $i['name'] }}</td><td class="r">{{ $rp($i['amount']) }}</td></tr>@endforeach
        @endforeach
        <tr class="grand"><td>TOTAL ASET</td><td class="r">{{ $rp($bs['total_assets']) }}</td></tr>
    </table>
</td><td style="width:50%; vertical-align:top">
    <table>
        <tr class="sec"><td colspan="2">LIABILITAS</td></tr>
        @foreach ($bs['liabilities'] as $i)<tr><td style="padding-left:14px">{{ $i['name'] }}</td><td class="r">{{ $rp($i['amount']) }}</td></tr>@endforeach
        <tr class="tot"><td>Total Liabilitas</td><td class="r">{{ $rp($bs['total_liabilities']) }}</td></tr>
        <tr class="sec"><td colspan="2">EKUITAS</td></tr>
        <tr><td style="padding-left:14px">Modal & laba ditahan</td><td class="r">{{ $rp($bs['equity']) }}</td></tr>
        <tr class="grand"><td>TOTAL LIABILITAS + EKUITAS</td><td class="r">{{ $rp($bs['total_liabilities'] + $bs['equity']) }}</td></tr>
    </table>
</td></tr></table>

<h2>3. Laporan Arus Kas</h2>
<table>
    <tr class="b"><td>Saldo kas awal periode</td><td class="r">{{ $rp($cf['opening']) }}</td></tr>
    @foreach (['operating' => 'Aktivitas Operasi', 'investing' => 'Aktivitas Investasi', 'financing' => 'Aktivitas Pendanaan'] as $k => $l)
        <tr class="sec"><td colspan="2">{{ strtoupper($l) }}</td></tr>
        @foreach ($cf['sections'][$k] as $i)<tr><td style="padding-left:16px">{{ $i['name'] }}</td><td class="r {{ $i['amount'] < 0 ? 'out' : 'in' }}">{{ $rp($i['amount']) }}</td></tr>@endforeach
        <tr class="tot"><td>Arus kas bersih {{ strtolower($l) }}</td><td class="r">{{ $rp($cf['totals'][$k]) }}</td></tr>
    @endforeach
    <tr class="tot"><td>Kenaikan (penurunan) kas</td><td class="r">{{ $rp($cf['net']) }}</td></tr>
    <tr class="grand"><td>SALDO KAS AKHIR PERIODE</td><td class="r">{{ $rp($cf['closing']) }}</td></tr>
</table>

<div class="page-break"></div>
<h2>Lampiran: Daftar Transaksi ({{ $transactions->count() }})</h2>
<table class="small">
    <tr><th>Tanggal</th><th>Deskripsi</th><th>Kategori</th><th>Rekening</th><th class="r">Jumlah</th></tr>
    @foreach ($transactions as $t)
        <tr><td>{{ $t->date->format('d/m/Y') }}</td><td>{{ $t->description }}</td><td>{{ $t->type === 'transfer' ? 'Transfer' : ($t->category->name ?? '-') }}</td><td>{{ $t->account->name }}</td>
            <td class="r {{ $t->type === 'income' ? 'in' : ($t->type === 'expense' ? 'out' : '') }}">{{ $t->type === 'expense' ? '-' : '' }}{{ $rp($t->amount) }}</td></tr>
    @endforeach
</table>
</body></html>
