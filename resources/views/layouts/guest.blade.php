<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_lingkaran.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_lingkaran.png') }}?v=2">
    <meta name="description" content="StuntGuard Jember: edukasi tumbuh kembang anak, informasi kesehatan, dan resep MPASI.">
    <title>@yield('title', 'StuntGuard Jember - Pemantauan Gizi Balita')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,500,1,0&icon_names=analytics,arrow_back,arrow_forward,article,calendar_month,check_circle,child_care,close,download,error,female,info,male,menu,nutrition,open_in_new,restart_alt,restaurant,restaurant_menu,schedule,search,search_off,tune,visibility&display=block">

    @vite(['resources/css/app.css', 'resources/js/guest.js'])
    @stack('styles')
</head>
<body class="sg-guest bg-[#fffdfa] font-sans text-stone-900 min-h-screen flex flex-col antialiased selection:bg-pink-200 selection:text-pink-900">
    <a class="sg-skip" href="#guest-content">Lewati navigasi</a>
    <x-guest.navbar />
    <main id="guest-content" tabindex="-1" class="w-full flex-1">
        @yield('content')
    </main>
    <x-guest.footer />
    @stack('scripts')
</body>
</html>