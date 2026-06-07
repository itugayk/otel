<x-filament-panels::page>
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <x-filament::button color="gray" size="sm" wire:click="prevMonth" icon="heroicon-m-chevron-left" />
            <x-filament::button color="gray" size="sm" wire:click="today">Bugün</x-filament::button>
            <x-filament::button color="gray" size="sm" wire:click="nextMonth" icon="heroicon-m-chevron-right" />
        </div>
        <h2 class="text-xl font-semibold capitalize text-gray-950 dark:text-white">{{ $this->monthLabel }}</h2>
        <div class="flex items-center gap-3 text-xs text-gray-500">
            <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-primary-500"></span> Giriş</span>
            <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-gray-300"></span> Konaklama</span>
        </div>
    </div>

    <div class="mt-4 overflow-hidden rounded-xl border border-gray-200 dark:border-white/10">
        {{-- Hafta günü başlıkları --}}
        <div class="grid grid-cols-7 border-b border-gray-200 bg-gray-50 text-center text-xs font-semibold uppercase tracking-wide text-gray-500 dark:border-white/10 dark:bg-white/5">
            @foreach (['Pzt','Sal','Çar','Per','Cum','Cmt','Paz'] as $d)
                <div class="py-2">{{ $d }}</div>
            @endforeach
        </div>

        {{-- Günler --}}
        @foreach ($this->weeks as $week)
            <div class="grid grid-cols-7 divide-x divide-gray-100 border-b border-gray-100 last:border-b-0 dark:divide-white/5 dark:border-white/5">
                @foreach ($week as $day)
                    <div @class([
                        'min-h-28 p-2 align-top',
                        'bg-white dark:bg-transparent' => $day['inMonth'],
                        'bg-gray-50/70 text-gray-400 dark:bg-white/5' => ! $day['inMonth'],
                    ])>
                        <div class="flex items-center justify-between">
                            <span @class([
                                'inline-flex h-6 w-6 items-center justify-center rounded-full text-xs',
                                'bg-primary-600 font-semibold text-white' => $day['isToday'],
                                'text-gray-700 dark:text-gray-300' => ! $day['isToday'] && $day['inMonth'],
                            ])>{{ $day['day'] }}</span>
                            @if ($day['reservations']->isNotEmpty())
                                <span class="text-[10px] font-medium text-gray-400">{{ $day['reservations']->count() }} oda</span>
                            @endif
                        </div>

                        <div class="mt-1 space-y-1">
                            @foreach ($day['reservations']->take(3) as $r)
                                @php $isArrival = $r->check_in->toDateString() === $day['date']; @endphp
                                <a href="{{ \App\Filament\Resources\ReservationResource::getUrl('edit', ['record' => $r]) }}"
                                   @class([
                                       'block truncate rounded px-1.5 py-0.5 text-[11px] leading-tight',
                                       'bg-primary-50 text-primary-700 ring-1 ring-primary-200 dark:bg-primary-500/10 dark:text-primary-300' => $isArrival,
                                       'bg-gray-100 text-gray-600 dark:bg-white/10 dark:text-gray-300' => ! $isArrival,
                                   ])
                                   title="{{ $r->guest_name }} · {{ $r->roomType?->name }} · {{ $r->reference }}">
                                    {{ $isArrival ? '▸ ' : '' }}{{ $r->guest_name }} · {{ $r->roomType?->name }}
                                </a>
                            @endforeach
                            @if ($day['reservations']->count() > 3)
                                <p class="px-1 text-[10px] text-gray-400">+{{ $day['reservations']->count() - 3 }} daha</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
