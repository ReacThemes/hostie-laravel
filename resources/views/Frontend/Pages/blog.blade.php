@extends('Frontend.Layouts.app')
@section('title', cms('blog.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content blog__banner">
                        <span class="starting__price">{{ cms('blog.header_area.t1') }} </span>
                        <h1 class="banner-title">
                            {{ cms('blog.header_area.t2') }}
                        </h1>
                        <p class="slogan">{{ cms('blog.header_area.t3') }}</p>
                        <div class="hosting-action">
                            <a href="{{ cms_url(cms('blog.header_area.l4')) }}" class="btn__two secondary__bg secondary__color">{{ cms('blog.header_area.t5') }} <i class="fa-regular fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image blog">
                        <img src="{{ cms_img(cms('blog.header_area.i6')) }}" alt="">
                        <img class="shape one left-right" src="{{ cms_img(cms('blog.header_area.i7')) }}" alt="">
                        <img class="shape two show-hide" src="{{ cms_img(cms('blog.header_area.i8')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- BLOG -->
    <section class="rts-blog pt-120">
        <div class="container">
            @include('Frontend.Partials.blog-filter-note')
            <div class="row justify-content-sm-center justify-content-md-start g-30">
                @forelse ($posts as $post)
                    <div class="col-lg-4 col-md-6 col-sm-10">
                        <div class="rts-blog__single">
                            <a href="{{ $post->url() }}">
                                <img class="blog__thumb" src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
                            </a>
                            <div class="rts-blog__single--meta">
                                <div class="cat__date">
                                    @if ($post->category)<a href="{{ route('blog', ['category' => $post->category]) }}" class="cat">{{ $post->category }}</a>@endif
                                    <span class="date">{{ $post->published_at?->format('d M, Y') }}</span>
                                </div>
                                <a href="{{ $post->url() }}" class="title">{{ $post->title }}</a>
                                <div class="rts-blog__single--author">
                                    <div class="author">
                                        <img src="{{ $post->authorImageUrl() }}" alt="">
                                    </div>
                                    <div class="author__content">
                                        <a href="#">{{ $post->author_name }}</a>
                                        <span>{{ $post->author_role }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center"><p>{{ cms('global.blog.empty_text') }}</p></div>
                @endforelse
            </div>
            @include('Frontend.Partials.pagination', ['paginator' => $posts])
        </div>
    </section>
    <!-- BLOG END -->

    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerTwo')
    <!-- FOOTER AREA END -->
@endsection