@extends('Frontend.Layouts.app')
@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: $post->summary(30))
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
                        <span class="starting__price">{{ cms('blogDetails.header_area.t1') }} </span>
                        <h1 class="banner-title">
                            {{ cms('blogDetails.header_area.t2') }}
                        </h1>
                        <p class="slogan">{{ cms('blogDetails.header_area.t3') }}</p>
                        <div class="hosting-action">
                            <a href="{{ cms_url(cms('blogDetails.header_area.l4')) }}" class="btn__two secondary__bg secondary__color">{{ cms('blogDetails.header_area.t5') }} <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image blog">
                        <img src="{{ cms_img(cms('blogDetails.header_area.i6')) }}" alt="">
                        <img class="shape one left-right" src="{{ cms_img(cms('blogDetails.header_area.i7')) }}" alt="">
                        <img class="shape two show-hide" src="{{ cms_img(cms('blogDetails.header_area.i8')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- BLOG DETAILS -->
    <div class="rts-blog-details section__padding">
        <div class="container">
            <div class="row g-40">
                <div class="col-lg-8">
                    <article class="blog-details post-single">
                        @if ($post->image)
                            <div class="blog-details__featured-image post-single__image">
                                <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
                            </div>
                        @endif
                        <div class="post-single__meta">
                            @if ($post->category)
                                <a class="post-single__category" href="{{ route('blog', ['category' => $post->category]) }}">{{ $post->category }}</a>
                            @endif
                            <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ $post->published_at?->format('d M Y') }}</span>
                            <span><i class="fa-regular fa-clock" aria-hidden="true"></i>{{ $readMinutes }} min read</span>
                        </div>
                        <h1 class="post-single__title">{{ $post->title }}</h1>
                        @if ($post->author_name)
                            <div class="post-single__byline">
                                <img src="{{ $post->authorImageUrl() }}" alt="" width="44" height="44">
                                <div><strong>{{ $post->author_name }}</strong>@if ($post->author_role)<span>{{ $post->author_role }}</span>@endif</div>
                            </div>
                        @endif
                        <div class="post-content">
                            {!! $postHtml !!}
                        </div>
                    </article>
                    <div class="blog-info post-single__footer">
                        @if (!empty($post->tags))
                            <div class="blog-tags">
                                <div class="tags-title">tags:</div>
                                <div class="blog-tags__list">
                                    @foreach ($post->tags as $tag)
                                        <a href="{{ route('blog', ['tag' => $tag]) }}">{{ $tag }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="blog-share">
                            <div class="share">Share:</div>
                            <div class="social__media--list">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($post->url()) }}" target="_blank" rel="noopener" class="media"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode($post->url()) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="media"><i class="fa-brands fa-x-twitter"></i></a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($post->url()) }}" target="_blank" rel="noopener" class="media"><i class="fa-brands fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                    @if ($post->author_name)
                        <div class="post-single__author">
                            <img src="{{ $post->authorImageUrl() }}" alt="" width="88" height="88">
                            <div>
                                <span class="post-single__author-label">Written by</span>
                                <h4>{{ $post->author_name }}</h4>
                                @if ($post->author_role)<p>{{ $post->author_role }}</p>@endif
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-lg-4">
                    @include('Frontend.Partials.blog-sidebar')
                </div>
            </div>
        </div>
    </div>
    <!-- BLOG DETAILS END -->

    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerTwo')
    <!-- FOOTER AREA END -->
@endsection