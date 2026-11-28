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

    <!-- EPS payment options start-->
    @php
        $eps = fn ($k) => cms('paymentMethod.eps_area.' . $k);
        $chips = fn ($k) => array_values(array_filter(array_map('trim', explode(',', (string) $eps($k)))));
        $groups = [
            ['t5', 't6', '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>'],
            ['t7', 't8', '<rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/>'],
            ['t9', 't10', '<path d="M3 10l9-6 9 6M5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18"/>'],
        ];
        $steps = [['t12', 't13'], ['t14', 't15'], ['t16', 't17']];
    @endphp
    <section class="eps-pay section__padding">
        <div class="container">
            <div class="eps-pay__head text-center">
                <span class="eps-pay__eyebrow">
                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M12 2l8 3v6c0 5-3.4 9.4-8 11-4.6-1.6-8-6-8-11V5l8-3z" fill="currentColor"/><path d="M8.5 12l2.5 2.5 4.5-5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    {{ $eps('t1') }}
                </span>
                <h2 class="eps-pay__title">{{ $eps('t2') }}</h2>
                <p class="eps-pay__desc">{{ $eps('t3') }}</p>
            </div>

            <div class="eps-pay__banner">
                <img src="{{ cms_img($eps('i4')) }}" width="2000" height="360" loading="lazy" decoding="async"
                     alt="Pay with Visa, Mastercard, American Express, DBBL Nexus, UnionPay, bKash, Nagad, Rocket, Upay, Tap, OK Wallet, mCash, Meghna Pay and CellFin. Verified by EPS.">
            </div>

            <div class="row g-4 eps-pay__groups">
                @foreach ($groups as [$title, $list, $icon])
                    @if (filled($eps($title)))
                        <div class="col-lg-4 col-md-6">
                            <div class="eps-pay__group">
                                <span class="eps-pay__icon"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg></span>
                                <h3 class="eps-pay__group-title">{{ $eps($title) }}</h3>
                                <ul class="eps-pay__chips">
                                    @foreach ($chips($list) as $chip)
                                        <li>{{ $chip }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="eps-pay__steps">
                <h3 class="eps-pay__steps-title">{{ $eps('t11') }}</h3>
                <ol class="row g-4">
                    @foreach ($steps as $i => [$title, $text])
                        <li class="col-md-4">
                            <div class="eps-pay__step">
                                <span class="eps-pay__num">{{ $i + 1 }}</span>
                                <h4>{{ $eps($title) }}</h4>
                                <p>{{ $eps($text) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
                @if (filled($eps('t18')))
                    <p class="eps-pay__note">{{ $eps('t18') }}</p>
                @endif
                <div class="eps-pay__actions">
                    @if (filled($eps('t19')))
                        <a href="{{ cms_url($eps('l20')) }}" class="btn__two primary__btn">{{ $eps('t19') }} <i class="fa-regular fa-arrow-right"></i></a>
                    @endif
                    @if (filled($eps('t21')))
                        <a href="{{ cms_url($eps('l22')) }}" class="btn__two eps-pay__btn-outline">{{ $eps('t21') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <!-- EPS payment options end-->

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