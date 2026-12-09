<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TWELVE YEARS, ONE NAME. — An Interactive Digital Love Letter. Written by Mal for Rin (Airin Yunifal).">
    <meta name="theme-color" content="#080808">
    <title>{{ $meta['title'] ?? 'TWELVE YEARS, ONE NAME.' }} — {{ $meta['subtitle'] ?? 'An Interactive Digital Love Letter.' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Inter:wght@400;500;600&family=Lora:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen bg-[#080808] text-[#F0E7D8] antialiased selection:bg-[#541522] selection:text-[#F0E7D8]">
    {{-- Ambient Canvas Particles, Spotlight & Film Grain --}}
    <div aria-hidden="true" class="film-grain pointer-events-none fixed inset-0 z-40"></div>
    <div id="ambient-spotlight" aria-hidden="true" class="pointer-events-none fixed inset-0 z-0 transition-opacity duration-700"
         style="background: radial-gradient(620px circle at 50% 42%, rgba(84, 21, 34, 0.24), rgba(53, 16, 25, 0.12) 45%, transparent 75%);">
    </div>
    <canvas id="dust-particles" aria-hidden="true" class="pointer-events-none fixed inset-0 z-10"></canvas>

    @yield('content')
</body>
</html>
