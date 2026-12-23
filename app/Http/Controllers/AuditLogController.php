<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

/**
 * PBI-10: Audit Trail (read-only). Khusus admin (dijaga di routes).
 */
class AuditLogController extends Controller
{
    private const PER_PAGE = 15;

    public function index(Request $request): View
    {
        $this->validateFilters($request);

        $search   = trim((string) $request->query('q', ''));
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo   = (string) $request->query('date_to', '');

        $logs = AuditLog::query()
            ->with('user:id,name,email')
            ->search($search)
            ->betweenDates($dateFrom, $dateTo)
            ->latest('created_at')
            ->latest('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('admin.audit-logs.index', [
            'logs'     => $logs,
            'stats'    => AuditLog::summary(),
            'search'   => $search,
            'dateFrom' => $dateFrom,
            'dateTo'   => $dateTo,
        ]);
    }

    private function validateFilters(Request $request): void
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to'   => ['nullable', 'date', 'after_or_equal:date_from'],
        ], [
            'date_from.date'         => 'Tanggal awal tidak valid.',
            'date_to.date'           => 'Tanggal akhir tidak valid.',
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);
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