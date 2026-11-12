@extends('Frontend.Layouts.app')
@section('title', cms('dataCenter.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row justify-content-sm-center">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content w-530">
                        <span class="starting__price" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('dataCenter.header_area.t1') }}</span>
                        <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('dataCenter.header_area.t2') }}
                        </h1>
                        <div class="feature mb-0" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('dataCenter.header_area.t3') }}</li>
                                <li class="feature__item">{{ cms('dataCenter.header_area.t4') }}</li>
                            </ul>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image vps">
                        <img src="{{ cms_img(cms('dataCenter.header_area.i5')) }}" alt="">
                        <img class="shape-image one top-bottom2" src="{{ cms_img(cms('dataCenter.header_area.i6')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- HOSTIE FEATURE AREA -->
    <section class="rts-feature-six section__padding business">
        <div class="container">
            <div class="row">
                <div class="rts-section text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('dataCenter.hostie_feature_area.t1') }}</h2>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('dataCenter.hostie_feature_area.t2') }}</p>
                </div>
            </div>
            <div class="row gy-30 justify-content-sm-center">
                <div class="col-lg-3 col-md-6 col-sm-10" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                    <div class="single__feature">
                        <div class="single__feature--box text-center">
                            <div class="single__feature--box-icon m-auto">
                                <img src="{{ cms_img(cms('dataCenter.hostie_feature_area.i3')) }}" alt="">
                            </div>
                            <h5 class="single__feature--box-title">
                                {{ cms('dataCenter.hostie_feature_area.t4') }}
                            </h5>
                            <p class="single__feature--box-description">
                                {{ cms('dataCenter.hostie_feature_area.t5') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-10" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800">
                    <div class="single__feature">
                        <div class="single__feature--box text-center">
                            <div class="single__feature--box-icon m-auto">
                                <img src="{{ cms_img(cms('dataCenter.hostie_feature_area.i6')) }}" alt="">
                            </div>
                            <h5 class="single__feature--box-title">
                                {{ cms('dataCenter.hostie_feature_area.t7') }}
                            </h5>
                            <p class="single__feature--box-description">
                                {{ cms('dataCenter.hostie_feature_area.t8') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-10" data-sal="slide-down" data-sal-delay="700" data-sal-duration="800">
                    <div class="single__feature">
                        <div class="single__feature--box text-center">
                            <div class="single__feature--box-icon m-auto">
                                <img src="{{ cms_img(cms('dataCenter.hostie_feature_area.i9')) }}" alt="">
                            </div>
                            <h5 class="single__feature--box-title">
                                {{ cms('dataCenter.hostie_feature_area.t10') }}
                            </h5>
                            <p class="single__feature--box-description">
                                {{ cms('dataCenter.hostie_feature_area.t11') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-10" data-sal="slide-down" data-sal-delay="800" data-sal-duration="800">
                    <div class="single__feature">
                        <div class="single__feature--box text-center">
                            <div class="single__feature--box-icon m-auto">
                                <img src="{{ cms_img(cms('dataCenter.hostie_feature_area.i12')) }}" alt="">
                            </div>
                            <h5 class="single__feature--box-title">
                                {{ cms('dataCenter.hostie_feature_area.t13') }}
                            </h5>
                            <p class="single__feature--box-description">
                                {{ cms('dataCenter.hostie_feature_area.t14') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HOSTIE FEATURE AREA END -->

    <!-- CDN NETWORK -->
    <div class="rts-cdn-feature pb--120">
        <div class="container">
            <div class="row g-40  align-items-center">
                <div class="col-xl-5 col-lg-6">
                    <div class="cdn-images">
                        <img src="{{ cms_img(cms('dataCenter.cdn_network.i1')) }}" alt="">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="cdn-description">
                        <h2 class="title fw-bold">{{ cms('dataCenter.cdn_network.t2') }}</h2>
                        <p class="description mb-4">
                            {{ cms('dataCenter.cdn_network.t3') }}
                        </p>
                        <div class="feature style-two m-0" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('dataCenter.cdn_network.t4') }}</li>
                                <li class="feature__item">{{ cms('dataCenter.cdn_network.t5') }}</li>
                                <li class="feature__item">{{ cms('dataCenter.cdn_network.t6') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CDN NETWORK END -->

    <!-- SUPPORT AREA -->
    <div class="rts-support black__friday--support">
        <div class="container">
            <div class="row">
                <div class="rts-support__wrapper">
                    <div class="rts-support__wrapper--content">
                        <h3 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('dataCenter.support_area.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('dataCenter.support_area.t2') }}
                        </p>
                        <div class="feature" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('dataCenter.support_area.t3') }}</li>
                                <li class="feature__item">{{ cms('dataCenter.support_area.t4') }}</li>
                            </ul>
                        </div>
                        <a href="{{ cms_url(cms('dataCenter.support_area.l5')) }}" class="rts-btn rts-btn-primary support-btn">{{ cms('dataCenter.support_area.t6') }} <i class="fa-regular fa-chevron-right"></i></a>
                    </div>
                    <div class="rts-support__wrapper--image" data-sal="slide-left" data-sal-delay="400" data-sal-duration="800">
                        <img src="{{ cms_img(cms('dataCenter.support_area.i7')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SUPPORT AREA END -->

    <!-- DATA CENTER AREA -->
    <div class="rts-data-center no-bg fix section__padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="rts-section text-center">
                        <h3 class="rts-section__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('dataCenter.data_center_area.t1') }}</h3>
                        <p class="rts-section__description w-790" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('dataCenter.data_center_area.t2') }}
                        </p>
                    </div>
                </div>
            </div>
            <!-- data center content -->
            <div class="row">
                <div class="col-12">
                    <div class="rts-data-center__location">
                        <img src="{{ cms_img(cms('dataCenter.data_center_area.i3')) }}" alt="data__center">
                        <ul class="round-shape">
                            <li class="one">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Canada"></span>
                                <img src="{{ cms_img(cms('dataCenter.data_center_area.i4')) }}" alt="">
                            </li>
                            <li class="two">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Germany"></span>
                                <img src="{{ cms_img(cms('dataCenter.data_center_area.i5')) }}" alt="">
                            </li>
                            <li class="three">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Russia"></span>
                                <img src="{{ cms_img(cms('dataCenter.data_center_area.i6')) }}" alt="">
                            </li>
                            <li class="four">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie"  title="USA"></span>
                                <img src="{{ cms_img(cms('dataCenter.data_center_area.i7')) }}" alt="">
                            </li>
                            <li class="five">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Egypt"></span>
                                <img src="{{ cms_img(cms('dataCenter.data_center_area.i8')) }}" alt="">
                            </li>
                            <li class="six">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-custom-class="color-hostie" title="India"></span>
                                <img src="{{ cms_img(cms('dataCenter.data_center_area.i9')) }}" alt="">
                            </li>
                            <li class="seven">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="China"></span>
                                <img src="{{ cms_img(cms('dataCenter.data_center_area.i10')) }}" alt="">
                            </li>
                            <li class="eight">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Brazil"></span>
                                <img src="{{ cms_img(cms('dataCenter.data_center_area.i11')) }}" alt="">
                            </li>
                            <li class="nine">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie"  title="South Africa"></span>
                                <img src="{{ cms_img(cms('dataCenter.data_center_area.i12')) }}" alt="">
                            </li>
                            <li class="ten">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Australia"></span>
                                <img src="{{ cms_img(cms('dataCenter.data_center_area.i13')) }}" alt="">
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- DATA CENTER AREA END -->

    <!-- HOSTIE CTA -->
    <div class="rts-cta-two shared-page-bg">
        <div class="container">
            <div class="row">
                <div class="rts-cta-two__wrapper">
                    <div class="cta__shape"></div>
                    <div class="cta-content">
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('dataCenter.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('dataCenter.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us primary__btn btn__two secondary__bg secondary__color">{{ cms('dataCenter.hostie_cta.t3') }}</a>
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