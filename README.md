# Hostie – Web Hosting & WHMCS Laravel Website

Hosting company website: Laravel 13 + Filament 5 admin panel. Every text, image, link, menu item, blog post and page is editable from the admin. 11 home page designs. Customer accounts, billing and domain orders are handled by your WHMCS (set its address in **Site Settings > WHMCS / Billing Connection**). Optional WHMCS add-ons for a live domain search are in `whmcs-files/` (see its README).

## Requirements
PHP 8.3+ (8.4 recommended), MySQL/MariaDB, Composer. Node is **not** needed (assets are pre-built).

## Install (local or server)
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
`APP_ENV=production`, `APP_DEBUG=false`, real `APP_URL` (https), `SESSION_SECURE_COOKIE=true`, SMTP filled in, `php artisan storage:link`, `php artisan optimize`.
