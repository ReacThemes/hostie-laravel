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
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan">
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('hostingOffer.pricing_plan.i1')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('hostingOffer.pricing_plan.t2') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('hostingOffer.pricing_plan.t3') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price">{{ cms('hostingOffer.pricing_plan.t4') }}</span>
                                    <span class="offer-given">{{ cms('hostingOffer.pricing_plan.t5') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('hostingOffer.pricing_plan.t6') }} <sub>{{ cms('hostingOffer.pricing_plan.t7') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('hostingOffer.pricing_plan.t8') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('hostingOffer.pricing_plan.t9') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t10') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip"  data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t11') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t12') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t13') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t14') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t15') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t16') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t17') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t18') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan.t19') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t20') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t21') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t22') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t23') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan.t24') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan">
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('hostingOffer.pricing_plan.i25')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('hostingOffer.pricing_plan.t26') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('hostingOffer.pricing_plan.t27') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price">{{ cms('hostingOffer.pricing_plan.t28') }}</span>
                                    <span class="offer-given">{{ cms('hostingOffer.pricing_plan.t29') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('hostingOffer.pricing_plan.t30') }} <sub>{{ cms('hostingOffer.pricing_plan.t31') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('hostingOffer.pricing_plan.t32') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('hostingOffer.pricing_plan.t33') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t34') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t35') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t36') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t37') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t38') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t39') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t40') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t41') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t42') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan.t43') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t44') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t45') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t46') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t47') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan.t48') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan active">
                                <div class="popular-tag">{{ cms('hostingOffer.pricing_plan.t49') }}</div>
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('hostingOffer.pricing_plan.i50')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('hostingOffer.pricing_plan.t51') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('hostingOffer.pricing_plan.t52') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price">{{ cms('hostingOffer.pricing_plan.t53') }}</span>
                                    <span class="offer-given">{{ cms('hostingOffer.pricing_plan.t54') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('hostingOffer.pricing_plan.t55') }} <sub>{{ cms('hostingOffer.pricing_plan.t56') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('hostingOffer.pricing_plan.t57') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('hostingOffer.pricing_plan.t58') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t59') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t60') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t61') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t62') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t63') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t64') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t65') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t66') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t67') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan.t68') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t69') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t70') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t71') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan.t72') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan.t73') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan ">

                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('hostingOffer.pricing_plan.i74')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('hostingOffer.pricing_plan.t75') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('hostingOffer.pricing_plan.t76') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price">{{ cms('hostingOffer.pricing_plan.t77') }}</span>
                                    <span class="offer-given">{{ cms('hostingOffer.pricing_plan.t78') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('hostingOffer.pricing_plan.t79') }} <sub>{{ cms('hostingOffer.pricing_plan.t80') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('hostingOffer.pricing_plan.t81') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('hostingOffer.pricing_plan.t82') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t83') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t84') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t85') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t86') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t87') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t88') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t89') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t90') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t91') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan.t92') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t93') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t94') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t95') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan.t96') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan.t97') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                    </div>
                </div>

                <!-- PRICING PLAN -->
                <div class="price__content" id="yearly">
                    <div class="row g-30 yearly">
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan">
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('hostingOffer.pricing_plan_2.i1')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('hostingOffer.pricing_plan_2.t2') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('hostingOffer.pricing_plan_2.t3') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price">{{ cms('hostingOffer.pricing_plan_2.t4') }}</span>
                                    <span class="offer-given">{{ cms('hostingOffer.pricing_plan_2.t5') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('hostingOffer.pricing_plan_2.t6') }} <sub>{{ cms('hostingOffer.pricing_plan_2.t7') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('hostingOffer.pricing_plan_2.t8') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('hostingOffer.pricing_plan_2.t9') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t10') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t11') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t12') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t13') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t14') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t15') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t16') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t17') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t18') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan_2.t19') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t20') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t21') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t22') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t23') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan_2.t24') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan">
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('hostingOffer.pricing_plan_2.i25')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('hostingOffer.pricing_plan_2.t26') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('hostingOffer.pricing_plan_2.t27') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price">{{ cms('hostingOffer.pricing_plan_2.t28') }}</span>
                                    <span class="offer-given">{{ cms('hostingOffer.pricing_plan_2.t29') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('hostingOffer.pricing_plan_2.t30') }} <sub>{{ cms('hostingOffer.pricing_plan_2.t31') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('hostingOffer.pricing_plan_2.t32') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('hostingOffer.pricing_plan_2.t33') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t34') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t35') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t36') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t37') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t38') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t39') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t40') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t41') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t42') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan_2.t43') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t44') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t45') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t46') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t47') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan_2.t48') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan active">
                                <div class="popular-tag">{{ cms('hostingOffer.pricing_plan_2.t49') }}</div>
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('hostingOffer.pricing_plan_2.i50')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('hostingOffer.pricing_plan_2.t51') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('hostingOffer.pricing_plan_2.t52') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price">{{ cms('hostingOffer.pricing_plan_2.t53') }}</span>
                                    <span class="offer-given">{{ cms('hostingOffer.pricing_plan_2.t54') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('hostingOffer.pricing_plan_2.t55') }} <sub>{{ cms('hostingOffer.pricing_plan_2.t56') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('hostingOffer.pricing_plan_2.t57') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('hostingOffer.pricing_plan_2.t58') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t59') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t60') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t61') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t62') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t63') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t64') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t65') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t66') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t67') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan_2.t68') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t69') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t70') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t71') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('hostingOffer.pricing_plan_2.t72') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan_2.t73') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan ">
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('hostingOffer.pricing_plan_2.i74')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('hostingOffer.pricing_plan_2.t75') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('hostingOffer.pricing_plan_2.t76') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price">{{ cms('hostingOffer.pricing_plan_2.t77') }}</span>
                                    <span class="offer-given">{{ cms('hostingOffer.pricing_plan_2.t78') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('hostingOffer.pricing_plan_2.t79') }} <sub>{{ cms('hostingOffer.pricing_plan_2.t80') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('hostingOffer.pricing_plan_2.t81') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('hostingOffer.pricing_plan_2.t82') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t83') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t84') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t85') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t86') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t87') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t88') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t89') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t90') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t91') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan_2.t92') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t93') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t94') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t95') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('hostingOffer.pricing_plan_2.t96') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('hostingOffer.pricing_plan_2.t97') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                    </div>
                </div>
            </div>
            <div class="view-plan-btn">
                <a href="#" class="btn long-btn">{{ cms('hostingOffer.pricing_plan_2.t98') }}</a>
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