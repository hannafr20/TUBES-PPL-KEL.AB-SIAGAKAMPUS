<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'area_code',
    'name',
    'risk_level',
    'status',
    'water_level_cm',
    'latitude',
    'longitude',
    'radius_meters',
    'description',
    'updated_by',
])]
class FloodZone extends Model
{
    use HasFactory, SoftDeletes;

    public const RISK_LEVELS = ['rendah', 'sedang', 'tinggi', 'kritis'];

    public const STATUSES = ['aman', 'waspada', 'siaga', 'awas'];

    public const HIGH_RISK_LEVELS = ['tinggi', 'kritis'];

    public const ALERT_STATUSES = ['siaga', 'awas'];

    protected function casts(): array
    {
        return [
            'water_level_cm' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
            'radius_meters' => 'integer',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function isHighRisk(): bool
    {
        return in_array($this->risk_level, self::HIGH_RISK_LEVELS, true)
            || in_array($this->status, self::ALERT_STATUSES, true);
    }

    /**
     * @param  Builder<FloodZone>  $query
     * @return Builder<FloodZone>
     */
    public function scopeHighRisk(Builder $query): Builder
    {
        return $query->where(function (Builder $sub): void {
            $sub->whereIn('risk_level', self::HIGH_RISK_LEVELS)
                ->orWhereIn('status', self::ALERT_STATUSES);
        });
    }
}
