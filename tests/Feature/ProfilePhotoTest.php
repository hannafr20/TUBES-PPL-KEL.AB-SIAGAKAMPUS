<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
    }

    public function test_user_dapat_mengunggah_foto_profil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profil.photo.update'), [
                'photo' => UploadedFile::fake()->image('foto.jpg'),
            ])
            ->assertRedirect(route('profil.show'));

        $user->refresh();
        $this->assertNotNull($user->photo_path);
        Storage::disk('public')->assertExists($user->photo_path);
    }

    public function test_foto_lama_dihapus_saat_diganti(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('profil.photo.update'), [
            'photo' => UploadedFile::fake()->image('lama.jpg'),
        ]);
        $fotoLama = $user->fresh()->photo_path;

        $this->actingAs($user)->post(route('profil.photo.update'), [
            'photo' => UploadedFile::fake()->image('baru.png'),
        ]);

        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($user->fresh()->photo_path);
    }

    public function test_berkas_selain_gambar_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profil.photo.update'), [
                'photo' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('photo');

        $this->assertNull($user->fresh()->photo_path);
    }

    public function test_foto_lebih_dari_2mb_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profil.photo.update'), [
                'photo' => UploadedFile::fake()->image('besar.jpg')->size(3000),
            ])
            ->assertSessionHasErrors('photo');
    }

    public function test_foto_wajib_dipilih(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('profil.photo.update'), [])
            ->assertSessionHasErrors('photo');
    }

    public function test_user_dapat_menghapus_foto_profil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('profil.photo.update'), [
            'photo' => UploadedFile::fake()->image('foto.jpg'),
        ]);
        $path = $user->fresh()->photo_path;

        $this->actingAs($user)
            ->delete(route('profil.photo.destroy'))
            ->assertRedirect(route('profil.show'));

        $this->assertNull($user->fresh()->photo_path);
        Storage::disk('public')->assertMissing($path);
    }
}