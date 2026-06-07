@props([
    'eyebrow' => null,
    'title' => '',
    'subtitle' => null,
    'align' => 'center', // center | left
    'light' => false,
])

<div @class([
    'reveal',
    'mx-auto max-w-2xl text-center' => $align === 'center',
    'max-w-2xl' => $align === 'left',
])>
    @if($eyebrow)
        <div @class(['flex items-center gap-3', 'justify-center' => $align === 'center'])>
            <span class="rule"></span>
            <span class="{{ $light ? 'eyebrow-light' : 'eyebrow' }}">{{ $eyebrow }}</span>
            <span class="rule"></span>
        </div>
    @endif
    <h2 @class([
        'mt-4 text-4xl sm:text-5xl',
        'text-white' => $light,
    ])>{{ $title }}</h2>
    @if($subtitle)
        <p @class([
            'mt-4 text-lg leading-relaxed',
            'text-cream-100/80' => $light,
            'text-forest-600' => ! $light,
        ])>{{ $subtitle }}</p>
    @endif
</div>
