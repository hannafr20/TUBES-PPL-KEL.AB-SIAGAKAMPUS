<?php

namespace Tests\Browser;

use App\Models\EvacuationRoute;
use App\Models\FloodZone;
use App\Models\User;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Tests\DuskTestCase;

class FloodZoneAndEvacuationDuskTest extends DuskTestCase
{
    private const ADMIN_EMAIL = 'admin@siagakampus.test';

    private const RESULT_SELECTOR = '#hasil-kalkulasi';

    private function adminUser(): User
    {
        Role::findOrCreate('admin');

        $admin = User::firstOrCreate(
            ['email' => self::ADMIN_EMAIL],
            ['name' => 'Admin', 'password' => 'password']
        );
        $admin->assignRole('admin');

        return $admin;
    }

    public function test_admin_melihat_menu_pbi_02_dan_07_di_dashboard(): void
    {
        $admin = $this->adminUser();

        $this->browse(function (Browser $browser) use ($admin): void {
            $browser->loginAs($admin)
                ->visit('/dashboard')
                ->assertSee('Dashboard operasional')
                ->assertSee('Zona Rawan')
                ->assertSee('Rute Evakuasi')
                ->clickLink('Zona Rawan')
                ->waitForText('Manajemen zona banjir')
                ->clickLink('Rute Evakuasi')
                ->waitForText('Manajemen rute evakuasi');
        });
    }

    public function test_admin_dapat_mengelola_zona_banjir_pbi_02(): void
    {
        $admin = $this->adminUser();
        $zoneName = 'Zona Dusk Test '.now()->timestamp;

        $this->browse(function (Browser $browser) use ($admin, $zoneName): void {
            $browser->loginAs($admin)
                ->visit('/admin/zona-banjir')
                ->assertSee('Manajemen zona banjir')
                ->click('button[onclick*="form-tambah-zona"]')
                ->type('#area_code', 'ZN-D1')
                ->type('#name', $zoneName)
                ->select('#risk_level', 'tinggi')
                ->select('#status', 'siaga')
                ->clear('#water_level_cm')
                ->type('#water_level_cm', '55')
                ->press('Simpan zona banjir')
                ->waitForText('Zona banjir berhasil ditambahkan.')
                ->assertSee($zoneName);
        });

        FloodZone::withTrashed()->where('name', $zoneName)->forceDelete();
    }

    public function test_pengguna_dapat_melihat_dan_menghitung_rute_evakuasi_pbi_07(): void
    {
        $admin = $this->adminUser();
        $route = EvacuationRoute::first() ?? EvacuationRoute::factory()->create([
            'name' => 'Rute Dusk Default',
            'status' => 'aktif',
        ]);

        $this->browse(function (Browser $browser) use ($admin, $route): void {
            $browser->loginAs($admin)
                ->visit('/rute-evakuasi')
                ->assertSee('Manajemen rute evakuasi')
                ->assertSee($route->name)
                ->select('#calc_route_id', (string) $route->id)
                ->press('Hitung rute aman')
                ->waitFor(self::RESULT_SELECTOR)
                ->assertSeeIn(self::RESULT_SELECTOR, $route->origin_name)
                ->assertSeeIn(self::RESULT_SELECTOR, 'menit')
                ->assertSee('Ubah');
        });
    }
}
