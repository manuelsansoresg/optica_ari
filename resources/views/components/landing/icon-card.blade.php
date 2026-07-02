@props([
    'title',
    'text' => null,
    'icon' => 'sparkle',
])

<article {{ $attributes->merge(['class' => 'reveal-card group rounded-lg border border-[#f0c8d6] bg-white/78 p-6 shadow-[0_22px_65px_rgba(126,57,79,0.08)] backdrop-blur transition duration-300 hover:-translate-y-1.5 hover:border-[#e54888]/45 hover:bg-white hover:shadow-[0_30px_78px_rgba(126,57,79,0.15)]']) }}>
    <div class="grid size-12 place-items-center rounded-full border border-white bg-[linear-gradient(145deg,#fff,#fff0f6)] text-[#c21863] shadow-[inset_0_0_0_1px_rgba(229,72,136,0.15),0_12px_28px_rgba(194,24,99,0.1)] transition duration-300 group-hover:scale-105 group-hover:text-[#e54888] group-hover:shadow-[inset_0_0_0_1px_rgba(229,72,136,0.24),0_16px_34px_rgba(194,24,99,0.16)]">
        @switch($icon)
            @case('eye')
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                @break
            @case('glasses')
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="7" cy="15" r="4"></circle><circle cx="17" cy="15" r="4"></circle><path d="M11 15h2M3 15l2-7M21 15l-2-7"></path></svg>
                @break
            @case('sun')
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path></svg>
                @break
            @case('contact')
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 12c2.2-4 5-6 8-6s5.8 2 8 6c-2.2 4-5 6-8 6s-5.8-2-8-6Z"></path><path d="M9 12a3 3 0 0 0 6 0"></path></svg>
                @break
            @case('heart')
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z"></path></svg>
                @break
            @default
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2l1.7 6.3L20 10l-6.3 1.7L12 18l-1.7-6.3L4 10l6.3-1.7L12 2Z"></path></svg>
        @endswitch
    </div>
    <h3 class="mt-6 text-xl font-semibold text-[#26191c]">{{ $title }}</h3>
    @if ($text)
        <p class="mt-3 text-sm leading-6 text-[#67545b]">{{ $text }}</p>
    @endif
</article>
