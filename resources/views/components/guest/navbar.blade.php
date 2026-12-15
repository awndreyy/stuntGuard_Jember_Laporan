@php
    $isHome = request()->is('/');
    $homePrefix = $isHome ? '' : url('/');
@endphp

<header id="siteNavbar" class="sg-navbar fixed top-0 inset-x-0 z-50 px-3 sm:px-6">
    <div class="sg-nav-pill flex items-center justify-between gap-4">
        {{-- Brand (Gunakan path logo dari public asset project) --}}
        <a href="{{ $isHome ? '#beranda' : url('/') }}"
           class="inline-flex shrink-0 items-center gap-2.5 rounded-lg"
           aria-label="StuntGuard Jember - Beranda">
            <img src="{{ asset('images/logo-16.9.png') }}" alt="Logo StuntGuard Jember">
            <span class="sg-brand-location">Jember</span>
        </a>

        {{-- Desktop Navigation --}}
        <nav id="desktopNav" class="hidden md:flex items-center gap-6 lg:gap-7" aria-label="Navigasi utama">
            <a href="{{ $homePrefix }}#beranda"
               data-guest-section="beranda"
               @if ($isHome) aria-current="page" @endif
               class="text-sm font-semibold">Beranda</a>

            <a href="{{ $homePrefix }}#kalkulator-widget"
               data-guest-section="kalkulator-widget"
               class="text-sm font-semibold">Kalkulator Gizi</a>

            <a href="{{ $isHome ? '#resep-mpasi' : route('public.resep.index') }}"
               data-guest-section="resep-mpasi"
               @if (request()->routeIs('public.resep.*')) aria-current="page" @endif
               class="text-sm font-semibold">Resep MPASI</a>

            <a href="{{ $isHome ? '#informasi-kesehatan' : route('public.informasi.index') }}"
               data-guest-section="informasi-kesehatan"
               @if (request()->routeIs('public.informasi.*')) aria-current="page" @endif
               class="text-sm font-semibold">Edukasi Kesehatan</a>
        </nav>

        {{-- Right Actions --}}
        <div class="flex items-center gap-2.5">
            <a href="{{ route('login') }}" class="sg-admin-login hidden md:inline-flex">
                Masuk Admin
            </a>

            <button id="mobileMenuButton"
                    type="button"
                    aria-expanded="false"
                    aria-controls="mobileNav"
                    aria-label="Buka menu navigasi"
                    class="inline-flex md:hidden h-10 w-10 sm:h-11 sm:w-11 items-center justify-center rounded-xl border border-pink-200/80 bg-[#fffdfa] text-stone-700 hover:text-pink-600 transition-colors cursor-pointer shadow-2xs">
                <span id="iconMenuOpen" class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
                <span id="iconMenuClose" class="material-symbols-outlined text-[24px]" aria-hidden="true">close</span>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div id="mobileNav"
         class="hidden pointer-events-auto mx-auto mt-2.5 w-full max-w-240 rounded-2xl border p-5 shadow-lg">
        <nav class="flex flex-col gap-1" aria-label="Navigasi mobile">
            <a href="{{ $homePrefix }}#beranda" data-guest-section="beranda" class="text-sm font-semibold">Beranda</a>
            <a href="{{ $homePrefix }}#kalkulator-widget" data-guest-section="kalkulator-widget" class="text-sm font-semibold">Kalkulator Gizi</a>
            <a href="{{ $isHome ? '#resep-mpasi' : route('public.resep.index') }}" data-guest-section="resep-mpasi" class="text-sm font-semibold">Resep MPASI</a>
            <a href="{{ $isHome ? '#informasi-kesehatan' : route('public.informasi.index') }}" data-guest-section="informasi-kesehatan" class="text-sm font-semibold">Edukasi Kesehatan</a>
        </nav>
        <div class="mt-4 border-t border-[#eadedb] pt-4">
            <a href="{{ route('login') }}"
               class="inline-flex min-h-11 w-full items-center justify-center rounded-full bg-pink-600 px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-pink-700">
                Masuk Admin
            </a>
        </div>
    </div>
</header>