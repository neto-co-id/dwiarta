# Homepage CMS — Page-Builder Design Spec

**Date:** 2026-05-27
**Author:** Hanosi Wazri (with Claude)
**Scope:** Make all public pages editable from the Filament admin via a section/block page-builder. Replaces hardcoded blade partials with database-driven sections.
**Out of scope:** Inline visual editor, multi-language, A/B testing, versioned history per section, automatic CMS-to-CMS migration. Section types beyond the 24 listed below.

---

## 1. Goals

1. Admin can edit, reorder, hide, and add sections of any public page from the Filament panel.
2. Admin can create new public pages with custom slugs (e.g. `/promo`, `/tentang-kami`) using the same block library.
3. Existing visual identity preserved — initial seed reproduces the current `/`, `/portofolio`, `/layanan`, `/kontak` so the rendered output matches what's live today.
4. Draft → publish flow with shareable preview tokens.
5. Reusable content (testimonials, FAQs, process steps) lives in dedicated tables so it can be referenced across multiple pages without copy-paste.
6. Safe by default: admin-only authoring, HTML inputs sanitized at save time.

## 2. Decisions Locked During Brainstorming

- **Flexibility:** Full page-builder (admin can reorder, duplicate, mix sections).
- **Page coverage:** All public pages (home + portfolio + services + contact + custom).
- **Section types:** 12 home sections, 5 inner-page sections, 7 generic sections = 24 total.
- **Storage:** Single `page_sections` table with JSON `data` column.
- **Admin UX:** Filament resource with Builder field.
- **State:** Draft / Published with token-based preview URLs.
- **Migration:** Seeder reproduces existing hardcoded content as default page rows.
- **Reusable content (Approach C):** Testimonials, FAQs, ProcessSteps live in their own tables and resources; everything else is JSON-only inside `page_sections.data`.

## 3. Architecture Overview

### 3.1 Data Model

#### `pages`
| Column | Type | Notes |
|---|---|---|
| `id` | bigint pk | |
| `slug` | string, unique | `home`, `portofolio`, `tentang-kami`, etc. |
| `title` | string | Admin label + `<title>` tag |
| `meta_description` | text nullable | Override of global SEO |
| `meta_keywords` | text nullable | |
| `status` | enum `draft\|published` | |
| `published_at` | timestamp nullable | Set when status flips to `published`; used in cache key |
| `is_system` | boolean | `home`, `portofolio`, `layanan`, `kontak` = true. User cannot delete or change slug. |
| `route_name` | string nullable | Named route for system pages: `home`, `portfolio.index`, `services.index`, `contact.index` |
| `preview_token` | string(40) nullable | |
| `preview_token_expires_at` | timestamp nullable | |
| timestamps | | |

#### `page_sections`
| Column | Type | Notes |
|---|---|---|
| `id` | bigint pk | |
| `page_id` | fk pages | cascade on delete |
| `type` | string | block type slug (e.g. `hero`, `testimonials`, `rich-text`) |
| `data` | JSON | All section content; shape depends on `type` |
| `is_visible` | boolean | Default `true` |
| `sort_order` | integer | |
| timestamps | | |

#### `testimonials`
`id, quote (text), name (string), context (string nullable), rating (tinyInt 1-5), photo_path (string nullable), is_published (bool), sort_order (int), timestamps`

#### `faqs`
`id, question (string), answer (text), category (string nullable), is_published (bool), sort_order (int), timestamps`

#### `process_steps`
`id, number (string, e.g. "01"), title (string), description (text), duration_label (string nullable), sort_order (int), timestamps`

### 3.2 Section Types (24)

**Home sections (12)** — exact replacements for current `home/_*.blade.php` partials:
`hero`, `ticker`, `service-categories`, `featured-portfolios`, `why-us`, `process`, `featured-packages`, `testimonials`, `trusted-by`, `about`, `faq`, `cta`

**Inner-page sections (5):**
`page-header`, `portfolio-grid`, `package-grid`, `contact-form`, `map-embed`

**Generic sections (7):**
`rich-text`, `image-caption`, `two-column`, `video-embed`, `divider`, `custom-html`, `gallery`

### 3.3 Routing

`routes/web.php` order:

1. Existing named routes (`home`, `portfolio.index`, `services.index`, `contact.index`) — point to thin controllers (see §4).
2. Authenticated invoice routes (existing).
3. Catch-all at the very end:
   `Route::get('{slug}', [PageController::class, 'show'])->where('slug', '[a-z0-9-/]+')->name('page.show');`

### 3.4 Rendering Pipeline

Single template `resources/views/pages/show.blade.php`:

```blade
@extends('layouts.app')
@section('title', $page->title)
@section('meta_description', $page->meta_description ?? $settings->get('meta_description'))
@section('content')
    @foreach($page->visibleSections as $section)
        @include('blocks.' . str_replace('-', '_', $section->type), [
            'data' => $section->data,
            'page' => $page,
            'section' => $section,
        ])
    @endforeach
@endsection
```

`resources/views/blocks/{type}.blade.php` — one file per type, 24 total. Each block reads `$data` array.

Data-driven blocks (`featured-portfolios`, `featured-packages`, `portfolio-grid`, `package-grid`, `testimonials` collection-mode, `faq` collection-mode, `process` collection-mode) load their own data:

```php
// blocks/featured_portfolios.blade.php
@php
    $mode = $data['mode'] ?? 'auto';
    if ($mode === 'manual') {
        $portfolios = \App\Models\Portfolio::whereIn('id', $data['portfolio_ids'] ?? [])
            ->where('is_published', true)->with('category')->get();
    } else {
        $portfolios = \App\Models\Portfolio::where('is_published', true)
            ->where('is_featured', true)
            ->when(! empty($data['category_id']), fn ($q) => $q->where('category_id', $data['category_id']))
            ->limit($data['limit'] ?? 6)->with('category')->get();
    }
@endphp
{{-- existing markup, adapted --}}
```

### 3.5 Controller Strategy

Existing controllers shrink to:

```php
class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $page = Page::bySlug('home')->firstOrFail();
        abort_if(! $page->isAccessibleTo($request), 404);
        return view('pages.show', compact('page'));
    }
}
```

`Page::isAccessibleTo($request)` returns true if `status=published`, OR if the request carries a valid preview token AND the user is authenticated as admin (full token logic in §5.3).

`PageController::show($slug)` does the same lookup for non-system slugs.

### 3.6 Caching

**MVP:** no caching. SQLite + 24 sections + reasonable indexes will handle hundreds of concurrent reads on the kind of traffic this site sees.

**Add later if needed:**
- Page-level cache key: `page:{slug}:{published_at_timestamp}:rendered`. TTL 1 hour. Cleared by `PageObserver::saved`.
- Block-level cache for data-driven blocks: `block:portfolios:featured:{params_hash}`. TTL 5 minutes.

Decision deferred until profiling shows actual bottleneck. Caching infra is documented but not built.

## 4. Admin UX

### 4.1 Navigation Group

New group **"Konten Halaman"** at `navigationSort: 5` (between `Paket & Layanan` and `Kategori & Subkategori`).

Resources in this group: `PageResource`, `TestimonialResource`, `FaqResource`, `ProcessStepResource`.

### 4.2 PageResource

**List view (`ListPages`):**
Columns: `Title`, `Slug` (badge), `Status` (badge `draft` zinc / `published` emerald), `Sections count` (numeric), `Updated at`.
Filters: `status`, `is_system`. Search: `title`, `slug`.
Actions: Edit, Preview (generates/refreshes token, copies URL), Duplicate, Delete (disabled when `is_system=true`).

**Edit view (`EditPage`):**

Three tabs: **Konten** | **SEO & Meta** | **Pengaturan**

#### Tab Konten

```
TextInput  title          (full width)
Builder    sections       (full width, drag-drop, collapsible blocks)
```

Each Builder block has:
- Header: type label + summary line (e.g. "Hero · Ceritakan Momenmu")
- `Toggle is_visible` in header
- Per-block schema (see §4.4)
- Block-level actions: duplicate, delete

#### Tab SEO & Meta

`meta_description` (Textarea), `meta_keywords` (TextInput).

#### Tab Pengaturan

`slug` (TextInput, disabled when `is_system=true`), `route_name` (display-only when `is_system=true`).

Header actions: **Save (draft)**, **Publish**. When status is already published, show **Save & Publish** as primary.

### 4.3 Block-Specific Schemas (representative samples)

`hero`:
```
TextInput        eyebrow
TextInput        title (required)
Textarea         subtitle
TextInput        primary_cta_label
ToggleButtons    primary_cta_target_type  (URL | WhatsApp | Route)
TextInput        primary_cta_target_value (conditional on type)
TextInput        secondary_cta_label
ToggleButtons    secondary_cta_target_type
TextInput        secondary_cta_target_value
Repeater         trust_indicators        (label | rating)
Select           portfolio_mode          (auto | manual | hidden)
NumberInput      portfolio_limit         (default 4, visible when auto)
Select.multiple  portfolio_ids           (Portfolio model, visible when manual)
```

`testimonials`:
```
TextInput     eyebrow
TextInput     title
ToggleButtons mode               (collection | inline)
Toggle        auto                                       (visible when mode=collection)
Select.multi  testimonial_ids   (visible when collection + auto=false)
NumberInput   limit             (visible when collection + auto=true)
Repeater      items             (quote | name | context | rating, visible when mode=inline)
```

`faq`:
```
TextInput     title
ToggleButtons mode               (collection | inline)
Select        category           (visible when collection, optional FAQ category filter)
NumberInput   limit
Repeater      items              (question | answer, visible when mode=inline)
```

`rich-text`:
```
RichEditor    body  (Filament v5 built-in WYSIWYG)
ToggleButtons width  (narrow | wide | full)
```

`image-caption`:
```
FileUpload    image (image-only, max 5MB, disk:public, dir:pages)
TextInput     caption
Select        aspect (1:1 | 4:3 | 16:9 | original)
Toggle        full_bleed
```

`custom-html`:
```
Textarea      html  (helper: "HTML akan dipurifikasi: <script>, <iframe>, event handler dihapus")
```

`featured-portfolios`, `featured-packages`, `portfolio-grid`, `package-grid` — same auto/manual mode pattern as `hero`.

Full schema for all 24 blocks lives in `app/Filament/Resources/Pages/PageResource.php` (or split into `app/Filament/PageBlocks/{Type}Block.php` files for testability — implementation detail).

### 4.4 Other Resources

`TestimonialResource`, `FaqResource`, `ProcessStepResource` follow the standard Filament v5 split (`Schemas/`, `Tables/`, `Pages/`). Standard columns + `is_published` filter + sort_order reorder.

## 5. Security

### 5.1 Threat Model

The `custom-html` block is the largest surface. Other risks: stored XSS via testimonial quotes, malicious URLs in CTA fields, SSRF via embedded video URLs.

### 5.2 Defenses

1. **Admin-only authoring** — Filament panel auth covers all writes. No public edit surface exists.
2. **HTML purification at save time** — `mews/purifier` package. `custom-html` block runs HTMLPurifier in a `mutateBeforeSave` hook on its block schema. Whitelist:
   - Tags: `h1-h6, p, strong, em, ul, ol, li, blockquote, a, img, figure, figcaption, br, hr, span, div`
   - Attrs: `href, src, alt, title, class` (class limited to a tailwind subset)
   - Strip: `script, iframe, style, object, embed, form, input, button`
   - Strip all event handlers (`on*` attributes)
3. **`rich-text` block** — RichEditor only emits whitelist tags by default. No additional purification needed unless we add custom buttons.
4. **URL fields** — Filament `url()` validation + `e($url)` on render.
5. **WhatsApp links** — normalized via existing `Booking::waLink()` helper.
6. **Video embeds** — `video-embed` block accepts URL only; URL parsed and converted to safe `<iframe>` with `sandbox="allow-scripts allow-same-origin"` for whitelist hosts (YouTube, Vimeo). Other hosts rejected at save.
7. **File uploads** — disk `public`, image MIME only, 5MB cap. Files in `storage/app/public/pages/`.
8. **Section data render** — JSON content is rendered with Blade's default escaping (`{{ $data['title'] }}`). Only `custom-html` and purified `rich-text` use `{!! ... !!}`.

### 5.3 Preview Tokens

- `pages.preview_token` = `Str::random(40)` generated by an `EditPage` action.
- `pages.preview_token_expires_at` = `now()->addDay()`.
- Middleware `EnsurePreviewAccess` runs on system controllers and `PageController::show`:
  - If `?preview=token` present AND matches `pages.preview_token` AND not expired AND user authenticated as admin → bypass `status=published` check.
  - Otherwise treat draft pages as 404.
- "Bagikan Preview" action regenerates token + extends expiry, then renders a success notification with the URL.
- Scheduled command `php artisan pages:prune-preview-tokens` (daily) clears expired tokens.

## 6. Migration Plan (Phased)

Each phase is independently deployable. Rollback = revert that phase's commit.

### Phase 0 — Foundation (no UI change)

1. Create migrations: `pages`, `page_sections`, `testimonials`, `faqs`, `process_steps` (5 migrations, prefix `2026_05_*`).
2. Create models + relationships + observers.
3. `composer require mews/purifier`. Publish config. Set whitelist per §5.2.
4. Add `Page::bySlug()` and `Page::published()` scopes; `Page::visibleSections` accessor (filter `is_visible=true`, ordered by `sort_order`).
5. Register `PageObserver` in `AppServiceProvider`.
6. No frontend or admin changes yet. Database is ready, code keeps using legacy partials.

**Deliverable:** `php artisan migrate:fresh` succeeds, `Page` factory works in tinker.

### Phase 1 — Seed default content from existing partials

`database/seeders/PagesSeeder.php` creates 4 system pages (`home`, `portofolio`, `layanan`, `kontak`) with all sections fully populated from current hardcoded content.

Sub-content:
- `testimonials` table: seed 6 rows from `home/_testimonials.blade.php`.
- `faqs` table: seed 6 rows from `home/_faq.blade.php`.
- `process_steps` table: seed 4 rows from `home/_process.blade.php`.

Hooks into `DatabaseSeeder::run()` after existing seeds.

**Deliverable:** `php artisan migrate:fresh --seed` produces populated tables. Verify via tinker: `Page::with('sections')->get()->toArray()`.

### Phase 2 — Block views (frontend ready, controllers not switched)

1. Create 24 files in `resources/views/blocks/{type}.blade.php` by porting current partials. Each reads from `$data`.
2. Create `resources/views/pages/show.blade.php` (universal template).
3. Manual smoke test via tinker:
   ```php
   $page = \App\Models\Page::bySlug('home')->first();
   echo view('pages.show', compact('page'))->render();
   ```
4. Production frontend still uses legacy `home.blade.php` + `home/_*.blade.php`.

**Deliverable:** New rendering path works in isolation; legacy path still serves traffic.

### Phase 3 — Wire controllers to Page model

1. Slim down `HomeController`, `PortfolioController`, `ServiceController`, `ContactController` per §3.5.
2. Smoke-test all four routes against the seeded DB.
3. Diff the rendered HTML between legacy and new path; reconcile any visual drift.
4. Delete legacy `home.blade.php` and `home/_*.blade.php`.
5. Remove now-unused query methods from controllers.

**Deliverable:** All four public pages render from DB. Legacy partials gone.

### Phase 4 — Filament admin

1. `TestimonialResource`, `FaqResource`, `ProcessStepResource` (standard Filament v5 split).
2. `PageResource` with Builder field, all 24 block schemas.
3. Preview token middleware + "Bagikan Preview" action.
4. Scheduled `pages:prune-preview-tokens` command.

**Deliverable:** Admin can edit any page, see changes live, share preview URLs.

### Phase 5 — Polish

1. PageResource actions: Duplicate, Reset-to-default (re-runs `PagesSeeder` for that page only).
2. Feature tests (see §7).
3. Optional: activity log on page publishes (skip MVP unless trivial).

**Deliverable:** All acceptance criteria pass.

### Rollback

- Phase 3 problem in production → revert Phase 3 commit. Legacy partials and controllers come back. Database tables stay (harmless).
- Phase 4 problem → revert Phase 4 commit. Admin loses CMS UI but frontend keeps rendering from DB.
- Database rollback: `php artisan migrate:rollback --step=5` reverses Phase 0 cleanly.

## 7. Testing & Acceptance

### 7.1 Test Framework

Pest/PHPUnit with in-memory SQLite (already configured in `phpunit.xml`).

**Blocker:** CLI PHP currently lacks `pdo_sqlite` (only `pdo_mysql` loaded). Enable extension in `php.ini` before Phase 4 — feature tests cannot run otherwise.

### 7.2 Test Coverage

`tests/Feature/PageRenderingTest.php`
- `home page renders all sections from db`
- `unpublished page returns 404 to public`
- `unpublished page renders with valid preview token (admin)`
- `expired preview token returns 404`
- `hidden section is not rendered`
- `system page slug & route_name cannot be changed`
- `non-system page can be deleted`

`tests/Feature/PageBlocksTest.php`
- `featured-portfolios auto mode loads correct count`
- `featured-portfolios manual mode loads only selected ids`
- `testimonials collection mode loads from testimonials table`
- `testimonials inline mode renders from JSON data`
- `custom-html block strips script tags via purifier` ⭐ critical
- `custom-html block keeps allowed tags`
- `rich-text block renders RichEditor output safely`

`tests/Feature/Admin/PageResourceTest.php`
- `admin can create draft page`
- `admin can publish page`
- `admin can reorder sections`
- `admin can toggle section visibility`
- `admin can preview draft via generated token`

`tests/Feature/CmsSeedTest.php`
- `pages seeder creates 4 system pages with sections`
- `seed produces same visible content as legacy partials`

### 7.3 Functional Acceptance Criteria

1. `/`, `/portofolio`, `/layanan`, `/kontak` render the same visual output as before migration (manual screenshot diff against pre-Phase-3 capture).
2. Admin can: create a new page with custom slug, compose 5+ sections via Builder, drag-drop reorder, toggle visibility, save as draft, publish, and the new page is live at its slug.
3. Admin edits hero title on `/`, saves, refreshes `/` → new title appears. No restart, no manual cache clear.
4. Custom HTML block accepts `<p>Hi</p><script>alert(1)</script>`; public render shows `<p>Hi</p>` only.
5. Preview token: admin generates token, shares URL with another admin → that admin sees draft. Token expires after 24 hours.
6. System pages cannot be deleted; their slugs cannot be changed.
7. Test suite passes (after `pdo_sqlite` enabled).
8. Lighthouse a11y score ≥95 on `/`.

### 7.4 Non-Functional Acceptance Criteria

- `/` p95 render time <500ms with 12 sections + 6 testimonials + 6 FAQs (no cache).
- `EditPage` interactive load <2s with 12 sections.
- `migrate:rollback --step=5` cleanly reverses Phase 0.

## 8. Open Questions / Follow-ups (Not Blocking)

- Should `PageObserver` clear OPcache or compiled views on publish? Probably not — Blade compiles per-view, not per-content.
- Should we expose page-level `og_image` for social sharing? Likely yes in Phase 5.
- Versioning per section (snapshot on publish): deferred. Document the data model (`page_section_versions` table with point-in-time JSON) but do not build.
- Multi-page custom slugs with nested paths (`/jasa/wedding-package`)? Slug regex `[a-z0-9-/]+` already accommodates this; ensure the catch-all route doesn't conflict with other future routes by keeping it last.

## 9. File Map

```
app/
├── Filament/
│   ├── PageBlocks/                         (NEW — block schema classes, optional split)
│   │   ├── HeroBlock.php
│   │   ├── TestimonialsBlock.php
│   │   └── ... (24 total)
│   └── Resources/
│       ├── Pages/                          (NEW)
│       │   ├── PageResource.php
│       │   ├── Schemas/PageForm.php
│       │   ├── Tables/PagesTable.php
│       │   └── Pages/{List,Create,Edit}Page.php
│       ├── Testimonials/                   (NEW, standard split)
│       ├── Faqs/                           (NEW, standard split)
│       └── ProcessSteps/                   (NEW, standard split)
├── Http/
│   ├── Controllers/
│   │   ├── HomeController.php              (slim)
│   │   ├── PortfolioController.php         (slim)
│   │   ├── ServiceController.php           (slim)
│   │   ├── ContactController.php           (slim)
│   │   └── PageController.php              (NEW — catch-all)
│   └── Middleware/
│       └── EnsurePreviewAccess.php         (NEW)
├── Models/
│   ├── Page.php                            (NEW)
│   ├── PageSection.php                     (NEW)
│   ├── Testimonial.php                     (NEW)
│   ├── Faq.php                             (NEW)
│   └── ProcessStep.php                     (NEW)
├── Observers/
│   └── PageObserver.php                    (NEW)
└── Console/Commands/
    └── PrunePreviewTokens.php              (NEW)

database/
├── migrations/
│   ├── 2026_05_28_000001_create_pages_table.php
│   ├── 2026_05_28_000002_create_page_sections_table.php
│   ├── 2026_05_28_000003_create_testimonials_table.php
│   ├── 2026_05_28_000004_create_faqs_table.php
│   └── 2026_05_28_000005_create_process_steps_table.php
└── seeders/
    └── PagesSeeder.php                     (NEW)

resources/views/
├── pages/show.blade.php                    (NEW — universal template)
└── blocks/                                 (NEW — 24 files)
    ├── hero.blade.php
    ├── ticker.blade.php
    ├── ...
    └── gallery.blade.php

config/
└── purifier.php                            (NEW — published from mews/purifier)

routes/
└── web.php                                 (modified — slim controllers + catch-all)
```

## 10. Estimate

Rough per-phase: Phase 0 (1 day) · Phase 1 (1 day) · Phase 2 (3 days) · Phase 3 (1 day) · Phase 4 (5-7 days, mostly Builder schemas) · Phase 5 (2 days). Total ≈ 13-15 dev-days.

Plan can be split into two implementation plans if preferred: (A) Phases 0-3 = "DB-driven rendering" and (B) Phases 4-5 = "Admin + polish". Phase 3 is the cutover; (A) alone is shippable (admin keeps editing partials manually until B lands, but at least the data model is real).
