@if ($paginator->hasPages())
    <nav class="pager" role="navigation" aria-label="pagination">
        @if ($paginator->onFirstPage())
            <span class="is-disabled" aria-hidden="true">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="previous">‹</a>
        @endif

        @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span class="is-current" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="next">›</a>
        @else
            <span class="is-disabled" aria-hidden="true">›</span>
        @endif
    </nav>
@endif
