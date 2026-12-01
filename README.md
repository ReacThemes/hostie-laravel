# Hostie – Web Hosting & WHMCS Laravel Website

Hosting company website: Laravel 13 + Filament 5 admin panel. Every text, image, link, menu item, blog post and page is editable from the admin. 11 home page designs. Customer accounts, billing and domain orders are handled by your WHMCS (set its address in **Site Settings > WHMCS / Billing Connection**). Optional WHMCS add-ons for a live domain search are in `whmcs-files/` (see its README).

## Requirements
PHP 8.3+ (8.4 recommended) with pdo_mysql, mbstring, openssl, intl, fileinfo, zip, xml; MySQL/MariaDB. Composer only for the command-line install. Node is **not** needed (assets are pre-built).

## Install in the browser (shared hosting, no SSH needed)
1. Create an empty MySQL/MariaDB database in your hosting panel.
2. Upload all files. Best: point the domain's document root to the `public/` folder.
   If you can't, upload everything into `public_html`; the included `.htaccess` serves the site from `public/`
   and keeps `.env` and the code out of reach.
3. Open your domain: the installer (`/install.php`) opens by itself. It checks the server, writes `.env`,
   creates the tables with the demo content and your admin account, then locks itself.

## Install from the command line
```bash
composer install --no-dev --optimize-autoloader      # drop --no-dev locally
cp .env.example .env && php artisan key:generate
# edit .env: APP_URL, DB_*, MAIL_*  (see comments inside the file)
php artisan migrate --seed                            # loads all default content
php artisan admin:create you@yourdomain.com           # first administrator (asks for a password)
php artisan storage:link                              # makes uploaded images visible
php artisan optimize
```
The web root must be the `public/` folder.

## Admin
`/admin` — roles: Administrator, Editor, Support (Team → Team members).
Key settings live in **Content → Site Settings**: WHMCS connection, Email Server (SMTP), Contact form recipient, Tracking & scripts (Meta Pixel, GA4, GTM, TikTok), SEO.

## Useful commands
- `php artisan admin:create email@domain.com` — create an admin / reset a password
- `php artisan mail:test you@domain.com` — send a test email with the current mail settings
- `php artisan db:seed --class=CmsSeeder` — add any new default content fields (never overwrites edits)

## Deploy checklist
`APP_ENV=production`, `APP_DEBUG=false`, behind Cloudflare/a load balancer set `TRUSTED_PROXIES`, real `APP_URL` (https), `SESSION_SECURE_COOKIE=true`, SMTP filled in, `php artisan storage:link`, `php artisan optimize`.
