# Design Document

## Overview

### System Purpose

Hitungin.my.id is a Laravel 12-based online calculator platform designed to provide free calculation tools across multiple categories (financial, utility, Islamic). The system prioritizes SEO optimization, organic traffic generation, ad monetization, fast performance, and mobile-first design with a custom admin panel.

### Key Features

- **Multi-Category Calculator System**: Flexible calculator engine supporting various calculation types through JSON schema-driven input forms
- **Custom Admin Panel**: Full-featured content management system built with Tabler template (no Filament)
- **SEO Optimization**: Comprehensive SEO features including meta tags, structured data, XML sitemap, and robots.txt
- **Export Functionality**: PDF and XLSX export capabilities for calculation results
- **SPA-like Navigation**: Hotwire Turbo integration for smooth page transitions without full reloads
- **Ad Monetization**: Google AdSense integration with configurable ad slot management
- **Content Management**: Article system for SEO content and static pages for policies
- **Performance**: Optimized for fast load times with caching, lazy loading, and query optimization

### Technology Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Database**: MySQL 8.0+
- **Frontend Build**: Vite
- **CSS Framework**: TailwindCSS
- **JavaScript**: Alpine.js for interactions, Hotwire Turbo for navigation
- **Admin UI**: Tabler Admin Template
- **Charts**: ApexCharts
- **PDF Export**: Laravel DOMPDF
- **Excel Export**: Laravel Excel (Maatwebsite)
- **Development**: Laravel Debugbar

### Design Principles

1. **Separation of Concerns**: Calculator logic isolated in service classes, separate from controllers
2. **Schema-Driven**: Calculator input forms generated from JSON schemas stored in database
3. **SEO-First**: Every page optimized for search engines with proper meta tags and structured data
4. **Mobile-First**: Responsive design prioritizing mobile user experience
5. **Performance**: Eager loading, caching, and query optimization throughout
6. **Indonesian Localization**: Domain-specific code uses Bahasa Indonesia naming conventions
7. **Security**: CSRF protection, authentication middleware, input validation, and SQL injection prevention


## Architecture

### System Architecture

The application follows Laravel's MVC architecture with additional service layer for business logic:

```
┌─────────────────────────────────────────────────────────────┐
│                        Public Website                        │
│  (Blade Views + TailwindCSS + Alpine.js + Hotwire Turbo)   │
└────────────────────┬────────────────────────────────────────┘
                     │
┌────────────────────┴────────────────────────────────────────┐
│                     Web Controllers                          │
│  HomeController, KalkulatorController, ArtikelController    │
└────────────────────┬────────────────────────────────────────┘
                     │
┌────────────────────┴────────────────────────────────────────┐
│                    Service Layer                             │
│  Calculator Services (KprService, BmiService, etc.)          │
│  Export Services (PdfExportService, ExcelExportService)      │
│  SEO Service (MetaTagService, StructuredDataService)         │
└────────────────────┬────────────────────────────────────────┘
                     │
┌────────────────────┴────────────────────────────────────────┐
│                  Eloquent Models                             │
│  Kalkulator, KategoriKalkulator, Artikel, Halaman, etc.     │
└────────────────────┬────────────────────────────────────────┘
                     │
┌────────────────────┴────────────────────────────────────────┐
│                    MySQL Database                            │
└──────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│                       Admin Panel                            │
│         (Tabler Template + ApexCharts + Alpine.js)          │
└────────────────────┬────────────────────────────────────────┘
                     │
┌────────────────────┴────────────────────────────────────────┐
│                  Admin Controllers                           │
│  DashboardController, KategoriController, etc.               │
│  (Protected by Admin Middleware)                             │
└──────────────────────────────────────────────────────────────┘
```

### Layer Responsibilities

**Presentation Layer (Views)**
- Blade templates for server-side rendering
- TailwindCSS for styling
- Alpine.js for lightweight client-side interactions
- Hotwire Turbo for SPA-like navigation
- Separate layouts for public site and admin panel

**Controller Layer**
- Handle HTTP requests and responses
- Validate input using Form Requests
- Delegate business logic to service classes
- Return views with data or JSON responses
- Apply middleware for authentication and authorization

**Service Layer**
- Calculator logic implementation
- Export generation (PDF/XLSX)
- SEO meta tag and structured data generation
- Business rules and complex operations
- Reusable across controllers

**Model Layer**
- Eloquent ORM for database interactions
- Define relationships between entities
- Scopes for common queries
- Attribute casting and accessors/mutators
- Validation rules

**Database Layer**
- MySQL for persistent storage
- Migrations for schema versioning
- Indexes for query optimization
- Foreign key constraints for referential integrity


### Request Flow

**Public Calculator Request Flow:**
```
1. User visits /kalkulator/kpr-calculator
2. Route → KalkulatorController@show
3. Controller loads Kalkulator model with category (eager loading)
4. Controller passes data to calculator.show view
5. View renders form based on schema_input JSON
6. User submits form → KalkulatorController@calculate
7. Controller validates input using schema_input rules
8. Controller calls KprService->calculate($input)
9. Service performs calculation and returns result array
10. Controller returns view with result or Turbo Stream response
11. View displays result with export buttons
```

**Admin CRUD Request Flow:**
```
1. Admin visits /admin/kalkulator
2. Admin middleware checks authentication
3. Route → Admin\KalkulatorController@index
4. Controller loads paginated calculators with categories
5. View renders list with Tabler template
6. Admin clicks create → shows form
7. Admin submits → StoreKalkulatorRequest validates
8. Controller stores to database
9. Success message via session flash
10. Redirect to index with Turbo navigation
```

### Calculator Engine Architecture

The calculator engine uses a schema-driven approach:

1. **Schema Definition**: Each calculator has a `schema_input` JSON field defining:
   - Field names and types
   - Validation rules
   - Labels and placeholders
   - Input constraints (min, max, step)

2. **Dynamic Form Generation**: Blade components read schema and generate form fields

3. **Service Routing**: Controller determines which service class to call based on calculator type/slug

4. **Calculation**: Service class performs calculation and returns structured result

5. **Result Display**: View renders result in tables, charts, or formatted text

Example schema_input:
```json
{
  "fields": [
    {
      "name": "harga_rumah",
      "type": "number",
      "label": "Harga Rumah",
      "rules": "required|numeric|min:10000000",
      "step": 1000000
    },
    {
      "name": "dp_persen",
      "type": "number",
      "label": "DP (%)",
      "rules": "required|numeric|min:0|max:100",
      "step": 5
    }
  ]
}
```


## Components and Interfaces

### Core Components

#### 1. Calculator Engine Component

**Purpose**: Process calculator inputs and generate results

**Interfaces**:
```php
interface CalculatorServiceInterface
{
    public function calculate(array $input): array;
    public function validate(array $input, array $schema): bool;
    public function formatResult(array $result): array;
    public function getExplanation(array $input, array $result): string;
}
```

**Implementations**:
- `KprService`: Home loan calculations with amortization schedule
- `BmiService`: Body Mass Index calculation with health category
- `ZakatService`: Islamic zakat calculations (mal, fitrah, penghasilan)
- `CicilanMobilService`: Car loan calculations
- `PinjamanService`: General loan calculations
- `BungaService`: Interest calculations (simple, compound)
- `DiskonService`: Discount and price calculations
- `PersentaseService`: Percentage calculations
- `UmurService`: Age calculations
- `TanggalService`: Date difference calculations

#### 2. Export Component

**Purpose**: Generate PDF and XLSX exports of calculation results

**Interfaces**:
```php
interface ExportServiceInterface
{
    public function exportPdf(array $data, string $template): string;
    public function exportExcel(array $data, string $filename): string;
}
```

**Classes**:
- `PdfExportService`: Uses DOMPDF to generate PDF from Blade templates
- `ExcelExportService`: Uses Laravel Excel to generate XLSX files

**Export Flow**:
1. User clicks export button
2. Controller calls export service with result data
3. Service generates file and stores temporarily
4. Controller returns download response
5. Cleanup job removes old export files

#### 3. SEO Component

**Purpose**: Generate SEO meta tags and structured data

**Classes**:
- `MetaTagService`: Generates meta tags for pages
- `StructuredDataService`: Generates JSON-LD structured data
- `SitemapService`: Generates XML sitemap
- `BreadcrumbService`: Generates breadcrumb navigation

**Meta Tag Generation**:
```php
class MetaTagService
{
    public function generate(string $type, Model $model): array
    {
        return [
            'title' => $model->meta_title ?? $this->generateTitle($model),
            'description' => $model->meta_description ?? $this->generateDescription($model),
            'canonical' => $this->generateCanonical($model),
            'og_tags' => $this->generateOpenGraph($model),
            'twitter_tags' => $this->generateTwitterCard($model),
        ];
    }
}
```

#### 4. Admin Dashboard Component

**Purpose**: Display statistics and charts for admin monitoring

**Widgets**:
- `TotalVisitorWidget`: Display total and recent visitor count
- `TotalCalculatorWidget`: Display calculator count by status
- `TotalArticleWidget`: Display article count by status
- `PopularCalculatorWidget`: List top 5 most used calculators
- `RecentArticleWidget`: List last 5 published articles

**Charts** (ApexCharts):
- `DailyVisitorChart`: Line chart showing last 7 days visitor trend
- `CalculatorUsageChart`: Bar chart showing calculator usage by category
- `PopularArticleChart`: Horizontal bar chart showing article views


#### 5. Form Validation Component

**Purpose**: Validate user input using Laravel Form Requests

**Form Requests**:
- `StoreKategoriRequest`: Validate category creation
- `UpdateKategoriRequest`: Validate category updates
- `StoreKalkulatorRequest`: Validate calculator creation with JSON schema validation
- `UpdateKalkulatorRequest`: Validate calculator updates
- `StoreArtikelRequest`: Validate article creation with image upload
- `UpdateArtikelRequest`: Validate article updates
- `StoreHalamanRequest`: Validate static page creation
- `UpdateHalamanRequest`: Validate static page updates
- `StorePengaturanRequest`: Validate settings updates
- `StoreSlotIklanRequest`: Validate ad slot creation
- `CalculateRequest`: Dynamic validation based on calculator schema_input

**Dynamic Validation Example**:
```php
class CalculateRequest extends FormRequest
{
    public function rules()
    {
        $calculator = $this->route('calculator');
        $schema = $calculator->schema_input;
        
        $rules = [];
        foreach ($schema['fields'] as $field) {
            $rules[$field['name']] = $field['rules'];
        }
        
        return $rules;
    }
}
```

#### 6. Blade Component Library

**Purpose**: Reusable UI components for consistent design

**Public Components**:
- `<x-layout>`: Main layout with header, footer, navigation
- `<x-calculator-card>`: Calculator display card
- `<x-category-card>`: Category display card
- `<x-article-card>`: Article preview card
- `<x-breadcrumb>`: Breadcrumb navigation
- `<x-ad-slot>`: Ad slot display component
- `<x-calculator-form>`: Dynamic form generator from schema
- `<x-result-table>`: Result display table
- `<x-share-buttons>`: Social media share buttons
- `<x-seo-meta>`: SEO meta tags component

**Admin Components**:
- `<x-admin-layout>`: Admin panel layout with Tabler
- `<x-admin-card>`: Card component for admin
- `<x-admin-table>`: Data table with pagination
- `<x-admin-form>`: Form components (input, select, textarea)
- `<x-admin-widget>`: Dashboard widget component
- `<x-admin-chart>`: Chart wrapper for ApexCharts
- `<x-admin-alert>`: Alert/notification component

#### 7. Middleware Components

**Purpose**: Request filtering and authentication

**Middleware**:
- `AdminMiddleware`: Verify user is authenticated admin
- `TurboMiddleware`: Handle Turbo-specific responses
- `LogVisitorMiddleware`: Log visitor statistics for analytics
- `CheckCalculatorActive`: Verify calculator is active before display
- `CheckArticlePublished`: Verify article is published before display

#### 8. Helper Functions

**Purpose**: Utility functions for common operations

**Helpers**:
```php
// Get setting value by key
function setting(string $key, $default = null)

// Format currency in Indonesian Rupiah
function formatRupiah(float $amount): string

// Format percentage with 2 decimals
function formatPercentage(float $value): string

// Generate slug from string
function generateSlug(string $text): string

// Get active ad slot by position
function getAdSlot(string $position): ?SlotIklan

// Check if calculator is active
function isCalculatorActive(string $slug): bool
```


## Data Models

### Entity Relationship Diagram

```mermaid
erDiagram
    KATEGORI_KALKULATOR ||--o{ KALKULATOR : contains
    KATEGORI_KALKULATOR {
        bigint id PK
        string nama
        string slug UK
        text deskripsi
        string icon
        int urutan
        boolean aktif
        timestamps
    }
    
    KALKULATOR {
        bigint id PK
        bigint kategori_id FK
        string nama
        string slug UK
        string deskripsi_singkat
        text deskripsi
        json schema_input
        string meta_title
        string meta_description
        boolean unggulan
        boolean aktif
        int urutan
        timestamps
    }
    
    ARTIKEL {
        bigint id PK
        string judul
        string slug UK
        string excerpt
        text konten
        string gambar
        string meta_title
        string meta_description
        enum status
        datetime published_at
        timestamps
    }
    
    HALAMAN {
        bigint id PK
        string judul
        string slug UK
        text konten
        string meta_title
        string meta_description
        boolean aktif
        timestamps
    }
    
    PENGATURAN {
        bigint id PK
        string key UK
        text value
        string grup
        timestamps
    }
    
    SLOT_IKLAN {
        bigint id PK
        string nama
        enum posisi
        text kode
        boolean aktif
        timestamps
    }
    
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string remember_token
        timestamps
    }
```

### Model Specifications

#### KategoriKalkulator Model

**Table**: `kategori_kalkulator`

**Attributes**:
- `id`: Primary key
- `nama`: Category name (max 100 chars)
- `slug`: URL-friendly identifier (unique, max 100 chars)
- `deskripsi`: Category description (text, nullable)
- `icon`: Icon class name (max 50 chars, nullable)
- `urutan`: Display order (integer, default 0)
- `aktif`: Active status (boolean, default false)

**Relationships**:
- `hasMany(Kalkulator::class)`: One category has many calculators

**Scopes**:
- `scopeAktif($query)`: Filter active categories
- `scopeOrdered($query)`: Order by urutan ASC

**Casts**:
- `aktif`: boolean

**Validation Rules**:
- `nama`: required, max:100
- `slug`: required, unique, max:100, regex:/^[a-z0-9-]+$/
- `deskripsi`: nullable, max:500
- `icon`: nullable, max:50
- `urutan`: required, integer, min:0
- `aktif`: required, boolean


#### Kalkulator Model

**Table**: `kalkulator`

**Attributes**:
- `id`: Primary key
- `kategori_id`: Foreign key to kategori_kalkulator
- `nama`: Calculator name (max 150 chars)
- `slug`: URL-friendly identifier (unique, max 150 chars)
- `deskripsi_singkat`: Short description (max 300 chars)
- `deskripsi`: Full description (text)
- `schema_input`: JSON schema for input fields
- `meta_title`: SEO title (max 60 chars, nullable)
- `meta_description`: SEO description (max 160 chars, nullable)
- `unggulan`: Featured status (boolean, default false)
- `aktif`: Active status (boolean, default false)
- `urutan`: Display order (integer, default 0)

**Relationships**:
- `belongsTo(KategoriKalkulator::class, 'kategori_id')`: Calculator belongs to category

**Scopes**:
- `scopeAktif($query)`: Filter active calculators
- `scopeUnggulan($query)`: Filter featured calculators
- `scopeByKategori($query, $kategoriId)`: Filter by category

**Casts**:
- `schema_input`: array
- `aktif`: boolean
- `unggulan`: boolean

**Accessors**:
- `getServiceClassAttribute()`: Determine service class from slug

**Validation Rules**:
- `kategori_id`: required, exists:kategori_kalkulator,id
- `nama`: required, max:150
- `slug`: required, unique, max:150, regex:/^[a-z0-9-]+$/
- `deskripsi_singkat`: required, max:300
- `deskripsi`: required
- `schema_input`: required, json
- `meta_title`: nullable, max:60
- `meta_description`: nullable, max:160
- `unggulan`: required, boolean
- `aktif`: required, boolean
- `urutan`: required, integer, min:0

#### Artikel Model

**Table**: `artikel`

**Attributes**:
- `id`: Primary key
- `judul`: Article title (max 200 chars)
- `slug`: URL-friendly identifier (unique, max 200 chars)
- `excerpt`: Short excerpt (max 300 chars)
- `konten`: Full content (text)
- `gambar`: Featured image path (nullable)
- `meta_title`: SEO title (max 60 chars, nullable)
- `meta_description`: SEO description (max 160 chars, nullable)
- `status`: Publication status (enum: draft, published)
- `published_at`: Publication datetime (nullable)

**Scopes**:
- `scopePublished($query)`: Filter published articles
- `scopeRecent($query)`: Order by published_at DESC

**Casts**:
- `published_at`: datetime
- `status`: string

**Validation Rules**:
- `judul`: required, max:200
- `slug`: required, unique, max:200, regex:/^[a-z0-9-]+$/
- `excerpt`: required, max:300
- `konten`: required
- `gambar`: nullable, image, max:2048
- `meta_title`: nullable, max:60
- `meta_description`: nullable, max:160
- `status`: required, in:draft,published
- `published_at`: nullable, date


#### Halaman Model

**Table**: `halaman`

**Attributes**:
- `id`: Primary key
- `judul`: Page title (max 150 chars)
- `slug`: URL-friendly identifier (unique, max 150 chars)
- `konten`: Page content (text)
- `meta_title`: SEO title (max 60 chars, nullable)
- `meta_description`: SEO description (max 160 chars, nullable)
- `aktif`: Active status (boolean, default false)

**Scopes**:
- `scopeAktif($query)`: Filter active pages

**Casts**:
- `aktif`: boolean

**Validation Rules**:
- `judul`: required, max:150
- `slug`: required, unique, max:150, regex:/^[a-z0-9-]+$/
- `konten`: required
- `meta_title`: nullable, max:60
- `meta_description`: nullable, max:160
- `aktif`: required, boolean

#### Pengaturan Model

**Table**: `pengaturan`

**Attributes**:
- `id`: Primary key
- `key`: Setting key (unique, max 100 chars)
- `value`: Setting value (text)
- `grup`: Setting group (max 50 chars)

**Scopes**:
- `scopeByGrup($query, $grup)`: Filter by group

**Static Methods**:
- `get($key, $default = null)`: Get setting value
- `set($key, $value, $grup = 'umum')`: Set setting value

**Validation Rules**:
- `key`: required, unique, max:100
- `value`: required
- `grup`: required, max:50

#### SlotIklan Model

**Table**: `slot_iklan`

**Attributes**:
- `id`: Primary key
- `nama`: Ad slot name (max 100 chars)
- `posisi`: Position (enum: header, sidebar, dalam_artikel, bawah_hasil, footer)
- `kode`: Ad code (text)
- `aktif`: Active status (boolean, default false)

**Scopes**:
- `scopeAktif($query)`: Filter active ad slots
- `scopeByPosisi($query, $posisi)`: Filter by position

**Casts**:
- `aktif`: boolean

**Validation Rules**:
- `nama`: required, max:100
- `posisi`: required, in:header,sidebar,dalam_artikel,bawah_hasil,footer
- `kode`: required
- `aktif`: required, boolean

#### User Model

**Table**: `users`

**Attributes**:
- `id`: Primary key
- `name`: User name
- `email`: Email address (unique)
- `password`: Hashed password (bcrypt, 12 rounds)
- `remember_token`: Remember me token

**Casts**:
- `email_verified_at`: datetime

**Hidden**:
- `password`
- `remember_token`

**Validation Rules**:
- `name`: required, max:255
- `email`: required, email, unique:users
- `password`: required, min:8, confirmed


### Database Indexes

**Performance Optimization Indexes**:

```sql
-- kategori_kalkulator
CREATE UNIQUE INDEX idx_kategori_slug ON kategori_kalkulator(slug);
CREATE INDEX idx_kategori_aktif ON kategori_kalkulator(aktif);
CREATE INDEX idx_kategori_urutan ON kategori_kalkulator(urutan);

-- kalkulator
CREATE UNIQUE INDEX idx_kalkulator_slug ON kalkulator(slug);
CREATE INDEX idx_kalkulator_kategori ON kalkulator(kategori_id);
CREATE INDEX idx_kalkulator_aktif ON kalkulator(aktif);
CREATE INDEX idx_kalkulator_unggulan ON kalkulator(unggulan);
CREATE INDEX idx_kalkulator_urutan ON kalkulator(urutan);

-- artikel
CREATE UNIQUE INDEX idx_artikel_slug ON artikel(slug);
CREATE INDEX idx_artikel_status ON artikel(status);
CREATE INDEX idx_artikel_published ON artikel(published_at);

-- halaman
CREATE UNIQUE INDEX idx_halaman_slug ON halaman(slug);
CREATE INDEX idx_halaman_aktif ON halaman(aktif);

-- pengaturan
CREATE UNIQUE INDEX idx_pengaturan_key ON pengaturan(key);
CREATE INDEX idx_pengaturan_grup ON pengaturan(grup);

-- slot_iklan
CREATE INDEX idx_slot_posisi ON slot_iklan(posisi);
CREATE INDEX idx_slot_aktif ON slot_iklan(aktif);
```

### Data Seeding Strategy

**Seeders**:

1. **UserSeeder**: Create default admin user
   - Email: admin@hitungin.my.id
   - Password: password (change in production)

2. **KategoriKalkulatorSeeder**: Create calculator categories
   - Kalkulator Finansial
   - Kalkulator Kesehatan
   - Kalkulator Islami
   - Kalkulator Utilitas

3. **KalkulatorSeeder**: Create sample calculators
   - KPR Calculator (Finansial)
   - BMI Calculator (Kesehatan)
   - Zakat Calculator (Islami)
   - Discount Calculator (Utilitas)

4. **PengaturanSeeder**: Create default settings
   - site_name: "Hitungin.my.id"
   - site_description: "Kumpulan Kalkulator Online Gratis"
   - default_meta_title: "Hitungin.my.id - Kalkulator Online Gratis"

5. **HalamanSeeder**: Create static pages
   - About Us
   - Contact
   - Privacy Policy
   - Terms of Service
   - Disclaimer

6. **ArtikelSeeder**: Create sample SEO articles (optional for development)


## Error Handling

### Error Handling Strategy

**Layered Error Handling**:

1. **Validation Errors**: Handled by Form Requests
   - Return to form with error messages
   - Preserve user input
   - Display inline validation errors

2. **Business Logic Errors**: Handled by Service Classes
   - Throw custom exceptions
   - Log error details
   - Return user-friendly error messages

3. **Database Errors**: Handled by try-catch in controllers
   - Log query errors
   - Display generic error message to users
   - Rollback transactions

4. **HTTP Errors**: Handled by Laravel exception handler
   - Custom 404 page for not found
   - Custom 500 page for server errors
   - Custom 403 page for unauthorized access

### Custom Exceptions

```php
// Calculator-specific exceptions
class CalculatorNotFoundException extends Exception {}
class InvalidCalculatorInputException extends Exception {}
class CalculationFailedException extends Exception {}

// Export-specific exceptions
class ExportGenerationException extends Exception {}
class ExportTemplateNotFoundException extends Exception {}

// SEO-specific exceptions
class InvalidMetaDataException extends Exception {}
class SitemapGenerationException extends Exception {}
```

### Error Logging

**Log Channels**:
- `daily`: Default log for general errors
- `calculator`: Dedicated log for calculator errors
- `export`: Dedicated log for export errors
- `seo`: Dedicated log for SEO-related errors

**Log Levels**:
- `emergency`: System is unusable
- `alert`: Action must be taken immediately
- `critical`: Critical conditions
- `error`: Runtime errors
- `warning`: Warning messages
- `notice`: Normal but significant events
- `info`: Informational messages
- `debug`: Debug-level messages

**Logging Strategy**:
```php
// Log validation errors
Log::channel('calculator')->warning('Invalid calculator input', [
    'calculator' => $calculator->slug,
    'input' => $request->all(),
    'errors' => $validator->errors()
]);

// Log calculation errors
Log::channel('calculator')->error('Calculation failed', [
    'calculator' => $calculator->slug,
    'service' => get_class($service),
    'exception' => $e->getMessage()
]);

// Log export errors
Log::channel('export')->error('Export generation failed', [
    'type' => 'pdf',
    'calculator' => $calculator->slug,
    'exception' => $e->getMessage()
]);
```

### User-Facing Error Messages

**Validation Errors**:
- Display field-specific errors below each input
- Use Indonesian language for error messages
- Highlight invalid fields with red border

**System Errors**:
- Display generic error message: "Terjadi kesalahan. Silakan coba lagi."
- Provide error reference ID for support
- Log detailed error for debugging

**404 Errors**:
- Custom 404 page with search functionality
- Suggest popular calculators
- Link to homepage and categories

**500 Errors**:
- Custom 500 page with apology message
- Contact information for support
- Link to homepage


### Error Recovery

**Graceful Degradation**:
- If calculator service fails, display error but keep page functional
- If export fails, allow user to retry or copy result manually
- If ad slot fails to load, continue displaying content
- If chart fails to render, display data in table format

**Retry Mechanisms**:
- Export generation: Allow 3 retry attempts
- External API calls: Implement exponential backoff
- Database queries: Use Laravel's retry mechanism

**Fallback Strategies**:
- If custom meta tags fail, use default site meta tags
- If structured data generation fails, skip but log error
- If image upload fails, allow saving without image
- If cache fails, fetch from database directly

## Testing Strategy

### Testing Approach

This Laravel web application requires a comprehensive testing strategy focused on **unit tests** and **integration tests**. Property-based testing is **not applicable** for this project because:

1. **CRUD Operations**: The application primarily performs simple database create, read, update, delete operations
2. **UI Rendering**: Most functionality involves Blade template rendering and HTML generation
3. **Configuration**: Many features are configuration-based (settings, ad slots, meta tags)
4. **External Services**: Integration with AdSense, Analytics, and file storage
5. **Side Effects**: Operations like file uploads, PDF generation, and email sending

Instead, we will use:
- **Unit Tests**: Test individual service classes, helpers, and model methods
- **Feature Tests**: Test HTTP requests, form submissions, and page rendering
- **Integration Tests**: Test database interactions, file operations, and external service mocks
- **Browser Tests**: Test JavaScript interactions and Turbo navigation (optional with Laravel Dusk)

### Test Coverage Goals

**Target Coverage**: 80% code coverage

**Priority Areas**:
1. **High Priority** (90%+ coverage):
   - Calculator service classes
   - Export services
   - SEO services
   - Form validation
   - Authentication

2. **Medium Priority** (70%+ coverage):
   - Controllers
   - Models and relationships
   - Middleware
   - Helper functions

3. **Low Priority** (50%+ coverage):
   - Blade components
   - Seeders
   - Configuration files


### Unit Tests

**Calculator Service Tests**:
```php
// tests/Unit/Services/KprServiceTest.php
class KprServiceTest extends TestCase
{
    public function test_calculate_kpr_with_valid_input()
    {
        $service = new KprService();
        $input = [
            'harga_rumah' => 500000000,
            'dp_persen' => 20,
            'tenor_tahun' => 15,
            'bunga_persen' => 8.5
        ];
        
        $result = $service->calculate($input);
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('cicilan_bulanan', $result);
        $this->assertArrayHasKey('total_bunga', $result);
        $this->assertArrayHasKey('jadwal_angsuran', $result);
    }
    
    public function test_calculate_throws_exception_for_invalid_input()
    {
        $service = new KprService();
        $input = ['harga_rumah' => -1000];
        
        $this->expectException(InvalidCalculatorInputException::class);
        $service->calculate($input);
    }
}
```

**Export Service Tests**:
```php
// tests/Unit/Services/PdfExportServiceTest.php
class PdfExportServiceTest extends TestCase
{
    public function test_export_pdf_generates_file()
    {
        $service = new PdfExportService();
        $data = ['result' => ['cicilan' => 5000000]];
        
        $path = $service->exportPdf($data, 'kpr-result');
        
        $this->assertFileExists($path);
        $this->assertStringEndsWith('.pdf', $path);
    }
}
```

**SEO Service Tests**:
```php
// tests/Unit/Services/MetaTagServiceTest.php
class MetaTagServiceTest extends TestCase
{
    public function test_generate_meta_tags_for_calculator()
    {
        $calculator = Kalkulator::factory()->create([
            'nama' => 'KPR Calculator',
            'meta_title' => 'Kalkulator KPR Online',
            'meta_description' => 'Hitung cicilan KPR'
        ]);
        
        $service = new MetaTagService();
        $meta = $service->generate('calculator', $calculator);
        
        $this->assertEquals('Kalkulator KPR Online', $meta['title']);
        $this->assertEquals('Hitung cicilan KPR', $meta['description']);
        $this->assertArrayHasKey('canonical', $meta);
    }
}
```

**Helper Function Tests**:
```php
// tests/Unit/HelpersTest.php
class HelpersTest extends TestCase
{
    public function test_format_rupiah()
    {
        $this->assertEquals('Rp 1.000.000', formatRupiah(1000000));
        $this->assertEquals('Rp 0', formatRupiah(0));
    }
    
    public function test_generate_slug()
    {
        $this->assertEquals('kalkulator-kpr', generateSlug('Kalkulator KPR'));
        $this->assertEquals('bmi-calculator', generateSlug('BMI Calculator'));
    }
}
```


### Feature Tests

**Public Page Tests**:
```php
// tests/Feature/PublicPagesTest.php
class PublicPagesTest extends TestCase
{
    public function test_homepage_displays_featured_calculators()
    {
        $calculator = Kalkulator::factory()->create(['unggulan' => true, 'aktif' => true]);
        
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee($calculator->nama);
    }
    
    public function test_calculator_page_displays_form()
    {
        $calculator = Kalkulator::factory()->create(['aktif' => true]);
        
        $response = $this->get("/kalkulator/{$calculator->slug}");
        
        $response->assertStatus(200);
        $response->assertSee($calculator->nama);
        $response->assertSee('Hitung');
    }
    
    public function test_inactive_calculator_returns_404()
    {
        $calculator = Kalkulator::factory()->create(['aktif' => false]);
        
        $response = $this->get("/kalkulator/{$calculator->slug}");
        
        $response->assertStatus(404);
    }
}
```

**Admin CRUD Tests**:
```php
// tests/Feature/Admin/KalkulatorCrudTest.php
class KalkulatorCrudTest extends TestCase
{
    public function test_admin_can_view_calculator_list()
    {
        $admin = User::factory()->create();
        $calculator = Kalkulator::factory()->create();
        
        $response = $this->actingAs($admin)->get('/admin/kalkulator');
        
        $response->assertStatus(200);
        $response->assertSee($calculator->nama);
    }
    
    public function test_admin_can_create_calculator()
    {
        $admin = User::factory()->create();
        $kategori = KategoriKalkulator::factory()->create();
        
        $data = [
            'kategori_id' => $kategori->id,
            'nama' => 'Test Calculator',
            'slug' => 'test-calculator',
            'deskripsi_singkat' => 'Test description',
            'deskripsi' => 'Full description',
            'schema_input' => json_encode(['fields' => []]),
            'aktif' => true,
            'unggulan' => false,
            'urutan' => 1
        ];
        
        $response = $this->actingAs($admin)->post('/admin/kalkulator', $data);
        
        $response->assertRedirect('/admin/kalkulator');
        $this->assertDatabaseHas('kalkulator', ['nama' => 'Test Calculator']);
    }
    
    public function test_guest_cannot_access_admin_panel()
    {
        $response = $this->get('/admin/kalkulator');
        
        $response->assertRedirect('/admin/login');
    }
}
```

**Authentication Tests**:
```php
// tests/Feature/AuthenticationTest.php
class AuthenticationTest extends TestCase
{
    public function test_admin_can_login_with_valid_credentials()
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        
        $response = $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password'
        ]);
        
        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($user);
    }
    
    public function test_admin_cannot_login_with_invalid_credentials()
    {
        $user = User::factory()->create();
        
        $response = $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'wrong-password'
        ]);
        
        $response->assertSessionHasErrors();
        $this->assertGuest();
    }
}
```


### Integration Tests

**Calculator Calculation Tests**:
```php
// tests/Feature/CalculatorIntegrationTest.php
class CalculatorIntegrationTest extends TestCase
{
    public function test_kpr_calculator_end_to_end()
    {
        $calculator = Kalkulator::factory()->create([
            'slug' => 'kalkulator-kpr',
            'aktif' => true,
            'schema_input' => [
                'fields' => [
                    ['name' => 'harga_rumah', 'type' => 'number', 'rules' => 'required|numeric|min:1000000'],
                    ['name' => 'dp_persen', 'type' => 'number', 'rules' => 'required|numeric|min:0|max:100'],
                    ['name' => 'tenor_tahun', 'type' => 'number', 'rules' => 'required|numeric|min:1|max:30'],
                    ['name' => 'bunga_persen', 'type' => 'number', 'rules' => 'required|numeric|min:0|max:30']
                ]
            ]
        ]);
        
        $response = $this->post("/kalkulator/{$calculator->slug}/calculate", [
            'harga_rumah' => 500000000,
            'dp_persen' => 20,
            'tenor_tahun' => 15,
            'bunga_persen' => 8.5
        ]);
        
        $response->assertStatus(200);
        $response->assertViewHas('result');
        $result = $response->viewData('result');
        $this->assertArrayHasKey('cicilan_bulanan', $result);
    }
}
```

**Export Integration Tests**:
```php
// tests/Feature/ExportIntegrationTest.php
class ExportIntegrationTest extends TestCase
{
    public function test_export_calculator_result_to_pdf()
    {
        $calculator = Kalkulator::factory()->create(['aktif' => true]);
        $result = ['cicilan_bulanan' => 5000000, 'total_bunga' => 100000000];
        
        $response = $this->post("/kalkulator/{$calculator->slug}/export/pdf", [
            'result' => $result
        ]);
        
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }
    
    public function test_export_calculator_result_to_excel()
    {
        $calculator = Kalkulator::factory()->create(['aktif' => true]);
        $result = ['cicilan_bulanan' => 5000000, 'jadwal' => []];
        
        $response = $this->post("/kalkulator/{$calculator->slug}/export/excel", [
            'result' => $result
        ]);
        
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
}
```

**SEO Integration Tests**:
```php
// tests/Feature/SeoIntegrationTest.php
class SeoIntegrationTest extends TestCase
{
    public function test_calculator_page_has_proper_meta_tags()
    {
        $calculator = Kalkulator::factory()->create([
            'aktif' => true,
            'meta_title' => 'Test Calculator',
            'meta_description' => 'Test description'
        ]);
        
        $response = $this->get("/kalkulator/{$calculator->slug}");
        
        $response->assertSee('<title>Test Calculator</title>', false);
        $response->assertSee('<meta name="description" content="Test description"', false);
        $response->assertSee('<meta property="og:title"', false);
    }
    
    public function test_sitemap_includes_all_active_calculators()
    {
        Kalkulator::factory()->count(3)->create(['aktif' => true]);
        Kalkulator::factory()->create(['aktif' => false]);
        
        $response = $this->get('/sitemap.xml');
        
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        
        $activeCalculators = Kalkulator::where('aktif', true)->get();
        foreach ($activeCalculators as $calculator) {
            $response->assertSee(route('kalkulator.show', $calculator->slug));
        }
    }
}
```


### Model Tests

**Model Relationship Tests**:
```php
// tests/Unit/Models/KalkulatorTest.php
class KalkulatorTest extends TestCase
{
    public function test_kalkulator_belongs_to_kategori()
    {
        $kategori = KategoriKalkulator::factory()->create();
        $kalkulator = Kalkulator::factory()->create(['kategori_id' => $kategori->id]);
        
        $this->assertInstanceOf(KategoriKalkulator::class, $kalkulator->kategori);
        $this->assertEquals($kategori->id, $kalkulator->kategori->id);
    }
    
    public function test_kategori_has_many_kalkulator()
    {
        $kategori = KategoriKalkulator::factory()->create();
        Kalkulator::factory()->count(3)->create(['kategori_id' => $kategori->id]);
        
        $this->assertCount(3, $kategori->kalkulator);
    }
    
    public function test_scope_aktif_filters_active_calculators()
    {
        Kalkulator::factory()->count(2)->create(['aktif' => true]);
        Kalkulator::factory()->create(['aktif' => false]);
        
        $activeCalculators = Kalkulator::aktif()->get();
        
        $this->assertCount(2, $activeCalculators);
    }
}
```

**Model Casting Tests**:
```php
// tests/Unit/Models/KalkulatorCastingTest.php
class KalkulatorCastingTest extends TestCase
{
    public function test_schema_input_is_cast_to_array()
    {
        $kalkulator = Kalkulator::factory()->create([
            'schema_input' => json_encode(['fields' => []])
        ]);
        
        $this->assertIsArray($kalkulator->schema_input);
        $this->assertArrayHasKey('fields', $kalkulator->schema_input);
    }
    
    public function test_aktif_is_cast_to_boolean()
    {
        $kalkulator = Kalkulator::factory()->create(['aktif' => 1]);
        
        $this->assertIsBool($kalkulator->aktif);
        $this->assertTrue($kalkulator->aktif);
    }
}
```

### Validation Tests

**Form Request Tests**:
```php
// tests/Unit/Requests/StoreKalkulatorRequestTest.php
class StoreKalkulatorRequestTest extends TestCase
{
    public function test_validation_passes_with_valid_data()
    {
        $kategori = KategoriKalkulator::factory()->create();
        
        $request = new StoreKalkulatorRequest();
        $validator = Validator::make([
            'kategori_id' => $kategori->id,
            'nama' => 'Test Calculator',
            'slug' => 'test-calculator',
            'deskripsi_singkat' => 'Short description',
            'deskripsi' => 'Full description',
            'schema_input' => json_encode(['fields' => []]),
            'aktif' => true,
            'unggulan' => false,
            'urutan' => 1
        ], $request->rules());
        
        $this->assertFalse($validator->fails());
    }
    
    public function test_validation_fails_with_invalid_slug()
    {
        $request = new StoreKalkulatorRequest();
        $validator = Validator::make([
            'slug' => 'Invalid Slug With Spaces'
        ], $request->rules());
        
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('slug', $validator->errors()->toArray());
    }
}
```


### Test Database Strategy

**Database Configuration**:
- Use SQLite in-memory database for tests
- Run migrations before each test
- Use database transactions to rollback after each test
- Seed minimal required data

**Factory Definitions**:
```php
// database/factories/KalkulatorFactory.php
class KalkulatorFactory extends Factory
{
    public function definition()
    {
        return [
            'kategori_id' => KategoriKalkulator::factory(),
            'nama' => $this->faker->sentence(3),
            'slug' => $this->faker->slug,
            'deskripsi_singkat' => $this->faker->sentence,
            'deskripsi' => $this->faker->paragraph,
            'schema_input' => ['fields' => []],
            'meta_title' => $this->faker->sentence,
            'meta_description' => $this->faker->sentence,
            'unggulan' => false,
            'aktif' => true,
            'urutan' => 0
        ];
    }
}
```

### Performance Tests

**Load Testing** (optional, using Laravel Dusk or external tools):
- Test homepage load time < 2 seconds
- Test calculator page load time < 2 seconds
- Test calculation response time < 1 second
- Test export generation time < 5 seconds

**Query Performance Tests**:
```php
// tests/Feature/PerformanceTest.php
class PerformanceTest extends TestCase
{
    public function test_homepage_uses_eager_loading()
    {
        KategoriKalkulator::factory()->count(5)->create();
        Kalkulator::factory()->count(20)->create();
        
        DB::enableQueryLog();
        
        $this->get('/');
        
        $queries = DB::getQueryLog();
        
        // Should not have N+1 query problem
        $this->assertLessThan(10, count($queries));
    }
}
```

### Test Execution

**Running Tests**:
```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage

# Run specific test file
php artisan test tests/Unit/Services/KprServiceTest.php

# Run tests in parallel
php artisan test --parallel
```

**Continuous Integration**:
- Run tests on every commit
- Require all tests to pass before merge
- Generate coverage reports
- Run static analysis (PHPStan, Psalm)
- Run code style checks (PHP CS Fixer, Laravel Pint)


## Security Considerations

### Authentication and Authorization

**Authentication**:
- Laravel's built-in authentication system
- Bcrypt password hashing with 12 rounds
- Session-based authentication for admin panel
- Remember me functionality with secure tokens
- Login throttling: 5 attempts per minute

**Authorization**:
- Admin middleware for all /admin routes
- No role-based access control (single admin role)
- CSRF protection on all forms
- Secure session configuration

### Input Validation

**Validation Strategy**:
- Form Request classes for all user input
- Server-side validation (never trust client-side)
- Whitelist approach for allowed values
- Sanitize HTML input in rich text editors
- Validate file uploads (type, size, extension)

**SQL Injection Prevention**:
- Use Eloquent ORM (parameterized queries)
- Never use raw queries with user input
- Use query builder with bindings when raw queries needed

**XSS Prevention**:
- Blade's automatic escaping: `{{ $variable }}`
- Use `{!! $variable !!}` only for trusted HTML
- Sanitize rich text editor output
- Content Security Policy headers

**CSRF Protection**:
- `@csrf` directive in all forms
- Verify CSRF token on all POST/PUT/DELETE requests
- Exclude API routes if needed (not applicable here)

### File Upload Security

**Upload Validation**:
- Validate file type (MIME type and extension)
- Limit file size (max 2MB for images)
- Store uploads outside public directory
- Generate unique filenames
- Scan for malware (optional)

**Image Processing**:
- Resize images to prevent large file attacks
- Strip EXIF data for privacy
- Convert to safe formats (JPEG, PNG)

### Session Security

**Session Configuration**:
```php
// config/session.php
'driver' => 'database',
'lifetime' => 120,
'expire_on_close' => false,
'encrypt' => true,
'http_only' => true,
'same_site' => 'lax',
'secure' => env('SESSION_SECURE_COOKIE', false), // true in production
```

### Environment Security

**Environment Variables**:
- Never commit .env file
- Use strong APP_KEY (generated by Laravel)
- Secure database credentials
- Rotate secrets regularly

**Production Configuration**:
- `APP_DEBUG=false`
- `APP_ENV=production`
- HTTPS only
- Secure headers (HSTS, X-Frame-Options, etc.)


## Performance Optimization

### Database Optimization

**Query Optimization**:
- Use eager loading to prevent N+1 queries
- Add indexes on frequently queried columns
- Use select() to limit columns retrieved
- Implement pagination for large datasets
- Use database caching for expensive queries

**Example Eager Loading**:
```php
// Bad: N+1 query problem
$calculators = Kalkulator::all();
foreach ($calculators as $calculator) {
    echo $calculator->kategori->nama; // Triggers query for each calculator
}

// Good: Eager loading
$calculators = Kalkulator::with('kategori')->get();
foreach ($calculators as $calculator) {
    echo $calculator->kategori->nama; // No additional queries
}
```

### Caching Strategy

**Cache Layers**:

1. **Database Cache**: Cache query results
```php
$categories = Cache::remember('active_categories', 3600, function () {
    return KategoriKalkulator::aktif()->with('kalkulator')->get();
});
```

2. **Settings Cache**: Cache all settings
```php
$settings = Cache::rememberForever('site_settings', function () {
    return Pengaturan::all()->pluck('value', 'key');
});
```

3. **View Cache**: Cache rendered views
```php
// In production, use view caching
php artisan view:cache
```

4. **Route Cache**: Cache route definitions
```php
// In production, use route caching
php artisan route:cache
```

**Cache Invalidation**:
- Clear specific cache when data changes
- Use cache tags for grouped invalidation
- Implement cache warming for critical data

### Asset Optimization

**Frontend Assets**:
- Minify CSS and JavaScript (Vite handles this)
- Use CSS purging to remove unused styles
- Implement code splitting for large JavaScript
- Use CDN for static assets (optional)

**Image Optimization**:
- Lazy load images below the fold
- Use responsive images with srcset
- Compress images before upload
- Use WebP format with fallback
- Implement image CDN (optional)

**Vite Configuration**:
```javascript
// vite.config.js
export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    build: {
        minify: 'terser',
        cssMinify: true,
        rollupOptions: {
            output: {
                manualChunks: {
                    'vendor': ['alpinejs'],
                    'turbo': ['@hotwired/turbo'],
                }
            }
        }
    }
});
```

### HTTP Optimization

**Response Compression**:
- Enable Gzip/Brotli compression in web server
- Compress HTML, CSS, JavaScript responses

**HTTP Caching**:
- Set appropriate Cache-Control headers
- Use ETags for conditional requests
- Implement browser caching for static assets

**HTTP/2**:
- Use HTTP/2 for multiplexing
- Server push for critical assets (optional)

### Code Optimization

**PHP Optimization**:
- Use OPcache in production
- Optimize Composer autoloader: `composer dump-autoload --optimize`
- Use config caching: `php artisan config:cache`
- Minimize service providers

**Laravel Optimization Commands**:
```bash
# Production optimization
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
composer dump-autoload --optimize --classmap-authoritative
```


## Deployment Strategy

### Environment Setup

**Development Environment**:
- Local MySQL database
- Laravel Debugbar enabled
- Debug mode enabled
- Local file storage
- Vite dev server for hot reload

**Staging Environment**:
- Replica of production
- Test with production-like data
- Debug mode disabled
- Monitor performance

**Production Environment**:
- MySQL database (managed service recommended)
- Debug mode disabled
- HTTPS enforced
- CDN for static assets (optional)
- Monitoring and logging

### Deployment Process

**Pre-Deployment Checklist**:
1. Run all tests: `php artisan test`
2. Check code quality: `php artisan pint`
3. Review environment variables
4. Backup database
5. Test on staging environment

**Deployment Steps**:
```bash
# 1. Pull latest code
git pull origin main

# 2. Install dependencies
composer install --no-dev --optimize-autoloader

# 3. Run migrations
php artisan migrate --force

# 4. Clear and cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 5. Build frontend assets
npm ci
npm run build

# 6. Set permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 7. Restart services
php artisan queue:restart
php artisan octane:reload # if using Octane
```

**Rollback Plan**:
- Keep previous release directory
- Database backup before migration
- Quick rollback script
- Monitor error logs after deployment

### Server Configuration

**Web Server** (Nginx recommended):
```nginx
server {
    listen 80;
    server_name hitungin.my.id;
    root /var/www/hitungin/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

**PHP Configuration**:
```ini
; php.ini
memory_limit = 256M
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 60
opcache.enable = 1
opcache.memory_consumption = 128
opcache.interned_strings_buffer = 8
opcache.max_accelerated_files = 10000
opcache.revalidate_freq = 2
```

### Monitoring and Logging

**Application Monitoring**:
- Laravel Telescope (development only)
- Error tracking (Sentry, Bugsnag, or similar)
- Performance monitoring (New Relic, Datadog, or similar)
- Uptime monitoring (Pingdom, UptimeRobot, or similar)

**Log Management**:
- Centralized logging (Papertrail, Loggly, or similar)
- Log rotation to prevent disk space issues
- Alert on critical errors
- Regular log review

**Metrics to Monitor**:
- Response time
- Error rate
- Database query performance
- Memory usage
- Disk space
- Queue job processing time


## SEO Implementation Details

### Meta Tags Strategy

**Dynamic Meta Tags**:
Each page type has specific meta tag generation:

1. **Homepage**:
   - Title: Site name from settings
   - Description: Site description from settings
   - Canonical: Homepage URL

2. **Calculator Pages**:
   - Title: Calculator meta_title or generated from nama
   - Description: Calculator meta_description or deskripsi_singkat
   - Canonical: Calculator URL
   - Keywords: Generated from category and calculator name

3. **Category Pages**:
   - Title: Category name + " - " + Site name
   - Description: Category description
   - Canonical: Category URL

4. **Article Pages**:
   - Title: Article meta_title or judul
   - Description: Article meta_description or excerpt
   - Canonical: Article URL
   - Image: Article featured image

**Open Graph Tags**:
```html
<meta property="og:title" content="{{ $meta['title'] }}">
<meta property="og:description" content="{{ $meta['description'] }}">
<meta property="og:url" content="{{ $meta['canonical'] }}">
<meta property="og:type" content="website">
<meta property="og:image" content="{{ $meta['image'] ?? asset('images/og-default.jpg') }}">
<meta property="og:site_name" content="{{ setting('site_name') }}">
```

**Twitter Card Tags**:
```html
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $meta['title'] }}">
<meta name="twitter:description" content="{{ $meta['description'] }}">
<meta name="twitter:image" content="{{ $meta['image'] ?? asset('images/twitter-default.jpg') }}">
```

### Structured Data Implementation

**Calculator Page Structured Data**:
```json
{
  "@context": "https://schema.org",
  "@type": "WebApplication",
  "name": "{{ $calculator->nama }}",
  "description": "{{ $calculator->deskripsi_singkat }}",
  "url": "{{ route('kalkulator.show', $calculator->slug) }}",
  "applicationCategory": "FinanceApplication",
  "operatingSystem": "Web Browser",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "IDR"
  }
}
```

**FAQ Structured Data** (for calculator pages with FAQ):
```json
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Bagaimana cara menghitung KPR?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Untuk menghitung KPR, Anda perlu..."
      }
    }
  ]
}
```

**Breadcrumb Structured Data**:
```json
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "{{ url('/') }}"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "{{ $category->nama }}",
      "item": "{{ route('kategori.show', $category->slug) }}"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "{{ $calculator->nama }}"
    }
  ]
}
```

### XML Sitemap Structure

**Sitemap Generation**:
```xml
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Homepage -->
    <url>
        <loc>{{ url('/') }}</loc>
        <lastmod>{{ now()->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    
    <!-- Categories -->
    @foreach($categories as $category)
    <url>
        <loc>{{ route('kategori.show', $category->slug) }}</loc>
        <lastmod>{{ $category->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach
    
    <!-- Calculators -->
    @foreach($calculators as $calculator)
    <url>
        <loc>{{ route('kalkulator.show', $calculator->slug) }}</loc>
        <lastmod>{{ $calculator->updated_at->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>
    @endforeach
    
    <!-- Articles -->
    @foreach($articles as $article)
    <url>
        <loc>{{ route('artikel.show', $article->slug) }}</loc>
        <lastmod>{{ $article->updated_at->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    @endforeach
    
    <!-- Static Pages -->
    @foreach($pages as $page)
    <url>
        <loc>{{ route('halaman.show', $page->slug) }}</loc>
        <lastmod>{{ $page->updated_at->toAtomString() }}</lastmod>
        <changefreq>yearly</changefreq>
        <priority>0.5</priority>
    </url>
    @endforeach
</urlset>
```

**Sitemap Caching**:
- Cache sitemap for 24 hours
- Regenerate on content changes
- Submit to Google Search Console

### Robots.txt Configuration

```
User-agent: *
Allow: /
Disallow: /admin/
Disallow: /admin/*
Disallow: /api/
Disallow: /*.pdf$
Disallow: /*.xlsx$

Sitemap: {{ url('/sitemap.xml') }}
```


## Frontend Architecture

### Hotwire Turbo Integration

**Turbo Drive** (automatic page navigation):
```html
<!-- In layout head -->
<script type="module">
    import { Turbo } from '@hotwired/turbo-rails'
    Turbo.session.drive = true
</script>
```

**Turbo Frames** (partial page updates):
```html
<!-- Calculator result section -->
<turbo-frame id="calculator-result">
    @if(isset($result))
        <div class="result-container">
            <!-- Result content -->
        </div>
    @endif
</turbo-frame>
```

**Turbo Streams** (real-time updates):
```php
// Controller response
return response()->turboStream([
    turbo_stream()->replace('calculator-result', view('partials.result', compact('result')))
]);
```

**Progress Indicators**:
```javascript
// Show loading indicator during Turbo navigation
document.addEventListener('turbo:before-fetch-request', () => {
    document.getElementById('loading-indicator').classList.remove('hidden');
});

document.addEventListener('turbo:render', () => {
    document.getElementById('loading-indicator').classList.add('hidden');
});
```

### Alpine.js Components

**Calculator Form Component**:
```html
<div x-data="calculatorForm()">
    <form @submit.prevent="calculate">
        <!-- Dynamic form fields -->
        <template x-for="field in schema.fields" :key="field.name">
            <div class="form-group">
                <label x-text="field.label"></label>
                <input 
                    :type="field.type"
                    :name="field.name"
                    x-model="formData[field.name]"
                    :step="field.step"
                    :min="field.min"
                    :max="field.max"
                >
            </div>
        </template>
        
        <button type="submit" :disabled="loading">
            <span x-show="!loading">Hitung</span>
            <span x-show="loading">Menghitung...</span>
        </button>
    </form>
</div>

<script>
function calculatorForm() {
    return {
        formData: {},
        loading: false,
        schema: @json($calculator->schema_input),
        
        calculate() {
            this.loading = true;
            // Form submission handled by Turbo
        }
    }
}
</script>
```

**Admin Dashboard Chart Component**:
```html
<div x-data="dashboardChart()" x-init="initChart()">
    <div id="visitor-chart"></div>
</div>

<script>
function dashboardChart() {
    return {
        chart: null,
        
        initChart() {
            const options = {
                series: [{
                    name: 'Pengunjung',
                    data: @json($visitorData)
                }],
                chart: {
                    type: 'line',
                    height: 350
                },
                xaxis: {
                    categories: @json($dates)
                }
            };
            
            this.chart = new ApexCharts(
                document.querySelector("#visitor-chart"),
                options
            );
            this.chart.render();
        }
    }
}
</script>
```

### TailwindCSS Configuration

**tailwind.config.js**:
```javascript
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    50: '#f0f9ff',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                },
            },
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
}
```

**Custom CSS Classes**:
```css
/* resources/css/app.css */
@tailwind base;
@tailwind components;
@tailwind utilities;

@layer components {
    .btn-primary {
        @apply bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2 px-4 rounded-lg transition;
    }
    
    .card {
        @apply bg-white rounded-lg shadow-md p-6;
    }
    
    .form-input {
        @apply border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring focus:ring-primary-200;
    }
}
```

### Responsive Design Breakpoints

**Mobile-First Approach**:
- `sm`: 640px (small tablets)
- `md`: 768px (tablets)
- `lg`: 1024px (laptops)
- `xl`: 1280px (desktops)
- `2xl`: 1536px (large desktops)

**Layout Examples**:
```html
<!-- Responsive grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Calculator cards -->
</div>

<!-- Responsive navigation -->
<nav class="hidden md:flex space-x-4">
    <!-- Desktop menu -->
</nav>
<button class="md:hidden" @click="mobileMenuOpen = !mobileMenuOpen">
    <!-- Mobile menu toggle -->
</button>
```


## Calculator Service Implementation Details

### KPR Calculator Service

**Purpose**: Calculate home loan (KPR) installments with amortization schedule

**Input Parameters**:
- `harga_rumah` (float): Property price
- `dp_persen` (float): Down payment percentage (0-100)
- `tenor_tahun` (int): Loan term in years
- `bunga_persen` (float): Annual interest rate percentage

**Calculation Logic**:
```php
class KprService implements CalculatorServiceInterface
{
    public function calculate(array $input): array
    {
        $hargaRumah = $input['harga_rumah'];
        $dpPersen = $input['dp_persen'];
        $tenorTahun = $input['tenor_tahun'];
        $bungaPersen = $input['bunga_persen'];
        
        // Calculate loan amount
        $dp = $hargaRumah * ($dpPersen / 100);
        $pinjaman = $hargaRumah - $dp;
        
        // Calculate monthly payment
        $bungaBulanan = $bungaPersen / 100 / 12;
        $tenorBulan = $tenorTahun * 12;
        
        $cicilan = $pinjaman * 
            ($bungaBulanan * pow(1 + $bungaBulanan, $tenorBulan)) /
            (pow(1 + $bungaBulanan, $tenorBulan) - 1);
        
        // Generate amortization schedule
        $jadwal = $this->generateAmortizationSchedule(
            $pinjaman, $cicilan, $bungaBulanan, $tenorBulan
        );
        
        $totalBayar = $cicilan * $tenorBulan;
        $totalBunga = $totalBayar - $pinjaman;
        
        return [
            'harga_rumah' => $hargaRumah,
            'dp' => $dp,
            'pinjaman' => $pinjaman,
            'cicilan_bulanan' => $cicilan,
            'total_bayar' => $totalBayar,
            'total_bunga' => $totalBunga,
            'jadwal_angsuran' => $jadwal,
        ];
    }
    
    private function generateAmortizationSchedule(
        float $pinjaman, 
        float $cicilan, 
        float $bungaBulanan, 
        int $tenorBulan
    ): array {
        $jadwal = [];
        $sisaPinjaman = $pinjaman;
        
        for ($bulan = 1; $bulan <= $tenorBulan; $bulan++) {
            $bungaBulanIni = $sisaPinjaman * $bungaBulanan;
            $pokokBulanIni = $cicilan - $bungaBulanIni;
            $sisaPinjaman -= $pokokBulanIni;
            
            $jadwal[] = [
                'bulan' => $bulan,
                'cicilan' => $cicilan,
                'pokok' => $pokokBulanIni,
                'bunga' => $bungaBulanIni,
                'sisa' => max(0, $sisaPinjaman),
            ];
        }
        
        return $jadwal;
    }
    
    public function formatResult(array $result): array
    {
        return [
            'harga_rumah' => formatRupiah($result['harga_rumah']),
            'dp' => formatRupiah($result['dp']),
            'pinjaman' => formatRupiah($result['pinjaman']),
            'cicilan_bulanan' => formatRupiah($result['cicilan_bulanan']),
            'total_bayar' => formatRupiah($result['total_bayar']),
            'total_bunga' => formatRupiah($result['total_bunga']),
        ];
    }
}
```

### BMI Calculator Service

**Purpose**: Calculate Body Mass Index and health category

**Input Parameters**:
- `berat_badan` (float): Weight in kilograms
- `tinggi_badan` (float): Height in centimeters

**Calculation Logic**:
```php
class BmiService implements CalculatorServiceInterface
{
    public function calculate(array $input): array
    {
        $beratBadan = $input['berat_badan'];
        $tinggiBadan = $input['tinggi_badan'] / 100; // Convert to meters
        
        $bmi = $beratBadan / ($tinggiBadan * $tinggiBadan);
        
        $kategori = $this->determineCategory($bmi);
        $beratIdeal = $this->calculateIdealWeight($tinggiBadan);
        $selisihBerat = $beratBadan - $beratIdeal;
        
        return [
            'bmi' => round($bmi, 2),
            'kategori' => $kategori['nama'],
            'deskripsi' => $kategori['deskripsi'],
            'warna' => $kategori['warna'],
            'berat_ideal' => $beratIdeal,
            'selisih_berat' => $selisihBerat,
            'rekomendasi' => $this->getRecommendation($kategori['nama'], $selisihBerat),
        ];
    }
    
    private function determineCategory(float $bmi): array
    {
        if ($bmi < 18.5) {
            return [
                'nama' => 'Kurus',
                'deskripsi' => 'Berat badan kurang',
                'warna' => 'blue',
            ];
        } elseif ($bmi < 25) {
            return [
                'nama' => 'Normal',
                'deskripsi' => 'Berat badan ideal',
                'warna' => 'green',
            ];
        } elseif ($bmi < 30) {
            return [
                'nama' => 'Gemuk',
                'deskripsi' => 'Berat badan berlebih',
                'warna' => 'yellow',
            ];
        } else {
            return [
                'nama' => 'Obesitas',
                'deskripsi' => 'Berat badan sangat berlebih',
                'warna' => 'red',
            ];
        }
    }
    
    private function calculateIdealWeight(float $tinggiMeter): float
    {
        // Using Broca formula
        $tinggiBadan = $tinggiMeter * 100;
        return ($tinggiBadan - 100) - (($tinggiBadan - 100) * 0.1);
    }
}
```

### Zakat Calculator Service

**Purpose**: Calculate Islamic zakat obligations

**Types**:
- Zakat Mal (wealth)
- Zakat Penghasilan (income)
- Zakat Fitrah (Ramadan)

**Calculation Logic**:
```php
class ZakatService implements CalculatorServiceInterface
{
    private const NISAB_EMAS = 85; // grams
    private const HARGA_EMAS_PER_GRAM = 1000000; // IDR (should be updated regularly)
    private const ZAKAT_RATE = 0.025; // 2.5%
    
    public function calculateZakatMal(array $input): array
    {
        $totalHarta = $input['total_harta'];
        $nisab = self::NISAB_EMAS * self::HARGA_EMAS_PER_GRAM;
        
        $wajiZakat = $totalHarta >= $nisab;
        $zakatDibayar = $wajiZakat ? $totalHarta * self::ZAKAT_RATE : 0;
        
        return [
            'total_harta' => $totalHarta,
            'nisab' => $nisab,
            'wajib_zakat' => $wajiZakat,
            'zakat_dibayar' => $zakatDibayar,
            'keterangan' => $wajiZakat 
                ? 'Anda wajib membayar zakat' 
                : 'Harta belum mencapai nisab',
        ];
    }
    
    public function calculateZakatPenghasilan(array $input): array
    {
        $penghasilanBulanan = $input['penghasilan_bulanan'];
        $penghasilanTahunan = $penghasilanBulanan * 12;
        $nisab = self::NISAB_EMAS * self::HARGA_EMAS_PER_GRAM;
        
        $wajiZakat = $penghasilanTahunan >= $nisab;
        $zakatPerBulan = $wajiZakat ? $penghasilanBulanan * self::ZAKAT_RATE : 0;
        $zakatPerTahun = $zakatPerBulan * 12;
        
        return [
            'penghasilan_bulanan' => $penghasilanBulanan,
            'penghasilan_tahunan' => $penghasilanTahunan,
            'nisab' => $nisab,
            'wajib_zakat' => $wajiZakat,
            'zakat_per_bulan' => $zakatPerBulan,
            'zakat_per_tahun' => $zakatPerTahun,
        ];
    }
}
```


## Export Implementation Details

### PDF Export Service

**Purpose**: Generate PDF documents from calculation results

**Implementation**:
```php
use Barryvdh\DomPDF\Facade\Pdf;

class PdfExportService implements ExportServiceInterface
{
    public function exportPdf(array $data, string $template): string
    {
        // Load view with data
        $pdf = Pdf::loadView("exports.pdf.{$template}", $data);
        
        // Configure PDF
        $pdf->setPaper('a4', 'portrait');
        $pdf->setOption('margin-top', 10);
        $pdf->setOption('margin-bottom', 10);
        
        // Generate filename
        $filename = $this->generateFilename($template);
        $path = storage_path("app/exports/{$filename}");
        
        // Save PDF
        $pdf->save($path);
        
        // Schedule cleanup after 1 hour
        $this->scheduleCleanup($path);
        
        return $path;
    }
    
    private function generateFilename(string $template): string
    {
        return sprintf(
            '%s_%s.pdf',
            $template,
            now()->format('YmdHis')
        );
    }
    
    private function scheduleCleanup(string $path): void
    {
        // Delete file after 1 hour
        dispatch(function () use ($path) {
            if (file_exists($path)) {
                unlink($path);
            }
        })->delay(now()->addHour());
    }
}
```

**PDF Template Example** (KPR Result):
```blade
{{-- resources/views/exports/pdf/kpr-result.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Perhitungan KPR</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .result-table { width: 100%; border-collapse: collapse; }
        .result-table th, .result-table td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left; 
        }
        .result-table th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Hasil Perhitungan KPR</h1>
        <p>{{ now()->format('d F Y') }}</p>
    </div>
    
    <table class="result-table">
        <tr>
            <th>Harga Rumah</th>
            <td>{{ formatRupiah($result['harga_rumah']) }}</td>
        </tr>
        <tr>
            <th>Down Payment</th>
            <td>{{ formatRupiah($result['dp']) }}</td>
        </tr>
        <tr>
            <th>Pinjaman</th>
            <td>{{ formatRupiah($result['pinjaman']) }}</td>
        </tr>
        <tr>
            <th>Cicilan Bulanan</th>
            <td><strong>{{ formatRupiah($result['cicilan_bulanan']) }}</strong></td>
        </tr>
        <tr>
            <th>Total Bunga</th>
            <td>{{ formatRupiah($result['total_bunga']) }}</td>
        </tr>
        <tr>
            <th>Total Bayar</th>
            <td>{{ formatRupiah($result['total_bayar']) }}</td>
        </tr>
    </table>
    
    <h2>Jadwal Angsuran</h2>
    <table class="result-table">
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Cicilan</th>
                <th>Pokok</th>
                <th>Bunga</th>
                <th>Sisa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($result['jadwal_angsuran'] as $row)
            <tr>
                <td>{{ $row['bulan'] }}</td>
                <td>{{ formatRupiah($row['cicilan']) }}</td>
                <td>{{ formatRupiah($row['pokok']) }}</td>
                <td>{{ formatRupiah($row['bunga']) }}</td>
                <td>{{ formatRupiah($row['sisa']) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="margin-top: 30px; font-size: 12px; color: #666;">
        <p>Dokumen ini dibuat oleh {{ setting('site_name') }}</p>
        <p>{{ url('/') }}</p>
    </div>
</body>
</html>
```

### Excel Export Service

**Purpose**: Generate Excel spreadsheets from calculation results

**Implementation**:
```php
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExcelExportService implements ExportServiceInterface
{
    public function exportExcel(array $data, string $filename): string
    {
        $export = new class($data) implements FromArray, WithHeadings, WithStyles {
            private $data;
            
            public function __construct(array $data)
            {
                $this->data = $data;
            }
            
            public function array(): array
            {
                return $this->data['rows'];
            }
            
            public function headings(): array
            {
                return $this->data['headings'];
            }
            
            public function styles(Worksheet $sheet)
            {
                return [
                    1 => ['font' => ['bold' => true]],
                ];
            }
        };
        
        $filename = $this->generateFilename($filename);
        $path = storage_path("app/exports/{$filename}");
        
        Excel::store($export, "exports/{$filename}");
        
        // Schedule cleanup
        $this->scheduleCleanup($path);
        
        return $path;
    }
    
    private function generateFilename(string $base): string
    {
        return sprintf(
            '%s_%s.xlsx',
            $base,
            now()->format('YmdHis')
        );
    }
}
```

**Excel Data Preparation** (KPR Result):
```php
class KalkulatorController extends Controller
{
    public function exportExcel(Kalkulator $calculator, Request $request)
    {
        $result = $request->input('result');
        
        // Prepare data for Excel
        $data = [
            'headings' => ['Bulan', 'Cicilan', 'Pokok', 'Bunga', 'Sisa Pinjaman'],
            'rows' => []
        ];
        
        foreach ($result['jadwal_angsuran'] as $row) {
            $data['rows'][] = [
                $row['bulan'],
                $row['cicilan'],
                $row['pokok'],
                $row['bunga'],
                $row['sisa'],
            ];
        }
        
        $service = new ExcelExportService();
        $path = $service->exportExcel($data, 'kpr-result');
        
        return response()->download($path)->deleteFileAfterSend();
    }
}
```


## Route Structure

### Public Routes

```php
// routes/web.php

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Search
Route::get('/cari', [SearchController::class, 'index'])->name('search');

// Categories
Route::get('/kategori/{kategori:slug}', [KategoriController::class, 'show'])
    ->name('kategori.show');

// Calculators
Route::prefix('kalkulator')->name('kalkulator.')->group(function () {
    Route::get('/{kalkulator:slug}', [KalkulatorController::class, 'show'])
        ->name('show')
        ->middleware('calculator.active');
    
    Route::post('/{kalkulator:slug}/calculate', [KalkulatorController::class, 'calculate'])
        ->name('calculate');
    
    Route::post('/{kalkulator:slug}/export/pdf', [KalkulatorController::class, 'exportPdf'])
        ->name('export.pdf');
    
    Route::post('/{kalkulator:slug}/export/excel', [KalkulatorController::class, 'exportExcel'])
        ->name('export.excel');
});

// Articles
Route::prefix('artikel')->name('artikel.')->group(function () {
    Route::get('/', [ArtikelController::class, 'index'])->name('index');
    Route::get('/{artikel:slug}', [ArtikelController::class, 'show'])
        ->name('show')
        ->middleware('article.published');
});

// Static Pages
Route::get('/{halaman:slug}', [HalamanController::class, 'show'])
    ->name('halaman.show');

// SEO Routes
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');
```

### Admin Routes

```php
// routes/web.php

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])
        ->name('login')
        ->middleware('guest');
    
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('login.post');
    
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('logout');
});

// Admin Panel (Protected)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Categories
    Route::resource('kategori', Admin\KategoriController::class);
    
    // Calculators
    Route::resource('kalkulator', Admin\KalkulatorController::class);
    
    // Articles
    Route::resource('artikel', Admin\ArtikelController::class);
    
    // Static Pages
    Route::resource('halaman', Admin\HalamanController::class);
    
    // Settings
    Route::get('pengaturan', [Admin\PengaturanController::class, 'index'])
        ->name('pengaturan.index');
    Route::post('pengaturan', [Admin\PengaturanController::class, 'update'])
        ->name('pengaturan.update');
    
    // Ad Slots
    Route::resource('slot-iklan', Admin\SlotIklanController::class);
});
```

## Development Workflow

### Initial Setup

```bash
# 1. Clone repository
git clone <repository-url>
cd hitungin

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Configure database in .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=hitungin
# DB_USERNAME=root
# DB_PASSWORD=

# 7. Run migrations
php artisan migrate

# 8. Seed database
php artisan db:seed

# 9. Create storage link
php artisan storage:link

# 10. Build frontend assets
npm run dev

# 11. Start development server
php artisan serve
```

### Development Commands

```bash
# Run tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage

# Code formatting
./vendor/bin/pint

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Generate IDE helper files
php artisan ide-helper:generate
php artisan ide-helper:models
php artisan ide-helper:meta
```

### Git Workflow

**Branch Strategy**:
- `main`: Production-ready code
- `develop`: Development branch
- `feature/*`: Feature branches
- `bugfix/*`: Bug fix branches
- `hotfix/*`: Production hotfix branches

**Commit Convention**:
```
feat: Add KPR calculator service
fix: Fix BMI calculation rounding
docs: Update README with setup instructions
style: Format code with Pint
refactor: Extract meta tag generation to service
test: Add tests for zakat calculator
chore: Update dependencies
```


## Migration Strategy

### Database Migration Files

**Migration Naming Convention**:
- `YYYY_MM_DD_HHMMSS_create_table_name_table.php`
- Descriptive names for clarity
- Chronological order for dependencies

**Migration Order**:
1. `create_users_table` (Laravel default, modify if needed)
2. `create_kategori_kalkulator_table`
3. `create_kalkulator_table` (depends on kategori_kalkulator)
4. `create_artikel_table`
5. `create_halaman_table`
6. `create_pengaturan_table`
7. `create_slot_iklan_table`
8. `create_cache_table` (Laravel default)
9. `create_sessions_table` (Laravel default)
10. `create_jobs_table` (Laravel default)

**Example Migration** (kalkulator table):
```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kalkulator', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')
                ->constrained('kategori_kalkulator')
                ->onDelete('restrict');
            $table->string('nama', 150);
            $table->string('slug', 150)->unique();
            $table->string('deskripsi_singkat', 300);
            $table->text('deskripsi');
            $table->json('schema_input');
            $table->string('meta_title', 60)->nullable();
            $table->string('meta_description', 160)->nullable();
            $table->boolean('unggulan')->default(false);
            $table->boolean('aktif')->default(false);
            $table->integer('urutan')->default(0);
            $table->timestamps();
            
            // Indexes
            $table->index('kategori_id');
            $table->index('aktif');
            $table->index('unggulan');
            $table->index('urutan');
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('kalkulator');
    }
};
```

### Rollback Strategy

**Safe Rollback**:
- Always test migrations in development first
- Backup database before running migrations in production
- Use transactions where possible
- Test rollback in staging environment

**Rollback Commands**:
```bash
# Rollback last migration
php artisan migrate:rollback

# Rollback last N migrations
php artisan migrate:rollback --step=5

# Rollback all migrations
php artisan migrate:reset

# Rollback and re-run all migrations
php artisan migrate:refresh

# Rollback, re-run, and seed
php artisan migrate:refresh --seed
```

## Maintenance and Operations

### Regular Maintenance Tasks

**Daily**:
- Monitor error logs
- Check application performance
- Review visitor statistics
- Monitor disk space

**Weekly**:
- Review and update calculator data (e.g., gold price for zakat)
- Check for broken links
- Review SEO performance
- Update content (articles)

**Monthly**:
- Database backup verification
- Security updates
- Performance optimization review
- Content audit

**Quarterly**:
- Dependency updates
- Security audit
- Performance testing
- User feedback review

### Backup Strategy

**Database Backups**:
- Daily automated backups
- Retain 30 days of daily backups
- Weekly backups retained for 3 months
- Monthly backups retained for 1 year

**File Backups**:
- Daily backup of uploaded files
- Backup storage directory
- Backup .env file (encrypted)

**Backup Commands**:
```bash
# Manual database backup
php artisan backup:run --only-db

# Full backup (database + files)
php artisan backup:run

# List backups
php artisan backup:list

# Clean old backups
php artisan backup:clean
```

### Monitoring Checklist

**Application Health**:
- [ ] Application is accessible
- [ ] Database connection is working
- [ ] File storage is accessible
- [ ] Cache is functioning
- [ ] Queue workers are running (if applicable)

**Performance Metrics**:
- [ ] Average response time < 2 seconds
- [ ] Database query time < 500ms
- [ ] Memory usage < 80%
- [ ] CPU usage < 70%
- [ ] Disk space > 20% free

**Security Checks**:
- [ ] SSL certificate is valid
- [ ] No security vulnerabilities in dependencies
- [ ] Admin panel is accessible only via HTTPS
- [ ] Login attempts are being throttled
- [ ] Error messages don't expose sensitive information

**SEO Health**:
- [ ] Sitemap is up to date
- [ ] Robots.txt is accessible
- [ ] Meta tags are present on all pages
- [ ] Structured data is valid
- [ ] No broken links


## Future Enhancements

### Phase 2 Features (Post-Launch)

**User Accounts**:
- User registration and login
- Save calculation history
- Favorite calculators
- Personal dashboard

**Advanced Analytics**:
- Detailed visitor analytics
- Calculator usage heatmaps
- Conversion tracking
- A/B testing framework

**API Development**:
- RESTful API for calculators
- API authentication (OAuth2)
- Rate limiting
- API documentation (Swagger/OpenAPI)

**Mobile App**:
- React Native mobile app
- Offline calculator functionality
- Push notifications
- App-specific features

**Advanced Calculators**:
- Investment calculators
- Retirement planning
- Tax calculators
- Business calculators

**Social Features**:
- Share calculations on social media
- Calculator reviews and ratings
- User comments and discussions
- Calculator recommendations

**Internationalization**:
- Multi-language support
- Currency conversion
- Regional calculator variations
- Localized content

### Technical Debt Management

**Code Quality**:
- Regular refactoring sessions
- Code review process
- Static analysis integration
- Technical debt tracking

**Performance Optimization**:
- Database query optimization
- Implement Redis for caching
- CDN integration
- Image optimization pipeline

**Testing Improvements**:
- Increase test coverage to 90%
- Add browser tests with Dusk
- Performance testing suite
- Load testing

**Documentation**:
- API documentation
- Developer onboarding guide
- Architecture decision records
- Runbook for operations

## Conclusion

This design document provides a comprehensive blueprint for building the Hitungin.my.id calculator platform. The architecture emphasizes:

1. **Separation of Concerns**: Clear separation between presentation, business logic, and data layers
2. **Scalability**: Database optimization, caching strategies, and performance considerations
3. **Maintainability**: Clean code structure, comprehensive testing, and documentation
4. **SEO Optimization**: Meta tags, structured data, sitemap, and content strategy
5. **Security**: Input validation, authentication, authorization, and secure coding practices
6. **User Experience**: Mobile-first design, fast performance, and intuitive navigation

The implementation should follow Laravel best practices and maintain code quality through testing, code reviews, and continuous integration. Regular monitoring and maintenance will ensure the platform remains performant, secure, and valuable to users.

### Key Success Metrics

**Technical Metrics**:
- Page load time < 2 seconds
- Test coverage > 80%
- Zero critical security vulnerabilities
- 99.9% uptime

**Business Metrics**:
- Organic traffic growth
- Calculator usage rate
- User engagement time
- Ad revenue per visitor

**SEO Metrics**:
- Search engine rankings for target keywords
- Organic traffic percentage
- Backlink quality and quantity
- Domain authority growth

### Next Steps

1. Review and approve this design document
2. Set up development environment
3. Create initial database migrations
4. Implement core models and relationships
5. Build admin authentication system
6. Develop admin CRUD interfaces
7. Implement calculator services
8. Build public-facing pages
9. Implement SEO features
10. Add export functionality
11. Comprehensive testing
12. Staging deployment
13. Production deployment
14. Monitor and iterate

