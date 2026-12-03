@php
    use App\Services\Period;
    $shift = function (int $dir) use ($period) {
        $d = $period->start->copy();
        $d = match ($period->type) { 'daily' => $d->addDays($dir), 'weekly' => $d->addWeeks($dir), 'yearly' => $d->addYears($dir), default => $d->addMonthsNoOverflow($dir) };
        return request()->fullUrlWithQuery(['period' => $period->type, 'date' => $d->toDateString(), 'start' => null, 'end' => null, 'page' => null]);
    };
@endphp
<div x-data="{ custom: {{ $period->type === 'custom' ? 'true' : 'false' }} }" class="flex flex-wrap items-center gap-2">
    <div class="seg">
        @foreach (Period::OPTIONS as $k => $label)
            @if ($k === 'custom')
                <button type="button" @click="custom = !custom" class="{{ $period->type === 'custom' ? 'on' : '' }}">{{ $label }}</button>
            @else
                <a href="{{ request()->fullUrlWithQuery(['period' => $k, 'date' => null, 'start' => null, 'end' => null, 'page' => null]) }}" class="{{ $period->type === $k ? 'on' : '' }}">{{ $label }}</a>
            @endif
        @endforeach
    </div>
    @if ($period->type !== 'custom')
        <div class="seg items-center">
            <a href="{{ $shift(-1) }}" title="Sebelumnya">‹</a>
            <span class="px-2 text-xs font-semibold">{{ $period->label() }}</span>
            <a href="{{ $shift(1) }}" title="Berikutnya">›</a>
        </div>
    @else
        <span class="badge-indigo !py-1.5">{{ $period->label() }}</span>
    @endif
    <form x-show="custom" x-cloak method="GET" class="flex flex-wrap items-center gap-2">
        @foreach (request()->except(['period', 'start', 'end', 'date', 'page']) as $k => $v)
            @if (is_string($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
        @endforeach
        <input type="hidden" name="period" value="custom">
        <input type="date" name="start" value="{{ $period->start->toDateString() }}" class="input !w-auto !py-1.5 text-xs">
        <span class="muted text-xs">s/d</span>
        <input type="date" name="end" value="{{ $period->end->toDateString() }}" class="input !w-auto !py-1.5 text-xs">
        <button class="btn-primary btn-sm">Terapkan</button>
    </form>
</div>
