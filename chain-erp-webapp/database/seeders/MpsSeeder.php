<?php

namespace Database\Seeders;

use App\Models\MasterProductionSchedule;
use App\Models\Product;
use App\Models\BomHeader;
use Illuminate\Database\Seeder;

class MpsSeeder extends Seeder
{
    public function run(): void
    {
        $fgVario = Product::where('sku', 'FG-001')->firstOrFail()->id;
        $bomVario = BomHeader::where('bom_code', 'BOM-VARIO-01')->firstOrFail()->id;

        $fgSupra = Product::where('sku', 'FG-002')->firstOrFail()->id;
        $bomSupra = BomHeader::where('bom_code', 'BOM-SUPRA-01')->firstOrFail()->id;

        // SKENARIO TANGGAL A: Bikin Supra (Ngetes 1 Supplier menangani semua)
        MasterProductionSchedule::create([
            'mps_code' => 'MPS-TEST-A',
            'product_id' => $fgSupra,
            'bom_header_id' => $bomSupra, // BERUBAH DI SINI: bom_id -> bom_header_id
            'target_date' => '2026-05-01', // TANGGAL A
            'qty_plan' => 1000, // Bikin 1000 pcs Supra
            'status' => 'Draft',
        ]);

        // SKENARIO TANGGAL B: Bikin Vario (Ngetes pecah ke banyak Supplier)
        MasterProductionSchedule::create([
            'mps_code' => 'MPS-TEST-B',
            'product_id' => $fgVario,
            'bom_header_id' => $bomVario, // BERUBAH DI SINI: bom_id -> bom_header_id
            'target_date' => '2026-05-10', // TANGGAL B
            'qty_plan' => 500, // Bikin 500 pcs Vario
            'status' => 'Draft',
        ]);
    }
}
