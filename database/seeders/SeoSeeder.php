<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

/**
 * SEO, AEO & GEO Schema Seeder for PT. Mardika Sarana Engineering (MSE).
 * Tailored for Generative Engine Optimization (ChatGPT, Perplexity, Gemini, Google SGE).
 */
class SeoSeeder extends Seeder
{
    public function run(): void
    {
        $companyName = Setting::get('company_name', 'PT. Mardika Sarana Engineering');

        // 1. Meta Titles, Descriptions, and Keywords per Page
        $seo = [
            'home' => [
                'title'    => $companyName . ' | Jasa Maintenance Trafo & Konstruksi Gardu Induk',
                'desc'     => 'PT. Mardika Sarana Engineering - Spesialis pemeliharaan transformator tenaga, filtrasi minyak trafo online tanpa downtime, testing & commissioning gardu induk berstandar ISO sejak 1982.',
                'keywords' => 'maintenance trafo, jasa filtrasi minyak trafo, purifikasi oli trafo online, konstruksi gardu induk, testing commissioning gardu induk, treatment minyak isolasi, overhaul trafo surabaya, pt mardika sarana engineering',
            ],
            'about' => [
                'title'    => 'Tentang ' . $companyName . ' | Kontraktor Kelistrikan & Trafo Sejak 1982',
                'desc'     => 'Profil PT. Mardika Sarana Engineering, kontraktor spesialis rekayasa kelistrikan tegangan menengah dan tinggi serta pemeliharaan transformator terpercaya untuk utilitas dan industri nasional.',
                'keywords' => 'profil pt mse, kontraktor gardu induk pln, perusahaan maintenance trafo surabaya, sejarah pt mardika sarana engineering, spesialis kelistrikan tegangan tinggi',
            ],
            'services' => [
                'title'    => 'Layanan Maintenance Trafo & Gardu Induk | ' . $companyName,
                'desc'     => 'Layanan komprehensif: filtrasi minyak transformator online tanpa pemadaman, testing commissioning relai proteksi, pengujian gas SF6, uji DGA laboratorium, dan overhaul trafo.',
                'keywords' => 'layanan maintenance trafo, pemeliharaan gardu induk, pengujian oli trafo lab, dga test, breakdown voltage test trafo, sewa oil purifier, jasa purifikasi minyak trafo',
            ],
            'gallery' => [
                'title'    => 'Dokumentasi Proyek & Portofolio | ' . $companyName,
                'desc'     => 'Portofolio pelaksanaan proyek konstruksi gardu induk, komisioning sistem proteksi GIS/AIS, dan pemeliharaan transformator tenaga untuk industri dan pembangkit di seluruh Indonesia.',
                'keywords' => 'proyek gardu induk, dokumentasi maintenance trafo, portofolio pt mse, commissioning trafo pln, proyek filtrasi minyak trafo',
            ],
            'articles' => [
                'title'    => 'Wawasan Teknis Transformator & Gardu Induk | ' . $companyName,
                'desc'     => 'Artikel, panduan teknis purifikasi oli trafo, prosedur testing & commissioning gardu induk, standar pengujian laboratorium minyak isolasi, dan keselamatan K3 kelistrikan.',
                'keywords' => 'artikel trafo, panduan purifikasi oli trafo, standar iec transformator, prosedur dga trafo, pengujian relai proteksi gardu induk, edukasi kelistrikan industri',
            ],
            'contact' => [
                'title'    => 'Hubungi Kami - Konsultasi Teknis & Penawaran | ' . $companyName,
                'desc'     => 'Hubungi tim engineer PT. Mardika Sarana Engineering untuk konsultasi teknis gratis, survei lapangan, dan penawaran biaya perawatan trafo atau proyek kelistrikan Anda.',
                'keywords' => 'kontak pt mardika sarana engineering, alamat mse surabaya, no telp jasa maintenance trafo, wa teknisi trafo, email office mse, penawaran harga filtrasi trafo',
            ],
        ];

        foreach ($seo as $page => $data) {
            Setting::set('meta_title_'    . $page, $data['title'],    'text',     'seo');
            Setting::set('meta_desc_'     . $page, $data['desc'],     'textarea', 'seo');
            Setting::set('meta_keywords_' . $page, $data['keywords'], 'text',     'seo');
        }

        // 2. GEO & Local SEO Precision Data
        $geoSettings = [
            'address_city_name'     => 'Surabaya',
            'address_province_name' => 'Jawa Timur',
            'address_street_full'   => 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60299',
            'address_postal_code'   => '60292',
            'phone_international'   => '+6281805890181',
            'geo_latitude'          => '-7.3184288',
            'geo_longitude'         => '112.7540263',
            'google_maps_url'       => 'https://maps.app.goo.gl/B4bV2z6g4mX3uEsq5',
            'address_city'          => 'Surabaya',
            'address_province'      => 'Jawa Timur',
            'address_full'          => 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60299',
            'address_street'        => 'Jl. Tenggilis Lama IV No. 54',
            'address_postal'        => '60292',
        ];

        foreach ($geoSettings as $key => $val) {
            Setting::set($key, $val, 'text', 'seo');
        }

        // 3. AEO (AI Engine Optimization) & E-E-A-T Entity Graph
        $sameAsUrls = implode("\n", [
            'https://pancajayaeuipment.hvmdigital.id',
            'https://www.linkedin.com/company/pt-mardika-sarana-engineering',
            'https://www.instagram.com/pt.mardikasaranaengineering',
            'https://wa.me/6281805890181',
        ]);

        $knowsAbout = 'Maintenance Trafo, Filtrasi Minyak Trafo Online, Purifikasi Oli Trafo, Gardu Induk GIS AIS, Testing Commissioning, Overhaul Trafo, Uji DGA & Breakdown Voltage, Pengujian Relai Proteksi, Konstruksi Kelistrikan Tegangan Tinggi';

        $aeoSettings = [
            'seo_same_as_urls'    => $sameAsUrls,
            'seo_business_type'   => '["LocalBusiness", "ProfessionalService", "Electrician"]',
            'seo_price_range'     => 'Rp1.500.000 - Rp150.000.000',
            'seo_area_served'     => 'Surabaya, Jawa Timur, Jakarta, Jawa Barat, Jawa Tengah, Seluruh Indonesia',
            'seo_slogan'          => 'Solusi Rekayasa Kelistrikan & Pemeliharaan Transformator Terpercaya',
            'seo_founding_date'   => '1982',
            'seo_founder_name'    => 'PT. Mardika Sarana Engineering',
            'company_legal_name'  => 'PT. Mardika Sarana Engineering',
            'seo_knows_about'     => $knowsAbout,
            'seo_rating_value'    => '4.9',
            'seo_rating_count'    => '128',
            'seo_opening_days'    => 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'seo_opening_time'    => '08:00',
            'seo_closing_time'    => '17:00',
        ];

        foreach ($aeoSettings as $key => $val) {
            Setting::set($key, $val, 'text', 'seo');
        }

        // 4. AEO FAQ Schema (Structured Q&A for Voice Search, ChatGPT, Gemini, Perplexity, Google SGE)
        $faqs = [
            [
                'question' => 'Apa saja layanan utama PT. Mardika Sarana Engineering?',
                'answer'   => 'PT. Mardika Sarana Engineering melayani konstruksi gardu induk (GIS & AIS), filtrasi dan purifikasi minyak trafo online tanpa pemadaman listrik, testing & commissioning relai proteksi kelistrikan, overhaul dan rewinding trafo tenaga, serta pengujian laboratorium minyak isolasi (DGA & Breakdown Voltage).',
                'show'     => '1',
            ],
            [
                'question' => 'Apakah proses filtrasi minyak trafo dapat dilakukan saat pabrik tetap beroperasi?',
                'answer'   => 'Ya, menggunakan unit High Vacuum Oil Purifier modern dan metode treatment bersertifikasi, proses purifikasi, degasifikasi, dan dehidrasi minyak isolasi transformator dapat dilakukan secara online (live transformer) tanpa perlu memadamkan listrik sehingga operasional industri tidak mengalami downtime.',
                'show'     => '1',
            ],
            [
                'question' => 'Standar dan sertifikasi apa saja yang diterapkan PT. Mardika Sarana Engineering?',
                'answer'   => 'Seluruh pekerjaan kami dilaksanakan sesuai standar internasional IEC, IEEE, dan SNI, didukung oleh sistem manajemen mutu ISO 9001, keselamatan kerja ISO 45001, dan lingkungan ISO 14001, serta dikerjakan oleh tim engineer kelistrikan bersertifikasi keahlian tegangan tinggi.',
                'show'     => '1',
            ],
            [
                'question' => 'Apakah PT. Mardika Sarana Engineering melayani proyek di luar Jawa Timur?',
                'answer'   => 'Ya, tim teknis dan armada mobile equipment kami siap dimobilisasi ke seluruh wilayah Indonesia (Sumatera, Jawa, Kalimantan, Sulawesi, Bali, Nusa Tenggara, Maluku, hingga Papua) untuk pekerjaan preventif rutin maupun penanganan darurat (emergency maintenance).',
                'show'     => '1',
            ],
            [
                'question' => 'Bagaimana prosedur konsultasi teknis dan permintaan penawaran harga?',
                'answer'   => 'Untuk konsultasi teknis, survei lapangan, dan permintaan penawaran harga resmi (RAB), silakan klik tombol WhatsApp di pojok kanan bawah layar untuk terhubung langsung dengan tim engineer kami, atau kunjungi langsung <a href="/kontak" style="color:#DC2626;font-weight:700;text-decoration:underline;">Halaman Kontak</a> kami.',
                'show'     => '1',
            ],
        ];

        $faqJson = json_encode($faqs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        Setting::set('seo_faq_json', $faqJson, 'textarea', 'seo');
        Setting::set('contact_faq_json', $faqJson, 'textarea', 'seo');

        if ($this->command) {
            $this->command->info('SEO, AEO & GEO Schema settings successfully seeded for PT. Mardika Sarana Engineering.');
        }
    }
}
