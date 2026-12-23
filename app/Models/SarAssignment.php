<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'code',
    'title',
    'assignee_id',
    'assigned_by',
    'flood_zone_id',
    'report_id',
    'location_name',
    'priority',
    'status',
    'instructions',
    'assigned_at',
    'completed_at',
])]
class SarAssignment extends Model
{
    use HasFactory, SoftDeletes;

    public const PRIORITIES = ['rendah', 'sedang', 'tinggi', 'darurat'];

    public const URGENT_PRIORITIES = ['tinggi', 'darurat'];

    public const STATUSES = ['ditugaskan', 'berangkat', 'ditangani', 'selesai', 'dibatalkan'];

    public const ACTIVE_STATUSES = ['ditugaskan', 'berangkat', 'ditangani'];

    public const STATUS_DONE = 'selesai';

    private const CAST_DATETIME = 'datetime';

    protected function casts(): array
    {
        return [
            'assigned_at' => self::CAST_DATETIME,
            'completed_at' => self::CAST_DATETIME,
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function floodZone(): BelongsTo
    {
        return $this->belongsTo(FloodZone::class, 'flood_zone_id');
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'report_id');
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true);
    }

    /**
     * @param  Builder<SarAssignment>  $query
     * @return Builder<SarAssignment>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', self::ACTIVE_STATUSES);
    }
}
