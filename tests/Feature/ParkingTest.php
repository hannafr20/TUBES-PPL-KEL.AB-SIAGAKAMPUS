<?php

namespace Tests\Feature;

use App\Models\ParkingZone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParkingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('parking.index'))
            ->assertRedirect(route('login'));
    }

    public function test_user_login_dapat_melihat_daftar_zona_parkir(): void
    {
        ParkingZone::factory()->create(['name' => 'Parkir Utara']);

        $this->actingAs(User::factory()->create())
            ->get(route('parking.index'))
            ->assertOk()
            ->assertSee('Parkir Utara');
    }

    public function test_menampilkan_jumlah_slot_kosong(): void
    {
        ParkingZone::factory()->create([
            'name' => 'Parkir Utara',
            'capacity' => 40,
            'occupied' => 16,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('parking.index'))
            ->assertSee('24 kosong dari 40 slot');
    }

    public function test_total_hanya_menghitung_zona_aman_dan_terbuka(): void
    {
        ParkingZone::factory()->create(['capacity' => 40, 'occupied' => 16]); // 24 dihitung
        ParkingZone::factory()->create([
            'capacity' => 30,
            'occupied' => 10,
            'is_open' => false,
        ]); // ditutup
        ParkingZone::factory()->create([
            'capacity' => 20,
            'occupied' => 0,
            'status_condition' => 'tergenang',
        ]); // tergenang

        $this->actingAs(User::factory()->create())
            ->get(route('parking.index'))
            ->assertViewHas('totalAvailable', 24);
    }

    public function test_zona_tergenang_dan_ditutup_diberi_label(): void
    {
        ParkingZone::factory()->create([
            'status_condition' => 'tergenang',
            'is_open' => false,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('parking.index'))
            ->assertSee('Tergenang')
            ->assertSee('Ditutup');
    }

    public function test_zona_yang_dihapus_tidak_ditampilkan(): void
    {
        $zone = ParkingZone::factory()->create(['name' => 'Parkir Hilang']);
        $zone->delete();

        $this->actingAs(User::factory()->create())
            ->get(route('parking.index'))
            ->assertDontSee('Parkir Hilang');
    }

    public function test_pesan_kosong_muncul_bila_belum_ada_zona(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('parking.index'))
            ->assertSee('Belum ada data zona parkir');
    }
}
