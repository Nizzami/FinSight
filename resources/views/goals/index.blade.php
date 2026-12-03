<x-app-layout title="Target Keuangan" subtitle="Tabungan, dana darurat, investasi & target profit bisnis">
@php $overall = $totalTarget > 0 ? round($totalProgress / $totalTarget * 100, 1) : 0; @endphp
<div class="mb-5 grid gap-5 lg:grid-cols-3">
    <div class="glow relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-600 p-6 text-white shadow-xl shadow-emerald-500/20 lg:col-span-2">
        <div class="text-sm text-emerald-50">Total progres seluruh target dana</div>
        <div class="mt-2 text-4xl font-extrabold">{{ rupiah($totalProgress) }} <span class="text-lg font-semibold text-emerald-100">/ {{ rupiah($totalTarget) }}</span></div>
        <div class="mt-4 h-3 overflow-hidden rounded-full bg-white/25"><div class="h-full rounded-full bg-white" style="width: {{ min(100, $overall) }}%"></div></div>
        <div class="mt-2 text-sm text-emerald-50">{{ $overall }}% tercapai · {{ $goals->count() }} target aktif</div>
    </div>
    <div class="card flex flex-col justify-center gap-3">
        <button @click="$dispatch('open-modal', 'goal-new')" class="btn-primary !py-3">+ Target Baru</button>
        <p class="muted text-center text-xs">Hubungkan target ke rekening (mis. reksa dana) agar progres ter-update otomatis dari saldo.</p>
    </div>
</div>

<div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    @foreach ($goals as $g)
        @php $pct = $g->percent(); $prog = $g->progressAmount(); $need = $g->monthlyNeeded(); $circ = 2 * pi() * 40; @endphp
        <div class="card">
            <div class="flex items-start gap-4">
                <div class="relative h-24 w-24 shrink-0">
                    <svg viewBox="0 0 100 100" class="h-full w-full -rotate-90"><circle cx="50" cy="50" r="40" fill="none" stroke="currentColor" class="text-slate-500/15" stroke-width="9"/>
                        <circle cx="50" cy="50" r="40" fill="none" stroke="{{ $g->color }}" stroke-width="9" stroke-linecap="round" stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $circ * (1 - $pct / 100) }}"/></svg>
                    <div class="absolute inset-0 grid place-items-center"><div class="text-center"><div class="text-xl">{{ $g->icon }}</div><div class="text-xs font-extrabold">{{ $pct }}%</div></div></div>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="badge-slate">{{ $g->type_label }}</span>
                    <div class="mt-1.5 font-bold leading-tight">{{ $g->name }}</div>
                    <div class="mt-1 text-lg font-extrabold">{{ rupiah($prog, true) }} <span class="muted text-xs font-medium">/ {{ rupiah($g->target_amount, true) }}</span></div>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-2 text-xs">
                <div class="card-flat p-2.5"><div class="muted">Tenggat</div><div class="font-semibold">{{ $g->deadline ? $g->deadline->translatedFormat('d M Y') : '—' }}</div></div>
                <div class="card-flat p-2.5"><div class="muted">Perlu / bulan</div><div class="font-semibold">{{ $need !== null ? rupiah($need, true) : ($pct >= 100 ? 'Tercapai 🎉' : '—') }}</div></div>
            </div>
            <div class="muted mt-2 text-[11px]">{{ $g->type === 'profit' ? '⚡ Otomatis dari laba bersih '.now()->year : ($g->account ? '🔗 Terhubung ke '.$g->account->name : '✍ Dilacak manual') }}</div>
            <div class="mt-4 flex gap-2 border-t border-theme pt-3">
                @if ($g->type !== 'profit' && ! $g->account)<button @click="$dispatch('open-modal', 'contrib-{{ $g->id }}')" class="btn-success btn-sm flex-1">+ Setor</button>@endif
                <button @click="$dispatch('open-modal', 'goal-{{ $g->id }}')" class="btn-ghost btn-sm flex-1">Edit</button>
                <form method="POST" action="{{ route('goals.destroy', $g) }}" onsubmit="return confirm('Hapus target?')">@csrf @method('DELETE')<button class="btn-ghost btn-sm text-rose-500">🗑</button></form>
            </div>
        </div>
        <x-modal name="goal-{{ $g->id }}" title="Edit Target"><form method="POST" action="{{ route('goals.update', $g) }}">@csrf @method('PUT') @include('goals._form', ['g' => $g])<button class="btn-primary mt-5 w-full">Simpan</button></form></x-modal>
        <x-modal name="contrib-{{ $g->id }}" title="Setor ke {{ $g->name }}">
            <form method="POST" action="{{ route('goals.contribute', $g) }}" class="space-y-4">@csrf
                <div><label class="label">Jumlah (negatif untuk menarik)</label><input type="number" step="any" name="amount" class="input" required></div>
                <button class="btn-success w-full">Simpan</button>
            </form>
        </x-modal>
    @endforeach
</div>

<x-modal name="goal-new" title="Target Keuangan Baru" width="max-w-xl"><form method="POST" action="{{ route('goals.store') }}">@csrf @include('goals._form')<button class="btn-primary mt-5 w-full">Buat Target</button></form></x-modal>
</x-app-layout>
