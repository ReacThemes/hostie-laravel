@extends('Frontend.Layouts.app')
@section('title', cms('knowledgebase.seo.title'))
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
                        <span class="starting__price" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('knowledgebase.header_area.t1') }}</span>
                        <h1 class="banner-title" data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">
                            {{ cms('knowledgebase.header_area.t2') }}
                        </h1>
                        <p class="slogan" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800"> {{ cms('knowledgebase.header_area.t3') }}</p>
                        <div class="hosting-action">
                            <a href="{{ cms_url(cms('knowledgebase.header_area.l4')) }}" class="btn__two secondary__bg secondary__color">{{ cms('knowledgebase.header_area.t5') }} <i class="fa-regular fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="rts-hosting-banner__image mt-md-5">
                        <img src="{{ cms_img(cms('knowledgebase.header_area.i6')) }}" alt="">
                        <img class="shape-image one" src="{{ cms_img(cms('knowledgebase.header_area.i7')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- shared hosting banner end-->

    <!-- KNOWLEDGE BASE ITEM -->
    <div class="rts-knowledgebase pt--120 pb--60">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-4 col-lg-5">
                    <div class="rts-sidebar">
                        <div class="rts-single-widget category-widget knowledge__tab__section">
                            <h4 class="widget-title">{{ cms('knowledgebase.knowledge_base_item.t1') }}</h4>
                            <ul class="list-unstyled cat__counter nav nav-tabs" id="myTab" role="tablist">

                                <li class="single-cat nav-item" role="presentation">
                                    <button class="button-tab" id="share-hosting" data-bs-toggle="tab" data-bs-target="#share-hosting-tab" type="button" role="tab" aria-controls="share-hosting" aria-selected="true" tabindex="0">{{ cms('knowledgebase.knowledge_base_item.t2') }} <span>{{ cms('knowledgebase.knowledge_base_item.t3') }}</span></button>
                                </li>

                                <li class="single-cat nav-item" role="presentation">
                                    <button class="button-tab" id="ssl" data-bs-toggle="tab" data-bs-target="#ssl-tab" type="button" role="tab" aria-controls="ssl" aria-selected="false" tabindex="0">{{ cms('knowledgebase.knowledge_base_item.t4') }} <span>{{ cms('knowledgebase.knowledge_base_item.t5') }}</span></button>
                                </li>
                                <li class="single-cat nav-item" role="presentation">
                                    <button class="button-tab" id="domain-transfer" data-bs-toggle="tab" data-bs-target="#domain-transfer-tab" type="button" role="tab" aria-controls="domain-transfer" aria-selected="false" tabindex="0">{{ cms('knowledgebase.knowledge_base_item.t6') }} <span>{{ cms('knowledgebase.knowledge_base_item.t7') }}</span></button>
                                </li>
                                <li class="single-cat nav-item" role="presentation">
                                    <button class="button-tab" id="cloud-hosting" data-bs-toggle="tab" data-bs-target="#cloud-hosting-tab" type="button" role="tab" aria-controls="cloud-hosting" aria-selected="false" tabindex="0">{{ cms('knowledgebase.knowledge_base_item.t8') }} <span>{{ cms('knowledgebase.knowledge_base_item.t9') }}</span></button>
                                </li>
                                <li class="single-cat nav-item" role="presentation">
                                    <button class="button-tab" id="dedicated" data-bs-toggle="tab" data-bs-target="#dedicated-tab" type="button" role="tab" aria-controls="dedicated" aria-selected="false" tabindex="0">{{ cms('knowledgebase.knowledge_base_item.t10') }} <span>{{ cms('knowledgebase.knowledge_base_item.t11') }}</span></button>
                                </li>
                                <li class="single-cat nav-item" role="presentation">
                                    <button class="button-tab" id="email-service" data-bs-toggle="tab" data-bs-target="#email-service-tab" type="button" role="tab" aria-controls="email-service" aria-selected="false" tabindex="0">{{ cms('knowledgebase.knowledge_base_item.t12') }} <span>{{ cms('knowledgebase.knowledge_base_item.t13') }}</span></button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-7">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade active show knowledge__content" id="share-hosting-tab" role="tabpanel" aria-labelledby="share-hosting">
                            <div class="content-list">
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t14') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t15') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t16') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t17') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t18') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t19') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t20') }} </h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t21') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t22') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t23') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t24') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t25') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t26') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t27') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t28') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane  fade knowledge__content" id="ssl-tab" role="tabpanel" aria-labelledby="ssl">
                            <div class="content-list">
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t29') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t30') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t31') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t32') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t33') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t34') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t35') }} </h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t36') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t37') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t38') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t39') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t40') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t41') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t42') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t43') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane  fade knowledge__content" id="domain-transfer-tab" role="tabpanel" aria-labelledby="domain-transfer">
                            <div class="content-list">
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t44') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t45') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t46') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t47') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t48') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t49') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t50') }} </h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t51') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t52') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t53') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t54') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t55') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t56') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t57') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t58') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade  knowledge__content" id="cloud-hosting-tab" role="tabpanel" aria-labelledby="cloud-hosting">
                            <div class="content-list">
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t59') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t60') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t61') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t62') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t63') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t64') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t65') }} </h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t66') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t67') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t68') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t69') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t70') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t71') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t72') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t73') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade  knowledge__content" id="dedicated-tab" role="tabpanel" aria-labelledby="dedicated">
                            <div class="content-list">
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t74') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t75') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t76') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t77') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t78') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t79') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t80') }} </h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t81') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t82') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t83') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t84') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t85') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t86') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t87') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t88') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade  knowledge__content" id="email-service-tab" role="tabpanel" aria-labelledby="email-service">
                            <div class="content-list">
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t89') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t90') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t91') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t92') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t93') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t94') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t95') }} </h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t96') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t97') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t98') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t99') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t100') }}</p>
                                </div>
                                <div class="single-content">
                                    <h5>{{ cms('knowledgebase.knowledge_base_item.t101') }}</h5>
                                    <p class="icon-text"><span><i class="fa-regular fa-file-lines"></i></span>{{ cms('knowledgebase.knowledge_base_item.t102') }}</p>
                                    <p>{{ cms('knowledgebase.knowledge_base_item.t103') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- KNOWLEDGE BASE ITEM END -->

    <!-- SUPPORT AREA -->
    <div class="rts-support pb--60">
        <div class="container">
            <div class="row">
                <div class="rts-support__wrapper bg-white">
                    <div class="rts-support__wrapper--content">
                        <h3 class="title" data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('knowledgebase.support_area.t1') }}</h3>
                        <p data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('knowledgebase.support_area.t2') }}
                        </p>
                        <div class="feature" data-sal="slide-down" data-sal-delay="300" data-sal-duration="800">
                            <ul class="feature__list">
                                <li class="feature__item">{{ cms('knowledgebase.support_area.t3') }}</li>
                                <li class="feature__item">{{ cms('knowledgebase.support_area.t4') }}</li>
                            </ul>
                        </div>
                        <a href="{{ cms_url(cms('knowledgebase.support_area.l5')) }}" class="rts-btn rts-btn-primary support-btn">{{ cms('knowledgebase.support_area.t6') }} <i class="fa-regular fa-chevron-right"></i></a>
                    </div>
                    <div class="rts-support__wrapper--image" data-sal="slide-left" data-sal-delay="400" data-sal-duration="800">
                        <img src="{{ cms_img(cms('knowledgebase.support_area.i7')) }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- SUPPORT AREA END -->

    <!-- HOSTIE CTA -->
    <div class="rts-cta-two shared-page-bg ">
        <div class="container">
            <div class="row">
                <div class="rts-cta-two__wrapper">
                    <div class="cta__shape"></div>
                    <div class="cta-content">
                        <span data-sal="slide-down" data-sal-delay="100" data-sal-duration="800">{{ cms('knowledgebase.hostie_cta.t1') }}</span>
                        <h4 data-sal="slide-down" data-sal-delay="200" data-sal-duration="800">{{ cms('knowledgebase.hostie_cta.t2') }}</h4>
                    </div>
                    <div class="cta-btn">
                        <a href="#" class="contact__us primary__btn btn__two secondary__bg secondary__color">{{ cms('knowledgebase.hostie_cta.t3') }}</a>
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