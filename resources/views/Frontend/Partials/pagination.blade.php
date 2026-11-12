@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
    @endphp
    <div class="blog-pagination-area">
        <ul>
            @if (! $paginator->onFirstPage())
                <li><a href="{{ $paginator->previousPageUrl() }}" aria-label="Previous"><i class="fa-regular fa-chevron-left"></i></a></li>
            @endif
            @if ($current > 3)
                <li><a href="{{ $paginator->url(1) }}">1</a></li>
                @if ($current > 4)<li>...</li>@endif
            @endif
            @foreach (range(max(1, $current - 2), min($last, $current + 2)) as $page)
                <li><a class="{{ $page === $current ? 'active' : '' }}" href="{{ $paginator->url($page) }}">{{ $page }}</a></li>
            @endforeach
            @if ($current < $last - 2)
                @if ($current < $last - 3)<li>...</li>@endif
                <li><a href="{{ $paginator->url($last) }}">{{ $last }}</a></li>
            @endif
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" aria-label="Next"><i class="fa-regular fa-chevron-right"></i></a></li>
            @endif
        </ul>
    </div>
@endif
