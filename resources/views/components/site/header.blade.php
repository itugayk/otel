@php
    $nav = [
        ['label' => 'Ana Sayfa', 'route' => 'home'],
        ['label' => 'Odalar & Suitler', 'route' => 'rooms.index', 'match' => 'rooms.*'],
        ['label' => 'Olanaklar', 'route' => 'amenities'],
        ['label' => 'Galeri', 'route' => 'gallery'],
        ['label' => 'Konum', 'route' => 'location'],
        ['label' => 'İletişim', 'route' => 'contact'],
    ];
@endphp

<div
    x-data="{ open: false, scrolled: false }"
    x-init="scrolled = window.scrollY > 30; window.addEventListener('scroll', () => scrolled = window.scrollY > 30)"
    class="fixed inset-x-0 top-0 z-50"
>
    <header
        :class="scrolled || open ? 'bg-forest-900/95 shadow-lg shadow-forest-950/30 backdrop-blur' : 'bg-gradient-to-b from-forest-950/70 to-transparent'"
        class="transition-all duration-300"
    >
        <nav class="container-x flex h-[80px] items-center justify-between">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-white">
                <span class="flex h-11 w-11 items-center justify-center rounded-full ring-1 ring-gold-400/70 font-display text-2xl font-semibold text-gold-400">V</span>
                <span class="flex flex-col leading-none">
                    <span class="font-display text-2xl font-semibold tracking-wide">{{ site('short_name') }}</span>
                    <span class="text-[10px] font-medium uppercase tracking-[0.3em] text-gold-300/90">Boutique Hotel</span>
                </span>
            </a>

            {{-- Masaüstü menü --}}
            <ul class="hidden items-center gap-1 lg:flex">
                @foreach($nav as $item)
                    @php $active = request()->routeIs($item['route']) || (isset($item['match']) && request()->routeIs($item['match'])); @endphp
                    <li>
                        <a href="{{ route($item['route']) }}"
                           class="rounded-full px-4 py-2 text-[13px] font-medium uppercase tracking-wider transition {{ $active ? 'text-gold-300' : 'text-cream-100/85 hover:text-gold-200' }}">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="flex items-center gap-3">
                <a href="{{ route('reservation') }}" class="btn-primary hidden text-xs sm:inline-flex">
                    <x-site.icon name="calendar" class="h-4 w-4" />
                    Rezervasyon
                </a>

                {{-- Mobil menü düğmesi --}}
                <button @click="open = !open" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-white ring-1 ring-white/30 lg:hidden" aria-label="Menü">
                    <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                    <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </nav>

        {{-- Mobil menü --}}
        <div x-show="open" x-cloak x-transition.opacity class="border-t border-white/10 bg-forest-900 lg:hidden">
            <ul class="container-x flex flex-col py-4">
                @foreach($nav as $item)
                    <li>
                        <a href="{{ route($item['route']) }}" class="block rounded-xl px-3 py-3 text-base font-medium text-cream-100/90 hover:bg-white/5 hover:text-gold-200">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
                <li class="mt-2">
                    <a href="{{ route('reservation') }}" class="btn-primary w-full">Rezervasyon Yap</a>
                </li>
            </ul>
        </div>
    </header>
</div>

<style>[x-cloak]{display:none !important;}</style>
