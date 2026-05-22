<?php

namespace Tests\Unit\Helpers;

use App\Models\Pengaturan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingHelperTest extends TestCase
{
    use RefreshDatabase;

    public function test_setting_helper_returns_value()
    {
        Pengaturan::create(['key' => 'site_name', 'value' => 'Hitungin.my.id', 'grup' => 'umum']);

        $value = setting('site_name');

        $this->assertEquals('Hitungin.my.id', $value);
    }

    public function test_setting_helper_returns_default_when_key_not_found()
    {
        $value = setting('non_existent_key', 'default_value');

        $this->assertEquals('default_value', $value);
    }

    public function test_setting_helper_returns_null_when_key_not_found_and_no_default()
    {
        $value = setting('non_existent_key');

        $this->assertNull($value);
    }
}
