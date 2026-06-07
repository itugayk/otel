<x-layouts.app>
    {{-- ============================================================ HERO --}}
    <section class="relative isolate flex min-h-screen flex-col justify-center overflow-hidden bg-forest-900">
        <img src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=2000&q=80"
             alt="Vivre Boutique Hotel" onerror="this.remove()"
             class="absolute inset-0 -z-10 h-full w-full object-cover">
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-forest-950/70 via-forest-950/45 to-forest-950/85"></div>

        <div class="container-x pt-28 pb-10 text-center">
            <div class="reveal is-visible mx-auto max-w-3xl">
                <div class="flex items-center justify-center gap-3">
                    <span class="rule"></span>
                    <span class="eyebrow-light">{{ site('tagline') }}</span>
                    <span class="rule"></span>
                </div>
                <h1 class="mt-6 text-5xl leading-[1.05] text-white text-shadow-hero sm:text-6xl lg:text-7xl">
                    Bodrum’un kalbinde<br><span class="text-gold-300">sakin bir kaçış</span>
                </h1>
                <p class="mx-auto mt-6 max-w-xl text-lg leading-relaxed text-cream-100/85">
                    {{ site('description') }}
                </p>
            </div>

            {{-- Müsaitlik arama --}}
            <div class="reveal is-visible mx-auto mt-10 max-w-4xl">
                <x-site.availability-search />
            </div>
        </div>

        {{-- Aşağı ok --}}
        <div class="absolute inset-x-0 bottom-6 flex justify-center">
            <a href="#welcome" class="flex h-10 w-10 animate-float items-center justify-center rounded-full text-cream-100/60 ring-1 ring-white/20">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
            </a>
        </div>
    </section>

    {{-- ========================================================= WELCOME --}}
    <section id="welcome" class="container-x py-20 sm:py-28">
        <div class="grid items-center gap-14 lg:grid-cols-2">
            <div class="reveal">
                <div class="flex items-center gap-3">
                    <span class="rule"></span>
                    <span class="eyebrow">Vivre’ye hoş geldiniz</span>
                </div>
                <h2 class="mt-4 text-4xl sm:text-5xl">Her detayda zarafet, her anda huzur</h2>
                <p class="mt-5 leading-relaxed text-forest-600">
                    Sınırlı sayıda özenle tasarlanmış oda ve suit, akdeniz esintili bir restoran, sakinleştirici bir spa
                    ve sonsuzluk havuzu… Vivre Boutique Hotel, kalabalıktan uzak, kişiye özel bir konaklama deneyimi sunar.
                </p>
                <p class="mt-4 leading-relaxed text-forest-600">
                    Deneyimli ekibimiz, gelişinizden ayrılışınıza kadar her ihtiyacınızı sessiz bir özenle karşılar.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('rooms.index') }}" class="btn-dark text-xs">Odaları Keşfet</a>
                    <a href="{{ route('amenities') }}" class="btn-ghost text-xs">Olanaklarımız</a>
                </div>
            </div>

            {{-- Sayaçlar --}}
            <div class="reveal grid grid-cols-2 gap-5">
                @foreach(site('stats', []) as $stat)
                    <div class="rounded-3xl bg-white p-7 text-center ring-1 ring-forest-100 shadow-sm">
                        <p class="font-display text-4xl font-semibold text-forest-900 sm:text-5xl">
                            <span data-counter="{{ $stat['value'] }}">0</span>{{ $stat['suffix'] }}
                        </p>
                        <p class="mt-2 text-sm font-medium text-forest-500">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =========================================================== ODALAR --}}
    <section class="bg-cream-100 py-20 sm:py-28">
        <div class="container-x">
            <x-site.section-heading
                eyebrow="Konaklama"
                title="Odalar & Suitler"
                subtitle="Sade lüks anlayışıyla tasarlanmış, doğal dokular ve yumuşak ışıkla bezeli özel odalar." />

            <div class="mt-14 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($rooms as $room)
                    <x-site.room-card :room="$room" />
                @empty
                    <p class="col-span-full text-center text-forest-400">Odalar yakında eklenecek.</p>
                @endforelse
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('rooms.index') }}" class="btn-outline-gold">Tüm Odalar</a>
            </div>
        </div>
    </section>

    {{-- ========================================================= OLANAKLAR --}}
    @if($amenities->isNotEmpty())
    <section class="container-x py-20 sm:py-28">
        <x-site.section-heading
            eyebrow="Deneyimler"
            title="Otel olanakları"
            subtitle="Spa’dan ödüllü restorana, sonsuzluk havuzundan kişiye özel deneyimlere kadar." />

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($amenities as $amenity)
                <x-site.amenity-card :amenity="$amenity" />
            @endforeach
        </div>
        <div class="mt-12 text-center">
            <a href="{{ route('amenities') }}" class="btn-outline-gold">Tüm Olanaklar</a>
        </div>
    </section>
    @endif

    {{-- =========================================================== GALERİ --}}
    @if($gallery->isNotEmpty())
    <section class="bg-forest-900 py-20 sm:py-28">
        <div class="container-x">
            <x-site.section-heading light
                eyebrow="Atmosfer"
                title="Bir bakışta Vivre"
                subtitle="Mekanlarımızdan kareler." />

            <div class="mt-14 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                @foreach($gallery as $i => $image)
                    <a href="{{ route('gallery') }}"
                       class="reveal group relative block overflow-hidden rounded-2xl {{ $i % 5 === 0 ? 'col-span-2 row-span-2' : '' }}">
                        <img src="{{ $image->imageUrl() }}" alt="{{ $image->title }}" onerror="this.parentElement.style.display='none'"
                             class="aspect-square h-full w-full object-cover transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-forest-950/0 transition group-hover:bg-forest-950/30"></div>
                    </a>
                @endforeach
            </div>
            <div class="mt-12 text-center">
                <a href="{{ route('gallery') }}" class="btn-outline-light">Galeriyi Gör</a>
            </div>
        </div>
    </section>
    @endif

    {{-- ============================================================ KONUM --}}
    <section class="container-x py-20 sm:py-28">
        <div class="grid items-center gap-14 lg:grid-cols-2">
            <div class="reveal overflow-hidden rounded-4xl shadow-xl shadow-forest-900/10">
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80"
                     alt="Sahil" onerror="this.parentElement.remove()" class="aspect-[4/3] w-full object-cover">
            </div>
            <div class="reveal">
                <div class="flex items-center gap-3">
                    <span class="rule"></span>
                    <span class="eyebrow">Konum & Çevre</span>
                </div>
                <h2 class="mt-4 text-4xl sm:text-5xl">Denize sıfır, hayata yakın</h2>
                <p class="mt-5 leading-relaxed text-forest-600">
                    {{ site('address') }}. Marina, butik mağazalar ve seçkin restoranlar yürüme mesafesinde;
                    antik kalıntılar ve saklı koylar kısa bir sürüş uzaklığında.
                </p>
                <ul class="mt-6 space-y-3 text-sm text-forest-700">
                    @foreach(['Marina & sahil — 3 dk yürüme', 'Bodrum merkez — 20 dk', 'Milas-Bodrum Havalimanı — 45 dk', 'Özel transfer hizmeti'] as $point)
                        <li class="flex items-center gap-3"><x-site.icon name="check" class="h-4 w-4 text-gold-500" />{{ $point }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('location') }}" class="btn-ghost mt-8 text-xs">Konumu İncele</a>
            </div>
        </div>
    </section>

    {{-- ========================================================= YORUMLAR --}}
    @if($testimonials->isNotEmpty())
    <section class="bg-cream-100 py-20 sm:py-28">
        <div class="container-x">
            <x-site.section-heading
                eyebrow="Misafir deneyimleri"
                title="Misafirlerimiz ne diyor?"
                subtitle="Sizi ağırlamış olmaktan gurur duyduğumuz misafirlerimizden." />

            <div class="mt-14 grid gap-7 md:grid-cols-3">
                @foreach($testimonials as $testimonial)
                    <x-site.testimonial-card :testimonial="$testimonial" />
                @endforeach
            </div>
        </div>
    </section>
    @endif
</x-layouts.app>
