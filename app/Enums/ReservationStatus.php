<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Pending   = 'pending';
    case Confirmed = 'confirmed';
    case CheckedIn = 'checked_in';
    case Completed  = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending   => 'Beklemede',
            self::Confirmed => 'Onaylandı',
            self::CheckedIn => 'Giriş yapıldı',
            self::Completed => 'Tamamlandı',
            self::Cancelled => 'İptal edildi',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending   => 'warning',
            self::Confirmed => 'success',
            self::CheckedIn => 'info',
            self::Completed => 'gray',
            self::Cancelled => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Pending   => 'heroicon-o-clock',
            self::Confirmed => 'heroicon-o-check-badge',
            self::CheckedIn => 'heroicon-o-key',
            self::Completed => 'heroicon-o-check-circle',
            self::Cancelled => 'heroicon-o-x-circle',
        };
    }

    /** Envanteri meşgul eden (oda doluluğuna sayılan) durumlar. */
    public static function occupying(): array
    {
        return [self::Pending->value, self::Confirmed->value, self::CheckedIn->value];
    }

    /** Filament Select / form için [value => label]. */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->all();
    }
}
