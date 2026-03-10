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
    }
}
