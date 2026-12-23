<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'origin_name',
    'origin_lat',
    'origin_lng',
    'destination_name',
    'destination_lat',
    'destination_lng',
    'distance_meters',
    'estimated_minutes',
    'status',
    'notes',
    'updated_by',
])]
class EvacuationRoute extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = ['aktif', 'waspada', 'ditutup'];

    private const CAST_FLOAT = 'float';

    protected function casts(): array
    {
        return [
            'origin_lat' => self::CAST_FLOAT,
            'origin_lng' => self::CAST_FLOAT,
            'destination_lat' => self::CAST_FLOAT,
            'destination_lng' => self::CAST_FLOAT,
            'distance_meters' => 'integer',
            'estimated_minutes' => 'integer',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function isPassable(): bool
    {
        return $this->status !== 'ditutup';
    }
}
