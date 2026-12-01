@extends('Frontend.Layouts.app')
@section('title', cms('homeOne.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->
    <!-- HERO BANNER ONE -->
    <section class="rts-hero rts-hero__one banner-style-home-one">
        <div class="container">
            <div class="rts-hero__blur-area"></div>
            <div class="row align-items-end position-relative">
                <div class="col-lg-6">
                    <div class="rts-hero__content w-550">
                        <h6 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M23.9799 11.9805C23.9799 10.3545 23.2659 8.8205 22.0549 7.8565C22.1949 6.2345 21.6149 4.6455 20.4649 3.4945C19.3149 2.3455 17.7299 1.7635 16.1879 1.9395C14.1739 -0.616499 9.82288 -0.664499 7.85588 1.9045C4.62288 1.5205 1.51388 4.5645 1.93988 7.7725C-0.616121 9.7865 -0.665121 14.1375 1.90488 16.1055C1.76488 17.7275 2.34488 19.3165 3.49488 20.4675C4.64488 21.6165 6.23188 22.1985 7.77188 22.0225C9.78588 24.5785 14.1369 24.6265 16.1039 22.0575C17.7239 22.1965 19.3139 21.6185 20.4649 20.4675C21.6139 19.3175 22.1939 17.7275 22.0199 16.1905C23.2659 15.1425 23.9799 13.6085 23.9799 11.9825V11.9805ZM7.97988 8.9805C7.98588 7.6725 9.97388 7.6725 9.97988 8.9805C9.97388 10.2885 7.98588 10.2885 7.97988 8.9805ZM10.8119 15.5355C10.5039 15.9985 9.87888 16.1165 9.42488 15.8125C8.96488 15.5065 8.84088 14.8855 9.14788 14.4255L13.1479 8.4255C13.4539 7.9665 14.0739 7.8405 14.5349 8.1485C14.9949 8.4545 15.1189 9.0755 14.8119 9.5355L10.8119 15.5355ZM14.9799 15.9805C13.6719 15.9745 13.6719 13.9865 14.9799 13.9805C16.2879 13.9865 16.2879 15.9745 14.9799 15.9805Z" fill="#FFC107" />
                            </svg>
                            {{ cms('homeOne.hero_banner_one.t1') }}
                        </h6>
                        <h1 class="heading" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeOne.hero_banner_one.t2') }}
                        </h1>
                        <p class="description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                            {{ cms('homeOne.hero_banner_one.t3') }}</p>
                        <div class="rts-hero__content--group" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <a href="{{ cms_url(cms('homeOne.hero_banner_one.l4')) }}" class="primary__btn white__bg">{{ cms('homeOne.hero_banner_one.t5') }} <i
                                    class="fa-regular fa-long-arrow-right"></i></a>
                            <a href="{{ cms_url(cms('homeOne.hero_banner_one.l6')) }}" class="btn__zero plan__btn">{{ cms('homeOne.hero_banner_one.t7') }} <i
                                    class="fa-regular fa-long-arrow-right"></i></a>
                        </div>
                        <p data-sal="slide-down" data-sal-delay="600" data-sal-duration="800"><img src="{{ cms_img(cms('homeOne.hero_banner_one.i8')) }}" alt="">{{ cms('homeOne.hero_banner_one.t9') }} <span><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('homeOne.hero_banner_one.t10') }}</span></span> {{ cms('homeOne.hero_banner_one.t11') }}</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="rts-hero__images position-relative">
                        <div class="rts-hero-main">
                            <div class="image-main ">
                                <img class="main top-bottom2" src="{{ cms_img(cms('homeOne.hero_banner_one.i12')) }}" alt="">
                            </div>
                            <img class="hero-shape one" src="{{ cms_img(cms('homeOne.hero_banner_one.i13')) }}" alt="">
                        </div>
                        <div class="rts-hero__images--shape">
                            <div class="one top-bottom">
                                <img src="{{ cms_img(cms('homeOne.hero_banner_one.i14')) }}" alt="">
                            </div>
                            <div class="two bottom-top">
                                <img src="{{ cms_img(cms('homeOne.hero_banner_one.i15')) }}" alt="">
                            </div>
                            <div class="three top-bottom">
                                <img src="{{ cms_img(cms('homeOne.hero_banner_one.i16')) }}" alt="">
                            </div>
                            <div class="four bottom-top">
                                <img src="{{ cms_img(cms('homeOne.hero_banner_one.i17')) }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HERO BANNER ONE END -->

    <!-- BRAND AREA -->
    <div class="rts-brand rts-brand__bg--section pt-100 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="rts-brand__wrapper">
                        <div class="rts-brand__wrapper--text">
                            <h5 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeOne.brand_area.t1') }} <span>{{ cms('homeOne.brand_area.t2') }}</span> {{ cms('homeOne.brand_area.t3') }}</h5>
                            <div class="rts-brand__wrapper--text-review" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                                <div class="review">
                                    <div class="star">{{ cms('homeOne.brand_area.t4') }} <img src="{{ cms_img(cms('homeOne.brand_area.i5')) }}" alt="">
                                    </div>
                                </div>
                                <div class="review__company">
                                    {{ cms('homeOne.brand_area.t6') }} <img src="{{ cms_img(cms('homeOne.brand_area.i7')) }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="rts-brand__slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#" aria-label="brand-link"><img src="{{ cms_img(cms('homeOne.brand_area.i8')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#" aria-label="brand-link"><img src="{{ cms_img(cms('homeOne.brand_area.i9')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#" aria-label="brand-link"><img src="{{ cms_img(cms('homeOne.brand_area.i10')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#" aria-label="brand-link"><img src="{{ cms_img(cms('homeOne.brand_area.i11')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#" aria-label="brand-link"><img src="{{ cms_img(cms('homeOne.brand_area.i12')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#" aria-label="brand-link"><img src="{{ cms_img(cms('homeOne.brand_area.i13')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#" aria-label="brand-link"> <img src="{{ cms_img(cms('homeOne.brand_area.i14')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#" aria-label="brand-link"><img src="{{ cms_img(cms('homeOne.brand_area.i15')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#" aria-label="brand-link"><img src="{{ cms_img(cms('homeOne.brand_area.i16')) }}" alt=""></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- BRAND AREA END-->

    <!-- HOSTING OPTION -->
    <div class="rts-hosting-type">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="rts-hosting-type__section">
                        <h3 class="title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeOne.hosting_option.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeOne.hosting_option.t2') }}</p>
                        <div class="rts-slider__btn hosting-slider">
                            <div class="slide__btn rts-prev"><i class="fa-light fa-arrow-left"></i></div>
                            <div class="slide__btn rts-next"><i class="fa-light fa-arrow-right"></i></div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- hosting option -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="rts-hosting-type__slider">
                        <div class="swiper-wrapper">
                            <!-- single package -->
                            <div class="swiper-slide">
                                <div class="rts-hosting-type__single">
                                    <div class="hosting-icon">
                                        <img src="{{ cms_img(cms('homeOne.hosting_option.i3')) }}" alt="">
                                    </div>
                                    <a href="{{ cms_url(cms('homeOne.hosting_option.l4')) }}" class="title">{{ cms('homeOne.hosting_option.t5') }}</a>
                                    <p class="excerpt">{{ cms('homeOne.hosting_option.t6') }}</p>
                                    <h6 class="price__start">{{ cms('homeOne.hosting_option.t7') }} <span class="currency-symbol mb-0">{{ cms('global.currency.symbol') }}</span> <span class="mb-0" rt-price>{{ cms('homeOne.hosting_option.t8') }}</span>{{ cms('homeOne.hosting_option.t9') }}</h6>
                                    <a href="{{ cms_url(cms('homeOne.hosting_option.l10')) }}" class="primary__btn border__btn">{{ cms('homeOne.hosting_option.t11') }} <i
                                            class="fa-regular fa-long-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- single package end -->
                            <!-- single package -->
                            <div class="swiper-slide">
                                <div class="rts-hosting-type__single">
                                    <div class="hosting-icon">
                                        <img src="{{ cms_img(cms('homeOne.hosting_option.i12')) }}" alt="">
                                    </div>
                                    <a href="{{ cms_url(cms('homeOne.hosting_option.l13')) }}" class="title">{{ cms('homeOne.hosting_option.t14') }}</a>
                                    <p class="excerpt">{{ cms('homeOne.hosting_option.t15') }}</p>
                                    <h6 class="price__start">{{ cms('homeOne.hosting_option.t16') }} <span class="currency-symbol mb-0">{{ cms('global.currency.symbol') }}</span> <span class="mb-0" rt-price>{{ cms('homeOne.hosting_option.t17') }}</span>{{ cms('homeOne.hosting_option.t18') }}</h6>
                                    <a href="{{ cms_url(cms('homeOne.hosting_option.l19')) }}" class="primary__btn border__btn">{{ cms('homeOne.hosting_option.t20') }} <i
                                            class="fa-regular fa-long-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- single package end -->
                            <!-- single package -->
                            <div class="swiper-slide">
                                <div class="rts-hosting-type__single">
                                    <div class="hosting-icon">
                                        <img src="{{ cms_img(cms('homeOne.hosting_option.i21')) }}" alt="">
                                    </div>
                                    <a href="{{ cms_url(cms('homeOne.hosting_option.l22')) }}" class="title">{{ cms('homeOne.hosting_option.t23') }}</a>
                                    <p class="excerpt">{{ cms('homeOne.hosting_option.t24') }}</p>
                                    <h6 class="price__start">{{ cms('homeOne.hosting_option.t25') }} <span class="currency-symbol mb-0">{{ cms('global.currency.symbol') }}</span> <span class="mb-0" rt-price>{{ cms('homeOne.hosting_option.t26') }}</span>{{ cms('homeOne.hosting_option.t27') }}</h6>
                                    <a href="{{ cms_url(cms('homeOne.hosting_option.l28')) }}" class="primary__btn border__btn">{{ cms('homeOne.hosting_option.t29') }} <i
                                            class="fa-regular fa-long-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- single package end -->
                            <!-- single package -->
                            <div class="swiper-slide">
                                <div class="rts-hosting-type__single">
                                    <div class="hosting-icon">
                                        <img src="{{ cms_img(cms('homeOne.hosting_option.i30')) }}" alt="">
                                    </div>
                                    <a href="{{ cms_url(cms('homeOne.hosting_option.l31')) }}" class="title">{{ cms('homeOne.hosting_option.t32') }}</a>
                                    <p class="excerpt">{{ cms('homeOne.hosting_option.t33') }}</p>
                                    <h6 class="price__start">{{ cms('homeOne.hosting_option.t34') }} <span class="currency-symbol mb-0">{{ cms('global.currency.symbol') }}</span> <span class="mb-0" rt-price>{{ cms('homeOne.hosting_option.t35') }}</span>{{ cms('homeOne.hosting_option.t36') }}</h6>
                                    <a href="{{ cms_url(cms('homeOne.hosting_option.l37')) }}" class="primary__btn border__btn">{{ cms('homeOne.hosting_option.t38') }} 
                                        <i class="fa-regular fa-long-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            <!-- single package end -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- HOSTING OPTION END -->

    <!-- ABOUT US -->
    <div class="rts-about position-relative section__padding">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="rts-about__image">
                        <img src="{{ cms_img(cms('homeOne.about_us.i1')) }}" alt="">
                        <img src="{{ cms_img(cms('homeOne.about_us.i2')) }}" alt="" class="shape one right-left">
                        <img src="{{ cms_img(cms('homeOne.about_us.i3')) }}" alt="" class="shape two">
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6">
                    <div class="rts-about__content">
                        <h3 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeOne.about_us.t4') }}
                        </h3>
                        <p class="description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                            {{ cms('homeOne.about_us.t5') }}
                        </p>
                        <div class="rts-about__content--single" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <div class="image">

                                <img src="{{ cms_img(cms('homeOne.about_us.i6')) }}" alt="">
                            </div>
                            <div class="description">
                                <h6>{{ cms('homeOne.about_us.t7') }}</h6>
                                <p>{{ cms('homeOne.about_us.t8') }}</p>
                            </div>
                        </div>
                        <div class="rts-about__content--single" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800">
                            <div class="image bg-2">
                                <img src="{{ cms_img(cms('homeOne.about_us.i9')) }}" alt="">
                            </div>
                            <div class="description">
                                <h6>{{ cms('homeOne.about_us.t10') }}</h6>
                                <p>{{ cms('homeOne.about_us.t11') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="rts-about-shape"></div>
    </div>
    <!-- ABOUT US END -->

    <!-- SEARCH DOMAIN -->
    <div class="rts-domain-finder">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="rts-domain-finder__content domain-finder-bg">
                        <h3 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeOne.search_domain.t1') }}</h3>
                        @php $wf = whmcs_search_form(); @endphp
                        <form action="{{ $wf['action'] }}" target="{{ $wf['target'] }}" class="domain-checker" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                            <input type="text" id="domain-name" name="query" placeholder="{{ cms('homeOne.search_domain.t2') }}" required>
                            <input type="hidden" name="domain" value="register">
                            <input type="hidden" name="a" value="add">
                            <button type="submit" aria-label="register domain" name="domain_type">{{ cms('homeOne.search_domain.t3') }}</button>
                        </form>
                        <div class="compare">
                            <div class="compare__list">
                                <ul>
                                    <li data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">{{ cms('homeOne.search_domain.t4') }}</li>
                                    <li data-sal="slide-down" data-sal-delay="600" data-sal-duration="800"><span
                                            class="ext">{{ cms('homeOne.search_domain.t5') }}</span> {{ cms('homeOne.search_domain.t6') }} <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('homeOne.search_domain.t7') }}</span></li>
                                    <li data-sal="slide-down" data-sal-delay="700" data-sal-duration="800"><span
                                            class="ext">{{ cms('homeOne.search_domain.t8') }}</span> {{ cms('homeOne.search_domain.t9') }} <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('homeOne.search_domain.t10') }}</span></li>
                                    <li data-sal="slide-down" data-sal-delay="800" data-sal-duration="800"><span
                                            class="ext">{{ cms('homeOne.search_domain.t11') }}</span> {{ cms('homeOne.search_domain.t12') }} <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('homeOne.search_domain.t13') }}</span></li>
                                    <li data-sal="slide-down" data-sal-delay="900" data-sal-duration="800"><span
                                            class="ext">{{ cms('homeOne.search_domain.t14') }}</span> {{ cms('homeOne.search_domain.t15') }} <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('homeOne.search_domain.t16') }}</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SEARCH DOMAIN END -->

    <!-- OUR SERVICES -->
    <section class="rts-service section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section text-center w-530">
                    <h3 class="rts-section__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeOne.our_services.t1') }}</h3>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeOne.our_services.t2') }}
                    </p>
                </div>
            </div>
            <!-- service list -->
            <div class="row">
                <div class="rts-service__wrapper">
                    <div class="rts-service__column">
                        <!-- single service -->
                        <div class="rts-service__single">
                            <div class="rts-service__single--icon shared__hosting">
                                <img src="{{ cms_img(cms('homeOne.our_services.i3')) }}" alt="">
                            </div>
                            <a href="{{ cms_url(cms('homeOne.our_services.l4')) }}" class="rts-service__single--title">{{ cms('homeOne.our_services.t5') }}</a>
                            <p class="rts-service__single--excerpt">
                                {{ cms('homeOne.our_services.t6') }}
                            </p>
                            <a href="{{ cms_url(cms('homeOne.our_services.l7')) }}" class="rts-service__single--btn">{{ cms('homeOne.our_services.t8') }} <i
                                    class="fa-regular fa-arrow-right"></i></a>
                        </div>
                        <!-- single service end -->
                        <!-- single service -->
                        <div class="rts-service__single">
                            <div class="rts-service__single--icon email__hosting">
                                <img src="{{ cms_img(cms('homeOne.our_services.i9')) }}" alt="">
                            </div>
                            <a href="{{ cms_url(cms('homeOne.our_services.l10')) }}" class="rts-service__single--title">{{ cms('homeOne.our_services.t11') }}</a>
                            <p class="rts-service__single--excerpt">
                                {{ cms('homeOne.our_services.t12') }}
                            </p>
                            <a href="{{ cms_url(cms('homeOne.our_services.l13')) }}" class="rts-service__single--btn">{{ cms('homeOne.our_services.t14') }} <i
                                    class="fa-regular fa-arrow-right"></i></a>
                        </div>
                        <!-- single service end -->
                    </div>

                    <div class="rts-service__column">
                        <!-- single service -->
                        <div class="rts-service__single">
                            <div class="rts-service__single--icon wordpress__hosting">
                                <img src="{{ cms_img(cms('homeOne.our_services.i15')) }}" alt="">
                            </div>
                            <a href="{{ cms_url(cms('homeOne.our_services.l16')) }}" class="rts-service__single--title">{{ cms('homeOne.our_services.t17') }}</a>
                            <p class="rts-service__single--excerpt">
                                {{ cms('homeOne.our_services.t18') }}
                            </p>
                            <a href="{{ cms_url(cms('homeOne.our_services.l19')) }}" class="rts-service__single--btn">{{ cms('homeOne.our_services.t20') }} <i
                                    class="fa-regular fa-arrow-right"></i></a>
                        </div>
                        <!-- single service end -->
                        <!-- single service -->
                        <div class="rts-service__single">
                            <div class="rts-service__single--icon dedicated__hosting">
                                <img src="{{ cms_img(cms('homeOne.our_services.i21')) }}" alt="">
                            </div>
                            <a href="{{ cms_url(cms('homeOne.our_services.l22')) }}" class="rts-service__single--title">{{ cms('homeOne.our_services.t23') }}</a>
                            <p class="rts-service__single--excerpt">
                                {{ cms('homeOne.our_services.t24') }}
                            </p>
                            <a href="{{ cms_url(cms('homeOne.our_services.l25')) }}" class="rts-service__single--btn">{{ cms('homeOne.our_services.t26') }} <i
                                    class="fa-regular fa-arrow-right"></i></a>
                        </div>
                        <!-- single service end -->

                    </div>

                    <div class="rts-service__column">
                        <!-- single service -->
                        <div class="rts-service__single">
                            <div class="rts-service__single--icon vps__hosting">
                                <img src="{{ cms_img(cms('homeOne.our_services.i27')) }}" alt="">
                            </div>
                            <a href="{{ cms_url(cms('homeOne.our_services.l28')) }}" class="rts-service__single--title">{{ cms('homeOne.our_services.t29') }}</a>
                            <p class="rts-service__single--excerpt">
                                {{ cms('homeOne.our_services.t30') }}
                            </p>
                            <a href="{{ cms_url(cms('homeOne.our_services.l31')) }}" class="rts-service__single--btn">{{ cms('homeOne.our_services.t32') }} <i
                                    class="fa-regular fa-arrow-right"></i></a>
                        </div>
                        <!-- single service end -->
                        <!-- single service -->
                        <div class="rts-service__single">
                            <div class="rts-service__single--icon eccomerce__hosting">
                                <img src="{{ cms_img(cms('homeOne.our_services.i33')) }}" alt="">
                            </div>
                            <a href="{{ cms_url(cms('homeOne.our_services.l34')) }}" class="rts-service__single--title">{{ cms('homeOne.our_services.t35') }}</a>
                            <p class="rts-service__single--excerpt">
                                {{ cms('homeOne.our_services.t36') }}
                            </p>
                            <a href="{{ cms_url(cms('homeOne.our_services.l37')) }}" class="rts-service__single--btn">{{ cms('homeOne.our_services.t38') }} <i
                                    class="fa-regular fa-arrow-right"></i></a>
                        </div>
                        <!-- single service end -->
                    </div>

                    <div class="rts-service__column">
                        <!-- single service -->
                        <div class="rts-service__single">
                            <div class="rts-service__single--icon reseller__hosting">
                                <img src="{{ cms_img(cms('homeOne.our_services.i39')) }}" alt="">
                            </div>
                            <a href="{{ cms_url(cms('homeOne.our_services.l40')) }}" class="rts-service__single--title">{{ cms('homeOne.our_services.t41') }}</a>
                            <p class="rts-service__single--excerpt">
                                {{ cms('homeOne.our_services.t42') }}
                            </p>
                            <a href="{{ cms_url(cms('homeOne.our_services.l43')) }}" class="rts-service__single--btn">{{ cms('homeOne.our_services.t44') }} <i
                                    class="fa-regular fa-arrow-right"></i></a>
                        </div>
                        <!-- single service end -->
                        <!-- single service -->
                        <div class="rts-service__single">
                            <div class="rts-service__single--icon cloud__hosting">
                                <img src="{{ cms_img(cms('homeOne.our_services.i45')) }}" alt="">
                            </div>
                            <a href="{{ cms_url(cms('homeOne.our_services.l46')) }}" class="rts-service__single--title">{{ cms('homeOne.our_services.t47') }}</a>
                            <p class="rts-service__single--excerpt">
                                {{ cms('homeOne.our_services.t48') }}
                            </p>
                            <a href="{{ cms_url(cms('homeOne.our_services.l49')) }}" class="rts-service__single--btn">{{ cms('homeOne.our_services.t50') }} <i
                                    class="fa-regular fa-arrow-right"></i></a>
                        </div>
                        <!-- single service end -->
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- OUR SERVICES END -->

    <!-- DATA CENTER AREA -->
    <div class="rts-data-center fix section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-790 text-center">
                    <h3 class="rts-section__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                        {{ cms('homeOne.data_center_area.t1') }}</h3>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeOne.data_center_area.t2') }}
                    </p>
                </div>
            </div>
            <!-- data center content -->
            <div class="row">
                <div class="col-12">
                    <div class="rts-data-center__location">
                        <img src="{{ cms_img(cms('homeOne.data_center_area.i3')) }}" alt="data__center">
                        <ul class="round-shape">
                            <li class="one">
                                <span class="tooltip1" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Canada" data-bs-custom-class="color-hostie" title="Canada">{{ cms('homeOne.data_center_area.t4') }}</span>

                                <img src="{{ cms_img(cms('homeOne.data_center_area.i5')) }}" alt="">
                            </li>
                            <li class="two">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="color-hostie" title="Germany">{{ cms('homeOne.data_center_area.t6') }}</span>
                                <img src="{{ cms_img(cms('homeOne.data_center_area.i7')) }}" alt="">
                            </li>
                            <li class="three">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="color-hostie" title="Russia">{{ cms('homeOne.data_center_area.t8') }}</span>
                                <img src="{{ cms_img(cms('homeOne.data_center_area.i9')) }}" alt="">
                            </li>
                            <li class="four">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="color-hostie" title="USA">{{ cms('homeOne.data_center_area.t10') }}</span>
                                <img src="{{ cms_img(cms('homeOne.data_center_area.i11')) }}" alt="">
                            </li>
                            <li class="five">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="color-hostie" title="Egypt">{{ cms('homeOne.data_center_area.t12') }}</span>
                                <img src="{{ cms_img(cms('homeOne.data_center_area.i13')) }}" alt="">
                            </li>
                            <li class="six">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="color-hostie" title="India">{{ cms('homeOne.data_center_area.t14') }}</span>
                                <img src="{{ cms_img(cms('homeOne.data_center_area.i15')) }}" alt="">
                            </li>
                            <li class="seven">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="color-hostie" title="China">{{ cms('homeOne.data_center_area.t16') }}</span>
                                <img src="{{ cms_img(cms('homeOne.data_center_area.i17')) }}" alt="">
                            </li>
                            <li class="eight">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="color-hostie" title="Brazil">{{ cms('homeOne.data_center_area.t18') }}</span>
                                <img src="{{ cms_img(cms('homeOne.data_center_area.i19')) }}" alt="">
                            </li>
                            <li class="nine">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="color-hostie" title="South Africa">{{ cms('homeOne.data_center_area.t20') }}</span>
                                <img src="{{ cms_img(cms('homeOne.data_center_area.i21')) }}" alt="">
                            </li>
                            <li class="ten">
                                <span class="tolltip1" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-custom-class="color-hostie" title="Australia">{{ cms('homeOne.data_center_area.t22') }}</span>
                                <img src="{{ cms_img(cms('homeOne.data_center_area.i23')) }}" alt="">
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

    <!-- FLASH SELL AREA -->
    <section class="rts-flash-sell">
        <div class="container">
            <div class="rts-flash-sell__bg">
                <div class="row align-items-center">
                    <div class="col-lg-4">
                        <div class="rts-flash-sell__title">
                            <h3 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeOne.flash_sell_area.t1') }}
                            </h3>
                            <p data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeOne.flash_sell_area.t2') }}
                            </p>
                            <a data-sal="slide-down" data-sal-delay="500" data-sal-duration="800" href="#" class="primary__btn white__bg">{{ cms('homeOne.flash_sell_area.t3') }}</a>
                        </div>
                    </div>
                    <div class="col-lg-8 p--0">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="single__sell">
                                    <div class="single__sell--content">
                                        <div class="offer">{{ cms('homeOne.flash_sell_area.t4') }}</div>
                                        <div class="discount">{{ cms('homeOne.flash_sell_area.t5') }}</div>
                                        <span>{{ cms('homeOne.flash_sell_area.t6') }}</span>
                                    </div>
                                    <div class="single__sell--image">
                                        <img src="{{ cms_img(cms('homeOne.flash_sell_area.i7')) }}" alt="">
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="single__sell">
                                    <div class="single__sell--content">
                                        <div class="offer">{{ cms('homeOne.flash_sell_area.t8') }}</div>
                                        <div class="discount">{{ cms('homeOne.flash_sell_area.t9') }}</div>
                                        <span>{{ cms('homeOne.flash_sell_area.t10') }}</span>
                                    </div>
                                    <div class="single__sell--image">
                                        <img src="{{ cms_img(cms('homeOne.flash_sell_area.i11')) }}" alt="">
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- FLASH SELL AREA END -->


    <!-- WHY CHOOSE US -->
    <section class="rts-whychoose section__padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 order-change">
                    <div class="rts-whychoose__content">
                        <h3 class="rts-whychoose__content--title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            {{ cms('homeOne.why_choose_us.t1') }}
                        </h3>

                        <!-- single content-->
                        <div class="single" data-sal="slide-right" data-sal-delay="300" data-sal-duration="800">
                            <div class="single__image">
                                <img src="{{ cms_img(cms('homeOne.why_choose_us.i2')) }}" alt="">
                            </div>
                            <div class="single__content">
                                <h6>{{ cms('homeOne.why_choose_us.t3') }}</h6>
                                <p>{{ cms('homeOne.why_choose_us.t4') }}</p>
                            </div>
                        </div>
                        <!-- single content-->
                        <div class="single" data-sal="slide-right" data-sal-delay="400" data-sal-duration="800">
                            <div class="single__image bg1">
                                <img src="{{ cms_img(cms('homeOne.why_choose_us.i5')) }}" alt="">
                            </div>
                            <div class="single__content">
                                <h6>{{ cms('homeOne.why_choose_us.t6') }}</h6>
                                <p>{{ cms('homeOne.why_choose_us.t7') }}</p>
                            </div>
                        </div>
                        <!-- single content-->
                        <div class="single" data-sal="slide-right" data-sal-delay="500" data-sal-duration="800">
                            <div class="single__image">
                                <img src="{{ cms_img(cms('homeOne.why_choose_us.i8')) }}" alt="">
                            </div>
                            <div class="single__content">
                                <h6>{{ cms('homeOne.why_choose_us.t9') }}</h6>
                                <p>{{ cms('homeOne.why_choose_us.t10') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <div class="rts-whychoose__image">
                        <img src="{{ cms_img(cms('homeOne.why_choose_us.i11')) }}" alt="">
                        <img src="{{ cms_img(cms('homeOne.why_choose_us.i12')) }}" alt="" class="shape one bottom-top">
                        <img src="{{ cms_img(cms('homeOne.why_choose_us.i13')) }}" alt="" class="shape two right-left">
                    </div>
                </div>
            </div>
        </div>
        <div class="rts-shape">
            <div class="rts-shape__one"></div>
        </div>
    </section>
    <!-- WHY CHOOSE US END -->

    <!-- HOSTING PLAN -->
    <section class="rts-plan section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section text-center w-560">
                    <h3 class="rts-section__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                        {{ cms('homeOne.hosting_plan.t1') }}</h3>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeOne.hosting_plan.t2') }}
                    </p>
                </div>
            </div>
            <!-- PLAN -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="rts-plan__table">
                        <table class="table-bordered">
                            <!-- thead -->
                            <thead>
                                <tr>
                                    <th class="package__left">
                                        <img src="{{ cms_img(cms('homeOne.plan.i1')) }}" alt="">
                                    </th>
                                    <!-- package one -->
                                    <th class="package__item">
                                        <div class="package__item__info">
                                            <span class="package__type">{{ cms('homeOne.plan.t2') }}</span>
                                            <span class="start">{{ cms('homeOne.plan.t3') }} <span class="currency-symbol mb-0">{{ cms('global.currency.symbol') }}</span><span class="mb-0" rt-price>{{ cms('homeOne.plan.t4') }}</span>{{ cms('homeOne.plan.t5') }}</span>
                                            <form action="#">
                                                <select name="select" id="basic" class="price__select">
                                                    <option value="1">{{ cms('homeOne.plan.t6') }}</option>
                                                    <option value="1">{{ cms('homeOne.plan.t7') }}</option>
                                                </select>
                                                <button type="submit" aria-label="buy package" class="primary__btn primary__bg buy__now">{{ cms('homeOne.plan.t8') }}</button>
                                            </form>
                                        </div>
                                    </th>
                                    <!-- top-right-corner -->
                                    <th class="package__item">
                                        <!-- table-title-3 -->
                                        <div class="package__item__info">
                                            <span class="package__type">{{ cms('homeOne.plan.t9') }}</span>
                                            <span class="start">{{ cms('homeOne.plan.t10') }} <span class="currency-symbol mb-0">{{ cms('global.currency.symbol') }}</span><span class="mb-0" rt-price>{{ cms('homeOne.plan.t11') }}</span>{{ cms('homeOne.plan.t12') }}</span>
                                            <form action="#">
                                                <select name="select" id="deluxe" class="price__select">
                                                    <option value="1">{{ cms('homeOne.plan.t13') }}</option>
                                                    <option value="1">{{ cms('homeOne.plan.t14') }}</option>
                                                </select>
                                                <button type="submit" aria-label="buy package" class="primary__btn primary__bg buy__now">{{ cms('homeOne.plan.t15') }}</button>
                                            </form>
                                        </div>
                                    </th>
                                    <!-- top-right-corner -->
                                    <th class="package__item">
                                        <div class="package__item__info">
                                            <span class="package__type">{{ cms('homeOne.plan.t16') }}</span>
                                            <span class="start">{{ cms('homeOne.plan.t17') }} <span class="currency-symbol mb-0">{{ cms('global.currency.symbol') }}</span><span class="mb-0" rt-price>{{ cms('homeOne.plan.t18') }}</span>{{ cms('homeOne.plan.t19') }}</span>
                                            <form action="#">
                                                <select name="select" id="ultra" class="price__select">
                                                    <option value="1">{{ cms('homeOne.plan.t20') }}</option>
                                                    <option value="1">{{ cms('homeOne.plan.t21') }}</option>
                                                </select>
                                                <button type="submit" aria-label="buy package" class="primary__btn primary__bg buy__now">{{ cms('homeOne.plan.t22') }}</button>
                                            </form>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <!-- tbody -->
                            <tbody>
                                <!-- hardware -->
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeOne.plan.t23') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t24') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t25') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t26') }}</td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeOne.plan.t27') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t28') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t29') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t30') }}</td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeOne.plan.t31') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t32') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t33') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t34') }}</td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeOne.plan.t35') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t36') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t37') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t38') }}</td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeOne.plan.t39') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t40') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t41') }}</td>
                                    <td class="package__item">{{ cms('homeOne.plan.t42') }}</td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeOne.plan.t43') }}</td>
                                    <td class="package__item"><i class="fa-regular fa-check"></i></td>
                                    <td class="package__item"><i class="fa-regular fa-check"></i></td>
                                    <td class="package__item"><i class="fa-regular fa-check"></i></td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeOne.plan.t44') }}</td>
                                    <td class="package__item"><i class="fa-regular fa-check"></i></td>
                                    <td class="package__item"><i class="fa-regular fa-check"></i></td>
                                    <td class="package__item"><i class="fa-regular fa-check"></i></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HOSTING PLAN END -->

    <!-- TESTIMONIAL -->
    <section class="rts-testimonial section__padding">
        <div class="container">
            <div class="row ">
                <div class="col-12 d-flex justify-content-center">
                    <div class="rts-section w-460 text-center">
                        <h3 class="rts-section__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeOne.testimonial.t1') }}</h3>
                        <p class="rts-section__description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeOne.testimonial.t2') }}</p>
                    </div>
                </div>
            </div>
            <!-- testimonial -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="rts-testimonial__slider testimonial__slider--first">
                        <div class="swiper-wrapper">
                            <!-- single testimonial -->
                            <div class="swiper-slide">
                                <div class="rts-testimonial__single">
                                    <div class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <div class="content">
                                        <p>{{ cms('homeOne.testimonial.t3') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeOne.testimonial.i4')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeOne.testimonial.t5') }}</a>
                                            <span>{{ cms('homeOne.testimonial.t6') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- single testimonial end -->
                            <!-- single testimonial -->
                            <div class="swiper-slide">
                                <div class="rts-testimonial__single">
                                    <div class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <div class="content">
                                        <p>{{ cms('homeOne.testimonial.t7') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeOne.testimonial.i8')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeOne.testimonial.t9') }}</a>
                                            <span>{{ cms('homeOne.testimonial.t10') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- single testimonial end -->
                            <!-- single testimonial -->
                            <div class="swiper-slide">
                                <div class="rts-testimonial__single">
                                    <div class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <div class="content">
                                        <p>{{ cms('homeOne.testimonial.t11') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeOne.testimonial.i12')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeOne.testimonial.t13') }}</a>
                                            <span>{{ cms('homeOne.testimonial.t14') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- single testimonial end -->
                            <!-- single testimonial -->
                            <div class="swiper-slide">
                                <div class="rts-testimonial__single">
                                    <div class="rating">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                    <div class="content">
                                        <p>{{ cms('homeOne.testimonial.t15') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeOne.testimonial.i16')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeOne.testimonial.t17') }}</a>
                                            <span>{{ cms('homeOne.testimonial.t18') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- single testimonial end -->
                        </div>
                        <!-- pagination dot -->
                        <div class="rts-dot__button slider-center"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- TESTIMONIAL END -->

    <!-- FAQ -->
    <section class="rts-faq section__padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="rts-faq__first">
                        <h3 class="title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeOne.faq.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeOne.faq.t2') }}</p>
                        <img data-sal="slide-down" data-sal-delay="500" data-sal-duration="800" src="{{ cms_img(cms('homeOne.faq.i3')) }}" alt="faq">
                        <div class="rts-faq__first--shape">
                            <div class="img"><img src="{{ cms_img(cms('homeOne.faq.i4')) }}" alt=""></div>
                            <div class="shape-one">{{ cms('homeOne.faq.t5') }}</div>
                            <div class="shape-two">{{ cms('homeOne.faq.t6') }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <div class="rts-faq__accordion">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active" data-sal="slide-left" data-sal-delay="300" data-sal-duration="800">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('homeOne.faq.t7') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeOne.faq.t8') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-sal="slide-left" data-sal-delay="400" data-sal-duration="800">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('homeOne.faq.t9') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeOne.faq.t10') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-sal="slide-left" data-sal-delay="500" data-sal-duration="800">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('homeOne.faq.t11') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeOne.faq.t12') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item" data-sal="slide-left" data-sal-delay="600" data-sal-duration="800">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('homeOne.faq.t13') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeOne.faq.t14') }}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- FAQ END -->
    <!-- CTA AREA -->
    <div class="rts-cta">
        <div class="container">
            <div class="row">
                <div class="rts-cta__wrapper">
                    <div class="rts-cta__left">
                        <h3 class="cta__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            {{ cms('homeOne.cta_area.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeOne.cta_area.t2') }}</p>
                        <a data-sal="slide-down" data-sal-delay="500" data-sal-duration="800" href="#" class="primary__btn secondary__bg">{{ cms('homeOne.cta_area.t3') }} <i class="fa-regular fa-arrow-right"></i></a>
                    </div>
                    <div class="rts-cta__right">
                        <div class="cta-image">
                            <div class="cta-image__one">
                                <img src="{{ cms_img(cms('homeOne.cta_area.i4')) }}" alt="">
                            </div>
                            <div class="cta-image__two">
                                <img src="{{ cms_img(cms('homeOne.cta_area.i5')) }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CTA AREA END  -->
    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerOne')
    <!-- FOOTER AREA END -->
@endsection