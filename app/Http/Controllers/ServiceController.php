<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\WaSetting;
use App\Models\Testimonial;

class ServiceController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::all();
        $query = Service::active()->catalog()->ordered();

        // 1. Search filter
        $search = trim(request('q', ''));
        if ($search !== '') {
            $query->where(function($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                  ->orWhere('short_desc', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (request()->has('category')) {
            $catSlug = request()->get('category');
            if ($catSlug !== 'all') {
                $categoryExists = ServiceCategory::where('slug', $catSlug)->exists();
                if ($categoryExists) {
                    return redirect()->route('products.category', array_merge(['slug' => $catSlug], request()->query()), 301);
                }
            }
        }

        $services = $query->paginate(12)->withQueryString();

        // AJAX / Infinite Scroll / Live Search response
        if (request()->ajax() || request()->wantsJson() || request('ajax') == '1') {
            return response()->json([
                'html'         => view('services._items', compact('services'))->render(),
                'hasMorePages' => $services->hasMorePages(),
                'nextPageUrl'  => $services->nextPageUrl(),
                'total'        => $services->total(),
                'countText'    => $services->total() > 0 
                    ? "Menampilkan <strong>" . ($services->firstItem() ?? 0) . "–" . ($services->lastItem() ?? 0) . "</strong> dari <strong>{$services->total()}</strong> produk"
                    : "Tidak ada produk ditemukan",
            ]);
        }

        $settings = Setting::getAllAsArray();

        $comp    = Setting::get('company_name', config('app.name'));
        $tagline = Setting::get('company_tagline', '');

        $seo = [
            'title'       => $settings['meta_title_services'] ?? ('Katalog Produk | ' . $comp),
            'description' => $settings['meta_desc_services'] ?? ($tagline ?: ('Katalog Peralatan Bengkel Otomotif ' . $comp)),
            'keywords'    => $settings['meta_keywords_services'] ?? '',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => route('products'),
        ];

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'ItemList',
            'name'     => 'Produk ' . $comp,
            'url'      => route('products'),
            'itemListElement' => $services->map(function($s, $i) {
                return [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $s->name,
                    'url'      => route('products.show', $s->slug),
                ];
            })->toArray(),
        ]);

        return view('services.index', compact('services', 'categories', 'settings', 'seo', 'schema'));
    }

    public function category(string $slug)
    {
        $activeCategory = ServiceCategory::where('slug', $slug)->firstOrFail();
        $categories     = ServiceCategory::all();
        $query          = Service::active()->catalog()->ordered()
            ->whereHas('category', function($q) use ($slug) {
                $q->where('slug', $slug);
            });

        // Search filter within category
        $search = trim(request('q', ''));
        if ($search !== '') {
            $query->where(function($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                  ->orWhere('short_desc', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $services = $query->paginate(12)->withQueryString();

        // AJAX / Infinite Scroll / Live Search response
        if (request()->ajax() || request()->wantsJson() || request('ajax') == '1') {
            return response()->json([
                'html'         => view('services._items', compact('services'))->render(),
                'hasMorePages' => $services->hasMorePages(),
                'nextPageUrl'  => $services->nextPageUrl(),
                'total'        => $services->total(),
                'countText'    => $services->total() > 0 
                    ? "Menampilkan <strong>" . ($services->firstItem() ?? 0) . "–" . ($services->lastItem() ?? 0) . "</strong> dari <strong>{$services->total()}</strong> produk"
                    : "Tidak ada produk ditemukan",
            ]);
        }

        $settings = Setting::getAllAsArray();
        $comp     = Setting::get('company_name', config('app.name'));

        $rawCatImg = $activeCategory->image;
        if (!empty($rawCatImg)) {
            $catOgImage = str_starts_with($rawCatImg, 'http') ? $rawCatImg : asset('storage/' . ltrim($rawCatImg, '/'));
        } else {
            $catOgImage = !empty($settings['og_image_default']) ? asset('storage/' . ltrim($settings['og_image_default'], '/')) : (!empty($settings['logo']) ? asset('storage/' . ltrim($settings['logo'], '/')) : asset('images/footer-logo-mse.png'));
        }

        $seo = [
            'title'       => (!empty($activeCategory->meta_title) ? $activeCategory->meta_title : ($activeCategory->name . ' | ' . $comp)),
            'description' => (!empty($activeCategory->meta_desc) ? $activeCategory->meta_desc : ($activeCategory->description ?: ('Temukan layanan ' . $activeCategory->name . ' profesional dari ' . $comp))),
            'keywords'    => $activeCategory->meta_keywords ?? ($activeCategory->name . ', ' . $comp),
            'og_image'    => $catOgImage,
            'canonical'   => route('products.category', $slug),
        ];

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'ItemList',
            'name'     => 'Kategori ' . $activeCategory->name . ' - ' . $comp,
            'url'      => route('products.category', $slug),
            'itemListElement' => $services->map(function($s, $i) {
                return [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $s->name,
                    'url'      => route('products.show', $s->slug),
                ];
            })->toArray(),
        ]);

        return view('services.index', compact('services', 'categories', 'activeCategory', 'settings', 'seo', 'schema'));
    }

    public function show(string $slug)
    {
        // Check if the slug belongs to a category first to preserve legacy SEO URLs with 301 redirect
        $category = ServiceCategory::where('slug', $slug)->first();
        if ($category) {
            return redirect()->route('products.category', $slug, 301);
        }

        $service      = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $settings     = Setting::getAllAsArray();
        $wa           = WaSetting::primary();

        // Produk Sejenis: dari 1 kategori yang sama
        $similarProducts = collect();
        if ($service->service_category_id) {
            $similarProducts = Service::active()->catalog()->ordered()
                ->where('service_category_id', $service->service_category_id)
                ->where('id', '!=', $service->id)
                ->limit(4)
                ->get();
            if ($similarProducts->count() === 0) {
                $similarProducts = Service::active()->ordered()
                    ->where('service_category_id', $service->service_category_id)
                    ->where('id', '!=', $service->id)
                    ->limit(4)
                    ->get();
            }
        }

        $excludeIds = $similarProducts->pluck('id')->push($service->id)->all();
        $related    = Service::active()->catalog()->ordered()
            ->whereNotIn('id', $excludeIds)
            ->limit(4)
            ->get();
        if ($related->count() === 0) {
            $related = Service::active()->ordered()->whereNotIn('id', $excludeIds)->limit(4)->get();
        }
        $testimonials = Testimonial::active()->ordered()->get()->unique('name');

        $rawServiceImg = !empty($service->og_image) ? $service->og_image : $service->image;
        if (!empty($rawServiceImg)) {
            $productOgImage = str_starts_with($rawServiceImg, 'http')
                ? $rawServiceImg
                : asset('storage/' . ltrim($rawServiceImg, '/'));
        } else {
            $productOgImage = $service->image_url;
        }

        $comp = Setting::get('company_name', config('app.name'));
        $appUrl = rtrim((string) config('app.url'), '/');
        if (empty($appUrl) || str_contains($appUrl, 'localhost')) {
            $appUrl = request()->getSchemeAndHttpHost();
        }

        $serviceTitle = !empty(trim($service->meta_title ?? '')) ? trim($service->meta_title) : ($service->name . ' | ' . $comp);
        $serviceDesc  = !empty(trim($service->meta_desc ?? ''))  ? trim($service->meta_desc)  : strip_tags($service->short_desc ?: ($service->name . ' - Layanan spesialis pemeliharaan transformator dan rekayasa kelistrikan oleh ' . $comp));

        $seo = [
            'title'       => $serviceTitle,
            'description' => $serviceDesc,
            'keywords'    => $service->meta_keywords ?? ($service->name . ', maintenance trafo, rekayasa kelistrikan'),
            'og_image'    => $productOgImage,
            'canonical'   => route('products.show', $slug),
        ];

        // Clean text helper to decode &amp; -> & and trim
        $decodeText = fn($t) => trim(html_entity_decode(strip_tags((string)$t), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        // 1. Service Schema (B2B Transformer Engineering Service, NOT fake retail Product)
        $serviceSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'Service',
            '@id'             => route('products.show', $slug) . '/#service',
            'name'            => $decodeText($service->name),
            'url'             => route('products.show', $slug),
            'description'     => $decodeText($serviceDesc),
            'serviceType'     => $decodeText($service->name),
            'provider'        => [
                '@type' => ['LocalBusiness', 'ProfessionalService'],
                '@id'   => $appUrl . '/#organization',
                'name'  => $decodeText($comp),
                'url'   => $appUrl,
            ],
            'areaServed'      => [
                '@type' => 'Country',
                'name'  => 'Indonesia'
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name'  => 'Peralatan Bengkel Otomotif'
            ]
        ];

        if (!empty($productOgImage)) {
            $serviceSchema['image'] = [$productOgImage];
        }

        // 2. FAQ Schema (only if non-empty, with decoded HTML entities)
        $faqsRaw = is_array($service->faqs) && !empty($service->faqs) ? $service->faqs : [
            ['q' => 'Apakah melayani pengerjaan ke seluruh Indonesia?', 'a' => 'Ya, kami melayani jasa perawatan, pengujian, dan maintenance trafo ke seluruh wilayah Indonesia.'],
            ['q' => 'Apakah seluruh layanan bersertifikasi resmi?', 'a' => 'Tentu saja. Semua pekerjaan dilakukan oleh tenaga ahli tersertifikasi dan mengacu pada standar PLN, SNI, dan IEC 60422.'],
            ['q' => 'Bagaimana cara berkonsultasi dan mendapatkan penawaran harga?', 'a' => 'Anda dapat langsung menghubungi tim teknisi kami melalui WhatsApp atau kontak resmi untuk konsultasi teknis dan penawaran resmi.']
        ];

        $faqEntities = [];
        foreach ($faqsRaw as $f) {
            $q = $decodeText($f['q'] ?? '');
            $a = $decodeText($f['a'] ?? '');
            if (!empty($q) && !empty($a)) {
                $faqEntities[] = [
                    '@type'          => 'Question',
                    'name'           => $q,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => $a
                    ]
                ];
            }
        }

        $schemas = [$serviceSchema];
        if (count($faqEntities) > 0) {
            $schemas[] = [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                '@id'        => route('products.show', $slug) . '/#faq',
                'mainEntity' => $faqEntities
            ];
        }

        $schema = json_encode($schemas, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Produk', 'url' => route('products')],
            ['name' => $service->name, 'url' => route('products.show', $slug)],
        ];

        $faq = $faqsRaw; // alias for view compatibility

        // Hub-and-Spoke: Load supporting technical articles for this service
        $supportingArticles = \App\Models\Article::published()->latest()->limit(3)->get();

        return view('services.show', compact('service', 'settings', 'similarProducts', 'related', 'wa', 'seo', 'schema', 'faq', 'breadcrumbs', 'testimonials', 'supportingArticles'));
    }
}
