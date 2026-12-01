<footer class="rts-footer game-footer section__padding">
    <div class="container">
        <div class="row">
            <!-- widget -->
            <div class="col-lg-3 col-md-5 col-sm-6 rts-footer__widget--column">
                <div class="rts-footer__widget footer__widget w-300">
                    <a href="{{ cms_url(cms('footer_five.top.l1')) }}" class="footer__logo">
                        <img src="{{ cms_img(cms('footer_five.top.i2')) }}" alt="footer_logo">
                    </a>
                    <p class="brand-desc">{{ cms('footer_five.top.t3') }}</p>
                    <div class="separator site-default-border"></div>
                    <div class="payment__method">
                        <h5>{{ cms('footer_five.top.t4') }}</h5>
                        <ul>
                            <li><img src="{{ cms_img(cms('footer_five.top.i5')) }}" alt=""></li>
                            <li><img src="{{ cms_img(cms('footer_five.top.i6')) }}" alt=""></li>
                            <li><img src="{{ cms_img(cms('footer_five.top.i7')) }}" alt=""></li>
                            <li><img src="{{ cms_img(cms('footer_five.top.i8')) }}" alt=""></li>
                            <li><img src="{{ cms_img(cms('footer_five.top.i9')) }}" alt=""></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- widget end -->
            <!-- widget -->
            <div class="col-lg-2 col-md-3 col-sm-6 rts-footer__widget--column">
                <div class="rts-footer__widget footer__widget extra-padding">
                    <h5 class="widget-title">{{ cms('footer_five.top.t10') }}</h5>
                    <div class="rts-footer__widget--menu ">
                        <ul>
                            <li><a href="{{ cms_url(cms('footer_five.top.l11')) }}">{{ cms('footer_five.top.t12') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l13')) }}">{{ cms('footer_five.top.t14') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l15')) }}">{{ cms('footer_five.top.t16') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l17')) }}">{{ cms('footer_five.top.t18') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l19')) }}">{{ cms('footer_five.top.t20') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l21')) }}">{{ cms('footer_five.top.t22') }}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- widget end -->
            <!-- widget -->
            <div class="col-lg-2 col-md-4 col-sm-6 rts-footer__widget--column">
                <div class="rts-footer__widget footer__widget extra-padding">
                    <h5 class="widget-title">{{ cms('footer_five.top.t23') }}</h5>
                    <div class="rts-footer__widget--menu ">
                        <ul>
                            <li><a href="{{ cms_url(cms('footer_five.top.l24')) }}">{{ cms('footer_five.top.t25') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l26')) }}">{{ cms('footer_five.top.t27') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l28')) }}">{{ cms('footer_five.top.t29') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l30')) }}">{{ cms('footer_five.top.t31') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l32')) }}">{{ cms('footer_five.top.t33') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l34')) }}">{{ cms('footer_five.top.t35') }}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- widget end -->
            <!-- widget -->
            <div class="col-lg-2 col-md-6 col-sm-6 rts-footer__widget--column">
                <div class="rts-footer__widget footer__widget">
                    <h5 class="widget-title">{{ cms('footer_five.top.t36') }}</h5>
                    <div class="rts-footer__widget--menu">
                        <ul>
                            <li><a href="{{ cms_url(cms('footer_five.top.l37')) }}">{{ cms('footer_five.top.t38') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l39')) }}">{{ cms('footer_five.top.t40') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l41')) }}">{{ cms('footer_five.top.t42') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l43')) }}">{{ cms('footer_five.top.t44') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l45')) }}">{{ cms('footer_five.top.t46') }}</a></li>
                            <li><a href="{{ cms_url(cms('footer_five.top.l47')) }}">{{ cms('footer_five.top.t48') }}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- widget end -->
            <!-- widget -->
            <div class="col-lg-3 col-md-6 rts-footer__widget--column">
                <div class="rts-footer__widget footer__widget">
                    <h5 class="widget-title">{{ cms('footer_five.top.t49') }}</h5>
                    <p>{{ cms('footer_five.top.t50') }}</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" id="newsletter" class="newsletter mx-40">
                        @csrf
                        <div style="position:absolute;left:-9999px;top:-9999px" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                        @if (session('newsletter_status'))<p style="color:#1e6b34;font-size:14px;margin-bottom:8px">{{ session('newsletter_status') }}</p>@endif
                        @if ($errors->newsletter->any())<p style="color:#b3261e;font-size:14px;margin-bottom:8px">{{ $errors->newsletter->first() }}</p>@endif
                        <input type="email" class="home-one" name="email" placeholder="{{ cms('footer_five.top.t51') }}" required>
                        <span class="icon"><i class="fa-regular fa-envelope-open"></i></span>
                        <button type="submit"><i class="fa-regular fa-arrow-right"></i></button>
                    </form>
                    <div class="social__media">
                        <h5>{{ cms('footer_five.top.t52') }}</h5>
                        <div class="social__media--list">
                            <a href="#" class="media"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#" class="media"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#" class="media"><i class="fa-brands fa-linkedin"></i></a>
                            <a href="#" class="media"><i class="fa-brands fa-x-twitter"></i></a>
                            <a href="#" class="media"><i class="fa-brands fa-behance"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- widget end -->
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="rts-footer__copyright text-center">
                <p>{{ cms('footer_five.top.t53') }}</p>
            </div>
        </div>
    </div>
</footer>