<x-layouts.app title="Odalar & Suitler"
    description="Vivre Boutique Hotel’in özenle tasarlanmış oda ve suitlerini keşfedin.">

    <x-site.page-hero
        eyebrow="Konaklama"
        title="Odalar & Suitler"
        subtitle="Sade lüks, doğal dokular ve yumuşak ışıkla bezeli sınırlı sayıda özel oda."
        image="https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=2000&q=80" />

    <section class="container-x py-20 sm:py-24">
        <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($rooms as $room)
                <x-site.room-card :room="$room" />
            @empty
                <p class="col-span-full text-center text-forest-400">Odalar yakında eklenecek.</p>
            @endforelse
        </div>
    </section>
</x-layouts.app>
