@php
    $eyebrow = $data['eyebrow'] ?? 'Paket Layanan';
    $title = $data['title'] ?? 'Pilihan paket untuk setiap skala momen';
    $subtitle = $data['subtitle'] ?? 'Custom paket tersedia. Konsultasi gratis untuk merancang yang paling pas.';
    $mode = $data['mode'] ?? 'auto';
    $limit = (int) ($data['limit'] ?? 3);

    if ($mode === 'manual' && ! empty($data['package_ids'])) {
        $featuredPackages = \App\Models\Package::whereIn('id', $data['package_ids'])
            ->where('is_active', true)
            ->with('category')
            ->limit($limit)
            ->get();
    } else {
        $featuredPackages = \App\Models\Package::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->when(! empty($data['category_id']), fn ($q) => $q->where('category_id', $data['category_id']))
            ->with('category')
            ->orderBy('sort_order')
            ->limit($limit)
            ->get();
    }
@endphp

<section class="py-24 md:py-32 bg-ink light:bg-cream">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="reveal mb-12 grid md:grid-cols-2 gap-6 items-end">
            <div>
                <p class="text-xs uppercase tracking-[0.25em] text-gold light:text-gold-deep mb-3">{{ $eyebrow }}</p>
                <h2 class="display text-3xl md:text-4xl text-bone light:text-ink leading-snug">{{ $title }}</h2>
            </div>
            @if($subtitle)
                <p class="text-sm text-mist light:text-graphite-2 md:text-right max-w-md md:ml-auto">{{ $subtitle }}</p>
            @endif
        </div>

        @if($featuredPackages->isEmpty())
            <div class="text-center py-20 text-mist light:text-graphite-2 text-sm">Paket layanan segera hadir.</div>
        @else
            <div class="reveal-stagger grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:items-stretch">
                @foreach($featuredPackages as $pkg)
                    @php
                        $pkgWa = preg_replace('/\D+/', '', (string) $settings->get('contact_wa', ''));
                        $pkgMsg = rawurlencode('Halo Dwiarta, saya tertarik dengan Paket ' . $pkg->name . '. Boleh info lebih lanjut?');
                        $pkgHref = $pkgWa ? 'https://wa.me/' . $pkgWa . '?text=' . $pkgMsg : route('contact.index');
                        $pkgPrice = $pkg->price > 0 ? 'Rp ' . number_format($pkg->price, 0, ',', '.') : 'Harga Kustom';
                        $features = (array) ($pkg->features ?? []);
                        $featTake = array_slice($features, 0, 5);
                        $featExtra = max(0, count($features) - 5);
                    @endphp
                    <div class="relative flex flex-col bg-stone light:bg-paper rounded-2xl p-7 ring-1
                                {{ $pkg->is_featured ? 'ring-2 ring-gold/40 light:ring-gold-deep/50 lg:scale-[1.03] lg:shadow-2xl light:shadow-md' : 'ring-white/5 light:ring-ink/10 light:shadow-sm' }}">
                        @if($pkg->is_featured)
                            <div class="absolute -top-3 left-7">
                                <span class="inline-flex items-center gap-1 rounded-full bg-gold light:bg-gold-deep text-ink px-3 py-0.5 text-xs font-medium">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                    Terpopuler
                                </span>
                            </div>
                        @endif

                        <p class="text-xs uppercase tracking-[0.2em] text-gold light:text-gold-deep mb-3">{{ optional($pkg->category)->name ?? 'Paket' }}</p>
                        <h3 class="display text-xl text-bone light:text-ink">{{ $pkg->name }}</h3>

                        <div class="mt-5">
                            @if($pkg->price > 0)
                                <p class="text-xs text-mist light:text-graphite-2 mb-1">mulai dari</p>
                            @endif
                            <p class="text-3xl font-semibold text-bone light:text-ink leading-none">{{ $pkgPrice }}</p>
                            @if($pkg->duration_estimate)
                                <div class="mt-2 flex items-center gap-1.5 text-mist light:text-graphite-2 text-xs">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    {{ $pkg->duration_estimate }}
                                </div>
                            @endif
                        </div>

                        <div class="my-5 gold-rule"></div>

                        @if(! empty($featTake))
                            <ul class="space-y-2.5 mb-6">
                                @foreach($featTake as $feat)
                                    <li class="flex items-start gap-2.5 text-sm text-mist light:text-graphite-2">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-gold light:text-gold-deep shrink-0 mt-0.5" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                                        {{ $feat }}
                                    </li>
                                @endforeach
                                @if($featExtra > 0)
                                    <li class="text-xs text-mist/70 light:text-graphite-2/70 pl-6">+{{ $featExtra }} benefit lainnya</li>
                                @endif
                            </ul>
                        @endif

                        <div class="mt-auto pt-2">
                            <a href="{{ $pkgHref }}"
                               @if($pkgWa) target="_blank" rel="noopener" @endif
                               class="block w-full text-center rounded-full
                                      {{ $pkg->is_featured
                                            ? 'bg-gold light:bg-gold-deep text-ink hover:bg-bone light:hover:bg-ink light:hover:text-bone'
                                            : 'border border-bone/20 light:border-ink/20 text-bone light:text-ink hover:bg-bone hover:text-ink light:hover:bg-ink light:hover:text-bone' }}
                                      py-3 text-sm font-medium transition">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
