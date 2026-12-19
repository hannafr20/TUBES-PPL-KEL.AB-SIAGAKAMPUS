<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name',
    'description',
    'capacity',
    'occupied',
    'status_condition',
    'is_open',
    'latitude',
    'longitude',
    'updated_by',
])]
class ParkingZone extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = ['aman', 'siaga', 'tergenang'];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'occupied' => 'integer',
            'is_open' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Jumlah slot kosong (tidak pernah negatif).
    public function getAvailableAttribute(): int
    {
        return max(0, $this->capacity - $this->occupied);
    }
}
