@extends('Frontend.Layouts.app')
@section('title', cms('cloudHosting.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row justify-content-sm-center">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content cloud__banner">
                        <span class="starting__price" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('cloudHosting.header_area.t1') }}</span>
                        <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('cloudHosting.header_area.t2') }}
                        </h1>
                        <p class="slogan" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('cloudHosting.header_area.t3') }}</p>
                        <div class="hosting-action">
                            <a href="{{ cms_url(cms('cloudHosting.header_area.l4')) }}" class="btn__two secondary__bg secondary__color">{{ cms('cloudHosting.header_area.t5') }} <i class="fa-regular fa-arrow-right"></i></a>
                            <a href="{{('pricingPackage')}}" class="btn__white">{{ cms('cloudHosting.header_area.t6') }}</a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image">
                        <img src="{{ cms_img(cms('cloudHosting.header_area.i7')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- CLOUD FEATURE -->
    <section class="rts-cloud-feature section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-500">
                    <h2 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        {{ cms('cloudHosting.cloud_feature.t1') }}
                    </h2>
                </div>
            </div>
            <!-- feature single -->
            <div class="row g-30">
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('cloudHosting.cloud_feature.i2')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('cloudHosting.cloud_feature.t3') }}</h4>
                        <p class="description">
                            {{ cms('cloudHosting.cloud_feature.t4') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('cloudHosting.cloud_feature.i5')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('cloudHosting.cloud_feature.t6') }}</h4>
                        <p class="description">
                            {{ cms('cloudHosting.cloud_feature.t7') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('cloudHosting.cloud_feature.i8')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('cloudHosting.cloud_feature.t9') }}</h4>
                        <p class="description">
                            {{ cms('cloudHosting.cloud_feature.t10') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('cloudHosting.cloud_feature.i11')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('cloudHosting.cloud_feature.t12') }}</h4>
                        <p class="description">
                            {{ cms('cloudHosting.cloud_feature.t13') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('cloudHosting.cloud_feature.i14')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('cloudHosting.cloud_feature.t15') }}</h4>
                        <p class="description">
                            {{ cms('cloudHosting.cloud_feature.t16') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('cloudHosting.cloud_feature.i17')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('cloudHosting.cloud_feature.t18') }}</h4>
                        <p class="description">
                            {{ cms('cloudHosting.cloud_feature.t19') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CLOUD FEATURE END -->

    <!-- PRICING PLAN START -->
    <div class="rts-pricing-plan section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section  text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('cloudHosting.pricing_plan_start.t1') }}</h2>
                    <p class="rts-section__description w-450" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('cloudHosting.pricing_plan_start.t2') }}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="row justify-content-center" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                    <div class="col-lg-4 col-md-5">
                        <div class="rts-pricing-plan__tab color-primary">
                            <div class="tab__button">
                                <div class="tab__button__item">
                                    <button class="tab__btn active" data-tab="monthly">{{ cms('cloudHosting.pricing_plan_start.t3') }}</button>
                                    <button class="tab__btn" data-tab="yearly">{{ cms('cloudHosting.pricing_plan_start.t4') }}</button>
                                </div>
                            </div>
                            <div class="discount">
                                <span class="line"><img src="{{ cms_img(cms('cloudHosting.pricing_plan_start.i5')) }}" height="20" width="85" alt=""></span>
                                <p>{{ cms('cloudHosting.pricing_plan_start.t6') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- PRICING PLAN -->
                <div class="tab__content open" id="monthly">
                    <div class="row g-30 monthly">
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan">
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('cloudHosting.pricing_plan.i1')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('cloudHosting.pricing_plan.t2') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('cloudHosting.pricing_plan.t3') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('cloudHosting.pricing_plan.t4') }}</span></span></span>
                                    <span class="offer-given">{{ cms('cloudHosting.pricing_plan.t5') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('cloudHosting.pricing_plan.t6') }}</span></span><sub>{{ cms('cloudHosting.pricing_plan.t7') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('cloudHosting.pricing_plan.t8') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('cloudHosting.pricing_plan.t9') }}</span> {{ cms('cloudHosting.pricing_plan.t10') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t11') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t12') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs." ><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t13') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t14') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t15') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t16') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t17') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t18') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t19') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan.t20') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t21') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t22') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t23') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t24') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan.t25') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('cloudHosting.pricing_plan.i26')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('cloudHosting.pricing_plan.t27') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('cloudHosting.pricing_plan.t28') }}</p>
                                 <div class="card-plan__offer">
                                    <span class="past-price"> <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('cloudHosting.pricing_plan.t29') }}</span></span>
                                    <span class="offer-given">{{ cms('cloudHosting.pricing_plan.t30') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('cloudHosting.pricing_plan.t31') }}</span></span> <sub>{{ cms('cloudHosting.pricing_plan.t32') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('cloudHosting.pricing_plan.t33') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('cloudHosting.pricing_plan.t34') }}</span> {{ cms('cloudHosting.pricing_plan.t35') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t36') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t37') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t38') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t39') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t40') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t41') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t42') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t43') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t44') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan.t45') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t46') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t47') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t48') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t49') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan.t50') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                <div class="popular-tag">{{ cms('cloudHosting.pricing_plan.t51') }}</div>
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('cloudHosting.pricing_plan.i52')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('cloudHosting.pricing_plan.t53') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('cloudHosting.pricing_plan.t54') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('cloudHosting.pricing_plan.t55') }}</span></span>
                                    <span class="offer-given">{{ cms('cloudHosting.pricing_plan.t56') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('cloudHosting.pricing_plan.t57') }}</span></span> <sub>{{ cms('cloudHosting.pricing_plan.t58') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('cloudHosting.pricing_plan.t59') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('cloudHosting.pricing_plan.t60') }}</span> {{ cms('cloudHosting.pricing_plan.t61') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t62') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t63') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t64') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t65') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t66') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t67') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t68') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t69') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t70') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan.t71') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t72') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t73') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t74') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan.t75') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan.t76') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('cloudHosting.pricing_plan.i77')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('cloudHosting.pricing_plan.t78') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('cloudHosting.pricing_plan.t79') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"> <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('cloudHosting.pricing_plan.t80') }}</span></span>
                                    <span class="offer-given">{{ cms('cloudHosting.pricing_plan.t81') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('cloudHosting.pricing_plan.t82') }}</span></span> <sub>{{ cms('cloudHosting.pricing_plan.t83') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('cloudHosting.pricing_plan.t84') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('cloudHosting.pricing_plan.t85') }}</span> {{ cms('cloudHosting.pricing_plan.t86') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t87') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t88') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t89') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t90') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t91') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t92') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t93') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t94') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t95') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan.t96') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t97') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t98') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t99') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan.t100') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan.t101') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                <div class="tab__content" id="yearly">
                    <div class="row g-30 yearly">
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan">
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('cloudHosting.pricing_plan_2.i1')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('cloudHosting.pricing_plan_2.t2') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('cloudHosting.pricing_plan_2.t3') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"><span>$</span><span rt-price>{{ cms('cloudHosting.pricing_plan_2.t4') }}</span></span>
                                    <span class="offer-given">{{ cms('cloudHosting.pricing_plan_2.t5') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('cloudHosting.pricing_plan_2.t6') }}</span></span> <sub>{{ cms('cloudHosting.pricing_plan_2.t7') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('cloudHosting.pricing_plan_2.t8') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('cloudHosting.pricing_plan_2.t9') }}</span> {{ cms('cloudHosting.pricing_plan_2.t10') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t11') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t12') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t13') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t14') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t15') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t16') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t17') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t18') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t19') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan_2.t20') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t21') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t22') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t23') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t24') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan_2.t25') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('cloudHosting.pricing_plan_2.i26')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('cloudHosting.pricing_plan_2.t27') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('cloudHosting.pricing_plan_2.t28') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"> <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('cloudHosting.pricing_plan_2.t29') }}</span></span></span>
                                    <span class="offer-given">{{ cms('cloudHosting.pricing_plan_2.t30') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('cloudHosting.pricing_plan_2.t31') }}</span> <sub>{{ cms('cloudHosting.pricing_plan_2.t32') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('cloudHosting.pricing_plan_2.t33') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('cloudHosting.pricing_plan_2.t34') }}</span> {{ cms('cloudHosting.pricing_plan_2.t35') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t36') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t37') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t38') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t39') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t40') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t41') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t42') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t43') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t44') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan_2.t45') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t46') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t47') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t48') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t49') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan_2.t50') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                <div class="popular-tag">{{ cms('cloudHosting.pricing_plan_2.t51') }}</div>
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('cloudHosting.pricing_plan_2.i52')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('cloudHosting.pricing_plan_2.t53') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('cloudHosting.pricing_plan_2.t54') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('cloudHosting.pricing_plan_2.t55') }}</span></span>
                                    <span class="offer-given">{{ cms('cloudHosting.pricing_plan_2.t56') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('cloudHosting.pricing_plan_2.t57') }}</span> <sub>{{ cms('cloudHosting.pricing_plan_2.t58') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('cloudHosting.pricing_plan_2.t59') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('cloudHosting.pricing_plan_2.t60') }}</span> {{ cms('cloudHosting.pricing_plan_2.t61') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t62') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t63') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t64') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t65') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t66') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t67') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t68') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t69') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t70') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan_2.t71') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t72') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t73') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t74') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('cloudHosting.pricing_plan_2.t75') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan_2.t76') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('cloudHosting.pricing_plan_2.i77')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('cloudHosting.pricing_plan_2.t78') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('cloudHosting.pricing_plan_2.t79') }}</p>
                                <div class="card-plan__offer">
                                    <span class="past-price"> <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('cloudHosting.pricing_plan_2.t80') }}</span></span>
                                    <span class="offer-given">{{ cms('cloudHosting.pricing_plan_2.t81') }}</span>
                                </div>
                                <h5 class="card-plan__price">
                                    <sup class="currency-symbol">{{ cms('global.currency.symbol') }}</sup> <span rt-price>{{ cms('cloudHosting.pricing_plan_2.t82') }}</span> <sub>{{ cms('cloudHosting.pricing_plan_2.t83') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('cloudHosting.pricing_plan_2.t84') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    <span class="currency-symbol">{{ cms('global.currency.symbol') }}</span> <span rt-price>{{ cms('cloudHosting.pricing_plan_2.t85') }}</span> {{ cms('cloudHosting.pricing_plan_2.t86') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t87') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t88') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t89') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t90') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t91') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t92') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t93') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t94') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t95') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan_2.t96') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t97') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t98') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t99') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('cloudHosting.pricing_plan_2.t100') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('cloudHosting.pricing_plan_2.t101') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
        </div>
    </div>
    <!-- PRICING PLAN START END -->

    <!-- SUPPORT FEATURE -->
    <div class="rts-support-feature section__padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-xl-6">
                    <div class="support-feature-image">
                        <img src="{{ cms_img(cms('cloudHosting.support_feature.i1')) }}" width="645" height="477" alt="">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-7">
                    <div class="support-feature__content">
                        <h2 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('cloudHosting.support_feature.t2') }}
                        </h2>
                        <p class="description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('cloudHosting.support_feature.t3') }}
                        </p>
                        <div class="priority-content" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('cloudHosting.support_feature.i4')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('cloudHosting.support_feature.t5') }}</h5>
                                    <p class="mb-0">{{ cms('cloudHosting.support_feature.t6') }}</p>
                                </div>
                            </div>
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('cloudHosting.support_feature.i7')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('cloudHosting.support_feature.t8') }}</h5>
                                    <p class="mb-0">{{ cms('cloudHosting.support_feature.t9') }}</p>
                                </div>
                            </div>
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('cloudHosting.support_feature.i10')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('cloudHosting.support_feature.t11') }}</h5>
                                    <p class="mb-0">{{ cms('cloudHosting.support_feature.t12') }}</p>
                                </div>
                            </div>
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('cloudHosting.support_feature.i13')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('cloudHosting.support_feature.t14') }}</h5>
                                    <p class="mb-0">{{ cms('cloudHosting.support_feature.t15') }}</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SUPPORT FEATURE END -->


    <!-- HOSTIE CLIENT FEEDBACK AREA -->
    <div class="rts-client-feedback section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-500 text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('cloudHosting.hostie_client_feedback_area.t1') }}</h2>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('cloudHosting.hostie_client_feedback_area.t2') }}
                    </p>
                </div>
            </div>
            <!-- client feedback -->
            <div class="row">
                <div class="feedback-slider">
                    <div class="swiper-wrapper">
                        <!-- single slider -->
                        <div class="swiper-slide">
                            <div class="feedback-card">
                                <div class="feedback-card__border"></div>
                                <div class="feedback-card__single">
                                    <div class="quote-icon">
                                        <svg width="33" height="27" viewBox="0 0 33 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2328 12.9165H30.2702C30.994 12.9165 31.6882 13.204 32.2 13.7159C32.7118 14.2277 32.9993 14.9219 32.9993 15.6457V23.8332C32.9993 24.557 32.7118 25.2512 32.2 25.763C31.6882 26.2748 30.994 26.5623 30.2702 26.5623H22.0827C21.3589 26.5623 20.6647 26.2748 20.1529 25.763C19.6411 25.2512 19.3535 24.557 19.3535 23.8332V14.7587C19.3543 12.2879 19.9651 9.85559 21.1315 7.67749C22.2979 5.49939 23.9839 3.6429 26.04 2.27275L28.4962 0.635254L29.9836 2.90046L27.541 4.53796C26.1223 5.48869 24.9175 6.72487 24.0035 8.16753C23.0895 9.61019 22.4864 11.2276 22.2328 12.9165Z" fill="#4C5671" />
                                        </svg>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('cloudHosting.hostie_client_feedback_area.t3') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('cloudHosting.hostie_client_feedback_area.i4')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('cloudHosting.hostie_client_feedback_area.t5') }}</h6>
                                            <span>{{ cms('cloudHosting.hostie_client_feedback_area.t6') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single slider end -->
                        <!-- single slider -->
                        <div class="swiper-slide">
                            <div class="feedback-card">
                                <div class="feedback-card__border"></div>
                                <div class="feedback-card__single">
                                    <div class="quote-icon">
                                        <svg width="33" height="27" viewBox="0 0 33 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2328 12.9165H30.2702C30.994 12.9165 31.6882 13.204 32.2 13.7159C32.7118 14.2277 32.9993 14.9219 32.9993 15.6457V23.8332C32.9993 24.557 32.7118 25.2512 32.2 25.763C31.6882 26.2748 30.994 26.5623 30.2702 26.5623H22.0827C21.3589 26.5623 20.6647 26.2748 20.1529 25.763C19.6411 25.2512 19.3535 24.557 19.3535 23.8332V14.7587C19.3543 12.2879 19.9651 9.85559 21.1315 7.67749C22.2979 5.49939 23.9839 3.6429 26.04 2.27275L28.4962 0.635254L29.9836 2.90046L27.541 4.53796C26.1223 5.48869 24.9175 6.72487 24.0035 8.16753C23.0895 9.61019 22.4864 11.2276 22.2328 12.9165Z" fill="#4C5671" />
                                        </svg>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('cloudHosting.hostie_client_feedback_area.t7') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('cloudHosting.hostie_client_feedback_area.i8')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('cloudHosting.hostie_client_feedback_area.t9') }}</h6>
                                            <span>{{ cms('cloudHosting.hostie_client_feedback_area.t10') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single slider end -->
                        <!-- single slider -->
                        <div class="swiper-slide">
                            <div class="feedback-card">
                                <div class="feedback-card__border"></div>
                                <div class="feedback-card__single">
                                    <div class="quote-icon">
                                        <svg width="33" height="27" viewBox="0 0 33 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2328 12.9165H30.2702C30.994 12.9165 31.6882 13.204 32.2 13.7159C32.7118 14.2277 32.9993 14.9219 32.9993 15.6457V23.8332C32.9993 24.557 32.7118 25.2512 32.2 25.763C31.6882 26.2748 30.994 26.5623 30.2702 26.5623H22.0827C21.3589 26.5623 20.6647 26.2748 20.1529 25.763C19.6411 25.2512 19.3535 24.557 19.3535 23.8332V14.7587C19.3543 12.2879 19.9651 9.85559 21.1315 7.67749C22.2979 5.49939 23.9839 3.6429 26.04 2.27275L28.4962 0.635254L29.9836 2.90046L27.541 4.53796C26.1223 5.48869 24.9175 6.72487 24.0035 8.16753C23.0895 9.61019 22.4864 11.2276 22.2328 12.9165Z" fill="#4C5671" />
                                        </svg>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('cloudHosting.hostie_client_feedback_area.t11') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('cloudHosting.hostie_client_feedback_area.i12')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('cloudHosting.hostie_client_feedback_area.t13') }}</h6>
                                            <span>{{ cms('cloudHosting.hostie_client_feedback_area.t14') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single slider end -->
                        <!-- single slider -->
                        <div class="swiper-slide">
                            <div class="feedback-card">
                                <div class="feedback-card__border"></div>
                                <div class="feedback-card__single">
                                    <div class="quote-icon">
                                        <svg width="33" height="27" viewBox="0 0 33 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2328 12.9165H30.2702C30.994 12.9165 31.6882 13.204 32.2 13.7159C32.7118 14.2277 32.9993 14.9219 32.9993 15.6457V23.8332C32.9993 24.557 32.7118 25.2512 32.2 25.763C31.6882 26.2748 30.994 26.5623 30.2702 26.5623H22.0827C21.3589 26.5623 20.6647 26.2748 20.1529 25.763C19.6411 25.2512 19.3535 24.557 19.3535 23.8332V14.7587C19.3543 12.2879 19.9651 9.85559 21.1315 7.67749C22.2979 5.49939 23.9839 3.6429 26.04 2.27275L28.4962 0.635254L29.9836 2.90046L27.541 4.53796C26.1223 5.48869 24.9175 6.72487 24.0035 8.16753C23.0895 9.61019 22.4864 11.2276 22.2328 12.9165Z" fill="#4C5671" />
                                        </svg>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('cloudHosting.hostie_client_feedback_area.t15') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('cloudHosting.hostie_client_feedback_area.i16')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('cloudHosting.hostie_client_feedback_area.t17') }}</h6>
                                            <span>{{ cms('cloudHosting.hostie_client_feedback_area.t18') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single slider end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- HOSTIE CLIENT FEEDBACK AREA END -->

    <!-- SHARED HOSTING FAQ -->
    <div class="rts-hosting-faq section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title mb-0" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('cloudHosting.shared_hosting_faq.t1') }}</h2>
                    </div>
                    <div class="rts-faq__accordion">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('cloudHosting.shared_hosting_faq.t2') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('cloudHosting.shared_hosting_faq.t3') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('cloudHosting.shared_hosting_faq.t4') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('cloudHosting.shared_hosting_faq.t5') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('cloudHosting.shared_hosting_faq.t6') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('cloudHosting.shared_hosting_faq.t7') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('cloudHosting.shared_hosting_faq.t8') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('cloudHosting.shared_hosting_faq.t9') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="five">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('cloudHosting.shared_hosting_faq.t10') }}
                                    </h4>
                                </div>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('cloudHosting.shared_hosting_faq.t11') }}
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
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('cloudHosting.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('cloudHosting.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us rts-btn rts-btn-secondary">{{ cms('cloudHosting.hostie_cta.t3') }}</a>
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