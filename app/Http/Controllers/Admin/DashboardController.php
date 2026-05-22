<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Kalkulator;
use App\Models\KategoriKalkulator;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Widget data
        $totalVisitor = 0; // Placeholder - will be implemented with analytics
        $totalKalkulator = Kalkulator::count();
        $totalArtikel = Artikel::where('status', 'published')->count();
        $totalKategori = KategoriKalkulator::count();

        // Popular calculators (placeholder - will be implemented with usage tracking)
        $popularKalkulator = Kalkulator::with('kategori')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->limit(5)
            ->get();

        // Recent articles
        $recentArtikel = Artikel::where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        // Calculator usage by category (placeholder data)
        $kalkulatorByKategori = KategoriKalkulator::withCount('kalkulator')
            ->where('aktif', true)
            ->orderBy('kalkulator_count', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'totalVisitor',
            'totalKalkulator',
            'totalArtikel',
            'totalKategori',
            'popularKalkulator',
            'recentArtikel',
            'kalkulatorByKategori'
        ));
    }
}
