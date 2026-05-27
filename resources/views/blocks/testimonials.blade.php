@php
    $eyebrow = $data['eyebrow'] ?? 'Cerita Klien';
    $title = $data['title'] ?? 'Apa kata mereka';
    $mode = $data['mode'] ?? 'collection';
    $limit = (int) ($data['limit'] ?? 6);

    if ($mode === 'collection') {
        $items = \App\Models\Testimonial::published()
            ->when(! empty($data['testimonial_ids']) && ($data['auto'] ?? true) === false,
                fn ($q) => $q->whereIn('id', $data['testimonial_ids']))
            ->orderBy('sort_order')
            ->limit($limit)
            ->get()
            ->map(fn ($t) => ['quote' => $t->quote, 'name' => $t->name, 'context' => $t->context, 'rating' => $t->rating])
            ->all();
    } else {
        $items = $data['items'] ?? [];
    }
@endphp

<section class="py-24 md:py-32 bg-ink light:bg-cream">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="reveal mb-12 max-w-2xl">
            <p class="text-xs uppercase tracking-[0.25em] text-gold light:text-gold-deep mb-3">{{ $eyebrow }}</p>
            <h2 class="display text-3xl md:text-4xl text-bone light:text-ink leading-snug">{{ $title }}</h2>
        </div>

        <div class="reveal-stagger grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($items as $t)
                <figure class="bg-stone light:bg-paper ring-1 ring-white/5 light:ring-ink/10 rounded-2xl p-7 flex flex-col">
                    <div class="flex items-center gap-1 text-gold light:text-gold-deep">
                        @for($i = 0; $i < (int) ($t['rating'] ?? 5); $i++)
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        @endfor
                    </div>
                    <blockquote class="display italic text-lg leading-snug text-bone light:text-ink mt-4">
                        “{{ $t['quote'] ?? '' }}”
                    </blockquote>
                    <div class="my-5 max-w-[40px] gold-rule"></div>
                    <figcaption class="mt-auto">
                        <p class="text-sm font-medium text-bone light:text-ink">{{ $t['name'] ?? '' }}</p>
                        @if(! empty($t['context']))
                            <p class="text-xs text-mist light:text-graphite-2 mt-1">{{ $t['context'] }}</p>
                        @endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
