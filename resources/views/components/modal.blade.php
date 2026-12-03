@props(['name', 'title', 'width' => 'max-w-lg'])
<div x-data="{ open: false }" x-on:open-modal.window="if ($event.detail === '{{ $name }}' || $event.detail?.name === '{{ $name }}') open = true" x-on:close-modal.window="open = false" x-on:keydown.escape.window="open = false" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm" @click="open = false"></div>
    <div class="flex min-h-full items-end justify-center p-4 sm:items-center">
        <div x-show="open" x-transition class="card relative w-full {{ $width }} !p-0">
            <div class="flex items-center justify-between border-b border-theme px-6 py-4">
                <h3 class="text-base font-bold">{{ $title }}</h3>
                <button type="button" @click="open = false" class="muted rounded-lg p-1 hover:bg-slate-500/10">✕</button>
            </div>
            <div class="px-6 py-5">{{ $slot }}</div>
        </div>
    </div>
</div>
