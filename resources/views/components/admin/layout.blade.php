@props(['title' => 'Panel administrativo'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | Ópticas Ari</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#fff7fa] font-sans text-[#241719] antialiased">
        <div class="min-h-screen">
            <header class="border-b border-[#f0c8d6] bg-white/82 shadow-sm backdrop-blur">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-8">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/logo ari.png') }}" alt="Ópticas Ari" class="h-14 w-28 object-contain">
                        <span class="text-xs font-bold uppercase tracking-[0.22em] text-[#b56b82]">Admin</span>
                    </a>
                    <nav class="flex flex-wrap items-center gap-2 text-sm font-semibold">
                        <a href="{{ route('admin.dashboard') }}" class="rounded-full px-4 py-2 transition hover:bg-[#fff0f6]">Inicio</a>
                        <a href="{{ route('admin.catalog.products.index') }}" class="rounded-full px-4 py-2 transition hover:bg-[#fff0f6]">Productos</a>
                        <a href="{{ route('admin.catalog.categories.index') }}" class="rounded-full px-4 py-2 transition hover:bg-[#fff0f6]">Categorías</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full border border-[#d6a548] bg-white px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] transition hover:bg-[#fff8ed]">Salir</button>
                        </form>
                    </nav>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8">
                @if (session('status'))
                    <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-lg border border-[#f0c8d6] bg-[#fff0f6] px-5 py-4 text-sm text-[#8d3759]">
                        <p class="font-semibold">Revisa la información:</p>
                        <ul class="mt-2 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
