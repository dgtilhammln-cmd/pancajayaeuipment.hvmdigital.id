<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ShowroomController extends Controller
{
    public function index()
    {
        $catalogItems = $this->buildShowroomCatalog();
        $companyName = 'Panca Jaya Equipment';
        try {
            $companyName = Setting::get('company_name', 'Panca Jaya Equipment') ?: 'Panca Jaya Equipment';
        } catch (\Throwable $e) {
            // Fallback when offline
        }

        $seo = [
            'title' => '3D Virtual Showroom & Katalog Alat Bengkel Interaktif | ' . $companyName,
            'description' => 'Jelajahi 3D Virtual Showroom Panca Jaya Equipment secara interaktif. Uji simulasi Car Lift, Tire Changer, Wheel Balancer, Spooring 3D, dan akses katalog resmi dalam mode HD & 4K.',
            'keywords' => '3d showroom alat bengkel, virtual showroom panca jaya equipment, simulasi bengkel 3d, car lift 3d, tire changer, spooring 3d',
            'canonical' => route('showroom.3d'),
        ];

        return view('showroom.index', compact('catalogItems', 'seo'));
    }

    public function catalogJson(): JsonResponse
    {
        return response()->json([
            'items' => $this->buildShowroomCatalog(),
        ]);
    }

    /**
     * Stream 3D GLB assets reliably even when Hostinger public_html is separate from base_path('public').
     */
    public function asset(Request $request, string $file): BinaryFileResponse
    {
        $allowed = [
            'static.glb' => 'model/gltf-binary',
            'liftA.glb'  => 'model/gltf-binary',
            'liftB.glb'  => 'model/gltf-binary',
        ];

        if (!isset($allowed[$file])) {
            abort(404);
        }

        $candidates = [
            public_path('showroom/' . $file),
            base_path('public/showroom/' . $file),
        ];

        $resolvedPath = null;
        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                $resolvedPath = $path;
                break;
            }
        }

        if (!$resolvedPath) {
            abort(404);
        }

        $mtime = filemtime($resolvedPath) ?: time();
        $size = filesize($resolvedPath) ?: 0;
        $etag = '"' . md5($file . ':' . $mtime . ':' . $size) . '"';

        $response = response()->file($resolvedPath, [
            'Content-Type' => $allowed[$file],
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'ETag' => $etag,
            'X-Content-Type-Options' => 'nosniff',
        ]);

        if (trim((string) $request->header('If-None-Match', '')) === $etag) {
            $response->setNotModified();
        }

        return $response;
    }

    private function buildShowroomCatalog(): array
    {
        $blueprints = [
            [
                'id' => 1,
                'key' => 'lift_a',
                'short_label' => 'Lift Bay 1',
                'badge' => 'Four Post Lift',
                'title' => 'Four Post Lift Heshbon HL-46H',
                'spec' => 'Kapasitas 4.5 Ton • Hidrolik Elektro • Bay 1 Interaktif',
                'slug' => 'four-post-lift-heshbon-hl46h-lift-perbaikan-mobil-6227922',
                'search_kw' => 'four post lift heshbon',
                'fallback_image' => asset('images/catalog/four-post-lift-heshbon-hl46h-lift-perbaikan-mobil-6227922.png'),
                'category_url' => url('/products/four-post-lift-556594'),
                'pos' => [-5.6, 1.0, 2.8],
                'cam' => [-1.9, 1.65, 2.8],
                'look' => [-5.6, 1.45, 2.8],
                'lift' => 'A',
            ],
            [
                'id' => 2,
                'key' => 'lift_b',
                'short_label' => 'Lift Bay 2',
                'badge' => 'Four Post Lift',
                'title' => 'Four Post Lift Heshbon HL-3300W',
                'spec' => 'Lift Spooring & Servis Mobil • Dudukan Turnplate • Bay 2 Interaktif',
                'slug' => 'four-post-lift-heshbon-hl3300-lift-perbaikan-mobil-3294136',
                'search_kw' => 'hl-3300',
                'fallback_image' => asset('images/catalog/four-post-lift-heshbon-hl3300-lift-perbaikan-mobil-3294136.png'),
                'category_url' => url('/products/four-post-lift-556594'),
                'pos' => [-5.6, 1.0, -2.8],
                'cam' => [-1.9, 1.65, -2.8],
                'look' => [-5.6, 1.15, -2.8],
                'lift' => 'B',
            ],
            [
                'id' => 3,
                'key' => 'tire_changer',
                'short_label' => 'Tire Changer',
                'badge' => 'Mesin Pembuka Ban',
                'title' => 'Tire Changer + 2 Assistant Heshbon HT-230',
                'spec' => 'Jepit Velg 10–24 Inci • Twin Helper Arm • Aman Velg Alloy',
                'slug' => 'tire-changer-2-assistant-heshbon-ht230-alat-ganti-ban-mobil-6227736',
                'search_kw' => 'tire changer heshbon',
                'fallback_image' => asset('images/catalog/tire-changer-2-assistant-heshbon-ht230-alat-ganti-ban-mobil-6227736.png'),
                'category_url' => url('/products/mesin-pembuka-ban-tyre-changer-556669'),
                'pos' => [-9.7, 1.3, 2.3],
                'cam' => [-7.6, 1.65, 2.25],
                'look' => [-9.7, 1.05, 2.3],
                'lift' => null,
            ],
            [
                'id' => 4,
                'key' => 'wheel_balancer',
                'short_label' => 'Wheel Balancer',
                'badge' => 'Mesin Balancing',
                'title' => 'Car Wheel Balancing Heshbon HW-102B',
                'spec' => 'Digital Auto-Measure • Akurasi ±1g • Mode ALU Velg Racing',
                'slug' => 'car-wheel-balancing-heshbon-hw102b-mesin-balancing-roda-mobil-7410843',
                'search_kw' => 'wheel balancing heshbon',
                'fallback_image' => asset('images/catalog/car-wheel-balancing-heshbon-hw102b-mesin-balancing-roda-mobil-7410843.png'),
                'category_url' => url('/products/mesin-balancing-wheel-balancer-556657'),
                'pos' => [-9.85, 1.25, 4.35],
                'cam' => [-7.75, 1.65, 4.1],
                'look' => [-9.9, 1.05, 4.35],
                'lift' => null,
            ],
            [
                'id' => 5,
                'key' => 'spooring_3d',
                'short_label' => 'Spooring 3D',
                'badge' => 'Wheel Alignment',
                'title' => 'Spooring / Wheel Alignment 3D Heshbon HA-8000',
                'spec' => 'Kamera 3D Presisi Tinggi • Database Mobil Global • Target Pasif',
                'slug' => 'spooring-wheel-alignment-8-sensor-wire-heshbon-ha700-6227836',
                'search_kw' => 'spooring',
                'fallback_image' => asset('images/catalog/spooring-wheel-alignment-8-sensor-wire-heshbon-ha700-6227836.png'),
                'category_url' => url('/products/mesin-spooring-wheel-alignment-556680'),
                'pos' => [-8.6, 1.5, 0.0],
                'cam' => [-6.5, 1.65, 0.0],
                'look' => [-8.7, 1.35, 0.0],
                'lift' => null,
            ],
            [
                'id' => 6,
                'key' => 'oil_drainer',
                'short_label' => 'Oil Drainer',
                'badge' => 'Servis Oli & Fluida',
                'title' => 'Oil Suction & Drainer 72 Liter 3197-W',
                'spec' => 'Tangki 72 Liter • Vakum Pneumatik & Corong Teleskopik',
                'slug' => 'oil-suction-oil-drain-72-liter-3197-7412035',
                'search_kw' => 'oil suction',
                'fallback_image' => asset('images/catalog-hd/oil-suction-oil-drain-72-liter-3197-7412035.png'),
                'category_url' => route('products', ['q' => 'oil drain']),
                'pos' => [-7.3, 1.05, 0.0],
                'cam' => [-5.4, 1.65, 0.65],
                'look' => [-7.3, 0.85, 0.0],
                'lift' => null,
            ],
            [
                'id' => 7,
                'key' => 'air_compressor',
                'short_label' => 'Air Compressor',
                'badge' => 'Suplai Udara',
                'title' => 'Air Compressor Puma (Kompresor Bengkel)',
                'spec' => 'Tekanan Stabil Heavy-Duty • Suplai Impact, Lift & Tire Changer',
                'slug' => 'air-compressor-puma-3629265',
                'search_kw' => 'air compressor',
                'fallback_image' => asset('images/catalog-hd/air-compressor-puma-3629265.png'),
                'category_url' => url('/products/air-compressor-135739'),
                'pos' => [-8.95, 1.05, -2.2],
                'cam' => [-6.85, 1.65, -2.0],
                'look' => [-8.95, 0.85, -2.2],
                'lift' => null,
            ],
        ];

        $slugs = array_column($blueprints, 'slug');
        $dbBySlug = [];
        try {
            $services = Service::with('category')
                ->where('is_active', true)
                ->whereIn('slug', $slugs)
                ->get();
            foreach ($services as $svc) {
                $dbBySlug[$svc->slug] = $svc;
            }
        } catch (\Throwable $e) {
            // Safe offline fallback
        }

        $items = [];
        foreach ($blueprints as $bp) {
            $svc = $dbBySlug[$bp['slug']] ?? null;
            $title = $bp['title'];
            $image = $bp['fallback_image'];
            $productUrl = route('products.show', $bp['slug']);
            $catName = $bp['badge'];
            $catUrl = $bp['category_url'];

            if ($svc) {
                $title = Str::title(mb_strtolower($svc->name));
                // Preserve model codes in uppercase (e.g. HL-46H, HT-230, HW-102B, HA-8000, 3D, 3197-W)
                $title = preg_replace_callback('/\b(hl|ht|hw|ha|fs|dl|dwa|rs|er)-?(\d+[a-z0-9]*)\b/i', fn($m) => strtoupper($m[0]), $title);
                $title = preg_replace('/\b3d\b/i', '3D', $title);
                $image = $svc->image_url ?: $bp['fallback_image'];
                $productUrl = route('products.show', $svc->slug);
                if ($svc->category) {
                    $catName = $svc->category->name;
                    $catUrl = route('products.category', $svc->category->slug);
                }
            }

            $items[] = [
                'id' => $bp['id'],
                'key' => $bp['key'],
                'short_label' => $bp['short_label'],
                'badge' => $catName,
                'title' => $title,
                'spec' => $bp['spec'],
                'image' => $image,
                'url' => $productUrl,
                'category_url' => $catUrl,
                'pos' => $bp['pos'],
                'cam' => $bp['cam'],
                'look' => $bp['look'],
                'lift' => $bp['lift'],
            ];
        }

        return $items;
    }
}
