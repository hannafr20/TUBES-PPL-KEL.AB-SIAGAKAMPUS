<?php

namespace Tests\Feature;

use App\Models\Broadcast;
use App\Models\User;
use App\Notifications\BroadcastNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BroadcastTest extends TestCase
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
        $this->get(route('admin.broadcast.index'))
            ->assertRedirect(route('login'));

        $this->get(route('notifications.index'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_ditolak_mengakses_halaman_broadcast(): void
    {
        $mahasiswa = $this->userWithRole('mahasiswa');

        $this->actingAs($mahasiswa)
            ->get(route('admin.broadcast.index'))
            ->assertForbidden();

        $this->actingAs($mahasiswa)
            ->post(route('admin.broadcast.store'), [
                'judul' => 'Tes',
                'pesan' => 'Pesan percobaan',
                'target_roles' => ['mahasiswa'],
            ])
            ->assertForbidden();
    }

    public function test_admin_dapat_mengirim_broadcast_ke_role_terpilih(): void
    {
        $admin = $this->userWithRole('admin');
        $mahasiswa = $this->userWithRole('mahasiswa');
        $dosen = $this->userWithRole('dosen');

        $this->actingAs($admin)
            ->post(route('admin.broadcast.store'), [
                'judul' => 'Peringatan Hujan Lebat',
                'pesan' => 'Harap hindari area parkir selatan.',
                'target_roles' => ['mahasiswa'],
            ])
            ->assertRedirect(route('admin.broadcast.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('broadcasts', [
            'sender_id' => $admin->id,
            'judul' => 'Peringatan Hujan Lebat',
            'recipients_count' => 1,
        ]);

        $this->assertSame(1, $mahasiswa->fresh()->notifications()->count());
        $this->assertSame(0, $dosen->fresh()->notifications()->count());

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'broadcast.sent',
            'user_id' => $admin->id,
        ]);
    }

    public function test_validasi_broadcast_wajib_dan_role_valid(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)
            ->post(route('admin.broadcast.store'), [
                'judul' => '',
                'pesan' => '',
                'target_roles' => ['role_palsu'],
            ])
            ->assertSessionHasErrors(['judul', 'pesan', 'target_roles.0']);
    }

    public function test_pengguna_dapat_melihat_dan_menandai_notifikasi_dibaca(): void
    {
        $admin = $this->userWithRole('admin');
        $mahasiswa = $this->userWithRole('mahasiswa');
        $dosen = $this->userWithRole('dosen');

        $broadcast = Broadcast::create([
            'sender_id' => $admin->id,
            'judul' => 'Info Evakuasi',
            'pesan' => 'Titik kumpul di lapangan utama.',
            'target_roles' => ['mahasiswa'],
            'recipients_count' => 1,
        ]);

        Notification::send($mahasiswa, new BroadcastNotification($broadcast));

        $notification = $mahasiswa->fresh()->notifications()->first();

        $this->actingAs($mahasiswa)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Info Evakuasi')
            ->assertSee('Titik kumpul di lapangan utama.');

        // User lain tidak bisa menandai notifikasi milik mahasiswa.
        $this->actingAs($dosen)
            ->patch(route('notifications.read', $notification->id))
            ->assertNotFound();

        $this->actingAs($mahasiswa)
            ->patch(route('notifications.read', $notification->id))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_pengguna_dapat_menandai_semua_notifikasi_dibaca(): void
    {
        $admin = $this->userWithRole('admin');
        $mahasiswa = $this->userWithRole('mahasiswa');

        $broadcast = Broadcast::create([
            'sender_id' => $admin->id,
            'judul' => 'Broadcast 1',
            'pesan' => 'Pesan 1',
            'target_roles' => ['mahasiswa'],
            'recipients_count' => 1,
        ]);

        Notification::send($mahasiswa, new BroadcastNotification($broadcast));
        Notification::send($mahasiswa, new BroadcastNotification($broadcast));

        $this->actingAs($mahasiswa)
            ->patch(route('notifications.readAll'))
            ->assertRedirect();

        $this->assertSame(0, $mahasiswa->fresh()->unreadNotifications()->count());
    }
}
