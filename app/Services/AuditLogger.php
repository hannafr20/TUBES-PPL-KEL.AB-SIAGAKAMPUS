<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Pencatat audit yang AMAN: kegagalan mencatat tidak pernah mematahkan alur utama.
 *
 * Contoh:
 *   AuditLogger::log('user.role_changed', "Role Budi diubah dari 'mahasiswa' menjadi 'dosen'");
 *   AuditLogger::log('auth.login', 'Login berhasil', $user->id);   // user_id eksplisit
 */
class AuditLogger
{
    public static function log(string $action, ?string $description = null, ?int $userId = null): void
    {
        try {
            $userId ??= Auth::id();
            $ip = request()->ip();

            Log::info("[AUDIT] {$action}: {$description}", ['user_id' => $userId, 'ip' => $ip]);

            if (! Schema::hasTable('audit_logs')) {
                return;
            }

            AuditLog::create([
                'user_id'     => $userId,
                'action'      => $action,
                'description' => $description,
                'ip_address'  => $ip,
                'user_agent'  => substr((string) request()->userAgent(), 0, 500),
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('AuditLogger gagal: ' . $e->getMessage());
        }
    }

    /** Alias untuk kode PBI-05 yang sudah memanggil record(). */
    public static function record(string $action, string $description = ''): void
    {
        self::log($action, $description);
    }
}