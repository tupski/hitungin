<?php

namespace Tests\Unit\Models;

use App\Models\KategoriKalkulator;
use Tests\TestCase;

class KategoriKalkulatorTest extends TestCase
{
    public function test_kategori_kalkulator_has_correct_fillable_attributes()
    {
        $kategori = new KategoriKalkulator();

        $expectedFillable = [
            'nama',
            'slug',
            'deskripsi',
            'icon',
            'urutan',
            'aktif',
        ];

        $this->assertEquals($expectedFillable, $kategori->getFillable());
    }

    public function test_kategori_kalkulator_uses_correct_table_name()
    {
        $kategori = new KategoriKalkulator();

        $this->assertEquals('kategori_kalkulator', $kategori->getTable());
    }

    public function test_aktif_attribute_is_cast_to_boolean()
    {
        $kategori = new KategoriKalkulator();
        $casts = $kategori->getCasts();

        $this->assertArrayHasKey('aktif', $casts);
        $this->assertEquals('boolean', $casts['aktif']);
    }

    public function test_kategori_kalkulator_has_kalkulator_relationship_method()
    {
        $kategori = new KategoriKalkulator();

        $this->assertTrue(method_exists($kategori, 'kalkulator'));
    }

    public function test_kategori_kalkulator_has_scope_aktif_method()
    {
        $this->assertTrue(method_exists(KategoriKalkulator::class, 'scopeAktif'));
    }

    public function test_kategori_kalkulator_has_scope_ordered_method()
    {
        $this->assertTrue(method_exists(KategoriKalkulator::class, 'scopeOrdered'));
    }
}
