<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Service;
use App\Models\GalleryProject;
use App\Models\Article;
use App\Models\Client;
use App\Models\Testimonial;
use App\Models\WaSetting;
use App\Models\HeroSlide;

class HomeController extends Controller
{
    public function index()
    {
        $settings     = Setting::getAllAsArray();

        // Product Catalog custom display settings (rows, columns, latest vs manual)
        $displayType  = $settings['product_display_type'] ?? 'latest';
        $gridRows     = max(1, (int)($settings['product_grid_rows'] ?? 2));
        $gridCols     = max(1, (int)($settings['product_grid_cols'] ?? 4));
        $limit        = $gridRows * $gridCols;

        if ($displayType === 'manual' && !empty($settings['product_manual_ids'])) {
            $manualIds = is_array($settings['product_manual_ids'])
                ? $settings['product_manual_ids']
                : json_decode($settings['product_manual_ids'], true);

            if (!empty($manualIds) && is_array($manualIds)) {
                $products = Service::active()
                    ->whereIn('id', $manualIds)
                    ->get()
                    ->sortBy(function ($item) use ($manualIds) {
                        return array_search($item->id, $manualIds);
                    })
                    ->values()
                    ->take($limit);
            } else {
                $products = Service::active()->latest()->limit($limit)->get();
            }
        } else {
            $products = Service::active()->latest()->limit($limit)->get();
        }
        $gallery      = GalleryProject::active()->ordered()->limit(8)->get();
        $articles     = Article::published()->latest('published_at')->latest('id')->limit(6)->get();
        $clients      = Client::active()->ordered()->get();
        $testimonials = Testimonial::active()->ordered()->get()->unique('name');
        $wa           = WaSetting::primary();
        $heroSlides   = HeroSlide::active()->ordered()->limit(5)->get();

        if ($heroSlides->count() === 0) {
            HeroSlide::create([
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
            ]);
            HeroSlide::create([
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
            ]);
            HeroSlide::create([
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
            ]);
            $heroSlides = HeroSlide::active()->ordered()->limit(5)->get();
        }

        $comp    = Setting::get('company_name', config('app.name'));
        $tagline = Setting::get('company_tagline', '');
        $seo = [
            'title'       => $settings['meta_title_home'] ?? ($comp . ($tagline ? ' — ' . $tagline : '')),
            'description' => $settings['meta_desc_home']  ?? ($tagline ?: $comp),
            'keywords'    => $settings['meta_keywords_home'] ?? '',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('favicon.ico')),
            'canonical'   => route('home'),
        ];

        return view('home.index', compact('settings', 'products', 'gallery', 'articles', 'clients', 'testimonials', 'wa', 'seo', 'heroSlides'));
    }
}
