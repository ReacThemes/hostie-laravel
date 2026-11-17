@extends('Frontend.Layouts.app')
@section('title', cms('error.seo.title'))
@section('content')
    <div class="rts-error-section">
        <div class="section-inner">
            <img src="{{ cms_img(cms('error.top.i1')) }}" alt="">
            <div class="wrapper-para mt--45">
                <h3 class="title">{{ cms('error.top.t2') }}</h3>
                <p class="disc">
                    {{ cms('error.top.t3') }} <br> {{ cms('error.top.t4') }}
                </p>
                <a href="{{ cms_url(cms('error.top.l5')) }}" class="rts-btn btn__long btn-primary m-auto">{{ cms('error.top.t6') }}</a>
            </div>
        </div>
    </div>
@endsection