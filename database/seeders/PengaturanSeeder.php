<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengaturanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Grup: umum
            [
                'key' => 'site_name',
                'value' => 'Hitungin.my.id',
                'grup' => 'umum',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'site_description',
                'value' => 'Kumpulan Kalkulator Online Gratis - Kalkulator Finansial, Kesehatan, Islami, dan Utilitas',
                'grup' => 'umum',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Grup: seo
            [
                'key' => 'default_meta_title',
                'value' => 'Hitungin.my.id - Kalkulator Online Gratis',
                'grup' => 'seo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'default_meta_description',
                'value' => 'Kumpulan kalkulator online gratis untuk berbagai kebutuhan. Hitung KPR, BMI, Zakat, Diskon, dan lainnya dengan mudah dan cepat.',
                'grup' => 'seo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'google_analytics_id',
                'value' => '',
                'grup' => 'seo',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Grup: iklan
            [
                'key' => 'google_adsense_id',
                'value' => '',
                'grup' => 'iklan',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Grup: sosial_media
            [
                'key' => 'facebook_url',
                'value' => '',
                'grup' => 'sosial_media',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'twitter_url',
                'value' => '',
                'grup' => 'sosial_media',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'instagram_url',
                'value' => '',
                'grup' => 'sosial_media',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('pengaturan')->updateOrInsert(
                ['key' => $setting['key']],
                $setting
            );
        }

        $this->command->info('Total settings in database: ' . DB::table('pengaturan')->count());
    }
}
