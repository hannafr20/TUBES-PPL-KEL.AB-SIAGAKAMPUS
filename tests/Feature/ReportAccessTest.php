<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * TPA-22 (PBI-05): akses halaman manajemen laporan banjir (khusus admin).
 */
class ReportAccessTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function makeReport(array $override = []): Report
    {
        return Report::create(array_merge([
            'nama'           => 'Mahasiswa Uji',
            'nim'            => '1301220001',
            'jurusan'        => 'Sistem Informasi',
            'lokasi'         => 'Gedung Tokong Nanas',
            'location_type'  => 'manual',
            'pengaduan'      => 'Air menggenang di depan gedung.',
            'water_depth_cm' => 25,
            'status'         => Report::STATUS_PENDING,
        ], $override));
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/reports')->assertRedirect('/login');
    }

    public function test_mahasiswa_ditolak_membuka_daftar_laporan(): void
    {
        $this->actingAs($this->userWithRole('mahasiswa'))
            ->get('/admin/reports')
            ->assertForbidden();
    }

    public function test_admin_bisa_membuka_daftar_laporan(): void
    {
        $this->makeReport(['lokasi' => 'Perpustakaan Telkom']);

        $this->actingAs($this->userWithRole('admin'))
            ->get('/admin/reports')
            ->assertOk()
            ->assertSee('Perpustakaan Telkom');
    }

    public function test_admin_bisa_membuka_detail_laporan(): void
    {
        $report = $this->makeReport();

        $this->actingAs($this->userWithRole('admin'))
            ->get('/admin/reports/' . $report->id)
            ->assertOk()
            ->assertSee('Gedung Tokong Nanas');
    }
}