<x-admin-layout>
    <x-slot name="title">Kalkulator</x-slot>
    <x-slot name="pretitle">Manajemen</x-slot>

    <x-slot name="actions">
        <a href="{{ route('admin.kalkulator.create') }}" class="btn btn-primary">
            <i class="ti ti-plus icon"></i>
            Tambah Kalkulator
        </a>
    </x-slot>

    <x-admin.card :noPadding="true">
        <!-- Search and Filter -->
        <div class="card-header">
            <form method="GET" action="{{ route('admin.kalkulator.index') }}" class="w-100">
                <div class="row g-2">
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari kalkulator..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select name="kategori_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="unggulan" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua</option>
                            <option value="ya" {{ request('unggulan') == 'ya' ? 'selected' : '' }}>Unggulan</option>
                            <option value="tidak" {{ request('unggulan') == 'tidak' ? 'selected' : '' }}>Tidak Unggulan</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="sort_by" class="form-select" onchange="this.form.submit()">
                            <option value="urutan" {{ request('sort_by') == 'urutan' ? 'selected' : '' }}>Urutan</option>
                            <option value="nama" {{ request('sort_by') == 'nama' ? 'selected' : '' }}>Nama</option>
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Tanggal</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <!-- Table -->
        <x-admin.table :data="$kalkulator" :headers="['#', 'Nama', 'Kategori', 'Slug', 'Urutan', 'Status', 'Aksi']">
            @forelse($kalkulator as $item)
            <tr>
                <td>{{ $loop->iteration + ($kalkulator->currentPage() - 1) * $kalkulator->perPage() }}</td>
                <td>
                    <div class="font-weight-medium">{{ $item->nama }}</div>
                    <div class="text-secondary small">{{ Str::limit($item->deskripsi_singkat, 60) }}</div>
                </td>
                <td>
                    <span class="badge bg-blue-lt">{{ $item->kategori->nama }}</span>
                </td>
                <td><code class="small">{{ $item->slug }}</code></td>
                <td>{{ $item->urutan }}</td>
                <td>
                    <div class="d-flex flex-column gap-1">
                        @if($item->aktif)
                        <span class="badge bg-green">Aktif</span>
                        @else
                        <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                        @if($item->unggulan)
                        <span class="badge bg-yellow">Unggulan</span>
                        @endif
                    </div>
                </td>
                <td>
                    <div class="btn-group">
                        <a href="{{ route('admin.kalkulator.edit', $item) }}" class="btn btn-sm btn-primary">
                            <i class="ti ti-edit icon"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.kalkulator.destroy', $item) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kalkulator ini?');"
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
                <td colspan="7" class="text-center text-secondary py-4">
                    <i class="ti ti-calculator-off icon mb-2" style="font-size: 3rem;"></i>
                    <div>Tidak ada data kalkulator</div>
                </td>
            </tr>
            @endforelse
        </x-admin.table>
    </x-admin.card>
</x-admin-layout>
