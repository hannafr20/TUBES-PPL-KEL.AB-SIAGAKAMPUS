<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Log audit bersifat READ-ONLY: hanya dibuat oleh AuditLogger,
 * tidak ada UI/route untuk mengubah atau menghapusnya.
 */
class AuditLog extends Model
{
    /** Label aksi yang mudah dibaca, sesuai kejadian yang benar-benar terjadi. */
    public const ACTION_LABELS = [
        'auth.login'            => 'Login berhasil',
        'auth.logout'           => 'Logout',
        'auth.login_failed'     => 'Percobaan login gagal',
        'user.registered'       => 'Registrasi akun baru',
        'user.role_changed'     => 'Perubahan peran pengguna',
        'user.updated'          => 'Perubahan data akun (nama/email)',
        'user.deleted'          => 'Penghapusan akun',
        'report.status_updated' => 'Perubahan status laporan banjir',
        'report.deleted'        => 'Penghapusan laporan banjir',
    ];

    private const BROWSERS = [
        'Edg/' => 'Edge', 'OPR/' => 'Opera', 'Firefox/' => 'Firefox', 'Chrome/' => 'Chrome', 'Safari/' => 'Safari',
    ];

    private const SYSTEMS = [
        'Windows' => 'Windows', 'Android' => 'Android', 'iPhone' => 'iOS',
        'iPad' => 'iOS', 'Macintosh' => 'macOS', 'Linux' => 'Linux',
    ];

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

    /** Pencarian di aksi, keterangan, IP, serta nama/email pelaku. */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        if ($term === '') {
            return $query;
        }

        $like = '%' . $term . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('action', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orWhere('ip_address', 'like', $like)
                ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', $like)->orWhere('email', 'like', $like));
        });
    }

    /** Filter rentang tanggal kejadian (kosong berarti tidak dibatasi). */
    public function scopeBetweenDates(Builder $query, string $from, string $to): Builder
    {
        return $query
            ->when($from !== '', fn (Builder $q) => $q->whereDate('created_at', '>=', $from))
            ->when($to !== '', fn (Builder $q) => $q->whereDate('created_at', '<=', $to));
    }

    /** Ringkasan untuk kartu statistik halaman audit. */
    public static function summary(): array
    {
        return [
            'total'  => static::count(),
            'today'  => static::whereDate('created_at', today())->count(),
            'actors' => static::whereNotNull('user_id')->distinct()->count('user_id'),
            'ips'    => static::whereNotNull('ip_address')->distinct()->count('ip_address'),
        ];
    }

    public function actionLabel(): string
    {
        return self::ACTION_LABELS[$this->action]
            ?? ucfirst(str_replace(['.', '_'], ' ', (string) $this->action));
    }

    /** IP untuk tampilan: sebagian disamarkan (203.0.*.*) demi privasi. Nilai asli tetap tersimpan. */
    public function maskedIp(): string
    {
        $ip = (string) $this->ip_address;

        if (filter_var($ip, FILTER_VALIDATE_IPV4)) {
            [$a, $b] = explode('.', $ip);

            return "{$a}.{$b}.*.*";
        }

        if (str_contains($ip, ':')) {
            return implode(':', array_slice(explode(':', $ip), 0, 2)) . ':*';
        }

        return '—';
    }

    /** Ringkasan perangkat (mis. "Chrome di Windows"); user agent mentah tidak ditampilkan. */
    public function deviceLabel(): string
    {
        $ua = (string) $this->user_agent;

        if ($ua === '') {
            return '—';
        }

        return self::detect($ua, self::BROWSERS, 'Peramban lain') . ' di ' . self::detect($ua, self::SYSTEMS, 'perangkat lain');
    }

    private static function detect(string $ua, array $map, string $fallback): string
    {
        foreach ($map as $needle => $label) {
            if (str_contains($ua, $needle)) {
                return $label;
            }
        }

        return $fallback;
    }
}