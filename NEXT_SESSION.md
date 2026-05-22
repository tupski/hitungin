# Next Session Guide - Hitungin.my.id

## 📋 Session 2 Goals

Melanjutkan implementasi admin panel dengan menyelesaikan Task 12-15:
- CRUD Artikel
- CRUD Halaman Statis  
- Pengaturan Management
- CRUD Slot Iklan

---

## 🎯 Task Checklist

### Task 12: CRUD Artikel
- [ ] Implement ArtikelController methods (index, create, store, edit, update, destroy)
- [ ] Create `resources/views/admin/artikel/index.blade.php`
- [ ] Create `resources/views/admin/artikel/create.blade.php`
- [ ] Create `resources/views/admin/artikel/edit.blade.php`
- [ ] Add image upload functionality
- [ ] Implement rich text editor (TinyMCE or similar)
- [ ] Add status filter (draft/published)
- [ ] Test all CRUD operations

### Task 13: CRUD Halaman Statis
- [ ] Implement HalamanController methods (index, create, store, edit, update, destroy)
- [ ] Create `resources/views/admin/halaman/index.blade.php`
- [ ] Create `resources/views/admin/halaman/create.blade.php`
- [ ] Create `resources/views/admin/halaman/edit.blade.php`
- [ ] Implement rich text editor
- [ ] Test all CRUD operations

### Task 14: Pengaturan Management
- [ ] Implement PengaturanController methods (index, update)
- [ ] Create `resources/views/admin/pengaturan/index.blade.php`
- [ ] Create tabbed interface (umum, seo, iklan, sosial_media)
- [ ] Implement settings caching
- [ ] Create helper function: `setting($key, $default)`
- [ ] Test settings update and retrieval

### Task 15: CRUD Slot Iklan
- [ ] Implement SlotIklanController methods (index, create, store, edit, update, destroy)
- [ ] Create `resources/views/admin/slot-iklan/index.blade.php`
- [ ] Create `resources/views/admin/slot-iklan/create.blade.php`
- [ ] Create `resources/views/admin/slot-iklan/edit.blade.php`
- [ ] Add code editor with syntax highlighting (CodeMirror or similar)
- [ ] Add position filter
- [ ] Test all CRUD operations

### Task 16: Checkpoint
- [ ] Test all admin CRUD operations
- [ ] Verify validation works correctly
- [ ] Test Turbo navigation
- [ ] Check responsive design
- [ ] Performance check

---

## 🚀 Quick Start Commands

### Start Development Server
```bash
cd d:\Projects\hitungin
php artisan serve
```

### Build Assets (Development)
```bash
npm run dev
```

### Build Assets (Production)
```bash
npm run build
```

### Run Tests
```bash
php artisan test
```

### Access Admin Panel
- URL: http://127.0.0.1:8000/admin/login
- Email: admin@hitungin.my.id
- Password: password

---

## 📁 Files to Create

### Controllers (Already Created, Need Implementation)
- `app/Http/Controllers/Admin/ArtikelController.php` ✅ Created
- `app/Http/Controllers/Admin/HalamanController.php` ✅ Created
- `app/Http/Controllers/Admin/PengaturanController.php` ✅ Created
- `app/Http/Controllers/Admin/SlotIklanController.php` ✅ Created

### Views (Need to Create)
```
resources/views/admin/
├── artikel/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
├── halaman/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
├── pengaturan/
│   └── index.blade.php
└── slot-iklan/
    ├── index.blade.php
    ├── create.blade.php
    └── edit.blade.php
```

### Routes (Need to Update)
Update `routes/web.php` to replace placeholder routes with resource routes:
```php
Route::resource('artikel', ArtikelController::class)->except(['show']);
Route::resource('halaman', HalamanController::class)->except(['show']);
Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
Route::post('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
Route::resource('slot-iklan', SlotIklanController::class)->except(['show']);
```

---

## 💡 Implementation Tips

### For ArtikelController
- Use `StoreArtikelRequest` and `UpdateArtikelRequest` for validation
- Handle image upload to `storage/app/public/artikel`
- Auto-set `published_at` when status changes to 'published'
- Use eager loading for better performance

### For HalamanController
- Similar to ArtikelController but simpler (no images, no status)
- Use `StoreHalamanRequest` and `UpdateHalamanRequest`

### For PengaturanController
- Group settings by `grup` field
- Use tabs for different setting groups
- Implement caching with `Cache::remember()`
- Create helper function in `app/helpers.php`:
```php
function setting($key, $default = null) {
    return Cache::remember("setting_{$key}", 3600, function() use ($key, $default) {
        return Pengaturan::where('key', $key)->value('value') ?? $default;
    });
}
```

### For SlotIklanController
- Use `StoreSlotIklanRequest` and `UpdateSlotIklanRequest`
- Add code editor for `kode` field (HTML/JavaScript)
- Filter by position (header, sidebar, dalam_artikel, bawah_hasil, footer)

---

## 🎨 UI Components Available

You can use these existing Blade components:

```blade
<x-admin-layout>
    <x-slot name="title">Page Title</x-slot>
    <x-slot name="pretitle">Breadcrumb</x-slot>
    <x-slot name="actions">
        <a href="#" class="btn btn-primary">Action</a>
    </x-slot>
    
    <x-admin.card title="Card Title">
        Content here
    </x-admin.card>
    
    <x-admin.table :data="$items" :headers="['Column 1', 'Column 2']">
        @foreach($items as $item)
        <tr>
            <td>{{ $item->name }}</td>
        </tr>
        @endforeach
    </x-admin.table>
    
    <x-admin.form.input label="Field Label" name="field_name" :required="true" />
    <x-admin.form.textarea label="Field Label" name="field_name" :rows="5" />
    <x-admin.form.select label="Field Label" name="field_name" :options="$options" />
    <x-admin.form.checkbox label="Field Label" name="field_name" :checked="true" />
</x-admin-layout>
```

---

## 🔍 Reference Files

Look at these files for reference:

### Controller Pattern
- `app/Http/Controllers/Admin/KategoriController.php`
- `app/Http/Controllers/Admin/KalkulatorController.php`

### View Pattern
- `resources/views/admin/kategori/index.blade.php`
- `resources/views/admin/kategori/create.blade.php`
- `resources/views/admin/kategori/edit.blade.php`
- `resources/views/admin/kalkulator/index.blade.php`
- `resources/views/admin/kalkulator/create.blade.php`
- `resources/views/admin/kalkulator/edit.blade.php`

---

## 📦 Additional Packages (If Needed)

### Rich Text Editor
```bash
npm install tinymce
# or
npm install @tinymce/tinymce-vue
```

### Code Editor
```bash
npm install codemirror
# or
npm install ace-builds
```

### Image Processing
```bash
composer require intervention/image
```

---

## ✅ Success Criteria

Session 2 is complete when:
- [ ] All 4 CRUD modules are fully functional
- [ ] All views are created and working
- [ ] Image upload works for articles
- [ ] Rich text editor works for content
- [ ] Settings can be updated and cached
- [ ] Code editor works for ad slots
- [ ] All validation works correctly
- [ ] No errors in browser console
- [ ] Responsive design works on mobile
- [ ] All routes are properly registered

---

## 🐛 Troubleshooting

### If assets are not loading:
```bash
npm run build
php artisan storage:link
```

### If database is empty:
```bash
php artisan migrate:fresh --seed
```

### If routes are not working:
```bash
php artisan route:clear
php artisan route:cache
```

### If views are not updating:
```bash
php artisan view:clear
```

---

## 📞 Quick Reference

### Admin Credentials
- Email: `admin@hitungin.my.id`
- Password: `password`

### Database Info
- Database: `hitungin`
- Tables: 9 tables
- Sample Data: 1 admin, 4 categories, 6 calculators, 5 pages, 9 settings

### Important URLs
- Admin Login: http://127.0.0.1:8000/admin/login
- Admin Dashboard: http://127.0.0.1:8000/admin/dashboard
- GitHub Repo: https://github.com/tupski/hitungin.git

---

**Ready to continue? Let's build Task 12-15! 🚀**
