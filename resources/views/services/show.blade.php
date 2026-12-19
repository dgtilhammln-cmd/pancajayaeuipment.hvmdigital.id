@extends('layouts.app')
@section('content')

    <link rel="preload" as="style" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}"></noscript>

    <style>
        /* ── RESET ── */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            overflow-x: hidden;
            max-width: 100%;
        }

        .sh-hero,
        .sh-layout,
        .sh-adv-section,
        .sh-app-section,
        .sh-coverage-section,
        .sh-related {
            overflow-x: hidden;
        }

        /* ── TOKENS ── */
        :root {
            --bg: #ffffff;
            --surface: #F8FAFC;
            --bg-gray: #EAEBED;
            --border: #E2E8F0;
            --text: #0F172A;
            --muted: #64748B;
            --accent: #0F172A;
            --accent2: #1E293B;
            --font: 'Montserrat', sans-serif;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            font-weight: 400;
            line-height: 1.6;
        }

        /* ── HERO ── */
        .sh-hero {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 9rem 1.5rem 5rem;
            position: relative;
            overflow: hidden;
        }

        .sh-hero::before {
            content: '';
            position: absolute;
            top: -150px;
            right: -100px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(14, 165, 233, .06) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .sh-hero::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -100px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(14, 165, 233, .04) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .sh-hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .sh-breadcrumb {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: .5rem;
            font-size: .75rem;
            font-weight: 500;
            color: var(--muted);
            margin-bottom: 2.5rem;
        }

        .sh-breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
        }

        .sh-breadcrumb a:hover {
            color: var(--accent);
        }

        .sh-breadcrumb-sep {
            opacity: .45;
            font-size: .65rem;
        }

        .sh-breadcrumb-current {
            color: var(--text);
            font-weight: 700;
        }

        /* label */
        .sh-label {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 1.25rem;
        }

        .sh-label::before {
            content: '';
            display: block;
            width: 5px;
            height: 5px;
            background: #0F172A;
            border-radius: 50%;
        }

        .sh-h1 {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 400;
            color: var(--text);
            line-height: 1.15;
            letter-spacing: -.03em;
            margin-bottom: 1.5rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .sh-short-desc {
            font-size: 1rem;
            color: var(--muted);
            line-height: 1.7;
            max-width: 650px;
            margin: 0 auto;
        }

        .sh-layout {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 1.5rem 6rem;
            display: block;
            overflow-x: hidden;
            width: 100%;
            box-sizing: border-box;
        }

        @media (max-width: 860px) {
            .sh-layout {
                padding: 2rem 1.25rem 3.5rem;
            }
        }

        @media (max-width: 480px) {
            .sh-layout {
                padding: 1.25rem 0.875rem 3rem;
            }
        }

        /* ── HERO TOP GRID (Gallery + Konsultasi Gratis Sejajar Sama Tinggi) ── */
        .sh-top-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 2rem;
            align-items: stretch;
            max-width: 960px;
            margin: 0 auto 3.5rem;
            width: 100%;
            box-sizing: border-box;
        }

        @media (max-width: 860px) {
            .sh-top-grid {
                grid-template-columns: 1fr;
                gap: 1.75rem;
                max-width: 480px;
                margin-left: auto;
                margin-right: auto;
                margin-bottom: 2.5rem;
            }
        }

        /* ── GALLERY SLIDER 1:1 GEOMETRIC INDUSTRIAL ── */
        .sh-gallery-box {
            display: flex;
            flex-direction: column;
            width: 100%;
            min-width: 0;
            height: 100%;
        }

        .sh-gallery {
            margin-bottom: 0;
            width: 100%;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sh-swiper-main {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            aspect-ratio: 1 / 1 !important;
            border-radius: 0 !important;
            overflow: hidden;
            background: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            margin-bottom: .75rem;
            position: relative;
            box-sizing: border-box;
        }

        @media (max-width:640px) {
            .sh-gallery {
                margin-left: 0;
                margin-right: 0;
                overflow: hidden;
            }

            .sh-swiper-thumbs .swiper-slide {
                width: 54px !important;
                height: 54px !important;
                border-radius: 0 !important;
            }
        }

        .sh-swiper-main .swiper-slide {
            width: 100%;
            height: 100%;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            background: #F8FAFC;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sh-swiper-main .swiper-slide img {
            width: 100%;
            height: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            object-position: center;
            display: block;
            border-radius: 0 !important;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        /* Nav arrows industrial */
        .sh-swiper-main .swiper-button-next,
        .sh-swiper-main .swiper-button-prev {
            width: 38px !important;
            height: 38px !important;
            background: rgba(15, 23, 42, 0.75) !important;
            border-radius: 0 !important;
            color: #ffffff !important;
            box-shadow: 2px 2px 0px rgba(0, 0, 0, 0.1);
            border: 1px solid #E2E8F0;
            transition: all 0.2s;
        }

        .sh-swiper-main .swiper-button-next:hover,
        .sh-swiper-main .swiper-button-prev:hover {
            background: #DC2626 !important;
            border-color: #DC2626;
        }

        .sh-swiper-main .swiper-button-next::after,
        .sh-swiper-main .swiper-button-prev::after {
            font-size: 13px !important;
            font-weight: 900;
        }

        /* Thumb strip */
        .sh-swiper-thumbs {
            width: 100%;
            flex-shrink: 0;
        }

        .sh-swiper-thumbs .swiper-wrapper {
            gap: 8px;
        }

        .sh-swiper-thumbs .swiper-slide {
            width: 72px !important;
            height: 72px !important;
            aspect-ratio: 1 / 1;
            border-radius: 0 !important;
            overflow: hidden;
            cursor: pointer;
            border: 1.5px solid #E2E8F0;
            opacity: .6;
            flex-shrink: 0;
            transition: all .2s;
        }

        .sh-swiper-thumbs .swiper-slide img {
            width: 100%;
            height: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            display: block;
            border-radius: 0 !important;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        .sh-swiper-thumbs .swiper-slide-thumb-active {
            opacity: 1;
            border-color: #DC2626 !important;
        }

        /* ── ARTICLE CONTENT ── */
        .sh-content {
            color: var(--muted);
            font-size: .9375rem;
            line-height: 1.85;
            font-weight: 400;
        }

        .sh-content h1,
        .sh-content h2,
        .sh-content h3,
        .sh-content h4 {
            color: var(--text);
            font-weight: 600;
            line-height: 1.3;
            margin: 2rem 0 .875rem;
            letter-spacing: -.015em;
        }

        .sh-content h2 {
            font-size: 1.4rem;
        }

        .sh-content h3 {
            font-size: 1.15rem;
        }

        .sh-content p {
            margin-bottom: 1.1rem;
        }

        .sh-content ul,
        .sh-content ol {
            margin: .875rem 0 1.1rem 1.4rem;
        }

        .sh-content li {
            margin-bottom: .4rem;
        }

        .sh-content strong {
            color: var(--text);
            font-weight: 600;
        }

        .sh-content img {
            max-width: 100%;
            height: auto;
            border-radius: 0;
            margin: 1.5rem 0;
        }

        .sh-content table {
            max-width: 100%;
            display: block;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .sh-content iframe {
            max-width: 100% !important;
        }

        /* ── SIDEBAR INDUSTRIAL GEOMETRIC (Sama Tinggi dengan Card Galeri) ── */
        .sh-sidebar-box {
            display: flex;
            flex-direction: column;
            width: 100%;
            min-width: 0;
            height: 100%;
        }

        .sh-sidebar-card {
            background: #ffffff;
            border: 1.5px solid #E2E8F0;
            border-top: 4px solid #DC2626;
            border-radius: 0 !important;
            padding: 2rem 1.75rem;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-sizing: border-box;
            height: 100% !important;
            width: 100%;
        }

        @media (max-width: 860px) {
            .sh-sidebar-card {
                height: auto !important;
                padding: 1.5rem 1.25rem !important;
            }
        }

        @media (max-width: 480px) {
            .sh-sidebar-card {
                padding: 1.25rem 1rem !important;
            }
        }

        .sh-sidebar-badge {
            display: inline-flex;
            align-items: center;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: #ffffff;
            background: #0F172A;
            border-radius: 0 !important;
            padding: 5px 12px;
            margin-bottom: 1.25rem;
            border-left: 3px solid #DC2626;
            width: fit-content;
        }

        .sh-sidebar-badge::before {
            display: none !important;
        }

        .sh-sidebar-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.3;
            margin-bottom: .75rem;
            letter-spacing: -.02em;
            word-break: break-word;
        }

        @media (max-width: 480px) {
            .sh-sidebar-title {
                font-size: 1.15rem;
            }
        }

        .sh-sidebar-desc {
            font-size: .875rem;
            color: #64748B;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 1.25rem;
        }

        .sh-info-row {
            display: flex;
            align-items: flex-start;
            gap: .85rem;
            padding: .65rem 0;
            font-size: .875rem;
            font-weight: 600;
            color: #1E293B;
            border-bottom: 1px dashed #E2E8F0;
        }

        @media (max-width: 480px) {
            .sh-info-row {
                font-size: .8125rem;
                gap: .65rem;
                padding: .5rem 0;
            }
        }

        .sh-info-row:last-of-type {
            border-bottom: none;
        }

        .sh-info-icon {
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #FEF2F2;
            border: 1px solid #FCA5A5;
            border-radius: 0 !important;
            color: #DC2626;
        }

        .sh-img-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 10;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #0F172A;
            color: #fff;
            font-size: .8rem;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 0 !important;
            border-left: 3px solid #DC2626;
            letter-spacing: .01em;
            pointer-events: none;
        }

        .sh-img-badge .star {
            color: #F59E0B;
            font-size: .95rem;
        }

        .sh-btn-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .65rem;
            background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%) !important;
            color: #fff !important;
            font-size: .95rem;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            padding: 1rem 1.5rem;
            border-radius: 0 !important;
            border: 1px solid #991B1B;
            cursor: pointer;
            text-decoration: none !important;
            transition: all .25s ease;
            box-shadow: 0 4px 14px rgba(220, 38, 38, .35);
            width: 100%;
            margin-top: 1.5rem;
            margin-bottom: .625rem;
            box-sizing: border-box;
        }

        .sh-btn-primary:hover {
            background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(220, 38, 38, .45);
        }

        .sh-btn-outline {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            background: #ffffff;
            color: #0F172A !important;
            font-size: .875rem;
            font-weight: 700;
            letter-spacing: .03em;
            padding: .85rem 1.5rem;
            border-radius: 0 !important;
            border: 1.5px solid #0F172A;
            cursor: pointer;
            text-decoration: none !important;
            transition: all .25s ease;
            width: 100%;
            margin-top: .625rem;
            box-sizing: border-box;
        }

        .sh-btn-outline:hover {
            border-color: #DC2626;
            color: #DC2626 !important;
            background: #FEF2F2;
        }

        .sh-btn-shopee {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            background: linear-gradient(135deg, #EE4D2D 0%, #FF6633 100%);
            color: #ffffff !important;
            font-size: .9rem;
            font-weight: 700;
            padding: .85rem 1.5rem;
            border-radius: 0 !important;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: all .25s ease;
            box-shadow: 0 4px 12px rgba(238, 77, 45, .25);
            width: 100%;
            margin-top: .625rem;
            box-sizing: border-box;
        }

        .sh-btn-shopee:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(238, 77, 45, .35);
        }

        .sh-btn-tokopedia {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            background: linear-gradient(135deg, #03AC0E 0%, #00C853 100%);
            color: #ffffff !important;
            font-size: .9rem;
            font-weight: 700;
            padding: .85rem 1.5rem;
            border-radius: 0 !important;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: all .25s ease;
            box-shadow: 0 4px 12px rgba(3, 172, 14, .25);
            width: 100%;
            margin-top: .625rem;
            box-sizing: border-box;
        }

        .sh-btn-tokopedia:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(3, 172, 14, .35);
        }

        .sh-btn-tiktok {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            background: #000000;
            color: #ffffff !important;
            font-size: .9rem;
            font-weight: 700;
            padding: .85rem 1.5rem;
            border-radius: 0 !important;
            border: 1px solid #334155;
            cursor: pointer;
            text-decoration: none !important;
            transition: all .25s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .25);
            width: 100%;
            margin-top: .625rem;
            box-sizing: border-box;
        }

        .sh-btn-tiktok:hover {
            transform: translateY(-2px);
            border-color: #DC2626;
            box-shadow: 0 8px 20px rgba(220, 38, 38, .35);
        }

        /* ── SECTION SHARED LABELS ── */
        .cv-section-label {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .875rem;
        }

        .cv-section-label::before {
            content: '';
            display: inline-block;
            width: 5px;
            height: 5px;
            background: #0F172A;
            border-radius: 50%;
        }

        .cv-section-title {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 500;
            color: var(--text);
            line-height: 1.15;
            letter-spacing: -.03em;
            margin-bottom: 0;
        }

        /* ── KEUNGGULAN ── */
        .sh-adv-section {
            background: var(--bg);
            padding: 5rem 1.5rem;
            border-top: 1px solid var(--border);
        }

        .sh-adv-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .sh-adv-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .sh-adv-header-desc {
            max-width: 320px;
            font-size: .875rem;
            color: var(--muted);
            line-height: 1.65;
            text-align: right;
        }

        .sh-adv-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
        }

        .sh-adv-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 20px;
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            gap: .75rem;
            transition: all .35s var(--ease);
            min-height: 200px;
        }

        .sh-adv-card:hover {
            border-color: var(--accent);
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(14, 165, 233, .08);
        }

        .sh-adv-card.accent {
            background: var(--accent);
            border-color: var(--accent);
        }

        .sh-adv-card.accent-dark {
            background: var(--text);
            border-color: var(--text);
        }

        .sh-adv-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sh-adv-card-icon.blue-bg {
            background: #F1F5F9;
            color: #0F172A;
        }

        .sh-adv-card-icon.white-bg {
            background: rgba(255, 255, 255, .2);
            color: #fff;
        }

        .sh-adv-card-icon.dark-bg {
            background: rgba(255, 255, 255, .08);
            color: #334155;
        }

        .sh-adv-num {
            font-size: 2.5rem;
            font-weight: 400;
            line-height: 1;
            letter-spacing: -.04em;
            color: var(--text);
        }

        .sh-adv-num.white {
            color: #fff;
        }

        .sh-adv-num.blue {
            color: #334155;
        }

        .sh-adv-title {
            font-size: .9375rem;
            font-weight: 600;
            color: var(--text);
        }

        .sh-adv-title.white {
            color: #fff;
        }

        .sh-adv-title.light {
            color: rgba(255, 255, 255, .9);
        }

        .sh-adv-desc {
            font-size: .8rem;
            color: var(--muted);
            line-height: 1.6;
            margin-top: auto;
        }

        .sh-adv-desc.white {
            color: rgba(255, 255, 255, .75);
        }

        @media (max-width: 1024px) {
            .sh-adv-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sh-adv-section {
                padding: 3.5rem 0;
            }

            .sh-adv-cards {
                grid-template-columns: none !important;
                grid-auto-flow: column;
                grid-auto-columns: 78vw;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                padding-bottom: 1.5rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                gap: 1rem;
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }

            .sh-adv-cards::-webkit-scrollbar {
                display: none;
            }

            .sh-adv-cards>* {
                scroll-snap-align: start;
            }

            .sh-adv-card-span-2 {
                grid-column: auto !important;
                flex-direction: column !important;
                align-items: flex-start !important;
            }
        }

        /* ── APLIKASI ── */
        .sh-app-section {
            background: var(--surface);
            padding: 5rem 1.5rem;
            border-top: 1px solid var(--border);
        }

        .sh-app-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .sh-app-header {
            max-width: 600px;
            margin-bottom: 3rem;
        }

        .sh-app-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .sh-app-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            transition: all .3s var(--ease);
            overflow: hidden;
        }

        .sh-app-card:hover {
            border-color: var(--accent);
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(14, 165, 233, .08);
        }

        .sh-app-icon {
            width: 50px;
            height: 50px;
            background: #F8FAFC;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            transition: all .3s;
            flex-shrink: 0;
        }

        .sh-app-card:hover .sh-app-icon {
            background: var(--accent);
            color: #fff;
        }

        .sh-app-img-wrapper {
            width: 100%;
            aspect-ratio: 4/3;
            overflow: hidden;
            background: var(--surface);
        }

        .sh-app-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .sh-app-card:hover .sh-app-img-wrapper img {
            transform: scale(1.05);
        }

        .sh-app-card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            flex: 1;
        }

        .sh-app-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--text);
            margin: 0;
        }

        .sh-app-desc {
            font-size: .9rem;
            color: var(--muted);
            line-height: 1.7;
            margin: 0;
        }

        @media (max-width: 1024px) {
            .sh-app-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sh-app-section {
                padding: 3.5rem 0;
            }

            .sh-app-header {
                padding: 0 1.5rem;
            }

            .sh-app-grid {
                grid-template-columns: none !important;
                grid-auto-flow: column;
                grid-auto-columns: 78vw;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                padding-bottom: 1.5rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                gap: 1rem;
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }

            .sh-app-grid::-webkit-scrollbar {
                display: none;
            }

            .sh-app-grid>* {
                scroll-snap-align: start;
            }
        }

        /* ── COVERAGE / MELAYANI ── */
        .sh-coverage-section {
            background: #F8FAFC;
            padding: 6rem 0 0;
            position: relative;
        }

        .sh-coverage-inner {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .sh-coverage-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .sh-coverage-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 500;
            color: var(--text);
            line-height: 1.1;
            letter-spacing: -.04em;
            flex-shrink: 0;
            min-width: 220px;
        }

        .sh-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            flex: 1;
        }

        .sh-stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .04);
            display: flex;
            flex-direction: column;
            transition: transform .3s;
        }

        .sh-stat-card:hover {
            transform: translateY(-5px);
        }

        .sh-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .sh-stat-label {
            font-size: .65rem;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .1em;
        }

        .sh-stat-icon {
            color: var(--text);
            opacity: .8;
        }

        .sh-stat-val {
            font-size: 3.5rem;
            font-weight: 400;
            color: var(--text);
            line-height: 1;
            letter-spacing: -.05em;
            display: flex;
            align-items: baseline;
            gap: 0.1em;
        }

        .sh-stat-val span {
            color: var(--accent);
            font-size: 2rem;
            font-weight: 600;
            line-height: 1;
        }

        .sh-glass-box {
            background: rgba(255, 255, 255, .4);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 24px;
            padding: 3rem;
            margin-top: 5rem;
        }

        .sh-glass-title {
            font-size: 2rem;
            font-weight: 500;
            color: var(--text);
            margin-bottom: 2rem;
            letter-spacing: -.04em;
        }

        .sh-cities-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
        }

        .sh-city-item {
            font-size: .875rem;
            color: #1E293B;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .sh-city-item::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: transparent;
            border: 1.5px solid #94A3B8;
            flex-shrink: 0;
        }

        .sh-city-item.active::before {
            background: var(--accent);
            border-color: var(--accent);
        }

        @keyframes pulse-dot {
            0% {
                transform: scale(1);
                opacity: .6;
            }

            50% {
                transform: scale(1.5);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 0;
            }
        }

        /* ── RELATED ── */
        .sh-related {
            background: var(--surface);
            border-top: 1px solid var(--border);
            padding: 4rem 1.5rem 6rem;
        }

        .sh-related-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .sh-related-title {
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            font-weight: 500;
            color: var(--text);
            margin-bottom: 2rem;
            letter-spacing: -.02em;
        }

        .sh-related-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .sh-related-card {
            background: #ffffff;
            border: 1.5px solid #E2E8F0;
            border-radius: 0 !important;
            overflow: hidden;
            text-decoration: none !important;
            transition: all .25s ease;
            outline: none !important;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .sh-related-card:hover,
        .sh-related-card:focus {
            border-color: #DC2626 !important;
            outline: none !important;
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(220, 38, 38, .15);
        }

        .sh-related-img {
            width: 100%;
            aspect-ratio: 1 / 1 !important;
            object-fit: cover;
            display: block;
            border-radius: 0 !important;
            border-bottom: 1.5px solid #E2E8F0;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        .sh-related-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            justify-content: space-between;
        }

        .sh-related-name {
            font-size: .95rem;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: .45rem;
            line-height: 1.35;
        }

        .sh-related-desc {
            font-size: .8125rem;
            color: #64748B;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 1.25rem;
        }

        .sh-related-btn {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .75rem 1rem;
            background: #0F172A;
            color: #ffffff;
            border: 1.5px solid #0F172A;
            border-radius: 0 !important;
            font-size: .8rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
            transition: all .25s ease;
            width: 100%;
            box-sizing: border-box;
        }

        .sh-related-card:hover .sh-related-btn {
            background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);
            border-color: #DC2626;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.4);
        }

        /* ── LIGHTBOX ── */
        #sh-lightbox {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0, 0, 0, .92);
            backdrop-filter: blur(8px);
            align-items: center;
            justify-content: center;
            cursor: zoom-out;
        }

        #sh-lightbox.open {
            display: flex;
        }

        #sh-lightbox img {
            max-width: 90vw;
            max-height: 90vh;
            border-radius: 12px;
            object-fit: contain;
            box-shadow: 0 20px 80px rgba(0, 0, 0, .6);
            cursor: default;
            user-select: none;
        }

        #sh-lightbox-close {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: background .2s;
            z-index: 2;
        }

        #sh-lightbox-close:hover {
            background: rgba(255, 255, 255, .2);
        }

        #sh-lightbox-prev,
        #sh-lightbox-next {
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            transition: background .2s;
            z-index: 2;
        }

        #sh-lightbox-prev {
            left: 1.25rem;
        }

        #sh-lightbox-next {
            right: 1.25rem;
        }

        #sh-lightbox-prev:hover,
        #sh-lightbox-next:hover {
            background: rgba(255, 255, 255, .2);
        }

        #sh-lightbox-counter {
            position: fixed;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%);
            color: rgba(255, 255, 255, .65);
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .1em;
            z-index: 2;
        }

        /* make main slides show cursor zoom-in */
        .sh-swiper-main .swiper-slide {
            cursor: zoom-in;
        }

        /* ── FAQ ACCORDION ── */
        .sh-faq-list {
            display: flex;
            flex-direction: column;
            gap: .625rem;
        }

        .sh-faq-item {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 0 !important;
            overflow: hidden;
            transition: border-color .25s;
        }

        .sh-faq-item[open] {
            border-color: #DC2626;
            background: #FFFFFF;
        }

        .sh-faq-q {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.1rem 1.375rem;
            cursor: pointer;
            user-select: none;
            list-style: none;
            outline: none;
        }

        .sh-faq-q::-webkit-details-marker {
            display: none;
        }

        .sh-faq-q-text {
            font-size: .9375rem;
            font-weight: 700;
            color: var(--text);
            line-height: 1.4;
        }

        .sh-faq-chevron {
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            background: #F1F5F9;
            border-radius: 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform .3s, background .2s;
            color: #64748B;
        }

        .sh-faq-item[open] .sh-faq-chevron {
            transform: rotate(180deg);
            background: #DC2626;
            color: #fff;
        }

        .sh-faq-a {
            padding: 0.75rem 1.375rem 1.25rem;
            border-top: 1px solid var(--border);
            font-size: .9rem;
            color: var(--muted);
            line-height: 1.75;
        }

        /* ── RESPONSIVE ── */
        @media (max-width:1200px) {
            .sh-coverage-header-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 2rem;
            }
        }

        @media (max-width:1024px) {
            .sh-sidebar-card {
                position: static;
            }

            .sh-adv-cards,
            .sh-app-grid,
            .sh-stats-grid,
            .sh-related-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sh-cities-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .sh-adv-header-desc {
                text-align: left;
                max-width: none;
            }
        }

        @media (max-width:640px) {
            .sh-hero {
                padding: 7rem 1rem 2.5rem;
            }

            .sh-hero-inner {
                padding: 0 .25rem;
            }

            .sh-layout {
                padding: 1.75rem 1rem 3rem;
            }

            .sh-adv-section,
            .sh-app-section,
            .sh-coverage-section,
            .sh-related {
                padding: 3.5rem 1rem;
            }

            .sh-adv-cards,
            .sh-app-grid,
            .sh-related-grid {
                grid-template-columns: 1fr;
            }

            .sh-stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .sh-stat-val {
                font-size: 2.5rem;
            }

            .sh-cities-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sh-glass-box {
                padding: 1.75rem 1rem;
                margin-top: 3rem;
            }

            .sh-coverage-section {
                padding: 4rem 1rem;
            }

            .sh-adv-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .sh-h1 {
                font-size: 1.75rem;
            }

            .sh-short-desc {
                font-size: .9rem;
            }

            #sh-lightbox-prev {
                left: .5rem;
            }

            #sh-lightbox-next {
                right: .5rem;
            }
        }

        /* ════ KNOWLEDGE ARTICLES HUB SECTION (MATCHES ARTICLES SHOW) ════ */
        .ar-related {
            background: #FFFFFF;
            border-top: 1.5px solid #E2E8F0;
            padding: 4.5rem 1.5rem 5rem;
        }
        .ar-related-inner {
            max-width: 1200px;
            margin: 0 auto;
        }
        .ar-related-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2.25rem;
        }
        .ar-related-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #DC2626;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-family: var(--font, 'Montserrat', sans-serif);
        }
        .ar-related-label::before {
            content: '';
            width: 12px;
            height: 2px;
            background: #DC2626;
        }
        .ar-related-title {
            font-size: clamp(1.5rem, 2.5vw, 2.25rem);
            font-weight: 700;
            color: #0F172A;
            letter-spacing: -0.025em;
            font-family: var(--font, 'Montserrat', sans-serif);
            margin: 0;
        }
        .ar-related-link {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: #0F172A;
            border: 1.5px solid #CBD5E1;
            border-radius: 2px !important;
            padding: 0.6rem 1.25rem;
            transition: all 0.25s;
            font-family: var(--font, 'Montserrat', sans-serif);
            white-space: nowrap;
            background: #FFFFFF;
            text-decoration: none !important;
        }
        .ar-related-link:hover {
            border-color: #DC2626;
            color: #DC2626;
        }
        .ar-related-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.75rem;
        }
        .ar-related-card {
            background: #FFFFFF;
            border: 1.5px solid #E2E8F0 !important;
            border-radius: 0 !important;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            text-decoration: none !important;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }
        .ar-related-card:hover {
            border-color: #DC2626 !important;
            transform: translateY(-6px) !important;
            box-shadow: 0 12px 24px rgba(220, 38, 38, 0.15) !important;
        }
        .ar-related-card-img {
            width: 100%;
            aspect-ratio: 16/10;
            overflow: hidden;
            position: relative;
            background: #F1F5F9;
            border-bottom: 1.5px solid #E2E8F0;
        }
        .ar-related-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 0 !important;
            transition: transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .ar-related-card:hover .ar-related-card-img img {
            transform: scale(1.05);
        }
        .ar-related-card-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #0F172A;
            border: 1px solid #334155;
            color: #FFFFFF;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 0.25rem 0.6rem;
            border-radius: 2px !important;
            z-index: 2;
            font-family: var(--font, 'Montserrat', sans-serif);
        }
        .ar-related-card-body {
            padding: 1.25rem 1.25rem 1.5rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .ar-related-card-meta {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.75rem;
            color: #64748B;
            font-weight: 500;
            margin-bottom: 0.6rem;
            font-family: var(--font, 'Montserrat', sans-serif);
        }
        .ar-related-card-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0F172A;
            line-height: 1.45;
            font-family: var(--font, 'Montserrat', sans-serif);
            margin: 0 0 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.2s;
        }
        .ar-related-card:hover .ar-related-card-title {
            color: #DC2626;
        }
        .ar-related-card-excerpt {
            font-size: 0.8125rem;
            color: #64748B;
            line-height: 1.6;
            margin: 0 0 1rem;
            font-family: var(--font, 'Montserrat', sans-serif);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .ar-related-card-more {
            margin-top: auto;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #DC2626;
            font-family: var(--font, 'Montserrat', sans-serif);
        }

        @media (max-width: 960px) {
            .ar-related-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.25rem;
            }
        }
        @media (max-width: 640px) {
            .ar-related {
                padding: 3rem 1rem;
            }
            .ar-related-grid {
                grid-template-columns: 1fr;
                gap: 1.25rem;
            }
            .ar-related-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }
        }
    </style>

    {{-- ═══ HERO ═══ --}}
    <section class="sh-hero">
        <div class="sh-hero-inner">
            <nav class="sh-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="sh-breadcrumb-sep">/</span>
                <a href="{{ route('products') }}">Layanan</a>
                <span class="sh-breadcrumb-sep">/</span>
                <span class="sh-breadcrumb-current">{{ $service->name }}</span>
            </nav>

            <div class="sh-label">Detail Layanan</div>
            <h1 class="sh-h1">{{ $service->name }}</h1>
            @if($service->short_desc)
                <p class="sh-short-desc">{{ $service->short_desc }}</p>
            @endif

            @if($service->price && $service->price > 0)
                <div
                    style="display:flex; align-items:center; justify-content:center; gap:12px; margin-top:1.5rem; flex-wrap:wrap;">
                    <div
                        style="font-size: 1.5rem; font-weight: 800; color: #0F172A; background: #ffffff; padding: 6px 18px; border-radius: 30px; border: 1.5px solid #E2E8F0; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                        {{ $service->formatted_price }}
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- ═══ DETAIL LAYOUT ═══ --}}
    <section class="sh-layout">
        @php
            $imgs = [];
            if ($service->image) {
                $imgs[] = asset('storage/' . $service->image);
            } elseif ($service->category && $service->category->image) {
                $imgs[] = asset('storage/' . $service->category->image);
            } else {
                $imgs[] = asset('images/service-default.jpg');
            }
            if (is_array($service->gallery)) {
                foreach ($service->gallery as $g)
                    $imgs[] = asset('storage/' . $g);
            }
        @endphp

        {{-- TOP ROW: GALLERY + KONSULTASI GRATIS CARD (SEJAJAR PRESISI) --}}
        <div class="sh-top-grid">
            {{-- LEFT: Gallery 1:1 --}}
            <div class="sh-gallery-box">
                <div class="sh-gallery">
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
                        {{-- Star rating badge overlay: top-left of photo --}}
                        @if($service->rating && $service->rating > 0)
                            <div class="sh-img-badge">
                                <span class="star">★</span>
                                <span>{{ number_format($service->rating, 1) }}</span>
                                @if(!empty($service->sold_count))
                                    <span style="opacity:.55; margin:0 1px;">·</span>
                                    <span>{{ $service->sold_count }} terjual</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    @if(count($imgs) > 1)
                        <div class="sh-swiper-thumbs swiper" id="sh-swiper-thumbs">
                            <div class="swiper-wrapper">
                                @foreach($imgs as $img)
                                    <div class="swiper-slide"><img src="{{ $img }}" alt="thumb"></div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- RIGHT: Konsultasi Gratis (Geometric Industrial Card) --}}
            <div class="sh-sidebar-box">
                <div class="sh-sidebar-card">
                    <div>
                        <div class="sh-sidebar-badge">Konsultasi Gratis</div>
                        <h3 class="sh-sidebar-title">Tertarik dengan {{ $service->name }}?</h3>
                        <p class="sh-sidebar-desc">Tim kami siap membantu Anda mendapatkan informasi lengkap, spesifikasi,
                            dan penawaran harga terbaik.</p>

                        <div class="sh-info-row">
                            <div class="sh-info-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.67A2 2 0 012 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.9a16 16 0 006.18 6.18l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
                                </svg>
                            </div>
                            <span>Konsultasi Teknis & Penawaran Siap Dilayani</span>
                        </div>
                        <div class="sh-info-row">
                            <div class="sh-info-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </div>
                            <span>Respons Cepat & Profesional di Jam Kerja</span>
                        </div>
                        <div class="sh-info-row">
                            <div class="sh-info-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                </svg>
                            </div>
                            <span>Standar Kualitas Bersertifikasi & Bergaransi</span>
                        </div>
                    </div>

                    <div>
                        <a href="javascript:void(0)" onclick="openOrderModal('Layanan: {{ addslashes($service->name) }}')"
                            class="sh-btn-primary">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            Chat via WhatsApp
                        </a>

                        @if($service->shopee_link)
                            <a href="{{ $service->shopee_link }}" target="_blank" rel="noopener noreferrer"
                                class="sh-btn-shopee">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12zm-7-8c-1.66 0-3-1.34-3-3H7c0 2.76 2.24 5 5 5s5-2.24 5-5h-2c0 1.66-1.34 3-3 3z" />
                                </svg>
                                Beli di Shopee
                            </a>
                        @endif

                        @if($service->tokopedia_link)
                            <a href="{{ $service->tokopedia_link }}" target="_blank" rel="noopener noreferrer"
                                class="sh-btn-tokopedia">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M19 6h-2c0-2.76-2.24-5-5-5S7 3.24 7 6H5c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-3c1.66 0 3 1.34 3 3H9c0-1.66 1.34-3 3-3zm7 17H5V8h14v12zm-7-8c-1.66 0-3-1.34-3-3H7c0 2.76 2.24 5 5 5s5-2.24 5-5h-2c0 1.66-1.34 3-3 3z" />
                                </svg>
                                Beli di Tokopedia
                            </a>
                        @endif

                        @if($service->tiktok_link)
                            <a href="{{ $service->tiktok_link }}" target="_blank" rel="noopener noreferrer"
                                class="sh-btn-tiktok">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 11-2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 105.55 6.29V9a8.27 8.27 0 004.84 1.54V7.08a4.85 4.85 0 01-1.07-.39z" />
                                </svg>
                                Beli di TikTok Shop
                            </a>
                        @endif

                        @if($service->brochure)
                            <a href="{{ asset('storage/' . $service->brochure) }}" target="_blank" class="sh-btn-outline">
                                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                Unduh Brosur/Datasheet
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- BOTTOM CONTENT: Deskripsi & Spesifikasi Full Width --}}
        <div style="min-width:0;overflow:hidden;width:100%;max-width:960px;margin:0 auto;">
            <div class="sh-content">
                {!! $service->description ?? '<p>Belum ada deskripsi untuk layanan ini.</p>' !!}
            </div>

            {{-- Spesifikasi Teknis --}}
            @if(is_array($service->specifications) && count($service->specifications) > 0)
                <div style="margin-top:3rem;">
                    <h2
                        style="font-size:1.5rem; font-weight:800; color:var(--text); margin-bottom:1.25rem; letter-spacing:-0.02em;">
                        Spesifikasi Teknis Lengkap</h2>
                    <div style="overflow-x:auto; -webkit-overflow-scrolling: touch;">
                        <table
                            style="width:100%; border-collapse:collapse; text-align:left; font-size:.9rem; color:var(--muted); border:1.5px solid #E2E8F0;">
                            <tbody>
                                @foreach($service->specifications as $spec)
                                    <tr style="border-bottom:1px solid #E2E8F0;">
                                        <td
                                            style="padding:1rem; width:35%; font-weight:700; color:#0F172A; background:#F8FAFC; border-right:1px solid #E2E8F0;">
                                            {{ $spec['key'] }}
                                        </td>
                                        <td style="padding:1rem; color:#334155;">{{ $spec['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- FAQ Accordion (matches FAQ Schema) --}}
            @php
                $faqs = is_array($service->faqs) && !empty($service->faqs) ? $service->faqs : [
                    ['q' => 'Apakah melayani pengiriman dan instalasi ke seluruh Indonesia?', 'a' => 'Ya, berbasis di Surabaya, kami melayani pengadaan, pengiriman, instalasi, serta pelatihan ke seluruh wilayah Indonesia.'],
                    ['q' => 'Apakah tersedia layanan purna jual dan suku cadang?', 'a' => 'Tentu saja. Panca Jaya Equipment menyediakan layanan perawatan berkala, perbaikan, serta suku cadang resmi.'],
                    ['q' => 'Bagaimana cara berkonsultasi dan mendapatkan penawaran harga?', 'a' => 'Anda dapat langsung menghubungi tim kami melalui tombol WhatsApp atau kontak yang tersedia untuk konsultasi gratis dan penawaran resmi.']
                ];
            @endphp
            @if(count($faqs) > 0)
                <div style="margin-top:3rem;" id="faq-section">
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.5rem;">
                        <h2 style="font-size:1.5rem;font-weight:800;color:var(--text);margin:0;letter-spacing:-0.02em;">FAQ -
                            {{ $service->name }}</h2>
                    </div>
                    <div class="sh-faq-list">
                        @foreach($faqs as $idx => $f)
                            <details class="sh-faq-item"
                                style="border-radius:0 !important; border:1.5px solid #E2E8F0; margin-bottom:.75rem;">
                                <summary class="sh-faq-q" style="border-radius:0 !important;">
                                    <span class="sh-faq-q-text"
                                        style="font-weight:700; color:#0F172A;">{{ $f['q'] ?? '' }}</span>
                                    <div class="sh-faq-chevron" aria-hidden="true">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"
                                            viewBox="0 0 24 24">
                                            <polyline points="6 9 12 15 18 9" />
                                        </svg>
                                    </div>
                                </summary>
                                <div class="sh-faq-a">
                                    <span>{{ $f['a'] ?? '' }}</span>
                                </div>
                            </details>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>


    {{-- ═══ LIGHTBOX MODAL ═══ --}}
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
        <img id="sh-lightbox-img" src="" alt="Zoom gambar layanan">
        <button id="sh-lightbox-next" aria-label="Selanjutnya">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="9 18 15 12 9 6" />
            </svg>
        </button>
        <div id="sh-lightbox-counter"></div>
    </div>

    {{-- ═══ RELATED ═══ --}}
    @if($related->count() > 0)
        <section class="sh-related">
            <div class="sh-related-inner">
                <div class="cv-section-label" style="margin-bottom:.75rem;">Layanan Lainnya</div>
                <h2 class="sh-related-title">Layanan Lainnya</h2>
                <div class="sh-related-grid">
                    @foreach($related as $r)
                        <a href="{{ route('products.show', $r->slug) }}" class="sh-related-card">
                            <img src="{{ $r->image_url }}" alt="{{ $r->alt_text }}" class="sh-related-img" loading="lazy">
                            <div class="sh-related-body">
                                <div>
                                    <div class="sh-related-name">{{ $r->name }}</div>
                                    <p class="sh-related-desc">{{ $r->short_desc }}</p>
                                </div>
                                <div class="sh-related-btn">
                                    Selengkapnya
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ═══ HUB-AND-SPOKE: SUPPORTING KNOWLEDGE ARTICLES ═══ --}}
    @if(isset($supportingArticles) && $supportingArticles->count() > 0)
        <section class="ar-related" style="background:#FFFFFF; border-top:1.5px solid #E2E8F0;">
            <div class="ar-related-inner">
                <div class="ar-related-header">
                    <div>
                        <div class="ar-related-label">Edukasi & Standar Teknis</div>
                        <h2 class="ar-related-title">Artikel & Panduan Terkait Layanan Ini</h2>
                    </div>
                    <a href="{{ route('articles') }}" class="ar-related-link">
                        Semua Artikel
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                </div>
                <div class="ar-related-grid">
                    @foreach($supportingArticles as $art)
                        <a href="{{ route('articles.show', $art->slug) }}" class="ar-related-card" data-aos="fade-up">
                            <div class="ar-related-card-img">
                                @if($art->image)
                                    <img src="{{ asset('storage/' . $art->image) }}" alt="{{ $art->title }}" loading="lazy">
                                @else
                                    <div style="width:100%;height:100%;min-height:160px;background:linear-gradient(135deg,#E2E8F0,#CBD5E1);display:flex;align-items:center;justify-content:center;">
                                        <svg width="28" height="28" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                    </div>
                                @endif
                                @if($art->category)
                                    <span class="ar-related-card-badge">{{ $art->category }}</span>
                                @endif
                            </div>
                            <div class="ar-related-card-body">
                                <div class="ar-related-card-meta">
                                    <span>{{ $art->formatted_date }}</span>
                                    <span>·</span>
                                    <span>{{ $art->read_time }} menit baca</span>
                                </div>
                                <h3 class="ar-related-card-title">{{ $art->title }}</h3>
                                <p class="ar-related-card-excerpt">{{ Str::limit($art->excerpt ?? strip_tags($art->content), 85) }}</p>
                                <span class="ar-related-card-more">
                                    Baca Selengkapnya
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <script defer src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ── GALLERY SWIPER ──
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

            // ── LIGHTBOX ──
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

            // Attach click on main swiper slides
            var mainEl2 = document.getElementById('sh-swiper-main');
            if (mainEl2 && imgs.length > 0) {
                mainEl2.addEventListener('click', function () {
                    var active = mainSwiper ? mainSwiper.activeIndex : 0;
                    lbOpen(active);
                });
            }
        });

        // ── FAQ ACCORDION ──
        function shToggleFaq(item) {
            var isOpen = item.classList.contains('open');
            // Close all
            document.querySelectorAll('.sh-faq-item.open').forEach(function (el) {
                el.classList.remove('open');
                el.querySelector('.sh-faq-q').setAttribute('aria-expanded', 'false');
            });
            // Open clicked (unless it was already open)
            if (!isOpen) {
                item.classList.add('open');
                item.querySelector('.sh-faq-q').setAttribute('aria-expanded', 'true');
                // Smooth scroll into view on mobile
                if (window.innerWidth < 768) {
                    setTimeout(function () { item.scrollIntoView({ behavior: 'smooth', block: 'nearest' }); }, 50);
                }
            }
        }
    </script>

@endsection