<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SOSAlert extends Model
{
    use HasFactory;

    protected $table = 'sos_alerts';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_DISPATCHED = 'dispatched';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_CANCELLED = 'cancelled';

    /** Metadata status: label + kelas Tailwind (ditulis utuh agar ikut ter-build). */
    public const STATUSES = [
        'active' => ['label' => 'Aktif', 'badge' => 'bg-rose-100 text-rose-800 ring-rose-200', 'dot' => 'bg-rose-500'],
        'dispatched' => ['label' => 'Ditugaskan', 'badge' => 'bg-amber-100 text-amber-800 ring-amber-200', 'dot' => 'bg-amber-500'],
        'resolved' => ['label' => 'Selesai', 'badge' => 'bg-emerald-100 text-emerald-800 ring-emerald-200', 'dot' => 'bg-emerald-500'],
        'cancelled' => ['label' => 'Dibatalkan', 'badge' => 'bg-slate-100 text-slate-600 ring-slate-200', 'dot' => 'bg-slate-400'],
    ];

    protected $fillable = [
        'user_id',
        'lokasi',
        'latitude',
        'longitude',
        'pesan',
        'status',
        'handled_by',
        'responder_name',
        'dispatch_note',
        'dispatched_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'dispatched_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /** @return array<int, string> */
    public static function statusKeys(): array
    {
        return array_keys(self::STATUSES);
    }

    /** @return array{label: string, badge: string, dot: string} */
    public function statusMeta(): array
    {
        return self::STATUSES[$this->status] ?? [
            'label' => ucfirst((string) $this->status),
            'badge' => 'bg-slate-100 text-slate-600 ring-slate-200',
            'dot' => 'bg-slate-400',
        ];
    }

    public function isOpen(): bool
    {
        return in_array($this->status, [self::STATUS_ACTIVE, self::STATUS_DISPATCHED], true);
    }
}
