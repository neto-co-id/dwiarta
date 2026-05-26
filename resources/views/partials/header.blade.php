@php
    $brandName = $settings->get('brand_name', 'Dwiarta');
    $brandLogo = $settings->get('brand_logo');
    $contactWa = preg_replace('/\D+/', '', (string) $settings->get('contact_wa', ''));
    $nav = [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Portofolio', 'route' => 'portfolio.index'],
        ['label' => 'Layanan', 'route' => 'services.index'],
        ['label' => 'Kontak', 'route' => 'contact.index'],
    ];
@endphp

<header
    x-data="{ scrolled: false, open: false }"
    x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 24)"
    :class="scrolled ? 'glass border-b border-white/5' : 'bg-transparent'"
    class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
>
    <div class="mx-auto max-w-7xl px-5 sm:px-8 py-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            @if($brandLogo)
                <img src="{{ \Illuminate\Support\Facades\Storage::url($brandLogo) }}" alt="{{ $brandName }}" class="h-9 w-auto">
            @else
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gold text-ink display text-2xl italic font-semibold group-hover:rotate-6 transition">d</span>
            @endif
            <span class="display text-xl tracking-tight text-bone">{{ $brandName }}</span>
        </a>

        <nav class="hidden md:flex items-center gap-1">
            @foreach($nav as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="relative px-4 py-2 text-sm transition {{ $active ? 'text-bone' : 'text-mist hover:text-bone' }}"
                >
                    {{ $item['label'] }}
                    @if($active)
                        <span class="absolute left-4 right-4 -bottom-0.5 h-px bg-gold"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            @if($contactWa)
                <a
                    href="https://wa.me/{{ $contactWa }}"
                    target="_blank" rel="noopener"
                    class="hidden md:inline-flex items-center gap-2 rounded-full border border-bone/15 px-4 py-2 text-sm text-bone hover:bg-bone hover:text-ink transition"
                >
                    Mulai proyek
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            @endif

            <button
                @click="open = !open"
                class="md:hidden p-2 text-bone"
                aria-label="Buka menu"
                :aria-expanded="open"
            >
                <svg x-show="!open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                <svg x-show="open" x-cloak width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6l-12 12"/></svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-collapse class="md:hidden border-t border-white/5 glass">
        <nav class="px-5 py-6 flex flex-col gap-1">
            @foreach($nav as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a
                    href="{{ route($item['route']) }}"
                    class="px-3 py-3 text-base rounded-lg {{ $active ? 'text-bone bg-white/5' : 'text-mist' }}"
                    @click="open = false"
                >{{ $item['label'] }}</a>
            @endforeach
            @if($contactWa)
                <a href="https://wa.me/{{ $contactWa }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center justify-center gap-2 rounded-full bg-gold text-ink px-4 py-3 text-sm font-medium">Mulai proyek</a>
            @endif
        </nav>
    </div>
</header>
