<?php

namespace Database\Seeders;

use App\Models\ParkingZone;
use Illuminate\Database\Seeder;

class ParkingZoneSeeder extends Seeder
{
    public function run(): void
    {
        $zones = [
            [
                'name' => 'Parkir Utara',
                'description' => 'Akses dari gerbang utara.',
                'capacity' => 40,
                'occupied' => 16,
                'status_condition' => 'aman',
                'is_open' => true,
            ],
            [
                'name' => 'Parkir GKU',
                'description' => 'Dekat Gedung Kuliah Umum, akses barat.',
                'capacity' => 30,
                'occupied' => 22,
                'status_condition' => 'aman',
                'is_open' => true,
            ],
            [
                'name' => 'Parkir Selatan',
                'description' => 'Terdampak genangan, tidak disarankan.',
                'capacity' => 25,
                'occupied' => 25,
                'status_condition' => 'tergenang',
                'is_open' => false,
            ],
        ];

        foreach ($zones as $zone) {
            ParkingZone::updateOrCreate(['name' => $zone['name']], $zone);
        }
    }
}
