<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID Unit berdasarkan simbolnya
        $unitPcs = Unit::where('symbol', 'Pcs')->firstOrFail()->id;
        $unitKg = Unit::where('symbol', 'Kg')->firstOrFail()->id;
        $unitLembar = Unit::where('symbol', 'Lbr')->firstOrFail()->id;
        $unitLiter = Unit::where('symbol', 'Ltr')->firstOrFail()->id;

        // Raw Materials
        Product::create(['sku' => 'RM-001', 'name' => 'Karet Sintetis NBR', 'type' => 'Raw Material', 'unit_id' => $unitKg, 'stock_quantity' => 50, 'min_stock' => 100, 'purchase_price' => 45000]);
        Product::create(['sku' => 'RM-002', 'name' => 'Lembaran Baja 0.5mm', 'type' => 'Raw Material', 'unit_id' => $unitLembar, 'stock_quantity' => 200, 'min_stock' => 50, 'purchase_price' => 125000]);
        Product::create(['sku' => 'RM-003', 'name' => 'Kertas Asbes Gasket', 'type' => 'Raw Material', 'unit_id' => $unitLembar, 'stock_quantity' => 20, 'min_stock' => 100, 'purchase_price' => 35000]);
        Product::create(['sku' => 'RM-004', 'name' => 'Lem Silikon Tahan Panas', 'type' => 'Raw Material', 'unit_id' => $unitLiter, 'stock_quantity' => 15, 'min_stock' => 10, 'purchase_price' => 80000]);
        Product::create(['sku' => 'RM-005', 'name' => 'Kardus Packing Fuboru', 'type' => 'Raw Material', 'unit_id' => $unitPcs, 'stock_quantity' => 500, 'min_stock' => 200, 'purchase_price' => 1500]);

        // Finished Goods
        Product::create(['sku' => 'FG-001', 'name' => 'Gasket Cylinder Head Vario', 'type' => 'Finished Good', 'unit_id' => $unitPcs, 'stock_quantity' => 120, 'min_stock' => 50, 'selling_price' => 35000]);
        Product::create(['sku' => 'FG-002', 'name' => 'Gasket Knalpot Supra X', 'type' => 'Finished Good', 'unit_id' => $unitPcs, 'stock_quantity' => 80, 'min_stock' => 50, 'selling_price' => 15000]);
        Product::create(['sku' => 'FG-003', 'name' => 'Karet Tensioner Beat', 'type' => 'Finished Good', 'unit_id' => $unitPcs, 'stock_quantity' => 200, 'min_stock' => 100, 'selling_price' => 25000]);
        Product::create(['sku' => 'FG-004', 'name' => 'Seal Shockbreaker Depan', 'type' => 'Finished Good', 'unit_id' => $unitPcs, 'stock_quantity' => 0, 'min_stock' => 50, 'selling_price' => 45000]);
        Product::create(['sku' => 'FG-005', 'name' => 'O-Ring Injector Honda', 'type' => 'Finished Good', 'unit_id' => $unitPcs, 'stock_quantity' => 300, 'min_stock' => 100, 'selling_price' => 65000]);
    }
}
