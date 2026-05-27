@php
    $eyebrow = $data['eyebrow'] ?? 'FAQ';
    $title = $data['title'] ?? 'Pertanyaan yang sering ditanyakan';
    $mode = $data['mode'] ?? 'collection';
    $limit = (int) ($data['limit'] ?? 6);
    $category = $data['category'] ?? null;

    if ($mode === 'collection') {
        $faqs = \App\Models\Faq::published()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->orderBy('sort_order')
            ->limit($limit)
            ->get()
            ->map(fn ($f) => ['q' => $f->question, 'a' => $f->answer])
            ->all();
    } else {
        $faqs = collect($data['items'] ?? [])
            ->map(fn ($i) => ['q' => $i['question'] ?? ($i['q'] ?? ''), 'a' => $i['answer'] ?? ($i['a'] ?? '')])
            ->all();
    }
@endphp

<section class="py-24 md:py-32 bg-graphite light:bg-paper">
    <div class="mx-auto max-w-3xl px-5 sm:px-8">
        <div class="reveal mb-12 text-center">
            <p class="text-xs uppercase tracking-[0.25em] text-gold light:text-gold-deep mb-3">{{ $eyebrow }}</p>
            <h2 class="display text-3xl md:text-4xl text-bone light:text-ink leading-snug">{{ $title }}</h2>
        </div>

        <div class="reveal">
            @foreach($faqs as $faq)
                <div x-data="{ open: false }" class="border-b border-white/5 light:border-ink/10">
                    <button type="button"
                            @click="open = !open"
                            :aria-expanded="open"
                            class="w-full flex items-center justify-between gap-6 py-5 text-left focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2 focus:ring-offset-graphite light:focus:ring-offset-paper rounded-md">
                        <span class="display text-base md:text-lg text-bone light:text-ink">{{ $faq['q'] }}</span>
                        <svg :class="open ? 'rotate-45' : ''" class="shrink-0 text-gold light:text-gold-deep transition" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    </button>
                    <div x-show="open" x-collapse>
                        <p class="pb-5 pr-12 text-mist light:text-graphite-2 leading-relaxed">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
