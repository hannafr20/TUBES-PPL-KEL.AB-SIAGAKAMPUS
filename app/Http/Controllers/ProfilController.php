<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdatePhotoRequest;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    // Halaman "Profil saya"
    public function show(Request $request): View
    {
        $user = $request->user()->load('emergencyContacts');

        return view('profil.show', compact('user'));
    }

    // Form "Edit data diri"
    public function edit(Request $request): View
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    // Simpan perubahan data diri
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()
            ->route('profil.show')
            ->with('status', 'Data diri berhasil diperbarui.');
    }

    // Ganti password
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        // Password otomatis di-hash oleh cast 'hashed' pada model User.
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return redirect()
            ->route('profil.show')
            ->with('status', 'Password berhasil diganti.');
    }

    // Unggah atau ganti foto profil
    public function updatePhoto(UpdatePhotoRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Hapus foto lama supaya penyimpanan tidak menumpuk.
        if ($user->photo_path) {
            Storage::disk('public')->delete($user->photo_path);
        }

        $path = $request->file('photo')->store('profile-photos', 'public');
        $user->update(['photo_path' => $path]);

        return redirect()
            ->route('profil.show')
            ->with('status', 'Foto profil berhasil diperbarui.');
    }

    // Hapus foto profil (kembali ke inisial nama)
    public function destroyPhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->photo_path) {
            Storage::disk('public')->delete($user->photo_path);
            $user->update(['photo_path' => null]);
        }

        return redirect()
            ->route('profil.show')
            ->with('status', 'Foto profil dihapus.');
    }
}