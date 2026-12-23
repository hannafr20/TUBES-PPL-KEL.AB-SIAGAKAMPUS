<?php

namespace Tests\Feature;

use App\Models\FloodZone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FloodZoneManagementTest extends TestCase
{
    use RefreshDatabase;

    private const INDEX_ROUTE = 'admin.zones.index';

    private const STORE_ROUTE = 'admin.zones.store';

    private const TABLE_NAME = 'flood_zones';

    private function createAdmin(): User
    {
        Role::findOrCreate('admin');

        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    /**
     * @param  array<string, mixed>  $override
     * @return array<string, mixed>
     */
    private function zonePayload(array $override = []): array
    {
        return array_merge([
            'area_code' => 'ZN-99',
            'name' => 'Simpang Gedung FKB',
            'risk_level' => 'tinggi',
            'status' => 'siaga',
            'water_level_cm' => 45,
            'latitude' => -6.9735000,
            'longitude' => 107.6308000,
            'radius_meters' => 150,
            'description' => 'Rawan genangan saat hujan deras.',
        ], $override);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route(self::INDEX_ROUTE))
            ->assertRedirect(route('login'));
    }

    public function test_user_biasa_ditolak_mengakses_zona_banjir(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route(self::INDEX_ROUTE))
            ->assertForbidden();
    }

    public function test_admin_dapat_melihat_daftar_dan_statistik_zona(): void
    {
        FloodZone::factory()->create([
            'name' => 'Zona Selatan',
            'risk_level' => 'kritis',
            'status' => 'awas',
            'water_level_cm' => 60,
        ]);
        FloodZone::factory()->create([
            'name' => 'Zona Utara',
            'risk_level' => 'rendah',
            'status' => 'aman',
            'water_level_cm' => 10,
        ]);

        $this->actingAs($this->createAdmin())
            ->get(route(self::INDEX_ROUTE))
            ->assertOk()
            ->assertSee('Zona Selatan')
            ->assertSee('Zona Utara')
            ->assertViewHas('stats', fn (array $stats): bool => $stats['total'] === 2
                && $stats['high_risk'] === 1
                && $stats['alert_count'] === 1
                && $stats['avg_water_cm'] === 35);
    }

    public function test_admin_dapat_memfilter_zona_banjir(): void
    {
        FloodZone::factory()->create(['name' => 'Zona Kritis A', 'risk_level' => 'kritis', 'status' => 'awas']);
        FloodZone::factory()->create(['name' => 'Zona Aman B', 'risk_level' => 'rendah', 'status' => 'aman']);

        $this->actingAs($this->createAdmin())
            ->get(route(self::INDEX_ROUTE, ['risk_level' => 'kritis']))
            ->assertOk()
            ->assertSee('Zona Kritis A')
            ->assertDontSee('Zona Aman B');
    }

    public function test_admin_dapat_menambah_zona_banjir(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route(self::STORE_ROUTE), $this->zonePayload())
            ->assertRedirect(route(self::INDEX_ROUTE));

        $this->assertDatabaseHas(self::TABLE_NAME, [
            'area_code' => 'ZN-99',
            'name' => 'Simpang Gedung FKB',
            'risk_level' => 'tinggi',
            'updated_by' => $admin->id,
        ]);
    }

    public function test_validasi_menolak_risiko_tidak_valid_dan_nama_kembar(): void
    {
        $admin = $this->createAdmin();
        FloodZone::factory()->create(['name' => 'Simpang Gedung FKB']);

        $this->actingAs($admin)
            ->post(route(self::STORE_ROUTE), $this->zonePayload(['risk_level' => 'ekstrem']))
            ->assertSessionHasErrors(['name', 'risk_level']);
    }

    public function test_admin_dapat_memperbarui_zona_banjir(): void
    {
        $zone = FloodZone::factory()->create(['name' => 'Zona Lama', 'status' => 'waspada']);

        $this->actingAs($this->createAdmin())
            ->put(route('admin.zones.update', $zone), $this->zonePayload([
                'name' => 'Zona Diperbarui',
                'status' => 'awas',
                'water_level_cm' => 75,
            ]))
            ->assertRedirect(route(self::INDEX_ROUTE));

        $zone->refresh();
        $this->assertSame('Zona Diperbarui', $zone->name);
        $this->assertSame('awas', $zone->status);
        $this->assertSame(75, $zone->water_level_cm);
    }

    public function test_admin_dapat_menghapus_zona_banjir(): void
    {
        $zone = FloodZone::factory()->create();

        $this->actingAs($this->createAdmin())
            ->delete(route('admin.zones.destroy', $zone))
            ->assertRedirect(route(self::INDEX_ROUTE));

        $this->assertSoftDeleted(self::TABLE_NAME, ['id' => $zone->id]);
    }

    public function test_admin_dapat_mengekspor_csv_zona_banjir(): void
    {
        FloodZone::factory()->create(['area_code' => 'ZN-77', 'name' => 'Zona Ekspor']);

        $response = $this->actingAs($this->createAdmin())
            ->get(route('admin.zones.export.csv'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString('Zona Ekspor', $response->streamedContent());
    }
}
