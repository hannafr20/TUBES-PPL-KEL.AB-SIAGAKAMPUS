<?php

namespace App\Services;

use App\Models\ParkingZone;
use App\Models\Report;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * PBI-14: perhitungan statistik untuk Dashboard Analitik Operasional.
 * Dihitung di PHP (bukan SQL khusus MySQL) supaya sama hasilnya di MySQL dan SQLite (test).
 */
class AnalyticsService
{
    public const PERIODS = [7, 30, 90];

    private int $days;

    /** @var Collection<int, Report>|null */
    private ?Collection $reports = null;

    public function __construct(int $days = 30)
    {
        $this->days = in_array($days, self::PERIODS, true) ? $days : 30;
    }

    public function days(): int
    {
        return $this->days;
    }

    // Awal periode (hari ini termasuk dalam hitungan).
    public function from(): CarbonImmutable
    {
        return CarbonImmutable::today()->subDays($this->days - 1);
    }

    /**
     * Laporan dalam periode. Dimuat sekali lalu dipakai ulang oleh semua metode.
     *
     * @return Collection<int, Report>
     */
    private function reports(): Collection
    {
        return $this->reports ??= Report::query()
            ->where('created_at', '>=', $this->from())
            ->get(['id', 'status', 'water_depth_cm', 'lokasi', 'created_at', 'reviewed_at']);
    }

    /**
     * @return array{total: int, by_status: array<string, int>, pending: int, resolved_rate: float, rejected_rate: float, avg_response_hours: float|null}
     */
    public function summary(): array
    {
        $reports = $this->reports();
        $total = $reports->count();

        $byStatus = collect(Report::statusKeys())
            ->mapWithKeys(fn (string $key) => [$key => $reports->where('status', $key)->count()])
            ->all();

        // Waktu respons = selisih dibuat sampai ditinjau admin (reviewed_at).
        $reviewed = $reports->filter(fn (Report $r) => $r->reviewed_at !== null);
        $avgSeconds = $reviewed->isEmpty()
            ? null
            : $reviewed->avg(fn (Report $r) => max(0, $r->reviewed_at->timestamp - $r->created_at->timestamp));

        return [
            'total' => $total,
            'by_status' => $byStatus,
            'pending' => $byStatus['pending'] ?? 0,
            'resolved_rate' => $this->percent($byStatus['resolved'] ?? 0, $total),
            'rejected_rate' => $this->percent($byStatus['rejected'] ?? 0, $total),
            'avg_response_hours' => $avgSeconds === null ? null : round($avgSeconds / 3600, 1),
        ];
    }
        /**
     * Jumlah laporan per hari selama periode (hari tanpa laporan tetap muncul dengan 0).
     *
     * @return array<int, array{date: string, label: string, count: int}>
     */
    public function dailyTrend(): array
    {
        $counts = $this->reports()
            ->groupBy(fn (Report $r) => $r->created_at->format('Y-m-d'))
            ->map->count();

        $days = [];

        for ($i = 0; $i < $this->days; $i++) {
            $date = $this->from()->addDays($i);
            $key = $date->format('Y-m-d');

            $days[] = [
                'date' => $key,
                'label' => $date->format('d M'),
                'count' => (int) ($counts[$key] ?? 0),
            ];
        }

        return $days;
    }

    /**
     * @return array<int, array{key: string, label: string, count: int, percent: float}>
     */
    public function statusDistribution(): array
    {
        $summary = $this->summary();
        $rows = [];

        foreach (Report::STATUSES as $key => $meta) {
            $count = $summary['by_status'][$key] ?? 0;

            $rows[] = [
                'key' => $key,
                'label' => $meta['label'],
                'count' => $count,
                'percent' => $this->percent($count, $summary['total']),
            ];
        }

        return $rows;
    }
        /**
     * Sebaran tingkat ketinggian air (memakai ambang yang sama dengan Report::waterLevel()).
     *
     * @return array<int, array{label: string, count: int, percent: float}>
     */
    public function waterLevels(): array
    {
        $order = ['Rendah', 'Sedang', 'Tinggi', 'Bahaya'];
        $total = $this->reports()->count();

        $counts = $this->reports()
            ->groupBy(fn (Report $r) => $r->waterLevel()['label'])
            ->map->count();

        return array_map(fn (string $label) => [
            'label' => $label,
            'count' => (int) ($counts[$label] ?? 0),
            'percent' => $this->percent($counts[$label] ?? 0, $total),
        ], $order);
    }

    /**
     * Lokasi yang paling sering dilaporkan.
     *
     * @return array<int, array{label: string, count: int, max_depth: int}>
     */
    public function topLocations(int $limit = 5): array
    {
        return $this->reports()
            ->groupBy(fn (Report $r) => mb_strtolower(trim($r->lokasi)))
            ->map(fn (Collection $group) => [
                'label' => trim($group->first()->lokasi),
                'count' => $group->count(),
                'max_depth' => (int) $group->max('water_depth_cm'),
            ])
            ->sortByDesc('count')
            ->take($limit)
            ->values()
            ->all();
    }
        /**
     * Ringkasan zona parkir (PBI-09). Tidak bergantung pada periode.
     *
     * @return array{zones: int, capacity: int, occupied: int, occupancy: float, flooded: int, closed: int, safe_available: int}
     */
    public function parking(): array
    {
        $zones = ParkingZone::all();
        $capacity = (int) $zones->sum('capacity');
        $occupied = (int) $zones->sum('occupied');

        return [
            'zones' => $zones->count(),
            'capacity' => $capacity,
            'occupied' => $occupied,
            'occupancy' => $this->percent($occupied, $capacity),
            'flooded' => $zones->where('status_condition', 'tergenang')->count(),
            'closed' => $zones->where('is_open', false)->count(),
            'safe_available' => (int) $zones
                ->filter(fn (ParkingZone $z) => $z->is_open && $z->status_condition !== 'tergenang')
                ->sum(fn (ParkingZone $z) => $z->available),
        ];
    }

    private function percent(int|float $part, int $whole): float
    {
        return $whole > 0 ? round($part / $whole * 100, 1) : 0.0;
    }
}