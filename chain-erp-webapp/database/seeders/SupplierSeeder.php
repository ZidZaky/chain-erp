<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create(['code' => 'SUP-001', 'name' => 'PT. Karet Nusantara', 'contact_person' => 'Bpk. Joko', 'phone' => '081234567890', 'city' => 'Surabaya']);
        Supplier::create(['code' => 'SUP-002', 'name' => 'CV. Baja Indo', 'contact_person' => 'Ibu Rina', 'phone' => '081298765432', 'city' => 'Sidoarjo']);
        Supplier::create(['code' => 'SUP-003', 'name' => 'UD. Kimia Maju', 'contact_person' => 'Bpk. Andi', 'phone' => '085612345678', 'city' => 'Gresik']);
        Supplier::create(['code' => 'SUP-004', 'name' => 'PT. Kemasan Jaya', 'contact_person' => 'Bpk. Budi', 'phone' => '081333444555', 'city' => 'Surabaya']);
        Supplier::create(['code' => 'SUP-005', 'name' => 'CV. Asbes Mandiri', 'contact_person' => 'Ibu Citra', 'phone' => '082211223344', 'city' => 'Pasuruan']);
    }
}
