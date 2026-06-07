<?php

namespace App\Services;

use App\Models\AvailabilityBlock;
use App\Models\Reservation;
use App\Models\RoomType;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Oda müsaitlik & fiyat motoru.
 *
 * Bir oda tipi, verilen [giriş, çıkış) aralığında şu durumda müsaittir:
 *  - aralık geçerliyse (giriş < çıkış, geçmişte değil, ufuk içinde)
 *  - otel geneli veya o oda tipine ait bir blok aralıkla çakışmıyorsa
 *  - aralıkla çakışan aktif rezervasyon sayısı oda tipinin adedinden (quantity) azsa
 *
 * Tarih mantığı: giriş günü dahil, çıkış günü hariç (otel standardı).
 */
class AvailabilityService
{
    public function horizonDays(): int
    {
        return (int) site('booking_horizon_days', 365);
    }

    public function minNights(): int
    {
        return max(1, (int) site('min_nights', 1));
    }

    /** Otel geneli kapalı günler (YYYY-MM-DD). */
    public function holidays(): array
    {
        $h = site('holidays', []);

        return is_array($h) ? $h : [];
    }

    public function nights(CarbonInterface|string $checkIn, CarbonInterface|string $checkOut): int
    {
        $in  = Carbon::parse($checkIn)->startOfDay();
        $out = Carbon::parse($checkOut)->startOfDay();

        return max(0, $in->diffInDays($out));
    }

    /** Tarih aralığı rezervasyon için geçerli mi? */
    public function isValidRange(CarbonInterface|string $checkIn, CarbonInterface|string $checkOut): bool
    {
        $in  = Carbon::parse($checkIn)->startOfDay();
        $out = Carbon::parse($checkOut)->startOfDay();

        if ($in->lt(today())) {
            return false;
        }
        if ($out->lte($in)) {
            return false;
        }
        if ($in->gt(today()->addDays($this->horizonDays()))) {
            return false;
        }

        return $this->nights($in, $out) >= $this->minNights();
    }

    /** Aralık tatil/kapalı günle çakışıyor mu? */
    protected function hitsHoliday(string $checkIn, string $checkOut): bool
    {
        foreach ($this->holidays() as $day) {
            if ($day >= $checkIn && $day < $checkOut) {
                return true;
            }
        }

        return false;
    }

    /** Oda tipi bu aralıkta bloklu mu (otel geneli ya da tipe özel)? */
    public function isBlocked(RoomType $roomType, string $checkIn, string $checkOut): bool
    {
        if ($this->hitsHoliday($checkIn, $checkOut)) {
            return true;
        }

        return AvailabilityBlock::query()
            ->overlapping($checkIn, $checkOut)
            ->where(function ($q) use ($roomType) {
                $q->whereNull('room_type_id')
                  ->orWhere('room_type_id', $roomType->id);
            })
            ->exists();
    }

    /** Aralıkta kalan müsait oda adedi (0 = dolu/bloklu). */
    public function unitsAvailable(RoomType $roomType, string $checkIn, string $checkOut, ?int $ignoreReservationId = null): int
    {
        if (! $this->isValidRange($checkIn, $checkOut) || $this->isBlocked($roomType, $checkIn, $checkOut)) {
            return 0;
        }

        $booked = $roomType->reservations()
            ->occupying()
            ->overlapping($checkIn, $checkOut)
            ->when($ignoreReservationId, fn ($q) => $q->whereKeyNot($ignoreReservationId))
            ->count();

        return max(0, $roomType->quantity - $booked);
    }

    public function isAvailable(RoomType $roomType, string $checkIn, string $checkOut, ?int $ignoreReservationId = null): bool
    {
        return $this->unitsAvailable($roomType, $checkIn, $checkOut, $ignoreReservationId) > 0;
    }

    /**
     * Verilen aralık + misafir sayısına uygun, müsait oda tiplerini döndürür.
     *
     * @return Collection<int, RoomType>
     */
    public function availableRoomTypes(string $checkIn, string $checkOut, int $adults = 2, int $children = 0): Collection
    {
        if (! $this->isValidRange($checkIn, $checkOut)) {
            return collect();
        }

        return RoomType::query()
            ->active()
            ->where('capacity_adults', '>=', $adults)
            ->where('capacity_children', '>=', $children)
            ->orderBy('sort_order')
            ->orderBy('base_price')
            ->get()
            ->filter(fn (RoomType $rt) => $this->isAvailable($rt, $checkIn, $checkOut))
            ->values();
    }

    /**
     * Fiyat teklifi.
     *
     * @return array{nights:int, price_per_night:float, subtotal:float, total:float}
     */
    public function quote(RoomType $roomType, string $checkIn, string $checkOut): array
    {
        $nights = $this->nights($checkIn, $checkOut);
        $price  = (float) $roomType->base_price;
        $total  = $nights * $price;

        return [
            'nights'          => $nights,
            'price_per_night' => $price,
            'subtotal'        => $total,
            'total'           => $total,
        ];
    }

    /**
     * Bir oda tipinin önümüzdeki dönemde TAMAMEN dolu olduğu günler (takvim için).
     *
     * @return array<int, string> YYYY-MM-DD
     */
    public function fullyBookedDates(RoomType $roomType, int $days = 120): array
    {
        $full = [];
        for ($i = 0; $i < $days; $i++) {
            $day  = today()->addDays($i);
            $next = $day->copy()->addDay();
            if ($this->unitsAvailable($roomType, $day->toDateString(), $next->toDateString()) <= 0) {
                $full[] = $day->toDateString();
            }
        }

        return $full;
    }
}
