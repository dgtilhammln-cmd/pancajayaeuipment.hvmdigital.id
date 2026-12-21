<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\WaSetting;
use App\Models\Testimonial;
use App\Services\ProductSmartSearchService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ServiceController extends Controller
{
    private function paginateSearchResults($results, int $perPage = 12): LengthAwarePaginator
    {
        $page = max(1, (int) request('page', 1));
        $total = $results->count();
        $items = $results->forPage($page, $perPage)->map(function ($row) {
            $svc = $row['service'];
            $svc->matched_alias = $row['matched_alias'] ?? null;
            return $svc;
        })->values();

        return (new LengthAwarePaginator($items, $total, $perPage, $page, [
            'path'  => request()->url(),
            'query' => request()->query(),
        ]))->withQueryString();
    }

    public function index(?ProductSmartSearchService $smartSearch = null)
    {
        $smartSearch = $smartSearch ?? app(ProductSmartSearchService::class);
        $categories = ServiceCategory::all();
        $scenarios  = ProductSmartSearchService::SCENARIOS;

        if (request()->has('category')) {
            $catSlug = request()->get('category');
            if ($catSlug !== 'all') {
                $categoryExists = ServiceCategory::where('slug', $catSlug)->exists();
                if ($categoryExists) {
                    return redirect()->route('products.category', array_merge(['slug' => $catSlug], request()->query()), 301);
                }
            }
        }

        $search   = trim((string) request('q', ''));
        $scenario = trim((string) request('scenario', ''));
        $activeScenario = ($scenario !== '' && isset($scenarios[$scenario])) ? $scenarios[$scenario] : null;

        if ($search !== '' || $activeScenario !== null) {
            $results = $smartSearch->search($search, [
                'catalog_only' => true,
                'scenario'     => $activeScenario ? $activeScenario['slug'] : null,
            ]);
            $services = $this->paginateSearchResults($results, 12);

            if ($search !== '' && (request()->boolean('log') || !request()->ajax())) {
                $smartSearch->logSearch($search, $results->count(), session('detected_city'));
            }
        } else {
            $services = Service::active()->catalog()->ordered()->paginate(12)->withQueryString();
        }

        // AJAX / Infinite Scroll / Live Search response
        if (request()->ajax() || request()->wantsJson() || request('ajax') == '1') {
            return response()->json([
                'html'         => view('services._items', ['services' => $services, 'searchQuery' => $search])->render(),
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

        return view('services.index', compact('services', 'categories', 'settings', 'seo', 'schema', 'scenarios', 'activeScenario'));
    }

    public function category(string $slug, ?ProductSmartSearchService $smartSearch = null)
    {
        $smartSearch = $smartSearch ?? app(ProductSmartSearchService::class);
        $activeCategory = ServiceCategory::where('slug', $slug)->firstOrFail();
        $categories     = ServiceCategory::all();
        $scenarios      = ProductSmartSearchService::SCENARIOS;

        $search   = trim((string) request('q', ''));
        $scenario = trim((string) request('scenario', ''));
        $activeScenario = ($scenario !== '' && isset($scenarios[$scenario])) ? $scenarios[$scenario] : null;

        if ($search !== '' || $activeScenario !== null) {
            $results = $smartSearch->search($search, [
                'catalog_only'  => true,
                'category_slug' => $slug,
                'scenario'      => $activeScenario ? $activeScenario['slug'] : null,
            ]);
            $services = $this->paginateSearchResults($results, 12);

            if ($search !== '' && (request()->boolean('log') || !request()->ajax())) {
                $smartSearch->logSearch($search, $results->count(), session('detected_city'));
            }
        } else {
            $services = Service::active()->catalog()->ordered()
                ->whereHas('category', fn($q) => $q->where('slug', $slug))
                ->paginate(12)->withQueryString();
        }

        // AJAX / Infinite Scroll / Live Search response
        if (request()->ajax() || request()->wantsJson() || request('ajax') == '1') {
            return response()->json([
                'html'         => view('services._items', ['services' => $services, 'searchQuery' => $search])->render(),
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

        return view('services.index', compact('services', 'categories', 'activeCategory', 'settings', 'seo', 'schema', 'scenarios', 'activeScenario'));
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

        $cleanMeta = fn($t) => trim(preg_replace('/\s+/u', ' ', str_replace(['✔️', '✅', '⚡', '🔥'], '', html_entity_decode(strip_tags((string)$t), ENT_QUOTES | ENT_HTML5, 'UTF-8'))));

        $rawMetaTitle = $cleanMeta($service->meta_title ?? '');
        $serviceTitle = $rawMetaTitle !== ''
            ? $rawMetaTitle
            : (\Illuminate\Support\Str::limit($cleanMeta($service->name), 44, '') . ' | ' . $comp);

        $rawMetaDesc = $cleanMeta($service->meta_desc ?? '');
        if ($rawMetaDesc === '') {
            $baseDesc = $cleanMeta($service->short_desc ?? '');
            if ($baseDesc === '') {
                $baseDesc = $cleanMeta($service->name) . ' resmi bergaransi dari ' . $comp . '. Siap kirim, instalasi, & training ke seluruh Indonesia.';
            }
            $rawMetaDesc = \Illuminate\Support\Str::limit($baseDesc, 155, '...');
        } else {
            $rawMetaDesc = \Illuminate\Support\Str::limit($rawMetaDesc, 155, '...');
        }
        $serviceDesc = $rawMetaDesc;

        $seo = [
            'title'       => $serviceTitle,
            'description' => $serviceDesc,
            'keywords'    => $service->meta_keywords ?? ($cleanMeta($service->name) . ', ' . ($service->category->name ?? 'peralatan bengkel') . ', ' . $comp),
            'og_image'    => $productOgImage,
            'og_type'     => 'product',
            'canonical'   => route('products.show', $slug),
        ];

        // Clean text helper to decode &amp; -> & and trim
        $decodeText = fn($t) => trim(html_entity_decode(strip_tags((string)$t), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        // 1. Product Schema (Automotive Workshop Equipment)
        $offerSchema = [
            '@type'         => 'Offer',
            'url'           => route('products.show', $slug),
            'priceCurrency' => 'IDR',
            'availability'  => 'https://schema.org/InStock',
            'seller'        => ['@id' => $appUrl . '/#organization'],
        ];
        if (!empty($service->price) && is_numeric($service->price) && (float)$service->price > 0) {
            $offerSchema['price'] = (float) $service->price;
        }

        // Complete 1-2 sentence description for Product Schema (never truncated mid-word)
        $schemaDesc = $cleanMeta($service->short_desc ?? '');
        if ($schemaDesc === '' || str_ends_with($schemaDesc, '...') || strlen($schemaDesc) < 40) {
            $schemaDesc = $decodeText($service->name) . ' — peralatan bengkel otomotif resmi bergaransi dari ' . $decodeText($comp) . ', lengkap dengan layanan konsultasi teknis, instalasi, serta pengiriman ke seluruh Indonesia.';
        }

        // Collect all product images for Product Schema
        $schemaImgs = [];
        if (!empty($productOgImage)) {
            $schemaImgs[] = $productOgImage;
        }
        if (!empty($service->image)) {
            $mainImgUrl = asset('storage/' . ltrim($service->image, '/'));
            if (!in_array($mainImgUrl, $schemaImgs, true)) {
                $schemaImgs[] = $mainImgUrl;
            }
        }
        if (is_array($service->gallery)) {
            foreach ($service->gallery as $gImg) {
                $gUrl = asset('storage/' . ltrim($gImg, '/'));
                if (!in_array($gUrl, $schemaImgs, true)) {
                    $schemaImgs[] = $gUrl;
                }
            }
        }

        $productSchema = [
            '@context'         => 'https://schema.org',
            '@type'            => 'Product',
            '@id'              => route('products.show', $slug) . '#product',
            'mainEntityOfPage' => ['@id' => route('products.show', $slug) . '#webpage'],
            'name'             => $decodeText($service->name),
            'url'              => route('products.show', $slug),
            'description'      => $schemaDesc,
            'sku'              => !empty($service->sku) ? $decodeText($service->sku) : ('PJE-' . $service->id),
            'category'         => $decodeText($service->category->name ?? 'Peralatan Bengkel Otomotif'),
            'brand'            => [
                '@type' => 'Brand',
                'name'  => $decodeText($service->brand ?? $comp),
            ],
            'offers'           => $offerSchema,
        ];

        if (!empty($schemaImgs)) {
            $productSchema['image'] = $schemaImgs;
        }

        $addProps = [];
        if (is_array($service->specifications) && !empty($service->specifications)) {
            foreach ($service->specifications as $specKey => $specVal) {
                $pName = is_array($specVal) ? $decodeText($specVal['label'] ?? $specVal['name'] ?? $specKey) : $decodeText((string)$specKey);
                $pVal  = is_array($specVal) ? $decodeText($specVal['value'] ?? '') : $decodeText((string)$specVal);
                if ($pName !== '' && $pVal !== '' && strtolower($pName) !== 'marketplace') {
                    $addProps[] = [
                        '@type' => 'PropertyValue',
                        'name'  => $pName,
                        'value' => $pVal,
                    ];
                }
            }
        } else {
            // Extract Key : Value specs (Model, Display, Clamp, Power, etc.) from description
            $plainForSpec = html_entity_decode(strip_tags(preg_replace('/<\/(p|li|div|tr|h[1-6])>/i', "\n", (string) ($service->description ?? ''))), ENT_QUOTES, 'UTF-8');
            foreach (preg_split('/\r\n|\r|\n/', $plainForSpec) as $sLine) {
                $sClean = ltrim(trim(preg_replace('/\s+/', ' ', $sLine)), " \t\n\r\0\x0B-•*◉●▪▸►");
                if (str_contains($sClean, ':') && strlen($sClean) <= 130) {
                    [$sk, $sv] = array_map('trim', explode(':', $sClean, 2));
                    $skLow = strtolower($sk);
                    if (strlen($sk) >= 2 && strlen($sk) <= 40 && strlen($sv) >= 1 && strlen($sv) <= 100 && !in_array($skLow, ['marketplace', 'website', 'alamat', 'email', 'whatsapp', 'telepon', 'telp'], true)) {
                        $addProps[] = [
                            '@type' => 'PropertyValue',
                            'name'  => $sk,
                            'value' => $sv,
                        ];
                    }
                }
            }
        }
        if (!empty($addProps)) {
            $productSchema['additionalProperty'] = $addProps;
        }

        // 2. FAQ Schema (only if non-empty, with decoded HTML entities)
        $faqsRaw = is_array($service->faqs) && !empty($service->faqs) ? $service->faqs : [
            ['q' => 'Apakah melayani pengiriman dan instalasi ke seluruh Indonesia?', 'a' => 'Ya, Panca Jaya Equipment melayani pengiriman, instalasi, serta pelatihan penggunaan alat bengkel ke seluruh wilayah Indonesia dari basis kami di Surabaya.'],
            ['q' => 'Apakah produk bergaransi resmi dan tersedia suku cadang?', 'a' => 'Tentu saja. Seluruh unit peralatan bengkel bergaransi resmi serta didukung teknisi berpengalaman dan ketersediaan suku cadang purna jual.'],
            ['q' => 'Bagaimana cara berkonsultasi dan mendapatkan penawaran harga?', 'a' => 'Anda dapat menghubungi tim sales & teknis kami melalui tombol WhatsApp atau halaman kontak untuk konsultasi spesifikasi dan penawaran harga resmi.']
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

        $schemas = [$productSchema];
        if (count($faqEntities) > 0) {
            $schemas[] = [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                '@id'        => route('products.show', $slug) . '#faq',
                'mainEntity' => $faqEntities
            ];
        }

        $schema = json_encode($schemas, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Produk', 'url' => route('products')],
        ];
        if ($service->category) {
            $breadcrumbs[] = [
                'name' => $service->category->name,
                'url'  => route('products.category', $service->category->slug),
            ];
        }
        $breadcrumbs[] = ['name' => $service->name, 'url' => route('products.show', $slug)];

        $faq = $faqsRaw; // alias for view compatibility

        // Hub-and-Spoke: Load supporting technical articles matched to this product
        $prodTerms = collect(preg_split('/[^a-z0-9]+/i', strtolower(($service->name ?? '') . ' ' . ($service->category->name ?? ''))))
            ->filter(fn($w) => strlen($w) >= 3)
            ->unique();
        $supportingArticles = \App\Models\Article::published()->latest('published_at')->get()
            ->sortByDesc(function ($art) use ($prodTerms) {
                $hay = strtolower(($art->title ?? '') . ' ' . ($art->category ?? ''));
                $score = 0;
                foreach ($prodTerms as $t) {
                    if (str_contains($hay, $t)) $score++;
                }
                return $score;
            })->take(3)->values();

        return view('services.show', compact('service', 'settings', 'similarProducts', 'related', 'wa', 'seo', 'schema', 'faq', 'breadcrumbs', 'testimonials', 'supportingArticles'));
    }

    public function searchJson(Request $request, ?ProductSmartSearchService $smartSearch = null)
    {
        $smartSearch = $smartSearch ?? app(ProductSmartSearchService::class);
        $q = trim((string) $request->input('q', ''));
        $shuffle = $request->boolean('shuffle');
        $shouldLog = $request->boolean('log');

        if ($q !== '') {
            $results = $smartSearch->search($q, [
                'catalog_only' => false,
                'limit'        => 10,
            ]);

            if ($shouldLog) {
                $smartSearch->logSearch($q, $results->count(), session('detected_city'));
            }

            return response()->json([
                'is_search' => true,
                'query'     => $q,
                'total'     => $results->count(),
                'items'     => $results->map(fn($row) => [
                    'id'            => $row['service']->id,
                    'name'          => $row['service']->name,
                    'slug'          => $row['service']->slug,
                    'category'      => $row['service']->category->name ?? 'Peralatan Bengkel',
                    'image'         => $row['service']->image_url,
                    'url'           => route('products.show', $row['service']->slug),
                    'matched_alias' => $row['matched_alias'],
                    'score'         => $row['score'],
                    'reviews_count' => $row['service']->sold_count && $row['service']->sold_count >= 1000
                        ? (int) $row['service']->sold_count
                        : (1050 + (($row['service']->id * 137) % 1950)),
                ])->values(),
            ]);
        }

        $pool = Service::active()->catalog()->with('category')
            ->ordered()
            ->limit(15)
            ->get();
        if ($pool->isEmpty()) {
            $pool = Service::active()->with('category')->ordered()->limit(15)->get();
        }
        $items = ($shuffle ? $pool->shuffle() : $pool)->take(5)->values();

        return response()->json([
            'is_search' => false,
            'query'     => '',
            'total'     => $items->count(),
            'items'     => $items->map(fn($s) => [
                'id'            => $s->id,
                'name'          => $s->name,
                'slug'          => $s->slug,
                'category'      => $s->category->name ?? 'Peralatan Bengkel',
                'image'         => $s->image_url,
                'url'           => route('products.show', $s->slug),
                'matched_alias' => null,
                'score'         => 0,
                'reviews_count' => $s->sold_count && $s->sold_count >= 1000
                    ? (int) $s->sold_count
                    : (1050 + (($s->id * 137) % 1950)),
            ])->values(),
        ]);
    }
}
