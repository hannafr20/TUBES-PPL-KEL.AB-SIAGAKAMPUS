<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * TPA-28 (PBI-10): peristiwa yang dicatat otomatis ke audit trail dan filter tanggal.
 */
class AuditTrailEventsTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_login_gagal_tercatat_tanpa_menyimpan_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password-salah-123']);

        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.login_failed']);

        $log = AuditLog::where('action', 'auth.login_failed')->first();
        $this->assertStringContainsString($user->email, (string) $log->description);
        $this->assertStringNotContainsString('password-salah-123', (string) $log->description);
    }

    public function test_logout_tercatat(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout');

        $this->assertDatabaseHas('audit_logs', ['action' => 'auth.logout']);
    }

    public function test_audit_logger_menyimpan_aksi_dan_pelaku(): void
    {
        $admin = $this->userWithRole('admin');

        AuditLogger::log('report.deleted', 'Laporan uji dihapus', $admin->id);

        $this->assertDatabaseHas('audit_logs', [
            'action'      => 'report.deleted',
            'description' => 'Laporan uji dihapus',
            'user_id'     => $admin->id,
        ]);
    }

    public function test_filter_tanggal_menyembunyikan_log_di_luar_rentang(): void
    {
        $admin = $this->userWithRole('admin');
        AuditLogger::log('report.deleted', 'Aksi uji tersembunyi', $admin->id);

        $this->actingAs($admin)
            ->get('/admin/audit-logs?date_from=2999-01-01')
            ->assertOk()
            ->assertDontSee('Aksi uji tersembunyi');

        $this->actingAs($admin)
            ->get('/admin/audit-logs?date_from=2000-01-01')
            ->assertOk()
            ->assertSee('Aksi uji tersembunyi');
    }

    public function test_log_tidak_bisa_dihapus_lewat_model(): void
    {
        AuditLogger::log('report.deleted', 'Tidak boleh hilang');

        $log = AuditLog::where('description', 'Tidak boleh hilang')->first();

        $this->assertFalse($log->delete());
        $this->assertDatabaseHas('audit_logs', ['description' => 'Tidak boleh hilang']);
    }
}