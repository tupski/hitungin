<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKalkulatorRequest;
use App\Http\Requests\UpdateKalkulatorRequest;
use App\Models\Kalkulator;
use App\Models\KategoriKalkulator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KalkulatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kalkulator::with('kategori');

        // Category filter
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Status filter
        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('aktif', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('aktif', false);
            }
        }

        // Unggulan filter
        if ($request->filled('unggulan')) {
            $query->where('unggulan', $request->unggulan === 'ya');
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('deskripsi_singkat', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'urutan');
        $sortOrder = $request->get('sort_order', 'asc');

        if (in_array($sortBy, ['nama', 'urutan', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('urutan', 'asc');
        }

        $kalkulator = $query->paginate(20)->withQueryString();
        $kategori = KategoriKalkulator::orderBy('nama')->get();

        return view('admin.kalkulator.index', compact('kalkulator', 'kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = KategoriKalkulator::where('aktif', true)->orderBy('nama')->get();
        return view('admin.kalkulator.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKalkulatorRequest $request)
    {
        $data = $request->validated();

        // Auto-generate slug if empty
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['nama']);
        }

        // Auto-generate meta_title if empty
        if (empty($data['meta_title'])) {
            $data['meta_title'] = Str::limit($data['nama'], 60);
        }

        // Auto-generate meta_description if empty
        if (empty($data['meta_description'])) {
            $data['meta_description'] = Str::limit($data['deskripsi_singkat'], 160);
        }

        // Decode JSON schema_input
        $data['schema_input'] = json_decode($data['schema_input'], true);

        Kalkulator::create($data);

        return redirect()
            ->route('admin.kalkulator.index')
            ->with('success', 'Kalkulator berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kalkulator $kalkulator)
    {
        $kategori = KategoriKalkulator::where('aktif', true)->orderBy('nama')->get();
        return view('admin.kalkulator.edit', compact('kalkulator', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKalkulatorRequest $request, Kalkulator $kalkulator)
    {
        $data = $request->validated();

        // Auto-generate slug if empty
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['nama']);
        }

        // Auto-generate meta_title if empty
        if (empty($data['meta_title'])) {
            $data['meta_title'] = Str::limit($data['nama'], 60);
        }

        // Auto-generate meta_description if empty
        if (empty($data['meta_description'])) {
            $data['meta_description'] = Str::limit($data['deskripsi_singkat'], 160);
        }

        // Decode JSON schema_input
        $data['schema_input'] = json_decode($data['schema_input'], true);

        $kalkulator->update($data);

        return redirect()
            ->route('admin.kalkulator.index')
            ->with('success', 'Kalkulator berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kalkulator $kalkulator)
    {
        $kalkulator->delete();

        return redirect()
            ->route('admin.kalkulator.index')
            ->with('success', 'Kalkulator berhasil dihapus.');
    }
}
