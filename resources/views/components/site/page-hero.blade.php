@props([
    'title' => '',
    'subtitle' => null,
    'eyebrow' => null,
    'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=80',
])

<section class="relative isolate overflow-hidden bg-forest-900">
    <img src="{{ $image }}" alt="" onerror="this.remove()"
         class="absolute inset-0 -z-10 h-full w-full object-cover opacity-45">
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-forest-950 via-forest-900/70 to-forest-900/40"></div>

    <div class="container-x pt-32 pb-20 text-center sm:pt-40 sm:pb-28">
        @if($eyebrow)
            <div class="flex items-center justify-center gap-3">
                <span class="rule"></span>
                <span class="eyebrow-light">{{ $eyebrow }}</span>
                <span class="rule"></span>
            </div>
        @endif
        <h1 class="mt-4 text-5xl text-white text-shadow-hero sm:text-6xl">{{ $title }}</h1>
        @if($subtitle)
            <p class="mx-auto mt-5 max-w-2xl text-lg text-cream-100/85">{{ $subtitle }}</p>
        @endif

        {{-- Breadcrumb-ish slot --}}
        {{ $slot }}
    </div>
</section>
