<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private $admin;
    private $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Fuboru',
            'email' => 'admin@fuboru.com',
            'password' => bcrypt('password123'),
            'role' => 'Admin'
        ]);

        $this->staff = User::create([
            'name' => 'Staff Biasa',
            'email' => 'staff@fuboru.com',
            'password' => bcrypt('password123'),
            'role' => 'Staff'
        ]);
    }

    /** @test */
    public function staff_tidak_bisa_akses_halaman_manajemen_user()
    {
        $response = $this->actingAs($this->staff)->get('/users');
        $response->assertRedirect('/dashboard');
    }

    /** @test */
    public function admin_bisa_akses_halaman_manajemen_user()
    {
        $response = $this->actingAs($this->admin)->get('/users');

        $response->assertStatus(200);
        $response->assertSee('Daftar Pengguna');
    }

    /** @test */
    public function admin_bisa_menambah_user_baru()
    {
        $response = $this->actingAs($this->admin)->post('/users', [
            'name' => 'Manager Baru',
            'email' => 'manager.baru@fuboru.com',
            'password' => 'password123',
            'role' => 'Manager'
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'email' => 'manager.baru@fuboru.com',
            'role' => 'Manager'
        ]);
    }

    /** @test */
    public function admin_gagal_tambah_user_jika_email_sudah_terpakai()
    {
        $response = $this->actingAs($this->admin)->post('/users', [
            'name' => 'Kloningan',
            'email' => 'admin@fuboru.com', // Email milik admin
            'password' => 'password123',
            'role' => 'Staff'
        ]);

        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function admin_bisa_update_data_user()
    {
        $response = $this->actingAs($this->admin)->put('/users/' . $this->staff->id, [
            'name' => 'Staff Naik Pangkat',
            'email' => 'staff@fuboru.com',
            'role' => 'Manager'
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'id' => $this->staff->id,
            'name' => 'Staff Naik Pangkat',
            'role' => 'Manager'
        ]);
    }

    /** @test */
    public function admin_gagal_update_jika_nama_kosong()
    {
        $response = $this->actingAs($this->admin)->put('/users/' . $this->staff->id, [
            'name' => '', // Wajib diisi
            'email' => 'staff@fuboru.com',
            'role' => 'Manager'
        ]);

        $response->assertSessionHasErrors('name');
    }

    /** @test */
    public function admin_bisa_menghapus_user()
    {
        $response = $this->actingAs($this->admin)->delete('/users/' . $this->staff->id);

        $response->assertRedirect('/users');
        $this->assertDatabaseMissing('users', [
            'id' => $this->staff->id
        ]);
    }
}
