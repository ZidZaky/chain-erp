<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Unit;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\BomHeader;
use App\Models\BomDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. SEEDER USERS
        // ==========================================
        User::create(['name' => 'Zidan Admin', 'email' => 'admin@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Admin']);
        User::create(['name' => 'dk', 'email' => 'dkadmin@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Admin']);
        User::create(['name' => 'Budi Manager', 'email' => 'manager@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Manager']);
        User::create(['name' => 'Siti Staff', 'email' => 'staff@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Staff Gudang']);
        User::create(['name' => 'Udin Gudang', 'email' => 'udin@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Staff Gudang']);
        User::create(['name' => 'Asep QC', 'email' => 'asep@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Staff QC']);

        // ==========================================
        // 2. SEEDER UNITS (Satuan)
        // ==========================================
        $unitPcs = Unit::create(['name' => 'Pieces', 'symbol' => 'Pcs']);
        $unitKg = Unit::create(['name' => 'Kilogram', 'symbol' => 'Kg']);
        $unitLembar = Unit::create(['name' => 'Lembar', 'symbol' => 'Lbr']);
        $unitLiter = Unit::create(['name' => 'Liter', 'symbol' => 'Ltr']);
        $unitBox = Unit::create(['name' => 'Box', 'symbol' => 'Box']);

        // ==========================================
        // 3. SEEDER SUPPLIERS (5 Data)
        // ==========================================
        $supplier1 = Supplier::create(['code' => 'SUP-001', 'name' => 'PT. Karet Nusantara', 'contact_person' => 'Bpk. Joko', 'phone' => '081234567890', 'city' => 'Surabaya']);
        Supplier::create(['code' => 'SUP-002', 'name' => 'CV. Baja Indo', 'contact_person' => 'Ibu Rina', 'phone' => '081298765432', 'city' => 'Sidoarjo']);
        Supplier::create(['code' => 'SUP-003', 'name' => 'UD. Kimia Maju', 'contact_person' => 'Bpk. Andi', 'phone' => '085612345678', 'city' => 'Gresik']);
        Supplier::create(['code' => 'SUP-004', 'name' => 'PT. Kemasan Jaya', 'contact_person' => 'Bpk. Budi', 'phone' => '081333444555', 'city' => 'Surabaya']);
        Supplier::create(['code' => 'SUP-005', 'name' => 'CV. Asbes Mandiri', 'contact_person' => 'Ibu Citra', 'phone' => '082211223344', 'city' => 'Pasuruan']);

        // ==========================================
        // 4. SEEDER PRODUCTS (Dilengkapi Harga Beli & Jual)
        // ==========================================
        // Raw Materials (Harga Beli)
        $rm1 = Product::create(['sku' => 'RM-001', 'name' => 'Karet Sintetis NBR', 'type' => 'Raw Material', 'unit_id' => $unitKg->id, 'stock_quantity' => 50, 'min_stock' => 100, 'purchase_price' => 45000]);
        $rm2 = Product::create(['sku' => 'RM-002', 'name' => 'Lembaran Baja 0.5mm', 'type' => 'Raw Material', 'unit_id' => $unitLembar->id, 'stock_quantity' => 200, 'min_stock' => 50, 'purchase_price' => 125000]);
        $rm3 = Product::create(['sku' => 'RM-003', 'name' => 'Kertas Asbes Gasket', 'type' => 'Raw Material', 'unit_id' => $unitLembar->id, 'stock_quantity' => 20, 'min_stock' => 100, 'purchase_price' => 35000]);
        $rm4 = Product::create(['sku' => 'RM-004', 'name' => 'Lem Silikon Tahan Panas', 'type' => 'Raw Material', 'unit_id' => $unitLiter->id, 'stock_quantity' => 15, 'min_stock' => 10, 'purchase_price' => 80000]);
        $rm5 = Product::create(['sku' => 'RM-005', 'name' => 'Kardus Packing Fuboru', 'type' => 'Raw Material', 'unit_id' => $unitPcs->id, 'stock_quantity' => 500, 'min_stock' => 200, 'purchase_price' => 1500]);

        // Finished Goods (Harga Jual)
        $fg1 = Product::create(['sku' => 'FG-001', 'name' => 'Gasket Cylinder Head Vario', 'type' => 'Finished Good', 'unit_id' => $unitPcs->id, 'stock_quantity' => 120, 'min_stock' => 50, 'selling_price' => 35000]);
        $fg2 = Product::create(['sku' => 'FG-002', 'name' => 'Gasket Knalpot Supra X', 'type' => 'Finished Good', 'unit_id' => $unitPcs->id, 'stock_quantity' => 80, 'min_stock' => 50, 'selling_price' => 15000]);
        $fg3 = Product::create(['sku' => 'FG-003', 'name' => 'Karet Tensioner Beat', 'type' => 'Finished Good', 'unit_id' => $unitPcs->id, 'stock_quantity' => 200, 'min_stock' => 100, 'selling_price' => 25000]);
        $fg4 = Product::create(['sku' => 'FG-004', 'name' => 'Seal Shockbreaker Depan', 'type' => 'Finished Good', 'unit_id' => $unitPcs->id, 'stock_quantity' => 0, 'min_stock' => 50, 'selling_price' => 45000]);
        $fg5 = Product::create(['sku' => 'FG-005', 'name' => 'O-Ring Injector Honda', 'type' => 'Finished Good', 'unit_id' => $unitPcs->id, 'stock_quantity' => 300, 'min_stock' => 100, 'selling_price' => 65000]);

        // ==========================================
        // 5. SEEDER BOM (Resep untuk 2 Finished Good)
        // ==========================================
        // Resep 1: Gasket Vario
        $bom1 = BomHeader::create([
            'bom_code' => 'BOM-VARIO-01',
            'product_id' => $fg1->id,
            'notes' => 'Resep Standar Pabrik Vario',
            'is_active' => true,
        ]);
        BomDetail::create(['bom_header_id' => $bom1->id, 'material_id' => $rm3->id, 'quantity' => 0.5]); // Butuh 0.5 Lembar Asbes
        BomDetail::create(['bom_header_id' => $bom1->id, 'material_id' => $rm2->id, 'quantity' => 0.2]); // Butuh 0.2 Lembar Baja
        BomDetail::create(['bom_header_id' => $bom1->id, 'material_id' => $rm4->id, 'quantity' => 0.05]); // Butuh 0.05 Liter Lem
        BomDetail::create(['bom_header_id' => $bom1->id, 'material_id' => $rm5->id, 'quantity' => 1]); // Butuh 1 Kardus

        // Resep 2: Gasket Knalpot Supra
        $bom2 = BomHeader::create([
            'bom_code' => 'BOM-SUPRA-01',
            'product_id' => $fg2->id,
            'notes' => 'Resep Gasket Knalpot',
            'is_active' => true,
        ]);
        BomDetail::create(['bom_header_id' => $bom2->id, 'material_id' => $rm2->id, 'quantity' => 0.3]); // Butuh 0.3 Lembar Baja
        BomDetail::create(['bom_header_id' => $bom2->id, 'material_id' => $rm1->id, 'quantity' => 0.1]); // Butuh 0.1 Kg Karet

        // ==========================================
        // 6. SEEDER DOCUMENT TEMPLATES
        // ==========================================
        \App\Models\DocumentTemplate::create([
            'document_code' => 'PO',
            'document_name' => 'Purchase Order (Pesanan Pembelian)',
            'company_name' => 'PT. FUBORU INDONESIA',
            'company_address' => 'Jl. Raya Berbek Industri VII No. 12, Sidoarjo, Jawa Timur',
            'company_contact' => 'Telp: (031) 1234567 | Email: info@fuboru.co.id',
            'opening_text' => 'Dengan hormat, Melalui surat ini kami bermaksud memesan barang/material dengan rincian sebagai berikut:',
            'closing_text' => 'Mohon dikirimkan sesuai dengan estimasi tanggal pengiriman. Pembayaran akan dilakukan sesuai termin yang disepakati.',
            'signatory_name' => 'Budi Manager',
            'signatory_role' => 'Manager Procurement'
        ]);

        \App\Models\DocumentTemplate::create([
            'document_code' => 'SPK',
            'document_name' => 'Surat Perintah Kerja (Work Order)',
            'company_name' => 'PT. FUBORU INDONESIA',
            'company_address' => 'Jl. Raya Berbek Industri VII No. 12, Sidoarjo, Jawa Timur',
            'company_contact' => 'Telp: (031) 1234567 | Email: info@fuboru.co.id',
            'opening_text' => 'Diinstruksikan kepada tim produksi untuk segera melaksanakan pekerjaan dengan rincian berikut:',
            'closing_text' => 'Harap diselesaikan sesuai dengan target waktu dan menjaga standar Quality Control (QC).',
            'signatory_name' => 'Zidan Admin',
            'signatory_role' => 'Kepala Pabrik (Plant Manager)'
        ]);

        // ==========================================
        // 7. MEMANGGIL RAK SEEDER
        // ==========================================
        $this->call([
            RakSeeder::class,
        ]);
    }
}
