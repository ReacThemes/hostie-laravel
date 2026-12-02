@extends('Frontend.Layouts.app')
@section('title', cms('blogGrid.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg">
        <div class="container">
            <div class="row">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content blog__banner">
                        <span class="starting__price">{{ cms('blogGrid.header_area.t1') }} </span>
                        <h1 class="banner-title">
                            {{ cms('blogGrid.header_area.t2') }}
                        </h1>
                        <p class="slogan">{{ cms('blogGrid.header_area.t3') }}</p>
                        <div class="hosting-action">
                            <a href="#" class="btn__two secondary__bg secondary__color">{{ cms('blogGrid.header_area.t4') }} <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image blog">
                        <img src="{{ cms_img(cms('blogGrid.header_area.i5')) }}" alt="">
                        <img class="shape one left-right" src="{{ cms_img(cms('blogGrid.header_area.i6')) }}" alt="">
                        <img class="shape two show-hide" src="{{ cms_img(cms('blogGrid.header_area.i7')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- HOSTIE LATEST BLOG -->
    <section class="rts-blog-area blog-area-six inner pt--120">
        <div class="container">
            @include('Frontend.Partials.blog-filter-note')
            <div class="section-inner">
                <div class="row">
                    @forelse ($posts as $post)
                        <div class="col-lg-6">
                            <div class="blog-wrapper">
                                <div class="image image--cover">
                                    <a href="{{ $post->url() }}"><img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}"></a>
                                </div>
                                <div class="content">
                                    <p class="blog-meta">
                                        @if ($post->category)<span class="category">{{ $post->category }}</span><span class="round"></span>@endif
                                        <span class="date">{{ $post->published_at?->format('d M, Y') }}</span>
                                    </p>
                                    <h3 class="blog-title animated fadeIn"><a href="{{ $post->url() }}">{{ $post->title }}</a></h3>
                                    <p class="desc">{{ $post->summary(18) }}</p>
                                    <a href="{{ $post->url() }}" class="read-more-btn">{{ cms('global.blog.read_more') }} <i class="fa-solid fa-angle-right"></i></a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center"><p>{{ cms('global.blog.empty_text') }}</p></div>
                    @endforelse
                </div>
            </div>
            @include('Frontend.Partials.pagination', ['paginator' => $posts])
        </div>
    </section>
    <!-- HOSTIE LATEST BLOG END -->

    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerTwo')
    <!-- FOOTER AREA END -->
@endsection