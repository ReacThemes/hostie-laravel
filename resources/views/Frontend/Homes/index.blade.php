@extends('Frontend.Layouts.app')
@section('title', cms('home.seo.title'))
@section('content')
    @php
        $hero = cms('home.hero');
        $domain = cms('home.domain_finder');
        $services = cms('home.services');
        $pricing = cms('home.pricing');
        $cta = cms('home.cta');
        $move = cms('home.migration');
        $testi = cms('home.testimonials');
        $security = cms('home.security');
        $blog = cms('home.blog');
        $brands = cms('home.brands');
    @endphp

    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- HERO BANNER ONE -->
    <section class="rts-hero-two rts-hero-two__bg">
        <div class="container">
            <div class="row justify-content-md-center">
                <div class="col-xl-6 col-lg-7 col-md-9 order-md-2 order-lg-0">
                    <div class="rts-hero-two__content">
                        <h1 class="title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            {{ $hero['title'] }}
                            <span>{{ $hero['highlight'] }}</span>
                            <span class="stroke__line">
                                <svg width="248" height="13" viewBox="0 0 248 13" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M118.304 3.8159C116.14 2.34825 123.513 3.87905 126.117 3.91894C135.696 4.06567 145.243 3.73724 154.819 3.44894C179.429 2.70803 204.067 2.81446 228.684 2.51727C234.435 2.44785 240.151 2.50113 245.891 2.76896C247.959 2.86548 241.754 2.55069 239.683 2.52582C200.812 2.05903 161.795 4.73046 122.936 5.74889C85.4734 6.73076 47.9945 7.29163 10.5357 8.45585C7.8729 8.53862 -0.0345717 8.46058 2.56289 9.04941C10.0209 10.7401 19.2147 10.5874 26.6387 10.7577C75.2897 11.8741 124.135 9.09372 172.798 8.47287C192.126 8.22629 211.458 7.83336 230.784 7.60513"
                                        stroke="white" stroke-width="3" stroke-linecap="round" />
                                </svg>
                            </span>
                        </h1>
                        <div class="rts-hero-two__content--btn" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <a href="{{ cms_url($hero['btn1_url']) }}" class="rts-btn btn__long secondary__bg secondary__color">{{ $hero['btn1_label'] }}
                                <i class="fa-regular fa-arrow-right"></i></a>
                            <a href="{{ cms_url($hero['btn2_url']) }}" class="rts-btn btn__long border__white white__color">{{ $hero['btn2_label'] }}
                                <i class="fa-regular fa-arrow-right"></i></a>
                        </div>
                        <div class="terms" data-aos="fade-down" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800">
                            <img src="{{ cms_img($hero['note_icon']) }}" alt="">
                            <span>{{ $hero['note'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 offset-xl-1 col-lg-5 col-md-10">
                    <div class="rts-hero-two__images mobile-margin-top-100">
                        <img src="{{ cms_img($hero['illustration']) }}" alt="" fetchpriority="high">
                        <img class="shape-image one left-right-top-bottom" src="{{ asset ('assets/images/banner/two/hero__two__illustration-sm1.svg') }}" alt="">
                        <img class="shape-image two" src="{{ asset ('assets/images/banner/two/hero__two__illustration-sm2.svg') }}" alt="">
                        <img class="shape-image three" src="{{ asset ('assets/images/banner/two/hero__two__illustration-sm3.svg') }}" alt="">
                        <img class="shape-image four" src="{{ asset ('assets/images/banner/two/hero__two__illustration-sm4.svg') }}" alt="">
                        <img class="shape-image five" src="{{ asset ('assets/images/banner/two/hero__two__illustration-sm5.svg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
        <div class="shape">
            <div class="shape__one">
                <img src="{{ asset ('assets/images/banner/banner__two__shape.svg') }}" alt="">
            </div>
        </div>
    </section>
    <!-- HERO BANNER ONE END -->

    <!-- DOMAIN FINDER -->
    <div class="rts-ds-two cultured__white">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="rts-ds-two__wrapper">
                        @php $wf = whmcs_search_form(); @endphp
                        <form action="{{ $wf['action'] }}" target="{{ $wf['target'] }}" class="domain-search">
                            <input type="hidden" name="domain" value="register">
                            <input type="hidden" name="a" value="add">
                            <input type="text" placeholder="{{ $domain['placeholder'] }}" name="query" required>
                            <button type="submit" name="domain_type" class="domain-btn rts-btn-secondary">{{ $domain['button'] }}</button>
                        </form>
                        <div class="rts-ds-two__domainlist">
                            @foreach ($domain['tlds'] as $tld)
                                <div class="single-list">
                                    <div class="name">{{ $tld['name'] }}</div>
                                    <span class="price">{{ $domain['price_prefix'] }} <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ $tld['price'] }}</span></span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- DOMAIN FINDER END -->

    <!-- SERVICE -->
    <div class="rts-service-two cultured__white section__padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="rts-section section-style-two">
                        <div class="rts-section__two">
                            <h6 class="sub__title">{{ $services['subtitle'] }}</h6>
                            <h2 class="title" data-sal="slide-down" data-sal-delay="400" data-sal-duration="700">{{ $services['title'] }}</h2>
                            <p class="description mb-0" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">{{ $services['description'] }}</p>
                        </div>
                        <div class="rts-section-button">
                            <a href="{{ cms_url($services['button_url']) }}" class="rts-btn rts-btn-secondary">{{ $services['button_label'] }}</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row gy-30">
                <div class="col-lg-8 col-xl-6 col-md-8">
                    <div class="service-two">
                        <div class="service-two__content">
                            <h6 class="sub__title">{{ $services['main_subtitle'] }}</h6>
                            <h4 class="title">{{ $services['main_title'] }}</h4>
                            <a href="{{ cms_url($services['main_button_url']) }}" class="primary__btn btn__two">{{ $services['main_button_label'] }}</a>
                        </div>
                        <div class="service-two__image">
                            <img src="{{ cms_img($services['main_image']) }}" alt="">
                        </div>
                    </div>
                </div>
                @foreach ($services['items'] as $item)
                    <!-- single service -->
                    <div class="col-lg-4 col-xl-3 col-md-4 col-sm-6">
                        <div class="service-two-small">
                            <div class="service-two-small__content">
                                <div class="service-icon">
                                    <img src="{{ cms_img($item['icon']) }}" height="45" width="52" alt="">
                                </div>
                                <a href="{{ cms_url($item['url']) }}" class="service-title">{{ $item['title'] }}</a>
                                <p class="description">{{ $item['description'] }}</p>
                                <a href="{{ cms_url($item['url']) }}" class="service-btn"><i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- single service end -->
                @endforeach
            </div>
        </div>
    </div>
    <!-- SERVICE END -->

    <!-- PRICING PLAN -->
    <div class="rts-pricing-plan pricing__section section__rounded pricing__bg section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ $pricing['title_line1'] }} <br>
                            {{ $pricing['title_line2'] }}</h2>
                        <p class="rts-section__description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ $pricing['description'] }}</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-4 col-lg-4 col-md-5">
                    <div class="rts-pricing-plan__tab">
                        <div class="tab__button">
                            <div class="tab__button__item">
                                <button class="active tab__btn" data-tab="monthly">{{ $pricing['monthly_label'] }}</button>
                                <button class="tab__btn" data-tab="yearly">{{ $pricing['yearly_label'] }}</button>
                            </div>
                        </div>
                        <div class="discount">
                            <span class="line">
                                <img src="{{ asset ('assets/images/pricing/offer__vactor.svg') }}" height="20" width="85" alt=""></span>
                            <p>{{ $pricing['discount'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @foreach (['monthly' => 'h4', 'yearly' => 'h5'] as $tab => $heading)
                <div class="tab__content {{ $tab === 'monthly' ? 'open' : '' }}" id="{{ $tab }}">
                    <div class="row {{ $tab }} g-30">
                        @foreach ($pricing['plans'] as $i => $plan)
                            <!-- single pricing plan -->
                            <div class="col-lg-4 col-md-6">
                                <div class="single-plan has-box-shadow {{ !empty($plan['featured']) ? 'active' : '' }}">
                                    <div class="single-plan__content">
                                        <div class="plan-icon">
                                            @include('Frontend.Partials.plan-icon', ['type' => $plan['icon'] ?? 'basic', 'uid' => "{$tab}_{$i}"])
                                        </div>
                                        <{{ $heading }} class="plan-title">{{ $plan['name'] }}</{{ $heading }}>
                                        <p class="description">{{ $plan['description'] }}</p>
                                        <div class="border-separator"></div>
                                        <div class="plan-feature">
                                            <ul class="plan-feature__list">
                                                @foreach ($plan['features'] ?? [] as $feature)
                                                    <li>
                                                        <span><i class="fa-solid {{ !empty($feature['included']) ? 'fa-check' : 'fa-xmark' }}"></i> </span>
                                                        {{ $feature['text'] }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <button class="buy__plan btn__two">
                                            {{ $pricing['price_prefix'] }} <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ $plan['price_' . $tab] }}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- single pricing end -->
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- PRICING PLAN END -->

    <!-- CALL TO ACTION -->
    <div class="rts-cta-two cultured__white">
        <div class="container">
            <div class="row">
                <div class="rts-cta-two__wrapper">
                    <div class="cta__shape"></div>
                    <div class="cta-content" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        <span>{{ $cta['small'] }}</span>
                        <h4>{{ $cta['title'] }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="{{ cms_url($cta['button_url']) }}" class="contact__us rts-btn rts-btn-secondary">{{ $cta['button_label'] }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CALL TO ACTION END -->

    <!-- FEATURE OF HOSTING -->
    <section class="rts-hosting-feature cultured__white section__padding">
        <div class="container">
            <div class="row align-items-center justify-content-sm-center">
                <div class="col-xl-6 col-lg-6 col-md-10 col-sm-10 order-2 order-lg-0">
                    <div class="rts-hosting-feature__content">
                        <div class="rts-section__two">
                            <h6 class="sub__title">{{ $move['subtitle'] }}</h6>
                            <h2 class="title" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ $move['title'] }}</h2>
                            <p class="description" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800">{{ $move['description'] }}</p>
                        </div>
                        <div class="hosting-feature mx-0">
                            <ul>
                                @php
                                    $anim = [['slide-up', 800, 'one'], ['slide-left', 900, 'two'], ['slide-down', 1000, 'three']];
                                @endphp
                                @foreach (array_slice($move['features'], 0, 3) as $i => $feature)
                                    <li data-sal="{{ $anim[$i][0] }}" data-sal-delay="{{ $anim[$i][1] }}" data-sal-duration="800">
                                        <div class="hosting-feature__single feature__{{ $anim[$i][2] }}">
                                            <div class="icon">
                                                @include('Frontend.Partials.feature-icon', ['index' => $i])
                                            </div>
                                            <p class="feature-text">{{ $feature['text'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-10 col-sm-10 mb-5 mb-lg-0">
                    <div class="rts-hosting-feature__image" data-sal="slide-left" data-sal-delay="600" data-sal-duration="800">
                        <img src="{{ cms_img($move['image']) }}" alt="hosting feature image">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- FEATURE OF HOSTING END -->

    <!-- FEATURED CLIENT TESTIMONIAL -->
    <section class="rts-testimonial-two testimonial__bg section__padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="rts-section section-style-two">
                        <div class="rts-section__two">
                            <h6 class="sub__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ $testi['subtitle'] }}</h6>
                            <h2 class="title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ $testi['title'] }}</h2>
                            <p class="description mb-0" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ $testi['description'] }}</p>
                        </div>
                        <div class="rts-section-button rts-slider__btn__two ">
                            <div class="slide__btn rts-prev"><i class="fa-regular fa-chevron-left"></i></div>
                            <div class="slide__btn rts-next"><i class="fa-regular fa-chevron-right"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="testimonial-slider-two mb--60">
                        <div class="swiper-wrapper">
                            @foreach ($testi['items'] as $item)
                                <div class="swiper-slide">
                                    <div class="rts-testimonial-two__single">
                                        <div class="quote"><img src="{{ cms_img($testi['quote_icon']) }}" alt=""></div>
                                        <div class="testimonial-text">
                                            <h5>{{ $item['quote'] }}</h5>
                                        </div>
                                        <div class="rating">
                                            @for ($s = 0; $s < (int) ($item['rating'] ?? 5); $s++)
                                                <i class="fa-solid fa-star"></i>
                                            @endfor
                                        </div>
                                        <div class="author">
                                            <img src="{{ cms_img($item['avatar']) }}" alt="">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="rts-swiper-scrollbar"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- FEATURED CLIENT TESTIMONIAL END -->

    <!-- HOSTING FEATURE TWO -->
    <section class="rts-hosting-feature-two cultured__white section__padding">
        <div class="container">
            <div class="row g-40 justify-content-sm-center">
                <div class="col-lg-6 col-md-10 col-sm-10">
                    <div class="rts-hosting-feature-two__image">
                        <img src="{{ cms_img($security['image']) }}" alt="">
                    </div>
                </div>
                <div class="col-lg-5 offset-lg-1 col-md-10 col-sm-10">
                    <div class="rts-hosting-feature-two__content">
                        <div class="rts-section__two">
                            <h6 class="sub__title">{{ $security['subtitle'] }}</h6>
                            <h3 class="title font-40" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ $security['title'] }}</h3>
                            <p class="description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ $security['description'] }}</p>
                        </div>
                        <div class="feature" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <ul class="feature__list">
                                @foreach ($security['features'] as $feature)
                                    <li class="feature__item">{{ $feature['text'] }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <a href="{{ cms_url($security['button_url']) }}" class="rts-btn rts-btn-secondary">{{ $security['button_label'] }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HOSTING FEATURE TWO END -->

    <!-- HOSTING LATEST BLOG -->
    <section class="rts-blog section__rounded round__section bg-white section__padding">
        <div class="container">
            <div class="row justify-content-center justify-content-md-start">
                <div class="col-md-12 col-sm-10">
                    <div class="rts-section section-style-two">
                        <div class="rts-section__two">
                            <h6 class="sub__title">{{ $blog['subtitle'] }}</h6>
                            <h2 class="title mb-0" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ $blog['title'] }}</h2>
                        </div>
                        <div class="rts-section-description">
                            <p class="description w-560" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ $blog['description'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-30 mb--60 justify-content-center justify-content-md-start">
                @foreach ($blog['posts'] as $post)
                    <div class="col-lg-4 col-md-6 col-sm-10">
                        <div class="rts-blog__single">
                            <a href="{{ cms_url($post['url']) }}">
                                <img class="blog__thumb" src="{{ cms_img($post['image']) }}" alt="blog post thumb">
                            </a>
                            <div class="rts-blog__single--meta">
                                <div class="cat__date">
                                    <a href="#" class="cat">{{ $post['category'] }}</a>
                                    <span class="date">{{ $post['date'] }}</span>
                                </div>
                                <a href="{{ cms_url($post['url']) }}" class="title">{{ $post['title'] }}</a>
                                <div class="rts-blog__single--author">
                                    <div class="author">
                                        <img src="{{ cms_img($post['author_image']) }}" alt="">
                                    </div>
                                    <div class="author__content">
                                        <a href="#">{{ $post['author'] }}</a>
                                        <span>{{ $post['author_role'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="cta__button">
                        <p>{{ $blog['cta_text'] }}</p><a href="{{ cms_url($blog['cta_url']) }}" class="light__cta">{{ $blog['cta_button'] }}</a>
                    </div>
                </div>
            </div>
            <div class="row pt-120">
                <div class="col-lg-12">
                    <div class="rts-brand__wrapper">
                        <div class="rts-brand__wrapper--text">
                            <h3 class="animated fadeIn">{{ $brands['before'] }}
                                <span>{{ $brands['number'] }}</span> {{ $brands['after'] }}
                            </h3>
                            <div class="rts-brand__wrapper--text-review">
                                <div class="review">
                                    <div class="star">{{ $brands['rating'] }} <img src="{{ cms_img($brands['rating_image']) }}" alt="">
                                    </div>
                                </div>
                                <div class="review__company">
                                    {{ $brands['reviews'] }} <img src="{{ cms_img($brands['reviews_logo']) }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="rts-brand__slider">
                            <div class="swiper-wrapper">
                                @foreach ($brands['logos'] as $logo)
                                    <div class="swiper-slide">
                                        <div class="rts-brand__slider--single">
                                            <a href="{{ cms_url($logo['url'] ?? '#') }}"><img src="{{ cms_img($logo['image']) }}" alt=""></a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HOSTING LATEST BLOG END -->

    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerTwo')
    <!-- FOOTER AREA END -->
@endsection
