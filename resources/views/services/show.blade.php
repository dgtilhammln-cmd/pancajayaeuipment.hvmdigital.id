@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}">

    <style>
        html,
        body {
            overflow-x: clip;
            max-width: 100%;
        }

        .sh-page {
            background: #f8fafc;
            padding: 2.25rem 0 4.5rem;
            overflow-x: clip;
            max-width: 100%;
        }

        .sh-wrap {
            max-width: 1180px;
            width: 100%;
            box-sizing: border-box;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Breadcrumb */
        .sh-breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
            font-size: 0.78rem;
            color: #64748b;
            margin-bottom: 1.15rem;
        }

        .sh-breadcrumb a {
            color: #64748b;
            text-decoration: none;
        }

        .sh-breadcrumb a:hover {
            color: #0084ff;
        }

        .sh-breadcrumb-current {
            color: #0f172a;
            font-weight: 500;
        }

        /* Main Top Showcase Card (Unified White Card like Reference) */
        .sh-main-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
            margin-bottom: 1.5rem;
        }

        .sh-top-grid {
            display: grid;
            grid-template-columns: 420px minmax(0, 1fr);
            gap: 2rem;
            align-items: start;
        }

        /* Left 1:1 Gallery */
        .sh-gallery-wrap {
            position: relative;
            min-width: 0;
            max-width: 100%;
        }

        .sh-swiper-main {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 14px;
            overflow: hidden;
            cursor: zoom-in;
        }

        .sh-swiper-main .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            box-sizing: border-box;
        }

        .sh-swiper-main .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sh-swiper-main .swiper-button-next,
        .sh-swiper-main .swiper-button-prev {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.92);
            color: #0f172a;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
        }

        .sh-swiper-main .swiper-button-next::after,
        .sh-swiper-main .swiper-button-prev::after {
            font-size: 13px;
            font-weight: 800;
        }

        .sh-float-back {
            position: absolute;
            top: 0.75rem;
            left: 0.75rem;
            z-index: 5;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
        }

        .sh-float-back:hover {
            color: #0084ff;
            border-color: #0084ff;
        }

        .sh-swiper-thumbs {
            margin-top: 0.65rem;
        }

        .sh-swiper-thumbs .swiper-slide {
            width: 72px;
            height: 72px;
            aspect-ratio: 1 / 1;
            border-radius: 10px;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            padding: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.7;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .sh-swiper-thumbs .swiper-slide-thumb-active {
            opacity: 1;
            border-color: #0084ff;
            background: #ffffff;
        }

        .sh-swiper-thumbs .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Right Summary Column */
        .sh-info-col {
            display: flex;
            flex-direction: column;
            min-width: 0;
            max-width: 100%;
        }

        .sh-cat-pill {
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            background: #eff6ff;
            color: #0084ff;
            font-size: 0.73rem;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 0.65rem;
        }

        .sh-h1 {
            font-size: clamp(1.25rem, 2.1vw, 1.65rem);
            font-weight: 500;
            line-height: 1.32;
            letter-spacing: -0.015em;
            color: #0f172a;
            margin: 0 0 0.6rem;
        }

        .sh-rating-row {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 1rem;
        }

        .sh-stars {
            display: inline-flex;
            align-items: center;
            gap: 2px;
        }

        /* Clean Editorial Summary Lead (no colored callout box) */
        .sh-summary-lead {
            padding-bottom: 1.1rem;
            margin-bottom: 1.1rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.86rem;
            color: #475569;
            line-height: 1.65;
        }

        .sh-summary-price {
            font-size: 1.35rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.35rem;
        }

        .sh-meta-rows {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            margin-bottom: 1.35rem;
            font-size: 0.82rem;
        }

        .sh-meta-row {
            display: grid;
            grid-template-columns: 115px minmax(0, 1fr);
            gap: 0.75rem;
            align-items: start;
        }

        .sh-meta-label {
            color: #64748b;
            font-weight: 500;
        }

        .sh-meta-val {
            color: #0f172a;
            font-weight: 500;
            line-height: 1.45;
        }

        .sh-cta-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .sh-btn-outline-blue {
            flex: 1;
            min-width: 170px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: #eff6ff;
            color: #0084ff;
            border: 1.5px solid #0084ff;
            border-radius: 999px;
            padding: 0.75rem 1.25rem;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .sh-btn-outline-blue:hover {
            background: #dbeafe;
            color: #006ce0;
        }

        .sh-btn-solid-blue {
            flex: 1;
            min-width: 185px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #0084ff 0%, #0066cc 100%);
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 0.78rem 1.35rem;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(0, 132, 255, 0.22);
            transition: all 0.2s;
        }

        .sh-btn-solid-blue:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(0, 132, 255, 0.3);
        }

        .sh-market-links {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.85rem;
        }

        .sh-market-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.42rem 0.85rem;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            font-size: 0.76rem;
            font-weight: 600;
            text-decoration: none;
        }

        .sh-market-pill:hover {
            border-color: #0084ff;
            color: #0084ff;
        }

        /* Tabbed Detail Card (100% Reference Style) */
        .sh-tabs-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
            margin-bottom: 2.5rem;
        }

        .sh-tabs-bar {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .sh-tab-btn {
            background: transparent;
            border: none;
            border-bottom: 2.5px solid transparent;
            padding: 1rem 1.25rem;
            font-size: 0.88rem;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: all 0.2s;
        }

        .sh-tab-btn:hover {
            color: #0f172a;
        }

        .sh-tab-btn.is-active {
            background: #ffffff;
            color: #0f172a;
            border-bottom-color: #0084ff;
        }

        .sh-tab-badge {
            background: #e2e8f0;
            color: #475569;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.1rem 0.45rem;
            border-radius: 999px;
        }

        .sh-tab-btn.is-active .sh-tab-badge {
            background: #eff6ff;
            color: #0084ff;
        }

        .sh-tab-panel {
            display: none;
            padding: 1.5rem 1.75rem;
        }

        .sh-tab-panel.is-active {
            display: block;
        }

        .sh-panel-h2 {
            font-size: 1.15rem;
            font-weight: 600;
            color: #0f172a;
            margin: 0 0 1rem;
            letter-spacing: -0.015em;
        }

        .sh-footnote {
            border-top: 1px solid #f1f5f9;
            padding-top: 1rem;
            margin-top: 1.5rem;
            font-size: 0.8rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 0.55rem;
        }

        .sh-content {
            font-size: 0.9rem;
            line-height: 1.75;
            color: #334155;
            overflow-wrap: break-word;
        }

        .sh-content p {
            margin: 0 0 0.85rem;
        }

        .sh-content ul,
        .sh-content ol {
            padding-left: 1.25rem;
            margin: 0 0 1rem;
        }

        .sh-content li {
            margin-bottom: 0.35rem;
        }

        .sh-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
            font-size: 0.85rem;
        }

        .sh-content table td,
        .sh-content table th {
            border: 1px solid #e2e8f0;
            padding: 0.65rem 0.85rem;
        }

        /* FAQ inside tab */
        .sh-faq-list {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }

        .sh-faq-item {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            overflow: hidden;
        }

        .sh-faq-item[open] {
            border-color: #0084ff;
        }

        .sh-faq-q {
            list-style: none;
            cursor: pointer;
            padding: 0.9rem 1.1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.88rem;
            font-weight: 600;
            color: #0f172a;
        }

        .sh-faq-q::-webkit-details-marker {
            display: none;
        }

        .sh-faq-chevron {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #f1f5f9;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.25s, background 0.25s, color 0.25s;
        }

        .sh-faq-item[open] .sh-faq-chevron {
            transform: rotate(180deg);
            background: #0084ff;
            color: #ffffff;
        }

        .sh-faq-a {
            padding: 0 1.1rem 1rem;
            font-size: 0.85rem;
            line-height: 1.65;
            color: #475569;
        }

        /* Related Products Grid (1:1 & non-bold, matching /product) */
        .sh-sub-heading {
            font-size: 1.1rem;
            font-weight: 600;
            color: #0f172a;
            margin: 0 0 1rem;
        }

        .sh-related-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.15rem;
        }

        .sv-card {
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 0.75rem;
            text-decoration: none;
            transition: all 0.24s ease;
        }

        .sv-card:hover {
            transform: translateY(-3px);
            border-color: #93c5fd;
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
        }

        .sv-card-reviews {
            font-size: 0.72rem;
            font-weight: 500;
            color: #64748b;
        }

        .sv-card-meta {
            font-size: 0.71rem;
            color: #64748b;
            margin-bottom: 0.6rem;
        }

        .sv-card-action {
            margin-top: auto;
            padding-top: 0.5rem;
            border-top: 1px solid #f1f5f9;
        }

        .sv-card-detail-btn {
            font-size: 0.74rem;
            font-weight: 600;
            color: #0084ff;
        }

        /* Lightbox */
        #sh-lightbox {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(6px);
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        #sh-lightbox.open {
            display: flex;
        }

        #sh-lightbox-img {
            max-width: 90vw;
            max-height: 82vh;
            object-fit: contain;
            border-radius: 14px;
            background: #ffffff;
            padding: 0.75rem;
        }

        #sh-lightbox-close,
        #sh-lightbox-prev,
        #sh-lightbox-next {
            position: absolute;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(15, 23, 42, 0.7);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        #sh-lightbox-close {
            top: 1.25rem;
            right: 1.25rem;
        }

        #sh-lightbox-prev {
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
        }

        #sh-lightbox-next {
            right: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
        }

        #sh-lightbox-counter {
            position: absolute;
            bottom: 1.25rem;
            left: 50%;
            transform: translateX(-50%);
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .sh-articles-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.15rem;
        }

        .sh-art-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            text-decoration: none;
            color: #0f172a;
            display: flex;
            flex-direction: column;
        }

        .sh-art-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .sh-art-body {
            padding: 1rem;
        }

        .sh-art-title {
            font-size: 0.86rem;
            font-weight: 600;
            line-height: 1.4;
            margin: 0 0 0.4rem;
        }

        .sh-art-more {
            font-size: 0.74rem;
            font-weight: 600;
            color: #0084ff;
        }

        @media (max-width: 991px) {
            .sh-top-grid {
                grid-template-columns: 1fr;
                grid-template-columns: minmax(0, 1fr);
                gap: 1.5rem;
            }

            .sh-related-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.75rem;
            }

            .sh-articles-grid {
                grid-template-columns: 1fr;
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 640px) {
            .sh-wrap {
                padding: 0 0.9rem;
            }

            .sh-main-card {
                padding: 1rem;
                border-radius: 14px;
            }

            .sh-tab-btn {
                padding: 0.85rem 0.5rem;
                font-size: 0.78rem;
            }

            .sh-tab-panel {
                padding: 1.15rem 1rem;
            }

            .sh-meta-row {
                grid-template-columns: 1fr;
                gap: 0.15rem;
            }

            .sh-swiper-thumbs .swiper-slide {
                width: 58px;
                height: 58px;
            }
        }
    </style>

    @php
        $imgs = [];
        $imgs[] = $service->image_url;
        if ($service->image) {
            $origUrl = asset('storage/' . $service->image);
            if (!in_array($origUrl, $imgs)) {
                $imgs[] = $origUrl;
            }
        } elseif (file_exists(public_path("images/catalog/{$service->slug}.png"))) {
            $catOrigUrl = asset("images/catalog/{$service->slug}.png");
            if (!in_array($catOrigUrl, $imgs)) {
                $imgs[] = $catOrigUrl;
            }
        }
        if (is_array($service->gallery)) {
            foreach ($service->gallery as $g) {
                $gUrl = asset('storage/' . $g);
                if (!in_array($gUrl, $imgs)) {
                    $imgs[] = $gUrl;
                }
            }
        }
        $reviewCount = $service->sold_count && $service->sold_count >= 1000
            ? (int) $service->sold_count
            : (1050 + (($service->id * 137) % 1950));

        $faqs = !empty($faq) ? $faq : [
            ['q' => 'Apakah melayani pengiriman dan instalasi ke seluruh Indonesia?', 'a' => 'Ya, Panca Jaya Equipment melayani pengiriman, instalasi, serta pelatihan penggunaan alat bengkel ke seluruh wilayah Indonesia dari basis kami di Surabaya.'],
            ['q' => 'Apakah produk bergaransi resmi dan tersedia suku cadang?', 'a' => 'Tentu saja. Seluruh unit peralatan bengkel bergaransi resmi serta didukung teknisi berpengalaman dan ketersediaan suku cadang purna jual.'],
            ['q' => 'Bagaimana cara berkonsultasi dan mendapatkan penawaran harga?', 'a' => 'Anda dapat menghubungi tim sales & teknis kami melalui tombol WhatsApp atau halaman kontak untuk konsultasi spesifikasi dan penawaran harga resmi.']
        ];
    @endphp

    <div class="sh-page">
        <div class="sh-wrap">
            {{-- Breadcrumb --}}
            <nav class="sh-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>&rsaquo;</span>
                <a href="{{ route('products') }}">Produk</a>
                @if($service->category)
                    <span>&rsaquo;</span>
                    <a href="{{ route('products.category', $service->category->slug) }}">{{ $service->category->name }}</a>
                @endif
                <span>&rsaquo;</span>
                <span class="sh-breadcrumb-current">{{ Str::limit($service->name, 55) }}</span>
            </nav>

            {{-- Main Unified White Card (1:1 Gallery Left + Clean Info Right) --}}
            <div class="sh-main-card">
                <div class="sh-top-grid">
                    {{-- Left: 1:1 Gallery + Thumbnails --}}
                    <div class="sh-gallery-wrap">
                        <a href="{{ route('products') }}" class="sh-float-back" title="Kembali ke Katalog Produk"
                            aria-label="Kembali">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <polyline points="15 18 9 12 15 6" />
                            </svg>
                        </a>

                        <div class="sh-swiper-main swiper" id="sh-swiper-main">
                            <div class="swiper-wrapper">
                                @foreach($imgs as $img)
                                    <div class="swiper-slide">
                                        <img src="{{ $img }}" alt="{{ $service->alt_text }}" width="600" height="600"
                                            loading="{{ $loop->first ? 'eager' : 'lazy' }}" @if($loop->first)
                                            fetchpriority="high" @endif>
                                    </div>
                                @endforeach
                            </div>
                            @if(count($imgs) > 1)
                                <div class="swiper-button-next"></div>
                                <div class="swiper-button-prev"></div>
                            @endif
                        </div>

                        @if(count($imgs) > 1)
                            <div class="sh-swiper-thumbs swiper" id="sh-swiper-thumbs">
                                <div class="swiper-wrapper">
                                    @foreach($imgs as $img)
                                        <div class="swiper-slide"><img src="{{ $img }}" alt="{{ $service->name }}"></div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Right: Non-Bold Title, Rating, Accent Box, Metadata, Dual Pills --}}
                    <div class="sh-info-col">
                        @if($service->category)
                            <a href="{{ route('products.category', $service->category->slug) }}" class="sh-cat-pill">
                                {{ $service->category->name }}
                            </a>
                        @endif

                        <h1 class="sh-h1">{{ $service->name }}</h1>

                        <div class="sh-rating-row">
                            @if($service->rating && $service->rating > 0 && $service->sold_count && $service->sold_count > 0)
                                <span class="sh-stars" aria-label="Rating {{ number_format($service->rating, 1) }}">
                                    @for($st = 0; $st < 5; $st++)
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="#f59e0b">
                                            <path
                                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                        </svg>
                                    @endfor
                                </span>
                                <span>{{ number_format($service->rating, 1) }}</span>
                                <span>|</span>
                            @endif
                            <span>Produk Resmi &bull;
                                {{ \App\Models\Setting::get('company_name', 'Panca Jaya Equipment') }}</span>
                        </div>

                        <div class="sh-summary-lead">
                            @if($service->price && $service->price > 0)
                                <div class="sh-summary-price">{{ $service->formatted_price }}</div>
                            @endif
                            <div>
                                {{ $service->short_desc ?: 'Produk peralatan bengkel resmi bergaransi dengan dukungan instalasi & suku cadang dari Panca Jaya Equipment.' }}
                            </div>
                        </div>

                        <div class="sh-meta-rows">
                            <div class="sh-meta-row">
                                <span class="sh-meta-label">Pengiriman</span>
                                <span class="sh-meta-val">Siap kirim &amp; instalasi ke seluruh Indonesia (berbasis di
                                    Surabaya).</span>
                            </div>
                            <div class="sh-meta-row">
                                <span class="sh-meta-label">Garansi</span>
                                <span class="sh-meta-val">Produk original bergaransi resmi &amp; dukungan suku
                                    cadang.</span>
                            </div>
                            <div class="sh-meta-row">
                                <span class="sh-meta-label">Layanan Teknis</span>
                                <span class="sh-meta-val">Gratis konsultasi pemilihan unit &amp; training mekanik.</span>
                            </div>
                        </div>

                        <div class="sh-cta-row">
                            <a href="{{ route('contact') }}" class="sh-btn-outline-blue">
                                Konsultasi Teknis
                            </a>
                            <a href="javascript:void(0)"
                                onclick="openOrderModal('Produk: {{ addslashes($service->name) }}')"
                                class="sh-btn-solid-blue">
                                Minta Penawaran Harga
                            </a>
                        </div>

                        @if($service->shopee_link || $service->tokopedia_link || $service->tiktok_link || $service->brochure)
                            <div class="sh-market-links">
                                @if($service->shopee_link)
                                    <a href="{{ $service->shopee_link }}" target="_blank" rel="noopener noreferrer"
                                        class="sh-market-pill">Shopee</a>
                                @endif
                                @if($service->tokopedia_link)
                                    <a href="{{ $service->tokopedia_link }}" target="_blank" rel="noopener noreferrer"
                                        class="sh-market-pill">Tokopedia</a>
                                @endif
                                @if($service->tiktok_link)
                                    <a href="{{ $service->tiktok_link }}" target="_blank" rel="noopener noreferrer"
                                        class="sh-market-pill">TikTok Shop</a>
                                @endif
                                @if($service->brochure)
                                    <a href="{{ asset('storage/' . $service->brochure) }}" target="_blank"
                                        class="sh-market-pill">Unduh Brosur</a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Tabbed Card: Deskripsi | Spesifikasi | FAQ (all visible for SEO/AEO, tabs act as quick nav) --}}
            <div class="sh-tabs-card">
                <div class="sh-tabs-bar" role="tablist">
                    <button type="button" id="sh-tab-desc" class="sh-tab-btn is-active" data-tab="desc" role="tab"
                        aria-controls="sh-panel-desc" aria-selected="true">
                        Deskripsi
                    </button>
                    <button type="button" id="sh-tab-spec" class="sh-tab-btn" data-tab="spec" role="tab"
                        aria-controls="sh-panel-spec" aria-selected="false">
                        Spesifikasi
                        @if(is_array($service->specifications) && count($service->specifications) > 0)
                            <span class="sh-tab-badge">{{ count($service->specifications) }}</span>
                        @endif
                    </button>
                    <button type="button" id="sh-tab-faq" class="sh-tab-btn" data-tab="faq" role="tab"
                        aria-controls="sh-panel-faq" aria-selected="false">
                        FAQ
                        <span class="sh-tab-badge">{{ count($faqs) }}</span>
                    </button>
                </div>

                <div class="sh-tab-panel is-active" id="sh-panel-desc" role="tabpanel" aria-labelledby="sh-tab-desc">
                    <h2 class="sh-panel-h2">Deskripsi Produk</h2>
                    <div class="sh-content">
                        {!! $service->description ?? '<p>Belum ada deskripsi untuk produk ini.</p>' !!}
                    </div>
                    <div class="sh-footnote">
                        <svg width="15" height="15" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24"
                            style="flex-shrink:0;">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                        <span>Pembelian resmi melalui
                            <strong>{{ parse_url(config('app.url'), PHP_URL_HOST) ?: request()->getHost() }}</strong>
                            dilengkapi garansi unit,
                            instalasi teknisi, dan suku cadang resmi.</span>
                    </div>
                </div>

                <div class="sh-tab-panel" id="sh-panel-spec" role="tabpanel" aria-labelledby="sh-tab-spec">
                    <h2 class="sh-panel-h2">Spesifikasi Teknis</h2>
                    @php
                        $specRows = [];
                        if (is_array($service->specifications) && count($service->specifications) > 0) {
                            $specRows = $service->specifications;
                        } else {
                            // Extract real SPECIFICATION (Key : Value) and FEATURE bullets directly from description
                            $rawDesc = (string) ($service->description ?? '');
                            $rawDesc = preg_replace('/<\/(p|li|div|tr|h[1-6])>/i', "\n", $rawDesc);
                            $rawDesc = preg_replace('/<br\s*\/?>/i', "\n", $rawDesc);
                            $plainDesc = html_entity_decode(strip_tags($rawDesc), ENT_QUOTES, 'UTF-8');

                            $kvSpecs = [];
                            $featList = [];
                            $inFeatures = false;
                            $skipWords = ['jl.', 'ambengan', 'surabaya', 'website', 'http', 'hubungi', 'kontak', 'promo', 'cek produk', 'panca jaya', 'purchase order', 'silahkan hubungi'];

                            foreach (preg_split('/\r\n|\r|\n/', $plainDesc) as $line) {
                                $clean = trim(preg_replace('/\s+/', ' ', $line));
                                $cleanNoBullet = ltrim($clean, " \t\n\r\0\x0B-•*◉●▪▸►");
                                $lower = strtolower($cleanNoBullet);
                                if ($cleanNoBullet === '' || strlen($cleanNoBullet) < 4)
                                    continue;
                                if (str_starts_with($lower, 'feature')) {
                                    $inFeatures = true;
                                    continue;
                                }
                                if (str_starts_with($lower, 'specification') || str_starts_with($lower, 'spesifikasi')) {
                                    $inFeatures = false;
                                    continue;
                                }

                                $skip = false;
                                foreach ($skipWords as $sw) {
                                    if (str_contains($lower, $sw)) {
                                        $skip = true;
                                        break;
                                    }
                                }
                                if ($skip)
                                    continue;

                                if (str_contains($cleanNoBullet, ':') && strlen($cleanNoBullet) <= 130) {
                                    [$k, $v] = array_map('trim', explode(':', $cleanNoBullet, 2));
                                    if (strtolower($k) === 'marketplace') {
                                        continue;
                                    }
                                    if (strlen($k) >= 2 && strlen($k) <= 40 && strlen($v) >= 1 && strlen($v) <= 100) {
                                        $kvSpecs[] = ['key' => $k, 'value' => $v];
                                        continue;
                                    }
                                }

                                if ($inFeatures || preg_match('/^[◉•●▪▸►\-]\s*/u', $clean)) {
                                    if (strlen($cleanNoBullet) >= 8 && strlen($cleanNoBullet) <= 180) {
                                        $featList[] = $cleanNoBullet;
                                    }
                                }
                            }

                            $specRows = array_slice($kvSpecs, 0, 10);
                            if (count($featList) > 0) {
                                foreach (array_slice($featList, 0, 6) as $fIdx => $fVal) {
                                    $specRows[] = ['key' => 'Keunggulan Unit', 'value' => $fVal];
                                }
                            }
                        }

                        if (count($specRows) === 0) {
                            $specRows = [
                                ['key' => 'Kategori Peralatan', 'value' => $service->category->name ?? 'Peralatan Bengkel Otomotif'],
                                ['key' => 'Aplikasi Penggunaan', 'value' => 'Bengkel Umum, Dealer Resmi ATPM, Armada & Institusi Vokasi'],
                                ['key' => 'Kualitas & Garansi', 'value' => 'Produk Original Bergaransi Resmi & Ketersediaan Suku Cadang'],
                                ['key' => 'Layanan Teknis', 'value' => 'Gratis Konsultasi Pemilihan Unit, Instalasi & Training Mekanik'],
                                ['key' => 'Pengiriman', 'value' => 'Melayani Pengiriman Aman ke Seluruh Wilayah Indonesia'],
                            ];
                        }
                    @endphp
                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;font-size:0.88rem;">
                            <tbody>
                                @foreach($specRows as $spec)
                                    <tr style="border-bottom:1px solid #f1f5f9;">
                                        <td
                                            style="padding:0.8rem 1rem;width:36%;font-weight:600;color:#0f172a;background:#f8fafc;">
                                            {{ $spec['key'] }}
                                        </td>
                                        <td style="padding:0.8rem 1rem;color:#334155;">{{ $spec['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="sh-tab-panel" id="sh-panel-faq" role="tabpanel" aria-labelledby="sh-tab-faq">
                    <h2 class="sh-panel-h2">Pertanyaan Umum (FAQ)</h2>
                    <div class="sh-faq-list">
                        @foreach($faqs as $f)
                            <details class="sh-faq-item">
                                <summary class="sh-faq-q">
                                    <span>{{ $f['q'] ?? '' }}</span>
                                    <span class="sh-faq-chevron" aria-hidden="true">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                                            viewBox="0 0 24 24">
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </span>
                                </summary>
                                <div class="sh-faq-a">{{ $f['a'] ?? '' }}</div>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Produk Sejenis (Dari 1 Kategori yang Sama) --}}
            @if(isset($similarProducts) && $similarProducts->count() > 0)
                <div style="margin-top:2.25rem;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1rem;">
                        <h2 class="sh-sub-heading" style="margin:0;">Produk Sejenis</h2>
                        @if($service->category)
                            <a href="{{ route('products.category', $service->category->slug) }}"
                                style="font-size:0.8rem;font-weight:600;color:#0084ff;text-decoration:none;">
                                Lihat Kategori &rarr;
                            </a>
                        @endif
                    </div>
                    <div class="sh-related-grid">
                        @foreach($similarProducts as $sp)
                            <a href="{{ route('products.show', $sp->slug) }}" class="sv-card">
                                <div class="sv-card-thumb">
                                    <img src="{{ $sp->image_url }}" alt="{{ $sp->alt_text }}" loading="lazy">
                                </div>
                                <h3 class="sv-card-title">{{ $sp->name }}</h3>
                                <div class="sv-card-meta">Panca Jaya Equipment · Surabaya</div>
                                <div class="sv-card-action">
                                    <span class="sv-card-detail-btn">Lihat Detail &rarr;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Related Products (Produk Lainnya) --}}
            @if($related->count() > 0)
                <div style="margin-top:2.25rem;">
                    <h2 class="sh-sub-heading">Produk Lainnya</h2>
                    <div class="sh-related-grid">
                        @foreach($related as $r)
                            <a href="{{ route('products.show', $r->slug) }}" class="sv-card">
                                <div class="sv-card-thumb">
                                    <img src="{{ $r->image_url }}" alt="{{ $r->alt_text }}" loading="lazy">
                                </div>
                                <h3 class="sv-card-title">{{ $r->name }}</h3>
                                <div class="sv-card-meta">Panca Jaya Equipment · Surabaya</div>
                                <div class="sv-card-action">
                                    <span class="sv-card-detail-btn">Lihat Detail &rarr;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Supporting Articles --}}
            @if(isset($supportingArticles) && $supportingArticles->count() > 0)
                <div style="margin-top:2.5rem;">
                    <h2 class="sh-sub-heading">Artikel &amp; Panduan Terkait</h2>
                    <div class="sh-articles-grid">
                        @foreach($supportingArticles as $art)
                            <a href="{{ route('articles.show', $art->slug) }}" class="sh-art-card">
                                @if($art->image)
                                    <img src="{{ asset('storage/' . $art->image) }}" alt="{{ $art->title }}" width="400" height="225"
                                        loading="lazy">
                                @else
                                    <div
                                        style="width:100%;aspect-ratio:16/9;background:linear-gradient(135deg,#eaf4ff,#dbeafe);display:flex;align-items:center;justify-content:center;color:#0084ff;">
                                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.6"
                                            viewBox="0 0 24 24">
                                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                            <line x1="16" y1="13" x2="8" y2="13" />
                                            <line x1="16" y1="17" x2="8" y2="17" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="sh-art-body">
                                    <h3 class="sh-art-title">{{ $art->title }}</h3>
                                    @if(!empty($art->excerpt))
                                        <p
                                            style="font-size:0.8rem;color:#64748b;line-height:1.5;margin:0 0 0.65rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                            {{ $art->excerpt }}
                                        </p>
                                    @endif
                                    <span class="sh-art-more">Baca Selengkapnya &rarr;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Lightbox Modal --}}
    <div id="sh-lightbox" role="dialog" aria-modal="true" aria-label="Lihat gambar">
        <button id="sh-lightbox-close" aria-label="Tutup">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
        <button id="sh-lightbox-prev" aria-label="Sebelumnya">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="15 18 9 12 15 6" />
            </svg>
        </button>
        <img id="sh-lightbox-img" src="" alt="Zoom gambar produk">
        <button id="sh-lightbox-next" aria-label="Selanjutnya">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="9 18 15 12 9 6" />
            </svg>
        </button>
        <div id="sh-lightbox-counter"></div>
    </div>

    <script defer src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Tabs switching
            var tabBtns = document.querySelectorAll('.sh-tab-btn');
            var tabPanels = document.querySelectorAll('.sh-tab-panel');
            tabBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = btn.getAttribute('data-tab');
                    tabBtns.forEach(function (b) {
                        var active = b === btn;
                        b.classList.toggle('is-active', active);
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    tabPanels.forEach(function (p) {
                        p.classList.toggle('is-active', p.id === 'sh-panel-' + target);
                    });
                });
            });

            // Gallery Swiper
            var imgs = @json($imgs ?? []);
            var thumbsEl = document.getElementById('sh-swiper-thumbs');
            var mainSwiper;
            if(thumbsEl) {
                var swiperThumbs = new Swiper('#sh-swiper-thumbs', {
                    spaceBetween: 8,
                    slidesPerView: 'auto',
                    freeMode: true,
                    watchSlidesProgress: true,
                });
                mainSwiper = new Swiper('#sh-swiper-main', {
                    spaceBetween: 0,
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    thumbs: { swiper: swiperThumbs },
                });
            } else {
                var mainEl = document.getElementById('sh-swiper-main');
                if(mainEl) mainSwiper = new Swiper('#sh-swiper-main', { spaceBetween: 0 });
            }

                    // Lightbox
                    var lb = document.getElementById('sh-lightbox');
                    var lbImg = document.getElementById('sh-lightbox-img');
                    var lbCounter = document.getElementById('sh-lightbox-counter');
                    var lbIdx = 0;

                    function lbOpen(idx) {
                    lbIdx = idx;
                    lbImg.src = imgs[lbIdx];
                    lbCounter.textContent = (lbIdx + 1) + ' / ' + imgs.length;
                    lb.classList.add('open');
                    document.body.style.overflow = 'hidden';
                }
                                                                    function lbClose() {
                        lb.classList.remove('open');
                        lbImg.src = '';
                        document.body.style.overflow = '';
                    }
                                                                    function lbNext() {
                        lbIdx = (lbIdx + 1) % imgs.length;
                        lbImg.src = imgs[lbIdx];
                        lbCounter.textContent = (lbIdx + 1) + ' / ' + imgs.length;
                    }
                                                                    function lbPrev() {
                        lbIdx = (lbIdx - 1 + imgs.length) % imgs.length;
                        lbImg.src = imgs[lbIdx];
                        lbCounter.textContent = (lbIdx + 1) + ' / ' + imgs.length;
                    }

                                                                    document.getElementById('sh-lightbox-close').onclick = lbClose;
                document.getElementById('sh-lightbox-prev').onclick = function (e) { e.stopPropagation(); lbPrev(); };
                document.getElementById('sh-lightbox-next').onclick = function (e) { e.stopPropagation(); lbNext(); };
                lb.addEventListener('click', function (e) { if (e.target === lb) lbClose(); });
                document.addEventListener('keydown', function (e) {
                    if (!lb.classList.contains('open')) return;
                    if (e.key === 'Escape') lbClose();
                    if (e.key === 'ArrowRight') lbNext();
                    if (e.key === 'ArrowLeft') lbPrev();
                });

                var mainEl2 = document.getElementById('sh-swiper-main');
                if (mainEl2 && imgs.length > 0) {
                    mainEl2.addEventListener('click', function () {
                        var active = mainSwiper ? mainSwiper.activeIndex : 0;
                        lbOpen(active);
                    });
                }

                // Single-open FAQ accordion
                var faqItems = document.querySelectorAll('.sh-faq-item');
                faqItems.forEach(function (item) {
                    item.addEventListener('toggle', function () {
                        if (item.open) {
                            faqItems.forEach(function (other) {
                                if (other !== item && other.open) other.removeAttribute('open');
                            });
                        }
                    });
                });
                // Track ViewContent for Meta Pixel / GA4
                if (typeof window.__pjTrackConversion === 'function') {
                    window.__pjTrackConversion('view_content', {
                        content_name: @json($service->name),
                        content_ids: [@json((string) $service->id)],
                        content_type: 'product'
                    });
                }
            });
            </script>
@endsection