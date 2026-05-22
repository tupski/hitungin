# Hitungin.my.id - Installation Documentation

## Completed Installation Tasks

### PHP Dependencies (via Composer)

✅ **Laravel 12** - Already installed as base framework
- PHP 8.2+ requirement met (using PHP 8.4.21)
- MySQL 8.0+ configured in .env

✅ **Laravel DOMPDF** (v3.1)
- Package: `barryvdh/laravel-dompdf`
- For PDF export functionality
- Config published to: `config/dompdf.php`

✅ **Laravel Excel** (v3.1)
- Package: `maatwebsite/excel`
- For XLSX export functionality
- Config published to: `config/excel.php`
- **Note**: Installed with `--ignore-platform-req=ext-gd` flag

✅ **Laravel Debugbar** (v4.2)
- Package: `barryvdh/laravel-debugbar` (dev dependency)
- For development debugging
- Auto-enabled in local environment

### Frontend Dependencies (via NPM)

✅ **Vite** - Already configured as build tool

✅ **TailwindCSS v4** - Already installed and configured
- Using `@tailwindcss/vite` plugin
- CSS file: `resources/css/app.css`

✅ **Alpine.js** (v3.15)
- Package: `alpinejs`
- For lightweight JavaScript interactions
- Configured in: `resources/js/app.js` and `resources/js/admin.js`

✅ **Hotwire Turbo** (v8.0)
- Package: `@hotwired/turbo`
- For SPA-like navigation
- Configured in: `resources/js/app.js` and `resources/js/admin.js`

✅ **ApexCharts** (v5.12)
- Package: `apexcharts`
- For dashboard visualizations
- Available globally as `window.ApexCharts`

✅ **Tabler Admin Template** (v1.4)
- Package: `@tabler/core`
- Package: `@tabler/icons-webfont`
- Admin CSS: `resources/css/admin.css`
- Admin JS: `resources/js/admin.js`

### Configuration Files

✅ **.env Configuration**
- `APP_LOCALE=id` (Indonesian)
- `APP_FALLBACK_LOCALE=id`
- `APP_FAKER_LOCALE=id_ID`
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=hitungindb`
- `DB_USERNAME=hitunginuser`
- `SESSION_DRIVER=database`
- `CACHE_STORE=database`
- `QUEUE_CONNECTION=database`

✅ **Vite Configuration** (`vite.config.js`)
- Public assets: `resources/css/app.css`, `resources/js/app.js`
- Admin assets: `resources/css/admin.css`, `resources/js/admin.js`
- TailwindCSS plugin enabled

✅ **Asset Build**
- Successfully built with `npm run build`
- Assets compiled to `public/build/`

## Important Notes

### PHP GD Extension
⚠️ **Action Required**: The PHP GD extension is currently disabled but required by Laravel Excel (phpoffice/phpspreadsheet).

**To enable GD extension:**
1. Open: `C:\Program Files\FlyEnv-Data\app\php-8.4.21\php.ini`
2. Find line: `;extension=gd`
3. Remove the semicolon: `extension=gd`
4. Restart PHP/web server

**Temporary workaround**: Packages were installed with `--ignore-platform-req=ext-gd` flag. The application will work for most features, but XLSX export with images may fail until GD is enabled.

### Database Setup
The database connection is configured but migrations have not been run yet. This will be handled in subsequent tasks.

### Asset Compilation
- For development: `npm run dev`
- For production: `npm run build`

### Admin Panel Assets
Separate asset files have been created for the admin panel:
- `resources/css/admin.css` - Includes Tabler CSS and icons
- `resources/js/admin.js` - Includes Alpine.js, Turbo, ApexCharts, and Tabler JS

These should be included in admin layout Blade templates using:
```blade
@vite(['resources/css/admin.css', 'resources/js/admin.js'])
```

### Public Website Assets
Public-facing pages should use:
```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

## Next Steps

1. Enable PHP GD extension (see note above)
2. Create database migrations (Task 2)
3. Create Eloquent models (Task 3)
4. Set up authentication system (Task 4)
5. Build admin panel features (Tasks 5-11)
6. Build public website features (Tasks 12-14)

## Verification Commands

```bash
# Check PHP version and extensions
php -v
php -m | grep gd

# Check installed Composer packages
composer show

# Check installed NPM packages
npm list --depth=0

# Build assets
npm run build

# Run development server
php artisan serve
npm run dev
```

## Package Versions Summary

| Package | Version | Type |
|---------|---------|------|
| Laravel Framework | 12.0 | PHP |
| PHP | 8.4.21 | Runtime |
| Laravel DOMPDF | 3.1 | PHP |
| Laravel Excel | 3.1 | PHP |
| Laravel Debugbar | 4.2 | PHP (dev) |
| TailwindCSS | 4.0 | Frontend |
| Alpine.js | 3.15 | Frontend |
| Hotwire Turbo | 8.0 | Frontend |
| ApexCharts | 5.12 | Frontend |
| Tabler Core | 1.4 | Frontend |
| Tabler Icons | 3.44 | Frontend |
| Vite | 6.0 | Build Tool |

---

**Installation Date**: 2025-01-XX
**Laravel Version**: 12.0
**PHP Version**: 8.4.21
**Node Version**: (check with `node -v`)
