@php
    $eyebrow = $data['eyebrow'] ?? 'Tentang Kami';
    $title = $data['title'] ?? 'Kami percaya setiap momen layak diabadikan';
    $body = isset($data['body_setting_key'])
        ? $settings->get($data['body_setting_key'])
        : ($data['body'] ?? null);
    $stats = $data['stats'] ?? [];
    $ctaLabel = $data['cta_label'] ?? null;

    $resolveCta = function (?string $type, ?string $value) use ($settings) {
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
    [$ctaHref, $ctaExternal] = $resolveCta($data['cta_target_type'] ?? 'route', $data['cta_target_value'] ?? 'contact.index');
@endphp

<section class="py-24 md:py-32 bg-ink light:bg-cream">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 grid md:grid-cols-2 gap-16 items-center">
        <div class="reveal">
            <p class="text-xs uppercase tracking-[0.25em] text-gold light:text-gold-deep mb-4">{{ $eyebrow }}</p>
            <h2 class="display text-3xl md:text-4xl text-bone light:text-ink text-balance leading-snug">{{ $title }}</h2>
            <div class="mt-6 max-w-[80px] gold-rule"></div>
            @if($body)
                <p class="mt-7 text-mist light:text-graphite-2 leading-relaxed">{{ $body }}</p>
            @endif

            @if(! empty($stats))
                <dl class="mt-8 grid grid-cols-3 gap-6">
                    @foreach($stats as $s)
                        <div>
                            <dt class="display italic text-4xl text-gold light:text-gold-deep leading-none">{{ $s['n'] ?? '' }}</dt>
                            <dd class="text-xs uppercase tracking-wider text-mist light:text-graphite-2 mt-2">{{ $s['label'] ?? '' }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            @if($ctaLabel)
                <a href="{{ $ctaHref }}"
                   @if($ctaExternal) target="_blank" rel="noopener" @endif
                   class="mt-8 inline-flex items-center gap-2 text-sm text-gold light:text-gold-deep hover:gap-3 transition-all group">
                    {{ $ctaLabel }}
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            @endif
        </div>

        <div class="reveal hidden md:block">
            <div class="relative h-[420px]">
                <div class="absolute inset-0 rounded-3xl bg-stone light:bg-paper ring-1 ring-white/5 light:ring-ink/10 rotate-2"></div>
                <div class="absolute inset-4 rounded-2xl bg-charcoal light:bg-cream ring-1 ring-white/5 light:ring-ink/10 -rotate-1"></div>
                <div class="absolute inset-8 rounded-xl bg-graphite light:bg-paper ring-1 ring-white/5 light:ring-ink/10 rotate-1 flex items-center justify-center">
                    <svg width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.8" class="text-gold/40 light:text-gold-deep/40" aria-hidden="true"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.5"/><path d="M8 6V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v1"/></svg>
                </div>
                <div class="absolute top-6 right-6 w-2 h-2 rounded-full bg-gold/40 light:bg-gold-deep/50 animate-pulse"></div>
                <div class="absolute bottom-10 left-10 w-1.5 h-1.5 rounded-full bg-gold/25 light:bg-gold-deep/30 animate-pulse" style="animation-delay:.6s"></div>
            </div>
        </div>
    </div>
</section>
