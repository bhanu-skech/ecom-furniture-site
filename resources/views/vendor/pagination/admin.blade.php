@if ($paginator->total() > 0)
<nav class="admin-pagination" aria-label="Pagination">
    @if ($paginator->hasPages())
    <ul class="admin-pagination__list">
        @if ($paginator->onFirstPage())
        <li><span class="admin-pagination__btn is-disabled" aria-disabled="true"><i class="bi bi-chevron-left"></i></span></li>
        @else
        <li><a class="admin-pagination__btn" href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="bi bi-chevron-left"></i></a></li>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
            <li><span class="admin-pagination__dots">{{ $element }}</span></li>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                    <li><span class="admin-pagination__btn is-active">{{ $page }}</span></li>
                    @else
                    <li><a class="admin-pagination__btn" href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
        <li><a class="admin-pagination__btn" href="{{ $paginator->nextPageUrl() }}" rel="next"><i class="bi bi-chevron-right"></i></a></li>
        @else
        <li><span class="admin-pagination__btn is-disabled" aria-disabled="true"><i class="bi bi-chevron-right"></i></span></li>
        @endif
    </ul>
    @endif
    <p class="admin-pagination__info">
        Showing {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} of {{ $paginator->total() }}
    </p>
</nav>
@endif
