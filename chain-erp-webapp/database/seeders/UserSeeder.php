<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Zidan Admin', 'password' => Hash::make('password123'), 'role' => 'Admin']
        );
        User::updateOrCreate(
            ['email' => 'dkadmin@gmail.com'],
            ['name' => 'dk', 'password' => Hash::make('password123'), 'role' => 'Admin']
        );
        User::updateOrCreate(
            ['email' => 'manager@gmail.com'],
            ['name' => 'Budi Manager', 'password' => Hash::make('password123'), 'role' => 'Manager']
        );
        User::updateOrCreate(
            ['email' => 'staff@gmail.com'],
            ['name' => 'Siti Staff', 'password' => Hash::make('password123'), 'role' => 'Staff Gudang']
        );
        User::updateOrCreate(
            ['email' => 'udin@gmail.com'],
            ['name' => 'Udin Gudang', 'password' => Hash::make('password123'), 'role' => 'Staff Gudang']
        );
        User::updateOrCreate(
            ['email' => 'asep@gmail.com'],
            ['name' => 'Asep QC', 'password' => Hash::make('password123'), 'role' => 'Staff QC']
        );
    }
}
