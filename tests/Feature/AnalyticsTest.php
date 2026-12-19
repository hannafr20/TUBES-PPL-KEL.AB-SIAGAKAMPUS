<?php

namespace Tests\Feature;

use App\Models\ParkingZone;
use App\Models\Report;
use App\Models\User;
use App\Services\AnalyticsService;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function admin(): User
    {
        Role::findOrCreate('admin');

        $user = User::factory()->create();
        $user->assignRole('admin');

        return $user;
    }

    /**
     * @param  array<string, mixed>  $attrs
     */
    private function laporan(array $attrs = [], ?CarbonInterface $dibuat = null): Report
    {
        $dibuat ??= now();

        return Report::unguarded(fn () => Report::create(array_merge([
            'nama' => 'Pelapor Uji',
            'lokasi' => 'Gerbang Selatan',
            'pengaduan' => 'Genangan di jalan.',
            'water_depth_cm' => 15,
            'status' => 'pending',
            'created_at' => $dibuat,
            'updated_at' => $dibuat,
        ], $attrs)));
    }

    // ---------- Akses halaman ----------

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.analytics.index'))
            ->assertRedirect(route('login'));
    }

    public function test_user_biasa_ditolak(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.analytics.index'))
            ->assertForbidden();
    }

    public function test_admin_dapat_membuka_halaman_analitik(): void
    {
        $this->laporan();
        $this->laporan();
        $this->laporan();

        $this->actingAs($this->admin())
            ->get(route('admin.analytics.index'))
            ->assertOk()
            ->assertSee('Dashboard Analitik')
            ->assertViewHas('days', 30)
            ->assertViewHas('summary', fn (array $summary) => $summary['total'] === 3);
    }

    public function test_pesan_kosong_muncul_bila_belum_ada_laporan(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.analytics.index'))
            ->assertOk()
            ->assertSee('Belum ada laporan pada 30 hari terakhir');
    }

    public function test_filter_periode_dipakai_dan_nilai_aneh_kembali_ke_30(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.analytics.index', ['period' => 7]))
            ->assertViewHas('days', 7);

        $this->actingAs($admin)
            ->get(route('admin.analytics.index', ['period' => 15]))
            ->assertViewHas('days', 30);

        $this->actingAs($admin)
            ->get(route('admin.analytics.index', ['period' => 'abc']))
            ->assertViewHas('days', 30);
    }

    // ---------- Perhitungan service ----------

    public function test_periode_tidak_valid_menjadi_30_hari(): void
    {
        $this->assertSame(30, (new AnalyticsService(15))->days());
        $this->assertSame(7, (new AnalyticsService(7))->days());
    }

    public function test_ringkasan_laporan_dan_waktu_respons(): void
    {
        $dibuat = now()->subDays(2);

        $this->laporan(['status' => 'resolved', 'reviewed_at' => $dibuat->copy()->addHours(2)], $dibuat);
        $this->laporan(['status' => 'resolved', 'reviewed_at' => $dibuat->copy()->addHours(4)], $dibuat);
        $this->laporan(['status' => 'rejected', 'reviewed_at' => $dibuat->copy()->addHours(3)], $dibuat);
        $this->laporan(['status' => 'pending'], $dibuat);

        $summary = (new AnalyticsService(30))->summary();

        $this->assertSame(4, $summary['total']);
        $this->assertSame(2, $summary['by_status']['resolved']);
        $this->assertSame(1, $summary['pending']);
        $this->assertSame(50.0, $summary['resolved_rate']);
        $this->assertSame(25.0, $summary['rejected_rate']);
        // (2 + 4 + 3) jam / 3 laporan yang sudah ditinjau = 3 jam.
        $this->assertSame(3.0, $summary['avg_response_hours']);
    }

    public function test_ringkasan_kosong_tidak_membagi_dengan_nol(): void
    {
        $summary = (new AnalyticsService(30))->summary();

        $this->assertSame(0, $summary['total']);
        $this->assertSame(0.0, $summary['resolved_rate']);
        $this->assertSame(0.0, $summary['rejected_rate']);
        $this->assertNull($summary['avg_response_hours']);
        $this->assertSame(0, array_sum($summary['by_status']));
    }

    public function test_laporan_di_luar_periode_tidak_dihitung(): void
    {
        $this->laporan([], now()->subDays(40));

        $this->assertSame(0, (new AnalyticsService(30))->summary()['total']);
        $this->assertSame(1, (new AnalyticsService(90))->summary()['total']);
    }

    public function test_tren_harian_mengisi_hari_tanpa_laporan_dengan_nol(): void
    {
        $this->laporan([], now());
        $this->laporan([], now());
        $this->laporan([], now()->subDay());

        $trend = (new AnalyticsService(7))->dailyTrend();

        $this->assertCount(7, $trend);
        $this->assertSame(0, $trend[0]['count']);
        $this->assertSame(1, $trend[5]['count']);
        $this->assertSame(2, $trend[6]['count']);
    }

    public function test_distribusi_status_memuat_semua_status(): void
    {
        $this->laporan(['status' => 'resolved']);
        $this->laporan(['status' => 'pending']);

        $rows = (new AnalyticsService(30))->statusDistribution();

        $this->assertCount(5, $rows);
        $this->assertSame(['pending', 'verified', 'handling', 'resolved', 'rejected'], array_column($rows, 'key'));
        $this->assertSame(50.0, $rows[0]['percent']);
    }

    public function test_sebaran_tinggi_air_mengikuti_ambang_batas(): void
    {
        foreach ([5, 10, 29, 30, 59, 60] as $cm) {
            $this->laporan(['water_depth_cm' => $cm]);
        }

        $levels = collect((new AnalyticsService(30))->waterLevels())->pluck('count', 'label');

        $this->assertSame(1, $levels['Rendah']);
        $this->assertSame(2, $levels['Sedang']);
        $this->assertSame(2, $levels['Tinggi']);
        $this->assertSame(1, $levels['Bahaya']);
    }

    public function test_lokasi_teratas_digabung_tanpa_membedakan_huruf_besar_kecil(): void
    {
        $this->laporan(['lokasi' => 'Gerbang Selatan', 'water_depth_cm' => 20]);
        $this->laporan(['lokasi' => 'gerbang selatan ', 'water_depth_cm' => 55]);
        $this->laporan(['lokasi' => 'GERBANG SELATAN', 'water_depth_cm' => 10]);
        $this->laporan(['lokasi' => 'Dekat Rektorat']);

        $top = (new AnalyticsService(30))->topLocations();

        $this->assertCount(2, $top);
        $this->assertSame(3, $top[0]['count']);
        $this->assertSame(55, $top[0]['max_depth']);
        $this->assertSame(1, $top[1]['count']);
    }

    public function test_ringkasan_parkir(): void
    {
        ParkingZone::factory()->create([
            'capacity' => 40,
            'occupied' => 16,
        ]);
        ParkingZone::factory()->create([
            'capacity' => 25,
            'occupied' => 25,
            'status_condition' => 'tergenang',
            'is_open' => false,
        ]);

        $parking = (new AnalyticsService(30))->parking();

        $this->assertSame(2, $parking['zones']);
        $this->assertSame(65, $parking['capacity']);
        $this->assertSame(41, $parking['occupied']);
        $this->assertSame(63.1, $parking['occupancy']);
        $this->assertSame(1, $parking['flooded']);
        $this->assertSame(1, $parking['closed']);
        $this->assertSame(24, $parking['safe_available']);
    }
}
