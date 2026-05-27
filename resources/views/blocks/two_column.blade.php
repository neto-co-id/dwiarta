@php
    $left = $data['left'] ?? '';
    $right = $data['right'] ?? '';
    $ratio = $data['ratio'] ?? '1:1';
    $ratioClass = match ($ratio) {
        '2:1' => 'lg:grid-cols-[2fr_1fr]',
        '1:2' => 'lg:grid-cols-[1fr_2fr]',
        default => 'lg:grid-cols-2',
    };
    $reverseOnMobile = (bool) ($data['reverse_on_mobile'] ?? false);
@endphp

<section class="py-16 md:py-24 bg-graphite light:bg-paper">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid grid-cols-1 {{ $ratioClass }} gap-10 items-start {{ $reverseOnMobile ? 'flex-col-reverse lg:flex-row' : '' }}">
            <div class="prose prose-invert light:prose-stone max-w-none text-mist light:text-graphite-2 leading-relaxed">
                {!! $left !!}
            </div>
            <div class="prose prose-invert light:prose-stone max-w-none text-mist light:text-graphite-2 leading-relaxed">
                {!! $right !!}
            </div>
        </div>
    </div>
</section>
