<x-admin-layout>
    <x-slot name="title">Tambah Kategori</x-slot>
    <x-slot name="pretitle">Kategori Kalkulator</x-slot>

    <x-slot name="breadcrumbs">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.kategori.index') }}">Kategori</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </x-slot>

    <div class="row">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('admin.kategori.store') }}">
                @csrf

                <x-admin.card title="Informasi Kategori">
                    <x-admin.form.input
                        label="Nama Kategori"
                        name="nama"
                        placeholder="Contoh: Kalkulator Finansial"
                        :required="true"
                        help="Nama kategori yang akan ditampilkan"
                    />

                    <x-admin.form.input
                        label="Slug"
                        name="slug"
                        placeholder="Contoh: kalkulator-finansial"
                        help="URL-friendly identifier. Kosongkan untuk generate otomatis dari nama."
                    />

                    <x-admin.form.textarea
                        label="Deskripsi"
                        name="deskripsi"
                        placeholder="Deskripsi singkat tentang kategori ini"
                        :rows="3"
                        help="Deskripsi kategori (opsional)"
                    />

                    <x-admin.form.input
                        label="Icon"
                        name="icon"
                        placeholder="Contoh: calculator"
                        help="Nama icon dari Tabler Icons (tanpa prefix 'ti-'). Lihat: https://tabler.io/icons"
                    />

                    <x-admin.form.input
                        label="Urutan"
                        name="urutan"
                        type="number"
                        value="0"
                        :required="true"
                        help="Urutan tampilan kategori (semakin kecil semakin di atas)"
                    />

                    <x-admin.form.checkbox
                        label="Aktif"
                        name="aktif"
                        :checked="true"
                        help="Kategori aktif akan ditampilkan di website"
                    />

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy icon"></i>
                            Simpan
                        </button>
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-link">
                            Batal
                        </a>
                    </div>
                </x-admin.card>
            </form>
        </div>

        <div class="col-lg-4">
            <x-admin.card title="Panduan">
                <div class="text-secondary small">
                    <p><strong>Nama Kategori:</strong> Nama yang akan ditampilkan di website.</p>
                    <p><strong>Slug:</strong> Digunakan untuk URL. Hanya boleh huruf kecil, angka, dan tanda hubung.</p>
                    <p><strong>Icon:</strong> Gunakan nama icon dari Tabler Icons untuk tampilan yang menarik.</p>
                    <p><strong>Urutan:</strong> Menentukan urutan tampilan kategori. Angka lebih kecil akan muncul lebih dulu.</p>
                </div>
            </x-admin.card>
        </div>
    </div>
</x-admin-layout>

@push('scripts')
<script>
    // Auto-generate slug from nama
    document.addEventListener('DOMContentLoaded', function() {
        const namaInput = document.querySelector('input[name="nama"]');
        const slugInput = document.querySelector('input[name="slug"]');

        if (namaInput && slugInput) {
            namaInput.addEventListener('input', function() {
                if (!slugInput.dataset.manuallyEdited) {
                    const slug = this.value
                        .toLowerCase()
                        .replace(/[^a-z0-9\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .replace(/-+/g, '-')
                        .trim();
                    slugInput.value = slug;
                }
            });

            slugInput.addEventListener('input', function() {
                if (this.value) {
                    this.dataset.manuallyEdited = 'true';
                }
            });
        }
    });
</script>
@endpush
