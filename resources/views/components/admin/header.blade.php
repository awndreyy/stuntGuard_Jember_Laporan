@props([
    'searchPlaceholder' => 'Cari data pengguna, nama, NIK...'
])

<!-- Header -->
<header class="h-16 bg-white border-b border-[#F3DDE1] sticky top-0 z-20 px-4 sm:px-6 flex items-center justify-between gap-4 shrink-0">

    <!-- Left: Mobile Toggle + Desktop Toggle + Search -->
    <div class="flex items-center gap-2 flex-1 max-w-2xl">
        <button onclick="toggleSidebar()" type="button" class="md:hidden p-1.5 rounded-lg text-stone-500 hover:text-[#C82353] hover:bg-[#FAEAEF] focus:outline-none transition-colors" aria-label="Buka Menu">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Right Header Actions -->
    <div class="flex items-center gap-3 shrink-0">
        <!-- Date Badge -->
        <span class="hidden xl:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-stone-100/80 border border-stone-200/60 text-[11px] font-medium text-stone-600">
            <i data-lucide="calendar" class="w-3.5 h-3.5 text-stone-400"></i>
            <span id="current-date"></span>
        </span>

        <!-- Admin Profile -->
        <div class="flex items-center gap-2 pl-1">
            <div class="relative">
                <div class="w-8 h-8 rounded-full bg-brand text-white font-semibold text-xs flex items-center justify-center ring-2 ring-brand/20">
                    {{ $userInitials ?? (auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 2)) : 'AD') }}
                </div>
                <span class="absolute bottom-0 right-0 w-2 h-2 bg-emerald-500 border-2 border-white rounded-full"></span>
            </div>
            <div class="hidden sm:block text-left">
                <p class="text-xs font-bold text-stone-800 leading-none">{{ auth()->user()->name }}</p>
                <p class="text-xs text-stone-500 font-medium leading-none mt-0.5">{{ auth()->user()->role }}</p>
            </div>
        </div>
    </div>
</header>
