@extends('Frontend.Layouts.app')
@section('title', cms('homeNine.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerSix')
    <!-- HEADER AREA END -->

    <!-- HERO BANNER ONE -->
    <section class="rts-hero wp__banner">
        <div class="rts-hero__video">
            <video loop muted autoplay playsinline src="{{ asset('assets/images/video/wp-hosting.mp4') }}"></video>
        </div>
        <div class="container">
            <div class="row justify-content-center align-items-end position-relative">
                <div class="col-lg-6">
                    <div class="rts-hero__content">

                        <h1 class="heading" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            {{ cms('homeNine.hero_banner_one.t1') }}
                        </h1>
                        <p class="description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                            {{ cms('homeNine.hero_banner_one.t2') }}</p>
                        <div class="rts-hero__content--group" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <a href="{{ cms_url(cms('homeNine.hero_banner_one.l3')) }}" class="primary__btn white__bg">{{ cms('homeNine.hero_banner_one.t4') }} <i
                                    class="fa-regular fa-long-arrow-right"></i></a>
                            <a href="{{ cms_url(cms('homeNine.hero_banner_one.l5')) }}" class="btn__zero plan__btn">{{ cms('homeNine.hero_banner_one.t6') }} <i
                                    class="fa-regular fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- HERO BANNER ONE END -->

    <!-- HOSTING OPTION -->
    <div class="rts-hosting-type wp__hosting__option section__padding">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="rts-hosting-type__section">
                        <h3 class="title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeNine.hosting_option.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeNine.hosting_option.t2') }}</p>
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
                                        <img src="{{ cms_img(cms('homeNine.hosting_option.i3')) }}" alt="">
                                    </div>
                                    <a href="{{ cms_url(cms('homeNine.hosting_option.l4')) }}" class="title">{{ cms('homeNine.hosting_option.t5') }}</a>
                                    <p class="excerpt">{{ cms('homeNine.hosting_option.t6') }}</p>
                                    <h6 class="price__start">{{ cms('homeNine.hosting_option.t7') }}</h6>
                                    <a href="{{ cms_url(cms('homeNine.hosting_option.l8')) }}" class="primary__btn border__btn">{{ cms('homeNine.hosting_option.t9') }} <i
                                            class="fa-regular fa-long-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- single package end -->
                            <!-- single package -->
                            <div class="swiper-slide">
                                <div class="rts-hosting-type__single">
                                    <div class="hosting-icon">
                                        <img src="{{ cms_img(cms('homeNine.hosting_option.i10')) }}" alt="">
                                    </div>
                                    <a href="{{ cms_url(cms('homeNine.hosting_option.l11')) }}" class="title">{{ cms('homeNine.hosting_option.t12') }}</a>
                                    <p class="excerpt">{{ cms('homeNine.hosting_option.t13') }}</p>
                                    <h6 class="price__start">{{ cms('homeNine.hosting_option.t14') }}</h6>
                                    <a href="{{ cms_url(cms('homeNine.hosting_option.l15')) }}" class="primary__btn border__btn">{{ cms('homeNine.hosting_option.t16') }} <i
                                            class="fa-regular fa-long-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- single package end -->
                            <!-- single package -->
                            <div class="swiper-slide">
                                <div class="rts-hosting-type__single">
                                    <div class="hosting-icon">
                                        <img src="{{ cms_img(cms('homeNine.hosting_option.i17')) }}" alt="">
                                    </div>
                                    <a href="{{ cms_url(cms('homeNine.hosting_option.l18')) }}" class="title">{{ cms('homeNine.hosting_option.t19') }}</a>
                                    <p class="excerpt">{{ cms('homeNine.hosting_option.t20') }}</p>
                                    <h6 class="price__start">{{ cms('homeNine.hosting_option.t21') }}</h6>
                                    <a href="{{ cms_url(cms('homeNine.hosting_option.l22')) }}" class="primary__btn border__btn">{{ cms('homeNine.hosting_option.t23') }} <i
                                            class="fa-regular fa-long-arrow-right"></i></a>
                                </div>
                            </div>
                            <!-- single package end -->
                            <!-- single package -->
                            <div class="swiper-slide">
                                <div class="rts-hosting-type__single">
                                    <div class="hosting-icon">
                                        <img src="{{ cms_img(cms('homeNine.hosting_option.i24')) }}" alt="">
                                    </div>
                                    <a href="{{ cms_url(cms('homeNine.hosting_option.l25')) }}" class="title">{{ cms('homeNine.hosting_option.t26') }}</a>
                                    <p class="excerpt">{{ cms('homeNine.hosting_option.t27') }}</p>
                                    <h6 class="price__start">{{ cms('homeNine.hosting_option.t28') }}</h6>
                                    <a href="{{ cms_url(cms('homeNine.hosting_option.l29')) }}" class="primary__btn border__btn">{{ cms('homeNine.hosting_option.t30') }} <i
                                            class="fa-regular fa-long-arrow-right"></i></a>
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

    <!-- SEARCH DOMAIN -->
    <div class="rts-domain-finder wp__hosting__option">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="rts-domain-finder__content domain-finder-bg">
                        <h3 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeNine.search_domain.t1') }}</h3>
                        @php $wf = whmcs_search_form(); @endphp
                        <form action="{{ $wf['action'] }}" target="{{ $wf['target'] }}" class="domain-checker" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                            <input type="text" id="domain-name" name="query" placeholder="{{ cms('homeNine.search_domain.t2') }}" required>
                            <input type="hidden" name="domain" value="register">
                            <input type="hidden" name="a" value="add">
                            <button type="submit" name="domain_type">{{ cms('homeNine.search_domain.t3') }}</button>
                        </form>
                        <div class="compare">
                            <div class="compare__list">
                                <ul>
                                    <li data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">{{ cms('homeNine.search_domain.t4') }}</li>
                                    <li data-sal="slide-down" data-sal-delay="600" data-sal-duration="800"><span
                                            class="ext">{{ cms('homeNine.search_domain.t5') }}</span> {{ cms('homeNine.search_domain.t6') }}</li>
                                    <li data-sal="slide-down" data-sal-delay="700" data-sal-duration="800"><span
                                            class="ext">{{ cms('homeNine.search_domain.t7') }}</span> {{ cms('homeNine.search_domain.t8') }}</li>
                                    <li data-sal="slide-down" data-sal-delay="800" data-sal-duration="800"><span
                                            class="ext">{{ cms('homeNine.search_domain.t9') }}</span> {{ cms('homeNine.search_domain.t10') }}</li>
                                    <li data-sal="slide-down" data-sal-delay="900" data-sal-duration="800"><span
                                            class="ext">{{ cms('homeNine.search_domain.t11') }}</span> {{ cms('homeNine.search_domain.t12') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SEARCH DOMAIN END -->


    <!-- ABOUT US -->
    <div class="rts-about wp__hosting__option position-relative section__padding">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="rts-about__image">
                        <img src="{{ cms_img(cms('homeNine.about_us.i1')) }}" alt="">
                        <img src="{{ cms_img(cms('homeNine.about_us.i2')) }}" alt="" class="shape one right-left">
                        <img src="{{ cms_img(cms('homeNine.about_us.i3')) }}" alt="" class="shape two">
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6">
                    <div class="rts-about__content">
                        <h3 data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeNine.about_us.t4') }}
                        </h3>
                        <p class="description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">
                            {{ cms('homeNine.about_us.t5') }}
                        </p>
                        <div class="rts-about__content--single" data-sal="slide-down" data-sal-delay="500" data-sal-duration="800">
                            <div class="image">

                                <img src="{{ cms_img(cms('homeNine.about_us.i6')) }}" alt="">
                            </div>
                            <div class="description">
                                <h6>{{ cms('homeNine.about_us.t7') }}</h6>
                                <p>{{ cms('homeNine.about_us.t8') }}</p>
                            </div>
                        </div>
                        <div class="rts-about__content--single" data-sal="slide-down" data-sal-delay="600" data-sal-duration="800">
                            <div class="image bg-2">
                                <img src="{{ cms_img(cms('homeNine.about_us.i9')) }}" alt="">
                            </div>
                            <div class="description">
                                <h6>{{ cms('homeNine.about_us.t10') }}</h6>
                                <p>{{ cms('homeNine.about_us.t11') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="rts-about-shape"></div>
    </div>
    <!-- ABOUT US END -->

    <!-- HOSTING PLAN -->
    <section class="rts-plan wp__hosting__option section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="rts-section text-center w-560">
                    <h3 class="rts-section__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                        {{ cms('homeNine.hosting_plan.t1') }}</h3>
                    <p class="rts-section__description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeNine.hosting_plan.t2') }}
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
                                        <img src="{{ cms_img(cms('homeNine.plan.i1')) }}" alt="">
                                    </th>
                                    <!-- package one -->
                                    <th class="package__item">
                                        <div class="package__item__info">
                                            <span class="package__type">{{ cms('homeNine.plan.t2') }}</span>
                                            <span class="start">{{ cms('homeNine.plan.t3') }}</span>
                                            <form action="#">
                                                <select name="select" id="select" class="price__select">
                                                    <option value="1">{{ cms('homeNine.plan.t4') }}</option>
                                                    <option value="1">{{ cms('homeNine.plan.t5') }}</option>
                                                </select>
                                                <button type="submit" class="primary__btn primary__bg buy__now">{{ cms('homeNine.plan.t6') }}</button>
                                            </form>
                                        </div>
                                    </th>
                                    <!-- top-right-corner -->
                                    <th class="package__item">
                                        <!-- table-title-3 -->
                                        <div class="package__item__info">
                                            <span class="package__type">{{ cms('homeNine.plan.t7') }}</span>
                                            <span class="start">{{ cms('homeNine.plan.t8') }}</span>
                                            <form action="#">
                                                <select name="select" id="select1" class="price__select">
                                                    <option value="1">{{ cms('homeNine.plan.t9') }}</option>
                                                    <option value="1">{{ cms('homeNine.plan.t10') }}</option>
                                                </select>
                                                <button type="submit" class="primary__btn primary__bg buy__now">{{ cms('homeNine.plan.t11') }}</button>
                                            </form>
                                        </div>
                                    </th>
                                    <!-- top-right-corner -->
                                    <th class="package__item">
                                        <div class="package__item__info">
                                            <span class="package__type">{{ cms('homeNine.plan.t12') }}</span>
                                            <span class="start">{{ cms('homeNine.plan.t13') }}</span>
                                            <form action="#">
                                                <select name="select" id="select2" class="price__select">
                                                    <option value="1">{{ cms('homeNine.plan.t14') }}</option>
                                                    <option value="1">{{ cms('homeNine.plan.t15') }}</option>
                                                </select>
                                                <button type="submit" class="primary__btn primary__bg buy__now">{{ cms('homeNine.plan.t16') }}</button>
                                            </form>
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <!-- tbody -->
                            <tbody>
                                <!-- hardware -->
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeNine.plan.t17') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t18') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t19') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t20') }}</td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeNine.plan.t21') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t22') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t23') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t24') }}</td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeNine.plan.t25') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t26') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t27') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t28') }}</td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeNine.plan.t29') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t30') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t31') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t32') }}</td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeNine.plan.t33') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t34') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t35') }}</td>
                                    <td class="package__item">{{ cms('homeNine.plan.t36') }}</td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeNine.plan.t37') }}</td>
                                    <td class="package__item"><i class="fa-regular fa-check"></i></td>
                                    <td class="package__item"><i class="fa-regular fa-check"></i></td>
                                    <td class="package__item"><i class="fa-regular fa-check"></i></td>
                                </tr>
                                <tr data-filter="hardware" class="">
                                    <td class="package__left">{{ cms('homeNine.plan.t38') }}</td>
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
    <section class="rts-testimonial wp__hosting__option section__padding">
        <div class="container">
            <div class="row ">
                <div class="col-12 d-flex justify-content-center">
                    <div class="rts-section w-460 text-center">
                        <h3 class="rts-section__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeNine.testimonial.t1') }}</h3>
                        <p class="rts-section__description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeNine.testimonial.t2') }}</p>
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
                                        <p>{{ cms('homeNine.testimonial.t3') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeNine.testimonial.i4')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeNine.testimonial.t5') }}</a>
                                            <span>{{ cms('homeNine.testimonial.t6') }}</span>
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
                                        <p>{{ cms('homeNine.testimonial.t7') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeNine.testimonial.i8')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeNine.testimonial.t9') }}</a>
                                            <span>{{ cms('homeNine.testimonial.t10') }}</span>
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
                                        <p>{{ cms('homeNine.testimonial.t11') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeNine.testimonial.i12')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeNine.testimonial.t13') }}</a>
                                            <span>{{ cms('homeNine.testimonial.t14') }}</span>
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
                                        <p>{{ cms('homeNine.testimonial.t15') }}</p>
                                    </div>
                                    <div class="author__meta">
                                        <div class="author__meta--image">
                                            <img src="{{ cms_img(cms('homeNine.testimonial.i16')) }}" alt="">
                                        </div>
                                        <div class="author__meta--details">
                                            <a href="#">{{ cms('homeNine.testimonial.t17') }}</a>
                                            <span>{{ cms('homeNine.testimonial.t18') }}</span>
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
                        <h3 class="title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeNine.faq.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeNine.faq.t2') }}</p>
                        <img data-sal="slide-down" data-sal-delay="500" data-sal-duration="800" src="{{ cms_img(cms('homeNine.faq.i3')) }}" alt="faq">
                        <div class="rts-faq__first--shape">
                            <div class="img"><img src="{{ cms_img(cms('homeNine.faq.i4')) }}" alt=""></div>
                            <div class="shape-one">{{ cms('homeNine.faq.t5') }}</div>
                            <div class="shape-two">{{ cms('homeNine.faq.t6') }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <div class="rts-faq__accordion">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active" data-sal="slide-left" data-sal-delay="300" data-sal-duration="800">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('homeNine.faq.t7') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeNine.faq.t8') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-sal="slide-left" data-sal-delay="400" data-sal-duration="800">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('homeNine.faq.t9') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeNine.faq.t10') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item" data-sal="slide-left" data-sal-delay="500" data-sal-duration="800">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('homeNine.faq.t11') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeNine.faq.t12') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item" data-sal="slide-left" data-sal-delay="600" data-sal-duration="800">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('homeNine.faq.t13') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('homeNine.faq.t14') }}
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

    <!-- CONTACT FORM -->
    <div class="rts-contact">
        <div class="container">
            <div class="row ">
                <div class="col-12 d-flex justify-content-center">
                    <div class="rts-section w-460 text-center">
                        <h3 class="rts-section__title" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('homeNine.contact_form.t1') }}</h3>
                        <p class="rts-section__description" data-sal="slide-down" data-sal-delay="400" data-sal-duration="800">{{ cms('homeNine.contact_form.t2') }}</p>
                    </div>
                </div>
            </div>
            <!-- contact form -->

            <div class="row justify-content-md-center align-items-center g-5">
                <div class="col-lg-6 col-md-10">
                    <form action="#" class="contact__form">
                        <div class="row g-5">
                            <div class="col-lg-6 col-md-6">
                                <label for="fname" class="contact__form__label">{{ cms('homeNine.contact_form.t3') }}</label>
                                <input class="contact__form__input" type="text" placeholder="{{ cms('homeNine.contact_form.t4') }}" name="fname" required>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <label for="lname" class="contact__form__label">{{ cms('homeNine.contact_form.t5') }}</label>
                                <input class="contact__form__input" type="text" placeholder="{{ cms('homeNine.contact_form.t6') }}" name="lname" required>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <label for="email" class="contact__form__label">{{ cms('homeNine.contact_form.t7') }}</label>
                                <input class="contact__form__input" type="email" placeholder="{{ cms('homeNine.contact_form.t8') }}" name="email" required>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <label for="Subject" class="contact__form__label">{{ cms('homeNine.contact_form.t9') }}</label>
                                <input class="contact__form__input" type="text" placeholder="{{ cms('homeNine.contact_form.t10') }}" name="Subject" required>
                            </div>
                            <div class="col-lg-12">
                                <label for="msg" class="contact__form__label">{{ cms('homeNine.contact_form.t11') }}</label>
                                <textarea class="contact__form__textarea" type="text" placeholder="{{ cms('homeNine.contact_form.t12') }}" name="msg" required></textarea>
                                <button type="submit" class="contact__form__submit mt--40">{{ cms('homeNine.contact_form.t13') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6 col-md-10">
                    <div class="map__area">
                        <iframe src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=Reacthemes+(Reactheme)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- CONTACT FORM END -->

   
    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerOne')
    <!-- FOOTER AREA END -->
@endsection