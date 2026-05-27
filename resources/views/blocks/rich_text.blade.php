@php
    $width = $data['width'] ?? 'wide';
    $widthClass = match ($width) {
        'narrow' => 'max-w-2xl',
        'full' => 'max-w-7xl',
        default => 'max-w-3xl',
    };
    $body = $data['body'] ?? '';
@endphp

<section class="py-16 md:py-24 bg-graphite light:bg-paper">
    <div class="mx-auto {{ $widthClass }} px-5 sm:px-8">
        <div class="prose prose-invert light:prose-stone max-w-none text-mist light:text-graphite-2 leading-relaxed">
            {!! $body !!}
        </div>
    </div>
</section>
