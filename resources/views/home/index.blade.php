@extends('layouts.app')

@section('content')
    @push('styles')
        @if(isset($heroSlides) && $heroSlides->count() > 0 && !empty($heroSlides->first()->image))
            <link rel="preload" as="image" href="{{ asset('storage/' . $heroSlides->first()->image) }}">
        @elseif(!empty($settings['hero_main_image']))
            <link rel="preload" as="image" href="{{ asset('storage/' . $settings['hero_main_image']) }}">
        @endif
    @endpush
    {{-- ════════════════════════════════════════════════
    HOME PAGE — {{ $companyName }}
    ════════════════════════════════════════════════ --}}

    <link rel="preload" as="style" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}"></noscript>
    <style>
        @if(($settings['hero_model'] ?? 'model_1') !== 'model_2')
        .cv-hero-modern {
            background-color:
                {{ $settings['page_home_hero_bg'] ?? '#FAFAFA' }}
            ;
            padding-top: calc(80px + 3rem);
            padding-bottom: 2rem;
            position: relative;
            overflow: hidden;
            font-family: var(--font);
        }

        .cv-hero-title,
        h2.cv-hero-title {
            color:
                {{ $settings['page_home_hero_title_color'] ?? '#0A1930' }}
            ;
        }

        .cv-hero-desc {
            color:
                {{ $settings['page_home_hero_text_color'] ?? '#64748b' }}
            ;
        }

        .cv-hero-stats-box,
        .cv-hero-bg-block {
            background:
                {{ $settings['page_home_hero_card_bg'] ?? '#0A1930' }}
            ;
        }
        @endif

        /* ── Product / Catalog Section ── */
        .cv-products,
        .cv-catalog-section {
            background:
                {{ $settings['page_home_product_bg'] ?? '#0F172A' }}
                !important;
        }

        .cv-product-card {
            background:
                {{ $settings['page_home_product_card_bg'] ?? '#1E293B' }}
            ;
        }

        .cv-catalog-title {
            color:
                {{ $settings['page_home_product_title_color'] ?? '#ffffff' }}
                !important;
        }

        .cv-catalog-right-info p {
            color:
                {{ $settings['page_home_product_desc_color'] ?? '#94A3B8' }}
                !important;
        }

        .cv-catalog-right-info small {
            color:
                {{ $settings['page_home_product_note_color'] ?? '#64748B' }}
                !important;
        }

        /* ── About Section ── */
        .cv-about-premium {
            background-color:
                {{ $settings['page_home_about_bg'] ?? '#ffffff' }}
                !important;
        }

        .about-premium-heading {
            color:
                {{ $settings['page_home_about_title_color'] ?? '#0A1930' }}
                !important;
        }

        .cv-about-premium .ab-card-label {
            color:
                {{ $settings['page_home_about_text_color'] ?? '#64748b' }}
                !important;
        }

        /* Desc color applies only to non-image cards — card-image always forces white */
        .cv-about-premium .ab-card-gray .ab-card-desc,
        .cv-about-premium .ab-card-accent .ab-card-desc {
            color:
                {{ $settings['page_home_about_text_color'] ?? '#64748b' }}
                !important;
        }

        .cv-about-premium .ab-card-image .ab-card-desc,
        .cv-about-premium .ab-card-image .ab-card-label,
        .cv-about-premium .ab-card-image .ab-card-value {
            color: #ffffff !important;
        }

        .cv-about-premium .ab-card-gray .ab-card-value {
            color:
                {{ $settings['page_home_about_title_color'] ?? '#0A1930' }}
                !important;
        }

        /* ── Value / Keunggulan Section ── */
        .cv-advantages {
            background-color:
                {{ $settings['page_home_value_bg'] ?? '#f8fafc' }}
                !important;
        }

        .cv-adv-card {
            background-color:
                {{ $settings['page_home_value_card_bg'] ?? '#ffffff' }}
                !important;
        }

        /* ── Aplikasi Section ── */
        .cv-apps-premium {
            background-color:
                {{ $settings['page_home_aplikasi_bg'] ?? '#0F172A' }}
                !important;
        }

        .cv-apps-premium .cv-adv-section-label {
            color:
                {{ $settings['page_home_aplikasi_label_color'] ?? '#94A3B8' }}
                !important;
        }

        .cv-apps-premium .cv-adv-section-title {
            color:
                {{ $settings['page_home_aplikasi_title_color'] ?? '#ffffff' }}
                !important;
        }

        /* ── Coverage / Kota Section ── */
        .cv-coverage-dark {
            background-color:
                {{ $settings['page_home_kota_bg'] ?? '#0F172A' }}
                !important;
        }

        .cv-coverage-dark h2 {
            color:
                {{ $settings['page_home_kota_title_color'] ?? '#ffffff' }}
                !important;
        }

        /* ── Footer ── */
        @if(!empty($settings['page_home_footer_bg']))
            footer.cv-footer {
                background-color:
                    {{ $settings['page_home_footer_bg'] }}
                    !important;
            }

        @endif

        @if(!empty($settings['page_home_footer_text_color']))
            footer.cv-footer, footer.cv-footer p, footer.cv-footer span {
                color:
                    {{ $settings['page_home_footer_text_color'] }}
                    !important;
            }

        @endif

        @if(($settings['hero_model'] ?? 'model_1') !== 'model_2')
        /* ── NEW COMPACT HERO REDESIGN (IMAGE 2 STYLE) ── */
        .cv-hero-modern {
            background-color:
                {{ $settings['page_home_hero_bg'] ?? '#FAFAFA' }}
            ;
            padding-top: calc(65px + 0.75rem);
            padding-bottom: 1rem;
            position: relative;
            overflow: hidden;
            font-family: var(--font);
        }

        .cv-hero-grid {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.25rem;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        /* Mobile-only hero layers: hidden on desktop */
        .cv-hero-mob-bg,
        .cv-hero-mob-grad,
        .cv-hero-mob-content {
            display: none;
        }

        /* Top Section */
        .cv-hero-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.6rem;
            gap: 1.5rem;
        }

        .cv-hero-top-left {
            max-width: 78%;
        }

        .cv-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748B;
            margin-bottom: 0.25rem;
            letter-spacing: 0.01em;
        }

        .cv-hero-badge::before {
            content: '';
            width: 18px;
            height: 2px;
            background: var(--brand, #00A664);
            border-radius: 2px;
        }

        .cv-hero-title,
        h2.cv-hero-title {
            font-size: clamp(1.4rem, 2.4vw, 2.1rem);
            font-weight: 500;
            color:
                {{ $settings['page_home_hero_title_color'] ?? '#0A1930' }}
            ;
            line-height: 1.2;
            letter-spacing: -0.02em;
            margin: 0;
            white-space: pre-line;
            word-break: normal;
        }

        .cv-hero-title span,
        h2.cv-hero-title span {
            color:
                {{ $settings['page_home_hero_title_color'] ?? '#0A1930' }}
            ;
            font-weight: 700;
        }

        /* Static Logo Badge */
        .cv-static-logo-badge {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
        }

        .cv-static-logo-badge img {
            height: 46px;
            width: auto;
            max-width: 200px;
            object-fit: contain;
        }

        /* Middle Section */
        .cv-hero-mid {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.6rem;
            gap: 1.5rem;
        }

        .cv-hero-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            flex: 1;
            align-items: center;
        }

        .cv-hero-tags span {
            font-size: 0.73rem;
            font-weight: 500;
            color:
                {{ $settings['page_home_hero_tags_color'] ?? '#475569' }}
            ;
            background:
                {{ $settings['page_home_hero_tags_bg'] ?? '#ffffff' }}
            ;
            border: 1px solid
                {{ $settings['page_home_hero_tags_border'] ?? '#E2E8F0' }}
            ;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            white-space: nowrap;
        }

        .cv-hero-desc {
            font-size: 0.8rem;
            font-weight: 400;
            color:
                {{ $settings['page_home_hero_text_color'] ?? '#64748B' }}
            ;
            line-height: 1.45;
            padding-left: 0.85rem;
            border-left: 3px solid var(--brand, #00A664);
            max-width: 440px;
            flex-shrink: 0;
        }

        /* Banner Card & Carousel Wrap (Image 2 style with side-peeking & edge fade gradients) */
        .cv-hero-banner-wrap {
            position: relative;
            width: 100%;
            max-width: 1280px;
            margin: 0.4rem auto 0;
            overflow: hidden;
            padding: 0.25rem 0 0.5rem;
            box-sizing: border-box;
        }

        .cv-hero-banner-wrap::before,
        .cv-hero-banner-wrap::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 120px;
            z-index: 10;
            pointer-events: none;
        }

        .cv-hero-banner-wrap::before {
            left: 0;
            background: linear-gradient(to right,
                    {{ $settings['page_home_hero_bg'] ?? '#FAFAFA' }}
                    30%, rgba(250, 250, 250, 0) 100%);
        }

        .cv-hero-banner-wrap::after {
            right: 0;
            background: linear-gradient(to left,
                    {{ $settings['page_home_hero_bg'] ?? '#FAFAFA' }}
                    30%, rgba(250, 250, 250, 0) 100%);
        }

        .hero-banner-swiper {
            width: 100%;
            overflow: visible !important;
        }

        .hero-banner-swiper .swiper-slide {
            transition: transform 0.4s ease, opacity 0.4s ease;
            opacity: 0.75;
        }

        .hero-banner-swiper .swiper-slide-active {
            opacity: 1;
            transform: scale(1.01);
        }

        /* Banner card — placeholder: proportional to 3448/914 on desktop, safe height on mobile */
        .cv-banner-card {
            position: relative;
            width: 100%;
            height: auto;
            aspect-ratio: 3448 / 914;
            border-radius: 18px;
            overflow: hidden;
            background: linear-gradient(135deg, #005F41 0%, #00875A 50%, #004D34 100%);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
        }

        /* Uploaded image card — same ratio, image fills entirely */
        .cv-banner-card.has-image {
            align-items: stretch;
        }

        .cv-banner-uploaded-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 18px;
        }

        .cv-banner-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
        }

        .cv-banner-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--brand, #005F41) 0%, rgba(0, 95, 65, 0.94) 45%, rgba(0, 95, 65, 0.3) 80%, transparent 100%);
            z-index: 2;
        }

        .cv-banner-content {
            position: relative;
            z-index: 3;
            padding: 1.5rem 2rem;
            max-width: 580px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
            gap: 0.65rem;
        }

        .cv-banner-header {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            padding: 0.3rem 0.75rem;
            border-radius: 50px;
            width: fit-content;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .cv-banner-brand-logo {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2px;
        }

        .cv-banner-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .cv-banner-brand-name {
            font-size: 0.75rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.02em;
        }

        .cv-banner-headline {
            font-size: clamp(1.05rem, 1.8vw, 1.45rem);
            font-weight: 400;
            color: #ffffff;
            line-height: 1.3;
            margin: 0;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
        }

        .cv-banner-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-top: 0.15rem;
        }

        .cv-banner-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            padding: 0.25rem 0.7rem;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }

        .cv-banner-pill:hover {
            background: rgba(255, 255, 255, 0.32);
            color: #ffffff;
        }

        /* Swiper pagination below card (Dark Navy / Slate Gray, NOT green) */
        .hero-banner-swiper-pagination {
            position: relative !important;
            bottom: auto !important;
            margin-top: 0.65rem !important;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            z-index: 12;
        }

        .hero-banner-swiper-pagination .swiper-pagination-bullet {
            background: #64748B !important;
            opacity: 0.35 !important;
            width: 8px;
            height: 8px;
            transition: all 0.3s ease;
            margin: 0 !important;
        }

        .hero-banner-swiper-pagination .swiper-pagination-bullet-active {
            background: #0A1930 !important;
            opacity: 1 !important;
            width: 22px !important;
            border-radius: 10px !important;
        }

        /* Responsive adjustments */
        @media (max-width: 991px) {
            .cv-hero-top {
                flex-direction: column;
                gap: 0.5rem;
            }

            .cv-hero-top-left {
                max-width: 100%;
            }

            .cv-hero-mid {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.6rem;
            }

            .cv-hero-desc {
                max-width: 100%;
            }

            .cv-banner-card {
                aspect-ratio: 3448 / 914;
                height: auto;
                min-height: 160px;
            }

            .cv-banner-content {
                padding: 1.25rem 1.5rem;
            }
        }

        /* ═══════════════════════════════════════
                   MOBILE HERO — Full Bleed Image Layout
                   ═══════════════════════════════════════ */
        @media (max-width: 768px) {

            /* Section becomes the banner — full-height, image as background */
            .cv-hero-modern {
                position: relative;
                padding: 4.5rem 0 2rem !important;
                overflow: hidden;
                min-height: 80dvh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                background-color: #030712 !important;
            }

            /* Full-bleed background image layer */
            .cv-hero-mob-bg {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center top;
                display: block;
                z-index: 0;
            }

            /* Dark gradient overlay: Extra dark for maximum legibility */
            .cv-hero-mob-grad {
                position: absolute;
                inset: 0;
                z-index: 1;
                background: linear-gradient(160deg,
                        rgba(1, 4, 10, 0.98) 0%,
                        rgba(3, 8, 20, 0.92) 40%,
                        rgba(5, 12, 26, 0.80) 75%,
                        rgba(5, 12, 26, 0.50) 100%);
                pointer-events: none;
            }

            /* Content sits on top */
            .cv-hero-grid {
                position: relative;
                z-index: 2;
                padding: 0 1.25rem calc(env(safe-area-inset-bottom, 0px) + 2.5rem);
                width: 100%;
                max-width: 100%;
            }

            /* Hide desktop elements on mobile */
            .cv-hero-top,
            .cv-hero-mid,
            .cv-hero-banner-wrap,
            .cv-static-logo-badge {
                display: none !important;
            }

            /* Mobile-only content block */
            .cv-hero-mob-content {
                display: flex !important;
                flex-direction: column;
                gap: 1.25rem;
                padding-bottom: 0;
            }

            .cv-hero-mob-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.45rem;
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.1em;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.85);
            }

            .cv-hero-mob-badge::before {
                content: '';
                width: 20px;
                height: 2px;
                background: #00D68F;
                border-radius: 2px;
                flex-shrink: 0;
            }

            .cv-hero-mob-title {
                font-size: 2.25rem;
                font-weight: 500;
                color: #ffffff;
                line-height: 1.18;
                letter-spacing: -0.025em;
                margin: 0;
                white-space: pre-line;
                text-shadow: 0 2px 14px rgba(0, 0, 0, 0.5);
            }

            .cv-hero-mob-desc {
                font-size: 0.83rem;
                color: rgba(255, 255, 255, 0.85);
                line-height: 1.55;
                margin: 0;
                padding-left: 0.85rem;
                border-left: 2.5px solid #00D68F;
                max-width: 90%;
            }

            /* Capsule buttons with dynamic gradient support */
            .cv-hero-mob-ctas {
                display: flex;
                flex-direction: column;
                gap: 0.65rem;
                width: 100%;
            }

            .cv-hero-mob-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.55rem;
                padding: 0.85rem 1.5rem;
                border-radius: 100px;
                font-size: 0.88rem;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.22s ease;
                letter-spacing: 0.01em;
            }

            .cv-hero-mob-btn-primary {
                background: linear-gradient({{ $settings['hero_btn_primary_dir'] ?? '135deg' }},
                        {{ $settings['hero_btn_primary_start'] ?? '#00D68F' }}
                        ,
                        {{ $settings['hero_btn_primary_end'] ?? '#00A664' }}
                    );
                color: #ffffff !important;
                border: none;
                box-shadow: 0 6px 20px rgba(0, 166, 100, 0.45);
            }

            .cv-hero-mob-btn-primary:hover {
                filter: brightness(1.08);
                transform: translateY(-1px);
            }

            .cv-hero-mob-btn-outline {
                background: linear-gradient(135deg,
                        {{ $settings['hero_btn_secondary_start'] ?? 'rgba(255,255,255,0.18)' }}
                        ,
                        {{ $settings['hero_btn_secondary_end'] ?? 'rgba(255,255,255,0.08)' }}
                    );
                color: #ffffff !important;
                border: 1.5px solid
                    {{ $settings['hero_btn_secondary_border'] ?? 'rgba(255,255,255,0.45)' }}
                ;
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
            }

            .cv-hero-mob-btn-outline:hover {
                background: rgba(255, 255, 255, 0.25);
                color: #ffffff !important;
            }

            /* Pagination dots — still visible at bottom on mobile */
            .cv-hero-mob-dots {
                display: flex;
                justify-content: center;
                gap: 5px;
                margin-top: 1rem;
            }

            .cv-hero-mob-dots span {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.35);
                display: inline-block;
                transition: all 0.3s;
            }

            .cv-hero-mob-dots span.active {
                width: 18px;
                border-radius: 10px;
                background: #ffffff;
            }
        }

        @endif

        /* ── PRODUCTS ─────────────────────── */
        .cv-products {
            background: var(--bg-base);
        }

        .cv-products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .cv-product-card {
            background: var(--bg-base);
            border: 1.5px solid var(--border-1);
            border-radius: 16px;
            padding: 2rem 1.75rem;
            text-decoration: none;
            display: block;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 16px rgba(56, 189, 248, 0.05);
        }

        .cv-product-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--brand), var(--brand), #93c5fd);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .cv-product-card:hover {
            border-color: #334155;
            transform: translateY(-8px);
            box-shadow: 0 32px 80px rgba(56, 189, 248, 0.15), 0 0 0 1px rgba(56, 189, 248, 0.1);
        }

        .cv-product-card:hover::after {
            transform: scaleX(1);
        }

        .cv-product-type {
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--brand);
            margin-bottom: 0.375rem;
        }

        .cv-product-name {
            font-size: 1.375rem;
            font-weight: 900;
            color: var(--text-1);
            letter-spacing: -0.02em;
            margin-bottom: 0.25rem;
        }

        .cv-product-size {
            font-size: 0.8125rem;
            font-weight: 400;
            color: var(--text-3);
            margin-bottom: 1.25rem;
        }

        .cv-product-specs {
            border-top: 1px solid var(--border-1);
            padding-top: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.625rem;
        }

        .cv-spec-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cv-spec-key {
            font-size: 0.75rem;
            font-weight: 400;
            color: var(--text-3);
        }

        .cv-spec-val {
            font-size: 0.8125rem;
            font-weight: 700;
            color: var(--text-1);
        }

        .cv-spec-val.highlight {
            color: #1E293B;
        }

        .cv-product-cta {
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--brand);
            transition: gap 0.2s;
        }

        .cv-product-card:hover .cv-product-cta {
            gap: 0.625rem;
        }

        /* ── ADVANTAGES ───────────────────── */
        .cv-advantages {
            background: var(--bg-1);
        }

        .cv-adv-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .cv-adv-card {
            background: var(--bg-base);
            border: 1px solid var(--border-2);
            border-radius: 12px;
            padding: 1.75rem;
            transition: all 0.3s ease;
            color: var(--text-1);
        }

        .cv-adv-card:hover {
            background: var(--bg-2);
            border-color: var(--accent);
            transform: translateY(-4px);
        }

        .cv-adv-icon {
            width: 48px;
            height: 48px;
            background: var(--bg-2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            color: var(--accent-dark);
        }

        .cv-adv-title {
            font-size: 1rem;
            font-weight: 300;
            color: var(--text-1);
            margin-bottom: 0.5rem;
        }

        .cv-adv-desc {
            font-size: 0.8125rem;
            font-weight: 300;
            color: var(--text-3);
            line-height: 1.65;
        }

        /* ── APPLICATIONS ─────────────────── */
        .cv-apps {
            background: var(--bg-1);
        }

        .cv-apps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.25rem;
            margin-top: 3rem;
        }

        .cv-app-card {
            background: var(--bg-base);
            border: 1.5px solid var(--border-1);
            border-radius: 12px;
            padding: 1.75rem 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .cv-app-card:hover {
            border-color: var(--accent);
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(56, 189, 248, 0.12);
        }

        .cv-app-emoji {
            font-size: 2.25rem;
            display: block;
            margin-bottom: 0.875rem;
            line-height: 1;
        }

        .cv-app-title {
            font-size: 0.9375rem;
            font-weight: 300;
            color: var(--text-1);
            margin-bottom: 0.375rem;
        }

        .cv-app-desc {
            font-size: 0.75rem;
            font-weight: 300;
            color: var(--text-3);
            line-height: 1.5;
        }

        /* ── GALLERY PREVIEW ──────────────── */
        .cv-gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 220px);
            gap: 1rem;
            margin-top: 3rem;
        }

        .cv-gallery-grid .gallery-item:first-child {
            grid-column: span 2;
            grid-row: span 2;
        }

        .cv-gallery-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #F1F5F9, #E2E8F0);
            border-radius: 10px;
        }

        .cv-gallery-placeholder-inner {
            text-align: center;
            color: #64748B;
        }

        /* ── TESTIMONIALS ─────────────────── */
        .cv-testimonials {
            background: var(--bg-dark);
        }

        .cv-testi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .cv-testi-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 16px;
            padding: 2rem;
            position: relative;
        }

        .cv-testi-quote {
            font-size: 2.5rem;
            color: #334155;
            opacity: 0.3;
            line-height: 1;
            margin-bottom: 0.5rem;
            font-family: Georgia, serif;
        }

        .cv-testi-text {
            font-size: 0.875rem;
            font-weight: 300;
            color: rgba(255, 255, 255, 0.65);
            line-height: 1.75;
            margin-bottom: 1.5rem;
            font-style: italic;
        }

        .cv-testi-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .cv-testi-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brand), var(--brand));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: 800;
            color: #fff;
            flex-shrink: 0;
        }

        .cv-testi-name {
            font-size: 0.9375rem;
            font-weight: 300;
            color: #fff;
        }

        .cv-testi-company {
            font-size: 0.75rem;
            font-weight: 300;
            color: rgba(255, 255, 255, 0.45);
        }

        .cv-testi-stars {
            display: flex;
            gap: 2px;
            margin-bottom: 1rem;
        }

        /* ── COVERAGE MAP ─────────────────── */
        .cv-coverage {
            background: var(--bg-2);
        }

        .cv-coverage-areas {
            display: flex;
            flex-wrap: wrap;
            gap: 0.625rem;
            margin-top: 2rem;
        }

        .cv-area-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background: var(--bg-base);
            border: 1px solid var(--border-1);
            border-radius: 20px;
            padding: 0.4rem 0.875rem;
            font-size: 0.8rem;
            font-weight: 400;
            color: var(--text-2);
            transition: all 0.2s;
        }

        .cv-area-chip:hover {
            border-color: var(--accent);
            color: var(--accent-deep);
            background: var(--accent-glow);
        }

        .cv-area-chip::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #334155;
            flex-shrink: 0;
        }

        /* ── CTA SECTION ──────────────────── */
        .cv-cta {
            background: linear-gradient(135deg, var(--brand) 0%, var(--brand) 50%, var(--brand) 100%);
            position: relative;
            overflow: hidden;
        }

        .cv-cta::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 60% 80% at 80% 50%, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
            pointer-events: none;
        }

        .cv-cta-inner {
            max-width: 860px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        /* ── ARTICLES ─────────────────────── */
        .cv-articles {
            background: var(--bg-1);
        }

        .cv-articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .cv-article-card {
            background: var(--bg-base);
            border: 1.5px solid var(--border-1);
            border-radius: 14px;
            overflow: hidden;
            text-decoration: none;
            display: block;
            transition: all 0.3s ease;
        }

        .cv-article-card:hover {
            border-color: transparent;
            transform: translateY(-8px);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.15), 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        .cv-article-thumb {
            height: 180px;
            background: linear-gradient(135deg, var(--bg-2), var(--bg-3));
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-4);
            font-size: 0.8rem;
        }

        .cv-article-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .cv-article-card:hover .cv-article-thumb img {
            transform: scale(1.06);
        }

        .cv-article-body {
            padding: 1.5rem;
        }

        .cv-article-cat {
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--brand);
            margin-bottom: 0.5rem;
        }

        .cv-article-title {
            font-size: 1rem;
            font-weight: 300;
            color: var(--text-1);
            line-height: 1.4;
            margin-bottom: 0.625rem;
        }

        .cv-article-excerpt {
            font-size: 0.8125rem;
            font-weight: 300;
            color: var(--text-3);
            line-height: 1.65;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .cv-article-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.75rem;
            color: var(--text-4);
        }

        /* ── ELEGANT MINIMALIST CLIENT BAR ──────────── */
        .cv-clients-section {
            background: #ffffff;
            padding: 1.5rem 0 1.75rem;
            border-top: 1px solid #F1F5F9;
            border-bottom: 1px solid #F1F5F9;
            overflow: hidden;
            position: relative;
        }

        .cv-marquee-container {
            width: 100%;
            overflow: hidden;
            position: relative;
            display: flex;
        }

        .cv-marquee-container::before,
        .cv-marquee-container::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 140px;
            z-index: 2;
            pointer-events: none;
        }

        .cv-marquee-container::before {
            left: 0;
            background: linear-gradient(to right, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0));
        }

        .cv-marquee-container::after {
            right: 0;
            background: linear-gradient(to left, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0));
        }

        @keyframes scrollLeftSlow {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .cv-marquee-track {
            display: flex;
            align-items: center;
            gap: 4rem;
            padding: 0.5rem 1rem;
            width: max-content;
            animation: scrollLeftSlow 35s linear infinite;
        }

        .cv-marquee-container:hover .cv-marquee-track {
            animation-play-state: paused;
        }

        .cv-client-minimal-item {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 48px;
            padding: 0 0.5rem;
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }

        .cv-client-logo-img {
            max-height: 44px;
            max-width: 150px;
            width: auto;
            height: auto;
            object-fit: contain;
            filter: grayscale(100%);
            opacity: 0.6;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            display: block;
        }

        .cv-client-minimal-item:hover .cv-client-logo-img {
            filter: grayscale(0%);
            opacity: 1;
            transform: scale(1.08);
        }

        @media (max-width: 768px) {
            .cv-clients-section {
                padding: 1.25rem 0 1.5rem;
            }

            .cv-marquee-track {
                gap: 2.25rem;
                animation-duration: 25s;
            }

            .cv-client-minimal-item {
                height: 38px;
            }

            .cv-client-logo-img {
                max-height: 36px;
                max-width: 120px;
            }

            .cv-marquee-container::before,
            .cv-marquee-container::after {
                width: 50px;
            }
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .cv-hero-grid {
                grid-template-columns: 1fr 1fr;
            }

            .cv-hero-right {
                display: none;
            }

            .cv-hero-center {
                height: 420px;
            }

            .cv-explainer-grid {
                grid-template-columns: 1fr;
            }

            .cv-gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                grid-template-rows: auto;
            }

            .cv-gallery-grid .gallery-item:first-child {
                grid-column: 1;
            }
        }

        @media (max-width: 640px) {
            .cv-hero-modern {
                padding-top: calc(46px + 1.5rem);
            }

            .cv-hero-grid {
                grid-template-columns: 1fr;
            }

            .cv-gallery-grid {
                grid-template-columns: 1fr;
            }

            .cv-products-grid,
            .cv-adv-grid,
            .cv-apps-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    {{-- ════ HERO SECTION: MODEL 1 vs MODEL 2 ════ --}}
    @if(($settings['section_show_hero'] ?? '1') === '1')
        @php
            $heroModel = $settings['hero_model'] ?? 'model_1';
        @endphp

        @if($heroModel === 'model_2')
            {{-- ══════════════════════════════════════════════════
            HERO MODEL 2: MODERN EDITORIAL HEADLINE & BIG SLIDER (100% PERSIS REFERENSI)
            ══════════════════════════════════════════════════ --}}
            @php
                $h2Line1 = !empty($settings['hero_model2_line1']) ? $settings['hero_model2_line1'] : 'We design solutions';
                $h2Prefix = !empty($settings['hero_model2_prefix']) ? $settings['hero_model2_prefix'] : 'that drive';
                $h2Highlight = !empty($settings['hero_model2_highlight']) ? $settings['hero_model2_highlight'] : 'business.';
                $h2HighlightColor = $settings['hero_model2_highlight_color'] ?? '#0084ff';
                $h2HighlightTextColor = $settings['hero_model2_highlight_text_color'] ?? '#FFFFFF';
                $h2Line1Bold = ($settings['hero_model2_line1_bold'] ?? '0') === '1';
                $h2PrefixBold = ($settings['hero_model2_prefix_bold'] ?? '1') === '1';
                $h2HighlightBold = ($settings['hero_model2_highlight_bold'] ?? '1') === '1';
                $h2HasShape = $settings['hero_model2_has_shape'] ?? 'highlight';
                $h2FontSize = $settings['hero_model2_font_size'] ?? 'medium';

                $h2IconType = $settings['hero_model2_icon_type'] ?? 'sparkle';
                $h2IconBg = $settings['hero_model2_icon_bg'] ?? '#0084ff';
                $h2IconColor = $settings['hero_model2_icon_color'] ?? '#FFFFFF';
                $h2IconCustomSvg = $settings['hero_model2_icon_svg'] ?? '';

                $h2Desc = !empty($settings['hero_model2_desc']) ? $settings['hero_model2_desc'] : 'At Opus, we help companies build stronger brands, better products, and websites that actually perform.';
                $h2LinkText = !empty($settings['hero_model2_link_text']) ? $settings['hero_model2_link_text'] : 'Browse our services';
                $h2LinkUrl = !empty($settings['hero_model2_link_url']) ? $settings['hero_model2_link_url'] : route('products');
                $h2Bg = !empty($settings['hero_model2_bg']) ? $settings['hero_model2_bg'] : '#FAF9F6';
                $h2SliderRadius = $settings['hero_model2_slider_radius'] ?? '16px';
                $h2AutoplaySec = (int) ($settings['hero_model2_slider_autoplay'] ?? 5);
                $h2AutoplayMs = $h2AutoplaySec > 0 ? $h2AutoplaySec * 1000 : 5000;

                // Collect Slider Images with descriptive per-slide alt attributes
                $h2DefaultAlts = [
                    'Distributor Peralatan Bengkel Otomotif — ' . ($companyName ?? 'Panca Jaya Equipment'),
                    'Car Lift, Two Post Lift & Four Post Lift — ' . ($companyName ?? 'Panca Jaya Equipment'),
                    'Tyre Changer, Wheel Balancer & Spooring 3D — ' . ($companyName ?? 'Panca Jaya Equipment'),
                    'Workshop Tools, Compressor & Car Wash Equipment — ' . ($companyName ?? 'Panca Jaya Equipment'),
                ];
                $h2SliderImages = [];
                for ($si = 1; $si <= 4; $si++) {
                    $k = 'hero_model2_slide_' . $si;
                    if (!empty($settings[$k])) {
                        $idx = count($h2SliderImages);
                        $h2SliderImages[] = [
                            'url' => asset('storage/' . $settings[$k]),
                            'alt' => $h2DefaultAlts[$idx] ?? ($h2Line1 . ' — Slide ' . ($idx + 1)),
                        ];
                    }
                }
                $includeHeroSlides = ($settings['hero_model2_include_hero_slides'] ?? '1') === '1';
                if (($includeHeroSlides || count($h2SliderImages) === 0) && isset($heroSlides) && $heroSlides->count() > 0) {
                    foreach ($heroSlides as $hs) {
                        if (!empty($hs->image)) {
                            $idx = count($h2SliderImages);
                            $slideAlt = !empty($hs->title)
                                ? trim(preg_replace('/\s+/', ' ', $hs->title)) . (!empty($hs->subtitle) ? ' — ' . trim($hs->subtitle) : '')
                                : ($h2DefaultAlts[$idx] ?? ($h2Line1 . ' — Slide ' . ($idx + 1)));
                            $h2SliderImages[] = [
                                'url' => asset('storage/' . $hs->image),
                                'alt' => $slideAlt,
                            ];
                        }
                    }
                }
                if (count($h2SliderImages) === 0) {
                    if (!empty($settings['hero_featured_image'])) {
                        $idx = count($h2SliderImages);
                        $h2SliderImages[] = [
                            'url' => asset('storage/' . $settings['hero_featured_image']),
                            'alt' => $h2DefaultAlts[$idx] ?? ($h2Line1 . ' — Slide ' . ($idx + 1)),
                        ];
                    }
                    foreach (['hero_bg_image_1', 'hero_bg_image_2', 'hero_bg_image_3', 'hero_bg_image_4'] as $bgk) {
                        if (!empty($settings[$bgk])) {
                            $idx = count($h2SliderImages);
                            $h2SliderImages[] = [
                                'url' => asset('storage/' . $settings[$bgk]),
                                'alt' => $h2DefaultAlts[$idx] ?? ($h2Line1 . ' — Slide ' . ($idx + 1)),
                            ];
                        }
                    }
                }
                if (count($h2SliderImages) === 0) {
                    $h2SliderImages[] = [
                        'url' => asset('images/about-featured-default.jpg'),
                        'alt' => $h2DefaultAlts[0],
                    ];
                }

                $h2IconSvg = match ($h2IconType) {
                    'bolt' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>',
                    'shield' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>',
                    'check' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>',
                    'gear' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
                    'custom' => !empty($h2IconCustomSvg) ? $h2IconCustomSvg : '<svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z"/></svg>',
                    default => '<svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z"/></svg>',
                };
            @endphp

            <style>
                .mse-h2-hero {
                    background-color:
                        {{ $h2Bg }}
                    ;
                    padding: 3.5rem 0 4.5rem;
                    position: relative;
                    font-family: 'Montserrat', sans-serif;
                    overflow: hidden;
                }

                .mse-h2-container {
                    max-width: 1240px;
                    margin: 0 auto;
                    padding: 0 1.5rem;
                }

                /* ── Top Row: Headline Kiri + Deskripsi Kanan ── */
                .mse-h2-top-row {
                    display: flex;
                    align-items: flex-start;
                    justify-content: space-between;
                    gap: 2.5rem;
                    margin-bottom: 2.75rem;
                }

                .mse-h2-headline-col {
                    flex: 1 1 60%;
                    min-width: 0;
                }

                .mse-h2-title {
                    margin: 0;
                    font-family: 'Montserrat', sans-serif;
                    font-size: {{ match($h2FontSize) {
                        'small' => 'clamp(1.4rem, 2.5vw, 2.15rem)',
                        'large' => 'clamp(1.95rem, 3.8vw, 3.25rem)',
                        default => 'clamp(1.65rem, 3.1vw, 2.65rem)',
                    } }};
                    font-weight: 400;
                    line-height: 1.18;
                    letter-spacing: -0.02em;
                    color: #0f172a;
                }

                .mse-h2-line1 {
                    display: block;
                    margin-bottom: 0.35rem;
                    color: #0f172a;
                }

                .mse-h2-line1.is-bold,
                .mse-h2-prefix.is-bold,
                .mse-h2-highlight-box.is-bold {
                    font-weight: 700;
                }

                .mse-h2-line1.is-normal,
                .mse-h2-prefix.is-normal,
                .mse-h2-highlight-box.is-normal {
                    font-weight: 400;
                }

                .mse-h2-line2 {
                    display: inline-flex;
                    align-items: center;
                    flex-wrap: nowrap;
                    gap: 0.45rem 0.65rem;
                    color: #0f172a;
                    white-space: nowrap;
                }

                /* ── Icon Badge Bulat ── */
                .mse-h2-icon-badge {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    width: clamp(34px, 3.6vw, 46px);
                    height: clamp(34px, 3.6vw, 46px);
                    border-radius: 50%;
                    background: {{ $h2IconBg }};
                    color: {{ $h2IconColor }};
                    flex-shrink: 0;
                    box-shadow: 0 4px 14px rgba(0, 132, 255, 0.25);
                    transition: transform 0.3s ease;
                }

                .mse-h2-icon-badge svg {
                    width: 55%;
                    height: 55%;
                }

                .mse-h2-title:hover .mse-h2-icon-badge {
                    transform: rotate(15deg) scale(1.05);
                }

                .mse-h2-prefix {
                    display: inline-block;
                    color: #0f172a;
                }

                /* ── Shape Kotak Highlight (Default Merah / Custom) ── */
                .mse-h2-highlight-box {
                    display: inline-block;
                    line-height: 1.1;
                    letter-spacing: -0.02em;
                    transition: all 0.2s ease;
                }

                .mse-h2-highlight-box.mse-h2-shape-active,
                .mse-h2-line1.mse-h2-shape-active {
                    background: {{ $h2HighlightColor }};
                    color: {{ $h2HighlightTextColor }} !important;
                    padding: 0.12em 0.42em;
                    border-radius: 4px;
                    box-shadow: 0 4px 14px rgba(0, 132, 255, 0.2);
                }

                .mse-h2-highlight-box.mse-h2-shape-none {
                    background: transparent;
                    color: #0f172a;
                    padding: 0;
                    box-shadow: none;
                }

                /* ── Kolom Kanan: Deskripsi & Link ── */
                .mse-h2-desc-col {
                    flex: 0 0 380px;
                    max-width: 380px;
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                    align-items: flex-start;
                    padding-top: 0.5rem;
                }

                .mse-h2-desc-text {
                    font-family: 'Montserrat', sans-serif;
                    font-size: clamp(0.92rem, 1.1vw, 1.02rem);
                    color: #4B5563;
                    line-height: 1.65;
                    margin: 0 0 1.5rem;
                    font-weight: 400;
                }

                .mse-h2-link {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.35rem;
                    font-family: 'Montserrat', sans-serif;
                    font-size: 0.95rem;
                    font-weight: 600;
                    color: #111827;
                    text-decoration: underline;
                    text-underline-offset: 5px;
                    text-decoration-thickness: 1.5px;
                    transition: all 0.25s ease;
                }

                .mse-h2-link:hover {
                    color: #0084ff;
                    text-decoration-color: #0084ff;
                }

                .mse-h2-link svg {
                    transition: transform 0.25s ease;
                }

                .mse-h2-link:hover svg {
                    transform: translate(3px, -3px);
                    color: #0084ff;
                }

                /* ── Big Slider Banner (100% Mobile Friendly) ── */
                .mse-h2-slider-card {
                    width: 100%;
                    border-radius:
                        {{ $h2SliderRadius }}
                    ;
                    overflow: hidden;
                    position: relative;
                    background: #E5E7EB;
                    box-shadow: 0 12px 36px rgba(0, 0, 0, 0.08);
                }

                .mse-h2-swiper {
                    width: 100%;
                    height: clamp(320px, 46vw, 560px);
                    position: relative;
                }

                .mse-h2-swiper .swiper-slide {
                    width: 100%;
                    height: 100%;
                    overflow: hidden;
                }

                .mse-h2-slide-img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    object-position: center;
                    display: block;
                    transition: transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
                }

                .mse-h2-slider-card:hover .mse-h2-slide-img {
                    transform: scale(1.02);
                }

                /* Slider Controls */
                .mse-h2-swiper .swiper-pagination-bullet {
                    width: 10px;
                    height: 10px;
                    background: #ffffff;
                    opacity: 0.65;
                    transition: all 0.3s ease;
                }

                .mse-h2-swiper .swiper-pagination-bullet-active {
                    opacity: 1;
                    width: 28px;
                    border-radius: 8px;
                    background: #0084ff;
                }

                .mse-h2-swiper-btn {
                    width: 44px;
                    height: 44px;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.85);
                    backdrop-filter: blur(8px);
                    color: #0F172A;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: all 0.25s ease;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                }

                .mse-h2-swiper-btn::after {
                    font-size: 16px;
                    font-weight: 900;
                }

                .mse-h2-swiper-btn:hover {
                    background: #0084ff;
                    color: #ffffff;
                    transform: scale(1.08);
                }

                /* Responsive Breakpoints */
                @media (max-width: 991px) {
                    .mse-h2-top-row {
                        flex-direction: column;
                        gap: 1.75rem;
                        margin-bottom: 2rem;
                    }

                    .mse-h2-desc-col {
                        flex: 1 1 100%;
                        max-width: 100%;
                        padding-top: 0;
                    }

                    .mse-h2-swiper {
                        height: 380px;
                    }
                }

                @media (max-width: 640px) {
                    .mse-h2-hero {
                        padding: 2.25rem 0 3rem;
                    }

                    .mse-h2-title {
                        font-size: 1.65rem;
                        line-height: 1.25;
                    }

                    .mse-h2-line2 {
                        white-space: normal;
                        flex-wrap: wrap;
                    }

                    .mse-h2-icon-badge {
                        width: 32px;
                        height: 32px;
                    }

                    .mse-h2-swiper {
                        height: 260px;
                    }

                    .mse-h2-swiper-btn {
                        display: none;
                    }
                }
            </style>

            <section class="mse-h2-hero" id="home">
                <div class="mse-h2-container">
                    {{-- Top Row: Headline Kiri + Deskripsi Kanan --}}
                    <div class="mse-h2-top-row">
                        <div class="mse-h2-headline-col" data-aos="fade-up">
                            <h1 class="mse-h2-title">
                                <span class="mse-h2-line1 {{ $h2HasShape === 'line1' || $h2HasShape === 'both' ? 'mse-h2-shape-active' : '' }} {{ $h2Line1Bold ? 'is-bold' : 'is-normal' }}">{{ $h2Line1 }} </span>
                                <span class="mse-h2-line2">
                                    <span class="mse-h2-icon-badge" title="Icon Badge">
                                        {!! $h2IconSvg !!}
                                    </span>
                                    <span class="mse-h2-prefix {{ $h2PrefixBold ? 'is-bold' : 'is-normal' }}">{{ $h2Prefix }}</span>
                                    @if(!empty($h2Highlight))
                                        <span class="mse-h2-highlight-box {{ $h2HasShape === 'highlight' || $h2HasShape === 'both' ? 'mse-h2-shape-active' : 'mse-h2-shape-none' }} {{ $h2HighlightBold ? 'is-bold' : 'is-normal' }}">{{ $h2Highlight }}</span>
                                    @endif
                                </span>
                            </h1>
                        </div>

                        <div class="mse-h2-desc-col" data-aos="fade-up" data-aos-delay="100">
                            <p class="mse-h2-desc-text">
                                {{ $h2Desc }}
                            </p>
                            @if(!empty($h2LinkText))
                                <a href="{{ $h2LinkUrl }}" class="mse-h2-link">
                                    <span>{{ $h2LinkText }}</span>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="7" y1="17" x2="17" y2="7"></line>
                                        <polyline points="7 7 17 7 17 17"></polyline>
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Slider Banner Row --}}
                    <div class="mse-h2-slider-card" data-aos="zoom-in" data-aos-delay="150">
                        <div class="swiper mse-h2-swiper">
                            <div class="swiper-wrapper">
                                @foreach($h2SliderImages as $sImg)
                                    <div class="swiper-slide">
                                        <img src="{{ is_array($sImg) ? $sImg['url'] : $sImg }}" alt="{{ is_array($sImg) ? $sImg['alt'] : $h2Line1 }}" class="mse-h2-slide-img" @if($loop->first) fetchpriority="high" loading="eager" @else loading="lazy" @endif>
                                    </div>
                                @endforeach
                            </div>
                            @if(count($h2SliderImages) > 1)
                                <div class="swiper-pagination mse-h2-swiper-pagination"></div>
                                <div class="swiper-button-prev mse-h2-swiper-btn mse-h2-swiper-prev"></div>
                                <div class="swiper-button-next mse-h2-swiper-btn mse-h2-swiper-next"></div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            @if(count($h2SliderImages) > 1)
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        if (typeof Swiper !== 'undefined') {
                            new Swiper('.mse-h2-swiper', {
                                loop: true,
                                speed: 800,
                                grabCursor: true,
                                autoplay: {
                                    delay: {{ $h2AutoplayMs }},
                                    disableOnInteraction: false,
                                    pauseOnMouseEnter: true
                                },
                                pagination: {
                                    el: '.mse-h2-swiper-pagination',
                                    clickable: true
                                },
                                navigation: {
                                    nextEl: '.mse-h2-swiper-next',
                                    prevEl: '.mse-h2-swiper-prev'
                                }
                            });
                        }
                    });
                </script>
            @endif

        @else
            {{-- ════ MODEL 1: SPLIT FORM & BANNER (ORIGINAL) ════ --}}
            @php
                // 1. Data Teks Hero
                $heroTitle = !empty($settings['page_home_hero_title'])
                    ? $settings['page_home_hero_title']
                    : "Solusi Lengkap Peralatan Bengkel\nModern untuk Bisnis Otomotif Anda";

                $heroDesc = !empty($settings['page_home_hero_desc'])
                    ? $settings['page_home_hero_desc']
                    : "Panca Jaya Equipment (PJE) menyediakan car lift, tyre changer, wheel balancer, wheel alignment (spooring), nitrogen generator, engine scanner, car wash equipment, dan workshop tools sejak 2004.";

                $heroBadgeText = $settings['page_home_hero_badge_text'] ?? 'Konsultasi Cepat';

                // 2. Background Images (Bisa Lebih dari 1)
                $heroBgImages = array_values(array_filter([
                    !empty($settings['hero_bg_image_1']) ? asset('storage/' . $settings['hero_bg_image_1']) : null,
                    !empty($settings['hero_bg_image_2']) ? asset('storage/' . $settings['hero_bg_image_2']) : null,
                    !empty($settings['hero_bg_image_3']) ? asset('storage/' . $settings['hero_bg_image_3']) : null,
                    !empty($settings['hero_bg_image_4']) ? asset('storage/' . $settings['hero_bg_image_4']) : null,
                ]));

                if (count($heroBgImages) === 0 && isset($heroSlides) && $heroSlides->count() > 0) {
                    foreach ($heroSlides as $hs) {
                        if (!empty($hs->image)) {
                            $heroBgImages[] = asset('storage/' . $hs->image);
                        }
                    }
                }

                // 3. Foto Utama / vBanner (Kolom Kiri)
                $heroFeatImg = !empty($settings['hero_featured_image'])
                    ? asset('storage/' . $settings['hero_featured_image'])
                    : (isset($heroSlides) && $heroSlides->count() > 0 && !empty($heroSlides->first()->image)
                        ? asset('storage/' . $heroSlides->first()->image)
                        : asset('images/about-featured-default.jpg'));

                // 4. WhatsApp Setting untuk Form Lead
                $waSetting = \App\Models\WaSetting::primary() ?? \App\Models\WaSetting::where('is_active', true)->first();
                $waNumber = $waSetting?->nomor_wa ?? ($settings['company_whatsapp'] ?? ($settings['phone_number'] ?? ($settings['phone'] ?? '082241162788')));
                $cleanWa = preg_replace('/[^0-9]/', '', $waNumber);
                if (str_starts_with($cleanWa, '0')) {
                    $cleanWa = '62' . substr($cleanWa, 1);
                }

                $heroBgColor = $settings['page_home_hero_bg'] ?? 'linear-gradient(135deg, #072B61 0%, #0B4592 50%, #083474 100%)';

                // 5. Opacity & Visual Settings from Admin
                $heroBgImgOpacity = number_format(($settings['hero_bg_image_opacity'] ?? 35) / 100, 2);
                $heroOverlayOpacity = number_format(($settings['hero_overlay_opacity'] ?? 85) / 100, 2);
                $heroFadeoutHeight = (int) ($settings['hero_fadeout_height'] ?? 240);
            @endphp

            <style>
                /* ══════════════════════════════════════════════════
                       MSE HERO SECTION (100% PERSIS REFERENSI)
                       ══════════════════════════════════════════════════ */
                .mse-hero-section {
                    position: relative;
                    background:
                        {{ $heroBgColor }}
                    ;
                    padding: 5.5rem 0 7rem;
                    padding: 4.5rem 0 2rem;
                    overflow: hidden;
                    font-family: 'Montserrat', sans-serif;
                    color: #ffffff;
                }

                /* ── BACKGROUND LAYER & MULTIPLE IMAGES CROSSFADE ── */
                .mse-hero-bg-layer {
                    position: absolute;
                    inset: 0;
                    z-index: 1;
                    overflow: hidden;
                    pointer-events: none;
                }

                .mse-hero-bg-slide {
                    position: absolute;
                    inset: 0;
                    background-size: cover;
                    background-position: center;
                    opacity:
                        {{ $heroBgImgOpacity }}
                    ;
                    mix-blend-mode: overlay;
                    transition: opacity 1.5s ease-in-out;
                }

                @if(count($heroBgImages) > 1)
                    .mse-hero-bg-slide {
                        animation: mseHeroBgFade
                            {{ count($heroBgImages) * 5 }}
                            s infinite;
                    }

                    @keyframes mseHeroBgFade {
                        0% {
                            opacity: 0;
                        }

                        15% {
                            opacity: 0.35;
                        }

                        45% {
                            opacity: 0.35;
                        }

                        60% {
                            opacity: 0;
                        }

                        100% {
                            opacity: 0;
                        }
                    }

                @endif .mse-hero-blue-overlay {
                    position: absolute;
                    inset: 0;
                    background: rgba(0, 0, 0,
                            {{ $heroOverlayOpacity }}
                        );
                    z-index: 2;
                    pointer-events: none;
                }

                /* ── FADEOUT TO BOTTOM (Seamless Fade into Next Section) ── */
                .mse-hero-fadeout {
                    display: none !important;
                }

                .mse-hero-container {
                    position: relative;
                    z-index: 5;
                    max-width: 1220px;
                    margin: 0 auto;
                    padding: 0 1.5rem;
                }

                /* ── TOP HEADER ROW: TITLE LEFT ONLY ── */
                .mse-hero-top-row {
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 2rem;
                    margin-bottom: 3.25rem;
                    margin-bottom: 2rem;
                }

                .mse-hero-header-left {
                    flex: 1;
                    max-width: 880px;
                }

                .mse-hero-header-right {
                    display: flex;
                    align-items: center;
                    justify-content: flex-end;
                    flex-shrink: 0;
                }

                .mse-hero-arrow-btn {
                    width: 56px;
                    height: 56px;
                    background: #ffffff;
                    color: #0084ff;
                    border-radius: 12px;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.16);
                    transition: all 0.25s ease;
                    text-decoration: none;
                    cursor: pointer;
                }

                .mse-hero-arrow-btn:hover {
                    background: #0084ff;
                    color: #ffffff;
                    transform: translateY(-2px) scale(1.06);
                    box-shadow: 0 8px 24px rgba(0, 132, 255, 0.35);
                }

                .mse-hero-title {
                    font-family: 'Montserrat', sans-serif;
                    font-size: clamp(1.9rem, 3.2vw, 3rem);
                    font-weight: 500;
                    color: #ffffff;
                    line-height: 1.18;
                    letter-spacing: -0.025em;
                    margin: 0 0 1.25rem;
                    white-space: pre-line;
                }

                .mse-hero-title strong {
                    font-weight: 800;
                }

                .mse-hero-desc {
                    font-family: 'Montserrat', sans-serif;
                    font-size: 1rem;
                    color: rgba(255, 255, 255, 0.88);
                    line-height: 1.7;
                    max-width: 660px;
                    margin: 0;
                }

                /* ── 2 COLUMN CARDS ROW (FLOATING OVER BACKGROUND) ── */
                .mse-hero-cards-row {
                    display: grid;
                    grid-template-columns: 1.15fr 0.85fr;
                    gap: 2rem;
                    align-items: stretch;
                    position: relative;
                    z-index: 5;
                }

                /* ── KOLOM KIRI: FOTO UTAMA / vBANNER (SUDUT TAJAM, TANPA OUTLINE, TINGGI SEJAJAR DENGAN FORM) ── */
                .mse-hero-banner-card {
                    background: #0B254E;
                    border-radius: 0 !important;
                    overflow: hidden;
                    position: relative;
                    box-shadow: none !important;
                    border: none !important;
                    outline: none !important;
                    display: flex;
                    flex-direction: column;
                    width: 100%;
                    height: 100%;
                    min-height: 100%;
                }

                .mse-hero-banner-img {
                    width: 100%;
                    height: 100% !important;
                    min-height: 100%;
                    object-fit: cover !important;
                    object-position: center;
                    display: block;
                    border-radius: 0 !important;
                    transition: transform 0.6s cubic-bezier(0.2, 0.8, 0.2, 1);
                }

                .mse-hero-banner-card:hover .mse-hero-banner-img {
                    transform: scale(1.03);
                }

                /* ── KOLOM KANAN: FORM REQUEST PENAWARAN (SUDUT TAJAM, TANPA OUTLINE, TANPA JARAK KOSONG) ── */
                .mse-hero-form-card {
                    background: #ffffff;
                    border-radius: 0 !important;
                    padding: 2rem 2.25rem;
                    box-shadow: none !important;
                    border: none !important;
                    outline: none !important;
                    display: flex;
                    flex-direction: column;
                    justify-content: flex-start !important;
                    gap: 0 !important;
                }

                .mse-hero-form-tag {
                    font-size: 0.72rem;
                    font-weight: 800;
                    letter-spacing: 0.08em;
                    text-transform: uppercase;
                    color: #0084ff;
                    margin-bottom: 0.25rem;
                }

                .mse-hero-form-title {
                    font-family: 'Montserrat', sans-serif;
                    font-size: 1.35rem;
                    font-weight: 800;
                    color: #0F172A;
                    line-height: 1.25;
                    margin: 0 0 0.35rem;
                    letter-spacing: -0.01em;
                }

                .mse-hero-form-desc {
                    font-size: 0.8rem;
                    color: #64748B;
                    line-height: 1.5;
                    margin: 0 0 0.85rem;
                }

                .mse-hero-form-body {
                    display: flex;
                    flex-direction: column;
                    gap: 0.85rem;
                }

                .mse-form-group {
                    display: flex;
                    flex-direction: column;
                    gap: 0.3rem;
                }

                .mse-form-label {
                    font-size: 0.78rem;
                    font-weight: 700;
                    color: #1E293B;
                    letter-spacing: 0.01em;
                }

                .mse-req {
                    color: #0084ff;
                    font-weight: 800;
                }

                .mse-input-wrap {
                    position: relative;
                    display: flex;
                    align-items: center;
                }

                .mse-input-wrap svg {
                    position: absolute;
                    left: 0.85rem;
                    color: #94A3B8;
                    pointer-events: none;
                    flex-shrink: 0;
                    transition: color 0.2s;
                }

                .mse-input-wrap.is-textarea svg {
                    top: 0.75rem;
                }

                .mse-hero-input {
                    width: 100%;
                    background: #F8FAFC;
                    border: 1px solid #CBD5E1;
                    border-radius: 0 !important;
                    padding: 0.65rem 0.85rem 0.65rem 2.45rem;
                    font-size: 0.85rem;
                    font-family: 'Montserrat', sans-serif;
                    color: #0F172A;
                    outline: none;
                    transition: all 0.2s ease;
                    box-sizing: border-box;
                }

                .mse-hero-input:focus {
                    background: #ffffff;
                    border-color: #0B4592;
                    box-shadow: 0 0 0 2px rgba(11, 69, 146, 0.15);
                }

                .mse-hero-input:focus+svg,
                .mse-input-wrap:focus-within svg {
                    color: #0B4592;
                }

                .mse-form-row-2 {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 0.75rem;
                }

                /* Red CTA Submit Button - SUDUT TAJAM */
                .mse-hero-submit-btn {
                    background: #0084ff;
                    color: #ffffff;
                    border: none;
                    border-radius: 0 !important;
                    padding: 0.85rem 1.5rem;
                    font-size: 0.875rem;
                    font-weight: 800;
                    letter-spacing: 0.04em;
                    text-transform: uppercase;
                    cursor: pointer;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.6rem;
                    margin-top: 0.35rem;
                    transition: all 0.25s ease;
                    box-shadow: 0 4px 14px rgba(0, 132, 255, 0.35);
                    font-family: 'Montserrat', sans-serif;
                    width: 100%;
                }

                .mse-hero-submit-btn:hover {
                    background: #0084ff;
                    transform: translateY(-2px);
                    box-shadow: 0 8px 20px rgba(0, 132, 255, 0.5);
                }

                .mse-hero-submit-btn:active {
                    transform: translateY(0);
                }

                .mse-form-alert {
                    display: none;
                    background: #DCFCE7;
                    border: 1px solid #86EFAC;
                    color: #15803D;
                    padding: 0.65rem 0.85rem;
                    border-radius: 8px;
                    font-size: 0.8rem;
                    font-weight: 700;
                    text-align: center;
                    margin-top: 0.5rem;
                }

                /* ── RESPONSIVE MOBILE FRIENDLY ── */
                /* ── POPUP MODAL PENAWARAN (KHUSUS MOBILE) ── */
                .mse-hero-modal-backdrop {
                    position: fixed;
                    inset: 0;
                    background: rgba(15, 23, 42, 0.75);
                    backdrop-filter: blur(4px);
                    z-index: 999999;
                    display: none;
                    align-items: center;
                    justify-content: center;
                    padding: 1rem;
                    opacity: 0;
                    transition: opacity 0.25s ease;
                }

                .mse-hero-modal-backdrop.is-open {
                    display: flex !important;
                    opacity: 1 !important;
                }

                .mse-hero-modal-dialog {
                    background: #ffffff;
                    width: 100%;
                    max-width: 500px;
                    max-height: 90vh;
                    overflow-y: auto;
                    padding: 2rem 1.75rem;
                    position: relative;
                    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
                }

                .mse-hero-modal-close {
                    position: absolute;
                    top: 1rem;
                    right: 1.25rem;
                    background: #F1F5F9;
                    border: none;
                    color: #475569;
                    font-size: 1.5rem;
                    line-height: 1;
                    width: 36px;
                    height: 36px;
                    border-radius: 50%;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: all 0.2s;
                }

                .mse-hero-modal-close:hover {
                    background: #0084ff;
                    color: #ffffff;
                }

                @media (max-width: 991px) {
                    .mse-hero-section {
                        padding: 4.5rem 0 5rem;
                        padding: 3.5rem 0 2rem;
                    }

                    .mse-hero-top-row {
                        flex-direction: row;
                        align-items: center;
                        justify-content: space-between;
                        gap: 1.25rem;
                        margin-bottom: 2rem;
                        margin-bottom: 1.5rem;
                    }

                    .mse-hero-cards-row {
                        grid-template-columns: 1fr;
                        gap: 0;
                    }

                    .mse-hero-banner-card {
                        height: auto;
                        min-height: unset;
                        aspect-ratio: 4 / 3;
                    }

                    .mse-hero-banner-img {
                        height: 100% !important;
                        aspect-ratio: 4 / 3 !important;
                    }

                    /* Khusus Mobile: Sembunyikan Form Card Inline */
                    .mse-hero-form-card {
                        display: none !important;
                    }
                }

                @media (max-width: 640px) {
                    .mse-hero-section {
                        padding: 3rem 0 3.5rem;
                        padding: 2.5rem 0 1.5rem;
                    }

                    .mse-hero-title {
                        font-size: 1.75rem;
                    }

                    .mse-hero-desc {
                        font-size: 0.875rem;
                    }

                    .mse-hero-arrow-btn {
                        width: 48px;
                        height: 48px;
                    }

                    .mse-hero-modal-dialog {
                        padding: 1.5rem 1.25rem;
                    }

                    .mse-form-row-2 {
                        grid-template-columns: 1fr;
                    }
                }
            </style>

            <section class="mse-hero-section" id="home">
                {{-- Background Layer & Fadeout --}}
                <div class="mse-hero-bg-layer">
                    @if(count($heroBgImages) > 0)
                        @foreach($heroBgImages as $idx => $bgImg)
                            <div class="mse-hero-bg-slide" style="background-image: url('{{ $bgImg }}'); animation-delay: {{ $idx * 5 }}s;">
                            </div>
                        @endforeach
                    @endif
                    <div class="mse-hero-blue-overlay"></div>
                    <div class="mse-hero-fadeout"></div>
                </div>

                <div class="mse-hero-container">
                    {{-- Top Header Row: Headline left, Arrow Button right --}}
                    <div class="mse-hero-top-row">
                        <div class="mse-hero-header-left">
                            <h1 class="mse-hero-title">
                                {!! nl2br(e(str_replace("\n", " \n", $heroTitle))) !!}
                            </h1>
                            <p class="mse-hero-desc">
                                {{ $heroDesc }}
                            </p>
                        </div>
                        <div class="mse-hero-header-right">
                            <a href="#request-penawaran" class="mse-hero-arrow-btn" id="mseHeroArrowTrigger"
                                title="Request Penawaran Cepat" aria-label="Request Penawaran Cepat">
                                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    {{-- 2 Columns Floating Cards: Kiri Foto Utama, Kanan Form Penawaran --}}
                    <div class="mse-hero-cards-row">
                        {{-- Kolom Kiri: Foto Utama / vBanner --}}
                        <div class="mse-hero-banner-card">
                            <img src="{{ $heroFeatImg }}" alt="Distributor Peralatan Bengkel Otomotif Surabaya - Panca Jaya Equipment" class="mse-hero-banner-img"
                                loading="eager" fetchpriority="high" width="600" height="450">
                        </div>

                        {{-- Kolom Kanan: Form Request Penawaran --}}
                        <div class="mse-hero-form-card" id="request-penawaran">
                            <div>
                                <div class="mse-hero-form-tag">LAYANAN & ESTIMASI RESMI</div>
                                <h3 class="mse-hero-form-title">{{ $settings['hero_form_title'] ?? 'Request Penawaran Harga' }}</h3>
                                <p class="mse-hero-form-desc">
                                    {{ $settings['hero_form_desc'] ?? 'Isi data proyek Anda untuk mendapatkan estimasi biaya dan proposal resmi dari teknisi kami.' }}
                                </p>
                            </div>

                            <form id="hero-penawaran-form" class="mse-hero-form-body">
                                {{-- 1. Nama Lengkap (Wajib) --}}
                                <div class="mse-form-group">
                                    <label class="mse-form-label">Nama Lengkap <span class="mse-req">*</span></label>
                                    <div class="mse-input-wrap">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                            <circle cx="12" cy="7" r="4" />
                                        </svg>
                                        <input type="text" name="nama" id="hero_f_nama" required placeholder="Nama Lengkap Anda"
                                            class="mse-hero-input">
                                    </div>
                                </div>

                                {{-- 2. Perusahaan / Instansi (Wajib) --}}
                                <div class="mse-form-group">
                                    <label class="mse-form-label">Perusahaan / Pabrik <span class="mse-req">*</span></label>
                                    <div class="mse-input-wrap">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                                            <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16" />
                                        </svg>
                                        <input type="text" name="perusahaan" id="hero_f_perusahaan" required
                                            placeholder="PT / CV / Pabrik Anda" class="mse-hero-input">
                                    </div>
                                </div>

                                {{-- 3 & 4. Lokasi & No WhatsApp (Wajib) --}}
                                <div class="mse-form-row-2">
                                    <div class="mse-form-group">
                                        <label class="mse-form-label">Lokasi Proyek / Kota <span class="mse-req">*</span></label>
                                        <div class="mse-input-wrap">
                                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>
                                            <input type="text" name="lokasi" id="hero_f_lokasi" required
                                                placeholder="Kota / Lokasi Bengkel (mis. Surabaya)" class="mse-hero-input">
                                        </div>
                                    </div>
                                    <div class="mse-form-group">
                                        <label class="mse-form-label">No. WhatsApp <span class="mse-req">*</span></label>
                                        <div class="mse-input-wrap">
                                            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                            </svg>
                                            <input type="tel" name="no_wa" id="hero_f_no_wa" required placeholder="08xxxxxxxxxx"
                                                class="mse-hero-input">
                                        </div>
                                    </div>
                                </div>

                                {{-- 5. Kebutuhan Layanan (Wajib) --}}
                                <div class="mse-form-group">
                                    <label class="mse-form-label">Kebutuhan Peralatan Bengkel <span class="mse-req">*</span></label>
                                    <div class="mse-input-wrap is-textarea">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                            <line x1="16" y1="13" x2="8" y2="13" />
                                            <line x1="16" y1="17" x2="8" y2="17" />
                                        </svg>
                                        <textarea name="kebutuhan" id="hero_f_kebutuhan" required rows="2"
                                            placeholder="Uraikan kebutuhan Anda (misal: Two Post Lift, Tyre Changer, Spooring 3D)..."
                                            class="mse-hero-input"></textarea>
                                    </div>
                                </div>

                                {{-- Tombol Submit Merah --}}
                                <button type="submit" id="hero-submit-btn" class="mse-hero-submit-btn">
                                    <span>{{ $settings['hero_form_btn_text'] ?? 'KIRIM REQUEST PENAWARAN' }}</span>
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"
                                        viewBox="0 0 24 24">
                                        <path d="M5 12h14M12 5l7 7-7 7" />
                                    </svg>
                                </button>

                                <div id="hero-form-alert" class="mse-form-alert"></div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Pop-up Modal Khusus Mobile: Form Request Penawaran --}}
                <div id="mseHeroOfferModal" class="mse-hero-modal-backdrop">
                    <div class="mse-hero-modal-dialog">
                        <button type="button" class="mse-hero-modal-close" id="mseHeroModalClose"
                            aria-label="Tutup">&times;</button>
                        <div style="margin-bottom: 1.25rem;">
                            <div class="mse-hero-form-tag">LAYANAN & ESTIMASI RESMI</div>
                            <h3 class="mse-hero-form-title" style="font-size:1.25rem;">
                                {{ $settings['hero_form_title'] ?? 'Request Penawaran Harga' }}</h3>
                            <p class="mse-hero-form-desc" style="font-size:0.8rem;">
                                {{ $settings['hero_form_desc'] ?? 'Isi data proyek Anda untuk mendapatkan estimasi biaya dan proposal resmi dari teknisi kami.' }}
                            </p>
                        </div>

                        <form id="hero-modal-penawaran-form" class="mse-hero-form-body">
                            {{-- 1. Nama Lengkap (Wajib) --}}
                            <div class="mse-form-group">
                                <label class="mse-form-label">Nama Lengkap <span class="mse-req">*</span></label>
                                <div class="mse-input-wrap">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg>
                                    <input type="text" name="nama" id="hero_m_nama" required placeholder="Nama Lengkap Anda"
                                        class="mse-hero-input">
                                </div>
                            </div>

                            {{-- 2. Perusahaan / Instansi (Wajib) --}}
                            <div class="mse-form-group">
                                <label class="mse-form-label">Perusahaan / Pabrik <span class="mse-req">*</span></label>
                                <div class="mse-input-wrap">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                                        <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16" />
                                    </svg>
                                    <input type="text" name="perusahaan" id="hero_m_perusahaan" required
                                        placeholder="PT / CV / Pabrik Anda" class="mse-hero-input">
                                </div>
                            </div>

                            {{-- 3 & 4. Lokasi & No WhatsApp (Wajib) --}}
                            <div class="mse-form-row-2">
                                <div class="mse-form-group">
                                    <label class="mse-form-label">Lokasi Proyek / Kota <span class="mse-req">*</span></label>
                                    <div class="mse-input-wrap">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        <input type="text" name="lokasi" id="hero_m_lokasi" required
                                            placeholder="Kota / Lokasi Bengkel (mis. Surabaya)" class="mse-hero-input">
                                    </div>
                                </div>
                                <div class="mse-form-group">
                                    <label class="mse-form-label">No. WhatsApp <span class="mse-req">*</span></label>
                                    <div class="mse-input-wrap">
                                        <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                        </svg>
                                        <input type="tel" name="no_wa" id="hero_m_no_wa" required placeholder="08xxxxxxxxxx"
                                            class="mse-hero-input">
                                    </div>
                                </div>
                            </div>

                            {{-- 5. Kebutuhan Layanan (Wajib) --}}
                            <div class="mse-form-group">
                                <label class="mse-form-label">Kebutuhan Peralatan Bengkel <span class="mse-req">*</span></label>
                                <div class="mse-input-wrap is-textarea">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                        <line x1="16" y1="13" x2="8" y2="13" />
                                        <line x1="16" y1="17" x2="8" y2="17" />
                                    </svg>
                                    <textarea name="kebutuhan" id="hero_m_kebutuhan" required rows="2"
                                        placeholder="Uraikan kebutuhan Anda (misal: Two Post Lift, Tyre Changer, Spooring 3D)..."
                                        class="mse-hero-input"></textarea>
                                </div>
                            </div>

                            <button type="submit" id="hero-modal-submit-btn" class="mse-hero-submit-btn">
                                <span>{{ $settings['hero_form_btn_text'] ?? 'KIRIM REQUEST PENAWARAN' }}</span>
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path d="M5 12h14M12 5l7 7-7 7" />
                                </svg>
                            </button>

                            <div id="hero-modal-form-alert" class="mse-form-alert"></div>
                        </form>
                    </div>
                </div>
            </section>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    // Trigger Arrow Button (Desktop: Scroll, Mobile: Open Popup Modal)
                    var arrowTrigger = document.getElementById('mseHeroArrowTrigger');
                    var modal = document.getElementById('mseHeroOfferModal');
                    var modalClose = document.getElementById('mseHeroModalClose');

                    if (arrowTrigger) {
                        arrowTrigger.addEventListener('click', function (e) {
                            if (window.innerWidth <= 991 && modal) {
                                e.preventDefault();
                                modal.classList.add('is-open');
                                document.body.style.overflow = 'hidden';
                            } else {
                                var targetCard = document.getElementById('request-penawaran');
                                if (targetCard) {
                                    e.preventDefault();
                                    targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                }
                            }
                        });
                    }

                    if (modalClose && modal) {
                        modalClose.addEventListener('click', function () {
                            modal.classList.remove('is-open');
                            document.body.style.overflow = '';
                        });
                        modal.addEventListener('click', function (e) {
                            if (e.target === modal) {
                                modal.classList.remove('is-open');
                                document.body.style.overflow = '';
                            }
                        });
                    }

                    // Handler Form Inline Desktop
                    var form = document.getElementById('hero-penawaran-form');
                    if (form) {
                        form.addEventListener('submit', function (e) {
                            e.preventDefault();
                            var btn = document.getElementById('hero-submit-btn');
                            var nama = document.getElementById('hero_f_nama').value.trim();
                            var perusahaan = document.getElementById('hero_f_perusahaan').value.trim();
                            var lokasi = document.getElementById('hero_f_lokasi').value.trim();
                            var noWa = document.getElementById('hero_f_no_wa').value.trim();
                            var kebutuhan = document.getElementById('hero_f_kebutuhan').value.trim();
                            var alertBox = document.getElementById('hero-form-alert');

                            if (!nama || !perusahaan || !lokasi || !noWa || !kebutuhan) {
                                alert('Mohon lengkapi semua field yang tersedia (semua field wajib diisi).');
                                return;
                            }

                            btn.disabled = true;
                            btn.innerHTML = '<span>Mengirim Permintaan...</span>';

                            var waText = "Halo Panca Jaya Equipment | " + window.location.hostname + "\n\n" +
                                "Nama: " + nama + "\n" +
                                "Perusahaan: " + perusahaan + "\n" +
                                "Lokasi: " + lokasi + "\n" +
                                "Telepon: " + noWa + "\n\n" +
                                "Pesan: " + kebutuhan + "\n\n" +
                                "Terima kasih.";

                            var waTargetUrl = "https://wa.me/{{ $cleanWa }}?text=" + encodeURIComponent(waText);

                            fetch("{{ route('lead.store') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "Accept": "application/json"
                                },
                                body: JSON.stringify({
                                    name: nama,
                                    company: perusahaan,
                                    location: lokasi,
                                    phone: noWa,
                                    product: "Request Penawaran Peralatan (" + lokasi + ")",
                                    message: kebutuhan + " | Lokasi: " + lokasi,
                                    source: "Hero Section Form Penawaran"
                                })
                            }).then(function () {
                                alertBox.style.display = 'block';
                                alertBox.textContent = '✓ Permintaan berhasil dikirim! Menghubungkan ke WhatsApp...';
                                setTimeout(function () {
                                    window.open(waTargetUrl, '_blank');
                                    btn.disabled = false;
                                    btn.innerHTML = '<span>KIRIM REQUEST PENAWARAN</span><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" /></svg>';
                                }, 500);
                            }).catch(function () {
                                window.open(waTargetUrl, '_blank');
                                btn.disabled = false;
                                btn.innerHTML = '<span>KIRIM REQUEST PENAWARAN</span><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" /></svg>';
                            });
                        });
                    }

                    // Handler Form Modal Mobile
                    var modalForm = document.getElementById('hero-modal-penawaran-form');
                    if (modalForm) {
                        modalForm.addEventListener('submit', function (e) {
                            e.preventDefault();
                            var mBtn = document.getElementById('hero-modal-submit-btn');
                            var mNama = document.getElementById('hero_m_nama').value.trim();
                            var mPerusahaan = document.getElementById('hero_m_perusahaan').value.trim();
                            var mLokasi = document.getElementById('hero_m_lokasi').value.trim();
                            var mNoWa = document.getElementById('hero_m_no_wa').value.trim();
                            var mKebutuhan = document.getElementById('hero_m_kebutuhan').value.trim();
                            var mAlertBox = document.getElementById('hero-modal-form-alert');

                            if (!mNama || !mPerusahaan || !mLokasi || !mNoWa || !mKebutuhan) {
                                alert('Mohon lengkapi semua field yang tersedia.');
                                return;
                            }

                            mBtn.disabled = true;
                            mBtn.innerHTML = '<span>Mengirim Permintaan...</span>';

                            var waText = "Halo Panca Jaya Equipment | " + window.location.hostname + "\n\n" +
                                "Nama: " + mNama + "\n" +
                                "Perusahaan: " + mPerusahaan + "\n" +
                                "Lokasi: " + mLokasi + "\n" +
                                "Telepon: " + mNoWa + "\n\n" +
                                "Pesan: " + mKebutuhan + "\n\n" +
                                "Terima kasih.";

                            var waTargetUrl = "https://wa.me/{{ $cleanWa }}?text=" + encodeURIComponent(waText);

                            fetch("{{ route('lead.store') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "Accept": "application/json"
                                },
                                body: JSON.stringify({
                                    name: mNama,
                                    company: mPerusahaan,
                                    location: mLokasi,
                                    phone: mNoWa,
                                    product: "Request Penawaran Peralatan (" + mLokasi + ")",
                                    message: mKebutuhan + " | Lokasi: " + mLokasi,
                                    source: "Hero Section Modal Mobile"
                                })
                            }).then(function () {
                                mAlertBox.style.display = 'block';
                                mAlertBox.textContent = '✓ Permintaan berhasil dikirim! Menghubungkan ke WhatsApp...';
                                setTimeout(function () {
                                    window.open(waTargetUrl, '_blank');
                                    mBtn.disabled = false;
                                    mBtn.innerHTML = '<span>KIRIM REQUEST PENAWARAN</span><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" /></svg>';
                                    if (modal) {
                                        modal.classList.remove('is-open');
                                        document.body.style.overflow = '';
                                    }
                                }, 500);
                            }).catch(function () {
                                window.open(waTargetUrl, '_blank');
                                mBtn.disabled = false;
                                mBtn.innerHTML = '<span>KIRIM REQUEST PENAWARAN</span><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" /></svg>';
                            });
                        });
                    }
                });
            </script>
        @endif {{-- END MODEL 1 vs MODEL 2 --}}
    @endif {{-- END section_show_hero --}}

    {{-- ════ PREMIUM CLIENTS BAR (MINIMALIST & ELEGANT SLOW MARQUEE) ════ --}}
    @php
        $logoClients = isset($clients) ? $clients->filter(fn($c) => !empty($c->logo)) : collect();
    @endphp
    @if(($settings['section_show_client'] ?? '1') === '1' && $logoClients->count() > 0)
        @php
            $clientSectionBg = \App\Models\Setting::get('page_home_client_bg') ?? '#FFFFFF';
        @endphp
        <section class="cv-clients-section" style="background: {{ $clientSectionBg }};">
            <div class="cv-marquee-container">
                <div class="cv-marquee-track">
                    {{-- Loop twice to create seamless infinite scroll effect --}}
                    @foreach([1, 2] as $loopGroup)
                        @foreach($logoClients as $client)
                            <div class="cv-client-minimal-item">
                                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->auto_alt }}"
                                    class="cv-client-logo-img" title="{{ $client->name }}" loading="lazy">
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ════ ABOUT SECTION (ASYMMETRIC SHOWCASE MATCHING REFERENCE) ════ --}}
    @php
        $yearsExp = max(20, (int) date('Y') - 2004) . '+';
        $aboutBadgeText = $settings['about_badge_text'] ?? 'Who We Are';
        $aboutDesc = $settings['about_desc'] ?? ('Panca Jaya Equipment (PJE) merupakan distributor peralatan bengkel otomotif, peralatan teknik, dan suku cadang terpercaya di Indonesia sejak tahun 2004.');
        $aboutMission = $settings['misi'] ?? 'Menyediakan produk peralatan bengkel berkualitas, solusi tepat guna, instalasi profesional, serta layanan purna jual yang dapat diandalkan.';
        $aboutLiftImg = file_exists(public_path('images/pje-about-lift.png'))
            ? asset('images/pje-about-lift.png') . '?v=' . filemtime(public_path('images/pje-about-lift.png'))
            : asset('images/pje-about-lift.jpg');
        $aboutInset1 = asset('images/pje-inset-1.jpg');
        $aboutInset2 = asset('images/pje-inset-2.jpg');
    @endphp

    @if(($settings['section_show_about'] ?? '1') === '1')
        <section id="tentang" class="pje-who-section">
            <svg class="pje-who-wave" viewBox="0 0 1440 340" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="pjeWave1" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#CBD5E1" stop-opacity="0.78"/>
                        <stop offset="50%" stop-color="#E2E8F0" stop-opacity="0.48"/>
                        <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/>
                    </linearGradient>
                    <linearGradient id="pjeWave2" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#94A3B8" stop-opacity="0.35"/>
                        <stop offset="65%" stop-color="#CBD5E1" stop-opacity="0.2"/>
                        <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path fill="url(#pjeWave2)" d="M0,110 C220,10 460,235 800,130 C1060,50 1260,150 1440,210 L1440,340 L0,340 Z"></path>
                <path fill="url(#pjeWave1)" d="M0,168 C280,65 540,260 900,165 C1140,102 1300,185 1440,235 L1440,340 L0,340 Z"></path>
                <path fill="#FFFFFF" fill-opacity="0.88" d="M0,245 C320,170 620,295 980,225 C1200,182 1340,235 1440,265 L1440,340 L0,340 Z"></path>
            </svg>

            <div class="pje-who-inner">
                {{-- Top Header Row: Left Title + Right Intro --}}
                <div class="pje-who-top" data-aos="fade-up">
                    <h2 class="pje-who-title">{{ $aboutBadgeText }}</h2>
                    <p class="pje-who-intro">
                        <strong>{{ $companyName ?? 'Panca Jaya Equipment' }}</strong> adalah distributor resmi peralatan bengkel otomotif, peralatan teknik, dan suku cadang terpercaya di Indonesia sejak tahun 2004.
                    </p>
                </div>

                {{-- Main Asymmetric Showcase --}}
                <div class="pje-who-grid">
                    {{-- Left/Top Card: Misi Kami --}}
                    <div class="pje-who-card pje-who-card-mission" data-aos="fade-up" data-aos-delay="50">
                        <span class="pje-who-arrow" aria-hidden="true">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                        </span>
                        <h3 class="pje-who-card-title">Misi Kami</h3>
                        <p class="pje-who-card-text">Menyediakan peralatan bengkel berkualitas tinggi dengan solusi tepat guna dan layanan purna jual profesional.</p>
                    </div>

                    {{-- Center/Bottom Overlapping Card: Kemitraan & Layanan --}}
                    <div class="pje-who-card pje-who-card-partner" data-aos="fade-up" data-aos-delay="120">
                        <span class="pje-who-arrow" aria-hidden="true">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                        </span>
                        <h3 class="pje-who-card-title">Kemitraan &amp; Layanan</h3>
                        <p class="pje-who-card-text">
                            Konsultasi, pengadaan, instalasi &amp; training mekanik, hingga perawatan dan suku cadang resmi seluruh Indonesia.
                        </p>
                    </div>

                    {{-- Right Visual: PJE Two Post Lift + Large Blue 20+ Circle --}}
                    <div class="pje-who-visual" data-aos="fade-left" data-aos-delay="150">
                        <div class="pje-who-dots" aria-hidden="true"></div>
                        <div class="pje-who-img-frame">
                            <img src="{{ $aboutLiftImg }}" alt="Two Post Lift - Panca Jaya Equipment" loading="lazy">
                        </div>
                        <div class="pje-who-circle">
                            <div class="pje-who-circle-num">{{ $yearsExp }}</div>
                            <div class="pje-who-circle-text">
                                Tahun Pengalaman melayani bengkel umum, dealer ATPM &amp; industri di Indonesia
                            </div>
                            <div class="pje-who-inset pje-who-inset-tr" aria-hidden="true">
                                <img src="{{ $aboutInset1 }}" alt="Wheel Alignment PJE" loading="lazy" onerror="this.parentElement.style.display='none'">
                            </div>
                            <div class="pje-who-inset pje-who-inset-bl" aria-hidden="true">
                                <img src="{{ $aboutInset2 }}" alt="Tyre Changer PJE" loading="lazy" onerror="this.parentElement.style.display='none'">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <style>
            .pje-who-section {
                background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
                padding: 5.5rem 0 5rem;
                position: relative;
                overflow: hidden;
                font-family: 'Montserrat', sans-serif;
            }
            .pje-who-wave {
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                height: 310px;
                pointer-events: none;
                z-index: 0;
            }
            .pje-who-inner {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 1.5rem;
                position: relative;
                z-index: 2;
            }
            .pje-who-top {
                display: grid;
                grid-template-columns: 1fr 1.15fr;
                gap: 2.5rem;
                align-items: start;
                margin-bottom: 3rem;
            }
            .pje-who-title {
                font-size: clamp(2.4rem, 4.8vw, 3.85rem);
                font-weight: 700;
                letter-spacing: -0.04em;
                line-height: 1;
                color: #0F172A;
                margin: 0;
                -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.95) 45%, rgba(0, 0, 0, 0.65) 100%);
                mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.95) 45%, rgba(0, 0, 0, 0.65) 100%);
            }
            .pje-who-intro {
                font-size: 0.96rem;
                line-height: 1.7;
                color: #475569;
                margin: 0;
                max-width: 520px;
            }
            .pje-who-intro strong {
                color: #0F172A;
                font-weight: 700;
            }
            .pje-who-grid {
                position: relative;
                min-height: 460px;
                display: grid;
                grid-template-columns: 380px 1fr;
                grid-template-rows: auto auto;
                gap: 1.35rem 2.5rem;
                align-items: start;
            }
            .pje-who-card {
                position: relative;
                background: #FFFFFF;
                border: 1px solid #E2E8F0;
                border-radius: 16px;
                padding: 1.85rem 1.75rem;
                box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05);
                z-index: 3;
                transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
            }
            .pje-who-card::before {
                content: '';
                position: absolute;
                inset: 0;
                border-radius: 16px;
                background: radial-gradient(ellipse at 50% 0%, rgba(0, 132, 255, 0.06) 0%, transparent 65%);
                pointer-events: none;
            }
            .pje-who-card:hover {
                transform: translateY(-4px);
                border-color: #0084ff;
                box-shadow: 0 16px 36px rgba(0, 132, 255, 0.1);
            }
            .pje-who-arrow {
                position: absolute;
                top: 1.25rem;
                right: 1.25rem;
                color: #94A3B8;
            }
            .pje-who-card-title {
                font-size: 1rem;
                font-weight: 700;
                color: #0F172A;
                margin: 0 0 0.85rem;
            }
            .pje-who-card-text {
                font-size: 0.875rem;
                line-height: 1.65;
                color: #475569;
                margin: 0;
            }
            .pje-who-card-mission {
                grid-column: 1 / 2;
                grid-row: 1 / 2;
            }
            .pje-who-card-partner {
                grid-column: 1 / 2;
                grid-row: 2 / 3;
                margin: 0;
                z-index: 4;
            }
            .pje-who-visual {
                grid-column: 2 / 3;
                grid-row: 1 / 3;
                position: relative;
                display: flex;
                align-items: flex-end;
                justify-content: center;
                min-height: 460px;
            }
            .pje-who-dots {
                position: absolute;
                top: 0;
                left: 20px;
                width: 280px;
                height: 160px;
                background-image: radial-gradient(#CBD5E1 1.4px, transparent 1.4px);
                background-size: 12px 12px;
                z-index: 0;
                pointer-events: none;
            }
            .pje-who-img-frame {
                position: relative;
                z-index: 2;
                width: 118%;
                max-width: 920px;
                background: transparent;
                border: none;
                box-shadow: none;
                overflow: visible;
                margin-right: -3.5rem;
                margin-bottom: -1.5rem;
            }
            .pje-who-img-frame img {
                width: 100%;
                height: auto;
                object-fit: contain;
                display: block;
                filter: drop-shadow(0 22px 34px rgba(15, 23, 42, 0.16));
            }
            .pje-who-circle {
                position: absolute;
                top: -22px;
                right: 6px;
                width: 162px;
                height: 162px;
                border-radius: 50%;
                background: linear-gradient(145deg, #0084ff 0%, #005ec4 100%);
                color: #FFFFFF;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                padding: 1.5rem;
                box-shadow: 0 18px 42px rgba(0, 132, 255, 0.38);
                z-index: 4;
            }
            .pje-who-circle-num {
                font-size: 2.35rem;
                font-weight: 700;
                line-height: 1;
                letter-spacing: -0.04em;
                margin-bottom: 0.45rem;
            }
            .pje-who-circle-text {
                font-size: 0.65rem;
                line-height: 1.45;
                color: rgba(255, 255, 255, 0.92);
                font-weight: 500;
            }
            .pje-who-inset {
                position: absolute;
                width: 56px;
                height: 56px;
                border-radius: 50%;
                border: 3px solid #FFFFFF;
                background: #FFFFFF;
                box-shadow: 0 8px 20px rgba(15, 23, 42, 0.16);
                overflow: hidden;
                z-index: 5;
            }
            .pje-who-inset img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }
            .pje-who-inset-tr {
                top: 14px;
                right: -18px;
            }
            .pje-who-inset-bl {
                bottom: -10px;
                left: -14px;
            }

            @media (max-width: 960px) {
                .pje-who-top {
                    grid-template-columns: 1fr;
                    gap: 1rem;
                    margin-bottom: 2rem;
                }
                .pje-who-grid {
                    grid-template-columns: 1fr;
                    grid-template-rows: auto;
                    gap: 1.15rem;
                }
                .pje-who-card-mission,
                .pje-who-card-partner,
                .pje-who-visual {
                    grid-column: 1 / -1;
                    grid-row: auto;
                    margin: 0;
                }
                .pje-who-visual {
                    min-height: auto;
                    margin-top: 1.5rem;
                    justify-content: center;
                }
                .pje-who-img-frame {
                    width: 100%;
                    max-width: 100%;
                    margin: 0;
                }
                .pje-who-circle {
                    width: 165px;
                    height: 165px;
                    top: -22px;
                    right: 10px;
                    padding: 1rem;
                }
                .pje-who-circle-num {
                    font-size: 2.25rem;
                }
                .pje-who-circle-text {
                    font-size: 0.65rem;
                }
            }
        </style>
    @endif

    {{-- ════ COMPANY HISTORY ════ --}}
    @include('components.company-history')

    <style>
        /* ══ ABOUT SECTION INDUSTRIAL GEOMETRIC ══ */
        .mse-about-section * {
            box-sizing: border-box;
        }

        /* ── TOP GRID ── */
        .mse-about-top {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            margin-bottom: 4rem;
        }

        /* ── BADGE ── */
        .mse-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #374151;
            margin-bottom: 1.25rem;
        }

        .mse-badge-dot {
            width: 8px;
            height: 8px;
            background: #0084ff;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* ── HEADING ── */
        .mse-about-heading {
            font-size: clamp(2rem, 3.5vw, 3rem);
            font-weight: 500;
            line-height: 1.15;
            letter-spacing: -0.025em;
            color: #0f172a;
            margin: 0 0 1.25rem;
        }

        .mse-about-heading strong {
            font-weight: 700;
        }

        /* ── DESC ── */
        .mse-about-desc {
            font-size: 0.97rem;
            line-height: 1.7;
            color: #475569;
            margin: 0 0 1.75rem;
            max-width: 480px;
        }

        /* ── CLIENT CIRCLES ── */
        .mse-clients-row {
            display: flex;
            align-items: center;
            margin-bottom: 0.6rem;
            padding-left: 0;
        }

        .mse-client-circle {
            width: 48px;
            height: 48px;
            border-radius: 50% !important;
            border: 2px solid #fff;
            overflow: hidden;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #334155;
            margin-right: -6px;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }

        .mse-client-circle img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 4px;
        }

        .mse-client-plus {
            background: #0084ff;
            color: #fff;
            font-size: 0.65rem;
        }

        .mse-client-tagline {
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
            margin: 0;
            padding-left: 4px;
        }

        /* ── RIGHT IMAGE ── */
        .mse-about-imgwrap {
            position: relative;
            width: 100%;
            aspect-ratio: 4/3;
        }

        .mse-about-feat-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 0;
            display: block;
        }

        .mse-floating-badge {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #0084ff;
            color: #fff;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.75rem 1.1rem;
            border-radius: 0;
            max-width: 180px;
            line-height: 1.4;
        }

        /* ── STATS COUNTER 5 CARDS (Image 1 & Hover Image 3) ── */
        .mse-stats-wrapper {
            padding-top: 3.5rem;
            border-top: 1px solid #E5E7EB;
        }

        .mse-stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        .mse-stat-card {
            background: #FFFFFF;
            padding: 2.25rem 1.25rem 2rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            border-right: 1px solid #E5E7EB;
            overflow: hidden;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1), background-color 0.4s ease;
            will-change: transform, box-shadow;
        }

        .mse-stat-card:last-child {
            border-right: none;
        }

        .mse-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.16);
            z-index: 10;
        }

        /* Dark image background on hover */
        .mse-stat-card-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transform: scale(1.08);
            transition: opacity 0.45s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 0;
            pointer-events: none;
        }

        .mse-stat-card-bg::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(17, 24, 39, 0.88);
            transition: background 0.4s ease;
        }

        .mse-stat-card:hover .mse-stat-card-bg {
            opacity: 1;
            transform: scale(1);
        }

        /* Bottom Industrial Safety Hazard Tape */
        .mse-stat-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: repeating-linear-gradient(-45deg,
                    #F97316,
                    #F97316 8px,
                    #111827 8px,
                    #111827 16px);
            transform: scaleX(0);
            transform-origin: left;
            opacity: 0;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
            z-index: 5;
        }

        .mse-stat-card:hover::after {
            opacity: 1;
            transform: scaleX(1);
        }

        .mse-stat-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        /* Shield Badge with Wings */
        .mse-badge-wrap {
            position: relative;
            width: 70px;
            height: 60px;
            margin: 0 auto 1.35rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mse-badge-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .mse-badge-wings {
            fill: #0084ff;
            transition: fill 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .mse-badge-shield {
            fill: #111827;
            transition: fill 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .mse-badge-icon {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: -3px;
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .mse-stat-card:hover .mse-badge-icon {
            transform: scale(1.08);
        }

        /* Hover Badge Transformation (Image 3) */
        .mse-stat-card:hover .mse-badge-wings {
            fill: #FFFFFF;
        }

        .mse-stat-card:hover .mse-badge-shield {
            fill: #0084ff;
        }

        /* Values & Labels */
        .mse-stat-val {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(1.85rem, 2.4vw, 2.3rem);
            font-weight: 700;
            color: #0084ff;
            line-height: 1;
            margin: 0 0 0.5rem;
            letter-spacing: -0.02em;
            transition: color 0.4s cubic-bezier(0.16, 1, 0.3, 1), transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .mse-stat-card:hover .mse-stat-val {
            color: #FFFFFF;
            transform: scale(1.05);
        }

        .mse-stat-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 0.88rem;
            font-weight: 600;
            color: #374151;
            margin: 0;
            line-height: 1.35;
            transition: color 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            white-space: nowrap;
        }

        .mse-stat-card:hover .mse-stat-title {
            color: #FFFFFF;
        }

        /* ══ RESPONSIVE ══ */
        @media (max-width: 1024px) {
            .mse-about-top {
                gap: 2rem;
            }
        }

        @media (max-width: 768px) {
            .mse-about-top {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .mse-about-left {
                order: 1;
            }

            .mse-about-right {
                order: 2;
            }

            .mse-about-desc {
                max-width: 100%;
            }

            .mse-about-imgwrap {
                aspect-ratio: 16/9;
            }

            .mse-stats-wrapper {
                margin-top: 2.5rem;
                padding-top: 1.5rem;
            }

            .mse-stats-grid {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
                border: 1px solid #E5E7EB;
                scrollbar-width: thin;
                scrollbar-color: #0084ff #F1F5F9;
            }

            .mse-stats-grid::-webkit-scrollbar {
                height: 5px;
            }

            .mse-stats-grid::-webkit-scrollbar-thumb {
                background: #0084ff;
                border-radius: 4px;
            }

            .mse-stat-card {
                flex: 0 0 205px;
                min-width: 205px;
                scroll-snap-align: start;
                border-right: 1px solid #E5E7EB !important;
                padding: 2rem 1rem 1.75rem;
            }

            .mse-stat-card:last-child {
                border-right: none !important;
            }
        }

        @media (max-width: 480px) {
            .mse-about-section {
                padding: 3.5rem 0;
            }

            .mse-about-top {
                margin-bottom: 2rem;
            }
        }

        .mse-about-top {
            margin-bottom: 2.5rem;
        }

        .mse-about-col {
            flex-direction: column;
        }
    </style>

    {{-- Auto Count-Up Animation on Scroll (~3 detik) --}}
    <script>
        (function () {
            function initStatsCounter() {
                var statsWrap = document.querySelector('.mse-stats-wrapper');
                if (!statsWrap) return;

                var animated = false;

                function runCountUp() {
                    if (animated) return;
                    animated = true;

                    var counters = statsWrap.querySelectorAll('.mse-stat-val[data-counter]');
                    var duration = 2800; // ~3 detik cepat di awal, melambat presisi di akhir

                    counters.forEach(function (el) {
                        var rawVal = el.getAttribute('data-counter') || el.textContent.trim();
                        var match = rawVal.match(/^([^\d]*)([\d,.]+)([^\d]*)$/);
                        if (!match) return;

                        var prefix = match[1] || '';
                        var numStr = match[2].replace(/,/g, '');
                        var target = parseFloat(numStr);
                        var suffix = match[3] || '';

                        if (isNaN(target)) return;

                        el.textContent = prefix + '0' + suffix;
                        var startTime = null;

                        function step(timestamp) {
                            if (!startTime) startTime = timestamp;
                            var progress = Math.min((timestamp - startTime) / duration, 1);

                            // Ease-out cubic: cepat di awal, melambat mulus ke angka total
                            var easeOut = 1 - Math.pow(1 - progress, 3);
                            var current = Math.floor(easeOut * target);

                            el.textContent = prefix + current.toLocaleString('id-ID') + suffix;

                            if (progress < 1) {
                                requestAnimationFrame(step);
                            } else {
                                el.textContent = rawVal;
                            }
                        }

                        requestAnimationFrame(step);
                    });
                }

                if ('IntersectionObserver' in window) {
                    var observer = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                runCountUp();
                                observer.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.15 });

                    observer.observe(statsWrap);
                } else {
                    runCountUp();
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initStatsCounter);
            } else {
                initStatsCounter();
            }
        })();
    </script>


    {{-- ════ PRODUCTS (CATALOG STYLE) ════ --}}
    <style>
        /* ── PRODUCT CATALOG SECTION ─────────────────── */
        .cv-catalog-section {
            background:
                {{ $settings['page_home_product_bg'] ?? '#0F172A' }}
            ;
            padding: 4.5rem 0 3.5rem;
            position: relative;
            overflow: hidden;
        }

        @php
            $bgImg = !empty($settings['page_home_product_bg_image']) ? asset('storage/' . $settings['page_home_product_bg_image']) : null;
            $bgOpacity = (float) ($settings['page_home_product_bg_opacity'] ?? 0.25);
        @endphp

        @if($bgImg)
            .cv-catalog-section::before {
                content: '';
                position: absolute;
                inset: 0;
                background: url('{{ $bgImg }}') center/cover no-repeat;
                opacity:
                    {{ $bgOpacity }}
                ;
                z-index: 0;
                pointer-events: none;
            }

        @endif .cv-catalog-section>* {
            position: relative;
            z-index: 1;
        }

        .cv-catalog-header {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 2rem;
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
        }

        .cv-catalog-header-left {
            flex: 1 1 320px;
        }

        .cv-catalog-badge {
            margin-bottom: 1.25rem;
            color: #94A3B8;
        }

        .cv-catalog-title {
            font-family: var(--font-jakarta, 'Montserrat', sans-serif);
            font-size: clamp(2rem, 3.5vw, 3rem);
            font-weight: 500;
            color:
                {{ $settings['page_home_product_title_color'] ?? '#ffffff' }}
            ;
            line-height: 1.15;
            letter-spacing: -0.025em;
            margin: 0;
        }

        .cv-catalog-title strong {
            font-weight: 700;
        }

        .cv-catalog-header-right {
            display: flex;
            align-items: flex-end;
            gap: 1.75rem;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .cv-catalog-right-info {
            max-width: 320px;
            text-align: right;
        }

        .cv-catalog-right-info p {
            font-size: 0.875rem;
            color:
                {{ $settings['page_home_product_desc_color'] ?? '#94A3B8' }}
            ;
            line-height: 1.6;
            margin-bottom: 0.4rem;
        }

        .cv-catalog-right-info small {
            font-size: 0.75rem;
            color:
                {{ $settings['page_home_product_note_color'] ?? '#64748B' }}
            ;
            display: block;
        }

        .cv-catalog-header-action {
            flex-shrink: 0;
        }

        /* Horizontal scroll track */
        .cv-catalog-track-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            position: relative;
        }

        @php
            $cols = (int) ($settings['product_grid_cols'] ?? 4);
            if ($cols < 1)
                $cols = 4;
            $rows = (int) ($settings['product_grid_rows'] ?? 2);
            if ($rows < 1)
                $rows = 2;
        @endphp

        .cv-catalog-grid {
            display: grid;
            grid-template-columns: repeat({{ $cols }}, minmax(0, 1fr));
            gap: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        @media (max-width: 1024px) {
            .cv-catalog-grid {
                grid-template-columns: repeat({{ min(2, $cols) }}, minmax(0, 1fr));
                gap: 1.25rem;
            }
        }

        @media (max-width: 640px) {
            .cv-catalog-grid {
                display: flex !important;
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                scroll-snap-type: x mandatory !important;
                gap: 1rem !important;
                padding: 0.5rem 1.25rem 2rem !important;
                -webkit-overflow-scrolling: touch !important;
                scrollbar-width: none !important;
                box-sizing: border-box !important;
            }

            .cv-catalog-grid::-webkit-scrollbar {
                display: none !important;
            }

            .cv-catalog-grid .cv-cat-card {
                flex: 0 0 80vw !important;
                max-width: 300px !important;
                min-width: 240px !important;
                scroll-snap-align: start !important;
            }
        }

        /* Product Card: Geometric Industrial (Image 1:1, Title, Short Desc, Button Panah Kanan) */
        .cv-cat-card {
            background: #ffffff;
            border: 1.5px solid #E2E8F0;
            border-radius: 0 !important;
            overflow: hidden;
            text-decoration: none !important;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s, border-color 0.25s;
            position: relative;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }

        .cv-cat-card * {
            text-decoration: none !important;
        }

        .cv-cat-card:hover {
            transform: translateY(-6px);
            border-color: #0084ff !important;
            box-shadow: 0 16px 36px rgba(0, 132, 255, 0.2);
        }

        .cv-cat-card-img-wrap {
            width: 100%;
            aspect-ratio: 1 / 1 !important;
            position: relative;
            overflow: hidden;
            background: #F8FAFC;
            border-bottom: 1.5px solid #E2E8F0;
        }

        .cv-cat-card-img-wrap img {
            width: 100%;
            height: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            object-position: center;
            display: block;
            border-radius: 0 !important;
            transition: transform 0.5s ease;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        .cv-cat-card:hover .cv-cat-card-img-wrap img {
            transform: scale(1.07);
        }

        .cv-cat-card-badge-top {
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
            z-index: 3;
            pointer-events: none;
        }

        .cv-cat-card-body {
            padding: 1rem 1.125rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            justify-content: space-between;
        }

        .cv-cat-card-name {
            font-size: 1rem;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 0.45rem;
            line-height: 1.35;
            transition: color 0.25s ease;
        }

        .cv-cat-card:hover .cv-cat-card-name {
            color: #0084ff;
        }

        .cv-cat-card-desc {
            font-size: 0.8rem;
            color: #64748B;
            line-height: 1.55;
            margin-bottom: 0.9rem;
            flex-grow: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .cv-cat-card-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-top: 0.75rem;
            border-top: 1px solid #E2E8F0;
            margin-top: auto;
        }

        /* Button panah kanan geometric industrial */
        .cv-cat-card-arrow-btn {
            width: 34px;
            height: 34px;
            background: #0084ff;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0 !important;
            border: 1px solid #0084ff;
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(0, 132, 255, 0.3);
            flex-shrink: 0;
        }

        .cv-cat-card:hover .cv-cat-card-arrow-btn {
            background: linear-gradient(135deg, #0084ff 0%, #0084ff 100%);
            box-shadow: 0 6px 16px rgba(0, 132, 255, 0.5);
            transform: translateX(3px);
        }

        /* ══════════════════════════════════════════════════
                   STYLE 2: LANDSCAPE POLYGON CARD (SESUAI GAMBAR)
                   ══════════════════════════════════════════════════ */
        .cv-catalog-grid.is-style2 {
            display: grid;
            grid-template-columns: repeat({{ $cols }}, minmax(0, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem 1.5rem 2.5rem;
            align-items: stretch;
        }

        .cv-card2 {
            position: relative;
            display: flex;
            flex-direction: column;
            text-decoration: none !important;
            width: 100%;
            min-width: 0;
            padding-top: 18px;
            padding-bottom: 22px;
            box-sizing: border-box;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .cv-card2 * {
            text-decoration: none !important;
        }

        .cv-card2:hover {
            transform: translateY(-8px);
        }

        /* Number Badge Top Center (e.g. 01, 02, 03) - SHARP INDUSTRIAL */
        .cv-card2-badge {
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            background: #0084ff;
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            padding: 4px 14px;
            border-radius: 0 !important;
            box-shadow: 0 4px 12px rgba(0, 132, 255, 0.4);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #ffffff;
        }

        /* Solid Rectangular White Card Shape - SHARP NOT CURVED */
        .cv-card2-inner {
            background: #ffffff;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            clip-path: none !important;
            border-radius: 0 !important;
            border: 1.5px solid #E2E8F0;
            padding: 2.25rem 1.5rem 2rem;
            box-sizing: border-box;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .cv-card2-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .cv-card2-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #701A1A;
            line-height: 1.3;
            letter-spacing: -0.01em;
            margin-bottom: 0.75rem;
            text-align: center;
            transition: color 0.25s ease;
        }

        .cv-card2:hover .cv-card2-title {
            color: #0084ff;
        }

        .cv-card2-desc {
            font-size: 0.85rem;
            color: #64748B;
            line-height: 1.65;
            text-align: center;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
        }

        /* Media Area: Landscape 16:9 Image + Floating Black Icon + Floating Red Arrow Button */
        .cv-card2-media {
            position: relative;
            width: 100%;
            margin-top: auto;
        }

        .cv-card2-img-box {
            width: 100%;
            aspect-ratio: 16 / 9 !important;
            overflow: hidden;
            background: #0F172A;
            position: relative;
            border-radius: 0 !important;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
        }

        .cv-card2-img-box img {
            width: 100%;
            height: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            object-position: center;
            display: block;
            border-radius: 0 !important;
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        .cv-card2:hover .cv-card2-img-box img {
            transform: scale(1.08);
        }

        /* Black floating icon badge - SHARP NOT CURVED */
        .cv-card2-icon-badge {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 5;
            width: 48px;
            height: 48px;
            background: #0F172A;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            clip-path: none !important;
            border-radius: 0 !important;
            border: 2px solid #ffffff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
            transition: background 0.25s, transform 0.25s;
        }

        .cv-card2:hover .cv-card2-icon-badge {
            background: #1E293B;
            transform: translate(-50%, -55%);
        }

        /* Red floating arrow button ↗ - SHARP NOT CURVED */
        .cv-card2-arrow-btn {
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            width: 42px;
            height: 42px;
            background: #0084ff;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0 !important;
            box-shadow: 0 6px 16px rgba(0, 132, 255, 0.45);
            transition: all 0.25s ease;
        }

        .cv-card2:hover .cv-card2-arrow-btn {
            background: #0084ff;
            transform: translateX(-50%) scale(1.1);
            box-shadow: 0 8px 22px rgba(0, 132, 255, 0.6);
        }

        /* Tablet Responsive for Style 2 */
        @media (max-width: 1100px) and (min-width: 861px) {
            .cv-catalog-grid.is-style2 {
                grid-template-columns: repeat({{ min(3, $cols) }}, minmax(0, 1fr));
                gap: 1.5rem;
            }
        }

        /* ── MOBILE HORIZONTAL SWIPE FOR STYLE 2 (SWIPE BUKAN VERTIKAL) ── */
        @media (max-width: 860px) {
            .cv-catalog-grid.is-style2 {
                display: flex !important;
                flex-wrap: nowrap !important;
                overflow-x: auto !important;
                scroll-snap-type: x mandatory !important;
                scroll-padding: 0 1.25rem !important;
                scroll-behavior: smooth !important;
                touch-action: pan-x pan-y !important;
                gap: 1.25rem !important;
                padding: 1.25rem 1.25rem 3rem !important;
                -webkit-overflow-scrolling: touch !important;
                scrollbar-width: none !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            .cv-catalog-grid.is-style2::-webkit-scrollbar {
                display: none !important;
            }

            .cv-catalog-grid.is-style2 .cv-card2 {
                flex: 0 0 85vw !important;
                max-width: 310px !important;
                min-width: 260px !important;
                scroll-snap-align: start !important;
                margin: 0 !important;
                padding-top: 14px !important;
                padding-bottom: 20px !important;
                touch-action: pan-x pan-y !important;
                user-select: none;
                -webkit-user-drag: none;
            }

            .cv-card2-inner {
                clip-path: polygon(24px 0%, calc(100% - 24px) 0%, 100% 24px, 100% 100%, 0% 100%, 0% 24px) !important;
                padding: 1.85rem 1.15rem 1.65rem !important;
            }

            .cv-card2-badge {
                font-size: 0.85rem !important;
                padding: 4px 14px !important;
            }

            .cv-card2-content {
                margin-bottom: 1.25rem !important;
            }

            .cv-card2-title {
                font-size: 1.1rem !important;
                margin-bottom: 0.4rem !important;
            }

            .cv-card2-desc {
                font-size: 0.8rem !important;
                line-height: 1.5 !important;
                -webkit-line-clamp: 2 !important;
            }

            .cv-card2-icon-badge {
                width: 44px !important;
                height: 44px !important;
            }

            .cv-card2-icon-badge svg {
                width: 20px !important;
                height: 20px !important;
            }

            .cv-card2-arrow-btn {
                width: 38px !important;
                height: 38px !important;
                bottom: -19px !important;
            }

            .cv-card2-arrow-btn svg {
                width: 16px !important;
                height: 16px !important;
            }
        }

        /* Mobile Swipe Navigation Controls */
        .cv-catalog-mobile-nav {
            display: none;
        }

        @media (max-width: 860px) {
            .cv-catalog-mobile-nav {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 1rem;
                margin-top: -1.25rem;
                margin-bottom: 1.5rem;
                position: relative;
                z-index: 10;
            }

            .cv-cat-mob-arrow {
                width: 36px;
                height: 36px;
                border-radius: 0 !important;
                background: #1E293B;
                border: 1px solid #334155;
                color: #ffffff;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.2s;
                padding: 0;
            }

            .cv-cat-mob-arrow:active {
                background: #0084ff;
                border-color: #0084ff;
                transform: scale(0.95);
            }

            .cv-cat-mob-dots {
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .cv-cat-mob-dot {
                width: 8px;
                height: 8px;
                border-radius: 0 !important;
                background: rgba(255, 255, 255, 0.3);
                transition: all 0.25s;
                cursor: pointer;
            }

            .cv-cat-mob-dot.active {
                width: 22px;
                border-radius: 0 !important;
                background: #0084ff;
            }
        }

        /* Bottom Controls: Button left, Nav arrows right */
        .cv-catalog-footer {
            max-width: 1200px;
            margin: 2rem auto 0;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        /* Single CTA Action - MINIMALIST ICON WITHOUT BULKY BUTTON */
        .cv-catalog-btn-single {
            background: transparent !important;
            color: #ffffff !important;
            border: none !important;
            padding: 0 !important;
            width: 44px !important;
            height: 44px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: none !important;
            text-decoration: none !important;
            transition: all 0.25s ease !important;
            flex-shrink: 0 !important;
            cursor: pointer;
        }

        .cv-catalog-btn-single .cv-catalog-btn-text {
            display: none !important;
        }

        .cv-catalog-btn-single svg {
            width: 28px !important;
            height: 28px !important;
            stroke: #ffffff !important;
            transition: all 0.25s ease !important;
        }

        .cv-catalog-btn-single:hover {
            background: rgba(0, 132, 255, 0.15) !important;
            border-radius: 50% !important;
            transform: translateX(4px) !important;
            box-shadow: none !important;
        }

        .cv-catalog-btn-single:hover svg {
            stroke: #0084ff !important;
        }

        .cv-catalog-nav {
            display: flex;
            gap: 0.5rem;
        }

        .cv-catalog-nav-btn {
            width: 42px;
            height: 42px;
            border-radius: 0 !important;
            background: #0F172A;
            border: 1.5px solid #334155;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #ffffff;
            transition: all 0.2s;
        }

        .cv-catalog-nav-btn:hover {
            background: #0084ff !important;
            border-color: #0084ff !important;
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .cv-catalog-scroll {
                grid-template-columns: repeat(4, 280px);
            }
        }

        @media (max-width: 860px) {
            .cv-catalog-section {
                padding: 2.25rem 0 1.5rem !important;
            }

            .cv-catalog-header {
                display: grid !important;
                grid-template-columns: 1fr auto !important;
                grid-template-areas:
                    "title action"
                    "info info" !important;
                row-gap: 0.5rem !important;
                column-gap: 0.75rem !important;
                align-items: center !important;
                margin-bottom: 0.75rem !important;
                padding: 0 1.25rem !important;
            }

            .cv-catalog-header-left {
                grid-area: title !important;
                flex: none !important;
            }

            .cv-catalog-header-right {
                display: contents !important;
            }

            .cv-catalog-header-action {
                grid-area: action !important;
                align-self: center !important;
            }

            .cv-catalog-right-info {
                grid-area: info !important;
                text-align: left !important;
                max-width: 100% !important;
            }

            .cv-catalog-badge {
                margin-bottom: 0.65rem !important;
            }

            .cv-catalog-title {
                font-size: clamp(2rem, 3.5vw, 3rem) !important;
                font-weight: 500 !important;
                line-height: 1.15 !important;
            }

            .cv-catalog-right-info p {
                font-size: 0.8125rem !important;
                line-height: 1.45 !important;
                color: #94A3B8 !important;
                margin-bottom: 0 !important;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .cv-catalog-right-info small {
                display: none !important;
            }

            /* Hapus text lihat semua layanan, cukup icon saja tanpa button */
            .cv-catalog-btn-single {
                padding: 0 !important;
                width: 38px !important;
                height: 38px !important;
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                flex-shrink: 0 !important;
            }

            .cv-catalog-btn-single .cv-catalog-btn-text {
                display: none !important;
            }

            .cv-catalog-btn-single svg {
                margin: 0 !important;
                width: 24px !important;
                height: 24px !important;
            }

            .cv-catalog-scroll {
                grid-template-columns: repeat(4, 78vw);
            }

            .cv-cat-card {
                min-height: 260px;
            }

            .cv-catalog-grid.is-style2 {
                padding: 0.5rem 1.25rem 2rem !important;
                gap: 1rem !important;
            }

            .cv-catalog-mobile-nav {
                margin-top: -0.75rem !important;
                margin-bottom: 1rem !important;
            }
        }
    </style>

    @if(($settings['section_show_product'] ?? '1') === '1')
        @php
            $catalogBtnUrl = trim($settings['product_cta1_url'] ?? '');
            if (empty($catalogBtnUrl) || $catalogBtnUrl === '/produk' || $catalogBtnUrl === '#') {
                $catalogBtnUrl = route('products');
            }
            $catalogBtnText = !empty(trim($settings['product_cta1_text'] ?? '')) ? trim($settings['product_cta1_text']) : 'Lihat Semua';

            $curatedProducts = [
                [
                    'title' => 'Lift Equipment',
                    'desc'  => 'Two post lift, four post lift, dan scissor lift hidrolik berstandar internasional untuk bengkel umum hingga dealer resmi ATPM.',
                    'img'   => asset('images/pje-about-lift.png') . '?v=' . (file_exists(public_path('images/pje-about-lift.png')) ? filemtime(public_path('images/pje-about-lift.png')) : '1'),
                    'slug'  => 'two-post-lift-545654',
                ],
                [
                    'title' => 'Tyre Changer',
                    'desc'  => 'Mesin pembuka dan pasang ban mobil otomatis dengan assist arm presisi untuk mempercepat layanan bengkel ban modern.',
                    'img'   => asset('images/prod-tyre-changer.png') . '?v=' . (file_exists(public_path('images/prod-tyre-changer.png')) ? filemtime(public_path('images/prod-tyre-changer.png')) : '1'),
                    'slug'  => 'mesin-pembuka-ban-545646',
                ],
                [
                    'title' => 'Wheel Balancer',
                    'desc'  => 'Mesin balancing roda komputerisasi dari brand terpercaya HESHBON dan CEMB dengan akurasi tinggi dan pengoperasian mudah.',
                    'img'   => asset('images/prod-wheel-balancer.png') . '?v=' . (file_exists(public_path('images/prod-wheel-balancer.png')) ? filemtime(public_path('images/prod-wheel-balancer.png')) : '1'),
                    'slug'  => 'mesin-balancing-545650',
                ],
                [
                    'title' => '3D Wheel Alignment',
                    'desc'  => 'Mesin spooring 3D dan 8-sensor wireless untuk penyetelan geometri roda kendaraan penumpang maupun niaga secara cepat dan presisi.',
                    'img'   => asset('images/prod-spooring.png') . '?v=' . (file_exists(public_path('images/prod-spooring.png')) ? filemtime(public_path('images/prod-spooring.png')) : '1'),
                    'slug'  => 'mesin-spooring-545649',
                ],
                [
                    'title' => 'Nitrogen Generator',
                    'desc'  => 'Pompa dan generator nitrogen otomatis untuk pengisian ban dengan kemurnian tinggi, menjaga tekanan dan usia pakai ban.',
                    'img'   => asset('images/prod-nitrogen.png') . '?v=' . (file_exists(public_path('images/prod-nitrogen.png')) ? filemtime(public_path('images/prod-nitrogen.png')) : '1'),
                    'slug'  => 'pompa-nitrogen-545647',
                ],
                [
                    'title' => 'Air Compressor',
                    'desc'  => 'Kompresor udara heavy-duty berkapasitas andal untuk menyuplai tenaga alat pneumatik, tyre changer, dan bengkel otomotif.',
                    'img'   => asset('images/prod-compressor.png') . '?v=' . (file_exists(public_path('images/prod-compressor.png')) ? filemtime(public_path('images/prod-compressor.png')) : '1'),
                    'slug'  => 'air-compressor-135739',
                ],
            ];
        @endphp

        <section class="pje-prod-section" id="produk">
            <style>
                .pje-prod-section {
                    background: linear-gradient(135deg, #0084ff 0%, #0066cc 58%, #004ea8 100%) !important;
                    padding: 4.5rem 0 4rem;
                    position: relative;
                    overflow: hidden;
                    font-family: 'Montserrat', sans-serif;
                }
                .pje-prod-split {
                    max-width: 1360px;
                    margin: 0 auto;
                    padding: 0 0 0 1.5rem;
                    display: grid;
                    grid-template-columns: 400px minmax(0, 1fr);
                    gap: 2.25rem;
                    align-items: center;
                }
                /* Left: Clean Left-Aligned Produk Copy */
                .pje-prod-left {
                    position: relative;
                    display: flex;
                    align-items: center;
                    justify-content: flex-start;
                }
                .pje-prod-left-copy {
                    position: relative;
                    z-index: 2;
                    text-align: left;
                    padding: 0.5rem 1rem 0.5rem 0;
                    max-width: 390px;
                }
                .pje-prod-watermark {
                    font-size: clamp(3rem, 5.2vw, 4.75rem);
                    font-weight: 700;
                    letter-spacing: -0.04em;
                    line-height: 0.94;
                    margin: 0 0 0.65rem;
                    color: #FFFFFF !important;
                    text-shadow: 0 8px 26px rgba(0, 35, 90, 0.35);
                    -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 45%, rgba(0, 0, 0, 0.55) 100%);
                    mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 45%, rgba(0, 0, 0, 0.55) 100%);
                }
                .pje-prod-subhead {
                    font-size: 1.05rem;
                    font-weight: 700;
                    color: #FFFFFF;
                    margin: 0 0 0.75rem;
                    text-shadow: 0 2px 10px rgba(0, 25, 70, 0.45);
                }
                .pje-prod-subdesc {
                    font-size: 0.85rem;
                    line-height: 1.65;
                    color: rgba(255, 255, 255, 0.92);
                    margin: 0;
                }

                /* Right: Top Link + White Editorial Cards + Progress Bar */
                .pje-prod-right {
                    min-width: 0;
                    display: flex;
                    flex-direction: column;
                }
                .pje-prod-top-bar {
                    display: flex;
                    justify-content: flex-end;
                    padding-right: 2rem;
                    margin-bottom: 1rem;
                }
                .pje-prod-all-link {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.45rem;
                    font-size: 0.85rem;
                    font-weight: 600;
                    color: #FFFFFF;
                    text-decoration: none;
                    opacity: 0.92;
                    transition: opacity 0.2s ease, transform 0.2s ease;
                }
                .pje-prod-all-link:hover {
                    opacity: 1;
                    transform: translateX(3px);
                    color: #FFFFFF;
                }
                .pje-prod-track {
                    display: flex;
                    gap: 1.25rem;
                    overflow-x: auto;
                    scroll-snap-type: x mandatory;
                    scroll-behavior: smooth;
                    -webkit-overflow-scrolling: touch;
                    scrollbar-width: none;
                    padding: 0.25rem 2rem 1.25rem 0.25rem;
                }
                .pje-prod-track::-webkit-scrollbar {
                    display: none;
                }
                .pje-prod-card {
                    flex: 0 0 285px;
                    min-width: 285px;
                    min-height: 390px;
                    scroll-snap-align: start;
                    position: relative;
                    background: #FFFFFF;
                    border-radius: 16px;
                    padding: 1.5rem 1.35rem 0;
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                    text-decoration: none;
                    overflow: hidden;
                    box-shadow: 0 16px 38px rgba(0, 20, 60, 0.2);
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                }
                .pje-prod-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 22px 46px rgba(0, 20, 60, 0.32);
                }
                .pje-prod-card-top {
                    position: relative;
                    z-index: 3;
                }
                .pje-prod-card-arrow {
                    position: absolute;
                    top: 0;
                    right: 0;
                    color: #CBD5E1;
                    transition: color 0.25s ease, transform 0.25s ease;
                }
                .pje-prod-card:hover .pje-prod-card-arrow {
                    color: #0084ff;
                    transform: translate(2px, -2px);
                }
                .pje-prod-title {
                    font-size: 1.05rem;
                    font-weight: 700;
                    color: #0F172A;
                    line-height: 1.35;
                    margin: 0 1.25rem 0.65rem 0;
                }
                .pje-prod-desc {
                    font-size: 0.8rem;
                    line-height: 1.58;
                    color: #475569;
                    margin: 0;
                }
                .pje-prod-visual {
                    position: relative;
                    height: 225px;
                    margin-top: 0.75rem;
                    display: flex;
                    align-items: flex-end;
                    justify-content: flex-end;
                }
                .pje-prod-circle {
                    position: absolute;
                    left: -16px;
                    bottom: 24px;
                    width: 112px;
                    height: 112px;
                    border-radius: 50%;
                    background: linear-gradient(145deg, #0084ff 0%, #004ea8 100%);
                    z-index: 1;
                    transition: transform 0.35s ease;
                }
                .pje-prod-card:hover .pje-prod-circle {
                    transform: scale(1.06);
                }
                .pje-prod-visual img {
                    position: relative;
                    z-index: 2;
                    height: 215px;
                    max-height: 215px;
                    width: 96%;
                    max-width: 104%;
                    object-fit: contain;
                    object-position: right bottom;
                    display: block;
                    margin-right: -0.85rem;
                    filter: drop-shadow(0 12px 22px rgba(15, 23, 42, 0.16));
                    transition: transform 0.35s ease;
                }
                .pje-prod-card:hover .pje-prod-visual img {
                    transform: scale(1.04) translateY(-3px);
                }
                .pje-prod-progress-wrap {
                    margin-right: 2rem;
                    height: 2px;
                    background: rgba(255, 255, 255, 0.25);
                    margin-top: 0.5rem;
                    position: relative;
                    overflow: hidden;
                    border-radius: 99px;
                }
                .pje-prod-progress-bar {
                    width: 28%;
                    height: 100%;
                    background: #FFFFFF;
                    border-radius: 99px;
                    transform: translateX(0%);
                    transition: transform 0.15s ease-out;
                }

                @media (max-width: 1024px) {
                    .pje-prod-split {
                        grid-template-columns: 1fr;
                        padding: 0 1.25rem;
                        gap: 1.75rem;
                    }
                    .pje-prod-left {
                        justify-content: flex-start;
                    }
                    .pje-prod-top-bar {
                        padding-right: 0;
                    }
                    .pje-prod-track {
                        padding-right: 0.25rem;
                    }
                    .pje-prod-progress-wrap {
                        margin-right: 0;
                    }
                }
                @media (max-width: 640px) {
                    .pje-prod-section {
                        padding: 3.5rem 0 3.25rem;
                    }
                    .pje-prod-left-copy {
                        padding: 0;
                    }
                    .pje-prod-watermark {
                        font-size: 2.75rem;
                    }
                    .pje-prod-card {
                        flex: 0 0 78vw;
                        min-width: 78vw;
                        min-height: 360px;
                    }
                }
            </style>

            <div class="pje-prod-split">
                {{-- Left Column: Clean Left-Aligned Produk Copy --}}
                <div class="pje-prod-left" data-aos="fade-right">
                    <div class="pje-prod-left-copy">
                        <h2 class="pje-prod-watermark" aria-label="Produk">Produk</h2>
                        <p class="pje-prod-subhead">{{ str_replace(["\r\n", "\n", "
"], ' ', $settings['product_section_title'] ?? 'Katalog Peralatan Bengkel Otomotif') }}</p>
                        <p class="pje-prod-subdesc">
                            {{ !empty($settings['product_section_desc']) && !str_contains(strtolower($settings['product_section_desc']), 'coating') && !str_contains(strtolower($settings['product_section_desc']), 'piring') ? $settings['product_section_desc'] : 'Menyediakan two post lift, four post lift, scissor lift, tyre changer, wheel balancer, spooring 3D, nitrogen generator, engine scanner, car wash, dan workshop tools.' }}
                        </p>
                    </div>
                </div>

                {{-- Right Column: Lihat Semua -> + White Editorial Cards + Progress Bar --}}
                <div class="pje-prod-right" data-aos="fade-left">
                    <div class="pje-prod-top-bar">
                        <a href="{{ $catalogBtnUrl }}" class="pje-prod-all-link">
                            {{ $catalogBtnText }}
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                    <div class="pje-prod-track" id="pjeProdTrack">
                        @foreach($curatedProducts as $cp)
                            <a href="{{ route('products.category', $cp['slug']) }}" class="pje-prod-card">
                                <div class="pje-prod-card-top">
                                    <span class="pje-prod-card-arrow" aria-hidden="true">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                                    </span>
                                    <h3 class="pje-prod-title">{{ $cp['title'] }}</h3>
                                    <p class="pje-prod-desc">{{ $cp['desc'] }}</p>
                                </div>
                                <div class="pje-prod-visual">
                                    <div class="pje-prod-circle" aria-hidden="true"></div>
                                    <img src="{{ $cp['img'] }}" alt="{{ $cp['title'] }} - Panca Jaya Equipment" loading="lazy">
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="pje-prod-progress-wrap" aria-hidden="true">
                        <div class="pje-prod-progress-bar" id="pjeProdProgress"></div>
                    </div>
                </div>
            </div>

            <script>
                (function() {
                    var track = document.getElementById('pjeProdTrack');
                    var bar   = document.getElementById('pjeProdProgress');
                    if (!track || !bar) return;
                    function updateProdProgress() {
                        var maxScroll = track.scrollWidth - track.clientWidth;
                        if (maxScroll <= 0) {
                            bar.style.width = '35%';
                            bar.style.transform = 'translateX(0%)';
                            return;
                        }
                        var ratio = Math.min(1, Math.max(0, track.scrollLeft / maxScroll));
                        bar.style.width = '28%';
                        bar.style.transform = 'translateX(' + (ratio * 257) + '%)';
                    }
                    track.addEventListener('scroll', updateProdProgress, { passive: true });
                    window.addEventListener('resize', updateProdProgress);
                    updateProdProgress();
                })();
            </script>
        </section>
    @endif

    <script>
        (function () {
            const grid = document.querySelector('.cv-catalog-grid');
            if (!grid) return;

            const prevBtn = document.querySelector('.cv-cat-mob-prev');
            const nextBtn = document.querySelector('.cv-cat-mob-next');
            const dots = document.querySelectorAll('.cv-cat-mob-dot');

            const getCardWidth = () => {
                const card = grid.querySelector('.cv-card2, .cv-cat-card');
                return card ? (card.offsetWidth + 20) : (window.innerWidth * 0.85);
            };

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    grid.scrollBy({ left: getCardWidth(), behavior: 'smooth' });
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    grid.scrollBy({ left: -getCardWidth(), behavior: 'smooth' });
                });
            }

            dots.forEach((dot, idx) => {
                dot.addEventListener('click', () => {
                    grid.scrollTo({ left: idx * getCardWidth(), behavior: 'smooth' });
                });
            });

            // Update active dot on scroll
            let scrollTimer = null;
            grid.addEventListener('scroll', () => {
                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(() => {
                    const scrollPos = grid.scrollLeft;
                    const cWidth = getCardWidth();
                    const activeIdx = Math.round(scrollPos / cWidth);
                    dots.forEach((d, i) => {
                        d.classList.toggle('active', i === activeIdx);
                    });
                }, 40);
            }, { passive: true });

            // Drag to scroll on desktop/touch (prevents clicking links when dragging)
            let isDown = false;
            let startX = 0;
            let startScroll = 0;
            let isDragged = false;

            grid.addEventListener('mousedown', (e) => {
                isDown = true;
                isDragged = false;
                startX = e.pageX - grid.offsetLeft;
                startScroll = grid.scrollLeft;
            });

            window.addEventListener('mouseup', () => {
                if (isDown) {
                    isDown = false;
                    setTimeout(() => { isDragged = false; }, 60);
                }
            });

            grid.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                const x = e.pageX - grid.offsetLeft;
                const walk = (x - startX);
                if (Math.abs(walk) > 6) {
                    isDragged = true;
                    grid.scrollLeft = startScroll - walk;
                }
            });

            grid.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', (e) => {
                    if (isDragged) {
                        e.preventDefault();
                    }
                });
            });
        })();
    </script>

    @if(($settings['section_show_value'] ?? '1') === '1')
        @include('components.keunggulan')
    @endif

    @if(($settings['section_show_aplikasi'] ?? '1') === '1')
        @include('components.aplikasi')
    @endif


    {{-- ════ PREMIUM GALLERY & TESTIMONIALS CSS ════ --}}
    <style>
        /* ── GALERI ─────────────────────────────── */
        .cv-gallery-premium {
            background: #ffffff;
            padding: 5rem 0;
        }

        .cv-gallery-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .cv-gallery-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 2rem;
            margin-bottom: 3.5rem;
            flex-wrap: wrap;
        }

        .cv-gallery-grid-v2 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .cv-gallery-card-v2 {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            aspect-ratio: 4/3;
            display: block;
            background: #F1F5F9;
        }

        .cv-gallery-img-v2 {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .cv-gallery-card-v2:hover .cv-gallery-img-v2 {
            transform: scale(1.08);
        }

        .cv-gallery-overlay-v2 {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.85) 0%, rgba(15, 23, 42, 0) 60%);
            display: flex;
            align-items: flex-end;
            padding: 1.5rem;
            transition: background 0.3s;
        }

        @php
            $ghovColorHex = \App\Models\Setting::get('page_gallery_hover_overlay') ?? '#0EA5E9';
            list($ghr, $ghg, $ghb) = sscanf(strlen($ghovColorHex) == 7 ? $ghovColorHex : '#0EA5E9', "#%02x%02x%02x");
            $ghovRgba1 = "rgba({$ghr}, {$ghg}, {$ghb}, 0.9)";
        @endphp
        .cv-gallery-card-v2:hover .cv-gallery-overlay-v2 {
            background: linear-gradient(to top,
                    {{ $ghovRgba1 }}
                    0%, rgba(15, 23, 42, 0) 70%);
        }

        .cv-gallery-meta-v2 {
            color: #fff;
            transform: translateY(10px);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .cv-gallery-card-v2:hover .cv-gallery-meta-v2 {
            transform: translateY(0);
        }

        .cv-gallery-title-v2 {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .cv-gallery-client-v2 {
            font-size: 0.8125rem;
            color: rgba(255, 255, 255, 0.75);
        }

        /* ── TESTIMONI ──────────────────────────── */
        .cv-testi-premium {
            background: #F8FAFC;
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }

        .cv-testi-premium::before {
            content: '';
            position: absolute;
            bottom: -200px;
            left: -200px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.04) 0%, transparent 70%);
            pointer-events: none;
        }

        .cv-testi-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .cv-testi-grid-v2 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .cv-testi-card-v2 {
            background: #ffffff;
            border: 1.5px solid #E2E8F0;
            border-radius: 20px;
            padding: 2.25rem;
            position: relative;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .cv-testi-card-v2:hover {
            border-color: var(--brand);
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(14, 165, 233, 0.1);
        }

        .cv-testi-quote-icon {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            color: #F1F5F9;
            width: 48px;
            height: 48px;
            transition: color 0.3s;
        }

        .cv-testi-card-v2:hover .cv-testi-quote-icon {
            color: #F1F5F9;
        }

        .cv-testi-stars-v2 {
            display: flex;
            gap: 0.25rem;
            color: #F59E0B;
            margin-bottom: 1.25rem;
        }

        .cv-testi-text-v2 {
            font-size: 0.9375rem;
            line-height: 1.7;
            color: #475569;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .cv-testi-author-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            border-top: 1px solid #F1F5F9;
            padding-top: 1.25rem;
        }

        .cv-testi-avatar-v2 {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #F1F5F9;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.125rem;
            font-weight: 600;
            object-fit: cover;
        }

        .cv-testi-name-v2 {
            font-size: 0.9375rem;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 0.15rem;
        }

        .cv-testi-pos-v2 {
            font-size: 0.75rem;
            color: #64748B;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .cv-gallery-grid-v2 {
                grid-template-columns: repeat(2, 1fr);
            }

            .cv-testi-grid-v2 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {

            .cv-gallery-premium,
            .cv-testi-premium {
                padding: 3.5rem 0;
            }

            .cv-gallery-grid-v2,
            .cv-testi-grid-v2 {
                grid-template-columns: none !important;
                grid-auto-flow: column;
                grid-auto-columns: 78vw;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                padding-bottom: 1.5rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                gap: 1rem;
            }

            .cv-gallery-grid-v2::-webkit-scrollbar,
            .cv-testi-grid-v2::-webkit-scrollbar {
                display: none;
            }

            .cv-gallery-grid-v2>*,
            .cv-testi-grid-v2>* {
                scroll-snap-align: start;
            }
        }
    </style>

    {{-- ════ GALLERY PREVIEW (PREMIUM) ════ --}}
    @if(($settings['section_show_gallery'] ?? '1') === '1' && isset($gallery) && $gallery->filter(fn($item) => !empty($item->image))->count() > 0)
        <section class="cv-gallery-premium" id="galeri"
            style="background: {{ \App\Models\Setting::get('page_home_gallery_bg') ?? '#FFFFFF' }};">
            <div class="cv-gallery-inner">
                <div class="cv-gallery-header">
                    <div>
                        <div class="cv-adv-section-label">{{ \App\Models\Setting::get('gallery_section_label') ?? 'GALERI' }}
                        </div>
                        <h2 class="cv-adv-section-title" style="margin-top:0.75rem;">
                            {!! nl2br(e(\App\Models\Setting::get('gallery_section_title') ?? "Bukti Nyata\ndi Lapangan")) !!}
                        </h2>
                    </div>
                    <a href="{{ route('gallery') }}" class="btn-ghost"
                        style="color:#0F172A; border-color:#E2E8F0; background:#F8FAFC;">
                        Lihat Semua Galeri
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </a>
                </div>

                <div class="cv-gallery-grid-v2">
                    @foreach($gallery->take(6) as $item)
                        <a href="{{ asset('storage/' . $item->image) }}" class="cv-gallery-card-v2 glightbox"
                            data-gallery="home-gallery" data-title="{{ $item->title }}" data-description="{{ $item->client }}">
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->alt_text ?? $item->title }}"
                                    class="cv-gallery-img-v2" loading="lazy">
                            @else
                                <div
                                    style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;color:#94A3B8;">
                                    <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5"
                                        viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="18" height="18" rx="2" />
                                        <circle cx="8.5" cy="8.5" r="1.5" />
                                        <polyline points="21 15 16 10 5 21" />
                                    </svg>
                                    <span style="font-size:0.7rem;margin-top:0.5rem;">Upload Foto</span>
                                </div>
                            @endif
                            <div class="cv-gallery-overlay-v2">
                                <div class="cv-gallery-meta-v2">
                                    <div class="cv-gallery-title-v2">{{ $item->title }}</div>
                                    @if($item->client)
                                    <div class="cv-gallery-client-v2">{{ $item->client }}</div>@endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ════ PREMIUM COVERAGE CSS ════ --}}
    <style>
        .cv-coverage-premium {
            padding: 6rem 0 0;
            position: relative;
        }

        .cv-coverage-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            position: relative;
            z-index: 2;
        }

        .cv-coverage-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .cv-coverage-title-v2 {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 600;
            color: #0F172A;
            line-height: 1.1;
            letter-spacing: -0.04em;
            flex-shrink: 0;
            min-width: 220px;
        }

        .cv-coverage-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            flex: 1;
        }

        .cv-stat-card-v2 {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s;
        }

        .cv-stat-card-v2:hover {
            transform: translateY(-5px);
        }

        .cv-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .cv-stat-label {
            font-size: 0.65rem;
            font-weight: 700;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .cv-stat-icon {
            color: #0F172A;
            opacity: 0.8;
        }

        .cv-stat-val {
            font-size: 4rem;
            font-weight: 400;
            color: var(--brand);
            line-height: 1;
            letter-spacing: -0.05em;
            display: flex;
            align-items: baseline;
            gap: 0.1em;
        }

        .cv-stat-val span {
            color: var(--brand);
            font-size: 2rem;
            font-weight: 600;
            line-height: 1;
        }

        /* Abstract Map BG */
        .cv-coverage-map-bg {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120%;
            min-width: 1000px;
            opacity: 0.6;
            z-index: 1;
            pointer-events: none;
        }

        /* Glassmorphism Bottom Box */
        .cv-coverage-glass-box {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 24px;
            padding: 3rem;
            margin-top: 8rem;
        }

        .cv-glass-box-title {
            font-size: 2.2rem;
            font-weight: 500;
            color: #0F172A;
            margin-bottom: 2rem;
            letter-spacing: -0.04em;
        }

        .cv-cities-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }

        .cv-city-item {
            font-size: 0.9rem;
            color: #1E293B;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .cv-city-item::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: transparent;
            border: 1.5px solid #94A3B8;
        }

        .cv-city-item.active::before {
            background: var(--brand);
            border-color: var(--brand);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .cv-coverage-header-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 2rem;
            }
        }

        @media (max-width: 1024px) {
            .cv-coverage-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .cv-cities-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .cv-coverage-glass-box {
                margin-top: 4rem;
            }
        }

        @media (max-width: 640px) {
            .cv-coverage-premium {
                padding: 4rem 0;
            }

            .cv-coverage-stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .cv-stat-card-v2 {
                padding: 1.25rem;
            }

            .cv-stat-val {
                font-size: 2.5rem;
            }

            .cv-stat-val span {
                font-size: 1.5rem;
            }

            .cv-cities-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .cv-coverage-glass-box {
                padding: 2rem 1.5rem;
                margin-top: 3rem;
            }
        }

        .cv-coverage-map-wrapper {
            position: relative;
            width: 100%;
            margin-top: -6rem;
        }

        @media (max-width: 1024px) {
            .cv-coverage-map-wrapper {
                margin-top: -2rem;
            }
        }

        @media (max-width: 640px) {
            .cv-coverage-map-wrapper {
                margin-top: 1rem;
            }
        }
    </style>

    {{-- ════ COVERAGE (LIGHT ELEGANT STYLE MATCHING FAQ) ════ --}}
    @php
        $foundingYear = \App\Models\Setting::get('founding_year') ?? '2004';
    @endphp
    @if(($settings['section_show_kota'] ?? '1') === '1')
        <section class="pje-cov-section" id="jangkauan">
            <style>
                .pje-cov-section {
                    background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
                    padding: 5.5rem 0;
                    border-top: 1px solid #E2E8F0;
                    font-family: 'Montserrat', sans-serif;
                    position: relative;
                    overflow: hidden;
                }
                .pje-cov-inner {
                    max-width: 1200px;
                    margin: 0 auto;
                    padding: 0 1.5rem;
                    position: relative;
                    z-index: 2;
                }
                .pje-cov-header {
                    text-align: center;
                    max-width: 760px;
                    margin: 0 auto 2.5rem;
                }
                .pje-cov-watermark {
                    text-align: center;
                    font-size: clamp(3.25rem, 9vw, 6.5rem);
                    font-weight: 700;
                    letter-spacing: -0.04em;
                    line-height: 0.92;
                    margin: 0;
                    color: #0F172A;
                    user-select: none;
                    -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.9) 20%, rgba(0, 0, 0, 0.1) 95%);
                    mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.9) 20%, rgba(0, 0, 0, 0.1) 95%);
                }
                .pje-cov-subtitle {
                    font-size: 1.15rem;
                    font-weight: 600;
                    color: #0F172A;
                    margin: 0.75rem 0 0.45rem;
                }
                .pje-cov-desc {
                    font-size: 0.95rem;
                    color: #64748B;
                    line-height: 1.6;
                    margin: 0;
                }
                .pje-cov-stats {
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: 1.25rem;
                    margin-bottom: 2.25rem;
                }
                .pje-cov-card {
                    position: relative;
                    background: #FFFFFF;
                    border: 1px solid #E2E8F0;
                    border-radius: 14px;
                    padding: 1.65rem 1.5rem;
                    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
                    overflow: hidden;
                    transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
                }
                .pje-cov-card::before {
                    content: '';
                    position: absolute;
                    inset: 0;
                    background: radial-gradient(ellipse at 50% 0%, rgba(0, 132, 255, 0.07) 0%, transparent 65%);
                    pointer-events: none;
                }
                .pje-cov-card:hover {
                    transform: translateY(-4px);
                    border-color: #0084ff;
                    box-shadow: 0 14px 32px rgba(0, 132, 255, 0.1);
                }
                .pje-cov-card-top {
                    position: relative;
                    z-index: 1;
                    display: flex;
                    align-items: center;
                    gap: 0.85rem;
                    margin-bottom: 0.75rem;
                }
                .pje-cov-icon {
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    background: rgba(0, 132, 255, 0.1);
                    color: #0084ff;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                }
                .pje-cov-card-title {
                    font-size: 1rem;
                    font-weight: 600;
                    color: #0F172A;
                    margin: 0;
                }
                .pje-cov-card-sub {
                    position: relative;
                    z-index: 1;
                    font-size: 0.86rem;
                    line-height: 1.6;
                    color: #475569;
                    margin: 0;
                }
                .pje-cov-map-frame {
                    position: relative;
                    width: 100%;
                    background: transparent;
                    border: none;
                    box-shadow: none;
                    overflow: visible;
                }
                @media (max-width: 768px) {
                    .pje-cov-section {
                        padding: 3.75rem 0;
                    }
                    .pje-cov-header {
                        margin-bottom: 2rem;
                    }
                    .pje-cov-stats {
                        grid-template-columns: 1fr;
                        gap: 0.9rem;
                        margin-bottom: 1.75rem;
                    }
                    .pje-cov-card {
                        padding: 1.25rem;
                    }
                    .pje-cov-map-frame {
                        border-radius: 12px;
                    }
                }
            </style>

            <div class="pje-cov-inner">
                <div class="pje-cov-header" data-aos="fade-up">
                    <h2 class="pje-cov-watermark" aria-label="Jangkauan Nasional">Jangkauan</h2>
                    <p class="pje-cov-subtitle">
                        {!! nl2br(e($settings['kota_section_title'] ?? 'Melayani Pengadaan di Seluruh Indonesia')) !!}
                    </p>
                    <p class="pje-cov-desc">
                        {{ $settings['kota_section_desc'] ?? $companyName . ' berbasis di Surabaya dan siap mengirimkan peralatan bengkel, melakukan instalasi, pelatihan teknis, serta layanan purna jual untuk bengkel umum, dealer resmi ATPM, dan industri di seluruh Indonesia.' }}
                    </p>
                </div>

                {{-- 3 Light Stat Cards --}}
                <div class="pje-cov-stats">
                    <div class="pje-cov-card" data-aos="fade-up" data-aos-delay="0">
                        <div class="pje-cov-card-top">
                            <span class="pje-cov-icon" aria-hidden="true">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                    <line x1="16" y1="2" x2="16" y2="6" /><line x1="8" y1="2" x2="8" y2="6" /><line x1="3" y1="10" x2="21" y2="10" />
                                </svg>
                            </span>
                            <h3 class="pje-cov-card-title">{{ $settings['kota_stat_1_title'] ?? 'Berdiri Sejak ' . $foundingYear }}</h3>
                        </div>
                        <p class="pje-cov-card-sub">
                            {{ $settings['kota_stat_1_sub'] ?? ('Berpengalaman lebih dari ' . ((date('Y') - 2004) . '+') . ' tahun melayani bengkel umum, dealer resmi ATPM, dan industri.') }}
                        </p>
                    </div>

                    <div class="pje-cov-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="pje-cov-card-top">
                            <span class="pje-cov-icon" aria-hidden="true">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 7a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                                </svg>
                            </span>
                            <h3 class="pje-cov-card-title">{{ $settings['kota_stat_2_title'] ?? '500+ Bengkel & Dealer' }}</h3>
                        </div>
                        <p class="pje-cov-card-sub">
                            {{ $settings['kota_stat_2_sub'] ?? 'Dipercaya oleh bengkel umum, dealer resmi ATPM (Toyota, Mitsubishi, Suzuki, Daihatsu, Honda AHASS), hingga institusi pendidikan kejuruan.' }}
                        </p>
                    </div>

                    <div class="pje-cov-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="pje-cov-card-top">
                            <span class="pje-cov-icon" aria-hidden="true">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>
                                </svg>
                            </span>
                            <h3 class="pje-cov-card-title">{{ $settings['kota_stat_3_title'] ?? 'Principal Standar Internasional' }}</h3>
                        </div>
                        <p class="pje-cov-card-sub">
                            {{ $settings['kota_stat_3_sub'] ?? 'Mendistribusikan produk berstandar ISO 9001 & KSA 9001 dari HESHBON, CEMB, Lawrence, HANATECH, EAE, dan TOOLS SPERO.' }}
                        </p>
                    </div>
                </div>

                {{-- Transparent Dot-Matrix Coverage Map (Blue Dots, No Card) --}}
                <div class="pje-cov-map-frame" data-aos="fade-up">
                    <canvas id="mseIndonesiaMap" style="width: 100%; height: auto; display: block; max-width: 100%; background: transparent;"></canvas>
                </div>
            </div>
        </section>

        {{-- Dot-Matrix Southeast Asia Coverage Map JS --}}
        <script>
        (function() {
            var canvas = document.getElementById('mseIndonesiaMap');
            if (!canvas) return;
            var dpr = window.devicePixelRatio || 1;
            var W = 1200, H = 540;
            canvas.width = W * dpr;
            canvas.height = H * dpr;
            canvas.style.width = '100%';
            canvas.style.height = 'auto';
            var ctx = canvas.getContext('2d');
            ctx.scale(dpr, dpr);

            // Bounding box for Southeast Asia (Asia Tenggara: ASEAN + Timor Leste)
            var lonMin = 92.0, lonMax = 144.0;
            var latMin = -12.0, latMax = 24.0;
            var padX = 40, padY = 30;
            var usableW = W - 2 * padX;
            var usableH = H - 2 * padY;

            function project(lon, lat) {
                var x = padX + (lon - lonMin) / (lonMax - lonMin) * usableW;
                var latRad = Math.max(-80, Math.min(80, lat)) * Math.PI / 180;
                var latMinRad = latMin * Math.PI / 180;
                var latMaxRad = latMax * Math.PI / 180;
                var yProj = Math.log(Math.tan(Math.PI / 4 + latRad / 2));
                var yMin  = Math.log(Math.tan(Math.PI / 4 + latMinRad / 2));
                var yMax  = Math.log(Math.tan(Math.PI / 4 + latMaxRad / 2));
                var y = padY + (1 - (yProj - yMin) / (yMax - yMin)) * usableH;
                return [x, y];
            }

            // Transparent background (blends with light section, no black card)
            ctx.clearRect(0, 0, W, H);

            fetch('{{ asset("data/seaGeo.json") }}')
                .then(function(r) {
                    if (!r.ok) throw new Error('Network error');
                    return r.json();
                })
                .then(function(geo) {
                    // 1. Offscreen canvas mask for pixel sampling
                    var off = document.createElement('canvas');
                    off.width = W;
                    off.height = H;
                    var octx = off.getContext('2d');
                    octx.fillStyle = '#000000';
                    octx.fillRect(0, 0, W, H);
                    octx.fillStyle = '#FFFFFF';

                    geo.features.forEach(function(feat) {
                        var geom = feat.geometry;
                        if (!geom) return;
                        var polys = geom.type === 'Polygon' ? [geom.coordinates] : (geom.type === 'MultiPolygon' ? geom.coordinates : []);
                        polys.forEach(function(poly) {
                            poly.forEach(function(ring) {
                                octx.beginPath();
                                ring.forEach(function(pt, idx) {
                                    var p = project(pt[0], pt[1]);
                                    if (idx === 0) octx.moveTo(p[0], p[1]);
                                    else octx.lineTo(p[0], p[1]);
                                });
                                octx.closePath();
                                octx.fill();
                            });
                        });
                    });

                    // 2. Sample and draw gray dot-matrix (titik-titik abu-abu)
                    var imgData = octx.getImageData(0, 0, W, H).data;
                    var step = 6;
                    var rLand = 1.9;
                    var rSea = 0.8;

                    for (var y = 0; y < H; y += step) {
                        for (var x = 0; x < W; x += step) {
                            var idx = (y * W + x) * 4;
                            var isLand = imgData[idx] > 120;

                            if (isLand) {
                                // Land dot: crisp #0084ff blue
                                ctx.beginPath();
                                ctx.arc(x, y, rLand, 0, Math.PI * 2);
                                ctx.fillStyle = 'rgba(0, 132, 255, 0.55)';
                                ctx.fill();
                            } else {
                                // Subtle blue-tinted sea grid dot
                                ctx.beginPath();
                                ctx.arc(x, y, rSea, 0, Math.PI * 2);
                                ctx.fillStyle = 'rgba(0, 132, 255, 0.08)';
                                ctx.fill();
                            }
                        }
                    }

                    // 3. City Hub Pins
                    var cities = [
                        { name: 'SURABAYA (HQ)',      lon: 112.75, lat: -7.25, hq: true },
                        { name: 'JAKARTA',            lon: 106.85, lat: -6.21, hq: false },
                        { name: 'MEDAN',              lon: 98.67,  lat: 3.59,  hq: false },
                        { name: 'BALIKPAPAN',         lon: 116.83, lat: -1.27, hq: false },
                        { name: 'MAKASSAR',           lon: 119.42, lat: -5.14, hq: false },
                        { name: 'JAYAPURA',           lon: 140.72, lat: -2.53, hq: false },
                        { name: 'SINGAPORE',          lon: 103.82, lat: 1.35,  hq: false },
                        { name: 'KUALA LUMPUR',       lon: 101.69, lat: 3.14,  hq: false },
                        { name: 'HO CHI MINH',        lon: 106.63, lat: 10.82, hq: false },
                        { name: 'BANGKOK',            lon: 100.50, lat: 13.75, hq: false },
                        { name: 'MANILA',             lon: 120.98, lat: 14.60, hq: false },
                        { name: 'DILI (TIMOR LESTE)', lon: 125.58, lat: -8.56, hq: false }
                    ];

                    cities.forEach(function(c) {
                        var p = project(c.lon, c.lat);
                        var cx = p[0], cy = p[1];
                        if (cx < 0 || cx > W || cy < 0 || cy > H) return;

                        if (c.hq) {
                            // Surabaya HQ: prominent red pin
                            ctx.beginPath();
                            ctx.arc(cx, cy, 8, 0, Math.PI * 2);
                            ctx.strokeStyle = '#0084ff';
                            ctx.lineWidth = 2;
                            ctx.stroke();

                            ctx.beginPath();
                            ctx.arc(cx, cy, 3.5, 0, Math.PI * 2);
                            ctx.fillStyle = '#0084ff';
                            ctx.fill();

                            // Red label badge
                            ctx.font = "bold 10px 'Montserrat', sans-serif";
                            var txt = c.name;
                            var tw = ctx.measureText(txt).width;
                            ctx.fillStyle = '#0084ff';
                            ctx.fillRect(cx - tw/2 - 6, cy - 24, tw + 12, 16);
                            ctx.fillStyle = '#FFFFFF';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            ctx.fillText(txt, cx, cy - 16);
                        } else {
                            // Regional pins: clean slate ring & center
                            ctx.beginPath();
                            ctx.arc(cx, cy, 4, 0, Math.PI * 2);
                            ctx.strokeStyle = 'rgba(0, 132, 255, 0.65)';
                            ctx.lineWidth = 1.25;
                            ctx.stroke();

                            ctx.beginPath();
                            ctx.arc(cx, cy, 2, 0, Math.PI * 2);
                            ctx.fillStyle = '#0084ff';
                            ctx.fill();

                            // Crisp dark text with white stroke for legibility on light map
                            ctx.font = "600 9px 'Montserrat', sans-serif";
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'bottom';
                            ctx.strokeStyle = '#FFFFFF';
                            ctx.lineWidth = 3;
                            ctx.strokeText(c.name, cx, cy - 7);
                            ctx.fillStyle = '#0F172A';
                            ctx.fillText(c.name, cx, cy - 7);
                        }
                    });
                })
                .catch(function(err) {
                    var fallbackImg = new Image();
                    fallbackImg.onload = function() {
                        ctx.drawImage(fallbackImg, 0, 0, W, H);
                    };
                    fallbackImg.src = '{{ asset("images/sea_map_final_preview.png") }}';
                });
        })();
        </script>
    @endif

    {{-- ════ TESTIMONIALS (BELOW COVERAGE AREA) ════ --}}
    @include('components.testimonials')

    {{-- ════ PREMIUM CTA & ARTICLES CSS ════ --}}
    <style>
        /* ── CTA PREMIUM (Dark Theme) ────────────────────────── */
        .cv-cta-premium {
            background: #0F172A;
            position: relative;
            overflow: hidden;
            padding: 4rem 0 8rem 0;
            color: #ffffff;
        }

        .cv-cta-bg-glow {
            position: absolute;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(15, 23, 42, 0.08) 0%, transparent 60%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .cv-cta-inner-v2 {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            padding: 0 1.5rem;
        }

        .cv-cta-title-v2 {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 500;
            letter-spacing: -0.03em;
            line-height: 1.15;
            margin-bottom: 1.5rem;
            color: #ffffff !important;
        }

        .cv-cta-desc-v2 {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
            margin-bottom: 3rem;
        }

        .cv-cta-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .cv-cta-btn-primary {
            background: var(--brand);
            color: #ffffff;
            padding: 1.125rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.2);
            text-decoration: none !important;
        }

        .cv-cta-btn-primary:hover {
            background: #1E293B;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.3);
        }

        .cv-cta-btn-outline {
            background: transparent;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 1.125rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s;
            text-decoration: none !important;
        }

        .cv-cta-btn-outline:hover {
            border-color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-3px);
        }

        .cv-cta-info {
            margin-top: 4rem;
            display: flex;
            justify-content: center;
            gap: 3rem;
            flex-wrap: wrap;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 3rem;
        }

        .cv-cta-info-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.875rem;
        }

        .cv-cta-info-icon {
            color: var(--brand);
        }

        /* ── ARTIKEL PREMIUM ────────────────────── */
        .cv-articles-premium {
            background: #ffffff;
            padding: 6rem 0;
        }

        .cv-articles-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .cv-articles-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 2rem;
            margin-bottom: 3.5rem;
            flex-wrap: wrap;
        }

        .cv-articles-grid-v2 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .cv-article-card-v2 {
            background: #ffffff;
            border: 1.5px solid #E2E8F0;
            border-radius: 0 !important;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            text-decoration: none !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .cv-article-card-v2 * {
            text-decoration: none !important;
        }

        .cv-article-card-v2:hover {
            border-color: #0084ff !important;
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0, 132, 255, 0.15);
        }

        .cv-article-img-wrap {
            width: 100%;
            aspect-ratio: 16/10;
            overflow: hidden;
            position: relative;
            border-bottom: 1.5px solid #E2E8F0;
        }

        .cv-article-img-v2 {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .cv-article-card-v2:hover .cv-article-img-v2 {
            transform: scale(1.08);
        }

        .cv-article-cat-badge {
            position: absolute;
            top: 1.25rem;
            left: 1.25rem;
            background: #0F172A;
            color: #fff;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 0 !important;
            border-left: 3px solid #0084ff;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .cv-article-content-v2 {
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .cv-article-title-v2 {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0F172A !important;
            line-height: 1.4;
            margin-bottom: 0.75rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .cv-article-excerpt-v2 {
            font-size: 0.9375rem;
            color: #64748B !important;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex-grow: 1;
        }

        .cv-article-meta-v2 {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #E2E8F0;
            padding-top: 1.25rem;
            font-size: 0.8125rem;
            font-weight: 600;
        }

        .cv-article-date-v2 {
            color: #94A3B8;
        }

        .cv-article-read-v2 {
            color: #0084ff;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.04em;
            padding: 0;
            border: none;
            background: transparent;
            transition: color 0.2s ease;
        }

        .cv-article-read-v2 svg {
            transition: transform 0.25s ease;
        }

        .cv-article-card-v2:hover .cv-article-read-v2 {
            color: #0084ff;
        }

        .cv-article-card-v2:hover .cv-article-read-v2 svg {
            transform: translateX(4px);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .cv-articles-grid-v2 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {

            .cv-cta-premium,
            .cv-articles-premium {
                padding: 4rem 0;
            }

            .cv-cta-info {
                gap: 1.5rem;
                flex-direction: column;
                align-items: center;
            }

            .cv-articles-grid-v2 {
                grid-template-columns: none !important;
                grid-auto-flow: column;
                grid-auto-columns: 78vw;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                padding-bottom: 1.5rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                gap: 1rem;
            }

            .cv-articles-grid-v2::-webkit-scrollbar {
                display: none;
            }

            .cv-articles-grid-v2>* {
                scroll-snap-align: start;
            }
        }
    </style>

    {{-- ════ ARTICLES (PREMIUM) ════ --}}
    @if($articles->count())
        <section class="cv-articles-premium" id="artikel">
            <div class="cv-articles-inner">
                <div class="cv-articles-header">
                    <div>
                        <div class="mse-badge">
                            <span class="mse-badge-dot"></span>
                            ARTIKEL &amp; TIPS
                        </div>
                        <h2 class="mse-about-heading" style="color:#0f172a !important; margin:0;">
                            Artikel &amp; <strong>Insight</strong>
                        </h2>
                    </div>
                    <a href="{{ route('articles') }}" class="btn-ghost"
                        style="color:#0F172A !important; border-color:#E2E8F0; background:#F8FAFC; text-decoration:none !important;">
                        Semua Artikel
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </a>
                </div>

                <div class="cv-articles-grid-v2">
                    @foreach($articles as $i => $article)
                        <a href="{{ route('articles.show', $article->slug) }}" class="cv-article-card-v2" data-aos="fade-up"
                            data-aos-delay="{{ $i * 100 }}">
                            <div class="cv-article-img-wrap">
                                @if($article->image)
                                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->alt_text }}"
                                        class="cv-article-img-v2" loading="lazy">
                                @else
                                    <div
                                        style="width:100%;height:100%;background:#E2E8F0;display:flex;align-items:center;justify-content:center;flex-direction:column;color:#94A3B8;">
                                        <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5"
                                            viewBox="0 0 24 24">
                                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                            <line x1="16" y1="13" x2="8" y2="13" />
                                            <line x1="16" y1="17" x2="8" y2="17" />
                                            <polyline points="10 9 9 9 8 9" />
                                        </svg>
                                        <span style="font-size:0.75rem;margin-top:0.5rem;font-weight:600;">Artikel
                                            {{ $companyName }}</span>
                                    </div>
                                @endif
                                <div class="cv-article-cat-badge">{{ $article->category ?? 'Peralatan Bengkel' }}</div>
                            </div>

                            <div class="cv-article-content-v2">
                                <h3 class="cv-article-title-v2">{{ $article->title }}</h3>
                                <p class="cv-article-excerpt-v2">{{ $article->excerpt }}</p>

                                <div class="cv-article-meta-v2">
                                    <span
                                        class="cv-article-date-v2">{{ \Carbon\Carbon::parse($article->published_at)->format('d M Y') }}</span>
                                    <span class="cv-article-read-v2">
                                        Baca
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                                            viewBox="0 0 24 24">
                                            <polyline points="9 18 15 12 9 6" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ═════════════════════════════════════════════════════════════════════════════
         AEO (ANSWER ENGINE OPTIMIZATION) & FAQ SECTION — PT. MSE
    ═════════════════════════════════════════════════════════════════════════════ --}}
    @php
        $faqRaw = \App\Models\Setting::get('seo_faq_json');
        $homeFaqs = [];
        if (!empty($faqRaw)) {
            $homeFaqs = is_string($faqRaw) ? json_decode($faqRaw, true) : $faqRaw;
        }
        if (!is_array($homeFaqs) || count($homeFaqs) === 0) {
            $homeFaqs = [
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
                    'question' => 'Brand apa saja yang didistribusikan oleh Panca Jaya Equipment?',
                    'answer'   => 'Kami merupakan distributor produk dari brand internasional terpercaya antara lain HESHBON (Korea), Lawrence (USA), CEMB (Italia), HANATECH (Korea), EAE, GREENS, KOHANDS, MARUNI, dan TOOLS SPERO (Taiwan).',
                    'show'     => '1'
                ],
                [
                    'question' => 'Apakah melayani pengiriman dan instalasi ke seluruh Indonesia?',
                    'answer'   => 'Ya. Berbasis di Surabaya, Jawa Timur, kami melayani pengadaan, pengiriman, serta instalasi peralatan bengkel untuk bengkel umum, dealer resmi ATPM, institusi pendidikan kejuruan, dan industri di seluruh Indonesia.',
                    'show'     => '1'
                ],
                [
                    'question' => 'Bagaimana cara konsultasi atau meminta penawaran harga?',
                    'answer'   => 'Untuk konsultasi gratis dan penawaran harga, silakan klik tombol WhatsApp untuk terhubung dengan tim kami (Bp. Yulius 0821-3400-0565 / Bp. David 0811-3295-456) atau kunjungi <a href="/contact" style="color:#0084ff;font-weight:700;text-decoration:underline;">Halaman Kontak</a> kami.',
                    'show'     => '1'
                ],
                [
                    'question' => 'Apakah Panca Jaya Equipment menyediakan garansi dan suku cadang resmi?',
                    'answer'   => 'Ya, seluruh produk yang didistribusikan oleh Panca Jaya Equipment dilengkapi jaminan kualitas, layanan perawatan berkala, perbaikan teknis, serta ketersediaan suku cadang dan aksesori pengganti resmi.',
                    'show'     => '1'
                ]
            ];
        }
    @endphp

        {{-- ═════════════════════════════════════════════════════════════════════ --}}
    {{-- SECTION: FAQ (LIGHT OVERLAPPING CARD GRID MATCHING SEGMENT STYLE)     --}}
    {{-- ═════════════════════════════════════════════════════════════════════ --}}
    <section class="pje-faq-section" id="faq">
        <div class="pje-faq-inner">
            <h2 class="pje-faq-watermark" aria-label="Pertanyaan Umum">FAQ</h2>
            <p class="pje-faq-subdesc">
                Pertanyaan yang paling sering diajukan seputar produk peralatan bengkel, instalasi, pelatihan, dan layanan purna jual Panca Jaya Equipment.
            </p>

            <div class="pje-faq-grid" data-aos="fade-up">
                @foreach($homeFaqs as $fIndex => $faq)
                    @php
                        $qText = $faq['question'] ?? ($faq['q'] ?? '');
                        $aText = $faq['answer'] ?? ($faq['a'] ?? '');
                    @endphp
                    @if(!empty($qText) && !empty($aText))
                        <details class="pje-faq-card" {{ $fIndex === 0 ? 'open' : '' }}>
                            <summary class="pje-faq-summary">
                                <span class="pje-faq-num">{{ str_pad($fIndex + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="pje-faq-q">{{ $qText }}</span>
                                <span class="pje-faq-chevron" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </summary>
                            <div class="pje-faq-answer">
                                {!! nl2br(strip_tags($aText, '<a><strong><em><br>')) !!}
                            </div>
                        </details>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <style>
        .pje-faq-section {
            background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
            padding: 5.5rem 0;
            border-top: 1px solid #E2E8F0;
            font-family: 'Montserrat', sans-serif;
            position: relative;
            overflow: hidden;
        }
        .pje-faq-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            position: relative;
        }
        .pje-faq-watermark {
            text-align: center;
            font-size: clamp(3.25rem, 9vw, 6.5rem);
            font-weight: 700;
            letter-spacing: -0.04em;
            line-height: 0.92;
            margin: 0;
            color: #0F172A;
            user-select: none;
            -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.9) 20%, rgba(0, 0, 0, 0.1) 95%);
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.9) 20%, rgba(0, 0, 0, 0.1) 95%);
        }
        .pje-faq-subdesc {
            text-align: center;
            max-width: 640px;
            margin: 0.5rem auto 0;
            font-size: 0.95rem;
            color: #64748B;
            line-height: 1.6;
        }
        .pje-faq-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.15rem;
            margin-top: 2.25rem;
            align-items: start;
        }
        .pje-faq-card {
            position: relative;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
        }
        .pje-faq-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 50% 0%, rgba(0, 132, 255, 0.07) 0%, transparent 65%);
            pointer-events: none;
        }
        .pje-faq-card[open] {
            border-color: #0084ff;
            box-shadow: 0 14px 32px rgba(0, 132, 255, 0.1);
        }
        .pje-faq-summary {
            position: relative;
            z-index: 1;
            padding: 1.25rem 1.35rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.9rem;
            list-style: none;
            user-select: none;
        }
        .pje-faq-summary::-webkit-details-marker {
            display: none;
        }
        .pje-faq-num {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(0, 132, 255, 0.1);
            color: #0084ff;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background 0.25s ease, color 0.25s ease;
        }
        .pje-faq-card[open] .pje-faq-num {
            background: #0084ff;
            color: #FFFFFF;
            box-shadow: 0 0 14px rgba(0, 132, 255, 0.35);
        }
        .pje-faq-q {
            flex: 1;
            font-size: 0.95rem;
            font-weight: 600;
            color: #0F172A;
            line-height: 1.45;
        }
        .pje-faq-summary:hover .pje-faq-q {
            color: #0084ff;
        }
        .pje-faq-chevron {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #F1F5F9;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
        }
        .pje-faq-card[open] .pje-faq-chevron {
            transform: rotate(180deg);
            background: rgba(0, 132, 255, 0.12);
            color: #0084ff;
        }
        .pje-faq-answer {
            position: relative;
            z-index: 1;
            padding: 0.9rem 1.35rem 1.35rem 4.1rem;
            font-size: 0.875rem;
            line-height: 1.7;
            color: #475569;
            border-top: 1px solid #F1F5F9;
        }

        @media (max-width: 768px) {
            .pje-faq-section {
                padding: 3.75rem 0;
            }
            .pje-faq-grid {
                grid-template-columns: 1fr;
                gap: 0.9rem;
            }
            .pje-faq-summary {
                padding: 1.1rem 1.1rem;
                gap: 0.75rem;
            }
            .pje-faq-q {
                font-size: 0.9rem;
            }
            .pje-faq-answer {
                padding: 0.85rem 1.1rem 1.15rem 1.1rem;
                font-size: 0.85rem;
            }
        }
    </style>

    @include('components.lightbox-assets')

    @php
        $heroAutoplaySec = isset($settings['hero_autoplay_interval']) && is_numeric($settings['hero_autoplay_interval'])
            ? (int) $settings['hero_autoplay_interval']
            : 5;
        $heroAutoplayMs = $heroAutoplaySec * 1000;
    @endphp

    <script defer src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}"></script>
    @if(($settings['hero_model'] ?? 'model_1') !== 'model_2')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!document.querySelector('.hero-banner-swiper')) return;

            /* ── Desktop hero text elements ── */
            const badgeEl = document.getElementById('hero-badge');
            const titleEl = document.getElementById('hero-title');
            const descEl = document.getElementById('hero-desc');
            const tagsEl = document.getElementById('hero-tags');

            /* ── Mobile hero elements ── */
            const mobContent = document.getElementById('cv-hero-mob-content');
            const mobBgEl = document.getElementById('cv-hero-mob-bg-img');
            const mobBadge = document.getElementById('cv-hero-mob-badge');
            const mobTitle = document.getElementById('cv-hero-mob-title');
            const mobDesc = document.getElementById('cv-hero-mob-desc');
            const mobDots = document.getElementById('cv-hero-mob-dots');

            const isMobile = () => window.innerWidth <= 768;

            /* Show/hide mobile content block based on viewport */
            function applyMobileLayout() {
                if (!mobContent) return;
                if (isMobile()) {
                    mobContent.style.display = 'flex';
                } else {
                    mobContent.style.display = 'none';
                }
            }
            applyMobileLayout();
            window.addEventListener('resize', applyMobileLayout);

            /* Update mobile hero background image + text on slide change */
            function updateMobileHero(slide) {
                if (!slide) return;
                const imgMob = slide.dataset.imgMobile || '';
                const imgDesk = slide.dataset.img || '';
                const url = (isMobile() && imgMob) ? imgMob : (imgDesk || imgMob);
                if (mobBgEl && url) {
                    if (mobBgEl.tagName === 'IMG') {
                        mobBgEl.src = url;
                    } else {
                        mobBgEl.style.backgroundImage = 'url(' + url + ')';
                    }
                }
                const title = slide.dataset.title || '';
                const subtitle = slide.dataset.subtitle || '';
                const desc = slide.dataset.desc || '';
                if (mobBadge && subtitle) mobBadge.textContent = subtitle;
                if (mobTitle && title) mobTitle.textContent = title;
                if (mobDesc && desc) mobDesc.textContent = desc;
            }

            /* Update mobile pagination dots */
            function updateMobDots(realIdx) {
                if (!mobDots) return;
                const dots = mobDots.querySelectorAll('span');
                dots.forEach((d, i) => d.classList.toggle('active', i === realIdx));
            }

            /* Desktop text update */
            function updateHeroText(swiper) {
                const slide = swiper.slides[swiper.activeIndex];
                if (!slide) return;

                const title = slide.dataset.title || '';
                const subtitle = slide.dataset.subtitle || '';
                const desc = slide.dataset.desc || '';
                const tags = slide.dataset.tags || '';

                if (badgeEl && subtitle) badgeEl.textContent = subtitle;
                if (titleEl && title) titleEl.textContent = title;
                if (descEl && desc) descEl.textContent = desc;
                if (tagsEl && tags) {
                    tagsEl.innerHTML = tags.split(',').map(function (t) {
                        return '<span>' + t.trim() + '</span>';
                    }).join('');
                }

                /* Also update mobile hero */
                updateMobileHero(slide);
                updateMobDots(swiper.realIndex);
            }

            const autoplayDelay = {{ $heroAutoplayMs > 0 ? $heroAutoplayMs : 5000 }};
            const autoplayConfig = autoplayDelay > 0 ? { delay: autoplayDelay, disableOnInteraction: false } : false;

            const heroSwiper = new Swiper('.hero-banner-swiper', {
                loop: false,
                centeredSlides: true,
                spaceBetween: 24,
                autoplay: autoplayConfig,
                pagination: {
                    el: '.hero-banner-swiper-pagination',
                    clickable: true,
                },
                on: {
                    slideChangeTransitionStart: updateHeroText,
                    init: function (swiper) {
                        updateHeroText(swiper);
                    }
                },
                breakpoints: {
                    0: {
                        slidesPerView: 1,
                        spaceBetween: 12,
                        centeredSlides: true,
                    },
                    640: {
                        slidesPerView: 1.06,
                        spaceBetween: 16,
                        centeredSlides: true,
                    },
                    1024: {
                        slidesPerView: 1.12,
                        spaceBetween: 24,
                        centeredSlides: true,
                    }
                }
            });
        });
    </script>
    @endif

@endsection