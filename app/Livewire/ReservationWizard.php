<?php

namespace App\Livewire;

use App\Enums\ReservationStatus;
use App\Mail\ReservationReceived;
use App\Models\Reservation;
use App\Models\RoomType;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Computed;
use Livewire\Component;

class ReservationWizard extends Component
{
    public int $step = 1;

    // Adım 1 — tarih & misafir
    public ?string $checkIn = null;   // YYYY-MM-DD
    public ?string $checkOut = null;  // YYYY-MM-DD
    public int $adults = 2;
    public int $children = 0;

    // Adım 2 — oda seçimi
    public ?int $roomId = null;

    // Adım 3 — misafir bilgileri
    public string $guestName = '';
    public string $guestEmail = '';
    public string $guestPhone = '';
    public string $notes = '';
    public bool $kvkk = false;

    // Adım 4 — onay
    public ?string $reference = null;

    public function mount(): void
    {
        $this->checkIn  = request('check_in')  ?: today()->addDay()->toDateString();
        $this->checkOut = request('check_out') ?: today()->addDays(3)->toDateString();
        $this->adults   = (int) (request('adults') ?: 2);
        $this->children = (int) (request('children') ?: 0);

        if ($roomId = request()->integer('room')) {
            if (RoomType::active()->whereKey($roomId)->exists()) {
                $this->roomId = $roomId;
            }
        }

        // Geçerli aramayla gelindiyse doğrudan oda listesine geç
        if ($this->service()->isValidRange($this->checkIn, $this->checkOut)) {
            $this->step = 2;
        }
    }

    protected function service(): AvailabilityService
    {
        return app(AvailabilityService::class);
    }

    /* ----------------------------------------------------------- Computed */

    public function getNightsProperty(): int
    {
        if (! $this->checkIn || ! $this->checkOut) {
            return 0;
        }

        return $this->service()->nights($this->checkIn, $this->checkOut);
    }

    /**
     * @return \Illuminate\Support\Collection<int, array{room:RoomType, quote:array, units:int}>
     */
    #[Computed]
    public function availableRooms()
    {
        if (! $this->service()->isValidRange($this->checkIn, $this->checkOut)) {
            return collect();
        }

        return $this->service()
            ->availableRoomTypes($this->checkIn, $this->checkOut, $this->adults, $this->children)
            ->map(fn (RoomType $room) => [
                'room'  => $room,
                'quote' => $this->service()->quote($room, $this->checkIn, $this->checkOut),
                'units' => $this->service()->unitsAvailable($room, $this->checkIn, $this->checkOut),
            ]);
    }

    #[Computed]
    public function selectedRoom(): ?RoomType
    {
        return $this->roomId ? RoomType::find($this->roomId) : null;
    }

    #[Computed]
    public function quote(): ?array
    {
        if (! $this->selectedRoom || ! $this->checkIn || ! $this->checkOut) {
            return null;
        }

        return $this->service()->quote($this->selectedRoom, $this->checkIn, $this->checkOut);
    }

    /* ------------------------------------------------------------- Actions */

    public function search(): void
    {
        $this->validate([
            'checkIn'  => ['required', 'date', 'after_or_equal:today'],
            'checkOut' => ['required', 'date', 'after:checkIn'],
            'adults'   => ['required', 'integer', 'min:1', 'max:'.(int) site('max_guests', 6)],
            'children' => ['required', 'integer', 'min:0', 'max:'.(int) site('max_guests', 6)],
        ], attributes: [
            'checkIn'  => 'giriş tarihi',
            'checkOut' => 'çıkış tarihi',
            'adults'   => 'yetişkin sayısı',
            'children' => 'çocuk sayısı',
        ]);

        if (! $this->service()->isValidRange($this->checkIn, $this->checkOut)) {
            $this->addError('checkOut', 'Seçtiğiniz tarih aralığı geçerli değil. En az '.$this->service()->minNights().' gece olmalıdır.');

            return;
        }

        // Önceki seçim artık uygun değilse temizle
        if ($this->roomId && ! $this->service()->isAvailable(RoomType::find($this->roomId), $this->checkIn, $this->checkOut)) {
            $this->roomId = null;
        }

        $this->step = 2;
    }

    public function selectRoom(int $id): void
    {
        $room = RoomType::active()->find($id);

        if (! $room || ! $this->service()->isAvailable($room, $this->checkIn, $this->checkOut)) {
            $this->addError('roomId', 'Bu oda seçilen tarihlerde müsait değil.');

            return;
        }

        $this->roomId = $id;
        $this->step = 3;
    }

    public function backToSearch(): void
    {
        $this->step = 1;
    }

    public function backToRooms(): void
    {
        $this->step = 2;
    }

    public function submit(): void
    {
        $this->validate([
            'guestName'  => ['required', 'string', 'min:3', 'max:120'],
            'guestPhone' => ['required', 'string', 'min:7', 'max:30'],
            'guestEmail' => ['nullable', 'email', 'max:160'],
            'notes'      => ['nullable', 'string', 'max:1000'],
            'kvkk'       => ['accepted'],
        ], attributes: [
            'guestName'  => 'ad soyad',
            'guestPhone' => 'telefon',
            'guestEmail' => 'e-posta',
            'kvkk'       => 'KVKK onayı',
        ]);

        $room = $this->selectedRoom;

        if (! $room) {
            $this->step = 2;
            $this->addError('roomId', 'Lütfen bir oda seçin.');

            return;
        }

        // Kayıt öncesi son müsaitlik kontrolü (yarış koşulu)
        if (! $this->service()->isAvailable($room, $this->checkIn, $this->checkOut)) {
            $this->roomId = null;
            $this->step = 2;
            $this->addError('roomId', 'Seçtiğiniz oda az önce doldu. Lütfen başka bir oda seçin.');

            return;
        }

        $quote = $this->service()->quote($room, $this->checkIn, $this->checkOut);

        $reservation = Reservation::create([
            'room_type_id'    => $room->id,
            'guest_name'      => $this->guestName,
            'guest_email'     => $this->guestEmail ?: null,
            'guest_phone'     => $this->guestPhone,
            'check_in'        => $this->checkIn,
            'check_out'       => $this->checkOut,
            'nights'          => $quote['nights'],
            'adults'          => $this->adults,
            'children'        => $this->children,
            'price_per_night' => $quote['price_per_night'],
            'total_price'     => $quote['total'],
            'status'          => ReservationStatus::Pending,
            'source'          => 'online',
            'notes'           => $this->notes ?: null,
        ]);

        // Bildirim e-postaları (MAIL_MAILER=log → log'a yazılır)
        try {
            if ($reservation->guest_email) {
                Mail::to($reservation->guest_email)->send(new ReservationReceived($reservation));
            }
            if ($hotel = site('contact_email')) {
                Mail::to($hotel)->send(new ReservationReceived($reservation));
            }
        } catch (\Throwable $e) {
            report($e); // mail hatası rezervasyonu bozmasın
        }

        $this->reference = $reservation->reference;
        $this->step = 4;
    }

    public function resetWizard(): void
    {
        $this->reset();
        $this->checkIn  = today()->addDay()->toDateString();
        $this->checkOut = today()->addDays(3)->toDateString();
        $this->step = 1;
    }

    public function render()
    {
        return view('livewire.reservation-wizard')->layout('components.layouts.app', [
            'title'       => 'Rezervasyon',
            'description' => 'Vivre Boutique Hotel’de tarihlerinizi seçin, müsait odaları görün ve birkaç adımda rezervasyonunuzu oluşturun.',
        ]);
    }
}
