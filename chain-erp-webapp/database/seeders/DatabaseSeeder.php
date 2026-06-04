<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            UnitSeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class,
            BomSeeder::class,
            ProductSupplierSeeder::class, // TAMBAHAN BARU
            MpsSeeder::class,             // TAMBAHAN BARU
            DocumentTemplateSeeder::class,
            RakSeeder::class,
            OverdueWorkOrderSeeder::class,
        ]);
    }
}
