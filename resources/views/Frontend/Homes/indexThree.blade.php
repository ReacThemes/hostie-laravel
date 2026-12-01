@extends('Frontend.Layouts.app')
@section('title', cms('homeThree.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerTwo')
    <!-- HEADER AREA END -->

    <!-- HERO BANNER ONE -->
    <section class="rts-hero-three">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="rts-hero__content">
                        <h1>{{ cms('homeThree.hero_banner_one.t1') }}
                        </h1>
                        <p class="description">{{ cms('homeThree.hero_banner_one.t2') }}</p>
                        @php $wf = whmcs_search_form(); @endphp
                        <form action="{{ $wf['action'] }}" target="{{ $wf['target'] }}">
                            <div class="rts-hero__form-area">
                                <input type="hidden" name="domain" value="register">
                                <input type="hidden" name="a" value="add">
                                <input type="text" placeholder="{{ cms('homeThree.hero_banner_one.t3') }}" name="query" required>
                                <div class="select-button-area">
                                    <select name="domain_type" id="select" class="price__select">
                                        <option value=".com">{{ cms('homeThree.hero_banner_one.t4') }}</option>
                                        <option value=".net">{{ cms('homeThree.hero_banner_one.t5') }}</option>
                                        <option value=".love">{{ cms('homeThree.hero_banner_one.t6') }}</option>
                                        <option value=".pw">{{ cms('homeThree.hero_banner_one.t7') }}</option>
                                        <option value=".org">{{ cms('homeThree.hero_banner_one.t8') }}</option>
                                        <option value=".org">{{ cms('homeThree.hero_banner_one.t9') }}</option>
                                        <option value=".info">{{ cms('homeThree.hero_banner_one.t10') }}</option>
                                        <option value=".info">{{ cms('homeThree.hero_banner_one.t11') }}</option>
                                        <option value=".xyz">{{ cms('homeThree.hero_banner_one.t12') }}</option>
                                    </select>
                                    <button type="submit">{{ cms('homeThree.hero_banner_one.t13') }}</button>
                                </div>
                            </div>
                        </form>
                        <div class="banner-content-tag">
                            <p class="desc">{{ cms('homeThree.hero_banner_one.t14') }}</p>
                            <ul class="tag-list">
                                <li><span>{{ cms('homeThree.hero_banner_one.t15') }}</span><span>{{ cms('homeThree.hero_banner_one.t16') }}</span></li>
                                <li><span>{{ cms('homeThree.hero_banner_one.t17') }}</span><span>{{ cms('homeThree.hero_banner_one.t18') }}</span></li>
                                <li><span>{{ cms('homeThree.hero_banner_one.t19') }}</span><span>{{ cms('homeThree.hero_banner_one.t20') }}</span></li>
                                <li><span>{{ cms('homeThree.hero_banner_one.t21') }}</span><span>{{ cms('homeThree.hero_banner_one.t22') }}</span></li>
                                <li><span>{{ cms('homeThree.hero_banner_one.t23') }}</span><span>{{ cms('homeThree.hero_banner_one.t24') }}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-image-big">
            <img src="{{ cms_img(cms('homeThree.hero_banner_one.i25')) }}" alt="">
        </div>
        <div class="banner-shape-area">
            <img class="one" src="{{ cms_img(cms('homeThree.hero_banner_one.i26')) }}" alt="">
            <img class="two" src="{{ cms_img(cms('homeThree.hero_banner_one.i27')) }}" alt="">
            <img class="three" src="{{ cms_img(cms('homeThree.hero_banner_one.i28')) }}" alt="">
        </div>
    </section>
    <!-- HERO BANNER ONE END -->

    <!-- BRAND AREA -->
    <div class="rts-brand area-3 pt-100 pb-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="rts-brand__wrapper" data-sal="slide-down" data-sal-delay="700" data-sal-duration="800">
                        <div class="rts-brand__wrapper--text">
                            <h3>{{ cms('homeThree.brand_area.t1') }} <span>{{ cms('homeThree.brand_area.t2') }}</span> {{ cms('homeThree.brand_area.t3') }}</h3>
                            <div class="rts-brand__wrapper--text-review">
                                <div class="review">
                                    <div class="star">{{ cms('homeThree.brand_area.t4') }} <img src="{{ cms_img(cms('homeThree.brand_area.i5')) }}" alt=""></div>
                                </div>
                                <div class="review__company">
                                    {{ cms('homeThree.brand_area.t6') }} <img src="{{ cms_img(cms('homeThree.brand_area.i7')) }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="rts-brand__slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#"><img src="{{ cms_img(cms('homeThree.brand_area.i8')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#"><img src="{{ cms_img(cms('homeThree.brand_area.i9')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#"><img src="{{ cms_img(cms('homeThree.brand_area.i10')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#"><img src="{{ cms_img(cms('homeThree.brand_area.i11')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#"><img src="{{ cms_img(cms('homeThree.brand_area.i12')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#"><img src="{{ cms_img(cms('homeThree.brand_area.i13')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#"> <img src="{{ cms_img(cms('homeThree.brand_area.i14')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#"><img src="{{ cms_img(cms('homeThree.brand_area.i15')) }}" alt=""></a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="rts-brand__slider--single">
                                        <a href="#"><img src="{{ cms_img(cms('homeThree.brand_area.i16')) }}" alt=""></a>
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

    <!-- SERVICE AREA START -->
    <div class="rts-services-area area-3 pb-120" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
        <div class="container">
            <div class="section-inner">
                <div class="row  g-5">
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="service-wrapper">
                            <div class="icon">
                                <img src="{{ cms_img(cms('homeThree.service_area_start.i1')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('homeThree.service_area_start.t2') }}</h4>
                                <p class="desc">{{ cms('homeThree.service_area_start.t3') }}</p>
                                <a href="{{ cms_url(cms('homeThree.service_area_start.l4')) }}" class="view-more-btn">{{ cms('homeThree.service_area_start.t5') }} <i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                            <div class="wrapper-shape">
                                <img src="{{ cms_img(cms('homeThree.service_area_start.i6')) }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="service-wrapper">
                            <div class="icon">
                                <img src="{{ cms_img(cms('homeThree.service_area_start.i7')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('homeThree.service_area_start.t8') }}</h4>
                                <p class="desc">{{ cms('homeThree.service_area_start.t9') }}</p>
                                <a href="{{ cms_url(cms('homeThree.service_area_start.l10')) }}" class="view-more-btn">{{ cms('homeThree.service_area_start.t11') }} <i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                            <div class="wrapper-shape">
                                <img src="{{ cms_img(cms('homeThree.service_area_start.i12')) }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="service-wrapper">
                            <div class="icon">
                                <img src="{{ cms_img(cms('homeThree.service_area_start.i13')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('homeThree.service_area_start.t14') }}</h4>
                                <p class="desc">{{ cms('homeThree.service_area_start.t15') }}</p>
                                <a href="{{ cms_url(cms('homeThree.service_area_start.l16')) }}" class="view-more-btn">{{ cms('homeThree.service_area_start.t17') }} <i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                            <div class="wrapper-shape">
                                <img src="{{ cms_img(cms('homeThree.service_area_start.i18')) }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SERVICE AREA END-->


    <!-- PRICING PLAN -->
    <div class="rts-pricing-plan bg-white section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section  text-center">
                    <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('homeThree.pricing_plan.t1') }}</h2>
                    <p class="rts-section__description w-420" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeThree.pricing_plan.t2') }}
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="row justify-content-center" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                    <div class="col-lg-4 col-md-5">
                        <div class="rts-pricing-plan__tab color-primary">
                            <div class="tab__button">
                                <div class="tab__button__item">
                                    <button class="tab__btn active" data-tab="monthly">{{ cms('homeThree.pricing_plan.t3') }}</button>
                                    <button class="tab__btn" data-tab="yearly">{{ cms('homeThree.pricing_plan.t4') }}</button>
                                </div>
                            </div>
                            <div class="discount">
                                <span class="line"><img src="{{ cms_img(cms('homeThree.pricing_plan.i5')) }}" height="20" width="85" alt=""></span>
                                <p>{{ cms('homeThree.pricing_plan.t6') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- PRICING PLAN -->
                <div class="tab__content open" id="monthly">
                    <div class="row g-30 monthly">
                        <!-- single card -->
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="card-plan style-with-bg">
                                <div class="card-plan__content">
                                    <div class="card-plan__package">
                                        <div class="icon">
                                            <img src="{{ cms_img(cms('homeThree.pricing_plan_2.i1')) }}" height="30" width="30" alt="">
                                        </div>
                                        <h4 class="package__name">{{ cms('homeThree.pricing_plan_2.t2') }}</h4>
                                    </div>
                                    <p class="card-plan__desc">{{ cms('homeThree.pricing_plan_2.t3') }}</p>
                                    <h5 class="card-plan__price">
                                        <sup>$</sup> {{ cms('homeThree.pricing_plan_2.t4') }} <sub>{{ cms('homeThree.pricing_plan_2.t5') }}</sub>
                                    </h5>
                                    <div class="card-plan__cartbtn">
                                        <a href="#">{{ cms('homeThree.pricing_plan_2.t6') }}</a>
                                    </div>
                                    <p class="card-plan__renew-price">
                                        {{ cms('homeThree.pricing_plan_2.t7') }}
                                    </p>
                                    <div class="card-plan__feature">
                                        <ul class="card-plan__feature--list">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t8') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t9') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs." ><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t10') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t11') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t12') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t13') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                            </li>


                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t14') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t15') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t16') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_2.t17') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                                </span>
                                            </li>
                                        </ul>
                                        <ul class="card-plan__feature--list more__feature">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t18') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t19') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t20') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t21') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_2.t22') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                        <!-- single card -->
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="card-plan style-with-bg active">
                                <div class="card-plan__content">
                                    <div class="card-plan__package">
                                        <div class="icon">
                                            <img src="{{ cms_img(cms('homeThree.pricing_plan_2.i23')) }}" height="30" width="30" alt="">
                                        </div>
                                        <h4 class="package__name">{{ cms('homeThree.pricing_plan_2.t24') }}</h4>
                                    </div>
                                    <p class="card-plan__desc">{{ cms('homeThree.pricing_plan_2.t25') }}</p>
                                    <h5 class="card-plan__price">
                                        <sup>$</sup> {{ cms('homeThree.pricing_plan_2.t26') }} <sub>{{ cms('homeThree.pricing_plan_2.t27') }}</sub>
                                    </h5>
                                    <div class="card-plan__cartbtn">
                                        <a href="#">{{ cms('homeThree.pricing_plan_2.t28') }}</a>
                                    </div>
                                    <p class="card-plan__renew-price">
                                        {{ cms('homeThree.pricing_plan_2.t29') }}
                                    </p>
                                    <div class="card-plan__feature">
                                        <ul class="card-plan__feature--list">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t30') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t31') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t32') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t33') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t34') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t35') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                            </li>


                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t36') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t37') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t38') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_2.t39') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                                </span>
                                            </li>
                                        </ul>
                                        <ul class="card-plan__feature--list more__feature">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t40') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t41') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t42') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t43') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_2.t44') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                        <!-- single card -->
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="card-plan style-with-bg">
                                <div class="card-plan__content">
                                    <div class="card-plan__package">
                                        <div class="icon">
                                            <img src="{{ cms_img(cms('homeThree.pricing_plan_2.i45')) }}" height="30" width="30" alt="">
                                        </div>
                                        <h4 class="package__name">{{ cms('homeThree.pricing_plan_2.t46') }}</h4>
                                    </div>
                                    <p class="card-plan__desc">{{ cms('homeThree.pricing_plan_2.t47') }}</p>
                                    <h5 class="card-plan__price">
                                        <sup>$</sup> {{ cms('homeThree.pricing_plan_2.t48') }} <sub>{{ cms('homeThree.pricing_plan_2.t49') }}</sub>
                                    </h5>
                                    <div class="card-plan__cartbtn">
                                        <a href="#">{{ cms('homeThree.pricing_plan_2.t50') }}</a>
                                    </div>
                                    <p class="card-plan__renew-price">
                                        {{ cms('homeThree.pricing_plan_2.t51') }}
                                    </p>
                                    <div class="card-plan__feature">
                                        <ul class="card-plan__feature--list">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t52') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t53') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t54') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t55') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t56') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t57') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                            </li>


                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t58') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t59') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t60') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_2.t61') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                                </span>
                                            </li>
                                        </ul>
                                        <ul class="card-plan__feature--list more__feature">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t62') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t63') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_2.t64') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_2.t65') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_2.t66') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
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
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="card-plan style-with-bg">
                                <div class="card-plan__content">
                                    <div class="card-plan__package">
                                        <div class="icon">
                                            <img src="{{ cms_img(cms('homeThree.pricing_plan_3.i1')) }}" height="30" width="30" alt="">
                                        </div>
                                        <h4 class="package__name">{{ cms('homeThree.pricing_plan_3.t2') }}</h4>
                                    </div>
                                    <p class="card-plan__desc">{{ cms('homeThree.pricing_plan_3.t3') }}</p>

                                    <h5 class="card-plan__price">
                                        <sup>$</sup> {{ cms('homeThree.pricing_plan_3.t4') }} <sub>{{ cms('homeThree.pricing_plan_3.t5') }}</sub>
                                    </h5>
                                    <div class="card-plan__cartbtn">
                                        <a href="#">{{ cms('homeThree.pricing_plan_3.t6') }}</a>
                                    </div>
                                    <p class="card-plan__renew-price">
                                        {{ cms('homeThree.pricing_plan_3.t7') }}
                                    </p>
                                    <div class="card-plan__feature">
                                        <ul class="card-plan__feature--list">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t8') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t9') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t10') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t11') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t12') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t13') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                            </li>


                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t14') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t15') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t16') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_3.t17') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                                </span>
                                            </li>
                                        </ul>
                                        <ul class="card-plan__feature--list more__feature">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t18') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t19') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t20') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t21') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_3.t22') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                        <!-- single card -->
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="card-plan style-with-bg active">
                                <div class="card-plan__content">
                                    <div class="card-plan__package">
                                        <div class="icon">
                                            <img src="{{ cms_img(cms('homeThree.pricing_plan_3.i23')) }}" height="30" width="30" alt="">
                                        </div>
                                        <h4 class="package__name">{{ cms('homeThree.pricing_plan_3.t24') }}</h4>
                                    </div>
                                    <p class="card-plan__desc">{{ cms('homeThree.pricing_plan_3.t25') }}</p>
                                    <h5 class="card-plan__price">
                                        <sup>$</sup> {{ cms('homeThree.pricing_plan_3.t26') }} <sub>{{ cms('homeThree.pricing_plan_3.t27') }}</sub>
                                    </h5>
                                    <div class="card-plan__cartbtn">
                                        <a href="#">{{ cms('homeThree.pricing_plan_3.t28') }}</a>
                                    </div>
                                    <p class="card-plan__renew-price">
                                        {{ cms('homeThree.pricing_plan_3.t29') }}
                                    </p>
                                    <div class="card-plan__feature">
                                        <ul class="card-plan__feature--list">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t30') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t31') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t32') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t33') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t34') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t35') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                            </li>


                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t36') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t37') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t38') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_3.t39') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                                </span>
                                            </li>
                                        </ul>
                                        <ul class="card-plan__feature--list more__feature">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t40') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t41') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t42') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t43') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_3.t44') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                        <!-- single card -->
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="card-plan style-with-bg">
                                <div class="card-plan__content">
                                    <div class="card-plan__package">
                                        <div class="icon">
                                            <img src="{{ cms_img(cms('homeThree.pricing_plan_3.i45')) }}" height="30" width="30" alt="">
                                        </div>
                                        <h4 class="package__name">{{ cms('homeThree.pricing_plan_3.t46') }}</h4>
                                    </div>
                                    <p class="card-plan__desc">{{ cms('homeThree.pricing_plan_3.t47') }}</p>
                                    <h5 class="card-plan__price">
                                        <sup>$</sup> {{ cms('homeThree.pricing_plan_3.t48') }} <sub>{{ cms('homeThree.pricing_plan_3.t49') }}</sub>
                                    </h5>
                                    <div class="card-plan__cartbtn">
                                        <a href="#">{{ cms('homeThree.pricing_plan_3.t50') }}</a>
                                    </div>
                                    <p class="card-plan__renew-price">
                                        {{ cms('homeThree.pricing_plan_3.t51') }}
                                    </p>
                                    <div class="card-plan__feature">
                                        <ul class="card-plan__feature--list">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t52') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Explore, discover, and learn on our innovative and informative website."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t53') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Unlock superior online experiences with our standard performance solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t54') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides reliable 24/7 support for your hosting needs, ensuring assistance whenever you require help."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t55') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers complimentary email services, empowering your online communication with reliable and secure free email solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t56') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie provides unlimited bandwidth, ensuring seamless data transfer for your website's optimal performance and user experience."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t57') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Elevate your online presence with Hostie, offering unlimited bandwidth for your domain, ensuring optimal performance and seamless data flow."><i class="fa-light fa-circle-question"></i></span>
                                            </li>


                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t58') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t59') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t60') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_3.t61') }} <i class="fa-sharp fa-regular fa-chevron-down"></i>
                                                </span>
                                            </li>
                                        </ul>
                                        <ul class="card-plan__feature--list more__feature">
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t62') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie offers generous hosting with 100GB SSD storage, providing ample space for your data and ensuring high-performance storage solutions."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t63') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Secure your website with Hostie's unlimited free SSL certificates, ensuring encrypted and safe online transactions for your users."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-check"></i> {{ cms('homeThree.pricing_plan_3.t64') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Hostie guarantees 99% uptime, ensuring your website is consistently available and reliable for visitors around the clock."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-item">
                                                <span class="text"><i class="fa-regular fa-xmark"></i> {{ cms('homeThree.pricing_plan_3.t65') }}</span>
                                                <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Enhance your website's security with Hostie's Web Application Firewall, protecting against online threats and ensuring a safe online environment."><i class="fa-light fa-circle-question"></i></span>
                                            </li>
                                            <li class="card-plan__feature--list-trigered">
                                                <span class="text">{{ cms('homeThree.pricing_plan_3.t66') }} <i class="fa-sharp fa-regular fa-chevron-up"></i>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- single card end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- PRICING PLAN END -->

    <!-- SERVICE AREA START -->
    <div class="rts-services-area area-3 service-bg pt--120 pb-120">
        <div class="container">
            <div class="section-title-area text-center">
                <h2 class="section-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('homeThree.service_area_start_2.t1') }}</h2>
                <p class="desc" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeThree.service_area_start_2.t2') }}</p>
            </div>
            <div class="section-inner">
                <div class="row  g-5">
                    <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                        <div class="service-wrapper">
                            <div class="icon">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i3')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('homeThree.service_area_start_2.t4') }}</h4>
                                <p class="desc">{{ cms('homeThree.service_area_start_2.t5') }}</p>
                                <a href="{{ cms_url(cms('homeThree.service_area_start_2.l6')) }}" class="view-more-btn">{{ cms('homeThree.service_area_start_2.t7') }} <i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                            <div class="wrapper-shape">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i8')) }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                        <div class="service-wrapper">
                            <div class="icon">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i9')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('homeThree.service_area_start_2.t10') }}</h4>
                                <p class="desc">{{ cms('homeThree.service_area_start_2.t11') }}</p>
                                <a href="{{ cms_url(cms('homeThree.service_area_start_2.l12')) }}" class="view-more-btn">{{ cms('homeThree.service_area_start_2.t13') }} <i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                            <div class="wrapper-shape">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i14')) }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800">
                        <div class="service-wrapper">
                            <div class="icon">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i15')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('homeThree.service_area_start_2.t16') }}</h4>
                                <p class="desc">{{ cms('homeThree.service_area_start_2.t17') }}</p>
                                <a href="{{ cms_url(cms('homeThree.service_area_start_2.l18')) }}" class="view-more-btn">{{ cms('homeThree.service_area_start_2.t19') }} <i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                            <div class="wrapper-shape">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i20')) }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="700" data-sal-duration="800">
                        <div class="service-wrapper">
                            <div class="icon">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i21')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('homeThree.service_area_start_2.t22') }}</h4>
                                <p class="desc">{{ cms('homeThree.service_area_start_2.t23') }}</p>
                                <a href="{{ cms_url(cms('homeThree.service_area_start_2.l24')) }}" class="view-more-btn">{{ cms('homeThree.service_area_start_2.t25') }} <i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                            <div class="wrapper-shape">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i26')) }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="800" data-sal-duration="800">
                        <div class="service-wrapper">
                            <div class="icon">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i27')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('homeThree.service_area_start_2.t28') }}</h4>
                                <p class="desc">{{ cms('homeThree.service_area_start_2.t29') }}</p>
                                <a href="{{ cms_url(cms('homeThree.service_area_start_2.l30')) }}" class="view-more-btn">{{ cms('homeThree.service_area_start_2.t31') }} <i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                            <div class="wrapper-shape">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i32')) }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6" data-sal="slide-down" data-sal-delay="900" data-sal-duration="800">
                        <div class="service-wrapper">
                            <div class="icon">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i33')) }}" alt="">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ cms('homeThree.service_area_start_2.t34') }}</h4>
                                <p class="desc">{{ cms('homeThree.service_area_start_2.t35') }}</p>
                                <a href="{{ cms_url(cms('homeThree.service_area_start_2.l36')) }}" class="view-more-btn">{{ cms('homeThree.service_area_start_2.t37') }} <i class="fa-regular fa-arrow-right"></i></a>
                            </div>
                            <div class="wrapper-shape">
                                <img src="{{ cms_img(cms('homeThree.service_area_start_2.i38')) }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section-bottom-area" data-sal="slide-down" data-sal-delay="1000" data-sal-duration="800">
                    <h4 class="bottom-title">{{ cms('homeThree.service_area_start_2.t39') }} <a href="#">{{ cms('homeThree.service_area_start_2.t40') }}</a></h4>
                </div>
            </div>
        </div>
        <div class="service-shape-area">
            <img class="shape-one" src="{{ cms_img(cms('homeThree.service_area_start_2.i41')) }}" alt="">
            <img class="shape-two" src="{{ cms_img(cms('homeThree.service_area_start_2.i42')) }}" alt="">
        </div>
    </div>
    <!-- SERVICE AREA END-->

    <!-- FEATURE AREA START -->
    <div class="rts-feature-area pt--120 pb-120">
        <div class="container">
            <div class="section-title-btn-area">
                <div class="section-title-area text-start">
                    <h3 class="section-title font-40" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('homeThree.feature_area_start.t1') }}</h3>
                    <p class="desc" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeThree.feature_area_start.t2') }}</p>
                </div>
                <a href="#" class="title-btn rts-btn">{{ cms('homeThree.feature_area_start.t3') }}</a>
            </div>
            <div class="section-inner">
                <div class="feature-wrapper">
                    <div class="row g-5 mt--60 inner-separator">
                        <div class="col-lg-3 col-md-6 col-sm-6 mt--0 pt--50">
                            <div class="feature-wrapper text-center">
                                <div class="overlay"></div>
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeThree.feature_area_start.i4')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h4 class="title">{{ cms('homeThree.feature_area_start.t5') }}</h4>
                                    <p class="desc">{{ cms('homeThree.feature_area_start.t6') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 mt--0 pt--50">
                            <div class="feature-wrapper text-center">
                                <div class="overlay"></div>
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeThree.feature_area_start.i7')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h4 class="title">{{ cms('homeThree.feature_area_start.t8') }}</h4>
                                    <p class="desc">{{ cms('homeThree.feature_area_start.t9') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 mt--0 pt--50">
                            <div class="feature-wrapper text-center">
                                <div class="overlay"></div>
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeThree.feature_area_start.i10')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h4 class="title">{{ cms('homeThree.feature_area_start.t11') }}</h4>
                                    <p class="desc">{{ cms('homeThree.feature_area_start.t12') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 mt--0 pt--50">
                            <div class="feature-wrapper text-center">
                                <div class="overlay"></div>
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeThree.feature_area_start.i13')) }}" alt="">
                                </div>
                                <div class="content">
                                    <h4 class="title">{{ cms('homeThree.feature_area_start.t14') }}</h4>
                                    <p class="desc">{{ cms('homeThree.feature_area_start.t15') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FEATURE AREA END-->

    <!-- HOSTING FEATURE AREA START -->
    <div class="rts-hosting-feature-area pt--120 pb-120">
        <div class="container">
            <div class="section-inner">
                <div class="row g-5">
                    <div class="col-lg-6">
                        <div class="left-side-image">
                            <img src="{{ cms_img(cms('homeThree.hosting_feature_area_start.i1')) }}" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="right-side-content">
                            <div class="section-title-area text-start">
                                <h3 class="section-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('homeThree.hosting_feature_area_start.t2') }}</h3>
                                <p class="desc" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeThree.hosting_feature_area_start.t3') }}</p>
                            </div>
                            <ul class="feature-list">
                                <li class="one" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800"><i class="fa-solid fa-circle-check"></i>{{ cms('homeThree.hosting_feature_area_start.t4') }}</li>
                                <li class="two" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800"><i class="fa-solid fa-circle-check"></i>{{ cms('homeThree.hosting_feature_area_start.t5') }}</li>
                                <li class="three" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800"><i class="fa-solid fa-circle-check"></i>{{ cms('homeThree.hosting_feature_area_start.t6') }}</li>
                            </ul>
                            <a href="{{ cms_url(cms('homeThree.hosting_feature_area_start.l7')) }}" class="get-started-btn rts-btn" data-sal="slide-down" data-sal-delay="700" data-sal-duration="800">{{ cms('homeThree.hosting_feature_area_start.t8') }} <i class="fa-light fa-angle-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="feature-shape-area">
            <img class="one" src="{{ cms_img(cms('homeThree.hosting_feature_area_start.i9')) }}" alt="">
        </div>
    </div>
    <!-- HOSTING FEATURE AREA END-->

    <!-- TESTIMONIAL -->
    <section class="rts-testimonial area-3 section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="section-title-area w-500 text-center">
                    <h2 class="section-title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('homeThree.testimonial.t1') }}</h2>
                    <p class="desc" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('homeThree.testimonial.t2') }}
                    </p>
                </div>
            </div>
            <!-- testimonial -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-inner">
                        <div class="rts-testimonial__slider testimonial__slider--three">
                            <div class="swiper-wrapper">
                                <!-- single testimonial -->
                                <div class="swiper-slide">
                                    <div class="rts-testimonial__single">
                                        <div class="quote-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="33" height="27" viewBox="0 0 33 27" fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2333 12.9165H30.2707C30.9945 12.9165 31.6887 13.204 32.2005 13.7159C32.7123 14.2277 32.9998 14.9219 32.9998 15.6457V23.8332C32.9998 24.557 32.7123 25.2512 32.2005 25.763C31.6887 26.2748 30.9945 26.5623 30.2707 26.5623H22.0832C21.3594 26.5623 20.6652 26.2748 20.1534 25.763C19.6415 25.2512 19.354 24.557 19.354 23.8332V14.7587C19.3548 12.2879 19.9656 9.85559 21.132 7.67749C22.2984 5.49939 23.9844 3.6429 26.0405 2.27275L28.4967 0.635254L29.9841 2.90046L27.5415 4.53796C26.1228 5.48869 24.9179 6.72487 24.0039 8.16753C23.0899 9.61019 22.4869 11.2276 22.2333 12.9165Z" fill="#4C5671" />
                                            </svg>
                                        </div>
                                        <div class="content">
                                            <p>{{ cms('homeThree.testimonial.t3') }}</p>
                                        </div>
                                        <div class="author__meta">
                                            <div class="author__meta--image">
                                                <img src="{{ cms_img(cms('homeThree.testimonial.i4')) }}" alt="">
                                            </div>
                                            <div class="author__meta--details">
                                                <a href="#">{{ cms('homeThree.testimonial.t5') }}</a>
                                                <span>{{ cms('homeThree.testimonial.t6') }}</span>
                                            </div>
                                        </div>
                                        <div class="shape"><img src="{{ cms_img(cms('homeThree.testimonial.i7')) }}" alt=""></div>
                                    </div>
                                </div>
                                <!-- single testimonial end -->
                                <!-- single testimonial -->
                                <div class="swiper-slide">
                                    <div class="rts-testimonial__single">
                                        <div class="quote-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="33" height="27" viewBox="0 0 33 27" fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2333 12.9165H30.2707C30.9945 12.9165 31.6887 13.204 32.2005 13.7159C32.7123 14.2277 32.9998 14.9219 32.9998 15.6457V23.8332C32.9998 24.557 32.7123 25.2512 32.2005 25.763C31.6887 26.2748 30.9945 26.5623 30.2707 26.5623H22.0832C21.3594 26.5623 20.6652 26.2748 20.1534 25.763C19.6415 25.2512 19.354 24.557 19.354 23.8332V14.7587C19.3548 12.2879 19.9656 9.85559 21.132 7.67749C22.2984 5.49939 23.9844 3.6429 26.0405 2.27275L28.4967 0.635254L29.9841 2.90046L27.5415 4.53796C26.1228 5.48869 24.9179 6.72487 24.0039 8.16753C23.0899 9.61019 22.4869 11.2276 22.2333 12.9165Z" fill="#4C5671" />
                                            </svg>
                                        </div>
                                        <div class="content">
                                            <p>{{ cms('homeThree.testimonial.t8') }}</p>
                                        </div>
                                        <div class="author__meta">
                                            <div class="author__meta--image">
                                                <img src="{{ cms_img(cms('homeThree.testimonial.i9')) }}" alt="">
                                            </div>
                                            <div class="author__meta--details">
                                                <a href="#">{{ cms('homeThree.testimonial.t10') }}</a>
                                                <span>{{ cms('homeThree.testimonial.t11') }}</span>
                                            </div>
                                        </div>
                                        <div class="shape"><img src="{{ cms_img(cms('homeThree.testimonial.i12')) }}" alt=""></div>
                                    </div>
                                </div>
                                <!-- single testimonial end -->
                                <!-- single testimonial -->
                                <div class="swiper-slide">
                                    <div class="rts-testimonial__single">
                                        <div class="quote-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="33" height="27" viewBox="0 0 33 27" fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2333 12.9165H30.2707C30.9945 12.9165 31.6887 13.204 32.2005 13.7159C32.7123 14.2277 32.9998 14.9219 32.9998 15.6457V23.8332C32.9998 24.557 32.7123 25.2512 32.2005 25.763C31.6887 26.2748 30.9945 26.5623 30.2707 26.5623H22.0832C21.3594 26.5623 20.6652 26.2748 20.1534 25.763C19.6415 25.2512 19.354 24.557 19.354 23.8332V14.7587C19.3548 12.2879 19.9656 9.85559 21.132 7.67749C22.2984 5.49939 23.9844 3.6429 26.0405 2.27275L28.4967 0.635254L29.9841 2.90046L27.5415 4.53796C26.1228 5.48869 24.9179 6.72487 24.0039 8.16753C23.0899 9.61019 22.4869 11.2276 22.2333 12.9165Z" fill="#4C5671" />
                                            </svg>
                                        </div>
                                        <div class="content">
                                            <p>{{ cms('homeThree.testimonial.t13') }}</p>
                                        </div>
                                        <div class="author__meta">
                                            <div class="author__meta--image">
                                                <img src="{{ cms_img(cms('homeThree.testimonial.i14')) }}" alt="">
                                            </div>
                                            <div class="author__meta--details">
                                                <a href="#">{{ cms('homeThree.testimonial.t15') }}</a>
                                                <span>{{ cms('homeThree.testimonial.t16') }}</span>
                                            </div>
                                        </div>
                                        <div class="shape"><img src="{{ cms_img(cms('homeThree.testimonial.i17')) }}" alt=""></div>
                                    </div>
                                </div>
                                <!-- single testimonial end -->
                                <!-- single testimonial -->
                                <div class="swiper-slide">
                                    <div class="rts-testimonial__single">
                                        <div class="quote-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="33" height="27" viewBox="0 0 33 27" fill="none">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M3.12927 12.9165H11.1667C11.8905 12.9165 12.5847 13.204 13.0965 13.7159C13.6083 14.2277 13.8958 14.9219 13.8958 15.6457V23.8332C13.8958 24.557 13.6083 25.2512 13.0965 25.763C12.5847 26.2748 11.8905 26.5623 11.1667 26.5623H2.97917C2.25535 26.5623 1.56117 26.2748 1.04935 25.763C0.537536 25.2512 0.25 24.557 0.25 23.8332V14.7587C0.250828 12.2879 0.861546 9.85559 2.02796 7.67749C3.19437 5.49939 4.88041 3.6429 6.93646 2.27275L9.37906 0.635254L10.8801 2.90046L8.4375 4.53796C7.01878 5.48869 5.81394 6.72487 4.89994 8.16753C3.98594 9.61019 3.38288 11.2276 3.12927 12.9165ZM22.2333 12.9165H30.2707C30.9945 12.9165 31.6887 13.204 32.2005 13.7159C32.7123 14.2277 32.9998 14.9219 32.9998 15.6457V23.8332C32.9998 24.557 32.7123 25.2512 32.2005 25.763C31.6887 26.2748 30.9945 26.5623 30.2707 26.5623H22.0832C21.3594 26.5623 20.6652 26.2748 20.1534 25.763C19.6415 25.2512 19.354 24.557 19.354 23.8332V14.7587C19.3548 12.2879 19.9656 9.85559 21.132 7.67749C22.2984 5.49939 23.9844 3.6429 26.0405 2.27275L28.4967 0.635254L29.9841 2.90046L27.5415 4.53796C26.1228 5.48869 24.9179 6.72487 24.0039 8.16753C23.0899 9.61019 22.4869 11.2276 22.2333 12.9165Z" fill="#4C5671" />
                                            </svg>
                                        </div>
                                        <div class="content">
                                            <p>{{ cms('homeThree.testimonial.t18') }}</p>
                                        </div>
                                        <div class="author__meta">
                                            <div class="author__meta--image">
                                                <img src="{{ cms_img(cms('homeThree.testimonial.i19')) }}" alt="">
                                            </div>
                                            <div class="author__meta--details">
                                                <a href="#">{{ cms('homeThree.testimonial.t20') }}</a>
                                                <span>{{ cms('homeThree.testimonial.t21') }}</span>
                                            </div>
                                        </div>
                                        <div class="shape"><img src="{{ cms_img(cms('homeThree.testimonial.i22')) }}" alt=""></div>
                                    </div>
                                </div>
                                <!-- single testimonial end -->
                            </div>
                        </div>
                        <!-- pagination dot -->
                        <div class="swiper-pagination slider-center"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="testimonial-shape-area">
            <img class="one" src="{{ cms_img(cms('homeThree.testimonial.i23')) }}" alt="">
            <img class="two" src="{{ cms_img(cms('homeThree.testimonial.i24')) }}" alt="">
        </div>
    </section>
    <!-- TESTIMONIAL END -->

    <!-- BLOG START -->
    <section class="rts-blog-area pt--120 section-style-radius-blog">
        <div class="container">
            <div class="section-title-area text-center">
                <h3 class="section-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('homeThree.blog_start.t1') }}</h3>
                <p class="desc" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeThree.blog_start.t2') }}</p>
            </div>
            <div class="section-inner" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                <div class="row">
                    <div class="col-lg-6 col-md-10 mb-5">
                        <div class="blog-wrapper align-items-center wrapper-z-index">
                            <div class="image">
                                <img src="{{ cms_img(cms('homeThree.blog_start.i3')) }}" alt="">
                            </div>
                            <div class="content">
                                <p class="blog-meta">
                                    <span class="category">{{ cms('homeThree.blog_start.t4') }}</span>
                                    <span class="round"></span>
                                    <span class="date">{{ cms('homeThree.blog_start.t5') }}</span>
                                </p>
                                <h3 class="blog-title"><a href="{{ cms_url(cms('homeThree.blog_start.l6')) }}">{{ cms('homeThree.blog_start.t7') }}</a></h3>
                                <p class="desc">{{ cms('homeThree.blog_start.t8') }}</p>

                                <a href="{{ cms_url(cms('homeThree.blog_start.l9')) }}" class="read-more-btn">{{ cms('homeThree.blog_start.t10') }} <i class="fa-light fa-angle-right"></i></a>
                            </div>
                            <div class="blog-shape">
                                <img src="{{ cms_img(cms('homeThree.blog_start.i11')) }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-10">
                        <div class="blog-wrapper align-items-center">
                            <div class="image">
                                <img src="{{ cms_img(cms('homeThree.blog_start.i12')) }}" alt="">
                            </div>
                            <div class="content">
                                <p class="blog-meta">
                                    <span class="category">{{ cms('homeThree.blog_start.t13') }}</span>
                                    <span class="round"></span>
                                    <span class="date">{{ cms('homeThree.blog_start.t14') }}</span>
                                </p>
                                <h3 class="blog-title"><a href="{{ cms_url(cms('homeThree.blog_start.l15')) }}">{{ cms('homeThree.blog_start.t16') }}</a></h3>
                                <p class="desc">{{ cms('homeThree.blog_start.t17') }}</p>

                                <a href="{{ cms_url(cms('homeThree.blog_start.l18')) }}" class="read-more-btn">{{ cms('homeThree.blog_start.t19') }} <i class="fa-light fa-angle-right"></i></a>
                            </div>
                            <div class="blog-shape">
                                <img src="{{ cms_img(cms('homeThree.blog_start.i20')) }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="blog-shape-area">
            <img class="one" src="{{ cms_img(cms('homeThree.blog_start.i21')) }}" alt="">
        </div>
        <!-- FAQ -->
        <div class="rts-faq pt--120">
            <div class="container">
                <div class="row gy-40 justify-content-md-center">
                    <div class="col-lg-5 col-md-10">
                        <div class="rts-faq__first" data-sal="slide-right" data-sal-delay="500" data-sal-duration="800">
                            <h3 class="title">{{ cms('homeThree.faq.t1') }}</h3>
                            <p>{{ cms('homeThree.faq.t2') }}</p>
                            <img src="{{ cms_img(cms('homeThree.faq.i3')) }}" alt="faq">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-10 offset-lg-1">
                        <div class="rts-faq__accordion" data-sal="slide-left" data-sal-delay="600" data-sal-duration="800">
                            <div class="accordion accordion-flush" id="rts-accordion">
                                <div class="accordion-item active">
                                    <div class="accordion-header" id="first">
                                        <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                            {{ cms('homeThree.faq.t4') }}
                                        </h4>
                                    </div>
                                    <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                        <div class="accordion-body">
                                            {{ cms('homeThree.faq.t5') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header" id="two">
                                        <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                            {{ cms('homeThree.faq.t6') }}
                                        </h4>
                                    </div>
                                    <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                        <div class="accordion-body">
                                            {{ cms('homeThree.faq.t7') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <div class="accordion-header" id="three">
                                        <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                            {{ cms('homeThree.faq.t8') }}
                                        </h4>
                                    </div>
                                    <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                        <div class="accordion-body">
                                            {{ cms('homeThree.faq.t9') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <div class="accordion-header" id="four">
                                        <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                            {{ cms('homeThree.faq.t10') }}
                                        </h4>
                                    </div>
                                    <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                        <div class="accordion-body">
                                            {{ cms('homeThree.faq.t11') }}
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- FAQ END -->
    </section>
    <!-- BLOG END -->

    <!-- CTA AREA -->
    <div class="rts-cta home-three">
        <div class="container">
            <div class="row">
                <div class="rts-cta__wrapper align-items-center">
                    <div class="rts-cta__left">
                        <h3 class="cta__title">{{ cms('homeThree.cta_area.t1') }}</h3>
                    </div>
                    <div class="rts-cta__right">
                        <a href="{{ cms_url(cms('homeThree.cta_area.l2')) }}" class="rts-btn">{{ cms('homeThree.cta_area.t3') }} <i class="fa-solid fa-chevron-right"></i></a>
                    </div>
                    <div class="cta-shape-area">
                        <img src="{{ cms_img(cms('homeThree.cta_area.i4')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CTA AREA END  -->

    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerTwo')
    <!-- FOOTER AREA END -->
@endsection