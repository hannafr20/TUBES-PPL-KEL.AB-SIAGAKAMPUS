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

    private function percent(int|float $part, int $whole): float
    {
        return $whole > 0 ? round($part / $whole * 100, 1) : 0.0;
    }
}