<?php

namespace Database\Seeders;

use App\Models\EvacuationRoute;
use Illuminate\Database\Seeder;

class EvacuationRouteSeeder extends Seeder
{
    public function run(): void
    {
        $routes = [
            [
                'name' => 'Rute Utara: GKU (TULT) ke Gedung Bangkit',
                'origin_name' => 'Gedung GKU (TULT)',
                'origin_lat' => -6.9732000,
                'origin_lng' => 107.6301000,
                'destination_name' => 'Titik Kumpul Gedung Bangkit',
                'destination_lat' => -6.9718000,
                'destination_lng' => 107.6313000,
                'distance_meters' => 280,
                'estimated_minutes' => 4,
                'status' => 'aktif',
                'notes' => 'Jalur pedestrian tinggi di sisi utara menghindari genangan depan gerbang selatan.',
            ],
            [
                'name' => 'Rute Timur: Asrama Putri ke Masjid Syamsul Ulum',
                'origin_name' => 'Asrama Putri',
                'origin_lat' => -6.9748000,
                'origin_lng' => 107.6334000,
                'destination_name' => 'Pelataran Masjid Syamsul Ulum',
                'destination_lat' => -6.9726000,
                'destination_lng' => 107.6317000,
                'distance_meters' => 360,
                'estimated_minutes' => 5,
                'status' => 'aktif',
                'notes' => 'Lewati jalur koridor timur dengan elevasi aman dan penerangan darurat.',
            ],
            [
                'name' => 'Rute Selatan: Gerbang Selatan ke Lapangan Utama',
                'origin_name' => 'Gerbang Selatan',
                'origin_lat' => -6.9765000,
                'origin_lng' => 107.6305000,
                'destination_name' => 'Lapangan Utama Telkom University',
                'destination_lat' => -6.9739000,
                'destination_lng' => 107.6319000,
                'distance_meters' => 420,
                'estimated_minutes' => 6,
                'status' => 'waspada',
                'notes' => 'Gunakan trotoar barat bila debit air meningkat di simpang selatan.',
            ],
            [
                'name' => 'Rute Barat: Fakultas Ilmu Terapan ke Telkom Landmark',
                'origin_name' => 'Gedung Fakultas Ilmu Terapan',
                'origin_lat' => -6.9735000,
                'origin_lng' => 107.6288000,
                'destination_name' => 'Titik Kumpul Telkom Landmark Tower',
                'destination_lat' => -6.9722000,
                'destination_lng' => 107.6295000,
                'distance_meters' => 210,
                'estimated_minutes' => 3,
                'status' => 'aktif',
                'notes' => 'Akses terdekat menuju lantai dasar tinggi gedung TLT.',
            ],
        ];

        foreach ($routes as $route) {
            EvacuationRoute::updateOrCreate(['name' => $route['name']], $route);
        }
    }
}
