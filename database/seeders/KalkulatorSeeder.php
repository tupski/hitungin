<?php

namespace Database\Seeders;

use App\Models\Kalkulator;
use App\Models\KategoriKalkulator;
use Illuminate\Database\Seeder;

class KalkulatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $finansial = KategoriKalkulator::where('slug', 'kalkulator-finansial')->first();
        $kesehatan = KategoriKalkulator::where('slug', 'kalkulator-kesehatan')->first();
        $islami = KategoriKalkulator::where('slug', 'kalkulator-islami')->first();
        $utilitas = KategoriKalkulator::where('slug', 'kalkulator-utilitas')->first();

        // Kalkulator KPR
        Kalkulator::create([
            'kategori_id' => $finansial->id,
            'nama' => 'Kalkulator KPR',
            'slug' => 'kalkulator-kpr',
            'deskripsi_singkat' => 'Hitung cicilan KPR rumah Anda dengan mudah dan akurat',
            'deskripsi' => '<p>Kalkulator KPR membantu Anda menghitung cicilan bulanan kredit pemilikan rumah (KPR) berdasarkan harga rumah, uang muka, suku bunga, dan jangka waktu kredit. Dapatkan rincian lengkap termasuk total bunga dan jadwal pembayaran.</p>',
            'schema_input' => [
                [
                    'name' => 'harga_rumah',
                    'label' => 'Harga Rumah',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 500000000',
                    'required' => true,
                    'min' => 10000000,
                    'max' => 10000000000,
                    'step' => 1000000,
                ],
                [
                    'name' => 'uang_muka',
                    'label' => 'Uang Muka (DP)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 100000000',
                    'required' => true,
                    'min' => 0,
                    'max' => 10000000000,
                    'step' => 1000000,
                ],
                [
                    'name' => 'suku_bunga',
                    'label' => 'Suku Bunga per Tahun (%)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 8.5',
                    'required' => true,
                    'min' => 0.1,
                    'max' => 50,
                    'step' => 0.1,
                ],
                [
                    'name' => 'jangka_waktu',
                    'label' => 'Jangka Waktu (Tahun)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 15',
                    'required' => true,
                    'min' => 1,
                    'max' => 30,
                    'step' => 1,
                ],
            ],
            'meta_title' => 'Kalkulator KPR - Hitung Cicilan Rumah Online',
            'meta_description' => 'Kalkulator KPR online gratis untuk menghitung cicilan bulanan, total bunga, dan jadwal pembayaran kredit pemilikan rumah Anda.',
            'unggulan' => true,
            'aktif' => true,
            'urutan' => 1,
        ]);

        // Kalkulator BMI
        Kalkulator::create([
            'kategori_id' => $kesehatan->id,
            'nama' => 'Kalkulator BMI',
            'slug' => 'kalkulator-bmi',
            'deskripsi_singkat' => 'Hitung Body Mass Index (BMI) dan kategori berat badan ideal Anda',
            'deskripsi' => '<p>Kalkulator BMI (Body Mass Index) membantu Anda mengetahui apakah berat badan Anda ideal, kurang, atau berlebih. Masukkan tinggi dan berat badan Anda untuk mendapatkan hasil BMI dan rekomendasi kesehatan.</p>',
            'schema_input' => [
                [
                    'name' => 'berat_badan',
                    'label' => 'Berat Badan (kg)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 70',
                    'required' => true,
                    'min' => 20,
                    'max' => 300,
                    'step' => 0.1,
                ],
                [
                    'name' => 'tinggi_badan',
                    'label' => 'Tinggi Badan (cm)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 170',
                    'required' => true,
                    'min' => 50,
                    'max' => 250,
                    'step' => 0.1,
                ],
            ],
            'meta_title' => 'Kalkulator BMI - Hitung Body Mass Index Online',
            'meta_description' => 'Kalkulator BMI online gratis untuk menghitung indeks massa tubuh dan mengetahui kategori berat badan ideal Anda.',
            'unggulan' => true,
            'aktif' => true,
            'urutan' => 2,
        ]);

        // Kalkulator Zakat
        Kalkulator::create([
            'kategori_id' => $islami->id,
            'nama' => 'Kalkulator Zakat Mal',
            'slug' => 'kalkulator-zakat-mal',
            'deskripsi_singkat' => 'Hitung zakat mal (harta) sesuai syariat Islam',
            'deskripsi' => '<p>Kalkulator Zakat Mal membantu Anda menghitung zakat harta yang wajib dikeluarkan sesuai dengan syariat Islam. Masukkan total harta Anda untuk mengetahui jumlah zakat yang harus dibayarkan.</p>',
            'schema_input' => [
                [
                    'name' => 'total_harta',
                    'label' => 'Total Harta (Rp)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 100000000',
                    'required' => true,
                    'min' => 0,
                    'max' => 999999999999,
                    'step' => 100000,
                ],
                [
                    'name' => 'jenis_zakat',
                    'label' => 'Jenis Zakat',
                    'type' => 'select',
                    'required' => true,
                    'options' => [
                        ['value' => 'mal', 'label' => 'Zakat Mal (2.5%)'],
                        ['value' => 'penghasilan', 'label' => 'Zakat Penghasilan (2.5%)'],
                        ['value' => 'perdagangan', 'label' => 'Zakat Perdagangan (2.5%)'],
                    ],
                ],
            ],
            'meta_title' => 'Kalkulator Zakat Mal - Hitung Zakat Harta Online',
            'meta_description' => 'Kalkulator zakat mal online gratis untuk menghitung zakat harta sesuai syariat Islam dengan mudah dan akurat.',
            'unggulan' => true,
            'aktif' => true,
            'urutan' => 3,
        ]);

        // Kalkulator Diskon
        Kalkulator::create([
            'kategori_id' => $utilitas->id,
            'nama' => 'Kalkulator Diskon',
            'slug' => 'kalkulator-diskon',
            'deskripsi_singkat' => 'Hitung harga setelah diskon dengan cepat dan mudah',
            'deskripsi' => '<p>Kalkulator Diskon membantu Anda menghitung harga akhir setelah diskon, jumlah penghematan, dan persentase diskon. Cocok untuk belanja online atau offline.</p>',
            'schema_input' => [
                [
                    'name' => 'harga_awal',
                    'label' => 'Harga Awal (Rp)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 500000',
                    'required' => true,
                    'min' => 0,
                    'max' => 999999999999,
                    'step' => 1000,
                ],
                [
                    'name' => 'persentase_diskon',
                    'label' => 'Persentase Diskon (%)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 20',
                    'required' => true,
                    'min' => 0,
                    'max' => 100,
                    'step' => 0.1,
                ],
            ],
            'meta_title' => 'Kalkulator Diskon - Hitung Harga Setelah Diskon',
            'meta_description' => 'Kalkulator diskon online gratis untuk menghitung harga akhir setelah diskon dan jumlah penghematan Anda.',
            'unggulan' => true,
            'aktif' => true,
            'urutan' => 4,
        ]);

        // Kalkulator Cicilan Mobil
        Kalkulator::create([
            'kategori_id' => $finansial->id,
            'nama' => 'Kalkulator Cicilan Mobil',
            'slug' => 'kalkulator-cicilan-mobil',
            'deskripsi_singkat' => 'Hitung cicilan kredit mobil dengan mudah dan akurat',
            'deskripsi' => '<p>Kalkulator Cicilan Mobil membantu Anda menghitung cicilan bulanan kredit mobil berdasarkan harga mobil, uang muka, suku bunga, dan jangka waktu kredit.</p>',
            'schema_input' => [
                [
                    'name' => 'harga_mobil',
                    'label' => 'Harga Mobil',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 300000000',
                    'required' => true,
                    'min' => 10000000,
                    'max' => 5000000000,
                    'step' => 1000000,
                ],
                [
                    'name' => 'uang_muka',
                    'label' => 'Uang Muka (DP)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 50000000',
                    'required' => true,
                    'min' => 0,
                    'max' => 5000000000,
                    'step' => 1000000,
                ],
                [
                    'name' => 'suku_bunga',
                    'label' => 'Suku Bunga per Tahun (%)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 6.5',
                    'required' => true,
                    'min' => 0.1,
                    'max' => 50,
                    'step' => 0.1,
                ],
                [
                    'name' => 'jangka_waktu',
                    'label' => 'Jangka Waktu (Tahun)',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 5',
                    'required' => true,
                    'min' => 1,
                    'max' => 10,
                    'step' => 1,
                ],
            ],
            'meta_title' => 'Kalkulator Cicilan Mobil - Hitung Kredit Mobil Online',
            'meta_description' => 'Kalkulator cicilan mobil online gratis untuk menghitung cicilan bulanan kredit mobil Anda dengan akurat.',
            'unggulan' => true,
            'aktif' => true,
            'urutan' => 5,
        ]);

        // Kalkulator Persentase
        Kalkulator::create([
            'kategori_id' => $utilitas->id,
            'nama' => 'Kalkulator Persentase',
            'slug' => 'kalkulator-persentase',
            'deskripsi_singkat' => 'Hitung persentase, kenaikan, dan penurunan dengan mudah',
            'deskripsi' => '<p>Kalkulator Persentase membantu Anda menghitung persentase dari suatu nilai, persentase kenaikan atau penurunan, dan berbagai perhitungan persentase lainnya.</p>',
            'schema_input' => [
                [
                    'name' => 'nilai_awal',
                    'label' => 'Nilai Awal',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 1000',
                    'required' => true,
                    'min' => 0,
                    'step' => 0.01,
                ],
                [
                    'name' => 'nilai_akhir',
                    'label' => 'Nilai Akhir',
                    'type' => 'number',
                    'placeholder' => 'Contoh: 1200',
                    'required' => true,
                    'min' => 0,
                    'step' => 0.01,
                ],
            ],
            'meta_title' => 'Kalkulator Persentase - Hitung Persentase Online',
            'meta_description' => 'Kalkulator persentase online gratis untuk menghitung persentase, kenaikan, dan penurunan dengan cepat.',
            'unggulan' => true,
            'aktif' => true,
            'urutan' => 6,
        ]);
    }
}
