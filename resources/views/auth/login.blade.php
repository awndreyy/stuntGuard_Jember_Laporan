<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>{{ $title ?? 'Masuk Admin - StuntGuard Jember' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_lingkaran.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_lingkaran.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,500,1,0&icon_names=arrow_back,check_circle,error,lock,mail,visibility,visibility_off&display=block">
    @vite(['resources/css/app.css', 'resources/js/guest.js'])

    <style>
        .sg-login-card {
            animation: sgLoginFadeUp 460ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .sg-guest > main.sg-login-card {
            padding-top: 0;
        }
        @keyframes sgLoginFadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        /* Cegah outline ganda dari aturan global .sg-guest pada input */
        .sg-guest .sg-login-input:focus-visible {
            outline: none;
        }
        @media (prefers-reduced-motion: reduce) {
            .sg-login-card { animation: none !important; }
        }
    </style>
</head>
<body class="sg-guest min-h-screen bg-[#fcf5f1] text-stone-900 flex flex-col items-center justify-center p-4 sm:p-6 antialiased selection:bg-pink-200 selection:text-pink-900">

    <main class="sg-login-card w-full max-w-215 rounded-3xl border border-[#eadedb] bg-white shadow-[0_12px_32px_rgba(53,47,50,0.06)] overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-12">

            {{-- PANEL KIRI: Identitas Brand --}}
            <aside class="md:col-span-5 bg-[#fcf5f1] border-b md:border-b-0 md:border-r border-[#eadedb] p-6 sm:p-8 flex flex-col justify-between gap-6">
                <div>
                    <a href="{{ url('/') }}"
                       class="inline-flex items-center gap-1.5 rounded-full border border-[#eadedb] bg-white px-3.5 py-1.5 text-xs font-bold text-stone-700 hover:border-pink-300 hover:text-pink-700 transition-colors">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>

                <div class="text-center md:text-left py-2 md:py-4">
                    <div class="mx-auto md:mx-0 w-16 h-16 sm:w-18 sm:h-18 rounded-2xl bg-white border border-[#eadedb] p-2.5 flex items-center justify-center mb-4">
                        <img src="{{ asset('images/logo_lingkaran.png') }}"
                             alt="Logo StuntGuard Jember"
                             class="w-full h-full object-contain">
                    </div>

                    <p class="text-[11px] font-bold uppercase tracking-[1.5px] text-pink-700">Kabupaten Jember</p>
                    <h1 class="mt-1 font-serif text-2xl sm:text-[28px] font-medium leading-tight tracking-tight text-stone-900">
                        StuntGuard
                    </h1>
                    <p class="mt-2.5 text-xs sm:text-sm leading-relaxed text-stone-600">
                        Portal pengelolaan data pemantauan gizi balita, resep MPASI, dan artikel edukasi kesehatan keluarga.
                    </p>
                </div>

                <div class="hidden md:block border-t border-[#eadedb] pt-4 text-xs leading-relaxed text-stone-600">
                    Khusus pengelola & admin. Orang tua dapat memakai kalkulator Z-score dan membaca edukasi langsung dari beranda tanpa login.
                </div>
            </aside>

            {{-- PANEL KANAN: Form Login --}}
            <section class="md:col-span-7 bg-white p-6 sm:p-9 lg:p-10 flex flex-col justify-center">
                <div class="mb-6">
                    <span class="text-[11px] font-bold uppercase tracking-[1.5px] text-pink-700">Akses Pengelola</span>
                    <h2 class="mt-1.5 font-serif text-2xl sm:text-[30px] font-medium leading-tight tracking-tight text-stone-900">
                        Masuk Admin
                    </h2>
                    <p class="mt-1.5 text-xs sm:text-sm text-stone-600">
                        Masukkan email dan password akun admin yang terdaftar.
                    </p>
                </div>

                {{-- Notifikasi Session --}}
                @if (session('status'))
                    <div role="status" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-3 text-xs font-medium text-emerald-800 flex items-start gap-2">
                        <span class="material-symbols-outlined text-[18px] text-emerald-700 shrink-0" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div role="status" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-3 text-xs font-medium text-emerald-800 flex items-start gap-2">
                        <span class="material-symbols-outlined text-[18px] text-emerald-700 shrink-0" aria-hidden="true">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-3 text-xs font-medium text-rose-800 flex items-start gap-2">
                        <span class="material-symbols-outlined text-[18px] text-rose-600 shrink-0" aria-hidden="true">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('login.perform') }}" method="POST" class="space-y-4 sm:space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-1.5 block text-xs sm:text-sm font-bold text-stone-700">Email</label>
                        <div class="relative group">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <span class="material-symbols-outlined text-[19px] {{ $errors->has('email') ? 'text-rose-500' : 'text-stone-400 group-focus-within:text-pink-700' }} transition-colors" aria-hidden="true">mail</span>
                            </span>
                            <input
                                type="text"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                required
                                autofocus
                                placeholder="admin@stuntguard.id"
                                class="sg-login-input h-12 w-full rounded-xl border pl-10 pr-4 text-sm font-medium text-stone-900 placeholder:text-stone-400 transition-all {{ $errors->has('email') ? 'border-rose-300 bg-rose-50/40 focus:border-rose-500 focus:ring-2 focus:ring-rose-200' : 'border-stone-300 bg-white focus:border-pink-600 focus:ring-2 focus:ring-pink-100' }}"
                            >
                        </div>
                        @error('email')
                            <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs font-medium text-rose-700">
                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">error</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="mb-1.5 block text-xs sm:text-sm font-bold text-stone-700">Password</label>
                        <div class="relative group">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <span class="material-symbols-outlined text-[19px] {{ $errors->has('password') ? 'text-rose-500' : 'text-stone-400 group-focus-within:text-pink-700' }} transition-colors" aria-hidden="true">lock</span>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan password"
                                class="sg-login-input h-12 w-full rounded-xl border pl-10 pr-11 text-sm font-medium text-stone-900 placeholder:text-stone-400 transition-all {{ $errors->has('password') ? 'border-rose-300 bg-rose-50/40 focus:border-rose-500 focus:ring-2 focus:ring-rose-200' : 'border-stone-300 bg-white focus:border-pink-600 focus:ring-2 focus:ring-pink-100' }}"
                            >
                            <button
                                type="button"
                                id="togglePasswordBtn"
                                onclick="togglePassword()"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-stone-400 hover:text-pink-700 transition-colors cursor-pointer rounded-r-xl"
                            >
                                <span id="eye-icon" class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p role="alert" class="mt-1.5 flex items-center gap-1 text-xs font-medium text-rose-700">
                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">error</span>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Tombol Submit --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="inline-flex min-h-12 w-full items-center justify-center rounded-full bg-pink-600 px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-pink-700 cursor-pointer"
                        >
                            Masuk ke Dashboard
                        </button>
                    </div>
                </form>

                <p class="mt-6 pt-4 border-t border-stone-100 text-center md:text-left text-[11px] sm:text-xs text-stone-500">
                    © {{ date('Y') }} StuntGuard Jember · Dibuat Oleh Kelompok D2 TIF 25
                </p>
            </section>
        </div>
    </main>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            const btn = document.getElementById('togglePasswordBtn');
            if (!input || !icon || !btn) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.textContent = isHidden ? 'visibility_off' : 'visibility';
            btn.setAttribute('aria-pressed', String(isHidden));
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
        }
    </script>
</body>
</html>