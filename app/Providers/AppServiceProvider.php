<?php

namespace App\Providers;

use App\Services\AuditLogger;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // PBI-10: audit log autentikasi. Memakai event bawaan Laravel,
        // jadi berlaku untuk cara login apa pun (Breeze, remember me, dll).
        Event::listen(Login::class, function (Login $e) {
            AuditLogger::log('auth.login', 'Login berhasil: ' . ($e->user->email ?? '-'), $e->user?->getAuthIdentifier());
        });

        Event::listen(Logout::class, function (Logout $e) {
            if ($e->user) {
                AuditLogger::log('auth.logout', 'Logout: ' . ($e->user->email ?? '-'), $e->user->getAuthIdentifier());
            }
        });

        Event::listen(Failed::class, function (Failed $e) {
            // Hanya email yang dicatat, password TIDAK pernah dicatat.
            AuditLogger::log('auth.login_failed', 'Login gagal untuk email: ' . ($e->credentials['email'] ?? '-'), $e->user?->getAuthIdentifier());
        });

        Event::listen(Registered::class, function (Registered $e) {
            AuditLogger::log('user.registered', 'Akun baru terdaftar: ' . ($e->user->email ?? '-'), $e->user->getAuthIdentifier());
        });
    }
}