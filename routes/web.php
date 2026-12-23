<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\ParkingManagementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportManagementController;
use App\Http\Controllers\SarAssignmentController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ZoneController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Standard Breeze profile routes (dipertahankan untuk fitur profil anggota lain).
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // PBI 4: semua pengguna yang sudah login dapat membuat laporan banjir.
    Route::get('/lapor-banjir', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/lapor-banjir', [ReportController::class, 'store'])->name('reports.store');

    // PBI 12: seluruh pengguna login dapat melihat; hanya admin/dosen dapat mengelola (guard di controller).
    Route::prefix('inventaris')->name('inventories.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::get('/map-points', [InventoryController::class, 'getMapPoints'])->name('map-points');
        Route::post('/', [InventoryController::class, 'store'])->name('store');
        Route::patch('/items/{item}', [InventoryController::class, 'updateStock'])->name('items.update');
        Route::post('/{inventory}/pakai', [InventoryController::class, 'storeUsage'])->name('usage.store');
    });

    // PBI 1: halaman profil kampus dan kontak darurat.
    Route::prefix('profil')->name('profil.')->group(function () {
        Route::get('/', [ProfilController::class, 'show'])->name('show');
        Route::get('/edit', [ProfilController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfilController::class, 'update'])->name('update');
        Route::put('/password', [ProfilController::class, 'updatePassword'])->name('password');
        Route::post('/foto', [ProfilController::class, 'updatePhoto'])->name('photo.update');
        Route::delete('/foto', [ProfilController::class, 'destroyPhoto'])->name('photo.destroy');
        Route::post('/kontak-darurat', [EmergencyContactController::class, 'store'])->name('contacts.store');
        Route::put('/kontak-darurat/{contact}', [EmergencyContactController::class, 'update'])->name('contacts.update');
        Route::delete('/kontak-darurat/{contact}', [EmergencyContactController::class, 'destroy'])->name('contacts.destroy');
    });

    // PBI 9: parkir.
    Route::get('/parkir', [ParkingController::class, 'index'])->name('parking.index');

    // PBI 07: Manajemen Rute Evakuasi (semua pengguna yang login)
    Route::prefix('rute-evakuasi')->name('evacuation.')->group(function () {
        Route::get('/', [MapController::class, 'evacuationRoutes'])->name('index');
        Route::get('/calculate', [MapController::class, 'route'])->name('calculate');
    });

    // PBI 08: Daftar Tugas Akun Petugas yang Di-assign (semua pengguna login)
    Route::prefix('penugasan-saya')->name('assignments.')->group(function () {
        Route::get('/', [SarAssignmentController::class, 'mine'])->name('mine');
        Route::patch('/{assignment}/status', [SarAssignmentController::class, 'updateOwnStatus'])->name('mine.status');
    });
});

// PBI 13: materi edukasi dan nomor darurat boleh dibaca semua pengunjung.
Route::get('/edukasi', [EducationController::class, 'index'])->name('edukasi.index');

// Fitur administrasi yang sudah ada: route dan nama dipertahankan.
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
    Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserManagementController::class, 'updateProfile'])->name('users.profile');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    Route::get('/reports', [ReportManagementController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [ReportManagementController::class, 'show'])->name('reports.show');
    Route::patch('/reports/{report}/status', [ReportManagementController::class, 'updateStatus'])->name('reports.status');
    Route::delete('/reports/{report}', [ReportManagementController::class, 'destroy'])->name('reports.destroy');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    Route::prefix('parkir')->name('parking.')->group(function () {
        Route::get('/', [ParkingManagementController::class, 'index'])->name('index');
        Route::post('/', [ParkingManagementController::class, 'store'])->name('store');
        Route::get('/{zone}/edit', [ParkingManagementController::class, 'edit'])->name('edit');
        Route::put('/{zone}', [ParkingManagementController::class, 'update'])->name('update');
        Route::patch('/{zone}/toggle', [ParkingManagementController::class, 'toggle'])->name('toggle');
        Route::delete('/{zone}', [ParkingManagementController::class, 'destroy'])->name('destroy');
    });

    Route::get('/analitik', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/broadcast', [BroadcastController::class, 'index'])->name('broadcast.index');
    Route::post('/broadcast', [BroadcastController::class, 'store'])->name('broadcast.store');

    // PBI 02: Manajemen Zona Banjir (khusus admin)
    Route::prefix('zona-banjir')->name('zones.')->group(function () {
        Route::get('/', [ZoneController::class, 'index'])->name('index');
        Route::get('/export/csv', [ZoneController::class, 'exportCsv'])->name('export.csv');
        Route::post('/', [ZoneController::class, 'store'])->name('store');
        Route::put('/{zone}', [ZoneController::class, 'update'])->name('update');
        Route::delete('/{zone}', [ZoneController::class, 'destroy'])->name('destroy');
    });

    // PBI 07: Pengelolaan Rute Evakuasi (khusus admin)
    Route::prefix('rute-evakuasi')->name('evacuation.')->group(function () {
        Route::post('/', [MapController::class, 'store'])->name('store');
        Route::put('/{evacuationRoute}', [MapController::class, 'update'])->name('update');
        Route::delete('/{evacuationRoute}', [MapController::class, 'destroy'])->name('destroy');
    });

    // PBI 08: Penugasan Tim Lapangan / SAR Assignment (khusus admin)
    Route::prefix('penugasan')->name('assignments.')->group(function () {
        Route::get('/', [SarAssignmentController::class, 'index'])->name('index');
        Route::post('/', [SarAssignmentController::class, 'store'])->name('store');
        Route::put('/{assignment}', [SarAssignmentController::class, 'update'])->name('update');
        Route::patch('/{assignment}/status', [SarAssignmentController::class, 'updateStatus'])->name('status');
        Route::delete('/{assignment}', [SarAssignmentController::class, 'destroy'])->name('destroy');
    });
});

require __DIR__.'/auth.php';