<x-admin-layout>
    <x-slot name="title">Kategori Kalkulator</x-slot>
    <x-slot name="pretitle">Manajemen</x-slot>

    <x-slot name="actions">
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
            <i class="ti ti-plus icon"></i>
            Tambah Kategori
        </a>
    </x-slot>

    <x-admin.card :noPadding="true">
        <!-- Search and Filter -->
        <div class="card-header">
            <form method="GET" action="{{ route('admin.kategori.index') }}" class="w-100">
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari kategori..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="sort_by" class="form-select" onchange="this.form.submit()">
                            <option value="urutan" {{ request('sort_by') == 'urutan' ? 'selected' : '' }}>Urutkan: Urutan</option>
                            <option value="nama" {{ request('sort_by') == 'nama' ? 'selected' : '' }}>Urutkan: Nama</option>
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Urutkan: Tanggal</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="sort_order" class="form-select" onchange="this.form.submit()">
                            <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>A-Z / Terkecil</option>
                            <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Z-A / Terbesar</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <!-- Table -->
        <x-admin.table :data="$kategori" :headers="['#', 'Nama', 'Slug', 'Icon', 'Jumlah Kalkulator', 'Urutan', 'Status', 'Aksi']">
            @forelse($kategori as $item)
            <tr>
                <td>{{ $loop->iteration + ($kategori->currentPage() - 1) * $kategori->perPage() }}</td>
                <td>
                    <div class="font-weight-medium">{{ $item->nama }}</div>
                    @if($item->deskripsi)
                    <div class="text-secondary small">{{ Str::limit($item->deskripsi, 50) }}</div>
                    @endif
                </td>
                <td><code>{{ $item->slug }}</code></td>
                <td>
                    @if($item->icon)
                    <i class="ti ti-{{ $item->icon }} icon"></i> {{ $item->icon }}
                    @else
                    <span class="text-secondary">-</span>
                    @endif
                </td>
                <td>
                    <span class="badge bg-blue-lt">{{ $item->kalkulator_count }} kalkulator</span>
                </td>
                <td>{{ $item->urutan }}</td>
                <td>
                    @if($item->aktif)
                    <span class="badge bg-green">Aktif</span>
                    @else
                    <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <div class="btn-group">
                        <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-sm btn-primary">
                            <i class="ti ti-edit icon"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.kategori.destroy', $item) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="ti ti-trash icon"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-secondary py-4">
                    <i class="ti ti-folder-off icon mb-2" style="font-size: 3rem;"></i>
                    <div>Tidak ada data kategori</div>
                </td>
            </tr>
            @endforelse
        </x-admin.table>
    </x-admin.card>
</x-admin-layout>
