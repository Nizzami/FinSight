<?php

namespace App\Http\Controllers;

use App\Services\Period;
use App\Services\ReportExporter;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = Period::fromRequest($request);
        $rs = new ReportService($request->user());
        $tab = in_array($request->tab, ['pl', 'bs', 'cf']) ? $request->tab : 'pl';

        return view('reports.index', [
            'period' => $period, 'tab' => $tab,
            'pl' => $rs->profitLoss($period->start, $period->end),
            'bs' => $rs->balanceSheet($period->end->isFuture() ? now() : $period->end),
            'cf' => $rs->cashFlow($period->start, $period->end),
        ]);
    }

    public function export(Request $request, string $format, ReportExporter $exporter)
    {
        abort_unless(in_array($format, ['pdf', 'xlsx']), 404);
        $period = Period::fromRequest($request);
        $rs = new ReportService($request->user());
        $data = [
            'period' => $period, 'user' => $request->user(),
            'pl' => $rs->profitLoss($period->start, $period->end),
            'bs' => $rs->balanceSheet($period->end->isFuture() ? now() : $period->end),
            'cf' => $rs->cashFlow($period->start, $period->end),
            'transactions' => $request->user()->transactions()->with(['category', 'account'])->between($period->start, $period->end)->orderBy('date')->get(),
        ];
        $name = 'laporan-keuangan-'.$period->start->format('Ymd').'-'.$period->end->format('Ymd');

        if ($format === 'pdf') {
            return $exporter->pdf('reports.pdf', $data, "{$name}.pdf");
        }

        $pl = $data['pl'];
        $plRows = [['PENDAPATAN', '', '']];
        foreach ($pl['income'] as $r) { $plRows[] = ['   '.$r['name'], $r['total'], $r['percent'] / 100]; }
        $plRows[] = ['TOTAL PENDAPATAN', $pl['total_income'], ''];
        $plRows[] = ['', '', ''];
        $plRows[] = ['BEBAN', '', ''];
        foreach ($pl['expense'] as $r) { $plRows[] = ['   '.$r['name'], $r['total'], $r['percent'] / 100]; }
        $plRows[] = ['TOTAL BEBAN', $pl['total_expense'], ''];
        $plRows[] = ['', '', ''];
        $plRows[] = ['TOTAL LABA (RUGI) BERSIH', $pl['net'], $pl['margin'] / 100];

        $bs = $data['bs'];
        $bsRows = [['ASET', '']];
        foreach ($bs['assets'] as $group => $items) {
            $bsRows[] = ['  '.$group, ''];
            foreach ($items as $i) { $bsRows[] = ['     '.$i['name'], $i['amount']]; }
        }
        $bsRows[] = ['TOTAL ASET', $bs['total_assets']];
        $bsRows[] = ['', ''];
        $bsRows[] = ['LIABILITAS', ''];
        foreach ($bs['liabilities'] as $i) { $bsRows[] = ['     '.$i['name'], $i['amount']]; }
        $bsRows[] = ['TOTAL LIABILITAS', $bs['total_liabilities']];
        $bsRows[] = ['TOTAL EKUITAS', $bs['equity']];

        $cf = $data['cf'];
        $labels = ['operating' => 'Aktivitas Operasi', 'investing' => 'Aktivitas Investasi', 'financing' => 'Aktivitas Pendanaan'];
        $cfRows = [['Saldo kas awal', $cf['opening']]];
        foreach ($labels as $k => $label) {
            $cfRows[] = [strtoupper($label), ''];
            foreach ($cf['sections'][$k] as $i) { $cfRows[] = ['     '.$i['name'], $i['amount']]; }
            $cfRows[] = ['TOTAL Arus kas bersih '.strtolower($label), $cf['totals'][$k]];
        }
        $cfRows[] = ['TOTAL Kenaikan (penurunan) kas', $cf['net']];
        $cfRows[] = ['TOTAL Saldo kas akhir', $cf['closing']];

        $txRows = $data['transactions']->map(fn ($t) => [$t->date->format('d/m/Y'), $t->description, $t->category->name ?? '-', $t->account->name, $t->payment_method_label, $t->type === 'expense' ? -$t->amount : ($t->type === 'income' ? $t->amount : 0)])->all();

        return $exporter->excel([
            'Laba Rugi' => ['headers' => ['Keterangan', 'Jumlah', '% Porsi'], 'rows' => $plRows, 'money' => ['B']],
            'Neraca' => ['headers' => ['Akun', 'Jumlah'], 'rows' => $bsRows, 'money' => ['B']],
            'Arus Kas' => ['headers' => ['Keterangan', 'Jumlah'], 'rows' => $cfRows, 'money' => ['B']],
            'Transaksi' => ['headers' => ['Tanggal', 'Deskripsi', 'Kategori', 'Rekening', 'Metode', 'Jumlah'], 'rows' => $txRows, 'money' => ['F']],
        ], "{$name}.xlsx", 'Laporan Keuangan '.$period->label());
    }
}
