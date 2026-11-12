@extends('Frontend.Layouts.app')
@section('title', cms('technology.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row justify-content-sm-center">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content w-460">
                        <span class="starting__price" data-sal="slide-down" data-sal-delay="100"
                            data-sal-duration="800">{{ cms('technology.header_area.t1') }}</span>
                        <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('technology.header_area.t2') }}
                        </h1>
                        <p class="description" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('technology.header_area.t3') }}</p>
                    </div>
                    <div class="rts-hosting-banner__image vps">
                        <img src="{{ cms_img(cms('technology.header_area.i4')) }}" width="356" height="370" alt="">
                        <img class="shape-image one top-bottom2" src="{{ cms_img(cms('technology.header_area.i5')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- CLOUD FEATURE -->
    <section class="rts-cloud-feature section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="rts-section">
                        <h3 class="title mb-0" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                            {{ cms('technology.cloud_feature.t1') }}
                        </h3>
                    </div>
                </div>
            </div>
            <!-- feature single -->
            <div class="row g-30">
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('technology.cloud_feature.i2')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('technology.cloud_feature.t3') }}</h4>
                        <p class="description">
                            {{ cms('technology.cloud_feature.t4') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('technology.cloud_feature.i5')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('technology.cloud_feature.t6') }}</h4>
                        <p class="description">
                            {{ cms('technology.cloud_feature.t7') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('technology.cloud_feature.i8')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('technology.cloud_feature.t9') }}</h4>
                        <p class="description">
                            {{ cms('technology.cloud_feature.t10') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('technology.cloud_feature.i11')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('technology.cloud_feature.t12') }}</h4>
                        <p class="description">
                            {{ cms('technology.cloud_feature.t13') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('technology.cloud_feature.i14')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('technology.cloud_feature.t15') }}</h4>
                        <p class="description">
                            {{ cms('technology.cloud_feature.t16') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('technology.cloud_feature.i17')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('technology.cloud_feature.t18') }}</h4>
                        <p class="description">
                            {{ cms('technology.cloud_feature.t19') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CLOUD FEATURE END -->

    <!-- PERFORMANCE SECTION -->
    <section class="rts-performance section__padding ">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-xl-6 col-lg-5">
                    <div class="performance__image">
                        <img src="{{ cms_img(cms('technology.performance_section.i1')) }}" alt="">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-7">
                    <div class="performance__text w-480  mx-0 mx-lg-auto ml--90">
                        <h2 class="fw-bold">{{ cms('technology.performance_section.t2') }}
                        </h2>
                        <p class="description">{{ cms('technology.performance_section.t3') }}</p>
                        <a href="{{ cms_url(cms('technology.performance_section.l4')) }}" class="rts-btn rts-btn-secondary hover-white">{{ cms('technology.performance_section.t5') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- PERFORMANCE SECTION END -->

    <!-- ABOUT RESELLER HOSTING -->
    <div class="rts-about-reseller section__padding">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <div class="hosting-info">
                        <h2 class="hosting-info__title mt-0 w-450" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('technology.about_reseller_hosting.t1') }}</h2>
                        <p class="description w-480" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                            {{ cms('technology.about_reseller_hosting.t2') }}</p>

                        <a href="{{ cms_url(cms('technology.about_reseller_hosting.l3')) }}" class="btn__two btn__long secondary__bg secondary__color">{{ cms('technology.about_reseller_hosting.t4') }} <i
                                class="fa-regular fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-6  padding-bottom-75">
                    <div class="hosting-about-image-bg"></div>
                    <div class="hosting-about-image">
                        <div class="img-one">
                            <img src="{{ cms_img(cms('technology.about_reseller_hosting.i5')) }}" width="378" height="400" alt="">
                        </div>
                        <div class="img-two">
                            <img src="{{ cms_img(cms('technology.about_reseller_hosting.i6')) }}" width="247" height="347" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ABOUT RESELLER HOSTING END -->

    <!-- HOSTIE CTA -->
    <div class="rts-cta-two shared-page-bg">
        <div class="container">
            <div class="row">
                <div class="rts-cta-two__wrapper">
                    <div class="cta__shape"></div>
                    <div class="cta-content">
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('technology.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('technology.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us primary__btn btn__two secondary__bg secondary__color">{{ cms('technology.hostie_cta.t3') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- HOSTIE CTA END -->

    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerTwo')
    <!-- FOOTER AREA END -->
@endsection