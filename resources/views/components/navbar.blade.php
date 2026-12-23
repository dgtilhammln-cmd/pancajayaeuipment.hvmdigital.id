@php
    $logo = \App\Models\Setting::get('logo');
    $companyName = \App\Models\Setting::get('company_name', config('app.name'));
    $companyTagline = \App\Models\Setting::get('company_tagline', '');
    $headerAccent = \App\Models\Setting::get('header_accent_color', '#0F172A');
    $headerHover = \App\Models\Setting::get('header_cta_hover_color', '#1E293B');
    $headerCtaText = \App\Models\Setting::get('header_cta_text', 'Hubungi Kami');
    $headerCtaUrl = \App\Models\Setting::get('header_cta_url', route('contact'));
    $headerCtaShow = \App\Models\Setting::get('header_cta_show', '1');
    $headerCtaType = \App\Models\Setting::get('header_cta_type', 'wa');
    $waNav = \App\Models\WaSetting::primary();

    $headerModel = \App\Models\Setting::get('header_model', 'model_1');
    $rawTopbarEmail = \App\Models\Setting::get('header_topbar_email') ?: (\App\Models\Setting::get('company_email') ?: 'info@pancajayaequipment.com');
    $topbarEmail = str_ireplace('pancajayaequipment.hvmdigital.id', 'pancajayaequipment.com', $rawTopbarEmail);
    $topbarAddress = \App\Models\Setting::get('header_topbar_address') ?: (\App\Models\Setting::get('company_address') ?: 'Jl. Ambengan 1P-Q, Surabaya.');
    $topbarSocial = \App\Models\Setting::get('header_topbar_social_text', 'Follow us:');
    $model2SearchShow = \App\Models\Setting::get('header_model2_search_show', '1');

    // Centralized Active Social Media (Max 4 items from admin/settings)
    $candidateSocials = [
        [
            'key' => 'wa',
            'show' => (\App\Models\Setting::get('social_show_wa', '1')) === '1',
            'url' => \App\Models\Setting::get('social_wa') ?: ($waNav?->nomor_wa ?? \App\Models\Setting::get('company_whatsapp', '6282134000565')),
            'type' => 'wa',
            'title' => 'WhatsApp',
        ],
        [
            'key' => 'instagram',
            'show' => (\App\Models\Setting::get('social_show_instagram', '1')) === '1',
            'url' => \App\Models\Setting::get('social_instagram') ?: (\App\Models\Setting::get('instagram') ?: \App\Models\Setting::get('footer_social_ig', 'https://instagram.com/pje_sby')),
            'type' => 'instagram',
            'title' => 'Instagram',
        ],
        [
            'key' => 'tiktok',
            'show' => (\App\Models\Setting::get('social_show_tiktok', '1')) === '1',
            'url' => \App\Models\Setting::get('social_tiktok') ?: (\App\Models\Setting::get('tiktok') ?: \App\Models\Setting::get('footer_social_tiktok', 'https://tiktok.com/@pancajayaequipment')),
            'type' => 'tiktok',
            'title' => 'TikTok',
        ],
        [
            'key' => 'facebook',
            'show' => (\App\Models\Setting::get('social_show_facebook', '1')) === '1',
            'url' => \App\Models\Setting::get('social_facebook') ?: (\App\Models\Setting::get('facebook') ?: \App\Models\Setting::get('footer_social_fb', 'https://www.facebook.com/profile.php?id=100065040881949')),
            'type' => 'facebook',
            'title' => 'Facebook',
        ],
        [
            'key' => 'linkedin',
            'show' => (\App\Models\Setting::get('social_show_linkedin', '0')) === '1',
            'url' => \App\Models\Setting::get('social_linkedin') ?: \App\Models\Setting::get('linkedin', ''),
            'type' => 'linkedin',
            'title' => 'LinkedIn',
        ],
        [
            'key' => 'youtube',
            'show' => (\App\Models\Setting::get('social_show_youtube', '0')) === '1',
            'url' => \App\Models\Setting::get('social_youtube') ?: \App\Models\Setting::get('youtube', ''),
            'type' => 'youtube',
            'title' => 'YouTube',
        ],
        [
            'key' => 'twitter',
            'show' => (\App\Models\Setting::get('social_show_twitter', '0')) === '1',
            'url' => \App\Models\Setting::get('social_twitter') ?: \App\Models\Setting::get('twitter', ''),
            'type' => 'twitter',
            'title' => 'X (Twitter)',
        ],
    ];

    $activeSosmedList = [];
    foreach ($candidateSocials as $soc) {
        if ($soc['show'] && !empty(trim($soc['url'] ?? ''))) {
            $formattedUrl = $soc['url'];
            if ($soc['type'] === 'wa') {
                if (!str_starts_with($formattedUrl, 'http')) {
                    $cWa = preg_replace('/[^0-9]/', '', $formattedUrl);
                    if (str_starts_with($cWa, '0')) {
                        $cWa = '62' . substr($cWa, 1);
                    }
                    $formattedUrl = 'https://wa.me/' . $cWa;
                }
            }
            $soc['href'] = $formattedUrl;
            $activeSosmedList[] = $soc;
            if (count($activeSosmedList) >= 4) {
                break;
            }
        }
    }

    $rawHeaderMenus = \App\Models\Setting::get('header_menus');
    $defaultNavs = [
        ['label' => 'Beranda', 'url' => route('home'), 'show' => '1'],
        ['label' => 'Tentang', 'url' => route('about'), 'show' => '1'],
        ['label' => 'Produk', 'url' => route('products'), 'show' => '1'],
        [
            'label' => 'Tools',
            'url' => '#',
            'show' => '1',
            'children' => [
                ['label' => 'Konsultan Produk', 'url' => route('workshop.consultant')],
                ['label' => '3D Showroom', 'url' => route('showroom.3d')],
            ],
        ],
        ['label' => 'Galeri', 'url' => route('gallery'), 'show' => '1'],
        ['label' => 'Equipment', 'url' => route('equipment'), 'show' => '1'],
        ['label' => 'Artikel', 'url' => route('articles'), 'show' => '1'],
        ['label' => 'Kontak', 'url' => route('contact'), 'show' => '1'],
    ];

    if (!empty($rawHeaderMenus)) {
        $headerMenus = is_string($rawHeaderMenus) ? json_decode($rawHeaderMenus, true) : $rawHeaderMenus;
        if (!is_array($headerMenus) || count($headerMenus) === 0) {
            $headerMenus = $defaultNavs;
        }
    } else {
        $headerMenus = $defaultNavs;
    }

    // Normalize any "Layanan" or "Katalog" label from DB to "Produk"
    foreach ($headerMenus as &$navItem) {
        $lblLower = strtolower($navItem['label'] ?? '');
        if ($lblLower === 'layanan' || $lblLower === 'katalog' || str_contains($lblLower, 'layanan')) {
            $navItem['label'] = 'Produk';
        }
    }
    unset($navItem);

    // Ensure Tentang (About) is present in header menus
    $hasAboutMenu = false;
    foreach ($headerMenus as $m) {
        if (str_contains(strtolower($m['url'] ?? ''), 'about') || str_contains(strtolower($m['label'] ?? ''), 'tentang')) {
            $hasAboutMenu = true;
            break;
        }
    }
    if (!$hasAboutMenu) {
        $insertedAbout = false;
        $updatedNavList = [];
        foreach ($headerMenus as $m) {
            $updatedNavList[] = $m;
            if (str_contains(strtolower($m['url'] ?? ''), 'home') || strtolower($m['label'] ?? '') === 'beranda') {
                $updatedNavList[] = ['label' => 'Tentang', 'url' => route('about'), 'show' => '1'];
                $insertedAbout = true;
            }
        }
        if (!$insertedAbout) {
            array_unshift($updatedNavList, ['label' => 'Tentang', 'url' => route('about'), 'show' => '1']);
        }
        $headerMenus = $updatedNavList;
    }

    // Ensure Equipment is present in header menus
    $hasEquipmentMenu = false;
    foreach ($headerMenus as $m) {
        if (str_contains(strtolower($m['url'] ?? ''), 'equipment') || strtolower($m['label'] ?? '') === 'equipment') {
            $hasEquipmentMenu = true;
            break;
        }
    }
    if (!$hasEquipmentMenu) {
        $insertedEq = false;
        $updatedNavList = [];
        foreach ($headerMenus as $m) {
            $updatedNavList[] = $m;
            if (str_contains(strtolower($m['url'] ?? ''), 'gallery') || strtolower($m['label'] ?? '') === 'galeri') {
                $updatedNavList[] = ['label' => 'Equipment', 'url' => route('equipment'), 'show' => '1'];
                $insertedEq = true;
            }
        }
        if (!$insertedEq) {
            $updatedNavList[] = ['label' => 'Equipment', 'url' => route('equipment'), 'show' => '1'];
        }
        $headerMenus = $updatedNavList;
    }

    // Ensure Tools dropdown (Konsultan Produk + 3D Showroom) replaces Konsultan Bengkel right after Produk
    $toolsChildren = [
        ['label' => 'Konsultan Produk', 'url' => route('workshop.consultant')],
        ['label' => '3D Showroom', 'url' => route('showroom.3d')],
    ];
    $hasToolsMenu = false;
    foreach ($headerMenus as &$mItem) {
        $mLbl = strtolower(trim((string) ($mItem['label'] ?? '')));
        $mUrl = strtolower(trim((string) ($mItem['url'] ?? '')));
        if ($mLbl === 'tools' || str_contains($mLbl, 'konsultan') || str_contains($mUrl, 'konsultan-bengkel') || str_contains($mUrl, '3d-showroom')) {
            $mItem['label'] = 'Tools';
            $mItem['url'] = '#';
            $mItem['show'] = $mItem['show'] ?? '1';
            $mItem['children'] = $toolsChildren;
            $hasToolsMenu = true;
            break;
        }
    }
    unset($mItem);

    if (!$hasToolsMenu) {
        $insertedTools = false;
        $updatedNavList = [];
        foreach ($headerMenus as $m) {
            $updatedNavList[] = $m;
            if (strtolower($m['label'] ?? '') === 'produk' || str_contains(strtolower($m['url'] ?? ''), 'product')) {
                $updatedNavList[] = [
                    'label' => 'Tools',
                    'url' => '#',
                    'show' => '1',
                    'children' => $toolsChildren,
                ];
                $insertedTools = true;
            }
        }
        if (!$insertedTools) {
            $updatedNavList[] = [
                'label' => 'Tools',
                'url' => '#',
                'show' => '1',
                'children' => $toolsChildren,
            ];
        }
        $headerMenus = $updatedNavList;
    }

    $currentUrl = url()->current();

    $resolveNavUrl = function (?string $rawUrl): string {
        $u = trim((string) $rawUrl);
        if ($u === '' || $u === '#') {
            return '#';
        }
        if (str_starts_with($u, 'http://') || str_starts_with($u, 'https://') || str_starts_with($u, '/') || str_starts_with($u, '#')) {
            return $u;
        }
        if (\Illuminate\Support\Facades\Route::has($u)) {
            return route($u);
        }
        return '/' . ltrim($u, '/');
    };
@endphp

@if($headerModel === 'model_2')
    {{-- ══════════════════════════════════════════════════
    HEADER MODEL 2: CORPORATE TOPBAR + NAVBAR (IMAGE 1)
    ══════════════════════════════════════════════════ --}}
    <style>
        .corp-header-wrapper {
            width: 100%;
            position: relative;
            z-index: 9990;
            font-family: 'Montserrat', sans-serif;
            background: #ffffff;
        }

        /* ── Top Bar ── */
        .corp-topbar {
            background: #111111;
            color: #cbd5e1;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 0.78rem;
        }

        .corp-topbar-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0.55rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .corp-topbar-left {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            flex-wrap: wrap;
        }

        .corp-topbar-item {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: #e2e8f0;
            text-decoration: none;
            transition: color 0.2s;
        }

        .corp-topbar-item:hover {
            color: #ffffff;
        }

        .corp-topbar-divider {
            color: rgba(255, 255, 255, 0.25);
            font-weight: 300;
        }

        .corp-topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .corp-topbar-social-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.75rem;
            font-weight: 500;
        }

        .corp-social-list {
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .corp-social-circle {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            text-decoration: none;
            transition: all 0.2s;
        }

        .corp-social-circle:hover {
            border-color: #0084ff;
            background: #0084ff;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* ── Main Nav Bar ── */
        .corp-main-nav {
            background: #ffffff;
            border-bottom: 1px solid #E2E8F0;
            position: relative;
            z-index: 990;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            transition: all 0.25s ease;
        }

        .corp-main-nav.is-sticky {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            z-index: 9999 !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08) !important;
            animation: corpNavSlideDown 0.25s ease-out;
        }

        @keyframes corpNavSlideDown {
            from {
                transform: translateY(-100%);
            }

            to {
                transform: translateY(0);
            }
        }

        .corp-main-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 74px;
        }

        .corp-nav-left {
            display: flex;
            align-items: center;
            height: 100%;
        }

        .corp-logo-wrap {
            display: flex;
            align-items: center;
            text-decoration: none;
            flex-shrink: 0;
        }

        .corp-logo-img {
            height: 42px;
            max-width: 160px;
            object-fit: contain;
        }

        .corp-logo-text {
            font-size: 1.15rem;
            font-weight: 900;
            color: #0F172A;
            letter-spacing: -0.02em;
        }

        .corp-logo-divider {
            width: 1.5px;
            height: 34px;
            background: #E2E8F0;
            margin: 0 1.5rem;
        }

        .corp-nav-menu {
            display: flex;
            align-items: center;
            gap: 1.75rem;
            height: 100%;
        }

        .corp-nav-link {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            position: relative;
            height: 100%;
            display: flex;
            align-items: center;
            padding: 0 0.2rem;
            transition: color 0.2s;
            white-space: nowrap;
        }

        .corp-nav-link:hover {
            color: #0084ff;
        }

        .corp-nav-link.active {
            color: #0084ff;
            font-weight: 700;
        }

        .corp-nav-link.active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
            background: #0084ff;
        }

        /* ── Corporate Dropdown Submenu (Desktop) ── */
        .corp-nav-item {
            position: relative;
            height: 100%;
            display: flex;
            align-items: center;
        }

        .corp-nav-item.has-dropdown.active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
            background: #0084ff;
        }

        .corp-nav-item.has-dropdown .corp-nav-link.active::before {
            display: none;
        }

        .corp-nav-chevron-btn {
            background: transparent;
            border: none;
            padding: 0.35rem 0.2rem 0.35rem 0.25rem;
            color: inherit;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.2s;
        }

        .corp-nav-item.has-dropdown:hover .corp-nav-chevron-btn,
        .corp-nav-item.has-dropdown.is-open .corp-nav-chevron-btn,
        .corp-nav-item.has-dropdown.active .corp-nav-chevron-btn {
            color: #0084ff;
        }

        .corp-nav-chevron {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            flex-shrink: 0;
        }

        .corp-nav-item.has-dropdown.is-open .corp-nav-chevron {
            transform: rotate(180deg);
        }

        @media (hover: hover) {
            .corp-nav-item.has-dropdown:hover .corp-nav-chevron {
                transform: rotate(180deg);
            }

            .corp-nav-item.has-dropdown:hover > .corp-nav-link {
                color: #0084ff;
            }

            .corp-nav-item.has-dropdown:hover > .corp-dropdown-menu {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
                pointer-events: auto;
            }
        }

        .corp-dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 260px;
            max-width: 340px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-top: 3px solid #0084ff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.14);
            padding: 0.45rem 0;
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(10px);
            transition: opacity 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        visibility 0.24s;
        }

        .corp-nav-item.has-dropdown.is-open > .corp-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .corp-dropdown-link {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.65rem 1.15rem;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.83rem;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
            line-height: 1.35;
        }

        .corp-dropdown-link:hover,
        .corp-dropdown-link.active {
            background: #FEF2F2;
            color: #0084ff;
            border-left-color: #0084ff;
            padding-left: 1.35rem;
        }

        .corp-dropdown-dot {
            width: 5px;
            height: 5px;
            background: #CBD5E1;
            border-radius: 50%;
            flex-shrink: 0;
            transition: background 0.2s;
        }

        .corp-dropdown-link:hover .corp-dropdown-dot,
        .corp-dropdown-link.active .corp-dropdown-dot {
            background: #0084ff;
        }

        /* ── Mobile Drawer Accordion ── */
        .corp-mob-group {
            border-bottom: 1px solid #F1F5F9;
        }

        .corp-mob-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .corp-mob-link {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: #1E293B;
            text-decoration: none;
            padding: 0.55rem 0;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .corp-mob-link.active {
            color: #0084ff;
        }

        .corp-mob-toggle {
            width: 38px;
            height: 38px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            color: #334155;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.22s ease;
        }

        .corp-mob-toggle svg {
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .corp-mob-group.is-open .corp-mob-toggle {
            background: #FEF2F2;
            border-color: #FECACA;
            color: #0084ff;
        }

        .corp-mob-group.is-open .corp-mob-toggle svg {
            transform: rotate(180deg);
        }

        .corp-mob-submenu {
            max-height: 0;
            overflow: hidden;
            opacity: 0;
            transition: max-height 0.32s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.24s ease;
        }

        .corp-mob-group.is-open .corp-mob-submenu {
            opacity: 1;
        }

        .corp-mob-sub-inner {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            padding: 0.15rem 0 0.7rem 0.85rem;
            margin: 0.1rem 0 0.35rem 0.25rem;
            border-left: 2px solid #E2E8F0;
        }

        .corp-mob-sublink {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            padding: 0.45rem 0.6rem;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.2s, background 0.2s;
        }

        .corp-mob-sublink:hover,
        .corp-mob-sublink.active {
            color: #0084ff;
            background: #FEF2F2;
        }

        .corp-nav-right {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .corp-search-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .corp-search-btn:hover {
            background: #F1F5F9;
            color: #0F172A;
            border-color: #CBD5E1;
        }

        .corp-cta-btn {
            background: #0084ff;
            color: #ffffff !important;
            padding: 0.65rem 1.4rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            box-shadow: 0 4px 14px rgba(0, 132, 255, 0.28);
            transition: all 0.25s ease;
            white-space: nowrap;
        }

        .corp-cta-btn:hover {
            background: #0084ff;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(0, 132, 255, 0.42);
        }

        .corp-hamburger-btn {
            display: none;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            color: #0F172A;
            cursor: pointer;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 50;
            pointer-events: auto;
            touch-action: manipulation;
            user-select: none;
            -webkit-user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        .corp-hamburger-btn:active {
            background: #E2E8F0;
        }

        #corp-mobile-drawer {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            z-index: 999999 !important;
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
            transform: translateX(100%);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            box-sizing: border-box;
            overflow-y: auto;
            pointer-events: none;
            visibility: hidden;
        }

        #corp-mobile-drawer.open {
            transform: translateX(0) !important;
            pointer-events: auto !important;
            visibility: visible !important;
        }

        #corp-mobile-drawer .corp-cta-btn {
            display: inline-flex !important;
        }

        /* ── Search Popup Bar ── */
        .corp-search-bar-wrap {
            display: none;
            background: #F8FAFC;
            border-bottom: 1px solid #E2E8F0;
            padding: 0.75rem 1.5rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }

        .corp-search-bar-wrap.open {
            display: block;
        }

        .corp-search-inner {
            max-width: 600px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .corp-search-input {
            flex: 1;
            padding: 0.6rem 1rem;
            border: 1.5px solid #CBD5E1;
            border-radius: 6px;
            font-size: 0.88rem;
            font-family: 'Montserrat', sans-serif;
            outline: none;
        }

        .corp-search-input:focus {
            border-color: #0084ff;
        }

        .corp-search-submit {
            background: #0084ff;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 0.6rem 1.25rem;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
        }

        /* ── Mobile Responsive ── */
        @media (max-width: 991px) {
            .corp-topbar-inner {
                padding: 0 0.75rem;
                gap: 0.5rem;
            }

            .corp-topbar-left {
                font-size: 0.7rem;
                gap: 0.5rem;
                min-width: 0;
                flex: 1;
                overflow: hidden;
            }

            .corp-topbar-left .corp-topbar-item {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                min-width: 0;
            }

            .corp-topbar-right {
                flex-shrink: 0;
                gap: 0.35rem;
            }

            .corp-topbar-right a {
                width: 24px !important;
                height: 24px !important;
            }

            .corp-topbar-divider,
            .corp-topbar-left .corp-topbar-item:nth-child(n+3) {
                display: none;
                /* Sembunyikan alamat di mobile agar tidak sesak */
            }

            .corp-topbar-social-label {
                display: none;
            }

            .corp-logo-divider,
            .corp-nav-menu {
                display: none;
            }

            .corp-hamburger-btn {
                display: inline-flex;
            }

            .corp-cta-btn {
                display: none;
                /* CTA dipindah ke dalam mobile drawer */
            }

            .corp-main-inner {
                height: 64px;
            }
        }
    </style>

    <header class="corp-header-wrapper" id="mainNavbar">
        {{-- ── 1. Top Bar (Dark) ── --}}
        <div class="corp-topbar">
            <div class="corp-topbar-inner">
                {{-- Left: Email & Address --}}
                <div class="corp-topbar-left">
                    @if($topbarEmail)
                        <a href="mailto:{{ $topbarEmail }}" class="corp-topbar-item">
                            <svg width="15" height="15" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>{{ $topbarEmail }}</span>
                        </a>
                    @endif
                    @if($topbarEmail && $topbarAddress)
                        <span class="corp-topbar-divider">|</span>
                    @endif
                    @if($topbarAddress)
                        <div class="corp-topbar-item">
                            <svg width="15" height="15" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <span>{{ $topbarAddress }}</span>
                        </div>
                    @endif
                </div>

                {{-- Right: Social Links --}}
                <div class="corp-topbar-right">
                    @if($topbarSocial)
                        <span class="corp-topbar-social-label">{{ $topbarSocial }}</span>
                    @endif
                    <div class="corp-social-list">
                        @foreach($activeSosmedList as $soc)
                            <a href="{{ $soc['href'] }}" target="_blank" rel="noopener" class="corp-social-circle"
                                title="{{ $soc['title'] }}">
                                @if($soc['type'] === 'wa')
                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                    </svg>
                                @elseif($soc['type'] === 'instagram')
                                    <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                    </svg>
                                @elseif($soc['type'] === 'tiktok')
                                    <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64c.29 0 .58.04.85.12V9.4a6.33 6.33 0 00-1-.08A6.34 6.34 0 003 15.66a6.34 6.34 0 0010.82 4.48 6.34 6.34 0 001.88-4.48V8.78a8.18 8.18 0 004.89 1.62v-3.71z" />
                                    </svg>
                                @elseif($soc['type'] === 'facebook')
                                    <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                    </svg>
                                @elseif($soc['type'] === 'linkedin')
                                    <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                    </svg>
                                @elseif($soc['type'] === 'youtube')
                                    <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                                    </svg>
                                @elseif($soc['type'] === 'twitter')
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                    </svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ── 2. Main Navbar (White) ── --}}
        <div class="corp-main-nav">
            <div class="corp-main-inner">
                {{-- Left: Logo + Menu --}}
                <div class="corp-nav-left">
                    <a href="{{ route('home') }}" class="corp-logo-wrap">
                        @if($logo)
                            <img src="{{ asset('storage/' . $logo) }}" alt="{{ $companyName }}" class="corp-logo-img" loading="eager" decoding="async" fetchpriority="high">
                        @else
                            <span class="corp-logo-text">{{ $companyName }}</span>
                        @endif
                    </a>

                    <div class="corp-logo-divider"></div>

                    {{-- Desktop Menu --}}
                    <nav class="corp-nav-menu">
                        @foreach($headerMenus as $link)
                            @if(($link['show'] ?? '1') == '1' || ($link['show'] ?? true) === true || ($link['show'] ?? '1') === 'on')
                                @php
                                    $targetUrl = $resolveNavUrl($link['url'] ?? '#');
                                    $children = is_array($link['children'] ?? null) ? array_values(array_filter($link['children'], fn($c) => !empty(trim((string)($c['label'] ?? ''))))) : [];
                                    $hasChildren = count($children) > 0;
                                    $isActive = ($targetUrl !== '#' && ($currentUrl == $targetUrl || $currentUrl == url($targetUrl)));
                                    if ($hasChildren && !$isActive) {
                                        foreach ($children as $ch) {
                                            $chUrl = $resolveNavUrl($ch['url'] ?? '#');
                                            if ($chUrl !== '#' && ($currentUrl == $chUrl || $currentUrl == url($chUrl))) {
                                                $isActive = true;
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                @php
                                    $isProductMenu = strtolower(trim((string)($link['label'] ?? ''))) === 'produk'
                                        || str_contains(strtolower($targetUrl), '/product');
                                    $isToolsMenu = strtolower(trim((string)($link['label'] ?? ''))) === 'tools';
                                @endphp
                                @if($isProductMenu)
                                    @php
                                        $megaCategories = \App\Models\ServiceCategory::withCount(['services' => fn($q) => $q->active()])
                                            ->with(['services' => fn($q) => $q->active()->ordered()->limit(9)])
                                            ->orderBy('id')
                                            ->get()
                                            ->filter(fn($c) => $c->services_count > 0)
                                            ->values();
                                    @endphp
                                    <div class="corp-nav-item pje-mega-item {{ $isActive ? 'active' : '' }}" id="pjeMegaItem">
                                        <a href="{{ $targetUrl }}"
                                            class="corp-nav-link pje-mega-trigger {{ $isActive ? 'active' : '' }}"
                                            aria-haspopup="true" aria-expanded="false">
                                            {{ $link['label'] ?? 'Produk' }}
                                            <svg class="pje-mega-chev" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" style="margin-left:3px;transition:transform 0.2s;">
                                                <polyline points="6 9 12 15 18 9"/>
                                            </svg>
                                        </a>
                                    </div>
                                @elseif($isToolsMenu)
                                    <div class="corp-nav-item pje-mega-item {{ $isActive ? 'active' : '' }}" id="pjeToolsMegaItem">
                                        <a href="{{ route('workshop.consultant') }}"
                                            class="corp-nav-link pje-tools-trigger {{ $isActive ? 'active' : '' }}"
                                            aria-haspopup="true" aria-expanded="false">
                                            Tools
                                            <svg class="pje-mega-chev" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" style="margin-left:3px;transition:transform 0.2s;">
                                                <polyline points="6 9 12 15 18 9"/>
                                            </svg>
                                        </a>
                                    </div>
                                @elseif($hasChildren)
                                    <div class="corp-nav-item has-dropdown {{ $isActive ? 'active' : '' }}" data-corp-dropdown>
                                        <a href="{{ $targetUrl }}"
                                            class="corp-nav-link corp-nav-parent-trigger {{ $isActive ? 'active' : '' }}"
                                            data-is-hash="{{ $targetUrl === '#' ? '1' : '0' }}"
                                            aria-haspopup="true" aria-expanded="false">
                                            {{ $link['label'] ?? 'Menu' }}
                                        </a>
                                        <button type="button" class="corp-nav-chevron-btn" aria-label="Buka submenu {{ $link['label'] ?? 'Menu' }}" aria-expanded="false">
                                            <svg class="corp-nav-chevron" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                                <polyline points="6 9 12 15 18 9"/>
                                            </svg>
                                        </button>
                                        <div class="corp-dropdown-menu" role="menu">
                                            @foreach($children as $child)
                                                @php
                                                    $childUrl = $resolveNavUrl($child['url'] ?? '#');
                                                    $childActive = ($childUrl !== '#' && ($currentUrl == $childUrl || $currentUrl == url($childUrl)));
                                                @endphp
                                                <a href="{{ $childUrl }}" class="corp-dropdown-link {{ $childActive ? 'active' : '' }}" role="menuitem">
                                                    <span class="corp-dropdown-dot"></span>
                                                    <span>{{ $child['label'] }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <a href="{{ $targetUrl }}" class="corp-nav-link {{ $isActive ? 'active' : '' }}">
                                        {{ $link['label'] ?? 'Menu' }}
                                    </a>
                                @endif
                            @endif
                        @endforeach
                    </nav>
                </div>

                {{-- Right: Expanding Inline Search & CTA Button --}}
                <div class="corp-nav-right">
                    @if(($model2SearchShow ?? '1') === '1')
                        <div class="pje-inline-search-wrap" id="pjeInlineSearchWrap">
                            <form action="{{ route('products') }}" method="GET" class="pje-inline-search" id="pjeInlineSearchForm">
                                <div class="pje-inline-input-box">
                                    <input type="text" id="pjeInlineSearchInput" name="q" autocomplete="off" aria-label="Cari alat bengkel">
                                    <span class="pje-inline-ph" id="pjeAnimatedPh">Cari alat bengkelmu...</span>
                                </div>
                                <button type="button" class="pje-inline-go" id="pjeInlineSearchBtn" aria-label="Cari">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="M21 21l-4.35-4.35" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                        <button type="button" class="corp-search-btn pje-mobile-search-btn" onclick="toggleCorpSearchBar()" aria-label="Cari">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8" />
                                <path d="M21 21l-4.35-4.35" />
                            </svg>
                        </button>
                    @endif

                    @if(($headerCtaShow ?? '1') == '1' || ($headerCtaShow ?? '1') === 'on')
                        @php
                            $ctaHref = $headerCtaUrl;
                            if ($headerCtaType === 'wa') {
                                $waVal = $waNav ? $waNav->nomor_wa : (\App\Models\Setting::get('company_whatsapp') ?? '082241162788');
                                $cWa = preg_replace('/[^0-9]/', '', $waVal);
                                if (str_starts_with($cWa, '0')) {
                                    $cWa = '62' . substr($cWa, 1);
                                }
                                $ctaHref = "https://wa.me/{$cWa}";
                            }
                        @endphp
                        <a href="{{ $ctaHref }}" class="corp-cta-btn" {!! $headerCtaType === 'wa' ? 'target="_blank" rel="noopener"' : '' !!}>
                            <span>{{ $headerCtaText ?? 'Request Quote' }}</span>
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                    @endif

                    {{-- Mobile Hamburger --}}
                    <button type="button" class="corp-hamburger-btn" onclick="openCorpMobileDrawer()"
                        aria-label="Menu Mobile">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Desktop & Tablet Landscape Realtime Search Mega Dropdown (Matches Produk Mega Menu) --}}
        <div id="pjeSearchMegaPanel" class="pje-mega-panel" aria-hidden="true">
            <div class="pje-mega-card" style="display:block;padding:0;overflow:hidden;position:relative;">
                <button type="button" id="pjeDropSearchCloseBtn" onclick="window.closePjeSearchDropdown && window.closePjeSearchDropdown()" title="Tutup (Esc)" aria-label="Tutup pencarian"
                    style="position:absolute;top:10px;right:12px;z-index:5;width:28px;height:28px;border-radius:50%;border:1px solid #E2E8F0;background:#F8FAFC;color:#64748B;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.18s ease;"
                    onmouseover="this.style.background='#EFF6FF';this.style.borderColor='#0084FF';this.style.color='#0084FF';"
                    onmouseout="this.style.background='#F8FAFC';this.style.borderColor='#E2E8F0';this.style.color='#64748B';">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
                <div id="pjeDropDefaultState">
                    <div class="pje-search-values" style="border-bottom:1px solid #F1F5F9;padding:1.15rem 1.5rem;">
                        <a href="{{ route('contact') }}" class="pje-val-item">
                            <div class="pje-val-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                    <rect x="1.5" y="4" width="14" height="12" rx="2.5" fill="rgba(0,132,255,0.22)" stroke="#0084FF" stroke-width="1.8"/>
                                    <path d="M15.5 8h4l3 3.5V16h-7V8z" fill="rgba(0,132,255,0.35)" stroke="#0084FF" stroke-width="1.8" stroke-linejoin="round"/>
                                    <circle cx="6" cy="18" r="2.2" fill="#0084FF"/><circle cx="18" cy="18" r="2.2" fill="#0084FF"/>
                                </svg>
                            </div>
                            <span class="pje-val-label">Kirim Seluruh Indonesia</span>
                        </a>
                        <a href="{{ route('about') }}" class="pje-val-item">
                            <div class="pje-val-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2L4 5.5v6c0 5.2 3.4 9.8 8 11 4.6-1.2 8-5.8 8-11v-6L12 2z" fill="rgba(0,132,255,0.24)" stroke="#0084FF" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="M9 12.2l2.1 2.1 4.2-4.5" stroke="#0084FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <span class="pje-val-label">Garansi &amp; Sparepart</span>
                        </a>
                        <a href="{{ route('contact') }}" class="pje-val-item">
                            <div class="pje-val-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                    <path d="M14.7 6.3a4.5 4.5 0 00-6.2 6.2l-5.3 5.3a1.8 1.8 0 002.5 2.5l5.3-5.3a4.5 4.5 0 006.2-6.2l-2.3 2.3-2.5-2.5 2.3-2.3z" fill="rgba(0,132,255,0.26)" stroke="#0084FF" stroke-width="1.8" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <span class="pje-val-label">Instalasi &amp; Training</span>
                        </a>
                        <a href="{{ route('products') }}" class="pje-val-item">
                            <div class="pje-val-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                    <rect x="3" y="3" width="7.5" height="7.5" rx="2" fill="rgba(0,132,255,0.24)" stroke="#0084FF" stroke-width="1.8"/>
                                    <rect x="13.5" y="3" width="7.5" height="7.5" rx="2" fill="rgba(0,132,255,0.36)" stroke="#0084FF" stroke-width="1.8"/>
                                    <rect x="3" y="13.5" width="7.5" height="7.5" rx="2" fill="rgba(0,132,255,0.36)" stroke="#0084FF" stroke-width="1.8"/>
                                    <rect x="13.5" y="13.5" width="7.5" height="7.5" rx="2" fill="rgba(0,132,255,0.24)" stroke="#0084FF" stroke-width="1.8"/>
                                </svg>
                            </div>
                            <span class="pje-val-label">Katalog Lengkap PJE</span>
                        </a>
                    </div>
                    <div style="padding:0.85rem 1.5rem 1.1rem;display:flex;align-items:center;justify-content:center;gap:0.5rem;flex-wrap:wrap;">
                        <span style="font-size:0.75rem;font-weight:700;color:#64748B;margin-right:0.25rem;">Pencarian Populer:</span>
                        @foreach(['alat kuras oli matic', 'lift 2 tiang', 'mesin buka ban', 'mesin tes bospom', 'spooring 3d'] as $chipKw)
                            <button type="button" class="pje-search-chip" onclick="window.quickPjeSearch('{{ $chipKw }}')">{{ $chipKw }}</button>
                        @endforeach
                    </div>
                </div>
                <div class="pje-search-body" id="pjeDropResultsWrap" style="display:none;">
                    <div class="pje-search-pop-head">
                        <h4 class="pje-search-pop-title" id="pjeDropSearchTitle">Hasil pencarian</h4>
                        <button type="button" id="pjeDropSearchReloadBtn" class="pje-search-reload" style="display:none;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/>
                            </svg>
                            <span>Muat ulang</span>
                        </button>
                    </div>
                    <div class="pje-search-grid" id="pjeDropSearchResults">
                        <div class="pje-search-empty" style="grid-column:1/-1;width:100%;">Memuat produk...</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Shared Mega Panel Styles (Produk, Tools & Search) --}}
        <style>
            .pje-mega-panel {
                display: none;
            }
            @media (min-width: 1024px) {
                .pje-mega-panel {
                    display: block;
                    position: fixed;
                    top: 74px;
                    left: 0;
                    right: 0;
                    z-index: 9998;
                    padding: 0.45rem 1.5rem 0;
                    opacity: 0;
                    visibility: hidden;
                    transform: translateY(8px);
                    pointer-events: none;
                    transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s ease;
                    font-family: 'Montserrat', sans-serif;
                }
                .pje-mega-panel.is-open {
                    opacity: 1;
                    visibility: visible;
                    transform: translateY(0);
                    pointer-events: auto;
                }
                .pje-mega-item.is-open .pje-mega-chev {
                    transform: rotate(180deg);
                }
                .pje-mega-card {
                    max-width: 1140px;
                    margin: 0 auto;
                    background: #FFFFFF;
                    border: 1px solid #EEF2F6;
                    border-radius: 22px;
                    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.16);
                    display: grid;
                    grid-template-columns: 270px minmax(0, 1fr);
                    overflow: hidden;
                }
                .pje-mega-card.pje-tools-mega-card {
                    max-width: 820px;
                    grid-template-columns: 255px minmax(0, 1fr);
                }
                .pje-mega-left {
                    border-right: 1px solid #EEF2F6;
                    padding: 1.15rem 0.9rem;
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                    background: #FFFFFF;
                }
                .pje-mega-cats {
                    display: flex;
                    flex-direction: column;
                    gap: 0.3rem;
                    max-height: 360px;
                    overflow-y: auto;
                    padding-right: 0.25rem;
                    scrollbar-width: thin;
                    scrollbar-color: #CBD5E1 transparent;
                }
                .pje-mega-cat-btn {
                    width: 100%;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 0.65rem;
                    padding: 0.68rem 0.9rem;
                    border-radius: 12px;
                    border: none;
                    background: transparent;
                    color: #334155;
                    font-size: 0.82rem;
                    font-weight: 600;
                    font-family: 'Montserrat', sans-serif;
                    text-align: left;
                    text-decoration: none !important;
                    box-sizing: border-box;
                    cursor: pointer;
                    transition: background 0.18s, color 0.18s;
                }
                .pje-mega-cat-btn:hover {
                    background: #F8FAFC;
                    color: #0F172A;
                }
                .pje-mega-cat-btn.is-active {
                    background: linear-gradient(135deg, #0084FF 0%, #0066CC 100%);
                    color: #FFFFFF;
                    box-shadow: 0 6px 16px rgba(0, 132, 255, 0.25);
                }
                .pje-mega-cat-count {
                    font-size: 0.7rem;
                    font-weight: 700;
                    color: #64748B;
                    flex-shrink: 0;
                }
                .pje-mega-cat-btn.is-active .pje-mega-cat-count {
                    color: rgba(255, 255, 255, 0.92);
                }
                .pje-mega-all-btn {
                    margin-top: 0.85rem;
                    padding-top: 0.85rem;
                    border-top: 1px solid #F1F5F9;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    padding-left: 0.5rem;
                    padding-right: 0.5rem;
                    font-size: 0.82rem;
                    font-weight: 600;
                    color: #0F172A;
                    text-decoration: none !important;
                    transition: color 0.18s;
                }
                .pje-mega-all-btn:hover {
                    color: #0084FF;
                }
                .pje-mega-right {
                    padding: 1.35rem 1.75rem 1.15rem;
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                    min-width: 0;
                }
                .pje-mega-pane {
                    display: none;
                }
                .pje-mega-pane.is-active {
                    display: block;
                }
                .pje-mega-pane-head {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 1rem;
                    margin-bottom: 1.1rem;
                }
                .pje-mega-pane-kicker {
                    font-size: 0.72rem;
                    font-weight: 700;
                    letter-spacing: 0.08em;
                    text-transform: uppercase;
                    color: #64748B;
                }
                .pje-mega-pane-link {
                    font-size: 0.8rem;
                    font-weight: 600;
                    color: #0084FF;
                    text-decoration: none !important;
                    transition: opacity 0.18s;
                }
                .pje-mega-pane-link:hover {
                    opacity: 0.8;
                }
                .pje-mega-grid {
                    display: grid;
                    grid-template-columns: repeat(3, minmax(0, 1fr));
                    gap: 1rem 1.45rem;
                }
                .pje-mega-prod {
                    display: flex;
                    align-items: flex-start;
                    gap: 0.75rem;
                    text-decoration: none !important;
                    padding: 0.45rem 0.5rem;
                    margin: -0.45rem -0.5rem;
                    border-radius: 12px;
                    transition: background 0.18s;
                }
                .pje-mega-prod:hover {
                    background: #F8FAFC;
                }
                .pje-mega-prod-thumb {
                    width: 48px;
                    height: 48px;
                    border-radius: 10px;
                    background: #F8FAFC;
                    border: 1px solid #EEF2F6;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 3px;
                    flex-shrink: 0;
                }
                .pje-mega-prod-thumb img {
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                }
                .pje-mega-prod-body {
                    min-width: 0;
                    flex: 1;
                }
                .pje-mega-prod-title {
                    font-size: 0.84rem;
                    font-weight: 700;
                    color: #0F172A;
                    line-height: 1.35;
                    margin-bottom: 0.25rem;
                    display: -webkit-box;
                    -webkit-line-clamp: 1;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                    transition: color 0.18s;
                }
                .pje-mega-prod:hover .pje-mega-prod-title {
                    color: #0084FF;
                }
                .pje-mega-prod-desc {
                    font-size: 0.75rem;
                    line-height: 1.48;
                    color: #64748B;
                    display: -webkit-box;
                    -webkit-line-clamp: 2;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                }
                .pje-mega-foot {
                    margin-top: 1.25rem;
                    padding-top: 0.9rem;
                    border-top: 1px solid #F1F5F9;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 1rem;
                    font-size: 0.78rem;
                    color: #64748B;
                }
                .pje-mega-consult {
                    font-weight: 600;
                    color: #0F172A;
                    background: none;
                    border: none;
                    padding: 0;
                    font-family: 'Montserrat', sans-serif;
                    font-size: 0.8rem;
                    cursor: pointer;
                    transition: color 0.18s;
                }
                .pje-mega-consult:hover {
                    color: #0084FF;
                }
                .pje-tool-feature-card {
                    display: flex;
                    align-items: center;
                    gap: 1.1rem;
                    padding: 1rem 1.15rem;
                    border-radius: 16px;
                    background: #F8FAFC;
                    border: 1px solid #EEF2F6;
                    text-decoration: none !important;
                    transition: all 0.2s ease;
                }
                .pje-tool-feature-card:hover {
                    background: #FFFFFF;
                    border-color: #BFDBFE;
                    box-shadow: 0 10px 26px rgba(0, 132, 255, 0.09);
                }
                .pje-tool-preview-box {
                    width: 84px;
                    height: 84px;
                    border-radius: 14px;
                    background: #FFFFFF;
                    border: 1px solid #E2E8F0;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 8px;
                    flex-shrink: 0;
                    position: relative;
                    overflow: hidden;
                }
                .pje-tool-preview-box img {
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                }
                .pje-tool-cta-pill {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.35rem;
                    margin-top: 0.65rem;
                    padding: 0.42rem 0.9rem;
                    border-radius: 999px;
                    background: #0084FF;
                    color: #FFFFFF;
                    font-size: 0.76rem;
                    font-weight: 700;
                    transition: background 0.18s;
                }
                .pje-tool-feature-card:hover .pje-tool-cta-pill {
                    background: #0066CC;
                }
            }
        </style>

        {{-- Desktop & Tablet Landscape Mega Menu for Tools (Matches Produk Mega Menu) --}}
        @php
            $isOnShowroom = request()->routeIs('showroom.3d');
        @endphp
        <div id="pjeToolsMegaPanel" class="pje-mega-panel" aria-hidden="true">
            <div class="pje-mega-card pje-tools-mega-card">
                <div class="pje-mega-left">
                    <div class="pje-mega-cats">
                        <a href="{{ route('workshop.consultant') }}"
                            class="pje-mega-cat-btn pje-tools-cat-btn {{ !$isOnShowroom ? 'is-active' : '' }}"
                            data-tools-target="pje-tools-pane-consultant">
                            <span style="display:inline-flex;align-items:center;gap:0.5rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" style="flex-shrink:0;">
                                    <rect x="3" y="3" width="18" height="18" rx="4"/>
                                    <path d="M8 12h8M12 8v8"/>
                                </svg>
                                <span>Konsultan Produk</span>
                            </span>
                            <span class="pje-mega-cat-count">Smart</span>
                        </a>
                        <a href="{{ route('showroom.3d') }}"
                            class="pje-mega-cat-btn pje-tools-cat-btn {{ $isOnShowroom ? 'is-active' : '' }}"
                            data-tools-target="pje-tools-pane-showroom">
                            <span style="display:inline-flex;align-items:center;gap:0.5rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24" style="flex-shrink:0;">
                                    <path d="M12 2L3 7v10l9 5 9-5V7l-9-5z"/>
                                    <path d="M3 7l9 5 9-5M12 12v10"/>
                                </svg>
                                <span>3D Showroom</span>
                            </span>
                            <span class="pje-mega-cat-count">HD / 4K</span>
                        </a>
                    </div>
                    <a href="{{ route('products') }}" class="pje-mega-all-btn">
                        <span>Lihat Katalog Produk</span>
                        <span>&rsaquo;</span>
                    </a>
                </div>

                <div class="pje-mega-right">
                    <div>
                        <div id="pje-tools-pane-consultant" class="pje-mega-pane {{ !$isOnShowroom ? 'is-active' : '' }}">
                            <div class="pje-mega-pane-head">
                                <span class="pje-mega-pane-kicker">Konsultan Produk &amp; Paket Bengkel</span>
                                <a href="{{ route('workshop.consultant') }}" class="pje-mega-pane-link">Buka Tools &rarr;</a>
                            </div>
                            <a href="{{ route('workshop.consultant') }}" class="pje-tool-feature-card">
                                <div class="pje-tool-preview-box">
                                    <img src="{{ asset('images/prod-spooring.png') }}" alt="Konsultan Produk" width="68" height="68" data-no-blur>
                                </div>
                                <div style="min-width:0;flex:1;">
                                    <div style="font-size:0.92rem;font-weight:700;color:#0F172A;margin-bottom:0.28rem;">Rekomendasi Alat Sesuai Spesifikasi Bengkel</div>
                                    <div style="font-size:0.77rem;line-height:1.5;color:#64748B;">Filter otomatis berdasarkan skenario usaha, tinggi plafon, listrik 1/3 Phase, dan jumlah stall servis.</div>
                                    <span class="pje-tool-cta-pill">Buka Konsultan Produk &rarr;</span>
                                </div>
                            </a>
                        </div>

                        <div id="pje-tools-pane-showroom" class="pje-mega-pane {{ $isOnShowroom ? 'is-active' : '' }}">
                            <div class="pje-mega-pane-head">
                                <span class="pje-mega-pane-kicker">Virtual 3D Showroom (Mode HD &amp; 4K)</span>
                                <a href="{{ route('showroom.3d') }}" class="pje-mega-pane-link">Masuk Showroom &rarr;</a>
                            </div>
                            <a href="{{ route('showroom.3d') }}" class="pje-tool-feature-card">
                                <div class="pje-tool-preview-box">
                                    <img src="{{ asset('images/cat-four-post-lift.png') }}" alt="3D Showroom" width="68" height="68" data-no-blur>
                                </div>
                                <div style="min-width:0;flex:1;">
                                    <div style="font-size:0.92rem;font-weight:700;color:#0F172A;margin-bottom:0.28rem;">Simulasi Bengkel 3D &amp; Katalog Interaktif</div>
                                    <div style="font-size:0.77rem;line-height:1.5;color:#64748B;">Jelajahi ruang bengkel 3D, operasikan car lift naik-turun, cek preview katalog, dengan mode grafis HD &amp; 4K Realistic Shaders.</div>
                                    <span class="pje-tool-cta-pill">Masuk 3D Showroom &rarr;</span>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="pje-mega-foot">
                        <span>Terintegrasi langsung dengan katalog resmi Panca Jaya Equipment</span>
                        <button type="button" onclick="if(typeof openOrderModal==='function'){openOrderModal('Konsultasi Tools & Showroom');}" class="pje-mega-consult">
                            Tanya Tim Teknis &rsaquo;
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Desktop & Tablet Landscape Mega Menu for Produk --}}
        @if(isset($megaCategories) && $megaCategories->count() > 0)
            <div id="pjeMegaPanel" class="pje-mega-panel" aria-hidden="true">

                <div class="pje-mega-card">
                    <div class="pje-mega-left">
                        <div class="pje-mega-cats">
                            @foreach($megaCategories as $idx => $mc)
                                <button type="button"
                                    class="pje-mega-cat-btn {{ $idx === 0 ? 'is-active' : '' }}"
                                    data-mega-target="pje-mega-pane-{{ $mc->id }}">
                                    <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $mc->name }}</span>
                                    <span class="pje-mega-cat-count">{{ $mc->services_count }}</span>
                                </button>
                            @endforeach
                        </div>
                        <a href="{{ route('products') }}" class="pje-mega-all-btn">
                            <span>Lihat Semua Produk</span>
                            <span>&rsaquo;</span>
                        </a>
                    </div>

                    <div class="pje-mega-right">
                        <div>
                            @foreach($megaCategories as $idx => $mc)
                                <div id="pje-mega-pane-{{ $mc->id }}" class="pje-mega-pane {{ $idx === 0 ? 'is-active' : '' }}">
                                    <div class="pje-mega-pane-head">
                                        <span class="pje-mega-pane-kicker">{{ $mc->name }}</span>
                                        <a href="{{ route('products.category', $mc->slug) }}" class="pje-mega-pane-link">
                                            Semua {{ $mc->name }} &rarr;
                                        </a>
                                    </div>
                                    <div class="pje-mega-grid">
                                        @foreach($mc->services as $ms)
                                            @php
                                                $msCleanDesc = trim(preg_replace('/\s+/u', ' ', str_replace(['✔️', '☑️', '✅', '⚡', '🔥'], '', strip_tags($ms->short_desc ?: $ms->description))));
                                            @endphp
                                            <a href="{{ route('products.show', $ms->slug) }}" class="pje-mega-prod">
                                                <div class="pje-mega-prod-thumb">
                                                    <img src="{{ $ms->image_url }}" alt="{{ $ms->name }}" width="48" height="48" data-no-blur>
                                                </div>
                                                <div class="pje-mega-prod-body">
                                                    <div class="pje-mega-prod-title">{{ $ms->name }}</div>
                                                    <div class="pje-mega-prod-desc">{{ Str::words($msCleanDesc, 11, '...') }}</div>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pje-mega-foot">
                            <span>Butuh rekomendasi kombinasi peralatan untuk bengkel Anda?</span>
                            <button type="button" onclick="if(typeof openOrderModal==='function'){openOrderModal('Konsultasi Kustom Mega Menu');}" class="pje-mega-consult">
                                Konsultasi Kustom &rsaquo;
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Interactive Search Popup Modal --}}
        <div id="pjeSearchModal" class="pje-search-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Pencarian Produk">
            <style>
                .pje-inline-search-wrap {
                    display: none;
                    position: relative;
                }
                .pje-mobile-search-btn {
                    display: inline-flex;
                }
                @media (min-width: 1024px) {
                    .pje-inline-search-wrap {
                        display: flex;
                        align-items: center;
                        justify-content: flex-end;
                    }
                    .pje-mobile-search-btn {
                        display: none !important;
                    }
                    .pje-inline-search {
                        display: flex;
                        align-items: center;
                        justify-content: flex-end;
                        width: 40px;
                        height: 40px;
                        border-radius: 999px;
                        background: #F8FAFC;
                        border: 1px solid #E2E8F0;
                        overflow: hidden;
                        transition: width 0.34s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.2s, box-shadow 0.2s, background 0.2s;
                    }
                    .pje-inline-search-wrap:hover .pje-inline-search,
                    .pje-inline-search-wrap.is-open .pje-inline-search,
                    .pje-inline-search:focus-within {
                        width: 310px;
                        background: #FFFFFF;
                        border-color: #0084FF;
                        box-shadow: 0 6px 20px rgba(0, 132, 255, 0.14);
                    }
                    .pje-inline-input-box {
                        position: relative;
                        flex: 1;
                        min-width: 0;
                        height: 100%;
                        overflow: hidden;
                        opacity: 0;
                        pointer-events: none;
                        transition: opacity 0.2s ease;
                    }
                    .pje-inline-search-wrap:hover .pje-inline-input-box,
                    .pje-inline-search-wrap.is-open .pje-inline-input-box,
                    .pje-inline-search:focus-within .pje-inline-input-box {
                        opacity: 1;
                        pointer-events: auto;
                    }
                    .pje-inline-input-box input {
                        width: 100%;
                        height: 100%;
                        border: none;
                        outline: none;
                        background: transparent;
                        padding: 0 0.5rem 0 1rem;
                        font-size: 0.82rem;
                        font-family: 'Montserrat', sans-serif;
                        font-weight: 500;
                        color: #0F172A;
                    }
                    .pje-inline-ph {
                        position: absolute;
                        left: 1rem;
                        right: 0.35rem;
                        top: 50%;
                        transform: translateY(-50%);
                        font-size: 0.8rem;
                        color: #94A3B8;
                        pointer-events: none;
                        white-space: nowrap;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        transition: opacity 0.28s ease, transform 0.28s ease;
                    }
                    .pje-inline-ph.is-switching {
                        opacity: 0;
                        transform: translateY(-75%);
                    }
                    .pje-inline-ph.is-hidden {
                        opacity: 0 !important;
                    }
                    .pje-inline-go {
                        width: 38px;
                        height: 38px;
                        border-radius: 50%;
                        border: none;
                        background: transparent;
                        color: #0F172A;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                        flex-shrink: 0;
                        transition: background 0.2s, color 0.2s;
                    }
                    .pje-inline-search-wrap:hover .pje-inline-go,
                    .pje-inline-search-wrap.is-open .pje-inline-go,
                    .pje-inline-search:focus-within .pje-inline-go {
                        background: #0084FF;
                        color: #FFFFFF;
                    }
                }
                .pje-search-backdrop {
                    position: fixed;
                    inset: 0;
                    z-index: 99990;
                    background: rgba(15, 23, 42, 0.48);
                    backdrop-filter: blur(4px);
                    -webkit-backdrop-filter: blur(4px);
                    display: none;
                    align-items: flex-start;
                    justify-content: center;
                    padding: 4.5rem 1rem 1.5rem;
                    font-family: 'Montserrat', sans-serif;
                    overflow-y: auto;
                }
                .pje-search-backdrop.open {
                    display: flex;
                }
                .pje-search-card {
                    width: 100%;
                    max-width: 1120px;
                    background: #FFFFFF;
                    border-radius: 22px;
                    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.24);
                    overflow: hidden;
                    animation: pjeSearchPop 0.22s cubic-bezier(0.22, 1, 0.36, 1);
                }
                @keyframes pjeSearchPop {
                    from { opacity: 0; transform: translateY(-10px) scale(0.985); }
                    to { opacity: 1; transform: translateY(0) scale(1); }
                }
                .pje-search-top {
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                    padding: 0.85rem 1rem 0.85rem 1.35rem;
                    border-bottom: 1px solid #EEF2F6;
                }
                .pje-search-input {
                    flex: 1;
                    min-width: 0;
                    border: none;
                    outline: none;
                    font-size: 0.95rem;
                    font-family: 'Montserrat', sans-serif;
                    color: #0F172A;
                    background: transparent;
                }
                .pje-search-input::placeholder {
                    color: #94A3B8;
                }
                .pje-search-go {
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    border: none;
                    background: #0084FF;
                    color: #FFFFFF;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    flex-shrink: 0;
                    transition: background 0.2s, transform 0.2s;
                }
                .pje-search-go:hover {
                    background: #006CE0;
                    transform: scale(1.04);
                }
                .pje-search-close {
                    width: 34px;
                    height: 34px;
                    border-radius: 50%;
                    border: none;
                    background: #F1F5F9;
                    color: #64748B;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    flex-shrink: 0;
                    transition: background 0.2s, color 0.2s;
                }
                .pje-search-close:hover {
                    background: #E2E8F0;
                    color: #0F172A;
                }
                .pje-search-values {
                    display: grid;
                    grid-template-columns: repeat(4, minmax(0, 1fr));
                    gap: 0.6rem;
                    padding: 0.65rem 1.35rem;
                    border-bottom: 1px solid #F1F5F9;
                }
                .pje-val-item {
                    display: flex;
                    flex-direction: row;
                    align-items: center;
                    justify-content: center;
                    text-align: left;
                    gap: 0.55rem;
                    padding: 0.45rem 0.6rem;
                    border-radius: 12px;
                    text-decoration: none !important;
                    color: #0F172A;
                    transition: background 0.2s, transform 0.2s;
                }
                .pje-val-item:hover {
                    background: #F8FAFC;
                    transform: translateY(-1px);
                }
                .pje-val-icon {
                    width: 34px;
                    height: 34px;
                    border-radius: 10px;
                    flex-shrink: 0;
                    background: linear-gradient(145deg, #EFF7FF 0%, #D6EAFF 100%);
                    color: #0084FF;
                    border: 1px solid rgba(0, 132, 255, 0.16);
                    box-shadow: 0 6px 14px rgba(0, 132, 255, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.9);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: transform 0.2s ease, box-shadow 0.2s ease;
                }
                .pje-val-item:hover .pje-val-icon {
                    transform: translateY(-1px);
                    box-shadow: 0 8px 18px rgba(0, 132, 255, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.95);
                }
                .pje-val-label {
                    font-size: 0.74rem;
                    font-weight: 600;
                    line-height: 1.25;
                    color: #334155;
                }
                .pje-search-body {
                    padding: 0.95rem 1.35rem 1.2rem;
                }
                .pje-search-pop-head {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 0.75rem;
                    margin-bottom: 0.75rem;
                }
                .pje-search-pop-title {
                    font-size: 0.95rem;
                    font-weight: 700;
                    color: #0F172A;
                    margin: 0;
                }
                .pje-search-reload {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.35rem;
                    border: none;
                    background: transparent;
                    color: #0084FF;
                    font-size: 0.8rem;
                    font-weight: 600;
                    font-family: 'Montserrat', sans-serif;
                    cursor: pointer;
                    padding: 0.25rem 0.4rem;
                    border-radius: 8px;
                    transition: background 0.2s;
                }
                .pje-search-reload:hover {
                    background: #EAF4FF;
                }
                .pje-search-grid {
                    display: grid;
                    grid-template-columns: repeat(5, minmax(0, 1fr));
                    gap: 0.75rem;
                    max-height: 360px;
                    overflow-y: auto;
                    scrollbar-width: thin;
                    scrollbar-color: #CBD5E1 transparent;
                    padding: 2px 4px 4px 2px;
                }
                .pje-sprod-card {
                    display: flex;
                    flex-direction: column;
                    align-items: stretch;
                    text-align: left;
                    text-decoration: none !important;
                    background: #FFFFFF;
                    border: 1px solid #F1F5F9;
                    border-radius: 14px;
                    padding: 0.6rem;
                    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
                    transition: all 0.22s ease;
                }
                .pje-sprod-card:hover {
                    border-color: #BFDBFE;
                    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
                    transform: translateY(-2px);
                }
                .pje-sprod-thumb {
                    width: 100%;
                    aspect-ratio: 1 / 1;
                    border-radius: 10px;
                    background: #F8FAFC;
                    overflow: hidden;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 0.55rem;
                    margin-bottom: 0.55rem;
                }
                .pje-sprod-thumb img {
                    max-width: 100%;
                    max-height: 100%;
                    object-fit: contain;
                    transition: transform 0.25s ease;
                }
                .pje-sprod-card:hover .pje-sprod-thumb img {
                    transform: scale(1.04);
                }
                .pje-sprod-name {
                    font-size: 0.75rem;
                    font-weight: 500;
                    line-height: 1.35;
                    color: #0F172A;
                    display: -webkit-box;
                    -webkit-line-clamp: 2;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                    min-height: 2.02rem;
                    margin-bottom: 0.3rem;
                }
                .pje-sprod-rating {
                    display: flex;
                    align-items: center;
                    gap: 0.35rem;
                    margin-bottom: 0.45rem;
                    flex-wrap: wrap;
                }
                .pje-sprod-stars {
                    display: inline-flex;
                    align-items: center;
                    gap: 1px;
                }
                .pje-sprod-reviews {
                    font-size: 0.67rem;
                    font-weight: 600;
                    color: #64748B;
                }
                .pje-sprod-action {
                    margin-top: auto;
                    padding-top: 0.42rem;
                    border-top: 1px solid #F1F5F9;
                    display: flex;
                    align-items: center;
                    justify-content: flex-start;
                }
                .pje-sprod-detail {
                    font-size: 0.71rem;
                    font-weight: 700;
                    color: #0084FF;
                    transition: transform 0.2s ease;
                }
                .pje-sprod-card:hover .pje-sprod-detail {
                    transform: translateX(2px);
                }
                .pje-sprod-card:hover .pje-sprod-name {
                    color: #0084FF;
                }
                .pje-sprod-alias {
                    display: inline-block;
                    margin-top: 0.3rem;
                    font-size: 0.66rem;
                    font-weight: 600;
                    color: #0369A1;
                    background: #E0F2FE;
                    padding: 0.14rem 0.42rem;
                    border-radius: 6px;
                    line-height: 1.25;
                    max-width: 100%;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                }
                .pje-search-empty {
                    text-align: center;
                    padding: 1rem 0.5rem;
                    color: #64748B;
                    font-size: 0.82rem;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    gap: 0.65rem;
                }
                .pje-search-chips {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: center;
                    gap: 0.45rem;
                }
                .pje-search-chip {
                    border: 1px solid #E2E8F0;
                    background: #F8FAFC;
                    color: #334155;
                    font-size: 0.75rem;
                    font-weight: 600;
                    font-family: 'Montserrat', sans-serif;
                    padding: 0.35rem 0.8rem;
                    border-radius: 999px;
                    cursor: pointer;
                    transition: all 0.18s ease;
                }
                .pje-search-chip:hover {
                    border-color: #0084FF;
                    background: #EFF6FF;
                    color: #0084FF;
                    transform: translateY(-1px);
                }
                .pje-search-wa-btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.45rem;
                    background: #0084FF;
                    color: #FFFFFF !important;
                    font-size: 0.8rem;
                    font-weight: 700;
                    padding: 0.6rem 1.15rem;
                    border-radius: 10px;
                    text-decoration: none;
                    box-shadow: 0 4px 12px rgba(0, 132, 255, 0.25);
                    transition: transform 0.2s ease, background 0.2s ease;
                }
                .pje-search-wa-btn:hover {
                    background: #006CE0;
                    transform: translateY(-1px);
                }
                @media (max-width: 720px) {
                    .pje-inline-search-wrap {
                    display: none;
                    position: relative;
                }
                .pje-mobile-search-btn {
                    display: inline-flex;
                }
                @media (min-width: 1024px) {
                    .pje-inline-search-wrap {
                        display: flex;
                        align-items: center;
                        justify-content: flex-end;
                    }
                    .pje-mobile-search-btn {
                        display: none !important;
                    }
                    .pje-inline-search {
                        display: flex;
                        align-items: center;
                        justify-content: flex-end;
                        width: 40px;
                        height: 40px;
                        border-radius: 999px;
                        background: #F8FAFC;
                        border: 1px solid #E2E8F0;
                        overflow: hidden;
                        transition: width 0.34s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.2s, box-shadow 0.2s, background 0.2s;
                    }
                    .pje-inline-search-wrap:hover .pje-inline-search,
                    .pje-inline-search-wrap.is-open .pje-inline-search,
                    .pje-inline-search:focus-within {
                        width: 310px;
                        background: #FFFFFF;
                        border-color: #0084FF;
                        box-shadow: 0 6px 20px rgba(0, 132, 255, 0.14);
                    }
                    .pje-inline-input-box {
                        position: relative;
                        flex: 1;
                        min-width: 0;
                        height: 100%;
                        overflow: hidden;
                        opacity: 0;
                        pointer-events: none;
                        transition: opacity 0.2s ease;
                    }
                    .pje-inline-search-wrap:hover .pje-inline-input-box,
                    .pje-inline-search-wrap.is-open .pje-inline-input-box,
                    .pje-inline-search:focus-within .pje-inline-input-box {
                        opacity: 1;
                        pointer-events: auto;
                    }
                    .pje-inline-input-box input {
                        width: 100%;
                        height: 100%;
                        border: none;
                        outline: none;
                        background: transparent;
                        padding: 0 0.5rem 0 1rem;
                        font-size: 0.82rem;
                        font-family: 'Montserrat', sans-serif;
                        font-weight: 500;
                        color: #0F172A;
                    }
                    .pje-inline-ph {
                        position: absolute;
                        left: 1rem;
                        right: 0.35rem;
                        top: 50%;
                        transform: translateY(-50%);
                        font-size: 0.8rem;
                        color: #94A3B8;
                        pointer-events: none;
                        white-space: nowrap;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        transition: opacity 0.28s ease, transform 0.28s ease;
                    }
                    .pje-inline-ph.is-switching {
                        opacity: 0;
                        transform: translateY(-75%);
                    }
                    .pje-inline-ph.is-hidden {
                        opacity: 0 !important;
                    }
                    .pje-inline-go {
                        width: 38px;
                        height: 38px;
                        border-radius: 50%;
                        border: none;
                        background: transparent;
                        color: #0F172A;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                        flex-shrink: 0;
                        transition: background 0.2s, color 0.2s;
                    }
                    .pje-inline-search-wrap:hover .pje-inline-go,
                    .pje-inline-search-wrap.is-open .pje-inline-go,
                    .pje-inline-search:focus-within .pje-inline-go {
                        background: #0084FF;
                        color: #FFFFFF;
                    }
                }
                .pje-search-backdrop {
                        padding: 3.5rem 0.75rem 1rem;
                    }
                    .pje-search-values {
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                        gap: 0.5rem;
                        padding: 0.9rem 1rem;
                    }
                    .pje-search-grid {
                        display: flex;
                        overflow-x: auto;
                        gap: 0.75rem;
                        scrollbar-width: none;
                        padding-bottom: 0.25rem;
                    }
                    .pje-search-grid::-webkit-scrollbar {
                        display: none;
                    }
                    .pje-sprod-card {
                        flex: 0 0 124px;
                        min-width: 124px;
                    }
                }
            </style>

            <div class="pje-search-card" onclick="event.stopPropagation()">
                <form action="{{ route('products') }}" method="GET" class="pje-search-top">
                    <input type="text" id="pjeSearchInput" name="q" autocomplete="off"
                        placeholder="Cari two post lift, spooring 3D, tyre changer, heshbon..."
                        class="pje-search-input">
                    <button type="submit" class="pje-search-go" aria-label="Cari Produk">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </button>
                    <button type="button" class="pje-search-close" onclick="closePjeSearchModal()" aria-label="Tutup Pencarian">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path d="M18 6L6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </form>

                {{-- Value Interaktif (3D Single-Color Blue Icons) --}}
                <div class="pje-search-values">
                    <a href="{{ route('contact') }}" class="pje-val-item">
                        <div class="pje-val-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                <rect x="1.5" y="4" width="14" height="12" rx="2.5" fill="rgba(0,132,255,0.22)" stroke="#0084FF" stroke-width="1.8"/>
                                <path d="M15.5 8h4l3 3.5V16h-7V8z" fill="rgba(0,132,255,0.35)" stroke="#0084FF" stroke-width="1.8" stroke-linejoin="round"/>
                                <circle cx="6" cy="18" r="2.2" fill="#0084FF"/>
                                <circle cx="18" cy="18" r="2.2" fill="#0084FF"/>
                            </svg>
                        </div>
                        <span class="pje-val-label">Kirim Seluruh Indonesia</span>
                    </a>
                    <a href="{{ route('about') }}" class="pje-val-item">
                        <div class="pje-val-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2.5l7.5 3.2v5.8c0 4.8-3.2 8.9-7.5 10.2C7.7 20.4 4.5 16.3 4.5 11.5V5.7L12 2.5z" fill="rgba(0,132,255,0.22)" stroke="#0084FF" stroke-width="1.8" stroke-linejoin="round"/>
                                <path d="M9 12l2.1 2.1L15.5 9.8" stroke="#0084FF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="pje-val-label">Garansi &amp; Sparepart</span>
                    </a>
                    <button type="button" onclick="closePjeSearchModal(); if(typeof openOrderModal==='function'){openOrderModal('Konsultasi Instalasi & Training');} else {window.location='{{ route('contact') }}';}" class="pje-val-item" style="border:none;background:transparent;cursor:pointer;font-family:inherit;">
                        <div class="pje-val-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                <path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" fill="rgba(0,132,255,0.24)" stroke="#0084FF" stroke-width="1.8" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="pje-val-label">Instalasi &amp; Training</span>
                    </button>
                    <a href="{{ route('products') }}" class="pje-val-item">
                        <div class="pje-val-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="3" width="7.5" height="7.5" rx="2" fill="rgba(0,132,255,0.28)" stroke="#0084FF" stroke-width="1.8"/>
                                <rect x="13.5" y="3" width="7.5" height="7.5" rx="2" fill="rgba(0,132,255,0.14)" stroke="#0084FF" stroke-width="1.8"/>
                                <rect x="13.5" y="13.5" width="7.5" height="7.5" rx="2" fill="rgba(0,132,255,0.28)" stroke="#0084FF" stroke-width="1.8"/>
                                <rect x="3" y="13.5" width="7.5" height="7.5" rx="2" fill="rgba(0,132,255,0.14)" stroke="#0084FF" stroke-width="1.8"/>
                            </svg>
                        </div>
                        <span class="pje-val-label">Katalog Lengkap PJE</span>
                    </a>
                </div>

                {{-- 1 Baris Produk Paling Dicari (Realtime) --}}
                <div class="pje-search-body">
                    <div class="pje-search-pop-head">
                        <h3 class="pje-search-pop-title" id="pjeSearchPopTitle">Pencarian terpopuler</h3>
                        <button type="button" class="pje-search-reload" id="pjeSearchReloadBtn">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/>
                            </svg>
                            Muat ulang
                        </button>
                    </div>
                    <div id="pjeSearchResults" class="pje-search-grid"></div>
                </div>
            </div>
        </div>
    </header>

    {{-- ── Mobile Drawer untuk Model 2 ── --}}
    <div id="corp-mobile-drawer">
        <button type="button" aria-label="Tutup Menu" onclick="closeCorpMobileDrawer()"
            style="position:absolute;top:1.25rem;right:1.25rem;background:#F1F5F9;border:none;border-radius:50%;width:42px;height:42px;display:flex;align-items:center;justify-content:center;color:#475569;cursor:pointer;">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M18 6L6 18M6 6l12 12" />
            </svg>
        </button>

        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:2rem;">
            @if($logo)
                <img src="{{ asset('storage/' . $logo) }}" alt="{{ $companyName }}" style="height:36px;object-fit:contain;" loading="eager" decoding="async" fetchpriority="high">
            @else
                <span style="font-weight:800;color:#0F172A;font-size:1.3rem;">{{ $companyName }}</span>
            @endif
        </div>

        <nav style="display:flex;flex-direction:column;gap:0.35rem;margin-bottom:2rem;">
            @foreach($headerMenus as $link)
                @if(($link['show'] ?? '1') == '1' || ($link['show'] ?? true) === true || ($link['show'] ?? '1') === 'on')
                    @php
                        $targetUrl = $resolveNavUrl($link['url'] ?? '#');
                        $children = is_array($link['children'] ?? null) ? array_values(array_filter($link['children'], fn($c) => !empty(trim((string)($c['label'] ?? ''))))) : [];
                        $hasChildren = count($children) > 0;
                        $isActive = ($targetUrl !== '#' && ($currentUrl == $targetUrl || $currentUrl == url($targetUrl)));
                        $hasActiveChild = false;
                        if ($hasChildren) {
                            foreach ($children as $ch) {
                                $chUrl = $resolveNavUrl($ch['url'] ?? '#');
                                if ($chUrl !== '#' && ($currentUrl == $chUrl || $currentUrl == url($chUrl))) {
                                    $hasActiveChild = true;
                                    break;
                                }
                            }
                        }
                    @endphp
                    @if($hasChildren)
                        <div class="corp-mob-group {{ $hasActiveChild ? 'is-open' : '' }}">
                            <div class="corp-mob-row">
                                <a href="{{ $targetUrl }}"
                                    class="corp-mob-link {{ ($isActive || $hasActiveChild) ? 'active' : '' }}"
                                    onclick="if(this.getAttribute('href') === '#'){ event.preventDefault(); toggleCorpMobileSubmenu(this.closest('.corp-mob-group').querySelector('.corp-mob-toggle')); } else { closeCorpMobileDrawer(); }">
                                    <span>{{ $link['label'] ?? 'Menu' }}</span>
                                </a>
                                <button type="button" class="corp-mob-toggle" onclick="toggleCorpMobileSubmenu(this)" aria-expanded="{{ $hasActiveChild ? 'true' : 'false' }}" aria-label="Buka submenu {{ $link['label'] ?? 'Menu' }}">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                        <polyline points="6 9 12 15 18 9"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="corp-mob-submenu" {!! $hasActiveChild ? 'style="max-height:500px;"' : '' !!}>
                                <div class="corp-mob-sub-inner">
                                    @foreach($children as $child)
                                        @php
                                            $childUrl = $resolveNavUrl($child['url'] ?? '#');
                                            $childActive = ($childUrl !== '#' && ($currentUrl == $childUrl || $currentUrl == url($childUrl)));
                                        @endphp
                                        <a href="{{ $childUrl }}" onclick="closeCorpMobileDrawer()" class="corp-mob-sublink {{ $childActive ? 'active' : '' }}">
                                            <span style="width:5px;height:5px;border-radius:50%;background:{{ $childActive ? '#0084ff' : '#CBD5E1' }};flex-shrink:0;"></span>
                                            <span>{{ $child['label'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="corp-mob-group">
                            <a href="{{ $targetUrl }}" onclick="closeCorpMobileDrawer()"
                                class="corp-mob-link {{ $isActive ? 'active' : '' }}">
                                <span>{{ $link['label'] ?? 'Menu' }}</span>
                                @if($isActive)
                                    <span style="width:8px;height:8px;background:#0084ff;border-radius:50%;"></span>
                                @endif
                            </a>
                        </div>
                    @endif
                @endif
            @endforeach
        </nav>

        {{-- Mobile Info Footer --}}
        <div style="margin-top:auto;display:flex;flex-direction:column;gap:1rem;">
            @if($topbarEmail)
                <div style="font-size:0.82rem;color:#475569;display:flex;align-items:center;gap:0.5rem;">
                    <svg width="15" height="15" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
                        <path
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>{{ $topbarEmail }}</span>
                </div>
            @endif

            @if($topbarAddress)
                <div style="font-size:0.82rem;color:#475569;display:flex;align-items:center;gap:0.5rem;">
                    <svg width="15" height="15" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                    <span>{{ $topbarAddress }}</span>
                </div>
            @endif

            @if(($headerCtaShow ?? '1') == '1' || ($headerCtaShow ?? '1') === 'on')
                <a href="{{ $ctaHref }}" class="corp-cta-btn" onclick="closeCorpMobileDrawer()"
                    style="justify-content:center;padding:0.85rem;" {!! $headerCtaType === 'wa' ? 'target="_blank" rel="noopener"' : '' !!}>
                    <span>{{ $headerCtaText ?? 'Request Quote' }}</span>
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            @endif
        </div>
    </div>

    <script>
        function openCorpMobileDrawer() {
            var drawer = document.getElementById('corp-mobile-drawer');
            if (drawer) {
                drawer.classList.add('open');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeCorpMobileDrawer() {
            var drawer = document.getElementById('corp-mobile-drawer');
            if (drawer) {
                drawer.classList.remove('open');
                document.body.style.overflow = '';
            }
        }

        function toggleCorpSearchBar() {
            var modal = document.getElementById('pjeSearchModal');
            if (!modal) return;
            var willOpen = !modal.classList.contains('open');
            modal.classList.toggle('open', willOpen);
            modal.setAttribute('aria-hidden', willOpen ? 'false' : 'true');
            document.body.style.overflow = willOpen ? 'hidden' : '';
            if (willOpen) {
                var input = document.getElementById('pjeSearchInput');
                if (input) setTimeout(function() { input.focus(); }, 60);
                if (typeof loadPjeSearchProducts === 'function' && !modal.dataset.loadedOnce) {
                    modal.dataset.loadedOnce = '1';
                    loadPjeSearchProducts('', false);
                }
            }
        }

        function closePjeSearchModal() {
            var modal = document.getElementById('pjeSearchModal');
            if (!modal) return;
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        (function() {
            var modal = document.getElementById('pjeSearchModal');
            var input = document.getElementById('pjeSearchInput');
            var grid = document.getElementById('pjeSearchResults');
            var titleEl = document.getElementById('pjeSearchPopTitle');
            var reloadBtn = document.getElementById('pjeSearchReloadBtn');
            var timer = null;
            var logTimer = null;
            var navWaNum = '{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number', '6282134000565')) }}';
            var placeholders = [
                'Cari: alat kuras oli matic...',
                'Cari: lift 2 tiang...',
                'Cari: mesin buka ban...',
                'Cari: mesin tes bospom...',
                'Cari: bubut cakram rem...'
            ];
            var phIdx = 0;

            if (input) {
                input.placeholder = placeholders[0];
                setInterval(function() {
                    if (document.activeElement !== input) {
                        phIdx = (phIdx + 1) % placeholders.length;
                        input.placeholder = placeholders[phIdx];
                    }
                }, 3200);
            }

            function esc(str) {
                var d = document.createElement('div');
                d.textContent = str || '';
                return d.innerHTML;
            }

            function renderSearchResultsTo(targetGrid, targetTitle, targetReload, q, shuffle, shouldLog) {
                if (!targetGrid) return;
                var url = '{{ route('api.products.search') }}?q=' + encodeURIComponent(q || '')
                    + (shuffle ? '&shuffle=1' : '')
                    + (shouldLog ? '&log=1' : '');
                fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        var items = data.items || [];
                        if (targetTitle) {
                            targetTitle.textContent = data.is_search
                                ? ('Hasil pencarian "' + data.query + '"')
                                : 'Pencarian terpopuler';
                        }
                        if (targetReload) {
                            targetReload.style.display = data.is_search ? 'none' : 'inline-flex';
                        }
                        if (!items.length) {
                            var quickChips = ['alat kuras oli matic', 'lift 2 tiang', 'mesin buka ban', 'mesin tes bospom', 'spooring 3d']
                                .map(function(c) {
                                    return '<button type="button" class="pje-search-chip" onclick="window.quickPjeSearch(\'' + c + '\')">' + c + '</button>';
                                }).join('');
                            if (!data.is_search) {
                                targetGrid.innerHTML = '<div class="pje-search-empty" style="grid-column:1/-1;width:100%;">' +
                                    '<div class="pje-search-chips">' + quickChips + '</div>' +
                                    '</div>';
                                return;
                            }
                            var waMsg = 'Halo Pancajaya Equipment, saya sedang mencari ' + data.query + ', apakah tersedia?';
                            var waHref = 'https://wa.me/' + navWaNum + '?text=' + encodeURIComponent(waMsg);
                            targetGrid.innerHTML = '<div class="pje-search-empty" style="grid-column:1/-1;width:100%;">' +
                                '<div style="display:flex;align-items:center;justify-content:center;gap:0.75rem;flex-wrap:wrap;">' +
                                '<span>Hasil untuk <strong>"' + esc(data.query) + '"</strong> belum ditemukan.</span>' +
                                '<a href="' + waHref + '" target="_blank" rel="noopener" class="pje-search-wa-btn" style="padding:0.42rem 0.9rem;font-size:0.75rem;">Tanya Sales via WhatsApp &rarr;</a>' +
                                '</div>' +
                                '<div class="pje-search-chips">' + quickChips + '</div>' +
                                '</div>';
                            return;
                        }
                        var starSvg = '<svg width="11" height="11" viewBox="0 0 24 24" fill="#f59e0b"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
                        var fiveStars = starSvg + starSvg + starSvg + starSvg + starSvg;
                        targetGrid.innerHTML = items.map(function(item) {
                            var revNum = (item.reviews_count || 1280).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                            var aliasHtml = item.matched_alias
                                ? '<span class="pje-sprod-alias" style="margin-top:0;margin-bottom:0.35rem;" title="Cocok untuk: ' + esc(item.matched_alias) + '">Cocok untuk: ' + esc(item.matched_alias) + '</span>'
                                : '';
                            return '<a href="' + esc(item.url) + '" class="pje-sprod-card">' +
                                '<div class="pje-sprod-thumb"><img src="' + esc(item.image) + '" alt="' + esc(item.name) + '" loading="eager"></div>' +
                                '<span class="pje-sprod-name">' + esc(item.name) + '</span>' +
                                aliasHtml +
                                '<div class="pje-sprod-rating"><span class="pje-sprod-stars">' + fiveStars + '</span><span class="pje-sprod-reviews">' + revNum + ' Reviews</span></div>' +
                                '<div class="pje-sprod-action"><span class="pje-sprod-detail">Lihat Detail &rarr;</span></div>' +
                                '</a>';
                        }).join('');
                    })
                    .catch(function() {});
            }

            window.quickPjeSearch = function(kw) {
                var inlineInp = document.getElementById('pjeInlineSearchInput');
                var dropPanel = document.getElementById('pjeSearchMegaPanel');
                if (dropPanel && dropPanel.classList.contains('is-open') && inlineInp) {
                    inlineInp.value = kw;
                    inlineInp.dispatchEvent(new Event('input'));
                    inlineInp.focus();
                    return;
                }
                if (!input) return;
                input.value = kw;
                input.focus();
                loadPjeSearchProducts(kw, false, true);
            };

            window.loadPjeSearchProducts = function(q, shuffle, shouldLog) {
                renderSearchResultsTo(grid, titleEl, reloadBtn, q, shuffle, shouldLog);
            };

            // Desktop Expanding Inline Search + Realtime Mega Dropdown
            (function initInlineHeaderSearch() {
                var wrap = document.getElementById('pjeInlineSearchWrap');
                var form = document.getElementById('pjeInlineSearchForm');
                var inlineInp = document.getElementById('pjeInlineSearchInput');
                var inlineBtn = document.getElementById('pjeInlineSearchBtn');
                var phEl = document.getElementById('pjeAnimatedPh');
                var dropPanel = document.getElementById('pjeSearchMegaPanel');
                var dropDefault = document.getElementById('pjeDropDefaultState');
                var dropResultsWrap = document.getElementById('pjeDropResultsWrap');
                var dropGrid = document.getElementById('pjeDropSearchResults');
                var dropTitle = document.getElementById('pjeDropSearchTitle');
                var dropReload = document.getElementById('pjeDropSearchReloadBtn');
                var mainNavEl = document.querySelector('.corp-main-nav');
                if (!wrap || !inlineInp || !dropPanel) return;

                function syncDropMode() {
                    var hasQuery = inlineInp.value.trim().length > 0;
                    if (dropDefault) dropDefault.style.display = hasQuery ? 'none' : 'block';
                    if (dropResultsWrap) dropResultsWrap.style.display = hasQuery ? 'block' : 'none';
                }

                var phIdx2 = 0;
                var phTexts = [
                    'Cari alat bengkelmu...',
                    'Cari: alat kuras oli matic...',
                    'Cari: lift 2 tiang...',
                    'Cari: mesin buka ban...',
                    'Cari: mesin tes bospom...',
                    'Cari: spooring 3D...'
                ];

                function syncPhVisibility() {
                    if (!phEl) return;
                    phEl.classList.toggle('is-hidden', inlineInp.value.length > 0);
                }

                setInterval(function() {
                    if (!phEl || inlineInp.value.length > 0) return;
                    phEl.classList.add('is-switching');
                    setTimeout(function() {
                        phIdx2 = (phIdx2 + 1) % phTexts.length;
                        phEl.textContent = phTexts[phIdx2];
                        phEl.classList.remove('is-switching');
                    }, 260);
                }, 2800);

                function syncDropTop() {
                    if (!mainNavEl) return;
                    var rect = mainNavEl.getBoundingClientRect();
                    dropPanel.style.top = Math.max(0, Math.round(rect.bottom)) + 'px';
                }

                function openSearchDropdown() {
                    if (window.innerWidth < 1024) return;
                    var prodMega = document.getElementById('pjeMegaPanel');
                    var prodItem = document.getElementById('pjeMegaItem');
                    var toolsMega = document.getElementById('pjeToolsMegaPanel');
                    var toolsItem = document.getElementById('pjeToolsMegaItem');
                    if (prodMega) prodMega.classList.remove('is-open');
                    if (prodItem) prodItem.classList.remove('is-open');
                    if (toolsMega) toolsMega.classList.remove('is-open');
                    if (toolsItem) toolsItem.classList.remove('is-open');
                    syncDropTop();
                    syncDropMode();
                    wrap.classList.add('is-open');
                    dropPanel.classList.add('is-open');
                    dropPanel.setAttribute('aria-hidden', 'false');
                    if (inlineInp.value.trim().length > 0) {
                        renderSearchResultsTo(dropGrid, dropTitle, dropReload, inlineInp.value.trim(), false, false);
                    }
                }

                function closeSearchDropdown() {
                    if (!inlineInp.value.trim()) {
                        wrap.classList.remove('is-open');
                    }
                    dropPanel.classList.remove('is-open');
                    dropPanel.setAttribute('aria-hidden', 'true');
                }
                window.closePjeSearchDropdown = function() {
                    closeSearchDropdown();
                    inlineInp.blur();
                };

                var dTimer = null, dLogTimer = null;

                inlineInp.addEventListener('focus', openSearchDropdown);
                inlineInp.addEventListener('input', function() {
                    syncPhVisibility();
                    syncDropMode();
                    openSearchDropdown();
                    var val = inlineInp.value.trim();
                    clearTimeout(dTimer);
                    clearTimeout(dLogTimer);
                    if (!val) return;
                    dTimer = setTimeout(function() {
                        renderSearchResultsTo(dropGrid, dropTitle, dropReload, val, false, false);
                    }, 280);
                    if (val.length >= 3) {
                        dLogTimer = setTimeout(function() {
                            renderSearchResultsTo(dropGrid, dropTitle, dropReload, val, false, true);
                        }, 850);
                    }
                });

                if (inlineBtn) {
                    inlineBtn.addEventListener('click', function() {
                        if (!wrap.classList.contains('is-open') || !inlineInp.value.trim()) {
                            openSearchDropdown();
                            inlineInp.focus();
                        } else if (form) {
                            form.submit();
                        }
                    });
                }

                if (dropReload) {
                    dropReload.addEventListener('click', function() {
                        renderSearchResultsTo(dropGrid, dropTitle, dropReload, '', true, false);
                    });
                }

                document.addEventListener('click', function(e) {
                    if (!wrap.contains(e.target) && !dropPanel.contains(e.target)) {
                        closeSearchDropdown();
                    }
                });

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && dropPanel.classList.contains('is-open')) {
                        closeSearchDropdown();
                        inlineInp.blur();
                    }
                });

                window.addEventListener('scroll', function() {
                    if (dropPanel.classList.contains('is-open')) syncDropTop();
                }, { passive: true });
            })();

            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) closePjeSearchModal();
                });
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal && modal.classList.contains('open')) {
                    closePjeSearchModal();
                }
            });
            if (input) {
                input.addEventListener('input', function() {
                    clearTimeout(timer);
                    clearTimeout(logTimer);
                    var val = input.value.trim();
                    timer = setTimeout(function() {
                        loadPjeSearchProducts(val, false, false);
                    }, 300);
                    if (val.length >= 3) {
                        logTimer = setTimeout(function() {
                            loadPjeSearchProducts(val, false, true);
                        }, 850);
                    }
                });
            }
            if (reloadBtn) {
                reloadBtn.addEventListener('click', function() {
                    loadPjeSearchProducts('', true, false);
                });
            }
        })();

        // Desktop & Tablet Landscape Mega Menu for Produk
        (function() {
            var item = document.getElementById('pjeMegaItem');
            var panel = document.getElementById('pjeMegaPanel');
            if (!item || !panel) return;
            var trigger = item.querySelector('.pje-mega-trigger');
            var mainNavEl = document.querySelector('.corp-main-nav');
            var closeTimer = null;

            function isDesktopOrTabLandscape() {
                return window.innerWidth >= 1024;
            }

            function syncMegaTop() {
                if (!mainNavEl) return;
                var rect = mainNavEl.getBoundingClientRect();
                panel.style.top = Math.max(0, Math.round(rect.bottom)) + 'px';
            }

            function openMega() {
                if (!isDesktopOrTabLandscape()) return;
                clearTimeout(closeTimer);
                var toolsMega = document.getElementById('pjeToolsMegaPanel');
                var toolsItem = document.getElementById('pjeToolsMegaItem');
                var searchMega = document.getElementById('pjeSearchMegaPanel');
                if (toolsMega) toolsMega.classList.remove('is-open');
                if (toolsItem) toolsItem.classList.remove('is-open');
                if (searchMega) searchMega.classList.remove('is-open');
                syncMegaTop();
                item.classList.add('is-open');
                panel.classList.add('is-open');
                panel.setAttribute('aria-hidden', 'false');
                if (trigger) trigger.setAttribute('aria-expanded', 'true');
            }

            window.addEventListener('scroll', function() {
                if (panel.classList.contains('is-open')) syncMegaTop();
            }, { passive: true });
            window.addEventListener('resize', function() {
                if (panel.classList.contains('is-open')) syncMegaTop();
            });

            function scheduleClose() {
                clearTimeout(closeTimer);
                closeTimer = setTimeout(function() {
                    item.classList.remove('is-open');
                    panel.classList.remove('is-open');
                    panel.setAttribute('aria-hidden', 'true');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                }, 140);
            }

            item.addEventListener('mouseenter', openMega);
            item.addEventListener('mouseleave', scheduleClose);
            panel.addEventListener('mouseenter', openMega);
            panel.addEventListener('mouseleave', scheduleClose);

            if (trigger) {
                trigger.addEventListener('click', function(e) {
                    if (!isDesktopOrTabLandscape()) return;
                    if (!panel.classList.contains('is-open')) {
                        e.preventDefault();
                        openMega();
                    }
                });
            }

            document.addEventListener('click', function(e) {
                if (!item.contains(e.target) && !panel.contains(e.target)) {
                    scheduleClose();
                }
            });

            panel.querySelectorAll('.pje-mega-cat-btn').forEach(function(btn) {
                var activateCat = function() {
                    var targetId = btn.getAttribute('data-mega-target');
                    panel.querySelectorAll('.pje-mega-cat-btn').forEach(function(b) {
                        b.classList.toggle('is-active', b === btn);
                    });
                    panel.querySelectorAll('.pje-mega-pane').forEach(function(p) {
                        p.classList.toggle('is-active', p.id === targetId);
                    });
                };
                btn.addEventListener('mouseenter', activateCat);
                btn.addEventListener('click', activateCat);
            });
        })();

        // Desktop & Tablet Landscape Mega Menu for Tools (Konsultan Produk & 3D Showroom)
        (function() {
            var item = document.getElementById('pjeToolsMegaItem');
            var panel = document.getElementById('pjeToolsMegaPanel');
            if (!item || !panel) return;
            var trigger = item.querySelector('.pje-tools-trigger');
            var mainNavEl = document.querySelector('.corp-main-nav');
            var closeTimer = null;

            function isDesktopOrTabLandscape() {
                return window.innerWidth >= 1024;
            }

            function syncToolsTop() {
                if (!mainNavEl) return;
                var rect = mainNavEl.getBoundingClientRect();
                panel.style.top = Math.max(0, Math.round(rect.bottom)) + 'px';
            }

            function openToolsMega() {
                if (!isDesktopOrTabLandscape()) return;
                clearTimeout(closeTimer);
                var prodMega = document.getElementById('pjeMegaPanel');
                var prodItem = document.getElementById('pjeMegaItem');
                var searchMega = document.getElementById('pjeSearchMegaPanel');
                if (prodMega) prodMega.classList.remove('is-open');
                if (prodItem) prodItem.classList.remove('is-open');
                if (searchMega) searchMega.classList.remove('is-open');
                syncToolsTop();
                item.classList.add('is-open');
                panel.classList.add('is-open');
                panel.setAttribute('aria-hidden', 'false');
                if (trigger) trigger.setAttribute('aria-expanded', 'true');
            }

            function scheduleToolsClose() {
                clearTimeout(closeTimer);
                closeTimer = setTimeout(function() {
                    item.classList.remove('is-open');
                    panel.classList.remove('is-open');
                    panel.setAttribute('aria-hidden', 'true');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                }, 140);
            }

            window.addEventListener('scroll', function() {
                if (panel.classList.contains('is-open')) syncToolsTop();
            }, { passive: true });
            window.addEventListener('resize', function() {
                if (panel.classList.contains('is-open')) syncToolsTop();
            });

            item.addEventListener('mouseenter', openToolsMega);
            item.addEventListener('mouseleave', scheduleToolsClose);
            panel.addEventListener('mouseenter', openToolsMega);
            panel.addEventListener('mouseleave', scheduleToolsClose);

            if (trigger) {
                trigger.addEventListener('click', function(e) {
                    if (!isDesktopOrTabLandscape()) return;
                    e.preventDefault();
                    if (panel.classList.contains('is-open')) {
                        scheduleToolsClose();
                    } else {
                        openToolsMega();
                    }
                });
            }

            document.addEventListener('click', function(e) {
                if (!item.contains(e.target) && !panel.contains(e.target)) {
                    scheduleToolsClose();
                }
            });

            panel.querySelectorAll('.pje-tools-cat-btn').forEach(function(btn) {
                btn.addEventListener('mouseenter', function() {
                    var targetId = btn.getAttribute('data-tools-target');
                    panel.querySelectorAll('.pje-tools-cat-btn').forEach(function(b) {
                        b.classList.toggle('is-active', b === btn);
                    });
                    panel.querySelectorAll('.pje-mega-pane').forEach(function(p) {
                        p.classList.toggle('is-active', p.id === targetId);
                    });
                });
            });
        })();

        function toggleCorpMobileSubmenu(btn) {
            if (!btn) return;
            var group = btn.closest('.corp-mob-group');
            if (!group) return;
            var sub = group.querySelector('.corp-mob-submenu');
            var willOpen = !group.classList.contains('is-open');

            // Close sibling open groups cleanly
            document.querySelectorAll('#corp-mobile-drawer .corp-mob-group.is-open').forEach(function (other) {
                if (other !== group) {
                    other.classList.remove('is-open');
                    var otherSub = other.querySelector('.corp-mob-submenu');
                    var otherBtn = other.querySelector('.corp-mob-toggle');
                    if (otherSub) otherSub.style.maxHeight = '0px';
                    if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                }
            });

            if (willOpen) {
                group.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
                if (sub) sub.style.maxHeight = sub.scrollHeight + 'px';
            } else {
                group.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
                if (sub) sub.style.maxHeight = '0px';
            }
        }

        // Desktop dropdown click/touch & outside-close handling
        document.addEventListener('DOMContentLoaded', function () {
            const dropdownItems = document.querySelectorAll('[data-corp-dropdown]');

            function closeAllCorpDropdowns(except = null) {
                dropdownItems.forEach(function (item) {
                    if (item !== except) {
                        item.classList.remove('is-open');
                        item.querySelectorAll('[aria-expanded]').forEach(el => el.setAttribute('aria-expanded', 'false'));
                    }
                });
            }

            dropdownItems.forEach(function (item) {
                const chevronBtn = item.querySelector('.corp-nav-chevron-btn');
                const parentLink = item.querySelector('.corp-nav-parent-trigger');

                if (chevronBtn) {
                    chevronBtn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        const willOpen = !item.classList.contains('is-open');
                        closeAllCorpDropdowns(item);
                        item.classList.toggle('is-open', willOpen);
                        item.querySelectorAll('[aria-expanded]').forEach(el => el.setAttribute('aria-expanded', willOpen ? 'true' : 'false'));
                    });
                }

                if (parentLink) {
                    parentLink.addEventListener('click', function (e) {
                        const isHash = parentLink.getAttribute('data-is-hash') === '1';
                        const isHoverCapable = window.matchMedia && window.matchMedia('(hover: hover)').matches;
                        if (isHash || (!isHoverCapable && !item.classList.contains('is-open'))) {
                            e.preventDefault();
                            e.stopPropagation();
                            const willOpen = !item.classList.contains('is-open');
                            closeAllCorpDropdowns(item);
                            item.classList.toggle('is-open', willOpen);
                            item.querySelectorAll('[aria-expanded]').forEach(el => el.setAttribute('aria-expanded', willOpen ? 'true' : 'false'));
                        }
                    });
                }
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('[data-corp-dropdown]')) {
                    closeAllCorpDropdowns();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeAllCorpDropdowns();
                }
            });
        });

        // Sticky Navbar when scrolling past topbar
        document.addEventListener('DOMContentLoaded', function () {
            const mainNav = document.querySelector('.corp-main-nav');
            const topBar = document.querySelector('.corp-topbar');
            if (!mainNav) return;

            let isPinned = false;
            let spacer = document.createElement('div');
            spacer.style.display = 'none';
            mainNav.parentNode.insertBefore(spacer, mainNav.nextSibling);

            function updateStickyNav() {
                const topBarHeight = topBar ? topBar.offsetHeight : 38;
                if (window.scrollY > topBarHeight) {
                    if (!isPinned) {
                        isPinned = true;
                        spacer.style.height = mainNav.offsetHeight + 'px';
                        spacer.style.display = 'block';
                        mainNav.classList.add('is-sticky');
                    }
                } else {
                    if (isPinned) {
                        isPinned = false;
                        mainNav.classList.remove('is-sticky');
                        spacer.style.display = 'none';
                    }
                }
            }

            window.addEventListener('scroll', updateStickyNav, { passive: true });
            updateStickyNav();
        });
    </script>
@else
    {{-- ══════════════════════════════════════════════════
    HEADER MODEL 1: FLOATING PILL NAVBAR (ORIGINAL)
    ══════════════════════════════════════════════════ --}}
    <style>
        /* ═══════════════════════════════════
               NAVBAR ENTRY ANIMATIONS (Premium)
            ═══════════════════════════════════ */
        @keyframes navDropIn {
            0% {
                opacity: 0;
                transform: translateY(-24px) scale(0.97);
                filter: blur(4px);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        @keyframes navFadeIn {
            0% {
                opacity: 0;
                transform: translateY(-18px) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ═══════════════════════════════════
               NAVBAR LAYOUT
            ═══════════════════════════════════ */
        .pill-navbar-wrapper {
            position: fixed;
            top: 1rem;
            left: 0;
            width: 100%;
            z-index: 999;
            pointer-events: none;
        }

        .pill-navbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            pointer-events: auto;
        }

        /* Shared pill container */
        .nav-pill-box {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 999px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.07), 0 1px 3px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        /* Scrolled State for Navbar Inner */
        .pill-navbar-inner.navbar-scrolled {
            background: #ffffff;
            border-radius: 999px;
            padding: 0.25rem 0.75rem;
            box-shadow: 0 10px 40px rgba(14, 165, 233, 0.12), 0 2px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(14, 165, 233, 0.1);
            gap: 0.5rem;
        }

        .pill-navbar-inner.navbar-scrolled .nav-pill-box {
            box-shadow: none;
            border: none;
            background: transparent;
        }

        /* ── Logo Pill ── */
        .nav-pill-logo {
            padding: 0.25rem 1rem 0.25rem 0.25rem;
            height: 50px;
            text-decoration: none;
            gap: 0.75rem;
            animation: navDropIn 0.9s cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: 0.05s;
        }

        .nav-logo-img-wrap {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            overflow: hidden;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .nav-logo-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 4px;
        }

        .nav-logo-text {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.72rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.25;
            letter-spacing: 0.01em;
        }

        .nav-logo-sub {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.58rem;
            font-weight: 400;
            color: #94a3b8;
            letter-spacing: 0.02em;
        }

        /* ── Menu Links Pill ── */
        .nav-pill-menu {
            padding: 0.3rem;
            gap: 0.1rem;
            animation: navFadeIn 0.95s cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: 0.2s;
        }

        .pill-link {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            transition: color 0.2s, background 0.2s;
            white-space: nowrap;
        }

        .pill-link:hover {
            color: #0A1930;
            background: rgba(10, 25, 48, 0.07);
        }

        .pill-link.active {
            background: #0A1930;
            color: #fff;
            font-weight: 600;
        }

        .pill-nav-item {
            position: relative;
            display: inline-flex;
            align-items: center;
        }

        .pill-dropdown-menu {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            min-width: 240px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 16px 38px rgba(15, 23, 42, 0.14);
            padding: 0.45rem;
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(8px);
            transition: opacity 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                        visibility 0.24s;
        }

        .pill-nav-item::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 100%;
            height: 12px;
        }

        @media (hover: hover) {
            .pill-nav-item:hover > .pill-dropdown-menu {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
                pointer-events: auto;
            }
        }

        .pill-nav-item.is-open > .pill-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .pill-dropdown-link {
            display: block;
            padding: 0.55rem 0.9rem;
            border-radius: 10px;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            transition: background 0.18s, color 0.18s;
        }

        .pill-dropdown-link:hover,
        .pill-dropdown-link.active {
            background: #F1F5F9;
            color: #0A1930;
        }

        /* ── Action Buttons Pill ── */
        .nav-pill-actions {
            padding: 0.3rem;
            gap: 0.3rem;
            animation: navFadeIn 1s cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: 0.35s;
        }

        .pill-btn {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            padding: 0.45rem 1.1rem;
            border-radius: 999px;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .pill-btn-outline {
            color: #475569;
            background: transparent;
        }

        .pill-btn-outline:hover {
            background: rgba(0, 0, 0, 0.04);
        }

        .pill-btn-solid {
            background:
                {{ $headerAccent }}
                !important;
            color: #fff !important;
            box-shadow: 0 2px 10px
                {{ $headerAccent }}
                48 !important;
        }

        .pill-btn-solid:hover {
            background:
                {{ $headerHover }}
                !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px
                {{ $headerHover }}
                60 !important;
        }

        /* ── Mobile ── */
        .mobile-menu-btn {
            display: none;
            background: #fff;
            border: none;
            border-radius: 999px;
            width: 46px;
            height: 46px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.07);
            color: #0A1930;
            pointer-events: auto;
            animation: navDropIn 0.9s cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: 0.05s;
        }

        #mobile-drawer.open {
            transform: translateX(0) !important;
        }

        @media (max-width: 991px) {

            .nav-pill-menu,
            .nav-pill-actions {
                display: none;
            }

            .mobile-menu-btn {
                display: flex;
            }
        }
    </style>

    <div class="pill-navbar-wrapper" id="mainNavbar">
        <div class="pill-navbar-inner">

            {{-- ── Logo Pill ── --}}
            <a href="{{ route('home') }}" class="nav-pill-box nav-pill-logo">
                <div class="nav-logo-img-wrap">
                    @if($logo)
                        <img src="{{ asset('storage/' . $logo) }}" alt="{{ $companyName }}" loading="eager" decoding="async" fetchpriority="high">
                    @else
                        <span style="font-weight:800;color:{{ $headerAccent }};font-size:1rem;">{{ $companyName }}</span>
                    @endif
                </div>
                <div>
                    <div class="nav-logo-text">{{ $companyName }}</div>
                    @if($companyTagline)
                        <div class="nav-logo-sub">{{ $companyTagline }}</div>
                    @endif
                </div>
            </a>

            {{-- ── Navigation Links ── --}}
            <nav class="nav-pill-box nav-pill-menu">
                @foreach($headerMenus as $link)
                    @if(($link['show'] ?? '1') == '1' || ($link['show'] ?? true) === true || ($link['show'] ?? '1') === 'on')
                        @php
                            $targetUrl = $resolveNavUrl($link['url'] ?? '#');
                            $children = is_array($link['children'] ?? null) ? array_values(array_filter($link['children'], fn($c) => !empty(trim((string)($c['label'] ?? ''))))) : [];
                            $hasChildren = count($children) > 0;
                            $isActive = ($targetUrl !== '#' && ($currentUrl == $targetUrl || $currentUrl == url($targetUrl)));
                        @endphp
                        @if($hasChildren)
                            <div class="pill-nav-item" data-pill-dropdown>
                                <a href="{{ $targetUrl }}"
                                    class="pill-link {{ $isActive ? 'active' : '' }}"
                                    onclick="if(this.getAttribute('href') === '#'){ event.preventDefault(); this.closest('.pill-nav-item').classList.toggle('is-open'); }"
                                    style="display:inline-flex;align-items:center;gap:0.3rem;">
                                    <span>{{ $link['label'] ?? 'Menu' }}</span>
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                        <polyline points="6 9 12 15 18 9"/>
                                    </svg>
                                </a>
                                <div class="pill-dropdown-menu">
                                    @foreach($children as $child)
                                        @php $childUrl = $resolveNavUrl($child['url'] ?? '#'); @endphp
                                        <a href="{{ $childUrl }}" class="pill-dropdown-link {{ ($childUrl !== '#' && ($currentUrl == $childUrl || $currentUrl == url($childUrl))) ? 'active' : '' }}">
                                            {{ $child['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <a href="{{ $targetUrl }}"
                                class="pill-link {{ $isActive ? 'active' : '' }}">
                                {{ $link['label'] ?? 'Menu' }}
                            </a>
                        @endif
                    @endif
                @endforeach
            </nav>

            {{-- ── CTA Actions ── --}}
            @if(($headerCtaShow ?? '1') == '1' || ($headerCtaShow ?? '1') === 'on')
                <div class="nav-pill-box nav-pill-actions">
                    @if($headerCtaType === 'wa')
                        @php
                            $waVal = $waNav ? $waNav->nomor_wa : (\App\Models\Setting::get('company_whatsapp') ?? '6282134000565');
                            $waNumber = preg_replace('/[^0-9]/', '', $waVal);
                            if (str_starts_with($waNumber, '0')) {
                                $waNumber = '62' . substr($waNumber, 1);
                            }
                        @endphp
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" class="pill-btn pill-btn-solid"
                            style="display:flex;align-items:center;gap:0.4rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            {{ $headerCtaText }}
                        </a>
                    @else
                        <a href="{{ $headerCtaUrl }}" class="pill-btn pill-btn-solid">{{ $headerCtaText }}</a>
                    @endif
                </div>
            @endif

            {{-- ── Mobile Toggle ── --}}
            <button class="mobile-menu-btn" onclick="document.getElementById('mobile-drawer').classList.add('open')"
                aria-label="Menu">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    {{-- ── Mobile Drawer ── --}}
    <div id="mobile-drawer"
        style="position:fixed;inset:0;background:rgba(255,255,255,0.98);backdrop-filter:blur(16px);z-index:9999;display:flex;flex-direction:column;padding:2rem;transform:translateX(100%);transition:transform 0.4s cubic-bezier(0.22,1,0.36,1);">
        <button aria-label="Tutup Menu" onclick="document.getElementById('mobile-drawer').classList.remove('open')"
            style="position:absolute;top:1.25rem;right:1.25rem;background:transparent;border:none;color:#475569;cursor:pointer;">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M18 6L6 18M6 6l12 12" />
            </svg>
        </button>
        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:2.5rem;">
            @if($logo)
                <img src="{{ asset('storage/' . $logo) }}" alt="{{ $companyName }}" style="height:38px;object-fit:contain;" loading="eager" decoding="async" fetchpriority="high">
            @else
                <span style="font-weight:800;color:{{ $headerAccent }};font-size:1.4rem;">{{ $companyName }}</span>
            @endif
        </div>
        <nav style="display:flex;flex-direction:column;gap:0.85rem;overflow-y:auto;">
            @foreach($headerMenus as $link)
                @if(($link['show'] ?? '1') == '1' || ($link['show'] ?? true) === true || ($link['show'] ?? '1') === 'on')
                    @php
                        $targetUrl = $resolveNavUrl($link['url'] ?? '#');
                        $children = is_array($link['children'] ?? null) ? array_values(array_filter($link['children'], fn($c) => !empty(trim((string)($c['label'] ?? ''))))) : [];
                    @endphp
                    <div>
                        <a href="{{ $targetUrl }}"
                            style="font-family:'Montserrat',sans-serif;font-size:1.1rem;font-weight:600;color:{{ ($targetUrl !== '#' && ($currentUrl == $targetUrl || $currentUrl == url($targetUrl))) ? '#0A1930' : '#1e293b' }};text-decoration:none;transition:color .2s;">
                            {{ $link['label'] ?? 'Menu' }}
                        </a>
                        @if(count($children) > 0)
                            <div style="display:flex;flex-direction:column;gap:0.4rem;margin:0.4rem 0 0 0.75rem;padding-left:0.75rem;border-left:2px solid #E2E8F0;">
                                @foreach($children as $child)
                                    <a href="{{ $resolveNavUrl($child['url'] ?? '#') }}"
                                        style="font-family:'Montserrat',sans-serif;font-size:0.9rem;font-weight:500;color:#475569;text-decoration:none;">
                                        {{ $child['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </nav>
        <div style="margin-top:auto;">
            @if(($headerCtaShow ?? '1') == '1' || ($headerCtaShow ?? '1') === 'on')
                @if($headerCtaType === 'wa')
                    @php
                        $waValMobile = $waNav ? $waNav->nomor_wa : (\App\Models\Setting::get('company_whatsapp') ?? \App\Models\Setting::get('phone') ?? '082241162788');
                        $waNumberMobile = preg_replace('/[^0-9]/', '', $waValMobile);
                        if (str_starts_with($waNumberMobile, '0')) {
                            $waNumberMobile = '62' . substr($waNumberMobile, 1);
                        }
                    @endphp
                    <a href="https://wa.me/{{ $waNumberMobile }}" target="_blank"
                        style="display:block;background:{{ $headerAccent }};color:#fff;text-align:center;padding:.875rem;border-radius:999px;font-family:'Montserrat',sans-serif;font-weight:600;text-decoration:none;box-shadow:0 4px 14px {{ $headerAccent }}48;">
                        {{ $headerCtaText }}
                    </a>
                @else
                    <a href="{{ $headerCtaUrl }}"
                        style="display:block;background:{{ $headerAccent }};color:#fff;text-align:center;padding:.875rem;border-radius:999px;font-family:'Montserrat',sans-serif;font-weight:600;text-decoration:none;box-shadow:0 4px 14px {{ $headerAccent }}48;">
                        {{ $headerCtaText }}
                    </a>
                @endif
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navbar = document.querySelector('.pill-navbar-inner');
            if (navbar) {
                window.addEventListener('scroll', function () {
                    if (window.scrollY > 50) {
                        navbar.classList.add('navbar-scrolled');
                    } else {
                        navbar.classList.remove('navbar-scrolled');
                    }
                });
            }
        });
    </script>
@endif