<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * TPA-22 (PBI-05): bukti foto wajib dan tinggi air memakai patokan visual.
 */
class ReportSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'nama'          => 'Mahasiswa Uji',
            'nim'           => '1301213088',
            'jurusan'       => 'Sistem Informasi',
            'lokasi'        => 'Gedung Kuliah Terpadu TULT',
            'location_type' => 'gedung',
            'latitude'      => -6.9745,
            'longitude'     => 107.6302,
            'water_level'   => 'lutut',
            'pengaduan'     => 'Air menggenang cukup tinggi di depan gedung.',
            'photo'         => UploadedFile::fake()->image('banjir.jpg'),
        ], $override);
    }

    public function test_foto_bukti_wajib_diunggah(): void
    {
        $data = $this->payload();
        unset($data['photo']);

        $this->actingAs(User::factory()->create())
            ->post('/lapor-banjir', $data)
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_berkas_selain_gambar_ditolak(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/lapor-banjir', $this->payload([
                'photo' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('photo');

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_tinggi_air_wajib_dipilih(): void
    {
        $data = $this->payload();
        unset($data['water_level']);

        $this->actingAs(User::factory()->create())
            ->post('/lapor-banjir', $data)
            ->assertSessionHasErrors('water_level');

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_tinggi_air_dalam_sentimeter_ditolak(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/lapor-banjir', $this->payload(['water_level' => '45 cm']))
            ->assertSessionHasErrors('water_level');

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_laporan_tersimpan_dengan_foto_dan_patokan_visual(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/lapor-banjir', $this->payload(['water_level' => 'lutut']))
            ->assertSessionHasNoErrors();

        $report = Report::firstOrFail();

        $this->assertSame($user->id, $report->user_id);
        $this->assertSame('pending', $report->status);
        $this->assertSame(Report::depthFromLevel('lutut'), $report->water_depth_cm);
        $this->assertSame('Setinggi lutut', $report->depthLabel());
        Storage::disk('public')->assertExists($report->photo_path);
    }
}