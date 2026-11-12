<header class="rts-header header__with__bg header__default">
    <!-- HEADER TOP AREA -->
    <div class="rts-ht rts-ht__bg">
        <div class="container">
            <div class="row">
                <div class="rts-ht__wrapper">
                    <div class="rts-ht__email">
                        <a href="{{ cms_url(cms('header_seven.header_top_area.l1')) }}"><img src="assets/images/icon/email.svg" alt="" class="icon">{{ cms('header_seven.header_top_area.t2') }}</a>
                    </div>
                    <div class="rts-ht__promo">
                        <p><img class="icon" src="assets/images/icon/tag--group.svg" alt=""> {{ cms('header_seven.header_top_area.t3') }} <strong>{{ cms('header_seven.header_top_area.t4') }}</strong> {{ cms('header_seven.header_top_area.t5') }}</p>
                    </div>
                    <div class="rts-ht__links">
                        <div class="live-chat-has-dropdown">
                            <a href="#" class="live__chat"><img src="assets/images/icon/forum.svg" alt="" class="icon">{{ cms('header_seven.header_top_area.t6') }}</a>
                        </div>
                        <div class="login-btn-has-dropdown">
                            <a href="#" class="login__link"><img src="assets/images/icon/person.svg" alt="" class="icon">{{ cms('header_seven.header_top_area.t7') }}</a>
                            <div class="login-submenu">
                                <form action="#">
                                    <div class="form-inner">
                                        <div class="single-wrapper">
                                            <input type="email" placeholder="{{ cms('header_seven.header_top_area.t8') }}" required>
                                        </div>
                                        <div class="single-wrapper">
                                            <input type="password" placeholder="{{ cms('header_seven.header_top_area.t9') }}" required>
                                        </div>
                                        <div class="form-btn">
                                            <button type="submit" class="primary__btn">{{ cms('header_seven.header_top_area.t10') }}</button>
                                        </div>
                                        <a href="#" class="forgot-password">{{ cms('header_seven.header_top_area.t11') }}</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- HEADER TOP AREA END -->
    <div class="rts-menu">
        <div class="container">
            <div class="row">
                <div class="rts-header__wrapper">
                    <!-- FOR LOGO -->
                    <div class="rts-header__logo">
                        <a href="{{ cms_url(cms('header_seven.for_logo.l1')) }}" class="site-logo">
                            <img class="logo-white" src="{{ cms_img(cms('header_seven.for_logo.i2')) }}" alt="Hostie">
                            <img class="logo-dark" src="{{ cms_img(cms('header_seven.for_logo.i3')) }}" alt="Hostie">
                        </a>
                    </div>
                    <!-- FOR NAVIGATION MENU -->
                    @include('Frontend.Includes.Partials.navbar')
                    <!-- FOR HEADER RIGHT -->
                    <div class="rts-header__right">
                        <a href="{{ cms_url(cms('header_seven.for_header_right.l1')) }}" class="login__btn" target="_blank">{{ cms('header_seven.for_header_right.t2') }}</a>
                        <button id="menu-btn" class="mobile__active menu-btn"><i class="fa-sharp fa-solid fa-bars"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>