@php
    $mode = $data['mode'] ?? 'auto';
    $limit = (int) ($data['limit'] ?? 12);

    if ($mode === 'manual' && ! empty($data['package_ids'])) {
        $packages = \App\Models\Package::whereIn('id', $data['package_ids'])
            ->where('is_active', true)
            ->with('category')
            ->limit($limit)
            ->get();
    } else {
        $packages = \App\Models\Package::query()
            ->where('is_active', true)
            ->when(! empty($data['category_id']), fn ($q) => $q->where('category_id', $data['category_id']))
            ->with('category')
            ->orderBy('sort_order')
            ->limit($limit)
            ->get();
    }
@endphp

<section class="py-16 md:py-24 bg-graphite light:bg-paper">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        @if($packages->isEmpty())
            <div class="text-center py-20 text-mist light:text-graphite-2 text-sm">Paket layanan segera hadir.</div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 reveal-stagger">
                @foreach($packages as $pkg)
                    @php
                        $pkgWa = preg_replace('/\D+/', '', (string) $settings->get('contact_wa', ''));
                        $pkgMsg = rawurlencode('Halo Dwiarta, saya tertarik dengan Paket ' . $pkg->name . '. Boleh info lebih lanjut?');
                        $pkgHref = $pkgWa ? 'https://wa.me/' . $pkgWa . '?text=' . $pkgMsg : route('contact.index');
                        $pkgPrice = $pkg->price > 0 ? 'Rp ' . number_format($pkg->price, 0, ',', '.') : 'Harga Kustom';
                        $features = (array) ($pkg->features ?? []);
                    @endphp
                    <div class="flex flex-col bg-stone light:bg-paper rounded-2xl p-7 ring-1 ring-white/5 light:ring-ink/10 light:shadow-sm">
                        <p class="text-xs uppercase tracking-[0.2em] text-gold light:text-gold-deep mb-3">{{ optional($pkg->category)->name ?? 'Paket' }}</p>
                        <h3 class="display text-xl text-bone light:text-ink">{{ $pkg->name }}</h3>
                        @if($pkg->description)
                            <p class="mt-2 text-sm text-mist light:text-graphite-2 leading-relaxed">{{ $pkg->description }}</p>
                        @endif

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

                        @if(! empty($features))
                            <ul class="mt-5 space-y-2.5">
                                @foreach($features as $feat)
                                    <li class="flex items-start gap-2.5 text-sm text-mist light:text-graphite-2">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="text-gold light:text-gold-deep shrink-0 mt-0.5" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                                        {{ $feat }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="mt-auto pt-6">
                            <a href="{{ $pkgHref }}"
                               @if($pkgWa) target="_blank" rel="noopener" @endif
                               class="block w-full text-center rounded-full bg-gold light:bg-gold-deep text-ink hover:bg-bone light:hover:bg-ink light:hover:text-bone py-3 text-sm font-medium transition">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
