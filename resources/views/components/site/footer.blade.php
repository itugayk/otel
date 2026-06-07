@php
    $hours = site('working_hours', []);
@endphp
<footer class="mt-24 bg-forest-950 text-cream-100/70">
    {{-- Üst CTA şeridi --}}
    <div class="container-x">
        <div class="-mt-16 mb-14 overflow-hidden rounded-4xl bg-gradient-to-br from-forest-700 to-forest-900 p-8 text-center shadow-2xl shadow-forest-950/40 ring-1 ring-gold-500/20 sm:p-12">
            <div class="flex flex-col items-center gap-6 md:flex-row md:justify-between md:text-left">
                <div>
                    <p class="eyebrow-light justify-center md:justify-start">Sizi ağırlamaktan mutluluk duyarız</p>
                    <h2 class="mt-3 text-3xl text-white sm:text-4xl">Unutulmaz bir konaklama sizi bekliyor</h2>
                    <p class="mt-2 max-w-xl text-cream-100/80">Tarihlerinizi seçin, müsait odaları görün; rezervasyonunuzu dakikalar içinde tamamlayın.</p>
                </div>
                <div class="flex flex-shrink-0 flex-wrap justify-center gap-3">
                    <a href="{{ route('reservation') }}" class="btn-primary">Rezervasyon Yap</a>
                    <a href="tel:{{ site('contact_phone_e164') }}" class="btn-outline-light">{{ site('contact_phone') }}</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-x grid gap-10 pb-12 md:grid-cols-2 lg:grid-cols-4">
        {{-- Marka --}}
        <div class="lg:col-span-1">
            <div class="flex items-center gap-3 text-white">
                <span class="flex h-11 w-11 items-center justify-center rounded-full ring-1 ring-gold-400/70 font-display text-2xl font-semibold text-gold-400">V</span>
                <span class="font-display text-2xl font-semibold tracking-wide">{{ site('name') }}</span>
            </div>
            <p class="mt-4 text-sm leading-relaxed text-cream-100/60">{{ site('description') }}</p>
            <div class="mt-5 flex gap-2.5">
                @foreach(site('social', []) as $k => $url)
                    @if($url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/5 text-cream-100/70 ring-1 ring-white/10 transition hover:bg-gold-500 hover:text-forest-900" aria-label="{{ $k }}">
                            <span class="text-[11px] font-semibold uppercase">{{ substr($k, 0, 2) }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Keşfet --}}
        <div>
            <h3 class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-300">Keşfet</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="{{ route('rooms.index') }}" class="text-cream-100/60 transition hover:text-gold-200">Odalar & Suitler</a></li>
                <li><a href="{{ route('amenities') }}" class="text-cream-100/60 transition hover:text-gold-200">Olanaklar</a></li>
                <li><a href="{{ route('gallery') }}" class="text-cream-100/60 transition hover:text-gold-200">Galeri</a></li>
                <li><a href="{{ route('location') }}" class="text-cream-100/60 transition hover:text-gold-200">Konum & Çevre</a></li>
                <li><a href="{{ route('contact') }}" class="text-cream-100/60 transition hover:text-gold-200">İletişim</a></li>
            </ul>
        </div>

        {{-- Saatler --}}
        <div>
            <h3 class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-300">Saatler</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                @foreach($hours as $label => $time)
                    <li class="flex items-center justify-between gap-4">
                        <span class="text-cream-100/60">{{ $label }}</span>
                        <span class="font-medium text-cream-100/90">{{ $time }}</span>
                    </li>
                @endforeach
                <li class="flex items-center justify-between gap-4 border-t border-white/10 pt-2.5">
                    <span class="text-cream-100/60">Giriş / Çıkış</span>
                    <span class="font-medium text-cream-100/90">{{ site('check_in_time') }} / {{ site('check_out_time') }}</span>
                </li>
            </ul>
        </div>

        {{-- İletişim --}}
        <div>
            <h3 class="text-xs font-semibold uppercase tracking-[0.2em] text-gold-300">İletişim</h3>
            <ul class="mt-4 space-y-3 text-sm">
                <li class="flex items-start gap-2.5 text-cream-100/60">
                    <x-site.icon name="pin" class="mt-0.5 h-4 w-4 flex-shrink-0 text-gold-400" />
                    {{ site('address') }}
                </li>
                <li><a href="tel:{{ site('contact_phone_e164') }}" class="flex items-center gap-2.5 text-cream-100/60 hover:text-gold-200"><x-site.icon name="concierge" class="h-4 w-4 text-gold-400" />{{ site('contact_phone') }}</a></li>
                <li><a href="mailto:{{ site('contact_email') }}" class="flex items-center gap-2.5 text-cream-100/60 hover:text-gold-200"><x-site.icon name="sparkle" class="h-4 w-4 text-gold-400" />{{ site('contact_email') }}</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-x flex flex-col items-center justify-between gap-3 py-6 text-xs text-cream-100/40 sm:flex-row">
            <p>© {{ date('Y') }} {{ site('name') }}. Tüm hakları saklıdır.</p>
            <p class="flex items-center gap-2">
                <a href="{{ route('reservation') }}" class="hover:text-cream-100/70">Rezervasyon</a>
                <span class="text-white/20">·</span>
                <span>Demo: <span class="text-gold-300">otel.demo.dijifa.com</span></span>
            </p>
        </div>
    </div>
</footer>
