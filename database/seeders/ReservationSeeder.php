<?php

namespace Database\Seeders;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = RoomType::orderBy('sort_order')->get();
        if ($rooms->isEmpty()) {
            return;
        }

        // [oda index, giriş ofseti (gün), gece, durum, ad, telefon, email, yetişkin, çocuk]
        $data = [
            [1, -20, 4, ReservationStatus::Completed, 'Burak Demir', '+90 532 111 22 33', 'burak@example.com', 2, 0],
            [3, -10, 3, ReservationStatus::Completed, 'Helen Schmidt', '+49 170 555 1234', 'helen@example.de', 2, 0],
            [0, -2,  5, ReservationStatus::CheckedIn, 'Ayşe Kaya', '+90 533 222 33 44', 'ayse@example.com', 2, 0],
            [4, -1,  4, ReservationStatus::CheckedIn, 'Nguyen Family', '+1 415 555 9876', 'nguyen@example.com', 4, 2],
            [1, 3,   3, ReservationStatus::Confirmed, 'Marco Bianchi', '+39 333 444 5566', 'marco@example.it', 2, 1],
            [2, 6,   4, ReservationStatus::Confirmed, 'Zeynep Aydın', '+90 535 666 77 88', 'zeynep@example.com', 2, 0],
            [3, 9,   2, ReservationStatus::Pending,   'Liam O’Brien', '+353 86 123 4567', 'liam@example.ie', 2, 0],
            [0, 12,  3, ReservationStatus::Pending,   'Fatma Şahin', '+90 537 888 99 00', null, 2, 0],
            [4, 15,  6, ReservationStatus::Confirmed, 'The Andersson Family', '+46 70 123 4567', 'andersson@example.se', 4, 1],
            [2, 20,  5, ReservationStatus::Pending,   'Deniz Yılmaz', '+90 538 121 21 21', 'deniz@example.com', 2, 1],
            [1, 25,  2, ReservationStatus::Cancelled, 'Test İptal', '+90 500 000 00 00', null, 2, 0],
            [3, 30,  4, ReservationStatus::Confirmed, 'Olivia Martin', '+44 7700 900123', 'olivia@example.co.uk', 2, 0],
        ];

        foreach ($data as [$idx, $offset, $nights, $status, $name, $phone, $email, $adults, $children]) {
            $room = $rooms[$idx % $rooms->count()];
            $checkIn  = today()->addDays($offset);
            $checkOut = $checkIn->copy()->addDays($nights);

            Reservation::updateOrCreate(
                [
                    'room_type_id' => $room->id,
                    'guest_name'   => $name,
                    'check_in'     => $checkIn->toDateString(),
                ],
                [
                    'guest_email'     => $email,
                    'guest_phone'     => $phone,
                    'check_out'       => $checkOut->toDateString(),
                    'adults'          => $adults,
                    'children'        => $children,
                    'price_per_night' => $room->base_price,
                    'status'          => $status,
                    'source'          => 'online',
                ],
            );
        }
    }
}
