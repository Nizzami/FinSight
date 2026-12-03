<x-app-layout title="Utang & Piutang" subtitle="Pantau tagihan klien, utang perusahaan, jatuh tempo & status pembayaran">
<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <x-stat label="Piutang Belum Tertagih" :value="rupiah($summary['receivable'])" tone="green" icon="📥" :hint="'Telat: '.rupiah($summary['overdue_receivable'])" />
    <x-stat label="Utang Belum Dibayar" :value="rupiah($summary['payable'])" tone="red" icon="📤" :hint="'Telat: '.rupiah($summary['overdue_payable'])" />
    <x-stat label="Posisi Bersih" :value="rupiah($summary['receivable'] - $summary['payable'])" tone="indigo" icon="⚖" hint="Piutang − utang" />
    <x-stat label="Jatuh Tempo ≤ 14 Hari" :value="$summary['upcoming']->count().' tagihan'" tone="amber" icon="⏰" :hint="rupiah($summary['upcoming']->sum('remaining'))" />
</div>

<div class="mt-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap gap-2">
        <div class="seg">
            <a href="{{ route('debts.index', ['tab' => 'receivable']) }}" class="{{ $tab === 'receivable' ? 'on' : '' }}">📥 Piutang</a>
            <a href="{{ route('debts.index', ['tab' => 'payable']) }}" class="{{ $tab === 'payable' ? 'on' : '' }}">📤 Utang</a>
        </div>
        <div class="seg">
            @foreach (['' => 'Semua', 'overdue' => 'Jatuh Tempo', 'unpaid' => 'Belum Dibayar', 'partial' => 'Sebagian', 'paid' => 'Lunas'] as $k => $l)
                <a href="{{ route('debts.index', ['tab' => $tab, 'status' => $k ?: null]) }}" class="{{ ($status ?? '') === $k ? 'on' : '' }}">{{ $l }}</a>
            @endforeach
        </div>
    </div>
    <button @click="$dispatch('open-modal', 'debt-new')" class="btn-primary">+ Catat {{ $tab === 'receivable' ? 'Piutang' : 'Utang' }}</button>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-4">
    <div class="space-y-3 xl:col-span-3">
        @forelse ($debts as $d)
            @php
                $badge = ['paid' => 'badge-green', 'overdue' => 'badge-red', 'partial' => 'badge-amber', 'unpaid' => 'badge-slate'][$d->status];
                $pct = $d->amount > 0 ? round($d->paid_amount / $d->amount * 100) : 0;
            @endphp
            <div class="card !p-4" x-data="{ open: false }">
                <div class="flex flex-wrap items-center gap-4">
                    <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl text-xs font-extrabold {{ $d->type === 'receivable' ? 'bg-emerald-500/12 text-emerald-500' : 'bg-rose-500/12 text-rose-500' }}">{{ strtoupper(substr($d->contact_name, 0, 2)) }}</div>
                    <div class="min-w-[180px] flex-1">
                        <div class="flex flex-wrap items-center gap-2"><span class="font-bold">{{ $d->contact_name }}</span><span class="{{ $badge }}">{{ $d->status_label }}</span>@if ($d->attachment_path)<a href="{{ route('attachments.show', ['type' => 'debt', 'id' => $d->id]) }}" target="_blank" class="badge-indigo">📎 Invoice</a>@endif</div>
                        <div class="muted text-xs">{{ $d->invoice_number ? $d->invoice_number.' · ' : '' }}{{ $d->description }}</div>
                        <div class="mt-2 flex items-center gap-3"><div class="progress max-w-xs"><div class="{{ $d->status === 'paid' ? 'bg-emerald-500' : 'bg-indigo-500' }}" style="width: {{ $pct }}%"></div></div><span class="muted text-[11px]">{{ $pct }}% terbayar</span></div>
                    </div>
                    <div class="text-sm">
                        <div class="muted text-[11px] uppercase">Jatuh tempo</div>
                        <div class="font-semibold">{{ $d->due_date->translatedFormat('d M Y') }}</div>
                        @if ($d->status !== 'paid')<div class="text-[11px] font-semibold {{ $d->days_to_due < 0 ? 'text-rose-500' : ($d->days_to_due <= 7 ? 'text-amber-500' : 'muted') }}">{{ $d->days_to_due < 0 ? 'telat '.abs($d->days_to_due).' hari' : ($d->days_to_due === 0 ? 'hari ini' : $d->days_to_due.' hari lagi') }}</div>@endif
                    </div>
                    <div class="w-36 text-right">
                        <div class="muted text-[11px] uppercase">Sisa</div>
                        <div class="text-lg font-extrabold">{{ rupiah($d->remaining) }}</div>
                        <div class="muted text-[11px]">dari {{ rupiah($d->amount) }}</div>
                    </div>
                    <div class="flex gap-1.5">
                        @if ($d->remaining > 0)<button @click="$dispatch('open-modal', 'pay-{{ $d->id }}')" class="btn-success btn-sm">{{ $d->type === 'receivable' ? 'Terima' : 'Bayar' }}</button>@endif
                        <button @click="open = !open" class="btn-ghost btn-sm">Riwayat</button>
                        <button @click="$dispatch('open-modal', 'debt-{{ $d->id }}')" class="btn-ghost btn-sm">✎</button>
                        <form method="POST" action="{{ route('debts.destroy', $d) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn-ghost btn-sm text-rose-500">🗑</button></form>
                    </div>
                </div>
                <div x-show="open" x-cloak class="mt-4 border-t border-theme pt-3">
                    @forelse ($d->payments as $p)
                        <div class="flex justify-between py-1.5 text-sm"><span>{{ $p->date->translatedFormat('d M Y') }} · {{ $p->account->name ?? '-' }} <span class="muted">{{ $p->notes }}</span></span><b class="amount-in">{{ rupiah($p->amount) }}</b></div>
                    @empty<div class="muted text-sm">Belum ada pembayaran.</div>@endforelse
                </div>
            </div>
            <x-modal name="pay-{{ $d->id }}" title="{{ $d->type === 'receivable' ? 'Terima Pembayaran dari' : 'Bayar Utang ke' }} {{ $d->contact_name }}">
                <form method="POST" action="{{ route('debts.pay', $d) }}" class="space-y-4">@csrf
                    <div class="card-flat p-3 text-sm">Sisa tagihan: <b>{{ rupiah($d->remaining) }}</b></div>
                    <div><label class="label">Jumlah</label><input type="number" step="any" name="amount" value="{{ $d->remaining }}" max="{{ $d->remaining }}" class="input" required></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="label">Tanggal</label><input type="date" name="date" value="{{ today()->toDateString() }}" class="input" required></div>
                        <div><label class="label">{{ $d->type === 'receivable' ? 'Masuk ke' : 'Dibayar dari' }}</label><select name="account_id" class="input">@foreach ($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select></div>
                    </div>
                    <div><label class="label">Catatan</label><input name="notes" class="input"></div>
                    <p class="muted text-xs">Transaksi {{ $d->type === 'receivable' ? 'pemasukan' : 'pengeluaran' }} akan dibuat otomatis di rekening terpilih.</p>
                    <button class="btn-success w-full">Simpan Pembayaran</button>
                </form>
            </x-modal>
            <x-modal name="debt-{{ $d->id }}" title="Edit {{ $d->type_label }}">
                <form method="POST" action="{{ route('debts.update', $d) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('debts._form', ['d' => $d])<button class="btn-primary mt-5 w-full">Simpan</button></form>
            </x-modal>
        @empty
            <div class="card py-16 text-center"><div class="text-4xl">🤝</div><div class="mt-2 font-semibold">Tidak ada data</div></div>
        @endforelse
    </div>
    <div class="card h-fit">
        <div class="card-title">Aging {{ $tab === 'receivable' ? 'Piutang' : 'Utang' }}</div>
        <div class="muted text-xs">Umur tagihan berdasarkan keterlambatan</div>
        <div class="mt-4 h-56"><canvas id="aging"></canvas></div>
        <div class="mt-4 space-y-2 text-sm">
            @foreach ($aging as $k => $v)<div class="flex justify-between"><span class="muted">{{ $k }}</span><b>{{ rupiah($v, true) }}</b></div>@endforeach
        </div>
    </div>
</div>

<x-modal name="debt-new" title="Catat Utang / Piutang">
    <form method="POST" action="{{ route('debts.store') }}" enctype="multipart/form-data">@csrf @include('debts._form')<button class="btn-primary mt-5 w-full">Simpan</button></form>
</x-modal>

@push('scripts')
<script type="module">
    const a = @json($aging);
    makeChart(document.getElementById('aging'), () => ({
        type: 'bar',
        data: { labels: Object.keys(a), datasets: [{ label: 'Nilai', data: Object.values(a), backgroundColor: ['#10b981', '#f59e0b', '#f97316', '#ef4444', '#991b1b'], borderRadius: 8 }] },
        options: { indexAxis: 'y', maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: moneyAxis, y: { grid: { display: false } } } },
    }));
</script>
@endpush
</x-app-layout>
