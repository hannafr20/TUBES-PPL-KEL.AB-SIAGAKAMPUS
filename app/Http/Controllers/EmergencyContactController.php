<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmergencyContactRequest;
use App\Models\EmergencyContact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmergencyContactController extends Controller
{
    private const MAX_CONTACTS = 5;

    // Tambah kontak darurat
    public function store(EmergencyContactRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->emergencyContacts()->count() >= self::MAX_CONTACTS) {
            return back()->withErrors(
                ['limit' => 'Maksimal '.self::MAX_CONTACTS.' kontak darurat.'],
                'contact'
            );
        }

        // Kontak pertama otomatis menjadi kontak utama.
        $isPrimary = $request->boolean('is_primary')
            || $user->emergencyContacts()->doesntExist();

        if ($isPrimary) {
            $user->emergencyContacts()->update(['is_primary' => false]);
        }

        $user->emergencyContacts()->create(
            $request->safe()->only(['name', 'relationship', 'phone'])
            + ['is_primary' => $isPrimary]
        );

        return redirect()
            ->route('profil.show')
            ->with('status', 'Kontak darurat berhasil ditambahkan.');
    }

    // Ubah kontak darurat
    public function update(EmergencyContactRequest $request, EmergencyContact $contact): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $contact);

        $isPrimary = $request->boolean('is_primary');

        if ($isPrimary) {
            $request->user()->emergencyContacts()
                ->whereKeyNot($contact->id)
                ->update(['is_primary' => false]);
        }

        $contact->update(
            $request->safe()->only(['name', 'relationship', 'phone'])
            + ['is_primary' => $isPrimary]
        );

        return redirect()
            ->route('profil.show')
            ->with('status', 'Kontak darurat berhasil diperbarui.');
    }

    // Hapus kontak darurat
    public function destroy(Request $request, EmergencyContact $contact): RedirectResponse
    {
        $this->pastikanMilikSendiri($request, $contact);

        $contact->delete();

        return redirect()
            ->route('profil.show')
            ->with('status', 'Kontak darurat berhasil dihapus.');
    }

    // Tolak (403) kalau kontak ini bukan milik user yang sedang login.
    private function pastikanMilikSendiri(Request $request, EmergencyContact $contact): void
    {
        abort_unless($contact->user_id === $request->user()->id, 403);
    }
}