@extends('Frontend.Layouts.app')
@section('title', cms('pricing.seo.title'))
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
                            <span class="starting__price" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('pricing.header_area.t1') }}</span>
                            <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                                {{ cms('pricing.header_area.t2') }}
                            </h1>
                            <div class="feature mb-0" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                                <ul class="feature__list">
                                    <li class="feature__item">{{ cms('pricing.header_area.t3') }}</li>
                                    <li class="feature__item">{{ cms('pricing.header_area.t4') }}</li>
                                    <li class="feature__item">{{ cms('pricing.header_area.t5') }}</li>
                                </ul>
                            </div>
                        </div>
                        <div class="rts-hosting-banner__image pricing-compare">
                            <img src="{{ cms_img(cms('pricing.header_area.i6')) }}" alt="">
                            <div class="shape__image">
                                <img src="{{ cms_img(cms('pricing.header_area.i7')) }}" alt="" class="shape__image--one show-hide">
                                <img src="{{ cms_img(cms('pricing.header_area.i8')) }}" alt="" class="shape__image--two top-bottom">
                                <img src="{{ cms_img(cms('pricing.header_area.i9')) }}" alt="" class="shape__image--three">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- PRICING PLAN START -->
    <div class="rts-pricing-plan pricing-comparison alice__blue section__padding">
        <div class="container">
            <div class="row">
                <div class="row justify-content-center">
                    <h4 class="title fw-bold mb--25">{{ cms('pricing.pricing_plan_start.t1') }}</h4>
                    <div class="rts-pricing-plan__tab pricing__tab">
                        <div class="tab__button">
                            <div class="tab__button__item">
                                <button class="active tab__btn" data-tab="monthly">{{ cms('pricing.pricing_plan_start.t2') }}</button>
                                <button class="tab__btn" data-tab="yearly">{{ cms('pricing.pricing_plan_start.t3') }}</button>
                            </div>
                        </div>
                        <div class="discount">
                            <p>{{ cms('pricing.pricing_plan_start.t4') }}</p>
                        </div>
                    </div>
                </div>

                <!-- PRICING PLAN -->
                <div class="col-lg-12">
                    <div class="tab__content  open" id="monthly">
                        <table class="table table-hover table-responsive">
                            <thead class="heading__bg">
                                <tr>
                                    <th class="cell">{{ cms('pricing.pricing_plan.t1') }}</th>
                                    <th class="cell">{{ cms('pricing.pricing_plan.t2') }}</th>
                                    <th class="cell">{{ cms('pricing.pricing_plan.t3') }}</th>
                                    <th class="cell">{{ cms('pricing.pricing_plan.t4') }}</th>
                                    <th class="cell">{{ cms('pricing.pricing_plan.t5') }}</th>
                                    <th class="cell"></th>
                                </tr>
                            </thead>
                            <tbody class="table__content">
                                <tr>
                                    <td class="package">{{ cms('pricing.pricing_plan.t6') }}</td>
                                    <td class="process">{{ cms('pricing.pricing_plan.t7') }}</td>
                                    <td class="ram">{{ cms('pricing.pricing_plan.t8') }}</td>
                                    <td class="storage">{{ cms('pricing.pricing_plan.t9') }}</td>
                                    <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan.t10') }}</span> {{ cms('pricing.pricing_plan.t11') }}</td>
                                    <td>
                                        <a href="{{ cms_url(cms('pricing.pricing_plan.l12')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan.t12') }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="package">{{ cms('pricing.pricing_plan.t13') }}</td>
                                    <td class="process">{{ cms('pricing.pricing_plan.t14') }}</td>
                                    <td class="ram">{{ cms('pricing.pricing_plan.t15') }}</td>
                                    <td class="storage">{{ cms('pricing.pricing_plan.t16') }}</td>
                                    <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan.t17') }}</span> {{ cms('pricing.pricing_plan.t18') }}</td>
                                    <td>
                                        <a href="{{ cms_url(cms('pricing.pricing_plan.l19')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan.t19') }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="package">{{ cms('pricing.pricing_plan.t20') }}</td>
                                    <td class="process">{{ cms('pricing.pricing_plan.t21') }}</td>
                                    <td class="ram">{{ cms('pricing.pricing_plan.t22') }}</td>
                                    <td class="storage">{{ cms('pricing.pricing_plan.t23') }}</td>
                                    <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan.t24') }}</span> {{ cms('pricing.pricing_plan.t25') }}</td>
                                    <td>
                                        <a href="{{ cms_url(cms('pricing.pricing_plan.l26')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan.t26') }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="package">{{ cms('pricing.pricing_plan.t27') }}</td>
                                    <td class="process">{{ cms('pricing.pricing_plan.t28') }}</td>
                                    <td class="ram">{{ cms('pricing.pricing_plan.t29') }}</td>
                                    <td class="storage">{{ cms('pricing.pricing_plan.t30') }}</td>
                                    <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan.t31') }}</span> {{ cms('pricing.pricing_plan.t32') }}</td>
                                    <td>
                                        <a href="{{ cms_url(cms('pricing.pricing_plan.l33')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan.t33') }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="package">{{ cms('pricing.pricing_plan.t34') }}</td>
                                    <td class="process">{{ cms('pricing.pricing_plan.t35') }}</td>
                                    <td class="ram">{{ cms('pricing.pricing_plan.t36') }}</td>
                                    <td class="storage">{{ cms('pricing.pricing_plan.t37') }}</td>
                                    <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan.t38') }}</span> {{ cms('pricing.pricing_plan.t39') }}</td>
                                    <td>
                                        <a href="{{ cms_url(cms('pricing.pricing_plan.l40')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan.t40') }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="package">{{ cms('pricing.pricing_plan.t41') }}</td>
                                    <td class="process">{{ cms('pricing.pricing_plan.t42') }}</td>
                                    <td class="ram">{{ cms('pricing.pricing_plan.t43') }}</td>
                                    <td class="storage">{{ cms('pricing.pricing_plan.t44') }}</td>
                                    <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan.t45') }}</span> {{ cms('pricing.pricing_plan.t46') }}</td>
                                    <td>
                                        <a href="{{ cms_url(cms('pricing.pricing_plan.l47')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan.t47') }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="package">{{ cms('pricing.pricing_plan.t48') }}</td>
                                    <td class="process">{{ cms('pricing.pricing_plan.t49') }}</td>
                                    <td class="ram">{{ cms('pricing.pricing_plan.t50') }}</td>
                                    <td class="storage">{{ cms('pricing.pricing_plan.t51') }}</td>
                                    <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan.t52') }}</span> {{ cms('pricing.pricing_plan.t53') }}</td>
                                    <td>
                                        <a href="{{ cms_url(cms('pricing.pricing_plan.l54')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan.t54') }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="package">{{ cms('pricing.pricing_plan.t55') }}</td>
                                    <td class="process">{{ cms('pricing.pricing_plan.t56') }}</td>
                                    <td class="ram">{{ cms('pricing.pricing_plan.t57') }}</td>
                                    <td class="storage">{{ cms('pricing.pricing_plan.t58') }}</td>
                                    <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan.t59') }}</span> {{ cms('pricing.pricing_plan.t60') }}</td>
                                    <td>
                                        <a href="{{ cms_url(cms('pricing.pricing_plan.l61')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan.t61') }}</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="additional-content">
                            <div class="plan-extra">
                                <p class="text-capitalize text-center font-small">{{ cms('pricing.pricing_plan.t62') }}</p>
                            </div>
                        </div>
                        <table class="table table-hover table-responsive table-bottom">
                            <tbody class="table__content">
                                <tr>
                                    <td class="package">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t63') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs.">
                                                <i class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="process">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t64') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="ram">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t65') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="storage">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t66') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                            title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>

                                </tr>
                                <tr>
                                    <td class="package">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t67') }}</span>
                                        </span>
                                    </td>
                                    <td class="process">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t68') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="ram">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t69') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="storage">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t70') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="package">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t71') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="process">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t72') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="ram">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t73') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="storage">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t74') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="package">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t75') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="process">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t76') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="ram">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t77') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                    <td class="storage">
                                        <span class="content">
                                            <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan.t78') }}</span>
                                        <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                                class="fa-light fa-circle-question"></i>
                                            </span>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- PRICING PLAN -->
                <div class="tab__content" id="yearly">
                    <table class="table">
                        <thead class="heading__bg">
                            <tr>
                                <th class="cell">{{ cms('pricing.pricing_plan_2.t1') }}</th>
                                <th class="cell">{{ cms('pricing.pricing_plan_2.t2') }}</th>
                                <th class="cell">{{ cms('pricing.pricing_plan_2.t3') }}</th>
                                <th class="cell">{{ cms('pricing.pricing_plan_2.t4') }}</th>
                                <th class="cell">{{ cms('pricing.pricing_plan_2.t5') }}</th>
                                <th class="cell"></th>
                            </tr>
                        </thead>
                        <tbody class="table__content">
                            <tr>
                                <td class="package">{{ cms('pricing.pricing_plan_2.t6') }}</td>
                                <td class="process">{{ cms('pricing.pricing_plan_2.t7') }}</td>
                                <td class="ram">{{ cms('pricing.pricing_plan_2.t8') }}</td>
                                <td class="storage">{{ cms('pricing.pricing_plan_2.t9') }}</td>
                                <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan_2.t10') }}</span>{{ cms('pricing.pricing_plan_2.t11') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('pricing.pricing_plan_2.l12')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan_2.t12') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('pricing.pricing_plan_2.t13') }}</td>
                                <td class="process">{{ cms('pricing.pricing_plan_2.t14') }}</td>
                                <td class="ram">{{ cms('pricing.pricing_plan_2.t15') }}</td>
                                <td class="storage">{{ cms('pricing.pricing_plan_2.t16') }}</td>
                                <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan_2.t17') }}</span>{{ cms('pricing.pricing_plan_2.t18') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('pricing.pricing_plan_2.l19')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan_2.t19') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('pricing.pricing_plan_2.t20') }}</td>
                                <td class="process">{{ cms('pricing.pricing_plan_2.t21') }}</td>
                                <td class="ram">{{ cms('pricing.pricing_plan_2.t22') }}</td>
                                <td class="storage">{{ cms('pricing.pricing_plan_2.t23') }}</td>
                                <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan_2.t24') }}</span>{{ cms('pricing.pricing_plan_2.t25') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('pricing.pricing_plan_2.l26')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan_2.t26') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('pricing.pricing_plan_2.t27') }}</td>
                                <td class="process">{{ cms('pricing.pricing_plan_2.t28') }}</td>
                                <td class="ram">{{ cms('pricing.pricing_plan_2.t29') }}</td>
                                <td class="storage">{{ cms('pricing.pricing_plan_2.t30') }}</td>
                                <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan_2.t31') }}</span>{{ cms('pricing.pricing_plan_2.t32') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('pricing.pricing_plan_2.l33')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan_2.t33') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('pricing.pricing_plan_2.t34') }}</td>
                                <td class="process">{{ cms('pricing.pricing_plan_2.t35') }}</td>
                                <td class="ram">{{ cms('pricing.pricing_plan_2.t36') }}</td>
                                <td class="storage">{{ cms('pricing.pricing_plan_2.t37') }}</td>
                                <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan_2.t38') }}</span>{{ cms('pricing.pricing_plan_2.t39') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('pricing.pricing_plan_2.l40')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan_2.t40') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('pricing.pricing_plan_2.t41') }}</td>
                                <td class="process">{{ cms('pricing.pricing_plan_2.t42') }}</td>
                                <td class="ram">{{ cms('pricing.pricing_plan_2.t43') }}</td>
                                <td class="storage">{{ cms('pricing.pricing_plan_2.t44') }}</td>
                                <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan_2.t45') }}</span>{{ cms('pricing.pricing_plan_2.t46') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('pricing.pricing_plan_2.l47')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan_2.t47') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('pricing.pricing_plan_2.t48') }}</td>
                                <td class="process">{{ cms('pricing.pricing_plan_2.t49') }}</td>
                                <td class="ram">{{ cms('pricing.pricing_plan_2.t50') }}</td>
                                <td class="storage">{{ cms('pricing.pricing_plan_2.t51') }}</td>
                                <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan_2.t52') }}</span>{{ cms('pricing.pricing_plan_2.t53') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('pricing.pricing_plan_2.l54')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan_2.t54') }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">{{ cms('pricing.pricing_plan_2.t55') }}</td>
                                <td class="process">{{ cms('pricing.pricing_plan_2.t56') }}</td>
                                <td class="ram">{{ cms('pricing.pricing_plan_2.t57') }}</td>
                                <td class="storage">{{ cms('pricing.pricing_plan_2.t58') }}</td>
                                <td class="price"><span class="currency-symbol">{{ cms('global.currency.symbol') }}</span><span rt-price>{{ cms('pricing.pricing_plan_2.t59') }}</span>{{ cms('pricing.pricing_plan_2.t60') }}</td>
                                <td>
                                    <a href="{{ cms_url(cms('pricing.pricing_plan_2.l61')) }}" class="btn__two primary__btn">{{ cms('pricing.pricing_plan_2.t61') }}</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="additional-content">
                        <div class="plan-extra">
                            <p class="text-capitalize text-center font-small">{{ cms('pricing.pricing_plan_2.t62') }}</p>
                        </div>
                    </div>
                    <table class="table table-hover table-responsive table-bottom">
                        <tbody class="table__content">
                            <tr>
                                <td class="package">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t63') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs.">
                                            <i class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="process">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t64') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                        title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                        class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="ram">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t65') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                        title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                        class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="storage">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t66') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                        title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                        class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>

                            </tr>
                            <tr>
                                <td class="package">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t67') }}</span>
                                    </span>
                                </td>
                                <td class="process">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t68') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="ram">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t69') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="storage">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t70') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t71') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="process">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t72') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="ram">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t73') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="storage">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t74') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="package">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t75') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="process">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t76') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="ram">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t77') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                                <td class="storage">
                                    <span class="content">
                                        <span class="text"><i class="fa-regular fa-check"></i> {{ cms('pricing.pricing_plan_2.t78') }}</span>
                                    <span class="tolltip" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Unlock superior online experiences with our Unlimited Free SSL solutions, ensuring reliability, speed, and seamless functionality for your website needs."><i
                                            class="fa-light fa-circle-question"></i>
                                        </span>
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
    <!-- PRICING PLAN START END -->

    <!-- SHARED HOSTING FAQ -->
    <div class="rts-hosting-faq section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title mb-0" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('pricing.shared_hosting_faq.t1') }}</h2>
                    </div>
                    <div class="rts-faq__accordion" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('pricing.shared_hosting_faq.t2') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('pricing.shared_hosting_faq.t3') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('pricing.shared_hosting_faq.t4') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('pricing.shared_hosting_faq.t5') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('pricing.shared_hosting_faq.t6') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('pricing.shared_hosting_faq.t7') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('pricing.shared_hosting_faq.t8') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('pricing.shared_hosting_faq.t9') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="five">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('pricing.shared_hosting_faq.t10') }}
                                    </h4>
                                </div>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('pricing.shared_hosting_faq.t11') }}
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
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('pricing.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('pricing.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="{{ cms_url(cms('pricing.hostie_cta.l3')) }}" class="contact__us primary__btn btn__two secondary__bg secondary__color">{{ cms('pricing.hostie_cta.t4') }}</a>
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