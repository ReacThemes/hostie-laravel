@extends('Frontend.Layouts.app')
@section('title', cms('faq.seo.title'))
@section('content')
    <!-- HEADER AREA -->
        @include('Frontend.Includes.Headers.headerOne')
    <!-- HEADER AREA END -->

    <!-- shared hosting banner -->
    <div class="rts-hosting-banner rts-hosting-banner-bg banner-default-height">
        <div class="container">
            <div class="row">
                <div class="banner-area">
                    <div class="rts-hosting-banner rts-hosting-banner__content contact__banner">
                        <span class="starting__price" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('faq.header_area.t1') }} </span>
                        <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('faq.header_area.t2') }}
                        </h1>
                        <p class="slogan" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">{{ cms('faq.header_area.t3') }}</p>
                        <div class="hosting-action">
                            <a href="#" class="btn__two secondary__bg secondary__color">{{ cms('faq.header_area.t4') }} <i class="fa-regular fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image faq">
                        <img src="{{ cms_img(cms('faq.header_area.i5')) }}" alt="">
                        <img class="shape one rotate-one" src="{{ cms_img(cms('faq.header_area.i6')) }}" alt="">
                        <img class="shape two rotate-two" src="{{ cms_img(cms('faq.header_area.i7')) }}" alt="">
                        <img class="shape three" src="{{ cms_img(cms('faq.header_area.i8')) }}" alt="">
                        <img class="shape four" src="{{ cms_img(cms('faq.header_area.i9')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- SHARED HOSTING FAQ -->
    <div class="rts-hosting-faq section__padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="rts-section text-center">
                        <h2 class="rts-section__title mb-0" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('faq.shared_hosting_faq.t1') }}</h2>
                    </div>
                    <div class="rts-faq__accordion" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                        <div class="accordion accordion-flush" id="rts-accordion">
                            <div class="accordion-item active">
                                <div class="accordion-header" id="first">
                                    <h4 class="accordion-button collapse show" data-bs-toggle="collapse" data-bs-target="#item__one" aria-expanded="false" aria-controls="item__one">
                                        {{ cms('faq.shared_hosting_faq.t2') }}
                                    </h4>
                                </div>
                                <div id="item__one" class="accordion-collapse collapse collapse show" aria-labelledby="first" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('faq.shared_hosting_faq.t3') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="two">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__two" aria-expanded="false" aria-controls="item__two">
                                        {{ cms('faq.shared_hosting_faq.t4') }}
                                    </h4>
                                </div>
                                <div id="item__two" class="accordion-collapse collapse" aria-labelledby="two" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('faq.shared_hosting_faq.t5') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="three">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__three" aria-expanded="false" aria-controls="item__three">
                                        {{ cms('faq.shared_hosting_faq.t6') }}
                                    </h4>
                                </div>
                                <div id="item__three" class="accordion-collapse collapse" aria-labelledby="three" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('faq.shared_hosting_faq.t7') }}
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <div class="accordion-header" id="four">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__four" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('faq.shared_hosting_faq.t8') }}
                                    </h4>
                                </div>
                                <div id="item__four" class="accordion-collapse collapse" aria-labelledby="four" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('faq.shared_hosting_faq.t9') }}
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header" id="five">
                                    <h4 class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#item__five" aria-expanded="false" aria-controls="item__four">
                                        {{ cms('faq.shared_hosting_faq.t10') }}
                                    </h4>
                                </div>
                                <div id="item__five" class="accordion-collapse collapse" aria-labelledby="five" data-bs-parent="#rts-accordion">
                                    <div class="accordion-body">
                                        {{ cms('faq.shared_hosting_faq.t11') }}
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

    <!-- CONTACT START -->
    <section class="rts-contact-form bg-white no-bg border-bottom-light pb--120">
        <div class="container">
            <div class="row gy-30 justify-content-center">
                <div class="col-xl-6 col-lg-6 col-md-10">
                    <div class="contact-form">
                        <div class="contact-form__content" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">
                            <div class="contact-form__content--image">
                                <img src="{{ cms_img(cms('faq.contact_start.i1')) }}" width="260" height="188" alt="">
                            </div>
                            <h1 class="contact-form__content--title">
                                {{ cms('faq.contact_start.t2') }}
                            </h1>
                            <p class="contact-form__content--description">
                                {{ cms('faq.contact_start.t3') }}
                            </p>
                            <div class="contact__shape support-page">
                                <img src="{{ cms_img(cms('faq.contact_start.i4')) }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6 offset-xl-1 col-md-10">
                    <div class="form">
                        <h5>{{ cms('faq.contact_start.t5') }}</h5>
                        <form class="form__content" id="send-message" method="post" action="{{ route('contact.send') }}">
                            @csrf
                            @include('Frontend.Partials.contact-feedback')
                            <div class="form__control">
                                <input type="text" class="input-form" placeholder="{{ cms('faq.contact_start.t6') }}" required name="name" id="name" value="{{ old('name') }}">
                                <input type="email" class="input-form" placeholder="{{ cms('faq.contact_start.t7') }}" required name="email" id="email" value="{{ old('email') }}">
                            </div>
                            <div class="form__control">
                                <input type="text" class="input-form" placeholder="{{ cms('faq.contact_start.t8') }}" required name="phone" id="phone" value="{{ old('phone') }}">
                                <select name="country" id="country" class="input-form">
                                    <option value="">{{ cms('faq.contact_start.t9') }}</option>
                                    <option value="Bangladesh">{{ cms('faq.contact_start.t10') }}</option>
                                    <option value="India">{{ cms('faq.contact_start.t11') }}</option>
                                    <option value="Pakistan">{{ cms('faq.contact_start.t12') }}</option>
                                    <option value="Nepal">{{ cms('faq.contact_start.t13') }}</option>
                                    <option value="Maldives">{{ cms('faq.contact_start.t14') }}</option>
                                </select>
                            </div>

                            <textarea name="message" id="message" cols="30" rows="10" placeholder="{{ cms('faq.contact_start.t15') }}" required>{{ old('message') }}</textarea>
                            <input type="checkbox" name="checkbox" id="checkbox">
                            <label for="checkbox">
                                {{ cms('faq.contact_start.t16') }}
                            </label>
                            <button type="submit" class="submit__btn">{{ cms('faq.contact_start.t17') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CONTACT END -->

    <!-- FOOTER AREA -->
    @include('Frontend.Includes.Footers.footerTwo')
    <!-- FOOTER AREA END -->
@endsection