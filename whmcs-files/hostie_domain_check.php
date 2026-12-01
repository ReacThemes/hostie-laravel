<?php

/**
 * Hostie live domain search API (read-only), used by the domain search forms of the Hostie website.
 *
 *   GET ?domain=example.com   availability of one domain (+ its 1-year price)
 *   GET ?prices=1             1-year register prices of every TLD sold here
 *
 * Uses WHMCS's own internal API (localAPI), so no API credentials are needed.
 * Only the sites listed in ALLOWED_ORIGINS may call it from a browser (CORS), and each visitor IP is limited
 * to RATE_LIMIT availability checks per RATE_WINDOW seconds. No WHOIS details are returned.
 * To turn it off, delete this file: the site's search forms then go straight to the cart again.
 */

// EDIT THIS: the address(es) of your Hostie website, exactly as visitors open it (no trailing slash)
const ALLOWED_ORIGINS = ['https://yourdomain.com', 'https://www.yourdomain.com'];
const RATE_LIMIT = 40;          // availability checks per IP per window
const RATE_WINDOW = 600;        // seconds
const CACHE_SECONDS = 300;      // reuse a lookup result for 5 minutes
const CURRENCY_ID = 1;          // WHMCS currency to show prices in (1 = your default currency)

/** Private cache folder for this file (WHMCS's own templates_c when writable, else the system temp folder). */
function hx_cache_dir(): string
{
    static $dir = null;
    if ($dir === null) {
        $base = is_dir(__DIR__.'/templates_c') && is_writable(__DIR__.'/templates_c') ? __DIR__.'/templates_c' : sys_get_temp_dir();
        $dir = $base.'/hostie_domain_check_'.substr(md5(__FILE__), 0, 12);
        if (! is_dir($dir)) {
            @mkdir($dir, 0700, true);
        }
    }

    return $dir;
}

require __DIR__.'/init.php';

use WHMCS\Database\Capsule;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Vary: Origin');
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, ALLOWED_ORIGINS, true)) {
    header('Access-Control-Allow-Origin: '.$origin);
    header('Access-Control-Allow-Methods: GET');
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    hx_out(['error' => 'method_not_allowed'], 405);
}

function hx_out(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** 1-year register prices keyed by ".tld", plus the currency, cached for a few minutes. */
function hx_prices(): array
{
    $file = hx_cache_dir().'/prices.json';
    if (is_file($file) && filemtime($file) > time() - CACHE_SECONDS) {
        $cached = json_decode((string) file_get_contents($file), true);
        if (is_array($cached)) {
            return $cached;
        }
    }
    $res = localAPI('GetTLDPricing', ['currencyid' => CURRENCY_ID]);
    if (($res['result'] ?? '') !== 'success') {
        hx_out(['error' => 'pricing_unavailable'], 503);
    }
    $tlds = [];
    foreach ((array) $res['pricing'] as $tld => $p) {
        $reg = $p['register'] ?? [];
        $years = array_keys($reg);
        if (! $years) {
            continue;
        }
        $min = min($years);
        if ((float) $reg[$min] < 0) {   // -1 means "not offered"
            continue;
        }
        $tlds['.'.$tld] = ['years' => (int) $min, 'register' => $reg[$min], 'renew' => $p['renew'][$min] ?? null];
    }
    $c = $res['currency'] ?? [];
    $out = ['currency' => ['code' => $c['code'] ?? '', 'prefix' => $c['prefix'] ?? '', 'suffix' => $c['suffix'] ?? ''], 'tlds' => $tlds];
    @file_put_contents($file, json_encode($out), LOCK_EX);

    return $out;
}

/** Per-IP fixed-window limit, stored in a small table of its own. */
function hx_rate_limited(): bool
{
    $schema = Capsule::schema();
    if (! $schema->hasTable('mod_hostie_domaincheck_rl')) {
        $schema->create('mod_hostie_domaincheck_rl', function ($t) {
            $t->string('ip_hash', 64)->primary();
            $t->unsignedInteger('window_start');
            $t->unsignedInteger('hits');
        });
    }
    $ip = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '').'|hx');
    $now = time();
    $row = Capsule::table('mod_hostie_domaincheck_rl')->where('ip_hash', $ip)->first();
    if (! $row || $row->window_start <= $now - RATE_WINDOW) {
        Capsule::table('mod_hostie_domaincheck_rl')->updateOrInsert(['ip_hash' => $ip], ['window_start' => $now, 'hits' => 1]);
        if (random_int(1, 50) === 1) {   // tidy old rows now and then
            Capsule::table('mod_hostie_domaincheck_rl')->where('window_start', '<', $now - RATE_WINDOW)->delete();
        }

        return false;
    }
    if ($row->hits >= RATE_LIMIT) {
        return true;
    }
    Capsule::table('mod_hostie_domaincheck_rl')->where('ip_hash', $ip)->increment('hits');

    return false;
}

$prices = hx_prices();

if (isset($_GET['prices'])) {
    hx_out($prices);
}

// Normalise "https://www.My-Brand.com/page" -> "my-brand.com"
$q = strtolower(trim((string) ($_GET['domain'] ?? '')));
$q = preg_replace('#^[a-z]+://#', '', $q);
$q = preg_replace('#[/?\#].*$#', '', $q);
$q = preg_replace('#^www\.#', '', $q);
if ($q === '' || strlen($q) > 100) {
    hx_out(['error' => 'invalid_domain'], 422);
}

// Split into name + a TLD we sell (longest match first, so ".co.uk" wins over ".uk")
$sld = $q;
$tld = '';
$known = array_keys($prices['tlds']);
usort($known, fn ($a, $b) => strlen($b) - strlen($a));
foreach ($known as $t) {
    if (str_ends_with($q, $t) && strlen($q) > strlen($t)) {
        $sld = substr($q, 0, -strlen($t));
        $tld = $t;
        break;
    }
}
if ($tld === '') {
    if (str_contains($q, '.')) {
        hx_out(['error' => 'tld_not_offered', 'tld' => substr($q, strrpos($q, '.'))], 422);
    }
    $tld = isset($prices['tlds']['.com']) ? '.com' : ($known ? array_key_first($prices['tlds']) : '');
}
if (! preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/', $sld)) {
    hx_out(['error' => 'invalid_domain'], 422);
}
$domain = $sld.$tld;

// Cached result first (does not count against the limit)
$cacheFile = hx_cache_dir().'/'.md5($domain).'.json';
$status = null;
if (is_file($cacheFile) && filemtime($cacheFile) > time() - CACHE_SECONDS) {
    $status = trim((string) file_get_contents($cacheFile)) ?: null;
}
if ($status === null) {
    if (hx_rate_limited()) {
        header('Retry-After: '.RATE_WINDOW);
        hx_out(['error' => 'rate_limited'], 429);
    }
    $res = localAPI('DomainWhois', ['domain' => $domain]);
    if (($res['result'] ?? '') !== 'success' || ! in_array($res['status'] ?? '', ['available', 'unavailable'], true)) {
        hx_out(['error' => 'lookup_failed', 'domain' => $domain], 502);
    }
    $status = $res['status'];
    @file_put_contents($cacheFile, $status, LOCK_EX);
}

$p = $prices['tlds'][$tld];
hx_out([
    'domain' => $domain,
    'sld' => $sld,
    'tld' => $tld,
    'available' => $status === 'available',
    'years' => $p['years'],
    'price' => $p['register'],
    'renew' => $p['renew'],
    'currency' => $prices['currency'],
]);
