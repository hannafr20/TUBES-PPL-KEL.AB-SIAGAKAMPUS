<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSOSRequest;
use App\Models\SOSAlert;
use App\Models\User;
use App\Notifications\SOSAlertNotification;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class SOSController extends Controller
{
    public function create(Request $request): View
    {
        $user = $request->user();

        $activeAlert = SOSAlert::with('handler:id,name')
            ->where('user_id', $user->id)
            ->whereIn('status', [SOSAlert::STATUS_ACTIVE, SOSAlert::STATUS_DISPATCHED])
            ->latest()
            ->first();

        $history = SOSAlert::with('handler:id,name')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('sos.create', compact('activeAlert', 'history'));
    }

    public function store(StoreSOSRequest $request): RedirectResponse
    {
        $user = $request->user();

        $hasOpen = SOSAlert::where('user_id', $user->id)
            ->whereIn('status', [SOSAlert::STATUS_ACTIVE, SOSAlert::STATUS_DISPATCHED])
            ->exists();

        if ($hasOpen) {
            return redirect()
                ->route('sos.create')
                ->with('error', 'Kamu masih memiliki sinyal SOS aktif. Batalkan terlebih dahulu sebelum mengirim sinyal baru.');
        }

        $validated = $request->validated();

        $sosAlert = SOSAlert::create([
            'user_id' => $user->id,
            'lokasi' => $validated['lokasi'],
            'pesan' => $validated['pesan'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'status' => SOSAlert::STATUS_ACTIVE,
        ]);

        $sosAlert->load('user:id,name');

        if (Role::where('name', 'admin')->exists()) {
            $admins = User::role('admin')->whereKeyNot($user->id)->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new SOSAlertNotification($sosAlert));
            }
        }

        AuditLogger::log(
            'sos.created',
            "SOS #{$sosAlert->id} dikirim oleh {$user->name} dari {$sosAlert->lokasi}"
        );

        return redirect()
            ->route('sos.create')
            ->with('success', 'Sinyal SOS berhasil dikirim! Tim SiagaKampus telah diberi tahu.');
    }

    public function cancel(Request $request, SOSAlert $sosAlert): RedirectResponse
    {
        abort_unless($sosAlert->user_id === $request->user()->id, 403);

        if (! $sosAlert->isOpen()) {
            return redirect()
                ->route('sos.create')
                ->with('error', 'Sinyal SOS ini sudah tidak aktif.');
        }

        $sosAlert->update([
            'status' => SOSAlert::STATUS_CANCELLED,
        ]);

        AuditLogger::log(
            'sos.cancelled',
            "SOS #{$sosAlert->id} dibatalkan oleh {$request->user()->name}"
        );

        return redirect()
            ->route('sos.create')
            ->with('success', 'Sinyal SOS berhasil dibatalkan.');
    }
}
