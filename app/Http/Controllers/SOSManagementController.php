<?php

namespace App\Http\Controllers;

use App\Http\Requests\DispatchSOSRequest;
use App\Models\SOSAlert;
use App\Notifications\SOSAlertNotification;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SOSManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        if ($status !== 'all' && ! in_array($status, SOSAlert::statusKeys(), true)) {
            $status = 'all';
        }

        $query = SOSAlert::query()->with(['user:id,name,email,phone', 'handler:id,name']);

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('lokasi', 'like', $like)
                    ->orWhere('pesan', 'like', $like)
                    ->orWhere('responder_name', 'like', $like)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like));
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $alerts = $query
            ->orderByRaw("CASE status WHEN 'active' THEN 1 WHEN 'dispatched' THEN 2 WHEN 'resolved' THEN 3 ELSE 4 END")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = SOSAlert::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $stats = ['all' => array_sum($counts)];
        foreach (SOSAlert::statusKeys() as $key) {
            $stats[$key] = (int) ($counts[$key] ?? 0);
        }

        return view('admin.sos.index', compact('alerts', 'stats', 'search', 'status'));
    }

    public function show(SOSAlert $sosAlert): View
    {
        $sosAlert->load(['user.emergencyContacts', 'handler:id,name']);

        return view('admin.sos.show', compact('sosAlert'));
    }

    public function dispatch(DispatchSOSRequest $request, SOSAlert $sosAlert): RedirectResponse
    {
        $data = $request->validated();

        $oldStatus = $sosAlert->status;
        $newStatus = $data['status'];

        $payload = [
            'status' => $newStatus,
            'handled_by' => Auth::id(),
            'responder_name' => $data['responder_name'] ?? $sosAlert->responder_name,
            'dispatch_note' => $data['dispatch_note'] ?? null,
        ];

        if ($newStatus === SOSAlert::STATUS_DISPATCHED && $sosAlert->dispatched_at === null) {
            $payload['dispatched_at'] = now();
        }

        if ($newStatus === SOSAlert::STATUS_RESOLVED) {
            $payload['resolved_at'] = now();
        }

        $sosAlert->update($payload);
        $sosAlert->load('user:id,name');

        if ($sosAlert->user && $oldStatus !== $newStatus) {
            $label = $sosAlert->statusMeta()['label'];
            $pesan = match ($newStatus) {
                SOSAlert::STATUS_DISPATCHED => "Tim {$sosAlert->responder_name} telah ditugaskan ke {$sosAlert->lokasi}.".($sosAlert->dispatch_note ? " Catatan: {$sosAlert->dispatch_note}" : ''),
                SOSAlert::STATUS_RESOLVED => "Penanganan SOS di {$sosAlert->lokasi} telah ditandai selesai.".($sosAlert->dispatch_note ? " Catatan: {$sosAlert->dispatch_note}" : ''),
                default => "Status SOS #{$sosAlert->id} diperbarui menjadi {$label}.",
            };

            $sosAlert->user->notify(new SOSAlertNotification(
                $sosAlert,
                "Pembaruan SOS: {$label}",
                $pesan,
            ));
        }

        AuditLogger::log(
            'sos.status_updated',
            "SOS #{$sosAlert->id} ({$sosAlert->lokasi}) diubah dari '{$oldStatus}' menjadi '{$newStatus}'"
            .($sosAlert->responder_name ? " (tim: {$sosAlert->responder_name})" : '')
        );

        return redirect()
            ->route('admin.sos.show', $sosAlert)
            ->with('success', "Status SOS #{$sosAlert->id} berhasil diperbarui menjadi {$sosAlert->statusMeta()['label']}.");
    }

    public function export(): StreamedResponse
    {
        $alerts = SOSAlert::with(['user:id,name,email', 'handler:id,name'])->latest()->get();

        return response()->streamDownload(function () use ($alerts) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Pelapor', 'Email', 'Lokasi', 'Latitude', 'Longitude', 'Pesan', 'Status', 'Tim/Petugas', 'Ditangani Oleh', 'Dibuat', 'Ditugaskan', 'Selesai']);
            foreach ($alerts as $a) {
                fputcsv($out, [
                    $a->id,
                    $a->user?->name,
                    $a->user?->email,
                    $a->lokasi,
                    $a->latitude,
                    $a->longitude,
                    $a->pesan,
                    $a->status,
                    $a->responder_name,
                    $a->handler?->name,
                    $a->created_at?->toDateTimeString(),
                    $a->dispatched_at?->toDateTimeString(),
                    $a->resolved_at?->toDateTimeString(),
                ]);
            }
            fclose($out);
        }, 'sos-alerts-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}
