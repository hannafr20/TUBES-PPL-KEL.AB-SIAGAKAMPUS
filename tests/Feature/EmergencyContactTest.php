<?php

namespace Tests\Feature;

use App\Models\EmergencyContact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmergencyContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * @param  array<string, mixed>  $override
     * @return array<string, mixed>
     */
    private function dataKontak(array $override = []): array
    {
        return array_merge([
            'name' => 'Ratna Aulia',
            'relationship' => 'Ibu',
            'phone' => '081234567890',
        ], $override);
    }

    private function buatKontak(User $user, string $nama = 'Dimas Pratama'): EmergencyContact
    {
        return $user->emergencyContacts()->create([
            'name' => $nama,
            'relationship' => 'Kakak',
            'phone' => '081200009021',
            'is_primary' => false,
        ]);
    }

    public function test_halaman_profil_menampilkan_kontak_darurat(): void
    {
        $user = User::factory()->create();
        $this->buatKontak($user, 'Dimas Pratama');

        $this->actingAs($user)
            ->get(route('profil.show'))
            ->assertOk()
            ->assertSee('Dimas Pratama');
    }

    public function test_user_dapat_menambah_kontak_darurat(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profil.contacts.store'), $this->dataKontak())
            ->assertRedirect(route('profil.show'));

        $this->assertDatabaseHas('emergency_contacts', [
            'user_id' => $user->id,
            'name' => 'Ratna Aulia',
            'relationship' => 'Ibu',
        ]);
    }

    public function test_kontak_pertama_otomatis_menjadi_utama(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profil.contacts.store'), $this->dataKontak());

        $this->assertTrue($user->emergencyContacts()->first()->is_primary);
    }

    public function test_memilih_kontak_utama_baru_menurunkan_yang_lama(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profil.contacts.store'), $this->dataKontak());
        $pertama = $user->emergencyContacts()->first();

        $this->actingAs($user)
            ->post(route('profil.contacts.store'), $this->dataKontak([
                'name' => 'Dimas Pratama',
                'is_primary' => '1',
            ]));

        $this->assertFalse($pertama->fresh()->is_primary);
        $this->assertTrue(
            $user->emergencyContacts()->where('name', 'Dimas Pratama')->first()->is_primary
        );
    }

    public function test_user_dapat_mengubah_kontak_miliknya(): void
    {
        $user = User::factory()->create();
        $kontak = $this->buatKontak($user);

        $this->actingAs($user)
            ->put(route('profil.contacts.update', $kontak), $this->dataKontak(['name' => 'Nama Baru']))
            ->assertRedirect(route('profil.show'));

        $this->assertSame('Nama Baru', $kontak->fresh()->name);
    }

    public function test_user_tidak_bisa_mengubah_kontak_milik_orang_lain(): void
    {
        $pemilik = User::factory()->create();
        $penyusup = User::factory()->create();
        $kontak = $this->buatKontak($pemilik);

        $this->actingAs($penyusup)
            ->put(route('profil.contacts.update', $kontak), $this->dataKontak(['name' => 'Diubah Paksa']))
            ->assertForbidden();

        $this->assertSame('Dimas Pratama', $kontak->fresh()->name);
    }

    public function test_user_dapat_menghapus_kontak_miliknya(): void
    {
        $user = User::factory()->create();
        $kontak = $this->buatKontak($user);

        $this->actingAs($user)
            ->delete(route('profil.contacts.destroy', $kontak))
            ->assertRedirect(route('profil.show'));

        $this->assertDatabaseMissing('emergency_contacts', ['id' => $kontak->id]);
    }

    public function test_user_tidak_bisa_menghapus_kontak_milik_orang_lain(): void
    {
        $pemilik = User::factory()->create();
        $penyusup = User::factory()->create();
        $kontak = $this->buatKontak($pemilik);

        $this->actingAs($penyusup)
            ->delete(route('profil.contacts.destroy', $kontak))
            ->assertForbidden();

        $this->assertDatabaseHas('emergency_contacts', ['id' => $kontak->id]);
    }

    public function test_data_kontak_wajib_valid(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profil.contacts.store'), $this->dataKontak([
                'name' => '',
                'phone' => 'abc',
            ]))
            ->assertSessionHasErrors(['name', 'phone'], null, 'contact');
    }

    public function test_maksimal_lima_kontak_darurat(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $i) {
            $this->buatKontak($user, "Kontak {$i}");
        }

        $this->actingAs($user)
            ->post(route('profil.contacts.store'), $this->dataKontak())
            ->assertSessionHasErrors('limit', null, 'contact');

        $this->assertDatabaseCount('emergency_contacts', 5);
    }
}