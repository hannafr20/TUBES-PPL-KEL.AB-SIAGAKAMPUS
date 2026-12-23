<?php

namespace App\Http\Controllers;

use App\Http\Requests\EvacuationRouteRequest;
use App\Models\EvacuationRoute;
use App\Models\FloodZone;
use App\Services\AuditLogger;
use App\Services\EvacuationRouteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MapController extends Controller
{
    private const INDEX_ROUTE = 'evacuation.index';

    private const FLASH_SUCCESS = 'success';

    private const RULE_REQUIRED = 'required';

    private const RULE_NUMERIC = 'numeric';

    private const COL_STATUS = 'status';

    private const COL_ORIGIN_NAME = 'origin_name';

    private const COL_ORIGIN_LAT = 'origin_lat';

    private const COL_ORIGIN_LNG = 'origin_lng';

    private const COL_DEST_NAME = 'destination_name';

    private const COL_DEST_LAT = 'destination_lat';

    private const COL_DEST_LNG = 'destination_lng';

    public function __construct(private readonly EvacuationRouteService $routeService) {}

    public function evacuationRoutes(Request $request): View
    {
        $statusFilter = (string) $request->query(self::COL_STATUS, '');
        $routes = EvacuationRoute::with('updater')
            ->when(
                in_array($statusFilter, EvacuationRoute::STATUSES, true),
                fn ($query) => $query->where(self::COL_STATUS, $statusFilter)
            )
            ->orderBy('name')
            ->get();

        $allRoutes = EvacuationRoute::query()->get();
        $highRiskZones = FloodZone::highRisk()->orderByDesc('water_level_cm')->get();

        $selectedRouteId = $request->integer('route_id');
        $calculation = $selectedRouteId > 0
            ? $this->evaluateById($selectedRouteId, $highRiskZones)
            : session('route_calculation');

        return view('evacuation.index', [
            'routes' => $routes,
            'highRiskZones' => $highRiskZones,
            'stats' => $this->buildStats($allRoutes, $highRiskZones),
            'statuses' => EvacuationRoute::STATUSES,
            'statusFilter' => $statusFilter,
            'calculation' => $calculation,
        ]);
    }

    public function route(Request $request): JsonResponse|RedirectResponse
    {
        $highRiskZones = FloodZone::highRisk()->get();
        $routeId = $request->integer('route_id');

        if ($routeId > 0) {
            $selected = EvacuationRoute::findOrFail($routeId);
            $result = $this->routeService->evaluateRoute($selected, $highRiskZones);
        } else {
            $validated = $request->validate([
                self::COL_ORIGIN_NAME => ['nullable', 'string', 'max:255'],
                self::COL_ORIGIN_LAT => [self::RULE_REQUIRED, self::RULE_NUMERIC, 'between:-90,90'],
                self::COL_ORIGIN_LNG => [self::RULE_REQUIRED, self::RULE_NUMERIC, 'between:-180,180'],
                self::COL_DEST_NAME => ['nullable', 'string', 'max:255'],
                self::COL_DEST_LAT => [self::RULE_REQUIRED, self::RULE_NUMERIC, 'between:-90,90'],
                self::COL_DEST_LNG => [self::RULE_REQUIRED, self::RULE_NUMERIC, 'between:-180,180'],
            ]);

            $result = $this->routeService->evaluate(
                (float) $validated[self::COL_ORIGIN_LAT],
                (float) $validated[self::COL_ORIGIN_LNG],
                (float) $validated[self::COL_DEST_LAT],
                (float) $validated[self::COL_DEST_LNG],
                $highRiskZones,
                (string) ($validated[self::COL_ORIGIN_NAME] ?? 'Lokasi Awal'),
                (string) ($validated[self::COL_DEST_NAME] ?? 'Titik Kumpul')
            );
        }

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with('route_calculation', $result);
    }

    public function store(EvacuationRouteRequest $request): RedirectResponse
    {
        $evacuationRoute = EvacuationRoute::create($this->payload($request));

        AuditLogger::log('evacuation_route.created', "Menambahkan rute evakuasi '{$evacuationRoute->name}'");

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with(self::FLASH_SUCCESS, 'Rute evakuasi berhasil ditambahkan.');
    }

    public function update(EvacuationRouteRequest $request, EvacuationRoute $evacuationRoute): RedirectResponse
    {
        $evacuationRoute->update($this->payload($request));

        AuditLogger::log('evacuation_route.updated', "Memperbarui rute evakuasi '{$evacuationRoute->name}'");

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with(self::FLASH_SUCCESS, 'Rute evakuasi berhasil diperbarui.');
    }

    public function destroy(EvacuationRoute $evacuationRoute): RedirectResponse
    {
        $routeName = $evacuationRoute->name;
        $evacuationRoute->delete();

        AuditLogger::log('evacuation_route.deleted', "Menghapus rute evakuasi '{$routeName}'");

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with(self::FLASH_SUCCESS, 'Rute evakuasi berhasil dihapus.');
    }

    /**
     * @param  Collection<int, FloodZone>  $highRiskZones
     * @return array<string, mixed>|null
     */
    private function evaluateById(int $routeId, Collection $highRiskZones): ?array
    {
        $route = EvacuationRoute::find($routeId);

        return $route ? $this->routeService->evaluateRoute($route, $highRiskZones) : null;
    }

    /**
     * @param  Collection<int, EvacuationRoute>  $routes
     * @param  Collection<int, FloodZone>  $highRiskZones
     * @return array{total: int, active: int, assembly_points: int, avoided_zones: int}
     */
    private function buildStats(Collection $routes, Collection $highRiskZones): array
    {
        return [
            'total' => $routes->count(),
            'active' => $routes->where(self::COL_STATUS, 'aktif')->count(),
            'assembly_points' => $routes->pluck(self::COL_DEST_NAME)->unique()->count(),
            'avoided_zones' => $highRiskZones->count(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(EvacuationRouteRequest $request): array
    {
        $data = $request->safe()->only([
            'name',
            self::COL_ORIGIN_NAME,
            self::COL_ORIGIN_LAT,
            self::COL_ORIGIN_LNG,
            self::COL_DEST_NAME,
            self::COL_DEST_LAT,
            self::COL_DEST_LNG,
            self::COL_STATUS,
            'notes',
        ]);

        $distance = $this->routeService->distanceMeters(
            (float) $data[self::COL_ORIGIN_LAT],
            (float) $data[self::COL_ORIGIN_LNG],
            (float) $data[self::COL_DEST_LAT],
            (float) $data[self::COL_DEST_LNG]
        );

        return $data + [
            'distance_meters' => $distance,
            'estimated_minutes' => $this->routeService->estimateMinutes($distance),
            'updated_by' => $request->user()?->id,
        ];
    }
}
