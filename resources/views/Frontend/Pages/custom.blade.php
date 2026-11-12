@extends('Frontend.Layouts.app')
@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description ?: $page->subtitle)
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- PAGE BANNER -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content blog__banner">
                        <h1 class="banner-title">{{ $page->title }}</h1>
                        @if ($page->subtitle)<p class="slogan">{{ $page->subtitle }}</p>@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- PAGE BANNER END -->

    <!-- PAGE CONTENT -->
    <div class="rts-blog-details section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <article class="blog-details">
                        {!! $pageHtml !!}
                    </article>
                </div>
            </div>
        </div>
    </div>
    <!-- PAGE CONTENT END -->

    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerTwo')
    <!-- FOOTER AREA END -->
@endsection
