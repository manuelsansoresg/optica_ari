@props([
    'eyebrow' => null,
    'title',
    'text' => null,
    'align' => 'left',
])

@php
    $formattedTitle = str_replace('&#10;', "\n", html_entity_decode($title, ENT_QUOTES, 'UTF-8'));
@endphp

<div {{ $attributes->merge(['class' => $align === 'center' ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl']) }}>
    @if ($eyebrow)
        <p class="reveal-copy text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">{{ $eyebrow }}</p>
    @endif
    <h2 class="reveal-title mt-4 text-4xl font-semibold uppercase leading-[0.95] text-[#241719] sm:text-5xl lg:text-6xl">
        {!! nl2br(e($formattedTitle)) !!}
    </h2>
    @if ($text)
        <p class="reveal-copy mt-5 text-base leading-7 text-[#6b5960] sm:text-lg">{{ $text }}</p>
    @endif
</div>
