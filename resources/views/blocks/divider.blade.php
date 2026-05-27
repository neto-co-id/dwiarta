@php
    $style = $data['style'] ?? 'rule';
    $spacing = $data['spacing'] ?? 'md';
    $spacingClass = match ($spacing) {
        'sm' => 'py-8',
        'lg' => 'py-24',
        default => 'py-16',
    };
@endphp

<section class="{{ $spacingClass }} bg-graphite light:bg-paper">
    <div class="mx-auto max-w-3xl px-5 sm:px-8">
        @if($style === 'gold')
            <div class="gold-rule mx-auto max-w-[80px] opacity-60"></div>
        @elseif($style === 'dots')
            <div class="flex items-center justify-center gap-2 text-gold/40 light:text-gold-deep/40">
                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
            </div>
        @else
            <hr class="border-white/8 light:border-ink/10">
        @endif
    </div>
</section>
