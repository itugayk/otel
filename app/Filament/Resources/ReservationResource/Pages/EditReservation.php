<?php

namespace App\Filament\Resources\ReservationResource\Pages;

use App\Enums\ReservationStatus;
use App\Filament\Resources\ReservationResource;
use App\Models\RoomType;
use App\Services\AvailabilityService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditReservation extends EditRecord
{
    protected static string $resource = ReservationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function beforeSave(): void
    {
        $data = $this->data;

        if (! in_array($data['status'] ?? null, ReservationStatus::occupying(), true)) {
            return;
        }

        $room = RoomType::find($data['room_type_id'] ?? null);
        if (! $room) {
            return;
        }

        $available = app(AvailabilityService::class)->isAvailable(
            $room,
            (string) $data['check_in'],
            (string) $data['check_out'],
            ignoreReservationId: $this->record->id,
        );

        if (! $available) {
            Notification::make()
                ->danger()
                ->title('Oda seçilen tarihlerde dolu')
                ->body('Bu oda tipi seçilen tarih aralığında müsait değil.')
                ->send();

            $this->halt();
        }
    }
}
