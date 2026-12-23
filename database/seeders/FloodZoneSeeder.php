<?php

namespace Database\Seeders;

use App\Models\FloodZone;
use Illuminate\Database\Seeder;

class FloodZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            [
                'area_code' => 'ZN-01',
                'name' => 'Gerbang Selatan (Jl. Telekomunikasi)',
                'risk_level' => 'kritis',
                'status' => 'awas',
                'water_level_cm' => 65,
                'latitude' => -6.9765000,
                'longitude' => 107.6305000,
                'radius_meters' => 180,
                'description' => 'Titik genangan utama saat curah hujan tinggi dengan luapan saluran drainase.',
            ],
            [
                'area_code' => 'ZN-02',
                'name' => 'Depan Gedung GKU (TULT)',
                'risk_level' => 'tinggi',
                'status' => 'siaga',
                'water_level_cm' => 40,
                'latitude' => -6.9732000,
                'longitude' => 107.6301000,
                'radius_meters' => 140,
                'description' => 'Akses jalan utama mahasiswa menuju gedung kuliah umum rawan tergenang.',
            ],
            [
                'area_code' => 'ZN-03',
                'name' => 'Area Parkir Utara',
                'risk_level' => 'sedang',
                'status' => 'waspada',
                'water_level_cm' => 25,
                'latitude' => -6.9711000,
                'longitude' => 107.6322000,
                'radius_meters' => 120,
                'description' => 'Genangan dangkal di sisi timur area parkir roda dua.',
            ],
            [
                'area_code' => 'ZN-04',
                'name' => 'Simpang Asrama Putri',
                'risk_level' => 'tinggi',
                'status' => 'siaga',
                'water_level_cm' => 45,
                'latitude' => -6.9748000,
                'longitude' => 107.6334000,
                'radius_meters' => 150,
                'description' => 'Cekungan jalan dekat jembatan saluran air asrama.',
            ],
            [
                'area_code' => 'ZN-05',
                'name' => 'Pelataran Masjid Syamsul Ulum',
                'risk_level' => 'rendah',
                'status' => 'aman',
                'water_level_cm' => 5,
                'latitude' => -6.9726000,
                'longitude' => 107.6317000,
                'radius_meters' => 90,
                'description' => 'Elevasi relatif tinggi dan drainase lancar.',
            ],
        ];

        foreach ($zones as $zone) {
            FloodZone::updateOrCreate(['area_code' => $zone['area_code']], $zone);
        }
    }
}
