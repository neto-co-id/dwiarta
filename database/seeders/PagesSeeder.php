<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use App\Models\ProcessStep;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedTestimonials();
        $this->seedFaqs();
        $this->seedProcessSteps();
        $this->seedHomePage();
        $this->seedPortfolioPage();
        $this->seedServicesPage();
        $this->seedContactPage();
    }

    private function seedTestimonials(): void
    {
        $rows = [
            ['Tim Dwiarta benar-benar menangkap esensi acara kami. Hasilnya melebihi ekspektasi.', 'Maya & Adit', 'Wedding · Bali, 2025'],
            ['Foto produk yang dihasilkan langsung mendongkrak conversion rate kami di marketplace.', 'Rendra K.', 'Komersial · Jakarta, 2025'],
            ['Sangat profesional dari konsultasi sampai delivery. Komunikasinya transparan dan responsif.', 'Lestari F.', 'Pre-Wedding · Yogyakarta, 2024'],
            ['Video event corporate kami dibuat dengan sentuhan sinematik yang tidak pasaran. Highly recommended.', 'PT Aksara Mandiri', 'Corporate Event · 2024'],
            ['Editorial pre-wedding yang melebihi ekspektasi. Setiap frame terasa seperti halaman majalah.', 'Dimas & Anya', 'Pre-Wedding · Bandung, 2025'],
            ['Hasil foto resepsi keluarga kami terasa hidup dan natural. Tidak kaku seperti dokumentasi biasa.', 'Keluarga Wijaya', 'Family Event · Surabaya, 2024'],
        ];

        foreach ($rows as $i => [$quote, $name, $context]) {
            Testimonial::firstOrCreate(
                ['name' => $name, 'context' => $context],
                [
                    'quote' => $quote,
                    'rating' => 5,
                    'is_published' => true,
                    'sort_order' => $i,
                ]
            );
        }
    }

    private function seedFaqs(): void
    {
        $rows = [
            ['Bagaimana proses booking dari awal sampai delivery?', 'Setelah konsultasi & quote disetujui, kami kirim invoice DP 50%. Pembayaran DP mengunci tanggal Anda di kalender. Pelunasan dilakukan sebelum hari-H atau sesuai kesepakatan.'],
            ['Apakah harga paket bisa disesuaikan?', 'Ya, kami menyediakan paket custom sesuai kebutuhan acara dan budget Anda. Konsultasi awal gratis tanpa komitmen — tim kami akan bantu merancang paket yang paling pas.'],
            ['Berapa lama estimasi pengerjaan foto & video?', 'Foto: 7-14 hari kerja setelah hari-H. Video sinematik: 14-30 hari kerja tergantung durasi dan tingkat kompleksitas. Highlight reel bisa dikirim lebih awal untuk kebutuhan tertentu.'],
            ['Berapa kali revisi yang termasuk dalam paket?', 'Setiap paket sudah include revisi sesuai cakupannya — biasanya 1-3 ronde untuk video dan unlimited minor adjustment untuk foto. Detail revisi dijelaskan sebelum kontrak.'],
            ['Apakah bisa booking di luar kota atau luar pulau?', 'Tentu. Kami siap mengerjakan proyek di seluruh Indonesia dan ke luar negeri. Biaya akomodasi & transportasi tim akan dihitung terpisah dan transparan di awal.'],
            ['Bagaimana metode pembayaran & kebijakan pembatalan?', 'Pembayaran via transfer bank (detail di invoice). DP 50% non-refundable untuk mengunci tanggal. Pelunasan H-7. Pembatalan H-30 mendapat refund 25% dari total kontrak.'],
        ];

        foreach ($rows as $i => [$question, $answer]) {
            Faq::firstOrCreate(
                ['question' => $question],
                [
                    'answer' => $answer,
                    'category' => 'umum',
                    'is_published' => true,
                    'sort_order' => $i,
                ]
            );
        }
    }

    private function seedProcessSteps(): void
    {
        $rows = [
            ['01', 'Konsultasi', 'Diskusi brief, paket, dan timeline. Kami bantu rancang konsep yang sesuai.', 'Gratis · 1-3 hari'],
            ['02', 'Booking', 'DP & jadwal dikunci di kalender. Brief produksi finalized.', '1-2 hari'],
            ['03', 'Produksi', 'Hari-H + editing dengan visual treatment yang sudah disepakati.', '7-30 hari'],
            ['04', 'Delivery', 'Foto & video final dikirim via cloud + after-support 30 hari.', 'Lifetime archive'],
        ];

        foreach ($rows as $i => [$number, $title, $desc, $duration]) {
            ProcessStep::firstOrCreate(
                ['number' => $number],
                [
                    'title' => $title,
                    'description' => $desc,
                    'duration_label' => $duration,
                    'sort_order' => $i,
                ]
            );
        }
    }

    private function seedHomePage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Beranda',
                'status' => 'published',
                'published_at' => now(),
                'is_system' => true,
                'route_name' => 'home',
            ]
        );

        $sections = [
            ['hero', [
                'eyebrow' => 'Studio Foto & Video · Indonesia',
                'title_setting_key' => 'hero_title',
                'subtitle_setting_key' => 'hero_subtitle',
                'primary_cta_label' => 'Mulai Proyek',
                'primary_cta_target_type' => 'whatsapp',
                'primary_cta_target_value' => null,
                'secondary_cta_label' => 'Lihat Portofolio',
                'secondary_cta_target_type' => 'route',
                'secondary_cta_target_value' => 'portfolio.index',
                'trust_indicators' => [
                    ['label' => '4.9', 'is_rating' => true],
                    ['label' => '200+ klien'],
                    ['label' => '5 tahun berkarya'],
                ],
                'portfolio_mode' => 'auto',
                'portfolio_limit' => 4,
            ]],
            ['ticker', [
                'keywords' => 'Foto · Video · Cinematic · Editorial · Wedding · Pre-Wedding · Event · Produk · Komersial',
            ]],
            ['service-categories', [
                'eyebrow' => 'Layanan Studio',
                'title' => 'Rangkaian layanan untuk berbagai cerita',
                'items' => [
                    ['name' => 'Wedding', 'desc' => 'Cinematic films & editorial photography untuk hari spesial Anda.', 'href' => '/layanan?cat=wedding', 'icon' => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>'],
                    ['name' => 'Pre-Wedding', 'desc' => 'Editorial concept shoots dengan storytelling yang personal.', 'href' => '/layanan?cat=prewedding', 'icon' => '<path d="M12 3v18M3 12h18"/><circle cx="12" cy="12" r="9"/>'],
                    ['name' => 'Event', 'desc' => 'Dokumentasi acara korporat, gathering, hingga konser musik.', 'href' => '/layanan?cat=event', 'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
                    ['name' => 'Produk & Komersial', 'desc' => 'Foto produk, lookbook, hingga company profile profesional.', 'href' => '/layanan?cat=produk', 'icon' => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>'],
                ],
            ]],
            ['featured-portfolios', [
                'eyebrow' => 'Karya Pilihan',
                'title' => 'Portofolio terbaru',
                'mode' => 'auto',
                'limit' => 6,
                'category_id' => null,
                'show_filter_chips' => true,
                'show_view_all_link' => true,
            ]],
            ['why-us', [
                'eyebrow' => 'Mengapa Dwiarta',
                'title' => 'Profesionalisme yang terlihat di setiap detail',
                'items' => [
                    ['title' => 'Tim Berpengalaman 5+ Tahun', 'desc' => 'Spesialis foto & video sinematik dengan ratusan proyek selesai untuk klien dari berbagai industri.', 'icon' => '<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>'],
                    ['title' => 'Peralatan Profesional Lengkap', 'desc' => 'Kamera mirrorless full-frame, gimbal, drone, dan lighting kit berstandar broadcast.', 'icon' => '<path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>'],
                    ['title' => 'Estetika Sinematik & Editorial', 'desc' => 'Setiap proyek dirancang dengan visual storytelling yang konsisten dan timeless.', 'icon' => '<rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/>'],
                    ['title' => 'Revisi Hingga Puas', 'desc' => 'Kami menyediakan revisi sesuai paket dengan komunikasi terbuka di setiap tahap.', 'icon' => '<polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>'],
                    ['title' => 'Pengiriman Cepat & Tepat Waktu', 'desc' => 'Timeline produksi & delivery yang transparan dengan progress update berkala.', 'icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
                    ['title' => 'Konsultasi Gratis & Personal', 'desc' => 'Diskusikan visi acara Anda tanpa biaya — kami bantu rancang konsep terbaik.', 'icon' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>'],
                ],
            ]],
            ['process', [
                'eyebrow' => 'Cara Kami Bekerja',
                'title' => 'Empat langkah dari ide ke arsip',
                'mode' => 'collection',
                'limit' => 4,
            ]],
            ['featured-packages', [
                'eyebrow' => 'Paket Layanan',
                'title' => 'Pilihan paket untuk setiap skala momen',
                'subtitle' => 'Custom paket tersedia. Konsultasi gratis untuk merancang yang paling pas.',
                'mode' => 'auto',
                'limit' => 3,
            ]],
            ['testimonials', [
                'eyebrow' => 'Cerita Klien',
                'title' => 'Kepercayaan yang dipupuk frame demi frame',
                'mode' => 'collection',
                'limit' => 6,
            ]],
            ['trusted-by', [
                'label' => 'Telah dipercaya oleh',
                'clients' => [
                    'PT Aksara Mandiri', 'Bank Buana', 'Hotel Padma Bali',
                    'Universitas Karya', 'Garuda Group', 'Tenun Lestari',
                    'Cafe Saudara', 'Studio Lanskap', 'Klinik Sehat Bersama',
                    'Kopi Tjap Daun', 'Maharani Wedding', 'Anom Production',
                ],
            ]],
            ['about', [
                'eyebrow' => 'Tentang Kami',
                'title' => 'Kami percaya setiap momen layak diabadikan',
                'body_setting_key' => 'about_text',
                'stats' => [
                    ['n' => '200+', 'label' => 'Klien Puas'],
                    ['n' => '5', 'label' => 'Tahun Berkarya'],
                    ['n' => '1.000+', 'label' => 'Proyek Selesai'],
                ],
                'cta_label' => 'Kenali Kami',
                'cta_target_type' => 'route',
                'cta_target_value' => 'contact.index',
            ]],
            ['faq', [
                'eyebrow' => 'FAQ',
                'title' => 'Pertanyaan yang sering ditanyakan',
                'mode' => 'collection',
                'category' => null,
                'limit' => 6,
            ]],
            ['cta', [
                'eyebrow' => 'Mulai Bersama Kami',
                'title' => 'Siap mengabadikan momen Anda?',
                'subtitle' => 'Konsultasi gratis · Tanpa komitmen · Respons cepat',
                'primary_cta_label' => 'Mulai Konsultasi',
                'primary_cta_target_type' => 'whatsapp',
                'primary_cta_target_value' => null,
                'secondary_cta_label' => 'Lihat Portofolio',
                'secondary_cta_target_type' => 'route',
                'secondary_cta_target_value' => 'portfolio.index',
            ]],
        ];

        $this->resyncSections($page, $sections);
    }

    private function seedPortfolioPage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'portofolio'],
            [
                'title' => 'Portofolio',
                'status' => 'published',
                'published_at' => now(),
                'is_system' => true,
                'route_name' => 'portfolio.index',
            ]
        );

        $sections = [
            ['page-header', [
                'eyebrow' => 'Karya Kami',
                'title' => 'Portofolio',
                'subtitle' => 'Jelajahi koleksi karya kami — wedding cinematic, editorial pre-wedding, brand story, hingga content creation.',
            ]],
            ['portfolio-grid', [
                'enable_filters' => true,
                'per_page' => 18,
            ]],
            ['cta', [
                'eyebrow' => 'Mulai Bersama Kami',
                'title' => 'Punya cerita yang ingin diabadikan?',
                'subtitle' => 'Mari diskusikan konsep dan paket yang paling sesuai.',
                'primary_cta_label' => 'Mulai Konsultasi',
                'primary_cta_target_type' => 'whatsapp',
                'primary_cta_target_value' => null,
                'secondary_cta_label' => 'Lihat Layanan',
                'secondary_cta_target_type' => 'route',
                'secondary_cta_target_value' => 'services.index',
            ]],
        ];

        $this->resyncSections($page, $sections);
    }

    private function seedServicesPage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'layanan'],
            [
                'title' => 'Layanan',
                'status' => 'published',
                'published_at' => now(),
                'is_system' => true,
                'route_name' => 'services.index',
            ]
        );

        $sections = [
            ['page-header', [
                'eyebrow' => 'Apa yang Kami Tawarkan',
                'title' => 'Layanan & Paket',
                'subtitle' => 'Dari paket lengkap hingga layanan satuan — kami sesuaikan dengan kebutuhan dan budget Anda.',
            ]],
            ['package-grid', [
                'mode' => 'auto',
                'limit' => 12,
            ]],
            ['featured-portfolios', [
                'eyebrow' => 'Hasil Kerja Kami',
                'title' => 'Lihat karya-karya terbaru',
                'mode' => 'auto',
                'limit' => 6,
                'show_filter_chips' => false,
                'show_view_all_link' => true,
            ]],
            ['cta', [
                'eyebrow' => 'Mulai Bersama Kami',
                'title' => 'Siap memulai proyek Anda?',
                'subtitle' => 'Konsultasi gratis tanpa komitmen.',
                'primary_cta_label' => 'Konsultasi Sekarang',
                'primary_cta_target_type' => 'whatsapp',
                'primary_cta_target_value' => null,
                'secondary_cta_label' => 'Lihat Portofolio',
                'secondary_cta_target_type' => 'route',
                'secondary_cta_target_value' => 'portfolio.index',
            ]],
        ];

        $this->resyncSections($page, $sections);
    }

    private function seedContactPage(): void
    {
        $page = Page::updateOrCreate(
            ['slug' => 'kontak'],
            [
                'title' => 'Kontak',
                'status' => 'published',
                'published_at' => now(),
                'is_system' => true,
                'route_name' => 'contact.index',
            ]
        );

        $sections = [
            ['page-header', [
                'eyebrow' => 'Mari Berkenalan',
                'title' => 'Hubungi Kami',
                'subtitle' => 'Tim kami siap menjawab pertanyaan dan membantu merancang paket yang sesuai.',
            ]],
            ['contact-form', [
                'show_phone' => true,
                'show_email' => true,
                'show_address' => true,
                'show_hours' => true,
                'success_message' => 'Pesan Anda berhasil terkirim. Tim kami akan menghubungi balik dalam 1×24 jam.',
            ]],
            ['faq', [
                'eyebrow' => 'FAQ',
                'title' => 'Pertanyaan yang sering ditanyakan',
                'mode' => 'collection',
                'category' => null,
                'limit' => 6,
            ]],
        ];

        $this->resyncSections($page, $sections);
    }

    private function resyncSections(Page $page, array $sections): void
    {
        $page->sections()->delete();

        foreach ($sections as $i => [$type, $data]) {
            $page->sections()->create([
                'type' => $type,
                'data' => $data,
                'is_visible' => true,
                'sort_order' => $i,
            ]);
        }
    }
}
