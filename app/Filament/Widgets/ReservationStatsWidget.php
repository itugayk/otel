<?php

namespace App\Filament\Widgets;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\RoomType;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ReservationStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $pending = Reservation::where('status', ReservationStatus::Pending->value)->count();

        $arrivalsToday = Reservation::whereDate('check_in', today())
            ->whereIn('status', ReservationStatus::occupying())
            ->count();

        $monthRevenue = Reservation::whereIn('status', [
                ReservationStatus::Confirmed->value,
                ReservationStatus::CheckedIn->value,
                ReservationStatus::Completed->value,
            ])
            ->whereYear('check_in', now()->year)
            ->whereMonth('check_in', now()->month)
            ->sum('total_price');

        $roomCount = (int) RoomType::active()->sum('quantity');

        return [
            Stat::make('Onay bekleyen', $pending)
                ->description('İncelenecek rezervasyon')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pending > 0 ? 'warning' : 'success'),

            Stat::make('Bugün giriş', $arrivalsToday)
                ->description('Bugün check-in yapacak')
                ->descriptionIcon('heroicon-m-key')
                ->color('info'),

            Stat::make('Bu ay gelir', money($monthRevenue))
                ->description('Onaylı rezervasyonlar')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Toplam oda', $roomCount)
                ->description('Aktif envanter')
                ->descriptionIcon('heroicon-m-home-modern')
                ->color('gray'),
        ];
    }
}
