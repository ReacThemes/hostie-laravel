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
                            <a href="{{ cms_url(cms('blogDetails.header_area.l4')) }}" class="btn__two secondary__bg secondary__color">{{ cms('blogDetails.header_area.t5') }} <i class="fa-regular fa-arrow-right"></i></a>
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
                    <article class="blog-details">
                        @if ($post->image)
                            <div class="blog-details__featured-image">
                                <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
                            </div>
                        @endif
                        <div class="blog-details__article-meta mt--40">
                            @if ($post->author_name)<a href="#"><span><i class="fa-light fa-user"></i></span>{{ $post->author_name }}</a>@endif
                            <span><span><i class="fa-light fa-clock"></i></span>{{ $post->published_at?->format('d M Y, h:i a') }}</span>
                            @if ($post->category)<a href="{{ route('blog', ['category' => $post->category]) }}"><span><i class="fa-sharp fa-light fa-tags"></i></span>{{ $post->category }}</a>@endif
                        </div>
                        <h3 class="blog-title">{{ $post->title }}</h3>
                        {!! $postHtml !!}
                    </article>
                    <div class="blog-info">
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
                        <div class="blog-author">
                            <div class="blog-author__info">
                                <div class="author-image">
                                    <img src="{{ $post->authorImageUrl() }}" alt="" style="width:100px;height:100px;object-fit:cover;border-radius:50%">
                                </div>
                                <div class="author-content">
                                    <a href="#">{{ $post->author_name }}</a>
                                    <p>{{ $post->author_role }}</p>
                                </div>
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