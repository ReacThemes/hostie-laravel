<?php
/**
 * Hostie: add a domain registration straight to the WHMCS cart.
 *
 *   GET hostie_domain_add.php?domain=example.com
 *
 * Used by the "Add to cart" buttons of the live domain search on the Hostie website. The page adds the
 * domain through WHMCS's own cart action (cart.php a=addToCart, with this visitor's session
 * token; WHMCS checks availability again) and then opens the domain configuration step.
 * If it can't be added (taken, not sold, no JavaScript) the visitor lands on the normal
 * WHMCS domain search for that name instead.
 */

require __DIR__ . '/init.php';

$domain = strtolower(trim((string) ($_GET['domain'] ?? '')));
$valid = strlen($domain) <= 100
    && preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?(?:\.[a-z]{2,24}){1,2}$/', $domain);

$base = rtrim((string) \WHMCS\Config\Setting::getValue('SystemURL'), '/');
$search = $base . '/cart.php?a=add&domain=register&query=' . rawurlencode($domain);
if (!$valid) {
    header('Location: ' . $base . '/cart.php?a=add&domain=register', true, 302);
    exit;
}

$token = generate_token('plain');
$company = (string) \WHMCS\Config\Setting::getValue('CompanyName');
$e = fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$json = fn ($s) => json_encode((string) $s, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES);

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Adding <?= $e($domain) ?> to your cart – <?= $e($company) ?></title>
<noscript><meta http-equiv="refresh" content="0;url=<?= $e($search) ?>"></noscript>
<style>
  body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: #f4f9ff; color: #2d3c58; }
  .box { text-align: center; padding: 40px 28px; }
  .spin { width: 42px; height: 42px; margin: 0 auto 18px; border: 4px solid #d6e4ff; border-top-color: #0566e0; border-radius: 50%; animation: s .8s linear infinite; }
  @keyframes s { to { transform: rotate(360deg); } }
  @media (prefers-reduced-motion: reduce) { .spin { animation-duration: 3s; } }
  p { margin: 6px 0; font-size: 17px; }
  strong { word-break: break-all; }
  a { color: #0566e0; }
</style>
</head>
<body>
<div class="box" role="status" aria-live="polite">
  <div class="spin" aria-hidden="true"></div>
  <p>Adding <strong><?= $e($domain) ?></strong> to your cart…</p>
  <p><small><a href="<?= $e($search) ?>">Taking too long? Continue here</a></small></p>
</div>
<script>
(function () {
  var base = <?= $json($base) ?>, search = <?= $json($search) ?>;
  var body = new URLSearchParams({ a: 'addToCart', domain: <?= $json($domain) ?>, token: <?= $json($token) ?>, whois: '1', sideorder: '0' });
  fetch(base + '/cart.php', { method: 'POST', credentials: 'same-origin', body: body, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(function (r) { return r.json(); })
    .then(function (d) { location.replace(d && d.result === 'added' ? base + '/cart.php?a=confdomains' : search); })
    .catch(function () { location.replace(search); });
})();
</script>
</body>
</html>
