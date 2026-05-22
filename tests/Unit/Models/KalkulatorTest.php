<?php

namespace Tests\Unit\Models;

use App\Models\Kalkulator;
use App\Models\KategoriKalkulator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KalkulatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_kalkulator_has_fillable_attributes()
    {
        $fillable = [
            'kategori_id',
            'nama',
            'slug',
            'deskripsi_singkat',
            'deskripsi',
            'schema_input',
            'meta_title',
            'meta_description',
            'unggulan',
            'aktif',
            'urutan',
        ];

        $kalkulator = new Kalkulator();

        $this->assertEquals($fillable, $kalkulator->getFillable());
    }

    public function test_kalkulator_casts_attributes_correctly()
    {
        $kalkulator = new Kalkulator([
            'schema_input' => ['field1' => 'value1'],
            'aktif' => 1,
            'unggulan' => 0,
        ]);

        $casts = $kalkulator->getCasts();

        $this->assertEquals('array', $casts['schema_input']);
        $this->assertEquals('boolean', $casts['aktif']);
        $this->assertEquals('boolean', $casts['unggulan']);
    }

    public function test_kalkulator_belongs_to_kategori()
    {
        $kategori = KategoriKalkulator::factory()->create();
        $kalkulator = Kalkulator::factory()->create([
            'kategori_id' => $kategori->id,
        ]);

        $this->assertInstanceOf(KategoriKalkulator::class, $kalkulator->kategori);
        $this->assertEquals($kategori->id, $kalkulator->kategori->id);
    }

    public function test_scope_aktif_filters_active_calculators()
    {
        Kalkulator::factory()->create(['aktif' => true]);
        Kalkulator::factory()->create(['aktif' => false]);

        $activeCalculators = Kalkulator::aktif()->get();

        $this->assertCount(1, $activeCalculators);
        $this->assertTrue($activeCalculators->first()->aktif);
    }

    public function test_scope_unggulan_filters_featured_calculators()
    {
        Kalkulator::factory()->create(['unggulan' => true]);
        Kalkulator::factory()->create(['unggulan' => false]);

        $featuredCalculators = Kalkulator::unggulan()->get();

        $this->assertCount(1, $featuredCalculators);
        $this->assertTrue($featuredCalculators->first()->unggulan);
    }

    public function test_scope_by_kategori_filters_by_category()
    {
        $kategori1 = KategoriKalkulator::factory()->create();
        $kategori2 = KategoriKalkulator::factory()->create();

        Kalkulator::factory()->create(['kategori_id' => $kategori1->id]);
        Kalkulator::factory()->create(['kategori_id' => $kategori2->id]);

        $calculators = Kalkulator::byKategori($kategori1->id)->get();

        $this->assertCount(1, $calculators);
        $this->assertEquals($kategori1->id, $calculators->first()->kategori_id);
    }

    public function test_get_service_class_attribute_returns_correct_class_name()
    {
        $kalkulator = new Kalkulator(['slug' => 'kpr-calculator']);

        $serviceClass = $kalkulator->service_class;

        $this->assertEquals('App\\Services\\Calculator\\KprCalculatorService', $serviceClass);
    }

    public function test_get_service_class_attribute_handles_different_slug_formats()
    {
        $testCases = [
            'bmi-calculator' => 'App\\Services\\Calculator\\BmiCalculatorService',
            'zakat-mal' => 'App\\Services\\Calculator\\ZakatMalService',
            'cicilan-mobil' => 'App\\Services\\Calculator\\CicilanMobilService',
        ];

        foreach ($testCases as $slug => $expectedClass) {
            $kalkulator = new Kalkulator(['slug' => $slug]);
            $this->assertEquals($expectedClass, $kalkulator->service_class);
        }
    }
}
