<?php

namespace Tests\Unit\Models;

use App\Models\Pengaturan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PengaturanTest extends TestCase
{
    use RefreshDatabase;

    public function test_fillable_attributes_are_defined()
    {
        $pengaturan = new Pengaturan();

        $this->assertEquals(
            ['key', 'value', 'grup'],
            $pengaturan->getFillable()
        );
    }

    public function test_scope_by_grup_filters_by_grup()
    {
        Pengaturan::create(['key' => 'test1', 'value' => 'value1', 'grup' => 'umum']);
        Pengaturan::create(['key' => 'test2', 'value' => 'value2', 'grup' => 'seo']);
        Pengaturan::create(['key' => 'test3', 'value' => 'value3', 'grup' => 'umum']);

        $umumSettings = Pengaturan::byGrup('umum')->get();
        $seoSettings = Pengaturan::byGrup('seo')->get();

        $this->assertCount(2, $umumSettings);
        $this->assertCount(1, $seoSettings);
        $this->assertEquals('test1', $umumSettings[0]->key);
        $this->assertEquals('test3', $umumSettings[1]->key);
        $this->assertEquals('test2', $seoSettings[0]->key);
    }

    public function test_get_method_returns_setting_value()
    {
        Pengaturan::create(['key' => 'site_name', 'value' => 'Hitungin.my.id', 'grup' => 'umum']);

        $value = Pengaturan::get('site_name');

        $this->assertEquals('Hitungin.my.id', $value);
    }

    public function test_get_method_returns_default_when_key_not_found()
    {
        $value = Pengaturan::get('non_existent_key', 'default_value');

        $this->assertEquals('default_value', $value);
    }

    public function test_get_method_caches_setting_value()
    {
        Pengaturan::create(['key' => 'cached_key', 'value' => 'cached_value', 'grup' => 'umum']);

        // First call should cache the value
        $value1 = Pengaturan::get('cached_key');

        // Check if value is cached
        $this->assertTrue(Cache::has('pengaturan.cached_key'));

        // Second call should retrieve from cache
        $value2 = Pengaturan::get('cached_key');

        $this->assertEquals('cached_value', $value1);
        $this->assertEquals('cached_value', $value2);
    }

    public function test_set_method_creates_new_setting()
    {
        $result = Pengaturan::set('new_key', 'new_value', 'umum');

        $this->assertTrue($result);
        $this->assertDatabaseHas('pengaturan', [
            'key' => 'new_key',
            'value' => 'new_value',
            'grup' => 'umum',
        ]);
    }

    public function test_set_method_updates_existing_setting()
    {
        Pengaturan::create(['key' => 'existing_key', 'value' => 'old_value', 'grup' => 'umum']);

        $result = Pengaturan::set('existing_key', 'new_value', 'seo');

        $this->assertTrue($result);
        $this->assertDatabaseHas('pengaturan', [
            'key' => 'existing_key',
            'value' => 'new_value',
            'grup' => 'seo',
        ]);
        $this->assertDatabaseMissing('pengaturan', [
            'key' => 'existing_key',
            'value' => 'old_value',
        ]);
    }

    public function test_set_method_uses_default_grup_when_not_provided()
    {
        Pengaturan::set('test_key', 'test_value');

        $this->assertDatabaseHas('pengaturan', [
            'key' => 'test_key',
            'value' => 'test_value',
            'grup' => 'umum',
        ]);
    }

    public function test_set_method_clears_cache()
    {
        Pengaturan::create(['key' => 'cache_test', 'value' => 'old_value', 'grup' => 'umum']);

        // Cache the value
        Pengaturan::get('cache_test');
        $this->assertTrue(Cache::has('pengaturan.cache_test'));

        // Update the value
        Pengaturan::set('cache_test', 'new_value');

        // Cache should be cleared
        $this->assertFalse(Cache::has('pengaturan.cache_test'));
    }
}
