<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Sync entire database settings, products, categories, hero slides, SEO/AEO/GEO,
     * clients, testimonials, and footer links to Panca Jaya Equipment (PJE).
     */
    public function up(): void
    {
        $yearsExp = max(20, (int) date('Y') - 2004) . '+';

        // 1. Remove old MSE articles & trafo equipments if present
        try {
            DB::table('articles')->truncate();
        } catch (\Throwable $e) {
        }
        try {
            DB::table('equipments')->truncate();
        } catch (\Throwable $e) {
        }

        // 2. Remove broken image settings pointing to missing files from previous project
        $imageKeys = [
            'logo', 'logo_white', 'favicon', 'og_image_default',
            'hero_featured_image', 'about_featured_image', 'edukasi_center_image',
            'hero_bg_image_1', 'hero_bg_image_2', 'hero_bg_image_3',
            'hero_model2_slide_1', 'hero_model2_slide_2', 'hero_model2_slide_3', 'hero_model2_slide_4',
        ];
        foreach ($imageKeys as $imgKey) {
            $row = DB::table('settings')->where('key', $imgKey)->first();
            if ($row && !empty($row->value)) {
                $fullPath = storage_path('app/public/' . ltrim($row->value, '/'));
                if (!file_exists($fullPath)) {
                    DB::table('settings')->where('key', $imgKey)->delete();
                }
            }
        }

        // 3. Run DatabaseSeeder (AdminUserSeeder, HeroSlideSeeder, SeoSeeder, PjeProductSeeder, WA, Clients, Testimonials, Settings)
        Artisan::call('db:seed', [
            '--class' => 'Database\\Seeders\\DatabaseSeeder',
            '--force' => true,
        ]);

        // 4. Override all remaining keys that were set by old MSE migrations
        $pjeOverrides = [
            'page_home_hero_title'       => "Solusi Lengkap Peralatan Bengkel\nModern untuk Bisnis Otomotif Anda",
            'page_home_hero_desc'        => 'Panca Jaya Equipment (PJE) adalah distributor peralatan bengkel otomotif, peralatan teknik, dan suku cadang terpercaya di Indonesia sejak 2004.',
            'hero_model2_line1'          => 'Solusi Lengkap Peralatan',
            'hero_model2_prefix'         => 'Bengkel Modern',
            'hero_model2_highlight'      => 'Indonesia',

            'about_desc'                 => 'Berdiri sejak tahun 2004 di Surabaya, Panca Jaya Equipment (PJE) merupakan distributor peralatan bengkel otomotif, peralatan teknik, dan suku cadang dengan pengalaman lebih dari ' . $yearsExp . ' tahun melayani bengkel umum, dealer resmi ATPM, dan institusi pendidikan di seluruh Indonesia.',
            'about_floating_badge_text'  => 'Distributor Alat Bengkel Sejak 2004',
            'about_stat1_val'            => $yearsExp,
            'about_stat1_label'          => 'Tahun Pengalaman',
            'about_stat2_val'            => '165+',
            'about_stat2_label'          => 'Varian Peralatan',
            'about_stat3_val'            => '500+',
            'about_stat3_label'          => 'Bengkel & Klien',

            'product_section_title'      => "Katalog Peralatan\nBengkel Otomotif",
            'product_section_desc'       => 'Menyediakan two post lift, four post lift, scissor lift, tyre changer, wheel balancer, wheel alignment (spooring), nitrogen generator, engine scanner, car wash, dan workshop tools.',

            'kota_stat_1_title'          => 'Berdiri Sejak 2004',
            'kota_stat_1_sub'            => 'Berpengalaman lebih dari ' . $yearsExp . ' tahun melayani bengkel umum, dealer resmi ATPM, dan industri.',
            'kota_stat_2_title'          => '500+ Bengkel & Dealer',
            'kota_stat_2_sub'            => 'Dipercaya oleh bengkel umum, dealer resmi ATPM (Toyota, Mitsubishi, Suzuki, Daihatsu, Honda AHASS), hingga institusi pendidikan kejuruan.',
            'kota_stat_3_title'          => 'Principal Standar Internasional',
            'kota_stat_3_sub'            => 'Mendistribusikan produk berstandar ISO 9001 & KSA 9001 dari HESHBON, CEMB, Lawrence, HANATECH, EAE, dan TOOLS SPERO.',

            'footer_contact_address'     => 'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah, Kel. Ketabang, Kec. Genteng, Surabaya 60272, Jawa Timur',
            'footer_contact_hours'       => "Senin - Jumat: 08:00 - 17:00 WIB\nSabtu: 08:00 - 15:00 WIB",
            'footer_brand_bio'           => 'Distributor peralatan bengkel otomotif, peralatan teknik, industrial, dan suku cadang terpercaya di Indonesia sejak 2004.',
            'footer_col_1_title'         => 'Tautan Penting',
            'footer_col_1_links'         => "Tentang Kami | /about\nKatalog Produk | /product\nGaleri Proyek | /gallery\nArtikel & Panduan | /articles\nHubungi Kami | /contact",
            'footer_col_2_title'         => 'Kategori Utama',
            'footer_col_2_links'         => "Two Post Lift | /k/two-post-lift-545654\nFour Post Lift | /k/four-post-lift-545657\nMesin Pembuka Ban | /k/mesin-pembuka-ban-545646\nMesin Balancing | /k/mesin-balancing-545650\nMesin Spooring | /k/mesin-spooring-545649",
        ];

        foreach ($pjeOverrides as $key => $val) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value'      => $val,
                    'type'       => 'text',
                    'group'      => 'general',
                    'updated_at' => now(),
                ]
            );
        }

        // 5. Clear all caches
        Cache::flush();
        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            Artisan::call('config:clear');
        } catch (\Throwable $e) {
        }
    }

    public function down(): void
    {
        // No destructive rollback
    }
};
