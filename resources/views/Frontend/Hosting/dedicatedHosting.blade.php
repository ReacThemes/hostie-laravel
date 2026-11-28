@extends('Frontend.Layouts.app')
@section('title', cms('dedicatedHosting.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row justify-content-sm-center">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content dedicated__banner">
                        <span class="starting__price">{{ cms('dedicatedHosting.header_area.t1') }}</span>
                        <h1 class="banner-title">
                            {{ cms('dedicatedHosting.header_area.t2') }}
                        </h1>
                        <p class="slogan">{{ cms('dedicatedHosting.header_area.t3') }}</p>
                        <div class="hosting-action">
                            <a href="{{ cms_url(cms('dedicatedHosting.header_area.l4')) }}" class="btn__two secondary__bg secondary__color">{{ cms('dedicatedHosting.header_area.t5') }} <i class="fa-regular fa-arrow-right"></i></a>
                            <a href="{{ cms_url(cms('dedicatedHosting.header_area.l6')) }}" class="btn__white">{{ cms('dedicatedHosting.header_area.t7') }}</a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image dedicated-banner__image">
                        <img src="{{ cms_img(cms('dedicatedHosting.header_area.i8')) }}" alt="">
                        <img class="shape-image one" src="{{ cms_img(cms('dedicatedHosting.header_area.i9')) }}" alt="">
                        <img class="shape-image two" src="{{ cms_img(cms('dedicatedHosting.header_area.i10')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- FEATURE -->
    <div class="rts-dedicated-feature section__padding">
        <div class="container">
            <div class="row gy-30">
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="dedicated-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('dedicatedHosting.feature.i1')) }}" alt="">
                        </div>
                        <h4 class="title">{{ cms('dedicatedHosting.feature.t2') }}</h4>
                        <p class="description">
                            {{ cms('dedicatedHosting.feature.t3') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="dedicated-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('dedicatedHosting.feature.i4')) }}" alt="">
                        </div>
                        <h4 class="title">{{ cms('dedicatedHosting.feature.t5') }}</h4>
                        <p class="description">
                            {{ cms('dedicatedHosting.feature.t6') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="dedicated-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('dedicatedHosting.feature.i7')) }}" alt="">
                        </div>
                        <h4 class="title">{{ cms('dedicatedHosting.feature.t8') }}</h4>
                        <p class="description">
                            {{ cms('dedicatedHosting.feature.t9') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FEATURE END -->


    <!-- PRICING PLAN START -->
    <div class="rts-pricing-plan table-pricing pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-640 text-center">
                    <h2 class="rts-section__title">
                        {{ cms('dedicatedHosting.pricing_plan_start.t1') }}
                    </h2>
                </div>
            </div>
            <div class="row">
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-lg-5 col-md-6">
                        <div class="rts-pricing-plan__tab pricing__tab">
                            <div class="tab__button">
                                <div class="tab__button__item">
                                    <button class="active tab__btn" data-tab="monthly">{{ cms('dedicatedHosting.pricing_plan_start.t2') }}</button>
                                    <button class="tab__btn" data-tab="yearly">{{ cms('dedicatedHosting.pricing_plan_start.t3') }}</button>
                                </div>
                            </div>
                            <div class="discount">
                                <span class="line"><img src="{{ cms_img(cms('dedicatedHosting.pricing_plan_start.i4')) }}" height="20" width="85" alt=""></span>
                                <p>{{ cms('dedicatedHosting.pricing_plan_start.t5') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PRICING PLAN -->
                <div class="tab__content open" id="monthly">
                    <table class="table">
                        <thead class="heading__bg">
                            <tr>
                                <th class="cell">{{ cms('dedicatedHosting.pricing_plan.t1') }}</th>
                                <th class="cell">{{ cms('dedicatedHosting.pricing_plan.t2') }}</th>
                                <th class="cell">{{ cms('dedicatedHosting.pricing_plan.t3') }}</th>
                                <th class="cell">{{ cms('dedicatedHosting.pricing_plan.t4') }}</th>
                                <th class="cell">{{ cms('dedicatedHosting.pricing_plan.t5') }}</th>
                                <th class="cell"></th>
                            </tr>
                        </thead>
                        <tbody class="table__content">
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan.t6') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan.t7') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan.t8') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan.t9') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan.t10') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan.l11')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan.t11') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan.t12') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan.t13') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan.t14') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan.t15') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan.t16') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan.l17')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan.t17') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan.t18') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan.t19') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan.t20') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan.t21') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan.t22') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan.l23')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan.t23') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan.t24') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan.t25') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan.t26') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan.t27') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan.t28') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan.l29')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan.t29') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan.t30') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan.t31') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan.t32') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan.t33') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan.t34') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan.l35')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan.t35') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan.t36') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan.t37') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan.t38') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan.t39') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan.t40') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan.l41')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan.t41') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan.t42') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan.t43') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan.t44') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan.t45') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan.t46') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan.l47')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan.t47') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan.t48') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan.t49') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan.t50') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan.t51') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan.t52') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan.l53')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan.t53') }}</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- PRICING PLAN -->
                <div class="tab__content" id="yearly">
                    <table class="table">
                        <thead class="heading__bg">
                            <tr>
                                <th class="cell">{{ cms('dedicatedHosting.pricing_plan_2.t1') }}</th>
                                <th class="cell">{{ cms('dedicatedHosting.pricing_plan_2.t2') }}</th>
                                <th class="cell">{{ cms('dedicatedHosting.pricing_plan_2.t3') }}</th>
                                <th class="cell">{{ cms('dedicatedHosting.pricing_plan_2.t4') }}</th>
                                <th class="cell">{{ cms('dedicatedHosting.pricing_plan_2.t5') }}</th>
                                <th class="cell"></th>
                            </tr>
                        </thead>
                        <tbody class="table__content">
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan_2.t6') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan_2.t7') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan_2.t8') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan_2.t9') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan_2.t10') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan_2.l11')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan_2.t11') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan_2.t12') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan_2.t13') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan_2.t14') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan_2.t15') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan_2.t16') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan_2.l17')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan_2.t17') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan_2.t18') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan_2.t19') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan_2.t20') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan_2.t21') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan_2.t22') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan_2.l23')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan_2.t23') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan_2.t24') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan_2.t25') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan_2.t26') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan_2.t27') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan_2.t28') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan_2.l29')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan_2.t29') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan_2.t30') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan_2.t31') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan_2.t32') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan_2.t33') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan_2.t34') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan_2.l35')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan_2.t35') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan_2.t36') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan_2.t37') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan_2.t38') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan_2.t39') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan_2.t40') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan_2.l41')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan_2.t41') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan_2.t42') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan_2.t43') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan_2.t44') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan_2.t45') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan_2.t46') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan_2.l47')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan_2.t47') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('dedicatedHosting.pricing_plan_2.t48') }}</td>
                                <td class="process">{{ cms('dedicatedHosting.pricing_plan_2.t49') }}</td>
                                <td class="ram">{{ cms('dedicatedHosting.pricing_plan_2.t50') }}</td>
                                <td class="storage">{{ cms('dedicatedHosting.pricing_plan_2.t51') }}</td>
                                <td class="price">{{ cms('dedicatedHosting.pricing_plan_2.t52') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('dedicatedHosting.pricing_plan_2.l53')) }}" class="btn__two primary__btn">{{ cms('dedicatedHosting.pricing_plan_2.t53') }}</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    <!-- PRICING PLAN START END -->

    <!-- HOSTING FEATURE AREA -->
    <div class="dedicated-feature-area section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-670 text-center">
                    <h2 class="rts-section__title mb-0">
                        {{ cms('dedicatedHosting.hosting_feature_area.t1') }}
                    </h2>
                </div>
            </div>
            <div class="row gy-30 justify-content-center">
                <div class="col-lg-6 col-xl-4 col-md-12">
                    <div class="dedicated-feature-section">
                        <h3>{{ cms('dedicatedHosting.hosting_feature_area.t2') }}</h3>
                        <p>{{ cms('dedicatedHosting.hosting_feature_area.t3') }}</p>
                        <div class="single-feature">
                            <div class="icon">
                                <img src="{{ cms_img(cms('dedicatedHosting.hosting_feature_area.i4')) }}" alt="">
                            </div>
                            <p>{{ cms('dedicatedHosting.hosting_feature_area.t5') }}</p>
                        </div>
                        <div class="single-feature">
                            <div class="icon">
                                <img src="{{ cms_img(cms('dedicatedHosting.hosting_feature_area.i6')) }}" alt="">
                            </div>
                            <p>{{ cms('dedicatedHosting.hosting_feature_area.t7') }}</p>
                        </div>
                        <div class="single-feature">
                            <div class="icon">
                                <img src="{{ cms_img(cms('dedicatedHosting.hosting_feature_area.i8')) }}" alt="">
                            </div>
                            <p>{{ cms('dedicatedHosting.hosting_feature_area.t9') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1 col-xl-6 offset-xl-2 col-md-12">
                    <div class="dedicated-feature-image">
                        <img src="{{ cms_img(cms('dedicatedHosting.hosting_feature_area.i10')) }}" alt="" height="444" width="645">
                        <div class="feature-text">
                            <div class="seo">
                                <p>{{ cms('dedicatedHosting.hosting_feature_area.t11') }}</p>
                                <div class="score">{{ cms('dedicatedHosting.hosting_feature_area.t12') }}</div>
                            </div>
                            <div class="performance">
                                <p>{{ cms('dedicatedHosting.hosting_feature_area.t13') }}</p>
                                <div class="score">{{ cms('dedicatedHosting.hosting_feature_area.t14') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 mt--100">
                    <div class="dedicated-feature-image">
                        <img src="{{ cms_img(cms('dedicatedHosting.hosting_feature_area.i15')) }}" alt="" height="444" width="645">
                        <div class="featured-item">
                            <div class="icon">
                                <img src="{{ cms_img(cms('dedicatedHosting.hosting_feature_area.i16')) }}" alt="">
                            </div>
                            <div class="content">
                                <h6>{{ cms('dedicatedHosting.hosting_feature_area.t17') }}</h6>
                                <p>{{ cms('dedicatedHosting.hosting_feature_area.t18') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 offset-xl-2 col-lg-5 offset-lg-1 col-md-12 mt--100">
                    <div class="dedicated-feature-section">
                        <h3>{{ cms('dedicatedHosting.hosting_feature_area.t19') }}</h3>
                        <p>{{ cms('dedicatedHosting.hosting_feature_area.t20') }}</p>
                        <div class="single-feature">
                            <div class="icon">
                                <img src="{{ cms_img(cms('dedicatedHosting.hosting_feature_area.i21')) }}" alt="">
                            </div>
                            <p>{{ cms('dedicatedHosting.hosting_feature_area.t22') }}</p>
                        </div>
                        <div class="single-feature">
                            <div class="icon">
                                <img src="{{ cms_img(cms('dedicatedHosting.hosting_feature_area.i23')) }}" alt="">
                            </div>
                            <p>{{ cms('dedicatedHosting.hosting_feature_area.t24') }}</p>
                        </div>
                        <div class="single-feature">
                            <div class="icon">
                                <img src="{{ cms_img(cms('dedicatedHosting.hosting_feature_area.i25')) }}" alt="">
                            </div>
                            <p>{{ cms('dedicatedHosting.hosting_feature_area.t26') }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- HOSTING FEATURE AREA END -->

    <!-- HOSTIE QUICK FEATURE -->
    <section class="rts-feature section__padding">
        <div class="container">
            <div class="row g-30 align-items-center">
                <div class="col-lg-6">
                    <div class="rts-feature-section dedicated">
                        <h2 class="title">
                            {{ cms('dedicatedHosting.hostie_quick_feature.t1') }}
                        </h2>
                        <p>
                            {{ cms('dedicatedHosting.hostie_quick_feature.t2') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card-feature">
                        <div class="card-feature__single">
                            <div class="card-feature__single--icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                    <path d="M19.8333 0C30.787 0 39.6667 8.87969 39.6667 19.8333C39.6667 30.787 30.787 39.6667 19.8333 39.6667C8.87969 39.6667 0 30.787 0 19.8333C0 8.87969 8.87969 0 19.8333 0ZM19.8333 2.08772C10.0327 2.08772 2.08772 10.0327 2.08772 19.8333C2.08772 29.634 10.0327 37.5789 19.8333 37.5789C29.634 37.5789 37.5789 29.634 37.5789 19.8333C37.5789 10.0327 29.634 2.08772 19.8333 2.08772ZM31.0101 8.65662C31.3863 9.03291 31.4542 9.71168 31.0101 10.1329L23.4306 17.7122C23.798 18.3339 24.0088 19.059 24.0088 19.8333C24.0088 22.1394 22.1394 24.0088 19.8333 24.0088C17.5273 24.0088 15.6579 22.1394 15.6579 19.8333C15.6579 17.5273 17.5273 15.6579 19.8333 15.6579C20.6077 15.6579 21.3328 15.8687 21.9544 16.236L29.5338 8.65662C29.9415 8.24896 30.6024 8.24896 31.0101 8.65662ZM19.8333 17.7456C18.6803 17.7456 17.7456 18.6803 17.7456 19.8333C17.7456 20.9864 18.6803 21.9211 19.8333 21.9211C20.9864 21.9211 21.9211 20.9864 21.9211 19.8333C21.9211 18.6803 20.9864 17.7456 19.8333 17.7456ZM32.1693 14.1715C32.9788 15.9325 33.4035 17.8539 33.4035 19.8333C33.4035 20.4098 32.9362 20.8772 32.3596 20.8772C31.7831 20.8772 31.3158 20.4098 31.3158 19.8333C31.3158 18.1565 30.9568 16.5323 30.2724 15.0435C30.0316 14.5197 30.261 13.8998 30.7849 13.659C31.3087 13.4183 31.9285 13.6477 32.1693 14.1715ZM19.8333 6.26316C21.831 6.26316 23.7695 6.6958 25.5435 7.51973C26.0664 7.76258 26.2934 8.38331 26.0506 8.90617C25.8077 9.42904 25.187 9.65604 24.6641 9.41319C23.1642 8.71657 21.5257 8.35088 19.8333 8.35088C13.4917 8.35088 8.35088 13.4917 8.35088 19.8333C8.35088 20.4098 7.88353 20.8772 7.30702 20.8772C6.73051 20.8772 6.26316 20.4098 6.26316 19.8333C6.26316 12.3387 12.3387 6.26316 19.8333 6.26316Z" fill="white" />
                                </svg>
                            </div>
                            <h5 class="card-feature__single--title">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t3') }}
                            </h5>
                            <p class="card-feature__single--description">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t4') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card-feature">
                        <div class="card-feature__single">
                            <div class="card-feature__single--icon">
                                <svg width="48" height="32" viewBox="0 0 48 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.1992 20H23.1992V5.60004H15.1992V20ZM16.7992 7.20004H21.5992V18.4H16.7992V7.20004Z" fill="#2D3C58" />
                                    <path d="M24.7988 20H32.7988V5.60004H24.7988V20ZM26.3988 7.20004H31.1988V18.4H26.3988V7.20004Z" fill="#2D3C58" />
                                    <path d="M5.59961 20H13.5996V5.60004H5.59961V20ZM7.19961 7.20004H11.9996V18.4H7.19961V7.20004Z" fill="#2D3C58" />
                                    <path d="M34.3984 20H42.3984V5.60004H34.3984V20ZM35.9984 7.20004H40.7984V18.4H35.9984V7.20004Z" fill="#2D3C58" />
                                    <path d="M47.2 10.4C47.6418 10.4 48 10.0418 48 9.60005V3.20005C48 1.87455 46.9255 0.800049 45.6 0.800049H2.4C1.0745 0.800049 0 1.87455 0 3.20005V9.60005C0 10.0418 0.3582 10.4 0.8 10.4C1.2418 10.4 1.6 10.7582 1.6 11.2C1.6 11.6418 1.2418 12 0.8 12C0.3582 12 0 12.3582 0 12.8V24C0 24.4418 0.3582 24.8 0.8 24.8H4V30.4C4 30.8418 4.3582 31.2 4.8 31.2H17.6C18.0418 31.2 18.4 30.8418 18.4 30.4V28.8C18.4 28.3582 18.7582 28 19.2 28C19.4158 27.9993 19.6223 28.0879 19.7704 28.2448C19.9188 28.3913 20.0016 28.5915 20 28.8V30.4C20 30.8418 20.3582 31.2 20.8 31.2H43.2C43.6418 31.2 44 30.8418 44 30.4V24.8H47.2C47.6418 24.8 48 24.4418 48 24V12.8C48 12.3582 47.6418 12 47.2 12C46.7582 12 46.4 11.6418 46.4 11.2C46.4 10.7582 46.7582 10.4 47.2 10.4ZM42.4 29.6H40.8V26.4H39.2V29.6H37.6V26.4H36V29.6H34.4V26.4H32.8V29.6H31.2V26.4H29.6V29.6H28V26.4H26.4V29.6H24.8V26.4H23.2V29.6H21.6V28.8C21.5943 27.4769 20.5231 26.4057 19.2 26.4C17.8745 26.4 16.8 27.4745 16.8 28.8V29.6H15.2V26.4H13.6V29.6H12V26.4H10.4V29.6H8.8V26.4H7.2V29.6H5.6V24.8H42.4V29.6ZM46.4 8.93685C45.1501 9.37795 44.4944 10.7488 44.9355 11.9987C45.1771 12.6832 45.7155 13.2216 46.4 13.4632V23.2H1.6V13.4632C2.8499 13.0221 3.5056 11.6512 3.0645 10.4013C2.8229 9.71685 2.2845 9.17845 1.6 8.93685V3.20005C1.6 2.75825 1.9582 2.40005 2.4 2.40005H45.6C46.0418 2.40005 46.4 2.75825 46.4 3.20005V8.93685Z" fill="#2D3C58" />
                                </svg>
                            </div>
                            <h5 class="card-feature__single--title">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t5') }}
                            </h5>
                            <p class="card-feature__single--description">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t6') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card-feature">
                        <div class="card-feature__single">
                            <div class="card-feature__single--icon">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M35 5H5C4.33696 5 3.70107 5.26339 3.23223 5.73223C2.76339 6.20107 2.5 6.83696 2.5 7.5V32.5C2.5 33.163 2.76339 33.7989 3.23223 34.2678C3.70107 34.7366 4.33696 35 5 35H35C35.663 35 36.2989 34.7366 36.7678 34.2678C37.2366 33.7989 37.5 33.163 37.5 32.5V7.5C37.5 6.83696 37.2366 6.20107 36.7678 5.73223C36.2989 5.26339 35.663 5 35 5V5ZM5 7.5H12.5V32.5H5V7.5ZM35 32.5H15V7.5H35V32.5Z" fill="#2D3C58" />
                                </svg>
                            </div>
                            <h5 class="card-feature__single--title">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t7') }}
                            </h5>
                            <p class="card-feature__single--description">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t8') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card-feature">
                        <div class="card-feature__single">
                            <div class="card-feature__single--icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                    <path d="M19.8333 0C30.787 0 39.6667 8.87969 39.6667 19.8333C39.6667 30.787 30.787 39.6667 19.8333 39.6667C8.87969 39.6667 0 30.787 0 19.8333C0 8.87969 8.87969 0 19.8333 0ZM19.8333 2.08772C10.0327 2.08772 2.08772 10.0327 2.08772 19.8333C2.08772 29.634 10.0327 37.5789 19.8333 37.5789C29.634 37.5789 37.5789 29.634 37.5789 19.8333C37.5789 10.0327 29.634 2.08772 19.8333 2.08772ZM31.0101 8.65662C31.3863 9.03291 31.4542 9.71168 31.0101 10.1329L23.4306 17.7122C23.798 18.3339 24.0088 19.059 24.0088 19.8333C24.0088 22.1394 22.1394 24.0088 19.8333 24.0088C17.5273 24.0088 15.6579 22.1394 15.6579 19.8333C15.6579 17.5273 17.5273 15.6579 19.8333 15.6579C20.6077 15.6579 21.3328 15.8687 21.9544 16.236L29.5338 8.65662C29.9415 8.24896 30.6024 8.24896 31.0101 8.65662ZM19.8333 17.7456C18.6803 17.7456 17.7456 18.6803 17.7456 19.8333C17.7456 20.9864 18.6803 21.9211 19.8333 21.9211C20.9864 21.9211 21.9211 20.9864 21.9211 19.8333C21.9211 18.6803 20.9864 17.7456 19.8333 17.7456ZM32.1693 14.1715C32.9788 15.9325 33.4035 17.8539 33.4035 19.8333C33.4035 20.4098 32.9362 20.8772 32.3596 20.8772C31.7831 20.8772 31.3158 20.4098 31.3158 19.8333C31.3158 18.1565 30.9568 16.5323 30.2724 15.0435C30.0316 14.5197 30.261 13.8998 30.7849 13.659C31.3087 13.4183 31.9285 13.6477 32.1693 14.1715ZM19.8333 6.26316C21.831 6.26316 23.7695 6.6958 25.5435 7.51973C26.0664 7.76258 26.2934 8.38331 26.0506 8.90617C25.8077 9.42904 25.187 9.65604 24.6641 9.41319C23.1642 8.71657 21.5257 8.35088 19.8333 8.35088C13.4917 8.35088 8.35088 13.4917 8.35088 19.8333C8.35088 20.4098 7.88353 20.8772 7.30702 20.8772C6.73051 20.8772 6.26316 20.4098 6.26316 19.8333C6.26316 12.3387 12.3387 6.26316 19.8333 6.26316Z" fill="white" />
                                </svg>
                            </div>
                            <h5 class="card-feature__single--title">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t9') }}
                            </h5>
                            <p class="card-feature__single--description">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t10') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card-feature">
                        <div class="card-feature__single">
                            <div class="card-feature__single--icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                                    <path d="M19.8333 0C30.787 0 39.6667 8.87969 39.6667 19.8333C39.6667 30.787 30.787 39.6667 19.8333 39.6667C8.87969 39.6667 0 30.787 0 19.8333C0 8.87969 8.87969 0 19.8333 0ZM19.8333 2.08772C10.0327 2.08772 2.08772 10.0327 2.08772 19.8333C2.08772 29.634 10.0327 37.5789 19.8333 37.5789C29.634 37.5789 37.5789 29.634 37.5789 19.8333C37.5789 10.0327 29.634 2.08772 19.8333 2.08772ZM31.0101 8.65662C31.3863 9.03291 31.4542 9.71168 31.0101 10.1329L23.4306 17.7122C23.798 18.3339 24.0088 19.059 24.0088 19.8333C24.0088 22.1394 22.1394 24.0088 19.8333 24.0088C17.5273 24.0088 15.6579 22.1394 15.6579 19.8333C15.6579 17.5273 17.5273 15.6579 19.8333 15.6579C20.6077 15.6579 21.3328 15.8687 21.9544 16.236L29.5338 8.65662C29.9415 8.24896 30.6024 8.24896 31.0101 8.65662ZM19.8333 17.7456C18.6803 17.7456 17.7456 18.6803 17.7456 19.8333C17.7456 20.9864 18.6803 21.9211 19.8333 21.9211C20.9864 21.9211 21.9211 20.9864 21.9211 19.8333C21.9211 18.6803 20.9864 17.7456 19.8333 17.7456ZM32.1693 14.1715C32.9788 15.9325 33.4035 17.8539 33.4035 19.8333C33.4035 20.4098 32.9362 20.8772 32.3596 20.8772C31.7831 20.8772 31.3158 20.4098 31.3158 19.8333C31.3158 18.1565 30.9568 16.5323 30.2724 15.0435C30.0316 14.5197 30.261 13.8998 30.7849 13.659C31.3087 13.4183 31.9285 13.6477 32.1693 14.1715ZM19.8333 6.26316C21.831 6.26316 23.7695 6.6958 25.5435 7.51973C26.0664 7.76258 26.2934 8.38331 26.0506 8.90617C25.8077 9.42904 25.187 9.65604 24.6641 9.41319C23.1642 8.71657 21.5257 8.35088 19.8333 8.35088C13.4917 8.35088 8.35088 13.4917 8.35088 19.8333C8.35088 20.4098 7.88353 20.8772 7.30702 20.8772C6.73051 20.8772 6.26316 20.4098 6.26316 19.8333C6.26316 12.3387 12.3387 6.26316 19.8333 6.26316Z" fill="white" />
                                </svg>
                            </div>
                            <h5 class="card-feature__single--title">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t11') }}
                            </h5>
                            <p class="card-feature__single--description">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t12') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card-feature">
                        <div class="card-feature__single">
                            <div class="card-feature__single--icon">
                                <svg width="37" height="29" viewBox="0 0 37 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M35.7716 13.1458L27.5948 4.48282C27.0923 3.94981 26.2534 3.9255 25.7204 4.42847C25.1882 4.93102 25.1635 5.77031 25.6665 6.30291L32.9845 14.0554L25.6665 21.8088C25.1635 22.3413 25.1882 23.1802 25.7204 23.6832C25.9767 23.925 26.3042 24.0447 26.6305 24.0447C26.9828 24.0447 27.3346 23.9051 27.5949 23.6297L35.7717 14.9663C36.2538 14.455 36.2538 13.6567 35.7716 13.1458Z" fill="#2D3C58" />
                                    <path d="M11.2407 21.8082L3.92312 14.0552L11.2407 6.30236C11.7432 5.76976 11.7189 4.9304 11.1863 4.42791C10.6541 3.92536 9.81434 3.94967 9.31186 4.48226L1.13507 13.1452C0.652892 13.6561 0.652892 14.4548 1.13507 14.9658L9.31227 23.6292C9.57304 23.9054 9.92442 24.0447 10.2767 24.0447C10.6029 24.0447 10.9304 23.9244 11.1863 23.6826C11.7194 23.1801 11.7432 22.3408 11.2407 21.8082Z" fill="#2D3C58" />
                                    <path d="M20.5996 0.0151505C19.8761 -0.0944488 19.199 0.402305 19.0885 1.12585L15.199 26.5844C15.0885 27.3083 15.5857 27.9851 16.3097 28.0956C16.3778 28.1057 16.4449 28.1106 16.5117 28.1106C17.1557 28.1106 17.7205 27.6408 17.8208 26.9849L21.7103 1.52634C21.8208 0.802304 21.3236 0.125648 20.5996 0.0151505Z" fill="#2D3C58" />
                                </svg>
                            </div>
                            <h5 class="card-feature__single--title">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t13') }}
                            </h5>
                            <p class="card-feature__single--description">
                                {{ cms('dedicatedHosting.hostie_quick_feature.t14') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HOSTIE QUICK FEATURE END -->

    <!-- HOSTIE CLIENT FEEDBACK AREA -->
    <div class="rts-client-feedback dedicated-feedback-bg section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-500 text-center">
                    <h2 class="rts-section__title">{{ cms('dedicatedHosting.hostie_client_feedback_area.t1') }}</h2>
                    <p class="rts-section__description">{{ cms('dedicatedHosting.hostie_client_feedback_area.t2') }}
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
                                    <p class="feedback-card__single--text">{{ cms('dedicatedHosting.hostie_client_feedback_area.t3') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('dedicatedHosting.hostie_client_feedback_area.i4')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('dedicatedHosting.hostie_client_feedback_area.t5') }}</h6>
                                            <span>{{ cms('dedicatedHosting.hostie_client_feedback_area.t6') }}</span>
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
                                    <p class="feedback-card__single--text">{{ cms('dedicatedHosting.hostie_client_feedback_area.t7') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('dedicatedHosting.hostie_client_feedback_area.i8')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('dedicatedHosting.hostie_client_feedback_area.t9') }}</h6>
                                            <span>{{ cms('dedicatedHosting.hostie_client_feedback_area.t10') }}</span>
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
                                    <p class="feedback-card__single--text">{{ cms('dedicatedHosting.hostie_client_feedback_area.t11') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('dedicatedHosting.hostie_client_feedback_area.i12')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('dedicatedHosting.hostie_client_feedback_area.t13') }}</h6>
                                            <span>{{ cms('dedicatedHosting.hostie_client_feedback_area.t14') }}</span>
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
                                    <p class="feedback-card__single--text">{{ cms('dedicatedHosting.hostie_client_feedback_area.t15') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('dedicatedHosting.hostie_client_feedback_area.i16')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('dedicatedHosting.hostie_client_feedback_area.t17') }}</h6>
                                            <span>{{ cms('dedicatedHosting.hostie_client_feedback_area.t18') }}</span>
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
    <div class="rts-hosting-faq bg-white section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('dedicatedHosting.shared_hosting_faq.t1') }}</h2>
                    </div>
                    <div class="rts-faq__accordion">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('dedicatedHosting.shared_hosting_faq.t2') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('dedicatedHosting.shared_hosting_faq.t3') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('dedicatedHosting.shared_hosting_faq.t4') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('dedicatedHosting.shared_hosting_faq.t5') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('dedicatedHosting.shared_hosting_faq.t6') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('dedicatedHosting.shared_hosting_faq.t7') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('dedicatedHosting.shared_hosting_faq.t8') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('dedicatedHosting.shared_hosting_faq.t9') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="five">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('dedicatedHosting.shared_hosting_faq.t10') }}
                                    </h4>
                                </div>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('dedicatedHosting.shared_hosting_faq.t11') }}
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
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('dedicatedHosting.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('dedicatedHosting.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us rts-btn rts-btn-secondary" data-sal="slide-left" data-sal-delay="100" data-sal-duration="800">{{ cms('dedicatedHosting.hostie_cta.t3') }}</a>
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