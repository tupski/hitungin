# AGENTS.md

## Role
You are an AI coding agent working on hitungin.my.id.

## Project Goal
Build a lightweight SEO-friendly calculator website using Laravel 12 without Filament.

The project must:
- fast
- Turbo/AJAX navigation for smooth page transitions and calculator results
- install and activate debugbar (for development purpose)
- mobile friendly
- easy to maintain
- AdSense ready
- easy to add new calculators
- use custom admin panel

## Main Stack
- Laravel 12
- Hotwire Turbo
- Blade
- TailwindCSS
- MySQL
- Alpine.js (optional)
- Tabler Admin Template
- ApexCharts
- Vite
- Laravel DOMPDF
- Laravel Excel

## IMPORTANT RULES

### Language Rules
- Semua nama folder menggunakan Bahasa Indonesia jika memungkinkan.
- Semua nama file menggunakan Bahasa Indonesia jika memungkinkan.
- Semua comment code WAJIB menggunakan Bahasa Indonesia.
- Semua variable business/domain lebih diutamakan Bahasa Indonesia.
- Hindari campuran bahasa jika tidak perlu.

### Example Naming

GOOD:
- `KalkulatorController.php`
- `KategoriController.php`
- `hasil-perhitungan.blade.php`
- `layanan-kalkulator.blade.php`

BAD:
- `CalculatorController.php`
- `category-list.blade.php`

Exception:
- Laravel default structure
- vendor/package naming
- framework naming
- migration helper bawaan Laravel

## DO NOT USE
- Filament
- Nova
- Backpack
- Orchid
- Inertia
- Livewire complex architecture
- Heavy admin packages

## UI Rules

### Public Website
Use:
- Hotwire Turbo
- TailwindCSS
- clean layout
- lightweight design
- mobile first

### Admin Panel
Use:
- Hotwire Turbo
- Tabler HTML template
- custom Blade layout
- ApexCharts for dashboard charts

## Dashboard Widgets
Admin dashboard should contain:
- total pengunjung
- total kalkulator
- kalkulator populer
- total artikel
- performa SEO
- statistik penggunaan kalkulator
- statistik visitor

## Hotwire Turbo Rules

Use Hotwire Turbo for SPA-like navigation without full browser reload.

Requirements:
- URL path must still change normally
- Navigation should feel smooth like React Router
- Keep server-side rendering with Blade
- Keep SEO fully crawlable
- Avoid full page reload whenever possible

Use Turbo for:
- Page navigation
- Pagination
- Admin dashboard navigation
- CRUD navigation
- Form submission where suitable

Do NOT use Turbo for:
- Heavy realtime features
- Complex state management
- Replacing Laravel backend rendering
- Full SPA architecture

Implementation Rules:
- Install and configure `@hotwired/turbo`
- Import Turbo in `resources/js/app.js`
- Use Turbo Drive globally
- Use Turbo Frame only where beneficial
- Preserve scroll position where appropriate
- Show loading feedback during navigation
- Avoid breaking browser back/forward navigation

Form Rules:
- Calculator forms should use AJAX/Turbo submission
- Results should update dynamically without full reload
- Validation errors should render without full reload
- URL query parameters should remain shareable if needed

Performance Rules:
- Prevent duplicate JS initialization after Turbo navigation
- Reinitialize Alpine.js components properly after navigation
- Optimize asset loading
- Avoid memory leaks from repeated event listeners

## Export Result Rules

Some calculator results may contain tables and should be exportable.

Supported exports:
- PDF
- XLSX

Use packages:
- `barryvdh/laravel-dompdf` for PDF export
- `maatwebsite/excel` for XLSX export

Requirements:
- Export buttons should appear only when calculator result contains table data
- Export must use the same calculation result data as shown on screen
- Do not duplicate calculation logic inside export controllers
- Use Service classes to generate calculation result data
- Use separate Export classes for XLSX
- Use dedicated Blade views for PDF templates
- PDF layout should be clean, printable, and branded as hitungin.my.id
- XLSX should have clear headings, formatted numbers, and readable column widths
- Export file names should use Bahasa Indonesia where possible

Suggested routes:
- `/kalkulator/{slug}/export/pdf`
- `/kalkulator/{slug}/export/xlsx`

Suggested structure:
```
app/
- Exports/
  - Kalkulator/
- Http/
  - Controllers/
    - Publik/
      - ExportKalkulatorController.php

resources/views/
- export/
  - pdf/
    - kalkulator/
```

## Coding Standards

### Architecture
- Gunakan Service class untuk logic kalkulator
- Jangan taruh logic rumit di Controller
- Gunakan Form Request untuk validasi
- Gunakan Blade Components reusable
- Gunakan pagination
- Gunakan eager loading
- Gunakan route names

### Performance
- Optimalkan query database
- Hindari N+1 query
- Lazy load jika perlu
- Cache data populer jika diperlukan

### Security
- Validasi semua input
- Gunakan CSRF protection
- Escape output Blade
- Gunakan middleware admin

## Folder Structure

app/
- Http/
  - Controllers/
    - Admin/
    - Publik/
  - Requests/
- Models/
- Services/
  - Kalkulator/

resources/views/
- admin/
- publik/
- components/
- layouts/

## Calculator System

Each calculator should have:
- input schema
- validation
- calculation service
- result formatter
- explanation section
- SEO metadata
- FAQ schema
- export PDF if result contains table
- export XLSX if result contains table

## SEO Requirements

Every calculator page must have:
- SEO title
- meta description
- canonical URL
- FAQ schema
- breadcrumb schema
- internal links
- structured headings

## Monetization
Prepare layout for:
- Google AdSense
- native ads
- affiliate blocks

## Development Order
1. Setup project
2. Database migration
3. Public layout
4. Admin layout
5. Admin authentication
6. CRUD kategori
7. CRUD kalkulator
8. Calculator logic
9. SEO optimization
10. Ads integration
11. Final optimization

## Definition of Done
Project is considered done if:
- all calculators work
- admin panel works
- SEO metadata dynamic
- mobile responsive
- fast loading
- no Filament dependency
- maintainable structure
