<x-app-layout title="Transaksi Berulang" subtitle="Tagihan & pemasukan rutin dicatat otomatis sesuai jadwal">
<div class="grid gap-5 sm:grid-cols-3">
    <x-stat label="Biaya Rutin / Bulan" :value="rupiah($monthlyExpense)" tone="red" icon="🔁" :hint="$items->where('is_active', true)->where('type', 'expense')->count().' jadwal aktif'" />
    <x-stat label="Pemasukan Rutin / Bulan" :value="rupiah($monthlyIncome)" tone="green" icon="💼" :hint="$items->where('is_active', true)->where('type', 'income')->count().' jadwal aktif'" />
    <div class="card flex flex-col justify-center gap-2">
        <button @click="$dispatch('open-modal', 'rec-new')" class="btn-primary">+ Jadwal Baru</button>
        <form method="POST" action="{{ route('recurring.run') }}">@csrf<button class="btn-ghost w-full">⚡ Proses jatuh tempo sekarang</button></form>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <div class="card !p-0 xl:col-span-2">
        <div class="overflow-x-auto">
            <table class="table">
                <thead><tr><th>Jadwal</th><th>Frekuensi</th><th>Berikutnya</th><th class="text-right">Jumlah</th><th></th></tr></thead>
                <tbody>
                @foreach ($items as $r)
                    <tr class="{{ $r->is_active ? '' : 'opacity-50' }}">
                        <td><div class="flex items-center gap-3"><div class="grid h-9 w-9 place-items-center rounded-xl" style="background: {{ $r->category->color ?? '#94a3b8' }}1f">{{ $r->category->icon ?? '🔁' }}</div>
                            <div><div class="font-semibold">{{ $r->description }}</div><div class="muted text-xs">{{ $r->category->name ?? '-' }} · {{ $r->account->name }}</div></div></div></td>
                        <td><span class="badge-indigo">{{ $r->schedule_label }}</span></td>
                        <td class="text-sm">{{ $r->is_active ? $r->next_run_date->translatedFormat('d M Y') : 'Dijeda' }}<div class="muted text-[11px]">{{ $r->last_run_at ? 'terakhir '.$r->last_run_at->diffForHumans() : 'belum pernah' }}</div></td>
                        <td class="text-right font-bold {{ $r->type === 'income' ? 'amount-in' : 'amount-out' }}">{{ rupiah($r->amount) }}</td>
                        <td class="whitespace-nowrap text-right">
                            <form method="POST" action="{{ route('recurring.toggle', $r) }}" class="inline">@csrf @method('PATCH')<button class="btn-ghost btn-sm" title="{{ $r->is_active ? 'Jeda' : 'Aktifkan' }}">{{ $r->is_active ? '⏸' : '▶' }}</button></form>
                            <button @click="$dispatch('open-modal', 'rec-{{ $r->id }}')" class="btn-ghost btn-sm">✎</button>
                            <form method="POST" action="{{ route('recurring.destroy', $r) }}" class="inline" onsubmit="return confirm('Hapus jadwal?')">@csrf @method('DELETE')<button class="btn-ghost btn-sm text-rose-500">🗑</button></form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-title">📅 30 Hari ke Depan</div>
        <div class="muted text-xs">Total keluar {{ rupiah($upcoming->where('r.type', 'expense')->sum('r.amount')) }}</div>
        <div class="mt-4 max-h-[480px] space-y-1 overflow-y-auto scrollbar-thin">
            @foreach ($upcoming as $u)
                <div class="flex items-center gap-3 rounded-xl px-2 py-2 hover:bg-slate-500/5">
                    <div class="w-11 shrink-0 rounded-lg bg-indigo-500/10 py-1 text-center"><div class="text-[10px] font-semibold uppercase text-indigo-500">{{ $u['date']->translatedFormat('M') }}</div><div class="text-sm font-extrabold">{{ $u['date']->day }}</div></div>
                    <div class="min-w-0 flex-1 truncate text-sm">{{ $u['r']->description }}</div>
                    <div class="text-sm font-bold {{ $u['r']->type === 'income' ? 'amount-in' : 'amount-out' }}">{{ rupiah($u['r']->amount, true) }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@foreach ($items as $r)
    <x-modal name="rec-{{ $r->id }}" title="Edit Jadwal" width="max-w-xl"><form method="POST" action="{{ route('recurring.update', $r) }}">@csrf @method('PUT') <input type="hidden" name="is_active" value="{{ $r->is_active ? 1 : 0 }}"> @include('recurring._form', ['r' => $r])<button class="btn-primary mt-5 w-full">Simpan</button></form></x-modal>
@endforeach
<x-modal name="rec-new" title="Transaksi Berulang Baru" width="max-w-xl"><form method="POST" action="{{ route('recurring.store') }}">@csrf @include('recurring._form')<button class="btn-primary mt-5 w-full">Buat Jadwal</button></form></x-modal>
</x-app-layout>
