<?php

namespace App\Http\Controllers;

use App\Http\Requests\SarAssignmentRequest;
use App\Models\FloodZone;
use App\Models\Report;
use App\Models\SarAssignment;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SarAssignmentController extends Controller
{
    private const INDEX_ROUTE = 'admin.assignments.index';

    private const MINE_ROUTE = 'assignments.mine';

    private const FLASH_SUCCESS = 'success';

    private const COL_SEARCH = 'search';

    private const COL_STATUS = 'status';

    private const COL_PRIORITY = 'priority';

    private const COL_ASSIGNEE = 'assignee_id';

    private const COL_ASSIGNED_AT = 'assigned_at';

    private const COL_COMPLETED_AT = 'completed_at';

    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $assignments = $this->filteredAssignments($filters);
        $allAssignments = SarAssignment::query()->get();

        return view('admin.assignments.index', [
            'assignments' => $assignments,
            'stats' => $this->buildStats($allAssignments),
            'filters' => $filters,
            'users' => User::with('roles')->orderBy('name')->get(),
            'floodZones' => FloodZone::orderBy('name')->get(),
            'reports' => $this->activeReports(),
            'priorities' => SarAssignment::PRIORITIES,
            'statuses' => SarAssignment::STATUSES,
        ]);
    }

    public function store(SarAssignmentRequest $request): RedirectResponse
    {
        $assignment = SarAssignment::create($this->payload($request, true));
        $assignment->load('assignee');

        $assigneeName = $assignment->assignee?->name ?? 'Petugas';
        AuditLogger::log(
            'sar_assignment.created',
            "Menugaskan {$assigneeName} pada '{$assignment->title}' di {$assignment->location_name}"
        );

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with(self::FLASH_SUCCESS, "Penugasan berhasil diberikan kepada {$assigneeName}.");
    }

    public function update(SarAssignmentRequest $request, SarAssignment $assignment): RedirectResponse
    {
        $assignment->update($this->payload($request, false, $assignment));
        $assignment->load('assignee');

        $assigneeName = $assignment->assignee?->name ?? 'Petugas';
        AuditLogger::log(
            'sar_assignment.updated',
            "Memperbarui penugasan '{$assignment->title}' ({$assigneeName}) menjadi status '{$assignment->status}'"
        );

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with(self::FLASH_SUCCESS, 'Penugasan tim lapangan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, SarAssignment $assignment): RedirectResponse
    {
        $validated = $request->validate([
            self::COL_STATUS => ['required', Rule::in(SarAssignment::STATUSES)],
        ]);

        $newStatus = (string) $validated[self::COL_STATUS];
        $assignment->update([
            self::COL_STATUS => $newStatus,
            self::COL_COMPLETED_AT => $newStatus === SarAssignment::STATUS_DONE ? now() : null,
        ]);

        AuditLogger::log(
            'sar_assignment.status_changed',
            "Status penugasan '{$assignment->title}' diubah menjadi '{$newStatus}'"
        );

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with(self::FLASH_SUCCESS, 'Status penugasan berhasil diperbarui.');
    }

    public function destroy(SarAssignment $assignment): RedirectResponse
    {
        $title = $assignment->title;
        $assignment->delete();

        AuditLogger::log('sar_assignment.deleted', "Menghapus penugasan '{$title}'");

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with(self::FLASH_SUCCESS, 'Penugasan tim lapangan berhasil dihapus.');
    }

    public function mine(Request $request): View
    {
        $userId = (int) $request->user()->id;
        $assignments = SarAssignment::with(['assigner', 'floodZone', 'report'])
            ->where(self::COL_ASSIGNEE, $userId)
            ->orderByDesc(self::COL_ASSIGNED_AT)
            ->orderByDesc('id')
            ->get();

        return view('assignments.mine', [
            'assignments' => $assignments,
            'stats' => $this->buildStats($assignments),
            'statuses' => SarAssignment::STATUSES,
        ]);
    }

    public function updateOwnStatus(Request $request, SarAssignment $assignment): RedirectResponse
    {
        abort_if((int) $assignment->assignee_id !== (int) $request->user()->id, 403);

        $validated = $request->validate([
            self::COL_STATUS => ['required', Rule::in(SarAssignment::STATUSES)],
        ]);

        $newStatus = (string) $validated[self::COL_STATUS];
        $assignment->update([
            self::COL_STATUS => $newStatus,
            self::COL_COMPLETED_AT => $newStatus === SarAssignment::STATUS_DONE ? now() : null,
        ]);

        AuditLogger::log(
            'sar_assignment.progress_updated',
            "Petugas memperbarui status penugasan '{$assignment->title}' menjadi '{$newStatus}'"
        );

        return redirect()
            ->route(self::MINE_ROUTE)
            ->with(self::FLASH_SUCCESS, 'Progres penugasan Anda berhasil diperbarui.');
    }

    /**
     * @return array{search: string, status: string, priority: string, assignee_id: string}
     */
    private function extractFilters(Request $request): array
    {
        return [
            self::COL_SEARCH => trim((string) $request->query(self::COL_SEARCH, '')),
            self::COL_STATUS => (string) $request->query(self::COL_STATUS, ''),
            self::COL_PRIORITY => (string) $request->query(self::COL_PRIORITY, ''),
            self::COL_ASSIGNEE => (string) $request->query(self::COL_ASSIGNEE, ''),
        ];
    }

    /**
     * @param  array{search: string, status: string, priority: string, assignee_id: string}  $filters
     * @return Collection<int, SarAssignment>
     */
    private function filteredAssignments(array $filters): Collection
    {
        return SarAssignment::with(['assignee.roles', 'assigner', 'floodZone', 'report'])
            ->when($filters[self::COL_SEARCH] !== '', function ($query) use ($filters): void {
                $term = '%'.$filters[self::COL_SEARCH].'%';
                $query->where(function ($sub) use ($term): void {
                    $sub->where('title', 'like', $term)
                        ->orWhere('code', 'like', $term)
                        ->orWhere('location_name', 'like', $term);
                });
            })
            ->when(
                in_array($filters[self::COL_STATUS], SarAssignment::STATUSES, true),
                fn ($query) => $query->where(self::COL_STATUS, $filters[self::COL_STATUS])
            )
            ->when(
                in_array($filters[self::COL_PRIORITY], SarAssignment::PRIORITIES, true),
                fn ($query) => $query->where(self::COL_PRIORITY, $filters[self::COL_PRIORITY])
            )
            ->when(
                ctype_digit($filters[self::COL_ASSIGNEE]),
                fn ($query) => $query->where(self::COL_ASSIGNEE, (int) $filters[self::COL_ASSIGNEE])
            )
            ->orderByDesc(self::COL_ASSIGNED_AT)
            ->orderByDesc('id')
            ->get();
    }

    /**
     * @param  Collection<int, SarAssignment>  $assignments
     * @return array{total: int, active: int, urgent: int, completed: int}
     */
    private function buildStats(Collection $assignments): array
    {
        return [
            'total' => $assignments->count(),
            'active' => $assignments->whereIn(self::COL_STATUS, SarAssignment::ACTIVE_STATUSES)->count(),
            'urgent' => $assignments->whereIn(self::COL_PRIORITY, SarAssignment::URGENT_PRIORITIES)->count(),
            'completed' => $assignments->where(self::COL_STATUS, SarAssignment::STATUS_DONE)->count(),
        ];
    }

    /**
     * @return Collection<int, Report>
     */
    private function activeReports(): Collection
    {
        if (! Schema::hasTable('reports')) {
            return collect();
        }

        return Report::query()
            ->whereIn(self::COL_STATUS, [
                Report::STATUS_PENDING,
                Report::STATUS_VERIFIED,
                Report::STATUS_HANDLING,
            ])
            ->orderByDesc('id')
            ->limit(25)
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(
        SarAssignmentRequest $request,
        bool $isCreating,
        ?SarAssignment $existing = null
    ): array {
        $data = $request->safe()->only([
            'code',
            'title',
            self::COL_ASSIGNEE,
            'flood_zone_id',
            'report_id',
            'location_name',
            self::COL_PRIORITY,
            self::COL_STATUS,
            'instructions',
        ]);

        $status = (string) $data[self::COL_STATUS];

        return $data + [
            'assigned_by' => $existing?->assigned_by ?? $request->user()?->id,
            self::COL_ASSIGNED_AT => $isCreating ? now() : ($existing?->assigned_at ?? now()),
            self::COL_COMPLETED_AT => $status === SarAssignment::STATUS_DONE
                ? ($existing?->completed_at ?? now())
                : null,
        ];
    }
}
