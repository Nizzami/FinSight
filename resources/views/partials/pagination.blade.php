@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3 text-sm">
        <div class="muted text-xs">Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}</div>
        <div class="seg">
            @if ($paginator->onFirstPage())<span class="px-3 py-1.5 text-xs opacity-40">‹</span>@else<a href="{{ $paginator->previousPageUrl() }}">‹</a>@endif
            @foreach ($elements as $element)
                @if (is_string($element))<span class="px-2 py-1.5 text-xs opacity-50">…</span>@endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <a href="{{ $url }}" class="{{ $page == $paginator->currentPage() ? 'on' : '' }}">{{ $page }}</a>
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">›</a>@else<span class="px-3 py-1.5 text-xs opacity-40">›</span>@endif
        </div>
    </nav>
@endif
