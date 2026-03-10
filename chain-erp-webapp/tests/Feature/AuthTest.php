<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase; // Ini supaya database bersih kembali setiap kali test selesai

    /** @test */
    public function user_bisa_melihat_halaman_login()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Silakan Login');
    }

    /** @test */
    public function user_bisa_login_dengan_data_valid()
    {
        // 1. Siapkan User dummy
        $user = User::create([
            'name' => 'Zidan Tester',
            'email' => 'test@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'Admin'
        ]);

        // 2. Simulasi isi form login
        $response = $this->post('/login', [
            'email' => 'test@gmail.com',
            'password' => 'password123',
        ]);

        // 3. Pastikan diarahkan ke dashboard
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/dashboard');
    }

    /** @test */
    public function user_tidak_bisa_login_dengan_password_salah()
    {
        $user = User::create([
            'name' => 'Zidan Tester',
            'email' => 'test@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'Admin'
        ]);

        $response = $this->post('/login', [
            'email' => 'test@gmail.com',
            'password' => 'salah_password',
        ]);

        // Pastikan gagal login
        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }
}
