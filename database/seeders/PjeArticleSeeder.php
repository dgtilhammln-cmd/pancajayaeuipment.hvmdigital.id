<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PjeArticleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('articles')->delete();

        // Update page settings for Articles (Panca Jaya Equipment)
        $settings = [
            ['key' => 'page_article_hero_label',         'value' => 'EDUKASI & PANDUAN BENGKEL', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_article_hero_title',         'value' => 'Artikel & Panduan Peralatan Bengkel Otomotif', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_article_hero_desc',          'value' => 'Pelajari tips memilih two post lift, mesin spooring 3D, tyre changer, hingga panduan pengadaan alat bengkel modern dari tim teknis Panca Jaya Equipment Surabaya.', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_label',   'value' => 'KONSULTASI BENGKEL', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_title',   'value' => 'Butuh Rekomendasi Alat Bengkel?', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_desc',    'value' => 'Tim teknis Panca Jaya Equipment siap membantu konsultasi spesifikasi unit, layout bay bengkel, instalasi, hingga training mekanik di lokasi Anda.', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_btn_text','value' => 'Konsultasi Sekarang', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_btn_url', 'value' => '/contact', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_cta_label',         'value' => 'KONSULTASI GRATIS', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_cta_title',         'value' => 'Siap Meningkatkan Standar Peralatan Bengkel Anda?', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_cta_desc',          'value' => 'Hubungi tim Panca Jaya Equipment Surabaya untuk konsultasi pengadaan unit bergaransi resmi dan pengiriman ke seluruh Indonesia.', 'type' => 'text', 'group' => 'page_hero'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], array_merge($s, ['created_at' => now(), 'updated_at' => now()]));
        }

        $articles = [
            [
                'title'        => 'Panduan Memilih Two Post Lift untuk Bengkel Mobil: Clear Base vs Base Frame',
                'slug'         => 'panduan-memilih-two-post-lift-clear-base-vs-base-frame',
                'excerpt'      => 'Bingung memilih Two Post Lift Clear Base atau Base Frame? Simak perbedaan tinggi plafon, akses lantai, kapasitas 4 ton, dan syarat cor beton bengkel sebelum membeli.',
                'category'     => 'Panduan Alat Bengkel',
                'tags'         => ['Two Post Lift', 'Car Lift', 'Heshbon HL-26K', 'Alat Bengkel Surabaya'],
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'views'        => 1284,
                'author'       => 'Tim Teknis Panca Jaya Equipment',
                'meta_title'   => 'Cara Memilih Two Post Lift: Clear Base vs Base Frame | Panca Jaya Equipment',
                'meta_desc'    => 'Panduan lengkap memilih Two Post Lift kapasitas 4 ton untuk bengkel mobil. Bandingkan tipe Clear Base dan Base Frame serta syarat instalasinya.',
                'meta_keywords'=> 'two post lift, clear base vs base frame, jual car lift surabaya, heshbon hl-26k, alat bengkel mobil',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Apa perbedaan utama Two Post Lift Clear Base dan Base Frame?',
                        'a' => 'Tipe Clear Base menempatkan kabel sinkronisasi dan selang hidrolik di palang atas sehingga lantai di antara kedua tiang bersih rata (mudah untuk mendorong dongkrak atau oil drainer). Tipe Base Frame menaruh pelat pelindung di lantai dan tidak memakai palang atas, sehingga cocok untuk bengkel dengan plafon rendah.',
                    ],
                    [
                        'q' => 'Berapa ketebalan lantai beton minimal untuk memasang Two Post Lift 4 ton?',
                        'a' => 'Untuk keamanan angkat jangka panjang, lantai beton bengkel idealnya memiliki ketebalan minimal 15–20 cm dengan mutu beton minimal K-250 / K-300 serta permukaan rata.',
                    ],
                ],
                'content'      => '<p>Memilih <strong>Two Post Lift</strong> bukan sekadar mencari kapasitas angkat besar. Kesalahan memilih tipe tiang atau tidak mengecek kondisi lantai dan tinggi plafon sering membuat mekanik kesulitan saat bekerja harian.</p>'
                    . '<h2>1. Tipe Clear Base (Palang Atas)</h2>'
                    . '<p>Pada model <em>Clear Base</em> seperti <strong>Heshbon HL-26K</strong> atau <strong>Eagle Lift SBE-40</strong>, kabel baja sinkronisasi dan jalur hidrolik melintas di palang atas. Area lantai di tengah bebas hambatan sehingga mekanik leluasa menggeser alat sedot oli atau trolley tools.</p>'
                    . '<ul><li><strong>Cocok untuk:</strong> Bengkel umum modern dan dealer resmi ATPM dengan tinggi plafon minimal sekitar 3,9–4 meter.</li><li><strong>Kapasitas umum:</strong> 4.000 kg (4 ton), aman untuk sedan, MPV, hingga SUV besar.</li></ul>'
                    . '<h2>2. Tipe Base Frame / Base Plate (Tanpa Palang Atas)</h2>'
                    . '<p>Jika ruangan bengkel Anda memiliki atap lebih rendah atau banyak pipa udara di atas, tipe <em>Base Frame</em> (seperti <strong>Eagle Lift SAE-40</strong>) jauh lebih fleksibel karena tidak ada palang penghubung di bagian atas.</p>'
                    . '<h2>3. Checklist Sebelum Instalasi di Bengkel</h2>'
                    . '<ul><li>Pastikan suplai listrik bengkel sesuai kebutuhan motor hidrolik (<strong>1 Phase 220V</strong> atau <strong>3 Phase 380V</strong>).</li><li>Siapkan ketebalan cor beton minimal 15–20 cm tanpa retakan di titik angkur dynabolt.</li><li>Pilih distributor yang menyediakan teknisi instalasi, kalibrasi kunci pengaman, dan jaminan suku cadang resmi.</li></ul>'
                    . '<p>Berbasis di Surabaya, <strong>Panca Jaya Equipment</strong> melayani konsultasi survei kebutuhan bay, pengiriman, instalasi, hingga training mekanik ke seluruh Indonesia.</p>',
            ],
            [
                'title'        => 'Mengapa Bengkel Modern Beralih ke Mesin Spooring 3D? Ini Keunggulan Nyatanya',
                'slug'         => 'keunggulan-mesin-spooring-3d-untuk-bengkel-modern',
                'excerpt'      => 'Mesin spooring 3D membaca sudut camber, caster, dan toe dalam hitungan detik tanpa sensor kabel di roda. Pelajari cara kerja dan keuntungannya bagi omzet bengkel.',
                'category'     => 'Spooring & Balancing',
                'tags'         => ['Spooring 3D', 'Wheel Alignment', 'Heshbon HA-8000M', 'CEMB DWA-3500'],
                'is_published' => true,
                'published_at' => now()->subDays(4),
                'views'        => 1540,
                'author'       => 'Tim Teknis Panca Jaya Equipment',
                'meta_title'   => 'Keunggulan Mesin Spooring 3D untuk Bengkel | Panca Jaya Equipment',
                'meta_desc'    => 'Kenali cara kerja mesin spooring 3D dan keunggulannya dibanding spooring konvensional untuk kecepatan servis kaki-kaki mobil di bengkel Anda.',
                'meta_keywords'=> 'mesin spooring 3d, wheel alignment surabaya, spooring mobil, heshbon ha-8000m, cemb dwa-3500',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Apakah target reflektor spooring 3D mudah rusak jika terjatuh?',
                        'a' => 'Tidak seperti sensor elektronik lama yang berisi baterai dan papan sirkuit di setiap roda, target pasif pada mesin spooring 3D hanya berisi pelat pola geometris tanpa komponen elektronik sehingga jauh lebih tahan benturan dan bebas pengisian baterai.',
                    ],
                    [
                        'q' => 'Lift apa yang paling cocok dipasangkan dengan mesin spooring 3D?',
                        'a' => 'Anda dapat memasangkannya dengan Scissor Lift khusus spooring (seperti Heshbon HL-52F / HL-52X) atau Four Post Lift (seperti Heshbon HL-3300W) yang sudah memiliki dudukan turnplate depan dan slip plate belakang.',
                    ],
                ],
                'content'      => '<p>Layanan spooring dan balancing merupakan salah satu penyumbang margin tertinggi di bengkel ban dan kaki-kaki. Dibandingkan sensor CCD/kabel generasi lama, <strong>Mesin Spooring 3D</strong> (seperti <strong>Heshbon HA-8000M</strong>, <strong>CEMB DWA-3500</strong>, dan <strong>Lawrence V3D X-58</strong>) bekerja jauh lebih ringkas.</p>'
                    . '<h2>Bagaimana Spooring 3D Bekerja?</h2>'
                    . '<p>Kamera resolusi tinggi pada tiang utama memindai target pasif yang dipasang di keempat roda saat mobil didorong maju-mundur singkat (<em>runout compensation</em>). Dalam hitungan detik, software langsung menampilkan sudut camber, caster, toe, dan thrust angle di layar monitor.</p>'
                    . '<h2>4 Alasan Bengkel Beralih ke Spooring 3D</h2>'
                    . '<ul><li><strong>Proses Lebih Cepat:</strong> Pemasangan clamp &amp; pembacaan data lebih singkat sehingga antrean servis harian meningkat.</li><li><strong>Perawatan Minim:</strong> Target roda bersifat pasif tanpa kabel dan tanpa baterai yang harus diisi ulang.</li><li><strong>Database Kendaraan Lengkap:</strong> Tersedia data spesifikasi ribuan model mobil global hingga keluaran terbaru.</li><li><strong>Tampilan Profesional:</strong> Laporan hasil ukur sebelum dan sesudah spooring bisa dicetak untuk meyakinkan pelanggan.</li></ul>',
            ],
            [
                'title'        => 'Tips Memilih Tyre Changer & Wheel Balancer agar Pekerjaan Bengkel Ban Lebih Cepat',
                'slug'         => 'tips-memilih-tyre-changer-dan-wheel-balancer-bengkel-ban',
                'excerpt'      => 'Dari velg standar hingga ban profil tipis dan run-flat tire, ketahui kapan bengkel Anda perlu Tyre Changer dengan assist arm dan Wheel Balancer digital.',
                'category'     => 'Perawatan Ban',
                'tags'         => ['Tyre Changer', 'Wheel Balancer', 'Pembuka Ban', 'Bengkel Ban'],
                'is_published' => true,
                'published_at' => now()->subDays(7),
                'views'        => 1120,
                'author'       => 'Tim Teknis Panca Jaya Equipment',
                'meta_title'   => 'Tips Memilih Tyre Changer & Wheel Balancer | Panca Jaya Equipment',
                'meta_desc'    => 'Panduan memilih mesin pembuka ban (tyre changer) dan mesin balancing roda yang tepat untuk bengkel mobil penumpang maupun armada truk.',
                'meta_keywords'=> 'tyre changer, mesin pembuka ban, wheel balancer, mesin balancing, alat bengkel ban surabaya',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Kapan bengkel perlu menggunakan Tyre Changer dengan Assist Arm?',
                        'a' => 'Jika bengkel sering menangani velg alloy ring besar (17–22 inci), ban profil tipis, atau ban Run-Flat Tire (RFT), assist arm pneumatik sangat membantu menekan bead ban secara aman tanpa menggores bibir velg.',
                    ],
                ],
                'content'      => '<p>Membuka ban secara manual atau dengan mesin standar sering membuat mekanik kewalahan saat bertemu ban kaku berprofil tipis. Kombinasi <strong>Tyre Changer</strong> dan <strong>Wheel Balancer</strong> yang tepat menjaga kecepatan kerja sekaligus melindungi velg mahal milik pelanggan.</p>'
                    . '<h2>1. Pilih Kapasitas Clamp Sesuai Segmen Pelanggan</h2>'
                    . '<p>Untuk bengkel mobil penumpang harian, tipe standar seperti <strong>Heshbon HT-200</strong> atau <strong>HT-210</strong> sudah andal. Namun untuk mobil SUV, Eropa, dan velg aftermarket berdiameter lebar, pilih tipe dengan <em>assist arm</em> seperti <strong>Heshbon HT-220</strong> atau <strong>HT-230</strong>.</p>'
                    . '<h2>2. Jangan Samakan Mesin Ban Mobil dan Truk/Bus</h2>'
                    . '<p>Armada truk kargo dan bus membutuhkan torsi hidrolik besar dan rentang clamp hingga 46–56 inci, seperti pada seri <strong>Heshbon HT-56HB</strong> atau <strong>Genius EE-4408</strong>.</p>'
                    . '<h2>3. Pasangkan dengan Wheel Balancer Digital</h2>'
                    . '<p>Setiap penggantian atau tambal ban sebaiknya diakhiri dengan proses balancing menggunakan mesin komputerisasi seperti <strong>Heshbon HW-102B</strong>, <strong>HW-130B</strong>, atau <strong>CEMB ER-60 Pro</strong> agar kemudi tidak bergetar di kecepatan tinggi.</p>',
            ],
            [
                'title'        => 'Daftar Peralatan Wajib untuk Membuka Bengkel Mobil Umum & Bengkel Praktik SMK',
                'slug'         => 'daftar-peralatan-wajib-buka-bengkel-mobil-dan-smk',
                'excerpt'      => 'Merencanakan buka bengkel servis berkala atau pengadaan alat praktik SMK otomotif? Ini daftar peralatan inti yang paling efektif dari sisi fungsi dan investasi.',
                'category'     => 'Bisnis & Pengadaan',
                'tags'         => ['Paket Alat Bengkel', 'SMK Otomotif', 'Distributor Alat Bengkel', 'Surabaya'],
                'is_published' => true,
                'published_at' => now()->subDays(10),
                'views'        => 1895,
                'author'       => 'Tim Teknis Panca Jaya Equipment',
                'meta_title'   => 'Daftar Peralatan Wajib Bengkel Mobil & SMK | Panca Jaya Equipment',
                'meta_desc'    => 'Panduan daftar alat bengkel otomotif wajib untuk bengkel umum baru, fast service, hingga laboratorium praktik SMK/BLK di seluruh Indonesia.',
                'meta_keywords'=> 'paket peralatan bengkel mobil, alat praktek smk otomotif, distributor alat bengkel surabaya, panca jaya equipment',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Apakah Panca Jaya Equipment melayani pengadaan paket lengkap untuk bengkel baru dan SMK?',
                        'a' => 'Ya. Sejak 2004, Panca Jaya Equipment melayani konsultasi penyusunan paket peralatan sesuai anggaran dan luas bangunan untuk bengkel umum, dealer ATPM, serta institusi pendidikan seperti SMK dan BLK di seluruh Indonesia.',
                    ],
                ],
                'content'      => '<p>Banyak pemilik bengkel baru membeli alat secara terpisah tanpa menyesuaikan kapasitas kompresor, daya listrik, dan alur kerja mekanik. Akibatnya, anggaran membengkak tetapi produktivitas bay servis belum optimal.</p>'
                    . '<h2>Peralatan Inti untuk Bengkel Servis Berkala</h2>'
                    . '<ul><li><strong>Unit Pengangkat:</strong> Two Post Lift atau Scissor Lift kapasitas 3,3–4 ton untuk pekerjaan kaki-kaki, rem, dan servis bawah mesin.</li><li><strong>Suplai Udara:</strong> Air Compressor (Kohands / Super Power / Puma) dengan kapasitas tangki memadai untuk impact wrench dan tyre changer.</li><li><strong>Servis Oli &amp; Fluida:</strong> Oil Drain &amp; Suction 72 liter serta ATF Exchanger untuk kuras oli transmisi matic.</li><li><strong>Diagnostik &amp; Tune Up:</strong> Engine Scanner, Fuel Injector Cleaner, dan Gas Analyzer untuk pengecekan emisi.</li><li><strong>Hand Tools &amp; Penyimpanan:</strong> Tool Trolley Cabinet berisi kunci ring-pas, socket set, dan kunci torsi.</li></ul>'
                    . '<h2>Solusi Satu Pintu dari Surabaya ke Seluruh Indonesia</h2>'
                    . '<p>Dengan pengalaman lebih dari 20 tahun, <strong>Panca Jaya Equipment</strong> membantu Anda merancang daftar kebutuhan alat yang tepat guna—lengkap dengan pengiriman aman, instalasi oleh teknisi berpengalaman, training mekanik, dan garansi suku cadang resmi.</p>',
            ],
        ];

        foreach ($articles as $art) {
            Article::create($art);
        }

        Cache::forget('sitemap_xml_content');
        Cache::forget('home_page_data');
        $this->command->info('Selesai seed ' . count($articles) . ' artikel Panca Jaya Equipment!');
    }
}
