@php
    $items = $data['items'] ?? [];
    $columns = (int) ($data['columns'] ?? 3);
    $columns = max(1, min(4, $columns));
    $colsClass = match ($columns) {
        1 => 'grid-cols-1',
        2 => 'sm:grid-cols-2',
        4 => 'sm:grid-cols-2 lg:grid-cols-4',
        default => 'sm:grid-cols-2 lg:grid-cols-3',
    };

    $resolveSrc = fn (?string $img) => ! $img
        ? null
        : (str_starts_with($img, 'http') ? $img : \Illuminate\Support\Facades\Storage::url($img));
@endphp

@if(! empty($items))
    <section class="py-16 md:py-24 bg-graphite light:bg-paper">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="grid grid-cols-1 {{ $colsClass }} gap-4 reveal-stagger">
                @foreach($items as $item)
                    @php
                        $src = $resolveSrc($item['image'] ?? null);
                        $alt = $item['alt'] ?? '';
                        $caption = $item['caption'] ?? null;
                    @endphp
                    @if($src)
                        <figure class="rounded-xl overflow-hidden ring-1 ring-white/10 light:ring-ink/10 bg-stone light:bg-paper">
                            <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" class="w-full aspect-[4/5] object-cover hover:scale-105 transition duration-700">
                            @if($caption)
                                <figcaption class="px-4 py-3 text-xs text-mist light:text-graphite-2">{{ $caption }}</figcaption>
                            @endif
                        </figure>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endif
