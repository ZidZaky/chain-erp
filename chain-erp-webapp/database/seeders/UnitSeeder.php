<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        Unit::updateOrCreate(['symbol' => 'Pcs'], ['name' => 'Pieces']);
        Unit::updateOrCreate(['symbol' => 'Kg'], ['name' => 'Kilogram']);
        Unit::updateOrCreate(['symbol' => 'Lbr'], ['name' => 'Lembar']);
        Unit::updateOrCreate(['symbol' => 'Ltr'], ['name' => 'Liter']);
        Unit::updateOrCreate(['symbol' => 'Box'], ['name' => 'Box']);
    }
}
