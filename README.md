# Hitungin.my.id

Website kumpulan kalkulator online gratis dengan fokus SEO, trafik organik, dan monetisasi iklan.

## 🚀 Tech Stack

### Backend
- **Laravel 12** - PHP Framework
- **MySQL 8.0+** - Database
- **PHP 8.2+** - Programming Language

### Frontend
- **Blade Templates** - Templating Engine
- **TailwindCSS** - CSS Framework
- **Alpine.js** - JavaScript Framework
- **Hotwire Turbo** - SPA-like Navigation

### Admin Panel
- **Tabler Admin Template** - UI Framework
- **ApexCharts** - Data Visualization

### Build Tools
- **Vite** - Frontend Build Tool

## 📋 Features

### Admin Panel
- ✅ Dashboard dengan widgets dan charts
- ✅ CRUD Kategori Kalkulator
- ✅ CRUD Kalkulator dengan JSON Schema Editor
- ⏳ CRUD Artikel (Coming Soon)
- ⏳ CRUD Halaman Statis (Coming Soon)
- ⏳ Pengaturan SEO & Iklan (Coming Soon)
- ⏳ Manajemen Slot Iklan (Coming Soon)

### Kalkulator (Sample Data)
1. **Kalkulator KPR** - Hitung cicilan rumah
2. **Kalkulator BMI** - Hitung indeks massa tubuh
3. **Kalkulator Zakat Mal** - Hitung zakat harta
4. **Kalkulator Diskon** - Hitung harga setelah diskon
5. **Kalkulator Cicilan Mobil** - Hitung cicilan kendaraan
6. **Kalkulator Persentase** - Hitung persentase

## 🛠️ Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL 8.0 or higher

### Setup Steps

1. **Clone Repository**
```bash
git clone https://github.com/tupski/hitungin.git
cd hitungin
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Configuration**

Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hitungin
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run Migrations & Seeders**
```bash
php artisan migrate:fresh --seed
```

6. **Build Assets**
```bash
npm run build
# or for development
npm run dev
```

7. **Run Development Server**
```bash
php artisan serve
```

Visit: http://127.0.0.1:8000

## 🔐 Admin Access

**Admin Panel:** http://127.0.0.1:8000/admin/login

**Default Credentials:**
- Email: `admin@hitungin.my.id`
- Password: `password`

⚠️ **IMPORTANT:** Change the default password after first login!

## 📁 Project Structure

```
hitungin/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Admin/          # Admin controllers
│   │   ├── Middleware/         # Custom middleware
│   │   └── Requests/           # Form validation requests
│   ├── Models/                 # Eloquent models
│   └── Providers/
├── database/
│   ├── migrations/             # Database migrations
│   ├── seeders/                # Database seeders
│   └── factories/              # Model factories
├── resources/
│   ├── css/                    # Stylesheets
│   ├── js/                     # JavaScript files
│   └── views/
│       ├── admin/              # Admin panel views
│       └── components/         # Blade components
├── routes/
│   └── web.php                 # Web routes
└── public/                     # Public assets
```

## 🎨 Admin Components

Reusable Blade components untuk admin panel:

- `<x-admin-layout>` - Main admin layout
- `<x-admin.card>` - Card component
- `<x-admin.table>` - Data table with pagination
- `<x-admin.form.input>` - Input field
- `<x-admin.form.textarea>` - Textarea field
- `<x-admin.form.select>` - Select dropdown
- `<x-admin.form.checkbox>` - Checkbox/switch
- `<x-admin.widget>` - Dashboard widget
- `<x-admin.chart>` - ApexCharts wrapper
- `<x-admin.alert>` - Alert notification

## 📊 Database Schema

### Main Tables
- `users` - Admin users
- `kategori_kalkulator` - Calculator categories
- `kalkulator` - Calculators with JSON schema
- `artikel` - SEO articles
- `halaman` - Static pages
- `pengaturan` - Site settings
- `slot_iklan` - Ad slots

## 🔄 Development Progress

### ✅ Completed (Task 1-11)
- [x] Laravel 12 setup with dependencies
- [x] Database migrations and models
- [x] Authentication system
- [x] Database seeders with sample data
- [x] Form Request validation classes
- [x] Admin panel layout with Tabler
- [x] Reusable Blade components
- [x] Admin dashboard with charts
- [x] CRUD Kategori Kalkulator
- [x] CRUD Kalkulator

### ⏳ In Progress (Task 12-15)
- [ ] CRUD Artikel
- [ ] CRUD Halaman Statis
- [ ] Pengaturan Management
- [ ] CRUD Slot Iklan

### 📅 Upcoming (Task 16+)
- [ ] Public website frontend
- [ ] Calculator service classes
- [ ] PDF & XLSX export
- [ ] SEO optimization
- [ ] Performance optimization

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=LoginTest
```

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👥 Contributors

- **Kiro Agent** - Initial development

## 📞 Support

For support, email admin@hitungin.my.id or open an issue on GitHub.

---

**Built with ❤️ using Laravel 12**
