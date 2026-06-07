<x-layouts.app title="Olanaklar"
    description="Spa, ödüllü restoran, sonsuzluk havuzu ve kişiye özel deneyimler — Vivre Boutique Hotel olanakları.">

    <x-site.page-hero
        eyebrow="Deneyimler"
        title="Otel Olanakları"
        subtitle="Dinlenmek, tatmak ve keşfetmek için tasarlanmış mekanlar ve hizmetler."
        image="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=2000&q=80" />

    <section class="container-x py-20 sm:py-28">
        @forelse($amenities as $i => $amenity)
            @php $img = $amenity->imageUrl() ?: 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1200&q=80'; @endphp
            <div class="reveal grid items-center gap-10 py-10 lg:grid-cols-2 {{ $i > 0 ? 'border-t border-forest-100' : '' }}">
                <div class="{{ $i % 2 === 1 ? 'lg:order-2' : '' }} overflow-hidden rounded-4xl shadow-xl shadow-forest-900/10">
                    <img src="{{ $img }}" alt="{{ $amenity->name }}" onerror="this.parentElement.style.display='none'"
                         class="aspect-[4/3] w-full object-cover">
                </div>
                <div class="{{ $i % 2 === 1 ? 'lg:order-1' : '' }}">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-gold-50 text-gold-600"><x-site.icon :name="$amenity->icon" class="h-5 w-5" /></span>
                        <span class="eyebrow">{{ $amenity->categoryLabel() }}</span>
                    </div>
                    <h2 class="mt-4 text-3xl sm:text-4xl">{{ $amenity->name }}</h2>
                    @if($amenity->short_description)
                        <p class="mt-4 text-lg leading-relaxed text-forest-700">{{ $amenity->short_description }}</p>
                    @endif
                    @if($amenity->description)
                        <div class="prose-hotel mt-3">{!! $amenity->description !!}</div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center text-forest-400">Olanaklar yakında eklenecek.</p>
        @endforelse
    </section>
</x-layouts.app>
