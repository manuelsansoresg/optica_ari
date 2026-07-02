<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Acceso administrativo | Ópticas Ari</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[radial-gradient(circle_at_20%_10%,rgba(229,72,136,0.16),transparent_28%),linear-gradient(135deg,#fff7fa,#ffffff)] font-sans text-[#241719] antialiased">
        <main class="grid min-h-screen place-items-center px-5 py-10">
            <section class="w-full max-w-md rounded-lg border border-[#f0c8d6] bg-white/86 p-7 shadow-[0_30px_90px_rgba(126,57,79,0.14)] backdrop-blur">
                <img src="{{ asset('images/logo ari.png') }}" alt="Ópticas Ari" class="mx-auto h-24 w-48 object-contain">
                <div class="mt-5 text-center">
                    <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Panel administrativo</p>
                    <h1 class="mt-3 text-3xl font-semibold text-[#241719]">Bienvenida</h1>
                </div>

                @if ($errors->any())
                    <div class="mt-6 rounded-lg border border-[#f0c8d6] bg-[#fff0f6] px-4 py-3 text-sm text-[#8d3759]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-7 grid gap-5">
                    @csrf
                    <label class="grid gap-2 text-sm font-semibold">
                        Correo
                        <input name="email" type="email" value="{{ old('email') }}" required autofocus class="rounded-lg border border-[#f0c8d6] bg-white px-4 py-3 outline-none transition focus:border-[#c21863] focus:ring-4 focus:ring-[#f8d9e5]">
                    </label>
                    <label class="grid gap-2 text-sm font-semibold">
                        Contraseña
                        <input name="password" type="password" required class="rounded-lg border border-[#f0c8d6] bg-white px-4 py-3 outline-none transition focus:border-[#c21863] focus:ring-4 focus:ring-[#f8d9e5]">
                    </label>
                    <label class="flex items-center gap-3 text-sm text-[#67545b]">
                        <input name="remember" type="checkbox" class="size-4 rounded border-[#f0c8d6] text-[#c21863]">
                        Recordar sesión
                    </label>
                    <button type="submit" class="min-h-12 rounded-full bg-[#241719] px-6 text-sm font-bold uppercase tracking-[0.14em] text-white shadow-[0_18px_42px_rgba(35,24,28,0.22)] transition hover:-translate-y-0.5 hover:bg-[#8d3759]">
                        Entrar
                    </button>
                </form>
            </section>
        </main>
    </body>
</html>
