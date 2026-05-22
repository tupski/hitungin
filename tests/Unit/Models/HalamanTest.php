<?php

namespace Tests\Unit\Models;

use App\Models\Halaman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_has_correct_fillable_attributes()
    {
        $fillable = [
            'judul',
            'slug',
            'konten',
            'meta_title',
            'meta_description',
            'aktif',
        ];

        $halaman = new Halaman();

        $this->assertEquals($fillable, $halaman->getFillable());
    }

    public function test_aktif_is_cast_to_boolean()
    {
        $halaman = Halaman::create([
            'judul' => 'Test Page',
            'slug' => 'test-page',
            'konten' => 'Test content',
            'aktif' => 1,
        ]);

        $this->assertIsBool($halaman->aktif);
        $this->assertTrue($halaman->aktif);
    }

    public function test_scope_aktif_filters_active_pages()
    {
        // Create active page
        Halaman::create([
            'judul' => 'Active Page',
            'slug' => 'active-page',
            'konten' => 'Active content',
            'aktif' => true,
        ]);

        // Create inactive page
        Halaman::create([
            'judul' => 'Inactive Page',
            'slug' => 'inactive-page',
            'konten' => 'Inactive content',
            'aktif' => false,
        ]);

        $activePages = Halaman::aktif()->get();

        $this->assertCount(1, $activePages);
        $this->assertEquals('Active Page', $activePages->first()->judul);
    }

    public function test_can_create_halaman_with_all_attributes()
    {
        $halaman = Halaman::create([
            'judul' => 'About Us',
            'slug' => 'about-us',
            'konten' => 'This is the about us page content.',
            'meta_title' => 'About Us - Hitungin',
            'meta_description' => 'Learn more about Hitungin and our mission.',
            'aktif' => true,
        ]);

        $this->assertDatabaseHas('halaman', [
            'judul' => 'About Us',
            'slug' => 'about-us',
            'aktif' => true,
        ]);

        $this->assertEquals('About Us', $halaman->judul);
        $this->assertEquals('about-us', $halaman->slug);
        $this->assertEquals('This is the about us page content.', $halaman->konten);
        $this->assertEquals('About Us - Hitungin', $halaman->meta_title);
        $this->assertEquals('Learn more about Hitungin and our mission.', $halaman->meta_description);
        $this->assertTrue($halaman->aktif);
    }

    public function test_meta_fields_can_be_null()
    {
        $halaman = Halaman::create([
            'judul' => 'Simple Page',
            'slug' => 'simple-page',
            'konten' => 'Simple content',
            'aktif' => false,
        ]);

        $this->assertNull($halaman->meta_title);
        $this->assertNull($halaman->meta_description);
    }
}
