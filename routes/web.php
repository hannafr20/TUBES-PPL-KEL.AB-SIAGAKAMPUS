<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\ParkingManagementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportManagementController;
use App\Http\Controllers\UserManagementController;

// Halaman utama
Route::view('/', 'welcome')->name('home');

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ==========================================
// ROUTE PENGGUNA LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Profile Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // ======================================
    // PBI 04 - LAPOR BANJIR
    // ======================================

    Route::get('/lapor-banjir', [ReportController::class, 'create'])
        ->name('reports.create');

    Route::post('/lapor-banjir', [ReportController::class, 'store'])
        ->name('reports.store');


    // ======================================
    // PBI 12 - INVENTARIS
    // ======================================

    Route::prefix('inventaris')->name('inventories.')->group(function () {

        Route::get('/', [InventoryController::class, 'index'])
            ->name('index');

        Route::get('/map-points', [InventoryController::class, 'getMapPoints'])
            ->name('map-points');

        Route::post('/', [InventoryController::class, 'store'])
            ->name('store');

        Route::patch('/items/{item}', [InventoryController::class, 'updateStock'])
            ->name('items.update');

        Route::post('/{inventory}/pakai', [InventoryController::class, 'storeUsage'])
            ->name('usage.store');
    });


    // ======================================
    // PBI 01 - PROFIL DAN KONTAK DARURAT
    // ======================================

    Route::prefix('profil')->name('profil.')->group(function () {

        Route::get('/', [ProfilController::class, 'show'])
            ->name('show');

        Route::get('/edit', [ProfilController::class, 'edit'])
            ->name('edit');

        Route::patch('/', [ProfilController::class, 'update'])
            ->name('update');

        Route::put('/password', [ProfilController::class, 'updatePassword'])
            ->name('password');

        Route::post('/foto', [ProfilController::class, 'updatePhoto'])
            ->name('photo.update');

        Route::delete('/foto', [ProfilController::class, 'destroyPhoto'])
            ->name('photo.destroy');

        Route::post('/kontak-darurat', [EmergencyContactController::class, 'store'])
            ->name('contacts.store');

        Route::put('/kontak-darurat/{contact}', [EmergencyContactController::class, 'update'])
            ->name('contacts.update');

        Route::delete('/kontak-darurat/{contact}', [EmergencyContactController::class, 'destroy'])
            ->name('contacts.destroy');
    });


    // ======================================
    // PBI 09 - PARKIR
    // ======================================

    Route::get('/parkir', [ParkingController::class, 'index'])
        ->name('parking.index');

});


// ==========================================
// PBI 13 - EDUKASI
// Dapat diakses seluruh pengunjung
// ==========================================

Route::get('/edukasi', [EducationController::class, 'index'])
    ->name('edukasi.index');


// ==========================================
// ROUTE ADMIN
// ==========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // PBI 03 - Manajemen Pengguna
        Route::get('/users', [UserManagementController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}', [UserManagementController::class, 'update'])
            ->name('users.update');


        // PBI 05 - Manajemen dan Verifikasi Laporan
        Route::get('/reports', [ReportManagementController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{report}', [ReportManagementController::class, 'show'])
            ->name('reports.show');

        Route::patch('/reports/{report}/status', [ReportManagementController::class, 'updateStatus'])
            ->name('reports.status');

        Route::delete('/reports/{report}', [ReportManagementController::class, 'destroy'])
            ->name('reports.destroy');


        // PBI 10 - Audit Log
        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit.index');


        // PBI 09 - Manajemen Parkir
        Route::prefix('parkir')->name('parking.')->group(function () {

            Route::get('/', [ParkingManagementController::class, 'index'])
                ->name('index');

            Route::post('/', [ParkingManagementController::class, 'store'])
                ->name('store');

            Route::get('/{zone}/edit', [ParkingManagementController::class, 'edit'])
                ->name('edit');

            Route::put('/{zone}', [ParkingManagementController::class, 'update'])
                ->name('update');

            Route::patch('/{zone}/toggle', [ParkingManagementController::class, 'toggle'])
                ->name('toggle');

            Route::delete('/{zone}', [ParkingManagementController::class, 'destroy'])
                ->name('destroy');
        });


        // PBI 14 - Analitik Operasional
        Route::get('/analitik', [AnalyticsController::class, 'index'])
            ->name('analytics.index');


        // PBI 15 - Broadcast
        Route::get('/broadcast', [BroadcastController::class, 'index'])
            ->name('broadcast.index');

        Route::post('/broadcast', [BroadcastController::class, 'store'])
            ->name('broadcast.store');

    });


// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

require __DIR__.'/auth.php';
