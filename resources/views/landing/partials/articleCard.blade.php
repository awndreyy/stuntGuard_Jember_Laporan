@php
    $featured = $featured ?? false;
    $urlFoto = $artikel->thumbnail
        ? (\Illuminate\Support\Str::startsWith($artikel->thumbnail, ['http://', 'https://'])
            ? $artikel->thumbnail
            : asset(ltrim($artikel->thumbnail, '/')))
        : null;
@endphp

<article class="sg-article-card {{ $featured ? 'is-featured sm:flex-row' : '' }} group flex h-full flex-col overflow-hidden rounded-[20px] border border-stone-200 bg-white transition-all duration-200 hover:-translate-y-1 hover:border-pink-300 hover:shadow-lg focus-within:-translate-y-1 focus-within:border-pink-400">
    <a href="{{ route('public.informasi.show', $artikel) }}"
       class="sg-card-media relative flex w-full items-center justify-center overflow-hidden bg-pink-100 {{ $featured ? 'h-47.5 sm:h-auto sm:min-h-67.5 sm:w-[42%] shrink-0' : 'h-33.75 sm:h-50' }}"
       aria-label="Baca {{ $artikel->judul }}">
        @if ($urlFoto)
            <img class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                 src="{{ $urlFoto }}" alt="{{ $artikel->judul }}" loading="lazy">
        @else
            <svg class="sg-placeholder-art transition-transform duration-300 group-hover:scale-105" aria-hidden="true" viewBox="0 0 280 180">
                <circle cx="140" cy="90" r="67" fill="#fffaf0" opacity=".7"/>
                <path d="M76 43q35-7 64 15 29-22 64-15v99q-35-8-64 13-29-21-64-13z" fill="#fffdf7" stroke="#92776a" stroke-width="2"/>
                <path d="M140 59v95M89 69l35 9m-35 8 35 9m-35 8 35 9m34-34 32-9m-32 27 32-9m-32 27 32-9" stroke="#bca594" stroke-width="3" stroke-linecap="round"/>
            </svg>
        @endif
        <span class="absolute left-2.5 top-2.5 sm:left-3 sm:top-3 rounded-full border border-pink-100 bg-white px-2.5 py-1 text-[10px] sm:text-xs font-bold text-pink-700">
            {{ $artikel->category }}
        </span>
    </a>

    <div class="sg-card-body flex flex-1 flex-col {{ $featured ? 'p-5 sm:p-8' : 'p-3.5 sm:p-5' }}">
        <div>
            <p class="mb-1.5 sm:mb-2 flex items-center gap-1.5 text-[10px] sm:text-xs font-bold tracking-wide text-pink-700">
                <span class="material-symbols-outlined text-[14px] sm:text-[16px]" aria-hidden="true">calendar_month</span>
                {{ $artikel->created_at?->translatedFormat('d M Y') ?? '-' }}
            </p>
            <h3 class="{{ $featured ? 'text-lg sm:text-2xl' : 'line-clamp-2 text-sm sm:text-[18px]' }} font-bold leading-snug text-stone-900">
                <a href="{{ route('public.informasi.show', $artikel) }}" class="transition-colors hover:text-pink-700">
                    {{ $artikel->judul }}
                </a>
            </h3>
            <p class="{{ $featured ? 'mt-2.5 max-w-2xl line-clamp-3 text-xs sm:text-[15px]' : 'mt-2 line-clamp-2 sm:line-clamp-3 text-xs sm:text-sm' }} leading-relaxed text-stone-600">
                {{ $artikel->summary }}
            </p>
        </div>

        <div class="mt-auto pt-3 sm:pt-4">
            <div class="border-t border-stone-100 pt-3 sm:pt-4">
                <a href="{{ route('public.informasi.show', $artikel) }}"
                   class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-pink-700 transition-colors hover:text-pink-800">
                    <span>Baca Selengkapnya</span>
                    <span class="material-symbols-outlined text-[16px] sm:text-[18px] transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</article>