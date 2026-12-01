<header class="rts-header style-five header__default">
    <div class="container p--0">
        <div class="row">
            <div class="rts-header__wrapper">
                <!-- FOR LOGO -->
                <div class="rts-header__logo">
                    <a href="{{ cms_url(cms('header_three.for_logo.l1')) }}" class="site-logo">
                        <img src="{{ cms_img(cms('header_three.for_logo.i2')) }}" alt="Hostie">
                    </a>
                </div>
                <!-- FOR NAVIGATION MENU -->
                @include('Frontend.Includes.Partials.navbar')
                <!-- FOR HEADER RIGHT -->
                <div class="rts-header__right">
                    <a href="{{ cms_url(cms('header_three.for_header_right.l1')) }}" class="login__btn">{{ cms('header_three.for_header_right.t2') }}</a>
                    <button id="menu-btn" class="mobile__active menu-btn"><i class="fa-sharp fa-solid fa-bars"></i></button>
                </div>
            </div>
        </div>
    </div>
</header>