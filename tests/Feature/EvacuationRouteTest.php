<?php

namespace Tests\Feature;

use App\Models\EvacuationRoute;
use App\Models\FloodZone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class EvacuationRouteTest extends TestCase
{
    use RefreshDatabase;

    private const INDEX_ROUTE = 'evacuation.index';

    private const CALCULATE_ROUTE = 'evacuation.calculate';

    private const STORE_ROUTE = 'admin.evacuation.store';

    private const TABLE_NAME = 'evacuation_routes';

    private function createUserWithRole(string $role): User
    {
        Role::findOrCreate($role);

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $override
     * @return array<string, mixed>
     */
    private function routePayload(array $override = []): array
    {
        return array_merge([
            'name' => 'Rute FKB ke Bangkit',
            'origin_name' => 'Gedung FKB',
            'origin_lat' => -6.9735000,
            'origin_lng' => 107.6302000,
            'destination_name' => 'Gedung Bangkit',
            'destination_lat' => -6.9718000,
            'destination_lng' => 107.6313000,
            'status' => 'aktif',
            'notes' => 'Lewati jalur trotoar utara.',
        ], $override);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route(self::INDEX_ROUTE))
            ->assertRedirect(route('login'));
    }

    public function test_mahasiswa_dapat_melihat_daftar_rute_evakuasi(): void
    {
        EvacuationRoute::factory()->create(['name' => 'Rute Aman GKU', 'status' => 'aktif']);

        $this->actingAs($this->createUserWithRole('mahasiswa'))
            ->get(route(self::INDEX_ROUTE))
            ->assertOk()
            ->assertSee('Rute Aman GKU');
    }

    public function test_pengguna_dapat_menghitung_rute_evakuasi_dengan_deteksi_zona_bahaya(): void
    {
        $route = EvacuationRoute::factory()->create([
            'name' => 'Rute Cek Banjir',
            'origin_lat' => -6.9765000,
            'origin_lng' => 107.6305000,
            'destination_lat' => -6.9739000,
            'destination_lng' => 107.6319000,
        ]);

        FloodZone::factory()->create([
            'name' => 'Zona Bahaya Selatan',
            'risk_level' => 'kritis',
            'status' => 'awas',
            'latitude' => -6.9764000,
            'longitude' => 107.6306000,
            'radius_meters' => 150,
        ]);

        $this->actingAs($this->createUserWithRole('mahasiswa'))
            ->getJson(route(self::CALCULATE_ROUTE, ['route_id' => $route->id]))
            ->assertOk()
            ->assertJsonPath('route_id', $route->id)
            ->assertJsonPath('safety', 'waspada')
            ->assertJsonCount(1, 'avoided_zones');
    }

    public function test_pengguna_dapat_menghitung_rute_koordinat_kustom(): void
    {
        $this->actingAs($this->createUserWithRole('dosen'))
            ->getJson(route(self::CALCULATE_ROUTE, [
                'origin_name' => 'Asrama Putra',
                'origin_lat' => -6.9720000,
                'origin_lng' => 107.6310000,
                'destination_name' => 'Masjid Syamsul Ulum',
                'destination_lat' => -6.9726000,
                'destination_lng' => 107.6317000,
            ]))
            ->assertOk()
            ->assertJsonPath('safety', 'aman')
            ->assertJsonStructure(['distance_meters', 'estimated_minutes', 'recommendation']);
    }

    public function test_mahasiswa_tidak_boleh_menambah_rute_evakuasi(): void
    {
        $this->actingAs($this->createUserWithRole('mahasiswa'))
            ->post(route(self::STORE_ROUTE), $this->routePayload())
            ->assertForbidden();

        $this->assertDatabaseCount(self::TABLE_NAME, 0);
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_rute_evakuasi(): void
    {
        $admin = $this->createUserWithRole('admin');

        $this->actingAs($admin)
            ->post(route(self::STORE_ROUTE), $this->routePayload())
            ->assertRedirect(route(self::INDEX_ROUTE));

        $created = EvacuationRoute::firstOrFail();
        $this->assertSame('Rute FKB ke Bangkit', $created->name);
        $this->assertGreaterThan(0, $created->distance_meters);

        $this->actingAs($admin)
            ->put(route('admin.evacuation.update', $created), $this->routePayload([
                'name' => 'Rute FKB Revisi',
                'status' => 'waspada',
            ]))
            ->assertRedirect(route(self::INDEX_ROUTE));

        $this->assertSame('Rute FKB Revisi', $created->fresh()->name);

        $this->actingAs($admin)
            ->delete(route('admin.evacuation.destroy', $created))
            ->assertRedirect(route(self::INDEX_ROUTE));

        $this->assertSoftDeleted(self::TABLE_NAME, ['id' => $created->id]);
    }
}
