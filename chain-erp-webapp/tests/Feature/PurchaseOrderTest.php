<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\PurchaseOrder;

class PurchaseOrderTest extends TestCase
{
    use RefreshDatabase;

    protected $manager, $staff, $supplier, $material;

    protected function setUp(): void
    {
        parent::setUp();
        // Buat User dengan Role berbeda
        $this->manager = User::factory()->create(['role' => 'Manager']);
        $this->staff = User::factory()->create(['role' => 'Staff']);

        // Siapkan Data Dummy Supplier
        $this->supplier = Supplier::create(['code' => 'SUP-01', 'name' => 'PT Pemasok']);

        // TAMBAHKAN BARIS INI: Buat data dummy Unit dulu
        $unit = \App\Models\Unit::create(['name' => 'Rol', 'symbol' => 'rol']);

        // UBAH BARIS INI: Ganti angka 1 menjadi $unit->id
        $this->material = Product::create([
            'sku' => 'RM-01',
            'name' => 'Kain',
            'type' => 'Raw Material',
            'unit_id' => $unit->id, // <- Ini yang membuat error sebelumnya
            'min_stock' => 10
        ]);
    }

    /** @test (POSITIVE) */
    public function staff_can_create_draft_po_and_total_amount_is_calculated()
    {
        $response = $this->actingAs($this->staff)->post(route('po.store'), [
            'supplier_id' => $this->supplier->id,
            'order_date' => '2026-04-02',
            'material_id' => [$this->material->id],
            'qty_ordered' => [10],
            'price_per_unit' => [5000], // 10 * 5000 = 50.000
        ]);

        $response->assertRedirect(route('po.index'));

        // Pastikan kalkulasi Total Amount dari controller benar
        $this->assertDatabaseHas('purchase_orders', [
            'supplier_id' => $this->supplier->id,
            'status' => 'Submitted',
            'total_amount' => 50000
        ]);
    }

    /** @test (POSITIVE) */
    public function manager_can_approve_po()
    {
        // Bikin PO dummy status Submitted
        $po = PurchaseOrder::create([
            'po_number' => 'PO-TEST-01',
            'supplier_id' => $this->supplier->id,
            'order_date' => '2026-04-02',
            'status' => 'Submitted',
            'user_request_id' => $this->staff->id,
        ]);

        $response = $this->actingAs($this->manager)->post(route('po.approve', $po->id), [
            'action' => 'approve'
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('purchase_orders', [
            'id' => $po->id,
            'status' => 'Approved',
            'user_approved_id' => $this->manager->id // Pastikan tercatat siapa yang approve
        ]);
    }

    /** @test (NEGATIVE) */
    public function staff_cannot_approve_po()
    {
        $po = PurchaseOrder::create([
            'po_number' => 'PO-TEST-02',
            'supplier_id' => $this->supplier->id,
            'order_date' => '2026-04-02',
            'status' => 'Submitted',
            'user_request_id' => $this->staff->id,
        ]);

        // Login sebagai STAFF mencoba nge-hit URL Approval
        $response = $this->actingAs($this->staff)->post(route('po.approve', $po->id), [
            'action' => 'approve'
        ]);

        // Harus dicegat oleh logic Controller (error message)
        $response->assertSessionHas('error');

        // Status PO tidak boleh berubah (Tetap Submitted)
        $this->assertDatabaseHas('purchase_orders', [
            'id' => $po->id,
            'status' => 'Submitted'
        ]);
    }
}
