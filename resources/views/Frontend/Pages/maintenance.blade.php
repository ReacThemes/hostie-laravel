@extends('Frontend.Layouts.app')
@section('title', cms('maintenance.seo.title'))
@section('content')
    <div class="maintenance-home maintenance-standalone">
    <div class="rts-error-section maintenance">
        <div class="section-inner">
            <img src="{{ cms_img(cms('maintenance.top.i1')) }}" width="600" alt="image">
            <div class="wrapper-para mt--0">
                <h3 class="title">{{ cms('maintenance.top.t2') }}</h3>
                <p class="disc">
                    {{ cms('maintenance.top.t3') }} <br> {{ cms('maintenance.top.t4') }}
                </p>
                <a href="{{ cms_url(cms('maintenance.top.l5')) }}" class="rts-btn btn__long btn-primary m-auto">{{ cms('maintenance.top.t6') }}</a>
            </div>
        </div>
    </div>
    </div>
@endsection