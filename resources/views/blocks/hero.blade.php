@php
    $eyebrow = $data['eyebrow'] ?? null;
    $title = isset($data['title_setting_key'])
        ? $settings->get($data['title_setting_key'], 'Ceritakan Momenmu')
        : ($data['title'] ?? 'Ceritakan Momenmu');
    $subtitle = isset($data['subtitle_setting_key'])
        ? $settings->get($data['subtitle_setting_key'])
        : ($data['subtitle'] ?? null);

    $resolveTarget = function (?string $type, ?string $value) use ($settings) {
        $type = $type ?: 'route';
        if ($type === 'whatsapp') {
            $wa = preg_replace('/\D+/', '', (string) ($value ?: $settings->get('contact_wa', '')));
            return [$wa ? 'https://wa.me/' . $wa : route('contact.index'), (bool) $wa];
        }
        if ($type === 'route') {
            try { return [route($value ?: 'contact.index'), false]; }
            catch (\Throwable $e) { return ['#', false]; }
        }
        return [$value ?: '#', false];
    };

    [$primaryHref, $primaryExternal] = $resolveTarget(
        $data['primary_cta_target_type'] ?? 'whatsapp',
        $data['primary_cta_target_value'] ?? null,
    );
    [$secondaryHref, $secondaryExternal] = $resolveTarget(
        $data['secondary_cta_target_type'] ?? 'route',
        $data['secondary_cta_target_value'] ?? 'portfolio.index',
    );

    $primaryLabel = $data['primary_cta_label'] ?? 'Mulai Proyek';
    $secondaryLabel = $data['secondary_cta_label'] ?? 'Lihat Portofolio';
    $trust = $data['trust_indicators'] ?? [];

    $portfolioMode = $data['portfolio_mode'] ?? 'auto';
    $portfolioLimit = (int) ($data['portfolio_limit'] ?? 4);

    $heroPortfolios = collect();
    if ($portfolioMode === 'manual' && ! empty($data['portfolio_ids'])) {
        $heroPortfolios = \App\Models\Portfolio::whereIn('id', $data['portfolio_ids'])
            ->where('is_published', true)
            ->with('category')
            ->limit($portfolioLimit)
            ->get();
    } elseif ($portfolioMode === 'auto') {
        $heroPortfolios = \App\Models\Portfolio::query()
            ->where('is_published', true)
            ->where('is_featured', true)
            ->with('category')
            ->orderByDesc('id')
            ->limit($portfolioLimit)
            ->get();
    }
@endphp

<section class="relative min-h-[88vh] flex items-center bg-graphite light:bg-cream film-grain vignette overflow-hidden">

    <div class="pointer-events-none absolute -top-32 left-1/4 w-[700px] h-[500px] rounded-full bg-gold/5 light:bg-gold-deep/8 blur-[120px]"></div>
    <div class="pointer-events-none absolute bottom-0 right-0 w-[400px] h-[400px] rounded-full bg-blush/5 light:bg-blush/20 blur-[100px]"></div>

    <div class="relative mx-auto max-w-7xl w-full px-5 sm:px-8 pt-32 md:pt-40 pb-20 grid lg:grid-cols-12 gap-12 items-center">
        <div class="reveal-stagger lg:col-span-7">
            @if($eyebrow)
                <p class="text-xs uppercase tracking-[0.25em] text-gold light:text-gold-deep mb-6">{{ $eyebrow }}</p>
            @endif

            <h1 class="display text-5xl sm:text-6xl md:text-7xl lg:text-[5.5rem] leading-[1.05] text-bone light:text-ink italic text-balance">
                {{ $title }}
            </h1>

            <div class="mt-6 max-w-[180px] gold-rule"></div>

            @if($subtitle)
                <p class="mt-7 text-mist light:text-graphite-2 text-lg md:text-xl max-w-xl leading-relaxed">{{ $subtitle }}</p>
            @endif

            <div class="mt-10 flex flex-wrap items-center gap-4">
                <a href="{{ $primaryHref }}"
                   @if($primaryExternal) target="_blank" rel="noopener" @endif
                   class="inline-flex items-center gap-2 rounded-full bg-gold light:bg-gold-deep text-ink px-7 py-3.5 text-sm font-medium hover:bg-bone light:hover:bg-ink light:hover:text-bone transition focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2 focus:ring-offset-ink light:focus:ring-offset-cream">
                    {{ $primaryLabel }}
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ $secondaryHref }}"
                   @if($secondaryExternal) target="_blank" rel="noopener" @endif
                   class="inline-flex items-center gap-2 rounded-full border border-bone/20 light:border-ink/20 px-7 py-3.5 text-sm text-bone light:text-ink hover:bg-bone hover:text-ink light:hover:bg-ink light:hover:text-bone transition focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2 focus:ring-offset-ink light:focus:ring-offset-cream">
                    {{ $secondaryLabel }}
                </a>
            </div>

            @if(! empty($trust))
                <div class="mt-10 flex items-center gap-4 text-xs text-mist light:text-graphite-2">
                    @foreach($trust as $i => $t)
                        @if($i > 0)<span class="text-mist/30">·</span>@endif
                        @if(! empty($t['is_rating']))
                            <span class="inline-flex items-center gap-1.5">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" class="text-gold light:text-gold-deep" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                {{ $t['label'] }}
                            </span>
                        @else
                            <span>{{ $t['label'] }}</span>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-5">
            @if($heroPortfolios->count() >= 4)
                <div class="hidden md:grid grid-cols-2 gap-3 reveal">
                    @foreach($heroPortfolios->take(4) as $i => $hp)
                        @php
                            $aspect = ($i === 0 || $i === 3) ? 'aspect-[4/5]' : 'aspect-[4/3]';
                            $delay  = $i * 1.5;
                        @endphp
                        <div class="group relative {{ $aspect }} rounded-xl overflow-hidden ring-1 ring-white/5 light:ring-ink/10 bg-stone light:bg-paper hero-drift"
                             style="animation-delay: {{ $delay }}s">
                            @if($hp->displayImageUrl())
                                <img src="{{ $hp->displayImageUrl() }}" alt="{{ $hp->name }}" loading="eager" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-mist/30">
                                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.5"/></svg>
                                </div>
                            @endif
                            <div class="absolute inset-0 flex flex-col justify-end p-4 bg-gradient-to-t from-black/75 via-black/15 to-transparent opacity-0 group-hover:opacity-100 transition duration-300">
                                <p class="text-[10px] uppercase tracking-widest text-gold mb-0.5">{{ optional($hp->category)->name }}</p>
                                <p class="text-xs text-bone leading-snug">{{ $hp->name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="md:hidden flex gap-3 overflow-x-auto snap-x snap-mandatory scrollbar-none -mx-5 px-5 reveal">
                    @foreach($heroPortfolios->take(4) as $hp)
                        <div class="snap-start shrink-0 w-[60%] aspect-[4/5] rounded-xl overflow-hidden ring-1 ring-white/5 light:ring-ink/10 bg-stone light:bg-paper">
                            @if($hp->displayImageUrl())
                                <img src="{{ $hp->displayImageUrl() }}" alt="{{ $hp->name }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="reveal hidden lg:block">
                    <div class="relative h-[440px]">
                        <div class="absolute inset-0 rounded-3xl bg-stone light:bg-paper ring-1 ring-white/5 light:ring-ink/10 rotate-2"></div>
                        <div class="absolute inset-4 rounded-2xl bg-charcoal light:bg-cream ring-1 ring-white/5 light:ring-ink/10 -rotate-1"></div>
                        <div class="absolute inset-8 rounded-xl bg-graphite light:bg-paper ring-1 ring-white/5 light:ring-ink/10 rotate-1 flex items-center justify-center">
                            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.8" class="text-gold/40 light:text-gold-deep/40" aria-hidden="true"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.5"/><path d="M8 6V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v1"/></svg>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-mist/40 light:text-graphite-2/50 text-[10px] tracking-widest uppercase">
        <span>Jelajahi</span>
        <span class="inline-block h-6 w-px bg-mist/20 light:bg-ink/15 animate-pulse"></span>
    </div>
</section>

@push('head')
<style>
    @keyframes heroDrift {
        from { transform: translateY(-6px); }
        to   { transform: translateY(6px); }
    }
    .hero-drift { animation: heroDrift 6s ease-in-out infinite alternate; }
    @media (prefers-reduced-motion: reduce) { .hero-drift { animation: none; } }
</style>
@endpush
