@php $f = cms('global.footer'); $b = cms('global.brand'); @endphp
<footer class="rts-footer transparent footer-style-default">
    <div class="container">
        <div class="row">
            <!-- widget -->
            <div class="col-lg-3 col-md-6 col-sm-6 rts-footer__widget--column">
                <div class="rts-footer__widget footer__widget w-230">
                    <a href="#" class="footer__logo">
                        @php $flw = max(0, min(600, (int) ($b['footer_logo_width'] ?? 0))); @endphp
                        <img src="{{ cms_img($b['footer_logo'], $flw ? 2 * $flw : 1400) }}" alt="footer_logo" @if($flw) style="width:{{ $flw }}px;max-width:100%;height:auto" @endif>
                    </a>
                    <p class="brand-desc address">{!! nl2br(e($f['address'])) !!}</p>
                    <div class="separator site-default-border"></div>

                    <div class="contact-method">
                        <a href="tel:{{ $f['phone_link'] }}"><span><i class="fa-regular fa-phone"></i></span>{{ $f['phone_label'] }}</a>
                        <a href="mailto:{{ $f['email'] }}"><span><i class="fa-light fa-envelope"></i></span>{{ $f['email'] }}</a>
                    </div>
                </div>
            </div>
            <!-- widget end -->
            <!-- widget -->
            <div class="col-lg-3 col-md-3 col-sm-6 rts-footer__widget--column">
                <div class="rts-footer__widget footer__widget extra-padding">
                    <h5 class="widget-title">{{ $f['col1_title'] }}</h5>
                    <div class="rts-footer__widget--menu ">
                        <ul>
                            @foreach ($f['col1_links'] as $l)
                                <li><a href="{{ cms_url($l['url']) }}">{{ $l['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <!-- widget end -->
            <!-- widget -->
            <div class="col-lg-3 col-md-6 col-sm-6 rts-footer__widget--column">
                <div class="rts-footer__widget footer__widget">
                    <h5 class="widget-title">{{ $f['col2_title'] }}</h5>
                    <div class="rts-footer__widget--menu">
                        <ul>
                            @foreach ($f['col2_links'] as $l)
                                <li><a href="{{ cms_url($l['url']) }}">{{ $l['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <!-- widget end -->
            <!-- widget -->
            <div class="col-lg-3 col-md-6 col-sm-6 rts-footer__widget--column">
                <div class="rts-footer__widget footer__widget">
                    <h5 class="widget-title">{{ $f['newsletter_title'] }}</h5>
                    <p>{{ $f['newsletter_text'] }}</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" id="newsletter" class="newsletter">
                        @csrf
                        <div style="position:absolute;left:-9999px;top:-9999px" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                        @if (session('newsletter_status'))<p style="color:#1e6b34;font-size:14px;margin-bottom:8px">{{ session('newsletter_status') }}</p>@endif
                        @if ($errors->newsletter->any())<p style="color:#b3261e;font-size:14px;margin-bottom:8px">{{ $errors->newsletter->first() }}</p>@endif
                        <input type="email" name="email" placeholder="{{ $f['newsletter_placeholder'] }}" required>
                        <span class="icon"><i class="fa-regular fa-envelope-open"></i></span>
                        <button type="submit"><i class="fa-regular fa-arrow-right"></i></button>
                    </form>
                    <div class="social__media">
                        <h5>{{ $f['social_title'] }}</h5>
                        <div class="social__media--list">
                            @foreach ($f['social'] as $soc)
                                <a href="{{ cms_url($soc['url']) }}" class="media"><i class="{{ $soc['icon'] }}"></i></a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <!-- widget end -->
        </div>
    </div>
</footer>
<div class="rts-footer__copyright-two bg-transparent">
    <div class="container">
        <div class="row">
            <div class="rts-footer__copyright-two__wrapper">
                <p class="copyright">{{ $f['copyright'] }}</p>
                <div class="payment__method">
                    <ul>
                        @foreach ($f['payments'] as $pay)
                            <li><img src="{{ cms_img($pay['image']) }}" alt=""></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>