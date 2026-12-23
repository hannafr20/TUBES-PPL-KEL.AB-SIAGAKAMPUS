<?php

namespace App\Services;

use App\Models\EvacuationRoute;
use App\Models\FloodZone;
use Illuminate\Support\Collection;

class EvacuationRouteService
{
    private const EARTH_RADIUS_METERS = 6371000.0;

    private const WALKING_METERS_PER_MINUTE = 75.0;

    private const BUFFER_METERS = 50.0;

    public function distanceMeters(float $latA, float $lngA, float $latB, float $lngB): int
    {
        $dLat = deg2rad($latB - $latA);
        $dLng = deg2rad($lngB - $lngA);

        $halfChord = sin($dLat / 2) ** 2
            + cos(deg2rad($latA)) * cos(deg2rad($latB)) * sin($dLng / 2) ** 2;

        $angularDistance = 2 * atan2(sqrt($halfChord), sqrt(max(0.0, 1 - $halfChord)));

        return (int) round(self::EARTH_RADIUS_METERS * $angularDistance);
    }

    public function estimateMinutes(int $distanceMeters): int
    {
        return max(1, (int) ceil($distanceMeters / self::WALKING_METERS_PER_MINUTE));
    }

    /**
     * @param  Collection<int, FloodZone>  $highRiskZones
     * @return array<string, mixed>
     */
    public function evaluate(
        float $originLat,
        float $originLng,
        float $destLat,
        float $destLng,
        Collection $highRiskZones,
        string $originName = 'Lokasi Awal',
        string $destName = 'Titik Kumpul'
    ): array {
        $distance = $this->distanceMeters($originLat, $originLng, $destLat, $destLng);
        $midLat = ($originLat + $destLat) / 2;
        $midLng = ($originLng + $destLng) / 2;

        $intersected = $highRiskZones->filter(function (FloodZone $zone) use ($originLat, $originLng, $destLat, $destLng, $midLat, $midLng): bool {
            $threshold = $zone->radius_meters + self::BUFFER_METERS;
            $nearest = min(
                $this->distanceMeters($originLat, $originLng, $zone->latitude, $zone->longitude),
                $this->distanceMeters($midLat, $midLng, $zone->latitude, $zone->longitude),
                $this->distanceMeters($destLat, $destLng, $zone->latitude, $zone->longitude)
            );

            return $nearest <= $threshold;
        })->values();

        $safety = $intersected->isEmpty() ? 'aman' : 'waspada';

        return [
            'origin_name' => $originName,
            'origin_lat' => $originLat,
            'origin_lng' => $originLng,
            'destination_name' => $destName,
            'destination_lat' => $destLat,
            'destination_lng' => $destLng,
            'distance_meters' => $distance,
            'estimated_minutes' => $this->estimateMinutes($distance),
            'safety' => $safety,
            'avoided_zones' => $intersected->map(fn (FloodZone $z): array => [
                'id' => $z->id,
                'name' => $z->name,
                'risk_level' => $z->risk_level,
                'water_level_cm' => $z->water_level_cm,
            ])->all(),
            'recommendation' => $safety === 'aman'
                ? 'Jalur evakuasi aman dilalui dan bebas dari zona banjir risiko tinggi.'
                : 'Terdapat zona rawan banjir di sekitar jalur. Ikuti arahan petugas atau pilih rute alternatif.',
        ];
    }

    /**
     * @param  Collection<int, FloodZone>  $highRiskZones
     * @return array<string, mixed>
     */
    public function evaluateRoute(EvacuationRoute $route, Collection $highRiskZones): array
    {
        return $this->evaluate(
            $route->origin_lat,
            $route->origin_lng,
            $route->destination_lat,
            $route->destination_lng,
            $highRiskZones,
            $route->origin_name,
            $route->destination_name
        ) + [
            'route_id' => $route->id,
            'route_name' => $route->name,
            'status' => $route->status,
        ];
    }
}
