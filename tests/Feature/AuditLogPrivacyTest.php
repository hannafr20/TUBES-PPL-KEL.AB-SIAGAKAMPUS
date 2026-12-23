<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * TPA-28 (PBI-10): IP/perangkat tidak ditampilkan utuh dan label aksi jelas.
 */
class AuditLogPrivacyTest extends TestCase
{
    use RefreshDatabase;

    private const CHROME_WINDOWS = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';

    private function admin(): User
    {
        Role::findOrCreate('admin', 'web');
        $user = User::factory()->create();
        $user->assignRole('admin');

        return $user;
    }

    public function test_halaman_menyamarkan_ip_dan_meringkas_perangkat(): void
    {
        $admin = $this->admin();

        AuditLog::create([
            'user_id'     => $admin->id,
            'action'      => 'auth.login',
            'description' => 'Login uji',
            'ip_address'  => '203.0.113.45',
            'user_agent'  => self::CHROME_WINDOWS,
        ]);

        $this->actingAs($admin)
            ->get('/admin/audit-logs')
            ->assertOk()
            ->assertSee('203.0.*.*')
            ->assertDontSee('203.0.113.45')
            ->assertSee('Chrome di Windows')
            ->assertDontSee('Mozilla/5.0');
    }

    public function test_halaman_menampilkan_label_aksi_yang_jelas(): void
    {
        $admin = $this->admin();

        AuditLog::create(['user_id' => $admin->id, 'action' => 'auth.login', 'description' => 'a']);
        AuditLog::create(['user_id' => $admin->id, 'action' => 'user.role_changed', 'description' => 'b']);
        AuditLog::create(['user_id' => $admin->id, 'action' => 'report.status_updated', 'description' => 'c']);

        $this->actingAs($admin)
            ->get('/admin/audit-logs')
            ->assertSee('Login berhasil')
            ->assertSee('Perubahan peran pengguna')
            ->assertSee('Perubahan status laporan banjir');
    }

    public function test_label_aksi_untuk_setiap_aksi_yang_dikenal(): void
    {
        foreach (AuditLog::ACTION_LABELS as $action => $label) {
            $this->assertSame($label, (new AuditLog(['action' => $action]))->actionLabel(), $action);
        }
    }

    public function test_label_aksi_tidak_dikenal_dibuat_terbaca(): void
    {
        $this->assertSame('Modul baru aksi lain', (new AuditLog(['action' => 'modul_baru.aksi_lain']))->actionLabel());
    }

    public function test_ip_disamarkan(): void
    {
        $this->assertSame('192.168.*.*', (new AuditLog(['ip_address' => '192.168.1.20']))->maskedIp());
        $this->assertSame('2001:db8:*', (new AuditLog(['ip_address' => '2001:db8:85a3::8a2e:370:7334']))->maskedIp());
        $this->assertSame('—', (new AuditLog(['ip_address' => null]))->maskedIp());
    }

    public function test_perangkat_diringkas(): void
    {
        $edge = self::CHROME_WINDOWS . ' Edg/120.0.0.0';
        $android = 'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Mobile Safari/537.36';
        $iphone = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1';

        $this->assertSame('Chrome di Windows', (new AuditLog(['user_agent' => self::CHROME_WINDOWS]))->deviceLabel());
        $this->assertSame('Edge di Windows', (new AuditLog(['user_agent' => $edge]))->deviceLabel());
        $this->assertSame('Chrome di Android', (new AuditLog(['user_agent' => $android]))->deviceLabel());
        $this->assertSame('Safari di iOS', (new AuditLog(['user_agent' => $iphone]))->deviceLabel());
        $this->assertSame('—', (new AuditLog(['user_agent' => null]))->deviceLabel());
    }

    public function test_ip_asli_tetap_tersimpan_dan_bisa_dicari(): void
    {
        $admin = $this->admin();

        AuditLog::create(['user_id' => $admin->id, 'action' => 'auth.login', 'description' => 'Login uji', 'ip_address' => '203.0.113.45']);

        $this->assertDatabaseHas('audit_logs', ['ip_address' => '203.0.113.45']);

        $this->actingAs($admin)
            ->get('/admin/audit-logs?q=203.0.113.45')
            ->assertOk()
            ->assertSee('Login uji');
    }
}