<?php

// Daftar menu dashboard utama SiagaKampus.
//
// Cara anggota "mengisi": buat route dengan NAMA (name) persis seperti kolom 'route' di bawah.
// Begitu route itu terdaftar, kartunya otomatis aktif di dashboard.
// Tidak perlu mengedit dashboard.blade.php.

$semua = ['admin', 'dosen', 'mahasiswa'];

return [
    // --- Pelaporan & Darurat ---
    ['group' => 'Pelaporan & Darurat', 'pbi' => 'PBI-04', 'label' => 'Lapor Banjir',
     'desc' => 'Laporkan genangan dengan lokasi dan foto.',
     'route' => 'reports.create', 'roles' => $semua],

    ['group' => 'Pelaporan & Darurat', 'pbi' => 'PBI-06', 'label' => 'SOS Darurat',
     'desc' => 'Kirim sinyal darurat beserta lokasimu.',
     'route' => 'sos.create', 'roles' => ['dosen', 'mahasiswa'], 'accent' => 'danger'],

    // --- Peta & Informasi ---
    ['group' => 'Peta & Informasi', 'pbi' => 'PBI-15', 'label' => 'Peta Interaktif',
     'desc' => 'Zona rawan, titik laporan, dan lokasi kumpul.',
     'route' => 'map.index', 'roles' => $semua],

    ['group' => 'Peta & Informasi', 'pbi' => 'PBI-07', 'label' => 'Rute Evakuasi',
     'desc' => 'Jalur aman menuju titik kumpul.',
     'route' => 'evacuation.index', 'roles' => $semua],

    ['group' => 'Peta & Informasi', 'pbi' => 'PBI-09', 'label' => 'Parkir Aman',
     'desc' => 'Status zona parkir terhadap genangan.',
     'route' => 'parking.index', 'roles' => $semua],

    ['group' => 'Peta & Informasi', 'pbi' => 'PBI-11', 'label' => 'Cuaca & Peringatan Dini',
     'desc' => 'Prakiraan cuaca kampus dan peringatan.',
     'route' => 'cuaca.index', 'roles' => $semua],

    ['group' => 'Peta & Informasi', 'pbi' => 'PBI-15', 'label' => 'Notifikasi Broadcast',
     'desc' => 'Pesan dan peringatan resmi dari admin.',
     'route' => 'notifications.index', 'roles' => $semua],

    ['group' => 'Peta & Informasi', 'pbi' => 'PBI-13', 'label' => 'Edukasi & SOP',
     'desc' => 'Panduan mitigasi dan SOP menghadapi banjir.',
     'route' => 'edukasi.index', 'roles' => $semua],

    // --- Akun ---
    ['group' => 'Akun', 'pbi' => 'PBI-01', 'label' => 'Profil Saya',
     'desc' => 'Data diri dan pengaturan akun.',
     'route' => 'profile.edit', 'roles' => $semua],

    // --- Pengelolaan ---
    ['group' => 'Pengelolaan', 'pbi' => 'PBI-14', 'label' => 'Dashboard Analitik',
     'desc' => 'Statistik dan tren penanganan banjir.',
     'route' => 'admin.analytics.index', 'roles' => ['admin']],

    ['group' => 'Pengelolaan', 'pbi' => 'PBI-05', 'label' => 'Verifikasi Laporan',
     'desc' => 'Tinjau dan ubah status laporan masuk.',
     'route' => 'admin.reports.index', 'roles' => ['admin']],

    ['group' => 'Pengelolaan', 'pbi' => 'PBI-08', 'label' => 'Penugasan Tim Lapangan',
     'desc' => 'Tugaskan petugas ke lokasi kejadian.',
     'route' => 'admin.assignments.index', 'roles' => ['admin']],

    ['group' => 'Pengelolaan', 'pbi' => 'PBI-02', 'label' => 'Zona Rawan',
     'desc' => 'Kelola zona rawan dan tingkat risikonya.',
     'route' => 'admin.zones.index', 'roles' => ['admin']],

    ['group' => 'Pengelolaan', 'pbi' => 'PBI-12', 'label' => 'Inventaris Bencana',
     'desc' => 'Stok dan kondisi alat penanganan bencana.',
     'route' => 'inventories.index', 'roles' => ['admin', 'dosen']],

    ['group' => 'Pengelolaan', 'pbi' => 'PBI-03', 'label' => 'Kelola Role',
     'desc' => 'Atur role pengguna.',
     'route' => 'admin.users.index', 'roles' => ['admin']],

    ['group' => 'Pengelolaan', 'pbi' => 'PBI-10', 'label' => 'Audit Log',
     'desc' => 'Riwayat aktivitas sistem.',
     'route' => 'admin.audit.index', 'roles' => ['admin']],

    ['group' => 'Pengelolaan', 'pbi' => 'PBI-15', 'label' => 'Broadcast Pesan',
     'desc' => 'Kirim peringatan darurat ke pengguna berdasarkan role.',
     'route' => 'admin.broadcast.index', 'roles' => ['admin']],

    ['group' => 'Pengelolaan', 'pbi' => 'PBI-06', 'label' => 'Dispatch SOS',
     'desc' => 'Tangani dan tugaskan tim ke sinyal SOS aktif.',
     'route' => 'admin.sos.index', 'roles' => ['admin'], 'accent' => 'danger'],
];