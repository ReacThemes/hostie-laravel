<?php

use App\Cms\Cms;

if (! function_exists('asset_v')) {
    /** asset() URL with a version stamp (file modified time) so long browser caching never serves stale CSS/JS. */
    function asset_v(string $path): string
    {
        $file = public_path($path);

        return asset($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}

if (! function_exists('cms')) {
    /**
     * cms('home.hero')            => the whole section (array)
     * cms('home.hero.title')      => a single field
     */
    function cms(string $key, mixed $default = null): mixed
    {
        $parts = explode('.', $key, 3);
        $section = Cms::section($parts[0], $parts[1] ?? '');

        if (! isset($parts[2])) {
            return $section;
        }

        return $section[$parts[2]] ?? $default;
    }
}

if (! function_exists('cms_img')) {
    function cms_img(?string $path, int $maxWidth = 1400, bool $original = false): string
    {
        return Cms::image($path, $maxWidth, $original);
    }
}

if (! function_exists('cms_url')) {
    function cms_url(?string $url): string
    {
        return Cms::url($url);
    }
}

if (! function_exists('whmcs_url')) {
    function whmcs_url(string $path = ''): string
    {
        return Cms::whmcs($path);
    }
}

if (! function_exists('whmcs_search_form')) {
    /** Attributes shared by every domain search / transfer form. */
    function whmcs_search_form(): array
    {
        $w = cms('global.whmcs');

        return ['action' => Cms::whmcs($w['cart_path'] ?: 'cart.php'), 'target' => ! empty($w['new_tab']) ? '_blank' : '_self'];
    }
}

if (! function_exists('menu_items')) {
    /** Main menu items, skipping blank rows. */
    function menu_items(): array
    {
        return array_values(array_filter(
            (array) (cms('menu.main.items') ?? []),
            fn ($i) => filled($i['label'] ?? null)
        ));
    }
}
