@extends('layouts.app')
@section('content')

    <style>
        :root {
            --c-bg: #ffffff;
            --c-surface: #f8fafc;
            --c-border: #e2e8f0;
            --c-text: #0f172a;
            --c-muted: #64748b;
            --c-blue: #0084ff;
        }

        html, body {
            background-color: #ffffff;
            overflow-x: clip;
            max-width: 100%;
        }

        .sv-catalog-wrap {
            max-width: 1340px;
            width: 100%;
            box-sizing: border-box;
            margin: 0 auto;
            padding: 0.75rem 1.5rem 4.5rem;
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            gap: 2rem;
            align-items: start;
        }
        .sv-breadcrumb-bar {
            max-width: 1340px;
            width: 100%;
            box-sizing: border-box;
            margin: 0 auto;
            padding: 1.15rem 1.5rem 0.25rem;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.45rem;
            font-size: 0.8rem;
            color: #64748b;
        }
        .sv-breadcrumb-bar a {
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.15s ease;
        }
        .sv-breadcrumb-bar a:hover {
            color: #0084ff;
        }
        .sv-breadcrumb-bar .sv-bc-sep {
            color: #cbd5e1;
        }
        .sv-breadcrumb-bar .sv-bc-curr {
            color: #0f172a;
            font-weight: 600;
        }
        .sv-sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        /* Left Vertical Category Sidebar */
        .sv-sidebar {
            position: sticky;
            top: 90px;
            min-width: 0;
            max-width: 100%;
            box-sizing: border-box;
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 16px;
            padding: 1.15rem 0.9rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        }
        .sv-sidebar-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0f172a;
            padding: 0 0.5rem 0.75rem;
            margin: 0 0 0.6rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sv-sidebar-list {
            list-style: none;
            margin: 0;
            padding: 0 4px 0 0;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            max-height: calc(100vh - 190px);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .sv-sidebar-list::-webkit-scrollbar {
            width: 4px;
        }
        .sv-sidebar-list::-webkit-scrollbar-track {
            background: transparent;
        }
        .sv-sidebar-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }
        .sv-sidebar-list::-webkit-scrollbar-thumb:hover {
            background: #0084ff;
        }
        .sv-sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.5rem 0.6rem;
            border-radius: 10px;
            text-decoration: none;
            color: #334155;
            font-size: 0.81rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }
        .sv-sidebar-link:hover {
            background: #f8fafc;
            color: #0f172a;
        }
        .sv-sidebar-link.is-active {
            background: #eff6ff;
            color: #0084ff;
            font-weight: 700;
            border-color: rgba(0, 132, 255, 0.2);
        }
        .sv-sidebar-thumb {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            padding: 3px;
        }
        .sv-sidebar-link.is-active .sv-sidebar-thumb {
            border-color: rgba(0, 132, 255, 0.35);
            background: #ffffff;
        }
        .sv-sidebar-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .sv-sidebar-name {
            flex: 1;
            min-width: 0;
            line-height: 1.3;
        }
        .sv-sidebar-count {
            font-size: 0.7rem;
            font-weight: 600;
            color: #94a3b8;
            flex-shrink: 0;
        }
        .sv-sidebar-link.is-active .sv-sidebar-count {
            color: #0084ff;
        }

        /* Right Main Area */
        .sv-main {
            min-width: 0;
        }
        .sv-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.35rem;
            flex-wrap: wrap;
        }
        .sv-grid-count {
            font-size: 0.84rem;
            color: #64748b;
            margin: 0;
        }
        .sv-grid-count strong {
            color: #0f172a;
            font-weight: 700;
        }
        .sv-search-form {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            max-width: 360px;
            height: 42px;
            border-radius: 999px;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            padding: 2px 3px 2px 0;
            overflow: hidden;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .sv-search-form:hover,
        .sv-search-form:focus-within {
            border-color: #0084ff;
            box-shadow: 0 6px 20px rgba(0, 132, 255, 0.14);
        }
        .sv-search-input-box {
            position: relative;
            flex: 1;
            min-width: 0;
            height: 100%;
        }
        .sv-search-input {
            width: 100%;
            height: 100%;
            padding: 0 0.5rem 0 1.1rem;
            border: none;
            background: transparent;
            font-size: 0.82rem;
            font-weight: 500;
            color: #0f172a;
            outline: none;
        }
        .sv-search-ph {
            position: absolute;
            left: 1.1rem;
            right: 0.35rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.8rem;
            color: #94a3b8;
            pointer-events: none;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: opacity 0.28s ease, transform 0.28s ease;
        }
        .sv-search-ph.is-switching {
            opacity: 0;
            transform: translateY(-75%);
        }
        .sv-search-ph.is-hidden {
            opacity: 0 !important;
        }
        .sv-search-clear {
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            display: none;
            padding: 4px 6px;
            flex-shrink: 0;
            transition: color 0.15s ease;
        }
        .sv-search-clear:hover {
            color: #0f172a;
        }
        .sv-search-go {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: none;
            background: #0084ff;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .sv-search-go:hover {
            background: #006ce0;
            transform: scale(1.04);
        }

        /* Minimalist E-Commerce Product Grid */
        .sv-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.15rem;
        }
        .sv-card {
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 14px;
            padding: 0.75rem;
            text-decoration: none;
            transition: all 0.24s ease;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .sv-card:hover {
            transform: translateY(-3px);
            border-color: #bfdbfe;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }
        .sv-card-thumb {
            width: 100%;
            aspect-ratio: 1 / 1;
            background: #f8fafc;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.85rem;
            margin-bottom: 0.8rem;
            overflow: hidden;
        }
        .sv-card-thumb img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }
        .sv-card:hover .sv-card-thumb img {
            transform: scale(1.04);
        }
        .sv-card-body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 0 0.2rem 0.15rem;
        }
        .sv-card-title {
            font-size: 0.84rem;
            font-weight: 500;
            line-height: 1.4;
            color: #0f172a;
            margin: 0 0 0.45rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.35rem;
        }
        .sv-card-rating {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 0.35rem;
            flex-wrap: wrap;
        }
        .sv-card-stars {
            display: inline-flex;
            align-items: center;
            gap: 1px;
        }
        .sv-card-reviews {
            font-size: 0.72rem;
            font-weight: 600;
            color: #64748b;
        }
        .sv-card-meta {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.71rem;
            color: #64748b;
            margin-bottom: 0.65rem;
        }
        .sv-card-meta svg {
            color: #94a3b8;
            flex-shrink: 0;
        }
        .sv-card-meta span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sv-card-action {
            margin-top: auto;
            padding-top: 0.5rem;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }
        .sv-card-detail-btn {
            font-size: 0.74rem;
            font-weight: 700;
            color: #0084ff;
            transition: transform 0.2s ease;
        }
        .sv-card:hover .sv-card-detail-btn {
            transform: translateX(3px);
        }

        .sv-empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 3.5rem 1rem;
            color: #64748b;
            background: #f8fafc;
            border-radius: 14px;
        }
        .sv-empty svg {
            width: 40px;
            height: 40px;
            color: #94a3b8;
            margin-bottom: 0.75rem;
        }

        /* Skeleton & Infinite End */
        .sv-skeleton-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.15rem;
            margin-top: 1.15rem;
        }
        .sv-skeleton-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 14px;
            padding: 0.75rem;
        }
        .sv-shimmer {
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 200% 100%;
            animation: svShimmer 1.3s infinite;
            border-radius: 8px;
        }
        @keyframes svShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        .sv-skel-img { height: 176px; margin-bottom: 0.75rem; }
        .sv-skel-title { height: 14px; width: 88%; margin-bottom: 0.45rem; }
        .sv-skel-meta { height: 12px; width: 60%; }
        .sv-infinite-end {
            justify-content: center;
            padding: 2rem 0 0.5rem;
            font-size: 0.8rem;
            color: #94a3b8;
        }
        .sv-fade-in {
            animation: svFadeIn 0.3s ease forwards;
        }
        @keyframes svFadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 1199px) {
            .sv-grid,
            .sv-skeleton-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @media (max-width: 991px) {
            .sv-catalog-wrap {
                grid-template-columns: minmax(0, 1fr);
                gap: 1.15rem;
                padding: 1.25rem 0.9rem 3.5rem;
            }
            .sv-sidebar {
                position: static;
                width: 100%;
                max-width: 100%;
                overflow: hidden;
                padding: 0.75rem;
            }
            .sv-sidebar-title {
                padding: 0 0.25rem 0.45rem;
                margin-bottom: 0.5rem;
            }
            .sv-sidebar-list {
                flex-direction: row;
                max-height: none;
                overflow-y: hidden;
                overflow-x: auto;
                width: 100%;
                gap: 0.5rem;
                padding: 0 0 0.35rem;
                scrollbar-width: thin;
            }
            .sv-sidebar-list::-webkit-scrollbar { display: none; }
            .sv-sidebar-link {
                flex: 0 0 auto;
                white-space: nowrap;
                background: #f8fafc;
                border-color: #e2e8f0;
                padding: 0.42rem 0.7rem;
            }
            .sv-sidebar-name {
                flex: initial;
            }
            .sv-search-form {
                max-width: 100%;
            }
        }
        @media (max-width: 640px) {
            .sv-grid,
            .sv-skeleton-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.75rem;
            }
            .sv-card {
                padding: 0.55rem;
                border-radius: 12px;
            }
            .sv-card-thumb {
                aspect-ratio: 1 / 1;
                padding: 0.55rem;
            }
            .sv-card-title {
                font-size: 0.78rem;
                min-height: 2.15rem;
            }
            .sv-card-reviews,
            .sv-card-meta {
                font-size: 0.68rem;
            }
        }
    </style>

    @php
        $currentCat = $activeCategory ?? ($categories->firstWhere('slug', request('category')));
        $rawHeroLabel = $currentCat ? $currentCat->name : ($settings['page_product_hero_label'] ?? 'Produk Kami');
        $lowerLabel = strtolower(trim($rawHeroLabel));
        if (str_contains($lowerLabel, 'produk') || str_contains($lowerLabel, 'katalog') || $lowerLabel === 'layanan kami' || $lowerLabel === 'layanan & produk' || empty($lowerLabel)) {
            $pageHeroTitle = $currentCat ? $currentCat->name : 'Produk Kami';
        } else {
            $pageHeroTitle = (ctype_upper(str_replace([' ', '&', '-', '_', '/'], '', $rawHeroLabel))) ? ucwords(strtolower($rawHeroLabel)) : $rawHeroLabel;
        }

        $crumbs = [['label' => 'Beranda', 'url' => route('home')]];
        if ($currentCat) {
            $crumbs[] = ['label' => 'Produk', 'url' => route('products')];
            $crumbs[] = ['label' => $currentCat->name];
        } else {
            $crumbs[] = ['label' => 'Produk'];
        }

        $catThumbs = [
            'air-compressor-135739'                => 'images/prod-compressor.png',
            'air-conditioning-system-135899'       => 'images/prod-ac-recycler.png',
            'peralatan-bengkel-553749'             => 'images/cat-peralatan-bengkel.png',
            'peralatan-body-repair-135865'         => 'images/cat-body-repair.png',
            'peralatan-cuci-mobil-motor-135757'    => 'images/cat-car-wash.png',
            'peralatan-hidrolik-556607'            => 'images/cat-hidrolik.png',
            'peralatan-oil-grease-pumps-556618'    => 'images/cat-oil-grease.png',
            'peralatan-perbaikan-ban-556628'       => 'images/cat-perbaikan-ban.png',
            'peralatan-tune-up-556637'             => 'images/cat-tune-up.png',
            'two-post-lift-556588'                 => 'images/cat-two-post-lift.png',
            'four-post-lift-556594'                => 'images/cat-four-post-lift.png',
            'scissor-lift-556598'                  => 'images/pje-about-lift.png',
            'mesin-balancing-wheel-balancer-556657'=> 'images/prod-wheel-balancer.png',
            'mesin-pembuka-ban-tyre-changer-556669'=> 'images/prod-tyre-changer.png',
            'mesin-spooring-wheel-alignment-556680'=> 'images/prod-spooring.png',
            'pompa-nitrogen-nitrogen-generator-556693' => 'images/prod-nitrogen.png',
        ];
        $allCatalogCount = \App\Models\Service::active()->catalog()->count();
    @endphp

    <nav class="sv-breadcrumb-bar" aria-label="Breadcrumb">
        @foreach($crumbs as $idx => $crumb)
            @if($idx > 0)
                <span class="sv-bc-sep">/</span>
            @endif
            @if(!empty($crumb['url']))
                <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
            @else
                <span class="sv-bc-curr">{{ $crumb['label'] }}</span>
            @endif
        @endforeach
    </nav>
    <h1 class="sv-sr-only">{{ $pageHeroTitle }}</h1>

    <section class="sv-catalog-wrap">
        {{-- Left Vertical Category Sidebar --}}
        <aside class="sv-sidebar" aria-label="Kategori Produk">
            <div class="sv-sidebar-title">
                <span>Kategori Produk</span>
                <span style="font-size:0.75rem;color:#94a3b8;font-weight:600;">{{ $categories->count() }}</span>
            </div>
            <ul class="sv-sidebar-list">
                <li>
                    <a href="{{ route('products') }}" class="sv-sidebar-link {{ !$currentCat ? 'is-active' : '' }}">
                        <span class="sv-sidebar-thumb">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                            </svg>
                        </span>
                        <span class="sv-sidebar-name">Semua Produk</span>
                        <span class="sv-sidebar-count">{{ $allCatalogCount }}</span>
                    </a>
                </li>
                @foreach($categories as $cat)
                    @php
                        $catCount = $cat->services()->where('is_active', true)->where('show_in_catalog', true)->count();
                        $isActive = ($currentCat && $currentCat->slug === $cat->slug);
                        $thumbRel = $catThumbs[$cat->slug] ?? 'images/pje-about-lift.png';
                    @endphp
                    <li>
                        <a href="{{ route('products.category', $cat->slug) }}"
                           class="sv-sidebar-link {{ $isActive ? 'is-active' : '' }}">
                            <span class="sv-sidebar-thumb">
                                <img src="{{ asset($thumbRel) }}" alt="{{ $cat->name }}" loading="lazy">
                            </span>
                            <span class="sv-sidebar-name">{{ $cat->name }}</span>
                            <span class="sv-sidebar-count">{{ $catCount }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>

        {{-- Right Main Product Grid --}}
        <div class="sv-main">
            <div class="sv-topbar">
                <p class="sv-grid-count">
                    Menampilkan <strong>{{ $services->firstItem() ?? 0 }}–{{ $services->lastItem() ?? 0 }}</strong>
                    dari <strong>{{ $services->total() }}</strong> produk
                </p>

                <form id="productSearchForm" class="sv-search-form" onsubmit="event.preventDefault(); window.triggerSearch(true);">
                    <div class="sv-search-input-box">
                        <input type="text" id="productSearchInput" class="sv-search-input"
                               value="{{ request('q') }}" autocomplete="off" aria-label="Cari produk bengkel">
                        <span class="sv-search-ph {{ request('q') ? 'is-hidden' : '' }}" id="svAnimatedPh">Cari alat bengkelmu...</span>
                    </div>
                    <button type="button" id="productSearchClear" class="sv-search-clear" title="Hapus pencarian">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                    <button type="submit" class="sv-search-go" aria-label="Cari Produk">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="M21 21l-4.35-4.35"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="sv-grid" id="productsGrid">
                @include('services._items', ['services' => $services])
            </div>

            <div id="infiniteSentinel" style="height: 20px; margin-top: 1.5rem;"></div>

            <div id="infiniteSkeleton" style="display: none;">
                <div class="sv-skeleton-grid">
                    @for($k = 0; $k < 4; $k++)
                        <div class="sv-skeleton-card">
                            <div class="sv-skel-img sv-shimmer"></div>
                            <div class="sv-skel-title sv-shimmer"></div>
                            <div class="sv-skel-meta sv-shimmer"></div>
                        </div>
                    @endfor
                </div>
            </div>

            <div id="infiniteEnd" class="sv-infinite-end"
                style="{{ !$services->hasMorePages() && $services->total() > 0 ? 'display:flex;' : 'display:none;' }}">
                <span>Semua produk telah ditampilkan</span>
            </div>
        </div>
    </section>

    @include('components.client-marquee')

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const grid = document.getElementById('productsGrid');
                const sentinel = document.getElementById('infiniteSentinel');
                const skeleton = document.getElementById('infiniteSkeleton');
                const endNotice = document.getElementById('infiniteEnd');
                const searchInput = document.getElementById('productSearchInput');
                const searchClear = document.getElementById('productSearchClear');
                const gridCount = document.querySelector('.sv-grid-count');

                let nextPageUrl = @json($services->nextPageUrl());
                let isLoading = false;
                let searchDebounceTimer = null;
                let searchLogTimer = null;

                const svAnimatedPh = document.getElementById('svAnimatedPh');
                const svPlaceholders = [
                    'Cari alat bengkelmu...',
                    'Cari: alat kuras oli matic...',
                    'Cari: lift 2 tiang...',
                    'Cari: mesin buka ban...',
                    'Cari: mesin tes bospom...',
                    'Cari: spooring 3D...'
                ];
                let svPhIdx = 0;
                function syncSvPhVisibility() {
                    if (svAnimatedPh && searchInput) {
                        svAnimatedPh.classList.toggle('is-hidden', searchInput.value.length > 0);
                    }
                }
                syncSvPhVisibility();
                if (svAnimatedPh && searchInput) {
                    setInterval(() => {
                        if (searchInput.value.length > 0) return;
                        svAnimatedPh.classList.add('is-switching');
                        setTimeout(() => {
                            svPhIdx = (svPhIdx + 1) % svPlaceholders.length;
                            svAnimatedPh.textContent = svPlaceholders[svPhIdx];
                            svAnimatedPh.classList.remove('is-switching');
                        }, 260);
                    }, 2800);
                    searchInput.addEventListener('input', syncSvPhVisibility);
                }

                function updateClearButton() {
                    if (searchClear && searchInput) {
                        searchClear.style.display = searchInput.value.trim().length > 0 ? 'inline-flex' : 'none';
                    }
                }
                updateClearButton();

                window.triggerSearch = function (shouldLog = false) {
                    const query = searchInput ? searchInput.value.trim() : '';
                    updateClearButton();

                    const url = new URL(window.location.href);
                    if (query) {
                        url.searchParams.set('q', query);
                    } else {
                        url.searchParams.delete('q');
                    }
                    url.searchParams.delete('page');
                    window.history.replaceState({}, '', url.toString());

                    url.searchParams.set('ajax', '1');
                    if (shouldLog && query.length >= 3) {
                        url.searchParams.set('log', '1');
                    }
                    if (skeleton) skeleton.style.display = 'block';
                    if (endNotice) endNotice.style.display = 'none';

                    fetch(url.toString(), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (skeleton) skeleton.style.display = 'none';
                            if (grid) grid.innerHTML = data.html;
                            if (gridCount && data.countText) gridCount.innerHTML = data.countText;
                            nextPageUrl = data.nextPageUrl;

                            if (!data.hasMorePages && data.total > 0) {
                                if (endNotice) endNotice.style.display = 'flex';
                            } else {
                                if (endNotice) endNotice.style.display = 'none';
                            }
                        })
                        .catch(err => {
                            console.error('Search error:', err);
                            if (skeleton) skeleton.style.display = 'none';
                        });
                };

                if (searchInput) {
                    searchInput.addEventListener('input', function () {
                        updateClearButton();
                        clearTimeout(searchDebounceTimer);
                        clearTimeout(searchLogTimer);
                        searchDebounceTimer = setTimeout(() => window.triggerSearch(false), 300);
                        if (searchInput.value.trim().length >= 3) {
                            searchLogTimer = setTimeout(() => window.triggerSearch(true), 850);
                        }
                    });
                }

                if (searchClear) {
                    searchClear.addEventListener('click', function () {
                        if (searchInput) {
                            searchInput.value = '';
                            searchInput.focus();
                            window.triggerSearch();
                        }
                    });
                }

                function loadMoreProducts() {
                    if (!nextPageUrl || isLoading) return;
                    isLoading = true;
                    if (skeleton) skeleton.style.display = 'block';

                    const fetchUrl = new URL(nextPageUrl, window.location.origin);
                    fetchUrl.searchParams.set('ajax', '1');

                    fetch(fetchUrl.toString(), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                        .then(res => res.json())
                        .then(data => {
                            isLoading = false;
                            if (skeleton) skeleton.style.display = 'none';

                            if (data.html && grid) {
                                const tempDiv = document.createElement('div');
                                tempDiv.innerHTML = data.html;
                                const newCards = tempDiv.querySelectorAll('.sv-card');
                                newCards.forEach(card => {
                                    card.classList.add('sv-fade-in');
                                    grid.appendChild(card);
                                });
                            }

                            if (gridCount && data.countText) gridCount.innerHTML = data.countText;
                            nextPageUrl = data.nextPageUrl;

                            if (!data.hasMorePages) {
                                if (endNotice) endNotice.style.display = 'flex';
                            }
                        })
                        .catch(err => {
                            console.error('Infinite scroll error:', err);
                            isLoading = false;
                            if (skeleton) skeleton.style.display = 'none';
                        });
                }

                if ('IntersectionObserver' in window && sentinel) {
                    const observer = new IntersectionObserver(entries => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting && nextPageUrl && !isLoading) {
                                loadMoreProducts();
                            }
                        });
                    }, {
                        root: null,
                        rootMargin: '400px 0px',
                        threshold: 0.05
                    });
                    observer.observe(sentinel);
                }
            });
        </script>
    @endpush
@endsection
