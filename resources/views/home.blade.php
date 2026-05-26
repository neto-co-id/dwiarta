@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- ============================================================
     HERO
     ============================================================ --}}
<section class="relative min-h-screen flex flex-col justify-center bg-graphite film-grain vignette overflow-hidden">

    {{-- Ambient glow --}}
    <div class="pointer-events-none absolute -top-32 left-1/2 -translate-x-1/2 w-[700px] h-[500px] rounded-full bg-gold/5 blur-[120px]"></div>
    <div class="pointer-events-none absolute bottom-0 right-0 w-[400px] h-[400px] rounded-full bg-blush/4 blur-[100px]"></div>

    <div class="relative mx-auto max-w-7xl w-full px-5 sm:px-8 pt-32 md:pt-44 pb-20">
        <div class="reveal-stagger max-w-4xl">
            <p class="text-xs uppercase tracking-[0.25em] text-gold mb-6">Studio Foto &amp; Video · Indonesia</p>

            <h1 class="display text-5xl sm:text-6xl md:text-7xl lg:text-[5.5rem] leading-[1.05] text-bone italic text-balance">
                {{ $settings->get('hero_headline', 'Ceritakan Momenmu') }}
            </h1>

            <div class="mt-6 max-w-[180px] gold-rule"></div>

            <p class="mt-7 text-mist text-lg md:text-xl max-w-xl leading-relaxed">
                {{ $settings->get('hero_subheadline', 'Kami abadikan setiap momen dengan estetika sinematik yang tak lekang oleh waktu.') }}
            </p>

            <div class="mt-10 flex flex-wrap items-center gap-4">
                <a href="{{ route('portfolio.index') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-bone/20 px-6 py-3 text-sm text-bone hover:bg-bone hover:text-ink transition">
                    Lihat Portofolio
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
                @php $heroWa = preg_replace('/\D+/', '', (string) $settings->get('contact_wa', '')); @endphp
                @if($heroWa)
                <a href="https://wa.me/{{ $heroWa }}"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 rounded-full bg-gold text-ink px-6 py-3 text-sm font-medium hover:bg-bone transition">
                    Mulai Proyek
                </a>
                @else
                <a href="{{ route('contact.index') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-gold text-ink px-6 py-3 text-sm font-medium hover:bg-bone transition">
                    Mulai Proyek
                </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-mist/40 text-xs tracking-widest uppercase">
        <span>Scroll</span>
        <span class="inline-block h-6 w-px bg-mist/20 animate-pulse"></span>
    </div>
</section>

{{-- ============================================================
     MARQUEE STRIP
     ============================================================ --}}
<div class="overflow-hidden border-y border-white/5 bg-graphite py-5 select-none">
    <div class="marquee whitespace-nowrap" aria-hidden="true">
        @php
        $ticker = str_repeat('Foto · Video · Cinematic · Editorial · Dokumentasi · Pernikahan · Produk · Event · ', 8);
        @endphp
        <span class="mr-8 text-xs uppercase tracking-[0.2em] text-mist/35">{{ $ticker }}</span>
        <span class="mr-8 text-xs uppercase tracking-[0.2em] text-mist/35">{{ $ticker }}</span>
    </div>
</div>

{{-- ============================================================
     FEATURED PORTFOLIOS
     ============================================================ --}}
<section class="py-24 md:py-32 px-5 sm:px-8">
    <div class="mx-auto max-w-7xl">

        <div class="reveal mb-12 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gold mb-3">Karya Pilihan</p>
                <h2 class="display text-3xl md:text-4xl text-bone">Portofolio Terbaru</h2>
            </div>
            <a href="{{ route('portfolio.index') }}"
               class="shrink-0 text-sm text-mist hover:text-bone transition inline-flex items-center gap-1.5 group">
                Lihat Semua Karya
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="group-hover:translate-x-0.5 transition"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($featuredPortfolios->isEmpty())
        <div class="text-center py-20 text-mist">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" class="mx-auto mb-4 text-mist/40"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.5"/><path d="M8 6V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v1"/></svg>
            <p class="text-sm">Portofolio segera hadir.</p>
        </div>
        @else
        <div class="reveal-stagger grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($featuredPortfolios as $portfolio)
            <div class="group relative bg-stone rounded-xl overflow-hidden ring-1 ring-white/5 cursor-pointer">
                {{-- Image area --}}
                <div class="aspect-[4/3] overflow-hidden bg-charcoal relative">
                    @if($portfolio->displayImageUrl())
                    <img src="{{ $portfolio->displayImageUrl() }}"
                         alt="{{ $portfolio->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-mist/30">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.5"/><path d="M8 6V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v1"/></svg>
                    </div>
                    @endif

                    {{-- Video badge --}}
                    @if($portfolio->isVideo())
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="glass rounded-full w-14 h-14 flex items-center justify-center ring-1 ring-white/15">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="white" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Hover caption overlay --}}
                <div class="absolute inset-0 flex flex-col justify-end p-5 bg-gradient-to-t from-black/75 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 pointer-events-none">
                    <p class="text-xs uppercase tracking-widest text-gold mb-1">
                        {{ optional($portfolio->category)->name }}{{ $portfolio->subcategory ? ' · ' . $portfolio->subcategory->name : '' }}
                    </p>
                    <p class="text-bone font-medium leading-snug">{{ $portfolio->name }}</p>
                    @if($portfolio->client_name)
                    <p class="text-mist/70 text-xs mt-0.5">{{ $portfolio->client_name }}</p>
                    @endif
                </div>

                {{-- Featured star --}}
                @if($portfolio->is_featured)
                <div class="absolute top-3 right-3 pointer-events-none">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-gold/90 text-ink" title="Karya Pilihan">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </span>
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif

    </div>
</section>

{{-- ============================================================
     FEATURED PACKAGES
     ============================================================ --}}
<section class="py-24 md:py-32 bg-graphite">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">

        <div class="reveal mb-12 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gold mb-3">Paket Layanan</p>
                <h2 class="display text-3xl md:text-4xl text-bone">Solusi untuk Setiap Momen</h2>
            </div>
            <a href="{{ route('services.index') }}"
               class="shrink-0 text-sm text-mist hover:text-bone transition inline-flex items-center gap-1.5 group">
                Lihat Semua Layanan
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="group-hover:translate-x-0.5 transition"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($featuredPackages->isEmpty())
        <div class="text-center py-20 text-mist text-sm">Paket layanan segera hadir.</div>
        @else
        <div class="reveal-stagger grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredPackages as $pkg)
            @php
            $pkgWa = preg_replace('/\D+/', '', (string) $settings->get('contact_wa', ''));
            $pkgMsg = rawurlencode('Halo Dwiarta, saya tertarik dengan Paket ' . $pkg->name . '. Boleh info lebih lanjut?');
            $pkgPrice = $pkg->price > 0 ? 'Rp ' . number_format($pkg->price, 0, ',', '.') : 'Harga Kustom';
            @endphp
            <div class="relative flex flex-col bg-stone rounded-2xl p-7 ring-1 {{ $pkg->is_featured ? 'ring-gold/30' : 'ring-white/5' }}">

                {{-- Terpopuler badge --}}
                @if($pkg->is_featured)
                <div class="absolute -top-3 left-7">
                    <span class="inline-flex items-center gap-1 rounded-full bg-gold text-ink px-3 py-0.5 text-xs font-medium">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        Terpopuler
                    </span>
                </div>
                @endif

                <p class="text-xs uppercase tracking-[0.2em] text-gold mb-3">{{ optional($pkg->category)->name ?? 'Paket' }}</p>
                <h3 class="display text-xl text-bone">{{ $pkg->name }}</h3>

                <div class="mt-4">
                    <span class="text-2xl font-semibold text-bone">{{ $pkgPrice }}</span>
                    @if($pkg->duration_estimate)
                    <div class="mt-1.5 flex items-center gap-1.5 text-mist text-xs">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        {{ $pkg->duration_estimate }}
                    </div>
                    @endif
                </div>

                <div class="my-5 gold-rule"></div>

                @if(!empty($pkg->features))
                <ul class="space-y-2.5 mb-6">
                    @foreach(array_slice((array)$pkg->features, 0, 5) as $feat)
                    <li class="flex items-start gap-2.5 text-sm text-mist">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-gold shrink-0 mt-0.5" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                        {{ $feat }}
                    </li>
                    @endforeach
                </ul>
                @endif

                <div class="mt-auto pt-2">
                    @if($pkgWa)
                    <a href="https://wa.me/{{ $pkgWa }}?text={{ $pkgMsg }}"
                       target="_blank" rel="noopener"
                       class="block w-full text-center rounded-full {{ $pkg->is_featured ? 'bg-gold text-ink hover:bg-bone' : 'border border-bone/20 text-bone hover:bg-bone hover:text-ink' }} py-3 text-sm font-medium transition">
                        Pesan Sekarang
                    </a>
                    @else
                    <a href="{{ route('contact.index') }}"
                       class="block w-full text-center rounded-full border border-bone/20 text-bone hover:bg-bone hover:text-ink py-3 text-sm font-medium transition">
                        Pesan Sekarang
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</section>

{{-- ============================================================
     ABOUT STRIP
     ============================================================ --}}
<section class="py-24 md:py-32 px-5 sm:px-8">
    <div class="mx-auto max-w-7xl grid md:grid-cols-2 gap-16 items-center">

        <div class="reveal">
            <p class="text-xs uppercase tracking-[0.2em] text-gold mb-4">Tentang Kami</p>
            <h2 class="display text-3xl md:text-4xl text-bone text-balance leading-snug">
                Kami Percaya Setiap Momen Layak Diabadikan
            </h2>
            <div class="mt-6 max-w-[80px] gold-rule"></div>
            <p class="mt-7 text-mist leading-relaxed">
                {{ $settings->get('about_text', 'Dwiarta adalah studio foto dan video yang berdedikasi mengabadikan momen berharga Anda dengan sentuhan sinematik dan estetika editorial. Dari pernikahan hingga produk komersial, setiap karya kami adalah cerita yang layak untuk dikenang.') }}
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-mist">
                <span><strong class="text-bone font-semibold">200+</strong> Klien Puas</span>
                <span class="text-mist/30">·</span>
                <span><strong class="text-bone font-semibold">5</strong> Tahun Berkarya</span>
                <span class="text-mist/30">·</span>
                <span><strong class="text-bone font-semibold">1.000+</strong> Proyek Selesai</span>
            </div>

            <a href="{{ route('contact.index') }}"
               class="mt-8 inline-flex items-center gap-2 text-sm text-gold hover:text-bone transition group">
                Kenali Kami
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="group-hover:translate-x-0.5 transition"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </a>
        </div>

        {{-- Decorative right panel --}}
        <div class="reveal hidden md:block">
            <div class="relative h-[420px]">
                <div class="absolute inset-0 rounded-3xl bg-stone ring-1 ring-white/5 rotate-2"></div>
                <div class="absolute inset-4 rounded-2xl bg-charcoal ring-1 ring-white/5 -rotate-1"></div>
                <div class="absolute inset-8 rounded-xl bg-graphite ring-1 ring-white/5 rotate-1 flex items-center justify-center">
                    <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.8" class="text-gold/40"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.5"/><path d="M8 6V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v1"/></svg>
                </div>
                {{-- Gold dots --}}
                <div class="absolute top-6 right-6 w-2 h-2 rounded-full bg-gold/40 animate-pulse"></div>
                <div class="absolute bottom-10 left-10 w-1.5 h-1.5 rounded-full bg-gold/25 animate-pulse" style="animation-delay:.6s"></div>
                <div class="absolute top-1/3 left-4 w-1 h-1 rounded-full bg-mist/30"></div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     CTA BANNER
     ============================================================ --}}
<section class="relative py-24 md:py-36 bg-ink film-grain overflow-hidden text-center">
    <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
        <div class="w-[600px] h-[300px] rounded-full bg-gold/5 blur-[100px]"></div>
    </div>
    <div class="relative mx-auto max-w-3xl px-5 sm:px-8 reveal">
        <p class="text-xs uppercase tracking-[0.25em] text-gold mb-6">Mulai Bersama Kami</p>
        <h2 class="display text-4xl md:text-5xl lg:text-6xl text-bone italic text-balance leading-tight">
            Siap Mengabadikan<br>Momen Anda?
        </h2>
        <p class="mt-6 text-mist text-lg">Konsultasi gratis · Tanpa komitmen · Respons cepat</p>
        <a href="{{ route('contact.index') }}"
           class="mt-10 inline-flex items-center gap-2 rounded-full bg-gold text-ink px-8 py-4 text-sm font-medium hover:bg-bone transition">
            Mulai Konsultasi
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>

@endsection
