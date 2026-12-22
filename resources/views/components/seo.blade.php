{{--
    SEO, AEO, & GEO Schema Component
    Renders Meta Tags, OpenGraph, Twitter Cards, and Linked @graph JSON-LD Schema
--}}
@php
    $seoData        = $seo        ?? [];
    $schemaData     = $schema     ?? null;
    $breadcrumbData = $breadcrumbs ?? [];
    $configuredUrl  = rtrim((string) config('app.url'), '/');
    $appUrl         = (!empty($configuredUrl) && !str_contains($configuredUrl, 'localhost'))
                        ? $configuredUrl
                        : request()->getSchemeAndHttpHost();

    // Helper closure to decode HTML entities (&amp; -> &) and trim string content
    $cleanText = function($text) {
        if ($text === null || $text === '') return '';
        return trim(html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    };

    // Detect Page Context
    $isHomePage       = request()->is('/');
    $isContactPage    = request()->is('kontak') || request()->is('contact');
    $isArticleDetail  = (request()->routeIs('articles.show') || request()->is('articles/*')) && isset($article) && ($article instanceof \App\Models\Article);

    // Global Phone & Location Fallbacks
    $primaryWaModel   = \App\Models\WaSetting::primary() ?? \App\Models\WaSetting::where('is_active', true)->first();
    $rawWaPhone       = $primaryWaModel?->nomor_wa ?? \App\Models\Setting::get('company_whatsapp', \App\Models\Setting::get('phone', '082241162788'));
    $cleanWa          = preg_replace('/[^0-9]/', '', $rawWaPhone);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $defaultPhoneIntl = '+' . ltrim($cleanWa, '+');

    $globalStreet     = \App\Models\Setting::get('address_street', \App\Models\Setting::get('address_full', 'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah'));
    $globalCity       = \App\Models\Setting::get('address_city', 'Surabaya');
    $globalProv       = \App\Models\Setting::get('address_province', 'Jawa Timur');
    $globalPostal     = \App\Models\Setting::get('address_postal', '60272');

    // Dynamic settings from DB
    $companyName      = $cleanText(\App\Models\Setting::get('company_name', 'Panca Jaya Equipment'));
    if (empty($companyName)) $companyName = 'Panca Jaya Equipment';

    $companyLegalName = $cleanText(\App\Models\Setting::get('company_legal_name', 'Panca Jaya Equipment (PJE Group)'));
    if (empty($companyLegalName)) $companyLegalName = 'Panca Jaya Equipment (PJE Group)';

    $companyTagline   = $cleanText(\App\Models\Setting::get('company_tagline', 'Solusi Lengkap Peralatan Bengkel Modern untuk Bisnis Otomotif Anda'));
    if (empty($companyTagline)) $companyTagline = 'Solusi Lengkap Peralatan Bengkel Modern untuk Bisnis Otomotif Anda';

    // Address & City/Province (Surabaya, Jawa Timur default)
    $seoCity          = \App\Models\Setting::get('address_city_name');
    $rawCity          = !empty(trim($seoCity)) ? $seoCity : $globalCity;
    $addressCity      = $cleanText((is_numeric($rawCity) || preg_match('/^[0-9]+$/', trim($rawCity))) ? 'Surabaya' : $rawCity);
    if (empty($addressCity)) $addressCity = 'Surabaya';

    $seoProv          = \App\Models\Setting::get('address_province_name');
    $rawProvince      = !empty(trim($seoProv)) ? $seoProv : $globalProv;
    $addressProvince  = $cleanText((is_numeric($rawProvince) || preg_match('/^[0-9]+$/', trim($rawProvince))) ? 'Jawa Timur' : $rawProvince);
    if (empty($addressProvince)) $addressProvince = 'Jawa Timur';

    $seoStreet        = \App\Models\Setting::get('address_street', \App\Models\Setting::get('address_street_full'));
    $addressStreet    = $cleanText(!empty(trim((string) $seoStreet)) ? $seoStreet : $globalStreet);
    $addressStreet    = str_replace('60299', '60292', $addressStreet);
    if (empty($addressStreet)) $addressStreet = 'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah';

    $seoPostal        = \App\Models\Setting::get('address_postal_code');
    $addressPostal    = $cleanText(!empty(trim((string) $seoPostal)) ? $seoPostal : $globalPostal);
    $addressPostal    = $addressPostal === '60299' ? '60272' : $addressPostal;
    if (empty($addressPostal)) $addressPostal = '60272';

    // Phone International Format (Synced with active primary WA / telephone)
    $phoneIntl        = !empty($primaryWaModel?->nomor_wa) ? $defaultPhoneIntl : $cleanText(\App\Models\Setting::get('phone_international', $defaultPhoneIntl));
    if (empty($phoneIntl)) $phoneIntl = '+6282134000565';

    $companyEmail     = str_ireplace('pancajayaequipment.hvmdigital.id', 'pancajayaequipment.com', $cleanText(\App\Models\Setting::get('email', 'info@pancajayaequipment.com')));

    // Geo Coordinates Fix (Surabaya PJE default: -7.2559626, 112.7495876)
    $rawLat           = trim(\App\Models\Setting::get('geo_latitude', ''));
    $rawLng           = trim(\App\Models\Setting::get('geo_longitude', ''));
    $hasValidGeo      = is_numeric($rawLat) && is_numeric($rawLng) && (float)$rawLat != 0;
    $geoLat           = $hasValidGeo ? (float)$rawLat : -7.2559626;
    $geoLng           = $hasValidGeo ? (float)$rawLng : 112.7495876;

    // Google Maps URL (hasMap) Fix
    $hasMapUrl        = $cleanText(\App\Models\Setting::get('google_maps_url', ''));
    if (empty($hasMapUrl) || str_contains($hasMapUrl, 'maps.google.com/?cid=')) {
        $hasMapUrl    = '';
    }

    // SEO Attributes
    $priceRange       = $cleanText(\App\Models\Setting::get('seo_price_range', ''));
    $seoSlogan        = $cleanText(\App\Models\Setting::get('seo_slogan', 'Solusi Lengkap Peralatan Bengkel Modern untuk Bisnis Otomotif Anda'));
    $foundingDate     = $cleanText(\App\Models\Setting::get('seo_founding_date', '2004'));
    $founderName      = $cleanText(\App\Models\Setting::get('seo_founder_name', ''));

    $knowsAboutRaw    = \App\Models\Setting::get('seo_knows_about', 'Car Lift, Two Post Lift, Four Post Lift, Scissor Lift, Tyre Changer, Wheel Balancer, Wheel Alignment Spooring, Nitrogen Generator, Engine Scanner, Car Wash Equipment, Workshop Tools');
    $knowsAboutArr    = array_values(array_filter(array_map($cleanText, explode(',', $knowsAboutRaw))));

    $areaServedRaw    = \App\Models\Setting::get('seo_area_served', 'Surabaya, Jawa Timur, Indonesia');
    $areaServedItems  = array_values(array_filter(array_map($cleanText, explode(',', $areaServedRaw))));

    $areaServedEntities = [];
    foreach ($areaServedItems as $areaItem) {
        $lowerArea = strtolower($areaItem);
        if (str_contains($lowerArea, 'indonesia') || in_array($lowerArea, ['id', 'nasional', 'se-indonesia', 'republik indonesia'])) {
            $hasIndo = false;
            foreach ($areaServedEntities as $ase) {
                if ($ase['@type'] === 'Country') { $hasIndo = true; break; }
            }
            if (!$hasIndo) {
                $areaServedEntities[] = ['@type' => 'Country', 'name' => 'Indonesia'];
            }
        } elseif (str_contains($lowerArea, 'jawa') || str_contains($lowerArea, 'provinsi') || str_contains($lowerArea, 'region')) {
            $areaServedEntities[] = ['@type' => 'AdministrativeArea', 'name' => $areaItem];
        } else {
            $areaServedEntities[] = ['@type' => 'City', 'name' => $areaItem];
        }
    }

    // SameAs Array Fix (Official Panca Jaya Equipment socials from buyle.id/pancajayaequipment)
    $canonicalIg      = \App\Models\Setting::get('footer_social_ig') ?: (\App\Models\Setting::get('social_instagram') ?: \App\Models\Setting::get('instagram'));
    if (empty($canonicalIg) || str_contains($canonicalIg, 'mardika')) {
        $canonicalIg = 'https://instagram.com/pje_sby';
    }
    $canonicalTt      = \App\Models\Setting::get('footer_social_tiktok') ?: (\App\Models\Setting::get('social_tiktok') ?: \App\Models\Setting::get('tiktok'));
    if (empty($canonicalTt) || str_contains($canonicalTt, 'mardika')) {
        $canonicalTt = 'https://tiktok.com/@pancajayaequipment';
    }
    $canonicalFb      = \App\Models\Setting::get('footer_social_fb') ?: (\App\Models\Setting::get('social_facebook') ?: \App\Models\Setting::get('facebook'));
    if (empty($canonicalFb) || str_contains($canonicalFb, 'mardika')) {
        $canonicalFb = 'https://www.facebook.com/PancaJayaEquipment';
    }
    $canonicalYt      = \App\Models\Setting::get('footer_social_yt') ?: (\App\Models\Setting::get('social_youtube') ?: \App\Models\Setting::get('youtube'));
    if (empty($canonicalYt) || str_contains($canonicalYt, 'mardika')) {
        $canonicalYt = 'https://youtube.com/@pancajayaequipment1345';
    }
    $canonicalLi      = \App\Models\Setting::get('footer_social_linkedin') ?: (\App\Models\Setting::get('social_linkedin') ?: \App\Models\Setting::get('linkedin'));
    $officialSocials  = array_values(array_filter([
        $canonicalIg,
        $canonicalTt,
        $canonicalFb,
        $canonicalYt,
        'https://www.threads.net/@pje_sby',
        $canonicalLi,
    ], fn($u) => !empty($u) && filter_var($u, FILTER_VALIDATE_URL) && !str_contains($u, 'mardika')));
    $sameAsRaw        = \App\Models\Setting::get('seo_same_as_urls', '');
    $sameAsArr        = $officialSocials;
    if (!empty($sameAsRaw)) {
        $lines = explode("\n", $sameAsRaw);
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line) && filter_var($line, FILTER_VALIDATE_URL)) {
                if (str_contains($line, 'mardika') || str_contains($line, '100065040881949')) continue;
                if (str_contains($line, 'wa.me') || str_contains($line, 'whatsapp.com')) continue;
                if (str_contains($line, 'instagram.com')) continue; // Keep single canonical Instagram account
                if ($line !== $appUrl && $line !== $appUrl . '/' && !str_contains($line, 'maps.app.goo.gl') && !in_array($line, $sameAsArr)) {
                    $sameAsArr[] = $line;
                }
            }
        }
    }

    // Title & Description Fix (Homepage ideal: 55-60 chars)
    $rawTitle         = $cleanText($seoData['title'] ?? '');
    if (empty($rawTitle)) {
        $rawTitle = $isHomePage ? 'Panca Jaya Equipment | Distributor Alat Bengkel Otomotif Indonesia' : ($companyName . ($companyTagline ? ' | ' . $companyTagline : ''));
    }
    $siteTitle        = $rawTitle;

    $rawDesc          = $cleanText($seoData['description'] ?? '');
    if (empty($rawDesc)) {
        $rawDesc = $companyName . ' - Distributor alat bengkel otomotif terpercaya di Indonesia sejak 2004. Menyediakan car lift, tyre changer, wheel balancer, wheel alignment, nitrogen generator, parts & tools.';
    }
    $siteDescription  = $rawDesc;

    $rawCanonical     = $seoData['canonical'] ?? url()->current();
    $canonical        = preg_replace('#^https?://[^/]+#', $appUrl, $rawCanonical);
    $canonical        = rtrim($canonical, '/');
    if ($canonical === $appUrl . '' || empty($canonical)) {
        $canonical = $appUrl;
    }

    $logoPath         = \App\Models\Setting::get('logo');
    $logoUrl          = $logoPath ? $appUrl . '/storage/' . ltrim($logoPath, '/') : $appUrl . '/favicon.ico';

    $rawOg = $seoData['og_image'] ?? null;
    if (empty($rawOg) && isset($service)) {
        $rawOg = !empty($service->og_image)
            ? asset('storage/' . ltrim($service->og_image, '/'))
            : (!empty($service->image)
                ? asset('storage/' . ltrim($service->image, '/'))
                : $service->image_url);
    }
    // If controller fell back to square logo or empty, use landscape hero image for og:image
    $normalizedRawOg = $rawOg ? preg_replace('#^https?://[^/]+#', $appUrl, $rawOg) : null;
    if (empty($rawOg) || $normalizedRawOg === $logoUrl) {
        $defaultOgPath = \App\Models\Setting::get('og_image_default');
        if (!empty($defaultOgPath)) {
            $rawOg = $appUrl . '/storage/' . ltrim($defaultOgPath, '/');
        } else {
            $heroSlideImg = \App\Models\HeroSlide::active()->ordered()->value('image');
            $rawOg = !empty($heroSlideImg)
                ? $appUrl . '/storage/' . ltrim($heroSlideImg, '/')
                : $appUrl . '/images/hero-workshop-pje.jpg';
        }
    }

    $ogImage          = preg_match('#^https?://#', $rawOg)
                          ? preg_replace('#^https?://[^/]+#', $appUrl, $rawOg)
                          : $appUrl . '/' . ltrim($rawOg, '/');

    // Store FAQs (Only shown on Homepage & Contact page)
    $faqRaw = \App\Models\Setting::get('seo_faq_json');
    $faqItems = [];
    if (!empty($faqRaw)) {
        $faqItems = is_string($faqRaw) ? json_decode($faqRaw, true) : $faqRaw;
    }
    if (!is_array($faqItems) || count($faqItems) === 0) {
        $faqItems = [
            [
                'question' => 'Produk apa saja yang disediakan oleh Panca Jaya Equipment?',
                'answer'   => 'Panca Jaya Equipment menyediakan peralatan bengkel otomotif lengkap meliputi car lift (two post, four post, scissor lift), tyre changer, wheel balancer, wheel alignment (spooring), nitrogen generator, engine scanner, alat uji emisi, ATF changer, peralatan car wash, workshop tools, hingga suku cadang.',
                'show'     => '1'
            ],
            [
                'question' => 'Apakah Panca Jaya Equipment menyediakan layanan instalasi dan pelatihan?',
                'answer'   => 'Ya, kami memiliki tenaga teknis andal yang melayani pemasangan/instalasi peralatan bengkel, pelatihan operasional (training) untuk mekanik, perawatan berkala, perbaikan, serta penyediaan suku cadang.',
                'show'     => '1'
            ],
            [
                'question' => 'Apakah melayani pengiriman dan instalasi ke luar Surabaya?',
                'answer'   => 'Ya, berbasis di Surabaya, kami melayani pengadaan, pengiriman, serta instalasi peralatan bengkel untuk bengkel umum, dealer resmi ATPM, dan institusi pendidikan di seluruh Indonesia.',
                'show'     => '1'
            ],
            [
                'question' => 'Bagaimana cara berkonsultasi atau meminta penawaran harga?',
                'answer'   => 'Anda dapat menghubungi tim kami melalui WhatsApp di ' . $phoneIntl . ' atau melalui halaman kontak di website kami.',
                'show'     => '1'
            ]
        ];
    }
@endphp

<title>{{ $siteTitle }}</title>
<meta name="description" content="{{ $siteDescription }}">
@php
    $currentHost = request()->getHost();
    $isSubdomain = str_contains($currentHost, 'hvmdigital.id') || str_contains($currentHost, 'ngrok') || str_contains($currentHost, 'local');
    $defaultRobots = $isSubdomain ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $robotsDirective = $seoData['robots'] ?? $defaultRobots;
    if (request()->has('q')) {
        $robotsDirective = 'noindex, follow';
    }

    $computedOgAlt = $companyName . ' - ' . $companyTagline;
    if ($isArticleDetail && isset($article) && !empty($article->title)) {
        $computedOgAlt = $article->title;
    } elseif (isset($service) && !empty($service->name)) {
        $computedOgAlt = $service->name . ' - ' . $companyName;
    } elseif (!empty($seoData['title'])) {
        $computedOgAlt = $seoData['title'];
    }
@endphp
<meta name="robots" content="{{ $robotsDirective }}">
<link rel="canonical" href="{{ $canonical }}">

@php
    $gscVal       = trim((string) \App\Models\Setting::get('google_search_console', ''));
    $rawGa4Id     = trim((string) \App\Models\Setting::get('google_analytics_id', ''));
    $rawGtmId     = trim((string) \App\Models\Setting::get('google_tag_manager_id', ''));
    $rawGadsId    = trim((string) \App\Models\Setting::get('google_ads_id', ''));
    $rawGadsLbl   = trim((string) \App\Models\Setting::get('google_ads_conversion_label', ''));
    $rawPixelId   = trim((string) \App\Models\Setting::get('meta_pixel_id', ''));

    $ga4Id        = preg_match('/^G-[A-Z0-9-]+$/i', $rawGa4Id) ? strtoupper($rawGa4Id) : '';
    $gtmId        = preg_match('/^GTM-[A-Z0-9]+$/i', $rawGtmId) ? strtoupper($rawGtmId) : '';
    $gadsId       = preg_match('/^AW-[0-9]+$/i', $rawGadsId) ? strtoupper($rawGadsId) : '';
    $gadsLabel    = preg_replace('/[^A-Za-z0-9_-]/', '', $rawGadsLbl);
    $metaPixelId  = preg_match('/^[0-9]{10,20}$/', $rawPixelId) ? $rawPixelId : '';
    $customHead   = (string) \App\Models\Setting::get('head_scripts', '');

    $loadGa4      = $ga4Id !== '' && !str_contains(strtoupper($customHead), $ga4Id);
    $loadGads     = $gadsId !== '' && !str_contains(strtoupper($customHead), $gadsId);
    $primaryGtag  = $loadGa4 ? $ga4Id : ($loadGads ? $gadsId : '');
    $loadPixel    = $metaPixelId !== '' && !str_contains($customHead, $metaPixelId);
@endphp
@if($gscVal !== '')
    @if(str_contains($gscVal, '<meta'))
        {!! $gscVal !!}
    @else
        <meta name="google-site-verification" content="{{ $gscVal }}">
    @endif
@endif
@if($gtmId !== '')
    {{-- Google Tag Manager --}}
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','{{ e($gtmId) }}');</script>
@endif
@if($primaryGtag !== '')
    {{-- Unified Google Tag (GA4 + Google Ads without duplicate gtag.js) --}}
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($primaryGtag) }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      @if($loadGa4)
      gtag('config', '{{ e($ga4Id) }}');
      @endif
      @if($loadGads)
      gtag('config', '{{ e($gadsId) }}');
      @endif
    </script>
@endif
@if($loadPixel)
    {{-- Meta Pixel --}}
    <script>
      !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
      n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
      document,'script','https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '{{ e($metaPixelId) }}');
      fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id={{ e($metaPixelId) }}&ev=PageView&noscript=1"/></noscript>
@endif
<script>
  window.__pjTrackConversion = function(eventName, details) {
    try {
      var info = details || {};
      if (typeof window.fbq === 'function') {
        if (eventName === 'lead') window.fbq('track', 'Lead', info);
        else if (eventName === 'view_content') window.fbq('track', 'ViewContent', info);
      }
      if (typeof window.gtag === 'function') {
        if (eventName === 'lead') {
          @if($gadsId !== '' && $gadsLabel !== '')
          window.gtag('event', 'conversion', { 'send_to': '{{ e($gadsId) }}/{{ e($gadsLabel) }}' });
          @endif
          @if($ga4Id !== '')
          window.gtag('event', 'generate_lead', info);
          @endif
        } else if (eventName === 'view_content' && '{{ e($ga4Id) }}' !== '') {
          window.gtag('event', 'view_item', info);
        }
      }
    } catch (e) {}
  };
</script>

{{-- Open Graph --}}
<meta property="og:type"         content="{{ $seoData['og_type'] ?? 'website' }}">
<meta property="og:title"        content="{{ $siteTitle }}">
<meta property="og:description"  content="{{ $siteDescription }}">
<meta property="og:image"            content="{{ $ogImage }}">
<meta property="og:image:secure_url" content="{{ $ogImage }}">
<meta property="og:image:width"      content="1200">
<meta property="og:image:height"     content="630">
<meta property="og:image:alt"        content="{{ $computedOgAlt }}">
<meta property="og:url"              content="{{ $canonical }}">
<meta name="application-name"  content="{{ $companyName }}">
<meta property="og:site_name"        content="{{ $companyName }}">
<meta property="og:locale"           content="id_ID">
@if(!empty($seoData['article_published']))
<meta property="article:published_time" content="{{ $seoData['article_published'] }}">
@endif
@if(!empty($seoData['article_modified']))
<meta property="article:modified_time"  content="{{ $seoData['article_modified'] }}">
@endif
@if(!empty($seoData['article_section']))
<meta property="article:section"        content="{{ $seoData['article_section'] }}">
@endif
@if(!empty($seoData['article_tags']) && is_array($seoData['article_tags']))
@foreach($seoData['article_tags'] as $aTag)
<meta property="article:tag"            content="{{ $cleanText($aTag) }}">
@endforeach
@endif

{{-- Twitter Card --}}
<meta name="twitter:card"            content="summary_large_image">
<meta name="twitter:title"           content="{{ $siteTitle }}">
<meta name="twitter:description"     content="{{ $siteDescription }}">
<meta name="twitter:image"           content="{{ $ogImage }}">
<meta name="twitter:image:alt"       content="{{ $computedOgAlt }}">

{{-- ═════════════════════════════════════════════════════════════════════════════
     CONNECTED @GRAPH SCHEMA.ORG (SEO, AEO & GEO ENTITY GRAPH)
═════════════════════════════════════════════════════════════════════════════ --}}
@php
$graph = [];

// 1. WebSite Entity (Google Site Name signal)
$graph[] = [
    '@type'         => 'WebSite',
    '@id'           => $appUrl . '/#website',
    'url'           => rtrim($appUrl, '/') . '/',
    'name'          => $companyName,
    'alternateName' => ['PJE', parse_url($appUrl, PHP_URL_HOST) ?: 'pancajayaequipment.com'],
    'description'   => $companyTagline,
    'publisher'     => ['@id' => $appUrl . '/#organization']
];

// 2. WebPage Entity
$webPageId = $canonical . '#webpage';
$webPageEntity = [
    '@type'       => 'WebPage',
    '@id'         => $webPageId,
    'url'         => $canonical,
    'name'        => $siteTitle,
    'isPartOf'    => ['@id' => $appUrl . '/#website'],
    'about'       => ['@id' => $appUrl . '/#organization'],
    'description' => $siteDescription,
    'inLanguage'  => 'id-ID'
];

if (!empty($breadcrumbData)) {
    $webPageEntity['breadcrumb'] = ['@id' => $canonical . '#breadcrumb'];
}

if ($isArticleDetail && isset($article)) {
    $webPageEntity['mainEntity']   = ['@id' => $canonical . '#article'];
    $webPageEntity['reviewedBy']   = ['@id' => $appUrl . '/#organization'];
    $webPageEntity['lastReviewed'] = \Carbon\Carbon::parse($article->updated_at ?? $article->published_at)->copy()->timezone('Asia/Jakarta')->toIso8601String();
    $articleFaqsCheck = array_filter($article->faqs ?? [], fn($f) => !empty($f['q']) && !empty($f['a']));
    if (!empty($articleFaqsCheck)) {
        $webPageEntity['hasPart'] = [['@id' => $canonical . '#faq']];
    }
} elseif (isset($service) && ($service instanceof \App\Models\Service)) {
    $webPageEntity['mainEntity'] = ['@id' => $canonical . '#product'];
    $webPageEntity['hasPart'] = [['@id' => $canonical . '#faq']];
}

$graph[] = $webPageEntity;

// 3. Organization / LocalBusiness (Unified Canonical Entity on ALL pages)
$bizTypeRaw = \App\Models\Setting::get('seo_business_type');
$bizTypes = ['LocalBusiness', 'ProfessionalService', 'GeneralContractor'];
if (!empty($bizTypeRaw)) {
    if (str_starts_with(trim($bizTypeRaw), '[')) {
        $parsed = json_decode($bizTypeRaw, true);
        if (is_array($parsed) && count($parsed) > 0) {
            $filtered = array_values(array_filter($parsed, fn($t) => !in_array($t, ['HomeGoodsStore', 'Store', 'Electrician'])));
            if (!empty($filtered)) {
                $bizTypes = $filtered;
            }
        }
    } elseif (!in_array(trim($bizTypeRaw), ['HomeGoodsStore', 'Store', 'Electrician'])) {
        $bizTypes = trim($bizTypeRaw);
    }
}

$localBusinessEntity = [
    '@type'         => $bizTypes,
    '@id'           => $appUrl . '/#organization',
    'name'          => $companyName,
    'legalName'     => $companyLegalName,
    'alternateName' => $companyName,
    'description'   => $companyTagline,
    'url'           => $appUrl,
    'logo'          => [
        '@type' => 'ImageObject',
        '@id'   => $appUrl . '/#logo',
        'url'   => $logoUrl
    ],
    'image'         => [
        '@type' => 'ImageObject',
        '@id'   => $appUrl . '/#org-image',
        'url'   => $ogImage
    ],
    'telephone'     => $phoneIntl,
    'email'         => $companyEmail,
    'priceRange'    => $priceRange,
    'slogan'        => $seoSlogan,
    'foundingDate'  => $foundingDate,
    'knowsAbout'    => $knowsAboutArr,
    'areaServed'    => $areaServedEntities,
    'sameAs'        => $sameAsArr,
    'hasMap'        => $hasMapUrl,
    'address'       => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => $addressStreet,
        'addressLocality' => $addressCity,
        'addressRegion'   => $addressProvince,
        'postalCode'      => $addressPostal,
        'addressCountry'  => 'ID'
    ]
];

if ($hasValidGeo) {
    $localBusinessEntity['geo'] = [
        '@type'     => 'GeoCoordinates',
        'latitude'  => (float) $geoLat,
        'longitude' => (float) $geoLng
    ];
}

$openingDaysRaw = \App\Models\Setting::get('seo_opening_days', 'Monday,Tuesday,Wednesday,Thursday,Friday');
$openingDays = array_values(array_filter(
    array_map('trim', explode(',', $openingDaysRaw)),
    fn($d) => $d !== '' && !in_array(strtolower($d), ['saturday', 'sunday'], true)
));
if (empty($openingDays)) {
    $openingDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
}
$localBusinessEntity['openingHoursSpecification'] = [
    [
        '@type'     => 'OpeningHoursSpecification',
        'dayOfWeek' => $openingDays,
        'opens'     => \App\Models\Setting::get('seo_opening_time', '08:00') ?: '08:00',
        'closes'    => \App\Models\Setting::get('seo_closing_time', '17:00') ?: '17:00',
    ],
    [
        '@type'     => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Saturday'],
        'opens'     => '08:00',
        'closes'    => '15:00',
    ],
];

$localBusinessEntity['contactPoint'] = [
    [
        '@type'             => 'ContactPoint',
        'contactType'       => 'customer service',
        'telephone'         => $phoneIntl,
        'availableLanguage' => ['Indonesian', 'English']
    ]
];

if (!empty($founderName) && strtolower($founderName) !== strtolower($companyName)) {
    $localBusinessEntity['founder'] = [
        '@type' => 'Person',
        'name'  => $founderName
    ];
}

// AggregateRating ONLY on Homepage IF valid numeric values exist
if ($isHomePage) {
    $ratingVal   = \App\Models\Setting::get('seo_rating_value');
    $ratingCount = \App\Models\Setting::get('seo_rating_count');
    if (!empty($ratingVal) && !empty($ratingCount) && is_numeric($ratingVal) && is_numeric($ratingCount) && (float)$ratingVal > 0 && (int)$ratingCount > 0) {
        $localBusinessEntity['aggregateRating'] = [
            '@type'       => 'AggregateRating',
            'ratingValue' => (float) $ratingVal,
            'reviewCount' => (int) $ratingCount
        ];
    }
}

$graph[] = $localBusinessEntity;

// 4. Article Entity (Uniformly in Graph with E-E-A-T Author)
if ($isArticleDetail && isset($article)) {
    $artImgUrl = !empty($article->image) ? $appUrl . '/storage/' . ltrim($article->image, '/') : $ogImage;
    $pubDate   = ($article->published_at ? \Carbon\Carbon::parse($article->published_at) : \Carbon\Carbon::parse($article->created_at))
        ->copy()->timezone('Asia/Jakarta')->toIso8601String();
    $modDate   = \Carbon\Carbon::parse($article->updated_at)
        ->copy()->timezone('Asia/Jakarta')->toIso8601String();
    $authorName = $cleanText($article->author ?? 'Tim Teknis ' . $companyName);
    $isTeamAuthor = str_starts_with(strtolower($authorName), 'tim ');

    $articleAuthor = $isTeamAuthor
        ? [
            '@type' => 'Organization',
            '@id'   => $appUrl . '/#organization',
            'name'  => $authorName,
            'url'   => route('about') . '#tim-teknis',
        ]
        : [
            '@type'    => 'Person',
            '@id'      => route('about') . '#' . \Illuminate\Support\Str::slug($authorName),
            'name'     => $authorName,
            'jobTitle' => 'Spesialis Peralatan Bengkel Otomotif & Hidrolik',
            'url'      => route('about') . '#' . \Illuminate\Support\Str::slug($authorName),
            'worksFor' => ['@id' => $appUrl . '/#organization'],
        ];

    $articleEntity = [
        '@type'            => 'Article',
        '@id'              => $canonical . '#article',
        'isPartOf'         => ['@id' => $webPageId],
        'mainEntityOfPage' => ['@id' => $webPageId],
        'headline'         => $cleanText($article->title),
        'description'      => $cleanText($article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content ?? ''), 160)),
        'inLanguage'       => 'id-ID',
        'datePublished'    => $pubDate,
        'dateModified'     => $modDate,
        'wordCount'        => str_word_count(strip_tags($article->content ?? '')),
        'image'            => [
            '@type'  => 'ImageObject',
            'url'    => $artImgUrl,
            'width'  => 1200,
            'height' => 630,
        ],
        'author'           => $articleAuthor,
        'publisher'        => [
            '@id' => $appUrl . '/#organization'
        ]
    ];

    if (!empty($article->category)) {
        $articleEntity['articleSection'] = $cleanText($article->category);
        $articleEntity['about'] = ['@type' => 'Thing', 'name' => $cleanText($article->category)];
    }

    if (!empty($article->tags) && is_array($article->tags)) {
        $articleEntity['keywords'] = implode(', ', array_map($cleanText, $article->tags));
    }

    if (isset($relatedServices) && $relatedServices->count() > 0) {
        $articleEntity['mentions'] = $relatedServices->map(fn($rs) => [
            '@type' => 'Product',
            '@id'   => route('products.show', $rs->slug) . '#product',
            'name'  => $cleanText($rs->name),
            'url'   => route('products.show', $rs->slug),
        ])->values()->all();
    }

    $graph[] = $articleEntity;

    // Article FAQs into graph
    $articleFaqs = $article->faqs ?? [];
    $validArticleFaqs = array_filter($articleFaqs, fn($f) => !empty($f['q']) && !empty($f['a']));
    if (!empty($validArticleFaqs)) {
        $faqEntities = [];
        foreach ($validArticleFaqs as $f) {
            $faqEntities[] = [
                '@type'          => 'Question',
                'name'           => $cleanText($f['q']),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $cleanText($f['a'])
                ]
            ];
        }
        if (count($faqEntities) > 0) {
            $graph[] = [
                '@type'      => 'FAQPage',
                '@id'        => $canonical . '#faq',
                'mainEntity' => $faqEntities
            ];
        }
    }
}

// 5. FAQPage schema on Homepage & Contact page
if ($isHomePage || $isContactPage) {
    $faqEntities = [];
    foreach ($faqItems as $item) {
        if (!is_array($item)) continue;
        $shouldShow = ($item['show'] ?? '1');
        if ($shouldShow == '1' || $shouldShow === 'on' || $shouldShow === true) {
            $qText = $cleanText($item['question'] ?? ($item['q'] ?? ($item['name'] ?? '')));
            $aText = $cleanText($item['answer'] ?? ($item['a'] ?? ($item['acceptedAnswer'] ?? '')));
            if (!empty($qText) && !empty($aText)) {
                $faqEntities[] = [
                    '@type'          => 'Question',
                    'name'           => $qText,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => $aText
                    ]
                ];
            }
        }
    }
    if (count($faqEntities) > 0) {
        $graph[] = [
            '@type'      => 'FAQPage',
            '@id'        => $appUrl . '/#faq',
            'mainEntity' => $faqEntities
        ];
    }
}

// 6. Merge Custom/Page Schema if provided (e.g. Service schema from ServiceController)
if (!empty($schemaData)) {
    $decoded = is_string($schemaData) ? json_decode($schemaData, true) : (is_array($schemaData) ? $schemaData : null);
    if ($decoded) {
        $itemsToMerge = [];
        if (isset($decoded['@graph']) && is_array($decoded['@graph'])) {
            $itemsToMerge = $decoded['@graph'];
        } elseif (isset($decoded['@type'])) {
            $itemsToMerge = [$decoded];
        } elseif (is_array($decoded) && isset($decoded[0])) {
            $itemsToMerge = $decoded;
        }
        foreach ($itemsToMerge as $item) {
            if (!is_array($item)) continue;
            unset($item['@context']);
            $itemType = $item['@type'] ?? '';
            $itemId   = $item['@id'] ?? '';
            // Skip duplicate Organization or WebSite definitions
            if (in_array($itemType, ['Organization', 'LocalBusiness', 'WebSite', 'BreadcrumbList']) && str_contains($itemId, '#organization')) {
                continue;
            }
            if ($itemType === 'Service') {
                $item['provider'] = ['@id' => $appUrl . '/#organization'];
            }
            $graph[] = $item;
        }
    }
}

// 7. BreadcrumbList directly in Graph
if (!empty($breadcrumbData)) {
    $bcItems = [];
    foreach ($breadcrumbData as $idx => $crumb) {
        $cName = $cleanText($crumb['name'] ?? '');
        $cUrl  = preg_replace('#^https?://[^/]+#', $appUrl, $crumb['url'] ?? '');
        if (!empty($cName) && !empty($cUrl)) {
            $bcItems[] = [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'name'     => $cName,
                'item'     => $cUrl,
            ];
        }
    }
    if (count($bcItems) > 0) {
        $graph[] = [
            '@type'           => 'BreadcrumbList',
            '@id'             => $canonical . '#breadcrumb',
            'itemListElement' => $bcItems,
        ];
    }
}

$fullGraphJson = json_encode([
    '@context' => 'https://schema.org',
    '@graph'   => $graph
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp

{{-- Single Unified JSON-LD Schema Script on Entire Page --}}
<script type="application/ld+json">
{!! $fullGraphJson !!}
</script>
