@extends('Frontend.Layouts.app')
@section('title', cms('about.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content about__banner">
                        <span class="starting__price" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('about.header_area.t1') }}</span>
                        <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('about.header_area.t2') }}
                        </h1>
                        <p class="slogan" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('about.header_area.t3') }}</p>
                        <div class="hosting-action" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            <a href="{{ cms_url(cms('about.header_area.l4')) }}" class="btn__two secondary__bg secondary__color">{{ cms('about.header_area.t5') }} <i class="fa-regular fa-arrow-right"></i></a>
                            <a href="{{ cms_url(cms('about.header_area.l6')) }}" class="btn__white">{{ cms('about.header_area.t7') }}</a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image about">
                        <img src="{{ cms_img(cms('about.header_area.i8')) }}" width="562" alt="">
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
                            <img src="{{ cms_img(cms('about.about_reseller_hosting.i1')) }}" width="378" height="400" alt="">
                        </div>
                        <div class="img-two">
                            <img src="{{ cms_img(cms('about.about_reseller_hosting.i2')) }}" width="247" height="347" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hosting-info">
                        <h3 class="hosting-info__title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('about.about_reseller_hosting.t3') }}</h3>
                        <p class="description" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('about.about_reseller_hosting.t4') }}</p>
                        <div class="single-about-info">
                            <div class="single" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('about.about_reseller_hosting.i5')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h6>{{ cms('about.about_reseller_hosting.t6') }}</h6>
                                    <p class="mb-0">
                                        {{ cms('about.about_reseller_hosting.t7') }}
                                    </p>
                                </div>
                            </div>
                            <div class="single" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('about.about_reseller_hosting.i8')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h6>{{ cms('about.about_reseller_hosting.t9') }}</h6>
                                    <p class="mb-0">
                                        {{ cms('about.about_reseller_hosting.t10') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <a href="{{ cms_url(cms('about.about_reseller_hosting.l11')) }}" class="btn__two btn__long secondary__bg secondary__color">{{ cms('about.about_reseller_hosting.t12') }} <i class="fa-regular fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ABOUT RESELLER HOSTING END -->

    <!-- ABOUT RESELLER HOSTING -->
    <div class="rts-about-reseller section__padding area-2">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="hosting-info w-550 mt-md-0">
                        <h2 class="hosting-info__title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('about.about_reseller_hosting_2.t1') }}</h2>
                        <p class="description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('about.about_reseller_hosting_2.t2') }}</p>
                        <div class="feature" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <ul class="feature__list gap-5">
                                <li class="feature__item">{{ cms('about.about_reseller_hosting_2.t3') }}</li>
                                <li class="feature__item">{{ cms('about.about_reseller_hosting_2.t4') }}</li>
                                <li class="feature__item">{{ cms('about.about_reseller_hosting_2.t5') }}</li>
                                <li class="feature__item">{{ cms('about.about_reseller_hosting_2.t6') }}</li>
                                <li class="feature__item">{{ cms('about.about_reseller_hosting_2.t7') }}</li>
                                <li class="feature__item">{{ cms('about.about_reseller_hosting_2.t8') }}</li>
                                <li class="feature__item">{{ cms('about.about_reseller_hosting_2.t9') }}</li>
                                <li class="feature__item">{{ cms('about.about_reseller_hosting_2.t10') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 padding-bottom-75">
                    <div class="hosting-about-image-bg"></div>
                    <div class="hosting-about-image">
                        <div class="img-one">
                            <img src="{{ cms_img(cms('about.about_reseller_hosting_2.i11')) }}" width="378" height="400" alt="">
                        </div>
                        <div class="img-two">
                            <img src="{{ cms_img(cms('about.about_reseller_hosting_2.i12')) }}" width="247" height="347" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ABOUT RESELLER HOSTING END -->

    <!-- DATA CENTER AREA -->
    <div class="rts-data-center no-bg fix section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-790 text-center">
                    <h3 class="rts-section__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('about.data_center_area.t1') }}</h3>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('about.data_center_area.t2') }}
                    </p>
                </div>
            </div>
            <!-- data center content -->
            <div class="row">
                <div class="col-12">
                    <div class="rts-data-center__location">
                        <img src="{{ cms_img(cms('about.data_center_area.i3')) }}" alt="data__center">
                        <ul class="round-shape">
                            <li class="one">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Canada"></span>
                                <img src="{{ cms_img(cms('about.data_center_area.i4')) }}" alt="">
                            </li>
                            <li class="two">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Germany"></span>
                                <img src="{{ cms_img(cms('about.data_center_area.i5')) }}" alt="">
                            </li>
                            <li class="three">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Russia"></span>
                                <img src="{{ cms_img(cms('about.data_center_area.i6')) }}" alt="">
                            </li>
                            <li class="four">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie"  title="USA"></span>
                                <img src="{{ cms_img(cms('about.data_center_area.i7')) }}" alt="">
                            </li>
                            <li class="five">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Egypt"></span>
                                <img src="{{ cms_img(cms('about.data_center_area.i8')) }}" alt="">
                            </li>
                            <li class="six">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"  data-bs-custom-class="color-hostie" title="India"></span>
                                <img src="{{ cms_img(cms('about.data_center_area.i9')) }}" alt="">
                            </li>
                            <li class="seven">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="China"></span>
                                <img src="{{ cms_img(cms('about.data_center_area.i10')) }}" alt="">
                            </li>
                            <li class="eight">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Brazil"></span>
                                <img src="{{ cms_img(cms('about.data_center_area.i11')) }}" alt="">
                            </li>
                            <li class="nine">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie"  title="South Africa"></span>
                                <img src="{{ cms_img(cms('about.data_center_area.i12')) }}" alt="">
                            </li>
                            <li class="ten">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="color-hostie" title="Australia"></span>
                                <img src="{{ cms_img(cms('about.data_center_area.i13')) }}" alt="">
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="rts-shape">
            <div class="rts-shape__one"></div>
            <div class="rts-shape__two"></div>
            <div class="rts-shape__three"></div>
            <div class="rts-shape__four"></div>
        </div>
    </div>
    <!-- DATA CENTER AREA END -->

    <!-- COUNTER UP AREA -->
    <div class="rts-counter-up-area">
        <div class="container">
            <ul class="counter-up-area-inner">
                <li class="counter-up-list">
                    <div class="icon"><img src="{{ cms_img(cms('about.counter_up_area.i1')) }}" alt=""></div>
                    <div class="counter-wrapper">
                        <h2 class="title-main"><span class="counter animated fadeInDownBig">{{ cms('about.counter_up_area.t2') }}</span><span class="suffix">+</span></h2>
                        <p class="desc">
                            {{ cms('about.counter_up_area.t3') }}
                        </p>
                    </div>
                </li>
                <li class="counter-up-list">
                    <div class="icon"><img src="{{ cms_img(cms('about.counter_up_area.i4')) }}" alt=""></div>
                    <div class="counter-wrapper">
                        <h2 class="title-main"><span class="counter animated fadeInDownBig">{{ cms('about.counter_up_area.t5') }}</span><span class="suffix">{{ cms('about.counter_up_area.t6') }}</span></h2>
                        <p class="desc">
                            {{ cms('about.counter_up_area.t7') }}
                        </p>
                    </div>
                </li>
                <li class="counter-up-list">
                    <div class="icon"><img src="{{ cms_img(cms('about.counter_up_area.i8')) }}" alt=""></div>
                    <div class="counter-wrapper">
                        <h2 class="title-main"><span class="counter animated fadeInDownBig">{{ cms('about.counter_up_area.t9') }}</span><span class="suffix">{{ cms('about.counter_up_area.t10') }}</span></h2>
                        <p class="desc">
                            {{ cms('about.counter_up_area.t11') }}
                        </p>
                    </div>
                </li>
                <li class="counter-up-list">
                    <div class="icon"><img src="{{ cms_img(cms('about.counter_up_area.i12')) }}" alt=""></div>
                    <div class="counter-wrapper">
                        <h2 class="title-main"><span class="counter animated fadeInDownBig">{{ cms('about.counter_up_area.t13') }}</span><span class="suffix">{{ cms('about.counter_up_area.t14') }}</span></h2>
                        <p class="desc">
                            {{ cms('about.counter_up_area.t15') }}
                        </p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
    <!-- COUNTER UP AREA END -->

    <!-- TEAM AREA -->
    <section class="rts-team-area pt--120 pb--120">
        <div class="container">
            <div class="rts-section-title-area">
                <h2 class="section-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('about.team_area.t1') }}</h2>
                <p class="desc w-450" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('about.team_area.t2') }}</p>
            </div>
            <div class="section-inner">
                <div class="row g-5">
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="team-wrapper">
                            <div class="image-area">
                                <img src="{{ cms_img(cms('about.team_area.i3')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('about.team_area.t4') }}</h4>
                                <p class="desc">{{ cms('about.team_area.t5') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="team-wrapper">
                            <div class="image-area">
                                <img src="{{ cms_img(cms('about.team_area.i6')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('about.team_area.t7') }}</h4>
                                <p class="desc">{{ cms('about.team_area.t8') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="team-wrapper">
                            <div class="image-area">
                                <img src="{{ cms_img(cms('about.team_area.i9')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('about.team_area.t10') }}</h4>
                                <p class="desc">{{ cms('about.team_area.t11') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="team-wrapper">
                            <div class="image-area">
                                <img src="{{ cms_img(cms('about.team_area.i12')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('about.team_area.t13') }}</h4>
                                <p class="desc">{{ cms('about.team_area.t14') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="team-wrapper">
                            <div class="image-area">
                                <img src="{{ cms_img(cms('about.team_area.i15')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('about.team_area.t16') }}</h4>
                                <p class="desc">{{ cms('about.team_area.t17') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="team-wrapper">
                            <div class="image-area">
                                <img src="{{ cms_img(cms('about.team_area.i18')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('about.team_area.t19') }}</h4>
                                <p class="desc">{{ cms('about.team_area.t20') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- TEAM AREA END -->

    <!-- HOSTIE CLIENT FEEDBACK AREA -->
    <div class="rts-client-feedback section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-500 text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('about.hostie_client_feedback_area.t1') }}</h2>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('about.hostie_client_feedback_area.t2') }}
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
                                    <p class="feedback-card__single--text">{{ cms('about.hostie_client_feedback_area.t3') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('about.hostie_client_feedback_area.i4')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('about.hostie_client_feedback_area.t5') }}</h6>
                                            <span>{{ cms('about.hostie_client_feedback_area.t6') }}</span>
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
                                    <p class="feedback-card__single--text">{{ cms('about.hostie_client_feedback_area.t7') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('about.hostie_client_feedback_area.i8')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('about.hostie_client_feedback_area.t9') }}</h6>
                                            <span>{{ cms('about.hostie_client_feedback_area.t10') }}</span>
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
                                    <p class="feedback-card__single--text">{{ cms('about.hostie_client_feedback_area.t11') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('about.hostie_client_feedback_area.i12')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('about.hostie_client_feedback_area.t13') }}</h6>
                                            <span>{{ cms('about.hostie_client_feedback_area.t14') }}</span>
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
                                    <p class="feedback-card__single--text">{{ cms('about.hostie_client_feedback_area.t15') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('about.hostie_client_feedback_area.i16')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('about.hostie_client_feedback_area.t17') }}</h6>
                                            <span>{{ cms('about.hostie_client_feedback_area.t18') }}</span>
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

    <!-- HOSTIE CTA -->
    <div class="rts-cta-two shared-page-bg pt--120">
        <div class="container">
            <div class="row">
                <div class="rts-cta-two__wrapper">
                    <div class="cta__shape"></div>
                    <div class="cta-content">
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('about.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('about.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us primary__btn btn__two secondary__bg secondary__color">{{ cms('about.hostie_cta.t3') }}</a>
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