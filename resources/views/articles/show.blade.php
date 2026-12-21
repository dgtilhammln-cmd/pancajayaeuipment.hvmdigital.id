@extends('layouts.app')
@section('content')

    <style>
        :root {
            --ars-bg: #ffffff;
            --ars-surface: #F8FAFC;
            --ars-border: #E2E8F0;
            --ars-border-soft: #EEF2F6;
            --ars-text: #0F172A;
            --ars-body: #334155;
            --ars-muted: #64748B;
            --ars-blue: #0084FF;
            --ars-blue-soft: #EAF4FF;
            --ars-font: 'Montserrat', sans-serif;
            --ars-ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ars-page {
            background: var(--ars-bg);
            font-family: var(--ars-font);
            color: var(--ars-text);
            padding: 2rem 1.5rem 4.5rem;
        }

        .ars-wrap {
            max-width: 840px;
            margin: 0 auto;
        }

        /* ════ BREADCRUMB ════ */
        .ars-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.45rem;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--ars-muted);
            margin-bottom: 1.5rem;
        }

        .ars-breadcrumb a {
            color: var(--ars-muted);
            text-decoration: none !important;
            transition: color 0.2s;
        }

        .ars-breadcrumb a:hover {
            color: var(--ars-blue);
        }

        .ars-breadcrumb-sep {
            opacity: 0.45;
        }

        .ars-breadcrumb-current {
            color: var(--ars-text);
            font-weight: 600;
        }

        /* ════ HEADER ════ */
        .ars-header {
            margin-bottom: 2rem;
        }

        .ars-meta-top {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem 1rem;
            margin-bottom: 1.125rem;
        }

        .ars-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: var(--ars-blue-soft);
            color: var(--ars-text);
            border: 1px solid rgba(0, 132, 255, 0.18);
            border-radius: 9999px;
            padding: 0.3rem 0.85rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .ars-pill-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ars-blue);
            flex-shrink: 0;
        }

        .ars-meta-info {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.45rem;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--ars-muted);
        }

        .ars-title {
            font-size: clamp(1.65rem, 3.2vw, 2.45rem);
            font-weight: 600;
            line-height: 1.24;
            letter-spacing: -0.025em;
            color: var(--ars-text);
            margin: 0 0 1rem;
        }

        .ars-excerpt {
            font-size: 1.03rem;
            line-height: 1.7;
            color: #475569;
            margin: 0 0 1.5rem;
        }

        .ars-author-bar {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--ars-border-soft);
        }

        .ars-author-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--ars-surface);
            border: 1px solid var(--ars-border);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            padding: 4px;
        }

        .ars-author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .ars-author-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--ars-text);
            line-height: 1.3;
        }

        .ars-author-sub {
            font-size: 0.75rem;
            color: var(--ars-muted);
        }

        /* ════ FEATURED IMAGE ════ */
        .ars-cover {
            margin: 0 0 2rem;
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid var(--ars-border-soft);
            background: var(--ars-surface);
        }

        .ars-cover img {
            width: 100%;
            height: auto;
            max-height: 480px;
            object-fit: cover;
            display: block;
        }

        /* ════ TL;DR BOX ════ */
        .ars-tldr {
            background: var(--ars-blue-soft);
            border: 1px solid rgba(0, 132, 255, 0.16);
            border-radius: 18px;
            padding: 1.25rem 1.4rem;
            margin-bottom: 1.75rem;
        }

        .ars-tldr-head {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--ars-blue);
            margin-bottom: 0.55rem;
        }

        .ars-tldr p {
            margin: 0;
            font-size: 0.9375rem;
            line-height: 1.68;
            color: var(--ars-text);
        }

        /* ════ TOC ════ */
        .ars-toc {
            background: var(--ars-surface);
            border: 1px solid var(--ars-border-soft);
            border-radius: 18px;
            margin-bottom: 2.25rem;
            overflow: hidden;
        }

        .ars-toc-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.35rem;
            cursor: pointer;
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--ars-text);
            list-style: none;
            user-select: none;
        }

        .ars-toc-summary::-webkit-details-marker {
            display: none;
        }

        .ars-toc[open] .ars-toc-chevron {
            transform: rotate(180deg);
        }

        .ars-toc-chevron {
            color: var(--ars-blue);
            transition: transform 0.25s var(--ars-ease);
        }

        .ars-toc-body {
            padding: 0 1.35rem 1.15rem;
            border-top: 1px solid var(--ars-border-soft);
        }

        .ars-toc-body ul {
            margin: 0.85rem 0 0;
            padding-left: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .ars-toc-body li a {
            font-size: 0.875rem;
            color: var(--ars-body);
            text-decoration: none !important;
            line-height: 1.5;
            display: inline-flex;
            align-items: baseline;
            gap: 0.4rem;
            transition: color 0.2s;
        }

        .ars-toc-num {
            font-weight: 600;
            color: var(--ars-text);
            flex-shrink: 0;
        }

        .ars-toc-body li a:hover {
            color: var(--ars-blue);
        }

        /* ════ ARTICLE CONTENT TYPOGRAPHY ════ */
        .ars-content {
            font-size: 1rem;
            line-height: 1.82;
            color: var(--ars-body);
        }

        .ars-content h2 {
            font-size: clamp(1.25rem, 2.2vw, 1.5rem);
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--ars-text);
            margin: 2.25rem 0 0.85rem;
            line-height: 1.32;
            scroll-margin-top: 90px;
        }

        .ars-content h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--ars-text);
            margin: 1.65rem 0 0.65rem;
            line-height: 1.38;
            scroll-margin-top: 90px;
        }

        .ars-content p {
            margin: 0 0 1.15rem;
        }

        .ars-content ul,
        .ars-content ol {
            margin: 0 0 1.25rem;
            padding-left: 1.35rem;
        }

        .ars-content li {
            margin-bottom: 0.45rem;
        }

        .ars-content strong {
            color: var(--ars-text);
            font-weight: 600;
        }

        .ars-content a {
            color: var(--ars-blue);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .ars-content blockquote {
            margin: 1.5rem 0;
            padding: 1rem 1.25rem;
            background: var(--ars-surface);
            border-left: 3px solid var(--ars-blue);
            border-radius: 0 14px 14px 0;
            color: var(--ars-text);
            font-style: italic;
        }

        .ars-content img {
            max-width: 100%;
            height: auto;
            border-radius: 16px;
            margin: 1.5rem 0;
        }

        .ars-content .ars-table-scroll {
            overflow-x: auto;
            margin: 1.5rem 0;
            border-radius: 14px;
            border: 1px solid var(--ars-border);
        }

        .ars-content table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        .ars-content th,
        .ars-content td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--ars-border);
            text-align: left;
        }

        .ars-content th {
            background: var(--ars-surface);
            font-weight: 600;
            color: var(--ars-text);
        }

        /* ════ CTA CARD ════ */
        .ars-cta-card {
            margin: 2.75rem 0 2rem;
            background: var(--ars-surface);
            border: 1px solid var(--ars-border-soft);
            border-radius: 22px;
            padding: 1.75rem;
        }

        .ars-cta-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--ars-text);
            margin: 0.75rem 0 0.5rem;
            letter-spacing: -0.015em;
        }

        .ars-cta-desc {
            font-size: 0.92rem;
            line-height: 1.65;
            color: var(--ars-muted);
            margin: 0 0 1.25rem;
        }

        .ars-cta-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .ars-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: var(--ars-blue);
            color: #ffffff !important;
            border: 1px solid var(--ars-blue);
            border-radius: 9999px;
            padding: 0.75rem 1.45rem;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: var(--ars-font);
            cursor: pointer;
            text-decoration: none !important;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 8px 20px rgba(0, 132, 255, 0.22);
        }

        .ars-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(0, 132, 255, 0.28);
        }

        .ars-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: #ffffff;
            color: var(--ars-text) !important;
            border: 1px solid var(--ars-border);
            border-radius: 9999px;
            padding: 0.75rem 1.45rem;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: var(--ars-font);
            text-decoration: none !important;
            transition: border-color 0.2s, color 0.2s;
        }

        .ars-btn-outline:hover {
            border-color: var(--ars-blue);
            color: var(--ars-blue) !important;
        }

        /* ════ E-E-A-T CARD ════ */
        .ars-eeat {
            background: #ffffff;
            border: 1px solid var(--ars-border);
            border-radius: 18px;
            padding: 1.35rem 1.5rem;
            margin-bottom: 2rem;
        }

        .ars-eeat-top {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            margin-bottom: 0.75rem;
        }

        .ars-eeat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid var(--ars-border);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 4px;
            flex-shrink: 0;
        }

        .ars-eeat-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .ars-eeat-desc {
            margin: 0;
            font-size: 0.85rem;
            line-height: 1.65;
            color: var(--ars-muted);
        }

        /* ════ FAQ ════ */
        .ars-faq {
            margin: 2.25rem 0;
        }

        .ars-faq-heading {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--ars-text);
            margin: 0 0 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .ars-faq-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .ars-faq-item {
            background: var(--ars-surface);
            border: 1px solid var(--ars-border-soft);
            border-radius: 16px;
            overflow: hidden;
        }

        .ars-faq-item summary {
            padding: 1rem 1.25rem;
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--ars-text);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            list-style: none;
        }

        .ars-faq-item summary::-webkit-details-marker {
            display: none;
        }

        .ars-faq-item[open] .ars-faq-chevron {
            transform: rotate(180deg);
        }

        .ars-faq-chevron {
            color: var(--ars-blue);
            flex-shrink: 0;
            transition: transform 0.25s var(--ars-ease);
        }

        .ars-faq-answer {
            padding: 0 1.25rem 1.1rem;
            font-size: 0.875rem;
            line-height: 1.7;
            color: var(--ars-muted);
        }

        /* ════ TAGS & SHARE ════ */
        .ars-tags {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin: 2rem 0 1.25rem;
        }

        .ars-tag-label,
        .ars-share-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--ars-muted);
            margin-right: 0.25rem;
        }

        .ars-tag {
            background: var(--ars-surface);
            border: 1px solid var(--ars-border);
            border-radius: 9999px;
            padding: 0.28rem 0.78rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--ars-body);
        }

        .ars-share {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--ars-border-soft);
        }

        .ars-share-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.42rem 0.85rem;
            border-radius: 9999px;
            border: 1px solid var(--ars-border);
            background: #ffffff;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: var(--ars-font);
            text-decoration: none !important;
            cursor: pointer;
            transition: transform 0.2s, border-color 0.2s;
        }

        .ars-share-btn:hover {
            transform: translateY(-1px);
        }

        /* ════ RELATED SECTIONS (MATCHING /articles CARDS) ════ */
        .ars-related-section {
            background: var(--ars-bg);
            border-top: 1px solid var(--ars-border-soft);
            padding: 3.5rem 1.5rem;
        }

        .ars-related-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .ars-related-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .ars-related-title {
            font-size: clamp(1.3rem, 2vw, 1.55rem);
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--ars-text);
            margin: 0;
        }

        .ars-related-all {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--ars-blue);
            text-decoration: none !important;
            white-space: nowrap;
        }

        .ars-related-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.5rem;
        }

        .ars-related-grid.is-four {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.25rem;
        }

        .ars-card {
            background: var(--ars-surface);
            border: 1px solid var(--ars-border-soft);
            border-radius: 20px;
            padding: 1.125rem;
            display: flex;
            flex-direction: column;
            text-decoration: none !important;
            transition: transform 0.3s var(--ars-ease), box-shadow 0.3s var(--ars-ease), border-color 0.3s var(--ars-ease);
        }

        .ars-card:hover {
            transform: translateY(-4px);
            border-color: rgba(0, 132, 255, 0.28);
            box-shadow: 0 16px 34px rgba(0, 132, 255, 0.08);
        }

        .ars-card-img {
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #EAF4FF 0%, #DBEAFE 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ars-blue);
        }

        .ars-card-img.is-square {
            aspect-ratio: 1 / 1;
            background: #ffffff;
            border: 1px solid var(--ars-border-soft);
        }

        .ars-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.45s var(--ars-ease);
        }

        .ars-card:hover .ars-card-img img {
            transform: scale(1.04);
        }

        .ars-card-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            align-self: flex-start;
            background: #ffffff;
            border: 1px solid var(--ars-border);
            border-radius: 9999px;
            padding: 0.28rem 0.78rem;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--ars-text);
            margin-bottom: 0.75rem;
        }

        .ars-card-title {
            font-size: 1.03rem;
            font-weight: 600;
            line-height: 1.38;
            color: var(--ars-text);
            margin: 0 0 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.2s;
        }

        .ars-card:hover .ars-card-title {
            color: var(--ars-blue);
        }

        .ars-card-excerpt {
            font-size: 0.84rem;
            line-height: 1.6;
            color: var(--ars-muted);
            margin: 0 0 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .ars-card-meta {
            margin-top: auto;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--ars-muted);
        }

        /* ════ RESPONSIVE ════ */
        @media (max-width: 960px) {
            .ars-related-grid,
            .ars-related-grid.is-four {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 1.25rem;
            }
        }

        @media (max-width: 639px) {
            .ars-page {
                padding: 1.25rem 1rem 3rem;
            }

            .ars-cover {
                border-radius: 18px;
                margin-bottom: 1.5rem;
            }

            .ars-cta-card {
                padding: 1.25rem;
                border-radius: 18px;
            }

            .ars-cta-actions {
                flex-direction: column;
            }

            .ars-btn-primary,
            .ars-btn-outline {
                width: 100%;
            }

            .ars-related-section {
                padding: 2.5rem 1rem;
            }

            .ars-related-grid,
            .ars-related-grid.is-four {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .ars-related-head {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
    </style>

    @php
        $companyName = \App\Models\Setting::get('company_name', 'Panca Jaya Equipment');
        $headerLogo = $settings['logo'] ?? \App\Models\Setting::get('logo');
        $shareUrl = urlencode(url()->current());
        $shareTitle = urlencode($article->title);
    @endphp

    <article class="ars-page">
        <div class="ars-wrap">

            {{-- Breadcrumb --}}
            <nav class="ars-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span class="ars-breadcrumb-sep">/</span>
                <a href="{{ route('articles') }}">Artikel</a>
                <span class="ars-breadcrumb-sep">/</span>
                <span class="ars-breadcrumb-current">{{ Str::limit($article->title, 48) }}</span>
            </nav>

            {{-- Header --}}
            <header class="ars-header" data-aos="fade-up">
                <div class="ars-meta-top">
                    @if($article->category)
                        <span class="ars-pill">
                            <span class="ars-pill-dot"></span>
                            {{ $article->category }}
                        </span>
                    @endif
                    <div class="ars-meta-info">
                        <span>Diterbitkan {{ $article->formatted_date }}</span>
                        @if($article->updated_at)
                            <span>&bull;</span>
                            <span>Diperbarui {{ $article->updated_at->translatedFormat('d F Y') }}</span>
                        @endif
                        <span>&bull;</span>
                        <span>{{ $readTime ?? $article->read_time }} min baca</span>
                        <span>&bull;</span>
                        <span>{{ number_format($article->views, 0, ',', '.') }} dibaca</span>
                    </div>
                </div>

                <h1 class="ars-title">{{ $article->title }}</h1>

                @if(!empty($article->excerpt))
                    <p class="ars-excerpt">{{ $article->excerpt }}</p>
                @endif

                <div class="ars-author-bar">
                    <div class="ars-author-avatar">
                        @if(!empty($headerLogo))
                            <img src="{{ asset('storage/' . $headerLogo) }}" alt="{{ $companyName }}">
                        @else
                            <span style="color:var(--ars-blue);font-weight:700;font-size:0.9rem;">PJE</span>
                        @endif
                    </div>
                    <div>
                        <div class="ars-author-name">{{ $article->author ?? 'Tim Teknis ' . $companyName }}</div>
                        <div class="ars-author-sub">{{ $companyName }}</div>
                    </div>
                </div>
            </header>

            {{-- Cover Image --}}
            @if($article->image)
                <div class="ars-cover" data-aos="fade-up">
                    <img src="{{ asset('storage/' . $article->image) }}"
                         alt="{{ $article->alt_text ?? $article->title }}"
                         width="1200" height="630"
                         loading="eager" fetchpriority="high">
                </div>
            @endif

            {{-- TL;DR / Key Takeaways --}}
            @if(!empty($article->key_summary))
                <div class="ars-tldr" data-aos="fade-up">
                    <div class="ars-tldr-head">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/>
                            <path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/>
                        </svg>
                        Ringkasan Utama
                    </div>
                    <p>{{ $article->key_summary }}</p>
                </div>
            @endif

            {{-- Table of Contents (collapsed by default) --}}
            @if($article->show_toc && count($article->toc) > 0)
                <details class="ars-toc" data-aos="fade-up">
                    <summary class="ars-toc-summary">
                        <span>Daftar Isi</span>
                        <svg class="ars-toc-chevron" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </summary>
                    <nav class="ars-toc-body" aria-label="Daftar isi">
                        @php
                            $tocH2 = 0;
                            $tocH3 = 0;
                        @endphp
                        <ul>
                            @foreach($article->toc as $item)
                                @php
                                    $rawText = trim((string) ($item['text'] ?? ''));
                                    $hasNumber = preg_match('/^(\d+(?:\.\d+)*)\s*[\.\)\-\:]?\s+(.+)$/u', $rawText, $numMatch);
                                    $hasLetter = !$hasNumber && (int)$item['level'] === 3 && preg_match('/^([a-zA-Z])\s*[\.\)]\s+(.+)$/u', $rawText, $letMatch);
                                    if ($hasNumber) {
                                        $displayNum = str_contains($numMatch[1], '.') ? $numMatch[1] : ($numMatch[1] . '.');
                                        $displayText = trim($numMatch[2]);
                                        if ((int)$item['level'] === 2) {
                                            $tocH2 = (int) explode('.', $numMatch[1])[0];
                                            $tocH3 = 0;
                                        } else {
                                            $tocH3++;
                                        }
                                    } elseif ($hasLetter) {
                                        $tocH3++;
                                        $displayNum = strtolower($letMatch[1]) . '.';
                                        $displayText = trim($letMatch[2]);
                                    } else {
                                        if ((int)$item['level'] === 2) {
                                            $tocH2++;
                                            $tocH3 = 0;
                                            $displayNum = $tocH2 . '.';
                                        } else {
                                            $tocH3++;
                                            $displayNum = chr(96 + (($tocH3 - 1) % 26) + 1) . '.';
                                        }
                                        $displayText = $rawText;
                                    }
                                @endphp
                                <li style="padding-left:{{ max(0, ($item['level'] - 2)) * 1 }}rem;">
                                    <a href="#{{ $item['id'] }}">
                                        <span class="ars-toc-num">{{ $displayNum }}</span>
                                        <span>{{ $displayText }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </details>
            @endif

            {{-- Body Content --}}
            <div class="ars-content">
                {!! $article->content_with_toc_ids !!}
            </div>

            {{-- Contextual Product CTA --}}
            <div class="ars-cta-card" data-aos="fade-up">
                <h2 class="ars-cta-title" style="margin-top:0;">Butuh Rekomendasi Alat Bengkel yang Tepat?</h2>
                <p class="ars-cta-desc">
                    Tim {{ $companyName }} siap membantu konsultasi pemilihan unit, spesifikasi daya, penawaran harga resmi, hingga pengiriman dan instalasi ke seluruh Indonesia.
                </p>
                <div class="ars-cta-actions">
                    <button type="button"
                            onclick="openOrderModal('Artikel: ' + {{ json_encode($article->title) }})"
                            class="ars-btn-primary">
                        Konsultasi via WhatsApp
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <a href="{{ route('products') }}" class="ars-btn-outline">
                        Lihat Katalog Produk
                    </a>
                </div>
            </div>

            {{-- E-E-A-T Box --}}
            <div class="ars-eeat" data-aos="fade-up">
                <div class="ars-eeat-top">
                    <div class="ars-eeat-icon">
                        @if(!empty($headerLogo))
                            <img src="{{ asset('storage/' . $headerLogo) }}" alt="{{ $companyName }}">
                        @else
                            <span style="color:var(--ars-blue);font-weight:700;font-size:0.9rem;">PJE</span>
                        @endif
                    </div>
                    <div>
                        <div style="font-size:0.72rem;font-weight:700;color:var(--ars-blue);text-transform:uppercase;letter-spacing:0.08em;">Ditulis &amp; Ditinjau Tim Teknis</div>
                        <div style="font-size:0.95rem;font-weight:600;color:var(--ars-text);">{{ $article->author ?? 'Tim Teknis ' . $companyName }}</div>
                        @if($article->updated_at)
                            <div style="font-size:0.75rem;color:var(--ars-muted);margin-top:0.15rem;">
                                Ditinjau oleh Tim Teknis {{ $companyName }} &bull; Diperbarui {{ $article->updated_at->translatedFormat('d F Y') }}
                            </div>
                        @endif
                    </div>
                </div>
                <p class="ars-eeat-desc">
                    Disusun oleh tim teknis {{ $companyName }} yang berpengalaman sejak 2004 dalam penyediaan peralatan bengkel otomotif, kalibrasi, instalasi, serta dukungan suku cadang untuk bengkel resmi, umum, dan institusi pendidikan di Indonesia.
                </p>
            </div>

            {{-- FAQ --}}
            @if($article->faqs && count($article->faqs) > 0)
                <section class="ars-faq" aria-labelledby="ars-faq-heading" data-aos="fade-up">
                    <h2 id="ars-faq-heading" class="ars-faq-heading">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" style="color:var(--ars-blue);">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3M12 17h.01"/>
                        </svg>
                        Pertanyaan Umum (FAQ)
                    </h2>
                    <div class="ars-faq-list">
                        @foreach($article->faqs as $faq)
                            @if(!empty($faq['q']))
                                <details class="ars-faq-item">
                                    <summary>
                                        <span>{{ $faq['q'] }}</span>
                                        <svg class="ars-faq-chevron" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                            <polyline points="6 9 12 15 18 9"/>
                                        </svg>
                                    </summary>
                                    <div class="ars-faq-answer">{{ $faq['a'] ?? '' }}</div>
                                </details>
                            @endif
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- Tags --}}
            @if($article->tags && count($article->tags) > 0)
                <div class="ars-tags">
                    <span class="ars-tag-label">Topik:</span>
                    @foreach($article->tags as $tag)
                        <span class="ars-tag">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif

            {{-- Share --}}
            <div class="ars-share">
                <span class="ars-share-label">Bagikan:</span>
                <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" class="ars-share-btn" style="color:#16A34A;border-color:rgba(22,163,74,0.28);background:rgba(22,163,74,0.06);">
                    WhatsApp
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" class="ars-share-btn" style="color:#1877F2;border-color:rgba(24,119,242,0.28);background:rgba(24,119,242,0.06);">
                    Facebook
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" class="ars-share-btn" style="color:#0F172A;">
                    X
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" class="ars-share-btn" style="color:#0A66C2;border-color:rgba(10,102,194,0.28);background:rgba(10,102,194,0.06);">
                    LinkedIn
                </a>
                <button type="button" id="arsCopyLinkBtn" class="ars-share-btn" style="color:var(--ars-muted);">
                    Salin Link
                </button>
            </div>
        </div>
    </article>

    {{-- Related Products --}}
    @if(isset($relatedServices) && $relatedServices->count())
        <section class="ars-related-section">
            <div class="ars-related-inner">
                <div class="ars-related-head">
                    <h2 class="ars-related-title">Produk Bengkel Terkait</h2>
                    <a href="{{ route('products') }}" class="ars-related-all">
                        Semua Produk &rarr;
                    </a>
                </div>

                <div class="ars-related-grid is-four">
                    @foreach($relatedServices as $srv)
                        <a href="{{ route('products.show', $srv->slug) }}" class="ars-card" data-aos="fade-up">
                            <div class="ars-card-img is-square">
                                @if($srv->image)
                                    <img src="{{ asset('storage/' . $srv->image) }}" alt="{{ $srv->name }}" loading="lazy" style="object-fit:contain;padding:0.75rem;">
                                @else
                                    <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <polyline points="21 15 16 10 5 21"/>
                                    </svg>
                                @endif
                            </div>
                            @if($srv->category)
                                <span class="ars-card-pill">
                                    <span class="ars-pill-dot"></span>
                                    {{ $srv->category->name ?? 'Produk' }}
                                </span>
                            @endif
                            <h3 class="ars-card-title">{{ $srv->name }}</h3>
                            <p class="ars-card-excerpt">{{ Str::words(strip_tags($srv->excerpt ?? $srv->description), 14, '...') }}</p>
                            <div class="ars-card-meta" style="color:var(--ars-blue);font-weight:600;">Lihat Detail &rarr;</div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Related Articles --}}
    @if($related->count())
        <section class="ars-related-section">
            <div class="ars-related-inner">
                <div class="ars-related-head">
                    <h2 class="ars-related-title">Artikel Terkait Lainnya</h2>
                    <a href="{{ route('articles') }}" class="ars-related-all">
                        Semua Artikel &rarr;
                    </a>
                </div>

                <div class="ars-related-grid">
                    @foreach($related as $r)
                        <a href="{{ route('articles.show', $r->slug) }}" class="ars-card" data-aos="fade-up">
                            <div class="ars-card-img">
                                @if($r->image)
                                    <img src="{{ asset('storage/' . $r->image) }}" alt="{{ $r->alt_text ?? $r->title }}" loading="lazy">
                                @else
                                    <svg width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                        <polyline points="14 2 14 8 20 8"/>
                                        <line x1="16" y1="13" x2="8" y2="13"/>
                                        <line x1="16" y1="17" x2="8" y2="17"/>
                                    </svg>
                                @endif
                            </div>

                            @if($r->category)
                                <span class="ars-card-pill">
                                    <span class="ars-pill-dot"></span>
                                    {{ $r->category }}
                                </span>
                            @endif

                            <h3 class="ars-card-title">{{ $r->title }}</h3>
                            <p class="ars-card-excerpt">{{ Str::words(strip_tags($r->excerpt ?? $r->content), 14, '...') }}</p>
                            <div class="ars-card-meta">
                                {{ $r->formatted_date }} &bull; {{ $r->read_time }} min baca
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('components.client-marquee')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Wrap tables inside article content for clean mobile horizontal scroll
            document.querySelectorAll('.ars-content table').forEach((table) => {
                if (!table.parentElement.classList.contains('ars-table-scroll')) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'ars-table-scroll';
                    table.parentNode.insertBefore(wrapper, table);
                    wrapper.appendChild(table);
                }
            });

            // Copy link button
            const copyBtn = document.getElementById('arsCopyLinkBtn');
            if (copyBtn) {
                copyBtn.addEventListener('click', () => {
                    navigator.clipboard.writeText(window.location.href).then(() => {
                        copyBtn.textContent = 'Tersalin!';
                        setTimeout(() => { copyBtn.textContent = 'Salin Link'; }, 2000);
                    });
                });
            }
        });
    </script>

@endsection
