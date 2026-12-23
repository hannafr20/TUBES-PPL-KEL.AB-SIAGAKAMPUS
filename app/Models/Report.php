<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Report extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING  = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_HANDLING = 'handling';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_REJECTED = 'rejected';

    /** Metadata status: label + kelas Tailwind (ditulis utuh agar ikut ter-build). */
    public const STATUSES = [
        'pending'  => ['label' => 'Pending',       'badge' => 'bg-amber-50 text-amber-700 ring-amber-200',       'dot' => 'bg-amber-500'],
        'verified' => ['label' => 'Terverifikasi', 'badge' => 'bg-sky-50 text-sky-700 ring-sky-200',             'dot' => 'bg-sky-500'],
        'handling' => ['label' => 'Ditangani',     'badge' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',    'dot' => 'bg-indigo-500'],
        'resolved' => ['label' => 'Selesai',       'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'dot' => 'bg-emerald-500'],
        'rejected' => ['label' => 'Ditolak',       'badge' => 'bg-rose-50 text-rose-700 ring-rose-200',          'dot' => 'bg-rose-500'],
    ];

    /**
     * Patokan visual tinggi air (dipilih pelapor), dibandingkan dengan tubuh orang dewasa.
     * 'cm' = nilai representatif yang disimpan di kolom water_depth_cm (dipakai analitik),
     * 'min' = batas bawah untuk menerjemahkan nilai tersimpan kembali ke patokan.
     */
    public const WATER_LEVELS = [
        'tipis'     => ['label' => 'Di bawah mata kaki',          'cm' => 5,   'min' => 1],
        'mata_kaki' => ['label' => 'Setinggi mata kaki',          'cm' => 10,  'min' => 10],
        'betis'     => ['label' => 'Setinggi betis',              'cm' => 30,  'min' => 25],
        'lutut'     => ['label' => 'Setinggi lutut',              'cm' => 50,  'min' => 45],
        'paha'      => ['label' => 'Setinggi paha',               'cm' => 70,  'min' => 65],
        'pinggang'  => ['label' => 'Setinggi pinggang atau lebih', 'cm' => 100, 'min' => 90],
    ];

    protected $fillable = [
        'user_id',
        'nama',
        'nim',
        'jurusan',
        'lokasi',
        'location_type',
        'latitude',
        'longitude',
        'photo_path',
        'pengaduan',
        'water_depth_cm',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'latitude'       => 'float',
        'longitude'      => 'float',
        'water_depth_cm' => 'integer',
        'reviewed_at'    => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public static function statusKeys(): array
    {
        return array_keys(self::STATUSES);
    }

    public function statusMeta(): array
    {
        return self::STATUSES[$this->status] ?? [
            'label' => ucfirst((string) $this->status),
            'badge' => 'bg-slate-100 text-slate-600 ring-slate-200',
            'dot'   => 'bg-slate-400',
        ];
    }

    /** URL foto, atau null bila belum ada / file tidak ditemukan di storage. */
    public function photoUrl(): ?string
    {
        if (blank($this->photo_path)) {
            return null;
        }

        try {
            if (! Storage::disk('public')->exists($this->photo_path)) {
                return null;
            }
        } catch (\Throwable $e) {
            return null;
        }

        return asset('storage/' . ltrim($this->photo_path, '/'));
    }

    /** Level air: label, kelas warna, persen bar (maks 100 cm = 100%). */
    public function waterLevel(): array
    {
        $cm = (int) ($this->water_depth_cm ?? 0);
        $percent = max(4, min(100, $cm));

        return match (true) {
            $cm >= 60 => ['label' => 'Bahaya', 'bar' => 'bg-rose-500',    'text' => 'text-rose-600',    'percent' => $percent],
            $cm >= 30 => ['label' => 'Tinggi', 'bar' => 'bg-orange-500',  'text' => 'text-orange-600',  'percent' => $percent],
            $cm >= 10 => ['label' => 'Sedang', 'bar' => 'bg-amber-400',   'text' => 'text-amber-600',   'percent' => $percent],
            default   => ['label' => 'Rendah', 'bar' => 'bg-emerald-500', 'text' => 'text-emerald-600', 'percent' => $percent],
        };
    }

    /** Pencarian di nama, NIM, lokasi, pengaduan, dan nama pelapor. */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        if ($term === '') {
            return $query;
        }

        $like = '%' . $term . '%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('nama', 'like', $like)
                ->orWhere('nim', 'like', $like)
                ->orWhere('lokasi', 'like', $like)
                ->orWhere('pengaduan', 'like', $like)
                ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', $like));
        });
    }

    /** Filter status; 'all' berarti tanpa filter. */
    public function scopeOfStatus(Builder $query, string $status): Builder
    {
        return $status === 'all' ? $query : $query->where('status', $status);
    }

    /** Jumlah laporan per status (satu query) plus total pada kunci 'all'. */
    public static function statusCounts(): array
    {
        $counts = static::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = ['all' => (int) $counts->sum()];

        foreach (self::statusKeys() as $key) {
            $stats[$key] = (int) ($counts[$key] ?? 0);
        }

        return $stats;
    }

    public static function waterLevelKeys(): array
    {
        return array_keys(self::WATER_LEVELS);
    }

    /** Nilai representatif (cm) untuk patokan visual yang dipilih pelapor. */
    public static function depthFromLevel(string $key): int
    {
        return self::WATER_LEVELS[$key]['cm'] ?? 0;
    }

    /** Patokan visual untuk nilai tinggi air tersimpan; 'Belum dinilai' bila belum ada. */
    public function depthLabel(): string
    {
        $cm = (int) ($this->water_depth_cm ?? 0);

        foreach (array_reverse(self::WATER_LEVELS) as $level) {
            if ($cm >= $level['min']) {
                return $level['label'];
            }
        }

        return 'Belum dinilai';
    }
}