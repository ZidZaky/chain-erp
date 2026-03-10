<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat Akun Admin
        User::create([
            'name' => 'Zidan Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'), // Passwordnya: password123
            'role' => 'Admin',
        ]);

        User::create([
            'name' => 'dk',
            'email' => 'dkadmin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
        ]);

        // Buat Akun Manager
        User::create([
            'name' => 'Budi Manager',
            'email' => 'manager@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Manager',
        ]);

        // Buat Akun Staff
        User::create([
            'name' => 'Siti Staff',
            'email' => 'staff@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Staff',
        ]);
        User::create([
            'name' => 'Udin Gudang',
            'email' => 'Udin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Staff Gudang',
        ]);
        User::create([
            'name' => 'Asep QC',
            'email' => 'asep@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Staff QC',
        ]);
    }
}
