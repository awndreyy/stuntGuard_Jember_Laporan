@php
    $kelolaUserAktif = request()->is('kelolaUser*')
        || request()->is('users/*/balita')
        || request()->is('users/*/balita/*/riwayat')
        || request()->is('balita/*/riwayat-halaman');
@endphp

<!-- Mobile Overlay -->
<div id="mobile-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-stone-900/40 backdrop-blur-xs z-30 hidden md:hidden transition-opacity"></div>

<!-- Sidebar -->
<aside id="sidebar" aria-label="Sidebar Navigasi" class="fixed md:sticky top-0 h-screen w-64 bg-[#FDF5F6] border-r border-[#F3DDE1] z-40 flex flex-col justify-between transition-transform duration-300 ease-in-out -translate-x-full md:translate-x-0 shrink-0 shadow-xs">

    <!-- Edge Toggle Button for desktop -->
    <button type="button"
            onclick="toggleSidebarCollapse()"
            id="sidebarEdgeToggle"
            class="hidden md:flex absolute -right-3 top-5 z-50 w-6 h-6 rounded-full bg-white border border-[#F3DDE1] text-[#7A636B] hover:text-[#C82353] hover:bg-[#FAEAEF] shadow-xs items-center justify-center cursor-pointer transition-transform duration-200 hover:scale-110"
            title="Perkecil / Perbesar Sidebar"
            aria-label="Toggle Sidebar Collapse">
        <i data-lucide="chevron-left" class="sidebar-collapse-chevron w-3.5 h-3.5 transition-transform duration-300"></i>
    </button>

    <div class="flex flex-col h-full">

        <!-- Logo Area -->
        <div class="h-16 px-4 border-b border-[#F3DDE1] flex items-center justify-center shrink-0 transition-all duration-300">
            <!-- Expanded Logo -->
            <a href="{{ route('dashboardAdmin') }}" class="sidebar-logo-expanded flex items-center min-w-0" aria-label="StuntGuard Jember">
                <img src="{{ asset('images/logo-16.9.png') }}" alt="StuntGuard Jember" class="h-12 w-auto max-h-12.5 max-w-45 object-contain">
            </a>

            <!-- Collapsed Logo -->
            <a href="{{ route('dashboardAdmin') }}" class="sidebar-logo-collapsed hidden items-center justify-center w-full" aria-label="StuntGuard Jember" title="StuntGuard Jember">
                <img src="{{ asset('images/logo_lingkaran.png') }}" alt="Logo StuntGuard" class="w-9 h-9 object-contain">
            </a>

            <!-- Close button for mobile -->
            <button onclick="toggleSidebar()" type="button" class="md:hidden text-[#7A636B] hover:text-[#C82353] p-1 rounded-lg transition-colors" aria-label="Tutup Menu">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Navigation Menu -->
        <div class="flex-1 overflow-y-auto px-3 py-4 space-y-5">

            <!-- Group 1: MAIN -->
            <div>
                <span class="px-2.5 text-xs font-bold tracking-wider text-[#7A636B] uppercase sidebar-label">Main</span>
                <div class="sidebar-group-divider hidden my-2 border-t border-[#F3DDE1]/60"></div>

                <nav class="mt-1.5 space-y-1">
                    <a href="{{ route('dashboardAdmin') }}"
                       class="sidebar-item group flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all
                       {{ request()->routeIs('dashboardAdmin')
                               ? 'bg-brand text-white shadow-sm'
                               : 'text-[#2D1F24] hover:text-[#C82353] hover:bg-[#FAEAEF]' }}"
                       title="Dashboard">

                        <i data-lucide="layout-dashboard"
                           class="w-4 h-4 shrink-0 transition-colors
                           {{ request()->routeIs('dashboardAdmin')
                                   ? 'text-white'
                                   : 'text-[#7A636B] group-hover:text-[#C82353]' }}"></i>

                        <span class="text-sm font-semibold sidebar-text">Dashboard</span>
                    </a>
                </nav>
            </div>

            <!-- Group 2: MANAJEMEN KONTEN -->
            <div>
                <span class="px-2.5 text-xs font-semibold tracking-wider text-[#7A636B] uppercase sidebar-label">MANAJEMEN KONTEN</span>
                <div class="sidebar-group-divider hidden my-2 border-t border-[#F3DDE1]/60"></div>

                <nav class="mt-1.5 space-y-1">
                    <!-- Kelola Informasi -->
                    <a href="{{ route('kelolaInformasi') }}"
                       class="sidebar-item group flex items-start gap-2.5 px-3 py-2 rounded-xl transition-all
                       {{ request()->is('kelolaInformasi*')
                               ? 'bg-brand text-white shadow-sm'
                               : 'text-[#2D1F24] hover:text-[#C82353] hover:bg-[#FAEAEF]' }}"
                       title="Kelola Informasi">
                        <i data-lucide="book-open"
                           class="w-4 h-4 mt-0.5 shrink-0 transition-colors
                           {{ request()->is('kelolaInformasi*')
                                   ? 'text-white'
                                   : 'text-[#7A636B] group-hover:text-[#C82353]' }}"></i>
                        <div class="flex-1 min-w-0 sidebar-text">
                            <span class="block text-xs font-semibold">Kelola Informasi</span>
                            <span class="block text-xs font-normal leading-tight mt-0.5
                                {{ request()->is('kelolaInformasi*') ? 'text-white/80' : 'text-[#7A636B]' }}">
                                Edukasi & Trimester
                            </span>
                        </div>
                    </a>
                    <!-- Kelola MPASI -->
                    <a href="{{ route('kelolaMpasi') }}"
                       class="sidebar-item group flex items-start gap-2.5 px-3 py-2 rounded-xl transition-all
                       {{ (request()->is('kelolaMpasi*') || request()->routeIs('mpasi.create', 'mpasi.edit'))
                               ? 'bg-brand text-white shadow-sm'
                               : 'text-[#2D1F24] hover:text-[#C82353] hover:bg-[#FAEAEF]' }}"
                       title="Kelola MPASI">
                        <i data-lucide="utensils-crossed"
                           class="w-4 h-4 mt-0.5 shrink-0 transition-colors
                           {{ (request()->is('kelolaMpasi*') || request()->routeIs('mpasi.create', 'mpasi.edit'))
                                   ? 'text-white'
                                   : 'text-[#7A636B] group-hover:text-[#C82353]' }}"></i>
                        <div class="flex-1 min-w-0 sidebar-text">
                            <span class="block text-xs font-semibold">Kelola MPASI</span>
                            <span class="block text-xs font-normal leading-tight mt-0.5
                                {{ (request()->is('kelolaMpasi*') || request()->routeIs('mpasi.create', 'mpasi.edit')) ? 'text-white/80' : 'text-[#7A636B]' }}">
                                Resep 6-23 Bulan
                            </span>
                        </div>
                    </a>
                </nav>
            </div>

            <!-- Group 3: PENGATURAN SISTEM -->
            <div>
                <span class="px-2.5 text-xs font-bold tracking-wider text-[#7A636B] uppercase sidebar-label">Pengaturan Sistem</span>
                <div class="sidebar-group-divider hidden my-2 border-t border-[#F3DDE1]/60"></div>

                <nav class="mt-1.5 space-y-1">
                    <!-- Kalkulator Gizi -->
                    <a href="{{ route('kalkulatorGizi') }}"
                       class="sidebar-item group flex items-start gap-2.5 px-3 py-2 rounded-xl transition-all
                       {{ request()->is('kalkulatorGizi*')
                               ? 'bg-brand text-white shadow-sm'
                               : 'text-[#2D1F24] hover:text-[#C82353] hover:bg-[#FAEAEF]' }}"
                       title="Kalkulator Gizi">
                        <i data-lucide="calculator"
                           class="w-4 h-4 mt-0.5 shrink-0 transition-colors
                           {{ request()->is('kalkulatorGizi*')
                                   ? 'text-white'
                                   : 'text-[#7A636B] group-hover:text-[#C82353]' }}"></i>
                        <div class="flex-1 min-w-0 sidebar-text">
                            <span class="block text-xs font-semibold">Kalkulator Gizi</span>
                            <span class="block text-xs font-normal leading-tight mt-0.5
                                {{ request()->is('kalkulatorGizi*') ? 'text-white/80' : 'text-[#7A636B]' }}">
                                Pengukuran Balita
                            </span>
                        </div>
                    </a>
                    <!-- Kelola User -->
                    <a href="{{ route('kelolaUser') }}"
                       class="sidebar-item group flex items-start gap-2.5 px-3 py-2 rounded-xl transition-all
                       {{ $kelolaUserAktif
                               ? 'bg-brand text-white shadow-sm'
                               : 'text-[#2D1F24] hover:text-[#C82353] hover:bg-[#FAEAEF]' }}"
                       title="Kelola User">
                        <i data-lucide="users"
                           class="w-4 h-4 mt-0.5 shrink-0 transition-colors
                           {{ $kelolaUserAktif
                                   ? 'text-white'
                                   : 'text-[#7A636B] group-hover:text-[#C82353]' }}"></i>
                        <div class="flex-1 min-w-0 sidebar-text">
                            <span class="block text-xs font-semibold">Kelola User</span>
                            <span class="block text-xs font-normal leading-tight mt-0.5
                                {{ $kelolaUserAktif ? 'text-white/80' : 'text-[#7A636B]' }}">
                                Pengguna & Balita
                            </span>
                        </div>
                    </a>
                </nav>

                <!-- Group 4: Aktivitas -->
                <div>
                    <span class="px-2.5 text-xs font-bold tracking-wider text-[#7A636B] uppercase sidebar-label">Aktivitas</span>
                    <div class="sidebar-group-divider hidden my-2 border-t border-[#F3DDE1]/60"></div>
                    
                    <nav class="mt-1.5 space-y-1">
                        <!-- Log Admin -->
                        <a href="{{ route('admin.logs.index') }}"
                        class="sidebar-item group flex items-start gap-2.5 px-3 py-2 rounded-xl transition-all
                        {{ request()->routeIs('admin.logs.*')
                                ? 'bg-brand text-white shadow-sm'
                                : 'text-[#2D1F24] hover:text-[#C82353] hover:bg-[#FAEAEF]' }}"
                        title="Log Aktivitas">
                            <i data-lucide="history"
                            class="w-4 h-4 mt-0.5 shrink-0 transition-colors
                            {{ request()->routeIs('admin.logs.*')
                                    ? 'text-white'
                                    : 'text-[#7A636B] group-hover:text-[#C82353]' }}"></i>
                            <div class="flex-1 min-w-0 sidebar-text">
                                <span class="block text-xs font-semibold">Log Aktivitas</span>
                                <span class="block text-xs font-normal leading-tight mt-0.5
                                    {{ request()->routeIs('admin.logs.*') ? 'text-white/80' : 'text-[#7A636B]' }}">
                                    Riwayat Aktivitas
                                </span>
                            </div>
                        </a>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Logout -->
        <div class="p-3 border-t border-[#F3DDE1] shrink-0">
            <form action="{{ route('logout') }}" method="POST" data-confirm="logout">
                @csrf
                <button type="submit"
                        class="sidebar-logout-btn w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[#9F1239] hover:text-[#9F1239] bg-[#FDF2F4] hover:bg-[#FAEAEF] border border-[#F2CFD6] hover:border-[#E8A5B3] transition-all font-semibold text-sm cursor-pointer group"
                        title="Logout Akun">
                    <div class="w-7 h-7 rounded-lg bg-[#F9DCE2] group-hover:bg-[#F3CAD3] text-[#9F1239] flex items-center justify-center transition-colors shrink-0">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    </div>
                    <div class="text-left min-w-0 sidebar-text">
                        <span class="block leading-tight text-xs font-semibold">Logout Akun</span>
                        <span class="block text-xs text-[#7A636B] group-hover:text-[#9F1239]/80 font-normal leading-tight mt-0.5">Keluar dari sistem</span>
                    </div>
                </button>
            </form>
        </div>
    </div>
</aside>

<style>
    /* Collapsed Sidebar Styles (mendukung class di <html> agar bebas kedip / zero-flicker) */
    html.sidebar-is-collapsed #sidebar,
    #sidebar.sidebar-collapsed {
        width: 5rem !important; /* 80px */
    }
    html.sidebar-is-collapsed #sidebar .sidebar-text,
    html.sidebar-is-collapsed #sidebar .sidebar-label,
    #sidebar.sidebar-collapsed .sidebar-text,
    #sidebar.sidebar-collapsed .sidebar-label {
        display: none !important;
    }
    html.sidebar-is-collapsed #sidebar .sidebar-logo-expanded,
    #sidebar.sidebar-collapsed .sidebar-logo-expanded {
        display: none !important;
    }
    html.sidebar-is-collapsed #sidebar .sidebar-logo-collapsed,
    #sidebar.sidebar-collapsed .sidebar-logo-collapsed {
        display: flex !important;
    }
    html.sidebar-is-collapsed #sidebar .sidebar-item,
    #sidebar.sidebar-collapsed .sidebar-item {
        justify-content: center !important;
        padding-left: 0.5rem !important;
        padding-right: 0.5rem !important;
    }
    html.sidebar-is-collapsed #sidebar .sidebar-item i,
    #sidebar.sidebar-collapsed .sidebar-item i {
        margin-top: 0 !important;
    }
    html.sidebar-is-collapsed #sidebar .sidebar-logout-btn,
    #sidebar.sidebar-collapsed .sidebar-logout-btn {
        justify-content: center !important;
        padding-left: 0.25rem !important;
        padding-right: 0.25rem !important;
    }
    html.sidebar-is-collapsed #sidebar .sidebar-group-divider,
    #sidebar.sidebar-collapsed .sidebar-group-divider {
        display: block !important;
    }
    html.sidebar-is-collapsed #sidebar .sidebar-collapse-chevron,
    #sidebar.sidebar-collapsed .sidebar-collapse-chevron {
        transform: rotate(180deg) !important;
    }

    /* Transition lebar hanya aktif saat user mengklik toggle, bukan saat render awal halaman */
    #sidebar.sidebar-animating {
        transition: width 300ms cubic-bezier(0.4, 0, 0.2, 1) !important;
    }
</style>

<script>
    function toggleSidebarCollapse() {
        const sidebar = document.getElementById('sidebar');
        if (!sidebar) return;
        
        // Aktifkan animasi transisi hanya saat user mengklik toggle
        sidebar.classList.add('sidebar-animating');
        
        const willCollapse = !document.documentElement.classList.contains('sidebar-is-collapsed');
        if (willCollapse) {
            document.documentElement.classList.add('sidebar-is-collapsed');
            sidebar.classList.add('sidebar-collapsed');
        } else {
            document.documentElement.classList.remove('sidebar-is-collapsed');
            sidebar.classList.remove('sidebar-collapsed');
        }
        
        try {
            localStorage.setItem('sidebar_collapsed', willCollapse ? 'true' : 'false');
        } catch (e) {}
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-overlay');
        if (!sidebar || !overlay) return;
        const isOpen = !sidebar.classList.contains('-translate-x-full');
        if (isOpen) {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        } else {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        }
    }
</script>
