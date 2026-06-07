<?php

namespace App\Filament\Resources\ReservationResource\Pages;

use App\Enums\ReservationStatus;
use App\Filament\Resources\ReservationResource;
use App\Models\RoomType;
use App\Services\AvailabilityService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateReservation extends CreateRecord
{
    protected static string $resource = ReservationResource::class;

    protected function beforeCreate(): void
    {
        $this->assertAvailable();
    }

    protected function assertAvailable(): void
    {
        $data = $this->data;

        // Yalnızca envanteri meşgul eden durumlarda doluluk kontrolü yap.
        if (! in_array($data['status'] ?? null, ReservationStatus::occupying(), true)) {
            return;
        }

        $room = RoomType::find($data['room_type_id'] ?? null);
        if (! $room) {
            return;
        }

        $available = app(AvailabilityService::class)
            ->isAvailable($room, (string) $data['check_in'], (string) $data['check_out']);

        if (! $available) {
            Notification::make()
                ->danger()
                ->title('Oda seçilen tarihlerde dolu')
                ->body('Bu oda tipi seçilen tarih aralığında müsait değil. Tarihleri veya oda tipini değiştirin.')
                ->send();

            $this->halt();
        }
    }
}
