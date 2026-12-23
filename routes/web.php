<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\MapController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportManagementController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ParkingController;
use App\Http\Controllers\ParkingManagementController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\CuacaController;
use App\Http\Controllers\SOSController;
use App\Http\Controllers\SOSManagementController;

Route::get('/', function () {
    return view('welcome');
});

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
    Route::get('/reports/export', [ReportManagementController::class, 'export'])->name('reports.export');
    Route::get('/reports/{report}', [ReportManagementController::class, 'show'])->name('reports.show');
    Route::patch('/reports/{report}/status', [ReportManagementController::class, 'updateStatus'])->name('reports.status');
    Route::delete('/reports/{report}', [ReportManagementController::class, 'destroy'])->name('reports.destroy');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    Route::get('/audit-logs/export', [AuditLogController::class, 'export'])->name('audit.export');

    // PBI 06: Dispatch & Penanganan Sinyal SOS (khusus admin)
    Route::get('/sos', [SOSManagementController::class, 'index'])->name('sos.index');
    Route::get('/sos/export', [SOSManagementController::class, 'export'])->name('sos.export');
    Route::get('/sos/{sosAlert}', [SOSManagementController::class, 'show'])->name('sos.show');
    Route::patch('/sos/{sosAlert}/dispatch', [SOSManagementController::class, 'dispatch'])->name('sos.dispatch');
});

// PBI 4: Interface Lapor Banjir (User/Mahasiswa, Dosen, Admin)
Route::middleware('auth')->group(function () {
    Route::get('/lapor-banjir', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/lapor-banjir', [ReportController::class, 'store'])->name('reports.store');
});

// PBI 12: Interface Inventaris Bencana
Route::prefix('inventaris')->name('inventories.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    Route::middleware('auth')->group(function () {
        Route::post('/', [InventoryController::class, 'store'])->name('store');
        Route::patch('/items/{item}', [InventoryController::class, 'updateStock'])->name('items.update');
        Route::post('/{inventory}/pakai', [InventoryController::class, 'storeUsage'])->name('usage.store');
    });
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

// PBI 14: Dashboard Analitik Operasional (khusus admin)
Route::middleware(['auth', 'role:admin'])
    ->get('/admin/analitik', [AnalyticsController::class, 'index'])
    ->name('admin.analytics.index');

// PBI 15: Broadcast Pesan (khusus admin) & Notifikasi (semua pengguna yang login)
Route::middleware(['auth', 'role:admin'])
    ->get('/admin/broadcast', [BroadcastController::class, 'index'])
    ->name('admin.broadcast.index');
Route::middleware(['auth', 'role:admin', 'throttle:20,1'])
    ->post('/admin/broadcast', [BroadcastController::class, 'store'])
    ->name('admin.broadcast.store');
Route::middleware(['auth', 'role:admin'])
    ->patch('/admin/broadcast/{broadcast}/pin', [BroadcastController::class, 'togglePin'])
    ->name('admin.broadcast.pin');

Route::middleware('auth')->prefix('notifikasi')->name('notifications.')->group(function () {
    Route::get('/', [BroadcastController::class, 'notifications'])->name('index');
    Route::patch('/baca-semua', [BroadcastController::class, 'markAllRead'])->name('readAll');
    Route::patch('/{id}/baca', [BroadcastController::class, 'markAsRead'])->name('read');
});

// Live badge polling endpoint (notifikasi & SOS aktif)
Route::middleware('auth')->get('/pulse', function (\Illuminate\Http\Request $request) {
    $user = $request->user();
    $unread = \Illuminate\Support\Facades\Schema::hasTable('notifications')
        ? $user->unreadNotifications()->count()
        : 0;
    $activeSos = ($user->hasRole('admin') && \Illuminate\Support\Facades\Schema::hasTable('sos_alerts'))
        ? \App\Models\SOSAlert::where('status', \App\Models\SOSAlert::STATUS_ACTIVE)->count()
        : 0;

    return response()->json([
        'unread_notifications' => $unread,
        'active_sos' => $activeSos,
    ]);
})->name('pulse');

// PBI 16: Laporan Cuaca (semua pengguna yang login)
Route::middleware(['auth', 'throttle:30,1'])->group(function () {
    Route::get('/cuaca', [CuacaController::class, 'index'])->name('cuaca.index');
    Route::delete('/cuaca/riwayat/{cuaca}', [CuacaController::class, 'destroy'])->name('cuaca.destroy');
});

// PBI 06: SOS Darurat (semua pengguna yang login)
Route::middleware('auth')->prefix('sos')->name('sos.')->group(function () {
    Route::get('/', [SOSController::class, 'create'])->name('create');
    Route::middleware('throttle:10,1')->post('/', [SOSController::class, 'store'])->name('store');
    Route::patch('/{sosAlert}/cancel', [SOSController::class, 'cancel'])->name('cancel');
});

