@php
    $eyebrow = $data['eyebrow'] ?? 'Mulai Bersama Kami';
    $title = $data['title'] ?? 'Siap mengabadikan momen Anda?';
    $subtitle = $data['subtitle'] ?? null;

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

    [$primaryHref, $primaryExternal] = $resolveTarget($data['primary_cta_target_type'] ?? 'whatsapp', $data['primary_cta_target_value'] ?? null);
    $primaryLabel = $data['primary_cta_label'] ?? 'Mulai Konsultasi';

    $hasSecondary = ! empty($data['secondary_cta_label']);
    if ($hasSecondary) {
        [$secondaryHref, $secondaryExternal] = $resolveTarget($data['secondary_cta_target_type'] ?? 'route', $data['secondary_cta_target_value'] ?? 'portfolio.index');
    }
@endphp

<section class="relative py-24 md:py-36 bg-ink light:bg-cream film-grain overflow-hidden text-center">
    <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
        <div class="w-[600px] h-[300px] rounded-full bg-gold/5 light:bg-gold-deep/10 blur-[100px]"></div>
    </div>
    <div class="relative mx-auto max-w-3xl px-5 sm:px-8 reveal">
        <p class="text-xs uppercase tracking-[0.25em] text-gold light:text-gold-deep mb-6">{{ $eyebrow }}</p>
        <h2 class="display text-4xl md:text-5xl lg:text-6xl text-bone light:text-ink italic text-balance leading-tight">
            {!! nl2br(e($title)) !!}
        </h2>
        @if($subtitle)
            <p class="mt-6 text-mist light:text-graphite-2 text-lg">{{ $subtitle }}</p>
        @endif

        <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
            <a href="{{ $primaryHref }}"
               @if($primaryExternal) target="_blank" rel="noopener" @endif
               class="inline-flex items-center gap-2 rounded-full bg-gold light:bg-gold-deep text-ink px-8 py-4 text-sm font-medium hover:bg-bone light:hover:bg-ink light:hover:text-bone transition focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2 focus:ring-offset-ink light:focus:ring-offset-cream">
                {{ $primaryLabel }}
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </a>
            @if($hasSecondary)
                <a href="{{ $secondaryHref }}"
                   @if($secondaryExternal) target="_blank" rel="noopener" @endif
                   class="inline-flex items-center gap-2 rounded-full border border-bone/20 light:border-ink/20 text-bone light:text-ink px-8 py-4 text-sm hover:bg-bone hover:text-ink light:hover:bg-ink light:hover:text-bone transition focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2 focus:ring-offset-ink light:focus:ring-offset-cream">
                    {{ $data['secondary_cta_label'] }}
                </a>
            @endif
        </div>
    </div>
</section>
