@php
    $t = cms('global.tracking');
    $skip = ! empty($t['exclude_admins']) && auth()->check() && auth()->user()->isAdmin();
    $consent = ! empty($t['consent_required']);
    $gtm = preg_match('/^GTM-[A-Z0-9]{4,10}$/', (string) $t['gtm_id']) ? $t['gtm_id'] : null;
    $any = $gtm || preg_match('/^\d{5,20}$/', (string) $t['meta_pixel_id']) || preg_match('/^G-[A-Z0-9]{4,15}$/', (string) $t['ga4_id'])
        || preg_match('/^[A-Z0-9]{8,32}$/', (string) $t['tiktok_pixel_id']) || filled($t['head_code']) || filled($t['body_code']);
@endphp
@if (! $skip && $any)
    @if (! $consent)
        @if ($gtm)
            <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        @endif
        {!! $t['body_code'] !!}
    @else
        <div id="cookie-consent" role="dialog" aria-label="Cookie consent" style="display:none;position:fixed;left:16px;right:16px;bottom:16px;z-index:99999;max-width:720px;margin:0 auto;background:#111827;color:#fff;border-radius:12px;padding:16px 20px;box-shadow:0 10px 30px rgba(0,0,0,.35);font-size:14px;line-height:1.5">
            <div style="display:flex;gap:16px;align-items:center;flex-wrap:wrap">
                <span style="flex:1 1 280px">{{ $t['consent_text'] }}</span>
                <span style="display:flex;gap:8px">
                    <button type="button" id="cookie-decline" style="background:transparent;color:#fff;border:1px solid #6b7280;border-radius:8px;padding:8px 16px;cursor:pointer">{{ $t['consent_decline'] }}</button>
                    <button type="button" id="cookie-accept" style="background:#f5c518;color:#111;border:0;border-radius:8px;padding:8px 18px;font-weight:600;cursor:pointer">{{ $t['consent_accept'] }}</button>
                </span>
            </div>
        </div>
        <script>
            (function () {
                var box = document.getElementById('cookie-consent'), saved = null;
                try { saved = localStorage.getItem('cookie_consent'); } catch (e) {}
                if (saved === null) { box.style.display = 'block'; }
                function choose(v) {
                    try { localStorage.setItem('cookie_consent', v); } catch (e) {}
                    box.style.display = 'none';
                    if (v === 'granted' && window.__loadTracking) { window.__loadTracking(); }
                }
                document.getElementById('cookie-accept').addEventListener('click', function () { choose('granted'); });
                document.getElementById('cookie-decline').addEventListener('click', function () { choose('denied'); });
            })();
        </script>
    @endif
@endif
