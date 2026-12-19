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
        // ── Call Other Seeders ──────────────────────────────────────
        $this->call([
            AdminUserSeeder::class,
            HeroSlideSeeder::class,
            SeoSeeder::class,
            TrafoProductSeeder::class,
            EquipmentSeeder::class,
            MSEArticleSeeder::class,
        ]);

        // ── Admin user ──────────────────────────────────────────────
        User::updateOrCreate(['email' => 'superadmin@jasamaintenancetrafo.com'], [
            'name'        => 'Super Admin',
            'password'    => Hash::make('Jasamaintenancetrafo123!'),
            'role'        => 'superadmin',
            'permissions' => null,
            'is_active'   => true,
        ]);
        User::updateOrCreate(['email' => 'admin@jasamaintenancetrafo.com'], [
            'name'        => 'Super Admin',
            'password'    => Hash::make('Jasamaintenancetrafo123!'),
            'role'        => 'superadmin',
            'permissions' => null,
            'is_active'   => true,
        ]);

        // ── WA Settings ─────────────────────────────────────────────
        WaSetting::updateOrCreate(['nomor_wa' => '081805890181'], [
            'label'          => 'WA Utama',
            'nomor_wa'       => '081805890181',
            'template_pesan' => 'Halo PT. Mardika Sarana Engineering, saya ingin konsultasi layanan [produk]. Mohon informasi lebih lanjut. Terima kasih.',
            'is_active'      => 1,
            'is_primary'     => 1,
            'order'          => 1,
            'updated_at'     => now(),
        ]);

        // ── Site Settings ────────────────────────────────────────────
        $settings = [
            // Company
            ['key'=>'company_name',       'value'=>'PT. Mardika Sarana Engineering',            'type'=>'text','group'=>'general','label'=>'Nama Perusahaan'],
            ['key'=>'company_legal_name', 'value'=>'PT. Mardika Sarana Engineering',            'type'=>'text','group'=>'general','label'=>'Nama Legal Perusahaan'],
            ['key'=>'app_name',           'value'=>'PT. Mardika Sarana Engineering',            'type'=>'text','group'=>'seo','label'=>'Nama Aplikasi'],
            ['key'=>'app_url',            'value'=>'https://pancajayaeuipment.hvmdigital.id', 'type'=>'text','group'=>'seo','label'=>'URL Domain'],
            ['key'=>'company_phone',      'value'=>'0818-0589-0181',                            'type'=>'text','group'=>'contact','label'=>'Telepon / WA Utama'],
            // Hero
            ['key'=>'hero_headline',      'value'=>'Solusi Konstruksi & Maintenance Transformator Terpercaya', 'type'=>'text','group'=>'hero','label'=>'Hero Headline'],
            ['key'=>'hero_subheadline',   'value'=>'PT. Mardika Sarana Engineering menyediakan layanan filtrasi minyak trafo online, testing & commissioning gardu induk, dan perawatan kelistrikan terintegrasi sejak 1982.','type'=>'text','group'=>'hero','label'=>'Hero Sub-headline'],
            ['key'=>'hero_cta_primary',   'value'=>'Hubungi WhatsApp',                          'type'=>'text','group'=>'hero','label'=>'CTA Primary Text'],
            ['key'=>'hero_cta_secondary', 'value'=>'Lihat Layanan Kami',                        'type'=>'text','group'=>'hero','label'=>'CTA Secondary Text'],
            // Section 1: KEUNGGULAN
            ['key'=>'value_section_label', 'value'=>'KEUNGGULAN',                               'type'=>'text','group'=>'section','label'=>'Label Keunggulan'],
            ['key'=>'value_section_title', 'value'=>'Mengapa Pilih PT. Mardika Sarana Engineering?', 'type'=>'text','group'=>'section','label'=>'Judul Keunggulan'],
            ['key'=>'value_section_desc',  'value'=>'Layanan konstruksi kelistrikan dan pemeliharaan transformator berkualitas tinggi untuk industri besar, utilitas, dan infrastruktur di seluruh Indonesia.','type'=>'text','group'=>'section','label'=>'Deskripsi Keunggulan'],
            // Section 2: APLIKASI
            ['key'=>'aplikasi_section_label', 'value'=>'APLIKASI',                              'type'=>'text','group'=>'section','label'=>'Label Aplikasi'],
            ['key'=>'aplikasi_section_title', 'value'=>"Cocok untuk\nBerbagai Industri",         'type'=>'text','group'=>'section','label'=>'Judul Aplikasi'],
            ['key'=>'aplikasi_section_desc',  'value'=>'PT. Mardika Sarana Engineering menyediakan layanan konstruksi kelistrikan, pemeliharaan transformator, filtrasi minyak trafo, dan testing commissioning yang dirancang untuk berbagai sektor industri dan utilitas.','type'=>'text','group'=>'section','label'=>'Deskripsi Aplikasi'],
            // Section 3: JANGKAUAN KOTA
            ['key'=>'kota_section_title', 'value'=>'Melayani Proyek di Seluruh Indonesia',      'type'=>'text','group'=>'section','label'=>'Judul Jangkauan Kota'],
            ['key'=>'kota_section_desc',  'value'=>'PT. Mardika Sarana Engineering siap memobilisasi tim engineer, peralatan uji berstandar internasional, dan unit oil purifier ke lokasi gardu induk dan fasilitas industri Anda di seluruh Nusantara.','type'=>'text','group'=>'section','label'=>'Deskripsi Jangkauan Kota'],
            // About
            ['key'=>'about_heading',      'value'=>'Solusi Kelistrikan & Maintenance Transformator Terintegrasi', 'type'=>'text','group'=>'about','label'=>'About Heading'],
            ['key'=>'about_text',         'value'=>'PT. Mardika Sarana Engineering (MSE) adalah perusahaan kontraktor kelistrikan dan spesialis pemeliharaan transformator yang berdiri sejak tahun 1982. Kami berkomitmen memberikan solusi teknis terbaik dengan standar mutu dan keselamatan kerja tertinggi.','type'=>'text','group'=>'about','label'=>'About Text'],
            ['key'=>'visi',               'value'=>'Menjadi perusahaan penyedia jasa konstruksi kelistrikan dan maintenance transformator terkemuka di Indonesia yang mengutamakan mutu, keandalan, dan keselamatan kerja.','type'=>'text','group'=>'about','label'=>'Visi'],
            ['key'=>'misi',               'value'=>'Memberikan layanan engineering, filtrasi minyak trafo, pengujian, dan komisioning gardu induk dengan keahlian teknis tinggi, integritas profesional, dan kepuasan pelanggan maksimal.','type'=>'text','group'=>'about','label'=>'Misi'],
            // Stats
            ['key'=>'stat_years',         'value'=>'40+',                'type'=>'text','group'=>'stats','label'=>'Tahun Pengalaman'],
            ['key'=>'stat_clients',       'value'=>'300+',               'type'=>'text','group'=>'stats','label'=>'Klien Aktif'],
            ['key'=>'stat_products',      'value'=>'500+ Trafo',         'type'=>'text','group'=>'stats','label'=>'Unit Trafo Ditangani'],
            ['key'=>'stat_coverage',      'value'=>'Seluruh Indonesia',  'type'=>'text','group'=>'stats','label'=>'Jangkauan Layanan'],
            // Contact
            ['key'=>'phone',              'value'=>'0818-0589-0181',                                          'type'=>'text','group'=>'contact','label'=>'Telepon'],
            ['key'=>'wa1',                'value'=>'081805890181',                                            'type'=>'text','group'=>'contact','label'=>'WhatsApp Utama'],
            ['key'=>'email',              'value'=>'office@mse.co.id',                                        'type'=>'text','group'=>'contact','label'=>'Email'],
            ['key'=>'contact_email',      'value'=>'office@mse.co.id',                                        'type'=>'text','group'=>'contact','label'=>'Contact Email'],
            ['key'=>'address',            'value'=>'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur, Indonesia', 'type'=>'text','group'=>'contact','label'=>'Alamat'],
            // Footer
            ['key'=>'footer_desc',        'value'=>'Penyedia jasa konstruksi kelistrikan terintegrasi, filtrasi & uji minyak trafo online, serta testing & commissioning gardu induk berpengalaman sejak 1982.','type'=>'text','group'=>'footer','label'=>'Footer Description'],
            ['key'=>'copyright',          'value'=>'© 1982-2026 PT. Mardika Sarana Engineering. All rights reserved.','type'=>'text','group'=>'footer','label'=>'Copyright'],
            // Page Heroes (About, Product, Article, Contact)
            ['key'=>'page_about_hero_label',   'value'=>'TENTANG KAMI', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Label'],
            ['key'=>'page_about_hero_title',   'value'=>'Profil PT. Mardika Sarana Engineering', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Title'],
            ['key'=>'page_about_hero_desc',    'value'=>'Berpengalaman lebih dari 40 tahun dalam konstruksi kelistrikan, pengujian gardu induk, dan pemeliharaan transformator di seluruh Indonesia.', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Description'],

            ['key'=>'page_product_hero_label', 'value'=>'LAYANAN & PRODUK', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Label'],
            ['key'=>'page_product_hero_title', 'value'=>'Layanan Maintenance Trafo & Komponen', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Title'],
            ['key'=>'page_product_hero_desc',  'value'=>'Solusi pemeliharaan transformator komprehensif, filtrasi minyak trafo online, overhaul, dan pengadaan perlengkapan trafo berstandar internasional.', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Description'],

            ['key'=>'page_article_hero_label', 'value'=>'INFORMASI & TEKNIS', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Label'],
            ['key'=>'page_article_hero_title', 'value'=>'Wawasan & Artikel Maintenance Transformator', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Title'],
            ['key'=>'page_article_hero_desc',  'value'=>'Pelajari panduan teknis purifikasi oli trafo, prosedur testing & commissioning gardu induk, standar pengujian laboratorium, dan K3 kelistrikan dari PT. Mardika Sarana Engineering.', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Description'],

            // Article Side Card & Bottom CTA settings
            ['key'=>'page_articles_side_card_label', 'value'=>'KONSULTASI TEKNIS', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Label'],
            ['key'=>'page_articles_side_card_title', 'value'=>'Butuh Layanan Maintenance Trafo?', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Title'],
            ['key'=>'page_articles_side_card_desc',  'value'=>'Tim engineer PT. Mardika Sarana Engineering siap membantu perawatan, filtrasi oli trafo online tanpa downtime, dan pengujian gardu induk di lokasi Anda.', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Description'],
            ['key'=>'page_articles_side_card_btn_text', 'value'=>'Hubungi Tim Engineering', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Button Text'],
            ['key'=>'page_articles_side_card_btn_url',  'value'=>'/contact', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Button URL'],
            ['key'=>'page_articles_side_card_bg_start','value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Start Color'],
            ['key'=>'page_articles_side_card_bg_end',  'value'=>'#1E293B', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card End Color'],
            ['key'=>'page_articles_side_card_bg_dir',  'value'=>'135deg', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Angle'],
            ['key'=>'page_articles_side_card_text_color','value'=>'#FFFFFF', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Text Color'],

            ['key'=>'page_articles_cta_label',  'value'=>'KONSULTASI GRATIS', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Label'],
            ['key'=>'page_articles_cta_title',  'value'=>'Optimalkan Keandalan Trafo & Gardu Induk Fasilitas Anda', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Title'],
            ['key'=>'page_articles_cta_desc',   'value'=>'Hubungi teknisi spesialis PT. Mardika Sarana Engineering untuk survei lapangan, pengujian minyak trafo, atau estimasi biaya perawatan komprehensif.', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Description'],
            ['key'=>'page_articles_cta_bg_start','value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Start Color'],
            ['key'=>'page_articles_cta_bg_end',  'value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA End Color'],
            ['key'=>'page_articles_cta_text_color','value'=>'#FFFFFF', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Text Color'],

            ['key'=>'page_contact_hero_label', 'value'=>'KONTAK KAMI', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Label'],
            ['key'=>'page_contact_hero_title', 'value'=>'Hubungi PT. Mardika Sarana Engineering', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Title'],
            ['key'=>'page_contact_hero_desc',  'value'=>'Tim PT. Mardika Sarana Engineering siap membantu kebutuhan proyek dan pemeliharaan transformator Anda. Hubungi kami untuk konsultasi teknis, penawaran harga, dan kunjungan lapangan.', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Description'],
            // SEO
            ['key'=>'meta_title_home',   'value'=>'PT. Mardika Sarana Engineering | Jasa Konstruksi Kelistrikan & Maintenance Trafo',  'type'=>'text','group'=>'seo','label'=>'Meta Title Home'],
            ['key'=>'meta_desc_home',    'value'=>'PT. MSE - layanan konstruksi gardu induk, filtrasi minyak trafo online, dan testing commissioning bersertifikat ISO sejak 1982. Hubungi: office@mse.co.id','type'=>'text','group'=>'seo','label'=>'Meta Desc Home'],
        ];
        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], array_merge($s, ['created_at'=>now(),'updated_at'=>now()]));
        }

        // ── Gallery Projects (Cleared so gallery auto-hides until real images are uploaded) ───────────
        GalleryProject::query()->delete();

        // ── Articles are seeded via MSEArticleSeeder (called at top) ────────────────

        // ── Clients ──────────────────────────────────────────────────
        $clients = [
            ['name'=>'PT. PLN (Persero)',               'city'=>'Indonesia',    'order'=>1],
            ['name'=>'PT. Krakatau Steel (Persero) Tbk','city'=>'Cilegon',      'order'=>2],
            ['name'=>'PT. Pertamina (Persero)',         'city'=>'Indonesia',    'order'=>3],
            ['name'=>'PT. Pelabuhan Indonesia (Pelindo)','city'=>'Surabaya',     'order'=>4],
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
                'name'=>'Ir. Bambang Trihatmojo',
                'company'=>'PT. Krakatau Steel Tbk',
                'position'=>'Maintenance Manager',
                'content'=>'PT. Mardika Sarana Engineering telah menjadi mitra andalan kami dalam purifikasi oli trafo secara online. Pekerjaan terlaksana tepat waktu tanpa ada downtime pada lini produksi baja kami.',
                'rating'=>5,'is_active'=>1,'order'=>1,'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'name'=>'Dwi Kurniawan, ST',
                'company'=>'PT. PLN (Persero) Transmisi',
                'position'=>'Supervisor Gardu Induk',
                'content'=>'Kualitas pengerjaan testing & commissioning relai proteksi dan bay trafo oleh tim MSE sangat teliti dan memenuhi seluruh SOP keselamatan kelistrikan tegangan tinggi.',
                'rating'=>5,'is_active'=>1,'order'=>2,'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'name'=>'Hendra Sasmita',
                'company'=>'PT. Pelabuhan Indonesia',
                'position'=>'Kabag Fasilitas Listrik',
                'content'=>'Respon cepat dan komitmen tinggi. Ketika terjadi indikasi anomali pada transformator gardu kami, tim MSE langsung siap memobilisasi peralatan uji dan memberikan laporan DGA yang akurat.',
                'rating'=>5,'is_active'=>1,'order'=>3,'created_at'=>now(),'updated_at'=>now()
            ],
        ]);
    }
}

