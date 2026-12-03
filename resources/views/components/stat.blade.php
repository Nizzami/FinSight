@props(['label', 'value', 'change' => null, 'invert' => false, 'icon' => '', 'tone' => 'indigo', 'hint' => null])
@php
    $tones = ['indigo' => 'bg-indigo-500/12 text-indigo-500', 'green' => 'bg-emerald-500/12 text-emerald-500', 'red' => 'bg-rose-500/12 text-rose-500', 'amber' => 'bg-amber-500/15 text-amber-500', 'cyan' => 'bg-cyan-500/12 text-cyan-500', 'violet' => 'bg-violet-500/12 text-violet-500'];
    $good = $change === null ? null : ($invert ? $change <= 0 : $change >= 0);
@endphp
<div {{ $attributes->merge(['class' => 'card animate-in']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <div class="muted text-xs font-semibold uppercase tracking-wider">{{ $label }}</div>
            <div class="mt-2 truncate text-xl font-extrabold tracking-tight 2xl:text-2xl">{{ $value }}</div>
        </div>
        <div class="stat-icon {{ $tones[$tone] ?? $tones['indigo'] }}">{!! $icon !!}</div>
    </div>
    <div class="mt-3 flex items-center gap-2 text-xs">
        @if ($change !== null)
            <span class="{{ $good ? 'badge-green' : 'badge-red' }}">{{ $change >= 0 ? '▲' : '▼' }} {{ number_format(abs($change), 1, ',', '.') }}%</span>
            <span class="muted">vs periode lalu</span>
        @elseif ($hint)
            <span class="muted">{{ $hint }}</span>
        @else
            <span class="muted">—</span>
        @endif
    </div>
</div>
