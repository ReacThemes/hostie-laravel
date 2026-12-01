@extends('Frontend.Layouts.app')
@section('title', cms('homeSeven.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerFive')
    <!-- HEADER AREA END -->

    <!-- HERO BANNER ONE -->
    <section class="rts-hero game-banner">
        <div class="container">
            <div class="row align-items-end position-relative">
                <div class="col-lg-7">
                    <div class="rts-hero__content w-750">
                        <h6 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <img src="{{ cms_img(cms('homeSeven.hero_banner_one.i1')) }}" alt="">
                            {{ cms('homeSeven.hero_banner_one.t2') }}
                        </h6>
                        <h1 class="heading" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeSeven.hero_banner_one.t3') }} <img src="{{ cms_img(cms('homeSeven.hero_banner_one.i4')) }}" alt="">
                        </h1>

                        <div class="rts-hero-two__content--btn sal-animate" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <a href="{{ cms_url(cms('homeSeven.hero_banner_one.l5')) }}" class="rts-btn btn__long secondary__bg secondary__color">
                                {{ cms('homeSeven.hero_banner_one.t6') }}

                            </a>
                            <a href="{{ cms_url(cms('homeSeven.hero_banner_one.l7')) }}" class="rts-btn btn__long border__white white__color">
                                {{ cms('homeSeven.hero_banner_one.t8') }}
                            </a>
                        </div>

                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="rts-hero__images position-relative">
                        <div class="rts-hero-main">
                            <div class="image-main ">
                                <img class="main top-bottom2" src="{{ cms_img(cms('homeSeven.hero_banner_one.i9')) }}" alt="">
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HERO BANNER ONE END -->

    <!-- popular game server -->
    <div class="popular-game section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section text-center">
                    <div class="rts-section__two">
                        <h2 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('homeSeven.hero_banner_one.t10') }}</h2>
                        <p class="rts-section-description" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('homeSeven.hero_banner_one.t11') }}
                        </p>

                    </div>
                </div>
            </div>
            <div class="row g-5">
                <!-- single server -->
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single__server">
                        <div class="single__server--content">
                            <div class="single__server--content__icon">
                                <img src="{{ cms_img(cms('homeSeven.hero_banner_one.i12')) }}" width="73" height="73" alt="">
                            </div>
                            <h4 class="single__server--content__link">
                                <a href="#">{{ cms('homeSeven.hero_banner_one.t13') }}</a>
                            </h4>
                            <p class="single__server--content__description">
                                {{ cms('homeSeven.hero_banner_one.t14') }}
                            </p>
                        </div>
                    </div>
                </div>
                <!-- single server end -->
                <!-- single server -->
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single__server">
                        <div class="single__server--content">
                            <div class="single__server--content__icon">
                                <img src="{{ cms_img(cms('homeSeven.hero_banner_one.i15')) }}" width="73" height="73" alt="">
                            </div>
                            <h4 class="single__server--content__link">
                                <a href="#">{{ cms('homeSeven.hero_banner_one.t16') }}</a>
                            </h4>
                            <p class="single__server--content__description">
                                {{ cms('homeSeven.hero_banner_one.t17') }}
                            </p>
                        </div>
                    </div>
                </div>
                <!-- single server end -->
                <!-- single server -->
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single__server">
                        <div class="single__server--content">
                            <div class="single__server--content__icon">
                                <img src="{{ cms_img(cms('homeSeven.hero_banner_one.i18')) }}" width="73" height="73" alt="">
                            </div>
                            <h4 class="single__server--content__link">
                                <a href="#">{{ cms('homeSeven.hero_banner_one.t19') }}</a>
                            </h4>
                            <p class="single__server--content__description">
                                {{ cms('homeSeven.hero_banner_one.t20') }}
                            </p>
                        </div>
                    </div>
                </div>
                <!-- single server end -->
            </div>
        </div>
    </div>
    <!-- popular game server end -->

    <!-- game banner -->
    <div class="game-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="game__banner__content" style="background-image: url({{ cms_img(cms('homeSeven.hero_banner_one.i21')) }});">
                        <div class="game__banner__content__box">
                            <div class="game__banner__content__box--purchase">
                                <span><img src="{{ cms_img(cms('homeSeven.hero_banner_one.i22')) }}" alt=""></span>{{ cms('homeSeven.hero_banner_one.t23') }}
                            </div>
                            <h2 class="game__banner__content__box--title">
                                {{ cms('homeSeven.hero_banner_one.t24') }}
                            </h2>
                            <p class="game__banner__content__box--description">
                                {{ cms('homeSeven.hero_banner_one.t25') }}
                            </p>
                            <div class="game__banner__content__box--button">
                                <a href="{{ cms_url(cms('homeSeven.hero_banner_one.l26')) }}" class="primary__btn ">{{ cms('homeSeven.hero_banner_one.t27') }}</a>
                            </div>
                        </div>
                        <div class="game__banner__content__image">
                            <img src="{{ cms_img(cms('homeSeven.hero_banner_one.i28')) }}" alt="banner__image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- game banner end -->

    <!-- feature -->
    <div class="rts-feature section__padding">
        <div class="container">
            <div class="row justify-content-md-center g-5">
                <div class="col-lg-7 col-md-10">
                    <div class="feature__image">
                        <img src="{{ cms_img(cms('homeSeven.hero_banner_one.i29')) }}" alt="">
                    </div>
                </div>
                <div class="col-lg-5 col-md-10">
                    <div class="feature__content__box">
                        <h3 class="feature__content__box--title">
                            {{ cms('homeSeven.hero_banner_one.t30') }}
                        </h3>
                        <div class="feature__content__box__list">

                            <div class="feature__content__box__list__single">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeSeven.hero_banner_one.i31')) }}" alt="">
                                </div>
                                <h4 class="content">
                                    {{ cms('homeSeven.hero_banner_one.t32') }}
                                </h4>
                            </div>
                            <div class="feature__content__box__list__single">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeSeven.hero_banner_one.i33')) }}" alt="">
                                </div>
                                <h4 class="content">
                                    {{ cms('homeSeven.hero_banner_one.t34') }}
                                </h4>
                            </div>
                            <div class="feature__content__box__list__single">
                                <div class="icon">
                                    <img src="{{ cms_img(cms('homeSeven.hero_banner_one.i35')) }}" alt="">
                                </div>
                                <h4 class="content">
                                    {{ cms('homeSeven.hero_banner_one.t36') }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- feature end -->

    <!-- PRICING PLAN -->
    <div class="rts-pricing-plan game-pricing">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('homeSeven.pricing_plan.t1') }} <br>
                            {{ cms('homeSeven.pricing_plan.t2') }}</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-4 col-lg-4 col-md-5">
                    <div class="rts-pricing-plan__tab">
                        <div class="tab__button">
                            <div class="tab__button__item">
                                <button class="active tab__btn" data-tab="monthly">{{ cms('homeSeven.pricing_plan.t3') }}</button>
                                <button class="tab__btn" data-tab="yearly">{{ cms('homeSeven.pricing_plan.t4') }}</button>
                            </div>
                        </div>
                        <div class="discount">
                            <span class="line">
                                <img src="{{ cms_img(cms('homeSeven.pricing_plan.i5')) }}" height="20" width="85" alt=""></span>
                            <p>{{ cms('homeSeven.pricing_plan.t6') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- PRICING PLAN -->
            <div class="tab__content open" id="monthly">
                <div class="row monthly g-30">
                    <!-- single pricing plan -->
                    <div class="col-lg-4 col-md-6">
                        <div class="single-plan">
                            <div class="single-plan__content">
                                <div class="plan-icon">
                                    <svg width="40" height="39" viewBox="0 0 40 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M36.5877 20.7647L37.5973 16.9971C38.7756 12.5992 39.3648 10.4002 38.9211 8.49722C38.5709 6.99464 37.7828 5.6297 36.6567 4.57499C35.2305 3.23924 33.0314 2.65003 28.6336 1.4716C24.2357 0.293177 22.0366 -0.296027 20.1337 0.14769C18.6311 0.498029 17.2661 1.28608 16.2115 2.41218C15.0678 3.63324 14.4714 5.42081 13.5839 8.66997C13.4349 9.21563 13.2775 9.80292 13.1081 10.4352L12.0986 14.2028C10.9201 18.6007 10.3309 20.7996 10.7746 22.7027C11.125 24.2053 11.913 25.5703 13.0391 26.625C14.4653 27.9607 16.6643 28.5498 21.0623 29.7284C25.0263 30.7905 27.2037 31.374 28.9884 31.1538C29.1838 31.1298 29.3743 31.0961 29.5621 31.0522C31.0646 30.7019 32.4296 29.9138 33.4843 28.7878C34.82 27.3616 35.4093 25.1627 36.5877 20.7647Z" fill="url(#paint0_linear_193_834)" />

                                        <path d="M2.34746 24.7972L3.35698 28.5649C4.53541 32.9628 5.12461 35.1617 6.46036 36.5879C7.51507 37.714 8.88002 38.5021 10.3826 38.8523C12.2856 39.296 14.4845 38.7069 18.8825 37.5285C23.2803 36.35 25.4794 35.7608 26.9056 34.4251C27.024 34.3141 27.1385 34.1999 27.2494 34.0825C26.5977 34.0277 25.9402 33.9227 25.2721 33.7899C23.9145 33.52 22.3015 33.0878 20.3938 32.5767L20.1371 32.5078C18.0615 31.9516 16.3272 31.4861 14.9424 30.9859C13.4862 30.4597 12.163 29.8113 11.0395 28.7589C9.49107 27.3087 8.40752 25.4318 7.92577 23.3659C7.57621 21.8666 7.67614 20.3965 7.94868 18.8722C8.20986 17.4117 8.67893 15.6613 9.24091 13.5641L10.3198 9.53784C6.57424 10.5468 4.60277 11.1438 3.28804 12.3752C2.16193 13.4299 1.37388 14.7948 1.02354 16.2973C0.579827 18.2003 1.16903 20.3992 2.34746 24.7972Z" fill="url(#paint1_linear_193_834)" />

                                        <defs>
                                            <linearGradient id="paint0_linear_193_834" x1="19.9725" y1="-1.61164e-06" x2="19.9725" y2="39.0008" gradientUnits="userSpaceOnUse">
                                                <stop offset="10%" stop-color="#FBB231" />
                                                <stop offset="1" stop-color="#FFC107" />
                                            </linearGradient>
                                            <linearGradient id="paint1_linear_193_834" x1="19.9725" y1="-6.84369e-06" x2="19.9725" y2="39.0008" gradientUnits="userSpaceOnUse">
                                                <stop offset="10%" stop-color="#FBB231" />
                                                <stop offset="1" stop-color="#FFC107" />
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                </div>
                                <h4 class="plan-title">{{ cms('homeSeven.pricing_plan_2.t1') }}</h4>
                                <p class="description">{{ cms('homeSeven.pricing_plan_2.t2') }}</p>
                                <div class="border-separator"></div>
                                <div class="plan-feature">
                                    <ul class="plan-feature__list">
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span>
                                            {{ cms('homeSeven.pricing_plan_2.t3') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t4') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t5') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-xmark"></i> </span> {{ cms('homeSeven.pricing_plan_2.t6') }}
                                        </li>
                                    </ul>
                                </div>
                                <button class="buy__plan btn__two">
                                    {{ cms('homeSeven.pricing_plan_2.t7') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- single pricing end -->
                    <!-- single pricing plan -->
                    <div class="col-lg-4 col-md-6">
                        <div class="single-plan active">
                            <div class="single-plan__content">
                                <div class="plan-icon">
                                    <svg width="43" height="39" viewBox="0 0 43 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M29.6658 15.2435L25.4688 7.55024H29.18L37.8846 15.2435H29.6658ZM12.822 7.55024H9.11078L0.41414 15.2435H8.63296L12.822 7.55024ZM27.85 15.2435L23.653 7.55024H14.6378L10.4487 15.2435H27.85ZM10.2735 16.8363L19.0897 39L28.0093 16.8363H10.2735ZM0 16.8363L16.5332 36.8656L8.56127 16.8363H0ZM29.7295 16.8363L21.7655 36.6108L38.2828 16.8363H29.7295ZM2.64439 3.78909H4.04469V5.18939C4.04469 5.40061 4.1286 5.60317 4.27795 5.75253C4.4273 5.90188 4.62987 5.98579 4.84109 5.98579C5.05231 5.98579 5.25487 5.90188 5.40423 5.75253C5.55358 5.60317 5.63749 5.40061 5.63749 5.18939V3.78909H7.0374C7.24862 3.78909 7.45118 3.70518 7.60054 3.55583C7.74989 3.40647 7.8338 3.20391 7.8338 2.99269C7.8338 2.78147 7.74989 2.5789 7.60054 2.42955C7.45118 2.2802 7.24862 2.19629 7.0374 2.19629H5.63749V0.796399C5.63749 0.585181 5.55358 0.382614 5.40423 0.23326C5.25487 0.0839063 5.05231 0 4.84109 0C4.62987 0 4.4273 0.0839063 4.27795 0.23326C4.1286 0.382614 4.04469 0.585181 4.04469 0.796399V2.19631H2.64439C2.43595 2.20051 2.23747 2.28626 2.09154 2.43516C1.94562 2.58405 1.86388 2.78422 1.86388 2.9927C1.86388 3.20118 1.94562 3.40135 2.09154 3.55024C2.23747 3.69914 2.43595 3.78489 2.64439 3.78909ZM41.3171 24.7136H39.9172V23.3133C39.9165 23.1025 39.8323 22.9005 39.683 22.7517C39.5338 22.6029 39.3316 22.5193 39.1208 22.5193C38.91 22.5193 38.7078 22.6029 38.5585 22.7517C38.4092 22.9005 38.325 23.1025 38.3244 23.3133V24.7136H36.9237C36.8189 24.7132 36.7151 24.7336 36.6182 24.7735C36.5212 24.8134 36.4332 24.872 36.359 24.946C36.2847 25.0199 36.2259 25.1078 36.1857 25.2046C36.1455 25.3014 36.1248 25.4052 36.1248 25.51C36.1248 25.6147 36.1455 25.7185 36.1857 25.8153C36.2259 25.9121 36.2847 26 36.359 26.074C36.4332 26.1479 36.5212 26.2066 36.6182 26.2464C36.7151 26.2863 36.8189 26.3067 36.9237 26.3064H38.3244V27.7063C38.324 27.8111 38.3444 27.9149 38.3843 28.0118C38.4242 28.1087 38.4828 28.1968 38.5568 28.271C38.6307 28.3452 38.7187 28.4041 38.8154 28.4443C38.9122 28.4844 39.016 28.5051 39.1208 28.5051C39.2256 28.5051 39.3293 28.4844 39.4261 28.4443C39.5229 28.4041 39.6108 28.3452 39.6848 28.271C39.7588 28.1968 39.8174 28.1087 39.8572 28.0118C39.8971 27.9149 39.9175 27.8111 39.9172 27.7063V26.3064H41.3171C41.5256 26.3023 41.7242 26.2165 41.8702 26.0676C42.0162 25.9187 42.098 25.7185 42.098 25.51C42.098 25.3014 42.0162 25.1012 41.8702 24.9523C41.7242 24.8034 41.5256 24.7177 41.3171 24.7136Z" fill="url(#paint0_linear_195_837)" />
                                        <defs>
                                            <linearGradient id="paint0_linear_195_837" x1="0" y1="19.5" x2="42.0981" y2="19.5" gradientUnits="userSpaceOnUse">
                                                <stop offset="10%" stop-color="#FBB231" />
                                                <stop offset="1" stop-color="#FFC107" />
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                </div>
                                <h4 class="plan-title">{{ cms('homeSeven.pricing_plan_2.t8') }}</h4>
                                <p class="description">{{ cms('homeSeven.pricing_plan_2.t9') }}</p>
                                <div class="border-separator"></div>
                                <div class="plan-feature">
                                    <ul class="plan-feature__list">
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span>
                                            {{ cms('homeSeven.pricing_plan_2.t10') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t11') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t12') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t13') }}
                                        </li>
                                    </ul>
                                </div>
                                <button class="buy__plan btn__two">
                                    {{ cms('homeSeven.pricing_plan_2.t14') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- single pricing end -->
                    <!-- single pricing plan -->
                    <div class="col-lg-4 col-md-6">
                        <div class="single-plan">
                            <div class="single-plan__content">
                                <div class="plan-icon">
                                    <svg width="31" height="39" viewBox="0 0 31 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M18.3567 7.52352C16.5762 6.55271 14.4246 6.55271 12.6443 7.52352L3.10995 12.7224C1.19287 13.7677 0 15.7768 0 17.9605V27.78C0 29.9636 1.19287 31.9728 3.10995 33.018L12.6443 38.2169C14.4246 39.1876 16.5762 39.1876 18.3567 38.2169L27.891 33.018C29.8081 31.9728 31.001 29.9636 31.001 27.78V17.9605C31.001 15.7768 29.8081 13.7677 27.891 12.7224L18.3567 7.52352ZM15.5009 16.9041C14.9359 16.9041 14.5581 17.5818 13.8023 18.9375L13.6069 19.2883C13.3923 19.6736 13.2849 19.8661 13.1174 19.9931C12.95 20.1202 12.7416 20.1676 12.3245 20.2618L11.9449 20.3477C10.4773 20.6798 9.74359 20.8457 9.56902 21.4071C9.39445 21.9685 9.89466 22.5534 10.8951 23.7234L11.1539 24.0261C11.4382 24.3584 11.5803 24.5246 11.6444 24.7303C11.7082 24.9359 11.6867 25.1576 11.6438 25.6013L11.6046 26.005C11.4534 27.566 11.3778 28.3463 11.8347 28.6934C12.2919 29.0402 12.9788 28.724 14.3528 28.0914L14.7082 27.9277C15.0988 27.7479 15.2939 27.6581 15.5009 27.6581C15.7079 27.6581 15.903 27.7479 16.2936 27.9277L16.649 28.0914C18.023 28.724 18.7099 29.0402 19.1671 28.6934C19.6241 28.3463 19.5483 27.566 19.3972 26.005L19.358 25.6013C19.3151 25.1576 19.2936 24.9359 19.3574 24.7303C19.4215 24.5246 19.5637 24.3584 19.8478 24.0261L20.1068 23.7234C21.1071 22.5534 21.6075 21.9685 21.4328 21.4071C21.2582 20.8457 20.5244 20.6798 19.0569 20.3477L18.6773 20.2618C18.2603 20.1676 18.0518 20.1202 17.8844 19.9931C17.7169 19.8661 17.6095 19.6736 17.395 19.2883L17.1995 18.9375C16.4438 17.5818 16.0659 16.9041 15.5009 16.9041Z" fill="url(#paint0_linear_197_962)" />
                                        <path d="M13.5122 0H17.4897C21.2396 0 23.1146 -1.18537e-07 24.2795 1.16497C25.4445 2.32992 25.4445 4.2049 25.4445 7.95486V7.9906L19.7848 4.90449C17.1142 3.44831 13.8869 3.44829 11.2163 4.90449L5.55737 7.99016V7.95486C5.55737 4.2049 5.55737 2.32992 6.72234 1.16497C7.88729 -1.18537e-07 9.76227 0 13.5122 0Z" fill="url(#paint1_linear_197_962)" />
                                        <defs>
                                            <linearGradient id="paint0_linear_197_962" x1="15.5009" y1="-1.1999e-05" x2="15.5009" y2="38.945" gradientUnits="userSpaceOnUse">
                                                <stop offset="10%" stop-color="#FBB231" />
                                                <stop offset="1" stop-color="#FFC107" />
                                            </linearGradient>
                                            <linearGradient id="paint1_linear_197_962" x1="15.501" y1="0" x2="15.501" y2="38.945" gradientUnits="userSpaceOnUse">
                                                <stop offset="10%" stop-color="#FBB231" />
                                                <stop offset="1" stop-color="#FFC107" />
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                </div>
                                <h4 class="plan-title">{{ cms('homeSeven.pricing_plan_2.t15') }}</h4>
                                <p class="description">{{ cms('homeSeven.pricing_plan_2.t16') }}</p>
                                <div class="border-separator"></div>
                                <div class="plan-feature">
                                    <ul class="plan-feature__list">
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span>
                                            {{ cms('homeSeven.pricing_plan_2.t17') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t18') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t19') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t20') }}
                                        </li>
                                    </ul>
                                </div>
                                <button class="buy__plan btn__two">
                                    {{ cms('homeSeven.pricing_plan_2.t21') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- single pricing end -->
                </div>
            </div>
            <div class="tab__content" id="yearly">
                <div class="row yearly g-30">
                    <!-- single pricing plan -->
                    <div class="col-lg-4 col-md-6">
                        <div class="single-plan">
                            <div class="single-plan__content">
                                <div class="plan-icon">
                                    <svg width="40" height="39" viewBox="0 0 40 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M36.5877 20.7647L37.5973 16.9971C38.7756 12.5992 39.3648 10.4002 38.9211 8.49722C38.5709 6.99464 37.7828 5.6297 36.6567 4.57499C35.2305 3.23924 33.0314 2.65003 28.6336 1.4716C24.2357 0.293177 22.0366 -0.296027 20.1337 0.14769C18.6311 0.498029 17.2661 1.28608 16.2115 2.41218C15.0678 3.63324 14.4714 5.42081 13.5839 8.66997C13.4349 9.21563 13.2775 9.80292 13.1081 10.4352L12.0986 14.2028C10.9201 18.6007 10.3309 20.7996 10.7746 22.7027C11.125 24.2053 11.913 25.5703 13.0391 26.625C14.4653 27.9607 16.6643 28.5498 21.0623 29.7284C25.0263 30.7905 27.2037 31.374 28.9884 31.1538C29.1838 31.1298 29.3743 31.0961 29.5621 31.0522C31.0646 30.7019 32.4296 29.9138 33.4843 28.7878C34.82 27.3616 35.4093 25.1627 36.5877 20.7647Z" fill="url(#paint0_linear_193_835)" />

                                        <path d="M2.34746 24.7972L3.35698 28.5649C4.53541 32.9628 5.12461 35.1617 6.46036 36.5879C7.51507 37.714 8.88002 38.5021 10.3826 38.8523C12.2856 39.296 14.4845 38.7069 18.8825 37.5285C23.2803 36.35 25.4794 35.7608 26.9056 34.4251C27.024 34.3141 27.1385 34.1999 27.2494 34.0825C26.5977 34.0277 25.9402 33.9227 25.2721 33.7899C23.9145 33.52 22.3015 33.0878 20.3938 32.5767L20.1371 32.5078C18.0615 31.9516 16.3272 31.4861 14.9424 30.9859C13.4862 30.4597 12.163 29.8113 11.0395 28.7589C9.49107 27.3087 8.40752 25.4318 7.92577 23.3659C7.57621 21.8666 7.67614 20.3965 7.94868 18.8722C8.20986 17.4117 8.67893 15.6613 9.24091 13.5641L10.3198 9.53784C6.57424 10.5468 4.60277 11.1438 3.28804 12.3752C2.16193 13.4299 1.37388 14.7948 1.02354 16.2973C0.579827 18.2003 1.16903 20.3992 2.34746 24.7972Z" fill="url(#paint1_linear_193_835)" />

                                        <defs>
                                            <linearGradient id="paint0_linear_193_835" x1="19.9725" y1="-1.61164e-06" x2="19.9725" y2="39.0008" gradientUnits="userSpaceOnUse">
                                                <stop offset="10%" stop-color="#FBB231" />
                                                <stop offset="1" stop-color="#FFC107" />
                                            </linearGradient>
                                            <linearGradient id="paint1_linear_193_835" x1="19.9725" y1="-6.84369e-06" x2="19.9725" y2="39.0008" gradientUnits="userSpaceOnUse">
                                                <stop offset="10%" stop-color="#FBB231" />
                                                <stop offset="1" stop-color="#FFC107" />
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                </div>
                                <h5 class="plan-title">{{ cms('homeSeven.pricing_plan_2.t22') }}</h5>
                                <p class="description">{{ cms('homeSeven.pricing_plan_2.t23') }}</p>
                                <div class="border-separator"></div>
                                <div class="plan-feature">
                                    <ul class="plan-feature__list">
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span>
                                            {{ cms('homeSeven.pricing_plan_2.t24') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t25') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t26') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t27') }}
                                        </li>
                                    </ul>
                                </div>
                                <button class="buy__plan btn__two">
                                    {{ cms('homeSeven.pricing_plan_2.t28') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- single pricing end -->
                    <!-- single pricing plan -->
                    <div class="col-lg-4 col-md-6">
                        <div class="single-plan active">
                            <div class="single-plan__content">
                                <div class="plan-icon">
                                    <svg width="43" height="39" viewBox="0 0 43 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M29.6658 15.2435L25.4688 7.55024H29.18L37.8846 15.2435H29.6658ZM12.822 7.55024H9.11078L0.41414 15.2435H8.63296L12.822 7.55024ZM27.85 15.2435L23.653 7.55024H14.6378L10.4487 15.2435H27.85ZM10.2735 16.8363L19.0897 39L28.0093 16.8363H10.2735ZM0 16.8363L16.5332 36.8656L8.56127 16.8363H0ZM29.7295 16.8363L21.7655 36.6108L38.2828 16.8363H29.7295ZM2.64439 3.78909H4.04469V5.18939C4.04469 5.40061 4.1286 5.60317 4.27795 5.75253C4.4273 5.90188 4.62987 5.98579 4.84109 5.98579C5.05231 5.98579 5.25487 5.90188 5.40423 5.75253C5.55358 5.60317 5.63749 5.40061 5.63749 5.18939V3.78909H7.0374C7.24862 3.78909 7.45118 3.70518 7.60054 3.55583C7.74989 3.40647 7.8338 3.20391 7.8338 2.99269C7.8338 2.78147 7.74989 2.5789 7.60054 2.42955C7.45118 2.2802 7.24862 2.19629 7.0374 2.19629H5.63749V0.796399C5.63749 0.585181 5.55358 0.382614 5.40423 0.23326C5.25487 0.0839063 5.05231 0 4.84109 0C4.62987 0 4.4273 0.0839063 4.27795 0.23326C4.1286 0.382614 4.04469 0.585181 4.04469 0.796399V2.19631H2.64439C2.43595 2.20051 2.23747 2.28626 2.09154 2.43516C1.94562 2.58405 1.86388 2.78422 1.86388 2.9927C1.86388 3.20118 1.94562 3.40135 2.09154 3.55024C2.23747 3.69914 2.43595 3.78489 2.64439 3.78909ZM41.3171 24.7136H39.9172V23.3133C39.9165 23.1025 39.8323 22.9005 39.683 22.7517C39.5338 22.6029 39.3316 22.5193 39.1208 22.5193C38.91 22.5193 38.7078 22.6029 38.5585 22.7517C38.4092 22.9005 38.325 23.1025 38.3244 23.3133V24.7136H36.9237C36.8189 24.7132 36.7151 24.7336 36.6182 24.7735C36.5212 24.8134 36.4332 24.872 36.359 24.946C36.2847 25.0199 36.2259 25.1078 36.1857 25.2046C36.1455 25.3014 36.1248 25.4052 36.1248 25.51C36.1248 25.6147 36.1455 25.7185 36.1857 25.8153C36.2259 25.9121 36.2847 26 36.359 26.074C36.4332 26.1479 36.5212 26.2066 36.6182 26.2464C36.7151 26.2863 36.8189 26.3067 36.9237 26.3064H38.3244V27.7063C38.324 27.8111 38.3444 27.9149 38.3843 28.0118C38.4242 28.1087 38.4828 28.1968 38.5568 28.271C38.6307 28.3452 38.7187 28.4041 38.8154 28.4443C38.9122 28.4844 39.016 28.5051 39.1208 28.5051C39.2256 28.5051 39.3293 28.4844 39.4261 28.4443C39.5229 28.4041 39.6108 28.3452 39.6848 28.271C39.7588 28.1968 39.8174 28.1087 39.8572 28.0118C39.8971 27.9149 39.9175 27.8111 39.9172 27.7063V26.3064H41.3171C41.5256 26.3023 41.7242 26.2165 41.8702 26.0676C42.0162 25.9187 42.098 25.7185 42.098 25.51C42.098 25.3014 42.0162 25.1012 41.8702 24.9523C41.7242 24.8034 41.5256 24.7177 41.3171 24.7136Z" fill="url(#paint0_linear_195_838)" />
                                        <defs>
                                            <linearGradient id="paint0_linear_195_838" x1="0" y1="19.5" x2="42.0981" y2="19.5" gradientUnits="userSpaceOnUse">
                                                <stop offset="10%" stop-color="#FBB231" />
                                                <stop offset="1" stop-color="#FFC107" />
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                </div>
                                <h5 class="plan-title">{{ cms('homeSeven.pricing_plan_2.t29') }}</h5>
                                <p class="description">{{ cms('homeSeven.pricing_plan_2.t30') }}</p>
                                <div class="border-separator"></div>
                                <div class="plan-feature">
                                    <ul class="plan-feature__list">
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span>
                                            {{ cms('homeSeven.pricing_plan_2.t31') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t32') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t33') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t34') }}
                                        </li>
                                    </ul>
                                </div>
                                <button class="buy__plan btn__two">
                                    {{ cms('homeSeven.pricing_plan_2.t35') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- single pricing end -->
                    <!-- single pricing plan -->
                    <div class="col-lg-4 col-md-6">
                        <div class="single-plan">
                            <div class="single-plan__content">
                                <div class="plan-icon">
                                    <svg width="31" height="39" viewBox="0 0 31 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M18.3567 7.52352C16.5762 6.55271 14.4246 6.55271 12.6443 7.52352L3.10995 12.7224C1.19287 13.7677 0 15.7768 0 17.9605V27.78C0 29.9636 1.19287 31.9728 3.10995 33.018L12.6443 38.2169C14.4246 39.1876 16.5762 39.1876 18.3567 38.2169L27.891 33.018C29.8081 31.9728 31.001 29.9636 31.001 27.78V17.9605C31.001 15.7768 29.8081 13.7677 27.891 12.7224L18.3567 7.52352ZM15.5009 16.9041C14.9359 16.9041 14.5581 17.5818 13.8023 18.9375L13.6069 19.2883C13.3923 19.6736 13.2849 19.8661 13.1174 19.9931C12.95 20.1202 12.7416 20.1676 12.3245 20.2618L11.9449 20.3477C10.4773 20.6798 9.74359 20.8457 9.56902 21.4071C9.39445 21.9685 9.89466 22.5534 10.8951 23.7234L11.1539 24.0261C11.4382 24.3584 11.5803 24.5246 11.6444 24.7303C11.7082 24.9359 11.6867 25.1576 11.6438 25.6013L11.6046 26.005C11.4534 27.566 11.3778 28.3463 11.8347 28.6934C12.2919 29.0402 12.9788 28.724 14.3528 28.0914L14.7082 27.9277C15.0988 27.7479 15.2939 27.6581 15.5009 27.6581C15.7079 27.6581 15.903 27.7479 16.2936 27.9277L16.649 28.0914C18.023 28.724 18.7099 29.0402 19.1671 28.6934C19.6241 28.3463 19.5483 27.566 19.3972 26.005L19.358 25.6013C19.3151 25.1576 19.2936 24.9359 19.3574 24.7303C19.4215 24.5246 19.5637 24.3584 19.8478 24.0261L20.1068 23.7234C21.1071 22.5534 21.6075 21.9685 21.4328 21.4071C21.2582 20.8457 20.5244 20.6798 19.0569 20.3477L18.6773 20.2618C18.2603 20.1676 18.0518 20.1202 17.8844 19.9931C17.7169 19.8661 17.6095 19.6736 17.395 19.2883L17.1995 18.9375C16.4438 17.5818 16.0659 16.9041 15.5009 16.9041Z" fill="url(#paint0_linear_197_963)" />
                                        <path d="M13.5122 0H17.4897C21.2396 0 23.1146 -1.18537e-07 24.2795 1.16497C25.4445 2.32992 25.4445 4.2049 25.4445 7.95486V7.9906L19.7848 4.90449C17.1142 3.44831 13.8869 3.44829 11.2163 4.90449L5.55737 7.99016V7.95486C5.55737 4.2049 5.55737 2.32992 6.72234 1.16497C7.88729 -1.18537e-07 9.76227 0 13.5122 0Z" fill="url(#paint1_linear_197_963)" />
                                        <defs>
                                            <linearGradient id="paint0_linear_197_963" x1="15.5009" y1="-1.1999e-05" x2="15.5009" y2="38.945" gradientUnits="userSpaceOnUse">
                                                <stop offset="10%" stop-color="#FBB231" />
                                                <stop offset="1" stop-color="#FFC107" />
                                            </linearGradient>
                                            <linearGradient id="paint1_linear_197_963" x1="15.501" y1="0" x2="15.501" y2="38.945" gradientUnits="userSpaceOnUse">
                                                <stop offset="10%" stop-color="#FBB231" />
                                                <stop offset="1" stop-color="#FFC107" />
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                </div>
                                <h5 class="plan-title">{{ cms('homeSeven.pricing_plan_2.t36') }}</h5>
                                <p class="description">{{ cms('homeSeven.pricing_plan_2.t37') }}</p>
                                <div class="border-separator"></div>
                                <div class="plan-feature">
                                    <ul class="plan-feature__list">
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span>
                                            {{ cms('homeSeven.pricing_plan_2.t38') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t39') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t40') }}
                                        </li>
                                        <li>
                                            <span><i class="fa-solid fa-check"></i> </span> {{ cms('homeSeven.pricing_plan_2.t41') }}
                                        </li>
                                    </ul>
                                </div>
                                <button class="buy__plan btn__two">
                                    {{ cms('homeSeven.pricing_plan_2.t42') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- single pricing end -->
                </div>
            </div>
        </div>
    </div>
    <!-- PRICING PLAN END -->

    <!-- game collection -->
    <div class="game-collection section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('homeSeven.pricing_plan_2.t43') }}</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="game__tab">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all-games" type="button" role="tab" aria-controls="all-games" aria-selected="true">{{ cms('homeSeven.pricing_plan_2.t44') }}</button>
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#nav-action" aria-controls="nav-action">{{ cms('homeSeven.pricing_plan_2.t45') }}</button>
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#nav-strategy" aria-controls="nav-strategy">{{ cms('homeSeven.pricing_plan_2.t46') }}</button>
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#puzzle" type="button" role="tab" aria-controls="puzzle" aria-selected="true">{{ cms('homeSeven.pricing_plan_2.t47') }}</button>
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#nav-horror" aria-controls="nav-horror">{{ cms('homeSeven.pricing_plan_2.t48') }}</button>
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#nav-multiplayer" aria-controls="nav-multiplayer">{{ cms('homeSeven.pricing_plan_2.t49') }}</button>
                        </div>
                    </nav>
                </div>
            </div>
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="all-games" role="tabpanel">
                    <div class="row g-5">
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l50')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i51')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t52') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l53')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t54') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l55')) }}">{{ cms('homeSeven.pricing_plan_2.t56') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t57') }}
                                            </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t58') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l59')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i60')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t61') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l62')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t63') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l64')) }}">{{ cms('homeSeven.pricing_plan_2.t65') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t66') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l67')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i68')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t69') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l70')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t71') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l72')) }}">{{ cms('homeSeven.pricing_plan_2.t73') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t74') }}
                                            </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t75') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l76')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i77')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t78') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l79')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t80') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l81')) }}">{{ cms('homeSeven.pricing_plan_2.t82') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t83') }}
                                            </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t84') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l85')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i86')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t87') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l88')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t89') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l90')) }}">{{ cms('homeSeven.pricing_plan_2.t91') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t92') }}
                                            </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t93') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l94')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i95')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t96') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l97')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t98') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l99')) }}">{{ cms('homeSeven.pricing_plan_2.t100') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t101') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l102')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i103')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t104') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l105')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t106') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l107')) }}">{{ cms('homeSeven.pricing_plan_2.t108') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="old__pricing">
                                                    {{ cms('homeSeven.pricing_plan_2.t109') }}
                                                </span>
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t110') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l111')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i112')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t113') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l114')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t115') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l116')) }}">{{ cms('homeSeven.pricing_plan_2.t117') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t118') }}
                                            </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t119') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                    </div>
                </div>
                <div class="tab-pane fade" id="nav-action" role="tabpanel">
                    <div class="row g-5">
                        <!-- single game -->
                         
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l120')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i121')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t122') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l123')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t124') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l125')) }}">{{ cms('homeSeven.pricing_plan_2.t126') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t127') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l128')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i129')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t130') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l131')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t132') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l133')) }}">{{ cms('homeSeven.pricing_plan_2.t134') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t135') }}
                                            </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t136') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l137')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i138')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t139') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l140')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t141') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l142')) }}">{{ cms('homeSeven.pricing_plan_2.t143') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t144') }}
                                            </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t145') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l146')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i147')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t148') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l149')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t150') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l151')) }}">{{ cms('homeSeven.pricing_plan_2.t152') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t153') }}
                                            </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t154') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l155')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i156')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t157') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l158')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t159') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l160')) }}">{{ cms('homeSeven.pricing_plan_2.t161') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="old__pricing">
                                                    {{ cms('homeSeven.pricing_plan_2.t162') }}
                                                </span>
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t163') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l164')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i165')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t166') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l167')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t168') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l169')) }}">{{ cms('homeSeven.pricing_plan_2.t170') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t171') }}
                                            </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t172') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                    </div>
                </div>
                <div class="tab-pane fade" id="nav-strategy" role="tabpanel">
                    <div class="row g-5">
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l173')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i174')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t175') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l176')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t177') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l178')) }}">{{ cms('homeSeven.pricing_plan_2.t179') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t180') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t181') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l182')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i183')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t184') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l185')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t186') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l187')) }}">{{ cms('homeSeven.pricing_plan_2.t188') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t189') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t190') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l191')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i192')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t193') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l194')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t195') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l196')) }}">{{ cms('homeSeven.pricing_plan_2.t197') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t198') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t199') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l200')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i201')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t202') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l203')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t204') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l205')) }}">{{ cms('homeSeven.pricing_plan_2.t206') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t207') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l208')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i209')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t210') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l211')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t212') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l213')) }}">{{ cms('homeSeven.pricing_plan_2.t214') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t215') }}
                                            </span>
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t216') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                    </div>
                </div>
                <div class="tab-pane fade" id="puzzle" role="tabpanel">
                    <div class="row g-5">
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l217')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i218')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t219') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l220')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t221') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l222')) }}">{{ cms('homeSeven.pricing_plan_2.t223') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t224') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t225') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l226')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i227')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t228') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l229')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t230') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l231')) }}">{{ cms('homeSeven.pricing_plan_2.t232') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t233') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t234') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l235')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i236')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t237') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l238')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t239') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l240')) }}">{{ cms('homeSeven.pricing_plan_2.t241') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t242') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t243') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l244')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i245')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t246') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l247')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t248') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l249')) }}">{{ cms('homeSeven.pricing_plan_2.t250') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t251') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l252')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i253')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t254') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l255')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t256') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l257')) }}">{{ cms('homeSeven.pricing_plan_2.t258') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t259') }}
                                            </span>
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t260') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l261')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i262')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t263') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l264')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t265') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l266')) }}">{{ cms('homeSeven.pricing_plan_2.t267') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t268') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t269') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                    </div>
                </div>
                <div class="tab-pane fade" id="nav-horror" role="tabpanel">
                    <div class="row g-5">
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l270')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i271')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t272') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l273')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t274') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l275')) }}">{{ cms('homeSeven.pricing_plan_2.t276') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t277') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t278') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l279')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i280')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t281') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l282')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t283') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l284')) }}">{{ cms('homeSeven.pricing_plan_2.t285') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t286') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l287')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i288')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t289') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l290')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t291') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l292')) }}">{{ cms('homeSeven.pricing_plan_2.t293') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t294') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t295') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l296')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i297')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t298') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l299')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t300') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l301')) }}">{{ cms('homeSeven.pricing_plan_2.t302') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t303') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t304') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l305')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i306')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t307') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l308')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t309') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l310')) }}">{{ cms('homeSeven.pricing_plan_2.t311') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t312') }}
                                            </span>
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t313') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l314')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i315')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t316') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l317')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t318') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l319')) }}">{{ cms('homeSeven.pricing_plan_2.t320') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t321') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t322') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                    </div>
                </div>
                <div class="tab-pane fade" id="nav-multiplayer" role="tabpanel">
                    <div class="row g-5">
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l323')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i324')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t325') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l326')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t327') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l328')) }}">{{ cms('homeSeven.pricing_plan_2.t329') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t330') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l331')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i332')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t333') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l334')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t335') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l336')) }}">{{ cms('homeSeven.pricing_plan_2.t337') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t338') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t339') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l340')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i341')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t342') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l343')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t344') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l345')) }}">{{ cms('homeSeven.pricing_plan_2.t346') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t347') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l348')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i349')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t350') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l351')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t352') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l353')) }}">{{ cms('homeSeven.pricing_plan_2.t354') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta__flex">
                                            <div class="game__single__box__meta--pricing">
                                                <span class="old__pricing">
                                                {{ cms('homeSeven.pricing_plan_2.t355') }}
                                            </span>
                                                <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t356') }}</span>
                                            </div>
                                            <div class="game__single__box__meta__rating">
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                <i class="fa-sharp fa-solid fa-star"></i>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                        <!-- single game -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="game__single">
                                <div class="game__single__box">
                                    <div class="game__single__box__image">
                                        <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l357')) }}">
                                            <img src="{{ cms_img(cms('homeSeven.pricing_plan_2.i358')) }}" alt="">
                                        </a>
                                        <div class="game__single__box__image__meta">
                                            <div class="off">{{ cms('homeSeven.pricing_plan_2.t359') }}</div>
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l360')) }}" class="cart__btn"><i class="fa-light fa-cart-shopping"></i> {{ cms('homeSeven.pricing_plan_2.t361') }}</a>
                                        </div>
                                    </div>
                                    <div class="game__single__box__meta">
                                        <h4 class="game__single__box__meta--title">
                                            <a href="{{ cms_url(cms('homeSeven.pricing_plan_2.l362')) }}">{{ cms('homeSeven.pricing_plan_2.t363') }}</a>
                                        </h4>
                                        <div class="game__single__box__meta--pricing">
                                            <span class="old__pricing">
                                            {{ cms('homeSeven.pricing_plan_2.t364') }}
                                        </span>
                                            <span class="current__pricing">{{ cms('homeSeven.pricing_plan_2.t365') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- single game end -->
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- game collection end -->

    <!-- TESTIMONIAL -->
    <section class="rts-testimonial game-testimonial">
        <div class="container">
            <div class="row ">
                <div class="col-12 d-flex justify-content-center">
                    <div class="rts-section w-460 text-center">
                        <h3 class="rts-section__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeSeven.testimonial.t1') }}</h3>
                        <p class="rts-section__description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeSeven.testimonial.t2') }}</p>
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
                                        <p>{{ cms('homeSeven.testimonial.t3') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeSeven.testimonial.i4')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeSeven.testimonial.t5') }}</a>
                                            <span>{{ cms('homeSeven.testimonial.t6') }}</span>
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
                                        <p>{{ cms('homeSeven.testimonial.t7') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeSeven.testimonial.i8')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeSeven.testimonial.t9') }}</a>
                                            <span>{{ cms('homeSeven.testimonial.t10') }}</span>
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
                                        <p>{{ cms('homeSeven.testimonial.t11') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeSeven.testimonial.i12')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeSeven.testimonial.t13') }}</a>
                                            <span>{{ cms('homeSeven.testimonial.t14') }}</span>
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
                                        <p>{{ cms('homeSeven.testimonial.t15') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeSeven.testimonial.i16')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeSeven.testimonial.t17') }}</a>
                                            <span>{{ cms('homeSeven.testimonial.t18') }}</span>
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

    <!-- SHARED HOSTING FAQ -->
    <div class="rts-hosting-faq game-faq pt--120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title mb-0" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('homeSeven.shared_hosting_faq.t1') }}</h2>
                    </div>
                    <div class="rts-faq__accordion" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('homeSeven.shared_hosting_faq.t2') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeSeven.shared_hosting_faq.t3') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('homeSeven.shared_hosting_faq.t4') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeSeven.shared_hosting_faq.t5') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('homeSeven.shared_hosting_faq.t6') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeSeven.shared_hosting_faq.t7') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('homeSeven.shared_hosting_faq.t8') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeSeven.shared_hosting_faq.t9') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="five">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('homeSeven.shared_hosting_faq.t10') }}
                                    </h4>
                                </div>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeSeven.shared_hosting_faq.t11') }}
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

    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerFive')
    <!-- FOOTER AREA END -->
@endsection