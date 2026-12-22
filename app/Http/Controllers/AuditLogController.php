<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * PBI-10: Audit Trail (read-only). Khusus admin (dijaga di routes).
 */
class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to'   => ['nullable', 'date', 'after_or_equal:date_from'],
        ], [
            'date_from.date'         => 'Tanggal awal tidak valid.',
            'date_to.date'           => 'Tanggal akhir tidak valid.',
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $search   = trim((string) $request->query('q', ''));
        $dateFrom = $request->query('date_from');
        $dateTo   = $request->query('date_to');

        $query = AuditLog::query()->with('user:id,name,email');

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('action', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('ip_address', 'like', $like)
                    ->orWhereHas('user', function ($u) use ($like) {
                        $u->where('name', 'like', $like)->orWhere('email', 'like', $like);
                    });
            });
        }

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $logs = $query->latest('created_at')->latest('id')->paginate(15)->withQueryString();

        $stats = [
            'total'  => AuditLog::count(),
            'today'  => AuditLog::whereDate('created_at', today())->count(),
            'actors' => AuditLog::whereNotNull('user_id')->distinct()->count('user_id'),
            'ips'    => AuditLog::whereNotNull('ip_address')->distinct()->count('ip_address'),
        ];

        return view('admin.audit-logs.index', compact('logs', 'stats', 'search', 'dateFrom', 'dateTo'));
    }

    public function export(): StreamedResponse
    {
        $logs = AuditLog::with('user:id,name,email')->latest('created_at')->latest('id')->get();

        return response()->streamDownload(function () use ($logs) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Waktu', 'Aktor', 'Email', 'Aksi', 'Deskripsi', 'IP']);
            foreach ($logs as $log) {
                fputcsv($out, [
                    $log->id,
                    $log->created_at?->toDateTimeString(),
                    $log->user?->name ?? 'Sistem',
                    $log->user?->email ?? '',
                    $log->action,
                    $log->description,
                    $log->ip_address,
                ]);
            }
            fclose($out);
        }, 'audit-logs-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}