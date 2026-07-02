@props([
    'href' => '#',
    'variant' => 'primary',
])

@php
    $classes = $variant === 'secondary'
        ? 'border border-[#d7a64d]/60 bg-white/70 text-[#2a1c20] shadow-[0_18px_40px_rgba(79,42,50,0.08)] hover:border-[#c38b2d] hover:bg-white'
        : 'bg-[#191315] text-white shadow-[0_18px_45px_rgba(55,24,34,0.28)] hover:bg-[#8d3759]';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => "group inline-flex min-h-12 items-center justify-center gap-3 rounded-full px-6 text-sm font-semibold uppercase tracking-[0.12em] transition duration-300 {$classes}"]) }}>
    <span>{{ $slot }}</span>
    <span class="grid size-7 place-items-center rounded-full bg-white/18 transition duration-300 group-hover:translate-x-1">
        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M5 12h14"></path>
            <path d="m13 6 6 6-6 6"></path>
        </svg>
    </span>
</a>
