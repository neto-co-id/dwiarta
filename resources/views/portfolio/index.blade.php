@extends('layouts.app')
@section('title', 'Portofolio')
@section('meta_description', 'Koleksi dokumentasi foto dan video dari berbagai proyek Dwiarta Studio — pernikahan, komersial, fashion, dan lebih banyak lagi.')

@section('content')

{{-- ═══════════════════════════════════════════
     VIDEO LIGHTBOX — Alpine root wraps everything
     so lightbox state is accessible from cards
     ═══════════════════════════════════════════ --}}
<div
    x-data="{
        lightbox: false,
        embedUrl: '',
        openVideo(url) {
            this.embedUrl = url;
            this.lightbox = true;
            document.body.style.overflow = 'hidden';
        },
        closeVideo() {
            this.lightbox = false;
            this.embedUrl = '';
            document.body.style.overflow = '';
        }
    }"
    @keydown.escape.window="closeVideo()"
>

{{-- ═══════════════════════════════════════════
     SECTION 1 — PAGE HERO
     ═══════════════════════════════════════════ --}}
<section class="relative bg-graphite pt-32 md:pt-40 pb-16 film-grain vignette overflow-hidden">

    {{-- Decorative accent lines --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-gold/5 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 rounded-full bg-gold/4 blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-px h-full bg-gradient-to-b from-transparent via-white/4 to-transparent"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-5 sm:px-8">

        {{-- Eyebrow --}}
        <p class="reveal mb-4 text-xs font-medium uppercase tracking-widest text-gold">
            Portofolio
        </p>

        {{-- Heading --}}
        <h1 class="reveal display text-4xl sm:text-5xl md:text-6xl text-bone leading-[1.05] text-balance max-w-2xl mb-5" style="transition-delay:.08s">
            Setiap Karya,<br>
            <em class="not-italic text-gold">Satu Cerita</em>
        </h1>

        {{-- Subtext --}}
        <p class="reveal text-mist text-base sm:text-lg max-w-xl leading-relaxed" style="transition-delay:.16s">
            Koleksi dokumentasi foto dan video dari berbagai proyek kami
        </p>

        {{-- Stat strip --}}
        <div class="reveal mt-10 flex items-center gap-8 text-sm" style="transition-delay:.24s">
            <div>
                <span class="display text-2xl text-bone">{{ $portfolios->total() }}</span>
                <span class="ml-2 text-mist">Karya</span>
            </div>
            @if($categories->isNotEmpty())
                <div class="w-px h-8 bg-white/10" aria-hidden="true"></div>
                <div>
                    <span class="display text-2xl text-bone">{{ $categories->count() }}</span>
                    <span class="ml-2 text-mist">Kategori</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Bottom gold rule --}}
    <div class="gold-rule mt-12 mx-5 sm:mx-8 max-w-7xl md:mx-auto opacity-40" aria-hidden="true"></div>
</section>


{{-- ═══════════════════════════════════════════
     SECTION 2 — FILTER BAR
     ═══════════════════════════════════════════ --}}
@php
    $baseQuery = array_filter([
        'kategori'    => optional($activeCategory)->slug,
        'subkategori' => optional($activeSub)->slug,
        'jenis'       => $type,
    ]);
@endphp

<div class="sticky top-[65px] z-30 bg-graphite/80 backdrop-blur-xl border-b border-white/5 py-4">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">

        {{-- Main row: category pills + type toggle --}}
        <div class="flex items-start justify-between gap-4 flex-wrap">

            {{-- Category pills --}}
            <div class="flex items-center gap-2 flex-wrap">

                {{-- "Semua" pill --}}
                @php
                    $allCatQuery = array_filter(['jenis' => $type]);
                    $isAllActive = is_null($activeCategory);
                @endphp
                <a
                    href="{{ route('portfolio.index', $allCatQuery) }}"
                    class="rounded-full px-4 py-1.5 text-sm transition {{ $isAllActive ? 'bg-gold text-ink font-medium' : 'border border-white/10 text-mist hover:text-bone hover:border-white/25' }}"
                >
                    Semua
                </a>

                @foreach($categories as $cat)
                    @php
                        $catQuery = array_filter(['kategori' => $cat->slug, 'jenis' => $type]);
                        $catActive = optional($activeCategory)->slug === $cat->slug;
                    @endphp
                    <a
                        href="{{ route('portfolio.index', $catQuery) }}"
                        class="rounded-full px-4 py-1.5 text-sm transition {{ $catActive ? 'bg-gold text-ink font-medium' : 'border border-white/10 text-mist hover:text-bone hover:border-white/25' }}"
                    >
                        {{ $cat->name }}
                        @if($cat->portfolios_count > 0)
                            <span class="{{ $catActive ? 'opacity-60' : 'opacity-40' }} text-xs ml-0.5">({{ $cat->portfolios_count }})</span>
                        @endif
                    </a>
                @endforeach
            </div>

            {{-- Type segmented control --}}
            <div class="flex items-center rounded-full border border-white/10 p-0.5 shrink-0" role="group" aria-label="Filter jenis">
                @php
                    $typeLinks = [
                        null    => 'Semua',
                        'photo' => 'Foto',
                        'video' => 'Video',
                    ];
                @endphp
                @foreach($typeLinks as $val => $label)
                    @php
                        $tq = array_filter([
                            'kategori'    => optional($activeCategory)->slug,
                            'subkategori' => optional($activeSub)->slug,
                            'jenis'       => $val,
                        ]);
                        $typeActive = $type === $val;
                    @endphp
                    <a
                        href="{{ route('portfolio.index', $tq) }}"
                        class="rounded-full px-4 py-1.5 text-xs transition {{ $typeActive ? 'bg-gold text-ink font-semibold' : 'text-mist hover:text-bone' }}"
                    >{{ $label }}</a>
                @endforeach
            </div>
        </div>

        {{-- Subcategory pills (conditional) --}}
        @if($subcategories->isNotEmpty())
            <div class="mt-3 pt-3 border-t border-white/5 flex items-center gap-2 flex-wrap">
                <span class="text-xs text-mist/60 mr-1">Sub:</span>

                @php
                    $noSubQuery = array_filter(['kategori' => optional($activeCategory)->slug, 'jenis' => $type]);
                @endphp
                <a
                    href="{{ route('portfolio.index', $noSubQuery) }}"
                    class="rounded-full px-3 py-1 text-xs transition {{ is_null($activeSub) ? 'bg-white/10 text-bone' : 'text-mist hover:text-bone' }}"
                >Semua</a>

                @foreach($subcategories as $sub)
                    @php
                        $subQuery = array_filter(['kategori' => optional($activeCategory)->slug, 'subkategori' => $sub->slug, 'jenis' => $type]);
                        $subActive = optional($activeSub)->slug === $sub->slug;
                    @endphp
                    <a
                        href="{{ route('portfolio.index', $subQuery) }}"
                        class="rounded-full px-3 py-1 text-xs transition {{ $subActive ? 'bg-white/10 text-bone' : 'text-mist hover:text-bone' }}"
                    >{{ $sub->name }}</a>
                @endforeach
            </div>
        @endif
    </div>
</div>


{{-- ═══════════════════════════════════════════
     SECTION 3 — PORTFOLIO GRID
     ═══════════════════════════════════════════ --}}
<section class="py-16 px-5 sm:px-8 max-w-7xl mx-auto">

    @if($portfolios->isEmpty())

        {{-- ── EMPTY STATE ── --}}
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <div class="mb-6 w-20 h-20 rounded-full bg-stone flex items-center justify-center">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" class="text-mist" aria-hidden="true">
                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                    <circle cx="12" cy="13" r="4"/>
                </svg>
            </div>
            <h2 class="display text-2xl text-bone mb-2">Belum ada karya</h2>
            <p class="text-mist text-sm max-w-xs leading-relaxed">
                @if($activeCategory)
                    Belum ada karya di kategori <span class="text-bone">{{ $activeCategory->name }}</span> saat ini.
                @else
                    Belum ada karya yang dipublikasikan saat ini.
                @endif
            </p>
            @if($activeCategory)
                <a
                    href="{{ route('portfolio.index') }}"
                    class="mt-6 rounded-full border border-white/15 px-5 py-2 text-sm text-mist hover:text-bone hover:border-white/30 transition"
                >
                    Lihat semua karya
                </a>
            @endif
        </div>

    @else

        {{-- ── MASONRY GRID ── --}}
        <div class="columns-1 sm:columns-2 lg:columns-3 gap-5 reveal-stagger">

            @foreach($portfolios as $portfolio)

                @php
                    $imageUrl = $portfolio->displayImageUrl();
                    $embedUrl = $portfolio->isVideo() ? $portfolio->embedVideoUrl() : null;
                    $hasVideo  = $portfolio->isVideo() && $embedUrl;
                @endphp

                <div
                    class="mb-5 break-inside-avoid bg-stone rounded-xl overflow-hidden group cursor-pointer relative"
                    @if($hasVideo)
                        @click="openVideo('{{ $embedUrl }}')"
                        role="button"
                        tabindex="0"
                        @keydown.enter="openVideo('{{ $embedUrl }}')"
                        aria-label="Putar video: {{ $portfolio->name }}"
                    @endif
                >

                    {{-- ── Card image / placeholder ── --}}
                    @if($imageUrl)
                        <div class="relative overflow-hidden">
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $portfolio->name }}"
                                class="w-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                loading="lazy"
                                decoding="async"
                            >
                            {{-- Subtle inner vignette on image --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent pointer-events-none"></div>
                        </div>
                    @else
                        <div class="w-full aspect-[4/3] bg-charcoal flex items-center justify-center">
                            <div class="text-center">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="text-mist/40 mx-auto mb-2" aria-hidden="true">
                                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                    <circle cx="12" cy="13" r="4"/>
                                </svg>
                                <p class="text-mist/50 text-xs">{{ optional($portfolio->category)->name }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- ── Video play button overlay ── --}}
                    @if($hasVideo)
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="glass rounded-full w-14 h-14 flex items-center justify-center border border-white/20 shadow-xl shadow-black/40 group-hover:scale-110 transition-transform duration-300">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="white" class="ml-1" aria-hidden="true">
                                    <polygon points="5,3 19,12 5,21"/>
                                </svg>
                            </div>
                        </div>
                    @endif

                    {{-- ── Featured badge ── --}}
                    @if($portfolio->is_featured)
                        <div class="absolute top-3 right-3 flex items-center gap-1 rounded-full bg-gold/90 backdrop-blur-sm text-ink text-[10px] font-semibold uppercase tracking-wider px-2.5 py-1 shadow-lg" aria-label="Pilihan editor">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            Pilihan
                        </div>
                    @endif

                    {{-- ── Caption overlay (hover) ── --}}
                    <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-ink/90 via-ink/50 to-transparent p-4 pt-10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                        <p class="text-bone font-medium text-sm leading-snug line-clamp-1">{{ $portfolio->name }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            @if(optional($portfolio->category)->name)
                                <span class="text-gold text-xs">{{ $portfolio->category->name }}</span>
                            @endif
                            @if(optional($portfolio->subcategory)->name)
                                <span class="text-mist/50 text-xs" aria-hidden="true">·</span>
                                <span class="text-mist text-xs">{{ $portfolio->subcategory->name }}</span>
                            @endif
                        </div>
                        @if($portfolio->client_name)
                            <p class="text-mist/60 text-xs mt-1">{{ $portfolio->client_name }}</p>
                        @endif
                    </div>

                </div>{{-- /card --}}

            @endforeach

        </div>{{-- /masonry grid --}}

        {{-- ── PAGINATION ── --}}
        @if($portfolios->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $portfolios->appends(request()->query())->links() }}
            </div>
        @endif

    @endif

</section>


{{-- ═══════════════════════════════════════════
     SECTION 4 — VIDEO LIGHTBOX MODAL
     ═══════════════════════════════════════════ --}}
<div
    x-show="lightbox"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-8"
    role="dialog"
    aria-modal="true"
    aria-label="Pemutar video"
>
    {{-- Backdrop --}}
    <div
        class="absolute inset-0 bg-ink/90 backdrop-blur-md"
        @click="closeVideo()"
        aria-hidden="true"
    ></div>

    {{-- Modal content --}}
    <div
        class="relative w-full max-w-3xl"
        x-show="lightbox"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
    >
        {{-- Close button --}}
        <button
            @click="closeVideo()"
            class="absolute -top-12 right-0 flex items-center gap-2 text-mist hover:text-bone text-sm transition"
            aria-label="Tutup video"
        >
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
            Tutup
        </button>

        {{-- Iframe wrapper --}}
        <div class="relative aspect-video w-full rounded-xl overflow-hidden glass border border-white/10 shadow-2xl shadow-black/70">
            <template x-if="lightbox">
                <iframe
                    :src="embedUrl"
                    class="absolute inset-0 w-full h-full"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen
                    title="Video portofolio"
                ></iframe>
            </template>
        </div>
    </div>

</div>{{-- /lightbox --}}

</div>{{-- /Alpine root --}}

@endsection

@push('scripts')
<script>
// Intersection Observer for .reveal and .reveal-stagger entrance animations
(function () {
    const obs = new IntersectionObserver((entries) => {
        entries.forEach(el => {
            if (el.isIntersecting) {
                el.target.classList.add('is-visible');
                obs.unobserve(el.target);
            }
        });
    }, { threshold: 0.08 });

    document.querySelectorAll('.reveal, .reveal-stagger').forEach(el => obs.observe(el));
})();
</script>
@endpush
