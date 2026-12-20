<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

/**
 * SEO, AEO & GEO Schema Seeder for Panca Jaya Equipment (PJE).
 */
class SeoSeeder extends Seeder
{
    public function run(): void
    {
        $companyName = Setting::get('company_name', 'Panca Jaya Equipment');

        // 1. Meta Titles, Descriptions, and Keywords per Page
        $seo = [
            'home' => [
                'title'    => $companyName . ' | Distributor Alat Bengkel Otomotif Indonesia',
                'desc'     => 'Distributor alat bengkel otomotif terpercaya di Indonesia sejak 2004. Panca Jaya Equipment menyediakan car lift, tyre changer, wheel balancer, wheel alignment, nitrogen generator, parts & tools.',
                'keywords' => 'panca jaya equipment, alat bengkel otomotif, car lift, tyre changer, wheel balancer, wheel alignment, spooring, nitrogen generator, alat bengkel surabaya',
            ],
            'about' => [
                'title'    => 'Tentang ' . $companyName . ' | Distributor Peralatan Bengkel Sejak 2004',
                'desc'     => 'Profil Panca Jaya Equipment (PJE Group), distributor peralatan bengkel otomotif, peralatan teknik, dan suku cadang terpercaya di Surabaya sejak 2004.',
                'keywords' => 'tentang panca jaya equipment, profil pje, distributor heshbon surabaya, supplier alat bengkel resmi, pje group',
            ],
            'services' => [
                'title'    => 'Katalog Produk & Peralatan Bengkel | ' . $companyName,
                'desc'     => 'Katalog lengkap peralatan bengkel: two post lift, four post lift, scissor lift, tyre changer, wheel balancer, spooring 3D, nitrogen generator, compressor, dan workshop tools.',
                'keywords' => 'katalog alat bengkel, harga two post lift, harga tyre changer, jual mesin spooring, jual wheel balancer, jual alat bengkel surabaya',
            ],
            'gallery' => [
                'title'    => 'Galeri Proyek & Instalasi | ' . $companyName,
                'desc'     => 'Dokumentasi instalasi peralatan bengkel, pemasangan car lift, dan proyek pengadaan alat otomotif Panca Jaya Equipment untuk bengkel umum dan dealer resmi ATPM.',
                'keywords' => 'instalasi car lift, proyek bengkel otomotif, dokumentasi panca jaya equipment, pemasangan alat bengkel',
            ],
            'articles' => [
                'title'    => 'Artikel & Panduan Peralatan Bengkel | ' . $companyName,
                'desc'     => 'Artikel, tips memilih peralatan bengkel modern, perawatan car lift, spooring & balancing, dan manajemen peralatan bengkel otomotif.',
                'keywords' => 'artikel alat bengkel, tips memilih car lift, panduan spooring balancing, perawatan peralatan bengkel',
            ],
            'contact' => [
                'title'    => 'Hubungi Kami - Konsultasi Gratis & Penawaran | ' . $companyName,
                'desc'     => 'Hubungi Panca Jaya Equipment di Jl. Ambengan 1P-Q Surabaya atau via WhatsApp untuk konsultasi gratis pemilihan alat bengkel dan penawaran harga.',
                'keywords' => 'kontak panca jaya equipment, alamat pje surabaya, nomor whatsapp panca jaya equipment, showroom alat bengkel surabaya',
            ],
        ];

        foreach ($seo as $page => $data) {
            Setting::set('meta_title_'    . $page, $data['title'],    'text',     'seo');
            Setting::set('meta_desc_'     . $page, $data['desc'],     'textarea', 'seo');
            Setting::set('meta_keywords_' . $page, $data['keywords'], 'text',     'seo');
        }

        // 2. GEO & Local SEO Precision Data (Jl. Ambengan 1P-Q, Surabaya)
        $geoSettings = [
            'address_city_name'     => 'Surabaya',
            'address_province_name' => 'Jawa Timur',
            'address_street_full'   => 'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah, Kel. Ketabang, Kec. Genteng, Surabaya 60272, Jawa Timur',
            'address_postal_code'   => '60272',
            'phone_international'   => '+6282134000565',
            'geo_latitude'          => '-7.2559626',
            'geo_longitude'         => '112.7495876',
            'google_maps_url'       => 'https://g.page/automotive-equipment-supplier',
            'address_city'          => 'Surabaya',
            'address_province'      => 'Jawa Timur',
            'address_full'          => 'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah, Kel. Ketabang, Kec. Genteng, Surabaya 60272, Jawa Timur',
            'address_street'        => 'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah',
            'address_postal'        => '60272',
        ];

        foreach ($geoSettings as $key => $val) {
            Setting::set($key, $val, 'text', 'seo');
        }

        // 3. AEO (AI Engine Optimization) & E-E-A-T Entity Graph
        $sameAsUrls = implode("\n", [
            'https://instagram.com/pje_sby',
            'https://tiktok.com/@pancajayaequipment',
            'https://youtube.com/@pancajayaequipment1345',
            'https://www.facebook.com/PancaJayaEquipment',
            'https://www.threads.net/@pje_sby',
            'https://www.tokopedia.com/pje-sby',
            'https://www.blibli.com/merchant/panca-jaya-equipment/PAJ-60041',
        ]);

        $knowsAbout = 'Car Lift, Two Post Lift, Four Post Lift, Scissor Lift, Tyre Changer, Wheel Balancer, Wheel Alignment Spooring, Nitrogen Generator, Engine Scanner, Car Wash Equipment, Workshop Tools, Peralatan Bengkel Otomotif';

        $aeoSettings = [
            'seo_same_as_urls'    => $sameAsUrls,
            'seo_business_type'   => '["LocalBusiness", "Store", "AutoPartsStore"]',
            'seo_price_range'     => 'Rp500.000 - Rp250.000.000',
            'seo_area_served'     => 'Surabaya, Jawa Timur, Jakarta, Jawa Barat, Jawa Tengah, Seluruh Indonesia',
            'seo_slogan'          => 'Solusi Lengkap Peralatan Bengkel Modern untuk Bisnis Otomotif Anda',
            'seo_founding_date'   => '2004',
            'seo_founder_name'    => '',
            'company_legal_name'  => 'Panca Jaya Equipment (PJE Group)',
            'seo_knows_about'     => $knowsAbout,
            'seo_rating_value'    => '4.9',
            'seo_rating_count'    => '150',
            'seo_opening_days'    => 'Monday,Tuesday,Wednesday,Thursday,Friday',
            'seo_opening_time'    => '08:00',
            'seo_closing_time'    => '17:00',
            'footer_social_ig'    => 'https://instagram.com/pje_sby',
            'social_instagram'    => 'https://instagram.com/pje_sby',
            'footer_social_tiktok'=> 'https://tiktok.com/@pancajayaequipment',
            'social_tiktok'       => 'https://tiktok.com/@pancajayaequipment',
            'footer_social_fb'    => 'https://www.facebook.com/PancaJayaEquipment',
            'social_facebook'     => 'https://www.facebook.com/PancaJayaEquipment',
            'footer_social_yt'    => 'https://youtube.com/@pancajayaequipment1345',
            'social_youtube'      => 'https://youtube.com/@pancajayaequipment1345',
        ];

        foreach ($aeoSettings as $key => $val) {
            Setting::set($key, $val, 'text', 'seo');
        }

        // 4. AEO FAQ Schema
        $faqs = [
            [
                'question' => 'Produk apa saja yang disediakan oleh Panca Jaya Equipment?',
                'answer'   => 'Panca Jaya Equipment menyediakan peralatan bengkel otomotif lengkap meliputi car lift (two post, four post, scissor lift), tyre changer, wheel balancer, wheel alignment (spooring), nitrogen generator, engine scanner, alat uji emisi, ATF changer, peralatan car wash, workshop tools, hingga suku cadang.',
                'show'     => '1',
            ],
            [
                'question' => 'Apakah Panca Jaya Equipment menyediakan layanan instalasi dan pelatihan?',
                'answer'   => 'Ya, kami memiliki tenaga teknis andal yang melayani pemasangan/instalasi peralatan bengkel, pelatihan operasional (training) untuk mekanik, perawatan berkala, perbaikan, serta penyediaan suku cadang.',
                'show'     => '1',
            ],
            [
                'question' => 'Brand apa saja yang didistribusikan oleh Panca Jaya Equipment?',
                'answer'   => 'Kami merupakan distributor produk dari brand internasional terpercaya antara lain HESHBON (Korea), Lawrence (USA), CEMB (Italia), HANATECH (Korea), EAE, GREENS, KOHANDS, MARUNI, dan TOOLS SPERO (Taiwan).',
                'show'     => '1',
            ],
            [
                'question' => 'Apakah melayani pengiriman dan instalasi ke luar Surabaya?',
                'answer'   => 'Ya, berbasis di Surabaya, kami melayani pengadaan, pengiriman, serta instalasi peralatan bengkel untuk bengkel umum, dealer resmi ATPM, institusi pendidikan kejuruan, dan industri di seluruh Indonesia.',
                'show'     => '1',
            ],
            [
                'question' => 'Bagaimana cara konsultasi atau meminta penawaran harga?',
                'answer'   => 'Anda dapat menghubungi tim kami melalui WhatsApp Bp. Yulius (0821-3400-0565) atau Bp. David (0811-3295-456), atau mengunjungi office & showroom kami di Jl. Ambengan 1P-Q, Surabaya.',
                'show'     => '1',
            ],
            [
                'question' => 'Apakah Panca Jaya Equipment menyediakan garansi dan suku cadang resmi?',
                'answer'   => 'Ya, seluruh produk yang didistribusikan oleh Panca Jaya Equipment dilengkapi jaminan kualitas, layanan perawatan berkala, perbaikan teknis, serta ketersediaan suku cadang dan aksesori pengganti resmi.',
                'show'     => '1',
            ],
        ];

        $faqJson = json_encode($faqs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        Setting::set('seo_faq_json', $faqJson, 'textarea', 'seo');
        Setting::set('contact_faq_json', $faqJson, 'textarea', 'seo');

        if ($this->command) {
            $this->command->info('SEO, AEO & GEO Schema settings successfully seeded for Panca Jaya Equipment.');
        }
    }
}
