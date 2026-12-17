<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * TPA-22 (PBI-05): verifikasi, penolakan, hapus, pencarian, dan filter laporan banjir.
 */
class ReportManagementTest extends TestCase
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
            'lokasi'         => 'Lokasi Alfa',
            'location_type'  => 'manual',
            'pengaduan'      => 'Air menggenang.',
            'water_depth_cm' => 25,
            'status'         => Report::STATUS_PENDING,
        ], $override));
    }

    public function test_admin_dapat_memverifikasi_laporan(): void
    {
        $admin = $this->userWithRole('admin');
        $report = $this->makeReport();

        $this->actingAs($admin)
            ->patch('/admin/reports/' . $report->id . '/status', ['status' => 'verified'])
            ->assertRedirect(route('admin.reports.show', $report));

        $report->refresh();
        $this->assertSame('verified', $report->status);
        $this->assertSame($admin->id, $report->reviewed_by);
        $this->assertNotNull($report->reviewed_at);
    }

    public function test_menolak_tanpa_alasan_gagal(): void
    {
        $report = $this->makeReport();

        $this->actingAs($this->userWithRole('admin'))
            ->patch('/admin/reports/' . $report->id . '/status', ['status' => 'rejected'])
            ->assertSessionHasErrors('rejection_reason');

        $this->assertSame('pending', $report->fresh()->status);
    }

    public function test_menolak_dengan_alasan_tersimpan(): void
    {
        $report = $this->makeReport();

        $this->actingAs($this->userWithRole('admin'))
            ->patch('/admin/reports/' . $report->id . '/status', [
                'status'           => 'rejected',
                'rejection_reason' => 'Foto tidak jelas.',
            ])
            ->assertSessionHasNoErrors();

        $report->refresh();
        $this->assertSame('rejected', $report->status);
        $this->assertSame('Foto tidak jelas.', $report->rejection_reason);
    }

    public function test_status_tidak_valid_ditolak(): void
    {
        $report = $this->makeReport();

        $this->actingAs($this->userWithRole('admin'))
            ->patch('/admin/reports/' . $report->id . '/status', ['status' => 'ngawur'])
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $report->fresh()->status);
    }

    public function test_alasan_penolakan_dihapus_saat_status_berubah(): void
    {
        $report = $this->makeReport([
            'status'           => Report::STATUS_REJECTED,
            'rejection_reason' => 'Foto tidak jelas.',
        ]);

        $this->actingAs($this->userWithRole('admin'))
            ->patch('/admin/reports/' . $report->id . '/status', ['status' => 'verified']);

        $report->refresh();
        $this->assertSame('verified', $report->status);
        $this->assertNull($report->rejection_reason);
    }

    public function test_perubahan_status_tercatat_di_audit_log(): void
    {
        $report = $this->makeReport();

        $this->actingAs($this->userWithRole('admin'))
            ->patch('/admin/reports/' . $report->id . '/status', ['status' => 'handling']);

        $this->assertDatabaseHas('audit_logs', ['action' => 'report.status_updated']);
    }

    public function test_mahasiswa_tidak_bisa_mengubah_status(): void
    {
        $report = $this->makeReport();

        $this->actingAs($this->userWithRole('mahasiswa'))
            ->patch('/admin/reports/' . $report->id . '/status', ['status' => 'verified'])
            ->assertForbidden();

        $this->assertSame('pending', $report->fresh()->status);
    }

    public function test_admin_dapat_menghapus_laporan_secara_soft_delete(): void
    {
        $report = $this->makeReport();

        $this->actingAs($this->userWithRole('admin'))
            ->delete('/admin/reports/' . $report->id)
            ->assertRedirect(route('admin.reports.index'));

        $this->assertSoftDeleted('reports', ['id' => $report->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'report.deleted']);
    }

    public function test_pencarian_menyaring_laporan(): void
    {
        $this->makeReport(['lokasi' => 'Lokasi Alfa']);
        $this->makeReport(['lokasi' => 'Lokasi Beta']);

        $this->actingAs($this->userWithRole('admin'))
            ->get('/admin/reports?q=Alfa')
            ->assertOk()
            ->assertSee('Lokasi Alfa')
            ->assertDontSee('Lokasi Beta');
    }

    public function test_filter_status_menyaring_laporan(): void
    {
        $this->makeReport(['lokasi' => 'Lokasi Alfa', 'status' => Report::STATUS_VERIFIED]);
        $this->makeReport(['lokasi' => 'Lokasi Beta', 'status' => Report::STATUS_PENDING]);

        $this->actingAs($this->userWithRole('admin'))
            ->get('/admin/reports?status=verified')
            ->assertOk()
            ->assertSee('Lokasi Alfa')
            ->assertDontSee('Lokasi Beta');
    }
}