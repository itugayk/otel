<x-layouts.app title="Galeri"
    description="Vivre Boutique Hotel’den kareler: odalar, spa, restoran ve mekanlarımız.">

    <x-site.page-hero
        eyebrow="Atmosfer"
        title="Galeri"
        subtitle="Mekanlarımızdan, odalarımızdan ve deneyimlerimizden kareler."
        image="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=2000&q=80" />

    <section class="container-x py-20 sm:py-24"
        x-data="{ filter: 'all', cats: {{ Js::from($categories->mapWithKeys(fn($c) => [$c => \App\Models\GalleryImage::CATEGORIES[$c] ?? $c])) }} }">

        {{-- Filtreler --}}
        @if($categories->count() > 1)
            <div class="mb-10 flex flex-wrap justify-center gap-2">
                <button @click="filter = 'all'"
                        :class="filter === 'all' ? 'bg-forest-900 text-cream-50' : 'bg-white text-forest-700 ring-1 ring-forest-200'"
                        class="rounded-full px-5 py-2 text-xs font-medium uppercase tracking-wider transition">Tümü</button>
                <template x-for="(label, key) in cats" :key="key">
                    <button @click="filter = key"
                            :class="filter === key ? 'bg-forest-900 text-cream-50' : 'bg-white text-forest-700 ring-1 ring-forest-200'"
                            class="rounded-full px-5 py-2 text-xs font-medium uppercase tracking-wider transition"
                            x-text="label"></button>
                </template>
            </div>
        @endif

        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
            @forelse($images as $i => $image)
                <figure
                    x-show="filter === 'all' || filter === '{{ $image->category }}'"
                    x-transition.opacity
                    class="reveal is-visible group relative overflow-hidden rounded-2xl {{ $i % 7 === 0 ? 'col-span-2 row-span-2' : '' }}">
                    <img src="{{ $image->imageUrl() }}" alt="{{ $image->title }}" onerror="this.parentElement.style.display='none'"
                         class="h-full w-full object-cover {{ $i % 7 === 0 ? 'aspect-square' : 'aspect-square' }} transition duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 flex items-end bg-gradient-to-t from-forest-950/70 to-transparent p-4 opacity-0 transition group-hover:opacity-100">
                        <figcaption class="text-sm font-medium text-cream-50">{{ $image->title ?: $image->categoryLabel() }}</figcaption>
                    </div>
                </figure>
            @empty
                <p class="col-span-full text-center text-forest-400">Galeri yakında güncellenecek.</p>
            @endforelse
        </div>
    </section>
</x-layouts.app>
