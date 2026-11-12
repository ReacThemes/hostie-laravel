@extends('Frontend.Layouts.app')
@section('title', cms('paymentMethod.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-area">
                        <div class="rts-hosting-banner rts-hosting-banner__content pricing__banner">
                            <span class="starting__price" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('paymentMethod.header_area.t1') }}</span>
                            <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                                {{ cms('paymentMethod.header_area.t2') }}
                            </h1>
                            <p class="slogan" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('paymentMethod.header_area.t3') }}</p>
                            <div class="hosting-action">
                                <a href="{{ cms_url(cms('paymentMethod.header_area.l4')) }}" class="btn__two secondary__bg secondary__color">{{ cms('paymentMethod.header_area.t5') }} <i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                        </div>
                        <div class="rts-hosting-banner__image pricing-compare">
                            <img src="{{ cms_img(cms('paymentMethod.header_area.i6')) }}" alt="">
                            <div class="shape__image">
                                <img src="{{ cms_img(cms('paymentMethod.header_area.i7')) }}" alt="" class="shape__image--one show-hide">
                                <img src="{{ cms_img(cms('paymentMethod.header_area.i8')) }}" alt="" class="shape__image--two top-bottom">
                                <img src="{{ cms_img(cms('paymentMethod.header_area.i9')) }}" alt="" class="shape__image--three">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- payment option start-->
    <section class="rts-payment-option section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-440 text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('paymentMethod.header_area.t10') }}</h2>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('paymentMethod.header_area.t11') }}</p>
                </div>
            </div>
            <div class="section-inner">
                <div class="row g-5 justify-content-center">
                    <div class="col-lg-6">
                        <div class="payment-method-wrapper">
                            <h3 class="heading-title">{{ cms('paymentMethod.header_area.t12') }}</h3>
                            <ul class="brand-area">
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i13')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i14')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i15')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i16')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i17')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i18')) }}" alt=""></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="payment-method-wrapper method-2">
                            <h3 class="heading-title">{{ cms('paymentMethod.header_area.t19') }}</h3>
                            <ul class="brand-area">
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i20')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i21')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i22')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i23')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i24')) }}" alt=""></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="payment-method-wrapper method-3">
                            <h3 class="heading-title">{{ cms('paymentMethod.header_area.t25') }}</h3>
                            <ul class="brand-area">
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i26')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i27')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i28')) }}" alt=""></a>
                                </li>
                                <li>
                                    <a href="#"><img src="{{ cms_img(cms('paymentMethod.header_area.i29')) }}" alt=""></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- payment option end-->

    <!-- SUPPORT AREA -->
    <div class="rts-support black__friday--support">
        <div class="container">
            <div class="row">
                <div class="rts-support__wrapper">
                    <div class="rts-support__wrapper--content">
                        <h3 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('paymentMethod.support_area.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('paymentMethod.support_area.t2') }}
                        </p>
                        <div class="feature" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('paymentMethod.support_area.t3') }}</li>
                                <li class="feature__item">{{ cms('paymentMethod.support_area.t4') }}</li>
                            </ul>
                        </div>
                        <a href="{{ cms_url(cms('paymentMethod.support_area.l5')) }}" class="rts-btn rts-btn-primary support-btn">{{ cms('paymentMethod.support_area.t6') }} <i class="fa-regular fa-chevron-right"></i></a>
                    </div>
                    <div class="rts-support__wrapper--image" data-sal="slide-left" data-sal-delay="400" data-sal-duration="800">
                        <img src="{{ cms_img(cms('paymentMethod.support_area.i7')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SUPPORT AREA END -->

    <!-- SHARED HOSTING FAQ -->
    <div class="rts-hosting-faq section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title mb-0" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('paymentMethod.shared_hosting_faq.t1') }}</h2>
                    </div>
                    <div class="rts-faq__accordion" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('paymentMethod.shared_hosting_faq.t2') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('paymentMethod.shared_hosting_faq.t3') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('paymentMethod.shared_hosting_faq.t4') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('paymentMethod.shared_hosting_faq.t5') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('paymentMethod.shared_hosting_faq.t6') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('paymentMethod.shared_hosting_faq.t7') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('paymentMethod.shared_hosting_faq.t8') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('paymentMethod.shared_hosting_faq.t9') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="five">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('paymentMethod.shared_hosting_faq.t10') }}
                                    </h4>
                                </div>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('paymentMethod.shared_hosting_faq.t11') }}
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
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('paymentMethod.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('paymentMethod.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us primary__btn btn__two secondary__bg secondary__color">{{ cms('paymentMethod.hostie_cta.t3') }}</a>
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