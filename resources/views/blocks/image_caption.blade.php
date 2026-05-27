@php
    $imagePath = $data['image'] ?? null;
    $imageUrl = $imagePath
        ? (str_starts_with($imagePath, 'http') ? $imagePath : \Illuminate\Support\Facades\Storage::url($imagePath))
        : null;
    $caption = $data['caption'] ?? null;
    $aspect = $data['aspect'] ?? 'original';
    $aspectClass = match ($aspect) {
        '1:1' => 'aspect-square',
        '4:3' => 'aspect-[4/3]',
        '16:9' => 'aspect-video',
        default => '',
    };
    $fullBleed = (bool) ($data['full_bleed'] ?? false);
    $alt = $data['alt'] ?? ($caption ?? '');
@endphp

@if($imageUrl)
    <section class="py-12 md:py-16 bg-graphite light:bg-paper">
        <div class="{{ $fullBleed ? '' : 'mx-auto max-w-5xl px-5 sm:px-8' }}">
            <figure>
                <div class="overflow-hidden {{ $fullBleed ? '' : 'rounded-2xl ring-1 ring-white/10 light:ring-ink/10' }}">
                    <img src="{{ $imageUrl }}" alt="{{ $alt }}" class="w-full {{ $aspectClass }} object-cover" loading="lazy">
                </div>
                @if($caption)
                    <figcaption class="mt-4 text-sm text-mist light:text-graphite-2 text-center italic">{{ $caption }}</figcaption>
                @endif
            </figure>
        </div>
    </section>
@endif
