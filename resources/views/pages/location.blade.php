<x-layouts.app title="Konum & Çevre"
    description="Vivre Boutique Hotel’in konumu, ulaşım ve çevredeki keşfedilecek noktalar.">

    <x-site.page-hero
        eyebrow="Konum & Çevre"
        title="Denize sıfır, hayata yakın"
        subtitle="{{ site('address') }}"
        image="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=2000&q=80" />

    <section class="container-x py-20 sm:py-28">
        <div class="grid gap-12 lg:grid-cols-2">
            <div class="reveal">
                <div class="flex items-center gap-3">
                    <span class="rule"></span><span class="eyebrow">Ulaşım</span>
                </div>
                <h2 class="mt-4 text-4xl">Bize ulaşmak çok kolay</h2>
                <p class="mt-5 leading-relaxed text-forest-600">
                    Yalıkavak Marina’nın hemen yanında, sakin bir koyda konumlanan Vivre Boutique Hotel;
                    sahile, seçkin restoranlara ve butik mağazalara yürüme mesafesindedir.
                </p>

                <ul class="mt-8 space-y-5">
                    @foreach([
                        ['pin', 'Marina & sahil', '3 dakika yürüme mesafesi'],
                        ['car', 'Bodrum merkez', 'Yaklaşık 20 dakika sürüş'],
                        ['arrow', 'Milas-Bodrum Havalimanı', 'Yaklaşık 45 dakika · özel transfer'],
                        ['leaf', 'Saklı koylar & antik kalıntılar', 'Kısa sürüş mesafesinde'],
                    ] as [$ic, $t, $d])
                        <li class="flex gap-4">
                            <span class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-gold-50 text-gold-600"><x-site.icon :name="$ic" class="h-5 w-5" /></span>
                            <div>
                                <h3 class="font-semibold text-forest-900">{{ $t }}</h3>
                                <p class="text-sm text-forest-600">{{ $d }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('reservation') }}" class="btn-primary text-xs">Rezervasyon</a>
                    <a href="{{ route('contact') }}" class="btn-ghost text-xs">İletişime Geç</a>
                </div>
            </div>

            <div class="reveal overflow-hidden rounded-4xl shadow-xl shadow-forest-900/10 ring-1 ring-forest-100">
                <iframe
                    src="{{ site('map_embed') }}"
                    class="h-full min-h-[420px] w-full"
                    style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    title="Harita"></iframe>
            </div>
        </div>
    </section>
</x-layouts.app>
