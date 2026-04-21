<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Zidan Admin', 'email' => 'admin@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Admin']);
        User::create(['name' => 'dk', 'email' => 'dkadmin@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Admin']);
        User::create(['name' => 'Budi Manager', 'email' => 'manager@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Manager']);
        User::create(['name' => 'Siti Staff', 'email' => 'staff@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Staff Gudang']);
        User::create(['name' => 'Udin Gudang', 'email' => 'udin@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Staff Gudang']);
        User::create(['name' => 'Asep QC', 'email' => 'asep@gmail.com', 'password' => Hash::make('password123'), 'role' => 'Staff QC']);
    }
}
