<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Quick settings</x-slot>
        <x-slot name="afterHeader">
            <x-filament::button tag="a" :href="$siteUrl" target="_blank" icon="heroicon-o-arrow-top-right-on-square" color="gray" size="sm">View website</x-filament::button>
        </x-slot>

        @foreach ($groups as $title => $links)
            <div style="margin-bottom: 22px">
                <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;opacity:.6;margin-bottom:10px">{{ $title }}</div>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:12px">
                    @foreach ($links as [$label, $hint, $url, $icon])
                        <a href="{{ $url }}" style="display:flex;gap:12px;align-items:flex-start;padding:14px 16px;border:1px solid rgba(128,128,128,.28);border-radius:12px;text-decoration:none;color:inherit"
                           onmouseover="this.style.borderColor='rgb(245,158,11)'" onmouseout="this.style.borderColor='rgba(128,128,128,.28)'">
                            <x-filament::icon :icon="$icon" style="width:24px;height:24px;flex:none;color:rgb(245,158,11);margin-top:2px" />
                            <span>
                                <span style="display:block;font-weight:600;font-size:14px">{{ $label }}</span>
                                <span style="display:block;font-size:12.5px;opacity:.65;margin-top:2px">{{ $hint }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </x-filament::section>
</x-filament-widgets::widget>
