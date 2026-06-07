<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AvailabilityBlock extends Model
{
    protected $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    /** [checkIn, checkOut) aralığıyla çakışan bloklar. */
    public function scopeOverlapping(Builder $q, string $checkIn, string $checkOut): Builder
    {
        return $q->where('start_date', '<', $checkOut)
                 ->where('end_date', '>', $checkIn);
    }
}
