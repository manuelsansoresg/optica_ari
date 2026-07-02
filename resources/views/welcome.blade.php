@php
    $generalMessage = 'Hola Ópticas Ari, vi su sitio web y me gustaría recibir información.';
    $promoMessage = 'Hola Ópticas Ari, vi la promoción de julio del segundo par con 50% de descuento. ¿Podrían darme más información?';
    $whatsapp = fn (string $message) => 'https://wa.me/529999022780?text='.rawurlencode($message);

    $heroBenefits = [
        ['title' => 'Diagnóstico profesional', 'icon' => 'eye'],
        ['title' => 'Lentes graduados', 'icon' => 'glasses'],
        ['title' => 'Lentes solares', 'icon' => 'sun'],
        ['title' => 'Lentes de contacto', 'icon' => 'contact'],
        ['title' => 'Salud visual integral', 'icon' => 'heart'],
    ];

    $benefits = [
        ['title' => 'Diagnóstico profesional', 'icon' => 'eye'],
        ['title' => 'Lentes graduados', 'icon' => 'glasses'],
        ['title' => 'Lentes de contacto', 'icon' => 'contact'],
        ['title' => 'Lentes de sol', 'icon' => 'sun'],
        ['title' => 'Salud visual integral', 'icon' => 'heart'],
    ];

    $services = [
        ['title' => 'Examen de la vista', 'text' => 'Revisión clara para conocer tus necesidades visuales.', 'icon' => 'eye'],
        ['title' => 'Diagnóstico profesional', 'text' => 'Atención personalizada para elegir la mejor solución.', 'icon' => 'sparkle'],
        ['title' => 'Lentes graduados', 'text' => 'Armazones y graduación pensados para tu día a día.', 'icon' => 'glasses'],
        ['title' => 'Lentes de contacto', 'text' => 'Opciones prácticas para comodidad y estilo de vida.', 'icon' => 'contact'],
        ['title' => 'Lentes solares', 'text' => 'Protección visual con una imagen moderna y elegante.', 'icon' => 'sun'],
        ['title' => 'Salud visual integral', 'text' => 'Acompañamiento cercano para cuidar cómo ves y cómo te sientes.', 'icon' => 'heart'],
    ];

    $testimonials = [
        'Excelente atención y mucha variedad de armazones. Me ayudaron a elegir los lentes ideales para mi rostro.',
        'Me explicaron todo con paciencia y encontré unos lentes cómodos, bonitos y a buen precio.',
        'El trato fue claro, amable y profesional. Salí con la confianza de haber elegido bien.',
    ];

@endphp

<x-layouts.landing>
    <main class="overflow-hidden">
        <section id="inicio" class="hero-stage relative min-h-[900px] overflow-hidden bg-[#fff7fa] sm:min-h-[920px] lg:min-h-screen">
            <picture class="absolute inset-0">
                <source media="(max-width: 767px)" srcset="{{ asset('images/hero-movil.png') }}">
                <img src="{{ asset('images/hero.png') }}" alt="Campaña editorial de Ópticas Ari con modelo usando lentes" class="hero-image h-full w-full object-cover object-[68%_center] sm:object-[64%_center] lg:object-[54%_center] xl:object-center">
            </picture>
            <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(255,248,250,0.52)_0%,rgba(255,248,250,0.28)_34%,rgba(255,248,250,0.04)_62%,rgba(255,248,250,0)_100%)]"></div>
            <div class="absolute inset-x-0 bottom-0 top-[24%] bg-[linear-gradient(180deg,rgba(255,248,250,0)_0%,rgba(255,248,250,0.82)_34%,rgba(255,240,246,0.94)_78%,rgba(255,240,246,0.72)_100%)] md:hidden"></div>
            <div class="lens-reflection pointer-events-none absolute inset-0 bg-[linear-gradient(112deg,transparent_0%,rgba(255,255,255,0.05)_36%,rgba(255,255,255,0.56)_48%,transparent_60%)]"></div>

            <header class="absolute left-0 right-0 top-0 z-30" x-data="{ mobileMenuOpen: false }">
                <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-3 px-4 py-4 sm:px-8 lg:px-10">
                    <a href="#inicio" class="block shrink-0" aria-label="Ópticas Ari inicio">
                        <img src="{{ asset('images/logo ari.png') }}" alt="Logo de Ópticas Ari" class="h-14 w-28 object-contain sm:h-16 sm:w-32 lg:h-20 lg:w-40">
                    </a>

                    <nav class="hidden items-center gap-6 rounded-full border border-white/70 bg-white/62 px-6 py-3 text-[0.68rem] font-bold uppercase tracking-[0.16em] text-[#3a252b] shadow-[0_12px_34px_rgba(82,38,49,0.1)] backdrop-blur-xl lg:flex" aria-label="Secciones principales">
                        <a class="transition hover:text-[#c21863]" href="#beneficios">Beneficios</a>
                        <a class="transition hover:text-[#c21863]" href="#promocion">Promoción</a>
                        <a class="transition hover:text-[#c21863]" href="#servicios">Servicios</a>
                        <a class="transition hover:text-[#c21863]" href="#catalogo">Catálogo</a>
                        <a class="transition hover:text-[#c21863]" href="#visitanos">Ubicación</a>
                    </nav>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <a href="{{ $whatsapp($generalMessage) }}" target="_blank" rel="noopener" class="rounded-full border border-[#d6a548] bg-white/82 px-4 py-3 text-[0.68rem] font-bold uppercase tracking-[0.14em] text-[#21181b] shadow-[0_12px_32px_rgba(98,54,45,0.14)] backdrop-blur-xl transition duration-300 hover:-translate-y-0.5 hover:bg-white sm:px-6 sm:text-xs">
                            Agendar
                        </a>
                        <button
                            type="button"
                            class="grid size-11 place-items-center rounded-full border border-white/70 bg-white/82 text-[#3a252b] shadow-[0_12px_32px_rgba(98,54,45,0.12)] backdrop-blur-xl transition hover:bg-white lg:hidden"
                            aria-label="Abrir menú"
                            :aria-expanded="mobileMenuOpen.toString()"
                            @click="mobileMenuOpen = ! mobileMenuOpen"
                        >
                            <svg x-show="! mobileMenuOpen" aria-hidden="true" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
                            <svg x-cloak x-show="mobileMenuOpen" aria-hidden="true" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"></path></svg>
                        </button>
                    </div>
                </div>

                <div
                    x-cloak
                    x-show="mobileMenuOpen"
                    x-transition.opacity.duration.180ms
                    class="mx-4 rounded-2xl border border-white/70 bg-[#fff8fa]/88 p-3 shadow-[0_20px_55px_rgba(82,38,49,0.16)] backdrop-blur-xl sm:mx-8 lg:hidden"
                    @click.outside="mobileMenuOpen = false"
                >
                    <nav class="grid gap-1 text-xs font-bold uppercase tracking-[0.18em] text-[#3a252b]" aria-label="Menú móvil">
                        <a class="rounded-xl px-4 py-3 transition hover:bg-white/70 hover:text-[#c21863]" href="#beneficios" @click="mobileMenuOpen = false">Beneficios</a>
                        <a class="rounded-xl px-4 py-3 transition hover:bg-white/70 hover:text-[#c21863]" href="#promocion" @click="mobileMenuOpen = false">Promoción</a>
                        <a class="rounded-xl px-4 py-3 transition hover:bg-white/70 hover:text-[#c21863]" href="#servicios" @click="mobileMenuOpen = false">Servicios</a>
                        <a class="rounded-xl px-4 py-3 transition hover:bg-white/70 hover:text-[#c21863]" href="#catalogo" @click="mobileMenuOpen = false">Catálogo</a>
                        <a class="rounded-xl px-4 py-3 transition hover:bg-white/70 hover:text-[#c21863]" href="#visitanos" @click="mobileMenuOpen = false">Ubicación</a>
                    </nav>
                </div>
            </header>

            <div class="relative z-10 mx-auto flex min-h-[900px] max-w-[1440px] items-end px-4 pb-8 pt-28 sm:min-h-[920px] sm:px-8 lg:min-h-screen lg:px-10 lg:pb-5">
                <div class="w-full">
                    <div class="hero-copy-panel mx-auto max-w-[620px] rounded-[1.75rem] bg-white/18 px-3 py-5 text-center backdrop-blur-[1px] md:ml-[7%] md:mr-0 md:translate-y-1 md:bg-transparent md:p-0 md:backdrop-blur-0">
                        <h1 class="hero-title font-serif text-[2.72rem] font-semibold uppercase leading-[0.98] text-[#3b1722] drop-shadow-[0_2px_0_rgba(255,255,255,0.55)] min-[390px]:text-[3rem] sm:text-[4rem] md:text-[4.8rem] lg:text-[6.1rem] xl:text-[6.7rem]">
                            <span>VER BIEN</span>
                            <span class="mt-2 font-sans text-[0.42em] font-normal tracking-[0.22em] text-[#111111] sm:tracking-[0.3em] lg:tracking-[0.32em]">TAMBIÉN ES</span>
                            <span class="text-[#c21863]">VERTE BIEN.</span>
                        </h1>
                        <div class="hero-divider mt-5 flex items-center justify-center gap-4 text-[#b9822d] sm:mt-7">
                            <span class="h-px w-24 bg-gradient-to-r from-transparent via-[#d4a158] to-[#d4a158] sm:w-36"></span>
                            <span class="text-lg">♥</span>
                            <span class="h-px w-24 bg-gradient-to-l from-transparent via-[#d4a158] to-[#d4a158] sm:w-36"></span>
                        </div>
                        <p class="hero-copy mx-auto mt-5 max-w-[520px] text-[0.94rem] leading-7 text-[#35282c] sm:mt-7 sm:text-base sm:leading-8">
                            En Ópticas Ari cuidamos tu salud visual con <strong>diagnóstico profesional, atención personalizada</strong> y lentes para cada estilo de vida.
                        </p>
                        <div class="hero-actions mt-7 flex flex-col justify-center gap-3 sm:mt-9 sm:flex-row sm:gap-4">
                            <a href="{{ $whatsapp($generalMessage) }}" target="_blank" rel="noopener" class="inline-flex min-h-14 w-full items-center justify-center gap-3 rounded-lg bg-[#cf1f69] px-7 text-sm font-bold uppercase tracking-[0.08em] text-white shadow-[0_18px_38px_rgba(207,31,105,0.34)] transition duration-300 hover:-translate-y-1 hover:bg-[#b91558] hover:shadow-[0_22px_46px_rgba(207,31,105,0.42)] sm:w-auto">
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="currentColor"><path d="M19.05 4.91A9.82 9.82 0 0 0 12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.91-4.45 9.91-9.91a9.86 9.86 0 0 0-2.91-7.01Zm-7 15.24h-.01a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.11.82.83-3.03-.2-.31a8.17 8.17 0 0 1-1.25-4.4c0-4.53 3.69-8.22 8.23-8.22a8.18 8.18 0 0 1 5.81 2.41 8.16 8.16 0 0 1 2.41 5.82c0 4.54-3.69 8.23-8.23 8.23Z"></path></svg>
                                Agendar por WhatsApp
                            </a>
                            <a href="#promocion" class="inline-flex min-h-14 w-full items-center justify-center gap-3 rounded-lg border border-[#d6a548] bg-white/70 px-7 text-sm font-bold uppercase tracking-[0.08em] text-[#c21863] shadow-[0_14px_32px_rgba(91,42,52,0.12)] backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-[0_18px_40px_rgba(91,42,52,0.16)] sm:w-auto">
                                Ver promoción
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="hero-badges relative z-20 mx-auto mt-6 grid max-w-[980px] grid-cols-2 gap-2 rounded-2xl border border-white/70 bg-white/76 p-2 shadow-[0_22px_58px_rgba(77,36,48,0.14)] backdrop-blur-md sm:mt-8 sm:grid-cols-3 lg:mt-9 lg:grid-cols-5 lg:gap-0 lg:overflow-hidden lg:p-0">
                        @foreach ($heroBenefits as $benefit)
                            <div class="flex min-h-[74px] items-center justify-start gap-2 rounded-xl bg-white/34 px-3 py-3 last:col-span-2 sm:last:col-span-1 lg:min-h-0 lg:justify-center lg:gap-3 lg:rounded-none lg:border-r lg:border-[#d8adba]/60 lg:bg-transparent lg:px-4 lg:py-4 lg:last:col-span-1 lg:last:border-r-0">
                                <span class="grid size-9 shrink-0 place-items-center rounded-full border border-[#e54888] text-[#e54888] lg:size-11">
                                    @switch($benefit['icon'])
                                        @case('eye')
                                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                            @break
                                        @case('glasses')
                                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="7" cy="15" r="4"></circle><circle cx="17" cy="15" r="4"></circle><path d="M11 15h2M3 15l2-7M21 15l-2-7"></path></svg>
                                            @break
                                        @case('sun')
                                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="3"></circle><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6 7 7M17 17l1.4 1.4M18.4 5.6 17 7M7 17l-1.4 1.4"></path></svg>
                                            @break
                                        @case('contact')
                                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M20 4C12 6 7 11 4 20c9-3 14-8 16-16Z"></path><path d="M9 15c1.6.4 3.7-1 5-3"></path></svg>
                                            @break
                                        @default
                                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z"></path></svg>
                                    @endswitch
                                </span>
                                <span class="text-[0.72rem] font-black uppercase leading-tight text-[#151112] min-[390px]:text-[0.78rem] lg:text-[0.92rem]">{{ $benefit['title'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="beneficios" class="relative overflow-hidden bg-[#fff7fa] px-5 py-20 sm:px-8 lg:px-10 lg:py-28">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_18%_0%,rgba(229,72,136,0.08),transparent_34%),radial-gradient(circle_at_86%_4%,rgba(214,165,72,0.08),transparent_28%),linear-gradient(180deg,rgba(255,247,250,0.96)_0%,rgba(255,247,250,1)_44%,rgba(255,240,246,0.82)_100%)]"></div>
            <div class="relative mx-auto max-w-7xl">
                <div class="max-w-4xl">
                    <p class="reveal-copy text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Beneficios</p>
                    <h2 class="reveal-title mt-4 max-w-4xl text-4xl font-semibold uppercase leading-[0.98] text-[#241719] sm:text-5xl lg:text-[3.6rem]">
                        Claridad que se nota<br>
                        desde el <span class="text-[#c21863]">primer momento.</span>
                    </h2>
                    <p class="reveal-copy mt-6 max-w-2xl text-base leading-8 text-[#6b5960] sm:text-lg">
                        Te ayudamos a encontrar los lentes ideales para tu visión, tu rostro y tu estilo, con atención personalizada desde el primer diagnóstico.
                    </p>
                </div>

                <div class="mt-12 grid gap-5 sm:grid-cols-2 xl:grid-cols-5">
                    @foreach ($benefits as $benefit)
                        <article class="reveal-card group rounded-lg border border-[#f0c8d6] bg-white/78 p-6 shadow-[0_22px_70px_rgba(126,57,79,0.09)] backdrop-blur transition duration-300 hover:-translate-y-1.5 hover:border-[#e7a8be] hover:bg-white hover:shadow-[0_30px_85px_rgba(126,57,79,0.16)]">
                            <div class="grid size-14 place-items-center rounded-full border border-white bg-[linear-gradient(145deg,#fff,#fff0f6)] text-[#c21863] shadow-[inset_0_0_0_1px_rgba(229,72,136,0.16),0_14px_32px_rgba(194,24,99,0.12)] transition duration-300 group-hover:scale-105 group-hover:shadow-[inset_0_0_0_1px_rgba(229,72,136,0.24),0_18px_38px_rgba(194,24,99,0.17)]">
                                @switch($benefit['icon'])
                                    @case('eye')
                                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        @break
                                    @case('glasses')
                                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="7" cy="15" r="4"></circle><circle cx="17" cy="15" r="4"></circle><path d="M11 15h2M3 15l2-7M21 15l-2-7"></path></svg>
                                        @break
                                    @case('sun')
                                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path></svg>
                                        @break
                                    @case('contact')
                                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 12c2.2-4 5-6 8-6s5.8 2 8 6c-2.2 4-5 6-8 6s-5.8-2-8-6Z"></path><path d="M9 12a3 3 0 0 0 6 0"></path></svg>
                                        @break
                                    @default
                                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z"></path></svg>
                                @endswitch
                            </div>
                            <h3 class="mt-7 text-xl font-semibold leading-snug text-[#26191c]">{{ $benefit['title'] }}</h3>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="promocion" class="relative bg-[#fff8fa] px-5 py-20 sm:px-8 lg:px-10 lg:py-28">
            <div class="promo-card reveal-card relative mx-auto grid max-w-7xl overflow-hidden rounded-lg border border-[#efcf98] bg-white shadow-[0_35px_110px_rgba(126,57,79,0.15)] lg:grid-cols-[0.95fr_1.05fr]">
                <div class="relative z-10 grid gap-7 p-7 sm:p-10 lg:block lg:p-14">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.32em] text-[#b56b82]">Promoción de julio · Por tiempo limitado</p>
                        <h2 class="mt-5 text-4xl font-semibold uppercase leading-[0.94] text-[#241719] sm:text-6xl">
                            LLEVA TU SEGUNDO PAR<br>
                            CON <span class="font-black text-[#c21863]">50%</span> DE DESCUENTO.
                        </h2>
                    </div>

                    <div class="relative order-2 min-h-[280px] overflow-hidden rounded-lg bg-[radial-gradient(circle_at_70%_20%,rgba(235,196,118,0.42),transparent_34%),linear-gradient(135deg,#fff0f6,#ffffff)] lg:hidden">
                        <div class="promo-shine absolute inset-0"></div>
                        <div class="absolute right-4 top-5 text-[5.8rem] font-black leading-none text-[#b76c83]/12">50%</div>
                        <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=1100&q=85" alt="Lentes solares para promoción de julio en Ópticas Ari" class="absolute bottom-5 right-0 w-[82%] rounded-l-lg object-cover shadow-[0_20px_58px_rgba(35,24,28,0.16)]">
                        <img src="https://images.unsplash.com/photo-1574258495973-f010dfbb5371?auto=format&fit=crop&w=900&q=85" alt="Lentes graduados para promoción de julio en Ópticas Ari" class="absolute bottom-20 left-4 w-[52%] rounded-lg object-cover shadow-[0_20px_52px_rgba(35,24,28,0.14)]">
                    </div>

                    <div class="order-3 lg:mt-7">
                        <p class="max-w-xl text-lg leading-8 text-[#5f5056]">Compra un par de lentes graduados o un lente de sol y obtén el segundo con 50% de descuento.</p>
                        <p class="mt-5 max-w-xl text-sm leading-6 text-[#8a747b]">El descuento aplica al producto de menor valor. No acumulable con otras promociones.</p>
                        <x-landing.button href="{{ $whatsapp($promoMessage) }}" target="_blank" rel="noopener" class="mt-8 w-full shadow-[0_18px_42px_rgba(35,24,28,0.18)] transition duration-300 hover:-translate-y-1 hover:bg-[#2c2023] hover:shadow-[0_24px_54px_rgba(35,24,28,0.24)] sm:w-auto">Solicitar promoción por WhatsApp</x-landing.button>
                    </div>
                </div>
                <div class="relative hidden min-h-[360px] bg-[radial-gradient(circle_at_70%_20%,rgba(235,196,118,0.55),transparent_34%),linear-gradient(135deg,#fff0f6,#ffffff)] lg:block">
                    <div class="promo-shine absolute inset-0"></div>
                    <div class="absolute right-5 top-6 text-[7rem] font-black leading-none text-[#b76c83]/15 sm:text-[10rem] lg:text-[12rem]">50%</div>
                    <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=1100&q=85" alt="Lentes solares para promoción de julio en Ópticas Ari" class="absolute bottom-8 right-0 w-[78%] rounded-l-lg object-cover shadow-[0_25px_80px_rgba(35,24,28,0.18)]">
                    <img src="https://images.unsplash.com/photo-1574258495973-f010dfbb5371?auto=format&fit=crop&w=900&q=85" alt="Lentes graduados para promoción de julio en Ópticas Ari" class="absolute bottom-24 left-6 w-[48%] rounded-lg object-cover shadow-[0_25px_75px_rgba(35,24,28,0.16)]">
                </div>
            </div>
        </section>

        <section id="servicios" class="bg-[linear-gradient(180deg,#fff7fa_0%,#ffffff_48%,#fff4f8_100%)] px-5 py-20 sm:px-8 lg:px-10 lg:py-28">
            <div class="mx-auto max-w-7xl">
                <div class="max-w-4xl">
                    <p class="reveal-copy text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Servicios</p>
                    <h2 class="reveal-title mt-4 text-4xl font-semibold uppercase leading-[0.98] text-[#241719] sm:text-5xl lg:text-[3.6rem]">
                        Soluciones para cada<br>
                        <span class="text-[#c21863]">forma de ver.</span>
                    </h2>
                </div>
                <div class="mx-auto mt-12 grid max-w-7xl gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        <x-landing.icon-card :title="$service['title']" :text="$service['text']" :icon="$service['icon']" />
                    @endforeach
                </div>
            </div>
        </section>

        <section
            id="catalogo"
            class="relative overflow-hidden bg-[linear-gradient(180deg,#fff7fa_0%,#ffffff_42%,#fff2f7_100%)] px-5 py-20 text-[#241719] sm:px-8 lg:px-10 lg:py-28"
            x-data="catalogGallery({ endpoint: @js(route('catalog.products.data')), generalWhatsappUrl: @js($whatsapp($generalMessage)) })"
            @keydown.escape.window="closeProduct()"
        >
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_14%_12%,rgba(226,139,173,0.2),transparent_28%),radial-gradient(circle_at_86%_2%,rgba(224,181,97,0.18),transparent_24%)]"></div>
            <div class="relative mx-auto max-w-7xl">
                <div class="reveal-card mx-auto max-w-3xl text-center">
                    <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Modelos disponibles</p>
                    <h2 class="mt-4 text-4xl font-semibold leading-[0.98] text-[#241719] sm:text-5xl lg:text-[3.8rem]">
                        Catálogo <span class="text-[#c21863]">visual</span>
                    </h2>
                    <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-[#6f5a62] sm:text-lg">
                        Explora modelos disponibles y pregunta por tu favorito por WhatsApp.
                    </p>
                </div>

                <div class="reveal-card mt-10 flex gap-3 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" aria-label="Filtros de catálogo">
                    <button
                        type="button"
                        class="shrink-0 rounded-full border px-5 py-3 text-xs font-bold uppercase tracking-[0.14em] transition focus:outline-none focus:ring-2 focus:ring-[#c21863]/35"
                        :class="activeCategory === '' ? 'border-[#c21863] bg-[#c21863] text-white shadow-[0_16px_34px_rgba(194,24,99,0.22)]' : 'border-[#f0c8d6] bg-white/78 text-[#6f5a62] hover:border-[#c21863] hover:text-[#c21863]'"
                        @click="setCategory('')"
                    >
                        Todos
                    </button>
                    <template x-for="category in categories" :key="category.slug">
                        <button
                            type="button"
                            class="shrink-0 rounded-full border px-5 py-3 text-xs font-bold uppercase tracking-[0.14em] transition focus:outline-none focus:ring-2 focus:ring-[#c21863]/35"
                            :class="activeCategory === category.slug ? 'border-[#c21863] bg-[#c21863] text-white shadow-[0_16px_34px_rgba(194,24,99,0.22)]' : 'border-[#f0c8d6] bg-white/78 text-[#6f5a62] hover:border-[#c21863] hover:text-[#c21863]'"
                            @click="setCategory(category.slug)"
                            x-text="category.name"
                        ></button>
                    </template>
                </div>

                <div x-show="loading" class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <template x-for="index in 8" :key="index">
                        <article class="min-h-[410px] animate-pulse rounded-lg border border-[#f0c8d6] bg-white/78 p-3 shadow-[0_20px_55px_rgba(126,57,79,0.08)]">
                            <div class="h-64 rounded-md bg-[#fff0f6]"></div>
                            <div class="mt-5 h-4 w-24 rounded-full bg-[#f6dbe5]"></div>
                            <div class="mt-4 h-6 w-3/4 rounded-full bg-[#f2c9d8]"></div>
                            <div class="mt-5 h-11 rounded-full bg-[#f6dbe5]"></div>
                        </article>
                    </template>
                </div>

                <div x-show="error && !loading" x-cloak class="reveal-card mt-10 rounded-lg border border-[#f0c8d6] bg-white/86 p-8 text-center shadow-[0_22px_65px_rgba(126,57,79,0.08)]">
                    <p class="text-xl font-semibold">No pudimos cargar el catálogo.</p>
                    <button type="button" class="mt-6 rounded-full bg-[#241719] px-6 py-3 text-sm font-bold uppercase tracking-[0.14em] text-white transition hover:-translate-y-0.5 hover:bg-[#8d3759]" @click="fetchProducts(1, false)">
                        Intentar de nuevo
                    </button>
                </div>

                <div x-show="!loading && !error && !hasProducts && activeCategory === ''" x-cloak class="reveal-card mt-10 rounded-lg border border-[#f0c8d6] bg-white/86 p-8 text-center shadow-[0_22px_65px_rgba(126,57,79,0.08)]">
                    <p class="text-xl font-semibold">Pronto agregaremos nuevos modelos al catálogo.</p>
                    <a :href="generalWhatsappUrl" target="_blank" rel="noopener" class="mt-6 inline-flex rounded-full bg-[#241719] px-6 py-3 text-sm font-bold uppercase tracking-[0.14em] text-white transition hover:-translate-y-0.5 hover:bg-[#8d3759]">
                        Consultar por WhatsApp
                    </a>
                </div>

                <div x-show="!loading && !error && !hasProducts && activeCategory !== ''" x-cloak class="reveal-card mt-10 rounded-lg border border-[#f0c8d6] bg-white/86 p-8 text-center shadow-[0_22px_65px_rgba(126,57,79,0.08)]">
                    <p class="text-xl font-semibold">No encontramos modelos en esta categoría por ahora.</p>
                    <button type="button" class="mt-6 rounded-full border border-[#c21863] bg-white px-6 py-3 text-sm font-bold uppercase tracking-[0.14em] text-[#c21863] transition hover:-translate-y-0.5 hover:bg-[#fff0f6]" @click="setCategory('')">
                        Ver todos
                    </button>
                </div>

                <div x-show="!loading && !error && hasProducts" x-cloak class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <template x-for="product in products" :key="product.id">
                        <article class="catalog-product-card group overflow-hidden rounded-lg border border-[#f0c8d6] bg-white/86 p-3 shadow-[0_20px_55px_rgba(126,57,79,0.08)] transition duration-300 hover:-translate-y-1 hover:border-[#e79ab5] hover:shadow-[0_28px_80px_rgba(126,57,79,0.16)]">
                            <button type="button" class="block w-full text-left" @click="openProduct(product)" :aria-label="`Ver detalles de ${product.title}`">
                                <span class="relative block overflow-hidden rounded-md bg-[#fff0f6]">
                                    <img :src="product.main_image" :alt="product.main_image_alt || product.title" loading="lazy" class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-105">
                                    <span class="absolute inset-0 bg-gradient-to-t from-[#241719]/62 via-[#241719]/5 to-transparent opacity-70 transition group-hover:opacity-90"></span>
                                    <span x-show="product.badge" x-text="product.badge" class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-bold uppercase tracking-[0.12em] text-[#c21863] shadow-sm"></span>
                                    <span class="absolute bottom-3 right-3 hidden rounded-full bg-white px-4 py-2 text-xs font-bold uppercase tracking-[0.12em] text-[#241719] shadow-[0_14px_30px_rgba(35,24,28,0.2)] transition group-hover:inline-flex md:inline-flex md:opacity-0 md:group-hover:opacity-100">
                                        Ver detalles
                                    </span>
                                </span>
                            </button>
                            <div class="grid gap-3 px-1 pb-1 pt-5">
                                <div>
                                    <p x-show="product.category" x-text="product.category" class="text-xs font-bold uppercase tracking-[0.16em] text-[#b56b82]"></p>
                                    <h3 class="mt-2 text-xl font-semibold leading-tight text-[#241719]" x-text="product.title"></h3>
                                    <p x-show="product.description" x-text="product.description" class="mt-3 line-clamp-2 text-sm leading-6 text-[#6f5a62]"></p>
                                    <p class="mt-3 text-sm font-semibold text-[#8d3759]" x-text="product.price || 'Consultar precio'"></p>
                                </div>
                                <a :href="product.whatsapp_url" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center justify-center rounded-full bg-[#241719] px-5 text-xs font-bold uppercase tracking-[0.12em] text-white transition hover:-translate-y-0.5 hover:bg-[#8d3759]" :aria-label="`Preguntar por WhatsApp por ${product.title}`">
                                    Preguntar por WhatsApp
                                </a>
                            </div>
                        </article>
                    </template>
                </div>

                <div x-show="canLoadMore" x-cloak class="mt-10 flex justify-center pb-12">
                    <button type="button" class="rounded-full border border-[#f0c8d6] bg-white px-7 py-4 text-sm font-bold uppercase tracking-[0.14em] text-[#8d3759] shadow-[0_16px_34px_rgba(126,57,79,0.08)] transition hover:-translate-y-0.5 hover:border-[#c21863] hover:bg-[#fff0f6]" @click="loadMore()">
                        <span x-show="!loadingMore">Ver más modelos</span>
                        <span x-show="loadingMore">Cargando...</span>
                    </button>
                </div>

                <div
                    x-show="selectedProduct"
                    x-cloak
                    x-transition.opacity.duration.200ms
                    class="fixed inset-0 z-50 grid place-items-center bg-[#241719]/70 p-4 backdrop-blur-md"
                    role="dialog"
                    aria-modal="true"
                    @click.self="closeProduct()"
                >
                    <div class="max-h-[92vh] w-full max-w-5xl overflow-y-auto rounded-lg bg-[#fff8fa] shadow-[0_40px_120px_rgba(0,0,0,0.28)]">
                        <div class="grid gap-0 lg:grid-cols-[1.08fr_0.92fr]">
                            <div class="bg-white p-3 sm:p-4">
                                <img :src="selectedImage || selectedProduct?.main_image" :alt="selectedProduct?.main_image_alt || selectedProduct?.title" class="max-h-[68vh] w-full rounded-md object-cover lg:h-full lg:min-h-[560px]">
                                <div x-show="selectedProduct?.images?.length > 1" class="mt-3 flex gap-2 overflow-x-auto pb-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                                    <template x-for="image in selectedProduct?.images || []" :key="image.url">
                                        <button type="button" class="size-16 shrink-0 overflow-hidden rounded-md border border-[#f0c8d6] bg-white focus:outline-none focus:ring-2 focus:ring-[#c21863]/35" @click="selectedImage = image.url">
                                            <img :src="image.url" :alt="image.alt || selectedProduct.title" class="h-full w-full object-cover">
                                        </button>
                                    </template>
                                </div>
                            </div>
                            <div class="relative grid content-between gap-8 p-6 sm:p-8">
                                <button type="button" class="absolute right-4 top-4 grid size-10 place-items-center rounded-full bg-white text-[#241719] shadow-sm transition hover:bg-[#fff0f6]" aria-label="Cerrar vista rápida" @click="closeProduct()">
                                    <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 6l12 12M18 6 6 18"></path></svg>
                                </button>
                                <div class="pr-10">
                                    <div class="flex flex-wrap gap-2">
                                        <span x-show="selectedProduct?.badge" x-text="selectedProduct?.badge" class="rounded-full bg-white px-3 py-1 text-xs font-bold uppercase tracking-[0.12em] text-[#c21863]"></span>
                                        <span x-show="selectedProduct?.category" x-text="selectedProduct?.category" class="rounded-full bg-[#fff0f6] px-3 py-1 text-xs font-bold uppercase tracking-[0.12em] text-[#8d3759]"></span>
                                    </div>
                                    <h3 class="mt-5 text-3xl font-semibold leading-tight text-[#241719] sm:text-4xl" x-text="selectedProduct?.title"></h3>
                                    <p x-show="selectedProduct?.description" x-text="selectedProduct?.description" class="mt-5 text-base leading-8 text-[#6f5a62]"></p>
                                    <p class="mt-5 text-lg font-semibold text-[#8d3759]" x-text="selectedProduct?.price || 'Consultar precio'"></p>
                                </div>
                                <a :href="selectedProduct?.whatsapp_url" target="_blank" rel="noopener" class="inline-flex min-h-14 items-center justify-center rounded-full bg-[#241719] px-7 text-sm font-bold uppercase tracking-[0.12em] text-white transition hover:-translate-y-0.5 hover:bg-[#8d3759]">
                                    Consultar por WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="visitanos" class="relative overflow-hidden bg-[linear-gradient(180deg,#fff8fa_0%,#ffffff_46%,#fff3f8_100%)] px-5 py-20 sm:px-8 lg:px-10 lg:py-28" x-data="locationSection">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_16%_18%,rgba(226,139,173,0.18),transparent_30%),radial-gradient(circle_at_84%_18%,rgba(224,181,97,0.16),transparent_26%)]"></div>
            <div class="relative mx-auto grid max-w-7xl items-center gap-8 lg:grid-cols-[0.92fr_1.08fr] lg:gap-12">
                <div class="reveal-card">
                    <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Ubicación</p>
                    <h2 class="mt-4 text-4xl font-semibold leading-[0.98] text-[#241719] sm:text-5xl lg:text-[3.8rem]">
                        Visítanos en<br>
                        <span class="text-[#c21863]">Kanasín</span>
                    </h2>
                    <p class="mt-6 max-w-xl text-base leading-8 text-[#6f5a62] sm:text-lg">
                        Estamos listos para ayudarte a encontrar claridad, comodidad y estilo en tus próximos lentes.
                    </p>

                    <div class="mt-8 rounded-lg border border-[#f0c8d6] bg-white/84 p-5 shadow-[0_22px_65px_rgba(126,57,79,0.08)] backdrop-blur sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold" :class="isOpen ? 'bg-emerald-50 text-emerald-700' : 'bg-[#fff0f5] text-[#a94869]'">
                                <span class="size-2 rounded-full" :class="isOpen ? 'bg-emerald-500' : 'bg-[#a94869]'"></span>
                                <span x-text="isOpen ? 'Abierto ahora' : 'Cerrado ahora'">Consultando horario</span>
                            </span>
                            <span class="text-sm text-[#806a72]" x-text="currentTime"></span>
                        </div>
                        <dl class="mt-6 grid gap-4 text-[#2a1c20]">
                            <div class="flex justify-between gap-5 border-b border-[#f1dce4] pb-4"><dt>Lunes a Viernes</dt><dd class="text-right font-semibold">9:30 AM - 7:30 PM</dd></div>
                            <div class="flex justify-between gap-5 border-b border-[#f1dce4] pb-4"><dt>Sábado</dt><dd class="text-right font-semibold">10:00 AM - 5:00 PM</dd></div>
                            <div class="flex justify-between gap-5 border-b border-[#f1dce4] pb-4"><dt>Domingo</dt><dd class="text-right font-semibold">10:00 AM - 3:00 PM</dd></div>
                        </dl>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <a href="tel:9999022780" class="rounded-lg border border-[#f0c8d6] bg-white/74 p-4 text-sm text-[#6b5960] transition hover:-translate-y-0.5 hover:border-[#e79ab5] hover:bg-white">
                            <span class="block text-xs font-bold uppercase tracking-[0.14em] text-[#b56b82]">Teléfono</span>
                            <span class="mt-2 block font-semibold text-[#241719]">999 902 2780</span>
                        </a>
                        <a :href="googleMapsUrl" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-[#f0c8d6] bg-white/74 p-4 text-sm text-[#6b5960] transition hover:-translate-y-0.5 hover:border-[#e79ab5] hover:bg-white">
                            <span class="block text-xs font-bold uppercase tracking-[0.14em] text-[#b56b82]">Ubicación</span>
                            <span class="mt-2 block font-semibold text-[#241719]">Kanasín, Yucatán</span>
                        </a>
                        <a href="mailto:opticasari11@gmail.com" class="rounded-lg border border-[#f0c8d6] bg-white/74 p-4 text-sm text-[#6b5960] transition hover:-translate-y-0.5 hover:border-[#e79ab5] hover:bg-white sm:col-span-2">
                            <span class="block text-xs font-bold uppercase tracking-[0.14em] text-[#b56b82]">Email</span>
                            <span class="mt-2 block font-semibold text-[#241719]">opticasari11@gmail.com</span>
                        </a>
                    </div>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a :href="googleMapsUrl" target="_blank" rel="noopener noreferrer" aria-label="Cómo llegar a Ópticas Ari en Google Maps" class="inline-flex min-h-14 items-center justify-center gap-3 rounded-full border border-[#e7c783] bg-white/86 px-7 text-sm font-bold uppercase tracking-[0.14em] text-[#8d3759] shadow-[0_16px_34px_rgba(126,57,79,0.08)] transition hover:-translate-y-0.5 hover:border-[#d6a548] hover:bg-[#fff7fa] hover:text-[#c21863]">
                            Cómo llegar
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
                        </a>
                        <a :href="whatsappUrl" target="_blank" rel="noopener noreferrer" aria-label="Agendar cita por WhatsApp con Ópticas Ari" class="inline-flex min-h-14 items-center justify-center gap-3 rounded-full bg-[#c21863] px-7 text-sm font-bold uppercase tracking-[0.14em] text-white shadow-[0_18px_42px_rgba(194,24,99,0.24)] transition hover:-translate-y-0.5 hover:bg-[#a91554] hover:shadow-[0_22px_50px_rgba(194,24,99,0.32)]">
                            WhatsApp
                            <span class="grid size-7 place-items-center rounded-full bg-white/20">
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>
                            </span>
                        </a>
                    </div>
                </div>

                <div class="reveal-card rounded-[1.25rem] border border-[#efd6be] bg-white/78 p-3 shadow-[0_30px_90px_rgba(126,57,79,0.14)] transition hover:-translate-y-1 hover:shadow-[0_36px_110px_rgba(126,57,79,0.18)] sm:p-4">
                    <div class="relative overflow-hidden rounded-lg border border-[#f0c8d6] bg-[#fff7fa]">
                        <div x-ref="map" class="h-[300px] w-full sm:h-[360px] lg:h-[460px]" role="img" aria-label="Mapa de ubicación de Ópticas Ari en Kanasín"></div>
                        <div class="pointer-events-none absolute left-4 top-4 rounded-full border border-white/80 bg-white/88 px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] text-[#8d3759] shadow-[0_14px_30px_rgba(126,57,79,0.12)] backdrop-blur">
                            Ópticas Ari
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 px-2 py-4">
                        <div>
                            <p class="font-semibold text-[#241719]">Kanasín, Yucatán</p>
                            <p class="text-sm text-[#6f5a62]">Coordenadas: 20.938729, -89.563298</p>
                        </div>
                        <a :href="googleMapsUrl" target="_blank" rel="noopener noreferrer" class="text-sm font-bold uppercase tracking-[0.12em] text-[#c21863] underline decoration-[#f0c8d6] underline-offset-4">
                            Ver en Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden bg-[linear-gradient(180deg,#ffffff_0%,#fff7fa_52%,#ffffff_100%)] px-5 pb-14 pt-20 sm:px-8 sm:pb-16 lg:px-10 lg:pb-20 lg:pt-28">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_14%_18%,rgba(226,139,173,0.16),transparent_28%),radial-gradient(circle_at_86%_14%,rgba(224,181,97,0.14),transparent_26%)]"></div>
            <div class="relative mx-auto max-w-7xl">
                <div class="reveal-card mx-auto max-w-3xl text-center">
                    <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Testimonios</p>
                    <h2 class="mt-4 text-4xl font-semibold leading-[0.98] text-[#241719] sm:text-5xl lg:text-[3.8rem]">
                        Clientes que ven la<br>
                        <span class="text-[#c21863]">diferencia.</span>
                    </h2>
                    <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-[#6f5a62] sm:text-lg">
                        Historias reales de quienes encontraron claridad, comodidad y estilo en Ópticas Ari.
                    </p>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <article class="reveal-card group relative overflow-hidden rounded-[1rem] border border-[#f0c8d6] bg-white/86 p-6 shadow-[0_22px_65px_rgba(126,57,79,0.08)] transition duration-300 hover:-translate-y-1 hover:border-[#e79ab5] hover:shadow-[0_30px_90px_rgba(126,57,79,0.14)] sm:p-7">
                            <span class="pointer-events-none absolute right-5 top-3 font-serif text-7xl leading-none text-[#f3c7d6]/55 transition group-hover:text-[#e7a8be]/70">“</span>
                            <div class="relative">
                                <div class="flex items-center gap-1 text-[#d6a548]" aria-label="Calificación de 5 estrellas">
                                    @for ($star = 0; $star < 5; $star++)
                                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-4 fill-current"><path d="m12 2 2.95 6.26 6.59 1.01-4.77 4.87 1.13 6.86L12 17.74 6.1 21l1.13-6.86-4.77-4.87 6.59-1.01L12 2Z"></path></svg>
                                    @endfor
                                </div>
                                <p class="mt-8 text-xl leading-8 text-[#2a1c20]">“{{ $testimonial }}”</p>
                                <div class="mt-8 flex items-center justify-between gap-4 border-t border-[#f7dde7] pt-5">
                                    <p class="text-sm font-semibold text-[#806a72]">Cliente de Ópticas Ari</p>
                                    <span class="rounded-full bg-[#fff0f6] px-3 py-1 text-xs font-bold uppercase tracking-[0.14em] text-[#b56b82]">Reseña</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="reveal-card mx-auto mt-10 max-w-3xl rounded-[1rem] border border-[#f0c8d6] bg-white/80 p-5 text-center shadow-[0_22px_65px_rgba(126,57,79,0.08)] backdrop-blur sm:p-6">
                    <p class="text-lg font-semibold text-[#241719]">¿Ya nos visitaste? Cuéntanos tu experiencia por WhatsApp.</p>
                    <a href="{{ $whatsapp('Hola, quiero compartir mi experiencia con Ópticas Ari.') }}" target="_blank" rel="noopener" class="mt-5 inline-flex min-h-12 items-center justify-center rounded-full bg-[#c21863] px-6 text-sm font-bold uppercase tracking-[0.14em] text-white shadow-[0_18px_42px_rgba(194,24,99,0.22)] transition hover:-translate-y-0.5 hover:bg-[#a91554]">
                        Enviar mi opinión
                    </a>
                </div>
            </div>
        </section>

        <footer class="relative overflow-hidden border-t border-[#f0c8d6] bg-[linear-gradient(180deg,#fff8fa_0%,#ffffff_58%,#fff3f8_100%)] px-5 pt-10 sm:px-8 sm:pt-12 lg:px-10 lg:pt-14">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_12%_10%,rgba(226,139,173,0.14),transparent_28%),radial-gradient(circle_at_88%_0%,rgba(224,181,97,0.14),transparent_24%)]"></div>
            <div class="reveal-card relative mx-auto grid max-w-7xl gap-8 pb-10 md:grid-cols-2 lg:grid-cols-[1.15fr_0.8fr_1fr_1fr] lg:gap-10">
                <div>
                    <a href="#inicio" class="inline-flex items-center" aria-label="Ópticas Ari inicio">
                        <img src="{{ asset('images/logo ari.png') }}" alt="Logo de Ópticas Ari" class="h-20 w-40 object-contain">
                    </a>
                    <p class="mt-4 text-sm font-semibold text-[#c21863]">Claridad que trasciende</p>
                    <p class="mt-4 max-w-sm text-sm leading-7 text-[#6f5a62]">
                        Cuidamos tu salud visual con atención personalizada, estilo y comodidad.
                    </p>
                    <div class="mt-6 flex gap-3">
                        <a href="https://www.facebook.com/profile.php?id=61589965432165" target="_blank" rel="noopener noreferrer" aria-label="Facebook de Ópticas Ari" class="grid size-11 place-items-center rounded-full border border-[#f0c8d6] bg-white text-[#8d3759] shadow-[0_14px_30px_rgba(126,57,79,0.08)] transition hover:-translate-y-0.5 hover:border-[#c21863] hover:text-[#c21863]">
                            <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5" fill="currentColor"><path d="M14 8.5h2.4V5.2c-.42-.06-1.86-.2-3.54-.2-3.5 0-5.9 2.14-5.9 6.08v3.42H3v3.69h3.96V24h4.86v-5.81h3.8l.6-3.69h-4.4v-3.05c0-1.07.29-1.8 2.18-1.8Z"></path></svg>
                        </a>
                        <a href="https://wa.me/529999022780?text=Hola%2C%20quiero%20agendar%20una%20cita%20en%20%C3%93pticas%20Ari." target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center justify-center rounded-full bg-[#c21863] px-5 text-xs font-bold uppercase tracking-[0.12em] text-white shadow-[0_16px_34px_rgba(194,24,99,0.2)] transition hover:-translate-y-0.5 hover:bg-[#a91554]">
                            Agendar por WhatsApp
                        </a>
                    </div>
                </div>

                <div>
                    <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-[#b56b82]">Navegación</h2>
                    <nav class="mt-5 grid gap-3 text-sm font-semibold text-[#4d3c42]" aria-label="Navegación del footer">
                        <a href="#beneficios" class="transition hover:translate-x-1 hover:text-[#c21863]">Beneficios</a>
                        <a href="#promocion" class="transition hover:translate-x-1 hover:text-[#c21863]">Promoción</a>
                        <a href="#servicios" class="transition hover:translate-x-1 hover:text-[#c21863]">Servicios</a>
                        <a href="#catalogo" class="transition hover:translate-x-1 hover:text-[#c21863]">Catálogo</a>
                        <a href="#visitanos" class="transition hover:translate-x-1 hover:text-[#c21863]">Ubicación</a>
                    </nav>
                </div>

                <div>
                    <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-[#b56b82]">Contacto</h2>
                    <div class="mt-5 grid gap-3 text-sm text-[#6f5a62]">
                        <a href="https://wa.me/529999022780?text=Hola%2C%20quiero%20agendar%20una%20cita%20en%20%C3%93pticas%20Ari." target="_blank" rel="noopener noreferrer" class="font-semibold text-[#241719] transition hover:text-[#c21863]">WhatsApp: 999 902 2780</a>
                        <a href="mailto:opticasari11@gmail.com" class="font-semibold text-[#241719] transition hover:text-[#c21863]">opticasari11@gmail.com</a>
                        <span>Kanasín, Yucatán</span>
                        <a href="https://www.facebook.com/profile.php?id=61589965432165" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#241719] transition hover:text-[#c21863]">Facebook</a>
                    </div>
                </div>

                <div>
                    <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-[#b56b82]">Horarios</h2>
                    <dl class="mt-5 grid gap-3 text-sm text-[#6f5a62]">
                        <div><dt class="font-semibold text-[#241719]">Lunes a Viernes</dt><dd>9:30 AM - 7:30 PM</dd></div>
                        <div><dt class="font-semibold text-[#241719]">Sábado</dt><dd>10:00 AM - 5:00 PM</dd></div>
                        <div><dt class="font-semibold text-[#241719]">Domingo</dt><dd>10:00 AM - 3:00 PM</dd></div>
                    </dl>
                </div>
            </div>
            <div class="relative border-t border-[#f0c8d6] py-5">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 text-sm text-[#806a72] sm:flex-row sm:items-center sm:justify-between">
                    <p>© {{ now()->year }} Ópticas Ari. Todos los derechos reservados.</p>
                    
                </div>
            </div>
        </footer>
    </main>

    <x-landing.whatsapp :message="$generalMessage" />
</x-layouts.landing>
