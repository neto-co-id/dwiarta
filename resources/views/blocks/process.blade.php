@php
    $eyebrow = $data['eyebrow'] ?? 'Cara Kami Bekerja';
    $title = $data['title'] ?? 'Empat langkah dari ide ke arsip';
    $mode = $data['mode'] ?? 'collection';
    $limit = (int) ($data['limit'] ?? 4);

    if ($mode === 'collection') {
        $steps = \App\Models\ProcessStep::orderBy('sort_order')->limit($limit)->get()
            ->map(fn ($s) => [
                'n' => $s->number,
                'title' => $s->title,
                'desc' => $s->description,
                'duration' => $s->duration_label,
            ])
            ->all();
    } else {
        $steps = $data['items'] ?? [];
    }
@endphp

<section class="py-24 md:py-32 bg-graphite light:bg-paper">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="reveal mb-16 max-w-2xl">
            <p class="text-xs uppercase tracking-[0.25em] text-gold light:text-gold-deep mb-3">{{ $eyebrow }}</p>
            <h2 class="display text-3xl md:text-4xl text-bone light:text-ink leading-snug">{{ $title }}</h2>
        </div>

        <div class="reveal-stagger relative grid grid-cols-1 lg:grid-cols-4 gap-y-12 gap-x-6">
            <svg class="absolute top-7 left-[12%] right-[12%] h-px hidden lg:block pointer-events-none" preserveAspectRatio="none" aria-hidden="true">
                <line x1="0" y1="0.5" x2="100%" y2="0.5" stroke="currentColor" stroke-dasharray="6 6" class="text-gold/30 light:text-gold-deep/30"/>
            </svg>

            @foreach($steps as $step)
                <div class="relative">
                    <p class="display italic text-5xl text-gold light:text-gold-deep leading-none">{{ $step['n'] ?? '' }}</p>
                    <h3 class="display text-lg text-bone light:text-ink mt-3">{{ $step['title'] ?? '' }}</h3>
                    <p class="text-sm text-mist light:text-graphite-2 mt-2 max-w-xs leading-relaxed">{{ $step['desc'] ?? '' }}</p>
                    @if(! empty($step['duration']))
                        <span class="mt-4 inline-flex items-center rounded-full border border-gold/30 light:border-gold-deep/40 px-3 py-1 text-xs text-gold light:text-gold-deep">
                            {{ $step['duration'] }}
                        </span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
