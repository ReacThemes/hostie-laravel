@extends('Frontend.Layouts.app')
@section('title', cms('domainRegistration.seo.title'))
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
                        <h1 data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('domainRegistration.hero_banner_one.t1') }}</h1>
                        <p class="description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('domainRegistration.hero_banner_one.t2') }}</p>

                        @php $wf = whmcs_search_form(); @endphp
                        <form action="{{ $wf['action'] }}" target="{{ $wf['target'] }}">
                            <div class="rts-hero__form-area">
                                <input type="hidden" name="domain" value="register">
                                <input type="hidden" name="a" value="add">
                                <input type="text" placeholder="{{ cms('domainRegistration.hero_banner_one.t4') }}" name="query" required>
                                <div class="select-button-area">
                                    <select name="domain_type" id="select" class="price__select">
                                        <option value=".com">{{ cms('domainRegistration.hero_banner_one.t5') }}</option>
                                        <option value=".net">{{ cms('domainRegistration.hero_banner_one.t6') }}</option>
                                        <option value=".love">{{ cms('domainRegistration.hero_banner_one.t7') }}</option>
                                        <option value=".pw">{{ cms('domainRegistration.hero_banner_one.t8') }}</option>
                                        <option value=".org">{{ cms('domainRegistration.hero_banner_one.t9') }}</option>
                                        <option value=".org">{{ cms('domainRegistration.hero_banner_one.t10') }}</option>
                                        <option value=".info">{{ cms('domainRegistration.hero_banner_one.t11') }}</option>
                                        <option value=".info">{{ cms('domainRegistration.hero_banner_one.t12') }}</option>
                                        <option value=".xyz">{{ cms('domainRegistration.hero_banner_one.t13') }}</option>
                                    </select>
                                    <button type="submit">{{ cms('domainRegistration.hero_banner_one.t14') }}</button>
                                </div>
                            </div>
                        </form>
                        <div class="banner-content-tag">
                            <p class="desc" data-sal-delay="400" data-sal-duration="800">{{ cms('domainRegistration.hero_banner_one.t15') }} <a href="domain-checker.html">{{ cms('domainRegistration.hero_banner_one.t16') }}</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="banner-shape-area">
            <img class="three" src="{{ cms_img(cms('domainRegistration.hero_banner_one.i17')) }}" alt="">
        </div>
    </section>
    <!-- HERO BANNER ONE END -->

    <!-- HOSTIE SECURITY ANNOUNCEMENT SECTION -->
    <section class="rts-hosting-feature-two section__padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="rts-hosting-feature-two__image" data-sal="slide-right" data-sal-delay="100" data-sal-duration="800">
                        <img src="{{ cms_img(cms('domainRegistration.hostie_security_announcement_section.i1')) }}" alt="">
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <div class="rts-hosting-feature-two__content">
                        <div class="rts-section__two">
                            <h6 class="sub__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('domainRegistration.hostie_security_announcement_section.t2') }}</h6>
                            <h2 class="title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('domainRegistration.hostie_security_announcement_section.t3') }}</h2>
                            <p class="description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('domainRegistration.hostie_security_announcement_section.t4') }}</p>
                        </div>
                        <div class="feature" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('domainRegistration.hostie_security_announcement_section.t5') }}</li>
                                <li class="feature__item">{{ cms('domainRegistration.hostie_security_announcement_section.t6') }}</li>
                                <li class="feature__item">{{ cms('domainRegistration.hostie_security_announcement_section.t7') }}</li>
                            </ul>
                        </div>
                        <a href="{{ cms_url(cms('domainRegistration.hostie_security_announcement_section.l8')) }}" class="rts-btn rts-btn-secondary" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800">{{ cms('domainRegistration.hostie_security_announcement_section.t9') }}</a>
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
                        <h3 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('domainRegistration.support_area.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('domainRegistration.support_area.t2') }}
                        </p>
                        <div class="feature" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('domainRegistration.support_area.t3') }}</li>
                                <li class="feature__item">{{ cms('domainRegistration.support_area.t4') }}</li>
                            </ul>
                        </div>
                        <a href="{{ cms_url(cms('domainRegistration.support_area.l5')) }}" class="rts-btn rts-btn-primary support-btn">{{ cms('domainRegistration.support_area.t6') }} <i class="fa-regular fa-chevron-right"></i></a>
                    </div>
                    <div class="rts-support__wrapper--image" data-sal="slide-left" data-sal-delay="400" data-sal-duration="800">
                        
                        <img src="{{ cms_img(cms('domainRegistration.support_area.i7')) }}" alt="">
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
                        <h2 class="rts-section__title mb-0" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('domainRegistration.shared_hosting_faq.t1') }}</h2>
                    </div>
                    <div class="rts-faq__accordion" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('domainRegistration.shared_hosting_faq.t2') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('domainRegistration.shared_hosting_faq.t3') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('domainRegistration.shared_hosting_faq.t4') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('domainRegistration.shared_hosting_faq.t5') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('domainRegistration.shared_hosting_faq.t6') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('domainRegistration.shared_hosting_faq.t7') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('domainRegistration.shared_hosting_faq.t8') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('domainRegistration.shared_hosting_faq.t9') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="five">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('domainRegistration.shared_hosting_faq.t10') }}
                                    </h4>
                                </div>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('domainRegistration.shared_hosting_faq.t11') }}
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
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('domainRegistration.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('domainRegistration.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us primary__btn btn__two secondary__bg secondary__color">{{ cms('domainRegistration.hostie_cta.t3') }}</a>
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