<?php

namespace Tests\Feature;

use App\Models\ParkingZone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ParkingManagementTest extends TestCase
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
     * @param  array<string, mixed>  $override
     * @return array<string, mixed>
     */
    private function data(array $override = []): array
    {
        return array_merge([
            'name' => 'Parkir Barat',
            'description' => 'Dekat gerbang barat.',
            'capacity' => 50,
            'occupied' => 10,
            'status_condition' => 'aman',
            'is_open' => '1',
        ], $override);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.parking.index'))
            ->assertRedirect(route('login'));
    }

    public function test_user_biasa_ditolak_mengakses_halaman_admin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.parking.index'))
            ->assertForbidden();
    }

    public function test_user_biasa_tidak_bisa_menambah_zona(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.parking.store'), $this->data())
            ->assertForbidden();

        $this->assertDatabaseCount('parking_zones', 0);
    }

    public function test_admin_melihat_daftar_dan_ringkasan(): void
    {
        ParkingZone::factory()->create(['name' => 'Parkir Utara', 'capacity' => 40, 'occupied' => 16]);
        ParkingZone::factory()->create(['name' => 'Parkir Selatan', 'capacity' => 25, 'occupied' => 25]);

        $this->actingAs($this->admin())
            ->get(route('admin.parking.index'))
            ->assertOk()
            ->assertSee('Parkir Utara')
            ->assertSee('Parkir Selatan')
            ->assertViewHas('stats', fn (array $stats) => $stats['zones'] === 2
                && $stats['capacity'] === 65
                && $stats['occupied'] === 41);
    }

    public function test_admin_dapat_menambah_zona(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.parking.store'), $this->data())
            ->assertRedirect(route('admin.parking.index'));

        $this->assertDatabaseHas('parking_zones', [
            'name' => 'Parkir Barat',
            'capacity' => 50,
            'is_open' => true,
            'updated_by' => $admin->id,
        ]);
    }

    public function test_terisi_tidak_boleh_melebihi_kapasitas(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.parking.store'), $this->data(['capacity' => 10, 'occupied' => 11]))
            ->assertSessionHasErrors('occupied');
    }

    public function test_status_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.parking.store'), $this->data(['status_condition' => 'kebakaran']))
            ->assertSessionHasErrors('status_condition');
    }

    public function test_nama_zona_tidak_boleh_kembar(): void
    {
        ParkingZone::factory()->create(['name' => 'Parkir Barat']);

        $this->actingAs($this->admin())
            ->post(route('admin.parking.store'), $this->data())
            ->assertSessionHasErrors('name');
    }

    public function test_admin_dapat_mengubah_zona(): void
    {
        $zone = ParkingZone::factory()->create(['name' => 'Parkir Lama']);

        $this->actingAs($this->admin())
            ->put(route('admin.parking.update', $zone), $this->data([
                'name' => 'Parkir Baru',
                'status_condition' => 'siaga',
            ]))
            ->assertRedirect(route('admin.parking.index'));

        $this->assertSame('Parkir Baru', $zone->fresh()->name);
        $this->assertSame('siaga', $zone->fresh()->status_condition);
    }

    public function test_nama_sendiri_boleh_disimpan_ulang(): void
    {
        $zone = ParkingZone::factory()->create(['name' => 'Parkir Barat']);

        $this->actingAs($this->admin())
            ->put(route('admin.parking.update', $zone), $this->data())
            ->assertSessionHasNoErrors();
    }

    public function test_admin_dapat_menutup_dan_membuka_zona(): void
    {
        $zone = ParkingZone::factory()->create(['is_open' => true]);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patch(route('admin.parking.toggle', $zone))
            ->assertRedirect(route('admin.parking.index'));
        $this->assertFalse($zone->fresh()->is_open);

        $this->actingAs($admin)->patch(route('admin.parking.toggle', $zone));
        $this->assertTrue($zone->fresh()->is_open);
    }

    public function test_admin_dapat_menghapus_zona(): void
    {
        $zone = ParkingZone::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.parking.destroy', $zone))
            ->assertRedirect(route('admin.parking.index'));

        $this->assertSoftDeleted('parking_zones', ['id' => $zone->id]);
    }
}
