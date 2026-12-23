<?php

namespace Database\Seeders;

use App\Models\FloodZone;
use App\Models\SarAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class SarAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        Role::findOrCreate('dosen');
        Role::findOrCreate('mahasiswa');
        Role::findOrCreate('admin');

        $admin = User::where('email', 'admin@siagakampus.test')->first();

        $petugasSatu = User::firstOrCreate(
            ['email' => 'sar.raka@siagakampus.test'],
            ['name' => 'Raka Pratama (Tim SAR)', 'password' => 'password', 'phone' => '081234560001']
        );
        $petugasSatu->assignRole('dosen');

        $petugasDua = User::firstOrCreate(
            ['email' => 'sar.nadia@siagakampus.test'],
            ['name' => 'Nadia Aulia (Relawan)', 'password' => 'password', 'phone' => '081234560002']
        );
        $petugasDua->assignRole('mahasiswa');

        $zonaSelatan = FloodZone::where('area_code', 'ZN-01')->first();
        $zonaGku = FloodZone::where('area_code', 'ZN-02')->first();
        $zonaAsrama = FloodZone::where('area_code', 'ZN-04')->first();

        $items = [
            [
                'code' => 'SAR-01',
                'title' => 'Pengamanan & Evakuasi Genangan Gerbang Selatan',
                'assignee_id' => $petugasSatu->id,
                'assigned_by' => $admin?->id,
                'flood_zone_id' => $zonaSelatan?->id,
                'location_name' => 'Gerbang Selatan (Jl. Telekomunikasi)',
                'priority' => 'darurat',
                'status' => 'ditangani',
                'instructions' => 'Pasang rambu pengalihan arus, bantu evakuasi pejalan kaki menuju koridor aman, dan pantau debit drainase.',
                'assigned_at' => now()->subHours(2),
            ],
            [
                'code' => 'SAR-02',
                'title' => 'Pengecekan Saluran Air Depan Gedung GKU',
                'assignee_id' => $petugasDua->id,
                'assigned_by' => $admin?->id,
                'flood_zone_id' => $zonaGku?->id,
                'location_name' => 'Depan Gedung GKU (TULT)',
                'priority' => 'tinggi',
                'status' => 'berangkat',
                'instructions' => 'Bawa pompa portabel dan bersihkan sumbatan sampah pada inlet drainase sisi barat GKU.',
                'assigned_at' => now()->subHour(),
            ],
            [
                'code' => 'SAR-03',
                'title' => 'Pendampingan Akses Evakuasi Asrama Putri',
                'assignee_id' => $petugasDua->id,
                'assigned_by' => $admin?->id,
                'flood_zone_id' => $zonaAsrama?->id,
                'location_name' => 'Simpang Asrama Putri',
                'priority' => 'sedang',
                'status' => 'ditugaskan',
                'instructions' => 'Siagakan jalur koridor timur menuju Pelataran Masjid Syamsul Ulum.',
                'assigned_at' => now()->subMinutes(25),
            ],
            [
                'code' => 'SAR-04',
                'title' => 'Inspeksi Kesiapan Titik Kumpul Masjid Syamsul Ulum',
                'assignee_id' => $petugasSatu->id,
                'assigned_by' => $admin?->id,
                'flood_zone_id' => null,
                'location_name' => 'Pelataran Masjid Syamsul Ulum',
                'priority' => 'rendah',
                'status' => 'selesai',
                'instructions' => 'Pastikan tenda darurat, P3K, dan penerangan titik kumpul berfungsi normal.',
                'assigned_at' => now()->subDay(),
                'completed_at' => now()->subHours(18),
            ],
        ];

        foreach ($items as $item) {
            SarAssignment::updateOrCreate(['code' => $item['code']], $item);
        }
    }
}
