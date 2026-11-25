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
}
