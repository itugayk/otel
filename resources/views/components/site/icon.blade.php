@props(['name' => 'sparkle'])

@php
    // Heroicon-stil outline yollar (stroke). Bilinmeyen ad → sparkle.
    $paths = [
        'spa'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.5 3 2.5 6 0 9-2.5-3-2.5-6 0-9zM4.5 12c3.5-.5 6 .5 7.5 3-3.5.5-6-.5-7.5-3zm15 0c-3.5-.5-6 .5-7.5 3 3.5.5 6-.5 7.5-3zM12 14v7"/>',
        'dining'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 3v8a2 2 0 002 2h0V3M7 3v18M17 3c-1.5 0-2.5 2-2.5 5s1 4 2.5 4v9"/>',
        'pool'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 18c1.5 0 1.5-1.5 3-1.5S10.5 18 12 18s1.5-1.5 3-1.5S19.5 18 21 18M7 15V6a2 2 0 014 0M11 11h4M13 15V6a2 2 0 014 0"/>',
        'gym'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.5 6.5l11 11M4 9l2-2 2 2-2 2zM16 17l2-2 2 2-2 2zM3 12l1.5 1.5M21 12l-1.5-1.5"/>',
        'wifi'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 12.5a10 10 0 0114 0M8 15.5a6 6 0 018 0M12 18.5h.01"/>',
        'concierge'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 19h18M5 19v-2a7 7 0 0114 0v2M12 6V4M9 8a4 4 0 016 0"/>',
        'wine'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 3h8l-1 6a3 3 0 01-6 0L8 3zM12 12v7M9 21h6"/>',
        'beach'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18M12 20V9M12 9a7 7 0 017 5M12 9a7 7 0 00-7 5M12 9l5-3"/>',
        'leaf'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 19c0-8 6-14 14-14 0 8-6 14-14 14zM5 19c4-4 7-6 10-7"/>',
        'sparkle'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3zM18 16l.8 2.2L21 19l-2.2.8L18 22l-.8-2.2L15 19l2.2-.8L18 16z"/>',
        'car'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 17a1 1 0 100-2 1 1 0 000 2zm14 0a1 1 0 100-2 1 1 0 000 2zM6 15h12M5 15l1.5-5a2 2 0 012-1.5h7a2 2 0 012 1.5L19 15"/>',
        'sun'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4V2m0 20v-2m8-8h2M2 12h2m13.7-5.7l1.4-1.4M4.9 19.1l1.4-1.4m0-11.4L4.9 4.9m14.2 14.2l-1.4-1.4M12 8a4 4 0 100 8 4 4 0 000-8z"/>',
        'key'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.03 5.91l-2.47 2.47-2.47-.41-.41 2.06-2.06.41L4 21H3v-2.59l5.83-5.83A6 6 0 1121.75 8.25z"/>',
        'bed'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 18v-6a2 2 0 012-2h14a2 2 0 012 2v6M3 18v2M21 18v2M3 14h18M7 10V7a1 1 0 011-1h3a1 1 0 011 1v3"/>',
        'users'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.1v-1.6a3 3 0 00-3-3H6a3 3 0 00-3 3v1.6M9 11.1a3 3 0 100-6 3 3 0 000 6zm12 8v-1.6a3 3 0 00-2.25-2.9M15.75 5.3a3 3 0 010 5.8"/>',
        'ruler'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 9l12-6 6 12-12 6L3 9zm4 0l1 2m2-3l1 2m2-3l1 2"/>',
        'check'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>',
        'clock'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>',
        'pin'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>',
        'calendar'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>',
        'arrow'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>',
    ];
    $d = $paths[$name] ?? $paths['sparkle'];
@endphp

<svg {{ $attributes->merge(['class' => 'h-6 w-6']) }} fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
    {!! $d !!}
</svg>
