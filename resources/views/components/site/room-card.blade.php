@props(['room'])

@php
    $img = $room->coverImage() ?: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1000&q=80';
@endphp

<article class="reveal group card card-hover overflow-hidden">
    <a href="{{ route('rooms.show', $room) }}" class="relative block aspect-[4/3] overflow-hidden">
        <img src="{{ $img }}" alt="{{ $room->name }}" onerror="this.style.display='none'"
             class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/50 to-transparent opacity-0 transition group-hover:opacity-100"></div>
        @if($room->view)
            <span class="absolute left-4 top-4 rounded-full bg-forest-950/55 px-3 py-1 text-[11px] font-medium uppercase tracking-wider text-cream-100 backdrop-blur">{{ $room->view }} Manzara</span>
        @endif
    </a>

    <div class="p-6">
        <div class="flex items-center gap-4 text-xs uppercase tracking-wider text-forest-500">
            <span class="inline-flex items-center gap-1.5"><x-site.icon name="users" class="h-4 w-4 text-gold-500" />{{ $room->capacityLabel() }}</span>
            @if($room->size_m2)
                <span class="inline-flex items-center gap-1.5"><x-site.icon name="ruler" class="h-4 w-4 text-gold-500" />{{ $room->size_m2 }} m²</span>
            @endif
        </div>

        <h3 class="mt-3 text-2xl">
            <a href="{{ route('rooms.show', $room) }}" class="transition hover:text-gold-700">{{ $room->name }}</a>
        </h3>
        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-forest-600">{{ $room->short_description }}</p>

        <div class="mt-5 flex items-end justify-between border-t border-forest-100 pt-5">
            <div>
                <p class="text-xs uppercase tracking-wider text-forest-400">Gecelik</p>
                <p class="font-display text-2xl font-semibold text-forest-900">{{ money($room->base_price) }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('rooms.show', $room) }}" class="btn-ghost px-4 py-2 text-xs">Detay</a>
                <a href="{{ route('reservation', ['room' => $room->id]) }}" class="btn-primary px-4 py-2 text-xs">Müsaitlik</a>
            </div>
        </div>
    </div>
</article>
