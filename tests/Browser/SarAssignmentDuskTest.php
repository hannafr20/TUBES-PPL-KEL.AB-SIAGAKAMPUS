<?php

namespace Tests\Browser;

use App\Models\SarAssignment;
use App\Models\User;
use Laravel\Dusk\Browser;
use Spatie\Permission\Models\Role;
use Tests\DuskTestCase;

class SarAssignmentDuskTest extends DuskTestCase
{
    private const ADMIN_EMAIL = 'admin@siagakampus.test';

    private const PETUGAS_EMAIL = 'sar.raka@siagakampus.test';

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

    private function petugasUser(): User
    {
        Role::findOrCreate('dosen');

        $petugas = User::firstOrCreate(
            ['email' => self::PETUGAS_EMAIL],
            ['name' => 'Raka Pratama (Tim SAR)', 'password' => 'password']
        );
        $petugas->assignRole('dosen');

        return $petugas;
    }

    public function test_admin_dapat_menugaskan_akun_pada_pbi_08_dan_petugas_melihat_tugasnya(): void
    {
        $admin = $this->adminUser();
        $petugas = $this->petugasUser();
        $taskTitle = 'Evakuasi Dusk '.now()->timestamp;

        $this->browse(function (Browser $browser) use ($admin, $petugas, $taskTitle): void {
            $browser->loginAs($admin)
                ->visit('/dashboard')
                ->assertSee('Penugasan Tim Lapangan')
                ->clickLink('Penugasan Tim Lapangan')
                ->waitForText('Penugasan tim lapangan (SAR)')
                ->click('button[onclick*="form-tambah-penugasan"]')
                ->type('#sar_code', 'SAR-D1')
                ->type('#sar_title', $taskTitle)
                ->select('#sar_assignee_id', (string) $petugas->id)
                ->type('#sar_location_name', 'Gerbang Utara')
                ->select('#sar_priority', 'darurat')
                ->select('#sar_status', 'ditugaskan')
                ->press('Simpan penugasan')
                ->waitForText('Penugasan berhasil diberikan')
                ->assertSee($taskTitle)
                ->loginAs($petugas)
                ->visit('/dashboard')
                ->assertSee('Penugasan Saya')
                ->clickLink('Penugasan Saya')
                ->waitForText('Penugasan SAR saya')
                ->assertSee($taskTitle);
        });

        SarAssignment::withTrashed()->where('title', $taskTitle)->forceDelete();
    }
}
