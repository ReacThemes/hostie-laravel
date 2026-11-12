@php $b = cms('global.brand'); $ht = cms('global.header_top'); $hm = cms('global.header'); @endphp
<header class="rts-header style-one header__default">
    <!-- HEADER TOP AREA -->
    <div class="rts-ht rts-ht__bg">
        <div class="container">
            <div class="row">
                <div class="rts-ht__wrapper">
                    <div class="rts-ht__email">
                        <a href="mailto:{{ $ht['email'] }}"><img src="{{asset('assets/images/icon/email.svg')}}" alt="" class="icon">{{ $ht['email'] }}</a>
                    </div>
                    <div class="rts-ht__promo">
                        <p><img class="icon" src="{{asset('assets/images/icon/tag--group.svg')}}" alt=""> {{ $ht['promo_before'] }} <strong>{{ $ht['promo_highlight'] }}</strong> {{ $ht['promo_after'] }}</p>
                    </div>
                    <div class="rts-ht__links">
                        <div class="live-chat-has-dropdown">
                            <a href="{{ cms_url($ht['chat_url']) }}" class="live__chat"><img src="{{asset('assets/images/icon/forum.svg')}}" alt="" class="icon">{{ $ht['chat_label'] }}</a>
                        </div>
                        <div class="login-btn-has-dropdown">
                            <a href="{{ whmcs_url(cms('global.whmcs.login_path') ?: 'clientarea.php') }}" class="login__link"><img src="{{asset('assets/images/icon/person.svg')}}" alt="" class="icon">{{ $ht['login_label'] }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- HEADER TOP AREA END -->
    <div class="container">
        <div class="row">
            <div class="rts-header__wrapper">
                <!-- FOR LOGO -->
                <div class="rts-header__logo">
                    <a href="{{ route('home') }}" class="site-logo">
                        <img class="logo-white" src="{{ cms_img($b['logo_light']) }}" alt="{{ $b['site_name'] }}">
                        <img class="logo-dark" src="{{ cms_img($b['logo_dark']) }}" alt="{{ $b['site_name'] }}">
                    </a>
                </div>
                <!-- FOR NAVIGATION MENU -->
                @include('Frontend.Includes.Partials.navbar')
                <!-- FOR HEADER RIGHT -->
                <div class="rts-header__right">
                    @include('Frontend.Includes.Currency.currency')
                    <a href="{{ cms_url($hm['button_url']) }}" class="login__btn" @if(!empty($hm['button_new_tab'])) target="_blank" @endif>{{ $hm['button_label'] }}</a>
                    <button id="menu-btn" aria-label="Menu" class="mobile__active menu-btn"><i class="fa-sharp fa-solid fa-bars"></i></button>
                </div>
            </div>
        </div>
    </div>
</header>