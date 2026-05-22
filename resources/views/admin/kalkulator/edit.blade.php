<x-admin-layout>
    <x-slot name="title">Edit Kalkulator</x-slot>
    <x-slot name="pretitle">Kalkulator</x-slot>

    <x-slot name="breadcrumbs">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.kalkulator.index') }}">Kalkulator</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </x-slot>

    <form method="POST" action="{{ route('admin.kalkulator.update', $kalkulator) }}">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-lg-8">
                <x-admin.card title="Informasi Dasar">
                    <x-admin.form.select
                        label="Kategori"
                        name="kategori_id"
                        :value="$kalkulator->kategori_id"
                        :options="$kategori->pluck('nama', 'id')->toArray()"
                        :required="true"
                        placeholder="Pilih kategori..."
                    />

                    <x-admin.form.input
                        label="Nama Kalkulator"
                        name="nama"
                        :value="$kalkulator->nama"
                        placeholder="Contoh: Kalkulator KPR"
                        :required="true"
                    />

                    <x-admin.form.input
                        label="Slug"
                        name="slug"
                        :value="$kalkulator->slug"
                        placeholder="Contoh: kalkulator-kpr"
                        help="Kosongkan untuk generate otomatis dari nama."
                    />

                    <x-admin.form.textarea
                        label="Deskripsi Singkat"
                        name="deskripsi_singkat"
                        :value="$kalkulator->deskripsi_singkat"
                        placeholder="Deskripsi singkat untuk preview (max 300 karakter)"
                        :rows="2"
                        :required="true"
                    />

                    <x-admin.form.textarea
                        label="Deskripsi Lengkap"
                        name="deskripsi"
                        :value="$kalkulator->deskripsi"
                        placeholder="Deskripsi lengkap kalkulator (mendukung HTML)"
                        :rows="5"
                        :required="true"
                    />
                </x-admin.card>

                <x-admin.card title="Schema Input (JSON)" class="mt-3">
                    <x-admin.form.textarea
                        label="Schema Input"
                        name="schema_input"
                        :value="json_encode($kalkulator->schema_input, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)"
                        placeholder='[{"name":"field_name","label":"Field Label","type":"number","required":true}]'
                        :rows="10"
                        :required="true"
                        help="Format JSON untuk mendefinisikan input fields kalkulator"
                    />

                    <div class="alert alert-info">
                        <h4 class="alert-title">Format Schema Input</h4>
                        <p class="mb-0">Contoh schema:</p>
                        <pre class="mt-2 mb-0"><code>[
  {
    "name": "harga_rumah",
    "label": "Harga Rumah",
    "type": "number",
    "placeholder": "Contoh: 500000000",
    "required": true,
    "min": 10000000,
    "max": 10000000000,
    "step": 1000000
  }
]</code></pre>
                    </div>
                </x-admin.card>

                <x-admin.card title="SEO" class="mt-3">
                    <x-admin.form.input
                        label="Meta Title"
                        name="meta_title"
                        :value="$kalkulator->meta_title"
                        placeholder="Kosongkan untuk generate otomatis"
                        help="Maksimal 60 karakter"
                    />

                    <x-admin.form.textarea
                        label="Meta Description"
                        name="meta_description"
                        :value="$kalkulator->meta_description"
                        placeholder="Kosongkan untuk generate otomatis"
                        :rows="2"
                        help="Maksimal 160 karakter"
                    />
                </x-admin.card>
            </div>

            <div class="col-lg-4">
                <x-admin.card title="Informasi">
                    <div class="text-secondary small">
                        <p><strong>Dibuat:</strong> {{ $kalkulator->created_at->format('d M Y H:i') }}</p>
                        <p><strong>Diperbarui:</strong> {{ $kalkulator->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </x-admin.card>

                <x-admin.card title="Pengaturan" class="mt-3">
                    <x-admin.form.input
                        label="Urutan"
                        name="urutan"
                        type="number"
                        :value="$kalkulator->urutan"
                        :required="true"
                        help="Urutan tampilan (semakin kecil semakin di atas)"
                    />

                    <x-admin.form.checkbox
                        label="Unggulan"
                        name="unggulan"
                        :checked="$kalkulator->unggulan"
                        help="Tampilkan di halaman utama"
                    />

                    <x-admin.form.checkbox
                        label="Aktif"
                        name="aktif"
                        :checked="$kalkulator->aktif"
                        help="Kalkulator aktif akan ditampilkan di website"
                    />

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-device-floppy icon"></i>
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.kalkulator.index') }}" class="btn btn-link w-100">
                            Batal
                        </a>
                    </div>
                </x-admin.card>
            </div>
        </div>
    </form>
</x-admin-layout>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-generate slug from nama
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

        // Validate JSON schema
        const schemaInput = document.querySelector('textarea[name="schema_input"]');
        if (schemaInput) {
            schemaInput.addEventListener('blur', function() {
                try {
                    if (this.value.trim()) {
                        JSON.parse(this.value);
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                } catch (e) {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
                    alert('JSON tidak valid: ' + e.message);
                }
            });
        }
    });
</script>
@endpush
