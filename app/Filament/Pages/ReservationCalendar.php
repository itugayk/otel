<?php

namespace App\Filament\Pages;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Carbon\Carbon;
use Filament\Pages\Page;

class ReservationCalendar extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationGroup = 'Rezervasyon';
    protected static ?string $navigationLabel = 'Takvim';
    protected static ?int $navigationSort = 3;
    protected static string $view = 'filament.pages.reservation-calendar';

    public string $month; // YYYY-MM-01

    public function getTitle(): string
    {
        return 'Rezervasyon Takvimi';
    }

    public function mount(): void
    {
        $this->month = today()->startOfMonth()->toDateString();
    }

    public function prevMonth(): void
    {
        $this->month = Carbon::parse($this->month)->subMonth()->startOfMonth()->toDateString();
    }

    public function nextMonth(): void
    {
        $this->month = Carbon::parse($this->month)->addMonth()->startOfMonth()->toDateString();
    }

    public function today(): void
    {
        $this->month = today()->startOfMonth()->toDateString();
    }

    public function getMonthLabelProperty(): string
    {
        return Carbon::parse($this->month)->translatedFormat('F Y');
    }

    /**
     * Ay ızgarası: haftalar → günler. Her gün, o gün otelde olan
     * (giriş ≤ gün < çıkış) iptal edilmemiş rezervasyonları taşır.
     */
    public function getWeeksProperty(): array
    {
        $first = Carbon::parse($this->month)->startOfMonth();
        $gridStart = $first->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd   = $first->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $reservations = Reservation::query()
            ->with('roomType')
            ->where('status', '!=', ReservationStatus::Cancelled->value)
            ->whereDate('check_in', '<=', $gridEnd->toDateString())
            ->whereDate('check_out', '>', $gridStart->toDateString())
            ->get();

        $weeks = [];
        $week = [];
        $cursor = $gridStart->copy();

        while ($cursor->lte($gridEnd)) {
            $dayStr = $cursor->toDateString();

            $dayResos = $reservations->filter(function (Reservation $r) use ($dayStr) {
                return $r->check_in->toDateString() <= $dayStr
                    && $r->check_out->toDateString() > $dayStr;
            })->values();

            $week[] = [
                'date'        => $dayStr,
                'day'         => $cursor->day,
                'inMonth'     => $cursor->month === $first->month,
                'isToday'     => $cursor->isToday(),
                'reservations'=> $dayResos,
                'arrivals'    => $dayResos->filter(fn (Reservation $r) => $r->check_in->toDateString() === $dayStr)->values(),
            ];

            if (count($week) === 7) {
                $weeks[] = $week;
                $week = [];
            }
            $cursor->addDay();
        }

        return $weeks;
    }
}
