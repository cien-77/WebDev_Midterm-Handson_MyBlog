@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="custom-pagination" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="page-box disabled" aria-disabled="true">&lt;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="page-box" aria-label="Previous">&lt;</a>
        @endif

        @for ($page = 1; $page <= $paginator->lastPage(); $page++)
            @if ($page == $paginator->currentPage())
                <span class="page-box active" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}" class="page-box">{{ $page }}</a>
            @endif
        @endfor

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="page-box" aria-label="Next">&gt;</a>
        @else
            <span class="page-box disabled" aria-disabled="true">&gt;</span>
        @endif
    </nav>
@endif
