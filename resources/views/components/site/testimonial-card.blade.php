@props(['testimonial'])

<figure class="reveal card flex h-full flex-col p-7">
    <div class="flex items-center gap-1 text-gold-500">
        @for($i = 0; $i < 5; $i++)
            <svg class="h-4 w-4 {{ $i < $testimonial->rating ? 'opacity-100' : 'opacity-25' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.36 4.19a1 1 0 00.95.69h4.4c.97 0 1.37 1.24.59 1.81l-3.56 2.59a1 1 0 00-.36 1.12l1.36 4.19c.3.92-.76 1.69-1.54 1.12l-3.56-2.59a1 1 0 00-1.18 0l-3.56 2.59c-.78.57-1.84-.2-1.54-1.12l1.36-4.19a1 1 0 00-.36-1.12L1.4 9.62c-.78-.57-.38-1.81.59-1.81h4.4a1 1 0 00.95-.69l1.36-4.19z"/></svg>
        @endfor
    </div>

    <blockquote class="mt-4 flex-1 font-display text-xl italic leading-relaxed text-forest-800">
        “{{ $testimonial->comment }}”
    </blockquote>

    <figcaption class="mt-6 flex items-center gap-3 border-t border-forest-100 pt-5">
        @if($testimonial->avatar_url)
            <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->guest_name }}" onerror="this.style.display='none'"
                 class="h-11 w-11 rounded-full object-cover ring-2 ring-gold-200">
        @else
            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-forest-100 font-display text-lg font-semibold text-forest-700">{{ mb_substr($testimonial->guest_name, 0, 1) }}</span>
        @endif
        <div>
            <p class="font-semibold text-forest-900">{{ $testimonial->guest_name }}</p>
            <p class="text-xs text-forest-500">
                {{ $testimonial->stay_type ?: $testimonial->location }}
                @if($testimonial->stay_type && $testimonial->location) · {{ $testimonial->location }} @endif
            </p>
        </div>
    </figcaption>
</figure>
