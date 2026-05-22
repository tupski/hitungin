# Requirements Document

## Introduction

Hitungin.my.id adalah website kumpulan kalkulator online gratis yang dibangun menggunakan Laravel 12 tanpa Filament. Website ini fokus pada SEO, trafik organik, monetisasi iklan, performa cepat, dan mobile-friendly dengan admin panel custom.

Website menyediakan berbagai kalkulator (finansial, utilitas, islami) dengan navigasi SPA-like menggunakan Hotwire Turbo, sistem export hasil ke PDF/XLSX, dan fitur SEO lengkap untuk meningkatkan visibilitas organik.

## Glossary

- **System**: Aplikasi web hitungin.my.id secara keseluruhan
- **Public_Website**: Bagian frontend yang dapat diakses pengunjung umum
- **Admin_Panel**: Bagian backend untuk mengelola konten (prefix /admin)
- **Calculator_Engine**: Sistem yang memproses input dan menghasilkan hasil kalkulasi
- **Service_Class**: Kelas PHP yang berisi logic perhitungan kalkulator
- **Schema_Input**: Struktur JSON yang mendefinisikan field input kalkulator
- **Export_Module**: Modul yang menghasilkan file PDF atau XLSX dari hasil kalkulasi
- **SEO_Module**: Modul yang mengelola meta tags, structured data, dan sitemap
- **Turbo_Navigation**: Navigasi SPA-like menggunakan Hotwire Turbo tanpa full page reload
- **Admin_User**: Pengguna dengan akses ke Admin_Panel
- **Visitor**: Pengunjung umum yang mengakses Public_Website
- **Calculator**: Entitas kalkulator individual (KPR, BMI, dll)
- **Category**: Kategori pengelompokan kalkulator
- **Article**: Konten artikel SEO
- **Static_Page**: Halaman statis (About, Contact, Privacy, Terms, Disclaimer)
- **Ad_Slot**: Posisi penempatan iklan AdSense
- **Result_Table**: Hasil kalkulasi yang ditampilkan dalam format tabel
- **PDF_Template**: Template Blade untuk export PDF
- **XLSX_Export**: File Excel hasil export
- **Dashboard_Widget**: Komponen statistik di dashboard admin
- **Meta_Tag**: Tag HTML untuk SEO (title, description, canonical)
- **Structured_Data**: Data terstruktur JSON-LD (FAQ, Breadcrumb)
- **Sitemap**: File XML daftar URL untuk search engine
- **Validation_Rule**: Aturan validasi input menggunakan Form Request
- **Blade_Component**: Komponen Blade reusable
- **ApexChart**: Library chart untuk visualisasi data di dashboard
- **Tabler_Template**: Template admin HTML yang digunakan
- **Migration**: File database migration Laravel
- **Seeder**: File database seeder untuk data awal
- **Middleware**: Laravel middleware untuk proteksi route
- **Route_Name**: Named route Laravel untuk referensi URL
- **Eager_Loading**: Teknik loading relasi database untuk mencegah N+1 query
- **CSRF_Protection**: Proteksi Laravel terhadap Cross-Site Request Forgery
- **Debugbar**: Laravel Debugbar untuk development debugging

## Requirements


### Requirement 1: Project Setup dan Konfigurasi

**User Story:** As a developer, I want to set up the Laravel 12 project with all required dependencies and configurations, so that the development environment is ready for building features.

#### Acceptance Criteria

1. THE System SHALL use Laravel 12 as the PHP framework
2. THE System SHALL use MySQL as the database management system
3. THE System SHALL use Vite as the build tool for frontend assets
4. THE System SHALL use TailwindCSS for styling
5. THE System SHALL use Hotwire Turbo for SPA-like navigation
6. THE System SHALL use Alpine.js for lightweight JavaScript interactions
7. THE System SHALL use Tabler Admin Template for admin panel UI
8. THE System SHALL use ApexCharts for dashboard visualizations
9. THE System SHALL use Laravel DOMPDF for PDF export functionality
10. THE System SHALL use Laravel Excel for XLSX export functionality
11. THE System SHALL use Laravel Debugbar for development debugging
12. THE System SHALL configure database connection using environment variables
13. THE System SHALL use database driver for session storage
14. THE System SHALL use database driver for cache storage
15. THE System SHALL use database driver for queue storage
16. THE System SHALL set application locale to Indonesian (id)
17. THE System SHALL enable debug mode in local environment
18. THE System SHALL disable debug mode in production environment


### Requirement 2: Database Schema dan Migrations

**User Story:** As a developer, I want to create database tables with proper structure and relationships, so that the application can store and retrieve data efficiently.

#### Acceptance Criteria

1. THE System SHALL create a migration for kategori_kalkulator table with columns: id, nama, slug, deskripsi, icon, urutan, aktif, timestamps
2. THE System SHALL create a migration for kalkulator table with columns: id, kategori_id, nama, slug, deskripsi_singkat, deskripsi, schema_input, meta_title, meta_description, unggulan, aktif, urutan, timestamps
3. THE System SHALL create a migration for artikel table with columns: id, judul, slug, excerpt, konten, gambar, meta_title, meta_description, status, published_at, timestamps
4. THE System SHALL create a migration for halaman table with columns: id, judul, slug, konten, meta_title, meta_description, aktif, timestamps
5. THE System SHALL create a migration for pengaturan table with columns: id, key, value, grup, timestamps
6. THE System SHALL create a migration for slot_iklan table with columns: id, nama, posisi, kode, aktif, timestamps
7. THE System SHALL create a foreign key constraint from kalkulator.kategori_id to kategori_kalkulator.id
8. THE System SHALL create unique index on kategori_kalkulator.slug
9. THE System SHALL create unique index on kalkulator.slug
10. THE System SHALL create unique index on artikel.slug
11. THE System SHALL create unique index on halaman.slug
12. THE System SHALL create unique index on pengaturan.key
13. THE System SHALL create index on kalkulator.kategori_id for query optimization
14. THE System SHALL create index on kalkulator.aktif for filtering active calculators
15. THE System SHALL create index on artikel.status for filtering published articles
16. THE System SHALL create index on artikel.published_at for sorting by date
17. THE System SHALL set default value FALSE for aktif columns
18. THE System SHALL set default value 0 for urutan columns
19. THE System SHALL use TEXT type for deskripsi and konten columns
20. THE System SHALL use JSON type for schema_input column


### Requirement 3: Eloquent Models dan Relationships

**User Story:** As a developer, I want to create Eloquent models with proper relationships and attributes, so that I can interact with database efficiently using ORM.

#### Acceptance Criteria

1. THE System SHALL create KategoriKalkulator model with fillable attributes: nama, slug, deskripsi, icon, urutan, aktif
2. THE System SHALL create Kalkulator model with fillable attributes: kategori_id, nama, slug, deskripsi_singkat, deskripsi, schema_input, meta_title, meta_description, unggulan, aktif, urutan
3. THE System SHALL create Artikel model with fillable attributes: judul, slug, excerpt, konten, gambar, meta_title, meta_description, status, published_at
4. THE System SHALL create Halaman model with fillable attributes: judul, slug, konten, meta_title, meta_description, aktif
5. THE System SHALL create Pengaturan model with fillable attributes: key, value, grup
6. THE System SHALL create SlotIklan model with fillable attributes: nama, posisi, kode, aktif
7. THE KategoriKalkulator model SHALL define hasMany relationship to Kalkulator
8. THE Kalkulator model SHALL define belongsTo relationship to KategoriKalkulator
9. THE Kalkulator model SHALL cast schema_input attribute to array type
10. THE Kalkulator model SHALL cast aktif attribute to boolean type
11. THE Kalkulator model SHALL cast unggulan attribute to boolean type
12. THE Artikel model SHALL cast published_at attribute to datetime type
13. THE Artikel model SHALL cast status attribute to string type
14. THE Halaman model SHALL cast aktif attribute to boolean type
15. THE SlotIklan model SHALL cast aktif attribute to boolean type
16. THE KategoriKalkulator model SHALL cast aktif attribute to boolean type
17. THE Kalkulator model SHALL define scope scopeAktif to filter active calculators
18. THE Kalkulator model SHALL define scope scopeUnggulan to filter featured calculators
19. THE Artikel model SHALL define scope scopePublished to filter published articles
20. THE KategoriKalkulator model SHALL define scope scopeAktif to filter active categories


### Requirement 4: Admin Authentication System

**User Story:** As an admin, I want to log in to the admin panel securely, so that I can manage website content.

#### Acceptance Criteria

1. THE System SHALL provide login page at /admin/login route
2. WHEN Admin_User submits valid credentials, THE System SHALL authenticate the user
3. WHEN Admin_User submits invalid credentials, THE System SHALL return error message
4. WHEN Admin_User is authenticated, THE System SHALL redirect to /admin/dashboard
5. WHEN unauthenticated user accesses admin routes, THE System SHALL redirect to /admin/login
6. THE System SHALL use Laravel's built-in authentication system
7. THE System SHALL hash passwords using bcrypt with 12 rounds
8. THE System SHALL create admin middleware to protect admin routes
9. THE System SHALL store authentication session in database
10. THE System SHALL set session lifetime to 120 minutes
11. WHEN Admin_User clicks logout, THE System SHALL invalidate the session
12. WHEN Admin_User clicks logout, THE System SHALL redirect to /admin/login
13. THE System SHALL use CSRF_Protection for login form
14. THE System SHALL validate email format in login form
15. THE System SHALL validate password minimum length of 8 characters
16. THE System SHALL remember login session using remember_token
17. THE System SHALL provide "Remember Me" checkbox option
18. WHEN login fails 5 times, THE System SHALL throttle login attempts for 1 minute
19. THE System SHALL display validation errors on login form
20. THE System SHALL use Blade template for login page


### Requirement 5: Admin Dashboard dengan Widgets dan Charts

**User Story:** As an admin, I want to see dashboard with statistics and charts, so that I can monitor website performance at a glance.

#### Acceptance Criteria

1. THE System SHALL display dashboard at /admin route
2. THE System SHALL display total visitor count widget
3. THE System SHALL display total calculator count widget
4. THE System SHALL display total article count widget
5. THE System SHALL display total category count widget
6. THE System SHALL display popular calculator list widget
7. THE System SHALL display recent article list widget
8. THE System SHALL display daily visitor chart using ApexChart
9. THE System SHALL display calculator usage chart using ApexChart
10. THE System SHALL display popular article chart using ApexChart
11. THE System SHALL use Tabler_Template for dashboard layout
12. THE System SHALL display widgets in responsive grid layout
13. THE System SHALL use card components for each widget
14. THE System SHALL display loading state while fetching chart data
15. THE System SHALL format numbers with thousand separators in widgets
16. THE System SHALL display percentage change indicators in widgets
17. THE System SHALL use icon indicators for metric trends
18. THE System SHALL display last 7 days data in visitor chart
19. THE System SHALL display top 5 calculators in popular calculator widget
20. THE System SHALL display last 5 articles in recent article widget


### Requirement 6: CRUD Kategori Kalkulator

**User Story:** As an admin, I want to create, read, update, and delete calculator categories, so that I can organize calculators into groups.

#### Acceptance Criteria

1. THE System SHALL display category list at /admin/kategori route
2. THE System SHALL display category create form at /admin/kategori/create route
3. THE System SHALL display category edit form at /admin/kategori/{id}/edit route
4. WHEN Admin_User submits create form with valid data, THE System SHALL store new category
5. WHEN Admin_User submits edit form with valid data, THE System SHALL update existing category
6. WHEN Admin_User clicks delete button, THE System SHALL delete the category
7. THE System SHALL validate nama field as required with max 100 characters
8. THE System SHALL validate slug field as required, unique, and URL-safe format
9. THE System SHALL validate deskripsi field as optional with max 500 characters
10. THE System SHALL validate icon field as optional with max 50 characters
11. THE System SHALL validate urutan field as required integer
12. THE System SHALL validate aktif field as required boolean
13. THE System SHALL auto-generate slug from nama if slug is empty
14. THE System SHALL display validation errors on form
15. THE System SHALL use Form Request for validation
16. THE System SHALL display success message after create operation
17. THE System SHALL display success message after update operation
18. THE System SHALL display success message after delete operation
19. THE System SHALL use pagination with 20 items per page
20. THE System SHALL display calculator count for each category in list
21. IF category has associated calculators, THEN THE System SHALL prevent deletion
22. THE System SHALL display search filter in category list
23. THE System SHALL display sort options in category list
24. THE System SHALL use Turbo_Navigation for form submission


### Requirement 7: CRUD Kalkulator

**User Story:** As an admin, I want to create, read, update, and delete calculators, so that I can manage calculator content and configuration.

#### Acceptance Criteria

1. THE System SHALL display calculator list at /admin/kalkulator route
2. THE System SHALL display calculator create form at /admin/kalkulator/create route
3. THE System SHALL display calculator edit form at /admin/kalkulator/{id}/edit route
4. WHEN Admin_User submits create form with valid data, THE System SHALL store new calculator
5. WHEN Admin_User submits edit form with valid data, THE System SHALL update existing calculator
6. WHEN Admin_User clicks delete button, THE System SHALL delete the calculator
7. THE System SHALL validate kategori_id field as required and exists in kategori_kalkulator table
8. THE System SHALL validate nama field as required with max 150 characters
9. THE System SHALL validate slug field as required, unique, and URL-safe format
10. THE System SHALL validate deskripsi_singkat field as required with max 300 characters
11. THE System SHALL validate deskripsi field as required
12. THE System SHALL validate schema_input field as required valid JSON
13. THE System SHALL validate meta_title field as optional with max 60 characters
14. THE System SHALL validate meta_description field as optional with max 160 characters
15. THE System SHALL validate unggulan field as required boolean
16. THE System SHALL validate aktif field as required boolean
17. THE System SHALL validate urutan field as required integer
18. THE System SHALL auto-generate slug from nama if slug is empty
19. THE System SHALL auto-generate meta_title from nama if meta_title is empty
20. THE System SHALL auto-generate meta_description from deskripsi_singkat if meta_description is empty
21. THE System SHALL display validation errors on form
22. THE System SHALL use Form Request for validation
23. THE System SHALL display success message after create operation
24. THE System SHALL display success message after update operation
25. THE System SHALL display success message after delete operation
26. THE System SHALL use pagination with 20 items per page
27. THE System SHALL display category filter in calculator list
28. THE System SHALL display status filter in calculator list
29. THE System SHALL display search filter in calculator list
30. THE System SHALL use Turbo_Navigation for form submission
31. THE System SHALL provide JSON schema editor for schema_input field
32. THE System SHALL display preview of calculator configuration


### Requirement 8: CRUD Artikel

**User Story:** As an admin, I want to create, read, update, and delete articles, so that I can publish SEO content to attract organic traffic.

#### Acceptance Criteria

1. THE System SHALL display article list at /admin/artikel route
2. THE System SHALL display article create form at /admin/artikel/create route
3. THE System SHALL display article edit form at /admin/artikel/{id}/edit route
4. WHEN Admin_User submits create form with valid data, THE System SHALL store new article
5. WHEN Admin_User submits edit form with valid data, THE System SHALL update existing article
6. WHEN Admin_User clicks delete button, THE System SHALL delete the article
7. THE System SHALL validate judul field as required with max 200 characters
8. THE System SHALL validate slug field as required, unique, and URL-safe format
9. THE System SHALL validate excerpt field as required with max 300 characters
10. THE System SHALL validate konten field as required
11. THE System SHALL validate gambar field as optional valid image file
12. THE System SHALL validate meta_title field as optional with max 60 characters
13. THE System SHALL validate meta_description field as optional with max 160 characters
14. THE System SHALL validate status field as required with values: draft, published
15. THE System SHALL validate published_at field as optional valid datetime
16. THE System SHALL auto-generate slug from judul if slug is empty
17. THE System SHALL auto-generate meta_title from judul if meta_title is empty
18. THE System SHALL auto-generate meta_description from excerpt if meta_description is empty
19. WHEN status is changed to published, THE System SHALL set published_at to current datetime if empty
20. THE System SHALL upload gambar to storage/app/public/artikel directory
21. THE System SHALL resize uploaded gambar to max 1200px width
22. THE System SHALL display validation errors on form
23. THE System SHALL use Form Request for validation
24. THE System SHALL display success message after create operation
25. THE System SHALL display success message after update operation
26. THE System SHALL display success message after delete operation
27. THE System SHALL use pagination with 20 items per page
28. THE System SHALL display status filter in article list
29. THE System SHALL display search filter in article list
30. THE System SHALL display sort by published_at option
31. THE System SHALL use Turbo_Navigation for form submission
32. THE System SHALL provide rich text editor for konten field


### Requirement 9: CRUD Halaman Statis

**User Story:** As an admin, I want to create, read, update, and delete static pages, so that I can manage About, Contact, Privacy Policy, Terms, and Disclaimer pages.

#### Acceptance Criteria

1. THE System SHALL display page list at /admin/halaman route
2. THE System SHALL display page create form at /admin/halaman/create route
3. THE System SHALL display page edit form at /admin/halaman/{id}/edit route
4. WHEN Admin_User submits create form with valid data, THE System SHALL store new page
5. WHEN Admin_User submits edit form with valid data, THE System SHALL update existing page
6. WHEN Admin_User clicks delete button, THE System SHALL delete the page
7. THE System SHALL validate judul field as required with max 150 characters
8. THE System SHALL validate slug field as required, unique, and URL-safe format
9. THE System SHALL validate konten field as required
10. THE System SHALL validate meta_title field as optional with max 60 characters
11. THE System SHALL validate meta_description field as optional with max 160 characters
12. THE System SHALL validate aktif field as required boolean
13. THE System SHALL auto-generate slug from judul if slug is empty
14. THE System SHALL auto-generate meta_title from judul if meta_title is empty
15. THE System SHALL display validation errors on form
16. THE System SHALL use Form Request for validation
17. THE System SHALL display success message after create operation
18. THE System SHALL display success message after update operation
19. THE System SHALL display success message after delete operation
20. THE System SHALL use pagination with 20 items per page
21. THE System SHALL display status filter in page list
22. THE System SHALL display search filter in page list
23. THE System SHALL use Turbo_Navigation for form submission
24. THE System SHALL provide rich text editor for konten field


### Requirement 10: Pengaturan Website

**User Story:** As an admin, I want to manage website settings, so that I can configure site name, SEO defaults, and other global configurations.

#### Acceptance Criteria

1. THE System SHALL display settings page at /admin/pengaturan route
2. THE System SHALL group settings by grup field
3. THE System SHALL display settings in tabbed interface by group
4. WHEN Admin_User updates settings, THE System SHALL save changes to database
5. THE System SHALL validate each setting value based on its type
6. THE System SHALL provide setting groups: umum, seo, iklan, sosial_media
7. THE System SHALL provide setting key: site_name in umum group
8. THE System SHALL provide setting key: site_description in umum group
9. THE System SHALL provide setting key: site_logo in umum group
10. THE System SHALL provide setting key: default_meta_title in seo group
11. THE System SHALL provide setting key: default_meta_description in seo group
12. THE System SHALL provide setting key: google_analytics_id in seo group
13. THE System SHALL provide setting key: google_adsense_id in iklan group
14. THE System SHALL provide setting key: facebook_url in sosial_media group
15. THE System SHALL provide setting key: twitter_url in sosial_media group
16. THE System SHALL provide setting key: instagram_url in sosial_media group
17. THE System SHALL cache settings after update
18. THE System SHALL provide helper function to retrieve setting value by key
19. THE System SHALL display success message after update operation
20. THE System SHALL use Form Request for validation


### Requirement 11: CRUD Slot Iklan

**User Story:** As an admin, I want to manage ad slots, so that I can configure AdSense placement throughout the website.

#### Acceptance Criteria

1. THE System SHALL display ad slot list at /admin/slot-iklan route
2. THE System SHALL display ad slot create form at /admin/slot-iklan/create route
3. THE System SHALL display ad slot edit form at /admin/slot-iklan/{id}/edit route
4. WHEN Admin_User submits create form with valid data, THE System SHALL store new ad slot
5. WHEN Admin_User submits edit form with valid data, THE System SHALL update existing ad slot
6. WHEN Admin_User clicks delete button, THE System SHALL delete the ad slot
7. THE System SHALL validate nama field as required with max 100 characters
8. THE System SHALL validate posisi field as required with values: header, sidebar, dalam_artikel, bawah_hasil, footer
9. THE System SHALL validate kode field as required
10. THE System SHALL validate aktif field as required boolean
11. THE System SHALL display validation errors on form
12. THE System SHALL use Form Request for validation
13. THE System SHALL display success message after create operation
14. THE System SHALL display success message after update operation
15. THE System SHALL display success message after delete operation
16. THE System SHALL use pagination with 20 items per page
17. THE System SHALL display position filter in ad slot list
18. THE System SHALL display status filter in ad slot list
19. THE System SHALL use Turbo_Navigation for form submission
20. THE System SHALL provide code editor for kode field with syntax highlighting


### Requirement 12: Public Homepage

**User Story:** As a visitor, I want to see the homepage with featured calculators and categories, so that I can quickly find the calculator I need.

#### Acceptance Criteria

1. THE System SHALL display homepage at / route
2. THE System SHALL display site name and tagline in header
3. THE System SHALL display featured calculators section
4. THE System SHALL display all active categories with calculator count
5. THE System SHALL display recent articles section
6. THE System SHALL display search bar for calculators
7. THE System SHALL use responsive mobile-first layout
8. THE System SHALL use Turbo_Navigation for all internal links
9. THE System SHALL display category icon for each category
10. THE System SHALL display calculator count for each category
11. THE System SHALL limit featured calculators to 6 items
12. THE System SHALL limit recent articles to 3 items
13. THE System SHALL use Eager_Loading to prevent N+1 queries
14. THE System SHALL display loading indicator during Turbo navigation
15. THE System SHALL use TailwindCSS for styling
16. THE System SHALL display ad slot at header position if active
17. THE System SHALL display ad slot at footer position if active
18. THE System SHALL use lazy loading for images
19. THE System SHALL display breadcrumb navigation
20. THE System SHALL use semantic HTML5 elements


### Requirement 13: Halaman Kategori Kalkulator

**User Story:** As a visitor, I want to see all calculators in a specific category, so that I can browse related calculators.

#### Acceptance Criteria

1. THE System SHALL display category page at /kategori/{slug} route
2. THE System SHALL display category name as page heading
3. THE System SHALL display category description
4. THE System SHALL display all active calculators in the category
5. THE System SHALL display calculator name, short description, and icon
6. THE System SHALL use pagination with 12 calculators per page
7. THE System SHALL use responsive grid layout
8. THE System SHALL use Turbo_Navigation for pagination
9. THE System SHALL use Eager_Loading to load category with calculators
10. THE System SHALL display breadcrumb navigation
11. THE System SHALL display ad slot at sidebar position if active
12. THE System SHALL display related categories section
13. THE System SHALL sort calculators by urutan field ascending
14. WHEN category slug is invalid, THE System SHALL return 404 error
15. WHEN category is inactive, THE System SHALL return 404 error
16. THE System SHALL use semantic HTML5 elements
17. THE System SHALL display calculator count in category
18. THE System SHALL use card layout for each calculator
19. THE System SHALL display hover effect on calculator cards
20. THE System SHALL use lazy loading for calculator icons


### Requirement 14: Halaman Detail Kalkulator

**User Story:** As a visitor, I want to see calculator detail page with input form and description, so that I can use the calculator and understand how it works.

#### Acceptance Criteria

1. THE System SHALL display calculator page at /kalkulator/{slug} route
2. THE System SHALL display calculator name as page heading
3. THE System SHALL display calculator description
4. THE System SHALL display input form based on schema_input
5. THE System SHALL display calculate button
6. THE System SHALL display result section after calculation
7. THE System SHALL display explanation section with calculation details
8. THE System SHALL display FAQ section
9. THE System SHALL display related calculators section
10. THE System SHALL use responsive layout
11. THE System SHALL use Turbo_Navigation for form submission
12. THE System SHALL validate input based on schema_input rules
13. THE System SHALL display validation errors inline
14. WHEN calculator slug is invalid, THE System SHALL return 404 error
15. WHEN calculator is inactive, THE System SHALL return 404 error
16. THE System SHALL use Eager_Loading to load calculator with category
17. THE System SHALL display breadcrumb navigation
18. THE System SHALL display ad slot at bawah_hasil position after calculation
19. THE System SHALL display ad slot at sidebar position if active
20. THE System SHALL use semantic HTML5 elements
21. THE System SHALL display loading indicator during calculation
22. THE System SHALL preserve input values after calculation
23. THE System SHALL allow recalculation with different inputs
24. THE System SHALL display share buttons for social media


### Requirement 15: Calculator Engine dan Service Classes

**User Story:** As a developer, I want to implement calculator logic in service classes, so that calculation logic is separated from controllers and reusable.

#### Acceptance Criteria

1. THE System SHALL create Service_Class for each calculator type
2. THE System SHALL create KprService for KPR calculator
3. THE System SHALL create CicilanMobilService for car loan calculator
4. THE System SHALL create PinjamanService for loan calculator
5. THE System SHALL create BungaService for interest calculator
6. THE System SHALL create BmiService for BMI calculator
7. THE System SHALL create DiskonService for discount calculator
8. THE System SHALL create PersentaseService for percentage calculator
9. THE System SHALL create UmurService for age calculator
10. THE System SHALL create TanggalService for date calculator
11. THE System SHALL create ZakatService for zakat calculator
12. THE Calculator_Engine SHALL accept input array and schema_input
13. THE Calculator_Engine SHALL validate input against schema_input
14. THE Calculator_Engine SHALL call appropriate Service_Class based on calculator type
15. THE Service_Class SHALL return calculation result as array
16. THE Service_Class SHALL return explanation text
17. THE Service_Class SHALL return formatted result for display
18. THE Service_Class SHALL handle calculation errors gracefully
19. THE Service_Class SHALL use precise decimal calculation for financial calculators
20. THE Service_Class SHALL format currency values with Indonesian Rupiah format
21. THE Service_Class SHALL format percentage values with 2 decimal places
22. THE Service_Class SHALL format date values with Indonesian locale
23. THE Service_Class SHALL validate input ranges and constraints
24. THE Service_Class SHALL throw validation exception for invalid input


### Requirement 16: KPR Calculator Service

**User Story:** As a visitor, I want to calculate KPR (home loan) installments, so that I can plan my home purchase budget.

#### Acceptance Criteria

1. THE KprService SHALL accept input: harga_rumah, uang_muka, suku_bunga, jangka_waktu
2. THE KprService SHALL validate harga_rumah as positive number
3. THE KprService SHALL validate uang_muka as positive number less than harga_rumah
4. THE KprService SHALL validate suku_bunga as positive number between 0 and 100
5. THE KprService SHALL validate jangka_waktu as positive integer
6. THE KprService SHALL calculate jumlah_pinjaman as harga_rumah minus uang_muka
7. THE KprService SHALL calculate monthly interest rate from annual suku_bunga
8. THE KprService SHALL calculate total months from jangka_waktu in years
9. THE KprService SHALL calculate monthly installment using annuity formula
10. THE KprService SHALL calculate total payment as monthly installment times total months
11. THE KprService SHALL calculate total interest as total payment minus jumlah_pinjaman
12. THE KprService SHALL generate amortization table with columns: bulan, angsuran_pokok, angsuran_bunga, total_angsuran, sisa_pinjaman
13. THE KprService SHALL format currency values with Rupiah format
14. THE KprService SHALL format percentage values with 2 decimal places
15. THE KprService SHALL return result as Result_Table
16. THE KprService SHALL return explanation text describing calculation method
17. THE KprService SHALL return summary with key metrics
18. THE KprService SHALL handle edge case when suku_bunga is 0
19. THE KprService SHALL handle edge case when uang_muka equals harga_rumah
20. THE KprService SHALL use precise decimal calculation to avoid rounding errors


### Requirement 17: BMI Calculator Service

**User Story:** As a visitor, I want to calculate my Body Mass Index (BMI), so that I can assess my health status.

#### Acceptance Criteria

1. THE BmiService SHALL accept input: berat_badan, tinggi_badan
2. THE BmiService SHALL validate berat_badan as positive number between 1 and 500
3. THE BmiService SHALL validate tinggi_badan as positive number between 50 and 300
4. THE BmiService SHALL calculate BMI as berat_badan divided by tinggi_badan squared (in meters)
5. THE BmiService SHALL determine category based on BMI value
6. THE BmiService SHALL return category "Kurus" when BMI is less than 18.5
7. THE BmiService SHALL return category "Normal" when BMI is between 18.5 and 24.9
8. THE BmiService SHALL return category "Gemuk" when BMI is between 25 and 29.9
9. THE BmiService SHALL return category "Obesitas" when BMI is 30 or more
10. THE BmiService SHALL format BMI value with 2 decimal places
11. THE BmiService SHALL return health recommendation based on category
12. THE BmiService SHALL return ideal weight range based on tinggi_badan
13. THE BmiService SHALL return explanation text describing BMI calculation
14. THE BmiService SHALL return color indicator for each category
15. THE BmiService SHALL handle edge case when tinggi_badan is 0


### Requirement 18: Zakat Calculator Service

**User Story:** As a Muslim visitor, I want to calculate zakat obligations, so that I can fulfill my religious duty.

#### Acceptance Criteria

1. THE ZakatService SHALL accept input: jenis_zakat, nilai_harta, nisab, haul
2. THE ZakatService SHALL validate jenis_zakat with values: mal, penghasilan, emas, perak, perdagangan
3. THE ZakatService SHALL validate nilai_harta as positive number
4. THE ZakatService SHALL validate nisab as positive number
5. THE ZakatService SHALL validate haul as boolean
6. THE ZakatService SHALL calculate zakat mal as 2.5% of nilai_harta when nilai_harta exceeds nisab and haul is true
7. THE ZakatService SHALL calculate zakat penghasilan as 2.5% of nilai_harta when nilai_harta exceeds nisab
8. THE ZakatService SHALL calculate zakat emas as 2.5% of nilai_harta when nilai_harta exceeds 85 grams gold equivalent
9. THE ZakatService SHALL calculate zakat perak as 2.5% of nilai_harta when nilai_harta exceeds 595 grams silver equivalent
10. THE ZakatService SHALL calculate zakat perdagangan as 2.5% of nilai_harta when nilai_harta exceeds nisab and haul is true
11. THE ZakatService SHALL return zakat amount as 0 when nilai_harta is below nisab
12. THE ZakatService SHALL return zakat amount as 0 when haul is false for zakat types requiring haul
13. THE ZakatService SHALL format currency values with Rupiah format
14. THE ZakatService SHALL return explanation text describing zakat calculation rules
15. THE ZakatService SHALL return nisab threshold for reference
16. THE ZakatService SHALL return whether zakat is wajib or not
17. THE ZakatService SHALL return dalil (Islamic reference) for the calculation


### Requirement 19: Export Calculator Results to PDF

**User Story:** As a visitor, I want to export calculator results to PDF, so that I can save and print the calculation for my records.

#### Acceptance Criteria

1. THE System SHALL display export PDF button when calculator result contains Result_Table
2. WHEN Visitor clicks export PDF button, THE System SHALL generate PDF file
3. THE System SHALL use Laravel DOMPDF for PDF generation
4. THE System SHALL create PDF_Template for each calculator type with table results
5. THE System SHALL include calculator name in PDF header
6. THE System SHALL include calculation date in PDF header
7. THE System SHALL include hitungin.my.id branding in PDF footer
8. THE System SHALL include input parameters in PDF
9. THE System SHALL include calculation results table in PDF
10. THE System SHALL include summary section in PDF
11. THE System SHALL format currency values with Rupiah format in PDF
12. THE System SHALL format percentage values with 2 decimal places in PDF
13. THE System SHALL use readable font size for PDF content
14. THE System SHALL use proper table styling in PDF
15. THE System SHALL set PDF filename using calculator name and timestamp
16. THE System SHALL set PDF page size to A4
17. THE System SHALL set PDF orientation to portrait for most calculators
18. THE System SHALL set PDF orientation to landscape for wide tables
19. THE System SHALL handle PDF generation errors gracefully
20. THE System SHALL return PDF as download response


### Requirement 20: Export Calculator Results to XLSX

**User Story:** As a visitor, I want to export calculator results to Excel, so that I can analyze and manipulate the data further.

#### Acceptance Criteria

1. THE System SHALL display export XLSX button when calculator result contains Result_Table
2. WHEN Visitor clicks export XLSX button, THE System SHALL generate XLSX file
3. THE System SHALL use Laravel Excel for XLSX generation
4. THE System SHALL create XLSX_Export class for each calculator type with table results
5. THE System SHALL include calculator name as sheet name
6. THE System SHALL include calculation date in first row
7. THE System SHALL include input parameters section in XLSX
8. THE System SHALL include calculation results table with proper headers
9. THE System SHALL include summary section in XLSX
10. THE System SHALL format currency columns with Rupiah format in XLSX
11. THE System SHALL format percentage columns with percentage format in XLSX
12. THE System SHALL format number columns with thousand separators
13. THE System SHALL auto-size column widths for readability
14. THE System SHALL apply header row styling with bold font and background color
15. THE System SHALL apply alternating row colors for better readability
16. THE System SHALL set XLSX filename using calculator name and timestamp
17. THE System SHALL handle XLSX generation errors gracefully
18. THE System SHALL return XLSX as download response
19. THE System SHALL use same calculation result data as displayed on screen
20. THE System SHALL not duplicate calculation logic in export classes


### Requirement 21: Halaman Artikel

**User Story:** As a visitor, I want to read SEO articles, so that I can learn more about calculators and related topics.

#### Acceptance Criteria

1. THE System SHALL display article list at /artikel route
2. THE System SHALL display article detail at /artikel/{slug} route
3. THE System SHALL display article title, excerpt, image, and published date in list
4. THE System SHALL display article title, content, image, and published date in detail
5. THE System SHALL use pagination with 12 articles per page
6. THE System SHALL use responsive grid layout for article list
7. THE System SHALL use Turbo_Navigation for pagination
8. THE System SHALL display only published articles
9. THE System SHALL sort articles by published_at descending
10. THE System SHALL use Eager_Loading to optimize queries
11. WHEN article slug is invalid, THE System SHALL return 404 error
12. WHEN article status is not published, THE System SHALL return 404 error
13. THE System SHALL display breadcrumb navigation
14. THE System SHALL display ad slot at dalam_artikel position in article detail
15. THE System SHALL display ad slot at sidebar position if active
16. THE System SHALL display related articles section in detail page
17. THE System SHALL display share buttons for social media
18. THE System SHALL use semantic HTML5 elements
19. THE System SHALL use lazy loading for article images
20. THE System SHALL display reading time estimate in article detail


### Requirement 22: Halaman Statis (About, Contact, Privacy, Terms, Disclaimer)

**User Story:** As a visitor, I want to access static pages, so that I can learn about the website, contact the team, and understand policies.

#### Acceptance Criteria

1. THE System SHALL display static page at /{slug} route
2. THE System SHALL display page title as heading
3. THE System SHALL display page content
4. THE System SHALL use responsive layout
5. THE System SHALL use Turbo_Navigation for internal links
6. WHEN page slug is invalid, THE System SHALL return 404 error
7. WHEN page is inactive, THE System SHALL return 404 error
8. THE System SHALL display breadcrumb navigation
9. THE System SHALL display ad slot at sidebar position if active
10. THE System SHALL use semantic HTML5 elements
11. THE System SHALL provide contact form on contact page
12. WHEN Visitor submits contact form, THE System SHALL send email to admin
13. THE System SHALL validate contact form fields
14. THE System SHALL display success message after form submission
15. THE System SHALL use CSRF_Protection for contact form
16. THE System SHALL display reCAPTCHA on contact form to prevent spam
17. THE System SHALL display social media links in contact page
18. THE System SHALL display email address in contact page
19. THE System SHALL format content with proper typography
20. THE System SHALL display last updated date for policy pages


### Requirement 23: SEO Meta Tags dan Open Graph

**User Story:** As a website owner, I want dynamic SEO meta tags on all pages, so that search engines can properly index and display my content.

#### Acceptance Criteria

1. THE SEO_Module SHALL generate meta title for each page
2. THE SEO_Module SHALL generate meta description for each page
3. THE SEO_Module SHALL generate canonical URL for each page
4. THE SEO_Module SHALL generate Open Graph title for each page
5. THE SEO_Module SHALL generate Open Graph description for each page
6. THE SEO_Module SHALL generate Open Graph image for each page
7. THE SEO_Module SHALL generate Open Graph URL for each page
8. THE SEO_Module SHALL generate Open Graph type for each page
9. THE SEO_Module SHALL generate Twitter Card meta tags
10. THE SEO_Module SHALL use page-specific meta_title if available
11. THE SEO_Module SHALL use default_meta_title from settings if page-specific is not available
12. THE SEO_Module SHALL use page-specific meta_description if available
13. THE SEO_Module SHALL use default_meta_description from settings if page-specific is not available
14. THE SEO_Module SHALL limit meta title to 60 characters
15. THE SEO_Module SHALL limit meta description to 160 characters
16. THE SEO_Module SHALL include site name in meta title
17. THE SEO_Module SHALL use absolute URLs for canonical and Open Graph URLs
18. THE SEO_Module SHALL use HTTPS protocol for all URLs
19. THE SEO_Module SHALL provide Blade_Component for rendering meta tags
20. THE SEO_Module SHALL escape HTML entities in meta tag content


### Requirement 24: JSON-LD Structured Data

**User Story:** As a website owner, I want structured data on calculator pages, so that search engines can display rich snippets in search results.

#### Acceptance Criteria

1. THE SEO_Module SHALL generate FAQ schema for calculator pages
2. THE SEO_Module SHALL generate Breadcrumb schema for all pages
3. THE SEO_Module SHALL generate WebSite schema for homepage
4. THE SEO_Module SHALL generate Organization schema for homepage
5. THE SEO_Module SHALL use JSON-LD format for Structured_Data
6. THE SEO_Module SHALL include @context as "https://schema.org"
7. THE SEO_Module SHALL include @type for each schema
8. THE SEO_Module SHALL validate JSON-LD syntax
9. THE SEO_Module SHALL include FAQ questions and answers from calculator description
10. THE SEO_Module SHALL include breadcrumb items with name, item, and position
11. THE SEO_Module SHALL include website name, URL, and search action in WebSite schema
12. THE SEO_Module SHALL include organization name, logo, and social profiles in Organization schema
13. THE SEO_Module SHALL escape special characters in JSON-LD content
14. THE SEO_Module SHALL provide Blade_Component for rendering structured data
15. THE SEO_Module SHALL place structured data in <head> section
16. THE SEO_Module SHALL use absolute URLs in structured data
17. THE SEO_Module SHALL include image URLs in structured data when available
18. THE SEO_Module SHALL follow Google's structured data guidelines
19. THE SEO_Module SHALL handle missing data gracefully
20. THE SEO_Module SHALL not include empty or null values in structured data


### Requirement 25: XML Sitemap Generation

**User Story:** As a website owner, I want an XML sitemap, so that search engines can discover and crawl all pages efficiently.

#### Acceptance Criteria

1. THE SEO_Module SHALL generate XML sitemap at /sitemap.xml route
2. THE SEO_Module SHALL include homepage in sitemap
3. THE SEO_Module SHALL include all active calculator pages in sitemap
4. THE SEO_Module SHALL include all active category pages in sitemap
5. THE SEO_Module SHALL include all published article pages in sitemap
6. THE SEO_Module SHALL include all active static pages in sitemap
7. THE SEO_Module SHALL use absolute URLs in sitemap
8. THE SEO_Module SHALL include <loc> element for each URL
9. THE SEO_Module SHALL include <lastmod> element for each URL
10. THE SEO_Module SHALL include <changefreq> element for each URL
11. THE SEO_Module SHALL include <priority> element for each URL
12. THE SEO_Module SHALL set priority 1.0 for homepage
13. THE SEO_Module SHALL set priority 0.8 for calculator pages
14. THE SEO_Module SHALL set priority 0.6 for category pages
15. THE SEO_Module SHALL set priority 0.5 for article pages
16. THE SEO_Module SHALL set priority 0.4 for static pages
17. THE SEO_Module SHALL set changefreq "daily" for homepage
18. THE SEO_Module SHALL set changefreq "weekly" for calculator and category pages
19. THE SEO_Module SHALL set changefreq "monthly" for article and static pages
20. THE SEO_Module SHALL use XML declaration with UTF-8 encoding
21. THE SEO_Module SHALL use urlset namespace "http://www.sitemaps.org/schemas/sitemap/0.9"
22. THE SEO_Module SHALL cache sitemap for 24 hours
23. THE SEO_Module SHALL return sitemap with Content-Type "application/xml"
24. THE SEO_Module SHALL escape special XML characters in URLs


### Requirement 26: Robots.txt Configuration

**User Story:** As a website owner, I want a robots.txt file, so that I can control search engine crawling behavior.

#### Acceptance Criteria

1. THE System SHALL serve robots.txt at /robots.txt route
2. THE System SHALL allow all user agents by default
3. THE System SHALL include sitemap URL in robots.txt
4. THE System SHALL disallow crawling of /admin paths
5. THE System SHALL disallow crawling of /login paths
6. THE System SHALL disallow crawling of /api paths if API exists
7. THE System SHALL allow crawling of /kalkulator paths
8. THE System SHALL allow crawling of /kategori paths
9. THE System SHALL allow crawling of /artikel paths
10. THE System SHALL allow crawling of static page paths
11. THE System SHALL use proper robots.txt syntax
12. THE System SHALL return robots.txt with Content-Type "text/plain"
13. THE System SHALL include crawl-delay directive if needed
14. THE System SHALL include host directive with primary domain
15. THE System SHALL handle robots.txt generation errors gracefully


### Requirement 27: Hotwire Turbo Navigation

**User Story:** As a visitor, I want smooth page transitions without full page reload, so that I have a better browsing experience.

#### Acceptance Criteria

1. THE System SHALL install @hotwired/turbo package
2. THE System SHALL import Turbo in resources/js/app.js
3. THE System SHALL enable Turbo Drive globally
4. THE System SHALL use Turbo_Navigation for all internal links
5. THE System SHALL use Turbo_Navigation for pagination links
6. THE System SHALL use Turbo_Navigation for form submissions where appropriate
7. THE System SHALL preserve scroll position during navigation
8. THE System SHALL display loading indicator during Turbo navigation
9. THE System SHALL update browser URL during Turbo navigation
10. THE System SHALL support browser back/forward buttons
11. THE System SHALL reinitialize JavaScript after Turbo navigation
12. THE System SHALL reinitialize Alpine.js components after Turbo navigation
13. THE System SHALL prevent duplicate event listeners after navigation
14. THE System SHALL handle Turbo navigation errors gracefully
15. THE System SHALL disable Turbo for external links
16. THE System SHALL disable Turbo for download links
17. THE System SHALL disable Turbo for logout links
18. THE System SHALL use data-turbo="false" attribute to disable Turbo on specific elements
19. THE System SHALL use Turbo Frame for calculator result updates
20. THE System SHALL optimize asset loading for Turbo navigation


### Requirement 28: Responsive Mobile-First Design

**User Story:** As a mobile visitor, I want the website to work perfectly on my device, so that I can use calculators on the go.

#### Acceptance Criteria

1. THE System SHALL use mobile-first approach for all layouts
2. THE System SHALL use TailwindCSS responsive utilities
3. THE System SHALL use breakpoints: sm (640px), md (768px), lg (1024px), xl (1280px)
4. THE System SHALL display single column layout on mobile devices
5. THE System SHALL display multi-column layout on desktop devices
6. THE System SHALL use responsive navigation menu
7. THE System SHALL use hamburger menu on mobile devices
8. THE System SHALL use horizontal menu on desktop devices
9. THE System SHALL optimize touch targets for mobile (minimum 44x44px)
10. THE System SHALL use readable font sizes on mobile (minimum 16px)
11. THE System SHALL optimize form inputs for mobile devices
12. THE System SHALL use appropriate input types for mobile keyboards
13. THE System SHALL optimize images for different screen sizes
14. THE System SHALL use responsive tables with horizontal scroll if needed
15. THE System SHALL test layout on common mobile devices
16. THE System SHALL ensure calculator forms are usable on mobile
17. THE System SHALL ensure admin panel is usable on tablets
18. THE System SHALL use viewport meta tag for proper scaling
19. THE System SHALL prevent horizontal scroll on mobile
20. THE System SHALL optimize tap targets spacing on mobile


### Requirement 29: Performance Optimization

**User Story:** As a visitor, I want fast page load times, so that I can quickly access calculators without waiting.

#### Acceptance Criteria

1. THE System SHALL optimize database queries using Eager_Loading
2. THE System SHALL prevent N+1 query problems
3. THE System SHALL use database indexing for frequently queried columns
4. THE System SHALL cache frequently accessed data
5. THE System SHALL cache settings for 24 hours
6. THE System SHALL cache sitemap for 24 hours
7. THE System SHALL use lazy loading for images
8. THE System SHALL optimize images before upload
9. THE System SHALL compress CSS and JavaScript in production
10. THE System SHALL minify HTML output in production
11. THE System SHALL use Vite for asset bundling
12. THE System SHALL enable browser caching for static assets
13. THE System SHALL use CDN for static assets if available
14. THE System SHALL optimize font loading
15. THE System SHALL reduce number of HTTP requests
16. THE System SHALL achieve page load time under 3 seconds
17. THE System SHALL achieve Time to First Byte (TTFB) under 600ms
18. THE System SHALL achieve First Contentful Paint (FCP) under 1.8 seconds
19. THE System SHALL achieve Largest Contentful Paint (LCP) under 2.5 seconds
20. THE System SHALL achieve Cumulative Layout Shift (CLS) under 0.1
21. THE System SHALL use async/defer for non-critical JavaScript
22. THE System SHALL inline critical CSS
23. THE System SHALL use database connection pooling
24. THE System SHALL monitor query performance using Debugbar in development


### Requirement 30: Security Implementation

**User Story:** As a website owner, I want secure application, so that user data and admin access are protected.

#### Acceptance Criteria

1. THE System SHALL use CSRF_Protection for all forms
2. THE System SHALL validate all user inputs
3. THE System SHALL use Form Request for input validation
4. THE System SHALL sanitize user inputs before database storage
5. THE System SHALL escape output in Blade templates
6. THE System SHALL use parameterized queries to prevent SQL injection
7. THE System SHALL hash passwords using bcrypt with 12 rounds
8. THE System SHALL use HTTPS in production environment
9. THE System SHALL set secure flag for cookies in production
10. THE System SHALL set httpOnly flag for session cookies
11. THE System SHALL implement rate limiting for login attempts
12. THE System SHALL implement rate limiting for contact form
13. THE System SHALL use Middleware for admin route protection
14. THE System SHALL validate file uploads for type and size
15. THE System SHALL store uploaded files outside public directory
16. THE System SHALL use random filenames for uploaded files
17. THE System SHALL set proper file permissions
18. THE System SHALL disable directory listing
19. THE System SHALL hide Laravel version in headers
20. THE System SHALL log security events
21. THE System SHALL use environment variables for sensitive configuration
22. THE System SHALL not commit .env file to version control
23. THE System SHALL validate redirect URLs to prevent open redirect
24. THE System SHALL implement Content Security Policy headers


### Requirement 31: AdSense Integration

**User Story:** As a website owner, I want to display AdSense ads, so that I can monetize the website traffic.

#### Acceptance Criteria

1. THE System SHALL display Ad_Slot at header position on all pages
2. THE System SHALL display Ad_Slot at sidebar position on desktop layout
3. THE System SHALL display Ad_Slot at dalam_artikel position in article content
4. THE System SHALL display Ad_Slot at bawah_hasil position after calculator results
5. THE System SHALL display Ad_Slot at footer position on all pages
6. THE System SHALL only display active Ad_Slot
7. THE System SHALL use lazy loading for ad slots
8. THE System SHALL prevent Cumulative Layout Shift (CLS) from ads
9. THE System SHALL reserve space for ad slots before loading
10. THE System SHALL use responsive ad units
11. THE System SHALL hide sidebar ads on mobile devices
12. THE System SHALL use appropriate ad sizes for each position
13. THE System SHALL include Google AdSense script in head section
14. THE System SHALL use data-ad-client attribute from settings
15. THE System SHALL use data-ad-slot attribute from slot_iklan table
16. THE System SHALL comply with AdSense policies
17. THE System SHALL not place ads on admin pages
18. THE System SHALL not place ads on login page
19. THE System SHALL provide option to disable ads per page
20. THE System SHALL track ad performance in admin dashboard


### Requirement 32: Error Handling dan Logging

**User Story:** As a developer, I want comprehensive error handling and logging, so that I can debug issues and monitor application health.

#### Acceptance Criteria

1. THE System SHALL display custom 404 error page
2. THE System SHALL display custom 500 error page
3. THE System SHALL display custom 403 error page
4. THE System SHALL log all errors to storage/logs directory
5. THE System SHALL log error level, message, stack trace, and context
6. THE System SHALL use daily log rotation
7. THE System SHALL display detailed errors in local environment
8. THE System SHALL display generic errors in production environment
9. THE System SHALL log database query errors
10. THE System SHALL log authentication failures
11. THE System SHALL log validation errors
12. THE System SHALL log file upload errors
13. THE System SHALL log external API errors
14. THE System SHALL send critical errors to admin email
15. THE System SHALL use Laravel's exception handler
16. THE System SHALL catch and handle calculator service exceptions
17. THE System SHALL catch and handle export generation exceptions
18. THE System SHALL provide user-friendly error messages
19. THE System SHALL include error ID for support reference
20. THE System SHALL use Debugbar for development debugging
21. THE System SHALL display SQL queries in Debugbar
22. THE System SHALL display route information in Debugbar
23. THE System SHALL display memory usage in Debugbar
24. THE System SHALL disable Debugbar in production environment


### Requirement 33: Database Seeding

**User Story:** As a developer, I want database seeders with sample data, so that I can quickly set up development and testing environments.

#### Acceptance Criteria

1. THE System SHALL create Seeder for admin user
2. THE System SHALL create Seeder for kategori_kalkulator with 3 categories
3. THE System SHALL create Seeder for kalkulator with 10 calculators
4. THE System SHALL create Seeder for artikel with 5 sample articles
5. THE System SHALL create Seeder for halaman with 5 static pages
6. THE System SHALL create Seeder for pengaturan with default settings
7. THE System SHALL create Seeder for slot_iklan with 5 ad slots
8. THE System SHALL create admin user with email: admin@hitungin.my.id
9. THE System SHALL create admin user with password: password
10. THE System SHALL create category: Finansial with icon and description
11. THE System SHALL create category: Utilitas with icon and description
12. THE System SHALL create category: Islami with icon and description
13. THE System SHALL create calculator: Kalkulator KPR in Finansial category
14. THE System SHALL create calculator: Kalkulator BMI in Utilitas category
15. THE System SHALL create calculator: Kalkulator Zakat in Islami category
16. THE System SHALL create sample articles with realistic content
17. THE System SHALL create static pages: Tentang, Kontak, Kebijakan Privasi, Syarat & Ketentuan, Disclaimer
18. THE System SHALL create default settings for site name, description, and SEO
19. THE System SHALL create ad slots for all positions
20. THE System SHALL use factories for generating realistic data


### Requirement 34: Routing dan URL Structure

**User Story:** As a developer, I want clean and SEO-friendly URL structure, so that URLs are readable and optimized for search engines.

#### Acceptance Criteria

1. THE System SHALL use Route_Name for all routes
2. THE System SHALL use RESTful routing conventions
3. THE System SHALL use / for homepage
4. THE System SHALL use /kalkulator for calculator list
5. THE System SHALL use /kalkulator/{slug} for calculator detail
6. THE System SHALL use /kategori/{slug} for category page
7. THE System SHALL use /artikel for article list
8. THE System SHALL use /artikel/{slug} for article detail
9. THE System SHALL use /{slug} for static pages
10. THE System SHALL use /admin for admin dashboard
11. THE System SHALL use /admin/login for admin login
12. THE System SHALL use /admin/logout for admin logout
13. THE System SHALL use /admin/kategori for category management
14. THE System SHALL use /admin/kalkulator for calculator management
15. THE System SHALL use /admin/artikel for article management
16. THE System SHALL use /admin/halaman for page management
17. THE System SHALL use /admin/pengaturan for settings management
18. THE System SHALL use /admin/slot-iklan for ad slot management
19. THE System SHALL use /sitemap.xml for sitemap
20. THE System SHALL use /robots.txt for robots file
21. THE System SHALL use /kalkulator/{slug}/export/pdf for PDF export
22. THE System SHALL use /kalkulator/{slug}/export/xlsx for XLSX export
23. THE System SHALL use lowercase URLs
24. THE System SHALL use hyphens for word separation in URLs
25. THE System SHALL not use trailing slashes
26. THE System SHALL redirect www to non-www or vice versa
27. THE System SHALL use HTTPS in production
28. THE System SHALL use route model binding for slug parameters


### Requirement 35: Blade Components dan Reusability

**User Story:** As a developer, I want reusable Blade components, so that I can maintain consistent UI and reduce code duplication.

#### Acceptance Criteria

1. THE System SHALL create Blade_Component for meta tags
2. THE System SHALL create Blade_Component for structured data
3. THE System SHALL create Blade_Component for breadcrumb navigation
4. THE System SHALL create Blade_Component for ad slot rendering
5. THE System SHALL create Blade_Component for calculator input field
6. THE System SHALL create Blade_Component for calculator result display
7. THE System SHALL create Blade_Component for pagination
8. THE System SHALL create Blade_Component for alert messages
9. THE System SHALL create Blade_Component for card layout
10. THE System SHALL create Blade_Component for form input
11. THE System SHALL create Blade_Component for form select
12. THE System SHALL create Blade_Component for form textarea
13. THE System SHALL create Blade_Component for button
14. THE System SHALL create Blade_Component for loading indicator
15. THE System SHALL create Blade_Component for social share buttons
16. THE System SHALL use component attributes for customization
17. THE System SHALL use component slots for content injection
18. THE System SHALL document component usage
19. THE System SHALL use consistent naming convention for components
20. THE System SHALL organize components in logical directories


### Requirement 36: Bahasa Indonesia Naming Convention

**User Story:** As a developer, I want consistent Bahasa Indonesia naming for domain-specific code, so that the codebase is easier to understand for Indonesian developers.

#### Acceptance Criteria

1. THE System SHALL use Bahasa Indonesia for controller names where appropriate
2. THE System SHALL use KalkulatorController instead of CalculatorController
3. THE System SHALL use KategoriController instead of CategoryController
4. THE System SHALL use ArtikelController instead of ArticleController
5. THE System SHALL use HalamanController instead of PageController
6. THE System SHALL use PengaturanController instead of SettingController
7. THE System SHALL use Bahasa Indonesia for model names where appropriate
8. THE System SHALL use Bahasa Indonesia for service class names
9. THE System SHALL use Bahasa Indonesia for view file names
10. THE System SHALL use Bahasa Indonesia for route names where appropriate
11. THE System SHALL use Bahasa Indonesia for database table names
12. THE System SHALL use Bahasa Indonesia for database column names where appropriate
13. THE System SHALL use Bahasa Indonesia for variable names in business logic
14. THE System SHALL use Bahasa Indonesia for all code comments
15. THE System SHALL use English for Laravel framework conventions
16. THE System SHALL use English for vendor package naming
17. THE System SHALL use English for migration helper methods
18. THE System SHALL document naming conventions in README
19. THE System SHALL maintain consistency across the codebase
20. THE System SHALL avoid mixing languages unnecessarily


### Requirement 37: Search Functionality

**User Story:** As a visitor, I want to search for calculators, so that I can quickly find the calculator I need.

#### Acceptance Criteria

1. THE System SHALL display search bar on homepage
2. THE System SHALL display search bar in navigation header
3. WHEN Visitor enters search query, THE System SHALL search calculator names
4. WHEN Visitor enters search query, THE System SHALL search calculator descriptions
5. WHEN Visitor enters search query, THE System SHALL search category names
6. THE System SHALL display search results page at /cari route
7. THE System SHALL display matching calculators in search results
8. THE System SHALL display matching categories in search results
9. THE System SHALL highlight search terms in results
10. THE System SHALL use pagination for search results
11. THE System SHALL display "No results found" message when no matches
12. THE System SHALL suggest popular calculators when no matches
13. THE System SHALL use case-insensitive search
14. THE System SHALL trim whitespace from search query
15. THE System SHALL validate search query minimum length of 2 characters
16. THE System SHALL use LIKE query for search matching
17. THE System SHALL use Turbo_Navigation for search form submission
18. THE System SHALL preserve search query in search input after submission
19. THE System SHALL display search result count
20. THE System SHALL sort results by relevance


### Requirement 38: Internal Linking System

**User Story:** As a website owner, I want automatic internal linking between related content, so that I can improve SEO and user navigation.

#### Acceptance Criteria

1. THE System SHALL display related calculators on calculator detail page
2. THE System SHALL display related articles on article detail page
3. THE System SHALL display related categories on category page
4. THE System SHALL determine related calculators by same category
5. THE System SHALL determine related articles by keyword matching
6. THE System SHALL limit related items to 4 items
7. THE System SHALL exclude current item from related items
8. THE System SHALL display calculator links in article content
9. THE System SHALL display category links in calculator description
10. THE System SHALL use absolute URLs for internal links
11. THE System SHALL use descriptive anchor text for links
12. THE System SHALL use Turbo_Navigation for internal links
13. THE System SHALL display breadcrumb navigation on all pages
14. THE System SHALL include homepage in breadcrumb
15. THE System SHALL include category in calculator breadcrumb
16. THE System SHALL include current page as last breadcrumb item
17. THE System SHALL not link last breadcrumb item
18. THE System SHALL use semantic HTML for breadcrumb
19. THE System SHALL use schema.org BreadcrumbList for breadcrumb
20. THE System SHALL optimize internal link structure for SEO


### Requirement 39: Analytics Integration

**User Story:** As a website owner, I want Google Analytics integration, so that I can track visitor behavior and website performance.

#### Acceptance Criteria

1. THE System SHALL include Google Analytics script on all public pages
2. THE System SHALL use Google Analytics 4 (GA4)
3. THE System SHALL load analytics script from settings
4. THE System SHALL use google_analytics_id from pengaturan table
5. THE System SHALL track page views automatically
6. THE System SHALL track calculator usage events
7. THE System SHALL track export button clicks
8. THE System SHALL track search queries
9. THE System SHALL track outbound link clicks
10. THE System SHALL track form submissions
11. THE System SHALL not load analytics on admin pages
12. THE System SHALL not load analytics when google_analytics_id is empty
13. THE System SHALL use async loading for analytics script
14. THE System SHALL comply with privacy regulations
15. THE System SHALL provide option to disable analytics per user
16. THE System SHALL track custom events for calculator interactions
17. THE System SHALL track custom dimensions for calculator types
18. THE System SHALL use data layer for event tracking
19. THE System SHALL document tracked events
20. THE System SHALL test analytics implementation in development


### Requirement 40: Additional Calculator Services

**User Story:** As a visitor, I want access to various calculator types, so that I can perform different calculations for my needs.

#### Acceptance Criteria

1. THE System SHALL create CicilanMobilService for car loan calculation
2. THE CicilanMobilService SHALL accept input: harga_mobil, uang_muka, suku_bunga, jangka_waktu
3. THE CicilanMobilService SHALL calculate monthly installment using annuity formula
4. THE CicilanMobilService SHALL generate amortization table
5. THE System SHALL create PinjamanService for general loan calculation
6. THE PinjamanService SHALL accept input: jumlah_pinjaman, suku_bunga, jangka_waktu
7. THE PinjamanService SHALL calculate monthly installment
8. THE PinjamanService SHALL calculate total interest
9. THE System SHALL create BungaService for interest calculation
10. THE BungaService SHALL accept input: modal_awal, suku_bunga, periode, jenis_bunga
11. THE BungaService SHALL calculate simple interest when jenis_bunga is "sederhana"
12. THE BungaService SHALL calculate compound interest when jenis_bunga is "majemuk"
13. THE System SHALL create DiskonService for discount calculation
14. THE DiskonService SHALL accept input: harga_awal, persentase_diskon
15. THE DiskonService SHALL calculate discount amount
16. THE DiskonService SHALL calculate final price after discount
17. THE System SHALL create PersentaseService for percentage calculation
18. THE PersentaseService SHALL accept input: nilai, total
19. THE PersentaseService SHALL calculate percentage value
20. THE System SHALL create UmurService for age calculation
21. THE UmurService SHALL accept input: tanggal_lahir
22. THE UmurService SHALL calculate age in years, months, and days
23. THE UmurService SHALL calculate days until next birthday
24. THE System SHALL create TanggalService for date calculation
25. THE TanggalService SHALL accept input: tanggal_awal, tanggal_akhir
26. THE TanggalService SHALL calculate difference in days, weeks, months, and years
27. THE TanggalService SHALL calculate business days between dates
28. THE TanggalService SHALL exclude weekends from business days calculation

