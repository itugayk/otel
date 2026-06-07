@props(['amenity'])

<article class="reveal group relative overflow-hidden rounded-3xl">
    @php $img = $amenity->imageUrl(); @endphp
    @if($img)
        <img src="{{ $img }}" alt="{{ $amenity->name }}" onerror="this.style.display='none'"
             class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/90 via-forest-950/45 to-forest-900/20"></div>
    @else
        <div class="absolute inset-0 bg-gradient-to-br from-forest-700 to-forest-900"></div>
    @endif

    <div class="relative flex min-h-72 flex-col justify-end p-7 text-cream-50">
        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-white/10 text-gold-300 ring-1 ring-white/20 backdrop-blur">
            <x-site.icon :name="$amenity->icon" class="h-6 w-6" />
        </span>
        <h3 class="mt-4 text-2xl text-white">{{ $amenity->name }}</h3>
        <p class="mt-1.5 text-sm leading-relaxed text-cream-100/80">{{ $amenity->short_description }}</p>
    </div>
</article>
