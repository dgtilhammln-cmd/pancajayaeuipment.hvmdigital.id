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
            padding: 1.15rem 0 1.25rem;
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
                padding: 0.9rem 0 1rem;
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

    {{-- ════ HERO SECTION: CINEMATIC FULL-BLEED WORKSHOP + GLASS MENU (100% REFERENSI) ════ --}}
    @if(($settings['section_show_hero'] ?? '1') === '1')
        <style>
            html, body {
                overflow-x: clip;
                max-width: 100%;
            }
            .pje-cars-hero-outer {
                background: #f8fafc;
                padding: 1.25rem 0 0;
                overflow-x: clip;
            }
            .pje-cars-hero-wrap {
                max-width: 1340px;
                margin: 0 auto;
                padding: 0 1.25rem;
            }
            .pje-cars-hero-card {
                position: relative;
                border-radius: 26px;
                overflow: hidden;
                min-height: 540px;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
                padding: 2.25rem 2.5rem;
                background: #0f172a;
                box-shadow: 0 24px 60px rgba(15, 23, 42, 0.16);
            }
            .pje-cars-hero-bg {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
                z-index: 0;
            }
            .pje-cars-hero-scrim {
                position: absolute;
                inset: 0;
                background:
                    linear-gradient(180deg, rgba(15, 23, 42, 0.04) 0%, rgba(15, 23, 42, 0.06) 44%, rgba(10, 15, 28, 0.62) 72%, rgba(10, 15, 28, 0.92) 100%),
                    linear-gradient(90deg, rgba(10, 15, 28, 0.42) 0%, rgba(10, 15, 28, 0) 60%);
                z-index: 1;
                pointer-events: none;
            }
            /* Top Row inside Hero */
            .pje-cars-hero-top {
                position: relative;
                z-index: 3;
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 1.5rem;
            }
            .pje-cars-badge {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                background: rgba(15, 23, 42, 0.52);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.22);
                color: #ffffff;
                padding: 0.45rem 0.95rem;
                border-radius: 999px;
                font-size: 0.76rem;
                font-weight: 700;
                letter-spacing: 0.04em;
            }
            .pje-cars-badge-dot {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: #0084ff;
                box-shadow: 0 0 0 3px rgba(0, 132, 255, 0.35);
            }
            /* Floating Dark-Glass Menu Card (Right) */
            .pje-cars-glass-nav {
                width: 240px;
                background: rgba(15, 23, 42, 0.58);
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 16px;
                padding: 0.55rem 0.35rem;
                box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
            }
            .pje-cars-glass-link {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0.58rem 0.95rem;
                border-radius: 10px;
                color: rgba(255, 255, 255, 0.78);
                text-decoration: none;
                font-size: 0.88rem;
                font-weight: 600;
                transition: all 0.2s ease;
            }
            .pje-cars-glass-link:hover,
            .pje-cars-glass-link.is-primary {
                color: #ffffff;
                background: rgba(255, 255, 255, 0.12);
            }
            .pje-cars-glass-link.is-primary svg {
                color: #60a5fa;
            }

            /* Bottom Row: Headline Left + Dual Pill CTAs Right */
            .pje-cars-hero-bottom {
                position: relative;
                z-index: 3;
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 1.5rem;
                margin-top: auto;
                padding-top: 10rem;
            }
            .pje-cars-headline {
                font-size: clamp(1.35rem, 3.1vw, 2.75rem);
                font-weight: 500;
                line-height: 1.16;
                letter-spacing: -0.02em;
                color: #ffffff;
                margin: 0;
                text-shadow: 0 6px 24px rgba(0, 0, 0, 0.38);
            }
            .pje-cars-headline-line {
                display: block;
                white-space: nowrap;
            }
            .pje-cars-headline .pje-blue-txt {
                color: #60a5fa;
                font-weight: 600;
            }
            .pje-cars-ctas {
                display: flex;
                align-items: center;
                gap: 0.85rem;
                flex-shrink: 0;
            }
            .pje-cars-btn-glass {
                display: inline-flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.45rem 0.5rem 0.45rem 1.25rem;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.18);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.35);
                color: #ffffff;
                text-decoration: none;
                font-size: 0.86rem;
                font-weight: 700;
                transition: all 0.25s ease;
                white-space: nowrap;
            }
            .pje-cars-btn-glass:hover {
                background: rgba(255, 255, 255, 0.28);
                color: #ffffff;
                transform: translateY(-2px);
            }
            .pje-cars-btn-glass-circle {
                width: 34px;
                height: 34px;
                border-radius: 50%;
                background: #ffffff;
                color: #0f172a;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .pje-cars-btn-white {
                display: inline-flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.45rem 0.5rem 0.45rem 1.25rem;
                border-radius: 999px;
                background: #ffffff;
                color: #0f172a;
                text-decoration: none;
                font-size: 0.86rem;
                font-weight: 700;
                box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
                transition: all 0.25s ease;
                white-space: nowrap;
                border: none;
                cursor: pointer;
            }
            .pje-cars-btn-white:hover {
                transform: translateY(-2px);
                color: #0084ff;
                box-shadow: 0 16px 34px rgba(0, 132, 255, 0.3);
            }
            .pje-cars-btn-white-circle {
                width: 34px;
                height: 34px;
                border-radius: 50%;
                background: #0084ff;
                color: #ffffff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            /* Client Logo Strip Directly Below Hero (Single-Row Smooth Slow Marquee) */
            .pje-hero-clients-strip {
                max-width: 1340px;
                margin: 0 auto;
                padding: 1.35rem 1.25rem 1.65rem;
                overflow: hidden;
                -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
                mask-image: linear-gradient(to right, transparent 0%, #000 7%, #000 93%, transparent 100%);
            }
            .pje-hero-clients-track {
                display: flex;
                align-items: center;
                gap: 2.75rem;
                width: max-content;
                animation: pjeClientMarquee 32s linear infinite;
            }
            .pje-hero-clients-strip:hover .pje-hero-clients-track {
                animation-play-state: paused;
            }
            @keyframes pjeClientMarquee {
                0% { transform: translateX(0); }
                100% { transform: translateX(-50%); }
            }
            .pje-hero-client-item {
                display: inline-flex;
                align-items: center;
                gap: 0.55rem;
                color: #475569;
                font-size: 0.9rem;
                font-weight: 700;
                opacity: 0.85;
                white-space: nowrap;
                flex-shrink: 0;
                transition: opacity 0.2s ease;
            }
            .pje-hero-client-item:hover {
                opacity: 1;
                color: #0f172a;
            }
            .pje-hero-client-item img {
                height: 30px;
                max-width: 130px;
                object-fit: contain;
                filter: grayscale(100%);
                opacity: 0.78;
                transition: all 0.25s ease;
            }
            .pje-hero-client-item:hover img {
                filter: grayscale(0%);
                opacity: 1;
            }

            @media (max-width: 991px) {
                .pje-cars-hero-card {
                    min-height: 480px;
                    padding: 1.5rem;
                    border-radius: 20px;
                }
                .pje-cars-glass-nav {
                    display: none;
                }
                .pje-cars-hero-bottom {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 1.1rem;
                    padding-top: 8rem;
                }
                .pje-cars-ctas {
                    flex-wrap: nowrap;
                    width: 100%;
                    gap: 0.55rem;
                }
                .pje-hero-clients-track {
                    gap: 2rem;
                }
            }
            @media (max-width: 520px) {
                .pje-cars-hero-card {
                    min-height: 360px;
                    padding: 1.15rem;
                    border-radius: 18px;
                }
                .pje-cars-hero-bottom {
                    padding-top: 5.5rem;
                    gap: 0.9rem;
                }
                .pje-cars-headline {
                    font-size: clamp(1.18rem, 5.1vw, 1.5rem);
                }
                .pje-cars-ctas {
                    flex-wrap: nowrap;
                    gap: 0.45rem;
                }
                .pje-cars-btn-glass,
                .pje-cars-btn-white {
                    font-size: clamp(0.7rem, 3.1vw, 0.8rem);
                    padding: 0.3rem 0.35rem 0.3rem 0.75rem;
                    gap: 0.45rem;
                }
                .pje-cars-btn-glass-circle,
                .pje-cars-btn-white-circle {
                    width: 26px;
                    height: 26px;
                }
                .pje-cars-btn-glass-circle svg,
                .pje-cars-btn-white-circle svg {
                    width: 13px;
                    height: 13px;
                }
            }
        </style>

        <section class="pje-cars-hero-outer" id="home">
            <div class="pje-cars-hero-wrap">
                <div class="pje-cars-hero-card">
                    <img src="{{ asset('images/hero-workshop-pje.jpg') }}?v={{ file_exists(public_path('images/hero-workshop-pje.jpg')) ? filemtime(public_path('images/hero-workshop-pje.jpg')) : '1' }}"
                         alt="Bengkel Modern Panca Jaya Equipment dengan Chery Omoda 5, Two Post Lift dan Spooring 3D"
                         class="pje-cars-hero-bg"
                         width="1280" height="720"
                         loading="eager" fetchpriority="high">
                    <div class="pje-cars-hero-scrim"></div>

                    {{-- Bottom Row: Bold-Medium 2-Line Headline + Dual Pill CTAs --}}
                    <div class="pje-cars-hero-bottom">
                        <h1 class="pje-cars-headline">
                            <span class="pje-cars-headline-line">Lengkapi Bengkel Anda,</span>
                            <span class="pje-cars-headline-line"><span class="pje-blue-txt">Mulai</span> Dari Sini.</span>
                        </h1>

                        <div class="pje-cars-ctas">
                            <a href="{{ route('products') }}" class="pje-cars-btn-glass">
                                <span>Lihat Katalog</span>
                                <span class="pje-cars-btn-glass-circle">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                                    </svg>
                                </span>
                            </a>

                            <a href="{{ route('contact') }}" class="pje-cars-btn-white">
                                <span>Konsultasi Gratis</span>
                                <span class="pje-cars-btn-white-circle">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif {{-- END section_show_hero --}}

    {{-- ════ PREMIUM CLIENTS BAR (MINIMALIST & ELEGANT SLOW MARQUEE) ════ --}}
    @php
        $resolveClientSrc = function ($c) {
            $logo = ltrim((string) ($c->logo ?? ''), '/');
            if ($logo !== '' && file_exists(public_path('storage/' . $logo))) {
                return asset('storage/' . $logo);
            }
            if ($logo !== '' && file_exists(public_path('images/' . $logo))) {
                return asset('images/' . $logo);
            }
            $slugFile = 'images/clients/' . \Illuminate\Support\Str::slug((string) $c->name) . '.png';
            if (file_exists(public_path($slugFile))) {
                return asset($slugFile);
            }
            return null;
        };

        $dbLogoClients = isset($clients)
            ? $clients->map(function ($c) use ($resolveClientSrc) {
                $src = $resolveClientSrc($c);
                return $src ? [
                    'src'  => $src,
                    'alt'  => $c->auto_alt,
                    'name' => $c->name,
                ] : null;
            })->filter()->values()
            : collect();

        $displayClients = $dbLogoClients->count() >= 18
            ? $dbLogoClients
            : collect(\Database\Seeders\ClientSeeder::clientData())->map(fn($c) => [
                'src'  => asset('images/clients/' . $c['slug'] . '.png'),
                'alt'  => 'Logo ' . $c['name'] . ' customer ' . ($companyName ?? 'Panca Jaya Equipment'),
                'name' => $c['name'],
            ]);
    @endphp
    @if(($settings['section_show_client'] ?? '1') === '1' && $displayClients->count() > 0)
        @php
            $clientSectionBg = \App\Models\Setting::get('page_home_client_bg') ?? '#FFFFFF';
        @endphp
        <section class="cv-clients-section" style="background: {{ $clientSectionBg }};">
            <div class="cv-marquee-container">
                <div class="cv-marquee-track">
                    {{-- Loop twice to create seamless infinite scroll effect --}}
                    @foreach([1, 2] as $loopGroup)
                        @foreach($displayClients as $client)
                            <div class="cv-client-minimal-item">
                                <img src="{{ $client['src'] }}" alt="{{ $client['alt'] }}"
                                    class="cv-client-logo-img" title="{{ $client['name'] }}" loading="lazy">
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
                padding: 2.25rem 0 4.5rem;
                position: relative;
                overflow: hidden;
                font-family: 'Montserrat', sans-serif;
            }
            @media (max-width: 768px) {
                .pje-who-section {
                    padding: 1.35rem 0 3.25rem;
                }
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
            $rawCatalogBtnText = trim($settings['product_cta1_text'] ?? '');
            $catalogBtnText = (!empty($rawCatalogBtnText) && !str_contains(strtolower($rawCatalogBtnText), 'layanan')) ? $rawCatalogBtnText : 'Lihat Semua Produk';

            $catVisuals = [
                'air-compressor-135739' => [
                    'img'  => 'images/prod-compressor.png',
                    'desc' => 'Kompresor udara heavy-duty berkapasitas andal untuk menyuplai tenaga alat pneumatik, tyre changer, dan bengkel otomotif.',
                ],
                'air-conditioning-system-135899' => [
                    'img'  => 'images/prod-ac-recycler.png',
                    'desc' => 'Mesin recovery, recycle, dan flushing sistem AC mobil otomatis serta alat pembersih sistem pendingin kendaraan.',
                ],
                'peralatan-bengkel-553749' => [
                    'img'  => 'images/cat-peralatan-bengkel.png',
                    'desc' => 'Paket peralatan bengkel otomotif komplit, chassis simulator, digital tire inflator, dan alat praktik SMK/BLK.',
                ],
                'peralatan-body-repair-135865' => [
                    'img'  => 'images/cat-body-repair.png',
                    'desc' => 'Mesin spot welding dent puller, infrared paint curing lamp, spray booth oven cat mobil, dan frame straightener.',
                ],
                'peralatan-cuci-mobil-motor-135757' => [
                    'img'  => 'images/cat-car-wash.png',
                    'desc' => 'Single post lift hidrolik model H-beam, high pressure steam cleaner, dan tabung snow wash stainless untuk usaha car wash.',
                ],
                'peralatan-hidrolik-556607' => [
                    'img'  => 'images/cat-hidrolik.png',
                    'desc' => 'Hydraulic press 30 ton, engine crane, engine stand, dongkrak buaya long chassis, dan transmission jack profesional.',
                ],
                'peralatan-oil-grease-pumps-556618' => [
                    'img'  => 'images/cat-oil-grease.png',
                    'desc' => 'ATF exchanger kuras oli transmisi matic, oil suction & drainer 72 liter, serta pompa gemuk/grease pneumatik.',
                ],
                'peralatan-perbaikan-ban-556628' => [
                    'img'  => 'images/cat-perbaikan-ban.png',
                    'desc' => 'Tire bead seater bazoka, bubut disc brake, stempel ban, alat tambal ban elektrik, dan perlengkapan repair ban Maruni.',
                ],
                'peralatan-tune-up-556637' => [
                    'img'  => 'images/cat-tune-up.png',
                    'desc' => 'Alat uji emisi 2/4 gas analyzer, diesel smoke opacity meter, injector cleaner, timing light, dan tools trolley cabinet.',
                ],
                'two-post-lift-556588' => [
                    'img'  => 'images/cat-two-post-lift.png',
                    'desc' => 'Two post lift clear base & base frame kapasitas 4 ton berstandar internasional dari HESHBON dan EAGLE LIFT.',
                ],
                'four-post-lift-556594' => [
                    'img'  => 'images/cat-four-post-lift.png',
                    'desc' => 'Four post lift heavy-duty untuk servis kendaraan, spooring, hingga parkir bertingkat dengan kapasitas hingga 6 ton.',
                ],
                'scissor-lift-556598' => [
                    'img'  => 'images/pje-about-lift.png',
                    'desc' => 'Scissor lift full rise, mid rise, dan mini scissor lift inground/above ground hemat ruang untuk bengkel modern.',
                ],
                'mesin-balancing-wheel-balancer-556657' => [
                    'img'  => 'images/prod-wheel-balancer.png',
                    'desc' => 'Mesin balancing roda komputerisasi dari brand terpercaya HESHBON dan CEMB dengan akurasi tinggi dan pengoperasian mudah.',
                ],
                'mesin-pembuka-ban-tyre-changer-556669' => [
                    'img'  => 'images/prod-tyre-changer.png',
                    'desc' => 'Mesin pembuka dan pasang ban mobil & truk otomatis dengan assist arm presisi untuk mempercepat layanan bengkel ban.',
                ],
                'mesin-spooring-wheel-alignment-556680' => [
                    'img'  => 'images/prod-spooring.png',
                    'desc' => 'Mesin spooring 3D dan 8-sensor wireless untuk penyetelan geometri roda kendaraan penumpang maupun niaga secara cepat.',
                ],
                'pompa-nitrogen-nitrogen-generator-556693' => [
                    'img'  => 'images/prod-nitrogen.png',
                    'desc' => 'Pompa dan generator nitrogen otomatis untuk pengisian ban dengan kemurnian tinggi, menjaga tekanan dan usia pakai ban.',
                ],
            ];

            $dbCats = \App\Models\ServiceCategory::orderBy('id')->get();
            $curatedProducts = [];
            if ($dbCats->count() > 0) {
                foreach ($dbCats as $c) {
                    $vis = $catVisuals[$c->slug] ?? null;
                    $imgRel = $vis['img'] ?? 'images/pje-about-lift.png';
                    $curatedProducts[] = [
                        'title' => $c->name,
                        'desc'  => $vis['desc'] ?? \Illuminate\Support\Str::limit(strip_tags($c->description ?? ''), 125),
                        'img'   => asset($imgRel) . '?v=' . (file_exists(public_path($imgRel)) ? filemtime(public_path($imgRel)) : '1'),
                        'slug'  => $c->slug,
                    ];
                }
            } else {
                foreach ($catVisuals as $slug => $vis) {
                    $curatedProducts[] = [
                        'title' => ucwords(str_replace('-', ' ', preg_replace('/-\d+$/', '', $slug))),
                        'desc'  => $vis['desc'],
                        'img'   => asset($vis['img']) . '?v=' . (file_exists(public_path($vis['img'])) ? filemtime(public_path($vis['img'])) : '1'),
                        'slug'  => $slug,
                    ];
                }
            }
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
                        var wrap = bar.parentElement;
                        var maxScroll = track.scrollWidth - track.clientWidth;
                        if (maxScroll <= 2) {
                            if (wrap) wrap.style.display = 'none';
                            return;
                        }
                        if (wrap) wrap.style.display = '';
                        var ratio = Math.min(1, Math.max(0, track.scrollLeft / maxScroll));
                        bar.style.width = '28%';
                        bar.style.transform = 'translateX(' + (ratio * 257) + '%)';
                    }
                    track.addEventListener('scroll', updateProdProgress, { passive: true });
                    window.addEventListener('resize', updateProdProgress);
                    window.addEventListener('load', updateProdProgress);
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
                .pje-hq-hotspot {
                    position: absolute;
                    width: 96px;
                    height: 44px;
                    transform: translate(-50%, -62%);
                    background: transparent;
                    border: none;
                    cursor: pointer;
                    z-index: 6;
                    padding: 0;
                }
                .pje-hq-card {
                    position: absolute;
                    z-index: 15;
                    width: 272px;
                    background: #FFFFFF;
                    border: 1px solid #E2E8F0;
                    border-radius: 16px;
                    box-shadow: 0 20px 45px rgba(15, 23, 42, 0.16);
                    overflow: hidden;
                    text-align: left;
                    opacity: 0;
                    visibility: hidden;
                    pointer-events: none;
                    transform: translate(-50%, calc(-100% - 14px)) scale(0.96);
                    transition: opacity 0.22s ease, transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.22s ease;
                }
                .pje-hq-card.is-visible {
                    opacity: 1;
                    visibility: visible;
                    pointer-events: auto;
                    transform: translate(-50%, calc(-100% - 18px)) scale(1);
                }
                .pje-hq-card-img {
                    width: 100%;
                    height: 132px;
                    object-fit: cover;
                    display: block;
                }
                .pje-hq-card-body {
                    padding: 0.85rem 0.95rem 0.95rem;
                }
                .pje-hq-card-title {
                    margin: 0 0 0.28rem;
                    font-size: 0.84rem;
                    font-weight: 700;
                    color: #0F172A;
                    line-height: 1.3;
                }
                .pje-hq-rating {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.35rem;
                    margin: 0 0 0.45rem;
                    padding: 0.2rem 0.5rem;
                    border-radius: 999px;
                    background: #F8FAFC;
                    border: 1px solid #E2E8F0;
                    line-height: 1;
                }
                .pje-hq-rating-score {
                    font-size: 0.72rem;
                    font-weight: 700;
                    color: #0F172A;
                }
                .pje-hq-rating-stars {
                    display: inline-flex;
                    align-items: center;
                    gap: 1.5px;
                }
                .pje-hq-rating-label {
                    font-size: 0.66rem;
                    font-weight: 500;
                    color: #64748B;
                }
                .pje-hq-card-addr {
                    margin: 0 0 0.65rem;
                    font-size: 0.72rem;
                    color: #64748B;
                    line-height: 1.48;
                }
                .pje-hq-maps-btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.35rem;
                    padding: 0.34rem 0.72rem;
                    border-radius: 8px;
                    border: 1px solid #E2E8F0;
                    background: #F8FAFC;
                    color: #0F172A;
                    font-size: 0.72rem;
                    font-weight: 600;
                    text-decoration: none;
                    transition: all 0.2s ease;
                }
                .pje-hq-maps-btn:hover {
                    border-color: #0084FF;
                    background: #EFF6FF;
                    color: #0084FF;
                }
                .pje-hq-close {
                    display: none;
                    position: absolute;
                    top: 8px;
                    right: 8px;
                    width: 26px;
                    height: 26px;
                    border-radius: 50%;
                    border: none;
                    background: rgba(15, 23, 42, 0.68);
                    color: #FFFFFF;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                }
                @media (max-width: 640px) {
                    .pje-hq-card {
                        left: 50% !important;
                        top: auto !important;
                        bottom: 0.5rem;
                        width: min(292px, calc(100% - 1.5rem));
                        transform: translate(-50%, 8px) scale(0.96);
                    }
                    .pje-hq-card.is-visible {
                        transform: translate(-50%, 0) scale(1);
                    }
                    .pje-hq-card-img {
                        height: 118px;
                    }
                    .pje-hq-close {
                        display: inline-flex;
                    }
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

                {{-- Transparent Interactive Dot-Matrix Coverage Map (Blue Dots, Cursor-Reactive) --}}
                <div class="pje-cov-map-frame" id="pjeCovMapFrame" data-aos="fade-up" style="margin-top: 1.5rem;">
                    <canvas id="mseIndonesiaMap" style="width: 100%; height: auto; display: block; max-width: 100%; background: transparent; cursor: crosshair;"></canvas>

                    <button type="button" id="pjeHqHotspot" class="pje-hq-hotspot" aria-label="Lihat Kantor Panca Jaya Equipment Surabaya"></button>

                    <div id="pjeHqCard" class="pje-hq-card" role="dialog" aria-label="Kantor Panca Jaya Equipment">
                        <button type="button" id="pjeHqCloseBtn" class="pje-hq-close" aria-label="Tutup">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path d="M18 6L6 18M6 6l12 12"/>
                            </svg>
                        </button>
                        <img src="{{ asset('images/pje-office-hq.jpg') }}" alt="Kantor Panca Jaya Equipment Surabaya" class="pje-hq-card-img" loading="lazy">
                        <div class="pje-hq-card-body">
                            <h4 class="pje-hq-card-title">Kantor Panca Jaya Equipment</h4>
                            <div class="pje-hq-rating" aria-label="Rating Google 4.6 dari 5">
                                <svg width="12" height="12" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                                </svg>
                                <span class="pje-hq-rating-score">4.6</span>
                                <span class="pje-hq-rating-stars" aria-hidden="true">
                                    @for ($i = 0; $i < 4; $i++)
                                        <svg width="11" height="11" viewBox="0 0 20 20" fill="#F59E0B"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.17c.969 0 1.371 1.24.588 1.81l-3.374 2.452a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.374-2.451a1 1 0 00-1.175 0l-3.374 2.451c-.784.57-1.838-.196-1.539-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.17a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                    @endfor
                                    <svg width="11" height="11" viewBox="0 0 20 20">
                                        <defs>
                                            <linearGradient id="pjeStar46">
                                                <stop offset="60%" stop-color="#F59E0B"/>
                                                <stop offset="60%" stop-color="#E2E8F0"/>
                                            </linearGradient>
                                        </defs>
                                        <path fill="url(#pjeStar46)" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.17c.969 0 1.371 1.24.588 1.81l-3.374 2.452a1 1 0 00-.364 1.118l1.287 3.966c.3.922-.755 1.688-1.54 1.118l-3.374-2.451a1 1 0 00-1.175 0l-3.374 2.451c-.784.57-1.838-.196-1.539-1.118l1.287-3.966a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.17a1 1 0 00.95-.69l1.286-3.967z"/>
                                    </svg>
                                </span>
                                <span class="pje-hq-rating-label">Google</span>
                            </div>
                            <p class="pje-hq-card-addr">
                                {{ $settings['address'] ?? 'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah, Kel. Ketabang, Kec. Genteng, Surabaya 60272, Jawa Timur' }}
                            </p>
                            <a href="https://maps.google.com/maps?ll=-7.255963,112.749588&z=17&t=m&hl=id&gl=US&mapclient=embed&q=7%C2%B015%2721.5%22S%20112%C2%B044%2758.5%22E%20-7.255963%2C%20112.749588@-7.255962599999999,112.7495876"
                               target="_blank" rel="noopener noreferrer" class="pje-hq-maps-btn">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <circle cx="12" cy="11" r="3" />
                                </svg>
                                Buka via Maps &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Interactive Dot-Matrix Southeast Asia Coverage Map JS --}}
        <script>
        (function() {
            var canvas = document.getElementById('mseIndonesiaMap');
            if (!canvas) return;
            var dpr = Math.min(window.devicePixelRatio || 1, 2);
            var W = 1200, H = 540;
            canvas.width = W * dpr;
            canvas.height = H * dpr;
            canvas.style.width = '100%';
            canvas.style.height = 'auto';
            var ctx = canvas.getContext('2d');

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

            var landDots = [];
            var seaCanvas = null;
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
            ].map(function(c) {
                var p = project(c.lon, c.lat);
                c.cx = p[0];
                c.cy = p[1];
                return c;
            });

            var pointer = { x: -9999, y: -9999, vx: 0, vy: 0, active: false };
            var rafId = null;

            function drawFrame() {
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                ctx.clearRect(0, 0, W, H);

                // 1. Blit pre-rendered static sea dots in 1 call (~0.1ms)
                if (seaCanvas) {
                    ctx.drawImage(seaCanvas, 0, 0, W, H);
                }

                var radius = 120;
                var radiusSq = radius * radius;
                var stillMoving = pointer.active;

                // Subtle soft radial halo under cursor
                if (pointer.active) {
                    var grad = ctx.createRadialGradient(pointer.x, pointer.y, 4, pointer.x, pointer.y, radius);
                    grad.addColorStop(0, 'rgba(0, 132, 255, 0.12)');
                    grad.addColorStop(1, 'rgba(0, 132, 255, 0)');
                    ctx.fillStyle = grad;
                    ctx.beginPath();
                    ctx.arc(pointer.x, pointer.y, radius, 0, Math.PI * 2);
                    ctx.fill();
                }

                // 2. Batch all resting land dots into ONE single path, and collect ~150 active dots
                var activeDots = [];
                ctx.beginPath();

                for (var i = 0; i < landDots.length; i++) {
                    var d = landDots[i];
                    var dx = pointer.x - d.ox;
                    var dy = pointer.y - d.oy;
                    var distSq = pointer.active ? (dx * dx + dy * dy) : 99999999;

                    if (distSq < radiusSq) {
                        var dist = Math.sqrt(distSq);
                        var norm = 1 - (dist / radius);
                        var ease = norm * norm;
                        var invDist = dist > 0.001 ? (1 / dist) : 0;

                        var targetX = d.ox + dx * invDist * (10 * ease) + (pointer.vx * 0.18 * ease);
                        var targetY = d.oy + dy * invDist * (10 * ease) - (9 * ease) + (pointer.vy * 0.18 * ease);
                        var targetR = 1.9 + (2.2 * ease);
                        var targetA = Math.min(1, 0.55 + (0.43 * ease));

                        d.x += (targetX - d.x) * 0.24;
                        d.y += (targetY - d.y) * 0.24;
                        d.r += (targetR - d.r) * 0.24;
                        d.a += (targetA - d.a) * 0.24;
                        d.dirty = true;
                        stillMoving = true;
                        activeDots.push(d);
                    } else if (d.dirty) {
                        d.x += (d.ox - d.x) * 0.22;
                        d.y += (d.oy - d.y) * 0.22;
                        d.r += (1.9 - d.r) * 0.22;
                        d.a += (0.55 - d.a) * 0.22;

                        if (Math.abs(d.ox - d.x) < 0.08 && Math.abs(d.oy - d.y) < 0.08 && Math.abs(1.9 - d.r) < 0.04) {
                            d.x = d.ox;
                            d.y = d.oy;
                            d.r = 1.9;
                            d.a = 0.55;
                            d.dirty = false;
                            ctx.moveTo(d.ox + 1.9, d.oy);
                            ctx.arc(d.ox, d.oy, 1.9, 0, Math.PI * 2);
                        } else {
                            stillMoving = true;
                            activeDots.push(d);
                        }
                    } else {
                        ctx.moveTo(d.ox + 1.9, d.oy);
                        ctx.arc(d.ox, d.oy, 1.9, 0, Math.PI * 2);
                    }
                }

                ctx.fillStyle = 'rgba(0, 132, 255, 0.55)';
                ctx.fill();

                // 3. Draw only the ~150 active/elevated dots
                for (var k = 0; k < activeDots.length; k++) {
                    var ad = activeDots[k];
                    ctx.beginPath();
                    ctx.arc(ad.x, ad.y, ad.r, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(0, 132, 255, ' + ad.a.toFixed(2) + ')';
                    ctx.fill();
                }

                // Decay pointer velocity
                pointer.vx *= 0.85;
                pointer.vy *= 0.85;

                // City Hub Pins (also gently pop when cursor is near)
                for (var j = 0; j < cities.length; j++) {
                    var c = cities[j];
                    var cx = c.cx, cy = c.cy;
                    if (cx < 0 || cx > W || cy < 0 || cy > H) continue;

                    var popScale = 1;
                    var popLift = 0;
                    if (pointer.active) {
                        var cdx = pointer.x - cx;
                        var cdy = pointer.y - cy;
                        var cdist = Math.sqrt(cdx * cdx + cdy * cdy);
                        if (cdist < 90) {
                            var ce = 1 - (cdist / 90);
                            popScale = 1 + 0.28 * ce;
                            popLift = 5 * ce;
                        }
                    }

                    var py = cy - popLift;

                    if (c.hq) {
                        ctx.beginPath();
                        ctx.arc(cx, py, 8 * popScale, 0, Math.PI * 2);
                        ctx.strokeStyle = '#0084ff';
                        ctx.lineWidth = 2;
                        ctx.stroke();

                        ctx.beginPath();
                        ctx.arc(cx, py, 3.5 * popScale, 0, Math.PI * 2);
                        ctx.fillStyle = '#0084ff';
                        ctx.fill();

                        ctx.font = "bold 10px 'Montserrat', sans-serif";
                        var txt = c.name;
                        var tw = ctx.measureText(txt).width;
                        ctx.fillStyle = '#0084ff';
                        ctx.fillRect(cx - tw/2 - 6, py - 24, tw + 12, 16);
                        ctx.fillStyle = '#FFFFFF';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(txt, cx, py - 16);
                    } else {
                        ctx.beginPath();
                        ctx.arc(cx, py, 4 * popScale, 0, Math.PI * 2);
                        ctx.strokeStyle = 'rgba(0, 132, 255, 0.72)';
                        ctx.lineWidth = 1.25;
                        ctx.stroke();

                        ctx.beginPath();
                        ctx.arc(cx, py, 2 * popScale, 0, Math.PI * 2);
                        ctx.fillStyle = '#0084ff';
                        ctx.fill();

                        ctx.font = (popScale > 1.08 ? "700 10px" : "600 9px") + " 'Montserrat', sans-serif";
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'bottom';
                        ctx.strokeStyle = '#FFFFFF';
                        ctx.lineWidth = 3;
                        ctx.strokeText(c.name, cx, py - 7);
                        ctx.fillStyle = popScale > 1.08 ? '#0084ff' : '#0F172A';
                        ctx.fillText(c.name, cx, py - 7);
                    }
                }

                if (stillMoving) {
                    rafId = requestAnimationFrame(drawFrame);
                } else {
                    rafId = null;
                }
            }

            function scheduleDraw() {
                if (!rafId) {
                    rafId = requestAnimationFrame(drawFrame);
                }
            }

            function updatePointer(clientX, clientY) {
                var rect = canvas.getBoundingClientRect();
                if (!rect.width || !rect.height) return;
                var nx = (clientX - rect.left) * (W / rect.width);
                var ny = (clientY - rect.top) * (H / rect.height);
                if (pointer.active) {
                    pointer.vx = nx - pointer.x;
                    pointer.vy = ny - pointer.y;
                }
                pointer.x = nx;
                pointer.y = ny;
                pointer.active = true;
                scheduleDraw();
            }

            canvas.addEventListener('mousemove', function(e) {
                updatePointer(e.clientX, e.clientY);
            });
            canvas.addEventListener('mouseleave', function() {
                pointer.active = false;
                scheduleDraw();
            });
            canvas.addEventListener('touchmove', function(e) {
                if (e.touches && e.touches[0]) {
                    updatePointer(e.touches[0].clientX, e.touches[0].clientY);
                }
            }, { passive: true });
            canvas.addEventListener('touchend', function() {
                pointer.active = false;
                scheduleDraw();
            });

            // Surabaya HQ Hover / Tap Popover Card
            (function initHqPopover() {
                var hqCity = cities.find(function(c) { return c.hq; });
                var hotspot = document.getElementById('pjeHqHotspot');
                var card = document.getElementById('pjeHqCard');
                var closeBtn = document.getElementById('pjeHqCloseBtn');
                var frame = document.getElementById('pjeCovMapFrame');
                if (!hqCity || !hotspot || !card || !frame) return;

                var leftPct = (hqCity.cx / W) * 100;
                var topPct = (hqCity.cy / H) * 100;
                hotspot.style.left = leftPct + '%';
                hotspot.style.top = topPct + '%';
                card.style.left = leftPct + '%';
                card.style.top = topPct + '%';

                var hideTimer = null;
                function showCard() {
                    clearTimeout(hideTimer);
                    card.classList.add('is-visible');
                }
                function scheduleHide() {
                    clearTimeout(hideTimer);
                    hideTimer = setTimeout(function() {
                        card.classList.remove('is-visible');
                    }, 180);
                }

                hotspot.addEventListener('mouseenter', showCard);
                hotspot.addEventListener('mouseleave', scheduleHide);
                card.addEventListener('mouseenter', showCard);
                card.addEventListener('mouseleave', scheduleHide);

                hotspot.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (card.classList.contains('is-visible')) card.classList.remove('is-visible');
                    else showCard();
                });
                if (closeBtn) {
                    closeBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        card.classList.remove('is-visible');
                    });
                }
                document.addEventListener('click', function(e) {
                    if (!frame.contains(e.target)) {
                        card.classList.remove('is-visible');
                    }
                });
            })();

            fetch('{{ asset("data/seaGeo.json") }}')
                .then(function(r) {
                    if (!r.ok) throw new Error('Network error');
                    return r.json();
                })
                .then(function(geo) {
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

                    var imgData = octx.getImageData(0, 0, W, H).data;
                    var step = 6;

                    seaCanvas = document.createElement('canvas');
                    seaCanvas.width = W;
                    seaCanvas.height = H;
                    var sctx = seaCanvas.getContext('2d');
                    sctx.beginPath();

                    for (var y = 0; y < H; y += step) {
                        for (var x = 0; x < W; x += step) {
                            var idx = (y * W + x) * 4;
                            var isLand = imgData[idx] > 120;
                            if (isLand) {
                                landDots.push({
                                    ox: x, oy: y,
                                    x: x, y: y,
                                    r: 1.9, a: 0.55,
                                    dirty: false
                                });
                            } else {
                                sctx.moveTo(x + 0.8, y);
                                sctx.arc(x, y, 0.8, 0, Math.PI * 2);
                            }
                        }
                    }

                    sctx.fillStyle = 'rgba(0, 132, 255, 0.08)';
                    sctx.fill();

                    drawFrame();
                })
                .catch(function() {
                    var fallbackImg = new Image();
                    fallbackImg.onload = function() {
                        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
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

    {{-- ════ ARTICLES (100% IDENTICAL STYLE TO PRODUK SECTION) ════ --}}
    @if($articles->count())
        <section class="pje-art-section" id="artikel">
            <style>
                .pje-art-section {
                    background: #FFFFFF !important;
                    padding: 4.5rem 0 4rem;
                    position: relative;
                    overflow: hidden;
                    border-top: 1px solid #EEF2F6;
                    font-family: 'Montserrat', sans-serif;
                }
                .pje-art-split {
                    max-width: 1360px;
                    margin: 0 auto;
                    padding: 0 0 0 1.5rem;
                    display: grid;
                    grid-template-columns: 400px minmax(0, 1fr);
                    gap: 2.25rem;
                    align-items: center;
                }
                .pje-art-left {
                    position: relative;
                    display: flex;
                    align-items: center;
                    justify-content: flex-start;
                }
                .pje-art-left-copy {
                    position: relative;
                    z-index: 2;
                    text-align: left;
                    padding: 0.5rem 1rem 0.5rem 0;
                    max-width: 390px;
                }
                .pje-art-watermark {
                    font-size: clamp(3rem, 5.2vw, 4.75rem);
                    font-weight: 700;
                    letter-spacing: -0.04em;
                    line-height: 0.94;
                    margin: 0 0 0.65rem;
                    color: #0F172A !important;
                    -webkit-mask-image: linear-gradient(to bottom, rgba(15, 23, 42, 1) 45%, rgba(15, 23, 42, 0.35) 100%);
                    mask-image: linear-gradient(to bottom, rgba(15, 23, 42, 1) 45%, rgba(15, 23, 42, 0.35) 100%);
                }
                .pje-art-subhead {
                    font-size: 1.05rem;
                    font-weight: 700;
                    color: #0F172A;
                    margin: 0 0 0.75rem;
                }
                .pje-art-subdesc {
                    font-size: 0.85rem;
                    line-height: 1.65;
                    color: #64748B;
                    margin: 0;
                }
                .pje-art-right {
                    min-width: 0;
                    display: flex;
                    flex-direction: column;
                }
                .pje-art-top-bar {
                    display: flex;
                    justify-content: flex-end;
                    padding-right: 2rem;
                    margin-bottom: 1rem;
                }
                .pje-art-all-link {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.45rem;
                    font-size: 0.85rem;
                    font-weight: 600;
                    color: #0084ff;
                    text-decoration: none;
                    transition: opacity 0.2s ease, transform 0.2s ease;
                }
                .pje-art-all-link:hover {
                    opacity: 0.85;
                    transform: translateX(3px);
                    color: #0084ff;
                }
                .pje-art-track {
                    display: flex;
                    gap: 1.25rem;
                    overflow-x: auto;
                    scroll-snap-type: x mandatory;
                    scroll-behavior: smooth;
                    -webkit-overflow-scrolling: touch;
                    scrollbar-width: none;
                    padding: 0.25rem 2rem 1.25rem 0.25rem;
                }
                .pje-art-track::-webkit-scrollbar {
                    display: none;
                }
                .pje-art-card {
                    flex: 0 0 285px;
                    min-width: 285px;
                    min-height: 390px;
                    scroll-snap-align: start;
                    position: relative;
                    background: #F8FAFC;
                    border: 1px solid #E2E8F0;
                    border-radius: 16px;
                    padding: 1.5rem 1.35rem 1.25rem;
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                    text-decoration: none !important;
                    overflow: hidden;
                    box-shadow: 0 10px 26px rgba(15, 23, 42, 0.05);
                    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
                }
                .pje-art-card:hover {
                    transform: translateY(-5px);
                    border-color: rgba(0, 132, 255, 0.35);
                    box-shadow: 0 18px 36px rgba(0, 132, 255, 0.12);
                }
                .pje-art-card-top {
                    position: relative;
                    z-index: 3;
                }
                .pje-art-card-arrow {
                    position: absolute;
                    top: 0;
                    right: 0;
                    color: #CBD5E1;
                    transition: color 0.25s ease, transform 0.25s ease;
                }
                .pje-art-card:hover .pje-art-card-arrow {
                    color: #0084ff;
                    transform: translate(2px, -2px);
                }
                .pje-art-title {
                    font-size: 1rem;
                    font-weight: 700;
                    color: #0F172A;
                    line-height: 1.38;
                    margin: 0 1.4rem 0.55rem 0;
                    display: -webkit-box;
                    -webkit-line-clamp: 2;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                }
                .pje-art-desc {
                    font-size: 0.8rem;
                    line-height: 1.55;
                    color: #475569;
                    margin: 0;
                    display: -webkit-box;
                    -webkit-line-clamp: 3;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                }
                .pje-art-visual {
                    position: relative;
                    height: 165px;
                    margin-top: 1rem;
                    border-radius: 12px;
                    overflow: hidden;
                    background: linear-gradient(135deg, #EAF4FF 0%, #DBEAFE 100%);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #0084ff;
                }
                .pje-art-visual img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    display: block;
                    transition: transform 0.35s ease;
                }
                .pje-art-card:hover .pje-art-visual img {
                    transform: scale(1.04);
                }
                .pje-art-meta {
                    margin-top: 0.75rem;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 0.5rem;
                    font-size: 0.72rem;
                    font-weight: 600;
                    color: #64748B;
                }
                .pje-art-progress-wrap {
                    margin-right: 2rem;
                    height: 2px;
                    background: #E2E8F0;
                    margin-top: 0.5rem;
                    position: relative;
                    overflow: hidden;
                    border-radius: 99px;
                }
                .pje-art-progress-bar {
                    width: 28%;
                    height: 100%;
                    background: #0084ff;
                    border-radius: 99px;
                    transform: translateX(0%);
                    transition: transform 0.15s ease-out;
                }

                @media (max-width: 1024px) {
                    .pje-art-split {
                        grid-template-columns: 1fr;
                        padding: 0 1.25rem;
                        gap: 1.75rem;
                    }
                    .pje-art-left {
                        justify-content: flex-start;
                    }
                    .pje-art-top-bar {
                        padding-right: 0;
                    }
                    .pje-art-track {
                        padding-right: 0.25rem;
                    }
                    .pje-art-progress-wrap {
                        margin-right: 0;
                    }
                }
                @media (max-width: 640px) {
                    .pje-art-section {
                        padding: 3.5rem 0 3.25rem;
                    }
                    .pje-art-left-copy {
                        padding: 0;
                    }
                    .pje-art-watermark {
                        font-size: 2.75rem;
                    }
                    .pje-art-card {
                        flex: 0 0 78vw;
                        min-width: 78vw;
                        min-height: 360px;
                    }
                }
            </style>

            <div class="pje-art-split">
                {{-- Left Column --}}
                <div class="pje-art-left" data-aos="fade-right">
                    <div class="pje-art-left-copy">
                        <h2 class="pje-art-watermark" aria-label="Artikel">Artikel</h2>
                        <p class="pje-art-subhead">Artikel &amp; Insight Bengkel</p>
                        <p class="pje-art-subdesc">
                            Panduan teknis pemilihan peralatan bengkel otomotif, tips perawatan unit, serta strategi efisiensi operasional bengkel modern di Indonesia.
                        </p>
                    </div>
                </div>

                {{-- Right Column --}}
                <div class="pje-art-right" data-aos="fade-left">
                    <div class="pje-art-top-bar">
                        <a href="{{ route('articles') }}" class="pje-art-all-link">
                            Semua Artikel
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                    <div class="pje-art-track" id="pjeArtTrack">
                        @foreach($articles as $article)
                            <a href="{{ route('articles.show', $article->slug) }}" class="pje-art-card">
                                <div class="pje-art-card-top">
                                    <span class="pje-art-card-arrow" aria-hidden="true">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
                                    </span>
                                    <h3 class="pje-art-title">{{ $article->title }}</h3>
                                    <p class="pje-art-desc">{{ Str::words(strip_tags($article->excerpt ?? $article->content), 16, '...') }}</p>
                                </div>

                                <div>
                                    <div class="pje-art-visual">
                                        @if($article->image)
                                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->alt_text }}" width="400" height="225" loading="lazy">
                                        @else
                                            <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                                <polyline points="14 2 14 8 20 8"/>
                                                <line x1="16" y1="13" x2="8" y2="13"/>
                                                <line x1="16" y1="17" x2="8" y2="17"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="pje-art-meta">
                                        <span>{{ $article->formatted_date }}</span>
                                        <span>{{ $article->read_time }} min baca</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="pje-art-progress-wrap" aria-hidden="true">
                        <div class="pje-art-progress-bar" id="pjeArtProgress"></div>
                    </div>
                </div>
            </div>

            <script>
                (function() {
                    var track = document.getElementById('pjeArtTrack');
                    var bar   = document.getElementById('pjeArtProgress');
                    if (!track || !bar) return;
                    function updateArtProgress() {
                        var wrap = bar.parentElement;
                        var maxScroll = track.scrollWidth - track.clientWidth;
                        if (maxScroll <= 2) {
                            if (wrap) wrap.style.display = 'none';
                            return;
                        }
                        if (wrap) wrap.style.display = '';
                        var ratio = Math.min(1, Math.max(0, track.scrollLeft / maxScroll));
                        bar.style.width = '28%';
                        bar.style.transform = 'translateX(' + (ratio * 257) + '%)';
                    }
                    track.addEventListener('scroll', updateArtProgress, { passive: true });
                    window.addEventListener('resize', updateArtProgress);
                    window.addEventListener('load', updateArtProgress);
                    updateArtProgress();
                })();
            </script>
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
                        <details class="pje-faq-card">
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var faqCards = document.querySelectorAll('.pje-faq-card');
            faqCards.forEach(function (card) {
                card.addEventListener('toggle', function () {
                    if (card.open) {
                        faqCards.forEach(function (other) {
                            if (other !== card && other.open) {
                                other.removeAttribute('open');
                            }
                        });
                    }
                });
            });
        });
    </script>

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