<?php

/**
 * Hostie web installer.
 *
 * Open https://yourdomain.com/install.php in a browser after uploading the files. It checks the server,
 * writes the .env file, creates the database tables with the demo content and creates the first admin.
 * When it has finished it locks itself (storage/app/installed.lock) and cannot be run again.
 */
declare(strict_types=1);
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

error_reporting(E_ALL);
ini_set('display_errors', '0');
@set_time_limit(300);

const MIN_PHP = '8.3.0';
const MIN_PASSWORD = 10;

$base = dirname(__DIR__);
$lock = $base.'/storage/app/installed.lock';
$envFile = $base.'/.env';

function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** Value for the .env file, quoted when needed. */
function env_value(string $v): string
{
    if ($v === '' || preg_match('/^[A-Za-z0-9_.:\/@+\-]+$/', $v)) {
        return $v;
    }

    return '"'.str_replace(['\\', '"', '$'], ['\\\\', '\\"', '\\$'], $v).'"';
}

function set_env(string $env, string $key, string $value): string
{
    $line = $key.'='.env_value($value);
    $count = 0;
    $env = preg_replace_callback('/^'.preg_quote($key, '/').'=.*$/m', fn () => $line, $env, 1, $count);

    return $count ? $env : rtrim($env)."\n".$line."\n";
}

function site_url(): string
{
    $https = (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (int) ($_SERVER['SERVER_PORT'] ?? 80) === 443;
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $dir = preg_replace('#/public$#', '', $dir);

    return ($https ? 'https' : 'http').'://'.($_SERVER['HTTP_HOST'] ?? 'localhost').$dir;
}

function requirements(string $base): array
{
    $checks = [];
    $checks[] = ['PHP '.MIN_PHP.' or newer (you have '.PHP_VERSION.')', version_compare(PHP_VERSION, MIN_PHP, '>=')];
    foreach (['pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'fileinfo', 'intl', 'zip', 'dom', 'iconv', 'filter', 'session'] as $ext) {
        $checks[] = ["PHP extension: $ext", extension_loaded($ext)];
    }
    $checks[] = ['vendor/ folder is uploaded', is_file($base.'/vendor/autoload.php')];
    foreach (['storage', 'storage/app', 'storage/framework', 'storage/logs', 'bootstrap/cache'] as $dir) {
        $checks[] = ["Folder is writable: $dir", is_dir($base.'/'.$dir) && is_writable($base.'/'.$dir)];
    }
    $checks[] = ['Main folder is writable (to create the .env file)', is_writable($base)];

    return $checks;
}

session_name('hostie_installer');
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(16));

$installed = is_file($lock) || is_file($envFile);
$errors = [];
$done = false;
$old = [
    'site_name' => 'Hostie',
    'app_url' => site_url(),
    'db_host' => '127.0.0.1',
    'db_port' => '3306',
    'db_database' => '',
    'db_username' => '',
    'admin_name' => 'Admin',
    'admin_email' => '',
];
$checks = $installed ? [] : requirements($base);
$ready = ! in_array(false, array_column($checks, 1), true);

if (! $installed && $ready && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    $dbPass = (string) ($_POST['db_password'] ?? '');
    $adminPass = (string) ($_POST['admin_password'] ?? '');

    if (! hash_equals($_SESSION['token'], (string) ($_POST['token'] ?? ''))) {
        $errors[] = 'The form expired. Please try again.';
    }
    if ($old['site_name'] === '') {
        $errors[] = 'Enter the website name.';
    }
    if (! filter_var($old['app_url'], FILTER_VALIDATE_URL) || ! preg_match('#^https?://#', $old['app_url'])) {
        $errors[] = 'Enter the website address, starting with https:// (or http://).';
    }
    if ($old['db_host'] === '' || $old['db_database'] === '' || $old['db_username'] === '') {
        $errors[] = 'Enter the database host, name and user.';
    }
    if (! ctype_digit($old['db_port'])) {
        $errors[] = 'The database port must be a number (usually 3306).';
    }
    if (! filter_var($old['admin_email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid admin email address.';
    }
    if (strlen($adminPass) < MIN_PASSWORD) {
        $errors[] = 'The admin password must be at least '.MIN_PASSWORD.' characters.';
    }

    if (! $errors) {
        try {
            new PDO(
                "mysql:host={$old['db_host']};port={$old['db_port']};dbname={$old['db_database']};charset=utf8mb4",
                $old['db_username'],
                $dbPass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 10]
            );
        } catch (Throwable $e) {
            $errors[] = 'Could not connect to the database. Check the host, name, user and password. ('.$e->getMessage().')';
        }
    }

    if (! $errors) {
        $https = str_starts_with($old['app_url'], 'https://');
        $env = (string) file_get_contents($base.'/.env.example');
        $values = [
            'APP_NAME' => $old['site_name'],
            'APP_ENV' => 'production',
            'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
            'APP_DEBUG' => 'false',
            'APP_URL' => rtrim($old['app_url'], '/'),
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $old['db_host'],
            'DB_PORT' => $old['db_port'],
            'DB_DATABASE' => $old['db_database'],
            'DB_USERNAME' => $old['db_username'],
            'DB_PASSWORD' => $dbPass,
            'SESSION_SECURE_COOKIE' => $https ? 'true' : 'false',
            'ADMIN_EMAIL' => '',
            'ADMIN_PASSWORD' => '',
        ];
        foreach ($values as $k => $v) {
            $env = set_env($env, $k, $v);
        }

        if (file_put_contents($envFile, $env) === false) {
            $errors[] = 'Could not write the .env file. Make the main folder writable and try again.';
        } else {
            @chmod($envFile, 0640);
            try {
                require $base.'/vendor/autoload.php';
                $app = require $base.'/bootstrap/app.php';
                $app->make(Kernel::class)->bootstrap();

                Artisan::call('migrate', ['--force' => true]);
                Artisan::call('db:seed', ['--force' => true]);

                $user = User::firstOrNew(['email' => $old['admin_email']]);
                $user->name = $old['admin_name'] !== '' ? $old['admin_name'] : 'Admin';
                $user->password = Hash::make($adminPass);
                $user->role = User::ROLE_ADMIN;
                $user->email_verified_at ??= now();
                $user->save();

                $linkNote = '';
                try {
                    if (! file_exists(__DIR__.'/storage')) {
                        Artisan::call('storage:link');
                    }
                } catch (Throwable $e) {
                    $linkNote = 'storage';
                }
                if (! file_exists(__DIR__.'/storage')) {
                    $linkNote = 'storage';
                }

                file_put_contents($lock, 'Installed '.date('c')."\n");
                $done = true;
                $_SESSION = [];
            } catch (Throwable $e) {
                @unlink($envFile);
                $errors[] = 'Installation failed: '.$e->getMessage();
            }
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Install Hostie</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:#f4f7fb;color:#1f2a44;line-height:1.5}
  .wrap{max-width:720px;margin:40px auto;padding:0 16px}
  .card{background:#fff;border-radius:14px;box-shadow:0 6px 24px rgba(15,35,80,.08);padding:32px;margin-bottom:20px}
  h1{margin:0 0 6px;font-size:26px} h2{font-size:18px;margin:26px 0 12px}
  p.lead{margin:0 0 20px;color:#5b6785}
  ul.checks{list-style:none;padding:0;margin:0}
  ul.checks li{padding:7px 0;border-bottom:1px solid #eef1f6;display:flex;justify-content:space-between;gap:12px}
  .ok{color:#14803c;font-weight:600} .no{color:#c0262d;font-weight:600}
  label{display:block;font-weight:600;font-size:14px;margin:14px 0 6px}
  input{width:100%;padding:11px 12px;border:1px solid #cfd6e4;border-radius:8px;font-size:15px}
  input:focus{outline:2px solid #2f6fed;border-color:#2f6fed}
  .row{display:grid;grid-template-columns:1fr 140px;gap:14px}
  .hint{font-size:13px;color:#6b7690;margin-top:4px}
  button,.btn{display:inline-block;margin-top:24px;background:#2f6fed;color:#fff;border:0;border-radius:8px;padding:13px 24px;font-size:16px;font-weight:600;cursor:pointer;text-decoration:none}
  .btn.light{background:#e8eefc;color:#1f2a44;margin-left:8px}
  .alert{background:#fdecec;color:#8a1c22;border-radius:8px;padding:12px 16px;margin-bottom:18px}
  .alert li{margin:4px 0}
  .success{background:#e7f6ec;color:#14532d;border-radius:8px;padding:14px 16px}
  .wait{display:none;margin-top:14px;color:#5b6785}
</style>
</head>
<body>
<div class="wrap">
  <div class="card">
    <h1>Install Hostie</h1>
<?php if ($done) { ?>
    <p class="lead">Installation complete.</p>
    <div class="success">Your website is ready, and your admin account <strong><?= h($old['admin_email']) ?></strong> has been created.</div>
    <?php if (! empty($linkNote)) { ?>
      <div class="alert" style="margin-top:16px">Your server did not allow creating the <code>public/storage</code> link, so images you upload in the admin will not show yet.
      Run <code>php artisan storage:link</code>, or ask your host to create a symlink from <code>public/storage</code> to <code>storage/app/public</code>.</div>
    <?php } ?>
    <a class="btn" href="<?= h(rtrim($old['app_url'], '/')) ?>/admin">Open the admin</a>
    <a class="btn light" href="<?= h(rtrim($old['app_url'], '/')) ?>/">View the website</a>
    <p class="hint" style="margin-top:20px">The installer is now locked. For extra safety you can delete <code>public/install.php</code>.</p>
<?php } elseif ($installed) { ?>
    <p class="lead">Hostie is already installed, so the installer is locked.</p>
    <p class="hint">To install again, delete the <code>.env</code> file and <code>storage/app/installed.lock</code> first. This does not delete your database.</p>
<?php } else { ?>
    <p class="lead">This takes about a minute. You need an empty MySQL or MariaDB database; create one in your hosting panel first.</p>

    <h2>1. Server check</h2>
    <ul class="checks">
      <?php foreach ($checks as [$label, $ok]) { ?>
        <li><span><?= h($label) ?></span><span class="<?= $ok ? 'ok' : 'no' ?>"><?= $ok ? 'OK' : 'Missing' ?></span></li>
      <?php } ?>
    </ul>
    <?php if (! $ready) { ?>
      <div class="alert" style="margin-top:18px">Please fix the items marked <strong>Missing</strong> (your hosting panel can enable PHP extensions and set folder permissions to 775), then reload this page.</div>
    <?php } else { ?>
    <form method="post" autocomplete="off" onsubmit="this.querySelector('button').disabled=true;document.getElementById('wait').style.display='block'">
      <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
      <?php if ($errors) { ?>
        <div class="alert" style="margin-top:22px"><ul style="margin:0;padding-left:18px"><?php foreach ($errors as $e) { ?><li><?= h($e) ?></li><?php } ?></ul></div>
      <?php } ?>

      <h2>2. Website</h2>
      <label for="site_name">Website name</label>
      <input id="site_name" name="site_name" value="<?= h($old['site_name']) ?>" required>
      <label for="app_url">Website address</label>
      <input id="app_url" name="app_url" type="url" value="<?= h($old['app_url']) ?>" required>
      <div class="hint">The address visitors will use, for example https://example.com</div>

      <h2>3. Database</h2>
      <div class="row">
        <div><label for="db_host">Host</label><input id="db_host" name="db_host" value="<?= h($old['db_host']) ?>" required></div>
        <div><label for="db_port">Port</label><input id="db_port" name="db_port" value="<?= h($old['db_port']) ?>" required></div>
      </div>
      <div class="hint">On most shared hosting the host is <code>localhost</code> or <code>127.0.0.1</code>.</div>
      <label for="db_database">Database name</label>
      <input id="db_database" name="db_database" value="<?= h($old['db_database']) ?>" required>
      <label for="db_username">Database user</label>
      <input id="db_username" name="db_username" value="<?= h($old['db_username']) ?>" required>
      <label for="db_password">Database password</label>
      <input id="db_password" name="db_password" type="password">

      <h2>4. Admin account</h2>
      <label for="admin_name">Your name</label>
      <input id="admin_name" name="admin_name" value="<?= h($old['admin_name']) ?>">
      <label for="admin_email">Admin email</label>
      <input id="admin_email" name="admin_email" type="email" value="<?= h($old['admin_email']) ?>" required>
      <label for="admin_password">Admin password</label>
      <input id="admin_password" name="admin_password" type="password" minlength="<?= MIN_PASSWORD ?>" required>
      <div class="hint">At least <?= MIN_PASSWORD ?> characters.</div>

      <button type="submit">Install</button>
      <div class="wait" id="wait">Installing… creating tables and demo content. Please don't close this page.</div>
    </form>
    <?php } ?>
<?php } ?>
  </div>
</div>
</body>
</html>
