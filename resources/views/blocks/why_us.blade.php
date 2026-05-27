@php
    $eyebrow = $data['eyebrow'] ?? 'Mengapa Kami';
    $title = $data['title'] ?? 'Profesionalisme yang terlihat di setiap detail';
    $items = $data['items'] ?? [];
@endphp

<section class="py-24 md:py-32 bg-ink light:bg-cream">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="reveal mb-16 max-w-2xl">
            <p class="text-xs uppercase tracking-[0.25em] text-gold light:text-gold-deep mb-3">{{ $eyebrow }}</p>
            <h2 class="display text-3xl md:text-4xl text-bone light:text-ink leading-snug">{{ $title }}</h2>
        </div>

        <div class="reveal-stagger grid md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-12">
            @foreach($items as $k)
                <div>
                    <span class="inline-flex text-gold light:text-gold-deep">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">{!! $k['icon'] ?? '' !!}</svg>
                    </span>
                    <h3 class="display text-lg text-bone light:text-ink mt-5">{{ $k['title'] ?? '' }}</h3>
                    <p class="mt-3 text-mist light:text-graphite-2 leading-relaxed">{{ $k['desc'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
