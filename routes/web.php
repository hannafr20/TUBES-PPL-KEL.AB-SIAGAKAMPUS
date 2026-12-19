<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportManagementController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\ParkingManagementController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\BroadcastController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// PBI 3: Manajemen Akun & Hak Akses (khusus admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');

    // PBI 5 (TPA-22): Manajemen & Verifikasi Laporan Banjir
    Route::get('/reports', [ReportManagementController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [ReportManagementController::class, 'show'])->name('reports.show');
    Route::patch('/reports/{report}/status', [ReportManagementController::class, 'updateStatus'])->name('reports.status');
    Route::delete('/reports/{report}', [ReportManagementController::class, 'destroy'])->name('reports.destroy');

    // PBI 10 (TPA-28): Audit Log (read-only)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
});

// PBI 4: Interface Lapor Banjir (User/Mahasiswa, Dosen, Admin)
Route::middleware('auth')->group(function () {
    Route::get('/lapor-banjir', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/lapor-banjir', [ReportController::class, 'store'])->name('reports.store');
});

// PBI 12: Interface Inventaris Bencana (Tanpa view.map)
Route::prefix('inventaris')->name('inventories.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    Route::post('/', [InventoryController::class, 'store'])->name('store');
    Route::patch('/items/{item}', [InventoryController::class, 'updateStock'])->name('items.update');
    Route::post('/pakai', [InventoryController::class, 'storeUsage'])->name('usage.store');
});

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

// PBI 13: Edukasi (Nomor Darurat, Penggunaan Atribut, Pertolongan Pertama)
Route::get('/edukasi', [EducationController::class, 'index'])->name('edukasi.index');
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
