@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center gap-2" dir="rtl">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-surface-container-low text-secondary opacity-50 cursor-not-allowed font-bold text-lg" aria-hidden="true">&gt;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="w-10 h-10 flex items-center justify-center rounded-xl bg-surface-container-low text-tertiary hover:bg-surface-container-high transition-colors font-bold text-lg">&gt;</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="w-10 h-10 flex items-center justify-center text-secondary font-bold">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-primary text-white shadow-md font-bold text-lg" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high transition-colors font-bold text-lg">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="w-10 h-10 flex items-center justify-center rounded-xl bg-surface-container-low text-tertiary hover:bg-surface-container-high transition-colors font-bold text-lg">&lt;</a>
        @else
            <span class="w-10 h-10 flex items-center justify-center rounded-xl bg-surface-container-low text-secondary opacity-50 cursor-not-allowed font-bold text-lg" aria-hidden="true">&lt;</span>
        @endif
    </nav>
@endif
