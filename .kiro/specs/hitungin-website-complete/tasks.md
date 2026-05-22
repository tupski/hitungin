# Implementation Plan: Hitungin Website Complete

## Overview

This implementation plan converts the design for Hitungin.my.id into actionable coding tasks. The system is a Laravel 12-based online calculator platform with custom admin panel, SEO optimization, export functionality, and ad monetization. Each task builds incrementally toward a complete, production-ready application.

## Tasks

- [x] 1. Install dependencies and configure Laravel project
  - Install Laravel 12 with PHP 8.2+ and MySQL 8.0+
  - Configure Vite for frontend asset building
  - Install TailwindCSS, Alpine.js, and Hotwire Turbo
  - Install Tabler Admin Template assets
  - Install ApexCharts for dashboard visualizations
  - Install Laravel DOMPDF for PDF export
  - Install Laravel Excel (Maatwebsite) for XLSX export
  - Install Laravel Debugbar for development
  - Configure .env file for database, session, cache, and queue drivers
  - Set application locale to Indonesian (id)
  - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 1.7, 1.8, 1.9, 1.10, 1.11, 1.12, 1.13, 1.14, 1.15, 1.16, 1.17, 1.18_

- [x] 2. Create database migrations and schema
  - [x] 2.1 Create migration for kategori_kalkulator table
    - Create table with columns: id, nama, slug, deskripsi, icon, urutan, aktif, timestamps
    - Add unique index on slug
    - Add indexes on aktif and urutan
    - Set default values: aktif=false, urutan=0
    - _Requirements: 2.1, 2.8, 2.17, 2.18_
  
  - [x] 2.2 Create migration for kalkulator table
    - Create table with columns: id, kategori_id, nama, slug, deskripsi_singkat, deskripsi, schema_input, meta_title, meta_description, unggulan, aktif, urutan, timestamps
    - Add foreign key constraint to kategori_kalkulator.id
    - Add unique index on slug
    - Add indexes on kategori_id, aktif, unggulan, urutan
    - Use JSON type for schema_input column
    - Set default values: aktif=false, unggulan=false, urutan=0
    - _Requirements: 2.2, 2.7, 2.9, 2.13, 2.14, 2.17, 2.18, 2.20_
  
  - [x] 2.3 Create migration for artikel table
    - Create table with columns: id, judul, slug, excerpt, konten, gambar, meta_title, meta_description, status, published_at, timestamps
    - Add unique index on slug
    - Add indexes on status and published_at
    - Use TEXT type for konten column
    - _Requirements: 2.3, 2.10, 2.15, 2.16, 2.19_
  
  - [x] 2.4 Create migration for halaman table
    - Create table with columns: id, judul, slug, konten, meta_title, meta_description, aktif, timestamps
    - Add unique index on slug
    - Use TEXT type for konten column
    - Set default value: aktif=false
    - _Requirements: 2.4, 2.11, 2.17, 2.19_
  
  - [x] 2.5 Create migration for pengaturan table
    - Create table with columns: id, key, value, grup, timestamps
    - Add unique index on key
    - Use TEXT type for value column
    - _Requirements: 2.5, 2.12_
  
  - [x] 2.6 Create migration for slot_iklan table
    - Create table with columns: id, nama, posisi, kode, aktif, timestamps
    - Use TEXT type for kode column
    - Set default value: aktif=false
    - _Requirements: 2.6, 2.17_

- [x] 3. Create Eloquent models with relationships and scopes
  - [x] 3.1 Create KategoriKalkulator model
    - Define fillable attributes: nama, slug, deskripsi, icon, urutan, aktif
    - Define hasMany relationship to Kalkulator
    - Cast aktif to boolean
    - Create scopeAktif and scopeOrdered scopes
    - _Requirements: 3.1, 3.7, 3.16, 3.20_
  
  - [x] 3.2 Create Kalkulator model
    - Define fillable attributes: kategori_id, nama, slug, deskripsi_singkat, deskripsi, schema_input, meta_title, meta_description, unggulan, aktif, urutan
    - Define belongsTo relationship to KategoriKalkulator
    - Cast schema_input to array, aktif and unggulan to boolean
    - Create scopeAktif, scopeUnggulan, and scopeByKategori scopes
    - Add getServiceClassAttribute accessor to determine service class from slug
    - _Requirements: 3.2, 3.8, 3.9, 3.10, 3.11, 3.17, 3.18_
  
  - [x] 3.3 Create Artikel model
    - Define fillable attributes: judul, slug, excerpt, konten, gambar, meta_title, meta_description, status, published_at
    - Cast published_at to datetime and status to string
    - Create scopePublished and scopeRecent scopes
    - _Requirements: 3.3, 3.12, 3.13, 3.19_
  
  - [x] 3.4 Create Halaman model
    - Define fillable attributes: judul, slug, konten, meta_title, meta_description, aktif
    - Cast aktif to boolean
    - Create scopeAktif scope
    - _Requirements: 3.4, 3.14_
  
  - [x] 3.5 Create Pengaturan model
    - Define fillable attributes: key, value, grup
    - Create scopeByGrup scope
    - Add static methods: get($key, $default) and set($key, $value, $grup)
    - _Requirements: 3.5_
  
  - [x] 3.6 Create SlotIklan model
    - Define fillable attributes: nama, posisi, kode, aktif
    - Cast aktif to boolean
    - Create scopeAktif and scopeByPosisi scopes
    - _Requirements: 3.6, 3.15_

- [x] 4. Implement authentication system and admin middleware
  - [x] 4.1 Create admin authentication routes and login page
    - Define routes: /admin/login (GET, POST) and /admin/logout (POST)
    - Create LoginController with showLoginForm and login methods
    - Create Blade template for login page with email, password, and remember me checkbox
    - Use Laravel's built-in authentication with bcrypt (12 rounds)
    - Implement CSRF protection and form validation
    - Add throttling: 5 attempts per minute
    - _Requirements: 4.1, 4.2, 4.3, 4.6, 4.7, 4.13, 4.14, 4.15, 4.16, 4.17, 4.18, 4.19, 4.20_
  
  - [x] 4.2 Create AdminMiddleware for route protection
    - Create middleware to check if user is authenticated
    - Redirect unauthenticated users to /admin/login
    - Apply middleware to all /admin routes except login
    - Configure session lifetime to 120 minutes
    - Store sessions in database
    - _Requirements: 4.5, 4.8, 4.9, 4.10_
  
  - [x] 4.3 Implement logout functionality
    - Create logout method in LoginController
    - Invalidate session and regenerate token
    - Redirect to /admin/login after logout
    - _Requirements: 4.11, 4.12_

- [ ] 5. Create database seeders for initial data
  - [x] 5.1 Create UserSeeder for default admin user
    - Create admin user with email: admin@hitungin.my.id
    - Set password: password (bcrypt hashed)
    - _Requirements: 1.1_
  
  - [x] 5.2 Create KategoriKalkulatorSeeder
    - Create categories: Kalkulator Finansial, Kalkulator Kesehatan, Kalkulator Islami, Kalkulator Utilitas
    - Set appropriate slugs, icons, and urutan values
    - Set all categories as aktif
    - _Requirements: 1.1_
  
  - [x] 5.3 Create PengaturanSeeder for default settings
    - Create settings: site_name, site_description, default_meta_title, default_meta_description
    - Create settings for Google Analytics and AdSense IDs
    - Create settings for social media URLs
    - Group settings appropriately: umum, seo, iklan, sosial_media
    - _Requirements: 10.6, 10.7, 10.8, 10.9, 10.10, 10.11, 10.12, 10.13, 10.14, 10.15, 10.16_
  
  - [x] 5.4 Create HalamanSeeder for static pages
    - Create pages: About Us, Contact, Privacy Policy, Terms of Service, Disclaimer
    - Set appropriate slugs and placeholder content
    - Set all pages as aktif
    - _Requirements: 9.1_
  
  - [ ] 5.5 Create KalkulatorSeeder for sample calculators
    - Create sample calculators: KPR Calculator, BMI Calculator, Zakat Calculator, Discount Calculator
    - Define schema_input JSON for each calculator with appropriate fields
    - Link calculators to appropriate categories
    - Set some calculators as unggulan
    - _Requirements: 7.1_

- [ ] 6. Checkpoint - Verify database setup
  - Run migrations and seeders
  - Verify all tables created with correct structure
  - Verify admin user can be created
  - Verify relationships work correctly
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 7. Create Form Request classes for validation
  - [ ] 7.1 Create StoreKategoriRequest and UpdateKategoriRequest
    - Validate nama: required, max:100
    - Validate slug: required, unique, max:100, regex:/^[a-z0-9-]+$/
    - Validate deskripsi: nullable, max:500
    - Validate icon: nullable, max:50
    - Validate urutan: required, integer, min:0
    - Validate aktif: required, boolean
    - _Requirements: 6.7, 6.8, 6.9, 6.10, 6.11, 6.12, 6.15_
  
  - [ ] 7.2 Create StoreKalkulatorRequest and UpdateKalkulatorRequest
    - Validate kategori_id: required, exists:kategori_kalkulator,id
    - Validate nama: required, max:150
    - Validate slug: required, unique, max:150, regex:/^[a-z0-9-]+$/
    - Validate deskripsi_singkat: required, max:300
    - Validate deskripsi: required
    - Validate schema_input: required, json
    - Validate meta_title: nullable, max:60
    - Validate meta_description: nullable, max:160
    - Validate unggulan: required, boolean
    - Validate aktif: required, boolean
    - Validate urutan: required, integer
    - _Requirements: 7.7, 7.8, 7.9, 7.10, 7.11, 7.12, 7.13, 7.14, 7.15, 7.16, 7.17, 7.22_
  
  - [ ] 7.3 Create StoreArtikelRequest and UpdateArtikelRequest
    - Validate judul: required, max:200
    - Validate slug: required, unique, max:200, regex:/^[a-z0-9-]+$/
    - Validate excerpt: required, max:300
    - Validate konten: required
    - Validate gambar: nullable, image, max:2048
    - Validate meta_title: nullable, max:60
    - Validate meta_description: nullable, max:160
    - Validate status: required, in:draft,published
    - Validate published_at: nullable, date
    - _Requirements: 8.7, 8.8, 8.9, 8.10, 8.11, 8.12, 8.13, 8.14, 8.15, 8.23_
  
  - [ ] 7.4 Create StoreHalamanRequest and UpdateHalamanRequest
    - Validate judul: required, max:150
    - Validate slug: required, unique, max:150, regex:/^[a-z0-9-]+$/
    - Validate konten: required
    - Validate meta_title: nullable, max:60
    - Validate meta_description: nullable, max:160
    - Validate aktif: required, boolean
    - _Requirements: 9.7, 9.8, 9.9, 9.10, 9.11, 9.12, 9.16_
  
  - [ ] 7.5 Create StorePengaturanRequest
    - Validate each setting value based on its type
    - Group validation rules by setting group
    - _Requirements: 10.5, 10.20_
  
  - [ ] 7.6 Create StoreSlotIklanRequest and UpdateSlotIklanRequest
    - Validate nama: required, max:100
    - Validate posisi: required, in:header,sidebar,dalam_artikel,bawah_hasil,footer
    - Validate kode: required
    - Validate aktif: required, boolean
    - _Requirements: 11.7, 11.8, 11.9, 11.10, 11.12_

- [ ] 8. Create admin panel layout and base components
  - [ ] 8.1 Create admin layout Blade component with Tabler template
    - Create resources/views/components/admin-layout.blade.php
    - Include Tabler CSS and JavaScript assets
    - Add navigation sidebar with menu items
    - Add header with user info and logout button
    - Add main content area with breadcrumbs
    - Include Alpine.js and Hotwire Turbo
    - _Requirements: 5.11_
  
  - [ ] 8.2 Create reusable admin Blade components
    - Create x-admin-card component for card layout
    - Create x-admin-table component for data tables with pagination
    - Create x-admin-form components (input, select, textarea, checkbox)
    - Create x-admin-widget component for dashboard widgets
    - Create x-admin-chart component for ApexCharts wrapper
    - Create x-admin-alert component for notifications
    - _Requirements: 5.13_

- [ ] 9. Implement admin dashboard with widgets and charts
  - [ ] 9.1 Create DashboardController and dashboard view
    - Create route: /admin (GET)
    - Create DashboardController@index method
    - Create dashboard view with Tabler layout
    - Display widgets in responsive grid layout
    - _Requirements: 5.1, 5.11, 5.12_
  
  - [ ] 9.2 Implement dashboard widgets
    - Create TotalVisitorWidget (placeholder data for now)
    - Create TotalCalculatorWidget with count from database
    - Create TotalArticleWidget with count from database
    - Create TotalCategoryWidget with count from database
    - Create PopularCalculatorWidget (top 5, placeholder for now)
    - Create RecentArticleWidget (last 5 published articles)
    - Format numbers with thousand separators
    - Add percentage change indicators (placeholder for now)
    - _Requirements: 5.2, 5.3, 5.4, 5.5, 5.6, 5.7, 5.15, 5.16, 5.19, 5.20_
  
  - [ ] 9.3 Implement dashboard charts with ApexCharts
    - Create DailyVisitorChart (line chart, placeholder data for last 7 days)
    - Create CalculatorUsageChart (bar chart by category)
    - Create PopularArticleChart (horizontal bar chart, placeholder data)
    - Add loading state while fetching chart data
    - _Requirements: 5.8, 5.9, 5.10, 5.14, 5.18_

- [ ] 10. Implement CRUD for Kategori Kalkulator
  - [ ] 10.1 Create KategoriController with index, create, store, edit, update, destroy methods
    - Create routes: /admin/kategori (GET, POST), /admin/kategori/create (GET), /admin/kategori/{id}/edit (GET), /admin/kategori/{id} (PUT, DELETE)
    - Implement index with pagination (20 items per page)
    - Implement search and sort filters
    - Display calculator count for each category
    - Use eager loading to prevent N+1 queries
    - _Requirements: 6.1, 6.2, 6.3, 6.19, 6.20, 6.22, 6.23_
  
  - [ ] 10.2 Create Blade views for kategori CRUD
    - Create index view with table listing categories
    - Create create/edit form views with all fields
    - Auto-generate slug from nama if empty
    - Display validation errors inline
    - Use Turbo navigation for form submission
    - _Requirements: 6.13, 6.14, 6.24_
  
  - [ ] 10.3 Implement store, update, and destroy logic
    - Use StoreKategoriRequest and UpdateKategoriRequest for validation
    - Prevent deletion if category has associated calculators
    - Display success messages after operations
    - Redirect to index after successful operation
    - _Requirements: 6.4, 6.5, 6.6, 6.16, 6.17, 6.18, 6.21_

- [ ] 11. Implement CRUD for Kalkulator
  - [ ] 11.1 Create KalkulatorController with index, create, store, edit, update, destroy methods
    - Create routes: /admin/kalkulator (GET, POST), /admin/kalkulator/create (GET), /admin/kalkulator/{id}/edit (GET), /admin/kalkulator/{id} (PUT, DELETE)
    - Implement index with pagination (20 items per page)
    - Implement category, status, and search filters
    - Use eager loading for category relationship
    - _Requirements: 7.1, 7.2, 7.3, 7.26, 7.27, 7.28, 7.29_
  
  - [ ] 11.2 Create Blade views for kalkulator CRUD
    - Create index view with table listing calculators
    - Create create/edit form views with all fields
    - Add JSON schema editor for schema_input field
    - Display calculator configuration preview
    - Auto-generate slug, meta_title, and meta_description if empty
    - Display validation errors inline
    - Use Turbo navigation for form submission
    - _Requirements: 7.18, 7.19, 7.20, 7.21, 7.30, 7.31, 7.32_
  
  - [ ] 11.3 Implement store, update, and destroy logic
    - Use StoreKalkulatorRequest and UpdateKalkulatorRequest for validation
    - Display success messages after operations
    - Redirect to index after successful operation
    - _Requirements: 7.4, 7.5, 7.6, 7.23, 7.24, 7.25_

- [ ] 12. Implement CRUD for Artikel
  - [ ] 12.1 Create ArtikelController with index, create, store, edit, update, destroy methods
    - Create routes: /admin/artikel (GET, POST), /admin/artikel/create (GET), /admin/artikel/{id}/edit (GET), /admin/artikel/{id} (PUT, DELETE)
    - Implement index with pagination (20 items per page)
    - Implement status filter and search
    - Add sort by published_at option
    - _Requirements: 8.1, 8.2, 8.3, 8.27, 8.28, 8.29, 8.30_
  
  - [ ] 12.2 Create Blade views for artikel CRUD
    - Create index view with table listing articles
    - Create create/edit form views with all fields
    - Add rich text editor for konten field
    - Add image upload field for gambar
    - Auto-generate slug, meta_title, and meta_description if empty
    - Set published_at to current datetime when status changes to published
    - Display validation errors inline
    - Use Turbo navigation for form submission
    - _Requirements: 8.16, 8.17, 8.18, 8.19, 8.22, 8.31, 8.32_
  
  - [ ] 12.3 Implement store, update, and destroy logic with image handling
    - Use StoreArtikelRequest and UpdateArtikelRequest for validation
    - Upload gambar to storage/app/public/artikel directory
    - Resize uploaded gambar to max 1200px width
    - Display success messages after operations
    - Redirect to index after successful operation
    - _Requirements: 8.4, 8.5, 8.6, 8.20, 8.21, 8.24, 8.25, 8.26_

- [ ] 13. Implement CRUD for Halaman Statis
  - [ ] 13.1 Create HalamanController with index, create, store, edit, update, destroy methods
    - Create routes: /admin/halaman (GET, POST), /admin/halaman/create (GET), /admin/halaman/{id}/edit (GET), /admin/halaman/{id} (PUT, DELETE)
    - Implement index with pagination (20 items per page)
    - Implement status filter and search
    - _Requirements: 9.1, 9.2, 9.3, 9.20, 9.21, 9.22_
  
  - [ ] 13.2 Create Blade views for halaman CRUD
    - Create index view with table listing pages
    - Create create/edit form views with all fields
    - Add rich text editor for konten field
    - Auto-generate slug and meta_title if empty
    - Display validation errors inline
    - Use Turbo navigation for form submission
    - _Requirements: 9.13, 9.14, 9.15, 9.23, 9.24_
  
  - [ ] 13.3 Implement store, update, and destroy logic
    - Use StoreHalamanRequest and UpdateHalamanRequest for validation
    - Display success messages after operations
    - Redirect to index after successful operation
    - _Requirements: 9.4, 9.5, 9.6, 9.17, 9.18, 9.19_

- [ ] 14. Implement Pengaturan (Settings) management
  - [ ] 14.1 Create PengaturanController with index and update methods
    - Create routes: /admin/pengaturan (GET, POST)
    - Group settings by grup field
    - Display settings in tabbed interface by group
    - _Requirements: 10.1, 10.2, 10.3_
  
  - [ ] 14.2 Create Blade view for pengaturan
    - Create tabbed interface with groups: umum, seo, iklan, sosial_media
    - Display form fields for each setting
    - Use appropriate input types for each setting
    - _Requirements: 10.6, 10.7, 10.8, 10.9, 10.10, 10.11, 10.12, 10.13, 10.14, 10.15, 10.16_
  
  - [ ] 14.3 Implement update logic with caching
    - Use StorePengaturanRequest for validation
    - Save changes to database
    - Cache settings after update
    - Create helper function setting($key, $default) to retrieve values
    - Display success message after update
    - _Requirements: 10.4, 10.5, 10.17, 10.18, 10.19, 10.20_

- [ ] 15. Implement CRUD for Slot Iklan
  - [ ] 15.1 Create SlotIklanController with index, create, store, edit, update, destroy methods
    - Create routes: /admin/slot-iklan (GET, POST), /admin/slot-iklan/create (GET), /admin/slot-iklan/{id}/edit (GET), /admin/slot-iklan/{id} (PUT, DELETE)
    - Implement index with pagination (20 items per page)
    - Implement position and status filters
    - _Requirements: 11.1, 11.2, 11.3, 11.16, 11.17, 11.18_
  
  - [ ] 15.2 Create Blade views for slot iklan CRUD
    - Create index view with table listing ad slots
    - Create create/edit form views with all fields
    - Add code editor with syntax highlighting for kode field
    - Display validation errors inline
    - Use Turbo navigation for form submission
    - _Requirements: 11.11, 11.19, 11.20_
  
  - [ ] 15.3 Implement store, update, and destroy logic
    - Use StoreSlotIklanRequest and UpdateSlotIklanRequest for validation
    - Display success messages after operations
    - Redirect to index after successful operation
    - _Requirements: 11.4, 11.5, 11.6, 11.13, 11.14, 11.15_

- [ ] 16. Checkpoint - Verify admin panel functionality
  - Test login and logout
  - Test all CRUD operations for each module
  - Verify validation works correctly
  - Verify Turbo navigation works smoothly
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 17. Create public website layout and base components
  - [ ] 17.1 Create public layout Blade component
    - Create resources/views/components/layout.blade.php
    - Include TailwindCSS, Alpine.js, and Hotwire Turbo
    - Add header with site name, navigation, and search bar
    - Add footer with links and social media
    - Add main content area with breadcrumbs
    - Use semantic HTML5 elements
    - Implement responsive mobile-first design
    - _Requirements: 12.2, 12.7, 12.15, 12.19, 12.20_
  
  - [ ] 17.2 Create reusable public Blade components
    - Create x-calculator-card component for calculator display
    - Create x-category-card component for category display
    - Create x-article-card component for article preview
    - Create x-breadcrumb component for breadcrumb navigation
    - Create x-ad-slot component for ad display
    - Create x-share-buttons component for social media sharing
    - Create x-seo-meta component for SEO meta tags
    - _Requirements: 12.9, 12.10, 12.19_

- [ ] 18. Implement public homepage
  - [ ] 18.1 Create HomeController and homepage view
    - Create route: / (GET)
    - Create HomeController@index method
    - Load featured calculators (limit 6, unggulan=true, aktif=true)
    - Load active categories with calculator count
    - Load recent published articles (limit 3)
    - Use eager loading to prevent N+1 queries
    - _Requirements: 12.1, 12.3, 12.4, 12.5, 12.11, 12.12, 12.13_
  
  - [ ] 18.2 Create homepage Blade view
    - Display site name and tagline in header
    - Display featured calculators section with cards
    - Display categories section with icons and calculator counts
    - Display recent articles section with cards
    - Display search bar for calculators
    - Display ad slots at header and footer positions if active
    - Use lazy loading for images
    - Use Turbo navigation for all internal links
    - Display loading indicator during navigation
    - _Requirements: 12.6, 12.8, 12.14, 12.16, 12.17, 12.18_

- [ ] 19. Implement category page
  - [ ] 19.1 Create KategoriController and category view
    - Create route: /kategori/{slug} (GET)
    - Create KategoriController@show method
    - Load category by slug with active calculators
    - Use pagination (12 calculators per page)
    - Sort calculators by urutan ascending
    - Use eager loading
    - Return 404 if category not found or inactive
    - _Requirements: 13.1, 13.4, 13.6, 13.9, 13.13, 13.14, 13.15_
  
  - [ ] 19.2 Create category Blade view
    - Display category name as heading
    - Display category description
    - Display calculators in responsive grid layout with cards
    - Display calculator name, short description, and icon
    - Display calculator count
    - Display related categories section
    - Display breadcrumb navigation
    - Display ad slot at sidebar position if active
    - Use Turbo navigation for pagination
    - Use lazy loading for calculator icons
    - Display hover effect on calculator cards
    - _Requirements: 13.2, 13.3, 13.5, 13.7, 13.8, 13.10, 13.11, 13.12, 13.16, 13.17, 13.18, 13.19, 13.20_

- [ ] 20. Implement calculator detail page with dynamic form
  - [ ] 20.1 Create KalkulatorController for public calculator pages
    - Create route: /kalkulator/{slug} (GET)
    - Create KalkulatorController@show method
    - Load calculator by slug with category (eager loading)
    - Load related calculators from same category
    - Return 404 if calculator not found or inactive
    - _Requirements: 14.1, 14.14, 14.15, 14.16, 14.9_
  
  - [ ] 20.2 Create calculator detail Blade view
    - Display calculator name as heading
    - Display calculator description
    - Display FAQ section (placeholder for now)
    - Display related calculators section
    - Display breadcrumb navigation
    - Display ad slots at sidebar and bawah_hasil positions if active
    - Display share buttons for social media
    - Use responsive layout
    - _Requirements: 14.2, 14.3, 14.8, 14.9, 14.10, 14.17, 14.18, 14.19, 14.20, 14.24_
  
  - [ ] 20.3 Create dynamic calculator form component
    - Create x-calculator-form component that reads schema_input JSON
    - Generate form fields dynamically based on schema
    - Support field types: number, text, select, date
    - Apply validation rules from schema
    - Display field labels and placeholders from schema
    - Apply input constraints (min, max, step) from schema
    - _Requirements: 14.4, 14.5, 14.12_

- [ ] 21. Implement calculator service classes
  - [ ] 21.1 Create CalculatorServiceInterface
    - Define interface with methods: calculate, validate, formatResult, getExplanation
    - _Requirements: 15.1, 15.12, 15.13, 15.14, 15.15, 15.16, 15.17, 15.18_
  
  - [ ] 21.2 Create KprService for home loan calculations
    - Implement calculate method with amortization schedule
    - Calculate monthly payment, total interest, and payment schedule
    - Use precise decimal calculation for financial accuracy
    - Format currency values with Indonesian Rupiah format
    - Return explanation text with calculation details
    - Validate input ranges and constraints
    - Throw InvalidCalculatorInputException for invalid input
    - _Requirements: 15.2, 15.19, 15.20, 15.23, 15.24_
  
  - [ ] 21.3 Create BmiService for BMI calculations
    - Implement calculate method with health category determination
    - Calculate BMI from weight and height
    - Determine health category (underweight, normal, overweight, obese)
    - Format result with 2 decimal places
    - Return explanation text with health recommendations
    - _Requirements: 15.6_
  
  - [ ] 21.4 Create ZakatService for Islamic zakat calculations
    - Implement calculate method for zakat mal, fitrah, and penghasilan
    - Calculate zakat amounts based on Islamic rules
    - Format currency values with Indonesian Rupiah format
    - Return explanation text with calculation details
    - _Requirements: 15.11_
  
  - [ ] 21.5 Create additional calculator services
    - Create CicilanMobilService for car loan calculations
    - Create PinjamanService for general loan calculations
    - Create BungaService for interest calculations (simple, compound)
    - Create DiskonService for discount and price calculations
    - Create PersentaseService for percentage calculations
    - Create UmurService for age calculations
    - Create TanggalService for date difference calculations
    - All services implement CalculatorServiceInterface
    - _Requirements: 15.3, 15.4, 15.5, 15.7, 15.8, 15.9, 15.10_

- [ ] 22. Implement calculator calculation endpoint
  - [ ] 22.1 Create calculate route and controller method
    - Create route: /kalkulator/{slug}/calculate (POST)
    - Create KalkulatorController@calculate method
    - Validate input using dynamic validation based on schema_input
    - Determine service class from calculator slug
    - Call appropriate service calculate method
    - Handle calculation errors gracefully
    - _Requirements: 14.6, 14.7, 14.12, 14.13, 15.14, 15.18_
  
  - [ ] 22.2 Create result display component
    - Create x-result-table component for displaying calculation results
    - Display results in formatted tables
    - Display explanation section with calculation details
    - Preserve input values after calculation
    - Allow recalculation with different inputs
    - Display loading indicator during calculation
    - Use Turbo navigation for form submission
    - _Requirements: 14.6, 14.7, 14.11, 14.21, 14.22, 14.23_

- [ ] 23. Implement PDF export functionality
  - [ ] 23.1 Create PdfExportService
    - Implement exportPdf method using Laravel DOMPDF
    - Create PDF templates for each calculator type with table results
    - Include calculator name in PDF header
    - Include calculation date in PDF
    - Format tables and data appropriately
    - Store generated PDF temporarily
    - Return file path for download
    - _Requirements: 15.1, 15.2, 15.3, 15.4, 15.5_
  
  - [ ] 23.2 Create PDF export route and controller method
    - Create route: /kalkulator/{slug}/export/pdf (POST)
    - Create ExportController@exportPdf method
    - Validate that calculator result contains table data
    - Call PdfExportService with result data
    - Return download response with PDF file
    - Set appropriate headers for PDF download
    - _Requirements: 15.1, 15.2, 15.6_
  
  - [ ] 23.3 Add PDF export button to calculator result view
    - Display export PDF button when result contains table data
    - Use Turbo navigation for export request
    - Display loading indicator during export generation
    - _Requirements: 15.1_

- [ ] 24. Implement XLSX export functionality
  - [ ] 24.1 Create ExcelExportService
    - Implement exportExcel method using Laravel Excel
    - Create export classes for each calculator type with table results
    - Include calculator name as sheet name
    - Include calculation date in sheet
    - Format tables and data appropriately
    - Return file path for download
    - _Requirements: 15.1, 15.2, 15.3, 15.4_
  
  - [ ] 24.2 Create XLSX export route and controller method
    - Create route: /kalkulator/{slug}/export/xlsx (POST)
    - Create ExportController@exportExcel method
    - Validate that calculator result contains table data
    - Call ExcelExportService with result data
    - Return download response with XLSX file
    - Set appropriate headers for XLSX download
    - _Requirements: 15.1, 15.2, 15.6_
  
  - [ ] 24.3 Add XLSX export button to calculator result view
    - Display export XLSX button when result contains table data
    - Use Turbo navigation for export request
    - Display loading indicator during export generation
    - _Requirements: 15.1_

- [ ] 25. Implement SEO services and meta tags
  - [ ] 25.1 Create MetaTagService
    - Implement generate method for creating meta tags
    - Generate title, description, canonical URL
    - Generate Open Graph tags for social media
    - Generate Twitter Card tags
    - Use model's meta_title and meta_description if available
    - Fall back to auto-generated values if not set
    - Fall back to default site settings if needed
    - _Requirements: 10.10, 10.11_
  
  - [ ] 25.2 Create StructuredDataService
    - Implement generateBreadcrumb method for breadcrumb JSON-LD
    - Implement generateFAQ method for FAQ JSON-LD
    - Implement generateArticle method for Article JSON-LD
    - Return structured data as JSON-LD format
    - _Requirements: 12.19, 13.10, 14.17_
  
  - [ ] 25.3 Integrate SEO meta tags into all public pages
    - Add x-seo-meta component to layout
    - Pass appropriate model data to MetaTagService
    - Render meta tags in page head
    - Render structured data JSON-LD in page head
    - _Requirements: 12.19, 13.10, 14.17_

- [ ] 26. Implement article listing and detail pages
  - [ ] 26.1 Create ArtikelController for public article pages
    - Create route: /artikel (GET) for article listing
    - Create route: /artikel/{slug} (GET) for article detail
    - Implement index method with pagination (12 articles per page)
    - Implement show method to display single article
    - Filter only published articles
    - Sort by published_at descending
    - Return 404 if article not found or not published
    - _Requirements: 12.5_
  
  - [ ] 26.2 Create article listing Blade view
    - Display article cards in grid layout
    - Display article title, excerpt, image, and published date
    - Use pagination with Turbo navigation
    - Display breadcrumb navigation
    - Use responsive layout
    - _Requirements: 12.5_
  
  - [ ] 26.3 Create article detail Blade view
    - Display article title as heading
    - Display featured image
    - Display article content
    - Display published date and author
    - Display related articles section
    - Display breadcrumb navigation
    - Display ad slots if active
    - Display share buttons
    - Use responsive layout
    - _Requirements: 12.5_

- [ ] 27. Implement static pages
  - [ ] 27.1 Create HalamanController for public static pages
    - Create route: /{slug} (GET) for static pages
    - Implement show method to display single page
    - Load page by slug
    - Return 404 if page not found or inactive
    - _Requirements: 9.1_
  
  - [ ] 27.2 Create static page Blade view
    - Display page title as heading
    - Display page content
    - Display breadcrumb navigation
    - Use responsive layout
    - _Requirements: 9.1_

- [ ] 28. Implement sitemap and robots.txt
  - [ ] 28.1 Create SitemapService
    - Implement generateSitemap method
    - Include all active calculators
    - Include all active categories
    - Include all published articles
    - Include all active static pages
    - Generate XML sitemap format
    - Set appropriate priority and changefreq values
    - _Requirements: 12.1, 13.1, 14.1_
  
  - [ ] 28.2 Create sitemap route and controller
    - Create route: /sitemap.xml (GET)
    - Create SitemapController@index method
    - Call SitemapService to generate sitemap
    - Return XML response with appropriate headers
    - Cache sitemap for performance
    - _Requirements: 12.1_
  
  - [ ] 28.3 Create robots.txt
    - Create public/robots.txt file
    - Allow all user agents
    - Reference sitemap.xml location
    - Disallow admin routes
    - _Requirements: 12.1_

- [ ] 29. Implement helper functions
  - [ ] 29.1 Create helper functions file
    - Create app/Helpers/helpers.php
    - Implement setting($key, $default) function
    - Implement formatRupiah($amount) function
    - Implement formatPercentage($value) function
    - Implement generateSlug($text) function
    - Implement getAdSlot($position) function
    - Implement isCalculatorActive($slug) function
    - Load helpers file in composer.json autoload
    - _Requirements: 10.18_

- [ ] 30. Implement middleware for logging and checks
  - [ ] 30.1 Create TurboMiddleware
    - Handle Turbo-specific responses
    - Set appropriate headers for Turbo requests
    - _Requirements: 12.8, 12.14_
  
  - [ ] 30.2 Create LogVisitorMiddleware (placeholder)
    - Log visitor statistics for analytics (placeholder implementation)
    - Store visitor count for dashboard widgets
    - _Requirements: 5.2_
  
  - [ ] 30.3 Create CheckCalculatorActive middleware
    - Verify calculator is active before display
    - Return 404 if calculator is inactive
    - _Requirements: 14.15_
  
  - [ ] 30.4 Create CheckArticlePublished middleware
    - Verify article is published before display
    - Return 404 if article is not published
    - _Requirements: 8.1_

- [ ] 31. Checkpoint - Verify public website functionality
  - Test homepage displays correctly
  - Test category pages display calculators
  - Test calculator pages display forms
  - Test calculator calculations work correctly
  - Test export functionality (PDF and XLSX)
  - Test article listing and detail pages
  - Test static pages display correctly
  - Test SEO meta tags are present
  - Test sitemap.xml generates correctly
  - Ensure all tests pass, ask the user if questions arise.

- [ ] 32. Implement error handling and custom error pages
  - [ ] 32.1 Create custom exception classes
    - Create CalculatorNotFoundException
    - Create InvalidCalculatorInputException
    - Create CalculationFailedException
    - Create ExportGenerationException
    - Create ExportTemplateNotFoundException
    - Create InvalidMetaDataException
    - Create SitemapGenerationException
    - _Requirements: 15.18, 15.24_
  
  - [ ] 32.2 Configure error logging channels
    - Configure daily log channel for general errors
    - Configure calculator log channel for calculator errors
    - Configure export log channel for export errors
    - Configure seo log channel for SEO errors
    - Update logging configuration in config/logging.php
    - _Requirements: 15.18_
  
  - [ ] 32.3 Create custom error pages
    - Create 404 error page with search and popular calculators
    - Create 500 error page with apology and contact info
    - Create 403 error page for unauthorized access
    - Use consistent layout with main site
    - _Requirements: 14.14, 14.15_
  
  - [ ] 32.4 Implement error handling in controllers
    - Add try-catch blocks in calculator calculation methods
    - Add try-catch blocks in export methods
    - Log errors with appropriate context
    - Display user-friendly error messages in Indonesian
    - Implement graceful degradation for non-critical failures
    - _Requirements: 15.18_

- [ ] 33. Implement caching strategy
  - [ ] 33.1 Cache settings after update
    - Cache all settings by group
    - Invalidate cache when settings are updated
    - Use cache in setting() helper function
    - _Requirements: 10.17_
  
  - [ ] 33.2 Cache sitemap
    - Cache generated sitemap for 24 hours
    - Invalidate cache when content is updated
    - _Requirements: 28.2_
  
  - [ ] 33.3 Cache dashboard statistics (optional)
    - Cache visitor counts and statistics
    - Cache popular calculator data
    - Set appropriate cache expiration times
    - _Requirements: 5.2, 5.6_

- [ ] 34. Optimize database queries
  - [ ] 34.1 Add eager loading to prevent N+1 queries
    - Use eager loading in homepage for categories and calculators
    - Use eager loading in category page for calculators
    - Use eager loading in calculator page for category
    - Use eager loading in admin CRUD operations
    - _Requirements: 12.13, 13.9, 14.16_
  
  - [ ] 34.2 Verify database indexes are created
    - Verify all unique indexes exist
    - Verify all foreign key indexes exist
    - Verify all filter indexes exist (aktif, status, published_at)
    - _Requirements: 2.8, 2.9, 2.10, 2.11, 2.12, 2.13, 2.14, 2.15, 2.16_

- [ ] 35. Implement search functionality
  - [ ] 35.1 Create search route and controller
    - Create route: /cari (GET) for search results
    - Create SearchController@index method
    - Search calculators by name and description
    - Display search results with pagination
    - Use Turbo navigation
    - _Requirements: 12.6_
  
  - [ ] 35.2 Create search results Blade view
    - Display search query and result count
    - Display calculator cards in grid layout
    - Display "no results" message if empty
    - Display breadcrumb navigation
    - Use responsive layout
    - _Requirements: 12.6_

- [ ] 36. Configure Vite and compile frontend assets
  - [ ] 36.1 Configure Vite for TailwindCSS
    - Configure vite.config.js for Laravel
    - Configure TailwindCSS with custom theme
    - Configure PostCSS for TailwindCSS
    - _Requirements: 1.3, 1.4_
  
  - [ ] 36.2 Configure Alpine.js and Hotwire Turbo
    - Import Alpine.js in resources/js/app.js
    - Import Hotwire Turbo in resources/js/app.js
    - Configure Turbo for Laravel CSRF tokens
    - Add Turbo progress bar styling
    - _Requirements: 1.5, 1.6_
  
  - [ ] 36.3 Configure Tabler template assets for admin
    - Import Tabler CSS in admin layout
    - Import Tabler JavaScript in admin layout
    - Configure Tabler theme colors
    - _Requirements: 1.7_
  
  - [ ] 36.4 Configure ApexCharts for dashboard
    - Import ApexCharts library
    - Create chart initialization scripts
    - Configure chart themes and colors
    - _Requirements: 1.8_
  
  - [ ] 36.5 Compile and optimize assets
    - Run npm install to install dependencies
    - Run npm run build for production assets
    - Verify all assets are compiled correctly
    - Test asset loading in browser
    - _Requirements: 1.3_

- [ ] 37. Implement Indonesian localization
  - [ ] 37.1 Configure application locale
    - Set locale to 'id' in config/app.php
    - Configure timezone to Asia/Jakarta
    - _Requirements: 1.16_
  
  - [ ] 37.2 Create Indonesian language files
    - Create lang/id/validation.php for validation messages
    - Create lang/id/auth.php for authentication messages
    - Create lang/id/pagination.php for pagination messages
    - Translate all validation messages to Indonesian
    - _Requirements: 4.19, 6.14, 7.21, 8.22, 9.15_
  
  - [ ] 37.3 Format dates and numbers for Indonesian locale
    - Use Indonesian date format in views
    - Use Indonesian number format with thousand separators
    - Use Indonesian currency format (Rp)
    - _Requirements: 5.15, 15.20, 15.22_

- [ ] 38. Implement security measures
  - [ ] 38.1 Configure CSRF protection
    - Verify CSRF tokens in all forms
    - Configure CSRF token refresh for Turbo
    - Add CSRF token to AJAX requests
    - _Requirements: 4.13_
  
  - [ ] 38.2 Configure password hashing
    - Verify bcrypt with 12 rounds is used
    - Test password hashing and verification
    - _Requirements: 4.7_
  
  - [ ] 38.3 Configure session security
    - Set secure session configuration
    - Configure session lifetime to 120 minutes
    - Use database driver for session storage
    - Configure session encryption
    - _Requirements: 4.9, 4.10_
  
  - [ ] 38.4 Implement input validation and sanitization
    - Verify all Form Requests validate input
    - Sanitize user input before display
    - Prevent XSS attacks with proper escaping
    - Prevent SQL injection with Eloquent ORM
    - _Requirements: 6.7, 7.7, 8.7, 9.7, 11.7_
  
  - [ ] 38.5 Configure security headers
    - Hide Laravel version in headers
    - Set X-Frame-Options header
    - Set X-Content-Type-Options header
    - Set X-XSS-Protection header
    - _Requirements: 1.18_

- [ ] 39. Configure environment-specific settings
  - [ ] 39.1 Configure development environment
    - Enable debug mode in .env.local
    - Enable Laravel Debugbar
    - Configure detailed error reporting
    - Use local database credentials
    - _Requirements: 1.11, 1.17_
  
  - [ ] 39.2 Configure production environment
    - Disable debug mode in .env.production
    - Disable Laravel Debugbar
    - Configure minimal error reporting
    - Use production database credentials
    - Enable caching and optimization
    - _Requirements: 1.18_
  
  - [ ] 39.3 Create .env.example file
    - Document all required environment variables
    - Provide example values for each variable
    - Include comments explaining each variable
    - _Requirements: 1.12_

- [ ] 40. Final testing and optimization
  - [ ] 40.1 Run all migrations and seeders
    - Run php artisan migrate:fresh --seed
    - Verify all tables created correctly
    - Verify all seed data inserted correctly
    - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5, 2.6_
  
  - [ ] 40.2 Test all calculator services
    - Test KprService with various inputs
    - Test BmiService with various inputs
    - Test ZakatService with various inputs
    - Test all other calculator services
    - Verify calculations are accurate
    - Verify error handling works correctly
    - _Requirements: 15.2, 15.6, 15.11_
  
  - [ ] 40.3 Test all CRUD operations in admin panel
    - Test kategori CRUD operations
    - Test kalkulator CRUD operations
    - Test artikel CRUD operations with image upload
    - Test halaman CRUD operations
    - Test pengaturan updates
    - Test slot iklan CRUD operations
    - Verify validation works correctly
    - Verify success messages display
    - _Requirements: 6.4, 6.5, 6.6, 7.4, 7.5, 7.6, 8.4, 8.5, 8.6, 9.4, 9.5, 9.6, 10.4, 11.4, 11.5, 11.6_
  
  - [ ] 40.4 Test all public pages
    - Test homepage loads correctly
    - Test category pages load correctly
    - Test calculator pages load correctly
    - Test calculator calculations work
    - Test export functionality (PDF and XLSX)
    - Test article pages load correctly
    - Test static pages load correctly
    - Test search functionality
    - Test 404 error page
    - _Requirements: 12.1, 13.1, 14.1, 14.6, 14.7_
  
  - [ ] 40.5 Test SEO features
    - Verify meta tags are present on all pages
    - Verify structured data is present
    - Verify sitemap.xml generates correctly
    - Verify robots.txt is accessible
    - Test with Google's Rich Results Test
    - _Requirements: 12.19, 13.10, 14.17_
  
  - [ ] 40.6 Test responsive design
    - Test on mobile devices (320px, 375px, 414px)
    - Test on tablets (768px, 1024px)
    - Test on desktop (1280px, 1920px)
    - Verify all layouts are responsive
    - Verify images load correctly with lazy loading
    - _Requirements: 12.7, 12.18_
  
  - [ ] 40.7 Test Turbo navigation
    - Verify Turbo navigation works on all links
    - Verify loading indicators display
    - Verify form submissions work with Turbo
    - Verify back/forward navigation works
    - _Requirements: 12.8, 12.14, 13.8, 14.11_
  
  - [ ] 40.8 Performance optimization
    - Run php artisan optimize
    - Run php artisan config:cache
    - Run php artisan route:cache
    - Run php artisan view:cache
    - Verify page load times are acceptable
    - Verify database queries are optimized
    - _Requirements: 12.13, 13.9, 14.16_

- [ ] 41. Final checkpoint - Production readiness
  - Verify all features work correctly
  - Verify all tests pass
  - Verify security measures are in place
  - Verify error handling works correctly
  - Verify performance is acceptable
  - Verify SEO features are working
  - Verify responsive design works on all devices
  - Create deployment documentation
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- This implementation plan covers all requirements from the requirements document
- Each task references specific requirements for traceability
- Tasks are organized in logical implementation order
- Checkpoints ensure incremental validation at key milestones
- The design uses PHP/Laravel, so all code will be written in PHP
- Indonesian localization is applied to user-facing content and business logic naming
- Laravel framework conventions use English naming
- No property-based tests are included as the design document specifies unit and feature tests only

## Task Dependency Graph

```json
{
  "waves": [
    {
      "id": 0,
      "tasks": ["1"]
    },
    {
      "id": 1,
      "tasks": ["2.1", "2.2", "2.3", "2.4", "2.5", "2.6"]
    },
    {
      "id": 2,
      "tasks": ["3.1", "3.2", "3.3", "3.4", "3.5", "3.6"]
    },
    {
      "id": 3,
      "tasks": ["4.1", "4.2", "5.1", "5.2", "5.3", "5.4"]
    },
    {
      "id": 4,
      "tasks": ["4.3", "5.5", "7.1", "7.2", "7.3", "7.4", "7.5", "7.6"]
    },
    {
      "id": 5,
      "tasks": ["8.1", "8.2"]
    },
    {
      "id": 6,
      "tasks": ["9.1", "9.2", "9.3"]
    },
    {
      "id": 7,
      "tasks": ["10.1", "10.2", "11.1", "11.2", "12.1", "12.2", "13.1", "13.2", "14.1", "14.2", "15.1", "15.2"]
    },
    {
      "id": 8,
      "tasks": ["10.3", "11.3", "12.3", "13.3", "14.3", "15.3"]
    },
    {
      "id": 9,
      "tasks": ["17.1", "17.2"]
    },
    {
      "id": 10,
      "tasks": ["18.1", "18.2", "19.1", "19.2"]
    },
    {
      "id": 11,
      "tasks": ["20.1", "20.2", "20.3"]
    },
    {
      "id": 12,
      "tasks": ["21.1", "21.2", "21.3", "21.4", "21.5"]
    },
    {
      "id": 13,
      "tasks": ["22.1", "22.2"]
    },
    {
      "id": 14,
      "tasks": ["23.1", "23.2", "24.1", "24.2"]
    },
    {
      "id": 15,
      "tasks": ["23.3", "24.3"]
    },
    {
      "id": 16,
      "tasks": ["25.1", "25.2", "26.1", "26.2", "27.1", "27.2"]
    },
    {
      "id": 17,
      "tasks": ["25.3", "26.3", "28.1", "28.2", "28.3", "29.1"]
    },
    {
      "id": 18,
      "tasks": ["30.1", "30.2", "30.3", "30.4", "35.1", "35.2"]
    },
    {
      "id": 19,
      "tasks": ["32.1", "32.2", "32.3", "33.1", "33.2", "33.3", "34.1", "34.2"]
    },
    {
      "id": 20,
      "tasks": ["32.4", "36.1", "36.2", "36.3", "36.4"]
    },
    {
      "id": 21,
      "tasks": ["36.5", "37.1", "37.2", "37.3"]
    },
    {
      "id": 22,
      "tasks": ["38.1", "38.2", "38.3", "38.4", "38.5"]
    },
    {
      "id": 23,
      "tasks": ["39.1", "39.2", "39.3"]
    },
    {
      "id": 24,
      "tasks": ["40.1", "40.2", "40.3", "40.4", "40.5", "40.6", "40.7", "40.8"]
    }
  ]
}
```
