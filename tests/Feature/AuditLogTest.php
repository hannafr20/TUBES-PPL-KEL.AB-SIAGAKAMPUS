<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuditLogTest extends TestCase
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
        $this->get('/admin/audit-logs')->assertRedirect('/login');
    }

    public function test_non_admin_ditolak(): void
    {
        $this->actingAs($this->userWithRole('mahasiswa'))
            ->get('/admin/audit-logs')
            ->assertForbidden();
    }

    public function test_admin_bisa_membuka_dan_melihat_log(): void
    {
        $admin = $this->userWithRole('admin');
        AuditLogger::log('report.deleted', 'Laporan uji dihapus', $admin->id);

        $this->actingAs($admin)
            ->get('/admin/audit-logs')
            ->assertOk()
            ->assertSee('Laporan uji dihapus');
    }

    public function test_pencarian_menyaring_log(): void
    {
        $admin = $this->userWithRole('admin');
        AuditLogger::log('auth.login', 'cocok-xyz', $admin->id);
        AuditLogger::log('auth.logout', 'tidak-relevan', $admin->id);

        $this->actingAs($admin)
            ->get('/admin/audit-logs?q=cocok-xyz')
            ->assertSee('cocok-xyz')
            ->assertDontSee('tidak-relevan');
    }

    public function test_login_tercatat(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);

        $this->assertDatabaseHas('audit_logs', ['user_id' => $user->id, 'action' => 'auth.login']);
    }

    public function test_log_tidak_bisa_diubah_atau_dihapus(): void
    {
        AuditLogger::log('auth.login', 'permanen');
        $log = AuditLog::first();

        $log->update(['action' => 'diubah']);
        $log->delete();

        $this->assertDatabaseHas('audit_logs', ['id' => $log->id, 'action' => 'auth.login']);
    }
}