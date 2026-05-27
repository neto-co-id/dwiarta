<?php

namespace App\Filament\Resources\Pages;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Testimonial;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\Builder\Block;
use Filament\Schemas\Components\Utilities\Get;

class Blocks
{
    /**
     * @return Block[]
     */
    public static function all(): array
    {
        return [
            self::hero(),
            self::ticker(),
            self::serviceCategories(),
            self::featuredPortfolios(),
            self::whyUs(),
            self::process(),
            self::featuredPackages(),
            self::testimonials(),
            self::trustedBy(),
            self::about(),
            self::faq(),
            self::cta(),
            self::pageHeader(),
            self::portfolioGrid(),
            self::packageGrid(),
            self::contactForm(),
            self::mapEmbed(),
            self::richText(),
            self::imageCaption(),
            self::twoColumn(),
            self::videoEmbed(),
            self::divider(),
            self::customHtml(),
            self::gallery(),
        ];
    }

    private static function ctaTargetType(string $field): ToggleButtons
    {
        return ToggleButtons::make($field)
            ->label('Tipe target')
            ->options([
                'route' => 'Halaman internal',
                'whatsapp' => 'WhatsApp',
                'url' => 'URL kustom',
            ])
            ->default('route')
            ->inline()
            ->required();
    }

    private static function ctaTargetValue(string $field, string $typeField): TextInput
    {
        return TextInput::make($field)
            ->label('Nilai target')
            ->helperText(fn (Get $get) => match ($get($typeField)) {
                'whatsapp' => 'Kosongkan untuk pakai contact_wa default. Atau isi nomor wa.',
                'route' => 'Nama route, contoh: portfolio.index, contact.index',
                'url' => 'URL lengkap, contoh: https://...',
                default => null,
            })
            ->maxLength(255);
    }

    private static function hero(): Block
    {
        return Block::make('hero')
            ->label('Hero')
            ->icon('heroicon-o-star')
            ->schema([
                TextInput::make('eyebrow')->label('Eyebrow')->maxLength(120),
                TextInput::make('title_setting_key')
                    ->label('Title dari Setting key')
                    ->helperText('Opsional. Contoh: hero_title (akan override field title di bawah)')
                    ->maxLength(64),
                Textarea::make('title')->label('Title')->rows(2),
                TextInput::make('subtitle_setting_key')
                    ->label('Subtitle dari Setting key')
                    ->helperText('Opsional. Contoh: hero_subtitle')
                    ->maxLength(64),
                Textarea::make('subtitle')->label('Subtitle')->rows(2),

                TextInput::make('primary_cta_label')->label('Primary CTA label')->default('Mulai Proyek'),
                self::ctaTargetType('primary_cta_target_type'),
                self::ctaTargetValue('primary_cta_target_value', 'primary_cta_target_type'),

                TextInput::make('secondary_cta_label')->label('Secondary CTA label')->default('Lihat Portofolio'),
                self::ctaTargetType('secondary_cta_target_type'),
                self::ctaTargetValue('secondary_cta_target_value', 'secondary_cta_target_type'),

                Repeater::make('trust_indicators')
                    ->label('Trust indicators')
                    ->schema([
                        TextInput::make('label')->label('Label')->required(),
                        \Filament\Forms\Components\Toggle::make('is_rating')->label('Tampilkan ikon bintang'),
                    ])
                    ->defaultItems(0)
                    ->collapsed(),

                ToggleButtons::make('portfolio_mode')
                    ->label('Mode portfolio grid')
                    ->options(['auto' => 'Otomatis (featured)', 'manual' => 'Pilih manual', 'hidden' => 'Sembunyikan'])
                    ->default('auto')
                    ->inline(),
                TextInput::make('portfolio_limit')
                    ->label('Limit')
                    ->numeric()
                    ->default(4)
                    ->visible(fn (Get $get) => $get('portfolio_mode') === 'auto'),
                Select::make('portfolio_ids')
                    ->label('Pilih portfolio')
                    ->multiple()
                    ->options(fn () => Portfolio::where('is_published', true)->orderByDesc('id')->pluck('name', 'id'))
                    ->visible(fn (Get $get) => $get('portfolio_mode') === 'manual'),
            ]);
    }

    private static function ticker(): Block
    {
        return Block::make('ticker')
            ->label('Ticker / Marquee')
            ->icon('heroicon-o-arrows-right-left')
            ->schema([
                TextInput::make('keywords')
                    ->label('Kata kunci (pisah dengan ·)')
                    ->default('Foto · Video · Cinematic · Editorial · Wedding')
                    ->required(),
            ]);
    }

    private static function serviceCategories(): Block
    {
        return Block::make('service-categories')
            ->label('Kategori Layanan')
            ->icon('heroicon-o-squares-2x2')
            ->schema([
                TextInput::make('eyebrow')->label('Eyebrow')->default('Layanan Studio'),
                TextInput::make('title')->label('Judul')->default('Rangkaian layanan untuk berbagai cerita')->required(),
                Repeater::make('items')
                    ->label('Kategori')
                    ->schema([
                        TextInput::make('name')->label('Nama')->required(),
                        Textarea::make('desc')->label('Deskripsi')->rows(2),
                        TextInput::make('href')->label('Link')->default('/layanan'),
                        Textarea::make('icon')->label('SVG icon (path/lines)')->rows(3),
                    ])
                    ->defaultItems(0)
                    ->collapsed(),
            ]);
    }

    private static function featuredPortfolios(): Block
    {
        return Block::make('featured-portfolios')
            ->label('Portofolio Pilihan')
            ->icon('heroicon-o-photo')
            ->schema([
                TextInput::make('eyebrow')->label('Eyebrow')->default('Karya Pilihan'),
                TextInput::make('title')->label('Judul')->default('Portofolio terbaru')->required(),
                ToggleButtons::make('mode')
                    ->options(['auto' => 'Otomatis (featured)', 'manual' => 'Pilih manual'])
                    ->default('auto')
                    ->inline(),
                TextInput::make('limit')->label('Limit')->numeric()->default(6),
                Select::make('category_id')
                    ->label('Filter kategori (opsional)')
                    ->options(fn () => Category::orderBy('name')->pluck('name', 'id'))
                    ->visible(fn (Get $get) => $get('mode') === 'auto'),
                Select::make('portfolio_ids')
                    ->label('Pilih portfolio')
                    ->multiple()
                    ->options(fn () => Portfolio::where('is_published', true)->orderByDesc('id')->pluck('name', 'id'))
                    ->visible(fn (Get $get) => $get('mode') === 'manual'),
                \Filament\Forms\Components\Toggle::make('show_filter_chips')->label('Tampilkan filter chips')->default(true),
                \Filament\Forms\Components\Toggle::make('show_view_all_link')->label('Tampilkan link "Lihat semua"')->default(true),
            ]);
    }

    private static function whyUs(): Block
    {
        return Block::make('why-us')
            ->label('Mengapa Kami')
            ->icon('heroicon-o-check-badge')
            ->schema([
                TextInput::make('eyebrow')->label('Eyebrow')->default('Mengapa Dwiarta'),
                TextInput::make('title')->label('Judul')->required(),
                Repeater::make('items')
                    ->label('Item')
                    ->schema([
                        TextInput::make('title')->required(),
                        Textarea::make('desc')->rows(3),
                        Textarea::make('icon')->label('SVG icon')->rows(3),
                    ])
                    ->defaultItems(0)
                    ->collapsed(),
            ]);
    }

    private static function process(): Block
    {
        return Block::make('process')
            ->label('Langkah Proses')
            ->icon('heroicon-o-list-bullet')
            ->schema([
                TextInput::make('eyebrow')->label('Eyebrow')->default('Cara Kami Bekerja'),
                TextInput::make('title')->label('Judul')->default('Empat langkah dari ide ke arsip'),
                ToggleButtons::make('mode')
                    ->options(['collection' => 'Dari tabel ProcessStep', 'inline' => 'Manual inline'])
                    ->default('collection')
                    ->inline(),
                TextInput::make('limit')->label('Limit')->numeric()->default(4)->visible(fn (Get $get) => $get('mode') === 'collection'),
                Repeater::make('items')
                    ->label('Langkah (manual)')
                    ->schema([
                        TextInput::make('n')->label('No')->required(),
                        TextInput::make('title')->required(),
                        Textarea::make('desc')->rows(2),
                        TextInput::make('duration')->label('Durasi'),
                    ])
                    ->visible(fn (Get $get) => $get('mode') === 'inline'),
            ]);
    }

    private static function featuredPackages(): Block
    {
        return Block::make('featured-packages')
            ->label('Paket Pilihan')
            ->icon('heroicon-o-gift')
            ->schema([
                TextInput::make('eyebrow')->label('Eyebrow')->default('Paket Layanan'),
                TextInput::make('title')->label('Judul')->required(),
                Textarea::make('subtitle')->rows(2),
                ToggleButtons::make('mode')
                    ->options(['auto' => 'Otomatis (featured)', 'manual' => 'Pilih manual'])
                    ->default('auto')
                    ->inline(),
                TextInput::make('limit')->label('Limit')->numeric()->default(3),
                Select::make('category_id')
                    ->label('Kategori (opsional)')
                    ->options(fn () => Category::orderBy('name')->pluck('name', 'id'))
                    ->visible(fn (Get $get) => $get('mode') === 'auto'),
                Select::make('package_ids')
                    ->label('Pilih paket')
                    ->multiple()
                    ->options(fn () => Package::where('is_active', true)->pluck('name', 'id'))
                    ->visible(fn (Get $get) => $get('mode') === 'manual'),
            ]);
    }

    private static function testimonials(): Block
    {
        return Block::make('testimonials')
            ->label('Testimoni')
            ->icon('heroicon-o-chat-bubble-left-right')
            ->schema([
                TextInput::make('eyebrow')->default('Cerita Klien'),
                TextInput::make('title')->required(),
                ToggleButtons::make('mode')
                    ->options(['collection' => 'Dari tabel', 'inline' => 'Manual inline'])
                    ->default('collection')
                    ->inline(),
                \Filament\Forms\Components\Toggle::make('auto')->label('Auto pilih (sort_order)')->default(true)->visible(fn (Get $get) => $get('mode') === 'collection'),
                Select::make('testimonial_ids')
                    ->label('Pilih testimoni')
                    ->multiple()
                    ->options(fn () => Testimonial::published()->pluck('name', 'id'))
                    ->visible(fn (Get $get) => $get('mode') === 'collection' && ! ($get('auto') ?? true)),
                TextInput::make('limit')->numeric()->default(6)->visible(fn (Get $get) => $get('mode') === 'collection'),
                Repeater::make('items')
                    ->label('Item (manual)')
                    ->schema([
                        Textarea::make('quote')->required()->rows(3),
                        TextInput::make('name')->required(),
                        TextInput::make('context'),
                        TextInput::make('rating')->numeric()->default(5),
                    ])
                    ->visible(fn (Get $get) => $get('mode') === 'inline'),
            ]);
    }

    private static function trustedBy(): Block
    {
        return Block::make('trusted-by')
            ->label('Trusted By (Klien)')
            ->icon('heroicon-o-building-office')
            ->schema([
                TextInput::make('label')->default('Telah dipercaya oleh'),
                Repeater::make('clients')
                    ->label('Daftar klien')
                    ->simple(TextInput::make('name')->required())
                    ->defaultItems(0),
            ]);
    }

    private static function about(): Block
    {
        return Block::make('about')
            ->label('Tentang Kami')
            ->icon('heroicon-o-information-circle')
            ->schema([
                TextInput::make('eyebrow')->default('Tentang Kami'),
                TextInput::make('title')->required(),
                TextInput::make('body_setting_key')
                    ->label('Body dari Setting key')
                    ->helperText('Opsional, contoh: about_text'),
                Textarea::make('body')->rows(4),
                Repeater::make('stats')
                    ->label('Statistik')
                    ->schema([
                        TextInput::make('n')->label('Angka')->required(),
                        TextInput::make('label')->required(),
                    ])
                    ->defaultItems(0)
                    ->collapsed(),
                TextInput::make('cta_label')->label('CTA label'),
                self::ctaTargetType('cta_target_type'),
                self::ctaTargetValue('cta_target_value', 'cta_target_type'),
            ]);
    }

    private static function faq(): Block
    {
        return Block::make('faq')
            ->label('FAQ')
            ->icon('heroicon-o-question-mark-circle')
            ->schema([
                TextInput::make('eyebrow')->default('FAQ'),
                TextInput::make('title')->default('Pertanyaan yang sering ditanyakan')->required(),
                ToggleButtons::make('mode')
                    ->options(['collection' => 'Dari tabel FAQ', 'inline' => 'Manual inline'])
                    ->default('collection')
                    ->inline(),
                Select::make('category')
                    ->label('Filter kategori')
                    ->options(fn () => Faq::query()->whereNotNull('category')->distinct()->pluck('category', 'category'))
                    ->visible(fn (Get $get) => $get('mode') === 'collection'),
                TextInput::make('limit')->numeric()->default(6)->visible(fn (Get $get) => $get('mode') === 'collection'),
                Repeater::make('items')
                    ->label('Item (manual)')
                    ->schema([
                        TextInput::make('question')->required(),
                        Textarea::make('answer')->required()->rows(3),
                    ])
                    ->visible(fn (Get $get) => $get('mode') === 'inline'),
            ]);
    }

    private static function cta(): Block
    {
        return Block::make('cta')
            ->label('CTA Banner')
            ->icon('heroicon-o-megaphone')
            ->schema([
                TextInput::make('eyebrow')->default('Mulai Bersama Kami'),
                Textarea::make('title')->required()->rows(2),
                Textarea::make('subtitle')->rows(2),
                TextInput::make('primary_cta_label')->required(),
                self::ctaTargetType('primary_cta_target_type'),
                self::ctaTargetValue('primary_cta_target_value', 'primary_cta_target_type'),
                TextInput::make('secondary_cta_label'),
                self::ctaTargetType('secondary_cta_target_type'),
                self::ctaTargetValue('secondary_cta_target_value', 'secondary_cta_target_type'),
            ]);
    }

    private static function pageHeader(): Block
    {
        return Block::make('page-header')
            ->label('Page Header')
            ->icon('heroicon-o-bars-3-bottom-left')
            ->schema([
                TextInput::make('eyebrow')->label('Eyebrow'),
                TextInput::make('title')->required(),
                Textarea::make('subtitle')->rows(2),
            ]);
    }

    private static function portfolioGrid(): Block
    {
        return Block::make('portfolio-grid')
            ->label('Portfolio Grid (full)')
            ->icon('heroicon-o-rectangle-stack')
            ->schema([
                \Filament\Forms\Components\Toggle::make('enable_filters')->label('Aktifkan filter')->default(true),
                TextInput::make('per_page')->label('Per halaman')->numeric()->default(18),
            ]);
    }

    private static function packageGrid(): Block
    {
        return Block::make('package-grid')
            ->label('Package Grid (full)')
            ->icon('heroicon-o-cube')
            ->schema([
                ToggleButtons::make('mode')
                    ->options(['auto' => 'Otomatis', 'manual' => 'Pilih manual'])
                    ->default('auto')
                    ->inline(),
                TextInput::make('limit')->numeric()->default(12),
                Select::make('category_id')
                    ->options(fn () => Category::orderBy('name')->pluck('name', 'id'))
                    ->visible(fn (Get $get) => $get('mode') === 'auto'),
                Select::make('package_ids')
                    ->multiple()
                    ->options(fn () => Package::where('is_active', true)->pluck('name', 'id'))
                    ->visible(fn (Get $get) => $get('mode') === 'manual'),
            ]);
    }

    private static function contactForm(): Block
    {
        return Block::make('contact-form')
            ->label('Contact Form')
            ->icon('heroicon-o-envelope')
            ->schema([
                \Filament\Forms\Components\Toggle::make('show_phone')->default(true),
                \Filament\Forms\Components\Toggle::make('show_email')->default(true),
                \Filament\Forms\Components\Toggle::make('show_address')->default(true),
                \Filament\Forms\Components\Toggle::make('show_hours')->default(true),
                Textarea::make('success_message')->rows(2)->default('Pesan Anda berhasil terkirim. Tim kami akan menghubungi balik dalam 1×24 jam.'),
            ]);
    }

    private static function mapEmbed(): Block
    {
        return Block::make('map-embed')
            ->label('Map Embed')
            ->icon('heroicon-o-map')
            ->schema([
                Textarea::make('embed_url')->label('Embed URL (Google Maps iframe src)')->required()->rows(2),
                TextInput::make('title')->default('Lokasi studio'),
                Select::make('height')->options([
                    'h-[300px]' => 'Pendek',
                    'h-[420px]' => 'Sedang',
                    'h-[560px]' => 'Tinggi',
                ])->default('h-[420px]'),
            ]);
    }

    private static function richText(): Block
    {
        return Block::make('rich-text')
            ->label('Rich Text')
            ->icon('heroicon-o-document-text')
            ->schema([
                ToggleButtons::make('width')->options(['narrow' => 'Sempit', 'wide' => 'Sedang', 'full' => 'Penuh'])->default('wide')->inline(),
                RichEditor::make('body')->label('Konten')->required()->columnSpanFull(),
            ]);
    }

    private static function imageCaption(): Block
    {
        return Block::make('image-caption')
            ->label('Image + Caption')
            ->icon('heroicon-o-photo')
            ->schema([
                FileUpload::make('image')->image()->disk('public')->directory('pages')->maxSize(5120)->required(),
                TextInput::make('alt')->label('Alt text'),
                TextInput::make('caption'),
                Select::make('aspect')->options(['original' => 'Original', '1:1' => '1:1', '4:3' => '4:3', '16:9' => '16:9'])->default('original'),
                \Filament\Forms\Components\Toggle::make('full_bleed')->label('Full-bleed'),
            ]);
    }

    private static function twoColumn(): Block
    {
        return Block::make('two-column')
            ->label('Dua Kolom')
            ->icon('heroicon-o-view-columns')
            ->schema([
                Select::make('ratio')->options(['1:1' => '1:1', '2:1' => '2:1', '1:2' => '1:2'])->default('1:1'),
                \Filament\Forms\Components\Toggle::make('reverse_on_mobile'),
                RichEditor::make('left')->label('Kolom kiri')->columnSpanFull(),
                RichEditor::make('right')->label('Kolom kanan')->columnSpanFull(),
            ]);
    }

    private static function videoEmbed(): Block
    {
        return Block::make('video-embed')
            ->label('Video Embed')
            ->icon('heroicon-o-video-camera')
            ->schema([
                TextInput::make('url')->label('URL YouTube atau Vimeo')->url()->required()
                    ->helperText('Hanya YouTube dan Vimeo. URL lain akan diabaikan.'),
                TextInput::make('caption')->label('Caption (opsional)'),
            ]);
    }

    private static function divider(): Block
    {
        return Block::make('divider')
            ->label('Pembatas')
            ->icon('heroicon-o-minus')
            ->schema([
                ToggleButtons::make('style')->options(['rule' => 'Garis', 'gold' => 'Garis emas', 'dots' => 'Titik'])->default('rule')->inline(),
                ToggleButtons::make('spacing')->options(['sm' => 'Kecil', 'md' => 'Sedang', 'lg' => 'Besar'])->default('md')->inline(),
            ]);
    }

    private static function customHtml(): Block
    {
        return Block::make('custom-html')
            ->label('HTML Kustom')
            ->icon('heroicon-o-code-bracket')
            ->schema([
                Textarea::make('html')
                    ->label('HTML')
                    ->rows(10)
                    ->helperText('HTML akan dipurifikasi: <script>, <iframe>, event handler dihapus.')
                    ->columnSpanFull(),
            ]);
    }

    private static function gallery(): Block
    {
        return Block::make('gallery')
            ->label('Galeri Foto')
            ->icon('heroicon-o-photo')
            ->schema([
                Select::make('columns')->options([1 => '1 kolom', 2 => '2 kolom', 3 => '3 kolom', 4 => '4 kolom'])->default(3),
                Repeater::make('items')
                    ->schema([
                        FileUpload::make('image')->image()->disk('public')->directory('pages/gallery')->required(),
                        TextInput::make('alt'),
                        TextInput::make('caption'),
                    ])
                    ->defaultItems(0)
                    ->collapsed(),
            ]);
    }
}
