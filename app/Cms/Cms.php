<?php

namespace App\Cms;

use App\Models\CmsSection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Cms
{
    /** Hand-built CMS pages: key => class returning ['label' => ..., 'sections' => [...]] */
    public const PAGES = [
        'global' => Pages\GlobalPage::class,
        'home' => Pages\HomePage::class,
        'menu' => Pages\MenuPage::class,
    ];

    /** Every CMS page key: hand-built ones plus those generated into app/Cms/Generated/*.json */
    public static function pages(): array
    {
        static $keys;

        return $keys ??= array_values(array_unique(array_merge(
            array_keys(self::PAGES),
            array_map(fn ($f) => basename($f, '.json'), glob(app_path('Cms/Generated/*.json')) ?: [])
        )));
    }

    /** @var array<string, array> */
    protected static array $definitions = [];

    /** @var array<string, array> */
    protected static array $resolved = [];

    public static function definition(string $page): array
    {
        return self::$definitions[$page] ??= isset(self::PAGES[$page])
            ? (self::PAGES[$page])::definition()
            : json_decode(file_get_contents(app_path("Cms/Generated/$page.json")), true);
    }

    /** Default values for one section, derived from the field definitions. */
    public static function defaults(string $page, string $section): array
    {
        $def = self::definition($page)['sections'][$section] ?? null;

        return $def ? self::fieldDefaults($def['fields']) : [];
    }

    /** Data fields only: layout wrappers (section / tabs / heading) are flattened away. */
    public static function dataFields(array $fields): array
    {
        $out = [];
        foreach ($fields as $f) {
            $type = $f['type'] ?? '';
            if ($type === 'section') {
                $out = array_merge($out, self::dataFields($f['fields'] ?? []));
            } elseif ($type === 'tabs') {
                foreach ($f['tabs'] ?? [] as $tab) {
                    $out = array_merge($out, self::dataFields($tab['fields'] ?? []));
                }
            } elseif ($type !== 'heading') {
                $out[] = $f;
            }
        }

        return $out;
    }

    public static function fieldDefaults(array $fields): array
    {
        $out = [];
        foreach (self::dataFields($fields) as $f) {
            $out[$f['name']] = $f['default'] ?? null;
        }

        return $out;
    }

    /** Saved values for a page keyed by section (cached). */
    protected static function stored(string $page): array
    {
        return Cache::rememberForever("cms.$page", function () use ($page) {
            if (! Schema::hasTable('cms_sections')) {
                return [];
            }

            return CmsSection::where('page', $page)->pluck('data', 'section')->map(fn ($d) => $d ?? [])->all();
        });
    }

    /** Defaults overlaid with whatever the admin saved. */
    public static function section(string $page, string $section): array
    {
        return self::$resolved["$page.$section"] ??= array_replace(
            self::defaults($page, $section),
            self::stored($page)[$section] ?? []
        );
    }

    public static function save(string $page, string $section, array $data): void
    {
        CmsSection::updateOrCreate(['page' => $page, 'section' => $section], ['data' => $data]);
        self::flush($page);
    }

    public static function flush(?string $page = null): void
    {
        foreach ($page ? [$page] : self::pages() as $p) {
            Cache::forget("cms.$p");
        }
        self::$resolved = [];
    }

    /** Resolve an image value: bundled template asset or an uploaded file. */
    public static function image(?string $path, int $maxWidth = 1400, bool $original = false): string
    {
        if (! $path) {
            return '';
        }
        if (preg_match('#^(https?:)?//#', $path)) {
            return $path;
        }
        if (str_starts_with($path, 'assets/')) {
            return asset($path);
        }

        if (! $original) {
            $path = self::optimized($path, $maxWidth);
        }

        // asset() follows the host the visitor is actually on, so uploads work on any domain/port.
        return asset('storage/'.ltrim($path, '/'));
    }

    /**
     * WebP copy of an uploaded PNG/JPG, never wider than $maxWidth. Made once, then reused.
     * Falls back to the original file whenever a smaller copy cannot be made.
     */
    protected static function optimized(string $path, int $maxWidth): string
    {
        $path = ltrim($path, '/');
        if (! preg_match('/\.(png|jpe?g)$/i', $path) || str_contains($path, '..') || ! function_exists('imagewebp')) {
            return $path;
        }

        $disk = storage_path('app/public');
        $thumb = 'thumbs/'.md5($path).'-'.$maxWidth.'.webp';
        if (is_file("$disk/$thumb")) {
            return filesize("$disk/$thumb") > 0 ? $thumb : $path; // an empty file means "keep the original"
        }
        if (! is_file("$disk/$path")) {
            return $path;
        }

        try {
            [$w, $h, $type] = getimagesize("$disk/$path") ?: [0, 0, 0];
            if (! $w || ! $h || $w * $h > 16_000_000) { // too big to decode safely in memory
                return $path;
            }
            if (! is_dir("$disk/thumbs")) {
                mkdir("$disk/thumbs", 0755, true);
            }
            $src = $type === IMAGETYPE_PNG ? imagecreatefrompng("$disk/$path") : ($type === IMAGETYPE_JPEG ? imagecreatefromjpeg("$disk/$path") : false);
            if (! $src) {
                return $path;
            }
            // phone photos carry their rotation in EXIF, which WebP copies lose: leave those alone
            if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data') && ((@exif_read_data("$disk/$path")['Orientation'] ?? 1) > 1)) {
                return $path;
            }

            $nw = min($w, $maxWidth);
            $nh = max(1, (int) round($h * $nw / $w));
            $out = imagecreatetruecolor($nw, $nh);
            imagealphablending($out, false);
            imagesavealpha($out, true);
            imagecopyresampled($out, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

            $tmp = tempnam("$disk/thumbs", 'tmp');
            imagewebp($out, $tmp, 84);
            clearstatcache();
            if (filesize($tmp) >= filesize("$disk/$path")) {
                file_put_contents($tmp, '');
            }
            chmod($tmp, 0644);
            rename($tmp, "$disk/$thumb");
            clearstatcache();

            return filesize("$disk/$thumb") > 0 ? $thumb : $path;
        } catch (\Throwable $e) {
            report($e);

            return $path;
        }
    }

    /** Build a URL on the configured WHMCS installation (http/https only). */
    public static function whmcs(string $path = ''): string
    {
        $base = trim((string) (self::section('global', 'whmcs')['base_url'] ?? ''));
        if (! preg_match('#^https?://#i', $base)) {
            return '#';
        }

        return rtrim($base, '/').($path !== '' ? '/'.ltrim($path, '/') : '');
    }

    /** Resolve a link: absolute, anchor, mailto/tel stay as-is, paths become site URLs. */
    public static function url(?string $url): string
    {
        $url = trim((string) $url);
        if (str_starts_with($url, '{whmcs}')) {
            return self::whmcs(substr($url, 7));
        }
        if ($url === '' || $url === '#') {
            return '#';
        }
        if (preg_match('#^(https?:|mailto:|tel:|//|\#)#i', $url)) {
            return $url;
        }
        if (preg_match('#^[a-z][a-z0-9+.\-]*:#i', $url)) {
            return '#'; // javascript:, data: and other schemes are never allowed in links
        }

        return url($url);
    }
}
