<table class="w-full text-sm">
    <tr><td colspan="3" class="pb-2 pt-1 text-xs font-bold uppercase tracking-wider text-emerald-600">Pendapatan</td></tr>
    @foreach ($pl['income'] as $r)<tr><td class="py-1.5 pl-4">{{ $r['name'] }}</td><td class="muted py-1.5 text-right text-xs">{{ $r['percent'] }}%</td><td class="py-1.5 text-right">{{ rupiah($r['total']) }}</td></tr>@endforeach
    <tr class="border-t border-theme font-bold"><td class="py-2">Total Pendapatan</td><td></td><td class="amount-in py-2 text-right">{{ rupiah($pl['total_income']) }}</td></tr>
    <tr><td colspan="3" class="pb-2 pt-5 text-xs font-bold uppercase tracking-wider text-rose-600">Beban</td></tr>
    @foreach ($pl['expense'] as $r)<tr><td class="py-1.5 pl-4">{{ $r['name'] }}</td><td class="muted py-1.5 text-right text-xs">{{ $r['percent'] }}%</td><td class="py-1.5 text-right">({{ rupiah($r['total']) }})</td></tr>@endforeach
    <tr class="border-t border-theme font-bold"><td class="py-2">Total Beban</td><td></td><td class="amount-out py-2 text-right">({{ rupiah($pl['total_expense']) }})</td></tr>
    <tr class="border-t-2 border-theme text-base font-extrabold"><td class="py-3">Laba (Rugi) Bersih</td><td class="muted text-right text-xs">margin {{ $pl['margin'] }}%</td><td class="py-3 text-right {{ $pl['net'] >= 0 ? 'amount-in' : 'amount-out' }}">{{ rupiah($pl['net']) }}</td></tr>
</table>
