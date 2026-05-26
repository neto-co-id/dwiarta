@extends('layouts.app')
@section('title', 'Layanan & Paket')

@section('content')

{{-- ============================================================
     SECTION 1 — PAGE HERO
     ============================================================ --}}
<section class="relative bg-graphite film-grain overflow-hidden pt-32 md:pt-40 pb-24">

  {{-- Ambient glow --}}
  <div class="pointer-events-none absolute inset-0">
    <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[700px] h-[400px] rounded-full"
         style="background:radial-gradient(ellipse,rgba(201,160,99,.07) 0%,transparent 70%);"></div>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12">
    <div class="max-w-3xl reveal">
      {{-- Eyebrow --}}
      <p class="text-gold uppercase tracking-[.25em] text-xs font-semibold mb-6 flex items-center gap-3">
        <span class="inline-block w-8 h-px bg-gold opacity-60"></span>
        Layanan &amp; Paket
      </p>

      {{-- Headline --}}
      <h1 class="display text-5xl md:text-6xl lg:text-7xl leading-[1.05] text-bone mb-6">
        Solusi Dokumentasi<br>
        <em class="not-italic text-gold">untuk Setiap Momen</em>
      </h1>

      {{-- Sub --}}
      <p class="text-mist text-lg md:text-xl leading-relaxed max-w-xl">
        Pilih paket yang sesuai kebutuhan Anda — atau hubungi kami
        untuk solusi kustom yang benar-benar personal.
      </p>

      {{-- Gold rule --}}
      <div class="mt-10 max-w-xs gold-rule"></div>
    </div>
  </div>
</section>


{{-- ============================================================
     SECTION 2 — FEATURED PACKAGE HIGHLIGHT
     ============================================================ --}}
@php $featured = $packages->firstWhere('is_featured', true); @endphp
@if($featured)
<section class="bg-ink py-20">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">

    {{-- Eyebrow --}}
    <p class="text-gold uppercase tracking-[.22em] text-xs font-semibold mb-10 reveal flex items-center gap-3">
      <span class="inline-block w-6 h-px bg-gold opacity-60"></span>
      Paket Unggulan
    </p>

    <div class="reveal bg-stone ring-1 ring-gold/20 rounded-3xl p-10 md:p-14
                grid md:grid-cols-2 gap-10 items-center relative overflow-hidden">

      {{-- Subtle background texture for featured --}}
      <div class="pointer-events-none absolute inset-0 rounded-3xl"
           style="background:radial-gradient(ellipse at 80% 20%,rgba(201,160,99,.04) 0%,transparent 60%);"></div>

      {{-- LEFT: Content --}}
      <div class="relative z-10">
        {{-- Category badge --}}
        @if($featured->category)
        <span class="inline-block text-gold text-[10px] uppercase tracking-[.2em] font-semibold
                     bg-gold/10 border border-gold/20 rounded-full px-3 py-1 mb-5">
          {{ $featured->category->name }}
        </span>
        @endif

        {{-- Name --}}
        <h2 class="display text-3xl md:text-4xl text-bone mb-4 leading-tight">
          {{ $featured->name }}
        </h2>

        {{-- Description --}}
        <p class="text-mist leading-relaxed mb-8">
          {{ $featured->description }}
        </p>

        {{-- Features --}}
        @if(!empty($featured->features))
        <ul class="space-y-3 mb-10">
          @foreach($featured->features as $feat)
          <li class="flex items-start gap-3 text-sm text-bone/80">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.5" class="text-gold shrink-0 mt-0.5">
              <path d="M20 6L9 17l-5-5"/>
            </svg>
            {{ $feat }}
          </li>
          @endforeach
        </ul>
        @endif

        {{-- Price + CTA --}}
        <div class="flex flex-wrap items-center gap-6">
          <div>
            <p class="text-mist text-xs uppercase tracking-widest mb-1">Mulai dari</p>
            @if($featured->price > 0)
            <p class="display text-3xl text-bone font-medium">
              Rp {{ number_format($featured->price, 0, ',', '.') }}
            </p>
            @else
            <p class="display text-3xl text-bone font-medium">Harga Kustom</p>
            @endif
          </div>

          @php
            $waNumber = preg_replace('/\D+/', '', (string) $settings->get('contact_wa', ''));
            $waText   = rawurlencode("Halo Dwiarta, saya tertarik dengan Paket {$featured->name}. Boleh info lebih lanjut?");
          @endphp
          <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}"
             target="_blank" rel="noopener noreferrer"
             class="group inline-flex items-center gap-2.5 bg-gold text-ink font-semibold
                    text-sm px-7 py-3.5 rounded-full
                    hover:bg-gold-deep transition-colors duration-300">
            {{-- WhatsApp icon --}}
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="shrink-0">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
              <path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.554 4.117 1.528 5.845L.057 23.571a.5.5 0 00.61.637l5.882-1.542A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.9a9.892 9.892 0 01-5.031-1.371l-.36-.214-3.732.979.997-3.645-.235-.374A9.863 9.863 0 012.1 12c0-5.468 4.432-9.9 9.9-9.9 5.469 0 9.9 4.432 9.9 9.9 0 5.469-4.431 9.9-9.9 9.9z"/>
            </svg>
            Pesan Sekarang
          </a>
        </div>

        {{-- Duration --}}
        @if($featured->duration_estimate)
        <p class="mt-4 text-mist text-xs flex items-center gap-1.5">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
               class="shrink-0 opacity-60">
            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
          </svg>
          {{ $featured->duration_estimate }}
        </p>
        @endif
      </div>

      {{-- RIGHT: Decorative abstract --}}
      <div class="hidden md:flex items-center justify-center relative" aria-hidden="true">
        {{-- Nested decorative boxes --}}
        <div class="relative w-64 h-64">
          {{-- Outer ring --}}
          <div class="absolute inset-0 rounded-2xl border border-gold/15 rotate-6"></div>
          {{-- Mid ring --}}
          <div class="absolute inset-6 rounded-xl border border-gold/25 -rotate-3"></div>
          {{-- Inner filled --}}
          <div class="absolute inset-12 rounded-lg bg-charcoal border border-gold/20 flex items-center justify-center">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.2" class="text-gold opacity-80">
              <path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/>
              <circle cx="12" cy="13" r="4"/>
            </svg>
          </div>
          {{-- Corner accents --}}
          <div class="absolute top-0 right-0 w-3 h-3 border-t border-r border-gold/40 rounded-tr-sm"></div>
          <div class="absolute bottom-0 left-0 w-3 h-3 border-b border-l border-gold/40 rounded-bl-sm"></div>
          {{-- Floating dots --}}
          <div class="absolute -top-4 -left-4 w-2 h-2 rounded-full bg-gold/30"></div>
          <div class="absolute -bottom-6 right-6 w-1.5 h-1.5 rounded-full bg-gold/20"></div>
          <div class="absolute top-1/2 -right-8 w-1 h-1 rounded-full bg-gold/40"></div>
        </div>
      </div>
    </div>

  </div>
</section>
@endif


{{-- ============================================================
     SECTION 3 — ALL PACKAGES GRID
     ============================================================ --}}
<section class="bg-ink py-24">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">

    {{-- Section header --}}
    <div class="mb-14 reveal">
      <p class="text-gold uppercase tracking-[.22em] text-xs font-semibold mb-4 flex items-center gap-3">
        <span class="inline-block w-6 h-px bg-gold opacity-60"></span>
        Semua Paket
      </p>
      <h2 class="display text-4xl md:text-5xl text-bone">Pilih Paket Anda</h2>
    </div>

    {{-- Grid --}}
    <div class="reveal-stagger grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @forelse($packages as $pkg)
      @php
        $waNumber = preg_replace('/\D+/', '', (string) $settings->get('contact_wa', ''));
        $waText   = rawurlencode("Halo Dwiarta, saya tertarik dengan Paket {$pkg->name}. Boleh info lebih lanjut?");
      @endphp

      <div class="relative bg-stone
                  {{ $pkg->is_featured ? 'ring-1 ring-gold/30' : 'ring-1 ring-white/5' }}
                  rounded-2xl p-7 flex flex-col group
                  hover:ring-gold/20 transition-all duration-500">

        {{-- Featured badge --}}
        @if($pkg->is_featured)
        <div class="absolute -top-3 right-5 bg-gold text-ink text-[10px] font-bold
                    uppercase tracking-widest px-3 py-1 rounded-full shadow-lg">
          Terpopuler
        </div>
        @endif

        {{-- Top: category --}}
        @if($pkg->category)
        <span class="inline-block text-gold text-[10px] uppercase tracking-[.2em] font-semibold
                     bg-gold/10 border border-gold/15 rounded-full px-2.5 py-0.5 self-start mb-4">
          {{ $pkg->category->name }}
        </span>
        @endif

        {{-- Name --}}
        <h3 class="display text-xl text-bone mb-3 leading-snug">{{ $pkg->name }}</h3>

        {{-- Price --}}
        @if($pkg->price > 0)
        <p class="display text-2xl text-bone font-medium mb-1">
          Rp {{ number_format($pkg->price, 0, ',', '.') }}
        </p>
        @else
        <p class="display text-2xl text-bone font-medium mb-1">Harga Kustom</p>
        @endif

        {{-- Duration --}}
        @if($pkg->duration_estimate)
        <p class="text-mist text-xs flex items-center gap-1.5 mb-1">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
               stroke-width="2" class="shrink-0 opacity-60">
            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
          </svg>
          {{ $pkg->duration_estimate }}
        </p>
        @endif

        {{-- Gold separator --}}
        <div class="my-5 gold-rule"></div>

        {{-- Features list --}}
        @if(!empty($pkg->features))
        <ul class="space-y-2.5 flex-1">
          @foreach($pkg->features as $feat)
          <li class="flex items-start gap-2.5 text-xs text-bone/70 leading-snug">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2.5" class="text-gold shrink-0 mt-0.5">
              <path d="M20 6L9 17l-5-5"/>
            </svg>
            {{ $feat }}
          </li>
          @endforeach
        </ul>
        @endif

        {{-- CTA --}}
        <div class="mt-auto pt-6">
          <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}"
             target="_blank" rel="noopener noreferrer"
             class="w-full flex items-center justify-center gap-2
                    {{ $pkg->is_featured
                         ? 'bg-gold text-ink hover:bg-gold-deep'
                         : 'bg-charcoal text-bone/80 hover:text-bone hover:bg-charcoal/80 ring-1 ring-white/10 hover:ring-gold/20' }}
                    font-semibold text-sm px-5 py-3 rounded-xl
                    transition-all duration-300">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" class="shrink-0">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
              <path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.554 4.117 1.528 5.845L.057 23.571a.5.5 0 00.61.637l5.882-1.542A11.94 11.94 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.9a9.892 9.892 0 01-5.031-1.371l-.36-.214-3.732.979.997-3.645-.235-.374A9.863 9.863 0 012.1 12c0-5.468 4.432-9.9 9.9-9.9 5.469 0 9.9 4.432 9.9 9.9 0 5.469-4.431 9.9-9.9 9.9z"/>
            </svg>
            Pesan Paket
          </a>
        </div>
      </div>
      @empty
      <div class="col-span-full text-center py-20 text-mist">
        <p class="display text-2xl mb-2">Paket belum tersedia</p>
        <p class="text-sm">Hubungi kami untuk informasi lebih lanjut.</p>
      </div>
      @endforelse
    </div>

  </div>
</section>


{{-- ============================================================
     SECTION 4 — À LA CARTE SERVICES (ACCORDION)
     ============================================================ --}}
@if($services->isNotEmpty())
<section class="bg-graphite py-24 film-grain">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">

    <div class="grid lg:grid-cols-[1fr_2fr] gap-16 items-start">

      {{-- Left sticky heading --}}
      <div class="lg:sticky lg:top-32 reveal">
        <p class="text-gold uppercase tracking-[.22em] text-xs font-semibold mb-4 flex items-center gap-3">
          <span class="inline-block w-6 h-px bg-gold opacity-60"></span>
          Layanan Tambahan
        </p>
        <h2 class="display text-4xl md:text-5xl text-bone leading-tight mb-6">
          À La<br>Carte
        </h2>
        <p class="text-mist text-sm leading-relaxed max-w-xs">
          Tambahkan layanan individual sesuai kebutuhan spesifik momen Anda.
        </p>
        <div class="mt-8 max-w-[6rem] gold-rule"></div>
      </div>

      {{-- Right accordion --}}
      <div class="reveal divide-y divide-white/5">
        @foreach($services as $svc)
        <div x-data="{ open: false }" class="py-5 group">

          <button
            @click="open = !open"
            class="w-full flex items-center justify-between gap-4 text-left
                   focus:outline-none focus-visible:ring-1 focus-visible:ring-gold/40 rounded"
          >
            <span class="text-bone font-medium text-base group-hover:text-bone/80 transition-colors duration-200">
              {{ $svc->name }}
            </span>
            {{-- Chevron --}}
            <span class="shrink-0 w-7 h-7 rounded-full border border-white/10 flex items-center
                         justify-center transition-colors duration-200
                         group-hover:border-gold/30"
                  :class="open ? 'bg-gold/10 border-gold/30' : ''">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                   stroke-width="2.5"
                   class="text-mist transition-transform duration-300"
                   :class="open ? 'rotate-180 text-gold' : ''"
                   style="transition: transform 0.3s ease, color 0.2s;">
                <polyline points="6 9 12 15 18 9"/>
              </svg>
            </span>
          </button>

          <div x-show="open" x-collapse>
            <p class="pt-4 pb-2 text-mist text-sm leading-relaxed max-w-prose">
              {{ $svc->description }}
            </p>
          </div>

        </div>
        @endforeach
      </div>

    </div>
  </div>
</section>
@endif


{{-- ============================================================
     SECTION 5 — PROCESS / HOW IT WORKS
     ============================================================ --}}
<section class="bg-ink py-24">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">

    {{-- Header --}}
    <div class="text-center mb-16 reveal">
      <p class="text-gold uppercase tracking-[.22em] text-xs font-semibold mb-4">
        Cara Kerja
      </p>
      <h2 class="display text-4xl md:text-5xl text-bone">Proses Kami</h2>
    </div>

    {{-- Steps --}}
    <div class="reveal-stagger relative grid grid-cols-1 md:grid-cols-4 gap-0">

      @php
        $steps = [
          [
            'number' => '01',
            'title'  => 'Konsultasi',
            'desc'   => 'Ceritakan visi dan kebutuhan Anda. Kami mendengarkan, memahami, dan menyusun solusi terbaik bersama.',
            'icon'   => '<path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>',
          ],
          [
            'number' => '02',
            'title'  => 'Perencanaan',
            'desc'   => 'Kami menyiapkan konsep, timeline, dan seluruh detail teknis agar hari-H berjalan sempurna.',
            'icon'   => '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
          ],
          [
            'number' => '03',
            'title'  => 'Produksi',
            'desc'   => 'Tim profesional kami hadir dan mengabadikan setiap momen dengan presisi dan artistik tinggi.',
            'icon'   => '<path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/>',
          ],
          [
            'number' => '04',
            'title'  => 'Pengiriman',
            'desc'   => 'Hasil akhir yang telah melalui proses editing mendalam diserahkan sesuai format dan timeline yang disepakati.',
            'icon'   => '<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 002 2h16a2 2 0 002-2v-6l-3.45-6.89A2 2 0 0016.76 4H7.24a2 2 0 00-1.79 1.11z"/>',
          ],
        ];
      @endphp

      @foreach($steps as $i => $step)
      <div class="relative flex flex-col items-start md:items-center text-center px-0 md:px-6
                  @if(!$loop->last) pb-10 md:pb-0 @endif">

        {{-- Connector line (horizontal on md+, vertical on mobile) --}}
        @if(!$loop->last)
        {{-- Mobile vertical --}}
        <div class="absolute left-[1.625rem] top-16 bottom-0 w-px border-l border-dashed border-gold/20 md:hidden"></div>
        {{-- Desktop horizontal --}}
        <div class="hidden md:block absolute top-8 left-1/2 w-full border-t border-dashed border-gold/20"
             style="left: calc(50% + 2.5rem); width: calc(100% - 5rem);"></div>
        @endif

        {{-- Number bubble --}}
        <div class="relative z-10 mb-6 flex items-center md:flex-col md:items-center gap-5 md:gap-0">
          <div class="w-14 h-14 rounded-full bg-charcoal ring-1 ring-gold/20
                      flex items-center justify-center shrink-0 md:mb-4">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="1.5" class="text-gold">
              {!! $step['icon'] !!}
            </svg>
          </div>
          <p class="display text-4xl md:text-5xl text-gold/20 font-medium leading-none md:hidden">
            {{ $step['number'] }}
          </p>
        </div>

        <p class="display text-4xl md:text-5xl text-gold/15 font-medium leading-none mb-3 hidden md:block">
          {{ $step['number'] }}
        </p>

        <h3 class="display text-lg text-bone mb-2 text-left md:text-center">{{ $step['title'] }}</h3>
        <p class="text-mist text-xs leading-relaxed text-left md:text-center max-w-[14rem]">
          {{ $step['desc'] }}
        </p>

      </div>
      @endforeach

    </div>
  </div>
</section>


{{-- ============================================================
     SECTION 6 — CTA STRIP
     ============================================================ --}}
<section class="bg-gold text-ink py-20">
  <div class="max-w-7xl mx-auto px-6 lg:px-12">
    <div class="flex flex-col md:flex-row items-center justify-between gap-8">

      {{-- Left text --}}
      <div class="reveal text-center md:text-left">
        <p class="text-ink/50 uppercase tracking-[.2em] text-xs font-semibold mb-3">Butuh Sesuatu yang Berbeda?</p>
        <h2 class="display text-3xl md:text-4xl text-ink leading-tight">
          Tidak menemukan yang cocok?<br>
          <span class="text-ink/70">Kami siap merancang paket kustom untuk Anda.</span>
        </h2>
      </div>

      {{-- Right CTA --}}
      <div class="reveal flex-shrink-0">
        <a href="{{ route('contact.index') }}"
           class="inline-flex items-center gap-2.5 bg-ink text-bone font-semibold
                  text-sm px-8 py-4 rounded-full
                  hover:bg-graphite transition-colors duration-300 group">
          Hubungi Kami
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
               stroke-width="2.5"
               class="group-hover:translate-x-0.5 transition-transform duration-300">
            <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
          </svg>
        </a>
      </div>

    </div>
  </div>
</section>

@endsection
