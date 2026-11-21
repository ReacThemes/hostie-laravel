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
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan">
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('sslCertificate.pricing_plan.i1')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('sslCertificate.pricing_plan.t2') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('sslCertificate.pricing_plan.t3') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('sslCertificate.pricing_plan.t4') }}</span></span></span>
                                    <span class="offer-given">{{ cms('sslCertificate.pricing_plan.t5') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('sslCertificate.pricing_plan.t6') }}</span></span><sub>{{ cms('sslCertificate.pricing_plan.t7') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('sslCertificate.pricing_plan.t8') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('sslCertificate.pricing_plan.t9') }}</span> {{ cms('sslCertificate.pricing_plan.t10') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t11') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip"  data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t12') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t13') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t14') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t15') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t16') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t17') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t18') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t19') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan.t20') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t21') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t22') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t23') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t24') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan.t25') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('sslCertificate.pricing_plan.i26')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('sslCertificate.pricing_plan.t27') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('sslCertificate.pricing_plan.t28') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('sslCertificate.pricing_plan.t29') }}</span></span>
                                    <span class="offer-given">{{ cms('sslCertificate.pricing_plan.t30') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('sslCertificate.pricing_plan.t31') }}</span></span> <sub>{{ cms('sslCertificate.pricing_plan.t32') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('sslCertificate.pricing_plan.t33') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('sslCertificate.pricing_plan.t34') }}</span> {{ cms('sslCertificate.pricing_plan.t35') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t36') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t37') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t38') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t39') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t40') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t41') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t42') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t43') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t44') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan.t45') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t46') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t47') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t48') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t49') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan.t50') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                <div class="popular-tag">{{ cms('sslCertificate.pricing_plan.t51') }}</div>
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('sslCertificate.pricing_plan.i52')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('sslCertificate.pricing_plan.t53') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('sslCertificate.pricing_plan.t54') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('sslCertificate.pricing_plan.t55') }}</span></span>
                                    <span class="offer-given">{{ cms('sslCertificate.pricing_plan.t56') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('sslCertificate.pricing_plan.t57') }}</span></span> <sub>{{ cms('sslCertificate.pricing_plan.t58') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('sslCertificate.pricing_plan.t59') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('sslCertificate.pricing_plan.t60') }}</span> {{ cms('sslCertificate.pricing_plan.t61') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t62') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t63') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t64') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t65') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t66') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t67') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t68') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t69') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t70') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan.t71') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t72') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t73') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t74') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan.t75') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan.t76') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('sslCertificate.pricing_plan.i77')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('sslCertificate.pricing_plan.t78') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('sslCertificate.pricing_plan.t79') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"> <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('sslCertificate.pricing_plan.t80') }}</span></span>
                                    <span class="offer-given">{{ cms('sslCertificate.pricing_plan.t81') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('sslCertificate.pricing_plan.t82') }}</span></span> <sub>{{ cms('sslCertificate.pricing_plan.t83') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('sslCertificate.pricing_plan.t84') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('sslCertificate.pricing_plan.t85') }}</span> {{ cms('sslCertificate.pricing_plan.t86') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t87') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t88') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t89') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t90') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t91') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t92') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t93') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t94') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t95') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan.t96') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t97') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t98') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t99') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan.t100') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan.t101') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('sslCertificate.pricing_plan_2.i1')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('sslCertificate.pricing_plan_2.t2') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('sslCertificate.pricing_plan_2.t3') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('sslCertificate.pricing_plan_2.t4') }}</span></span>
                                    <span class="offer-given">{{ cms('sslCertificate.pricing_plan_2.t5') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('sslCertificate.pricing_plan_2.t6') }}</span></span> <sub>{{ cms('sslCertificate.pricing_plan_2.t7') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('sslCertificate.pricing_plan_2.t8') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('sslCertificate.pricing_plan_2.t9') }}</span> {{ cms('sslCertificate.pricing_plan_2.t10') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t11') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t12') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t13') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t14') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t15') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t16') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t17') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t18') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t19') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan_2.t20') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t21') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t22') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t23') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t24') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan_2.t25') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('sslCertificate.pricing_plan_2.i26')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('sslCertificate.pricing_plan_2.t27') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('sslCertificate.pricing_plan_2.t28') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('sslCertificate.pricing_plan_2.t29') }}</span></span>
                                    <span class="offer-given">{{ cms('sslCertificate.pricing_plan_2.t30') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('sslCertificate.pricing_plan_2.t31') }}</span></span> <sub>{{ cms('sslCertificate.pricing_plan_2.t32') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('sslCertificate.pricing_plan_2.t33') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('sslCertificate.pricing_plan_2.t34') }}</span> {{ cms('sslCertificate.pricing_plan_2.t35') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t36') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t37') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t38') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t39') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t40') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t41') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t42') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t43') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t44') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan_2.t45') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t46') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t47') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t48') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t49') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan_2.t50') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                <div class="popular-tag">{{ cms('sslCertificate.pricing_plan_2.t51') }}</div>
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('sslCertificate.pricing_plan_2.i52')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('sslCertificate.pricing_plan_2.t53') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('sslCertificate.pricing_plan_2.t54') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('sslCertificate.pricing_plan_2.t55') }}</span></span>
                                    <span class="offer-given">{{ cms('sslCertificate.pricing_plan_2.t56') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('sslCertificate.pricing_plan_2.t57') }}</span> <sub>{{ cms('sslCertificate.pricing_plan_2.t58') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('sslCertificate.pricing_plan_2.t59') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('sslCertificate.pricing_plan_2.t60') }}</span> {{ cms('sslCertificate.pricing_plan_2.t61') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t62') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t63') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t64') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t65') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t66') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t67') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t68') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t69') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t70') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan_2.t71') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t72') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t73') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t74') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('sslCertificate.pricing_plan_2.t75') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan_2.t76') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('sslCertificate.pricing_plan_2.i77')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('sslCertificate.pricing_plan_2.t78') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('sslCertificate.pricing_plan_2.t79') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"> <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('sslCertificate.pricing_plan_2.t80') }}</span></span>
                                    <span class="offer-given">{{ cms('sslCertificate.pricing_plan_2.t81') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('sslCertificate.pricing_plan_2.t82') }}</span></span> <sub>{{ cms('sslCertificate.pricing_plan_2.t83') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('sslCertificate.pricing_plan_2.t84') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('sslCertificate.pricing_plan_2.t85') }}</span> {{ cms('sslCertificate.pricing_plan_2.t86') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t87') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t88') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t89') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t90') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t91') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t92') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t93') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t94') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t95') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan_2.t96') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t97') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t98') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t99') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('sslCertificate.pricing_plan_2.t100') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('sslCertificate.pricing_plan_2.t101') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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