<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * TPA-3 (PBI-03): edit data akun dan hapus akun oleh admin.
 */
class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_admin_bisa_membuka_form_edit_akun(): void
    {
        $target = $this->userWithRole('mahasiswa');

        $this->actingAs($this->userWithRole('admin'))
            ->get('/admin/users/' . $target->id . '/edit')
            ->assertOk()
            ->assertSee($target->email);
    }

    public function test_admin_bisa_mengubah_nama_dan_email(): void
    {
        $target = $this->userWithRole('mahasiswa');

        $this->actingAs($this->userWithRole('admin'))
            ->put('/admin/users/' . $target->id, ['name' => 'Nama Baru', 'email' => 'baru@student.telkomuniversity.ac.id'])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => 'Nama Baru', 'email' => 'baru@student.telkomuniversity.ac.id']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.updated']);
    }

    public function test_email_milik_akun_lain_ditolak(): void
    {
        $target = $this->userWithRole('mahasiswa');
        $other = $this->userWithRole('dosen');

        $this->actingAs($this->userWithRole('admin'))
            ->put('/admin/users/' . $target->id, ['name' => $target->name, 'email' => $other->email])
            ->assertSessionHasErrors('email');
    }

    public function test_email_sendiri_boleh_disimpan_ulang(): void
    {
        $target = $this->userWithRole('mahasiswa');

        $this->actingAs($this->userWithRole('admin'))
            ->put('/admin/users/' . $target->id, ['name' => 'Nama Lain', 'email' => $target->email])
            ->assertSessionHasNoErrors();

        $this->assertSame('Nama Lain', $target->fresh()->name);
    }

    public function test_nama_dan_email_wajib_valid(): void
    {
        $target = $this->userWithRole('mahasiswa');

        $this->actingAs($this->userWithRole('admin'))
            ->put('/admin/users/' . $target->id, ['name' => '', 'email' => 'bukan-email'])
            ->assertSessionHasErrors(['name', 'email']);
    }

    public function test_admin_bisa_menghapus_akun_secara_soft_delete(): void
    {
        $target = $this->userWithRole('mahasiswa');

        $this->actingAs($this->userWithRole('admin'))
            ->delete('/admin/users/' . $target->id)
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('users', ['id' => $target->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.deleted']);
    }

    public function test_admin_tidak_bisa_menghapus_akunnya_sendiri(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->delete('/admin/users/' . $admin->id)
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted('users', ['id' => $admin->id]);
    }

    public function test_akun_yang_dihapus_tidak_bisa_login(): void
    {
        $target = User::factory()->create();
        $target->delete();

        $this->post('/login', ['email' => $target->email, 'password' => 'password']);

        $this->assertGuest();
    }

    public function test_non_admin_tidak_bisa_mengubah_atau_menghapus_akun(): void
    {
        $target = $this->userWithRole('mahasiswa');
        $dosen = $this->userWithRole('dosen');

        $this->actingAs($dosen)->put('/admin/users/' . $target->id, ['name' => 'X', 'email' => 'x@example.com'])->assertForbidden();
        $this->actingAs($dosen)->delete('/admin/users/' . $target->id)->assertForbidden();

        $this->assertNotSoftDeleted('users', ['id' => $target->id]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $target = $this->userWithRole('mahasiswa');

        $this->delete('/admin/users/' . $target->id)->assertRedirect('/login');
    }
}