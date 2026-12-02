{{-- Social profile links from Site Settings > Footer > Social links. $tag: 'li' to wrap each link in <li>; $class: link class --}}
@foreach ((array) cms('global.footer.social') as $soc)
    @continue(blank($soc['url'] ?? null) || blank($soc['icon'] ?? null))
    @php $name = \App\Cms\Pages\GlobalPage::SOCIAL_PLATFORMS[$soc['icon']] ?? 'Social media'; @endphp
    @if (($tag ?? null) === 'li')<li>@endif<a href="{{ cms_url($soc['url']) }}" @class([$class ?? null]) aria-label="{{ $name }}" title="{{ $name }}" target="_blank" rel="noopener"><i class="{{ $soc['icon'] }}" aria-hidden="true"></i></a>@if (($tag ?? null) === 'li')</li>@endif
@endforeach
