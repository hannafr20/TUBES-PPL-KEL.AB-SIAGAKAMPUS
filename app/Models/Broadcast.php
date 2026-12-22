<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Broadcast extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'judul',
        'pesan',
        'target_roles',
        'recipients_count',
        'is_pinned',
    ];

    protected function casts(): array
    {
        return [
            'target_roles' => 'array',
            'recipients_count' => 'integer',
            'is_pinned' => 'boolean',
        ];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
