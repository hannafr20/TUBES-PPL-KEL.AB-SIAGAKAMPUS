<?php

namespace Tests\Feature;

use App\Models\FloodZone;
use App\Models\SarAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SarAssignmentTest extends TestCase
{
    use RefreshDatabase;

    private const ADMIN_INDEX = 'admin.assignments.index';

    private const ADMIN_STORE = 'admin.assignments.store';

    private const MINE_INDEX = 'assignments.mine';

    private const TABLE_NAME = 'sar_assignments';

    private const ROLE_ADMIN = 'admin';

    private const ROLE_MAHASISWA = 'mahasiswa';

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
    private function assignmentPayload(User $assignee, array $override = []): array
    {
        return array_merge([
            'code' => 'SAR-99',
            'title' => 'Evakuasi Genangan Parkir Utara',
            'assignee_id' => $assignee->id,
            'flood_zone_id' => null,
            'report_id' => null,
            'location_name' => 'Area Parkir Utara',
            'priority' => 'darurat',
            'status' => 'ditugaskan',
            'instructions' => 'Pasang barikade dan bantu evakuasi kendaraan.',
        ], $override);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route(self::ADMIN_INDEX))
            ->assertRedirect(route('login'));
    }

    public function test_user_biasa_ditolak_mengakses_halaman_admin_penugasan(): void
    {
        $this->actingAs($this->createUserWithRole(self::ROLE_MAHASISWA))
            ->get(route(self::ADMIN_INDEX))
            ->assertForbidden();
    }

    public function test_admin_dapat_menugaskan_akun_tertentu_untuk_penanggulangan_bencana(): void
    {
        $admin = $this->createUserWithRole(self::ROLE_ADMIN);
        $petugas = $this->createUserWithRole(self::ROLE_MAHASISWA);
        $zone = FloodZone::factory()->create(['name' => 'Parkir Utara']);

        $this->actingAs($admin)
            ->post(route(self::ADMIN_STORE), $this->assignmentPayload($petugas, [
                'flood_zone_id' => $zone->id,
            ]))
            ->assertRedirect(route(self::ADMIN_INDEX));

        $this->assertDatabaseHas(self::TABLE_NAME, [
            'code' => 'SAR-99',
            'title' => 'Evakuasi Genangan Parkir Utara',
            'assignee_id' => $petugas->id,
            'assigned_by' => $admin->id,
            'flood_zone_id' => $zone->id,
        ]);
    }

    public function test_admin_dapat_memfilter_penugasan_berdasarkan_petugas_dan_status(): void
    {
        $admin = $this->createUserWithRole(self::ROLE_ADMIN);
        $petugasA = $this->createUserWithRole(self::ROLE_MAHASISWA);
        $petugasB = $this->createUserWithRole(self::ROLE_MAHASISWA);

        SarAssignment::factory()->create([
            'title' => 'Tugas Petugas A',
            'assignee_id' => $petugasA->id,
            'status' => 'ditangani',
        ]);
        SarAssignment::factory()->create([
            'title' => 'Tugas Petugas B',
            'assignee_id' => $petugasB->id,
            'status' => 'selesai',
        ]);

        $this->actingAs($admin)
            ->get(route(self::ADMIN_INDEX, [
                'assignee_id' => $petugasA->id,
                'status' => 'ditangani',
            ]))
            ->assertOk()
            ->assertSee('Tugas Petugas A')
            ->assertDontSee('Tugas Petugas B');
    }

    public function test_admin_dapat_mengubah_status_dan_menghapus_penugasan(): void
    {
        $admin = $this->createUserWithRole(self::ROLE_ADMIN);
        $petugas = $this->createUserWithRole(self::ROLE_MAHASISWA);
        $assignment = SarAssignment::factory()->create([
            'assignee_id' => $petugas->id,
            'status' => 'ditugaskan',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.assignments.update', $assignment), $this->assignmentPayload($petugas, [
                'title' => 'Tugas Revisi Lapangan',
                'status' => 'berangkat',
            ]))
            ->assertRedirect(route(self::ADMIN_INDEX));

        $this->assertSame('Tugas Revisi Lapangan', $assignment->fresh()->title);

        $this->actingAs($admin)
            ->patch(route('admin.assignments.status', $assignment), ['status' => 'selesai'])
            ->assertRedirect(route(self::ADMIN_INDEX));

        $assignment->refresh();
        $this->assertSame('selesai', $assignment->status);
        $this->assertNotNull($assignment->completed_at);

        $this->actingAs($admin)
            ->delete(route('admin.assignments.destroy', $assignment))
            ->assertRedirect(route(self::ADMIN_INDEX));

        $this->assertSoftDeleted(self::TABLE_NAME, ['id' => $assignment->id]);
    }

    public function test_akun_yang_ditugaskan_dapat_melihat_dan_memperbarui_progres_tugasnya(): void
    {
        $petugas = $this->createUserWithRole(self::ROLE_MAHASISWA);
        $orangLain = $this->createUserWithRole(self::ROLE_MAHASISWA);

        $assignment = SarAssignment::factory()->create([
            'title' => 'Evakuasi Gedung GKU',
            'assignee_id' => $petugas->id,
            'status' => 'ditugaskan',
        ]);

        $this->actingAs($petugas)
            ->get(route(self::MINE_INDEX))
            ->assertOk()
            ->assertSee('Evakuasi Gedung GKU');

        $this->actingAs($petugas)
            ->patch(route('assignments.mine.status', $assignment), ['status' => 'ditangani'])
            ->assertRedirect(route(self::MINE_INDEX));

        $this->assertSame('ditangani', $assignment->fresh()->status);

        $this->actingAs($orangLain)
            ->patch(route('assignments.mine.status', $assignment), ['status' => 'selesai'])
            ->assertForbidden();
    }

    public function test_dashboard_menampilkan_tautan_aktif_pbi_02_07_dan_08_sesuai_role(): void
    {
        $admin = $this->createUserWithRole(self::ROLE_ADMIN);
        $mahasiswa = $this->createUserWithRole(self::ROLE_MAHASISWA);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('admin.zones.index'))
            ->assertSee(route('evacuation.index'))
            ->assertSee(route('admin.assignments.index'))
            ->assertSee(route('assignments.mine'));

        $this->actingAs($mahasiswa)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('evacuation.index'))
            ->assertSee(route('assignments.mine'))
            ->assertDontSee(route('admin.zones.index'))
            ->assertDontSee(route('admin.assignments.index'));
    }
}
