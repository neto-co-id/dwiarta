@php
    $embedUrl = $data['embed_url'] ?? null;
    $heightClass = $data['height'] ?? 'h-[420px]';
    $title = $data['title'] ?? 'Lokasi studio';
@endphp

@if($embedUrl)
    <section class="bg-graphite light:bg-paper">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 py-12">
            <div class="rounded-2xl overflow-hidden ring-1 ring-white/10 light:ring-ink/10 {{ $heightClass }}">
                <iframe src="{{ $embedUrl }}"
                        class="w-full h-full"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="{{ $title }}"
                        allowfullscreen></iframe>
            </div>
        </div>
    </section>
@endif
