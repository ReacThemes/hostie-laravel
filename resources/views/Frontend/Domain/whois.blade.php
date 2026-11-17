@extends('Frontend.Layouts.app')
@section('title', cms('whois.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- HERO BANNER ONE -->
    <section class="rts-hero-three rts-hosting-banner rts-hero__one domain-checker-padding banner-default-height">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="rts-hero__content domain">
                        <h1 data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('whois.hero_banner_one.t1') }}</h1>
                        <p class="description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('whois.hero_banner_one.t2') }}
                        </p>
                        @php $wf = whmcs_search_form(); @endphp
                        <form action="{{ $wf['action'] }}" target="{{ $wf['target'] }}" class="domain-form d-flex gap-2">
                            <input type="text" placeholder="{{ cms('whois.hero_banner_one.t4') }}" name="query" required>
                            <input type="hidden" name="domain" value="register">
                            <input type="hidden" name="a" value="add">
                            <button class="submit-btn" type="submit" name="domain_type">{{ cms('whois.hero_banner_one.t5') }}</button>
                        </form>
                        <div class="banner-content-tag">
                            <p class="desc" data-sal-delay="400" data-sal-duration="800">{{ cms('whois.hero_banner_one.t6') }} <a href="{{ cms_url(cms('whois.hero_banner_one.l7')) }}">{{ cms('whois.hero_banner_one.t8') }}</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="banner-shape-area">
            <img class="three" src="{{ asset('assets/images/banner/banner-bg-element.svg') }}" alt="">
        </div>
    </section>
    <!-- HERO BANNER ONE END -->

    <!-- WHOIS FEATURE -->
    <div class="rts-whois-feature section__padding">
        <div class="container">
            <div class="row justify-content-sm-center justify-content-md-start g-30">
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="feature__card">
                        <div class="feature__card--content">
                            <div class="icon">
                                <img src="{{ cms_img(cms('whois.whois_feature.i1')) }}" alt="">
                            </div>
                            <h5 class="title">{{ cms('whois.whois_feature.t2') }}</h5>
                            <p class="description">
                                {{ cms('whois.whois_feature.t3') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="feature__card">
                        <div class="feature__card--content">
                            <div class="icon">
                                <img src="{{ cms_img(cms('whois.whois_feature.i4')) }}" alt="">
                            </div>
                            <h5 class="title">{{ cms('whois.whois_feature.t5') }}</h5>
                            <p class="description">
                                {{ cms('whois.whois_feature.t6') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="feature__card">
                        <div class="feature__card--content">
                            <div class="icon">
                                <img src="{{ cms_img(cms('whois.whois_feature.i7')) }}" alt="">
                            </div>
                            <h5 class="title">{{ cms('whois.whois_feature.t8') }}</h5>
                            <p class="description">
                                {{ cms('whois.whois_feature.t9') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- WHOIS FEATURE END -->

    <!-- WHOIS RESULT -->
    <div class="rts-whois-result alice__blue section__padding">
        <div class="container">
            <div class="row">
                <div class="result-content">
                    <div class="result-content__left">
                        <h2 class="result-title fw-bold">{{ cms('whois.whois_result.t1') }}</h2>
                        <p>{{ cms('whois.whois_result.t2') }}
                        </p>
                        <h4 class="title fw-bold mt--30 mb--20">{{ cms('whois.whois_result.t3') }}</h4>
                        <p class="mb-0">{{ cms('whois.whois_result.t4') }}</p>
                    </div>
                    <div class="result-content__right">
                        <figure>
                            <img src="{{ cms_img(cms('whois.whois_result.i5')) }}" srcset="{{ cms_img(cms('whois.whois_result.i6')) }} 2x" alt="">
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- WHOIS RESULT END -->


    <!-- SUPPORT AREA -->
    <div class="rts-support pt--60">
        <div class="container">
            <div class="row">
                <div class="rts-support__wrapper bg-white">
                    <div class="rts-support__wrapper--content">
                        <h3 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('whois.support_area.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('whois.support_area.t2') }}
                        </p>
                        <div class="feature" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('whois.support_area.t3') }}</li>
                                <li class="feature__item">{{ cms('whois.support_area.t4') }}</li>
                            </ul>
                        </div>
                        <a href="{{ cms_url(cms('whois.support_area.l5')) }}" class="rts-btn rts-btn-primary support-btn">{{ cms('whois.support_area.t6') }} <i class="fa-regular fa-chevron-right"></i></a>
                    </div>
                    <div class="rts-support__wrapper--image" data-sal="slide-left" data-sal-delay="400" data-sal-duration="800">
                        <img src="{{ cms_img(cms('whois.support_area.i7')) }}" alt="">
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
                        <h2 class="rts-section__title mb-0" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('whois.shared_hosting_faq.t1') }}</h2>
                    </div>
                    <div class="rts-faq__accordion" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('whois.shared_hosting_faq.t2') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('whois.shared_hosting_faq.t3') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('whois.shared_hosting_faq.t4') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('whois.shared_hosting_faq.t5') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('whois.shared_hosting_faq.t6') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('whois.shared_hosting_faq.t7') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('whois.shared_hosting_faq.t8') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('whois.shared_hosting_faq.t9') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="five">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('whois.shared_hosting_faq.t10') }}
                                    </h4>
                                </div>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('whois.shared_hosting_faq.t11') }}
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
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('whois.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('whois.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us primary__btn btn__two secondary__bg secondary__color">{{ cms('whois.hostie_cta.t3') }}</a>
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