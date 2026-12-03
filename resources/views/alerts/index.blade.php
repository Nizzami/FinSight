<x-app-layout title="Notifikasi" subtitle="Financial alert: anggaran, jatuh tempo, saldo rendah, anomali & tagihan rutin">
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="seg">
        @foreach (['' => 'Semua', 'budget' => 'Anggaran', 'due' => 'Jatuh Tempo', 'anomaly' => 'Anomali', 'low_balance' => 'Saldo', 'recurring' => 'Rutin'] as $k => $l)
            <a href="{{ route('alerts.index', ['type' => $k ?: null]) }}" class="{{ request('type', '') === $k ? 'on' : '' }}">{{ $l }}</a>
        @endforeach
    </div>
    <div class="flex gap-2">
        <form method="POST" action="{{ route('assistant.scan') }}">@csrf<button class="btn-ghost">🔍 Periksa sekarang</button></form>
        <form method="POST" action="{{ route('alerts.readAll') }}">@csrf<button class="btn-ghost">✓ Tandai semua dibaca</button></form>
    </div>
</div>
<div class="card !p-0 divide-theme">
    @forelse ($alerts as $a)
        @php $st = ['danger' => ['bg-rose-500/12 text-rose-500', '🚨'], 'warning' => ['bg-amber-500/15 text-amber-500', '⚠️'], 'info' => ['bg-sky-500/12 text-sky-500', 'ℹ️']][$a->level] ?? ['bg-slate-500/10', '•']; @endphp
        <div class="flex items-start gap-4 px-5 py-4 {{ $a->read_at ? 'opacity-60' : '' }}">
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl {{ $st[0] }}">{{ $st[1] }}</div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2"><span class="font-semibold">{{ $a->title }}</span>@unless ($a->read_at)<span class="h-2 w-2 rounded-full bg-indigo-500"></span>@endunless</div>
                <div class="muted text-sm">{{ $a->message }}</div>
                <div class="muted mt-1 text-[11px]">{{ $a->created_at->translatedFormat('d M Y H:i') }} · {{ $a->created_at->diffForHumans() }}</div>
            </div>
            <div class="flex gap-1">
                @if ($a->link)<a href="{{ route('alerts.read', $a) }}" class="btn-ghost btn-sm">Buka</a>@endif
                <form method="POST" action="{{ route('alerts.destroy', $a) }}">@csrf @method('DELETE')<button class="btn-ghost btn-sm">✕</button></form>
            </div>
        </div>
    @empty
        <div class="py-16 text-center"><div class="text-4xl">🔔</div><div class="mt-2 font-semibold">Tidak ada notifikasi</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $alerts->links() }}</div>
</x-app-layout>
