<?php

namespace Tests\Feature;

use App\Models\Cuaca;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CuacaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * @return array<string, mixed>
     */
    private function fakeForecastPayload(): array
    {
        return [
            'current' => [
                'temperature_2m' => 27.4,
                'apparent_temperature' => 29.1,
                'relative_humidity_2m' => 78,
                'weather_code' => 61,
                'wind_speed_10m' => 12.3,
            ],
            'daily' => [
                'time' => ['2026-12-22', '2026-12-23'],
                'weather_code' => [61, 2],
                'temperature_2m_min' => [21.0, 20.5],
                'temperature_2m_max' => [29.0, 30.0],
                'precipitation_probability_max' => [80, 30],
            ],
        ];
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('cuaca.index'))
            ->assertRedirect(route('login'));
    }

    public function test_halaman_cuaca_tampil_tanpa_query(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('cuaca.index'))
            ->assertOk()
            ->assertSee('Prakiraan Cuaca');
    }

    public function test_nama_kota_terlalu_pendek_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('cuaca.index', ['kota' => 'a']))
            ->assertSessionHasErrors('kota');
    }

    public function test_pencarian_kota_berhasil_dan_tersimpan_di_riwayat(): void
    {
        Http::fake([
            'geocoding-api.open-meteo.com/*' => Http::response([
                'results' => [[
                    'name' => 'Bandung',
                    'country' => 'Indonesia',
                    'latitude' => -6.9175,
                    'longitude' => 107.6191,
                ]],
            ]),
            'api.open-meteo.com/*' => Http::response($this->fakeForecastPayload()),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('cuaca.index', ['kota' => 'Bandung']))
            ->assertOk()
            ->assertSee('Bandung, Indonesia')
            ->assertSee('Hujan ringan')
            ->assertSee('27°C');

        // Pencarian ulang tidak menduplikasi riwayat.
        $this->actingAs($user)
            ->get(route('cuaca.index', ['kota' => 'Bandung']))
            ->assertOk();

        $this->assertSame(1, Cuaca::where('kota', 'Bandung')->count());
        $this->assertDatabaseHas('riwayat_cuaca', [
            'kota' => 'Bandung',
            'negara' => 'Indonesia',
        ]);
    }

    public function test_kota_tidak_ditemukan_menampilkan_pesan_error(): void
    {
        Http::fake([
            'geocoding-api.open-meteo.com/*' => Http::response(['results' => []]),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('cuaca.index', ['kota' => 'KotaFiktifXYZ']))
            ->assertOk()
            ->assertSee('tidak ditemukan');
    }

    public function test_kegagalan_koneksi_ditangani_dengan_aman(): void
    {
        Http::fake([
            'geocoding-api.open-meteo.com/*' => fn () => throw new ConnectionException('Timeout'),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('cuaca.index', ['kota' => 'Bandung']))
            ->assertOk()
            ->assertSee('Tidak dapat terhubung ke layanan cuaca');
    }
}
