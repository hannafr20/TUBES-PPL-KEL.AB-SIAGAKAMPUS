<?php

namespace Database\Seeders;

use App\Models\Report;
use Illuminate\Database\Seeder;

/**
 * Data contoh laporan banjir untuk demo/pengujian Dashboard Analitik (PBI-14).
 * Jalankan HANYA di database lokal: php artisan db:seed --class=DemoReportSeeder
 */
class DemoReportSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = [
            'Gerbang Selatan',
            'Jl. Kampus Utara',
            'Parkiran GKU',
            'Dekat Rektorat',
            'Asrama Putra',
            'Lapangan Tengah',
        ];

        // Bobot status: lebih banyak selesai dan ditangani daripada ditolak.
        $statuses = [
            'pending', 'pending', 'verified', 'handling', 'handling',
            'resolved', 'resolved', 'resolved', 'rejected',
        ];

        Report::unguarded(function () use ($lokasi, $statuses) {
            for ($i = 0; $i < 45; $i++) {
                $dibuat = now()
                    ->subDays(random_int(0, 29))
                    ->setTime(random_int(6, 20), random_int(0, 59));
                $status = $statuses[array_rand($statuses)];

                Report::create([
                    'nama' => fake()->name(),
                    'nim' => (string) random_int(1301200000, 1301229999),
                    'jurusan' => 'Sistem Informasi',
                    'lokasi' => $lokasi[array_rand($lokasi)],
                    'location_type' => 'manual',
                    'pengaduan' => fake()->sentence(8),
                    'water_depth_cm' => random_int(3, 80),
                    'status' => $status,
                    'reviewed_at' => $status === 'pending'
                        ? null
                        : $dibuat->copy()->addMinutes(random_int(10, 600)),
                    'created_at' => $dibuat,
                    'updated_at' => $dibuat,
                ]);
            }
        });
    }
}
