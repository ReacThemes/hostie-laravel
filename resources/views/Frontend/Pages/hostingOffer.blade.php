@extends('Frontend.Layouts.app')
@section('title', cms('hostingOffer.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerSeven')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <!-- HERO BANNER SIX -->
    <div class="hero-banner-slide position-relative fix add__banner">
        <div class="hero-banner-slider-wrapper">
            <div class="banner-slider-active">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="rts-hosting-banner hosting__offer__bg" style="background-image: url({{ cms_img(cms('hostingOffer.hero_banner_six.i1')) }});">
                            <div class="container">
                                <div class="row justify-content-md-center justify-content-lg-start">
                                    <div class="col-lg-4">
                                        <div class="banner-area">
                                            <div class="banner-area__content">
                                                <img src="{{ cms_img(cms('hostingOffer.hero_banner_six.i2')) }}" alt="">
                                                <h3 class="banner-area__content__title">{{ cms('hostingOffer.hero_banner_six.t3') }} <span>{{ cms('hostingOffer.hero_banner_six.t4') }}</span> {{ cms('hostingOffer.hero_banner_six.t5') }}</h3>
                                                <a href="#" class="banner-area__content__link">{{ cms('hostingOffer.hero_banner_six.t6') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="rts-hosting-banner hosting__offer__bg" style="background-image: url({{ cms_img(cms('hostingOffer.hero_banner_six.i7')) }});">
                            <div class="container">
                                <div class="row justify-content-md-center justify-content-lg-start">
                                    <div class="col-lg-6">
                                        <div class="banner-area style__two">
                                            <div class="banner-area__content">
                                                <img src="{{ cms_img(cms('hostingOffer.hero_banner_six.i8')) }}" alt="">

                                                <a href="#" class="banner-area__content__link">{{ cms('hostingOffer.hero_banner_six.t9') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slider-arrow">
                    <button class="rts-slider-btn swiper-btn-next"><i class="fa-sharp fa-solid fa-chevron-left"></i></button>
                    <button class="rts-slider-btn swiper-btn-prev"><i class="fa-sharp fa-solid fa-chevron-right"></i></button>
                </div>
                <div class="slider-dots"></div>
            </div>
        </div>
    </div>
    <!-- HERO BANNER SIX END -->


    <!-- PRICING PLAN START -->
    <div class="rts-pricing-plan  alice__blue section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section text-center">
                    <h2 class="rts-section__title " data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('hostingOffer.pricing_plan_start.t1') }}</h2>
                    <p class="rts-section__description w-420" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('hostingOffer.pricing_plan_start.t2') }}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="row justify-content-center" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                    <div class="col-lg-4 col-md-5">
                        <div class="rts-pricing-plan__tab plan__tab">
                            <div class="tab__button">
                                <div class="tab__button__item">
                                    <button class="active tab__price" data-tab="monthly">{{ cms('hostingOffer.pricing_plan_start.t3') }}</button>
                                    <button class="tab__price" data-tab="yearly">{{ cms('hostingOffer.pricing_plan_start.t4') }}</button>
                                </div>
                            </div>
                            <div class="discount">
                                <span class="line"><img src="{{ cms_img(cms('hostingOffer.pricing_plan_start.i5')) }}" height="20" width="85" alt=""></span>
                                <p>{{ cms('hostingOffer.pricing_plan_start.t6') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- PRICING PLAN -->
                <div class="price__content open" id="monthly">
                    <div class="row g-30 monthly">
                        @include('Frontend.Partials.plan-cards', ['plans' => cms('hostingOffer.plans.monthly')])
                    </div>
                </div>

                <!-- PRICING PLAN -->
                <div class="price__content" id="yearly">
                    <div class="row g-30 yearly">
                        @include('Frontend.Partials.plan-cards', ['plans' => cms('hostingOffer.plans.yearly')])
                    </div>
                </div>
            </div>
            <div class="view-plan-btn">
                <a href="{{ cms_url(cms('hostingOffer.pricing_plan_2.l98_url')) }}" class="btn long-btn">{{ cms('hostingOffer.pricing_plan_2.t98') }}</a>
            </div>
        </div>
    </div>
    <!-- PRICING PLAN START END -->

    <!-- HOSTIE SECURITY ANNOUNCEMENT SECTION -->
    <section class="rts-hosting-feature-two section__padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="rts-hosting-feature-two__image" data-sal="slide-right" data-sal-delay="100" data-sal-duration="800">
                        <img src="{{ cms_img(cms('hostingOffer.hostie_security_announcement_section.i1')) }}" alt="">
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <div class="rts-hosting-feature-two__content">
                        <div class="rts-section__two">
                            <h6 class="sub__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('hostingOffer.hostie_security_announcement_section.t2') }}</h6>
                            <h2 class="title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('hostingOffer.hostie_security_announcement_section.t3') }}</h2>
                            <p class="description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('hostingOffer.hostie_security_announcement_section.t4') }}</p>
                        </div>
                        <div class="feature" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('hostingOffer.hostie_security_announcement_section.t5') }}</li>
                                <li class="feature__item">{{ cms('hostingOffer.hostie_security_announcement_section.t6') }}</li>
                                <li class="feature__item">{{ cms('hostingOffer.hostie_security_announcement_section.t7') }}</li>
                            </ul>
                        </div>
                        <a href="" class="rts-btn rts-btn-secondary" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800">{{ cms('hostingOffer.hostie_security_announcement_section.t8') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HOSTIE SECURITY ANNOUNCEMENT SECTION END -->

    <!-- SUPPORT AREA -->
    <div class="rts-support black__friday--support">
        <div class="container">
            <div class="row">
                <div class="rts-support__wrapper">
                    <div class="rts-support__wrapper--content">
                        <h3 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('hostingOffer.support_area.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('hostingOffer.support_area.t2') }}
                        </p>
                        <div class="feature" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('hostingOffer.support_area.t3') }}</li>
                                <li class="feature__item">{{ cms('hostingOffer.support_area.t4') }}</li>
                            </ul>
                        </div>
                        <a href="#" class="rts-btn rts-btn-primary support-btn">{{ cms('hostingOffer.support_area.t5') }} <i class="fa-regular fa-chevron-right"></i></a>
                    </div>
                    <div class="rts-support__wrapper--image" data-sal="slide-left" data-sal-delay="400" data-sal-duration="800">
                        <img src="{{ cms_img(cms('hostingOffer.support_area.i6')) }}" alt="">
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
                        <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('hostingOffer.shared_hosting_faq.t1') }}</h2>
                        <p class="rts-section__description w-450" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            {{ cms('hostingOffer.shared_hosting_faq.t2') }}
                        </p>
                    </div>
                    <div class="rts-faq__accordion" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <h4 class="accordion-header" id="first">
                                    <div class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('hostingOffer.shared_hosting_faq.t3') }}
                                    </div>
                                </h4>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('hostingOffer.shared_hosting_faq.t4') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header" id="two">
                                    <div class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('hostingOffer.shared_hosting_faq.t5') }}
                                    </div>
                                </h4>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('hostingOffer.shared_hosting_faq.t6') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header" id="three">
                                    <div class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('hostingOffer.shared_hosting_faq.t7') }}
                                    </div>
                                </h4>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('hostingOffer.shared_hosting_faq.t8') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h4 class="accordion-header" id="four">
                                    <div class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('hostingOffer.shared_hosting_faq.t9') }}
                                    </div>
                                </h4>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('hostingOffer.shared_hosting_faq.t10') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header" id="five">
                                    <div class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('hostingOffer.shared_hosting_faq.t11') }}
                                    </div>
                                </h4>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('hostingOffer.shared_hosting_faq.t12') }}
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
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('hostingOffer.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('hostingOffer.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us primary__btn btn__two secondary__bg secondary__color">{{ cms('hostingOffer.hostie_cta.t3') }}</a>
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