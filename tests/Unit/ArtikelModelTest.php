<?php

namespace Tests\Unit;

use App\Models\Artikel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArtikelModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that Artikel model has correct fillable attributes.
     */
    public function test_artikel_has_correct_fillable_attributes(): void
    {
        $artikel = new Artikel();

        $expectedFillable = [
            'judul',
            'slug',
            'excerpt',
            'konten',
            'gambar',
            'meta_title',
            'meta_description',
            'status',
            'published_at',
        ];

        $this->assertEquals($expectedFillable, $artikel->getFillable());
    }

    /**
     * Test that published_at is cast to datetime.
     */
    public function test_published_at_is_cast_to_datetime(): void
    {
        $artikel = Artikel::factory()->create([
            'judul' => 'Test Artikel',
            'slug' => 'test-artikel',
            'excerpt' => 'Test excerpt',
            'konten' => 'Test konten',
            'status' => 'published',
            'published_at' => '2024-01-01 10:00:00',
        ]);

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $artikel->published_at);
    }

    /**
     * Test that status is cast to string.
     */
    public function test_status_is_cast_to_string(): void
    {
        $artikel = Artikel::factory()->create([
            'judul' => 'Test Artikel',
            'slug' => 'test-artikel',
            'excerpt' => 'Test excerpt',
            'konten' => 'Test konten',
            'status' => 'draft',
        ]);

        $this->assertIsString($artikel->status);
    }

    /**
     * Test scopePublished filters only published articles.
     */
    public function test_scope_published_filters_published_articles(): void
    {
        // Create draft article
        Artikel::factory()->create([
            'judul' => 'Draft Artikel',
            'slug' => 'draft-artikel',
            'excerpt' => 'Draft excerpt',
            'konten' => 'Draft konten',
            'status' => 'draft',
            'published_at' => null,
        ]);

        // Create published article
        Artikel::factory()->create([
            'judul' => 'Published Artikel',
            'slug' => 'published-artikel',
            'excerpt' => 'Published excerpt',
            'konten' => 'Published konten',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        // Create future published article
        Artikel::factory()->create([
            'judul' => 'Future Artikel',
            'slug' => 'future-artikel',
            'excerpt' => 'Future excerpt',
            'konten' => 'Future konten',
            'status' => 'published',
            'published_at' => now()->addDay(),
        ]);

        $publishedArticles = Artikel::published()->get();

        $this->assertCount(1, $publishedArticles);
        $this->assertEquals('Published Artikel', $publishedArticles->first()->judul);
    }

    /**
     * Test scopeRecent orders articles by published_at descending.
     */
    public function test_scope_recent_orders_by_published_at_desc(): void
    {
        // Create articles with different published dates
        $artikel1 = Artikel::factory()->create([
            'judul' => 'Oldest Artikel',
            'slug' => 'oldest-artikel',
            'excerpt' => 'Oldest excerpt',
            'konten' => 'Oldest konten',
            'status' => 'published',
            'published_at' => now()->subDays(3),
        ]);

        $artikel2 = Artikel::factory()->create([
            'judul' => 'Newest Artikel',
            'slug' => 'newest-artikel',
            'excerpt' => 'Newest excerpt',
            'konten' => 'Newest konten',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $artikel3 = Artikel::factory()->create([
            'judul' => 'Middle Artikel',
            'slug' => 'middle-artikel',
            'excerpt' => 'Middle excerpt',
            'konten' => 'Middle konten',
            'status' => 'published',
            'published_at' => now()->subDays(2),
        ]);

        $recentArticles = Artikel::recent()->get();

        $this->assertEquals('Newest Artikel', $recentArticles[0]->judul);
        $this->assertEquals('Middle Artikel', $recentArticles[1]->judul);
        $this->assertEquals('Oldest Artikel', $recentArticles[2]->judul);
    }
}
