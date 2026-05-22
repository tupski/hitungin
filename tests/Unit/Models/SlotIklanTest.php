<?php

namespace Tests\Unit\Models;

use App\Models\SlotIklan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlotIklanTest extends TestCase
{
    use RefreshDatabase;

    public function test_slot_iklan_can_be_created_with_fillable_attributes()
    {
        $slotIklan = SlotIklan::create([
            'nama' => 'Header Ad',
            'posisi' => 'header',
            'kode' => '<script>ad code here</script>',
            'aktif' => true,
        ]);

        $this->assertDatabaseHas('slot_iklan', [
            'nama' => 'Header Ad',
            'posisi' => 'header',
            'kode' => '<script>ad code here</script>',
            'aktif' => true,
        ]);
    }

    public function test_aktif_attribute_is_cast_to_boolean()
    {
        $slotIklan = SlotIklan::create([
            'nama' => 'Sidebar Ad',
            'posisi' => 'sidebar',
            'kode' => '<div>ad</div>',
            'aktif' => 1,
        ]);

        $this->assertIsBool($slotIklan->aktif);
        $this->assertTrue($slotIklan->aktif);
    }

    public function test_scope_aktif_filters_active_slots()
    {
        SlotIklan::create([
            'nama' => 'Active Ad',
            'posisi' => 'header',
            'kode' => '<div>active</div>',
            'aktif' => true,
        ]);

        SlotIklan::create([
            'nama' => 'Inactive Ad',
            'posisi' => 'footer',
            'kode' => '<div>inactive</div>',
            'aktif' => false,
        ]);

        $activeSlots = SlotIklan::aktif()->get();

        $this->assertCount(1, $activeSlots);
        $this->assertEquals('Active Ad', $activeSlots->first()->nama);
    }

    public function test_scope_by_posisi_filters_by_position()
    {
        SlotIklan::create([
            'nama' => 'Header Ad 1',
            'posisi' => 'header',
            'kode' => '<div>header1</div>',
            'aktif' => true,
        ]);

        SlotIklan::create([
            'nama' => 'Header Ad 2',
            'posisi' => 'header',
            'kode' => '<div>header2</div>',
            'aktif' => true,
        ]);

        SlotIklan::create([
            'nama' => 'Sidebar Ad',
            'posisi' => 'sidebar',
            'kode' => '<div>sidebar</div>',
            'aktif' => true,
        ]);

        $headerSlots = SlotIklan::byPosisi('header')->get();

        $this->assertCount(2, $headerSlots);
        $this->assertTrue($headerSlots->every(fn($slot) => $slot->posisi === 'header'));
    }

    public function test_scopes_can_be_chained()
    {
        SlotIklan::create([
            'nama' => 'Active Header Ad',
            'posisi' => 'header',
            'kode' => '<div>active header</div>',
            'aktif' => true,
        ]);

        SlotIklan::create([
            'nama' => 'Inactive Header Ad',
            'posisi' => 'header',
            'kode' => '<div>inactive header</div>',
            'aktif' => false,
        ]);

        SlotIklan::create([
            'nama' => 'Active Sidebar Ad',
            'posisi' => 'sidebar',
            'kode' => '<div>active sidebar</div>',
            'aktif' => true,
        ]);

        $activeHeaderSlots = SlotIklan::aktif()->byPosisi('header')->get();

        $this->assertCount(1, $activeHeaderSlots);
        $this->assertEquals('Active Header Ad', $activeHeaderSlots->first()->nama);
    }
}
