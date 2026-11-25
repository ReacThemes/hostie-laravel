<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Front-end speed-up: lazy-load every image below the first <section> (header + hero stay eager),
 * so the browser only downloads what is visible first.
 */
class OptimizeHtml
{
    /** Fallback when a page has no <section>: keep this many leading images eager. */
    private const EAGER_IMAGES = 6;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is('admin*', 'livewire*', 'filament*') || ! $request->isMethod('GET')) {
            return $response;
        }
        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return $response;
        }

        $html = $response->getContent();
        if (! is_string($html) || $html === '') {
            return $response;
        }

        // Everything up to the end of the first <section> (top bar, header, hero) loads normally.
        $cut = stripos($html, '</section>');
        $head = $cut === false ? '' : substr($html, 0, $cut);
        $rest = $cut === false ? $html : substr($html, $cut);

        $lazy = fn (string $part) => preg_replace_callback('/<img\b[^>]*>/i', function ($m) {
            return stripos($m[0], 'loading=') !== false
                ? $m[0]
                : preg_replace('/<img\b/i', '<img loading="lazy" decoding="async"', $m[0], 1);
        }, $part);

        // Hidden mega-menu icons are lazy too (they sit in the header but are not visible until hover).
        $menuLazy = fn (string $part) => preg_replace_callback('/<img\b[^>]*mega-menu\/[^>]*>/i', function ($m) {
            return stripos($m[0], 'loading=') !== false
                ? $m[0]
                : preg_replace('/<img\b/i', '<img loading="lazy" decoding="async"', $m[0], 1);
        }, $part);

        $html = $cut === false ? $this->lazyAfter($html, self::EAGER_IMAGES) : $menuLazy($head) . $lazy($rest);

        // Hero text must not wait for JavaScript: drop its scroll-in animation (the rest of the page keeps it).
        $h1 = stripos($html, '<h1');
        if ($h1 !== false) {
            $end = stripos($html, '</section>', $h1);
            $end = $end === false ? $h1 + 3000 : min($end, $h1 + 8000);
            $start = max(0, $h1 - 1500);
            $hero = substr($html, $start, $end - $start);
            $hero = preg_replace('/\sdata-sal(?:-delay|-duration|-easing)?="[^"]*"/i', '', $hero) ?? $hero;
            $html = substr($html, 0, $start) . $hero . substr($html, $end);
        }

        // The big hero picture on inner pages is usually the LCP element: fetch it first.
        if (! str_contains($html, 'fetchpriority=')) {
            $html = preg_replace('/(rts-hosting-banner__image\b[^>]*>(?:(?!<img\b|<\/section>).)*<img\b)/is', '$1 fetchpriority="high"', $html, 1) ?? $html;
        }

        // ...and never lazy-load that picture, whatever the page structure is.
        $html = preg_replace('/(<img[^>]*fetchpriority="high"[^>]*?) loading="lazy" decoding="async"/i', '$1', $html) ?? $html;
        $html = preg_replace('/<img loading="lazy" decoding="async"([^>]*fetchpriority="high")/i', '<img$1', $html) ?? $html;

        $html = $this->accessibility($html);

        $response->setContent($html);

        return $response;
    }

    /** No <section> on the page: lazy-load everything after the first $keep images. */
    private function lazyAfter(string $html, int $keep): string
    {
        $i = 0;

        return preg_replace_callback('/<img\b[^>]*>/i', function ($m) use (&$i, $keep) {
            if (++$i <= $keep || stripos($m[0], 'loading=') !== false) {
                return $m[0];
            }

            return preg_replace('/<img\b/i', '<img loading="lazy" decoding="async"', $m[0], 1);
        }, $html);
    }

    /**
     * Accessibility safety net for markup that has no text label (icon-only links/buttons,
     * tooltips, iframes, selects). Works on admin-edited content too.
     */
    private function accessibility(string $html): string
    {
        // Icon-only links: <a href="/vps-hosting"><i class="fa-arrow-right"></i></a>
        $html = preg_replace_callback('/<a\b([^>]*)>(.*?)<\/a>/is', function ($m) {
            [$all, $attrs, $inner] = $m;
            if (preg_match('/\baria-label(?:ledby)?\s*=|\btitle\s*=/i', $attrs)) {
                return $all;
            }
            if (trim(html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5)) !== '' || preg_match('/<(select|input|textarea)\b/i', $inner)) {
                return $all;
            }
            if (preg_match('/<img\b[^>]*\balt\s*=\s*"([^"]+)"/i', $inner, $a)) {
                return $all; // the image alt is the accessible name
            }

            return '<a aria-label="' . e($this->linkLabel($attrs, $inner)) . '"' . $attrs . '>' . $inner . '</a>';
        }, $html);

        // Icon-only buttons (newsletter submit etc.)
        $html = preg_replace_callback('/<button\b([^>]*)>(.*?)<\/button>/is', function ($m) {
            [$all, $attrs, $inner] = $m;
            if (preg_match('/\baria-label(?:ledby)?\s*=|\btitle\s*=/i', $attrs)
                || trim(html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5)) !== ''
                || preg_match('/<img\b[^>]*\balt\s*=\s*"[^"]+"/i', $inner)) {
                return $all;
            }
            $label = preg_match('/\bnewsletter|subscribe/i', $attrs . $inner) ? 'Subscribe' : 'Submit';

            return '<button aria-label="' . $label . '"' . $attrs . '>' . $inner . '</button>';
        }, $html);

        // Bootstrap tooltips on plain <span>/<i>: give them a valid role + name.
        $html = preg_replace_callback('/<(span|i)\b([^>]*\bdata-bs-toggle\s*=\s*"tooltip"[^>]*)>/i', function ($m) {
            [$all, $tag, $attrs] = $m;
            if (preg_match('/\brole\s*=/i', $attrs)) {
                return $all;
            }
            $attrs = preg_replace('/\saria-label\s*=\s*"[^"]*"/i', '', $attrs);
            $name = preg_match('/\b(?:title|data-bs-original-title)\s*=\s*"([^"]*)"/i', $attrs, $t) ? $t[1] : 'More info';

            return '<' . $tag . ' role="img" aria-label="' . $name . '"' . $attrs . '>';
        }, $html);

        // Iframes without a title
        $html = preg_replace_callback('/<iframe\b([^>]*)>/i', function ($m) {
            if (preg_match('/\btitle\s*=/i', $m[1])) {
                return $m[0];
            }
            $title = stripos($m[1], 'maps') !== false ? 'Map' : (stripos($m[1], 'youtube') !== false ? 'Video' : 'Embedded content');

            return '<iframe title="' . $title . '"' . $m[1] . '>';
        }, $html);

        // Selects without any label
        $html = preg_replace_callback('/<select\b([^>]*)>/i', function ($m) {
            if (preg_match('/\baria-label(?:ledby)?\s*=/i', $m[1])) {
                return $m[0];
            }
            $name = preg_match('/\bname\s*=\s*"([^"\[\]]+)/i', $m[1], $n) ? ucwords(str_replace(['_', '-'], ' ', $n[1])) : 'Select option';

            return '<select aria-label="' . e($name) . '"' . $m[1] . '>';
        }, $html);

        return $html;
    }

    private function linkLabel(string $attrs, string $inner): string
    {
        // Social / icon fonts: fa-facebook-f, fa-x-twitter ...
        if (preg_match_all('/\bfa-([a-z0-9-]+)/i', $inner, $all)) {
            foreach ($all[1] as $name) {
                if (! in_array($name, ['solid', 'regular', 'light', 'thin', 'duotone', 'brands', 'sharp', 'fw', 'xs', 'sm', 'lg', 'xl'], true)
                    && ! preg_match('/^(arrow|chevron|angle|caret|right|left|up|down|long|circle|square|plus|minus|xmark)/', $name)) {
                    return ucwords(str_replace(['-f', '-', '_'], ['', ' ', ' '], $name));
                }
            }
        }
        if (preg_match('/\bhref\s*=\s*"([^"]*)"/i', $attrs, $h)) {
            $path = trim((string) parse_url(html_entity_decode($h[1]), PHP_URL_PATH), '/');
            if ($path !== '') {
                return ucwords(str_replace(['-', '_'], ' ', basename($path)));
            }
        }

        return 'Read more';
    }
}
