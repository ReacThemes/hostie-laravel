<div id="side-bar" class="side-bar header-two">
    <button class="close-icon-menu" aria-label="Close Menu"><i class="fa-sharp fa-thin fa-xmark"></i></button>
    <!-- mobile menu area start -->
    <div class="mobile-menu-main">
        <nav class="nav-main mainmenu-nav mt--30">
            <ul class="mainmenu metismenu" id="mobile-menu-active">
                @php
                    $menu = menu_items();
                    $extraPages = \App\Models\CustomPage::inMenu()->get()->map(fn ($p) => ['url' => $p->url(), 'title' => $p->title]);
                @endphp
                @foreach ($menu as $item)
                    @php $kids = array_values(array_filter($item['children'] ?? [], fn ($c) => filled($c['label'] ?? null))); @endphp
                    @if (($item['type'] ?? 'link') === 'link' || empty($kids))
                        <li>
                            <a href="{{ cms_url($item['url'] ?? '#') }}" class="main">{{ $item['label'] }}</a>
                        </li>
                    @else
                        <li class="has-droupdown">
                            <a href="#" class="main">{{ $item['label'] }}</a>
                            <ul class="submenu mm-collapse">
                                @foreach ($kids as $child)
                                    <li><a class="mobile-menu-link" href="{{ cms_url($child['url'] ?? '#') }}">{{ $child['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                @endforeach
                @if ($extraPages->isNotEmpty())
                    <li class="has-droupdown">
                        <a href="#" class="main">{{ cms('global.menu.custom_label') }}</a>
                        <ul class="submenu mm-collapse">
                            @foreach ($extraPages as $cp)
                                <li><a class="mobile-menu-link" href="{{ $cp['url'] }}">{{ $cp['title'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @endif
            </ul>
        </nav>

        <ul class="social-area-one pl--20 mt--100">
            <li><a href="{{ cms_url(cms('menu_mobile.top.l93')) }}" aria-label="social-link" target="_blank"><i class="fa-brands fa-linkedin"></i></a></li>
            <li><a href="{{ cms_url(cms('menu_mobile.top.l94')) }}" aria-label="social-link" target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
            <li><a href="{{ cms_url(cms('menu_mobile.top.l95')) }}" aria-label="social-link" target="_blank"><i class="fa-brands fa-youtube"></i></a></li>
            <li><a href="{{ cms_url(cms('menu_mobile.top.l96')) }}" aria-label="social-link" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
        </ul>
    </div>
    <!-- mobile menu area end -->
</div>