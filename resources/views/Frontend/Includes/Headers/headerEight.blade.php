 <header class="rts-header top-0 header__style__eleven">
    <div class="container">
        <div class="row">
            <div class="rts-header__wrapper">
                <!-- FOR LOGO -->
                <div class="rts-header__logo">
                    <a href="{{ cms_url(cms('header_eight.for_logo.l1')) }}" class="site-logo">
                        <img class="logo__class" src="{{ cms_img(cms('header_eight.for_logo.i2')) }}" alt="Hostie">
                    </a>
                </div>
                <!-- FOR NAVIGATION MENU -->
                @include('Frontend.Includes.Partials.navbar')
                <!-- FOR HEADER RIGHT -->
                <div class="rts-header__right">
                    <div class="button-area d-flex gap-5 align-items-center">
                        <a href="{{ cms_url(cms('header_eight.for_header_right.l1')) }}" class="login__btn d-flex gap-2 align-items-center"><i class="fa-regular fa-user"></i>{{ cms('header_eight.for_header_right.t2') }}</a>
                        <a href="{{ cms_url(cms('header_eight.for_header_right.l3')) }}" class="get-started__btn">{{ cms('header_eight.for_header_right.t4') }}</a>
                    </div>
                    <button id="menu-btn" class="mobile__active menu-btn"><i class="fa-sharp fa-solid fa-bars"></i></button>
                </div>
            </div>
        </div>
    </div>
</header>