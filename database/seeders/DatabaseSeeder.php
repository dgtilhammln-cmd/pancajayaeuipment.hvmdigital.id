<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Setting;
use App\Models\Service;
use App\Models\GalleryProject;
use App\Models\Article;
use App\Models\Client;
use App\Models\Testimonial;
use App\Models\WaSetting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Clean broken image settings & old card overrides ────────
        Setting::where('key', 'like', 'value_card_%')->delete();
        Setting::where('key', 'like', 'app_img_%')->delete();
        foreach (['logo', 'logo_white', 'favicon', 'og_image_default', 'hero_featured_image', 'about_featured_image', 'edukasi_center_image', 'hero_bg_image_1', 'hero_bg_image_2', 'hero_bg_image_3', 'hero_model2_slide_1', 'hero_model2_slide_2', 'hero_model2_slide_3', 'hero_model2_slide_4'] as $imgKey) {
            $s = Setting::where('key', $imgKey)->first();
            if ($s && !empty($s->value) && !file_exists(storage_path('app/public/' . ltrim($s->value, '/')))) {
                $s->delete();
            }
        }

        // ── Call Other Seeders ──────────────────────────────────────
        $this->call([
            AdminUserSeeder::class,
            HeroSlideSeeder::class,
            SeoSeeder::class,
            ClientSeeder::class,
            PjeProductSeeder::class,
            PjeArticleSeeder::class,
        ]);

        // ── Admin users are seeded via AdminUserSeeder (called above) ─

        // ── WA Settings ─────────────────────────────────────────────
        WaSetting::query()->delete();
        WaSetting::updateOrCreate(['nomor_wa' => '082134000565'], [
            'label'          => 'WA Bp. Yulius',
            'nomor_wa'       => '082134000565',
            'template_pesan' => 'Halo Panca Jaya Equipment, saya ingin konsultasi mengenai [produk]. Mohon informasi lebih lanjut. Terima kasih.',
            'is_active'      => 1,
            'is_primary'     => 1,
            'order'          => 1,
            'updated_at'     => now(),
        ]);
        WaSetting::updateOrCreate(['nomor_wa' => '08113295456'], [
            'label'          => 'WA Bp. David',
            'nomor_wa'       => '08113295456',
            'template_pesan' => 'Halo Panca Jaya Equipment, saya ingin konsultasi mengenai [produk]. Mohon informasi lebih lanjut. Terima kasih.',
            'is_active'      => 1,
            'is_primary'     => 0,
            'order'          => 2,
            'updated_at'     => now(),
        ]);

        // ── Site Settings ────────────────────────────────────────────
        $settings = [
            // Company
            ['key'=>'company_name',       'value'=>'Panca Jaya Equipment',                  'type'=>'text','group'=>'general','label'=>'Nama Perusahaan'],
            ['key'=>'company_legal_name', 'value'=>'Panca Jaya Equipment (PJE Group)',      'type'=>'text','group'=>'general','label'=>'Nama Legal Perusahaan'],
            ['key'=>'app_name',           'value'=>'Panca Jaya Equipment',                  'type'=>'text','group'=>'seo','label'=>'Nama Aplikasi'],
            ['key'=>'app_url',            'value'=>'https://pancajayaequipment.hvmdigital.id', 'type'=>'text','group'=>'seo','label'=>'URL Domain'],
            ['key'=>'company_phone',      'value'=>'0821-3400-0565',                        'type'=>'text','group'=>'contact','label'=>'Telepon / WA Utama'],
            // Hero
            ['key'=>'hero_headline',      'value'=>'Solusi Lengkap Peralatan Bengkel Modern untuk Bisnis Otomotif Anda', 'type'=>'text','group'=>'hero','label'=>'Hero Headline'],
            ['key'=>'hero_subheadline',   'value'=>'Panca Jaya Equipment (PJE) adalah distributor peralatan bengkel otomotif, peralatan teknik, dan suku cadang terpercaya di Indonesia sejak 2004.','type'=>'text','group'=>'hero','label'=>'Hero Sub-headline'],
            ['key'=>'hero_cta_primary',   'value'=>'Konsultasi Gratis',                     'type'=>'text','group'=>'hero','label'=>'CTA Primary Text'],
            ['key'=>'hero_cta_secondary', 'value'=>'Lihat Katalog Produk',                  'type'=>'text','group'=>'hero','label'=>'CTA Secondary Text'],
            // Section 1: KEUNGGULAN
            ['key'=>'value_section_label', 'value'=>'KEUNGGULAN',                           'type'=>'text','group'=>'section','label'=>'Label Keunggulan'],
            ['key'=>'value_section_title', 'value'=>'Mengapa Pilih Panca Jaya Equipment?',  'type'=>'text','group'=>'section','label'=>'Judul Keunggulan'],
            ['key'=>'value_section_desc',  'value'=>'Distributor resmi peralatan bengkel otomotif, teknik, dan industri dengan layanan konsultasi, instalasi, pelatihan, serta purna jual profesional sejak 2004.','type'=>'text','group'=>'section','label'=>'Deskripsi Keunggulan'],
            // Section 2: APLIKASI
            ['key'=>'aplikasi_section_label', 'value'=>'SEGMEN PELANGGAN',                  'type'=>'text','group'=>'section','label'=>'Label Aplikasi'],
            ['key'=>'aplikasi_section_title', 'value'=>"Cocok untuk\nBerbagai Segmen Bengkel", 'type'=>'text','group'=>'section','label'=>'Judul Aplikasi'],
            ['key'=>'aplikasi_section_desc',  'value'=>'Panca Jaya Equipment melayani kebutuhan peralatan bengkel umum, bengkel resmi/dealer ATPM, lembaga pelatihan, SMK/universitas, hingga fabrikasi dan industri.','type'=>'text','group'=>'section','label'=>'Deskripsi Aplikasi'],
            // Section 3: JANGKAUAN KOTA
            ['key'=>'kota_section_title', 'value'=>'Melayani Pengadaan di Seluruh Indonesia', 'type'=>'text','group'=>'section','label'=>'Judul Jangkauan Kota'],
            ['key'=>'kota_section_desc',  'value'=>'Berbasis di Surabaya, Panca Jaya Equipment siap mengirimkan produk, melakukan instalasi, serta memberikan pelatihan teknis dan layanan purna jual ke seluruh Indonesia.','type'=>'text','group'=>'section','label'=>'Deskripsi Jangkauan Kota'],
            // About
            ['key'=>'about_heading',      'value'=>'Partner Peralatan Bengkel Terpercaya Sejak 2004', 'type'=>'text','group'=>'about','label'=>'About Heading'],
            ['key'=>'about_text',         'value'=>'Berdiri sejak tahun 2004 di Surabaya, Panca Jaya Equipment (PJE) merupakan distributor peralatan bengkel otomotif, peralatan teknik, dan suku cadang. Dengan pengalaman lebih dari 20 tahun, kami menyediakan solusi menyeluruh mulai dari konsultasi, pengadaan, instalasi, pelatihan, hingga perawatan & suku cadang.','type'=>'text','group'=>'about','label'=>'About Text'],
            ['key'=>'visi',               'value'=>'Menjadi partner peralatan bengkel terpercaya di Indonesia dengan menyediakan produk berkualitas, solusi tepat, serta layanan purna jual yang profesional dan dapat diandalkan untuk mendukung pertumbuhan bisnis pelanggan.','type'=>'text','group'=>'about','label'=>'Visi'],
            ['key'=>'misi',               'value'=>'Membangun Panca Jaya Equipment sebagai trusted partner yang memberikan solusi menyeluruh mulai dari konsultasi, penyediaan produk, instalasi, hingga layanan purna jual untuk bisnis bengkel yang profesional, efisien, aman, dan berkelanjutan.','type'=>'text','group'=>'about','label'=>'Misi'],
            // Stats
            ['key'=>'stat_years',         'value'=>'20+',                'type'=>'text','group'=>'stats','label'=>'Tahun Pengalaman'],
            ['key'=>'stat_clients',       'value'=>'500+',               'type'=>'text','group'=>'stats','label'=>'Klien Aktif'],
            ['key'=>'stat_products',      'value'=>'165+ Produk',        'type'=>'text','group'=>'stats','label'=>'Varian Produk'],
            ['key'=>'stat_coverage',      'value'=>'Seluruh Indonesia',  'type'=>'text','group'=>'stats','label'=>'Jangkauan Layanan'],
            // Contact
            ['key'=>'phone',              'value'=>'0821-3400-0565',                                          'type'=>'text','group'=>'contact','label'=>'Telepon'],
            ['key'=>'wa1',                'value'=>'082134000565',                                            'type'=>'text','group'=>'contact','label'=>'WhatsApp Utama'],
            ['key'=>'wa2',                'value'=>'08113295456',                                             'type'=>'text','group'=>'contact','label'=>'WhatsApp 2'],
            ['key'=>'email',              'value'=>'info@pancajayaequipment.hvmdigital.id',                    'type'=>'text','group'=>'contact','label'=>'Email'],
            ['key'=>'contact_email',      'value'=>'info@pancajayaequipment.hvmdigital.id',                    'type'=>'text','group'=>'contact','label'=>'Contact Email'],
            ['key'=>'company_email',      'value'=>'info@pancajayaequipment.hvmdigital.id',                    'type'=>'text','group'=>'contact','label'=>'Company Email'],
            ['key'=>'header_topbar_email','value'=>'info@pancajayaequipment.hvmdigital.id',                    'type'=>'text','group'=>'header','label'=>'Topbar Email'],
            ['key'=>'address',            'value'=>'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah, Kel. Ketabang, Kec. Genteng, Surabaya 60272, Jawa Timur', 'type'=>'text','group'=>'contact','label'=>'Alamat'],
            ['key'=>'company_address',    'value'=>'Jl. Ambengan 1P-Q, Surabaya.',                              'type'=>'text','group'=>'contact','label'=>'Company Address'],
            ['key'=>'header_topbar_address','value'=>'Jl. Ambengan 1P-Q, Surabaya.',                            'type'=>'text','group'=>'header','label'=>'Topbar Address'],
            // Footer
            ['key'=>'footer_desc',        'value'=>'Distributor peralatan bengkel otomotif, peralatan teknik, industrial, dan suku cadang terpercaya di Indonesia sejak 2004.','type'=>'text','group'=>'footer','label'=>'Footer Description'],
            ['key'=>'copyright',          'value'=>'© 2004-2026 Panca Jaya Equipment (PJE Group). All rights reserved.','type'=>'text','group'=>'footer','label'=>'Copyright'],
            // Page Heroes (About, Product, Article, Contact)
            ['key'=>'page_about_hero_label',   'value'=>'TENTANG KAMI', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Label'],
            ['key'=>'page_about_hero_title',   'value'=>'Profil Panca Jaya Equipment', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Title'],
            ['key'=>'page_about_hero_desc',    'value'=>'Lebih dari 20 tahun menjadi partner terpercaya pengadaan peralatan bengkel otomotif, teknik, dan industri di seluruh Indonesia.', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Description'],

            ['key'=>'page_product_hero_label', 'value'=>'KATALOG PRODUK', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Label'],
            ['key'=>'page_product_hero_title', 'value'=>'Peralatan Bengkel & Teknik Lengkap', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Title'],
            ['key'=>'page_product_hero_desc',  'value'=>'Car lift, tyre changer, wheel balancer, wheel alignment (spooring), nitrogen generator, engine scanner, compressor, car wash, dan workshop tools berkualitas.', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Description'],

            ['key'=>'page_article_hero_label', 'value'=>'INFORMASI & PANDUAN', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Label'],
            ['key'=>'page_article_hero_title', 'value'=>'Wawasan & Panduan Peralatan Bengkel', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Title'],
            ['key'=>'page_article_hero_desc',  'value'=>'Pelajari panduan pemilihan peralatan bengkel modern, perawatan car lift, spooring & balancing, serta tips membangun bisnis otomotif yang efisien bersama Panca Jaya Equipment.', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Description'],

            // Article Side Card & Bottom CTA settings
            ['key'=>'page_articles_side_card_label', 'value'=>'KONSULTASI GRATIS', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Label'],
            ['key'=>'page_articles_side_card_title', 'value'=>'Butuh Peralatan Bengkel?', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Title'],
            ['key'=>'page_articles_side_card_desc',  'value'=>'Tim Panca Jaya Equipment siap membantu konsultasi pemilihan alat, instalasi, pelatihan, hingga layanan purna jual di seluruh Indonesia.', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Description'],
            ['key'=>'page_articles_side_card_btn_text', 'value'=>'Konsultasi Gratis', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Button Text'],
            ['key'=>'page_articles_side_card_btn_url',  'value'=>'/contact', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Button URL'],
            ['key'=>'page_articles_side_card_bg_start','value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Start Color'],
            ['key'=>'page_articles_side_card_bg_end',  'value'=>'#1E293B', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card End Color'],
            ['key'=>'page_articles_side_card_bg_dir',  'value'=>'135deg', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Angle'],
            ['key'=>'page_articles_side_card_text_color','value'=>'#FFFFFF', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Text Color'],

            ['key'=>'page_articles_cta_label',  'value'=>'KONSULTASI GRATIS', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Label'],
            ['key'=>'page_articles_cta_title',  'value'=>'Bangun Bengkel Modern & Profesional Bersama PJE', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Title'],
            ['key'=>'page_articles_cta_desc',   'value'=>'Hubungi tim Panca Jaya Equipment untuk konsultasi pemilihan peralatan bengkel, penawaran promo, serta dukungan instalasi dan purna jual.', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Description'],
            ['key'=>'page_articles_cta_bg_start','value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Start Color'],
            ['key'=>'page_articles_cta_bg_end',  'value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA End Color'],
            ['key'=>'page_articles_cta_text_color','value'=>'#FFFFFF', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Text Color'],

            ['key'=>'page_contact_hero_label', 'value'=>'KONTAK KAMI', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Label'],
            ['key'=>'page_contact_hero_title', 'value'=>'Hubungi Panca Jaya Equipment', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Title'],
            ['key'=>'page_contact_hero_desc',  'value'=>'Kunjungi office & showroom kami di Jl. Ambengan 1P-Q Surabaya atau hubungi tim kami via WhatsApp untuk konsultasi gratis dan penawaran harga.', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Description'],
            // SEO
            ['key'=>'meta_title_home',   'value'=>'Panca Jaya Equipment | Distributor Alat Bengkel Otomotif Indonesia',  'type'=>'text','group'=>'seo','label'=>'Meta Title Home'],
            ['key'=>'meta_desc_home',    'value'=>'Distributor alat bengkel otomotif terpercaya di Indonesia sejak 2004. Panca Jaya Equipment menyediakan car lift, tyre changer, wheel balancer, wheel alignment, nitrogen generator, parts & tools.','type'=>'text','group'=>'seo','label'=>'Meta Desc Home'],
            // Home Hero & About & Section Overrides
            ['key'=>'page_home_hero_title',       'value'=>"Solusi Lengkap Peralatan Bengkel\nModern untuk Bisnis Otomotif Anda", 'type'=>'text','group'=>'page_hero'],
            ['key'=>'page_home_hero_desc',        'value'=>'Panca Jaya Equipment (PJE) adalah distributor peralatan bengkel otomotif, peralatan teknik, dan suku cadang terpercaya di Indonesia sejak 2004.', 'type'=>'text','group'=>'page_hero'],
            ['key'=>'hero_model2_line1',          'value'=>'Solusi Lengkap Peralatan', 'type'=>'text','group'=>'hero'],
            ['key'=>'hero_model2_prefix',         'value'=>'Bengkel Modern', 'type'=>'text','group'=>'hero'],
            ['key'=>'hero_model2_highlight',      'value'=>'Indonesia', 'type'=>'text','group'=>'hero'],
            ['key'=>'about_badge_text',           'value'=>'Who We Are', 'type'=>'text','group'=>'about'],
            ['key'=>'about_heading_line1',        'value'=>'Partner Peralatan', 'type'=>'text','group'=>'about'],
            ['key'=>'about_heading_line2',        'value'=>'Bengkel Terpercaya', 'type'=>'text','group'=>'about'],
            ['key'=>'about_desc',                 'value'=>'Berdiri sejak tahun 2004 di Surabaya, Panca Jaya Equipment (PJE) merupakan distributor peralatan bengkel otomotif, peralatan teknik, dan suku cadang dengan pengalaman lebih dari 20 tahun melayani bengkel umum, dealer resmi ATPM, dan institusi pendidikan di seluruh Indonesia.', 'type'=>'textarea','group'=>'about'],
            ['key'=>'about_client_tagline',       'value'=>'Dipercaya ratusan bengkel umum, dealer resmi ATPM, dan institusi pendidikan di seluruh Indonesia', 'type'=>'text','group'=>'about'],
            ['key'=>'about_floating_badge_text',  'value'=>'Distributor Alat Bengkel Sejak 2004', 'type'=>'text','group'=>'about'],
            ['key'=>'about_stat1_val',            'value'=>'20+', 'type'=>'text','group'=>'stats'],
            ['key'=>'about_stat1_label',          'value'=>'Tahun Pengalaman', 'type'=>'text','group'=>'stats'],
            ['key'=>'about_stat2_val',            'value'=>'165+', 'type'=>'text','group'=>'stats'],
            ['key'=>'about_stat2_label',          'value'=>'Varian Peralatan', 'type'=>'text','group'=>'stats'],
            ['key'=>'about_stat3_val',            'value'=>'500+', 'type'=>'text','group'=>'stats'],
            ['key'=>'about_stat3_label',          'value'=>'Bengkel & Klien', 'type'=>'text','group'=>'stats'],
            ['key'=>'product_section_title',      'value'=>"Katalog Peralatan\nBengkel Otomotif", 'type'=>'text','group'=>'section'],
            ['key'=>'product_section_desc',       'value'=>'Menyediakan two post lift, four post lift, scissor lift, tyre changer, wheel balancer, wheel alignment (spooring), nitrogen generator, engine scanner, car wash, dan workshop tools.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'kota_stat_1_title',          'value'=>'Berdiri Sejak 2004', 'type'=>'text','group'=>'section'],
            ['key'=>'kota_stat_1_sub',            'value'=>'Berpengalaman lebih dari 20 tahun melayani bengkel umum, dealer resmi ATPM, dan industri.', 'type'=>'text','group'=>'section'],
            ['key'=>'kota_stat_2_title',          'value'=>'500+ Bengkel & Dealer', 'type'=>'text','group'=>'section'],
            ['key'=>'kota_stat_2_sub',            'value'=>'Dipercaya oleh bengkel umum, dealer resmi ATPM (Toyota, Mitsubishi, Suzuki, Daihatsu, Honda AHASS), hingga institusi pendidikan kejuruan.', 'type'=>'text','group'=>'section'],
            ['key'=>'kota_stat_3_title',          'value'=>'Principal Standar Internasional', 'type'=>'text','group'=>'section'],
            ['key'=>'kota_stat_3_sub',            'value'=>'Mendistribusikan produk berstandar ISO 9001 & KSA 9001 dari HESHBON, CEMB, Lawrence, HANATECH, EAE, dan TOOLS SPERO.', 'type'=>'text','group'=>'section'],
            // Edukasi / Layanan Terpadu Section
            ['key'=>'edukasi_badge',              'value'=>'Layanan Terpadu PJE', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_title',              'value'=>'Solusi Lengkap Bengkel Modern & Layanan Purna Jual', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_desc',               'value'=>'Mulai dari konsultasi pemilihan produk, pengadaan, instalasi, pelatihan mekanik, perawatan berkala, hingga ketersediaan suku cadang asli.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_center_badge',       'value'=>'HESHBON · CEMB · LAWRENCE', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_center_quote',       'value'=>'Investasi peralatan bengkel yang tepat meningkatkan efisiensi servis, akurasi pengerjaan, dan kepercayaan pelanggan bengkel Anda.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_center_name',        'value'=>'Tim Teknis PJE', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_center_role',        'value'=>'Instalasi & Training Spesialis', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c1_quote',           'value'=>'Pemilihan two post lift, four post lift, dan scissor lift yang sesuai kapasitas menjamin keamanan kerja mekanik dan daya tahan jangka panjang.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_c1_name',            'value'=>'Lift Equipment', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c1_role',            'value'=>'Automotive Lifting', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c2_quote',           'value'=>'Kombinasi tyre changer, wheel balancer, dan spooring 3D mempercepat servis ban sekaligus menghasilkan presisi penyetelan roda yang optimal.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_c2_name',            'value'=>'Tire & Spooring', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c2_role',            'value'=>'Wheel Service Division', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c3_quote',           'value'=>'Didukung tenaga teknis andal untuk instalasi, pelatihan pengoperasian alat, perawatan berkala, dan ketersediaan suku cadang resmi.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_c3_name',            'value'=>'After Sales PJE', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c3_role',            'value'=>'Maintenance & Sparepart', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c4_quote',           'value'=>'Peralatan diagnostik seperti engine scanner, uji emisi, dan ATF changer membantu bengkel menangani kendaraan modern secara akurat.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_c4_name',            'value'=>'Diagnostic & Tune-Up', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c4_role',            'value'=>'Workshop Equipment', 'type'=>'text','group'=>'section'],
            // Footer Overrides
            ['key'=>'footer_contact_address',     'value'=>'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah, Kel. Ketabang, Kec. Genteng, Surabaya 60272, Jawa Timur', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_contact_hours',       'value'=>"Senin - Jumat: 08:00 - 17:00 WIB\nSabtu: 08:00 - 15:00 WIB", 'type'=>'textarea','group'=>'footer'],
            ['key'=>'footer_brand_bio',           'value'=>'Distributor peralatan bengkel otomotif, peralatan teknik, industrial, dan suku cadang terpercaya di Indonesia sejak 2004.', 'type'=>'textarea','group'=>'footer'],
            ['key'=>'footer_col_1_title',         'value'=>'Tautan Penting', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_col_1_links',         'value'=>"Tentang Kami | /about\nKatalog Produk | /product\nGaleri Proyek | /gallery\nArtikel & Panduan | /articles\nHubungi Kami | /contact", 'type'=>'textarea','group'=>'footer'],
            ['key'=>'footer_col_2_title',         'value'=>'Kategori Utama', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_col_2_links',         'value'=>"Two Post Lift | /products/two-post-lift-556588\nFour Post Lift | /products/four-post-lift-556594\nMesin Pembuka Ban | /products/mesin-pembuka-ban-tyre-changer-556669\nMesin Balancing | /products/mesin-balancing-wheel-balancer-556657\nMesin Spooring | /products/mesin-spooring-wheel-alignment-556680", 'type'=>'textarea','group'=>'footer'],
            ['key'=>'footer_cta_bg',              'value'=>'#0084ff', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_bottom_bg',           'value'=>'#0084ff', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_bg_color',            'value'=>'#FFFFFF', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_copyright',           'value'=>'© 2004-2026 Panca Jaya Equipment (PJE Group). All rights reserved.', 'type'=>'text','group'=>'footer'],
            ['key'=>'maps_embed',                 'value'=>'https://www.google.com/maps?q=-7.2559626,112.7495876&hl=id&z=17&output=embed', 'type'=>'text','group'=>'footer'],
        ];
        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], array_merge($s, ['created_at'=>now(),'updated_at'=>now()]));
        }

        // Replace any remaining red hex colors in settings DB with #0084ff
        foreach (Setting::all() as $row) {
            if (!empty($row->value) && preg_match('/#(dc2626|ef4444|b91c1c|991b1b|f87171)/i', $row->value)) {
                $row->value = preg_replace('/#(dc2626|ef4444|b91c1c|991b1b|f87171)/i', '#0084ff', $row->value);
                $row->save();
            }
        }

        // ── Gallery Projects (Cleared so gallery auto-hides until real images are uploaded) ───────────
        GalleryProject::query()->delete();

        // ── Clients ──────────────────────────────────────────────────
        Client::query()->delete();
        $clients = [
            ['name'=>'Toyota',                         'city'=>'Nasional',    'order'=>1],
            ['name'=>'Mitsubishi Motors',              'city'=>'Nasional',    'order'=>2],
            ['name'=>'Suzuki & Daihatsu',              'city'=>'Nasional',    'order'=>3],
            ['name'=>'Honda AHASS',                    'city'=>'Nasional',    'order'=>4],
            ['name'=>'B-Quik',                         'city'=>'Nasional',    'order'=>5],
            ['name'=>'Universitas Kristen Petra',      'city'=>'Surabaya',    'order'=>6],
        ];
        foreach ($clients as $c) {
            Client::updateOrCreate(['name'=>$c['name']], array_merge($c, [
                'is_active'=>true,'created_at'=>now(),'updated_at'=>now()
            ]));
        }

        // ── Testimonials ─────────────────────────────────────────────
        Testimonial::truncate();
        Testimonial::insert([
            [
                'name'=>'PT Kartika Sari Mulia',
                'company'=>'Dealer & Bengkel Otomotif',
                'position'=>'Workshop Operations',
                'content'=>'Instalasi two post lift dan peralatan bengkel oleh tim Panca Jaya Equipment berjalan rapi, aman, dan disertai pelatihan operasional yang jelas untuk mekanik kami.',
                'rating'=>5,'is_active'=>1,'order'=>1,'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'name'=>'Shell Quick Workshop',
                'company'=>'Shell Oil Change Express',
                'position'=>'Service Station Partner',
                'content'=>'Panca Jaya Equipment menyediakan peralatan service station yang handal dengan dukungan teknis dan ketersediaan suku cadang yang terjamin.',
                'rating'=>5,'is_active'=>1,'order'=>2,'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'name'=>'Institusi Pendidikan Kejuruan',
                'company'=>'SMK & Lembaga Pelatihan Otomotif',
                'position'=>'Kepala Program Keahlian',
                'content'=>'Peralatan praktik otomotif dan engine trainer dari PJE sangat membantu meningkatkan kompetensi siswa sesuai standar bengkel modern.',
                'rating'=>5,'is_active'=>1,'order'=>3,'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'name'=>'Bengkel Tyre & Spooring',
                'company'=>'Surabaya & Jawa Timur',
                'position'=>'Owner & Kepala Bengkel',
                'content'=>'Mesin tyre changer, wheel balancer, dan spooring 3D dari Panca Jaya Equipment sangat presisi dan mempercepat pengerjaan servis ban harian kami.',
                'rating'=>5,'is_active'=>1,'order'=>4,'created_at'=>now(),'updated_at'=>now()
            ],
        ]);
    }
}

