<?php

namespace App\Http\Controllers;

use App\Http\Requests\FloodZoneRequest;
use App\Models\FloodZone;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ZoneController extends Controller
{
    private const INDEX_ROUTE = 'admin.zones.index';

    private const FLASH_SUCCESS = 'success';

    private const CSV_FILENAME = 'zona-banjir-siagakampus.csv';

    private const COL_SEARCH = 'search';

    private const COL_RISK_LEVEL = 'risk_level';

    private const COL_STATUS = 'status';

    private const COL_WATER_LEVEL = 'water_level_cm';

    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $zones = $this->filteredZones($filters);
        $allZones = FloodZone::query()->get();

        return view('admin.zones.index', [
            'zones' => $zones,
            'stats' => $this->buildStats($allZones),
            'filters' => $filters,
            'riskLevels' => FloodZone::RISK_LEVELS,
            'statuses' => FloodZone::STATUSES,
        ]);
    }

    public function store(FloodZoneRequest $request): RedirectResponse
    {
        $zone = FloodZone::create($this->payload($request));

        AuditLogger::log('flood_zone.created', "Menambahkan zona banjir '{$zone->name}' ({$zone->risk_level})");

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with(self::FLASH_SUCCESS, 'Zona banjir berhasil ditambahkan.');
    }

    public function update(FloodZoneRequest $request, FloodZone $zone): RedirectResponse
    {
        $zone->update($this->payload($request));

        AuditLogger::log('flood_zone.updated', "Memperbarui zona banjir '{$zone->name}' menjadi status '{$zone->status}'");

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with(self::FLASH_SUCCESS, 'Zona banjir berhasil diperbarui.');
    }

    public function destroy(FloodZone $zone): RedirectResponse
    {
        $zoneName = $zone->name;
        $zone->delete();

        AuditLogger::log('flood_zone.deleted', "Menghapus zona banjir '{$zoneName}'");

        return redirect()
            ->route(self::INDEX_ROUTE)
            ->with(self::FLASH_SUCCESS, 'Zona banjir berhasil dihapus.');
    }

    public function exportCsv(): StreamedResponse
    {
        $zones = FloodZone::with('updater')->orderBy('name')->get();

        return response()->streamDownload(function () use ($zones): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Kode Area',
                'Nama Zona',
                'Tingkat Risiko',
                'Status',
                'Tinggi Air (cm)',
                'Latitude',
                'Longitude',
                'Radius (m)',
                'Deskripsi',
                'Diperbarui Oleh',
            ]);

            foreach ($zones as $zone) {
                fputcsv($handle, [
                    $zone->area_code ?? '-',
                    $zone->name,
                    $zone->risk_level,
                    $zone->status,
                    $zone->water_level_cm,
                    $zone->latitude,
                    $zone->longitude,
                    $zone->radius_meters,
                    $zone->description ?? '',
                    $zone->updater?->name ?? 'Sistem',
                ]);
            }

            fclose($handle);
        }, self::CSV_FILENAME, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array{search: string, risk_level: string, status: string}
     */
    private function extractFilters(Request $request): array
    {
        return [
            self::COL_SEARCH => trim((string) $request->query(self::COL_SEARCH, '')),
            self::COL_RISK_LEVEL => (string) $request->query(self::COL_RISK_LEVEL, ''),
            self::COL_STATUS => (string) $request->query(self::COL_STATUS, ''),
        ];
    }

    /**
     * @param  array{search: string, risk_level: string, status: string}  $filters
     * @return Collection<int, FloodZone>
     */
    private function filteredZones(array $filters): Collection
    {
        return FloodZone::with('updater')
            ->when($filters[self::COL_SEARCH] !== '', function ($query) use ($filters): void {
                $term = '%'.$filters[self::COL_SEARCH].'%';
                $query->where(function ($sub) use ($term): void {
                    $sub->where('name', 'like', $term)
                        ->orWhere('area_code', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when(
                in_array($filters[self::COL_RISK_LEVEL], FloodZone::RISK_LEVELS, true),
                fn ($query) => $query->where(self::COL_RISK_LEVEL, $filters[self::COL_RISK_LEVEL])
            )
            ->when(
                in_array($filters[self::COL_STATUS], FloodZone::STATUSES, true),
                fn ($query) => $query->where(self::COL_STATUS, $filters[self::COL_STATUS])
            )
            ->orderByDesc(self::COL_WATER_LEVEL)
            ->orderBy('name')
            ->get();
    }

    /**
     * @param  Collection<int, FloodZone>  $zones
     * @return array{total: int, high_risk: int, alert_count: int, avg_water_cm: int}
     */
    private function buildStats(Collection $zones): array
    {
        return [
            'total' => $zones->count(),
            'high_risk' => $zones->whereIn(self::COL_RISK_LEVEL, FloodZone::HIGH_RISK_LEVELS)->count(),
            'alert_count' => $zones->whereIn(self::COL_STATUS, FloodZone::ALERT_STATUSES)->count(),
            'avg_water_cm' => (int) round((float) $zones->avg(self::COL_WATER_LEVEL)),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(FloodZoneRequest $request): array
    {
        return $request->safe()->only([
            'area_code',
            'name',
            self::COL_RISK_LEVEL,
            self::COL_STATUS,
            self::COL_WATER_LEVEL,
            'latitude',
            'longitude',
            'radius_meters',
            'description',
        ]) + [
            'updated_by' => $request->user()?->id,
        ];
    }
}
