<?php

use Illuminate\Support\Facades\Route;
<<<<<<< Updated upstream
use App\Http\Controllers\MapController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\EducationController;
=======
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\ParkingManagementController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\BroadcastController;
>>>>>>> Stashed changes

Route::get('/', function () {
    return view('welcome');
});

// Peta Utama Kampus Tel-U (view.map)
Route::controller(MapController::class)->group(function () {
    Route::get('/map', 'index')->name('map.index');
    Route::get('/map/data', 'data')->name('map.data');
});

// PBI 4: Lapor Banjir & Titik Ikon "X" Merah
Route::get('/api/reports/points', [ReportController::class, 'getMapPoints'])->name('reports.points');
Route::post('/lapor-banjir', [ReportController::class, 'store'])->name('reports.store');

// PBI 12: Inventaris Bencana & Titik Ikon "BACKPACK"
Route::get('/api/inventories/points', [InventoryController::class, 'getMapPoints'])->name('inventories.points');
Route::prefix('inventaris')->name('inventories.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    Route::post('/', [InventoryController::class, 'store'])->name('store');
    Route::patch('/items/{item}', [InventoryController::class, 'updateStock'])->name('items.update');
    Route::post('/{inventory}/pakai', [InventoryController::class, 'storeUsage'])->name('usage.store');
});

<<<<<<< Updated upstream
// PBI 13: Edukasi (Nomor Darurat, Penggunaan Atribut, Pertolongan Pertama)
Route::get('/edukasi', [EducationController::class, 'index'])->name('edukasi.index');
=======
// PBI 13: Interface Edukasi (User, Admin, dan Dosen)
Route::get('/edukasi', [EducationController::class, 'index'])->name('edukasi.index');

// PBI 1: Manajemen Profil Pengguna (halaman profil kampus di /profil)
Route::middleware('auth')->prefix('profil')->name('profil.')->group(function () {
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

// PBI 9: Status Zona Parkir (semua pengguna yang login)
Route::middleware('auth')->get('/parkir', [ParkingController::class, 'index'])->name('parking.index');
// PBI 9: Kontrol Zona Parkir (khusus admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin/parkir')->name('admin.parking.')->group(function () {
    Route::get('/', [ParkingManagementController::class, 'index'])->name('index');
    Route::post('/', [ParkingManagementController::class, 'store'])->name('store');
    Route::get('/{zone}/edit', [ParkingManagementController::class, 'edit'])->name('edit');
    Route::put('/{zone}', [ParkingManagementController::class, 'update'])->name('update');
    Route::patch('/{zone}/toggle', [ParkingManagementController::class, 'toggle'])->name('toggle');
    Route::delete('/{zone}', [ParkingManagementController::class, 'destroy'])->name('destroy');
});

// PBI 14: Dashboard Analitik Operasional (khusus admin)
Route::middleware(['auth', 'role:admin'])
    ->get('/admin/analitik', [AnalyticsController::class, 'index'])
    ->name('admin.analytics.index');

// PBI 15: Broadcast Pesan (khusus admin)
Route::middleware(['auth', 'role:admin'])
    ->get('/admin/broadcast', [BroadcastController::class, 'index'])
    ->name('admin.broadcast.index');
Route::middleware(['auth', 'role:admin'])
    ->post('/admin/broadcast', [BroadcastController::class, 'store'])
    ->name('admin.broadcast.store');

require __DIR__.'/auth.php';
>>>>>>> Stashed changes
