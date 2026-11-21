@extends('Frontend.Layouts.app')
@section('title', cms('resellerHosting.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content resell__banner">
                        <span class="starting__price" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('resellerHosting.header_area.t1') }}</span>
                        <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('resellerHosting.header_area.t2') }}
                        </h1>
                        <p class="slogan" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('resellerHosting.header_area.t3') }}</p>
                        <div class="hosting-action" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                            <a href="{{ cms_url(cms('resellerHosting.header_area.l4')) }}" class="btn__two secondary__bg secondary__color">{{ cms('resellerHosting.header_area.t5') }} <i class="fa-regular fa-arrow-right"></i></a>
                            <a href="#" class="btn__white">{{ cms('resellerHosting.header_area.t6') }}</a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image reseller-banner__image">
                        <img src="{{ cms_img(cms('resellerHosting.header_area.i7')) }}" alt="">
                        <img class="shape-image one" src="{{ cms_img(cms('resellerHosting.header_area.i8')) }}" alt="">
                        <img class="shape-image two" src="{{ cms_img(cms('resellerHosting.header_area.i9')) }}" alt="">
                        <img class="shape-image three pulsing" src="{{ cms_img(cms('resellerHosting.header_area.i10')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->


    <!-- ABOUT RESELLER HOSTING -->
    <div class="rts-about-reseller section__padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 padding-bottom-75">
                    <div class="hosting-about-image-bg"></div>
                    <div class="hosting-about-image">
                        <div class="img-one">
                            <img src="{{ cms_img(cms('resellerHosting.about_reseller_hosting.i1')) }}" width="378" height="400" alt="">
                        </div>
                        <div class="img-two">
                            <img src="{{ cms_img(cms('resellerHosting.about_reseller_hosting.i2')) }}" width="247" height="347" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hosting-info">
                        <h3 class="hosting-info__title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('resellerHosting.about_reseller_hosting.t3') }}</h3>
                        <p class="description" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('resellerHosting.about_reseller_hosting.t4') }}</p>
                        <div class="single-about-info">
                            <div class="single" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('resellerHosting.about_reseller_hosting.i5')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h6>{{ cms('resellerHosting.about_reseller_hosting.t6') }}</h6>
                                    <p class="mb-0">
                                        {{ cms('resellerHosting.about_reseller_hosting.t7') }}
                                    </p>
                                </div>
                            </div>
                            <div class="single" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('resellerHosting.about_reseller_hosting.i8')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h6>{{ cms('resellerHosting.about_reseller_hosting.t9') }}</h6>
                                    <p class="mb-0">
                                        {{ cms('resellerHosting.about_reseller_hosting.t10') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <a href="{{ cms_url(cms('resellerHosting.about_reseller_hosting.l11')) }}" class="btn__two btn__long secondary__bg secondary__color">{{ cms('resellerHosting.about_reseller_hosting.t12') }} <i class="fa-regular fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ABOUT RESELLER HOSTING END -->
    <!-- PRICING PLAN START -->
    <div class="rts-pricing-plan alice__blue section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section  text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('resellerHosting.pricing_plan_start.t1') }}</h2>
                    <p class="rts-section__description w-450" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('resellerHosting.pricing_plan_start.t2') }}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-5">
                        <div class="rts-pricing-plan__tab plan__tab">
                            <div class="tab__button">
                                <div class="tab__button__item">
                                    <button class="active tab__price" data-tab="monthly">{{ cms('resellerHosting.pricing_plan_start.t3') }}</button>
                                    <button class="tab__price" data-tab="yearly">{{ cms('resellerHosting.pricing_plan_start.t4') }}</button>
                                </div>
                            </div>
                            <div class="discount">
                                <span class="line"><img src="{{ cms_img(cms('resellerHosting.pricing_plan_start.i5')) }}" height="20" width="85" alt=""></span>
                                <p>{{ cms('resellerHosting.pricing_plan_start.t6') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- PRICING PLAN -->
                <div class="price__content open" id="monthly">
                    <div class="row g-30 monthly">
                        @include('Frontend.Partials.plan-cards', ['plans' => cms('resellerHosting.plans.monthly')])
                    </div>
                </div>

                <!-- PRICING PLAN -->
                <div class="price__content" id="yearly">
                    <div class="row g-30 yearly">
                        @include('Frontend.Partials.plan-cards', ['plans' => cms('resellerHosting.plans.yearly')])
                    </div>
                </div>
            </div>
            <div class="view-plan-btn">
                <a href="{{ cms_url(cms('resellerHosting.pricing_plan_2.l102')) }}" class="btn long-btn">{{ cms('resellerHosting.pricing_plan_2.t103') }}</a>
            </div>
        </div>
    </div>
    <!-- PRICING PLAN START END -->

    <!-- CLOUD FEATURE -->
    <section class="rts-cloud-feature section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="rts-section">
                        <h2 class="title mb-0" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                            {{ cms('resellerHosting.cloud_feature.t1') }}
                        </h2>
                    </div>
                </div>
            </div>
            <!-- feature single -->
            <div class="row g-30">
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('resellerHosting.cloud_feature.i2')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('resellerHosting.cloud_feature.t3') }}</h4>
                        <p class="description">
                            {{ cms('resellerHosting.cloud_feature.t4') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('resellerHosting.cloud_feature.i5')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('resellerHosting.cloud_feature.t6') }}</h4>
                        <p class="description">
                            {{ cms('resellerHosting.cloud_feature.t7') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('resellerHosting.cloud_feature.i8')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('resellerHosting.cloud_feature.t9') }}</h4>
                        <p class="description">
                            {{ cms('resellerHosting.cloud_feature.t10') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('resellerHosting.cloud_feature.i11')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('resellerHosting.cloud_feature.t12') }}</h4>
                        <p class="description">
                            {{ cms('resellerHosting.cloud_feature.t13') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('resellerHosting.cloud_feature.i14')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('resellerHosting.cloud_feature.t15') }}</h4>
                        <p class="description">
                            {{ cms('resellerHosting.cloud_feature.t16') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('resellerHosting.cloud_feature.i17')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('resellerHosting.cloud_feature.t18') }}</h4>
                        <p class="description">
                            {{ cms('resellerHosting.cloud_feature.t19') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CLOUD FEATURE END -->

    <!-- HOSTIE CLIENT FEEDBACK AREA -->
    <div class="rts-client-feedback section__padding">
        <div class="container">
            <div class="row">
                <div class="rts-section text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('resellerHosting.hostie_client_feedback_area.t1') }}</h2>
                    <p class="rts-section__description w-450" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('resellerHosting.hostie_client_feedback_area.t2') }}
                    </p>
                </div>
            </div>
            <!-- client feedback -->
            <div class="row">
                <div class="feedback-slider">
                    <div class="swiper-wrapper">
                        <!-- single slider -->
                        <div class="swiper-slide">
                            <div class="feedback-card">
                                <div class="feedback-card__border"></div>
                                <div class="feedback-card__single">
                                    <div class="quote-icon">
                                        <svg width="33" height="27" viewBox="0 0 33 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2328 12.9165H30.2702C30.994 12.9165 31.6882 13.204 32.2 13.7159C32.7118 14.2277 32.9993 14.9219 32.9993 15.6457V23.8332C32.9993 24.557 32.7118 25.2512 32.2 25.763C31.6882 26.2748 30.994 26.5623 30.2702 26.5623H22.0827C21.3589 26.5623 20.6647 26.2748 20.1529 25.763C19.6411 25.2512 19.3535 24.557 19.3535 23.8332V14.7587C19.3543 12.2879 19.9651 9.85559 21.1315 7.67749C22.2979 5.49939 23.9839 3.6429 26.04 2.27275L28.4962 0.635254L29.9836 2.90046L27.541 4.53796C26.1223 5.48869 24.9175 6.72487 24.0035 8.16753C23.0895 9.61019 22.4864 11.2276 22.2328 12.9165Z" fill="#4C5671" />
                                        </svg>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('resellerHosting.hostie_client_feedback_area.t3') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('resellerHosting.hostie_client_feedback_area.i4')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('resellerHosting.hostie_client_feedback_area.t5') }}</h6>
                                            <span>{{ cms('resellerHosting.hostie_client_feedback_area.t6') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single slider end -->
                        <!-- single slider -->
                        <div class="swiper-slide">
                            <div class="feedback-card">
                                <div class="feedback-card__border"></div>
                                <div class="feedback-card__single">
                                    <div class="quote-icon">
                                        <svg width="33" height="27" viewBox="0 0 33 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2328 12.9165H30.2702C30.994 12.9165 31.6882 13.204 32.2 13.7159C32.7118 14.2277 32.9993 14.9219 32.9993 15.6457V23.8332C32.9993 24.557 32.7118 25.2512 32.2 25.763C31.6882 26.2748 30.994 26.5623 30.2702 26.5623H22.0827C21.3589 26.5623 20.6647 26.2748 20.1529 25.763C19.6411 25.2512 19.3535 24.557 19.3535 23.8332V14.7587C19.3543 12.2879 19.9651 9.85559 21.1315 7.67749C22.2979 5.49939 23.9839 3.6429 26.04 2.27275L28.4962 0.635254L29.9836 2.90046L27.541 4.53796C26.1223 5.48869 24.9175 6.72487 24.0035 8.16753C23.0895 9.61019 22.4864 11.2276 22.2328 12.9165Z" fill="#4C5671" />
                                        </svg>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('resellerHosting.hostie_client_feedback_area.t7') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('resellerHosting.hostie_client_feedback_area.i8')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('resellerHosting.hostie_client_feedback_area.t9') }}</h6>
                                            <span>{{ cms('resellerHosting.hostie_client_feedback_area.t10') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single slider end -->
                        <!-- single slider -->
                        <div class="swiper-slide">
                            <div class="feedback-card">
                                <div class="feedback-card__border"></div>
                                <div class="feedback-card__single">
                                    <div class="quote-icon">
                                        <svg width="33" height="27" viewBox="0 0 33 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2328 12.9165H30.2702C30.994 12.9165 31.6882 13.204 32.2 13.7159C32.7118 14.2277 32.9993 14.9219 32.9993 15.6457V23.8332C32.9993 24.557 32.7118 25.2512 32.2 25.763C31.6882 26.2748 30.994 26.5623 30.2702 26.5623H22.0827C21.3589 26.5623 20.6647 26.2748 20.1529 25.763C19.6411 25.2512 19.3535 24.557 19.3535 23.8332V14.7587C19.3543 12.2879 19.9651 9.85559 21.1315 7.67749C22.2979 5.49939 23.9839 3.6429 26.04 2.27275L28.4962 0.635254L29.9836 2.90046L27.541 4.53796C26.1223 5.48869 24.9175 6.72487 24.0035 8.16753C23.0895 9.61019 22.4864 11.2276 22.2328 12.9165Z" fill="#4C5671" />
                                        </svg>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('resellerHosting.hostie_client_feedback_area.t11') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('resellerHosting.hostie_client_feedback_area.i12')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('resellerHosting.hostie_client_feedback_area.t13') }}</h6>
                                            <span>{{ cms('resellerHosting.hostie_client_feedback_area.t14') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single slider end -->
                        <!-- single slider -->
                        <div class="swiper-slide">
                            <div class="feedback-card">
                                <div class="feedback-card__border"></div>
                                <div class="feedback-card__single">
                                    <div class="quote-icon">
                                        <svg width="33" height="27" viewBox="0 0 33 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2328 12.9165H30.2702C30.994 12.9165 31.6882 13.204 32.2 13.7159C32.7118 14.2277 32.9993 14.9219 32.9993 15.6457V23.8332C32.9993 24.557 32.7118 25.2512 32.2 25.763C31.6882 26.2748 30.994 26.5623 30.2702 26.5623H22.0827C21.3589 26.5623 20.6647 26.2748 20.1529 25.763C19.6411 25.2512 19.3535 24.557 19.3535 23.8332V14.7587C19.3543 12.2879 19.9651 9.85559 21.1315 7.67749C22.2979 5.49939 23.9839 3.6429 26.04 2.27275L28.4962 0.635254L29.9836 2.90046L27.541 4.53796C26.1223 5.48869 24.9175 6.72487 24.0035 8.16753C23.0895 9.61019 22.4864 11.2276 22.2328 12.9165Z" fill="#4C5671" />
                                        </svg>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('resellerHosting.hostie_client_feedback_area.t15') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('resellerHosting.hostie_client_feedback_area.i16')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('resellerHosting.hostie_client_feedback_area.t17') }}</h6>
                                            <span>{{ cms('resellerHosting.hostie_client_feedback_area.t18') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single slider end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- HOSTIE CLIENT FEEDBACK AREA END -->

    <!-- SHARED HOSTING FAQ -->
    <div class="rts-hosting-faq section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title mb-0" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('resellerHosting.shared_hosting_faq.t1') }}</h2>
                    </div>
                    <div class="rts-faq__accordion">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('resellerHosting.shared_hosting_faq.t2') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('resellerHosting.shared_hosting_faq.t3') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('resellerHosting.shared_hosting_faq.t4') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('resellerHosting.shared_hosting_faq.t5') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('resellerHosting.shared_hosting_faq.t6') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('resellerHosting.shared_hosting_faq.t7') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('resellerHosting.shared_hosting_faq.t8') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('resellerHosting.shared_hosting_faq.t9') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="five">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('resellerHosting.shared_hosting_faq.t10') }}
                                    </h4>
                                </div>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('resellerHosting.shared_hosting_faq.t11') }}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- SHARED HOSTING FAQ END -->

    <!-- HOSTIE CTA -->
    <div class="rts-cta-two shared-page-bg">
        <div class="container">
            <div class="row">
                <div class="rts-cta-two__wrapper">
                    <div class="cta__shape"></div>
                    <div class="cta-content">
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('resellerHosting.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('resellerHosting.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us rts-btn rts-btn-secondary">{{ cms('resellerHosting.hostie_cta.t3') }}</a>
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