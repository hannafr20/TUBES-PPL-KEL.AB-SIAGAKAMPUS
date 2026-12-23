<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * TPA-3 (PBI-03): RBAC admin, dosen, mahasiswa.
 */
class RbacTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        foreach (['admin', 'dosen', 'mahasiswa'] as $r) {
            Role::findOrCreate($r, 'web');
        }

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_dosen_dan_mahasiswa_ditolak_membuka_kelola_user(): void
    {
        $this->actingAs($this->userWithRole('dosen'))
            ->get('/admin/users')
            ->assertForbidden();

        $this->actingAs($this->userWithRole('mahasiswa'))
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_admin_bisa_membuka_kelola_user(): void
    {
        $this->actingAs($this->userWithRole('admin'))
            ->get('/admin/users')
            ->assertOk();
    }

    public function test_admin_bisa_mengubah_role_user_lain(): void
    {
        $admin = $this->userWithRole('admin');
        $target = $this->userWithRole('mahasiswa');

        $this->actingAs($admin)
            ->patch('/admin/users/' . $target->id, ['role' => 'dosen'])
            ->assertSessionHas('success');

        $this->assertTrue($target->fresh()->hasRole('dosen'));
        $this->assertFalse($target->fresh()->hasRole('mahasiswa'));
    }

    public function test_admin_tidak_bisa_mengubah_role_akunnya_sendiri(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->patch('/admin/users/' . $admin->id, ['role' => 'mahasiswa'])
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->hasRole('admin'));
    }

    public function test_role_yang_tidak_dikenal_ditolak(): void
    {
        $admin = $this->userWithRole('admin');
        $target = $this->userWithRole('mahasiswa');

        $this->actingAs($admin)
            ->patch('/admin/users/' . $target->id, ['role' => 'superadmin'])
            ->assertSessionHasErrors('role');

        $this->assertTrue($target->fresh()->hasRole('mahasiswa'));
    }

    public function test_mahasiswa_tidak_bisa_mengubah_role(): void
    {
        $mahasiswa = $this->userWithRole('mahasiswa');
        $target = $this->userWithRole('mahasiswa');

        $this->actingAs($mahasiswa)
            ->patch('/admin/users/' . $target->id, ['role' => 'admin'])
            ->assertForbidden();

        $this->assertFalse($target->fresh()->hasRole('admin'));
    }

    public function test_perubahan_role_tercatat_di_audit_log(): void
    {
        $admin = $this->userWithRole('admin');
        $target = $this->userWithRole('mahasiswa');

        $this->actingAs($admin)
            ->patch('/admin/users/' . $target->id, ['role' => 'dosen']);

        $this->assertDatabaseHas('audit_logs', ['action' => 'user.role_changed']);
    }
}