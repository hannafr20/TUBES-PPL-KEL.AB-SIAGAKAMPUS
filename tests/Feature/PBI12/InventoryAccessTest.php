<?php

namespace Tests\Feature\PBI12;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InventoryAccessTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        Role::findOrCreate($role, 'web');

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/inventaris')
            ->assertRedirect('/login');
    }

    public function test_mahasiswa_bisa_membuka_inventaris(): void
    {
        $this->actingAs($this->userWithRole('mahasiswa'))
            ->get('/inventaris')
            ->assertOk();
    }

    public function test_admin_bisa_membuka_inventaris(): void
    {
        $this->actingAs($this->userWithRole('admin'))
            ->get('/inventaris')
            ->assertOk();
    }

    public function test_mahasiswa_tidak_bisa_menambah_inventaris(): void
    {
        $this->actingAs($this->userWithRole('mahasiswa'))
            ->post('/inventaris', [
                'lokasi' => 'Gedung Bangkit',
                'location_type' => 'gedung',
                'atribut' => 'Perahu Karet',
                'jumlah' => 10,
            ])
            ->assertForbidden();
    }
}