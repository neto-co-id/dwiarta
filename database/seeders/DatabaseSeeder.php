<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\ReminderSchedule;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dwiarta.test'],
            [
                'name' => 'Admin Dwiarta',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $this->seedWhitelabel();
        $this->seedCategories();
        $this->seedReminderSchedules();
        $this->seedPackages();
        $this->seedServices();
        $this->seedPortfolios();

        $this->call(PagesSeeder::class);
    }

    private function seedWhitelabel(): void
    {
        $defaults = [
            ['brand_name', 'Dwiarta', 'string', 'brand'],
            ['brand_tagline', 'Professional Video & Photo Editor', 'string', 'brand'],
            ['brand_logo', null, 'string', 'brand'],
            ['brand_icon', null, 'string', 'brand'],
            ['primary_color', '#0f172a', 'string', 'brand'],
            ['accent_color', '#f59e0b', 'string', 'brand'],
            ['hero_title', 'Cerita visual yang membekas.', 'string', 'home'],
            ['hero_subtitle', 'Studio editing foto & video untuk wedding, brand, dan momen yang layak dikenang.', 'string', 'home'],
            ['hero_image', null, 'string', 'home'],
            ['hero_cta_text', 'Booking sekarang', 'string', 'home'],
            ['about_title', 'Tentang Dwiarta', 'string', 'home'],
            ['about_text', 'Dwiarta adalah studio post-production yang menggabungkan ketelitian editor profesional dengan rasa estetik sinematik. Kami percaya setiap frame punya nyawa.', 'string', 'home'],
            ['contact_phone', '+62 812-3456-7890', 'string', 'contact'],
            ['contact_email', 'halo@dwiarta.id', 'string', 'contact'],
            ['contact_address', 'Jl. Visual No. 24, Yogyakarta, Indonesia', 'string', 'contact'],
            ['contact_wa', '628123456789', 'string', 'contact'],
            ['social_instagram', 'https://instagram.com/dwiarta', 'string', 'social'],
            ['social_youtube', 'https://youtube.com/@dwiarta', 'string', 'social'],
            ['social_tiktok', 'https://tiktok.com/@dwiarta', 'string', 'social'],
            ['social_facebook', '', 'string', 'social'],
            ['business_hours', 'Senin – Sabtu, 09:00 – 18:00 WIB', 'string', 'contact'],
            ['footer_text', '© ' . date('Y') . ' Dwiarta Studio. Semua hak dilindungi.', 'string', 'footer'],
            ['invoice_prefix', 'INV-DWA', 'string', 'invoice'],
            ['invoice_footer', 'Terima kasih telah mempercayai Dwiarta. Transfer ke: BCA 1234567890 a.n. Dwiarta Studio.', 'string', 'invoice'],
            ['invoice_due_days', '7', 'integer', 'invoice'],
            ['bank_name', 'BCA', 'string', 'invoice'],
            ['bank_account_number', '1234567890', 'string', 'invoice'],
            ['bank_account_name', 'Dwiarta Studio', 'string', 'invoice'],
            ['meta_description', 'Dwiarta — studio editing foto dan video profesional. Wedding, branding, content creator, dan corporate.', 'string', 'seo'],
            ['meta_keywords', 'video editor, photo editor, wedding videographer, dwiarta, jasa edit video', 'string', 'seo'],
        ];

        foreach ($defaults as [$key, $value, $type, $group]) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => $type, 'group' => $group]
            );
        }
    }

    private function seedCategories(): void
    {
        $data = [
            ['Wedding', [
                'Akad & Resepsi', 'Pre-Wedding', 'Engagement', 'After Wedding',
            ]],
            ['Branding & Corporate', [
                'Company Profile', 'Product Photography', 'Event Coverage',
            ]],
            ['Content Creator', [
                'YouTube Edit', 'Short Form (Reels/TikTok)', 'Podcast Edit',
            ]],
            ['Personal & Family', [
                'Maternity', 'Newborn', 'Family Portrait', 'Birthday',
            ]],
        ];

        foreach ($data as $i => [$catName, $subs]) {
            $cat = Category::firstOrCreate(
                ['slug' => str()->slug($catName)],
                ['name' => $catName, 'sort_order' => $i, 'is_active' => true]
            );

            foreach ($subs as $j => $subName) {
                Subcategory::firstOrCreate(
                    ['category_id' => $cat->id, 'slug' => str()->slug($subName)],
                    ['name' => $subName, 'sort_order' => $j, 'is_active' => true]
                );
            }
        }
    }

    private function seedReminderSchedules(): void
    {
        $data = [
            ['1 Bulan Setelah', 1, 'months', 'Halo {customer}, terima kasih sudah mempercayakan momen Anda kepada {brand} sebulan lalu. Apakah ada momen baru yang ingin kami abadikan?'],
            ['3 Bulan Setelah', 3, 'months', 'Halo {customer}, sudah 3 bulan sejak kita bekerja sama. Kami ingin tetap menjadi bagian dari momen Anda — ada rencana sesi baru?'],
            ['6 Bulan Setelah', 6, 'months', 'Halo {customer}, sudah setengah tahun! Apakah ada momen spesial mendatang yang bisa kami bantu dokumentasikan?'],
            ['1 Tahun Setelah', 12, 'months', 'Halo {customer}, selamat 1 tahun sejak kita bekerja sama. Apakah Anda ingin merayakannya dengan sesi baru?'],
        ];

        foreach ($data as $i => [$name, $value, $unit, $message]) {
            ReminderSchedule::firstOrCreate(
                ['name' => $name],
                [
                    'interval_value' => $value,
                    'interval_unit' => $unit,
                    'default_message' => $message,
                    'is_active' => true,
                    'sort_order' => $i,
                ]
            );
        }
    }

    private function seedPackages(): void
    {
        $wedding = Category::where('slug', 'wedding')->first();
        $corporate = Category::where('slug', 'branding-corporate')->first();
        $content = Category::where('slug', 'content-creator')->first();

        $data = [
            [
                'category_id' => $wedding?->id,
                'name' => 'Cinematic Wedding Story',
                'description' => 'Paket lengkap untuk wedding day. Termasuk video cinematic 5 menit, highlight reels 60 detik, dan 100 foto edited.',
                'price' => 8500000,
                'duration_estimate' => '10 jam shoot + 14 hari edit',
                'features' => ['1 videografer + 1 fotografer', 'Cinematic edit 5 menit', 'Highlight 60 detik', '100 foto edited', 'Color grading premium'],
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => $wedding?->id,
                'name' => 'Pre-Wedding Story',
                'description' => 'Pre-wedding 1 lokasi dengan video 90 detik dan 30 foto premium.',
                'price' => 3500000,
                'duration_estimate' => '4 jam + 7 hari edit',
                'features' => ['1 lokasi outdoor', 'Video 90 detik', '30 foto edited', 'Mood board consultation'],
                'sort_order' => 2,
            ],
            [
                'category_id' => $corporate?->id,
                'name' => 'Company Profile Pro',
                'description' => 'Video profil perusahaan profesional 3 menit dengan voice over.',
                'price' => 12500000,
                'duration_estimate' => '2 hari shoot + 21 hari produksi',
                'features' => ['Konsep + storyboard', 'Voice over profesional', 'Motion graphic', 'Output 4K + versi sosmed'],
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'category_id' => $content?->id,
                'name' => 'YouTube Editor Monthly',
                'description' => 'Editing 8 video YouTube long-form per bulan dengan style konsisten.',
                'price' => 4500000,
                'duration_estimate' => 'Per bulan, turnaround 48 jam',
                'features' => ['8 video / bulan', 'Color grading', 'Sound design', 'Thumbnail design'],
                'sort_order' => 4,
            ],
        ];

        foreach ($data as $row) {
            Package::firstOrCreate(
                ['slug' => str()->slug($row['name'])],
                array_merge($row, ['is_active' => true])
            );
        }
    }

    private function seedServices(): void
    {
        $data = [
            ['Color Grading Per Klip', 'Premium color grading untuk satu klip video hingga 5 menit.', 350000, 'per klip', 'palette'],
            ['Photo Retouching', 'Retouch profesional untuk satu foto: skin, color, removal.', 75000, 'per foto', 'sparkles'],
            ['Voice Over Indonesia', 'Voice over profesional bahasa Indonesia hingga 200 kata.', 500000, 'per naskah', 'microphone'],
            ['Subtitle & Translate', 'Pembuatan subtitle dan terjemahan untuk video.', 25000, 'per menit', 'language'],
            ['Motion Graphic', 'Animasi motion graphic kustom untuk intro/transisi.', 800000, 'per scene', 'film'],
            ['Album Cetak Premium', 'Cetak album foto premium hardcover ukuran 20x30.', 1500000, 'per album', 'book'],
        ];

        foreach ($data as $i => [$name, $desc, $price, $unit, $icon]) {
            Service::firstOrCreate(
                ['slug' => str()->slug($name)],
                [
                    'name' => $name,
                    'description' => $desc,
                    'price' => $price,
                    'unit' => $unit,
                    'icon' => $icon,
                    'is_active' => true,
                    'sort_order' => $i,
                ]
            );
        }
    }

    private function seedPortfolios(): void
    {
        $wedding = Category::where('slug', 'wedding')->first();
        $corporate = Category::where('slug', 'branding-corporate')->first();
        $content = Category::where('slug', 'content-creator')->first();
        $personal = Category::where('slug', 'personal-family')->first();

        $weddingSub = $wedding?->subcategories()->where('slug', 'akad-resepsi')->first();
        $preWedSub = $wedding?->subcategories()->where('slug', 'pre-wedding')->first();
        $companySub = $corporate?->subcategories()->where('slug', 'company-profile')->first();
        $productSub = $corporate?->subcategories()->where('slug', 'product-photography')->first();
        $reelsSub = $content?->subcategories()->where('slug', 'short-form-reels-tiktok')->first();
        $youtubeSub = $content?->subcategories()->where('slug', 'youtube-edit')->first();
        $familySub = $personal?->subcategories()->where('slug', 'family-portrait')->first();

        $items = [
            ['Sasha & Bima — Akad Yogyakarta', $wedding, $weddingSub, 'photo', 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1200&auto=format&fit=crop', null, true],
            ['Tara & Reza Pre-Wedding Sumba', $wedding, $preWedSub, 'video', 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=1200&auto=format&fit=crop', 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', true],
            ['Karya Indonesia — Brand Story', $corporate, $companySub, 'video', 'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?w=1200&auto=format&fit=crop', 'https://www.youtube.com/watch?v=ScMzIvxBSi4', true],
            ['Lavare Skincare Lookbook', $corporate, $productSub, 'photo', 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=1200&auto=format&fit=crop', null, false],
            ['Daily Reels — Foodie Series', $content, $reelsSub, 'video', 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&auto=format&fit=crop', 'https://www.youtube.com/watch?v=jNQXAC9IVRw', false],
            ['Editor\'s Cut — Studio Vlog', $content, $youtubeSub, 'video', 'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?w=1200&auto=format&fit=crop', 'https://www.youtube.com/watch?v=hY7m5jjJ9mM', false],
            ['Kemala Family at Home', $personal, $familySub, 'photo', 'https://images.unsplash.com/photo-1511895426328-dc8714191300?w=1200&auto=format&fit=crop', null, true],
            ['Studio Color Test — Sunset Palette', $corporate, $productSub, 'photo', 'https://images.unsplash.com/photo-1493863641943-9b68992a8d07?w=1200&auto=format&fit=crop', null, false],
            ['Reels Sound Design — Coffee', $content, $reelsSub, 'video', 'https://images.unsplash.com/photo-1442550528053-c431ecb55509?w=1200&auto=format&fit=crop', 'https://vimeo.com/76979871', false],
        ];

        foreach ($items as $i => [$name, $cat, $sub, $type, $imageUrl, $videoUrl, $featured]) {
            if (! $cat) {
                continue;
            }

            Portfolio::firstOrCreate(
                ['slug' => str()->slug($name)],
                [
                    'category_id' => $cat->id,
                    'subcategory_id' => $sub?->id,
                    'name' => $name,
                    'description' => 'Portfolio sample untuk demo halaman. Ganti dengan karya asli melalui dashboard admin.',
                    'type' => $type,
                    'image_url' => $imageUrl,
                    'video_url' => $videoUrl,
                    'client_name' => 'Sample Client',
                    'project_date' => now()->subMonths(rand(1, 18))->toDateString(),
                    'is_featured' => $featured,
                    'is_published' => true,
                    'sort_order' => $i,
                ]
            );
        }
    }
}
