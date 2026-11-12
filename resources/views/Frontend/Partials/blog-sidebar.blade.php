@php $bs = cms('global.blog'); @endphp
<div class="rts-sidebar">
    <!-- search -->
    <div class="rts-single-widget search-widget">
        <form action="{{ route('blog') }}" method="GET">
            <input type="text" name="s" id="search" value="{{ request('s') }}" placeholder="{{ $bs['search_placeholder'] }}" required>
            <button type="submit" aria-label="Search"><i class="fa-regular fa-search"></i></button>
        </form>
    </div>
    @if ($sidebar['categories']->isNotEmpty())
        <div class="rts-single-widget category-widget">
            <h4 class="widget-title">{{ $bs['categories_title'] }}</h4>
            <ul class="list-unstyled cat__counter">
                @foreach ($sidebar['categories'] as $cat)
                    <li class="single-cat">
                        <a href="{{ route('blog', ['category' => $cat->category]) }}">{{ $cat->category }} ({{ $cat->total }}) <span><i class="fa-regular fa-arrow-right"></i></span></a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    @if ($sidebar['recent']->isNotEmpty())
        <div class="rts-single-widget recentpost-widget">
            <h4 class="widget-title">{{ $bs['recent_title'] }}</h4>
            <div class="recent-posts">
                @foreach ($sidebar['recent'] as $recent)
                    <div class="single-post">
                        <div class="thumb">
                            <img src="{{ $recent->imageUrl() }}" alt="" height="85" width="85" style="object-fit:cover">
                        </div>
                        <div class="meta">
                            <span class="published"><i class="fa-regular fa-clock"></i> {{ $recent->published_at?->format('d M, Y') }}</span>
                            <h6 class="title"><a href="{{ $recent->url() }}">{{ $recent->title }}</a></h6>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    @if ($sidebar['tags']->isNotEmpty())
        <div class="rts-single-widget tags-widget">
            <h4 class="widget-title">{{ $bs['tags_title'] }}</h4>
            <div class="popular-tags">
                <ul class="list-unstyled tags-style">
                    @foreach ($sidebar['tags'] as $tag)
                        <li class="tags"><a href="{{ route('blog', ['tag' => $tag]) }}">{{ $tag }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
