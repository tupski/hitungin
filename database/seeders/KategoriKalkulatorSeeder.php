<?php

namespace Database\Seeders;

use App\Models\KategoriKalkulator;
use Illuminate\Database\Seeder;

class KategoriKalkulatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'nama' => 'Kalkulator Finansial',
                'slug' => 'kalkulator-finansial',
                'deskripsi' => 'Kumpulan kalkulator untuk perhitungan keuangan seperti KPR, cicilan, bunga, dan investasi',
                'icon' => 'ti ti-currency-dollar',
                'urutan' => 1,
                'aktif' => true,
            ],
            [
                'nama' => 'Kalkulator Kesehatan',
                'slug' => 'kalkulator-kesehatan',
                'deskripsi' => 'Kumpulan kalkulator untuk perhitungan kesehatan seperti BMI, kalori, dan berat badan ideal',
                'icon' => 'ti ti-heart',
                'urutan' => 2,
                'aktif' => true,
            ],
            [
                'nama' => 'Kalkulator Islami',
                'slug' => 'kalkulator-islami',
                'deskripsi' => 'Kumpulan kalkulator untuk perhitungan islami seperti zakat, waris, dan waktu sholat',
                'icon' => 'ti ti-moon',
                'urutan' => 3,
                'aktif' => true,
            ],
            [
                'nama' => 'Kalkulator Utilitas',
                'slug' => 'kalkulator-utilitas',
                'deskripsi' => 'Kumpulan kalkulator untuk perhitungan umum seperti diskon, persentase, umur, dan tanggal',
                'icon' => 'ti ti-calculator',
                'urutan' => 4,
                'aktif' => true,
            ],
        ];

        foreach ($categories as $category) {
            KategoriKalkulator::create($category);
        }
    }
}

