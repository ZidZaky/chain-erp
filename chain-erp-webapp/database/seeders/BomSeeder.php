<?php

namespace Database\Seeders;

use App\Models\BomHeader;
use App\Models\BomDetail;
use App\Models\Product;
use Illuminate\Database\Seeder;

class BomSeeder extends Seeder
{
    public function run(): void
    {
        // Cari ID Produk berdasarkan SKU
        $rm1 = Product::where('sku', 'RM-001')->firstOrFail()->id;
        $rm2 = Product::where('sku', 'RM-002')->firstOrFail()->id;
        $rm3 = Product::where('sku', 'RM-003')->firstOrFail()->id;
        $rm4 = Product::where('sku', 'RM-004')->firstOrFail()->id;
        $rm5 = Product::where('sku', 'RM-005')->firstOrFail()->id;

        $fg1 = Product::where('sku', 'FG-001')->firstOrFail()->id;
        $fg2 = Product::where('sku', 'FG-002')->firstOrFail()->id;

        // Resep 1: Gasket Vario
        $bom1 = BomHeader::create([
            'bom_code' => 'BOM-VARIO-01',
            'product_id' => $fg1,
            'notes' => 'Resep Standar Pabrik Vario',
            'is_active' => true,
        ]);
        BomDetail::create(['bom_header_id' => $bom1->id, 'material_id' => $rm3, 'quantity' => 0.5]);
        BomDetail::create(['bom_header_id' => $bom1->id, 'material_id' => $rm2, 'quantity' => 0.2]);
        BomDetail::create(['bom_header_id' => $bom1->id, 'material_id' => $rm4, 'quantity' => 0.05]);
        BomDetail::create(['bom_header_id' => $bom1->id, 'material_id' => $rm5, 'quantity' => 1]);

        // Resep 2: Gasket Knalpot Supra
        $bom2 = BomHeader::create([
            'bom_code' => 'BOM-SUPRA-01',
            'product_id' => $fg2,
            'notes' => 'Resep Gasket Knalpot',
            'is_active' => true,
        ]);
        BomDetail::create(['bom_header_id' => $bom2->id, 'material_id' => $rm2, 'quantity' => 0.3]);
        BomDetail::create(['bom_header_id' => $bom2->id, 'material_id' => $rm1, 'quantity' => 0.1]);
    }
}
