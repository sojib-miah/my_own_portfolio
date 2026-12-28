# Md. Sojib Mia: portfolio

Personal site with an admin panel. Laravel 13, Vue 3, Inertia 3, Vite 8.

## Requirements

PHP 8.3+ (with `gd`), Composer, Node 22+, MySQL.

## Set up

```bash
composer install
cp .env.example .env        # set the database and ADMIN_* values
php artisan key:generate
php artisan migrate --seed  # prints the admin password if ADMIN_PASSWORD is empty
php artisan storage:link
npm install
composer run dev
```

The admin panel is at `/admin`. Everything on the public site is edited under **Portfolio**.

## Projects from GitHub

`php artisan portfolio:github` (or **Get repos from GitHub** on the admin Projects page) reads the account linked on the profile. Known projects get fresh dates and sizes. New repositories arrive as drafts, so write a summary and add a screenshot before you publish them. It also runs daily if the server's cron calls `php artisan schedule:run`.

The starting list is `database/data/projects.json`, with screenshots in `public/images/work`.

## Update a live site

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --class=PortfolioSeeder --force   # first time only; never overwrites content
npm ci && npm run build
php artisan optimize
```

Set `APP_URL` to the real https address, `APP_ENV=production` and `APP_DEBUG=false`. Turn on OPcache in the hosting's PHP settings; it makes pages about ten times faster.

Keep `CACHE_STORE=file` and `SESSION_DRIVER=file` (or Redis). Public pages then use no database connections.

## How it is put together

- `resources/js/site.js` and `resources/js/app.js` are separate bundles, so visitors never download admin code.
- `app/Support/Portfolio.php` caches all public content. Saving anything in the admin panel clears it.
- `resources/views/partials/first-screen.blade.php` (home) and `page-text.blade.php` (other pages) put the text in the HTML itself, for the first paint and for search engines. Keep them in step with the Vue pages.
- `app/Support/Seo.php` writes titles, descriptions, language links and structured data. The Bangla version of a page has its own address, `?lang=bn`.
- English and Bangla: write the English text in the code (`$t("…")` in Vue, `__('…')` in PHP) and its Bangla in `resources/lang/bn.json` (public site) or `resources/lang/admin/bn.json` (admin panel). A test fails if one is missing. Bangla for projects, posts and the profile is typed in the admin forms.
- Admin forms are described once, in `PortfolioController::resources()`.

## Tests

```bash
php artisan test
```
