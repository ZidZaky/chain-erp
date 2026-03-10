<?php

namespace Tests\Feature;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitManagementTest extends TestCase
{
    use RefreshDatabase;

    private $manager;

    protected function setUp(): void
    {
        parent::setUp();
        // Sesuai FR06, Manager/Staff punya akses
        $this->manager = User::create([
            'name' => 'Manager Produksi',
            'email' => 'manager@fuboru.com',
            'password' => bcrypt('password123'),
            'role' => 'Manager'
        ]);
    }

    /** @test */
    public function positif_manager_bisa_akses_halaman_index_satuan()
    {
        $response = $this->actingAs($this->manager)->get('/units');
        $response->assertStatus(200);
        $response->assertSee('Master Satuan');
    }

    /** @test */
    public function positif_manager_bisa_menambah_satuan_baru()
    {
        $response = $this->actingAs($this->manager)->post('/units', [
            'name' => 'Kilogram',
            'symbol' => 'Kg'
        ]);

        $response->assertRedirect('/units');
        $this->assertDatabaseHas('units', [
            'name' => 'Kilogram',
            'symbol' => 'Kg'
        ]);
    }

    /** @test */
    public function negatif_gagal_tambah_satuan_jika_data_kosong()
    {
        $response = $this->actingAs($this->manager)->post('/units', [
            'name' => '', // Sengaja dikosongkan
            'symbol' => ''
        ]);

        $response->assertSessionHasErrors(['name', 'symbol']);
    }

    /** @test */
    public function positif_manager_bisa_update_satuan()
    {
        $unit = Unit::create(['name' => 'Lusin', 'symbol' => 'Lsn']);

        $response = $this->actingAs($this->manager)->put('/units/' . $unit->id, [
            'name' => 'Lusin Update',
            'symbol' => 'LSN'
        ]);

        $response->assertRedirect('/units');
        $this->assertDatabaseHas('units', [
            'id' => $unit->id,
            'name' => 'Lusin Update'
        ]);
    }

    /** @test */
    public function positif_manager_bisa_menghapus_satuan()
    {
        $unit = Unit::create(['name' => 'Karton', 'symbol' => 'Krt']);

        $response = $this->actingAs($this->manager)->delete('/units/' . $unit->id);

        $response->assertRedirect('/units');
        $this->assertDatabaseMissing('units', ['id' => $unit->id]);
    }
}
