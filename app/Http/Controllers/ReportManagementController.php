<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * PBI-05 (TPA-22): Manajemen & Verifikasi Laporan Banjir. Khusus role admin (dijaga di routes).
 */
class ReportManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');
        if ($status !== 'all' && ! in_array($status, Report::statusKeys(), true)) {
            $status = 'all';
        }

        $query = Report::query()->with('user:id,name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $like = '%' . $search . '%';
                $q->where('nama', 'like', $like)
                    ->orWhere('nim', 'like', $like)
                    ->orWhere('lokasi', 'like', $like)
                    ->orWhere('pengaduan', 'like', $like)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like));
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $reports = $query->latest()->paginate(10)->withQueryString();

        // Hitungan per status (satu query).
        $counts = Report::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $stats = ['all' => array_sum($counts)];
        foreach (Report::statusKeys() as $key) {
            $stats[$key] = (int) ($counts[$key] ?? 0);
        }

        return view('admin.reports.index', compact('reports', 'stats', 'search', 'status'));
    }

    public function show(Report $report)
    {
        $report->load(['user:id,name,email', 'reviewer:id,name']);

        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $data = $request->validate([
            'status'           => ['required', Rule::in(Report::statusKeys())],
            'rejection_reason' => ['nullable', 'required_if:status,rejected', 'string', 'max:500'],
        ], [
            'status.required'              => 'Status wajib dipilih.',
            'status.in'                    => 'Status tidak valid.',
            'rejection_reason.required_if' => 'Alasan penolakan wajib diisi bila laporan ditolak.',
        ]);

        $old = $report->status;
        $new = $data['status'];

        $payload = ['status' => $new];
        if (Schema::hasColumn('reports', 'rejection_reason')) {
            $payload['rejection_reason'] = $new === Report::STATUS_REJECTED ? $data['rejection_reason'] : null;
        }
        if (Schema::hasColumn('reports', 'reviewed_by')) {
            $payload['reviewed_by'] = Auth::id();
        }
        if (Schema::hasColumn('reports', 'reviewed_at')) {
            $payload['reviewed_at'] = now();
        }

        $report->update($payload);

        AuditLogger::record(
            'report.status_updated',
            "Laporan #{$report->id} ({$report->lokasi}) diubah dari '{$old}' menjadi '{$new}'"
            . ($new === Report::STATUS_REJECTED ? ". Alasan: {$data['rejection_reason']}" : '')
        );

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', 'Status laporan #' . $report->id . ' berhasil diperbarui menjadi ' . $report->statusMeta()['label'] . '.');
    }

    public function destroy(Report $report)
    {
        $id = $report->id;
        $lokasi = $report->lokasi;
        $usesSoftDeletes = in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($report), true);

        // Soft delete: foto dipertahankan agar bisa dipulihkan. Hard delete: bersihkan foto.
        if (! $usesSoftDeletes && filled($report->photo_path)) {
            try {
                Storage::disk('public')->delete($report->photo_path);
            } catch (\Throwable $e) {
                // abaikan, penghapusan data tetap dilanjutkan
            }
        }

        $report->delete();

        AuditLogger::record('report.deleted', "Laporan #{$id} ({$lokasi}) dihapus" . ($usesSoftDeletes ? ' (soft delete)' : ''));

        return redirect()
            ->route('admin.reports.index')
            ->with('success', "Laporan #{$id} berhasil dihapus.");
    }

    public function export(): StreamedResponse
    {
        $reports = Report::with(['user:id,name', 'reviewer:id,name'])->latest()->get();

        return response()->streamDownload(function () use ($reports) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Nama', 'NIM', 'Jurusan', 'Lokasi', 'Tipe', 'Tinggi Air (cm)', 'Status', 'Peninjau', 'Pengaduan', 'Dibuat']);
            foreach ($reports as $r) {
                fputcsv($out, [
                    $r->id,
                    $r->nama,
                    $r->nim,
                    $r->jurusan,
                    $r->lokasi,
                    $r->location_type,
                    $r->water_depth_cm,
                    $r->status,
                    $r->reviewer?->name,
                    $r->pengaduan,
                    $r->created_at?->toDateTimeString(),
                ]);
            }
            fclose($out);
        }, 'laporan-banjir-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }
}