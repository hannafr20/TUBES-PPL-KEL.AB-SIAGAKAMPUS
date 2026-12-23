<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * TPA-3 (PBI-03): admin hanya meninjau; identitas pelapor tidak dapat diubah dari menu admin.
 */
class ReportIntegrityTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::findOrCreate('admin', 'web');
        $user = User::factory()->create();
        $user->assignRole('admin');

        return $user;
    }

    private function makeReport(): Report
    {
        return Report::create([
            'nama'           => 'Pelapor Asli',
            'nim'            => '1301213088',
            'jurusan'        => 'Sistem Informasi',
            'lokasi'         => 'Lokasi Alfa',
            'location_type'  => 'gedung',
            'pengaduan'      => 'Air menggenang.',
            'water_depth_cm' => 30,
            'status'         => Report::STATUS_PENDING,
        ]);
    }

    public function test_identitas_pelapor_tidak_berubah_saat_status_diperbarui(): void
    {
        $report = $this->makeReport();

        $this->actingAs($this->admin())
            ->patch('/admin/reports/' . $report->id . '/status', [
                'status'  => 'verified',
                'nama'    => 'Nama Palsu',
                'nim'     => '9999999999',
                'jurusan' => 'Jurusan Palsu',
            ]);

        $report->refresh();

        $this->assertSame('verified', $report->status);
        $this->assertSame('Pelapor Asli', $report->nama);
        $this->assertSame('1301213088', $report->nim);
        $this->assertSame('Sistem Informasi', $report->jurusan);
    }

    public function test_tidak_ada_route_untuk_mengubah_data_laporan(): void
    {
        $report = $this->makeReport();
        $admin = $this->admin();

        $this->actingAs($admin)->patch('/admin/reports/' . $report->id, ['nama' => 'Baru'])->assertStatus(405);
        $this->actingAs($admin)->put('/admin/reports/' . $report->id, ['nama' => 'Baru'])->assertStatus(405);

        $this->assertSame('Pelapor Asli', $report->fresh()->nama);
    }

    public function test_detail_menampilkan_patokan_visual_bukan_sentimeter(): void
    {
        $report = $this->makeReport();

        $this->actingAs($this->admin())
            ->get('/admin/reports/' . $report->id)
            ->assertOk()
            ->assertSee('Setinggi betis');
    }
}