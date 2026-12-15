@php
    $urlFoto = $resep->gambar
        ? asset(ltrim($resep->gambar, '/'))
        : null;
@endphp

<article class="sg-recipe-card group flex h-full flex-col overflow-hidden rounded-[20px] border border-stone-200 bg-white transition-all duration-200 hover:-translate-y-1 hover:border-pink-300 hover:shadow-lg focus-within:-translate-y-1 focus-within:border-pink-400">
    <a href="{{ route('public.resep.show', $resep) }}"
       class="sg-card-media relative flex h-33.75 sm:h-51.25 w-full items-center justify-center overflow-hidden bg-[#eee2d1]"
       aria-label="Lihat resep {{ $resep->nama_resep }}">
        @if ($urlFoto)
            <img src="{{ $urlFoto }}" alt="{{ $resep->nama_resep }}" loading="lazy"
                 class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
        @else
            <svg class="sg-placeholder-art transition-transform duration-300 group-hover:scale-105" aria-hidden="true" viewBox="0 0 280 180">
                <ellipse cx="140" cy="151" rx="85" ry="11" fill="#695440" opacity=".1"/>
                <path d="M56 78q8 74 84 74t84-74" fill="#b86272"/>
                <ellipse cx="140" cy="78" rx="84" ry="29" fill="#fffaf0"/>
                <ellipse cx="140" cy="79" rx="70" ry="22" fill="#e3bb78"/>
                <path d="M101 76l15-9 11 13-15 8zm47-11 19 5-5 15-17-4z" fill="#c67a47"/>
                <path d="M126 67l6-9 9 8-6 9m41 8 7-9 9 8-8 7" fill="#698752"/>
                <path d="m203 63 27-37" stroke="#958271" stroke-width="8" stroke-linecap="round"/>
                <path d="M88 105q14 26 39 29" stroke="#fff" stroke-width="4" fill="none" opacity=".6"/>
            </svg>
        @endif
        <span class="absolute left-2.5 top-2.5 sm:left-3 sm:top-3 rounded-full border border-pink-100 bg-white px-2.5 py-1 text-[10px] sm:text-xs font-bold text-pink-700">
            {{ $resep->kategori_usia }} bln
        </span>
    </a>

    <div class="sg-card-body flex flex-1 flex-col p-3.5 sm:p-5">
        <div>
            <p class="mb-1.5 flex items-center gap-1.5 text-[10px] sm:text-xs font-bold tracking-wide text-pink-700">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">nutrition</span>
                Resep MPASI
            </p>
            <h3 class="line-clamp-2 text-sm sm:text-[18px] font-bold leading-snug text-stone-900">
                <a href="{{ route('public.resep.show', $resep) }}" class="transition-colors hover:text-pink-700">
                    {{ $resep->nama_resep }}
                </a>
            </h3>
            <p class="mt-1.5 text-xs sm:text-sm leading-relaxed text-stone-600 line-clamp-1 sm:line-clamp-none">
                {{ count($resep->bahan ?? []) }} bahan <span class="px-0.5 text-stone-400">·</span> {{ count($resep->cara_pembuatan ?? []) }} langkah
            </p>
        </div>

        <div class="sg-card-nutrition mt-3 sm:mt-4 grid grid-cols-2 gap-2 rounded-xl border border-[#eadedb] bg-pink-50 p-2.5 sm:p-3">
            <div>
                <p class="text-[10px] sm:text-xs font-medium text-stone-600 truncate">Energi</p>
                <p class="mt-0.5 text-xs sm:text-base font-extrabold text-stone-900">
                    {{ number_format($resep->kalori ?? 0, 0, ',', '.') }}
                    <span class="text-[10px] sm:text-xs font-medium text-stone-600">kkal</span>
                </p>
            </div>
            <div class="border-l border-pink-200 pl-2 sm:pl-3">
                <p class="text-[10px] sm:text-xs font-medium text-stone-600 truncate">Protein</p>
                <p class="mt-0.5 text-xs sm:text-base font-extrabold text-stone-900">
                    {{ $resep->protein ?? 0 }}
                    <span class="text-[10px] sm:text-xs font-medium text-stone-600">g</span>
                </p>
            </div>
        </div>

        <div class="mt-auto pt-3 sm:pt-4">
            <div class="flex flex-wrap gap-x-3 gap-y-1 text-[11px] sm:text-xs font-medium text-stone-600">
                <span class="inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-[15px] text-pink-700" aria-hidden="true">schedule</span>
                    {{ $resep->waktu_memasak }} mnt
                </span>
                <span class="inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-[15px] text-pink-700" aria-hidden="true">restaurant</span>
                    {{ $resep->porsi }} porsi
                </span>
            </div>
            <div class="mt-3 border-t border-stone-100 pt-3">
                <a href="{{ route('public.resep.show', $resep) }}"
                   class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-pink-700 transition-colors hover:text-pink-800">
                    <span>Lihat detail</span>
                    <span class="material-symbols-outlined text-[16px] sm:text-[18px] transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</article>