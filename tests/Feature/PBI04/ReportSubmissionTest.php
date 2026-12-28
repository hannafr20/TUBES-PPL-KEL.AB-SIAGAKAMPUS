<?php

namespace Tests\Feature\PBI04;

use App\Models\User;
use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private function validReportData(): array
    {
        return [
            'nama' => 'Pengguna Uji',
            'nim' => '1020224001',
            'jurusan' => 'Sistem Informasi',
            'lokasi' => 'Gedung Kuliah A',
            'location_type' => 'gedung',
            'latitude' => -6.9733000,
            'longitude' => 107.6305000,
            'pengaduan' => 'Terjadi genangan air di area gedung.',
            'photo' => UploadedFile::fake()->image('banjir.jpg'),
        ];
    }

    public function test_pengguna_login_dapat_mengirim_laporan(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(
            route('reports.store'),
            $this->validReportData()
        );

        $response->assertCreated();

        $this->assertDatabaseHas('reports', [
            'user_id' => $user->id,
            'nama' => 'Pengguna Uji',
            'status' => Report::STATUS_PENDING,
        ]);

        $report = Report::where('user_id', $user->id)->first();

        Storage::disk('public')->assertExists($report->photo_path);
    }

    public function test_laporan_tanpa_data_wajib_ditolak(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $data = $this->validReportData();
        unset($data['lokasi']);

        $response = $this->actingAs($user)->postJson(
            route('reports.store'),
            $data
        );

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['lokasi']);

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_nim_tidak_valid_ditolak(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $data = $this->validReportData();
        $data['nim'] = '12345';

        $response = $this->actingAs($user)->postJson(
            route('reports.store'),
            $data
        );

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['nim']);
    }

    public function test_tamu_tidak_dapat_mengirim_laporan(): void
    {
        $response = $this->postJson(
            route('reports.store'),
            $this->validReportData()
        );

        $response->assertUnauthorized();
    }
}