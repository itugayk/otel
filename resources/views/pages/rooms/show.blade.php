@php
    $images = $room->galleryImages();
    if (empty($images)) {
        $images = ['https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1400&q=80'];
    }
    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'HotelRoom',
        'name' => $room->name,
        'description' => strip_tags((string) $room->short_description),
        'occupancy' => ['@type' => 'QuantitativeValue', 'maxValue' => $room->capacity_adults + $room->capacity_children],
        'bed' => $room->bed_type,
        'floorSize' => $room->size_m2 ? ['@type' => 'QuantitativeValue', 'value' => $room->size_m2, 'unitCode' => 'MTK'] : null,
        'offers' => [
            '@type' => 'Offer',
            'price' => (string) $room->base_price,
            'priceCurrency' => site('currency', 'TRY'),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.app :title="$room->name" :description="$room->short_description" :jsonLd="$jsonLd">

    <div class="bg-forest-900 pt-[80px]"></div>

    {{-- Galeri --}}
    <section class="bg-forest-900">
        <div class="container-x py-6">
            <div class="grid gap-3 lg:grid-cols-2">
                <div class="overflow-hidden rounded-3xl">
                    <img src="{{ $images[0] }}" alt="{{ $room->name }}" onerror="this.style.display='none'"
                         class="aspect-[4/3] w-full object-cover">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    @foreach(array_slice($images, 1, 4) as $img)
                        <div class="overflow-hidden rounded-2xl">
                            <img src="{{ $img }}" alt="{{ $room->name }}" onerror="this.parentElement.style.display='none'"
                                 class="aspect-square w-full object-cover">
                        </div>
                    @endforeach
                    @if(count($images) < 2)
                        <div class="col-span-2 flex aspect-[2/1] items-center justify-center rounded-2xl bg-forest-800 text-cream-100/40">
                            <x-site.icon name="bed" class="h-10 w-10" />
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- İçerik --}}
    <section class="container-x py-16 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-3">
            {{-- Sol: açıklama --}}
            <div class="lg:col-span-2">
                <a href="{{ route('rooms.index') }}" class="text-xs font-semibold uppercase tracking-wider text-gold-600 hover:text-gold-700">← Tüm odalar</a>
                <h1 class="mt-3 text-4xl sm:text-5xl">{{ $room->name }}</h1>

                <div class="mt-5 flex flex-wrap gap-x-7 gap-y-3 text-sm text-forest-600">
                    <span class="inline-flex items-center gap-2"><x-site.icon name="users" class="h-5 w-5 text-gold-500" />{{ $room->capacityLabel() }}</span>
                    @if($room->size_m2)<span class="inline-flex items-center gap-2"><x-site.icon name="ruler" class="h-5 w-5 text-gold-500" />{{ $room->size_m2 }} m²</span>@endif
                    @if($room->bed_type)<span class="inline-flex items-center gap-2"><x-site.icon name="bed" class="h-5 w-5 text-gold-500" />{{ $room->bed_type }}</span>@endif
                    @if($room->view)<span class="inline-flex items-center gap-2"><x-site.icon name="sun" class="h-5 w-5 text-gold-500" />{{ $room->view }} manzara</span>@endif
                </div>

                @if($room->short_description)
                    <p class="mt-6 text-lg leading-relaxed text-forest-700">{{ $room->short_description }}</p>
                @endif

                @if($room->description)
                    <div class="prose-hotel mt-6">{!! $room->description !!}</div>
                @endif

                @if(!empty($room->amenities))
                    <h2 class="mt-10 text-2xl">Oda olanakları</h2>
                    <ul class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach($room->amenities as $am)
                            <li class="flex items-center gap-3 text-sm text-forest-700">
                                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gold-50 text-gold-600"><x-site.icon name="check" class="h-4 w-4" /></span>
                                {{ $am }}
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Sağ: rezervasyon kutusu --}}
            <aside class="lg:col-span-1">
                <div class="sticky top-24 card p-7">
                    <p class="text-xs uppercase tracking-wider text-forest-400">Gecelik fiyat</p>
                    <p class="font-display text-4xl font-semibold text-forest-900">{{ money($room->base_price) }}</p>
                    <p class="mt-1 text-xs text-forest-400">Vergiler dahil · gece başına</p>

                    <div class="my-6 h-px bg-forest-100"></div>

                    <p class="text-sm text-forest-600">Bu oda için tarih seçin, anında müsaitlik ve toplam tutarı görün.</p>
                    <a href="{{ route('reservation', ['room' => $room->id]) }}" class="btn-primary mt-5 w-full">
                        <x-site.icon name="calendar" class="h-4 w-4" />
                        Müsaitlik & Rezervasyon
                    </a>
                    <a href="tel:{{ site('contact_phone_e164') }}" class="btn-ghost mt-3 w-full text-xs">Telefonla rezervasyon</a>
                </div>
            </aside>
        </div>

        {{-- Diğer odalar --}}
        @if($others->isNotEmpty())
            <div class="mt-20">
                <h2 class="text-3xl">Diğer odalar</h2>
                <div class="mt-8 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($others as $other)
                        <x-site.room-card :room="$other" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-layouts.app>
