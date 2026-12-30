@if ($paginator->hasPages())
    <nav class="pagination-bar" role="navigation" aria-label="Pagination Navigation">
        <div style="font-size:0.86rem; color:var(--muted);">
            Showing <strong>{{ $paginator->firstItem() }}</strong> to <strong>{{ $paginator->lastItem() }}</strong>
            of <strong>{{ $paginator->total() }}</strong> classes
        </div>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-btn disabled" aria-disabled="true">&laquo; Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="page-btn" rel="prev">&laquo; Prev</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="page-btn disabled" aria-disabled="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-btn active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="page-btn" rel="next">Next &raquo;</a>
            @else
                <span class="page-btn disabled" aria-disabled="true">Next &raquo;</span>
            @endif
        </div>
    </nav>
@endif
