<header class="rts-header style-three header__default">
    <div class="container">
        <div class="row">
            <div class="rts-header__wrapper">
                <!-- FOR LOGO -->
                <div class="rts-header__logo">
                    <a href="{{ cms_url(cms('header_two.for_logo.l1')) }}" class="site-logo">
                        <img class="logo-white" src="{{ cms_img(cms('header_two.for_logo.i2')) }}" alt="Hostie">
                        <img class="logo-dark" src="{{ cms_img(cms('header_two.for_logo.i3')) }}" alt="Hostie">
                    </a>
                </div>
                <!-- FOR NAVIGATION MENU -->
                @include('Frontend.Includes.Partials.navbar')
                <!-- FOR HEADER RIGHT -->
                <div class="rts-header__right">
                    <div class="button-area">
                        <div class="login-btn has-dropdown">
                            <a href="{{ cms_url(cms('header_two.for_header_right.l1')) }}" class="login__btn transparent"><i class="fa-regular fa-user"></i>{{ cms('header_two.for_header_right.t2') }}</a>
                        </div>
                        <a href="{{ cms_url(cms('header_two.for_header_right.l3')) }}" class="get-started__btn">{{ cms('header_two.for_header_right.t4') }}</a>
                    </div>
                    <button id="menu-btn" class="mobile__active menu-btn"><i class="fa-sharp fa-solid fa-bars"></i></button>
                </div>
            </div>
        </div>
    </div>
</header>