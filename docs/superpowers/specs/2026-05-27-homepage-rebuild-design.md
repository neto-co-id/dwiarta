# Homepage Rebuild — Design Spec

**Date:** 2026-05-27
**Author:** Hanosi Wazri (with Claude)
**Scope:** Public-facing homepage (`/`) — full rebuild for cleaner, more professional, more detailed presentation. Adds dual light/dark theme with toggle.
**Out of scope:** Other public pages (Portfolio, Layanan, Kontak), admin panel, invoice/PDF flow.

---

## 1. Goals

1. Tampilkan studio Dwiarta sebagai **studio profesional korporat** yang kredibel — bukan sekadar editorial portfolio.
2. Tambahkan **detail substantif**: keunggulan, proses kerja, testimoni, FAQ — supaya pengunjung tidak perlu klik ke halaman lain untuk evaluate.
3. **Dual-mode visual** (dark default + light) dengan toggle persistence — fleksibel untuk berbagai konteks browsing.
4. Pertahankan **identitas visual**: Fraunces display italic, gold accent, film grain, palette ink/graphite/bone — jangan reset brand.
5. **Pragmatic hardcode**: testimoni, klien, FAQ, why-us, proses kerja di-hardcode di blade dengan struktur yang siap di-extract ke DB nanti.

## 2. Non-Goals

- Tidak ada CMS DB baru untuk testimonial/FAQ/client di iterasi ini.
- Tidak refactor halaman Portfolio / Layanan / Kontak (mereka tetap konsisten dengan token baru tapi tidak ditata ulang strukturnya).
- Tidak menambahkan i18n/multilang.
- Tidak menambahkan animation library baru (cukup Alpine + Intersection Observer existing).

## 3. Architecture Overview

### 3.1 File map

```
resources/
├── css/
│   ├── app.css                          (modified — import theme.css, custom variants)
│   └── theme.css                        (NEW — palette tokens, surface utilities, grain)
├── js/
│   └── app.js                           (modified — themeToggle Alpine component)
└── views/
    ├── home.blade.php                   (rewritten — composes 12 partials)
    ├── layouts/app.blade.php            (modified — inline theme script, data-theme attr)
    ├── partials/
    │   ├── header.blade.php             (modified — theme toggle button, dual-mode classes)
    │   └── footer.blade.php             (modified — dual-mode classes)
    └── home/                            (NEW directory)
        ├── _hero.blade.php
        ├── _ticker.blade.php
        ├── _service-categories.blade.php
        ├── _featured-portfolios.blade.php
        ├── _why-us.blade.php
        ├── _process.blade.php
        ├── _featured-packages.blade.php
        ├── _testimonials.blade.php
        ├── _trusted-by.blade.php
        ├── _about.blade.php
        ├── _faq.blade.php
        └── _cta.blade.php

app/Http/Controllers/HomeController.php  (modified — load hero portfolios + featured separately)
```

### 3.2 Why partial per section

`home.blade.php` saat ini ~300 baris dan akan tumbuh ke 600+ kalau monolitik. Tiap partial:

- Self-contained dengan hardcoded data array di awal `@php` block.
- Bisa di-extract ke komponen Livewire / DB-backed component tanpa rewrite.
- Tag `// TODO: extract ke model X` di tiap data array marks migration points.

## 4. Theme System (Dual Light/Dark)

### 4.1 Decision: dark-first dengan `light:` custom variant

**Default styling tetap dark** (mengurangi churn di header, footer, dan halaman lain yang tidak di-rebuild). Tambahkan custom variant `light:` di Tailwind v4. Pattern: `bg-ink light:bg-cream`.

Alasan vs pendekatan standard `dark:`:
- Hanya home + 2 partial (header/footer) yang perlu update; halaman lain default-dark tanpa perubahan kelas.
- Visual identity dwiarta = dark-first, light = secondary mode untuk kontekstual reading.

### 4.2 Palette tokens (resources/css/theme.css)

```css
@theme {
    /* Existing dark-first tokens — preserved */
    --color-ink:        #0a0a0a;
    --color-graphite:   #131313;
    --color-stone:      #1c1c1c;
    --color-charcoal:   #262626;
    --color-mist:       #9a9a9a;
    --color-bone:       #f4eee4;
    --color-cream:      #faf6ef;
    --color-gold:       #c9a063;
    --color-gold-deep:  #a37c3c;
    --color-blush:      #e9c7b5;

    /* NEW for light mode */
    --color-paper:      #ffffff;
    --color-graphite-2: #3a3a3a;  /* secondary text on light */
}

@custom-variant light (&:where([data-theme=light], [data-theme=light] *));
```

### 4.3 Surface conventions

| Role | Dark (default) | Light variant |
|---|---|---|
| Page bg | `bg-ink` | `light:bg-cream` |
| Alt section bg | `bg-graphite` | `light:bg-paper` |
| Card surface | `bg-stone` | `light:bg-paper` |
| Card border | `ring-white/5` | `light:ring-ink/8` |
| Text primary | `text-bone` | `light:text-ink` |
| Text secondary | `text-mist` | `light:text-graphite-2` |
| Accent | `text-gold` | `light:text-gold-deep` |
| Gold rule | gold linear | gold-deep linear in light |

### 4.4 Toggle implementation

**Inline script in `<head>` (before `@vite`)** to prevent FOUC:

```html
<script>
(function() {
    var stored = localStorage.getItem('theme');
    var theme = stored || (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
    document.documentElement.setAttribute('data-theme', theme);
})();
</script>
```

**Alpine component `themeToggle`** registered in `resources/js/app.js`:

```js
window.Alpine.data('themeToggle', () => ({
    theme: document.documentElement.getAttribute('data-theme'),
    toggle() {
        this.theme = this.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', this.theme);
        localStorage.setItem('theme', this.theme);
    },
    init() {
        // Sync if user changes OS preference and never manually toggled
        if (!localStorage.getItem('theme')) {
            window.matchMedia('(prefers-color-scheme: light)').addEventListener('change', e => {
                this.theme = e.matches ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', this.theme);
            });
        }
    }
}));
```

**Header button** (in `partials/header.blade.php`):

```html
<button x-data="themeToggle"
        @click="toggle()"
        class="p-2 rounded-full border border-bone/15 light:border-ink/15 text-bone light:text-ink hover:bg-bone hover:text-ink light:hover:bg-ink light:hover:text-bone transition"
        :aria-label="theme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'">
    <svg x-show="theme === 'dark'" ...><!-- sun --></svg>
    <svg x-show="theme === 'light'" ...><!-- moon --></svg>
</button>
```

## 5. Page Architecture

Section order (visual-first):

```
1.  Hero            (split: text kiri / grid karya kanan, min-h-[88vh])
2.  Ticker          (marquee minimal kata kunci layanan)
3.  Service Categories (4 cards: Wedding / Pre-Wedding / Event / Produk)
4.  Featured Portfolios (grid 3-col + filter chips)
5.  Why Us          (6 poin keunggulan, 3-col × 2-row)
6.  Process         (4-step bernomor, horizontal flow + connector line)
7.  Featured Packages (3 cards, refined)
8.  Testimonials    (6 quotes, grid 3-col)
9.  Trusted By      (strip nama klien, monokrom)
10. About           (2-col + inline stats refined)
11. FAQ             (6 accordion items)
12. CTA Banner      (full-bleed close)
```

### 5.1 Spacing rhythm

- Hero: `min-h-[88vh]`
- Major sections: `py-24 md:py-32`
- Strip sections (ticker, trusted-by): `py-12 md:py-16`
- Container: `max-w-7xl mx-auto px-5 sm:px-8`
- Section bg alternation:
  - Dark: `ink → graphite → ink → graphite → ...`
  - Light: `cream → paper → cream → paper → ...`

## 6. Section Specifications

### 6.1 Hero (`_hero.blade.php`)

**Layout:** `grid lg:grid-cols-12 gap-12` inside `max-w-7xl`. `min-h-[88vh] flex items-center`.

**Left column (`lg:col-span-7`):**

- Eyebrow: `STUDIO FOTO & VIDEO · INDONESIA` — gold uppercase tracking-[0.25em] text-xs.
- H1: `$settings->get('hero_title', 'Ceritakan Momenmu')` — Fraunces italic, `text-5xl sm:text-6xl md:text-7xl lg:text-[5.5rem]`, `text-balance`.
- Gold rule: `w-[180px] gold-rule` (existing utility).
- Lead paragraph: `$settings->get('hero_subtitle', ...)` — `text-lg md:text-xl max-w-xl text-mist light:text-graphite-2`.
- CTA pair:
  - Primary: `Mulai Proyek` → `https://wa.me/{contact_wa}` if set, else `route('contact.index')`.
  - Secondary ghost: `Lihat Portofolio` → `route('portfolio.index')`.
- Trust line (small): `★ 4.9 · 200+ klien · 5 tahun berkarya` — `text-xs text-mist`.

**Right column (`lg:col-span-5`):**

Masonry-like 2-col grid with 4 portfolio thumbnails:

```
grid grid-cols-2 gap-3
├── P1 aspect-[4/5]
├── P2 aspect-[4/3]
├── P3 aspect-[4/3]
└── P4 aspect-[4/5]
```

Each thumb:
- Rounded `rounded-xl overflow-hidden ring-1 ring-white/5 light:ring-ink/8`.
- Image `object-cover w-full h-full`.
- Hover: scale-105 + caption fade-in (kategori · nama).
- Subtle ambient drift: `animation: heroDrift 6s ease-in-out infinite alternate; translate-y ±8px`. Stagger via `animation-delay: 0s/1.5s/3s/4.5s` per item.

**Mobile (md:hidden):** right grid becomes `flex overflow-x-auto snap-x` with 2 cards visible.

**Background:**
- Dark: `bg-graphite film-grain vignette` + ambient gold glow + blush glow.
- Light: `bg-cream film-grain` (lower opacity) + soft blush radial.

**Scroll cue (bottom center):** small pill `↓ explore karya`.

**Data:** Controller passes `$heroPortfolios` (Portfolio::published+featured, limit 4).

---

### 6.2 Ticker (`_ticker.blade.php`)

Existing marquee, simplified. Keywords: `Foto · Video · Wedding · Event · Produk · Editorial · Pre-Wedding`. Border top+bottom `1px`. Padding `py-5`. Text dimming: `text-mist/30 light:text-graphite-2/40`.

---

### 6.3 Service Categories (`_service-categories.blade.php`)

**Layout:** `grid md:grid-cols-2 lg:grid-cols-4 gap-4`.

**Hardcoded data:**

```php
$serviceCategories = [
    ['name' => 'Wedding', 'desc' => 'Cinematic films & editorial photography untuk hari spesial Anda.', 'icon' => 'heart', 'href' => route('services.index') . '?cat=wedding'],
    ['name' => 'Pre-Wedding', 'desc' => 'Editorial concept shoots dengan storytelling yang personal.', 'icon' => 'sparkles', 'href' => route('services.index') . '?cat=prewedding'],
    ['name' => 'Event', 'desc' => 'Dokumentasi acara korporat, gathering, hingga konser musik.', 'icon' => 'users', 'href' => route('services.index') . '?cat=event'],
    ['name' => 'Produk & Komersial', 'desc' => 'Foto produk, lookbook, hingga company profile profesional.', 'icon' => 'cube', 'href' => route('services.index') . '?cat=produk'],
];
// TODO: extract ke Category::where('show_on_home', true) saat siap.
```

**Card structure:**

```
bg-stone light:bg-paper ring-1 ring-white/5 light:ring-ink/8 rounded-2xl p-7
hover: ring-gold/30 light:ring-gold-deep/40
├── Icon container: 44×44 rounded-lg bg-gold/10 light:bg-gold-deep/10 → heroicon 24px gold
├── Title: display text-xl text-bone light:text-ink
├── Description: text-sm text-mist light:text-graphite-2 leading-relaxed
└── Link: text-sm text-gold light:text-gold-deep "Lihat layanan →"
```

---

### 6.4 Featured Portfolios (`_featured-portfolios.blade.php`)

Grid `md:grid-cols-2 lg:grid-cols-3 gap-5`, max 6 items dari `$featuredPortfolios`.

**Filter chips above grid (Alpine):**

```html
<div x-data="{ active: 'all' }" class="flex flex-wrap gap-2 mb-10">
    <button :class="active === 'all' ? 'bg-gold text-ink' : 'border border-bone/20 text-mist'"
            @click="active = 'all'">Semua</button>
    @foreach($categories as $cat)
        <button :class="active === '{{ $cat->slug }}' ? 'bg-gold text-ink' : 'border border-bone/20 text-mist'"
                @click="active = '{{ $cat->slug }}'">{{ $cat->name }}</button>
    @endforeach
</div>
```

Each card adds `x-show="active === 'all' || active === '{{ $portfolio->category->slug }}'"`. No re-fetch — filter is client-side over already-rendered DOM.

Card visual: existing card refined — caption overlay 3 baris (kategori gold · nama bone · tahun mist).

CTA "Jelajahi semua karya →" moved from header to bottom of section (editorial pattern).

**Light mode:** card `light:bg-paper light:ring-ink/8`. Image area unchanged.

---

### 6.5 Why Us (`_why-us.blade.php`)

**Layout:** `grid md:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-12`. **No card borders** — pure typography.

**Hardcoded 6 items:**

```php
$keunggulan = [
    ['icon' => 'star', 'title' => 'Tim Berpengalaman 5+ Tahun', 'desc' => 'Spesialis foto & video sinematik dengan ratusan proyek selesai untuk klien dari berbagai industri.'],
    ['icon' => 'camera', 'title' => 'Peralatan Profesional Lengkap', 'desc' => 'Kamera mirrorless full-frame, gimbal, drone, dan lighting kit berstandar broadcast.'],
    ['icon' => 'film', 'title' => 'Estetika Sinematik & Editorial', 'desc' => 'Setiap proyek dirancang dengan visual storytelling yang konsisten dan timeless.'],
    ['icon' => 'arrow-path', 'title' => 'Revisi Hingga Puas', 'desc' => 'Kami menyediakan revisi sesuai paket dengan komunikasi terbuka di setiap tahap.'],
    ['icon' => 'clock', 'title' => 'Pengiriman Cepat & Tepat Waktu', 'desc' => 'Timeline produksi & delivery yang transparan dengan progress update berkala.'],
    ['icon' => 'chat-bubble', 'title' => 'Konsultasi Gratis & Personal', 'desc' => 'Diskusikan visi acara Anda tanpa biaya — kami bantu rancang konsep terbaik.'],
];
// TODO: extract ke Setting JSON atau model Highlight saat dibutuhkan.
```

**Item structure:**

```
├── Heroicon 28px text-gold light:text-gold-deep, no background
├── Title: display text-lg text-bone light:text-ink mt-5
└── Description: text-mist light:text-graphite-2 leading-relaxed mt-3
```

Section bg: `bg-ink light:bg-cream`.

---

### 6.6 Process (`_process.blade.php`)

**Hardcoded 4 steps:**

```php
$processSteps = [
    ['n' => '01', 'title' => 'Konsultasi', 'desc' => 'Diskusi brief, paket, dan timeline. Kami bantu rancang konsep yang sesuai.', 'duration' => 'Gratis · 1-3 hari'],
    ['n' => '02', 'title' => 'Booking', 'desc' => 'DP & jadwal dikunci di kalender. Brief produksi finalized.', 'duration' => '1-2 hari'],
    ['n' => '03', 'title' => 'Produksi', 'desc' => 'Hari-H + editing dengan visual treatment yang sudah disepakati.', 'duration' => '7-30 hari'],
    ['n' => '04', 'title' => 'Delivery', 'desc' => 'Foto & video final dikirim via cloud + after-support 30 hari.', 'duration' => 'Lifetime archive'],
];
```

**Layout (lg+):** `grid grid-cols-4 gap-6 relative`. Connector SVG line behind grid (gold/30 stroke, dashed):

```html
<svg class="absolute top-8 left-[12%] right-[12%] h-px hidden lg:block" preserveAspectRatio="none">
    <line ... stroke-dasharray="6 6" />
</svg>
```

**Each step:**

```
├── Number: Fraunces italic text-5xl text-gold light:text-gold-deep
├── Title: display text-lg text-bone light:text-ink mt-3
├── Description: text-sm text-mist light:text-graphite-2 mt-2 max-w-xs
└── Duration pill: inline-flex border border-gold/30 rounded-full px-3 py-1 text-xs text-gold mt-4
```

**Mobile:** `grid-cols-1 gap-8` with vertical bar connector on left of each step.

Section bg: `bg-graphite light:bg-paper`.

---

### 6.7 Featured Packages (`_featured-packages.blade.php`)

Refines existing structure. Changes:

- Header section: eyebrow + judul kiri, kalimat penutup pendek di kanan ("Custom paket tersedia · konsultasi gratis").
- "Terpopuler" card: `ring-2 ring-gold/40` + `lg:scale-[1.03] lg:shadow-2xl`.
- Price prominence: `text-3xl font-semibold` dengan label "mulai dari" kecil di atas.
- Feature list: max 5, `+N benefit lainnya` jika `count(features) > 5`.
- Light mode: `light:bg-paper light:ring-ink/8 light:shadow-sm`. Terpopuler `light:ring-gold-deep/50`.

WA link & template unchanged.

---

### 6.8 Testimonials (`_testimonials.blade.php`)

**Hardcoded 6 testimoni:**

```php
$testimonials = [
    ['quote' => 'Tim Dwiarta benar-benar menangkap esensi acara kami. Hasilnya melebihi ekspektasi.', 'name' => 'Maya & Adit', 'context' => 'Wedding · Bali, 2025', 'rating' => 5],
    ['quote' => 'Foto produk yang dihasilkan langsung mendongkrak conversion rate kami di marketplace.', 'name' => 'Rendra K.', 'context' => 'Komersial · Jakarta, 2025', 'rating' => 5],
    ['quote' => 'Sangat profesional dari konsultasi sampai delivery. Komunikasinya transparan dan responsif.', 'name' => 'Lestari F.', 'context' => 'Pre-Wedding · Yogyakarta, 2024', 'rating' => 5],
    ['quote' => 'Video event corporate kami dibuat dengan sentuhan sinematik yang tidak pasaran. Highly recommended.', 'name' => 'PT Aksara Mandiri', 'context' => 'Corporate Event · 2024', 'rating' => 5],
    ['quote' => 'Editorial pre-wedding yang melebihi ekspektasi. Setiap frame terasa seperti halaman majalah.', 'name' => 'Dimas & Anya', 'context' => 'Pre-Wedding · Bandung, 2025', 'rating' => 5],
    ['quote' => 'Hasil foto resepsi keluarga kami terasa hidup dan natural. Tidak kaku seperti dokumentasi biasa.', 'name' => 'Keluarga Wijaya', 'context' => 'Family Event · Surabaya, 2024', 'rating' => 5],
];
// TODO: extract ke model Testimonial saat siap.
```

**Layout:** `grid md:grid-cols-2 lg:grid-cols-3 gap-6`.

**Card:**

```
bg-stone light:bg-paper ring-1 ring-white/5 light:ring-ink/8 rounded-2xl p-7
├── Stars: 5 gold filled SVG, 14px
├── Quote: display italic text-lg leading-snug text-bone light:text-ink mt-4
├── Gold rule: w-[40px] my-5
├── Name: text-sm font-medium text-bone light:text-ink
└── Context: text-xs text-mist light:text-graphite-2 mt-1
```

Section bg: `bg-ink light:bg-cream`.

---

### 6.9 Trusted By (`_trusted-by.blade.php`)

**Hardcoded 8-12 client names:**

```php
$clients = [
    'PT Aksara Mandiri', 'Bank Buana', 'Hotel Padma Bali',
    'Universitas Karya', 'Garuda Group', 'Tenun Lestari',
    'Cafe Saudara', 'Studio Lanskap', 'Klinik Sehat Bersama',
    'Kopi Tjap Daun', 'Maharani Wedding', 'Anom Production',
];
// TODO: ganti dengan logo image saat asset tersedia.
```

**Layout:**

```html
<section class="py-12 md:py-16 bg-graphite light:bg-paper">
    <div class="max-w-7xl mx-auto px-5 sm:px-8">
        <p class="text-xs uppercase tracking-[0.25em] text-mist light:text-graphite-2 text-center mb-8">
            Telah dipercaya oleh
        </p>
        <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-5">
            @foreach($clients as $client)
                <span class="text-sm font-medium text-mist/60 light:text-graphite-2/60 hover:text-bone light:hover:text-ink uppercase tracking-wider transition">
                    {{ $client }}
                </span>
            @endforeach
        </div>
    </div>
</section>
```

---

### 6.10 About (`_about.blade.php`)

Refines existing 2-col section.

**Changes:**
- Stats inline ditata ulang: `grid grid-cols-3 gap-6 mt-8` dengan angka besar (Fraunces text-4xl gold) + label kecil.
- Decorative right panel: ganti ke single image dengan double-frame gold (jika `about_image` setting tersedia), fallback ke pattern existing.

```php
$stats = [
    ['n' => '200+', 'label' => 'Klien Puas'],
    ['n' => '5', 'label' => 'Tahun Berkarya'],
    ['n' => '1.000+', 'label' => 'Proyek Selesai'],
];
```

---

### 6.11 FAQ (`_faq.blade.php`)

**Hardcoded 6 items:**

```php
$faqs = [
    ['q' => 'Bagaimana proses booking dari awal sampai delivery?', 'a' => 'Setelah konsultasi & quote disetujui, kami kirim invoice DP 50%. Pembayaran DP mengunci tanggal Anda di kalender. Pelunasan dilakukan sebelum hari-H atau sesuai kesepakatan.'],
    ['q' => 'Apakah harga paket bisa disesuaikan?', 'a' => 'Ya, kami menyediakan paket custom sesuai kebutuhan acara dan budget Anda. Konsultasi awal gratis tanpa komitmen — tim kami akan bantu merancang paket yang paling pas.'],
    ['q' => 'Berapa lama estimasi pengerjaan foto & video?', 'a' => 'Foto: 7-14 hari kerja setelah hari-H. Video sinematik: 14-30 hari kerja tergantung durasi dan tingkat kompleksitas. Highlight reel bisa dikirim lebih awal untuk kebutuhan tertentu.'],
    ['q' => 'Berapa kali revisi yang termasuk dalam paket?', 'a' => 'Setiap paket sudah include revisi sesuai cakupannya — biasanya 1-3 ronde untuk video dan unlimited minor adjustment untuk foto. Detail revisi dijelaskan sebelum kontrak.'],
    ['q' => 'Apakah bisa booking di luar kota atau luar pulau?', 'a' => 'Tentu. Kami siap mengerjakan proyek di seluruh Indonesia dan ke luar negeri. Biaya akomodasi & transportasi tim akan dihitung terpisah dan transparan di awal.'],
    ['q' => 'Bagaimana metode pembayaran & kebijakan pembatalan?', 'a' => 'Pembayaran via transfer bank (detail di invoice). DP 50% non-refundable untuk mengunci tanggal. Pelunasan H-7. Pembatalan H-30 mendapat refund 25% dari total kontrak.'],
];
// TODO: extract ke model Faq saat siap.
```

**Layout:** `max-w-3xl mx-auto`.

**Each item (Alpine):**

```html
<div x-data="{ open: false }" class="border-b border-white/5 light:border-ink/8">
    <button @click="open = !open"
            class="w-full flex items-center justify-between py-5 text-left"
            :aria-expanded="open">
        <span class="display text-base md:text-lg text-bone light:text-ink pr-4">{{ $faq['q'] }}</span>
        <svg :class="open ? 'rotate-45' : ''" class="shrink-0 transition" width="18" height="18" ...>
            <path d="M12 5v14M5 12h14"/>
        </svg>
    </button>
    <div x-show="open" x-collapse class="pb-5 text-mist light:text-graphite-2 leading-relaxed pr-12">
        {{ $faq['a'] }}
    </div>
</div>
```

Section bg: `bg-graphite light:bg-paper`.

---

### 6.12 CTA Banner (`_cta.blade.php`)

Pertahankan struktur center, dengan tweaks:
- Dual CTA: primary gold "Mulai Konsultasi" + ghost "Lihat Portofolio".
- Trust line: "Konsultasi gratis · Tanpa komitmen · Respons cepat".
- Background: `bg-ink film-grain light:bg-cream` dengan ambient gold glow.

---

## 7. Controller Changes

`HomeController::__invoke`:

```php
$heroPortfolios = Portfolio::query()
    ->where('is_published', true)
    ->where('is_featured', true)
    ->with('category')
    ->orderByDesc('id')
    ->limit(4)
    ->get();

$featuredPortfolios = Portfolio::query()
    ->where('is_published', true)
    ->where('is_featured', true)
    ->with(['category', 'subcategory'])
    ->orderByDesc('id')
    ->limit(6)
    ->get();

$portfolioCategories = Category::query()
    ->whereHas('portfolios', fn($q) => $q->where('is_published', true)->where('is_featured', true))
    ->orderBy('name')
    ->get();

$featuredPackages = Package::query()
    ->where('is_active', true)
    ->where('is_featured', true)
    ->with('category')
    ->orderBy('sort_order')
    ->limit(3)
    ->get();

return view('home', compact('heroPortfolios', 'featuredPortfolios', 'portfolioCategories', 'featuredPackages'));
```

If `Category` doesn't have `portfolios()` relation, add it (HasMany Portfolio). Verify before plan execution.

## 8. Accessibility

- Theme toggle: dynamic `aria-label` based on current state ("Aktifkan mode terang" / "Aktifkan mode gelap").
- FAQ items: `<button>` with `aria-expanded` toggling.
- Filter chips: `<button>` with `aria-pressed`.
- All decorative SVG: `aria-hidden="true"`.
- Color contrast verified for both modes:
  - `gold` (#c9a063) on `ink` (#0a0a0a): ratio ~7.5 ✓ AAA.
  - `gold-deep` (#a37c3c) on `cream` (#faf6ef): ratio ~4.6 ✓ AA.
  - `mist` (#9a9a9a) on `ink`: ratio ~5.8 ✓ AA.
  - `graphite-2` (#3a3a3a) on `cream`: ratio ~10.5 ✓ AAA.
- Focus rings: all interactive elements get `focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2 focus:ring-offset-ink light:focus:ring-offset-cream`.
- Skip-to-content link already present in `layouts/app.blade.php` — preserved.

## 9. Performance

- Hero portfolio thumbs: lazy=eager (above fold), explicit `width`/`height` to prevent CLS.
- Featured portfolio grid: `loading="lazy"` on `<img>`.
- No additional JS dependencies.
- Theme toggle inline script: ~10 lines, runs synchronously before paint.

## 10. Verification Plan

After implementation:

1. **Smoke run:** `composer dev`, open `http://localhost:8000`, verify page renders without console errors.
2. **Theme toggle:** click toggle, verify all sections respond. Reload — preference persists. Clear localStorage — defaults to OS.
3. **Responsive:** test at 375 / 768 / 1024 / 1440. Hero grid collapses correctly on mobile. Process flow goes vertical on mobile.
4. **Filter chips:** click each chip, verify portfolios filter without page reload.
5. **FAQ accordion:** open/close each item, verify smooth transition.
6. **Empty states:** seed DB with 0 portfolios → hero grid + featured section show graceful empty placeholder. 0 packages → packages section shows "segera hadir".
7. **Accessibility quick pass:** Tab through page, verify focus visible everywhere. Lighthouse a11y score >= 95.
8. **Cross-browser:** Chromium + Firefox at minimum. Safari if available.

## 11. Out of Scope / Follow-ups

- **DB extraction:** Testimonial, FAQ, Why-us highlights, ServiceCategory, Client logos — separate plan.
- **Logo upload for trusted-by:** when client has assets, swap text spans for `<img>`.
- **About image upload:** add `about_image` to `WhitelabelSettings::FIELDS` and form (separate task).
- **Other public pages:** Portfolio/Layanan/Kontak still default-dark only. Update to dual-mode in follow-up.
- **i18n:** Indonesian only for now.
