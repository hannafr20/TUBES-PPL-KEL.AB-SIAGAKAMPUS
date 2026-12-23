<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

/**
 * PBI-05 (TPA-22): Manajemen & Verifikasi Laporan Banjir.
 * Khusus role admin (dijaga middleware di routes).
 */
class ReportManagementController extends Controller
{
    private const PER_PAGE = 10;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = $this->resolveStatus($request->query('status'));

        $reports = Report::query()
            ->with('user:id,name')
            ->search($search)
            ->ofStatus($status)
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('admin.reports.index', [
            'reports' => $reports,
            'stats'   => Report::statusCounts(),
            'search'  => $search,
            'status'  => $status,
        ]);
    }

    public function show(Report $report): View
    {
        $report->load(['user:id,name,email', 'reviewer:id,name']);

        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        $data = $this->validateStatus($request);

        $old = $report->status;
        $new = $data['status'];

        $report->update($this->statusPayload($new, $data['rejection_reason'] ?? null));

        $this->audit('report.status_updated', $this->statusChangeMessage($report, $old, $new, $data['rejection_reason'] ?? null));

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', "Status laporan #{$report->id} berhasil diperbarui menjadi {$report->statusMeta()['label']}.");
    }

    public function destroy(Report $report): RedirectResponse
    {
        $id = $report->id;
        $lokasi = $report->lokasi;
        $softDeletes = $this->usesSoftDeletes($report);

        // Soft delete: foto dipertahankan agar bisa dipulihkan. Hard delete: bersihkan foto.
        if (! $softDeletes) {
            $this->deletePhoto($report);
        }

        $report->delete();

        $this->audit('report.deleted', "Laporan #{$id} ({$lokasi}) dihapus" . ($softDeletes ? ' (soft delete)' : ''));

        return redirect()
            ->route('admin.reports.index')
            ->with('success', "Laporan #{$id} berhasil dihapus.");
    }

    /** Status dari query string; nilai tidak dikenal atau kosong menjadi 'all'. */
    private function resolveStatus(mixed $status): string
    {
        return in_array($status, Report::statusKeys(), true) ? $status : 'all';
    }

    /** @return array{status: string, rejection_reason?: string|null} */
    private function validateStatus(Request $request): array
    {
        return $request->validate([
            'status'           => ['required', Rule::in(Report::statusKeys())],
            'rejection_reason' => ['nullable', 'required_if:status,rejected', 'string', 'max:500'],
        ], [
            'status.required'              => 'Status wajib dipilih.',
            'status.in'                    => 'Status tidak valid.',
            'rejection_reason.required_if' => 'Alasan penolakan wajib diisi bila laporan ditolak.',
        ]);
    }

    /**
     * Data yang disimpan saat status berubah. Kolom opsional hanya ikut
     * bila memang ada di tabel (aman bila skema proyek berbeda).
     */
    private function statusPayload(string $status, ?string $reason): array
    {
        $optional = [
            'rejection_reason' => $status === Report::STATUS_REJECTED ? $reason : null,
            'reviewed_by'      => Auth::id(),
            'reviewed_at'      => now(),
        ];

        $existing = array_flip(Schema::getColumnListing('reports'));

        return ['status' => $status] + array_intersect_key($optional, $existing);
    }

    private function statusChangeMessage(Report $report, string $old, string $new, ?string $reason): string
    {
        $message = "Laporan #{$report->id} ({$report->lokasi}) diubah dari '{$old}' menjadi '{$new}'";

        return $new === Report::STATUS_REJECTED ? "{$message}. Alasan: {$reason}" : $message;
    }

    private function usesSoftDeletes(Report $report): bool
    {
        return in_array(SoftDeletes::class, class_uses_recursive($report), true);
    }

    private function deletePhoto(Report $report): void
    {
        if (blank($report->photo_path)) {
            return;
        }

        try {
            Storage::disk('public')->delete($report->photo_path);
        } catch (\Throwable $e) {
            // abaikan: penghapusan data tetap dilanjutkan
        }
    }

    /** Pencatatan audit trail (PBI-10); dilewati bila helper belum tersedia. */
    private function audit(string $action, string $description): void
    {
        if (! class_exists(AuditLogger::class)) {
            return;
        }

        AuditLogger::record($action, $description);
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