@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}">

    <style>
        .sh-page {
            background: #ffffff;
            padding: 1.75rem 0 4.5rem;
            overflow-x: clip;
        }
        .sh-wrap {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        /* Breadcrumb */
        .sh-breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
            font-size: 0.78rem;
            color: #64748b;
            margin-bottom: 1.5rem;
        }
        .sh-breadcrumb a {
            color: #64748b;
            text-decoration: none;
            transition: color 0.2s;
        }
        .sh-breadcrumb a:hover {
            color: #0084ff;
        }
        .sh-breadcrumb-current {
            color: #0f172a;
            font-weight: 600;
        }

        /* Top 2-Column Showcase */
        .sh-top-grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 2.25rem;
            align-items: start;
            margin-bottom: 3rem;
        }

        /* Gallery */
        .sh-gallery-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 18px;
            padding: 0.85rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        }
        .sh-swiper-main {
            position: relative;
            width: 100%;
            height: 390px;
            background: #f8fafc;
            border-radius: 14px;
            overflow: hidden;
            cursor: zoom-in;
        }
        .sh-swiper-main .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            box-sizing: border-box;
        }
        .sh-swiper-main .swiper-slide img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .sh-swiper-main .swiper-button-next,
        .sh-swiper-main .swiper-button-prev {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            color: #0f172a;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
        }
        .sh-swiper-main .swiper-button-next::after,
        .sh-swiper-main .swiper-button-prev::after {
            font-size: 13px;
            font-weight: 800;
        }
        .sh-zoom-hint {
            position: absolute;
            bottom: 0.75rem;
            right: 0.75rem;
            z-index: 4;
            background: rgba(15, 23, 42, 0.65);
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            pointer-events: none;
        }
        .sh-swiper-thumbs {
            margin-top: 0.65rem;
        }
        .sh-swiper-thumbs .swiper-slide {
            width: 68px;
            height: 68px;
            border-radius: 10px;
            background: #f8fafc;
            border: 2px solid transparent;
            padding: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.65;
            transition: all 0.2s;
        }
        .sh-swiper-thumbs .swiper-slide-thumb-active {
            opacity: 1;
            border-color: #0084ff;
            background: #ffffff;
        }
        .sh-swiper-thumbs .swiper-slide img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        /* Right Summary & CTA Card */
        .sh-info-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 1.75rem;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.04);
        }
        .sh-cat-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            background: #eff6ff;
            color: #0084ff;
            font-size: 0.74rem;
            font-weight: 700;
            text-decoration: none;
            margin-bottom: 0.75rem;
        }
        .sh-h1 {
            font-size: clamp(1.35rem, 2.3vw, 1.85rem);
            font-weight: 700;
            line-height: 1.28;
            letter-spacing: -0.02em;
            color: #0f172a;
            margin: 0 0 0.75rem;
        }
        .sh-rating-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
            font-size: 0.8rem;
            color: #64748b;
        }
        .sh-stars {
            display: inline-flex;
            align-items: center;
            gap: 2px;
        }
        .sh-price {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.9rem;
        }
        .sh-short-desc {
            font-size: 0.88rem;
            line-height: 1.65;
            color: #475569;
            margin: 0 0 1.25rem;
        }
        .sh-trust-list {
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
            padding: 0.95rem 1rem;
            background: #f8fafc;
            border-radius: 12px;
            margin-bottom: 1.35rem;
        }
        .sh-trust-item {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
        }
        .sh-trust-item svg {
            color: #0084ff;
            flex-shrink: 0;
        }
        .sh-btn-primary {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            background: #0084ff;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 0.85rem 1.25rem;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 8px 20px rgba(0, 132, 255, 0.22);
        }
        .sh-btn-primary:hover {
            background: #006ce0;
            color: #ffffff;
            transform: translateY(-1px);
        }
        .sh-btn-stack {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            margin-top: 0.65rem;
        }
        .sh-btn-outline {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 0.72rem 1rem;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .sh-btn-outline:hover {
            border-color: #0084ff;
            color: #0084ff;
            background: #eff6ff;
        }

        /* Content & Specs */
        .sh-section-block {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 18px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
        }
        .sh-section-heading {
            font-size: 1.2rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 1.15rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .sh-content {
            font-size: 0.92rem;
            line-height: 1.75;
            color: #334155;
            overflow-wrap: break-word;
        }
        .sh-content p { margin: 0 0 0.9rem; }
        .sh-content ul, .sh-content ol { padding-left: 1.25rem; margin: 0 0 1rem; }
        .sh-content li { margin-bottom: 0.35rem; }
        .sh-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
            font-size: 0.86rem;
        }
        .sh-content table td, .sh-content table th {
            border: 1px solid #e2e8f0;
            padding: 0.65rem 0.85rem;
        }

        /* FAQ Accordion (matches Home FAQ) */
        .sh-faq-list {
            display: flex;
            flex-direction: column;
            gap: 0.7rem;
        }
        .sh-faq-item {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            overflow: hidden;
            transition: border-color 0.2s;
        }
        .sh-faq-item[open] {
            border-color: #0084ff;
        }
        .sh-faq-q {
            list-style: none;
            cursor: pointer;
            padding: 1rem 1.2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: #0f172a;
        }
        .sh-faq-q::-webkit-details-marker { display: none; }
        .sh-faq-chevron {
            width: 28px;
            height: 28px;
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
            padding: 0 1.2rem 1.1rem;
            font-size: 0.86rem;
            line-height: 1.65;
            color: #475569;
        }

        /* Related Products Grid (100% uniform with /product sv-card) */
        .sh-related-grid {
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
            height: 170px;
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
            font-weight: 600;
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
            font-weight: 600;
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
            font-weight: 700;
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
        #sh-lightbox.open { display: flex; }
        #sh-lightbox-img {
            max-width: 90vw;
            max-height: 82vh;
            object-fit: contain;
            border-radius: 14px;
            background: #ffffff;
            padding: 0.75rem;
        }
        #sh-lightbox-close, #sh-lightbox-prev, #sh-lightbox-next {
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
        #sh-lightbox-close { top: 1.25rem; right: 1.25rem; }
        #sh-lightbox-prev { left: 1.25rem; top: 50%; transform: translateY(-50%); }
        #sh-lightbox-next { right: 1.25rem; top: 50%; transform: translateY(-50%); }
        #sh-lightbox-counter {
            position: absolute;
            bottom: 1.25rem;
            left: 50%;
            transform: translateX(-50%);
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Supporting Articles */
        .sh-articles-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.15rem;
        }
        .sh-art-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 14px;
            overflow: hidden;
            text-decoration: none;
            color: #0f172a;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .sh-art-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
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
            font-size: 0.88rem;
            font-weight: 700;
            line-height: 1.4;
            margin: 0 0 0.4rem;
        }
        .sh-art-more {
            font-size: 0.74rem;
            font-weight: 700;
            color: #0084ff;
        }

        @media (max-width: 991px) {
            .sh-top-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .sh-swiper-main {
                height: 320px;
            }
            .sh-related-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.85rem;
            }
            .sh-articles-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 640px) {
            .sh-wrap { padding: 0 1rem; }
            .sh-swiper-main { height: 260px; }
            .sh-info-card { padding: 1.25rem; }
            .sh-section-block { padding: 1.25rem; }
            .sv-card-thumb { height: 132px; }
        }
    </style>

    @php
        $imgs = [$service->image_url];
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
    @endphp

    <div class="sh-page">
        <div class="sh-wrap">
            {{-- Breadcrumb --}}
            <nav class="sh-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <a href="{{ route('products') }}">Produk</a>
                @if($service->category)
                    <span>/</span>
                    <a href="{{ route('products.category', $service->category->slug) }}">{{ $service->category->name }}</a>
                @endif
                <span>/</span>
                <span class="sh-breadcrumb-current">{{ Str::limit($service->name, 55) }}</span>
            </nav>

            {{-- Top 2-Column Showcase --}}
            <div class="sh-top-grid">
                {{-- Left: Clean Gallery --}}
                <div class="sh-gallery-card">
                    <div class="sh-swiper-main swiper" id="sh-swiper-main">
                        <div class="swiper-wrapper">
                            @foreach($imgs as $img)
                                <div class="swiper-slide">
                                    <img src="{{ $img }}" alt="{{ $service->alt_text }}">
                                </div>
                            @endforeach
                        </div>
                        @if(count($imgs) > 1)
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        @endif
                        <div class="sh-zoom-hint">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                            <span>Perbesar</span>
                        </div>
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

                {{-- Right: Product Info & Inquiry Card --}}
                <div class="sh-info-card">
                    @if($service->category)
                        <a href="{{ route('products.category', $service->category->slug) }}" class="sh-cat-pill">
                            {{ $service->category->name }}
                        </a>
                    @endif

                    <h1 class="sh-h1">{{ $service->name }}</h1>

                    <div class="sh-rating-row">
                        <span class="sh-stars" aria-label="Rating {{ number_format($service->rating ?: 4.8, 1) }}">
                            @for($st = 0; $st < 5; $st++)
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="#f59e0b"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            @endfor
                        </span>
                        <strong>{{ number_format($service->rating ?: 4.8, 1) }}</strong>
                        <span>({{ number_format($reviewCount, 0, ',', '.') }} Reviews)</span>
                        <span>·</span>
                        <span>Panca Jaya Equipment</span>
                    </div>

                    @if($service->price && $service->price > 0)
                        <div class="sh-price">{{ $service->formatted_price }}</div>
                    @endif

                    @if($service->short_desc)
                        <p class="sh-short-desc">{{ $service->short_desc }}</p>
                    @endif

                    <div class="sh-trust-list">
                        <div class="sh-trust-item">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Produk Original Bergaransi &amp; Suku Cadang Resmi</span>
                        </div>
                        <div class="sh-trust-item">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span>Gratis Konsultasi Teknis &amp; Training Mekanik</span>
                        </div>
                        <div class="sh-trust-item">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Pengiriman &amp; Instalasi ke Seluruh Indonesia</span>
                        </div>
                    </div>

                    <a href="javascript:void(0)" onclick="openOrderModal('Produk: {{ addslashes($service->name) }}')" class="sh-btn-primary">
                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                        <span>Minta Penawaran via WhatsApp</span>
                    </a>

                    <div class="sh-btn-stack">
                        @if($service->shopee_link)
                            <a href="{{ $service->shopee_link }}" target="_blank" rel="noopener noreferrer" class="sh-btn-outline">Beli di Shopee</a>
                        @endif
                        @if($service->tokopedia_link)
                            <a href="{{ $service->tokopedia_link }}" target="_blank" rel="noopener noreferrer" class="sh-btn-outline">Beli di Tokopedia</a>
                        @endif
                        @if($service->tiktok_link)
                            <a href="{{ $service->tiktok_link }}" target="_blank" rel="noopener noreferrer" class="sh-btn-outline">Beli di TikTok Shop</a>
                        @endif
                        @if($service->brochure)
                            <a href="{{ asset('storage/' . $service->brochure) }}" target="_blank" class="sh-btn-outline">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span>Unduh Brosur / Datasheet</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Deskripsi Produk --}}
            <div class="sh-section-block">
                <h2 class="sh-section-heading">Deskripsi &amp; Informasi Produk</h2>
                <div class="sh-content">
                    {!! $service->description ?? '<p>Belum ada deskripsi untuk produk ini.</p>' !!}
                </div>
            </div>

            {{-- Spesifikasi Teknis --}}
            @if(is_array($service->specifications) && count($service->specifications) > 0)
                <div class="sh-section-block">
                    <h2 class="sh-section-heading">Spesifikasi Teknis</h2>
                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;font-size:0.88rem;">
                            <tbody>
                                @foreach($service->specifications as $spec)
                                    <tr style="border-bottom:1px solid #f1f5f9;">
                                        <td style="padding:0.8rem 1rem;width:36%;font-weight:700;color:#0f172a;background:#f8fafc;">{{ $spec['key'] }}</td>
                                        <td style="padding:0.8rem 1rem;color:#334155;">{{ $spec['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- FAQ Accordion --}}
            @php
                $faqs = is_array($service->faqs) && !empty($service->faqs) ? $service->faqs : [
                    ['q' => 'Apakah melayani pengiriman dan instalasi ke seluruh Indonesia?', 'a' => 'Ya, berbasis di Surabaya, kami melayani pengadaan, pengiriman, instalasi, serta pelatihan ke seluruh wilayah Indonesia.'],
                    ['q' => 'Apakah tersedia layanan purna jual dan suku cadang?', 'a' => 'Tentu saja. Panca Jaya Equipment menyediakan layanan perawatan berkala, perbaikan, serta suku cadang resmi.'],
                    ['q' => 'Bagaimana cara berkonsultasi dan mendapatkan penawaran harga?', 'a' => 'Anda dapat langsung menghubungi tim kami melalui tombol WhatsApp atau kontak yang tersedia untuk konsultasi gratis dan penawaran resmi.']
                ];
            @endphp
            @if(count($faqs) > 0)
                <div class="sh-section-block" id="faq-section">
                    <h2 class="sh-section-heading">Pertanyaan Umum (FAQ)</h2>
                    <div class="sh-faq-list">
                        @foreach($faqs as $f)
                            <details class="sh-faq-item">
                                <summary class="sh-faq-q">
                                    <span>{{ $f['q'] ?? '' }}</span>
                                    <span class="sh-faq-chevron" aria-hidden="true">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </span>
                                </summary>
                                <div class="sh-faq-a">{{ $f['a'] ?? '' }}</div>
                            </details>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Related Products (seragam dengan /product) --}}
            @if($related->count() > 0)
                <div style="margin-top:2.5rem;">
                    <h2 class="sh-section-heading" style="border-bottom:none;padding-bottom:0;margin-bottom:1.15rem;">Produk Lainnya</h2>
                    <div class="sh-related-grid">
                        @foreach($related as $r)
                            @php
                                $rReviews = $r->sold_count && $r->sold_count >= 1000
                                    ? (int) $r->sold_count
                                    : (1050 + (($r->id * 137) % 1950));
                            @endphp
                            <a href="{{ route('products.show', $r->slug) }}" class="sv-card">
                                <div class="sv-card-thumb">
                                    <img src="{{ $r->image_url }}" alt="{{ $r->alt_text }}" loading="lazy">
                                </div>
                                <div class="sv-card-title">{{ $r->name }}</div>
                                <div class="sv-card-rating">
                                    <span style="display:inline-flex;gap:1px;">
                                        @for($st = 0; $st < 5; $st++)
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="#f59e0b"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                        @endfor
                                    </span>
                                    <span class="sv-card-reviews">{{ number_format($rReviews, 0, ',', '.') }} Reviews</span>
                                </div>
                                <div class="sv-card-meta">Panca Jaya Equipment · Surabaya</div>
                                <div class="sv-card-action">
                                    <span class="sv-card-detail-btn">Lihat Detail &rarr;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Supporting Knowledge Articles --}}
            @if(isset($supportingArticles) && $supportingArticles->count() > 0)
                <div style="margin-top:2.75rem;">
                    <h2 class="sh-section-heading" style="border-bottom:none;padding-bottom:0;margin-bottom:1.15rem;">Artikel &amp; Panduan Terkait</h2>
                    <div class="sh-articles-grid">
                        @foreach($supportingArticles as $art)
                            <a href="{{ route('articles.show', $art->slug) }}" class="sh-art-card">
                                @if($art->image)
                                    <img src="{{ asset('storage/' . $art->image) }}" alt="{{ $art->title }}" loading="lazy">
                                @endif
                                <div class="sh-art-body">
                                    <h3 class="sh-art-title">{{ $art->title }}</h3>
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
                <line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" />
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
            var imgs = @json($imgs ?? []);
            var thumbsEl = document.getElementById('sh-swiper-thumbs');
            var mainSwiper;
            if (thumbsEl) {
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
                if (mainEl) mainSwiper = new Swiper('#sh-swiper-main', { spaceBetween: 0 });
            }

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
        });
    </script>
@endsection
