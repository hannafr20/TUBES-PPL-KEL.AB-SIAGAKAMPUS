<?php

namespace App\Http\Controllers;

use App\Models\ParkingZone;
use Illuminate\View\View;

class ParkingController extends Controller
{
    // Halaman Warga: status zona parkir (PBI-09, KF-09)
    public function index(): View
    {
        // Zona aman tampil dulu, lalu siaga, lalu tergenang.
        $zones = ParkingZone::query()
            ->orderByRaw("CASE status_condition WHEN 'aman' THEN 1 WHEN 'siaga' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->get();

        // Hanya zona yang terbuka dan tidak tergenang yang dihitung sebagai slot tersedia.
        $totalAvailable = $zones
            ->filter(fn (ParkingZone $zone) => $zone->is_open && $zone->status_condition !== 'tergenang')
            ->sum(fn (ParkingZone $zone) => $zone->available);

        return view('parkir.index', compact('zones', 'totalAvailable'));
    }
}
