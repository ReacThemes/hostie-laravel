@extends('Frontend.Layouts.app')
@section('title', cms('homeEight.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerSix')
    <!-- HEADER AREA END -->

    <!-- HERO BANNER ONE -->
    <section class="rts-hero cloud-banner">
        <div class="container">
            <div class="row align-items-end position-relative">
                <div class="col-lg-7">
                    <div class="rts-hero__content w-570">
                        <h6 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <img src="{{ cms_img(cms('homeEight.hero_banner_one.i1')) }}" alt="">
                            {{ cms('homeEight.hero_banner_one.t2') }}
                        </h6>
                        <h1 class="heading" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            {{ cms('homeEight.hero_banner_one.t3') }} <span>{{ cms('homeEight.hero_banner_one.t4') }}</span> {{ cms('homeEight.hero_banner_one.t5') }}
                        </h1>
                        <p class="rts-hero__content--description mt--10">
                            {{ cms('homeEight.hero_banner_one.t6') }}
                        </p>
                        <div class="hosting-feature sal-animate" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <div class="hosting-feature__single">
                                <div class="icon-image">
                                    <img src="{{ cms_img(cms('homeEight.hero_banner_one.i7')) }}" alt="">
                                </div>
                                <p class="feature-text">
                                    {{ cms('homeEight.hero_banner_one.t8') }}
                                </p>
                            </div>
                            <div class="hosting-feature__single">
                                <div class="icon-image">
                                    <img src="{{ cms_img(cms('homeEight.hero_banner_one.i9')) }}" alt="">
                                </div>
                                <p class="feature-text">
                                    {{ cms('homeEight.hero_banner_one.t10') }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HERO BANNER ONE END -->

    <!-- CLOUD FEATURE -->
    <section class="rts-cloud-feature section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-500">
                    <h2 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        {{ cms('homeEight.cloud_feature.t1') }}
                    </h2>
                </div>
            </div>
            <!-- feature single -->
            <div class="row g-30">
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('homeEight.cloud_feature.i2')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('homeEight.cloud_feature.t3') }}</h4>
                        <p class="description">
                            {{ cms('homeEight.cloud_feature.t4') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('homeEight.cloud_feature.i5')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('homeEight.cloud_feature.t6') }}</h4>
                        <p class="description">
                            {{ cms('homeEight.cloud_feature.t7') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('homeEight.cloud_feature.i8')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('homeEight.cloud_feature.t9') }}</h4>
                        <p class="description">
                            {{ cms('homeEight.cloud_feature.t10') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('homeEight.cloud_feature.i11')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('homeEight.cloud_feature.t12') }}</h4>
                        <p class="description">
                            {{ cms('homeEight.cloud_feature.t13') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('homeEight.cloud_feature.i14')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('homeEight.cloud_feature.t15') }}</h4>
                        <p class="description">
                            {{ cms('homeEight.cloud_feature.t16') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                    <div class="cloud-feature">
                        <div class="icon">
                            <img src="{{ cms_img(cms('homeEight.cloud_feature.i17')) }}" height="50" width="60" alt="">
                        </div>
                        <h4 class="title">{{ cms('homeEight.cloud_feature.t18') }}</h4>
                        <p class="description">
                            {{ cms('homeEight.cloud_feature.t19') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CLOUD FEATURE END -->

    <!-- PRICING PLAN START -->
    <div class="rts-pricing-plan section__padding cloud__pricing__bg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section  text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('homeEight.pricing_plan_start.t1') }}</h2>
                    <p class="rts-section__description w-450" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeEight.pricing_plan_start.t2') }}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="row justify-content-center" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                    <div class="col-lg-4 col-md-5">
                        <div class="rts-pricing-plan__tab plan__tab">
                            <div class="tab__button">
                                <div class="tab__button__item">
                                    <button class="tab__price active" data-tab="monthly">{{ cms('homeEight.pricing_plan_start.t3') }}</button>
                                    <button class="tab__price" data-tab="yearly">{{ cms('homeEight.pricing_plan_start.t4') }}</button>
                                </div>
                            </div>
                            <div class="discount">
                                <span class="line"><img src="{{ cms_img(cms('homeEight.pricing_plan_start.i5')) }}" height="20" width="85" alt=""></span>
                                <p>{{ cms('homeEight.pricing_plan_start.t6') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- PRICING PLAN -->
                <div class="price__content open" id="monthly" style="">
                    <div class="row g-30 monthly">
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan">
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('homeEight.pricing_plan.i1')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('homeEight.pricing_plan.t2') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('homeEight.pricing_plan.t3') }}</p>

                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('homeEight.pricing_plan.t4') }} <sub>{{ cms('homeEight.pricing_plan.t5') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('homeEight.pricing_plan.t6') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('homeEight.pricing_plan.t7') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t8') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t9') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t10') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t11') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t12') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t13') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t14') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t15') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t16') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan.t17') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t18') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t19') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t20') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t21') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan.t22') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('homeEight.pricing_plan.i23')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('homeEight.pricing_plan.t24') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('homeEight.pricing_plan.t25') }}</p>

                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('homeEight.pricing_plan.t26') }} <sub>{{ cms('homeEight.pricing_plan.t27') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('homeEight.pricing_plan.t28') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('homeEight.pricing_plan.t29') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t30') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t31') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t32') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t33') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t34') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t35') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t36') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t37') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t38') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan.t39') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t40') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t41') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t42') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t43') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan.t44') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('homeEight.pricing_plan.i45')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('homeEight.pricing_plan.t46') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('homeEight.pricing_plan.t47') }}</p>

                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('homeEight.pricing_plan.t48') }} <sub>{{ cms('homeEight.pricing_plan.t49') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('homeEight.pricing_plan.t50') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('homeEight.pricing_plan.t51') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t52') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t53') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t54') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t55') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t56') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t57') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t58') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t59') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t60') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan.t61') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t62') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t63') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t64') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan.t65') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan.t66') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('homeEight.pricing_plan.i67')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('homeEight.pricing_plan.t68') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('homeEight.pricing_plan.t69') }}</p>

                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('homeEight.pricing_plan.t70') }} <sub>{{ cms('homeEight.pricing_plan.t71') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('homeEight.pricing_plan.t72') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('homeEight.pricing_plan.t73') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t74') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t75') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t76') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t77') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t78') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t79') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t80') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t81') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t82') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan.t83') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t84') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t85') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t86') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan.t87') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan.t88') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                <div class="price__content" id="yearly" style="display: none;">
                    <div class="row g-30 yearly">
                        <!-- single card -->
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card-plan">
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('homeEight.pricing_plan_2.i1')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('homeEight.pricing_plan_2.t2') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('homeEight.pricing_plan_2.t3') }}</p>

                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('homeEight.pricing_plan_2.t4') }} <sub>{{ cms('homeEight.pricing_plan_2.t5') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('homeEight.pricing_plan_2.t6') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('homeEight.pricing_plan_2.t7') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t8') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t9') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t10') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t11') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t12') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t13') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t14') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t15') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t16') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan_2.t17') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t18') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t19') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t20') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t21') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan_2.t22') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('homeEight.pricing_plan_2.i23')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('homeEight.pricing_plan_2.t24') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('homeEight.pricing_plan_2.t25') }}</p>

                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('homeEight.pricing_plan_2.t26') }} <sub>{{ cms('homeEight.pricing_plan_2.t27') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('homeEight.pricing_plan_2.t28') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('homeEight.pricing_plan_2.t29') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t30') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t31') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t32') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t33') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t34') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t35') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t36') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t37') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t38') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan_2.t39') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t40') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t41') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t42') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t43') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan_2.t44') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                <div class="card-plan__package">
                                    <div class="icon">
                                        <img src="{{ cms_img(cms('homeEight.pricing_plan_2.i45')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('homeEight.pricing_plan_2.t46') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('homeEight.pricing_plan_2.t47') }}</p>

                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('homeEight.pricing_plan_2.t48') }} <sub>{{ cms('homeEight.pricing_plan_2.t49') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('homeEight.pricing_plan_2.t50') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('homeEight.pricing_plan_2.t51') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t52') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t53') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t54') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t55') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t56') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t57') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t58') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t59') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t60') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan_2.t61') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t62') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t63') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t64') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeEight.pricing_plan_2.t65') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan_2.t66') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
                                        <img src="{{ cms_img(cms('homeEight.pricing_plan_2.i67')) }}" height="30" width="30" alt="">
                                    </div>
                                    <h4 class="package__name">{{ cms('homeEight.pricing_plan_2.t68') }}</h4>
                                </div>
                                <p class="card-plan__desc">{{ cms('homeEight.pricing_plan_2.t69') }}</p>

                                <h5 class="card-plan__price">
                                    <sup>$</sup> {{ cms('homeEight.pricing_plan_2.t70') }} <sub>{{ cms('homeEight.pricing_plan_2.t71') }}</sub>
                                </h5>
                                <div class="card-plan__cartbtn">
                                    <a href="#">{{ cms('homeEight.pricing_plan_2.t72') }}</a>
                                </div>
                                <p class="card-plan__renew-price">
                                    {{ cms('homeEight.pricing_plan_2.t73') }}
                                </p>
                                <div class="card-plan__feature">
                                    <ul class="card-plan__feature--list">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t74') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t75') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t76') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t77') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t78') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t79') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                        </li>


                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t80') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t81') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t82') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan_2.t83') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                            </span>
                                        </li>
                                    </ul>
                                    <ul class="card-plan__feature--list more__feature">
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t84') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t85') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t86') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-item">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeEight.pricing_plan_2.t87') }}</span>
                                            <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                        </li>
                                        <li class="card-plan__feature--list-trigered">
                                            <span class="text">{{ cms('homeEight.pricing_plan_2.t88') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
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
            <div class="row justify-content-center">
                <div class="col-lg-5 col-xl-6 col-md-10">
                    <div class="support-feature-image">
                        <img src="{{ cms_img(cms('homeEight.support_feature.i1')) }}" width="645" height="477" alt="">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-7  col-md-10">
                    <div class="support-feature__content">
                        <h2 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('homeEight.support_feature.t2') }}
                        </h2>
                        <p class="description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('homeEight.support_feature.t3') }}
                        </p>
                        <div class="priority-content" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeEight.support_feature.i4')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('homeEight.support_feature.t5') }}</h5>
                                    <p class="mb-0">{{ cms('homeEight.support_feature.t6') }}</p>
                                </div>
                            </div>
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeEight.support_feature.i7')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('homeEight.support_feature.t8') }}</h5>
                                    <p class="mb-0">{{ cms('homeEight.support_feature.t9') }}</p>
                                </div>
                            </div>
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeEight.support_feature.i10')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('homeEight.support_feature.t11') }}</h5>
                                    <p class="mb-0">{{ cms('homeEight.support_feature.t12') }}</p>
                                </div>
                            </div>
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeEight.support_feature.i13')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('homeEight.support_feature.t14') }}</h5>
                                    <p class="mb-0">{{ cms('homeEight.support_feature.t15') }}</p>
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
    <div class="rts-client-feedback cloud__feedback">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section w-500 text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('homeEight.hostie_client_feedback_area.t1') }}</h2>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('homeEight.hostie_client_feedback_area.t2') }}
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
                                    <div class="feadback-card__single__rating">
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('homeEight.hostie_client_feedback_area.t3') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('homeEight.hostie_client_feedback_area.i4')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('homeEight.hostie_client_feedback_area.t5') }}</h6>
                                            <span>{{ cms('homeEight.hostie_client_feedback_area.t6') }}</span>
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
                                    <div class="feadback-card__single__rating">
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('homeEight.hostie_client_feedback_area.t7') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('homeEight.hostie_client_feedback_area.i8')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('homeEight.hostie_client_feedback_area.t9') }}</h6>
                                            <span>{{ cms('homeEight.hostie_client_feedback_area.t10') }}</span>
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
                                    <div class="feadback-card__single__rating">
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('homeEight.hostie_client_feedback_area.t11') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('homeEight.hostie_client_feedback_area.i12')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('homeEight.hostie_client_feedback_area.t13') }}</h6>
                                            <span>{{ cms('homeEight.hostie_client_feedback_area.t14') }}</span>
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
                                    <div class="feadback-card__single__rating">
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                    </div>
                                    <p class="feedback-card__single--text">{{ cms('homeEight.hostie_client_feedback_area.t15') }}</p>
                                    <div class="feedback-card__single--author">
                                        <div class="author">
                                            <img src="{{ cms_img(cms('homeEight.hostie_client_feedback_area.i16')) }}" height="50" width="50" alt="">
                                        </div>
                                        <div class="author__meta">
                                            <h6>{{ cms('homeEight.hostie_client_feedback_area.t17') }}</h6>
                                            <span>{{ cms('homeEight.hostie_client_feedback_area.t18') }}</span>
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


    <!-- SUPPORT FEATURE -->
    <div class="rts-support-feature section__padding cloud__feature">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-5 col-xl-6 col-md-10">
                    <div class="support-feature-image">
                        <img src="{{ cms_img(cms('homeEight.support_feature_2.i1')) }}" alt="">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-7 col-md-10">
                    <div class="support-feature__content">
                        <h2 class="title mw-100" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                            {{ cms('homeEight.support_feature_2.t2') }}
                        </h2>
                        <p class="description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('homeEight.support_feature_2.t3') }}
                        </p>
                        <div class="priority-content" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeEight.support_feature_2.i4')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('homeEight.support_feature_2.t5') }}</h5>
                                    <p class="mb-0">{{ cms('homeEight.support_feature_2.t6') }}</p>
                                </div>
                            </div>
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeEight.support_feature_2.i7')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('homeEight.support_feature_2.t8') }}</h5>
                                    <p class="mb-0">{{ cms('homeEight.support_feature_2.t9') }}</p>
                                </div>
                            </div>
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeEight.support_feature_2.i10')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('homeEight.support_feature_2.t11') }}</h5>
                                    <p class="mb-0">{{ cms('homeEight.support_feature_2.t12') }}</p>
                                </div>
                            </div>
                            <div class="single-priority">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeEight.support_feature_2.i13')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h5>{{ cms('homeEight.support_feature_2.t14') }}</h5>
                                    <p class="mb-0">{{ cms('homeEight.support_feature_2.t15') }}</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SUPPORT FEATURE END -->

    <!-- HOSTIE CTA -->
    <div class="rts-cta-two shared-page-bg">
        <div class="container">
            <div class="row">
                <div class="rts-cta-two__wrapper">
                    <div class="cta__shape"></div>
                    <div class="cta-content">
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('homeEight.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeEight.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us rts-btn rts-btn-secondary">{{ cms('homeEight.hostie_cta.t3') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- HOSTIE CTA END -->


    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerSix')
    <!-- FOOTER AREA END -->
@endsection