@php
    $eyebrow = $data['eyebrow'] ?? 'Karya Pilihan';
    $title = $data['title'] ?? 'Portofolio terbaru';
    $mode = $data['mode'] ?? 'auto';
    $limit = (int) ($data['limit'] ?? 6);
    $showFilterChips = $data['show_filter_chips'] ?? true;
    $showViewAllLink = $data['show_view_all_link'] ?? true;

    if ($mode === 'manual' && ! empty($data['portfolio_ids'])) {
        $featuredPortfolios = \App\Models\Portfolio::whereIn('id', $data['portfolio_ids'])
            ->where('is_published', true)
            ->with(['category', 'subcategory'])
            ->limit($limit)
            ->get();
    } else {
        $featuredPortfolios = \App\Models\Portfolio::query()
            ->where('is_published', true)
            ->where('is_featured', true)
            ->when(! empty($data['category_id']), fn ($q) => $q->where('category_id', $data['category_id']))
            ->with(['category', 'subcategory'])
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    $portfolioCategories = $showFilterChips
        ? \App\Models\Category::query()
            ->whereHas('portfolios', fn ($q) => $q->where('is_published', true)->where('is_featured', true))
            ->orderBy('name')
            ->get()
        : collect();
@endphp

<section class="py-24 md:py-32 bg-ink light:bg-cream">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="reveal mb-10 max-w-2xl">
            <p class="text-xs uppercase tracking-[0.25em] text-gold light:text-gold-deep mb-3">{{ $eyebrow }}</p>
            <h2 class="display text-3xl md:text-4xl text-bone light:text-ink leading-snug">{{ $title }}</h2>
        </div>

        @if($featuredPortfolios->isEmpty())
            <div class="text-center py-20 text-mist light:text-graphite-2">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" class="mx-auto mb-4 text-mist/40 light:text-graphite-2/40" aria-hidden="true"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.5"/><path d="M8 6V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v1"/></svg>
                <p class="text-sm">Portofolio segera hadir.</p>
            </div>
        @else
            <div x-data="{ active: 'all' }">
                @if($showFilterChips && $portfolioCategories->isNotEmpty())
                    <div class="reveal flex flex-wrap gap-2 mb-10">
                        <button type="button"
                                @click="active = 'all'"
                                :class="active === 'all' ? 'bg-gold text-ink light:bg-gold-deep' : 'border border-bone/20 light:border-ink/20 text-mist light:text-graphite-2 hover:text-bone light:hover:text-ink'"
                                :aria-pressed="active === 'all'"
                                class="rounded-full px-4 py-1.5 text-xs uppercase tracking-wider transition">
                            Semua
                        </button>
                        @foreach($portfolioCategories as $cat)
                            <button type="button"
                                    @click="active = '{{ $cat->slug }}'"
                                    :class="active === '{{ $cat->slug }}' ? 'bg-gold text-ink light:bg-gold-deep' : 'border border-bone/20 light:border-ink/20 text-mist light:text-graphite-2 hover:text-bone light:hover:text-ink'"
                                    :aria-pressed="active === '{{ $cat->slug }}'"
                                    class="rounded-full px-4 py-1.5 text-xs uppercase tracking-wider transition">
                                {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <div class="reveal-stagger grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($featuredPortfolios as $portfolio)
                        @php $catSlug = optional($portfolio->category)->slug ?? 'lainnya'; @endphp
                        <div x-show="active === 'all' || active === '{{ $catSlug }}'"
                             x-transition.opacity.duration.300ms
                             class="group relative bg-stone light:bg-paper rounded-xl overflow-hidden ring-1 ring-white/5 light:ring-ink/10">
                            <div class="aspect-[4/3] overflow-hidden bg-charcoal light:bg-cream relative">
                                @if($portfolio->displayImageUrl())
                                    <img src="{{ $portfolio->displayImageUrl() }}" alt="{{ $portfolio->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-mist/30 light:text-graphite-2/40">
                                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><rect x="2" y="6" width="20" height="14" rx="2"/><circle cx="12" cy="13" r="3.5"/></svg>
                                    </div>
                                @endif
                                @if($portfolio->isVideo())
                                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                        <div class="glass rounded-full w-14 h-14 flex items-center justify-center ring-1 ring-white/15">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="white" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="absolute inset-0 flex flex-col justify-end p-5 bg-gradient-to-t from-black/80 via-black/25 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 pointer-events-none">
                                <p class="text-[10px] uppercase tracking-widest text-gold mb-1">{{ optional($portfolio->category)->name }}{{ $portfolio->subcategory ? ' · ' . $portfolio->subcategory->name : '' }}</p>
                                <p class="text-bone font-medium leading-snug">{{ $portfolio->name }}</p>
                                @if($portfolio->project_date)
                                    <p class="text-mist/70 text-xs mt-0.5">{{ $portfolio->project_date->format('Y') }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($showViewAllLink)
                <div class="mt-12 reveal text-center">
                    <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2 text-sm text-gold light:text-gold-deep hover:gap-3 transition-all">
                        Jelajahi semua karya
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                    </a>
                </div>
            @endif
        @endif
    </div>
</section>
