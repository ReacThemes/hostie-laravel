@php
    $t = cms('global.tracking');
    $skip = ! empty($t['exclude_admins']) && auth()->check() && auth()->user()->isAdmin();
    $consent = ! empty($t['consent_required']);
    // IDs are validated again here so a bad value can never inject script code.
    $meta = preg_match('/^\d{5,20}$/', (string) $t['meta_pixel_id']) ? $t['meta_pixel_id'] : null;
    $ga4 = preg_match('/^G-[A-Z0-9]{4,15}$/', (string) $t['ga4_id']) ? $t['ga4_id'] : null;
    $gtm = preg_match('/^GTM-[A-Z0-9]{4,10}$/', (string) $t['gtm_id']) ? $t['gtm_id'] : null;
    $tiktok = preg_match('/^[A-Z0-9]{8,32}$/', (string) $t['tiktok_pixel_id']) ? $t['tiktok_pixel_id'] : null;
    $hasAnything = $meta || $ga4 || $gtm || $tiktok || filled($t['head_code']) || filled($t['body_code']);
@endphp
@if (! $skip && $hasAnything)
    <script>
        window.__loadTracking = function () {
            if (window.__trackingLoaded) { return; }
            window.__trackingLoaded = true;
            @if ($meta)
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', @json($meta));
            fbq('track', 'PageView');
            @endif
            @if ($ga4)
            (function(){var s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id='+encodeURIComponent(@json($ga4));document.head.appendChild(s);})();
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            window.gtag = gtag;
            gtag('js', new Date());
            gtag('config', @json($ga4));
            @endif
            @if ($gtm)
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json($gtm));
            @endif
            @if ($tiktok)
            !function(w,d,t){w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript",o.async=!0,o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};ttq.load(@json($tiktok));ttq.page();}(window,document,'ttq');
            @endif
            @if ($consent)
            ['cms-head-code', 'cms-body-code'].forEach(function (id, i) {
                var tpl = document.getElementById(id);
                if (!tpl) { return; }
                var target = i === 0 ? document.head : document.body;
                Array.prototype.slice.call(tpl.content.childNodes).forEach(function (node) {
                    if (node.nodeName === 'SCRIPT') {
                        var s = document.createElement('script');
                        Array.prototype.slice.call(node.attributes).forEach(function (a) { s.setAttribute(a.name, a.value); });
                        s.text = node.textContent;
                        target.appendChild(s);
                    } else {
                        target.appendChild(node.cloneNode(true));
                    }
                });
            });
            @endif
        };
        @if ($consent)
        (function () {
            var saved = null;
            try { saved = localStorage.getItem('cookie_consent'); } catch (e) {}
            // wait for the page body so the saved custom <head>/<body> code can be inserted
            if (saved === 'granted') { document.addEventListener('DOMContentLoaded', window.__loadTracking); }
        })();
        @else
        window.__loadTracking();
        @endif
    </script>
    @if ($consent)
        <template id="cms-head-code">{!! $t['head_code'] !!}</template>
        <template id="cms-body-code">{!! $t['body_code'] !!}</template>
    @else
        {!! $t['head_code'] !!}
    @endif
@endif
