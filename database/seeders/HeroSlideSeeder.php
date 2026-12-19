<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSlide;

class HeroSlideSeeder extends Seeder
{
    /**
     * Seed 3 Hero Slides untuk homepage Panca Jaya Equipment (PJE).
     * Upload gambar via: Admin -> Page Management -> Tab "Hero Section" -> Edit slide.
     */
    public function run(): void
    {
        // Hapus data lama agar tidak duplikat jika dijalankan ulang
        HeroSlide::truncate();

        $slides = [
            [
                'title'        => "Solusi Lengkap Peralatan Bengkel\nModern untuk Bisnis Otomotif Anda",
                'subtitle'     => 'Panca Jaya Equipment (PJE)',
                'description'  => 'Distributor peralatan bengkel otomotif, peralatan teknik, dan suku cadang terpercaya di Indonesia sejak 2004.',
                'tags'         => 'Car Lift, Tyre Changer, Wheel Balancer, Spooring 3D, Workshop Tools',
                'stat_1_value' => '20+',
                'stat_1_label' => 'Tahun Pengalaman',
                'stat_2_value' => '16',
                'stat_2_label' => 'Kategori Produk',
                'stat_3_value' => '165+',
                'stat_3_label' => 'Varian Peralatan',
                'order'        => 1,
                'is_active'    => true,
                'image'        => null,
            ],
            [
                'title'        => "Car Lift, Tyre Changer &\nWheel Alignment Berstandar Global",
                'subtitle'     => 'HESHBON · CEMB · Lawrence · EAE',
                'description'  => 'Menyediakan two post lift, four post lift, scissor lift, mesin spooring 3D, balancer, dan nitrogen generator untuk bengkel umum hingga dealer resmi ATPM.',
                'tags'         => 'Two Post Lift, Four Post Lift, Scissor Lift, Wheel Alignment, Nitrogen Generator',
                'stat_1_value' => '2004',
                'stat_1_label' => 'Berdiri di Surabaya',
                'stat_2_value' => 'ISO',
                'stat_2_label' => 'Standar Kualitas',
                'stat_3_value' => 'Nasional',
                'stat_3_label' => 'Jangkauan Pengiriman',
                'order'        => 2,
                'is_active'    => true,
                'image'        => null,
            ],
            [
                'title'        => "Konsultasi, Instalasi, Pelatihan\n& Layanan Purna Jual Profesional",
                'subtitle'     => 'Trusted Workshop Partner',
                'description'  => 'Didukung tenaga teknis berpengalaman untuk pemasangan, training mekanik, perawatan berkala, perbaikan, dan ketersediaan suku cadang.',
                'tags'         => 'Instalasi Bengkel, Training Mekanik, Perawatan & Perbaikan, Suku Cadang',
                'stat_1_value' => '5',
                'stat_1_label' => 'Layanan Terpadu',
                'stat_2_value' => 'ATPM',
                'stat_2_label' => 'Dealer & Bengkel Umum',
                'stat_3_value' => '24 Jam',
                'stat_3_label' => 'Siap Konsultasi',
                'order'        => 3,
                'is_active'    => true,
                'image'        => null,
            ],
        ];

        foreach ($slides as $data) {
            HeroSlide::create($data);
        }

        $this->command->info('[OK] HeroSlideSeeder: 3 slide hero Panca Jaya Equipment berhasil dibuat.');
        $this->command->info('     Upload gambar via Admin -> Page Management -> tab Hero Section.');
    }
}
