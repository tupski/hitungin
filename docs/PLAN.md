# PLAN.md — hitungin.my.id

## Gambaran Project
hitungin.my.id adalah website kumpulan kalkulator online gratis dengan fokus:
- SEO
- trafik organik
- monetisasi iklan
- performa cepat
- mobile friendly

Project dibangun tanpa Filament menggunakan admin panel custom.

---

# Stack Utama

## Backend
- Laravel 12
- MySQL

## Frontend Public
- Blade
- TailwindCSS
- Alpine.js ringan

## Admin Panel
- Tabler Admin Template
- ApexCharts

## Build Tools
- Vite

---

# Struktur Website

## Halaman Public
- Homepage
- Halaman kategori
- Detail kalkulator
- Artikel SEO
- Tentang
- Kontak
- Privacy Policy
- Terms
- Disclaimer

## Halaman Admin
Prefix:
`/admin`

Fitur:
- Login
- Dashboard
- CRUD kategori
- CRUD kalkulator
- CRUD artikel
- CRUD halaman
- Pengaturan SEO
- Pengaturan iklan

---

# Fitur Dashboard Admin

## Widget Statistik
- Total visitor
- Total kalkulator
- Kalkulator populer
- Total artikel
- Total kategori

## Grafik
- Visitor harian
- Penggunaan kalkulator
- Artikel populer
- CTR iklan

## Aktivitas
- Artikel terbaru
- Kalkulator terbaru
- Aktivitas admin

---

# Kalkulator Awal

## Finansial
- Kalkulator KPR
- Kalkulator cicilan mobil
- Kalkulator pinjaman
- Kalkulator bunga

## Utilitas
- Kalkulator BMI
- Kalkulator diskon
- Kalkulator persentase
- Kalkulator umur
- Kalkulator tanggal

## Islami
- Kalkulator zakat

---

# Struktur Database

## users
Admin login.

## kategori_kalkulator
- id
- nama
- slug
- deskripsi
- icon
- urutan
- aktif
- timestamps

## kalkulator
- id
- kategori_id
- nama
- slug
- deskripsi_singkat
- deskripsi
- schema_input
- meta_title
- meta_description
- unggulan
- aktif
- urutan
- timestamps

## artikel
- id
- judul
- slug
- excerpt
- konten
- gambar
- meta_title
- meta_description
- status
- published_at
- timestamps

## halaman
- id
- judul
- slug
- konten
- meta_title
- meta_description
- aktif
- timestamps

## pengaturan
- id
- key
- value
- grup
- timestamps

## slot_iklan
- id
- nama
- posisi
- kode
- aktif
- timestamps

---

# Struktur Folder
```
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
- layouts/
- components/
```
---

# Sistem Kalkulator

Setiap kalkulator memiliki:
- input field
- validasi
- logic service
- formatter hasil
- penjelasan hasil
- FAQ
- SEO metadata

## Contoh Service
- KprService
- PinjamanService
- BmiService
- DiskonService

---

# Routing

## Public
- `/`
- `/kalkulator`
- `/kalkulator/{slug}`
- `/kategori/{slug}`
- `/artikel`
- `/artikel/{slug}`

## Admin
- `/admin`
- `/admin/login`
- `/admin/kalkulator`
- `/admin/kategori`
- `/admin/artikel`
- `/admin/pengaturan`

---

# SEO Requirements

Semua halaman kalkulator wajib memiliki:
- H1 jelas
- Meta title
- Meta description
- FAQ schema
- Breadcrumb schema
- Internal linking
- Structured data
- Open Graph

---

# Monetisasi

## Posisi Iklan
- Header bawah
- Dalam artikel
- Sidebar desktop
- Bawah hasil kalkulator
- Footer

## Persiapan
- Google AdSense ready
- Lazy ads loading
- CLS friendly

---

# Tahapan Development

## Phase 1 — Setup
- Install Laravel
- Setup Tailwind
- Setup Tabler
- Setup auth admin
- Setup database

## Phase 2 — Frontend Public
- Homepage
- Listing kategori
- Listing kalkulator
- Detail kalkulator
- Artikel

## Phase 3 — Admin
- Dashboard
- CRUD kategori
- CRUD kalkulator
- CRUD artikel
- CRUD pengaturan

## Phase 4 — Logic Kalkulator
- KPR
- Cicilan
- BMI
- Diskon
- Persentase
- Zakat

## Phase 5 — SEO
- Dynamic meta
- Sitemap
- Robots
- Schema JSON-LD

## Phase 6 — Optimasi
- Caching
- Performance
- Mobile UX
- Error handling
- Security

## Phase 7 — Export Result
- Tambahkan export PDF untuk hasil kalkulator berbentuk tabel
- Tambahkan export XLSX untuk hasil kalkulator berbentuk tabel
- Buat template PDF branded
- Buat Export class XLSX
- Pastikan export menggunakan data hasil kalkulasi yang sama dengan tampilan

---

# Final Goal
Website harus:
- ringan
- SEO friendly
- mudah scale
- mudah tambah kalkulator
- mudah maintenance
- cepat di mobile
- siap monetisasi
- tanpa Filament
