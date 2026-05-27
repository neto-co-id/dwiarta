@php
    $eyebrow = $data['eyebrow'] ?? 'Layanan Studio';
    $title = $data['title'] ?? 'Rangkaian layanan untuk berbagai cerita';
    $items = $data['items'] ?? [];
@endphp

<section class="py-24 md:py-32 bg-graphite light:bg-paper">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="reveal mb-12 max-w-2xl">
            <p class="text-xs uppercase tracking-[0.25em] text-gold light:text-gold-deep mb-3">{{ $eyebrow }}</p>
            <h2 class="display text-3xl md:text-4xl text-bone light:text-ink leading-snug">{{ $title }}</h2>
        </div>

        <div class="reveal-stagger grid md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($items as $svc)
                <a href="{{ $svc['href'] ?? '#' }}"
                   class="group block bg-stone light:bg-paper ring-1 ring-white/5 light:ring-ink/10 rounded-2xl p-7 hover:ring-gold/30 light:hover:ring-gold-deep/40 transition focus:outline-none focus:ring-2 focus:ring-gold">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-gold/10 light:bg-gold-deep/10 text-gold light:text-gold-deep">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">{!! $svc['icon'] ?? '' !!}</svg>
                    </span>
                    <h3 class="display text-xl text-bone light:text-ink mt-5">{{ $svc['name'] ?? '' }}</h3>
                    <p class="mt-2 text-sm text-mist light:text-graphite-2 leading-relaxed">{{ $svc['desc'] ?? '' }}</p>
                    <span class="mt-5 inline-flex items-center gap-1.5 text-sm text-gold light:text-gold-deep group-hover:gap-2.5 transition-all">
                        Lihat layanan
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
