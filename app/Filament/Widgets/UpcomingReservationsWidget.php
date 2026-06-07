<?php

namespace App\Filament\Widgets;

use App\Enums\ReservationStatus;
use App\Filament\Resources\ReservationResource;
use App\Models\Reservation;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class UpcomingReservationsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Yaklaşan girişler';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Reservation::query()
                    ->with('roomType')
                    ->whereDate('check_in', '>=', today())
                    ->where('status', '!=', ReservationStatus::Cancelled->value)
                    ->orderBy('check_in')
            )
            ->defaultPaginationPageOption(5)
            ->columns([
                Tables\Columns\TextColumn::make('check_in')->label('Giriş')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('guest_name')->label('Misafir')
                    ->description(fn (Reservation $r) => $r->guest_phone),
                Tables\Columns\TextColumn::make('roomType.name')->label('Oda'),
                Tables\Columns\TextColumn::make('nights')->label('Gece')->suffix(' gece')->alignCenter(),
                Tables\Columns\TextColumn::make('total_price')->label('Tutar')->money('TRY'),
                Tables\Columns\TextColumn::make('status')->label('Durum')->badge()
                    ->formatStateUsing(fn (ReservationStatus $state) => $state->label())
                    ->color(fn (ReservationStatus $state) => $state->color()),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Aç')->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (Reservation $r) => ReservationResource::getUrl('edit', ['record' => $r])),
            ]);
    }
}
