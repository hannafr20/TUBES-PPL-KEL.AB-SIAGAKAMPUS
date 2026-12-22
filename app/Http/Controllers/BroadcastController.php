<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBroadcastRequest;
use App\Models\Broadcast;
use App\Models\User;
use App\Notifications\BroadcastNotification;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class BroadcastController extends Controller
{
    public function index(): View
    {
        $broadcasts = Broadcast::with('sender:id,name')
            ->latest()
            ->paginate(10);

        $roles = Role::orderBy('name')->pluck('name');

        $stats = [
            'total' => Broadcast::count(),
            'recipients' => (int) Broadcast::sum('recipients_count'),
            'today' => Broadcast::whereDate('created_at', today())->count(),
        ];

        return view('broadcast.index', compact('broadcasts', 'roles', 'stats'));
    }

    public function store(StoreBroadcastRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $targetRoles = array_values(array_unique($validated['target_roles']));

        $recipients = User::role($targetRoles)->get()->unique('id');

        $broadcast = Broadcast::create([
            'sender_id' => $request->user()->id,
            'judul' => $validated['judul'],
            'pesan' => $validated['pesan'],
            'target_roles' => $targetRoles,
            'recipients_count' => $recipients->count(),
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new BroadcastNotification($broadcast));
        }

        AuditLogger::log(
            'broadcast.sent',
            "Broadcast \"{$broadcast->judul}\" dikirim ke {$recipients->count()} pengguna (role: ".implode(', ', $targetRoles).')'
        );

        return redirect()
            ->route('admin.broadcast.index')
            ->with('success', "Broadcast berhasil dikirim ke {$recipients->count()} pengguna.");
    }

    public function togglePin(Broadcast $broadcast): RedirectResponse
    {
        $broadcast->update(['is_pinned' => ! $broadcast->is_pinned]);

        return back()->with('success', $broadcast->is_pinned
            ? 'Broadcast disematkan sebagai banner peringatan.'
            : 'Sematan broadcast dilepas.');
    }

    public function notifications(Request $request): View
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        $unreadCount = $request->user()->unreadNotifications()->count();

        return view('broadcast.notifications', compact('notifications', 'unreadCount'));
    }

    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()
            ->notifications()
            ->whereKey($id)
            ->firstOrFail();

        $notification->markAsRead();

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
