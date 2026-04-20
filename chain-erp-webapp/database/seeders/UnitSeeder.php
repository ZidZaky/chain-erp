<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        Unit::create(['name' => 'Pieces', 'symbol' => 'Pcs']);
        Unit::create(['name' => 'Kilogram', 'symbol' => 'Kg']);
        Unit::create(['name' => 'Lembar', 'symbol' => 'Lbr']);
        Unit::create(['name' => 'Liter', 'symbol' => 'Ltr']);
        Unit::create(['name' => 'Box', 'symbol' => 'Box']);
    }
}
