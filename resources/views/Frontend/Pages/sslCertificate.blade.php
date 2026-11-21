@extends('Frontend.Layouts.app')
@section('title', cms('sslCertificate.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row justify-content-sm-center">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content w-550">
                        <span class="starting__price" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('sslCertificate.header_area.t1') }}</span>
                        <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('sslCertificate.header_area.t2') }}
                        </h1>
                        <p class="slogan" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('sslCertificate.header_area.t3') }}</p>
                        <div class="hosting-action">
                            <a href="{{ cms_url(cms('sslCertificate.header_area.l4')) }}" class="btn__two secondary__bg secondary__color">{{ cms('sslCertificate.header_area.t5') }} <i class="fa-regular fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image business-mail__image">
                        <img src="{{ cms_img(cms('sslCertificate.header_area.i6')) }}" alt="">
                        <img class="shape-image one" src="{{ cms_img(cms('sslCertificate.header_area.i7')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- PRICING PLAN START -->
    <div class="rts-pricing-plan alice__blue section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-530 text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        {{ cms('sslCertificate.pricing_plan_start.t1') }}
                    </h2>
                    <p class="rts-section__description w-430" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                        {{ cms('sslCertificate.pricing_plan_start.t2') }}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-5">
                        <div class="rts-pricing-plan__tab plan__tab">
                            <div class="tab__button">
                                <div class="tab__button__item">
                                    <button class="active tab__price" data-tab="monthly">{{ cms('sslCertificate.pricing_plan_start.t3') }}</button>
                                    <button class="tab__price" data-tab="yearly">{{ cms('sslCertificate.pricing_plan_start.t4') }}</button>
                                </div>
                            </div>
                            <div class="discount">
                                <span class="line"><img src="{{ cms_img(cms('sslCertificate.pricing_plan_start.i5')) }}" height="20" width="85" alt=""></span>
                                <p>{{ cms('sslCertificate.pricing_plan_start.t6') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- PRICING PLAN -->
                <div class="price__content open" id="monthly">
                    <div class="row g-30 monthly">
                        @include('Frontend.Partials.plan-cards', ['plans' => cms('sslCertificate.plans.monthly')])
                    </div>
                </div>

                <!-- PRICING PLAN -->
                <div class="price__content" id="yearly">
                    <div class="row g-30 yearly">
                        @include('Frontend.Partials.plan-cards', ['plans' => cms('sslCertificate.plans.yearly')])
                    </div>
                </div>
            </div>
            <div class="view-plan-btn">
                <a href="{{ cms_url(cms('sslCertificate.pricing_plan_2.l102')) }}" class="btn long-btn">{{ cms('sslCertificate.pricing_plan_2.t103') }}</a>
            </div>
        </div>
    </div>
    <!-- PRICING PLAN START END -->

    <!-- HOSTIE FEATURE AREA -->
    <section class="rts-feature-six section__padding business">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-530 text-center">
                    <h3 class="rts-section__title font-size-h3" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('sslCertificate.hostie_feature_area.t1') }}</h3>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('sslCertificate.hostie_feature_area.t2') }}</p>
                </div>
            </div>
            <div class="row gy-30">
                <div class="col-lg-3 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                    <div class="single__feature">
                        <div class="single__feature--box hover-enabled text-center">
                            <div class="single__feature--box-icon without-icon-bg m-auto">
                                <img src="{{ cms_img(cms('sslCertificate.hostie_feature_area.i3')) }}" alt="">
                            </div>
                            <h5 class="single__feature--box-title">
                                {{ cms('sslCertificate.hostie_feature_area.t4') }}
                            </h5>
                            <p class="single__feature--box-description">
                                {{ cms('sslCertificate.hostie_feature_area.t5') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800">
                    <div class="single__feature">
                        <div class="single__feature--box hover-enabled text-center">
                            <div class="single__feature--box-icon without-icon-bg m-auto">
                                <img src="{{ cms_img(cms('sslCertificate.hostie_feature_area.i6')) }}" alt="">
                            </div>
                            <h5 class="single__feature--box-title">
                                {{ cms('sslCertificate.hostie_feature_area.t7') }}
                            </h5>
                            <p class="single__feature--box-description">
                                {{ cms('sslCertificate.hostie_feature_area.t8') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="700" data-sal-duration="800">
                    <div class="single__feature">
                        <div class="single__feature--box hover-enabled text-center">
                            <div class="single__feature--box-icon without-icon-bg m-auto">
                                <img src="{{ cms_img(cms('sslCertificate.hostie_feature_area.i9')) }}" alt="">
                            </div>
                            <h5 class="single__feature--box-title">
                                {{ cms('sslCertificate.hostie_feature_area.t10') }}
                            </h5>
                            <p class="single__feature--box-description">
                                {{ cms('sslCertificate.hostie_feature_area.t11') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="800" data-sal-duration="800">
                    <div class="single__feature">
                        <div class="single__feature--box hover-enabled text-center">
                            <div class="single__feature--box-icon without-icon-bg m-auto">
                                <img src="{{ cms_img(cms('sslCertificate.hostie_feature_area.i12')) }}" alt="">
                            </div>
                            <h5 class="single__feature--box-title">
                                {{ cms('sslCertificate.hostie_feature_area.t13') }}
                            </h5>
                            <p class="single__feature--box-description">
                                {{ cms('sslCertificate.hostie_feature_area.t14') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HOSTIE FEATURE AREA END -->

    <!-- FREE SSL -->
    <div class="rts-affiliate-feature">
        <div class="container">
            <div class="row align-items-center justify-content-md-center g-30">
                <div class="col-lg-6">
                    <div class="affiliate-feature-content">
                        <h3 class="title font-40">{{ cms('sslCertificate.free_ssl.t1') }}</h3>
                        <p class="description w-470">{{ cms('sslCertificate.free_ssl.t2') }}</p>
                        <div class="single-feature">
                            <div class="single-item">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('sslCertificate.free_ssl.i3')) }}" alt="">
                                </div>
                                <h5 class="content">{{ cms('sslCertificate.free_ssl.t4') }}</h5>
                            </div>
                            <div class="single-item">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('sslCertificate.free_ssl.i5')) }}" alt="">
                                </div>
                                <h5 class="content">{{ cms('sslCertificate.free_ssl.t6') }}</h5>
                            </div>
                            <div class="single-item">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('sslCertificate.free_ssl.i7')) }}" alt="">
                                </div>
                                <h5 class="content">{{ cms('sslCertificate.free_ssl.t8') }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="affiliate-feature-img">
                        <img src="{{ cms_img(cms('sslCertificate.free_ssl.i9')) }}" height="500" width="645" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FREE SSL END -->

    <!-- FEATURE AREA START -->
    <div class="rts-feature-area section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section mb-md-0 w-550 text-center">
                    <h3 class="rts-section__title font-size-h3" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('sslCertificate.feature_area_start.t1') }}</h3>
                    <p class="rts-section__description w-500" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('sslCertificate.feature_area_start.t2') }}</p>
                </div>
            </div>

            <div class="section-inner">
                <div class="feature-wrapper">
                    <div class="row g-5 inner-separator">
                        <div class="col-lg-4 col-md-6 col-sm-6 mt--0 pt--50">
                            <div class="feature-wrapper text-center">
                                <div class="overlay"></div>
                                <div class="icon clip-text">
                                    <h2 class="text-clip">{{ cms('sslCertificate.feature_area_start.t3') }}</h2>
                                </div>
                                <div class="content">
                                    <h4 class="title">{{ cms('sslCertificate.feature_area_start.t4') }}</h4>
                                    <p class="desc">{{ cms('sslCertificate.feature_area_start.t5') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 mt--0 pt--50">
                            <div class="feature-wrapper text-center">
                                <div class="overlay"></div>
                                <div class="icon clip-text">
                                    <h2 class="text-clip">{{ cms('sslCertificate.feature_area_start.t6') }}</h2>
                                </div>
                                <div class="content">
                                    <h4 class="title">{{ cms('sslCertificate.feature_area_start.t7') }}</h4>
                                    <p class="desc">{{ cms('sslCertificate.feature_area_start.t8') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 mt--0 pt--50">
                            <div class="feature-wrapper text-center">
                                <div class="overlay"></div>
                                <div class="icon clip-text">
                                    <h2 class="text-clip">{{ cms('sslCertificate.feature_area_start.t9') }}</h2>
                                </div>
                                <div class="content">
                                    <h4 class="title">{{ cms('sslCertificate.feature_area_start.t10') }}</h4>
                                    <p class="desc">{{ cms('sslCertificate.feature_area_start.t11') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FEATURE AREA END-->

    <!-- SHARED HOSTING FAQ -->
    <div class="rts-hosting-faq">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title mb-0" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('sslCertificate.shared_hosting_faq.t1') }}</h2>
                    </div>
                    <div class="rts-faq__accordion">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('sslCertificate.shared_hosting_faq.t2') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('sslCertificate.shared_hosting_faq.t3') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('sslCertificate.shared_hosting_faq.t4') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('sslCertificate.shared_hosting_faq.t5') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('sslCertificate.shared_hosting_faq.t6') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('sslCertificate.shared_hosting_faq.t7') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('sslCertificate.shared_hosting_faq.t8') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('sslCertificate.shared_hosting_faq.t9') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="five">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('sslCertificate.shared_hosting_faq.t10') }}
                                    </h4>
                                </div>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('sslCertificate.shared_hosting_faq.t11') }}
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
    <div class="rts-cta-two shared-page-bg pt--120">
        <div class="container">
            <div class="row">
                <div class="rts-cta-two__wrapper">
                    <div class="cta__shape"></div>
                    <div class="cta-content">
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('sslCertificate.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('sslCertificate.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us rts-btn rts-btn-secondary">{{ cms('sslCertificate.hostie_cta.t3') }}</a>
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