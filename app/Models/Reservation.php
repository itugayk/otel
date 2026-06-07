<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Reservation extends Model
{
    protected $guarded = [];

    protected $casts = [
        'check_in'        => 'date',
        'check_out'       => 'date',
        'nights'          => 'integer',
        'adults'          => 'integer',
        'children'        => 'integer',
        'price_per_night' => 'decimal:2',
        'total_price'     => 'decimal:2',
        'status'          => ReservationStatus::class,
    ];

    protected static function booted(): void
    {
        static::creating(function (Reservation $r) {
            if (blank($r->reference)) {
                $r->reference = static::generateReference();
            }
        });

        // Gece sayısı ve toplam tutarı tarih + gecelik fiyattan türet.
        static::saving(function (Reservation $r) {
            if ($r->check_in && $r->check_out) {
                $in  = \Carbon\Carbon::parse($r->check_in)->startOfDay();
                $out = \Carbon\Carbon::parse($r->check_out)->startOfDay();
                $r->nights = max(1, $in->diffInDays($out));
            }
            if (blank($r->price_per_night) && $r->room_type_id) {
                $r->price_per_night = optional($r->roomType)->base_price ?? 0;
            }
            $r->total_price = (float) $r->nights * (float) $r->price_per_night;
        });
    }

    public static function generateReference(): string
    {
        do {
            $ref = 'VB-'.strtoupper(Str::random(6));
        } while (static::where('reference', $ref)->exists());

        return $ref;
    }

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function scopeOccupying(Builder $q): Builder
    {
        return $q->whereIn('status', ReservationStatus::occupying());
    }

    /**
     * [checkIn, checkOut) aralığıyla çakışan rezervasyonlar.
     * Çakışma: mevcut.check_in < istenen.check_out && mevcut.check_out > istenen.check_in
     */
    public function scopeOverlapping(Builder $q, string $checkIn, string $checkOut): Builder
    {
        return $q->where('check_in', '<', $checkOut)
                 ->where('check_out', '>', $checkIn);
    }

    public function nightsLabel(): string
    {
        return $this->nights.' gece';
    }
}
