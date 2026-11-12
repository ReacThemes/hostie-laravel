@extends('Frontend.Layouts.app')
@section('title', cms('blogList.seo.title'))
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
                        <span class="starting__price">{{ cms('blogList.header_area.t1') }} </span>
                        <h1 class="banner-title">
                            {{ cms('blogList.header_area.t2') }}
                        </h1>
                        <p class="slogan">{{ cms('blogList.header_area.t3') }}</p>
                        <div class="hosting-action">
                            <a href="#" class="btn__two secondary__bg secondary__color">{{ cms('blogList.header_area.t4') }} <i class="fa-regular fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image blog">
                        <img src="{{ cms_img(cms('blogList.header_area.i5')) }}" alt="">
                        <img class="shape one left-right" src="{{ cms_img(cms('blogList.header_area.i6')) }}" alt="">
                        <img class="shape two show-hide" src="{{ cms_img(cms('blogList.header_area.i7')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- Blog Area-->
    <div class="rts-blog-area section__padding">
        <div class="container">
            <div class="row g-40">
                <div class="col-lg-8">
                    @include('Frontend.Partials.blog-filter-note')
                    <div class="rts-blog-list">
                        @forelse ($posts as $post)
                            <!-- single blog post -->
                            <div class="single-post">
                                <a href="{{ $post->url() }}">
                                    <img src="{{ $post->imageUrl() }}" width="870" height="440" alt="{{ $post->title }}" style="object-fit:cover">
                                </a>
                                <div class="single-post__meta">
                                    <div class="author__date__cat">
                                        <div class="author"><i class="fa-regular fa-circle-user"></i> By <a href="#">{{ $post->author_name }}</a></div>
                                        <span class="date"><i class="fa-regular fa-clock"></i> {{ $post->published_at?->format('d M, Y') }}</span>
                                        @if ($post->category)<div class="cat"><i class="fa-regular fa-tags"></i> <a href="{{ route('blog', ['category' => $post->category]) }}">{{ $post->category }}</a></div>@endif
                                    </div>
                                    <a href="{{ $post->url() }}" class="title fw-bold">{{ $post->title }}</a>
                                    <p class="excerpt">{{ $post->summary(30) }}</p>
                                    <a href="{{ $post->url() }}" class="readmore__btn rts-btn rts-btn-primary">{{ cms('global.blog.read_more') }}</a>
                                </div>
                            </div>
                            <!-- single blog post end -->
                        @empty
                            <p>{{ cms('global.blog.empty_text') }}</p>
                        @endforelse
                        @include('Frontend.Partials.pagination', ['paginator' => $posts])
                    </div>
                </div>
                <div class="col-lg-4">
                    @include('Frontend.Partials.blog-sidebar')
                </div>
            </div>
        </div>
    </div>
    <!-- Blog Area End-->

    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerTwo')
    <!-- FOOTER AREA END -->
@endsection