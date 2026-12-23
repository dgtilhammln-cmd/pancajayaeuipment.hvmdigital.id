@extends('layouts.app')
@section('content')

<style>
    html, body {
        background-color: #ffffff;
        overflow-x: clip;
        max-width: 100%;
    }

    .sr-breadcrumb-bar,
    .sr-page-wrap,
    .sr-page-wrap * {
        font-family: 'Montserrat', sans-serif !important;
    }

    .sr-breadcrumb-bar {
        max-width: 1340px;
        width: 100%;
        box-sizing: border-box;
        margin: 0 auto;
        padding: 1.05rem 1.5rem 0.45rem;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.45rem;
        font-size: 0.8rem;
        color: #64748b;
    }
    .sr-breadcrumb-bar a {
        color: #64748b;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.15s ease;
    }
    .sr-breadcrumb-bar a:hover { color: #0084ff; }
    .sr-breadcrumb-bar .sr-bc-sep { color: #cbd5e1; }
    .sr-breadcrumb-bar .sr-bc-curr { color: #0f172a; font-weight: 600; }

    .sr-page-wrap {
        max-width: 1340px;
        width: 100%;
        box-sizing: border-box;
        margin: 0 auto;
        padding: 0.25rem 1.5rem 3.25rem;
    }

    /* Unified Top Control Dock (matches /product & /konsultan-bengkel clean light aesthetic) */
    .sr-toolbar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 0.72rem 1rem;
        margin-bottom: 0.85rem;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.035);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        flex-wrap: wrap;
    }

    .sr-toolbar-left {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        min-width: 0;
        flex: 1 1 auto;
        overflow-x: auto;
        scrollbar-width: none;
        padding-bottom: 1px;
    }
    .sr-toolbar-left::-webkit-scrollbar { display: none; }

    .sr-title-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        padding: 0.42rem 0.78rem;
        border-radius: 10px;
        background: #eff6ff;
        color: #0084ff;
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .sr-jump-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.36rem;
        padding: 0.4rem 0.72rem;
        border-radius: 999px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        font-size: 0.74rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }
    .sr-jump-chip:hover,
    .sr-jump-chip.is-active {
        background: #0084ff;
        border-color: #0084ff;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 132, 255, 0.22);
    }
    .sr-jump-num {
        width: 17px;
        height: 17px;
        border-radius: 50%;
        background: rgba(15, 23, 42, 0.08);
        color: inherit;
        font-size: 0.66rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .sr-jump-chip:hover .sr-jump-num,
    .sr-jump-chip.is-active .sr-jump-num {
        background: rgba(255, 255, 255, 0.24);
    }

    .sr-toolbar-right {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        flex-shrink: 0;
    }

    .sr-quality-seg {
        display: inline-flex;
        align-items: center;
        background: #f1f5f9;
        padding: 3px;
        border-radius: 11px;
        border: 1px solid #e2e8f0;
    }
    .sr-q-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 0.73rem;
        font-weight: 700;
        padding: 0.36rem 0.72rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.18s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
    }
    .sr-q-btn.is-active {
        background: #ffffff;
        color: #0084ff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.09);
    }
    .sr-q-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .sr-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        padding: 0.44rem 0.82rem;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    .sr-action-btn:hover {
        border-color: #0084ff;
        color: #0084ff;
        background: #f8fafc;
    }

    /* 3D Viewport Stage */
    .sr-stage-card {
        position: relative;
        width: 100%;
        height: clamp(500px, 75dvh, 800px);
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 14px 40px rgba(15, 23, 42, 0.07);
    }
    .sr-stage-card:fullscreen,
    .sr-stage-card:-webkit-full-screen {
        height: 100dvh;
        border-radius: 0;
        border: none;
    }

    .sr-iframe {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
        background: #eef4fa;
    }

    /* Catalog Strip Below 3D Stage */
    .sr-catalog-strip {
        margin-top: 1.25rem;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(245px, 1fr));
        gap: 0.85rem;
    }

    .sr-cat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .sr-cat-card:hover {
        border-color: #93c5fd;
        box-shadow: 0 8px 22px rgba(0, 132, 255, 0.08);
        transform: translateY(-1px);
    }
    .sr-cat-thumb {
        width: 62px;
        height: 62px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        padding: 5px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .sr-cat-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .sr-cat-info {
        min-width: 0;
        flex: 1;
    }
    .sr-cat-badge {
        font-size: 0.65rem;
        font-weight: 700;
        color: #0084ff;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 0.15rem;
    }
    .sr-cat-name {
        font-size: 0.79rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 0.35rem;
    }
    .sr-cat-links {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .sr-cat-direct {
        font-size: 0.71rem;
        font-weight: 700;
        color: #0084ff;
        text-decoration: none;
    }
    .sr-cat-direct:hover { text-decoration: underline; }

    @media (max-width: 768px) {
        .sr-breadcrumb-bar { padding: 0.85rem 1rem 0.35rem; }
        .sr-page-wrap { padding: 0.2rem 1rem 2.5rem; }
        .sr-toolbar { padding: 0.6rem 0.75rem; gap: 0.6rem; }
        .sr-toolbar-right { width: 100%; justify-content: space-between; }
        .sr-stage-card { height: clamp(440px, 68dvh, 620px); border-radius: 18px; }
    }
</style>

<nav class="sr-breadcrumb-bar" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Beranda</a>
    <span class="sr-bc-sep">/</span>
    <span>Tools</span>
    <span class="sr-bc-sep">/</span>
    <span class="sr-bc-curr">3D Showroom</span>
</nav>

<div class="sr-page-wrap">
    <div class="sr-toolbar">
        <div class="sr-toolbar-left">
            <span class="sr-title-badge">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path d="M12 2L3 7v10l9 5 9-5V7l-9-5z"/>
                    <path d="M3 7l9 5 9-5M12 12v10"/>
                </svg>
                <span>3D Showroom</span>
            </span>
            @foreach($catalogItems as $item)
                <button type="button" class="sr-jump-chip" data-spot-id="{{ $item['id'] }}" onclick="window.focusShowroomSpot({{ $item['id'] }})">
                    <span class="sr-jump-num">{{ $item['id'] }}</span>
                    <span>{{ $item['short_label'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="sr-toolbar-right">
            <div class="sr-quality-seg" role="group" aria-label="Mode Kualitas Grafis">
                <button type="button" class="sr-q-btn" id="srBtnHD" onclick="window.setShowroomQuality('hd')" title="Mode HD — Ringan & Responsif">
                    <span>HD</span>
                </button>
                <button type="button" class="sr-q-btn" id="srBtn4K" onclick="window.setShowroomQuality('4k')" title="Mode 4K — Realistic Shaders & Detail Maksimal">
                    <span class="sr-q-dot"></span>
                    <span>4K Realistic</span>
                </button>
            </div>

            <a href="{{ route('products') }}" class="sr-action-btn">
                <span>Katalog Lengkap</span>
                <span>&rarr;</span>
            </a>

            <button type="button" class="sr-action-btn" onclick="window.toggleShowroomFullscreen()" title="Layar Penuh">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path d="M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3m0 18h3a2 2 0 002-2v-3M3 16v3a2 2 0 002 2h3"/>
                </svg>
                <span>Fullscreen</span>
            </button>
        </div>
    </div>

    <div class="sr-stage-card" id="srStageCard">
        <iframe
            id="srViewportFrame"
            class="sr-iframe"
            src="{{ asset('showroom/index.html') }}?v={{ @filemtime(public_path('showroom/index.html')) ?: time() }}"
            title="Panca Jaya Equipment 3D Virtual Showroom"
            allow="fullscreen"
            loading="eager"></iframe>
    </div>

    <div class="sr-catalog-strip" aria-label="Produk di Dalam 3D Showroom">
        @foreach($catalogItems as $item)
            <div class="sr-cat-card" onclick="window.focusShowroomSpot({{ $item['id'] }})">
                <div class="sr-cat-thumb">
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" width="56" height="56" loading="lazy">
                </div>
                <div class="sr-cat-info">
                    <div class="sr-cat-badge">#{{ $item['id'] }} • {{ $item['badge'] }}</div>
                    <div class="sr-cat-name">{{ $item['title'] }}</div>
                    <div class="sr-cat-links">
                        <a href="{{ $item['url'] }}" class="sr-cat-direct" onclick="event.stopPropagation();">Lihat Produk &rarr;</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<x-client-marquee />

<script>
    window.__PJE_SHOWROOM_CATALOG = @json($catalogItems);

    (function() {
        var frame = document.getElementById('srViewportFrame');
        var stage = document.getElementById('srStageCard');
        var btnHD = document.getElementById('srBtnHD');
        var btn4K = document.getElementById('srBtn4K');
        var isMobile = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
        var currentQuality = isMobile ? 'hd' : '4k';

        function syncQualityButtons(mode) {
            currentQuality = mode === '4k' ? '4k' : 'hd';
            if (btnHD) btnHD.classList.toggle('is-active', currentQuality === 'hd');
            if (btn4K) btn4K.classList.toggle('is-active', currentQuality === '4k');
        }
        syncQualityButtons(currentQuality);

        function postToShowroom(payload) {
            if (frame && frame.contentWindow) {
                frame.contentWindow.postMessage(payload, window.location.origin);
            }
        }

        frame.addEventListener('load', function() {
            postToShowroom({
                type: 'pje:init',
                catalog: window.__PJE_SHOWROOM_CATALOG,
                quality: currentQuality
            });
        });

        window.setShowroomQuality = function(mode) {
            syncQualityButtons(mode);
            postToShowroom({ type: 'pje:setQuality', quality: currentQuality });
        };

        window.focusShowroomSpot = function(id) {
            document.querySelectorAll('.sr-jump-chip').forEach(function(chip) {
                chip.classList.toggle('is-active', parseInt(chip.getAttribute('data-spot-id'), 10) === id);
            });
            postToShowroom({ type: 'pje:focusSpot', id: id });
            if (stage) {
                var rect = stage.getBoundingClientRect();
                if (rect.top < 60 || rect.bottom > window.innerHeight) {
                    stage.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        };

        window.toggleShowroomFullscreen = function() {
            if (!stage) return;
            if (!document.fullscreenElement && !document.webkitFullscreenElement) {
                if (stage.requestFullscreen) stage.requestFullscreen();
                else if (stage.webkitRequestFullscreen) stage.webkitRequestFullscreen();
            } else {
                if (document.exitFullscreen) document.exitFullscreen();
                else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
            }
        };

        window.addEventListener('message', function(e) {
            if (e.origin !== window.location.origin || !e.data) return;
            if (e.data.type === 'pje:ready') {
                postToShowroom({
                    type: 'pje:init',
                    catalog: window.__PJE_SHOWROOM_CATALOG,
                    quality: currentQuality
                });
            } else if (e.data.type === 'pje:qualityChanged') {
                syncQualityButtons(e.data.quality);
            } else if (e.data.type === 'pje:spotSelected') {
                var activeId = e.data.id || 0;
                document.querySelectorAll('.sr-jump-chip').forEach(function(chip) {
                    chip.classList.toggle('is-active', parseInt(chip.getAttribute('data-spot-id'), 10) === activeId);
                });
            }
        });
    })();
</script>
@endsection
