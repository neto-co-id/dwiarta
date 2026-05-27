@php
    $eyebrow = $data['eyebrow'] ?? null;
    $title = $data['title'] ?? ($page->title ?? '');
    $subtitle = $data['subtitle'] ?? null;
@endphp

<section class="relative bg-graphite light:bg-cream pt-32 md:pt-40 pb-16 film-grain vignette overflow-hidden">
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-gold/5 light:bg-gold-deep/8 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 rounded-full bg-gold/4 light:bg-gold-deep/6 blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-5 sm:px-8">
        @if($eyebrow)
            <p class="reveal mb-4 text-xs font-medium uppercase tracking-widest text-gold light:text-gold-deep">{{ $eyebrow }}</p>
        @endif

        <h1 class="reveal display text-4xl sm:text-5xl md:text-6xl text-bone light:text-ink leading-[1.05] text-balance max-w-2xl mb-5" style="transition-delay:.08s">
            {{ $title }}
        </h1>

        @if($subtitle)
            <p class="reveal text-mist light:text-graphite-2 text-base sm:text-lg max-w-xl leading-relaxed" style="transition-delay:.16s">{{ $subtitle }}</p>
        @endif
    </div>

    <div class="gold-rule mt-12 mx-5 sm:mx-8 max-w-7xl md:mx-auto opacity-40" aria-hidden="true"></div>
</section>
