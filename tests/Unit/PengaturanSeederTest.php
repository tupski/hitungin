<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PengaturanSeederTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that PengaturanSeeder creates all required settings.
     */
    public function test_pengaturan_seeder_creates_all_settings(): void
    {
        // Run the seeder
        $this->seed(\Database\Seeders\PengaturanSeeder::class);

        // Assert total count
        $this->assertEquals(9, DB::table('pengaturan')->count());

        // Assert umum group settings
        $this->assertEquals(2, DB::table('pengaturan')->where('grup', 'umum')->count());
        $this->assertDatabaseHas('pengaturan', ['key' => 'site_name', 'grup' => 'umum']);
        $this->assertDatabaseHas('pengaturan', ['key' => 'site_description', 'grup' => 'umum']);

        // Assert seo group settings
        $this->assertEquals(3, DB::table('pengaturan')->where('grup', 'seo')->count());
        $this->assertDatabaseHas('pengaturan', ['key' => 'default_meta_title', 'grup' => 'seo']);
        $this->assertDatabaseHas('pengaturan', ['key' => 'default_meta_description', 'grup' => 'seo']);
        $this->assertDatabaseHas('pengaturan', ['key' => 'google_analytics_id', 'grup' => 'seo']);

        // Assert iklan group settings
        $this->assertEquals(1, DB::table('pengaturan')->where('grup', 'iklan')->count());
        $this->assertDatabaseHas('pengaturan', ['key' => 'google_adsense_id', 'grup' => 'iklan']);

        // Assert sosial_media group settings
        $this->assertEquals(3, DB::table('pengaturan')->where('grup', 'sosial_media')->count());
        $this->assertDatabaseHas('pengaturan', ['key' => 'facebook_url', 'grup' => 'sosial_media']);
        $this->assertDatabaseHas('pengaturan', ['key' => 'twitter_url', 'grup' => 'sosial_media']);
        $this->assertDatabaseHas('pengaturan', ['key' => 'instagram_url', 'grup' => 'sosial_media']);
    }

    /**
     * Test that specific settings have correct values.
     */
    public function test_pengaturan_seeder_creates_correct_values(): void
    {
        // Run the seeder
        $this->seed(\Database\Seeders\PengaturanSeeder::class);

        // Assert specific values
        $siteName = DB::table('pengaturan')->where('key', 'site_name')->value('value');
        $this->assertEquals('Hitungin.my.id', $siteName);

        $defaultMetaTitle = DB::table('pengaturan')->where('key', 'default_meta_title')->value('value');
        $this->assertEquals('Hitungin.my.id - Kalkulator Online Gratis', $defaultMetaTitle);

        // Assert empty values for optional settings
        $googleAnalyticsId = DB::table('pengaturan')->where('key', 'google_analytics_id')->value('value');
        $this->assertEquals('', $googleAnalyticsId);
    }
}
