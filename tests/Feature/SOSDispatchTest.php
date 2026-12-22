<?php

namespace Tests\Feature;

use App\Models\SOSAlert;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SOSDispatchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function userWithRole(string $role): User
    {
        Role::findOrCreate($role);

        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('sos.create'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.sos.index'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_ditolak_mengakses_dispatch_sos(): void
    {
        $mahasiswa = $this->userWithRole('mahasiswa');
        $alert = SOSAlert::create([
            'user_id' => $mahasiswa->id,
            'lokasi' => 'Gedung GKU',
            'status' => SOSAlert::STATUS_ACTIVE,
        ]);

        $this->actingAs($mahasiswa)
            ->get(route('admin.sos.index'))
            ->assertForbidden();

        $this->actingAs($mahasiswa)
            ->get(route('admin.sos.show', $alert))
            ->assertForbidden();

        $this->actingAs($mahasiswa)
            ->patch(route('admin.sos.dispatch', $alert), [
                'status' => 'dispatched',
                'responder_name' => 'Tim A',
            ])
            ->assertForbidden();
    }

    public function test_pengguna_dapat_mengirim_sos_dan_admin_menerima_notifikasi(): void
    {
        $admin = $this->userWithRole('admin');
        $mahasiswa = $this->userWithRole('mahasiswa');

        $this->actingAs($mahasiswa)
            ->post(route('sos.store'), [
                'lokasi' => 'Gedung TULT Lt. 1',
                'latitude' => -6.9733,
                'longitude' => 107.6305,
                'pesan' => 'Air setinggi lutut.',
            ])
            ->assertRedirect(route('sos.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('sos_alerts', [
            'user_id' => $mahasiswa->id,
            'lokasi' => 'Gedung TULT Lt. 1',
            'status' => SOSAlert::STATUS_ACTIVE,
        ]);

        $this->assertSame(1, $admin->fresh()->notifications()->count());

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'sos.created',
            'user_id' => $mahasiswa->id,
        ]);
    }

    public function test_pengguna_tidak_bisa_mengirim_sos_ganda_saat_masih_aktif(): void
    {
        $mahasiswa = $this->userWithRole('mahasiswa');

        SOSAlert::create([
            'user_id' => $mahasiswa->id,
            'lokasi' => 'Gerbang Selatan',
            'status' => SOSAlert::STATUS_ACTIVE,
        ]);

        $this->actingAs($mahasiswa)
            ->post(route('sos.store'), ['lokasi' => 'Parkir Utara'])
            ->assertRedirect(route('sos.create'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('sos_alerts', 1);
    }

    public function test_validasi_sos_wajib_dan_koordinat_valid(): void
    {
        $mahasiswa = $this->userWithRole('mahasiswa');

        $this->actingAs($mahasiswa)
            ->post(route('sos.store'), [
                'lokasi' => '',
                'latitude' => 999,
                'longitude' => -999,
            ])
            ->assertSessionHasErrors(['lokasi', 'latitude', 'longitude']);
    }

    public function test_pengguna_hanya_bisa_membatalkan_sos_miliknya(): void
    {
        $mahasiswa = $this->userWithRole('mahasiswa');
        $other = $this->userWithRole('dosen');

        $alert = SOSAlert::create([
            'user_id' => $mahasiswa->id,
            'lokasi' => 'Asrama Putra',
            'status' => SOSAlert::STATUS_ACTIVE,
        ]);

        $this->actingAs($other)
            ->patch(route('sos.cancel', $alert))
            ->assertForbidden();

        $this->actingAs($mahasiswa)
            ->patch(route('sos.cancel', $alert))
            ->assertRedirect(route('sos.create'));

        $this->assertSame(SOSAlert::STATUS_CANCELLED, $alert->fresh()->status);
    }

    public function test_admin_melihat_antrian_dan_filter_sos(): void
    {
        $admin = $this->userWithRole('admin');
        $mahasiswa = $this->userWithRole('mahasiswa');

        SOSAlert::create([
            'user_id' => $mahasiswa->id,
            'lokasi' => 'Gedung A',
            'status' => SOSAlert::STATUS_ACTIVE,
        ]);
        SOSAlert::create([
            'user_id' => $mahasiswa->id,
            'lokasi' => 'Gedung B',
            'status' => SOSAlert::STATUS_RESOLVED,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.sos.index', ['status' => 'active']))
            ->assertOk()
            ->assertSee('Gedung A')
            ->assertDontSee('Gedung B')
            ->assertViewHas('stats', fn (array $stats) => $stats['all'] === 2
                && $stats['active'] === 1
                && $stats['resolved'] === 1);
    }

    public function test_admin_dapat_menugaskan_dan_menyelesaikan_sos(): void
    {
        $admin = $this->userWithRole('admin');
        $mahasiswa = $this->userWithRole('mahasiswa');

        $alert = SOSAlert::create([
            'user_id' => $mahasiswa->id,
            'lokasi' => 'Gedung GKU',
            'status' => SOSAlert::STATUS_ACTIVE,
        ]);

        // Wajib isi responder_name saat status dispatched.
        $this->actingAs($admin)
            ->patch(route('admin.sos.dispatch', $alert), [
                'status' => 'dispatched',
                'responder_name' => '',
            ])
            ->assertSessionHasErrors('responder_name');

        // Dispatch berhasil.
        $this->actingAs($admin)
            ->patch(route('admin.sos.dispatch', $alert), [
                'status' => 'dispatched',
                'responder_name' => 'Tim Evakuasi A',
                'dispatch_note' => 'Menuju lokasi dengan perahu karet.',
            ])
            ->assertRedirect(route('admin.sos.show', $alert));

        $alert->refresh();
        $this->assertSame(SOSAlert::STATUS_DISPATCHED, $alert->status);
        $this->assertSame($admin->id, $alert->handled_by);
        $this->assertSame('Tim Evakuasi A', $alert->responder_name);
        $this->assertNotNull($alert->dispatched_at);
        $this->assertSame(1, $mahasiswa->fresh()->notifications()->count());

        // Tandai selesai.
        $this->actingAs($admin)
            ->patch(route('admin.sos.dispatch', $alert), [
                'status' => 'resolved',
                'dispatch_note' => 'Pelapor sudah dievakuasi ke titik kumpul.',
            ])
            ->assertRedirect(route('admin.sos.show', $alert));

        $alert->refresh();
        $this->assertSame(SOSAlert::STATUS_RESOLVED, $alert->status);
        $this->assertNotNull($alert->resolved_at);
        $this->assertSame(2, $mahasiswa->fresh()->notifications()->count());

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'sos.status_updated',
            'user_id' => $admin->id,
        ]);
    }
}
