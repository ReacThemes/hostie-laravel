@php
    $menu = menu_items();
    $extraPages = \App\Models\CustomPage::inMenu()->get()->map(fn ($p) => ['url' => $p->url(), 'title' => $p->title]);
@endphp
<nav class="rts-header__menu" id="mobile-menu">
    <div class="hostie-menu">
        <ul class="list-unstyled hostie-desktop-menu">
            @foreach ($menu as $item)
                @php
                    $type = $item['type'] ?? 'link';
                    $kids = array_values(array_filter($item['children'] ?? [], fn ($c) => filled($c['label'] ?? null)));
                @endphp
                @if ($type === 'link' || empty($kids))
                    <li class="menu-item">
                        <a href="{{ cms_url($item['url'] ?? '#') }}" class="hostie-dropdown-main-element">{{ $item['label'] }}</a>
                    </li>
                @elseif ($type === 'homes')
                    <li class="menu-item hostie-has-dropdown">
                        <a href="{{ cms_url($item['url'] ?? '#') }}" class="hostie-dropdown-main-element">{{ $item['label'] }}</a>
                        <div class="has-homemenu">
                            <div class="row gx-5 row-cols-1 row-cols-md-2 row-cols-lg-4 row-cols-xl-5">
                                @foreach ($kids as $child)
                                    <div class="col homemenu">
                                        @if (filled($child['icon'] ?? null))
                                            <div class="homemenu-thumb mb-15">
                                                <a href="{{ cms_url($child['url'] ?? '#') }}">
                                                    <img src="{{ cms_img($child['icon']) }}" alt="{{ $child['label'] }}" loading="lazy">
                                                </a>
                                            </div>
                                        @endif
                                        <div class="homemenu-content text-center">
                                            <h4 class="homemenu-title">
                                                <a href="{{ cms_url($child['url'] ?? '#') }}">{{ $child['label'] }}</a>
                                            </h4>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </li>
                @elseif ($type === 'mega')
                    @php
                        $cols = max(1, min(4, (int) ($item['columns'] ?? 4)));
                        $chunks = array_chunk($kids, (int) ceil(count($kids) / $cols));
                    @endphp
                    <li class="menu-item hostie-has-dropdown mega-menu{{ $cols > 2 ? ' big' : '' }}">
                        <a href="{{ cms_url($item['url'] ?? '#') }}" class="hostie-dropdown-main-element">{{ $item['label'] }}</a>
                        <div class="rts-mega-menu">
                            <div class="wrapper">
                                <div class="row g-0">
                                    @foreach ($chunks as $chunk)
                                        <div class="col-lg-{{ intdiv(12, $cols) }}">
                                            <ul class="mega-menu-item">
                                                @foreach ($chunk as $child)
                                                    <li>
                                                        <a href="{{ cms_url($child['url'] ?? '#') }}">
                                                            @if (filled($child['icon'] ?? null))<img src="{{ cms_img($child['icon']) }}" alt="icon">@endif
                                                            <div class="info">
                                                                <p>{{ $child['label'] }}</p>
                                                                @if (filled($child['description'] ?? null))<span>{{ $child['description'] }}</span>@endif
                                                            </div>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </li>
                @else
                    <li class="menu-item hostie-has-dropdown">
                        <a href="{{ cms_url($item['url'] ?? '#') }}" class="hostie-dropdown-main-element">{{ $item['label'] }}</a>
                        <ul class="hostie-submenu list-unstyled menu-pages">
                            @foreach ($kids as $child)
                                <li class="nav-item"><a class="nav-link" href="{{ cms_url($child['url'] ?? '#') }}">{{ $child['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @endif
            @endforeach
            @if ($extraPages->isNotEmpty())
                <li class="menu-item hostie-has-dropdown">
                    <a href="#" class="hostie-dropdown-main-element">{{ cms('global.menu.custom_label') }}</a>
                    <ul class="hostie-submenu list-unstyled menu-pages">
                        @foreach ($extraPages as $cp)
                            <li class="nav-item"><a class="nav-link" href="{{ $cp['url'] }}">{{ $cp['title'] }}</a></li>
                        @endforeach
                    </ul>
                </li>
            @endif
        </ul>
    </div>
</nav>
