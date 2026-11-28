@extends('Frontend.Layouts.app')
@section('title', cms('blackFriday.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-area">
                        <div class="rts-hosting-banner rts-hosting-banner__content black__friday-width">
                            <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                                {{ cms('blackFriday.header_area.t1') }} <span class="position-bg"><img src="{{ cms_img(cms('blackFriday.header_area.i2')) }}" alt=""></span>
                                {{ cms('blackFriday.header_area.t3') }}
                            </h1>
                            <p class="description">
                                {{ cms('blackFriday.header_area.t4') }} <br>
                            {{ cms('blackFriday.header_area.t5') }}
                            </p>
                            <a href="#" class="start-tour">{{ cms('blackFriday.header_area.t6') }} </a>
                        </div>
                        <div class="rts-hosting-banner__image black-friday">
                            <img src="{{ cms_img(cms('blackFriday.header_area.i7')) }}" alt="">
                        </div>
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
                <div class="rts-section text-center">
                    <h2 class="rts-section__title " data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('blackFriday.pricing_plan_start.t1') }}</h2>
                    <p class="rts-section__description w-420" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('blackFriday.pricing_plan_start.t2') }}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-5">
                        <div class="rts-pricing-plan__tab plan__tab">
                            <div class="tab__button">
                                <div class="tab__button__item">
                                    <button class="active tab__price" data-tab="monthly">{{ cms('blackFriday.pricing_plan_start.t3') }}</button>
                                    <button class="tab__price" data-tab="yearly">{{ cms('blackFriday.pricing_plan_start.t4') }}</button>
                                </div>
                            </div>
                            <div class="discount">
                                <span class="line"><img src="{{ cms_img(cms('blackFriday.pricing_plan_start.i5')) }}" height="20" width="85" alt=""></span>
                                <p>{{ cms('blackFriday.pricing_plan_start.t6') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- PRICING PLAN -->
                <div class="price__content open" id="monthly">
                    <div class="row g-30 monthly">
                        @include('Frontend.Partials.plan-cards', ['plans' => cms('blackFriday.plans.monthly')])
                    </div>
                </div>

                <!-- PRICING PLAN -->
                <div class="price__content" id="yearly">
                    <div class="row g-30 yearly">
                        @include('Frontend.Partials.plan-cards', ['plans' => cms('blackFriday.plans.yearly')])
                    </div>
                </div>
            </div>
            <div class="view-plan-btn">
                <a href="{{ cms_url(cms('blackFriday.pricing_plan_2.l102_url')) }}" class="btn long-btn">{{ cms('blackFriday.pricing_plan_2.t102') }}</a>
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
                        <img src="{{ cms_img(cms('blackFriday.hostie_security_announcement_section.i1')) }}" alt="">
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <div class="rts-hosting-feature-two__content">
                        <div class="rts-section__two">
                            <h6 class="sub__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('blackFriday.hostie_security_announcement_section.t2') }}</h6>
                            <h2 class="title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('blackFriday.hostie_security_announcement_section.t3') }}</h2>
                            <p class="description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('blackFriday.hostie_security_announcement_section.t4') }}</p>
                        </div>
                        <div class="feature" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('blackFriday.hostie_security_announcement_section.t5') }}</li>
                                <li class="feature__item">{{ cms('blackFriday.hostie_security_announcement_section.t6') }}</li>
                                <li class="feature__item">{{ cms('blackFriday.hostie_security_announcement_section.t7') }}</li>
                            </ul>
                        </div>
                        <a href="" class="rts-btn rts-btn-secondary" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800">{{ cms('blackFriday.hostie_security_announcement_section.t8') }}</a>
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
                        <h3 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('blackFriday.support_area.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('blackFriday.support_area.t2') }}
                        </p>
                        <div class="feature" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('blackFriday.support_area.t3') }}</li>
                                <li class="feature__item">{{ cms('blackFriday.support_area.t4') }}</li>
                            </ul>
                        </div>
                        <a href="#" class="rts-btn rts-btn-primary support-btn">{{ cms('blackFriday.support_area.t5') }} <i class="fa-regular fa-chevron-right"></i></a>
                    </div>
                    <div class="rts-support__wrapper--image" data-sal="slide-left" data-sal-delay="400" data-sal-duration="800">
                        <img src="{{ cms_img(cms('blackFriday.support_area.i6')) }}" alt="">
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
                        <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('blackFriday.shared_hosting_faq.t1') }}</h2>
                        <p class="rts-section__description w-450" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            {{ cms('blackFriday.shared_hosting_faq.t2') }}
                        </p>
                    </div>
                    <div class="rts-faq__accordion" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <h4 class="accordion-header" id="first">
                                    <div class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('blackFriday.shared_hosting_faq.t3') }}
                                    </div>
                                </h4>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('blackFriday.shared_hosting_faq.t4') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header" id="two">
                                    <div class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('blackFriday.shared_hosting_faq.t5') }}
                                    </div>
                                </h4>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('blackFriday.shared_hosting_faq.t6') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header" id="three">
                                    <div class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('blackFriday.shared_hosting_faq.t7') }}
                                    </div>
                                </h4>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('blackFriday.shared_hosting_faq.t8') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h4 class="accordion-header" id="four">
                                    <div class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('blackFriday.shared_hosting_faq.t9') }}
                                    </div>
                                </h4>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('blackFriday.shared_hosting_faq.t10') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h4 class="accordion-header" id="five">
                                    <div class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('blackFriday.shared_hosting_faq.t11') }}
                                    </div>
                                </h4>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('blackFriday.shared_hosting_faq.t12') }}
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
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('blackFriday.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('blackFriday.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us primary__btn btn__two secondary__bg secondary__color">{{ cms('blackFriday.hostie_cta.t3') }}</a>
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