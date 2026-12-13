<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParkingZoneRequest;
use App\Models\ParkingZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParkingManagementController extends Controller
{
    // Daftar zona + ringkasan (PBI-09, khusus admin)
    public function index(): View
    {
        $zones = ParkingZone::with('updater')->orderBy('name')->get();

        $stats = [
            'zones' => $zones->count(),
            'capacity' => $zones->sum('capacity'),
            'occupied' => $zones->sum('occupied'),
            'flooded' => $zones->where('status_condition', 'tergenang')->count(),
        ];

        return view('admin.parking.index', [
            'zones' => $zones,
            'stats' => $stats,
            'statuses' => ParkingZone::STATUSES,
        ]);
    }

    public function store(ParkingZoneRequest $request): RedirectResponse
    {
        ParkingZone::create($this->payload($request));

        return redirect()
            ->route('admin.parking.index')
            ->with('success', 'Zona parkir berhasil ditambahkan.');
    }

    public function edit(ParkingZone $zone): View
    {
        return view('admin.parking.edit', [
            'zone' => $zone,
            'statuses' => ParkingZone::STATUSES,
        ]);
    }

    public function update(ParkingZoneRequest $request, ParkingZone $zone): RedirectResponse
    {
        $zone->update($this->payload($request));

        return redirect()
            ->route('admin.parking.index')
            ->with('success', 'Zona parkir berhasil diperbarui.');
    }

    // Buka atau tutup zona dengan satu klik.
    public function toggle(Request $request, ParkingZone $zone): RedirectResponse
    {
        $zone->update([
            'is_open' => ! $zone->is_open,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.parking.index')
            ->with('success', $zone->is_open ? 'Zona dibuka.' : 'Zona ditutup.');
    }

    public function destroy(ParkingZone $zone): RedirectResponse
    {
        $zone->delete();

        return redirect()
            ->route('admin.parking.index')
            ->with('success', 'Zona parkir dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(ParkingZoneRequest $request): array
    {
        return $request->safe()->only([
            'name',
            'description',
            'capacity',
            'occupied',
            'status_condition',
        ]) + [
            'is_open' => $request->boolean('is_open'),
            'updated_by' => $request->user()->id,
        ];
    }
}
