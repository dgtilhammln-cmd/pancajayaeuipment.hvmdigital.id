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

    .sv-breadcrumb-bar,
    .wk-wrap,
    .wk-wrap * {
        font-family: 'Montserrat', sans-serif !important;
    }

    .sv-breadcrumb-bar {
        max-width: 1340px;
        width: 100%;
        box-sizing: border-box;
        margin: 0 auto;
        padding: 1.15rem 1.5rem 0.45rem;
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
    .sv-breadcrumb-bar a:hover { color: #0084ff; }
    .sv-breadcrumb-bar .sv-bc-sep { color: #cbd5e1; }
    .sv-breadcrumb-bar .sv-bc-curr { color: #0f172a; font-weight: 600; }

    .wk-wrap {
        max-width: 1340px;
        width: 100%;
        box-sizing: border-box;
        margin: 0 auto;
        padding: 0.35rem 1.5rem 4.25rem;
    }

    /* Compact iOS Configurator Dock */
    .ios-dock {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 1rem 1.15rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.035);
        margin-bottom: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .ios-row-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 0.42rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .ios-row-label svg {
        color: #0084ff;
        flex-shrink: 0;
    }

    /* Proportional full-width iOS segmented track (zero wasted gray space) */
    .ios-seg-scroll {
        display: flex;
        align-items: stretch;
        gap: 0.25rem;
        background: #f2f4f7;
        padding: 0.25rem;
        border-radius: 12px;
        width: 100%;
        box-sizing: border-box;
    }

    .ios-seg-btn {
        flex: 1 1 0;
        min-width: max-content;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        border: none;
        background: transparent;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 500;
        padding: 0.46rem 0.65rem;
        border-radius: 9px;
        cursor: pointer;
        transition: all 0.18s cubic-bezier(0.22, 1, 0.36, 1);
        white-space: nowrap;
        line-height: 1.2;
    }
    .ios-seg-btn svg {
        opacity: 0.7;
        flex-shrink: 0;
        transition: opacity 0.15s ease, color 0.15s ease;
    }
    .ios-seg-btn:hover { color: #0f172a; }
    .ios-seg-btn:hover svg { opacity: 1; }
    .ios-seg-btn.active {
        background: #ffffff;
        color: #0f172a;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.1), 0 0 0 0.5px rgba(15, 23, 42, 0.04);
    }
    .ios-seg-btn.active svg {
        color: #0084ff;
        opacity: 1;
    }

    .ios-controls-grid {
        display: grid;
        grid-template-columns: 1.45fr 0.9fr 1.15fr;
        gap: 0.85rem;
        align-items: start;
    }

    .ios-custom-box {
        margin-top: 0.45rem;
        display: none;
        align-items: center;
        gap: 0.4rem;
    }
    .ios-custom-box.show { display: flex; }

    .ios-input {
        width: 100%;
        border: 1px solid #d1d5db;
        background: #f9fafb;
        border-radius: 10px;
        padding: 0.46rem 0.78rem;
        font-size: 0.78rem;
        font-weight: 500;
        color: #0f172a;
        box-sizing: border-box;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .ios-input:focus {
        outline: none;
        background: #ffffff;
        border-color: #0084ff;
        box-shadow: 0 0 0 3px rgba(0, 132, 255, 0.12);
    }

    .ios-search-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding-top: 0.65rem;
        border-top: 1px solid #f1f5f9;
        flex-wrap: wrap;
    }
    .ios-search-wrap {
        position: relative;
        flex: 1;
        min-width: 220px;
    }
    .ios-search-wrap svg {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }
    .ios-search-wrap .ios-input {
        padding-left: 2.3rem;
        border-radius: 999px;
        background: #f2f4f7;
        border-color: transparent;
    }
    .ios-search-wrap .ios-input:focus {
        background: #ffffff;
        border-color: #0084ff;
    }

    /* Compact On-Point Advisory Bar */
    .ios-summary-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 0.7rem 0.95rem;
        margin-bottom: 1.05rem;
    }
    .ios-chips {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
    }
    .ios-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        font-size: 0.73rem;
        font-weight: 600;
        padding: 0.34rem 0.72rem;
        border-radius: 999px;
    }
    .ios-chip svg { color: #0084ff; flex-shrink: 0; }

    .ios-wa-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.52rem 1.05rem;
        border-radius: 999px;
        border: none;
        background: #0084ff;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(0, 132, 255, 0.22);
        transition: background-color 0.16s ease, transform 0.15s ease;
    }
    .ios-wa-btn:hover {
        background: #0070d9;
        transform: translateY(-1px);
    }

    .wk-disclaimer {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin: -0.55rem 0 0.95rem;
        padding: 0 0.25rem;
        font-size: 0.72rem;
        color: #64748b;
        line-height: 1.45;
    }
    .wk-disclaimer svg {
        color: #94a3b8;
        flex-shrink: 0;
    }

    .wk-result-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
        font-size: 0.78rem;
        color: #64748b;
    }

    /* Product Cards matching /product 1:1 */
    .sv-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }
    .sv-card {
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .sv-card:hover {
        transform: translateY(-3px);
        border-color: #cbd5e1;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    }
    .sv-card-thumb {
        width: 100%;
        aspect-ratio: 1 / 1;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem;
        box-sizing: border-box;
        border-bottom: 1px solid #f1f5f9;
        overflow: hidden;
    }
    .sv-card-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.25s ease;
    }
    .sv-card:hover .sv-card-thumb img { transform: scale(1.03); }
    .sv-card-body {
        padding: 0.85rem 0.9rem 0.95rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .sv-card-title {
        margin: 0 0 0.45rem;
        font-size: 0.82rem;
        font-weight: 500;
        color: #0f172a;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .sv-card-rating {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.35rem;
    }
    .sv-card-stars { display: inline-flex; align-items: center; gap: 1px; }
    .sv-card-reviews { font-size: 0.7rem; color: #64748b; }
    .sv-card-meta {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 0.65rem;
    }
    .sv-card-action { margin-top: auto; }
    .sv-card-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 0.46rem 0.75rem;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        font-size: 0.76rem;
        font-weight: 600;
        box-sizing: border-box;
        transition: all 0.18s ease;
    }
    .sv-card:hover .sv-card-detail-btn {
        background: #0084ff;
        border-color: #0084ff;
        color: #ffffff;
    }

    @media (max-width: 1120px) {
        .ios-seg-scroll {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .ios-seg-scroll::-webkit-scrollbar { display: none; }
        .ios-controls-grid {
            grid-template-columns: 1fr;
            gap: 0.7rem;
        }
        .sv-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .sv-breadcrumb-bar,
        .wk-wrap {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .ios-dock {
            padding: 0.85rem;
            border-radius: 16px;
        }
        .ios-wa-btn {
            width: 100%;
            justify-content: center;
        }
        .sv-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }
    }
</style>

<nav class="sv-breadcrumb-bar" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Beranda</a>
    <span class="sv-bc-sep">/</span>
    <span class="sv-bc-curr">Konsultan Bengkel</span>
</nav>

<main class="wk-wrap">
    {{-- Compact iOS Configurator Dock --}}
    <section class="ios-dock" aria-label="Konfigurasi Bengkel">
        <div>
            <span class="ios-row-label">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                Jenis Usaha
            </span>
            <div class="ios-seg-scroll" data-group="scenario">
                @foreach($scenarios as $slug => $sc)
                    <button type="button"
                            class="ios-seg-btn {{ $selected['scenario'] === $slug ? 'active' : '' }}"
                            data-value="{{ $slug }}">
                        {{ $sc['short'] }}
                    </button>
                @endforeach
                <button type="button"
                        class="ios-seg-btn {{ $selected['scenario'] === 'custom' ? 'active' : '' }}"
                        data-value="custom">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    Custom
                </button>
            </div>
        </div>

        <div class="ios-controls-grid">
            <div>
                <span class="ios-row-label">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5 9.5V20h14V9.5"/></svg>
                    Tinggi Plafon / Area
                </span>
                <div class="ios-seg-scroll" data-group="ceiling">
                    <button type="button" class="ios-seg-btn {{ $selected['ceiling'] === 'low' ? 'active' : '' }}" data-value="low">&lt; 3,5m</button>
                    <button type="button" class="ios-seg-btn {{ $selected['ceiling'] === 'medium' ? 'active' : '' }}" data-value="medium">3,5–3,9m</button>
                    <button type="button" class="ios-seg-btn {{ $selected['ceiling'] === 'high' ? 'active' : '' }}" data-value="high">&ge; 4,0m</button>
                    <button type="button" class="ios-seg-btn {{ $selected['ceiling'] === 'outdoor' ? 'active' : '' }}" data-value="outdoor">Outdoor</button>
                    <button type="button" class="ios-seg-btn {{ $selected['ceiling'] === 'custom' ? 'active' : '' }}" data-value="custom">Custom</button>
                </div>
                <div class="ios-custom-box {{ $selected['ceiling'] === 'custom' ? 'show' : '' }}" id="boxCustomCeiling">
                    <input type="number" step="0.1" min="2" max="15" class="ios-input" id="inputCustomCeiling"
                           value="{{ $selected['custom_ceiling'] }}" placeholder="Tinggi plafon (meter), mis: 3.6">
                </div>
            </div>

            <div>
                <span class="ios-row-label">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    Daya Listrik
                </span>
                <div class="ios-seg-scroll" data-group="power">
                    <button type="button" class="ios-seg-btn {{ $selected['power'] === '1phase' ? 'active' : '' }}" data-value="1phase">1 Phase</button>
                    <button type="button" class="ios-seg-btn {{ $selected['power'] === '3phase' ? 'active' : '' }}" data-value="3phase">3 Phase</button>
                    <button type="button" class="ios-seg-btn {{ $selected['power'] === 'custom' ? 'active' : '' }}" data-value="custom">Custom</button>
                </div>
                <div class="ios-custom-box {{ $selected['power'] === 'custom' ? 'show' : '' }}" id="boxCustomPower">
                    <input type="text" class="ios-input" id="inputCustomPower"
                           value="{{ $selected['custom_power'] }}" placeholder="Kapasitas daya, mis: 5500 VA">
                </div>
            </div>

            <div>
                <span class="ios-row-label">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    Skala / Jumlah Bay
                </span>
                <div class="ios-seg-scroll" data-group="scale">
                    <button type="button" class="ios-seg-btn {{ $selected['scale'] === 'starter' ? 'active' : '' }}" data-value="starter">1–2 Bay</button>
                    <button type="button" class="ios-seg-btn {{ $selected['scale'] === 'growing' ? 'active' : '' }}" data-value="growing">3–5 Bay</button>
                    <button type="button" class="ios-seg-btn {{ $selected['scale'] === 'enterprise' ? 'active' : '' }}" data-value="enterprise">6+ Bay</button>
                    <button type="button" class="ios-seg-btn {{ $selected['scale'] === 'custom' ? 'active' : '' }}" data-value="custom">Custom</button>
                </div>
                <div class="ios-custom-box {{ $selected['scale'] === 'custom' ? 'show' : '' }}" id="boxCustomBays">
                    <input type="number" min="1" max="50" class="ios-input" id="inputCustomBays"
                           value="{{ $selected['custom_bays'] }}" placeholder="Jumlah bay, mis: 4">
                </div>
            </div>
        </div>

        <div class="ios-search-row">
            <div class="ios-search-wrap">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="text" class="ios-input" id="inputCustomQuery"
                       value="{{ $selected['custom_query'] }}"
                       placeholder="Filter alat spesifik (opsional: spooring, lift 2 tiang, atf, kompresor...)">
            </div>
        </div>
    </section>

    {{-- Compact On-Point Advisory Chips + WA CTA --}}
    <div class="ios-summary-bar">
        <div class="ios-chips" id="wkChips">
            @foreach($result['chips'] as $chip)
                <span class="ios-chip">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    {{ $chip }}
                </span>
            @endforeach
        </div>
        <button type="button" id="wkWaCta" class="ios-wa-btn">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
            Konsultasi WA &rarr;
        </button>
    </div>

    <p class="wk-disclaimer">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        Hasil bersifat estimasi awal. Spesifikasi teknis, kecocokan daya &amp; penawaran final dikonfirmasi tim teknis kami.
    </p>

    <div class="wk-result-meta">
        <span><strong id="wkCount">{{ $result['total'] }}</strong> alat direkomendasikan</span>
        <a href="{{ route('products') }}" style="color:#0084ff;font-weight:600;text-decoration:none;">Semua Katalog &rarr;</a>
    </div>

    <div class="sv-grid" id="wkProductsGrid">
        @foreach($result['products'] as $prod)
            <a href="{{ $prod['url'] }}" class="sv-card">
                <div class="sv-card-thumb">
                    <img src="{{ $prod['image'] }}" alt="{{ $prod['alt'] }}" loading="lazy">
                </div>
                <div class="sv-card-body">
                    <h2 class="sv-card-title">{{ $prod['name'] }}</h2>
                    <div class="sv-card-rating">
                        <span class="sv-card-stars">
                            @for($st = 0; $st < 5; $st++)
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="#f59e0b"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            @endfor
                        </span>
                        <span class="sv-card-reviews">{{ $prod['reviews'] }} Reviews</span>
                    </div>
                    <div class="sv-card-meta">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <circle cx="12" cy="11" r="3"/>
                        </svg>
                        <span>Panca Jaya Equipment · Surabaya</span>
                    </div>
                    <div class="sv-card-action">
                        <span class="sv-card-detail-btn">Lihat Detail &rarr;</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</main>

<script>
(function () {
    var state = @json($selected);
    var waText = @json($result['wa_text']);
    var apiUrl = @json(route('workshop.consultant.recommend'));
    var waBtn = document.getElementById('wkWaCta');
    var chipsEl = document.getElementById('wkChips');
    var countEl = document.getElementById('wkCount');
    var gridEl = document.getElementById('wkProductsGrid');
    var timer = null;

    function esc(str) {
        var d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }

    function syncCustomBoxes() {
        document.getElementById('boxCustomCeiling').classList.toggle('show', state.ceiling === 'custom');
        document.getElementById('boxCustomPower').classList.toggle('show', state.power === 'custom');
        document.getElementById('boxCustomBays').classList.toggle('show', state.scale === 'custom');
    }

    function renderResult(data) {
        if (!data) return;
        waText = data.wa_text || waText;
        countEl.textContent = data.total || 0;

        var checkSvg = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
        chipsEl.innerHTML = (data.chips || []).map(function (c) {
            return '<span class="ios-chip">' + checkSvg + esc(c) + '</span>';
        }).join('');

        var starSvg = '<svg width="12" height="12" viewBox="0 0 24 24" fill="#f59e0b"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
        var starsHtml = starSvg + starSvg + starSvg + starSvg + starSvg;

        gridEl.innerHTML = (data.products || []).map(function (p) {
            return '<a href="' + esc(p.url) + '" class="sv-card">'
                + '<div class="sv-card-thumb"><img src="' + esc(p.image) + '" alt="' + esc(p.alt) + '" loading="lazy"></div>'
                + '<div class="sv-card-body">'
                + '<h2 class="sv-card-title">' + esc(p.name) + '</h2>'
                + '<div class="sv-card-rating"><span class="sv-card-stars">' + starsHtml + '</span><span class="sv-card-reviews">' + esc(p.reviews) + ' Reviews</span></div>'
                + '<div class="sv-card-meta"><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><circle cx="12" cy="11" r="3"/></svg><span>Panca Jaya Equipment · Surabaya</span></div>'
                + '<div class="sv-card-action"><span class="sv-card-detail-btn">Lihat Detail &rarr;</span></div>'
                + '</div></a>';
        }).join('');
    }

    function updateRecommendations() {
        var params = new URLSearchParams(state);
        gridEl.style.opacity = '0.55';
        fetch(apiUrl + '?' + params.toString(), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                renderResult(data);
                gridEl.style.opacity = '1';
                if (window.history && window.history.replaceState) {
                    window.history.replaceState(null, '', '?' + params.toString());
                }
            })
            .catch(function () { gridEl.style.opacity = '1'; });
    }

    function debouncedUpdate() {
        clearTimeout(timer);
        timer = setTimeout(updateRecommendations, 300);
    }

    document.querySelectorAll('.ios-seg-scroll').forEach(function (group) {
        var key = group.getAttribute('data-group');
        group.querySelectorAll('.ios-seg-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                group.querySelectorAll('.ios-seg-btn').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                state[key] = btn.getAttribute('data-value');
                syncCustomBoxes();
                updateRecommendations();
            });
        });
    });

    ['inputCustomCeiling', 'inputCustomPower', 'inputCustomBays', 'inputCustomQuery'].forEach(function (id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('input', function () {
            if (id === 'inputCustomCeiling') state.custom_ceiling = el.value;
            if (id === 'inputCustomPower')   state.custom_power   = el.value;
            if (id === 'inputCustomBays')    state.custom_bays    = el.value;
            if (id === 'inputCustomQuery')   state.custom_query   = el.value;
            debouncedUpdate();
        });
    });

    if (waBtn) {
        waBtn.addEventListener('click', function () {
            if (typeof openOrderModal === 'function') {
                openOrderModal('Konsultan Bengkel', waText);
            } else {
                var num = '{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp_number', '6282134000565')) }}';
                window.open('https://wa.me/' + num + '?text=' + encodeURIComponent(waText), '_blank', 'noopener');
            }
        });
    }
})();
</script>
@endsection
