@php
    $rawUrl = trim((string) ($data['url'] ?? ''));
    $caption = $data['caption'] ?? null;

    $embedUrl = null;
    if ($rawUrl !== '') {
        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/shorts/)([\w-]{11})~', $rawUrl, $m)) {
            $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
        } elseif (preg_match('~vimeo\.com/(\d+)~', $rawUrl, $m)) {
            $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
        }
    }
@endphp

@if($embedUrl)
    <section class="py-12 md:py-16 bg-graphite light:bg-paper">
        <div class="mx-auto max-w-5xl px-5 sm:px-8">
            <div class="relative aspect-video rounded-2xl overflow-hidden ring-1 ring-white/10 light:ring-ink/10">
                <iframe src="{{ $embedUrl }}"
                        class="absolute inset-0 w-full h-full"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        sandbox="allow-scripts allow-same-origin allow-presentation"
                        allowfullscreen
                        title="{{ $caption ?? 'Video' }}"></iframe>
            </div>
            @if($caption)
                <p class="mt-4 text-sm text-mist light:text-graphite-2 text-center italic">{{ $caption }}</p>
            @endif
        </div>
    </section>
@endif
