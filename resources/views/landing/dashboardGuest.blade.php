@extends('layouts.guest')
@section('title', 'StuntGuard Jember - Pemantauan Tumbuh Kembang & Gizi Balita')

@section('content')
    {{-- ================= 1. HERO SECTION & STATS BAR ================= --}}
    <section id="beranda" class="sg-hero bg-pink-50 pt-28 md:pt-32 overflow-hidden">
        <div class="mx-auto max-w-300 px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_1fr] items-center gap-8 lg:gap-10">
                <div>
                    <h1 class="sg-hero-anim-1 font-serif text-[38px] sm:text-[48px] lg:text-[56px] font-medium leading-[1.12] tracking-[-0.04em] text-stone-900">
                        Langkah kecil hari ini,<br>
                        <em class="italic text-pink-600">masa depan hebat.</em>
                    </h1>
                    <p class="sg-hero-anim-2 mt-5 max-w-135 text-base leading-[1.8] text-stone-600">
                        Temani perjalanan si kecil dengan lebih percaya diri. Cek pertumbuhan, temukan inspirasi MPASI, dan pelajari kesehatan keluarga dalam satu tempat.
                    </p>
                    <div class="sg-hero-anim-3 mt-7 flex flex-col sm:flex-row flex-wrap gap-3">
                        <a href="#kalkulator-widget"
                           class="group inline-flex min-h-13 items-center justify-center gap-3 rounded-full bg-pink-600 px-6 py-3.5 text-sm font-bold text-white transition-colors hover:bg-pink-700">
                            <span>Cek Gizi Si Kecil</span>
                            <span aria-hidden="true" class="inline-block transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">↗</span>
                        </a>
                        <a href="#resep-mpasi"
                           class="inline-flex min-h-13 items-center justify-center rounded-full border border-pink-300 bg-transparent px-6 py-3.5 text-sm font-bold text-pink-700 transition-colors hover:bg-white">
                            Jelajahi Resep MPASI
                        </a>
                    </div>
                    <div class="sg-hero-anim-4 mt-6 flex flex-wrap gap-x-5 gap-y-2 text-xs font-medium text-stone-600">
                        <span class="inline-flex items-center gap-1.5"><span class="font-bold text-pink-700">✓</span> Referensi pertumbuhan WHO</span>
                        <span class="inline-flex items-center gap-1.5"><span class="font-bold text-pink-700">✓</span> Resep & edukasi keluarga</span>
                    </div>
                </div>

                <div class="sg-hero-art group relative mx-auto h-85 sm:h-100 lg:h-110 w-full max-w-120 rounded-t-[48%] rounded-b-2xl bg-[#e4e9dd]">
                    <svg class="h-full w-full rounded-[inherit]" viewBox="0 0 480 440" role="img" aria-label="Ilustrasi ibu mendampingi anak dengan penuh kasih">
                        <g class="sg-svg-sun"><circle cx="364" cy="104" r="40" fill="#f5d9a4"/></g>
                        <g class="sg-svg-leaf-l"><path d="M58 327Q15 245 72 222Q91 262 84 323" fill="#9da98f"/></g>
                        <g class="sg-svg-leaf-r"><path d="M405 330q63-67 32-109-40 32-32 109" fill="#9da98f"/></g>
                        <g class="sg-svg-hill"><path d="M60 355q172-57 360 0v85H60" fill="#cbd6c0"/></g>
                        <g class="sg-svg-family">
                            <path d="M139 403q-22-116 19-180 46-29 97 5 42 67 30 175" fill="#b66072"/>
                            <path d="M165 242q-36-64-5-131 23-48 77-24 46 25 33 97l-13 59z" fill="#4e3938"/>
                            <ellipse cx="210" cy="155" rx="47" ry="61" fill="#edbea0"/>
                            <path d="M159 145q-3-65 54-66 58 9 57 66-40-9-64-43-9 29-47 43" fill="#4e3938"/>
                            <path d="M197 179q14 12 28-1" fill="none" stroke="#955f52" stroke-width="3" stroke-linecap="round"/>
                            <path d="M187 152h2m36 0h2" stroke="#4e3938" stroke-width="4" stroke-linecap="round"/>
                            <path d="M259 405q-16-75 10-124 32-23 65 3 30 49 17 121" fill="#f4d28e"/>
                            <ellipse cx="301" cy="250" rx="36" ry="43" fill="#edbea0"/>
                            <path d="M266 239q-5-51 37-43 35-7 36 42-19-3-30-19-11 18-43 20" fill="#513d35"/>
                            <path d="M289 266q12 10 23-1" fill="none" stroke="#955f52" stroke-width="3" stroke-linecap="round"/>
                            <path d="M283 246h1m29 0h1" stroke="#513d35" stroke-width="4" stroke-linecap="round"/>
                            <path d="M169 264q-21 74 72 87l47-17" fill="none" stroke="#edbea0" stroke-width="26" stroke-linecap="round"/>
                            <path d="M335 303q18 29-13 47" fill="none" stroke="#edbea0" stroke-width="20" stroke-linecap="round"/>
                        </g>
                        <g class="sg-svg-heart"><path d="M94 112q10-23 21 0 11-23 21 0 2 14-21 29-23-15-21-29" fill="#b66072"/></g>
                        <g class="sg-svg-spark"><path d="M354 171h20m-10-10v20" stroke="#fffdf9" stroke-width="4" stroke-linecap="round"/></g>
                    </svg>

                    <div class="sg-art-note absolute top-6 right-1 sm:-right-2.5 max-w-51.25 rounded-2xl border border-[#eadedb]/80 bg-[#fffdf9] px-4 py-3 text-xs text-stone-600 shadow-sm transition-transform duration-300 group-hover:-translate-y-1">
                        <b class="block text-sm font-bold text-pink-700 mb-0.5">Setiap langkah berarti.</b>
                        Temani masa tumbuh si kecil
                    </div>
                    <div class="sg-art-caption absolute bottom-5 left-2.5 sm:left-4 max-w-60 rounded-2xl border border-[#eadedb]/80 bg-[#fffdf9] px-4 py-3.5 text-xs text-stone-600 shadow-sm transition-transform duration-300 group-hover:-translate-y-1">
                        <b class="block text-sm font-bold text-stone-900 mb-0.5">Tumbuh bersama, penuh cinta</b>
                        Dari masa kehamilan hingga balita.
                    </div>
                </div>
            </div>

            {{-- 3-Column Dynamic Stats Bar --}}
            <div class="sg-stats mt-10 md:mt-12 grid grid-cols-3 border-t border-[#dfd1cb] py-6" data-reveal>
                <div class="flex items-center gap-3 md:gap-4 border-r border-[#dfd1cb] pr-3 md:pr-6">
                    <span class="hidden md:grid h-11 w-11 shrink-0 place-items-center rounded-full border border-[#e7d9d2] bg-[#fffaf6] text-pink-700" aria-hidden="true">
                        <span class="material-symbols-outlined text-[22px]">child_care</span>
                    </span>
                    <p>
                        <strong data-count="{{ (int) $jumlahBalita }}" class="block text-xl sm:text-2xl font-extrabold tabular-nums text-stone-900">
                            {{ number_format($jumlahBalita, 0, ',', '.') }}
                        </strong>
                        <small class="block text-[11px] sm:text-xs text-stone-600">Balita terpantau</small>
                    </p>
                </div>

                <div class="flex items-center gap-3 md:gap-4 border-r border-[#dfd1cb] px-3 md:px-6">
                    <span class="hidden md:grid h-11 w-11 shrink-0 place-items-center rounded-full border border-[#e7d9d2] bg-[#fffaf6] text-pink-700" aria-hidden="true">
                        <span class="material-symbols-outlined text-[22px]">restaurant_menu</span>
                    </span>
                    <p>
                        <strong data-count="{{ (int) $jumlahResep }}" class="block text-xl sm:text-2xl font-extrabold tabular-nums text-stone-900">
                            {{ number_format($jumlahResep, 0, ',', '.') }}
                        </strong>
                        <small class="block text-[11px] sm:text-xs text-stone-600">Resep MPASI tersedia</small>
                    </p>
                </div>

                <div class="flex items-center gap-3 md:gap-4 pl-3 md:pl-6">
                    <span class="hidden md:grid h-11 w-11 shrink-0 place-items-center rounded-full border border-[#e7d9d2] bg-[#fffaf6] text-pink-700" aria-hidden="true">
                        <span class="material-symbols-outlined text-[22px]">article</span>
                    </span>
                    <p>
                        <strong data-count="{{ (int) $jumlahArtikel }}" class="block text-xl sm:text-2xl font-extrabold tabular-nums text-stone-900">
                            {{ number_format($jumlahArtikel, 0, ',', '.') }}
                        </strong>
                        <small class="block text-[11px] sm:text-xs text-stone-600">Artikel kesehatan</small>
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= 2. KALKULATOR CEK GIZI BALITA ================= --}}
    <section id="kalkulator-widget" class="bg-[#fffdfa] py-16 md:py-20 scroll-mt-24">
        <div class="mx-auto max-w-300 px-4 sm:px-6">
            <div class="mx-auto mb-10 max-w-2xl text-center" data-reveal>
                <span class="sg-eyebrow">Kenali Pertumbuhan Si Kecil</span>
                <h2 class="mt-2.5 text-3xl sm:text-[38px] leading-tight tracking-tight text-stone-900">Kalkulator Cek Gizi Balita</h2>
                <p class="mt-2.5 text-sm sm:text-[15px] text-stone-600">
                    Masukkan data pengukuran untuk melihat hasil Z-score berdasarkan tabel WHO.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 items-start gap-2.5 rounded-[26px] border border-[#eadedb] bg-pink-100 p-2.5" data-reveal data-delay="80">
                {{-- Left Column: Sticky Input Form --}}
                <div class="lg:col-span-7 lg:sticky lg:top-28 flex flex-col rounded-[19px] bg-white p-6 sm:p-8">
                    <div>
                        <div class="mb-6 flex items-center gap-3 border-b border-pink-100 pb-4">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pink-100 text-xs font-bold text-pink-700">1</span>
                            <h3 class="text-base sm:text-lg font-bold text-stone-900">Masukkan Data Ukuran Anak</h3>
                        </div>

                        <form id="nutriForm" class="space-y-5">
                            <div>
                                <label id="gender-label" class="mb-2 block text-sm font-bold text-stone-700">Pilih Jenis Kelamin Anak</label>
                                <div id="genderGroup" data-active="boy" role="group" aria-labelledby="gender-label"
                                     class="sg-gender relative grid grid-cols-2 rounded-2xl border border-[#eee5df] bg-[#f5f0ec] p-1.5">
                                    <span class="sg-gender-pill pointer-events-none absolute inset-y-1.5 left-1.5 z-0 w-[calc(50%-6px)] rounded-xl bg-pink-600" aria-hidden="true"></span>
                                    <button id="btnBoy" type="button" onclick="setGender('boy')"
                                            class="relative z-10 flex min-h-11.5 items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-xs sm:text-sm font-bold text-white transition-colors cursor-pointer"
                                            aria-pressed="true">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">male</span>
                                        <span>Laki-laki</span>
                                    </button>
                                    <button id="btnGirl" type="button" onclick="setGender('girl')"
                                            class="relative z-10 flex min-h-11.5 items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-xs sm:text-sm font-bold text-stone-600 hover:text-pink-700 transition-colors cursor-pointer"
                                            aria-pressed="false">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">female</span>
                                        <span>Perempuan</span>
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label for="inputAge" class="mb-1.5 block text-sm font-bold text-stone-700">Usia Saat Ini</label>
                                    <div class="relative">
                                        <input id="inputAge" type="number" step="1" min="0" max="60" value="14" required
                                               class="h-12 w-full rounded-xl border border-stone-300 bg-white px-4 pr-14 text-base font-semibold text-stone-900 focus:border-pink-600 focus:outline-none focus:ring-2 focus:ring-pink-200 transition-all">
                                        <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-stone-400">Bulan</span>
                                    </div>
                                </div>
                                <div>
                                    <label for="inputWeight" class="mb-1.5 block text-sm font-bold text-stone-700">Berat Badan</label>
                                    <div class="relative">
                                        <input id="inputWeight" type="number" step="0.1" min="1" max="50" value="9.8" required
                                               class="h-12 w-full rounded-xl border border-stone-300 bg-white px-4 pr-11 text-base font-semibold text-stone-900 focus:border-pink-600 focus:outline-none focus:ring-2 focus:ring-pink-200 transition-all">
                                        <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-stone-400">kg</span>
                                    </div>
                                </div>
                                <div>
                                    <label for="inputHeight" class="mb-1.5 block text-sm font-bold text-stone-700">Tinggi / Panjang Badan</label>
                                    <div class="relative">
                                        <input id="inputHeight" type="number" step="0.1" min="30" max="130" value="78" required
                                               class="h-12 w-full rounded-xl border border-stone-300 bg-white px-4 pr-11 text-base font-semibold text-stone-900 focus:border-pink-600 focus:outline-none focus:ring-2 focus:ring-pink-200 transition-all">
                                        <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-stone-400">cm</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="inputPosition" class="mb-1.5 block text-sm font-bold text-stone-700">Posisi Pengukuran</label>
                                <select id="inputPosition"
                                        class="h-12 w-full rounded-xl border border-stone-300 bg-white px-4 text-sm font-medium text-stone-900 focus:border-pink-600 focus:outline-none focus:ring-2 focus:ring-pink-200 transition-all">
                                    <option value="terlentang">Terlentang (panjang badan)</option>
                                    <option value="berdiri">Berdiri (tinggi badan)</option>
                                </select>
                                <p class="mt-1.5 text-xs text-stone-600">Untuk usia di bawah 24 bulan gunakan panjang badan; usia 24 bulan ke atas gunakan tinggi badan.</p>
                            </div>

                            <p id="guestCalcError" role="alert" aria-live="polite"
                               class="hidden rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700"></p>

                            <div class="pt-1">
                                <button type="submit"
                                        class="inline-flex min-h-12.5 w-full items-center justify-center gap-2 rounded-full bg-pink-600 px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-pink-700 cursor-pointer">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">analytics</span>
                                    <span>Hitung Z-score WHO</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <p class="mt-4 flex items-center gap-1.5 text-xs text-stone-600">
                        <span class="material-symbols-outlined text-[15px] text-pink-700" aria-hidden="true">info</span>
                        <span>Untuk anak di bawah 24 bulan, tinggi badan diukur secara terlentang.</span>
                    </p>
                </div>

                {{-- Right Column: Result Panel --}}
                <div id="resultBox" class="lg:col-span-5 rounded-[19px] bg-[#fffafd] p-6 sm:p-7 transition-shadow duration-300">
                    <div class="mb-4 flex items-start gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-pink-100 text-xs font-bold text-pink-700">2</span>
                        <div>
                            <h3 class="text-base font-bold text-stone-900">Hasil Analisis</h3>
                            <p class="text-xs text-stone-600">Ringkasan indikator dan posisi Z-score pertumbuhan</p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-dashed border-[#cdcac0] p-4 sm:p-5">
                        <div class="grid grid-cols-[minmax(105px,auto)_1fr] gap-x-3 gap-y-1.5 text-xs sm:text-sm">
                            <div class="text-stone-600">Jenis Kelamin:</div>
                            <div id="resultGender" class="text-right font-semibold text-stone-900">-</div>

                            <div class="text-stone-600">Usia:</div>
                            <div id="resultAge" class="text-right font-semibold text-stone-900">-</div>

                            <div class="text-stone-600">Berat / Tinggi:</div>
                            <div id="resultMeasure" class="text-right font-semibold tabular-nums text-stone-900">-</div>

                            <div class="text-stone-600">Posisi Ukur:</div>
                            <div id="resultPosition" class="text-right font-semibold text-stone-900">-</div>
                        </div>

                        <div class="mt-3.5 border-t border-stone-200 pt-3.5">
                            <h4 class="mb-2.5 text-xs sm:text-sm font-bold text-stone-900">Indikator WHO (Z-score)</h4>
                            <div class="grid grid-cols-[minmax(85px,auto)_1fr] gap-x-3 gap-y-1.5 text-xs sm:text-sm">
                                <div class="text-stone-700">BB/U</div>
                                <div id="resultBbu" class="text-right font-semibold tabular-nums text-stone-900">-</div>

                                <div id="resultHeightIndicatorLabel" class="text-stone-700">PB/U</div>
                                <div id="resultPbu" class="text-right font-semibold tabular-nums text-stone-900">-</div>

                                <div id="resultWeightHeightIndicatorLabel" class="text-stone-700">BB/PB</div>
                                <div id="resultBbpb" class="text-right font-semibold tabular-nums text-stone-900">-</div>

                                <div class="text-stone-700">LK/U</div>
                                <div id="resultLku" class="text-right font-semibold text-stone-500">Tidak tersedia / di luar rentang</div>

                                <div class="text-stone-700">LiLA/U</div>
                                <div id="resultLilau" class="text-right font-semibold text-stone-500">Tidak tersedia / di luar rentang</div>
                            </div>

                            <p id="correctedText" class="mt-3 text-xs text-stone-500">Panjang/tinggi terkoreksi: -</p>
                            <p id="calcNote" class="mt-2 text-xs leading-relaxed text-stone-600">
                                Hasil merupakan skrining pertumbuhan, bukan diagnosis klinis. LiLA/U dan LK/U tidak digunakan sebagai diagnosis stunting.
                            </p>
                        </div>
                    </div>

                    <div class="mt-3.5 flex items-center justify-between gap-4 border-t border-stone-200 pt-3.5 text-sm">
                        <span id="summaryIndicatorLabel" class="text-stone-600">Z-Score (PB/U):</span>
                        <span id="summaryIndicatorValue" class="font-extrabold tabular-nums text-stone-900">-</span>
                    </div>

                    {{-- Visualisasi hanya menggunakan nilai P(B)/U yang dikembalikan API, tidak menghitung ulang. --}}
                    <div id="zScorePanel" class="mt-4 rounded-xl border border-stone-200 bg-white p-4 sm:p-5" aria-live="polite">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h4 class="text-sm font-bold text-stone-900">Posisi Z-score tinggi menurut usia</h4>
                            <span id="zScoreVisualValue" class="rounded-lg bg-stone-100 px-2.5 py-1 text-xs font-bold tabular-nums text-stone-700">Belum dihitung</span>
                        </div>
                        <p class="mt-1 text-xs leading-relaxed text-stone-600">Penanda menunjukkan hasil PB/U atau TB/U pada skala −3 sampai +3 SD. Garis putus-putus menandai batas −2 SD.</p>

                        <div class="mt-5 px-1.5">
                            <div class="relative h-3 rounded-full bg-stone-200" aria-hidden="true">
                                <div class="absolute inset-y-0 left-0 w-[16.6667%] rounded-l-full bg-rose-200"></div>
                                <div class="absolute -top-1 -bottom-1 left-[16.6667%] border-l-2 border-dashed border-rose-500"></div>
                                <span id="zScoreMarker"
                                      class="absolute -top-1.5 h-6 w-2 -translate-x-1/2 rounded-full bg-stone-900 opacity-0 ring-2 ring-white"
                                      style="left: 50%"></span>
                            </div>
                            <div class="relative mt-2 h-4 text-[11px] font-semibold tabular-nums text-stone-600">
                                <span class="absolute left-0">−3</span>
                                <span class="absolute left-[16.6667%] -translate-x-1/2">−2</span>
                                <span class="absolute left-1/2 -translate-x-1/2">0</span>
                                <span class="absolute left-[83.3333%] -translate-x-1/2">+2</span>
                                <span class="absolute right-0">+3</span>
                            </div>
                        </div>
                        <p id="zScoreVisualNote" class="mt-3 text-xs leading-relaxed text-stone-600">Isi data dan tekan Hitung Z-score WHO untuk melihat penanda.</p>
                    </div>

                    <div class="mt-4 rounded-xl border border-pink-100 bg-pink-50 p-4">
                        <p class="text-sm font-bold text-stone-900">Tentang standar WHO</p>
                        <p class="mt-1 text-xs leading-relaxed text-stone-700">PB/U dan TB/U dipakai untuk skrining pertumbuhan linier menurut usia. Hasil ini bukan diagnosis medis; diskusikan hasil yang mengkhawatirkan dengan tenaga kesehatan.</p>
                        <a href="https://www.who.int/tools/child-growth-standards" target="_blank" rel="noopener noreferrer"
                           class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-pink-700 hover:text-pink-800 hover:underline">
                            <span>Lihat referensi pertumbuhan WHO</span>
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">open_in_new</span>
                        </a>
                    </div>

                    <div id="statusCard" class="mt-3.5 rounded-2xl border border-pink-200 bg-pink-50 px-4 py-4 text-center transition-colors duration-300">
                        <p id="statusCardLabel" class="text-xs font-bold uppercase tracking-wide text-pink-700">Indikator Stunting (PB/U)</p>
                        <p id="statusCardValue" class="mt-1 text-lg sm:text-xl font-extrabold text-pink-900">Belum dihitung</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= 3. RESEP MPASI SEHAT ================= --}}
    <section id="resep-mpasi" class="bg-[#f6f4ec] py-16 md:py-20 scroll-mt-24">
        <div class="mx-auto max-w-300 px-4 sm:px-6">
            <div class="mb-9 flex flex-col md:flex-row md:items-end justify-between gap-4" data-reveal>
                <div>
                    <span class="sg-eyebrow">Inspirasi Menu Si Kecil</span>
                    <h2 class="mt-2 text-3xl sm:text-[38px] leading-tight tracking-tight text-stone-900">Resep MPASI Sehat</h2>
                    <p class="mt-2 max-w-xl text-sm sm:text-[15px] text-stone-600">Ide menu sesuai tahapan usia dan kebutuhan buah hati.</p>
                </div>
                <a href="{{ route('public.resep.index') }}"
                   class="group inline-flex items-center gap-1.5 text-sm font-bold text-pink-700 hover:text-pink-800 whitespace-nowrap">
                    <span>Lihat Semua Resep</span>
                    <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if ($resepTerbaru->isEmpty())
                <div class="rounded-3xl border border-[#eadedb] bg-white p-8 text-center text-stone-600" data-reveal>
                    <span class="material-symbols-outlined text-4xl text-pink-300" aria-hidden="true">restaurant</span>
                    <p class="mt-2 font-bold text-stone-800">Belum ada resep MPASI.</p>
                    <p class="mt-1 text-sm">Resep akan tampil setelah admin menambahkannya.</p>
                </div>
            @else
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-6">
                    @foreach ($resepTerbaru as $resep)
                        <div data-reveal data-delay="{{ ($loop->index % 3) * 80 }}" class="min-w-0">
                            @include('landing.partials.recipeCard', ['resep' => $resep])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
    
    {{-- ================= 4. EDUKASI KESEHATAN ANAK (1 FEATURED + 3 GRID) ================= --}}
    <section id="informasi-kesehatan" class="bg-[#fffdfa] py-16 md:py-20 scroll-mt-24">
        <div class="mx-auto max-w-300 px-4 sm:px-6">
            <div class="mb-9 flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-reveal>
                <div>
                    <span class="sg-eyebrow">Pengetahuan untuk Orang Tua</span>
                    <h2 class="mt-2 text-3xl sm:text-[38px] leading-tight tracking-tight text-stone-900">Edukasi Kesehatan Anak</h2>
                    <p class="mt-2 text-sm sm:text-[15px] text-stone-600">Informasi praktis untuk mendukung tumbuh kembang anak.</p>
                </div>
                <a href="{{ route('public.informasi.index') }}"
                   class="group inline-flex items-center gap-1.5 text-sm font-bold text-pink-700 hover:text-pink-800 whitespace-nowrap">
                    <span>Baca Semua Artikel</span>
                    <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

           @if ($artikelTerbaru->isEmpty())
                <div class="rounded-3xl border border-[#eadedb] bg-pink-50/50 p-8 text-center text-stone-600" data-reveal>
                    <span class="material-symbols-outlined text-4xl text-pink-300" aria-hidden="true">article</span>
                    <p class="mt-2 font-bold text-stone-800">Belum ada artikel kesehatan.</p>
                    <p class="mt-1 text-sm">Artikel akan tampil setelah admin menambahkannya.</p>
                </div>
            @else
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-6">
                    @foreach ($artikelTerbaru as $artikel)
                        @php
                            $isFeatured = $loop->first;
                            $wrapperSpan = match (true) {
                                $isFeatured => 'col-span-2 lg:col-span-3',
                                $loop->iteration === 4 => 'col-span-2 lg:col-span-1',
                                default => '',
                            };
                            $revealDelay = $isFeatured ? 0 : (($loop->index - 1) % 3) * 80;
                        @endphp
                        <div class="{{ $wrapperSpan }} min-w-0" data-reveal data-delay="{{ $revealDelay }}">
                            @include('landing.partials.articleCard', [
                                'artikel' => $artikel,
                                'featured' => $isFeatured,
                            ])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ================= 5. BANNER APLIKASI MOBILE ================= --}}
    <div class="px-4 sm:px-6 pb-16 md:pb-20">
        <section id="aplikasi-mobile" aria-labelledby="mobile-heading" data-reveal
                 class="group mx-auto flex max-w-300 flex-col md:flex-row items-start md:items-center justify-between gap-7 rounded-3xl border border-[#eadedb] bg-pink-100 p-7 sm:p-10">
            <div class="min-w-0 flex-1">
                <p class="sg-eyebrow">STUNTGUARD DI GENGGAMAN</p>
                <h2 id="mobile-heading" class="mt-3 text-2xl sm:text-[32px] leading-snug tracking-tight text-stone-900">
                    Temani tumbuh kembangnya,<br>dari aplikasi mobile.
                </h2>
                <p class="mt-2.5 max-w-170 text-sm leading-[1.85] text-[#6b4f5d]">
                    Orang tua dapat mengakses resep MPASI, artikel kesehatan, data anak, dan riwayat pengukuran melalui aplikasi StuntGuard Mobile.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-4">
                    {{-- Ganti URL placeholder di bawah dengan URL APK rilis GitHub Releases proyekmu --}}
                    <a href="https://github.com/USERNAME/stuntguard-mobile/releases/latest/download/stuntguard-mobile.apk"
                       target="_blank"
                       rel="noopener noreferrer"
                       download
                       class="group/dl inline-flex min-h-12 items-center justify-center gap-2.5 rounded-full bg-pink-600 px-6 py-3 text-sm font-bold text-white transition-colors hover:bg-pink-700">
                        <span class="material-symbols-outlined text-[20px] transition-transform duration-200 group-hover/dl:translate-y-0.5" aria-hidden="true">download</span>
                        <span>Unduh Aplikasi Android</span>
                    </a>
                    <span class="text-xs font-semibold text-pink-800/80">Android (.apk) · Gratis</span>
                </div>
            </div>

            <div class="mx-auto md:mx-0 shrink-0 text-center text-xs font-bold text-pink-700">
                <svg class="mx-auto h-46.25 w-37.5 md:h-55 md:w-45 transition-transform duration-300 group-hover:-translate-y-1.5 group-hover:-rotate-2"
                     viewBox="0 0 180 220" role="img" aria-label="Ilustrasi aplikasi StuntGuard di ponsel">
                    <circle cx="90" cy="112" r="83" fill="#efd7df"/>
                    <rect x="43" y="9" width="94" height="192" rx="19" fill="#852641"/>
                    <rect x="49" y="16" width="82" height="178" rx="14" fill="#fffaf8"/>
                    <rect x="72" y="17" width="36" height="7" rx="3.5" fill="#852641"/>
                    <rect x="49" y="39" width="82" height="51" fill="#ac3156"/>
                    <path d="M90 76s-17-10-17-20c0-9 12-12 17-3 5-9 17-6 17 3 0 10-17 20-17 20Z" fill="#fffaf8"/>
                    <rect x="59" y="103" width="62" height="25" rx="6" fill="#f6e3e7"/>
                    <rect x="59" y="138" width="27" height="27" rx="6" fill="#e4e9dd"/>
                    <rect x="94" y="138" width="27" height="27" rx="6" fill="#f6e3e7"/>
                    <path d="M67 116h17m8 0h21" stroke="#ac3156" stroke-width="3" stroke-linecap="round"/>
                    <rect x="77" y="182" width="26" height="3" rx="1.5" fill="#852641"/>
                </svg>
                <span class="mt-1.5 block">StuntGuard Mobile</span>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    let selectedGender = 'boy';

    function setGender(gender) {
        selectedGender = gender;
        const genderGroup = document.getElementById('genderGroup');
        const btnBoy = document.getElementById('btnBoy');
        const btnGirl = document.getElementById('btnGirl');
        const active = ['text-white'];
        const inactive = ['text-stone-600', 'hover:text-pink-700'];

        if (genderGroup) {
            genderGroup.dataset.active = gender;
        }

        for (const [button, chosen] of [[btnBoy, gender === 'boy'], [btnGirl, gender === 'girl']]) {
            button.classList.remove(...(chosen ? inactive : active));
            button.classList.add(...(chosen ? active : inactive));
            button.setAttribute('aria-pressed', String(chosen));
        }
    }

    function scoreText(item) {
        return item && item.z_score !== null ? `${Number(item.z_score).toFixed(2)} SD` : 'Tidak tersedia / di luar rentang';
    }

    function statusTheme(status) {
        const text = String(status || '').toLowerCase();

        if (text.includes('sangat pendek')) {
            return {
                card: ['bg-rose-50', 'border-rose-200'],
                title: ['text-rose-700'],
                value: ['text-rose-900'],
            };
        }

        if (text.includes('pendek')) {
            return {
                card: ['bg-amber-50', 'border-amber-200'],
                title: ['text-amber-700'],
                value: ['text-amber-900'],
            };
        }

        if (text.includes('normal')) {
            return {
                card: ['bg-emerald-50', 'border-emerald-200'],
                title: ['text-emerald-700'],
                value: ['text-emerald-900'],
            };
        }

        if (text.includes('tinggi')) {
            return {
                card: ['bg-cyan-50', 'border-cyan-200'],
                title: ['text-cyan-700'],
                value: ['text-cyan-900'],
            };
        }

        return {
            card: ['bg-stone-50', 'border-stone-200'],
            title: ['text-stone-600'],
            value: ['text-stone-900'],
        };
    }

    const nutritionForm = document.getElementById('nutriForm');

    nutritionForm?.addEventListener('submit', async (event) => {
        event.preventDefault();

        const errorBox = document.getElementById('guestCalcError');
        const submitButton = nutritionForm.querySelector('[type="submit"]');
        const resultBox = document.getElementById('resultBox');

        errorBox.classList.add('hidden');
        errorBox.textContent = '';

        if (!nutritionForm.reportValidity()) {
            return;
        }

        const payload = {
            jenis_kelamin: selectedGender === 'boy' ? 'L' : 'P',
            usia_bulan: document.getElementById('inputAge').value,
            berat: document.getElementById('inputWeight').value,
            tinggi: document.getElementById('inputHeight').value,
            posisi_badan: document.getElementById('inputPosition').value,
        };

        submitButton.disabled = true;
        submitButton.classList.add('opacity-70', 'cursor-not-allowed');

        try {
            const response = await fetch(@json(route('public.kalkulator.calculate')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(payload),
            });

            const data = await response.json();

            if (!response.ok) {
                const errors = data.errors ? Object.values(data.errors).flat().join(' ') : null;
                throw new Error(errors || data.message || 'Perhitungan gagal.');
            }

            const historyNotice = document.getElementById('historyNotice');
            if (historyNotice) {
                historyNotice.textContent = data.riwayat ?? '';
            }

            document.getElementById('resultGender').textContent = data.jenis_kelamin_label;
            document.getElementById('resultAge').textContent = `${data.usia_bulan} Bulan`;
            document.getElementById('resultMeasure').textContent = `${Number(data.berat).toFixed(1)} kg / ${Number(data.tinggi_input).toFixed(1)} cm`;
            document.getElementById('resultPosition').textContent = data.posisi_badan_label;

            document.getElementById('resultHeightIndicatorLabel').textContent = data.indikator_tinggi;
            document.getElementById('resultWeightHeightIndicatorLabel').textContent = data.indikator_proporsi;
            document.getElementById('resultBbu').textContent = scoreText(data.bbu);
            document.getElementById('resultPbu').textContent = scoreText(data.pbu);
            document.getElementById('resultBbpb').textContent = scoreText(data.bbpb);
            document.getElementById('resultLku').textContent = scoreText(data.lku);
            document.getElementById('resultLilau').textContent = scoreText(data.lilau);
            document.getElementById('correctedText').textContent = `Panjang/tinggi terkoreksi: ${Number(data.panjang_tinggi_terkoreksi).toFixed(1)} cm`;
            document.getElementById('calcNote').textContent = data.catatan;
            document.getElementById('summaryIndicatorLabel').textContent = `Z-Score (${data.indikator_tinggi}):`;
            document.getElementById('summaryIndicatorValue').textContent = scoreText(data.pbu);
            document.getElementById('statusCardLabel').textContent = `Indikator Stunting (${data.indikator_tinggi})`;
            document.getElementById('statusCardValue').textContent = data.ringkasan;

            // Grafik ringkas hanya memvisualisasikan data.pbu dari server.
            const visualValue = document.getElementById('zScoreVisualValue');
            const visualMarker = document.getElementById('zScoreMarker');
            const visualNote = document.getElementById('zScoreVisualNote');
            const score = data.pbu?.z_score;
            const zScore = score === null || score === undefined || score === '' ? NaN : Number(score);

            if (Number.isFinite(zScore)) {
                const pct = ((Math.max(-3, Math.min(3, zScore)) + 3) / 6) * 100;
                visualValue.textContent = `${zScore.toFixed(2)} SD`;
                visualMarker.classList.remove('opacity-0');
                visualMarker.classList.add('opacity-100');
                requestAnimationFrame(() => {
                    visualMarker.style.left = `${pct}%`;
                });
                visualNote.textContent = (zScore < -3 || zScore > 3)
                    ? 'Hasil berada di luar skala ilustrasi (−3 hingga +3 SD); lihat angka tepatnya di atas.'
                    : 'Penanda menggambarkan posisi nilai Z-score pada rentang ilustrasi, bukan diagnosis medis.';
            } else {
                visualValue.textContent = 'Tidak tersedia';
                visualMarker.classList.add('opacity-0');
                visualMarker.classList.remove('opacity-100');
                visualNote.textContent = 'Posisi Z-score belum dapat divisualisasikan karena data tidak tersedia atau di luar rentang.';
            }

            const theme = statusTheme(data.ringkasan);
            const statusCard = document.getElementById('statusCard');
            const statusCardLabel = document.getElementById('statusCardLabel');
            const statusCardValue = document.getElementById('statusCardValue');

            statusCard.className = 'mt-3.5 rounded-2xl border px-4 py-4 text-center transition-colors duration-300';
            statusCard.classList.add(...theme.card);
            statusCardLabel.className = 'text-xs font-bold uppercase tracking-wide';
            statusCardLabel.classList.add(...theme.title);
            statusCardValue.className = 'mt-1 text-lg sm:text-xl font-extrabold';
            statusCardValue.classList.add(...theme.value);

            void statusCard.offsetWidth;
            statusCard.classList.add('is-updated');

            resultBox.classList.add('ring-2', 'ring-pink-300');
            setTimeout(() => resultBox.classList.remove('ring-2', 'ring-pink-300'), 800);
            resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } catch (error) {
            errorBox.textContent = error.message || 'Gagal terhubung ke server.';
            errorBox.classList.remove('hidden');
        } finally {
            submitButton.disabled = false;
            submitButton.classList.remove('opacity-70', 'cursor-not-allowed');
        }
    });
</script>
@endpush