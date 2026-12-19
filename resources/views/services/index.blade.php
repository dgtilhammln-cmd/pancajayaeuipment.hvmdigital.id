@extends('layouts.app')
@section('content')

    <style>
        /* ═══════════════════════════════════════
               DESIGN TOKENS
            ═══════════════════════════════════════ */
        :root {
            --c-bg: #ffffff;
            --c-surface: #F8FAFC;
            --c-card: #ffffff;
            --c-border: #E2E8F0;
            --c-text: #0F172A;
            --c-muted: #64748B;
            --c-accent: #0F172A;
            --c-accent-hover: #1E293B;
            --c-white: #ffffff;
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --font: 'Montserrat', sans-serif;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        body {
            background-color: var(--c-bg);
        }

        /* PAGE HERO (digantikan oleh komponen page-hero) */


        .sv-breadcrumb {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--c-muted);
            margin-bottom: 2.5rem;
            font-family: var(--font);
        }

        .sv-breadcrumb a {
            color: var(--c-muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .sv-breadcrumb a:hover {
            color: var(--c-accent);
        }

        .sv-breadcrumb-sep {
            font-size: 0.6rem;
            color: var(--c-muted);
            opacity: 0.5;
        }

        .sv-breadcrumb-current {
            color: var(--c-text);
            font-weight: 600;
        }

        .sv-label {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--c-muted);
            margin-bottom: 1.25rem;
            font-family: var(--font);
        }

        .sv-label::before {
            content: '';
            display: block;
            width: 5px;
            height: 5px;
            background: #0F172A;
            border-radius: 50%;
        }

        .sv-title {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 500;
            color: var(--c-text);
            line-height: 1.15;
            letter-spacing: -0.03em;
            font-family: var(--font);
            margin-bottom: 1.5rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .sv-intro {
            margin: 0 auto;
            max-width: 650px;
            font-size: 1rem;
            font-weight: 400;
            color: var(--c-muted);
            line-height: 1.7;
            font-family: var(--font);
        }

        /* ══════════════════════════════════════════════════
               UNIFIED 1-ROW GEOMETRIC INDUSTRIAL SEARCH & FILTER BAR
               ══════════════════════════════════════════════════ */
        .sv-unified-bar-wrap {
            max-width: 960px;
            margin: 0 auto 2.25rem;
            position: relative;
            z-index: 50;
        }

        .sv-unified-bar {
            display: flex;
            align-items: stretch;
            height: 52px;
            background: #ffffff;
            border: 1.5px solid #CBD5E1;
            border-radius: 0 !important;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            transition: border-color 0.25s, box-shadow 0.25s;
            box-sizing: border-box;
            position: relative;
        }

        .sv-unified-bar:focus-within {
            border-color: #0084ff !important;
            box-shadow: 0 6px 24px rgba(0, 132, 255, 0.12);
        }

        /* Left: Category Filter Dropdown */
        .sv-cat-unified-dropdown {
            position: relative;
            flex-shrink: 0;
            display: flex;
            align-items: stretch;
        }

        .sv-cat-unified-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: #F8FAFC;
            border: none;
            border-right: 1.5px solid #E2E8F0;
            border-radius: 0 !important;
            padding: 0 1.25rem;
            font-size: 0.85rem;
            font-weight: 700;
            font-family: var(--font);
            color: #0F172A;
            cursor: pointer;
            outline: none;
            transition: all 0.2s ease;
            user-select: none;
            white-space: nowrap;
            height: 100%;
            box-sizing: border-box;
        }

        .sv-cat-unified-btn:hover,
        .sv-cat-unified-dropdown.is-open .sv-cat-unified-btn {
            background: #F1F5F9;
            color: #0084ff;
        }

        .sv-filter-icon {
            color: #0084ff;
            flex-shrink: 0;
        }

        .sv-cat-btn-text {
            max-width: 160px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sv-cat-badge-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0F172A;
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 0 !important;
            flex-shrink: 0;
        }

        .sv-cat-chevron {
            width: 12px;
            height: 12px;
            color: #64748B;
            transition: transform 0.25s ease;
            flex-shrink: 0;
        }

        .sv-cat-unified-dropdown.is-open .sv-cat-chevron,
        .sv-cat-unified-dropdown:hover .sv-cat-chevron {
            transform: rotate(180deg);
            color: #0084ff;
        }

        /* Dropdown Menu (Industrial Geometric) */
        .sv-cat-dropdown-menu-bridge {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 8px;
            display: block;
        }

        .sv-cat-dropdown-menu {
            position: absolute;
            left: 0;
            top: calc(100% + 4px);
            min-width: 290px;
            max-width: 360px;
            background: #ffffff;
            border: 1.5px solid #CBD5E1;
            border-top: 3px solid #0084ff;
            border-radius: 0 !important;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.15);
            padding: 0.5rem 0;
            z-index: 1050;
            opacity: 0;
            visibility: hidden;
            transform: translateY(6px);
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
            pointer-events: none;
        }

        .sv-cat-unified-dropdown:hover .sv-cat-dropdown-menu,
        .sv-cat-unified-dropdown.is-open .sv-cat-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .sv-cat-menu-header {
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #64748B;
            padding: 0.6rem 1rem 0.4rem;
            border-bottom: 1px solid #F1F5F9;
        }

        .sv-cat-list {
            list-style: none;
            padding: 0;
            margin: 0;
            max-height: 320px;
            overflow-y: auto;
        }

        .sv-cat-item-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.65rem 1rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: #1E293B;
            text-decoration: none !important;
            transition: all 0.15s ease;
            border-left: 3px solid transparent;
        }

        .sv-cat-item-link:hover,
        .sv-cat-item-link.is-active {
            background: #FEF2F2;
            color: #0084ff;
            border-left-color: #0084ff;
        }

        .sv-cat-item-name {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sv-cat-item-count {
            font-size: 0.72rem;
            font-weight: 700;
            background: #F1F5F9;
            color: #64748B;
            padding: 2px 7px;
            border-radius: 0 !important;
        }

        .sv-cat-item-link.is-active .sv-cat-item-count {
            background: #0084ff;
            color: #ffffff;
        }

        /* Middle: Search Form Unified */
        .sv-unified-search-form {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .sv-search-icon {
            color: #94A3B8;
            flex-shrink: 0;
            margin-left: 1rem;
            margin-right: 0.5rem;
            transition: color 0.2s;
        }

        .sv-unified-bar:focus-within .sv-search-icon {
            color: #0084ff;
        }

        .sv-unified-search-input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            font-family: var(--font);
            font-size: 0.925rem;
            color: #0F172A;
            background: transparent;
            padding: 0 0.5rem;
            height: 100%;
            box-sizing: border-box;
        }

        .sv-unified-search-input::placeholder {
            color: #94A3B8;
            font-weight: 400;
        }

        .sv-search-clear {
            display: none;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 0 !important;
            background: #F1F5F9;
            color: #64748B;
            border: 1px solid #E2E8F0;
            cursor: pointer;
            transition: all 0.2s;
            margin-right: 0.5rem;
            flex-shrink: 0;
        }

        .sv-search-clear:hover {
            background: #0084ff;
            color: #ffffff;
            border-color: #0084ff;
        }

        /* Right: Search Button (Geometric Industrial Red) */
        .sv-unified-search-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #0084ff 0%, #0084ff 100%);
            color: #ffffff;
            font-family: var(--font);
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 0 1.5rem;
            border: none;
            border-radius: 0 !important;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
            height: 100%;
            box-sizing: border-box;
        }

        .sv-unified-search-btn:hover {
            background: linear-gradient(135deg, #0084ff 0%, #0084ff 100%);
        }

        /* Mobile Responsive for Unified Bar */
        @media (max-width: 640px) {
            .sv-unified-bar-wrap {
                margin-bottom: 1.5rem;
            }

            .sv-unified-bar {
                height: 46px;
            }

            .sv-cat-unified-btn {
                padding: 0 0.65rem;
                font-size: 0.775rem;
                gap: 0.35rem;
            }

            .sv-cat-btn-text {
                max-width: 80px;
                font-size: 0.75rem;
            }

            .sv-cat-badge-count {
                display: none !important;
            }

            .sv-search-icon {
                margin-left: 0.5rem;
                margin-right: 0.25rem;
                width: 15px;
                height: 15px;
            }

            .sv-unified-search-input {
                font-size: 0.825rem;
                padding: 0 0.25rem;
            }

            .sv-unified-search-btn {
                padding: 0 0.9rem;
                font-size: 0.75rem;
                gap: 0.3rem;
            }

            .sv-cat-dropdown-menu {
                min-width: 100%;
                width: 100%;
                left: 0;
                right: 0;
            }
        }

        .sv-cat-menu-header {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94A3B8;
            padding: 0.35rem 0.6rem 0.45rem;
            border-bottom: 1px solid #F1F5F9;
            margin-bottom: 0.35rem;
        }

        .sv-cat-list {
            list-style: none;
            margin: 0;
            padding: 0;
            max-height: 280px;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: #E2E8F0 transparent;
        }

        .sv-cat-list::-webkit-scrollbar {
            width: 4px;
        }

        .sv-cat-list::-webkit-scrollbar-track {
            background: transparent;
        }

        .sv-cat-list::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }

        .sv-cat-item-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.55rem 0.75rem;
            border-radius: 10px;
            font-size: 0.8125rem;
            font-weight: 500;
            color: #334155;
            text-decoration: none !important;
            transition: all 0.15s ease;
        }

        .sv-cat-item-link:hover {
            background: #F8FAFC;
            color: #0F172A;
            transform: translateX(2px);
        }

        .sv-cat-item-link.is-active {
            background: #0F172A;
            color: #ffffff;
            font-weight: 600;
        }

        .sv-cat-item-name {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sv-cat-item-count {
            flex-shrink: 0;
            font-size: 0.6875rem;
            font-weight: 600;
            padding: 0.15rem 0.45rem;
            border-radius: 12px;
            background: #F1F5F9;
            color: #64748B;
            transition: all 0.15s;
        }

        .sv-cat-item-link.is-active .sv-cat-item-count {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        /* GRID */
        .sv-section {
            padding: 3rem 1.5rem 7rem;
            max-width: 1200px;
            margin: 0 auto;
            background: var(--c-bg);
        }

        .sv-grid-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .sv-grid-count {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--c-muted);
            font-family: var(--font);
        }

        .sv-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        /* SERVICE CARD: GEOMETRIC INDUSTRIAL */
        .sv-card {
            display: flex;
            flex-direction: column;
            background: var(--c-card);
            border: 1.5px solid #E2E8F0 !important;
            border-radius: 0 !important;
            overflow: hidden;
            text-decoration: none !important;
            transition: transform 0.35s var(--ease), box-shadow 0.35s var(--ease), border-color 0.25s ease;
            position: relative;
            outline: none !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        }

        .sv-card * {
            text-decoration: none !important;
        }

        .sv-card:hover,
        .sv-card:focus {
            border-color: #0084ff !important;
            outline: none !important;
            transform: translateY(-6px) !important;
            box-shadow: 0 12px 24px rgba(0, 132, 255, 0.15) !important;
        }

        .sv-card-img {
            width: 100%;
            aspect-ratio: 1 / 1 !important;
            overflow: hidden;
            position: relative;
            background: var(--c-surface);
            border-radius: 0 !important;
            border-bottom: 1.5px solid #E2E8F0;
        }

        .sv-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 0 !important;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            transition: opacity 0.4s ease-in-out;
        }

        .sv-card-main-img {
            position: relative;
            z-index: 1;
            opacity: 1;
        }

        .sv-card-hover-img {
            position: absolute;
            inset: 0;
            z-index: 2;
            opacity: 0;
            pointer-events: none;
        }

        .sv-card:has(.sv-card-hover-img):hover .sv-card-main-img {
            opacity: 0;
        }

        .sv-card:hover .sv-card-hover-img {
            opacity: 1;
        }

        .sv-card:hover .sv-card-img img {
            transform: none !important;
        }

        /* CARD OVERLAY BADGES - GEOMETRIC INDUSTRIAL */
        .sv-card-badge-top {
            position: absolute;
            top: 12px;
            left: 12px;
            right: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 6px;
            z-index: 3;
            pointer-events: none;
        }

        .sv-card-rating-badge {
            background: #0F172A;
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 0 !important;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: 1px solid #334155;
        }

        .sv-rating-star {
            color: #F59E0B;
        }

        .sv-rating-sep {
            opacity: 0.4;
            margin: 0 1px;
        }

        .sv-sold-val {
            color: #E2E8F0;
            font-weight: 500;
        }

        .sv-card-price-badge {
            background: #0084ff;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 800;
            padding: 4px 8px;
            border-radius: 0 !important;
            margin-left: auto;
        }

        .sv-card-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .sv-card-cat {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background: #0F172A;
            color: #ffffff;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.35rem 0.75rem;
            border-radius: 0 !important;
            border-left: 3px solid #0084ff;
            margin-bottom: 0.875rem;
            align-self: flex-start;
            font-family: var(--font);
        }

        .sv-card-cat svg {
            width: 10px;
            height: 10px;
            color: #0084ff;
        }

        .sv-card-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--c-text);
            margin-bottom: 0.6rem;
            line-height: 1.4;
            font-family: var(--font);
            transition: color 0.3s;
        }

        .sv-card:hover .sv-card-name {
            color: #0084ff;
        }

        .sv-card-desc {
            font-size: 0.85rem;
            font-weight: 400;
            color: var(--c-muted);
            line-height: 1.6;
            margin-bottom: 1.25rem;
            font-family: var(--font);
            flex-grow: 1;
        }

        .sv-card-link {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #0084ff !important;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            border-top: 1px solid #F1F5F9 !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: var(--font);
            transition: all 0.25s ease;
            padding: 0.7rem 0 0 0 !important;
            margin-top: auto;
            border-radius: 0 !important;
            width: 100%;
            box-sizing: border-box;
            text-decoration: none !important;
        }

        .sv-card-link svg {
            transition: transform 0.25s ease;
            color: #0084ff;
            flex-shrink: 0;
        }

        .sv-card:hover .sv-card-link {
            background: transparent !important;
            box-shadow: none !important;
            color: #0084ff !important;
            transform: none !important;
        }

        .sv-card:hover .sv-card-link svg {
            transform: translateX(4px);
            color: #0084ff;
        }

        /* EMPTY STATE */
        .sv-empty {
            grid-column: 1/-1;
            text-align: center;
            padding: 5rem 1rem;
            color: var(--c-muted);
            font-family: var(--font);
        }

        .sv-empty svg {
            width: 48px;
            height: 48px;
            margin: 0 auto 1rem;
            opacity: 0.3;
        }

        .sv-empty h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--c-text);
        }

        /* PAGINATION */
        .sv-pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 4rem;
            font-family: var(--font);
            flex-wrap: wrap;
        }

        .sv-pagination a,
        .sv-pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 0.75rem;
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            font-weight: 600;
            border: 1.5px solid var(--c-border);
            text-decoration: none !important;
            transition: all 0.2s;
            color: var(--c-muted);
        }

        .sv-pagination a:hover {
            border-color: var(--c-accent);
            color: var(--c-accent);
        }

        .sv-pagination .active-page,
        .sv-pagination [aria-current] {
            background: var(--c-accent);
            border-color: var(--c-accent);
            color: white !important;
        }

        .sv-pagination .disabled {
            opacity: 0.4;
            pointer-events: none;
        }

        /* CTA BANNER */
        .sv-cta-premium {
            background: var(--c-surface);
            padding: 5rem 1.5rem;
            border-top: 1px solid var(--c-border);
            position: relative;
            overflow: hidden;
        }

        .sv-cta-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.06) 0%, transparent 60%);
            pointer-events: none;
        }

        .sv-cta-inner {
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .sv-cta-h2 {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 500;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: var(--c-text);
            margin-bottom: 1rem;
            font-family: var(--font);
        }

        .sv-cta-sub {
            font-size: 1rem;
            font-weight: 400;
            color: var(--c-muted);
            max-width: 600px;
            margin: 0 auto 2.5rem;
            line-height: 1.6;
            font-family: var(--font);
        }

        .sv-cta-btns {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary-v2 {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--c-accent);
            color: var(--c-white);
            font-family: var(--font);
            font-size: 0.9375rem;
            font-weight: 600;
            padding: 1rem 2rem;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.25);
        }

        .btn-primary-v2:hover {
            background: var(--c-accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(14, 165, 233, 0.35);
            color: var(--c-white) !important;
        }

        .btn-outline-v2 {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: var(--c-text);
            font-family: var(--font);
            font-size: 0.9375rem;
            font-weight: 600;
            padding: 1rem 2rem;
            border-radius: 50px;
            border: 1.5px solid var(--c-border);
            cursor: pointer;
            text-decoration: none !important;
            transition: all 0.3s;
        }

        .btn-outline-v2:hover {
            border-color: var(--c-text);
            color: var(--c-text) !important;
        }

        /* RESPONSIVE & MOBILE 2 CARDS PER ROW */
        @media (max-width: 1024px) {
            .sv-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            .sv-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
            }

            .sv-section {
                padding: 1.5rem 0.75rem 4rem;
            }



            .sv-card {
                border-radius: 0 !important;
            }

            .sv-card-body {
                padding: 0.75rem 0.65rem;
            }

            .sv-card-name {
                font-size: 0.85rem;
                margin-bottom: 0.25rem;
                line-height: 1.3;
            }

            .sv-card-desc {
                font-size: 0.72rem;
                margin-bottom: 0.5rem;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                line-height: 1.35;
            }

            .sv-card-cat {
                font-size: 0.55rem;
                padding: 0.18rem 0.4rem;
                margin-bottom: 0.35rem;
            }

            .sv-card-link {
                font-size: 0.68rem !important;
                padding: 0.5rem 0 0 0 !important;
                border-top: 1px solid #F1F5F9 !important;
                background: transparent !important;
                box-shadow: none !important;
            }

            .sv-card-link svg {
                width: 12px;
                height: 12px;
            }

            .sv-card-badge-top {
                top: 6px;
                left: 6px;
                right: 6px;
            }

            .sv-card-rating-badge {
                font-size: 0.6rem;
                padding: 2px 6px;
            }

            .sv-card-price-badge {
                font-size: 0.65rem;
                padding: 2px 6px;
            }

            .sv-cta-premium {
                padding: 3.5rem 1rem;
            }

            .sv-cta-btns {
                flex-direction: column;
                width: 100%;
            }

            .btn-primary-v2,
            .btn-outline-v2 {
                width: 100%;
                justify-content: center;
            }
        }

        /* ═══ SKELETON SHIMMER LOADING (PERSIS LAYOUT PRODUK) ═══ */
        .sv-skeleton-container {
            width: 100%;
            margin-top: 1.5rem;
        }

        .sv-skeleton-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            width: 100%;
        }

        @media (max-width: 1024px) {
            .sv-skeleton-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            .sv-skeleton-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
                margin-top: 0.5rem;
            }
        }

        .sv-skeleton-card {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.7);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        @media (max-width: 640px) {
            .sv-skeleton-card {
                border-radius: 14px;
            }
        }

        .sv-shimmer {
            background: linear-gradient(90deg, #F1F5F9 0%, #E2E8F0 50%, #F1F5F9 100%);
            background-size: 200% 100%;
            animation: svShimmer 1.4s ease-in-out infinite;
        }

        @keyframes svShimmer {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        .sv-skel-img {
            width: 100%;
            aspect-ratio: 4/3;
            min-height: 180px;
        }

        @media (max-width: 640px) {
            .sv-skel-img {
                min-height: 120px;
            }
        }

        .sv-skel-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        @media (max-width: 640px) {
            .sv-skel-body {
                padding: 0.875rem;
            }
        }

        .sv-skel-cat {
            width: 75px;
            height: 14px;
            border-radius: 20px;
            margin-bottom: 0.75rem;
        }

        @media (max-width: 640px) {
            .sv-skel-cat {
                width: 55px;
                height: 11px;
                margin-bottom: 0.4rem;
            }
        }

        .sv-skel-title-1 {
            width: 92%;
            height: 16px;
            border-radius: 5px;
            margin-bottom: 0.45rem;
        }

        .sv-skel-title-2 {
            width: 65%;
            height: 16px;
            border-radius: 5px;
            margin-bottom: 0.85rem;
        }

        @media (max-width: 640px) {
            .sv-skel-title-1 {
                height: 13px;
                margin-bottom: 0.3rem;
            }

            .sv-skel-title-2 {
                height: 13px;
                margin-bottom: 0.6rem;
            }
        }

        .sv-skel-desc-1 {
            width: 100%;
            height: 11px;
            border-radius: 4px;
            margin-bottom: 0.35rem;
        }

        .sv-skel-desc-2 {
            width: 78%;
            height: 11px;
            border-radius: 4px;
            margin-bottom: 1rem;
        }

        @media (max-width: 640px) {
            .sv-skel-desc-1 {
                height: 9px;
                margin-bottom: 0.25rem;
            }

            .sv-skel-desc-2 {
                height: 9px;
                margin-bottom: 0.75rem;
            }
        }

        .sv-skel-link {
            width: 75px;
            height: 12px;
            border-radius: 4px;
            margin-top: auto;
            padding-top: 0.75rem;
            border-top: 1px solid #F1F5F9;
        }

        @media (max-width: 640px) {
            .sv-skel-link {
                width: 60px;
                height: 10px;
            }
        }

        .sv-infinite-end {
            padding: 3rem 0 1rem;
            text-align: center;
            color: #94A3B8;
            font-size: 0.8125rem;
            font-weight: 500;
            font-family: var(--font);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .sv-infinite-end::before,
        .sv-infinite-end::after {
            content: '';
            height: 1px;
            width: 60px;
            background: #E2E8F0;
        }

        .sv-card.sv-fade-in {
            animation: svCardFadeIn 0.35s ease-out forwards;
        }

        @keyframes svCardFadeIn {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    @php
        $currentCat = $activeCategory ?? ($categories->firstWhere('slug', request('category')));
    @endphp

    {{-- ═══ PAGE HERO (Breadcrumb) ═══ --}}
    @php
        $rawHeroLabel = $currentCat ? $currentCat->name : ($settings['page_product_hero_label'] ?? 'Layanan Kami');
        $lowerLabel = strtolower(trim($rawHeroLabel));
        if (str_contains($lowerLabel, 'produk') || str_contains($lowerLabel, 'katalog') || $lowerLabel === 'layanan kami' || $lowerLabel === 'layanan & produk' || empty($lowerLabel)) {
            $pageHeroTitle = 'Layanan Kami';
        } else {
            $pageHeroTitle = (ctype_upper(str_replace([' ', '&', '-', '_', '/'], '', $rawHeroLabel))) ? ucwords(strtolower($rawHeroLabel)) : $rawHeroLabel;
        }

        $crumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
        ];
        if ($currentCat) {
            $crumbs[] = ['label' => 'Layanan', 'url' => route('products')];
            $crumbs[] = ['label' => $currentCat->name];
        } else {
            $crumbs[] = ['label' => 'Layanan'];
        }
    @endphp
    @include('components.page-hero', [
        'pageTitle'          => $pageHeroTitle,
        'heroSettingPrefix'  => 'services',
        'crumbs'             => $crumbs,
    ])

    {{-- ═══ PRODUCTS GRID WITH UNIFIED 1-ROW INDUSTRIAL SEARCH & FILTER BAR ═══ --}}
    <section class="sv-section">
        <div class="sv-unified-bar-wrap">
            <div class="sv-unified-bar">
                {{-- Category Filter Dropdown (Geometric Industrial) --}}
                <div class="sv-cat-unified-dropdown" id="svCategoryDropdown">
                    <button type="button" class="sv-cat-unified-btn" id="svCatToggleBtn" aria-haspopup="true"
                        aria-expanded="false" title="Pilih Kategori">
                        <svg class="sv-filter-icon" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="4" y1="6" x2="20" y2="6" />
                            <line x1="4" y1="12" x2="14" y2="12" />
                            <line x1="4" y1="18" x2="18" y2="18" />
                        </svg>
                        <span class="sv-cat-btn-text">
                            {{ $currentCat ? $currentCat->name : 'Semua Kategori' }}
                        </span>
                        <span class="sv-cat-badge-count">
                            {{ $currentCat ? $currentCat->services()->where('is_active', true)->count() : \App\Models\Service::active()->count() }}
                        </span>
                        <svg class="sv-cat-chevron" width="12" height="12" fill="none" stroke="currentColor"
                            stroke-width="2.5" viewBox="0 0 24 24">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>

                    <div class="sv-cat-dropdown-menu-bridge"></div>

                    <div class="sv-cat-dropdown-menu" id="svCatMenu" role="menu">
                        <div class="sv-cat-menu-header">Kategori Layanan</div>
                        <ul class="sv-cat-list">
                            <li>
                                <a href="{{ route('products') }}"
                                    class="sv-cat-item-link {{ !$currentCat ? 'is-active' : '' }}" role="menuitem">
                                    <span class="sv-cat-item-name">
                                        @if(!$currentCat)
                                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"
                                                viewBox="0 0 24 24">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        @endif
                                        Semua Kategori
                                    </span>
                                    <span class="sv-cat-item-count">{{ \App\Models\Service::active()->count() }}</span>
                                </a>
                            </li>
                            @foreach($categories as $cat)
                                @php
                                    $catCount = $cat->services()->where('is_active', true)->count();
                                    $isActive = ($currentCat && $currentCat->slug === $cat->slug);
                                @endphp
                                <li>
                                    <a href="{{ route('products.category', $cat->slug) }}"
                                        class="sv-cat-item-link {{ $isActive ? 'is-active' : '' }}" role="menuitem">
                                        <span class="sv-cat-item-name">
                                            @if($isActive)
                                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"
                                                    viewBox="0 0 24 24">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            @endif
                                            {{ $cat->name }}
                                        </span>
                                        <span class="sv-cat-item-count">{{ $catCount }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Unified Search Form --}}
                <form id="productSearchForm" class="sv-unified-search-form"
                    onsubmit="event.preventDefault(); window.triggerSearch();">
                    <svg class="sv-search-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"
                        viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" id="productSearchInput" class="sv-unified-search-input"
                        placeholder="Cari car lift, tyre changer, spooring, balancer, compressor..." value="{{ request('q') }}"
                        autocomplete="off">
                    <button type="button" id="productSearchClear" class="sv-search-clear" title="Hapus pencarian">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                    <button type="submit" class="sv-unified-search-btn">
                        <span>Cari</span>
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <div class="sv-grid-header">
            <p class="sv-grid-count">
                Menampilkan <strong>{{ $services->firstItem() ?? 0 }}-{{ $services->lastItem() ?? 0 }}</strong>
                dari <strong>{{ $services->total() }}</strong> layanan
            </p>
        </div>

        <div class="sv-grid" id="productsGrid">
            @include('services._items', ['services' => $services])
        </div>

        {{-- Infinite Scroll Sentinel & Loading Indicator --}}
        <div id="infiniteSentinel" style="height: 20px; margin-top: 1.5rem;"></div>

        {{-- Skeleton Shimmer Loading (Persis Layout Produk Asli, Mobile-Friendly) --}}
        <div id="infiniteSkeleton" class="sv-skeleton-container" style="display: none;">
            <div class="sv-skeleton-grid">
                @for($k = 0; $k < 6; $k++)
                    <div class="sv-skeleton-card">
                        <div class="sv-skel-img sv-shimmer"></div>
                        <div class="sv-skel-body">
                            <div class="sv-skel-cat sv-shimmer"></div>
                            <div class="sv-skel-title-1 sv-shimmer"></div>
                            <div class="sv-skel-title-2 sv-shimmer"></div>
                            <div class="sv-skel-desc-1 sv-shimmer"></div>
                            <div class="sv-skel-desc-2 sv-shimmer"></div>
                            <div class="sv-skel-link sv-shimmer"></div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <div id="infiniteEnd" class="sv-infinite-end"
            style="{{ !$services->hasMorePages() && $services->total() > 0 ? 'display:flex;' : 'display:none;' }}">
            <span>Semua layanan telah ditampilkan</span>
        </div>
    </section>


    @push('scripts')

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // 1. Kategori Dropdown Toggle
                const catWrap = document.getElementById('svCategoryDropdown');
                const catBtn = document.getElementById('svCatToggleBtn');
                if (catWrap && catBtn) {
                    catBtn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        const isOpen = catWrap.classList.toggle('is-open');
                        catBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    });
                    document.addEventListener('click', function (e) {
                        if (!catWrap.contains(e.target)) {
                            catWrap.classList.remove('is-open');
                            catBtn.setAttribute('aria-expanded', 'false');
                        }
                    });
                }

                // 2. INFINITE SCROLLING & LIVE SEARCH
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
                let currentSearch = @json(request('q', ''));

                function updateClearButton() {
                    if (searchClear && searchInput) {
                        searchClear.style.display = searchInput.value.trim().length > 0 ? 'inline-flex' : 'none';
                    }
                }
                updateClearButton();

                // Fetch products (for search or initial page reset)
                window.triggerSearch = function () {
                    const query = searchInput ? searchInput.value.trim() : '';
                    currentSearch = query;
                    updateClearButton();

                    // Update browser URL query param without reload
                    const url = new URL(window.location.href);
                    if (query) {
                        url.searchParams.set('q', query);
                    } else {
                        url.searchParams.delete('q');
                    }
                    url.searchParams.delete('page');
                    window.history.replaceState({}, '', url.toString());

                    // Perform AJAX request
                    url.searchParams.set('ajax', '1');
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
                        searchDebounceTimer = setTimeout(window.triggerSearch, 350);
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

                // Infinite Scroll IntersectionObserver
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