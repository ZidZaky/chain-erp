<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            UnitSeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class, // Harus setelah UnitSeeder
            BomSeeder::class,     // Harus setelah ProductSeeder
            DocumentTemplateSeeder::class,
            RakSeeder::class,     // Seeder lama kamu

            // PurchaseOrderSeeder::class, // Jika nanti mau diaktifkan
        ]);
    }
}
