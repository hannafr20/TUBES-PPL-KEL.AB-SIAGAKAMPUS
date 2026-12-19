<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Log audit bersifat READ-ONLY: hanya dibuat oleh AuditLogger,
 * tidak ada UI/route untuk mengubah atau menghapusnya.
 */
class AuditLog extends Model
{
    /** Hanya created_at (tidak ada updated_at). */
    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Pengaman praktis: log yang sudah tercatat tidak boleh diubah atau dihapus lewat Eloquent.
        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Kategori + kelas badge (ditulis utuh agar ikut ter-build oleh Tailwind). */
    public function category(): array
    {
        $prefix = explode('.', (string) $this->action)[0];

        return match ($prefix) {
            'auth'   => ['label' => 'Autentikasi', 'badge' => 'bg-sky-50 text-sky-700 ring-sky-200'],
            'user'   => ['label' => 'Pengguna',    'badge' => 'bg-violet-50 text-violet-700 ring-violet-200'],
            'report' => ['label' => 'Laporan',     'badge' => 'bg-amber-50 text-amber-700 ring-amber-200'],
            default  => ['label' => 'Sistem',      'badge' => 'bg-slate-100 text-slate-600 ring-slate-200'],
        };
    }
}