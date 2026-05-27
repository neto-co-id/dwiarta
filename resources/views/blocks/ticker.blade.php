@php
    $keywords = trim($data['keywords'] ?? 'Foto · Video · Cinematic · Editorial · Wedding · Pre-Wedding · Event · Produk · Komersial');
    $strip = str_repeat($keywords . ' · ', 8);
@endphp

<div class="overflow-hidden border-y border-white/5 light:border-ink/10 bg-graphite light:bg-paper py-5 select-none">
    <div class="marquee whitespace-nowrap" aria-hidden="true">
        <span class="mr-8 text-xs uppercase tracking-[0.25em] text-mist/30 light:text-graphite-2/40">{{ $strip }}</span>
        <span class="mr-8 text-xs uppercase tracking-[0.25em] text-mist/30 light:text-graphite-2/40">{{ $strip }}</span>
    </div>
</div>
