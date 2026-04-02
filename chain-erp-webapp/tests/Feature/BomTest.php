<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Unit;

class BomTest extends TestCase
{
    use RefreshDatabase;

    protected $admin, $fg, $material1, $material2;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'Manager']);

        $unit = Unit::create(['name' => 'Pcs', 'symbol' => 'pcs']);

        // Buat 1 Finished Good dan 2 Raw Material
        $this->fg = Product::create(['sku' => 'FG-01', 'name' => 'Mie Goreng', 'type' => 'Finished Good', 'unit_id' => $unit->id]);
        $this->material1 = Product::create(['sku' => 'RM-01', 'name' => 'Mie Keriting', 'type' => 'Raw Material', 'unit_id' => $unit->id]);
        $this->material2 = Product::create(['sku' => 'RM-02', 'name' => 'Bumbu', 'type' => 'Raw Material', 'unit_id' => $unit->id]);
    }

    /** @test (POSITIVE) */
    public function can_create_bom_with_multiple_materials()
    {
        $response = $this->actingAs($this->admin)->post(route('bom.store'), [
            'bom_code' => 'BOM-001',
            'product_id' => $this->fg->id,
            'notes' => 'Resep Utama',
            // Data dikirim sebagai array dari Dynamic Rows
            'material_id' => [$this->material1->id, $this->material2->id],
            'quantity' => [1, 2],
        ]);

        $response->assertRedirect(route('bom.index'));

        // Cek Header
        $this->assertDatabaseHas('bom_headers', ['bom_code' => 'BOM-001', 'product_id' => $this->fg->id]);

        // Cek Details (Tabel relasi)
        $this->assertDatabaseHas('bom_details', ['material_id' => $this->material1->id, 'quantity' => 1]);
        $this->assertDatabaseHas('bom_details', ['material_id' => $this->material2->id, 'quantity' => 2]);
    }

    /** @test (NEGATIVE) */
    public function cannot_create_bom_without_materials()
    {
        $response = $this->actingAs($this->admin)->post(route('bom.store'), [
            'bom_code' => 'BOM-002',
            'product_id' => $this->fg->id,
            // Array material dan quantity sengaja dikosongkan
            'material_id' => [],
            'quantity' => [],
        ]);

        // Pastikan validasi mendeteksi array kosong
        $response->assertSessionHasErrors(['material_id', 'quantity']);
    }
}
