<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private $manager;
    private $unit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manager = User::create([
            'name' => 'Manager Produksi',
            'email' => 'manager@fuboru.com',
            'password' => bcrypt('password123'),
            'role' => 'Manager'
        ]);

        // Karena Product butuh Unit, kita siapkan Unit dummy
        $this->unit = Unit::create([
            'name' => 'Kilogram',
            'symbol' => 'Kg'
        ]);
    }

    /** @test */
    public function positif_bisa_melihat_daftar_stok_material_fr09()
    {
        Product::create([
            'sku' => 'RM-001',
            'name' => 'Besi Baja',
            'type' => 'Raw Material',
            'unit_id' => $this->unit->id,
            'stock_quantity' => 150,
            'min_stock' => 10
        ]);

        $response = $this->actingAs($this->manager)->get('/products');

        $response->assertStatus(200);
        $response->assertSee('RM-001');
        $response->assertSee('Besi Baja');
    }

    /** @test */
    public function positif_bisa_menambah_material_baru_fr07()
    {
        $response = $this->actingAs($this->manager)->post('/products', [
            'sku' => 'FG-001',
            'name' => 'Produk Jadi A',
            'type' => 'Finished Good',
            'unit_id' => $this->unit->id,
            'min_stock' => 5,
            'description' => 'Produk siap jual'
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'sku' => 'FG-001',
            'name' => 'Produk Jadi A'
        ]);
    }

    /** @test */
    public function negatif_gagal_tambah_material_jika_sku_duplikat()
    {
        // Buat data pertama
        Product::create([
            'sku' => 'RM-001',
            'name' => 'Besi Baja',
            'type' => 'Raw Material',
            'unit_id' => $this->unit->id,
            'min_stock' => 10
        ]);

        // Coba masukkan data dengan SKU yang sama
        $response = $this->actingAs($this->manager)->post('/products', [
            'sku' => 'RM-001', // Duplikat!
            'name' => 'Besi Baja Lain',
            'type' => 'Raw Material',
            'unit_id' => $this->unit->id,
            'min_stock' => 5
        ]);

        $response->assertSessionHasErrors('sku');
    }

    /** @test */
    public function negatif_gagal_tambah_material_jika_tipe_tidak_valid()
    {
        $response = $this->actingAs($this->manager)->post('/products', [
            'sku' => 'RM-999',
            'name' => 'Material Aneh',
            'type' => 'Tipe Ngawur', // Tipe tidak sesuai ENUM
            'unit_id' => $this->unit->id,
            'min_stock' => 5
        ]);

        $response->assertSessionHasErrors('type');
    }

    /** @test */
    public function positif_bisa_mengupdate_spesifikasi_material_fr08()
    {
        $product = Product::create([
            'sku' => 'RM-002',
            'name' => 'Plastik Murni',
            'type' => 'Raw Material',
            'unit_id' => $this->unit->id,
            'min_stock' => 50
        ]);

        $response = $this->actingAs($this->manager)->put('/products/' . $product->id, [
            'sku' => 'RM-002-REV',
            'name' => 'Plastik Daur Ulang',
            'type' => 'Raw Material',
            'unit_id' => $this->unit->id,
            'min_stock' => 20
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'sku' => 'RM-002-REV',
            'name' => 'Plastik Daur Ulang'
        ]);
    }

    /** @test */
    public function positif_bisa_menghapus_material_fr08()
    {
        $product = Product::create([
            'sku' => 'RM-003',
            'name' => 'Karet Gelang',
            'type' => 'Raw Material',
            'unit_id' => $this->unit->id,
            'min_stock' => 100
        ]);

        $response = $this->actingAs($this->manager)->delete('/products/' . $product->id);

        $response->assertRedirect('/products');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
