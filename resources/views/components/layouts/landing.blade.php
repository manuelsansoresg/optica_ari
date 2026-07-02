@props([
    'title' => 'Ópticas Ari | Lentes graduados, solares y examen visual en Kanasín',
    'description' => 'Cuida tu salud visual en Ópticas Ari. Diagnóstico profesional, lentes graduados, lentes de sol, lentes de contacto y atención personalizada en Kanasín, Yucatán.',
])

@php
    $localBusinessSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Optician',
        'name' => 'Ópticas Ari',
        'slogan' => 'Claridad que trasciende.',
        'image' => asset('images/hero.png'),
        'telephone' => '+529999022780',
        'email' => 'opticasari11@gmail.com',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Kanasín',
            'addressRegion' => 'Yucatán',
            'addressCountry' => 'MX',
        ],
        'openingHoursSpecification' => [
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '09:30', 'closes' => '19:30'],
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Saturday', 'opens' => '10:00', 'closes' => '17:00'],
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Sunday', 'opens' => '10:00', 'closes' => '15:00'],
        ],
        'url' => url('/'),
        'priceRange' => '$$',
    ];

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => [
            ['@type' => 'Question', 'name' => '¿Dónde está Ópticas Ari?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Ópticas Ari atiende en Kanasín, Yucatán.']],
            ['@type' => 'Question', 'name' => '¿Qué servicios ofrece Ópticas Ari?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Diagnóstico profesional, examen de la vista, lentes graduados, lentes de sol, lentes de contacto y salud visual integral.']],
            ['@type' => 'Question', 'name' => '¿Cuál es la promoción de julio?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Al comprar un par de lentes graduados o un lente de sol, el segundo par tiene 50% de descuento. El descuento aplica al producto de menor valor y no es acumulable con otras promociones.']],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $description }}">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url('/') }}">

        <title>{{ $title }}</title>

        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:image" content="{{ asset('images/hero.png') }}">
        <meta property="og:locale" content="es_MX">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title }}">
        <meta name="twitter:description" content="{{ $description }}">
        <meta name="twitter:image" content="{{ asset('images/hero.png') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script type="application/ld+json">@json($localBusinessSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
        <script type="application/ld+json">@json($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)</script>
    </head>
    <body class="bg-[#fff8fa] font-sans text-[#21181b] antialiased">
        {{ $slot }}
    </body>
</html>
