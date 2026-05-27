@php
    $label = $data['label'] ?? 'Telah dipercaya oleh';
    $clients = $data['clients'] ?? [];
@endphp

<section class="py-12 md:py-16 bg-graphite light:bg-paper border-y border-white/5 light:border-ink/8">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <p class="text-xs uppercase tracking-[0.25em] text-mist light:text-graphite-2 text-center mb-8">{{ $label }}</p>
        <div class="reveal-stagger flex flex-wrap items-center justify-center gap-x-10 gap-y-5">
            @foreach($clients as $client)
                <span class="text-sm font-medium text-mist/60 light:text-graphite-2/70 hover:text-bone light:hover:text-ink uppercase tracking-wider transition">{{ $client }}</span>
            @endforeach
        </div>
    </div>
</section>
