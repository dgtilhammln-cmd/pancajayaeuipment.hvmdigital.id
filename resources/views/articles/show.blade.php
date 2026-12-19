@extends('layouts.app')
@section('content')

<style>
/* ═══════════════════════════════════════
   DESIGN TOKENS — seragam dengan /about /products /gallery /articles
═══════════════════════════════════════ */
:root {
    --c-bg:      #ffffff;
    --c-surface: #F8FAFC;
    --c-card:    #ffffff;
    --c-border:  #E2E8F0;
    --c-text:    #0F172A;
    --c-muted:   #64748B;
    --c-accent:  #0F172A;
    --c-accent-hover: #1E293B;
    --c-white:   #ffffff;
    --font:      'Montserrat', sans-serif;
    --ease:      cubic-bezier(0.22, 1, 0.36, 1);
}
*, *::before, *::after { box-sizing: border-box; }
body { background: var(--c-bg); font-family: var(--font); color: var(--c-text); -webkit-font-smoothing: antialiased; }
img { display: block; }
a { text-decoration: none; color: inherit; }

/* ════ HERO — identik dengan semua page lain ════ */
.sv-hero-premium {
    position: relative;
    padding: calc(76px + 3rem) 1.5rem 3.5rem;
    background: #0F172A;
    overflow: hidden;
    border-bottom: 2px solid #0084ff;
}
.sv-hero-premium::before {
    content:''; position:absolute; top:-150px; right:-100px;
    width:500px; height:500px; border-radius:50%;
    background:radial-gradient(circle,rgba(0, 132, 255,0.12) 0%,transparent 70%);
    pointer-events:none;
}
.sv-hero-premium::after {
    content:''; position:absolute; bottom:-150px; left:-100px;
    width:600px; height:600px; border-radius:50%;
    background:radial-gradient(circle,rgba(0, 132, 255,0.08) 0%,transparent 70%);
    pointer-events:none;
}
.sv-hero-inner {
    max-width: 860px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
    color: #FFFFFF;
}

/* Breadcrumb — 100% identik */
.sv-breadcrumb {
    display:flex; align-items:center; gap:0.5rem;
    font-size:0.75rem; font-weight:500;
    color:rgba(255,255,255,0.7); margin-bottom:1.5rem; font-family:var(--font);
    flex-wrap: wrap;
}
.sv-breadcrumb a { color:rgba(255,255,255,0.7); text-decoration:none; transition:color 0.2s; }
.sv-breadcrumb a:hover { color:#FFFFFF; }
.sv-breadcrumb-sep { font-size:0.6rem; color:rgba(255,255,255,0.4); }
.sv-breadcrumb-current { color:#FFFFFF; font-weight:600; }

/* Category badge */
.ar-cat-badge {
    display:inline-flex; align-items:center; gap:0.375rem;
    font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.05em;
    background:#0084ff !important; color:#FFFFFF !important;
    padding:0.35rem 0.85rem; border-radius:2px !important;
    border:1px solid #0084ff !important;
    font-family:var(--font); margin-bottom:1.25rem;
}

/* Meta row */
.ar-meta-row {
    display:flex; align-items:center; gap:0.625rem;
    font-size:0.85rem; color:rgba(255,255,255,0.75) !important;
    font-family:var(--font); margin-bottom:1.25rem;
    flex-wrap:wrap;
}
.ar-meta-sep { opacity:0.5; color:rgba(255,255,255,0.6); }

/* Hero title */
.ar-hero-title {
    font-size:clamp(1.85rem, 3.8vw, 2.75rem);
    font-weight:800; line-height:1.28;
    letter-spacing:-0.02em; color:#FFFFFF !important;
    margin-bottom:1.25rem; font-family:var(--font);
    text-shadow:0 2px 12px rgba(0,0,0,0.4);
}

/* Hero excerpt */
.ar-hero-excerpt {
    font-size:1.05rem; font-weight:400;
    color:rgba(255,255,255,0.88) !important; line-height:1.75;
    max-width:760px;
}

/* Author row */
.ar-author-row {
    display:flex; align-items:center; gap:0.875rem;
    margin-top:2rem; padding-top:1.5rem;
    border-top:1px solid rgba(255,255,255,0.15) !important;
}
.ar-author-avatar {
    width:42px; height:42px;
    background:rgba(255,255,255,0.1);
    display:flex; align-items:center; justify-content:center;
    border-radius:2px; font-weight:800; color:#fff;
    font-size:1rem; flex-shrink:0; font-family:var(--font);
}
.ar-author-name {
    font-size:0.875rem; font-weight:700; color:#FFFFFF !important;
    font-family:var(--font); margin-bottom:0.125rem;
}
.ar-author-company {
    font-size:0.75rem; color:rgba(255,255,255,0.7) !important; font-family:var(--font);
}

/* ════ FEATURED IMAGE ════ */
.ar-featured-img {
    max-width: 960px;
    margin: 0 auto;
    padding: 0 1.5rem;
}
.ar-featured-img img {
    width:100%; height:auto; max-width:100%;
    border-radius:0 !important;
    border:1.5px solid var(--c-border);
    display:block;
    margin-top: 2.5rem;
}

/* ════ BODY LAYOUT ════ */
.ar-body-section {
    padding: 3.5rem 1.5rem 5rem;
    max-width: 860px;
    margin: 0 auto;
}

/* ════ TOC — elegant like FAQ ════ */
.ar-toc {
    background: var(--c-surface);
    border: 1.5px solid var(--c-border);
    border-radius: 0 !important;
    padding: 0;
    margin-bottom: 2.5rem;
    overflow: hidden;
    transition: border-color 0.3s;
}
.ar-toc:hover { border-color: #0084ff; }
.ar-toc-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.125rem 1.5rem;
    border-bottom: 1px solid var(--c-border);
    cursor: pointer; user-select: none;
}
.ar-toc-title {
    font-size:0.75rem; font-weight:700; text-transform:uppercase;
    letter-spacing:0.12em; color:#0F172A;
    display:flex; align-items:center; gap:0.5rem;
    font-family:var(--font); margin:0;
}
.ar-toc-title::before {
    content:''; width:4px; height:14px; background:#0084ff;
}
.ar-toc-body { padding: 1.25rem 1.5rem; }
.ar-toc ol {
    margin:0; padding-left:1.25rem;
    display:flex; flex-direction:column; gap:0.5rem;
}
.ar-toc li { list-style:decimal; }
.ar-toc a {
    font-size:0.875rem; font-weight:500; color:var(--c-muted);
    text-decoration:none; transition:color 0.2s; font-family:var(--font);
    display:flex; align-items:center; gap:0.375rem;
}
.ar-toc a:hover { color:#0084ff; }

/* ════ ARTICLE CONTENT ════ */
.ar-content {
    font-size:1rem; line-height:1.9;
    color:#334155; font-family:var(--font);
}
.ar-content h2 {
    font-size:1.45rem; font-weight:700; color:#0F172A;
    margin:2.75rem 0 1rem; letter-spacing:-0.02em;
    padding-top:0.5rem; border-left: 3px solid #0084ff; padding-left: 0.75rem;
}
.ar-content h3 {
    font-size:1.15rem; font-weight:700; color:#0F172A;
    margin:2rem 0 0.875rem; letter-spacing:-0.01em;
}
.ar-content p { margin:0 0 1.375rem; }
.ar-content ul, .ar-content ol {
    margin:0 0 1.375rem; padding-left:1.5rem;
}
.ar-content li { margin-bottom:0.4rem; }
.ar-content a { color:#0084ff; text-decoration:underline; text-underline-offset:3px; }
.ar-content blockquote {
    border-left:3px solid #0084ff;
    padding:1rem 1.375rem;
    background:#F8FAFC;
    margin:2rem 0; border-radius:0 !important;
    color:var(--c-muted); font-style:italic;
}
.ar-content code {
    background:rgba(15,23,42,0.06);
    border:1px solid #CBD5E1;
    padding:0.125rem 0.4rem; border-radius:2px !important;
    font-size:0.85em; color:#0F172A;
    font-family:'Fira Code', monospace;
}
.ar-content img {
    max-width:100%; border-radius:0 !important;
    margin:1.75rem 0; border:1px solid var(--c-border);
}
.ar-content strong { color:var(--c-text); font-weight:700; }

/* ════ AEO COMPONENTS (TABLES, TL;DR, STEPS, CTAs) ════ */
.ar-tldr-box {
    background: #F8FAFC;
    border: 1.5px solid var(--c-border);
    border-left: 4px solid #0084ff;
    padding: 1.5rem 1.75rem;
    margin-bottom: 2.25rem;
    border-radius: 0 !important;
}
.ar-tldr-header {
    font-size: 0.8125rem;
    font-weight: 700;
    color: #0F172A;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
    font-family: var(--font);
}
.ar-tldr-body p {
    font-size: 0.95rem;
    line-height: 1.75;
    color: #334155;
    margin: 0;
}

/* Responsive Table */
.ar-table-responsive {
    width: 100%;
    overflow-x: auto;
    margin: 2rem 0;
    border: 1.5px solid var(--c-border);
    -webkit-overflow-scrolling: touch;
    border-radius: 0 !important;
}
.ar-content table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9375rem;
    min-width: 550px;
    margin: 0;
    text-align: left;
}
.ar-content th {
    background: #0F172A;
    color: #FFFFFF !important;
    font-weight: 700;
    padding: 0.875rem 1.125rem;
    border: 1px solid #1E293B;
    font-family: var(--font);
}
.ar-content td {
    padding: 0.8125rem 1.125rem;
    border: 1px solid var(--c-border);
    color: #334155;
    font-family: var(--font);
}
.ar-content tr:nth-child(even) { background: #F8FAFC; }
.ar-content tr:hover { background: #F1F5F9; }

/* Numbered Steps / Prosedur */
.ar-content ol.ar-steps {
    list-style: none;
    counter-reset: step-counter;
    padding-left: 0;
    margin: 2rem 0;
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}
.ar-content ol.ar-steps > li {
    counter-increment: step-counter;
    position: relative;
    padding-left: 3rem;
    line-height: 1.75;
}
.ar-content ol.ar-steps > li::before {
    content: counter(step-counter);
    position: absolute;
    left: 0;
    top: 0;
    width: 2rem;
    height: 2rem;
    background: #0F172A;
    color: #FFFFFF;
    font-weight: 700;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border-left: 3px solid #0084ff;
}

/* Contextual Service Hub CTA */
.ar-service-cta-card {
    background: #F8FAFC;
    border: 1.5px solid var(--c-border);
    border-left: 4px solid #0084ff;
    padding: 2rem 2.25rem;
    margin: 3.5rem 0 2.5rem;
    border-radius: 0 !important;
}

/* Author Credentials Box (E-E-A-T) */
.ar-eeat-card {
    background: #F8FAFC;
    border: 1.5px solid var(--c-border);
    border-radius: 0 !important;
    padding: 1.75rem 2rem;
    margin-top: 3.5rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.ar-eeat-top {
    display: flex;
    align-items: center;
    gap: 1.25rem;
}
.ar-eeat-avatar {
    width: 52px;
    height: 52px;
    background: #FFFFFF;
    border: 1.5px solid var(--c-border);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 0 !important;
}
.ar-eeat-desc {
    font-size: 0.875rem;
    color: #475569;
    line-height: 1.65;
    border-top: 1px solid var(--c-border);
    padding-top: 0.875rem;
    margin: 0;
}

/* ════ FAQ ════ */
.ar-faq { margin-top:3rem; padding-top:2.5rem; border-top:1.5px solid var(--c-border); }
.ar-faq-title {
    font-size:1.25rem; font-weight:700; color:var(--c-text);
    margin:0 0 1.5rem; display:flex; align-items:center; gap:0.625rem;
    letter-spacing:-0.015em; font-family:var(--font);
}
.ar-faq-list { display:flex; flex-direction:column; gap:0.75rem; }
.ar-faq-item {
    background:var(--c-surface);
    border:1.5px solid var(--c-border);
    border-radius:0 !important; overflow:hidden;
    transition:border-color 0.3s;
}
.ar-faq-item:hover { border-color:#0084ff; }
.ar-faq-item[open] { border-color:#0084ff; background:#FFFFFF; }
.ar-faq-item summary {
    padding:1.1rem 1.25rem;
    font-size:0.95rem; font-weight:600; color:var(--c-text);
    cursor:pointer; list-style:none;
    display:flex; justify-content:space-between; align-items:center;
    gap:1rem; user-select:none; font-family:var(--font);
}
.ar-faq-item summary::-webkit-details-marker { display:none; }
.ar-faq-chevron { flex-shrink:0; transition:transform 0.3s var(--ease); color:#0084ff; }
.ar-faq-item[open] .ar-faq-chevron { transform:rotate(180deg); }
.ar-faq-answer {
    padding:0.875rem 1.25rem 1.25rem;
    border-top:1px solid var(--c-border);
    font-size:0.9rem; color:var(--c-muted);
    line-height:1.75; font-family:var(--font);
}

/* ════ TAGS & SHARE ════ */
.ar-tags {
    margin-top:2.5rem; padding-top:2rem;
    border-top:1px solid var(--c-border);
    display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;
}
.ar-tags-label {
    font-size:0.7rem; font-weight:700; color:var(--c-muted);
    text-transform:uppercase; letter-spacing:0.14em; font-family:var(--font);
}
.ar-tag {
    font-size:0.75rem; font-weight:600;
    background:var(--c-surface); border:1.5px solid var(--c-border);
    color:var(--c-muted); padding:0.3rem 0.875rem; border-radius:2px !important;
    transition:all 0.2s; font-family:var(--font);
}
.ar-tag:hover { border-color:#0084ff; color:#0084ff; }
.ar-share {
    margin-top:2rem; padding-top:2rem;
    border-top:1px solid var(--c-border);
    display:flex; align-items:center; gap:0.875rem; flex-wrap:wrap;
}
.ar-share-label {
    font-size:0.75rem; font-weight:700; color:var(--c-muted);
    text-transform:uppercase; letter-spacing:0.1em; font-family:var(--font);
}
.ar-share-btn {
    display:inline-flex; align-items:center; gap:0.4rem;
    font-size:0.8rem; font-weight:600;
    border:1.5px solid; padding:0.45rem 0.875rem;
    border-radius:2px !important; cursor:pointer; text-decoration:none !important;
    transition:all 0.25s; font-family:var(--font); white-space:nowrap;
}
.ar-share-btn:hover { opacity:0.8; transform:translateY(-1px); }

/* ════ RELATED ARTICLES (Identik dengan /articles) ════ */
.ar-related {
    padding:4.5rem 1.5rem;
    background:#F8FAFC;
    border-top:1.5px solid var(--c-border);
}
.ar-related-inner { max-width:1200px; margin:0 auto; }
.ar-related-header {
    display:flex; align-items:flex-end; justify-content:space-between;
    flex-wrap:wrap; gap:1rem; margin-bottom:2.25rem;
}
.ar-related-label {
    font-size:0.75rem; font-weight:700; letter-spacing:0.15em;
    text-transform:uppercase; color:#0084ff;
    display:flex; align-items:center; gap:0.5rem; margin-bottom:0.5rem;
    font-family:var(--font);
}
.ar-related-label::before {
    content:''; width:12px; height:2px; background:#0084ff;
}
.ar-related-title {
    font-size:clamp(1.5rem,2.5vw,2.25rem); font-weight:700;
    color:#0F172A; letter-spacing:-0.025em; font-family:var(--font); margin:0;
}
.ar-related-link {
    display:inline-flex; align-items:center; gap:0.375rem;
    font-size:0.85rem; font-weight:600; color:#0F172A;
    border:1.5px solid #CBD5E1; border-radius:2px !important;
    padding:0.6rem 1.25rem; transition:all 0.25s;
    font-family:var(--font); white-space:nowrap; background:#FFFFFF;
}
.ar-related-link:hover { border-color:#0084ff; color:#0084ff; }
.ar-related-grid {
    display:grid; grid-template-columns:repeat(3, 1fr); gap:1.75rem;
}
.ar-services-hub-grid {
    display:grid; grid-template-columns:repeat(4, 1fr); gap:1.5rem;
}
@media (max-width:1024px) {
    .ar-services-hub-grid { grid-template-columns:repeat(2, 1fr); gap:1.25rem; }
}
@media (max-width:600px) {
    .ar-services-hub-grid { grid-template-columns:1fr; gap:1.25rem; }
}
.ar-related-card {
    background:#FFFFFF; border:1.5px solid #E2E8F0 !important;
    border-radius:0 !important; overflow:hidden; display:flex;
    flex-direction:column; text-decoration:none !important;
    transition:transform 0.35s var(--ease), box-shadow 0.35s var(--ease), border-color 0.25s ease;
    box-shadow:0 4px 12px rgba(15, 23, 42, 0.04);
}
.ar-related-card:hover {
    border-color:#0084ff !important;
    transform:translateY(-6px) !important;
    box-shadow:0 12px 24px rgba(0, 132, 255, 0.15) !important;
}
.ar-related-card-img {
    width:100%; aspect-ratio:16/10; overflow:hidden;
    position:relative; background:#F1F5F9;
    border-bottom:1.5px solid #E2E8F0;
}
.ar-related-card-img img {
    width:100%; height:100%; object-fit:cover;
    border-radius:0 !important;
    transition:transform 0.55s var(--ease);
}
.ar-related-card:hover .ar-related-card-img img { transform:scale(1.05); }
.ar-related-card-badge {
    position:absolute; top:12px; left:12px;
    background:#0F172A; border:1px solid #334155;
    color:#FFFFFF; font-size:0.65rem; font-weight:700;
    text-transform:uppercase; letter-spacing:0.06em;
    padding:0.25rem 0.6rem; border-radius:2px !important;
    z-index:2; font-family:var(--font);
}
.ar-related-card-body {
    padding:1.25rem 1.25rem 1.5rem; display:flex;
    flex-direction:column; flex:1;
}
.ar-related-card-meta {
    display:flex; align-items:center; gap:0.4rem;
    font-size:0.75rem; color:#64748B; font-weight:500;
    margin-bottom:0.6rem; font-family:var(--font);
}
.ar-related-card-title {
    font-size:1rem; font-weight:700; color:#0F172A;
    line-height:1.45; font-family:var(--font); margin:0 0 0.5rem;
    display:-webkit-box; -webkit-line-clamp:2;
    -webkit-box-orient:vertical; overflow:hidden;
    transition:color 0.2s;
}
.ar-related-card:hover .ar-related-card-title { color:#0084ff; }
.ar-related-card-excerpt {
    font-size:0.8125rem; color:#64748B; line-height:1.6;
    margin:0 0 1rem; font-family:var(--font);
    display:-webkit-box; -webkit-line-clamp:2;
    -webkit-box-orient:vertical; overflow:hidden;
}
.ar-related-card-more {
    margin-top:auto; display:inline-flex; align-items:center;
    gap:0.35rem; font-size:0.8125rem; font-weight:700;
    color:#0084ff; font-family:var(--font);
}

/* ════ RESPONSIVE ════ */
@media (max-width:960px) {
    .ar-related-grid { grid-template-columns:repeat(2, 1fr); gap:1.25rem; }
}
@media (max-width:640px) {
    .sv-hero-premium { padding:calc(64px + 2rem) 1rem 2.5rem; }
    .ar-body-section { padding:2rem 1rem 3.5rem; }
    .ar-related { padding:3rem 1rem; }
    .ar-related-grid { grid-template-columns:1fr; gap:1.25rem; }
    .ar-related-header { flex-direction:column; align-items:flex-start; gap:0.75rem; }
    .ar-featured-img { padding:0 1rem; }
}
</style>

@php
    $_phSettings = \App\Models\Setting::getAllAsArray();
    $_candidateImages = array_filter([
        $_phSettings['page_hero_artikel_bg_image'] ?? null,
        $_phSettings['page_hero_global_bg_image'] ?? null,
        $_phSettings['breadcrumb_bg'] ?? null,
        $_phSettings['hero_bg_image'] ?? null,
    ], fn($v) => !empty(trim((string)$v)));
    $_phBgImage = !empty($_candidateImages) ? reset($_candidateImages) : null;
    $_phBgUrl = null;
    if ($_phBgImage) {
        if (str_starts_with($_phBgImage, 'http://') || str_starts_with($_phBgImage, 'https://')) {
            $_phBgUrl = $_phBgImage;
        } elseif (str_starts_with($_phBgImage, 'storage/')) {
            $_phBgUrl = asset($_phBgImage);
        } else {
            $_phBgUrl = asset('storage/' . ltrim($_phBgImage, '/'));
        }
    }
    $_phImgOp = (int)($_phSettings['page_hero_global_img_opacity'] ?? 85);
@endphp

{{-- ════ HERO ════ --}}
<section class="sv-hero-premium" style="position:relative; overflow:hidden;">
    @if($_phBgUrl)
        <div style="position:absolute; inset:0; background-image:url('{{ $_phBgUrl }}'); background-size:cover; background-position:center; opacity:{{ $_phImgOp / 100 }}; z-index:0;"></div>
        <div style="position:absolute; inset:0; background:rgba(15,23,42,0.88); z-index:1;"></div>
    @endif
    <div class="sv-hero-inner" style="position:relative; z-index:2; @if($_phBgUrl) color:#FFFFFF; @endif">

        {{-- Breadcrumb — identik dengan /products /about /gallery ════ --}}
        <nav class="sv-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" style="@if($_phBgUrl) color:rgba(255,255,255,0.7); @endif">Beranda</a>
            <span class="sv-breadcrumb-sep" style="@if($_phBgUrl) color:rgba(255,255,255,0.4); @endif">/</span>
            <a href="{{ route('articles') }}" style="@if($_phBgUrl) color:rgba(255,255,255,0.7); @endif">Artikel</a>
            <span class="sv-breadcrumb-sep" style="@if($_phBgUrl) color:rgba(255,255,255,0.4); @endif">/</span>
            <span class="sv-breadcrumb-current" style="@if($_phBgUrl) color:#FFFFFF; @endif">{{ Str::limit($article->title, 50) }}</span>
        </nav>

        @if($article->category)
        <div class="ar-cat-badge">{{ $article->category }}</div>
        @endif

        <div class="ar-meta-row">
            <span><strong>Diterbitkan:</strong> {{ $article->formatted_date }}</span>
            @if($article->updated_at && $article->updated_at->gt($article->published_at ?? $article->created_at))
            <span class="ar-meta-sep">·</span>
            <span><strong>Diperbarui:</strong> {{ $article->updated_at->translatedFormat('d F Y') }}</span>
            @endif
            <span class="ar-meta-sep">·</span>
            <span>{{ $readTime ?? $article->read_time }} menit baca</span>
            <span class="ar-meta-sep">·</span>
            <span>{{ number_format($article->views) }} views</span>
        </div>

        <h1 class="ar-hero-title">{{ $article->title }}</h1>
        <p class="ar-hero-excerpt">{{ $article->excerpt }}</p>

        <div class="ar-author-row">
            <div class="ar-author-avatar" style="background:transparent; width:42px; height:42px; overflow:hidden;">
            @if(!empty($settings['logo']))
                <img src="{{ asset('storage/'.$settings['logo']) }}" alt="{{ $companyName }}" style="width:100%; height:100%; object-fit:contain;">
            @else
                <span style="background:var(--c-accent); width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:800; font-size:1rem; border-radius:50%;">C</span>
            @endif
        </div>
            <div>
                <div class="ar-author-name">{{ $article->author ?? 'Tim ' . $companyName }}</div>
                <div class="ar-author-company">{{ $companyName }}</div>
            </div>
        </div>
    </div>
</section>

{{-- ════ FEATURED IMAGE ════ --}}
@if($article->image)
<div class="ar-featured-img">
    <img src="{{ asset('storage/' . $article->image) }}"
         alt="{{ $article->alt_text ?? $article->title }}"
         width="960" height="540"
         loading="eager" fetchpriority="high">
</div>
@endif

{{-- ════ ARTICLE BODY ════ --}}
<section class="ar-body-section">

    {{-- ════ AEO QUICK SUMMARY / TL;DR BOX ════ --}}
    @if(!empty($article->excerpt))
    <div class="ar-tldr-box">
        <div class="ar-tldr-header">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="color:#0084ff;">
                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
            </svg>
            Ringkasan Teknis (Key Takeaways)
        </div>
        <div class="ar-tldr-body">
            <p>{{ $article->excerpt }}</p>
        </div>
    </div>
    @endif

    {{-- TOC — elegant premium style ════ --}}
    @if($article->show_toc && count($article->toc) > 0)
    <details class="ar-toc" open>
        <summary class="ar-toc-header" style="list-style:none; outline:none;">
            <div class="ar-toc-title">
                Daftar Isi
            </div>
            <svg style="color:var(--c-accent); flex-shrink:0; transition:transform 0.3s;" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="6 9 12 15 18 9"/>
            </svg>
        </summary>
        <div class="ar-toc-body">
            <ol>
                @foreach($article->toc as $item)
                <li style="padding-left:{{ ($item['level'] - 2) * 0.875 }}rem;">
                    <a href="#{{ $item['id'] }}">{{ $item['text'] }}</a>
                </li>
                @endforeach
            </ol>
        </div>
    </details>
    @endif

    {{-- Article Content --}}
    <article class="ar-content">
        {!! $article->content_with_toc_ids !!}
    </article>

    {{-- ════ HUB-AND-SPOKE: CONTEXTUAL SERVICE HUB CTA ════ --}}
    <div class="ar-service-cta-card">
        <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.75rem; font-weight:700; color:#0084ff; text-transform:uppercase; letter-spacing:0.12em; margin-bottom:0.75rem;">
            <span style="display:inline-block; width:8px; height:8px; background:#0084ff;"></span>
            Layanan Terkait & Konsultasi Gratis
        </div>
        <h3 style="font-size:1.35rem; font-weight:700; color:#0F172A; margin:0 0 0.75rem; letter-spacing:-0.02em;">
            Butuh Peralatan Bengkel Modern & Berkualitas?
        </h3>
        <p style="font-size:0.95rem; color:#475569; line-height:1.65; margin:0 0 1.5rem;">
            Panca Jaya Equipment (PJE) siap membantu konsultasi pemilihan peralatan bengkel, pengadaan car lift, tyre changer, spooring, balancer, hingga layanan instalasi, pelatihan, dan purna jual di seluruh Indonesia.
        </p>
        <div style="display:flex; flex-wrap:wrap; gap:1rem; align-items:center;">
            <button type="button" onclick="openOrderModal('Artikel: ' + {{ json_encode($article->title) }})" class="order-submit-btn-light" style="width:auto; padding:0.875rem 1.75rem; background:#0084ff; font-size:0.875rem;">
                Konsultasi via WhatsApp
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
            <a href="{{ route('products') }}" style="font-size:0.875rem; font-weight:700; color:#0F172A; text-decoration:none; padding:0.875rem 1.5rem; border:1.5px solid #CBD5E1; display:inline-flex; align-items:center; gap:0.5rem; transition:all 0.2s;">
                Katalog Peralatan Bengkel
            </a>
        </div>
    </div>

    {{-- ════ E-E-A-T AUTHOR & REVIEWER CREDENTIALS BOX ════ --}}
    <div class="ar-eeat-card">
        <div class="ar-eeat-top">
            <div class="ar-eeat-avatar">
                <svg width="24" height="24" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div>
                <div style="font-size:0.75rem; font-weight:700; color:#0084ff; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.25rem;">Ditulis & Ditinjau Oleh Tim Ahli</div>
                <div style="font-size:1.05rem; font-weight:700; color:#0F172A;">{{ $article->author ?? 'Tim Teknis ' . $companyName }}</div>
                <div style="font-size:0.8125rem; color:#64748B;">Divisi Peralatan Bengkel & Layanan Teknis — {{ $companyName }}</div>
            </div>
        </div>
        <p class="ar-eeat-desc">
            Informasi teknis pada artikel ini disusun oleh tim teknis Panca Jaya Equipment (PJE) yang berpengalaman lebih dari 20 tahun sejak 2004 dalam pengadaan, instalasi, pelatihan, dan pemeliharaan peralatan bengkel otomotif serta industri di seluruh Indonesia.
        </p>
    </div>

    {{-- FAQ --}}
    @if($article->faqs && count($article->faqs) > 0)
    <div class="ar-faq">
        <h2 class="ar-faq-title">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="color:#0084ff;">
                <circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3M12 17h.01"/>
            </svg>
            Pertanyaan Umum (FAQ)
        </h2>
        <div class="ar-faq-list">
            @foreach($article->faqs as $faq)
            @if(!empty($faq['q']))
            <details class="ar-faq-item">
                <summary>
                    {{ $faq['q'] }}
                    <svg class="ar-faq-chevron" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </summary>
                <div class="ar-faq-answer">{{ $faq['a'] ?? '' }}</div>
            </details>
            @endif
            @endforeach
        </div>
    </div>
    @endif

    {{-- Tags --}}
    @if($article->tags)
    <div class="ar-tags">
        <span class="ar-tags-label">Tags:</span>
        @foreach($article->tags as $tag)
        <span class="ar-tag">{{ $tag }}</span>
        @endforeach
    </div>
    @endif

    {{-- Share — all social media --}}
    <div class="ar-share">
        <span class="ar-share-label">Bagikan:</span>

        {{-- WhatsApp --}}
        @php $shareUrl = urlencode(url()->current()); $shareTitle = urlencode($article->title); @endphp
        <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" class="ar-share-btn" style="color:#25D366;background:rgba(37,211,102,0.08);border-color:rgba(37,211,102,0.25);">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            WA
        </a>

        {{-- Facebook --}}
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" class="ar-share-btn" style="color:#1877F2;background:rgba(24,119,242,0.08);border-color:rgba(24,119,242,0.25);">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
            FB
        </a>

        {{-- Twitter / X --}}
        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" class="ar-share-btn" style="color:#000;background:rgba(0,0,0,0.05);border-color:rgba(0,0,0,0.12);">
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.746l7.73-8.835L1.254 2.25H8.08l4.259 5.632zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
            X
        </a>

        {{-- LinkedIn --}}
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" class="ar-share-btn" style="color:#0A66C2;background:rgba(10,102,194,0.08);border-color:rgba(10,102,194,0.25);">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
            LinkedIn
        </a>

        {{-- Telegram --}}
        <a href="https://t.me/share/url?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" class="ar-share-btn" style="color:#229ED9;background:rgba(34,158,217,0.08);border-color:rgba(34,158,217,0.25);">
            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0a12 12 0 00-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
            Telegram
        </a>

        {{-- Copy Link --}}
        <button id="copyBtn" class="ar-share-btn" style="color:var(--c-muted);background:var(--c-surface);border-color:var(--c-border); cursor:pointer;"
                onclick="navigator.clipboard.writeText(window.location.href);this.innerHTML='<svg width=&quot;14&quot; height=&quot;14&quot; fill=&quot;none&quot; stroke=&quot;currentColor&quot; stroke-width=&quot;2&quot; viewBox=&quot;0 0 24 24&quot;><polyline points=&quot;20 6 9 17 4 12&quot;/></svg> Tersalin!';setTimeout(()=>this.innerHTML='<svg width=&quot;14&quot; height=&quot;14&quot; fill=&quot;none&quot; stroke=&quot;currentColor&quot; stroke-width=&quot;2&quot; viewBox=&quot;0 0 24 24&quot;><path d=&quot;M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71&quot;/><path d=&quot;M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71&quot;/></svg> Salin Link',2000)">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
            Salin Link
        </button>
    </div>

</section>

{{-- ════ HUB-AND-SPOKE: RELATED SERVICES HUB GRID ════ --}}
@if(isset($relatedServices) && $relatedServices->count())
<section class="ar-related" style="background:#FFFFFF; border-top:1.5px solid var(--c-border);">
    <div class="ar-related-inner">
        <div class="ar-related-header">
            <div>
                <div class="ar-related-label">Solusi & Layanan Terkait</div>
                <h2 class="ar-related-title">Produk Bengkel Terkait Topik Ini</h2>
            </div>
            <a href="{{ route('products') }}" class="ar-related-link">
                Semua Layanan
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>

        <div class="ar-services-hub-grid">
            @foreach($relatedServices as $srv)
            <a href="{{ route('products.show', $srv->slug) }}" class="ar-related-card" data-aos="fade-up">
                <div class="ar-related-card-img" style="aspect-ratio:1/1 !important; width:100%; overflow:hidden;">
                    @if($srv->image)
                        <img src="{{ asset('storage/' . $srv->image) }}" alt="{{ $srv->name }}" loading="lazy" style="width:100%; height:100%; object-fit:cover !important;">
                    @else
                        <div style="width:100%;height:100%;background:#0F172A;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;">
                            {{ $srv->name }}
                        </div>
                    @endif
                    @if($srv->category)
                        <span class="ar-related-card-badge" style="background:#0084ff;border-color:#0084ff;">{{ $srv->category->name ?? 'Layanan' }}</span>
                    @endif
                </div>
                <div class="ar-related-card-body">
                    <h3 class="ar-related-card-title">{{ $srv->name }}</h3>
                    <p class="ar-related-card-excerpt">{{ Str::limit($srv->excerpt ?? strip_tags($srv->description), 90) }}</p>
                    <span class="ar-related-card-more">
                        Lihat Layanan
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ════ RELATED ARTICLES ════ --}}
@if($related->count())
<section class="ar-related">
    <div class="ar-related-inner">
        <div class="ar-related-header">
            <div>
                <div class="ar-related-label">Baca Juga</div>
                <h2 class="ar-related-title">Artikel Terkait</h2>
            </div>
            <a href="{{ route('articles') }}" class="ar-related-link">
                Semua Artikel
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>

        <div class="ar-related-grid">
            @foreach($related as $r)
            <a href="{{ route('articles.show', $r->slug) }}" class="ar-related-card" data-aos="fade-up">
                <div class="ar-related-card-img">
                    @if($r->image)
                        <img src="{{ asset('storage/' . $r->image) }}" alt="{{ $r->title }}" loading="lazy">
                    @else
                        <div style="width:100%;height:100%;min-height:160px;background:linear-gradient(135deg,#E2E8F0,#CBD5E1);display:flex;align-items:center;justify-content:center;">
                            <svg width="28" height="28" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </div>
                    @endif
                    @if($r->category)
                        <span class="ar-related-card-badge">{{ $r->category }}</span>
                    @endif
                </div>
                <div class="ar-related-card-body">
                    <div class="ar-related-card-meta">
                        <span>{{ $r->formatted_date }}</span>
                        <span>·</span>
                        <span>{{ $r->read_time }} menit baca</span>
                    </div>
                    <h3 class="ar-related-card-title">{{ $r->title }}</h3>
                    <p class="ar-related-card-excerpt">{{ Str::limit($r->excerpt ?? strip_tags($r->content), 85) }}</p>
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

@endsection
