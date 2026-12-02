<?php

use App\Cms\Cms;

if (! function_exists('asset_v')) {
    /** asset() URL with a version stamp (file modified time) so long browser caching never serves stale CSS/JS. */
    function asset_v(string $path): string
    {
        $file = public_path($path);

        return asset($path).(is_file($file) ? '?v='.filemtime($file) : '');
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

        $value = isset($parts[2]) ? ($section[$parts[2]] ?? $default) : $section;

        return cms_placeholders($value);
    }
}

if (! function_exists('cms_placeholders')) {
    /** {year} in any text becomes the current year, so copyright lines stay up to date. */
    function cms_placeholders(mixed $value): mixed
    {
        if (is_string($value)) {
            return str_contains($value, '{year}') ? str_replace('{year}', date('Y'), $value) : $value;
        }
        if (is_array($value)) {
            return array_map('cms_placeholders', $value);
        }

        return $value;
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
