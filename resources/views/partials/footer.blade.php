@php
    $brandName = $settings->get('brand_name', 'Dwiarta');
    $tagline = $settings->get('brand_tagline');
    $phone = $settings->get('contact_phone');
    $email = $settings->get('contact_email');
    $address = $settings->get('contact_address');
    $hours = $settings->get('business_hours');
    $instagram = $settings->get('social_instagram');
    $youtube = $settings->get('social_youtube');
    $tiktok = $settings->get('social_tiktok');
    $facebook = $settings->get('social_facebook');
    $footerText = $settings->get('footer_text', '© ' . date('Y') . ' ' . $brandName);
@endphp

<footer class="relative mt-24 border-t border-white/5 bg-graphite">
    <div class="mx-auto max-w-7xl px-5 sm:px-8 py-16 grid gap-12 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
        <div>
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-gold text-ink display text-2xl italic font-semibold">d</span>
                <span class="display text-2xl text-bone">{{ $brandName }}</span>
            </div>
            <p class="mt-5 text-mist max-w-sm leading-relaxed">{{ $tagline }}</p>
            <div class="mt-6 flex items-center gap-3">
                @if($instagram)
                <a href="{{ $instagram }}" target="_blank" rel="noopener" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-bone/15 text-bone hover:bg-bone hover:text-ink transition" aria-label="Instagram">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c2.717 0 3.056.01 4.122.06 1.065.05 1.79.217 2.428.465.66.254 1.216.598 1.772 1.153a4.908 4.908 0 0 1 1.153 1.772c.247.637.415 1.363.465 2.428.047 1.066.06 1.405.06 4.122 0 2.717-.01 3.056-.06 4.122-.05 1.065-.218 1.79-.465 2.428a4.883 4.883 0 0 1-1.153 1.772 4.915 4.915 0 0 1-1.772 1.153c-.637.247-1.363.415-2.428.465-1.066.047-1.405.06-4.122.06-2.717 0-3.056-.01-4.122-.06-1.065-.05-1.79-.218-2.428-.465a4.89 4.89 0 0 1-1.772-1.153 4.904 4.904 0 0 1-1.153-1.772c-.248-.637-.415-1.363-.465-2.428C2.013 15.056 2 14.717 2 12c0-2.717.01-3.056.06-4.122.05-1.066.217-1.79.465-2.428a4.88 4.88 0 0 1 1.153-1.772A4.897 4.897 0 0 1 5.45 2.525c.638-.248 1.362-.415 2.428-.465C8.944 2.013 9.283 2 12 2zm0 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm6.5-.25a1.25 1.25 0 0 0-2.5 0 1.25 1.25 0 0 0 2.5 0zM12 9a3 3 0 1 1 0 6 3 3 0 0 1 0-6z"/></svg>
                </a>
                @endif
                @if($youtube)
                <a href="{{ $youtube }}" target="_blank" rel="noopener" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-bone/15 text-bone hover:bg-bone hover:text-ink transition" aria-label="YouTube">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </a>
                @endif
                @if($tiktok)
                <a href="{{ $tiktok }}" target="_blank" rel="noopener" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-bone/15 text-bone hover:bg-bone hover:text-ink transition" aria-label="TikTok">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5.8 20.1a6.34 6.34 0 0 0 10.86-4.43V7.92a8.16 8.16 0 0 0 4.77 1.52V6a4.85 4.85 0 0 1-1.84-.31z"/></svg>
                </a>
                @endif
                @if($facebook)
                <a href="{{ $facebook }}" target="_blank" rel="noopener" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-bone/15 text-bone hover:bg-bone hover:text-ink transition" aria-label="Facebook">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                @endif
            </div>
        </div>

        <div>
            <h4 class="text-bone text-sm font-medium uppercase tracking-widest">Navigasi</h4>
            <ul class="mt-5 space-y-3 text-mist">
                <li><a href="{{ route('home') }}" class="hover:text-bone transition">Beranda</a></li>
                <li><a href="{{ route('portfolio.index') }}" class="hover:text-bone transition">Portofolio</a></li>
                <li><a href="{{ route('services.index') }}" class="hover:text-bone transition">Layanan</a></li>
                <li><a href="{{ route('contact.index') }}" class="hover:text-bone transition">Kontak</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-bone text-sm font-medium uppercase tracking-widest">Kontak</h4>
            <ul class="mt-5 space-y-3 text-mist text-sm">
                @if($phone)<li>{{ $phone }}</li>@endif
                @if($email)<li><a href="mailto:{{ $email }}" class="hover:text-bone transition">{{ $email }}</a></li>@endif
                @if($address)<li class="leading-relaxed">{{ $address }}</li>@endif
                @if($hours)<li class="leading-relaxed">{{ $hours }}</li>@endif
            </ul>
        </div>

        <div>
            <h4 class="text-bone text-sm font-medium uppercase tracking-widest">Newsletter</h4>
            <p class="mt-5 text-mist text-sm leading-relaxed">Cerita di balik layar dan promo paket terbatas, langsung ke inbox Anda.</p>
            <form class="mt-4 flex items-center gap-2">
                <input type="email" required placeholder="email@anda.com" class="flex-1 bg-stone border border-white/10 rounded-full px-4 py-2 text-sm text-bone placeholder:text-mist/60 focus:outline-none focus:border-gold/60">
                <button class="rounded-full bg-bone text-ink px-4 py-2 text-sm font-medium hover:bg-gold transition">→</button>
            </form>
        </div>
    </div>

    <div class="border-t border-white/5">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-mist">
            <p>{{ $footerText }}</p>
            <p class="flex items-center gap-2">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-gold animate-pulse"></span>
                Studio sedang menerima booking
            </p>
        </div>
    </div>
</footer>
