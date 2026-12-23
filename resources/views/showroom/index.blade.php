@extends('layouts.app')

@push('head')
<script type="importmap">
{
  "imports": {
    "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js",
    "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/",
    "three-mesh-bvh": "https://cdn.jsdelivr.net/npm/three-mesh-bvh@0.8.3/build/index.module.js"
  }
}
</script>
@endpush

@section('content')
@php
    $glbStaticVer = @filemtime(base_path('public/showroom/static.glb')) ?: 1;
    $glbUrls = [
        'static' => route('showroom.asset', ['file' => 'static.glb']) . '?v=' . $glbStaticVer,
        'liftA'  => route('showroom.asset', ['file' => 'liftA.glb']) . '?v=' . $glbStaticVer,
        'liftB'  => route('showroom.asset', ['file' => 'liftB.glb']) . '?v=' . $glbStaticVer,
    ];
@endphp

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

    /* Top Control Dock */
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
        gap: 0.55rem;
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

    /* Direct Embedded 3D Viewport Stage (NO iframe!) */
    .sr-stage-card {
        position: relative;
        width: 100%;
        height: clamp(500px, 75dvh, 800px);
        background: #eef4fa;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 14px 40px rgba(15, 23, 42, 0.07);
        touch-action: none;
        user-select: none;
        outline: none;
    }
    .sr-stage-card:fullscreen,
    .sr-stage-card:-webkit-full-screen {
        height: 100dvh;
        border-radius: 0;
        border: none;
    }
    .sr-stage-card canvas {
        display: block;
        width: 100% !important;
        height: 100% !important;
        outline: none;
    }

    /* Scoped Stage Preloader */
    #srLoad {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        z-index: 25;
        transition: opacity 0.5s ease;
        padding: 20px;
        text-align: center;
    }
    #srLoad .ld-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #eff6ff;
        color: #0084ff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }
    #srLoad b {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.01em;
    }
    #srBar {
        width: min(240px, 72%);
        height: 6px;
        background: #e2e8f0;
        border-radius: 999px;
        margin-top: 16px;
        overflow: hidden;
    }
    #srBar i {
        display: block;
        height: 100%;
        width: 0;
        background: linear-gradient(90deg, #0084ff, #38bdf8);
        border-radius: 999px;
        transition: width 0.2s ease;
    }
    #srPct {
        margin-top: 10px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
    }

    /* Scoped Stage HUD & In-Stage Quality Switcher */
    #srHud {
        position: absolute;
        left: 14px;
        top: 14px;
        z-index: 7;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 14px;
        padding: 8px 13px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        pointer-events: none;
    }
    #srHud b {
        display: block;
        font-size: 11px;
        font-weight: 800;
        color: #0084ff;
        letter-spacing: 0.05em;
    }
    #srHud span {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
        margin-top: 1px;
    }

    #srStageQbox {
        position: absolute;
        right: 14px;
        top: 14px;
        z-index: 9;
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 4px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    }
    .sr-sqbtn {
        border: 0;
        background: transparent;
        color: #475569;
        font-size: 11.5px;
        font-weight: 700;
        padding: 6px 11px;
        border-radius: 9px;
        cursor: pointer;
        transition: all 0.18s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .sr-sqbtn:hover { color: #0f172a; }
    .sr-sqbtn.on {
        background: #0084ff;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 132, 255, 0.28);
    }
    .sr-sqbtn .qdot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    #srHelp {
        position: absolute;
        left: 50%;
        bottom: 16px;
        transform: translateX(-50%);
        font-size: 11.5px;
        font-weight: 600;
        color: #0f172a;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(226, 232, 240, 0.95);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.09);
        padding: 8px 15px;
        border-radius: 999px;
        pointer-events: none;
        transition: opacity 0.6s ease;
        white-space: nowrap;
        max-width: calc(100% - 28px);
        overflow: hidden;
        text-overflow: ellipsis;
        z-index: 5;
    }

    /* Scoped 3D Hotspot Pins */
    .sr-hs {
        position: absolute;
        transform: translate(-50%, -50%);
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #0084ff;
        color: #ffffff;
        border: 2.5px solid #ffffff;
        font-weight: 800;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        animation: srPulse 2.2s infinite;
        z-index: 6;
        font-size: 13.5px;
        box-shadow: 0 6px 16px rgba(0, 132, 255, 0.35);
        transition: transform 0.18s ease, background 0.18s ease;
    }
    .sr-hs:hover,
    .sr-hs.is-selected {
        background: #0f172a;
        transform: translate(-50%, -50%) scale(1.1);
    }
    .sr-hs span {
        position: absolute;
        top: 38px;
        left: 50%;
        transform: translateX(-50%);
        white-space: nowrap;
        font-size: 10.5px;
        background: rgba(255, 255, 255, 0.96);
        color: #0f172a;
        border: 1px solid #e2e8f0;
        padding: 3px 9px;
        border-radius: 999px;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1);
        pointer-events: none;
    }
    @keyframes srPulse {
        0% { box-shadow: 0 0 0 0 rgba(0, 132, 255, 0.55); }
        70% { box-shadow: 0 0 0 13px rgba(0, 132, 255, 0); }
        100% { box-shadow: 0 0 0 0 rgba(0, 132, 255, 0); }
    }

    /* Scoped Catalog Product Popup Card inside Stage */
    #srCard {
        position: absolute;
        right: 16px;
        bottom: 16px;
        width: min(356px, calc(100% - 28px));
        background: rgba(255, 255, 255, 0.97);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 15px;
        display: none;
        z-index: 12;
        box-shadow: 0 22px 50px rgba(15, 23, 42, 0.16);
        color: #0f172a;
        animation: srCardIn 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    }
    @keyframes srCardIn {
        from { opacity: 0; transform: translateY(10px) scale(0.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    #srCardClose {
        position: absolute;
        right: 12px;
        top: 12px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 16px;
        font-weight: 700;
        line-height: 1;
        padding: 0;
        transition: all 0.16s ease;
    }
    #srCardClose:hover {
        background: #eff6ff;
        border-color: #0084ff;
        color: #0084ff;
    }
    .sr-c-head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-right: 26px;
        margin-bottom: 12px;
    }
    .sr-c-thumb {
        width: 74px;
        height: 74px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 6px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .sr-c-thumb img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .sr-c-meta {
        min-width: 0;
        flex: 1;
    }
    .sr-c-badge {
        display: inline-block;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #0084ff;
        background: #eff6ff;
        padding: 3px 8px;
        border-radius: 999px;
        margin-bottom: 5px;
    }
    #srCardTitle {
        margin: 0 0 4px;
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
    }
    #srCardDesc {
        margin: 0;
        font-size: 11.5px;
        font-weight: 500;
        line-height: 1.45;
        color: #64748b;
    }

    #srLiftCtrl {
        display: none;
        margin: 0 0 12px;
        padding: 11px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
    }
    #srLiftCtrl .lc-lbl {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 7px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    #srLiftCtrl .r {
        display: flex;
        gap: 7px;
        margin-bottom: 9px;
    }
    #srLiftCtrl button {
        flex: 1;
        padding: 8px 0;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-weight: 700;
        font-size: 11.5px;
        cursor: pointer;
        background: #ffffff;
        color: #334155;
        transition: all 0.16s ease;
    }
    #srLiftCtrl button:hover {
        border-color: #0084ff;
        color: #0084ff;
    }
    #srLiftCtrl button.on {
        background: #0084ff;
        border-color: #0084ff;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(0, 132, 255, 0.22);
    }
    #srLiftRange {
        width: 100%;
        accent-color: #0084ff;
        cursor: pointer;
        margin: 2px 0 4px;
    }
    #srLiftCtrl small {
        color: #64748b;
        font-size: 10.5px;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
    }
    #srLiftHeight {
        color: #0084ff;
        font-weight: 800;
    }

    .sr-c-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    a.sr-btn-primary {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: #0084ff;
        color: #ffffff;
        text-decoration: none;
        font-weight: 700;
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 12.5px;
        transition: background 0.18s ease, transform 0.18s ease;
        box-shadow: 0 6px 16px rgba(0, 132, 255, 0.25);
    }
    a.sr-btn-primary:hover {
        background: #0066cc;
        transform: translateY(-1px);
    }
    a.sr-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        color: #334155;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        font-weight: 700;
        padding: 10px 12px;
        border-radius: 12px;
        font-size: 12px;
        transition: all 0.18s ease;
        white-space: nowrap;
    }
    a.sr-btn-secondary:hover {
        border-color: #0084ff;
        color: #0084ff;
        background: #eff6ff;
    }

    /* Mobile Virtual Joystick inside Stage */
    #srJoy {
        position: absolute;
        left: 18px;
        bottom: 22px;
        width: 104px;
        height: 104px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        border: 1.5px solid rgba(15, 23, 42, 0.15);
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.1);
        display: none;
        z-index: 6;
        touch-action: none;
    }
    #srJoy i {
        position: absolute;
        left: 32px;
        top: 32px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(0, 132, 255, 0.85);
        border: 2px solid #ffffff;
        box-shadow: 0 4px 10px rgba(0, 132, 255, 0.3);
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
        #srHud { left: 10px; top: 10px; padding: 6px 10px; }
        #srHud span { display: none; }
        #srStageQbox { right: 10px; top: 10px; }
        #srCard { right: 10px; left: 10px; bottom: 10px; width: auto; padding: 13px; }
        #srHelp { bottom: 138px; font-size: 10.5px; padding: 6px 12px; }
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
                <button type="button" class="sr-jump-chip" data-spot-id="{{ $item['id'] }}" onclick="window.focusShowroomSpot && window.focusShowroomSpot({{ $item['id'] }})">
                    <span class="sr-jump-num">{{ $item['id'] }}</span>
                    <span>{{ $item['short_label'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="sr-toolbar-right">
            <a href="{{ route('products') }}" class="sr-action-btn">
                <span>Katalog Lengkap</span>
                <span>&rarr;</span>
            </a>

            <button type="button" class="sr-action-btn" onclick="window.toggleShowroomFullscreen && window.toggleShowroomFullscreen()" title="Layar Penuh">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path d="M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3m0 18h3a2 2 0 002-2v-3M3 16v3a2 2 0 002 2h3"/>
                </svg>
                <span>Fullscreen</span>
            </button>
        </div>
    </div>

    {{-- Direct Embedded 3D Showroom Stage (No iframe) --}}
    <div class="sr-stage-card" id="srStageCard" tabindex="0" aria-label="3D Virtual Showroom Panca Jaya Equipment">
        <div id="srLoad">
            <span class="ld-badge">3D Virtual Showroom</span>
            <b>PANCA JAYA EQUIPMENT</b>
            <div id="srBar"><i></i></div>
            <small id="srPct">Memuat aset 3D…</small>
        </div>

        <div id="srHud">
            <b>3D SHOWROOM</b>
            <span id="srHudModeLabel">Katalog Bengkel Interaktif</span>
        </div>

        <div id="srHelp">WASD / Panah: Jalan &nbsp;·&nbsp; Seret: Lihat &nbsp;·&nbsp; Klik Titik Biru untuk Katalog Produk</div>
        <div id="srJoy"><i></i></div>

        <div id="srCard" role="dialog" aria-labelledby="srCardTitle">
            <button type="button" id="srCardClose" aria-label="Tutup">×</button>
            <div class="sr-c-head">
                <div class="sr-c-thumb"><img id="srCardImg" src="{{ asset('images/cat-four-post-lift.png') }}" alt="Produk PJE" loading="eager" data-no-blur></div>
                <div class="sr-c-meta">
                    <span class="sr-c-badge" id="srCardBadge">Katalog PJE</span>
                    <h3 id="srCardTitle"></h3>
                    <p id="srCardDesc"></p>
                </div>
            </div>
            <div id="srLiftCtrl">
                <div class="lc-lbl">
                    <span>Simulasi Hidrolik Lift</span>
                    <span id="srLiftHeight">0,00 m</span>
                </div>
                <div class="r">
                    <button type="button" id="srLiftUp">▲ NAIK</button>
                    <button type="button" id="srLiftDn">▼ TURUN</button>
                </div>
                <input id="srLiftRange" type="range" min="0" max="100" value="0" aria-label="Tinggi Lift">
                <small><span>0,00 m (Lantai)</span><span>2,00 m (Maks)</span></small>
            </div>
            <div class="sr-c-actions">
                <a class="sr-btn-primary" id="srCardLink" href="{{ route('products') }}">
                    <span>Lihat di Katalog</span>
                    <span>&rarr;</span>
                </a>
                <a class="sr-btn-secondary" id="srCardCat" href="{{ route('products') }}">Kategori</a>
            </div>
        </div>
    </div>

    <div class="sr-catalog-strip" aria-label="Produk di Dalam 3D Showroom">
        @foreach($catalogItems as $item)
            <div class="sr-cat-card" onclick="window.focusShowroomSpot && window.focusShowroomSpot({{ $item['id'] }})">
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
    window.__PJE_SHOWROOM_GLBS = @json($glbUrls);
</script>

<script type="module">
import * as THREE from 'three';
import {GLTFLoader} from 'three/addons/loaders/GLTFLoader.js';
import {MeshoptDecoder} from 'three/addons/libs/meshopt_decoder.module.js';
import {RoomEnvironment} from 'three/addons/environments/RoomEnvironment.js';

const stage = document.getElementById('srStageCard');
const GLB_URLS = window.__PJE_SHOWROOM_GLBS || {
  static: '/3d-showroom/assets/static.glb',
  liftA: '/3d-showroom/assets/liftA.glb',
  liftB: '/3d-showroom/assets/liftB.glb'
};

const START = {x: 11, z: 0, yaw: Math.PI / 2};
const BOUNDS = {x0: -10.55, x1: 32, z0: -14, z1: 14};
const LIFT_MAX = 2.0;

let HOTSPOTS = Array.isArray(window.__PJE_SHOWROOM_CATALOG) ? window.__PJE_SHOWROOM_CATALOG : [];

const coarse = matchMedia('(pointer:coarse)').matches;
const uQuality = { value: 0.0 };

function stageW() { return Math.max(1, stage.clientWidth || 800); }
function stageH() { return Math.max(1, stage.clientHeight || 560); }

const R = new THREE.WebGLRenderer({antialias: true, powerPreference: 'high-performance'});
R.setSize(stageW(), stageH());
R.toneMapping = THREE.ACESFilmicToneMapping;
R.toneMappingExposure = 1.06;
R.outputColorSpace = THREE.SRGBColorSpace;
R.shadowMap.enabled = true;
// Sun is static: only re-render shadow map when lift moves / quality changes / models load
R.shadowMap.autoUpdate = false;
stage.prepend(R.domElement);

// On-demand rendering + adaptive resolution state
let needsRender = true;
let stageVisible = true;
let baseDpr = 1, dprScale = 1;
function requestRender() { needsRender = true; }
function applyDpr() {
  R.setPixelRatio(Math.max(0.6, baseDpr * dprScale));
  R.setSize(stageW(), stageH());
  needsRender = true;
}

const maxAniso = R.capabilities.getMaxAnisotropy ? R.capabilities.getMaxAnisotropy() : 4;

const scene = new THREE.Scene();
scene.background = new THREE.Color(0xd7e6f5);
scene.fog = new THREE.Fog(0xdce9f6, 52, 165);

const pm = new THREE.PMREMGenerator(R);
scene.environment = pm.fromScene(new RoomEnvironment(), 0.03).texture;

/* Atmospheric Procedural Sky Dome */
const skyGeo = new THREE.SphereGeometry(220, 32, 20);
const skyMat = new THREE.ShaderMaterial({
  side: THREE.BackSide,
  depthWrite: false,
  uniforms: {
    uSunDir: { value: new THREE.Vector3(22, 30, 12).normalize() },
    uQuality: uQuality
  },
  vertexShader: `
    varying vec3 vWorldDir;
    void main() {
      vWorldDir = normalize(position);
      gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
    }
  `,
  fragmentShader: `
    varying vec3 vWorldDir;
    uniform vec3 uSunDir;
    uniform float uQuality;
    void main() {
      float h = clamp(vWorldDir.y, 0.0, 1.0);
      vec3 zenith = mix(vec3(0.55, 0.73, 0.90), vec3(0.30, 0.54, 0.85), uQuality);
      vec3 horizon = vec3(0.88, 0.93, 0.98);
      vec3 col = mix(horizon, zenith, pow(h, 0.58));
      float sunAmt = max(dot(normalize(vWorldDir), uSunDir), 0.0);
      col += vec3(1.0, 0.95, 0.84) * pow(sunAmt, 14.0) * (0.14 + 0.16 * uQuality);
      col += vec3(1.0, 0.98, 0.92) * smoothstep(0.996, 0.9995, sunAmt) * (0.35 + 0.55 * uQuality);
      gl_FragColor = vec4(col, 1.0);
    }
  `
});
scene.add(new THREE.Mesh(skyGeo, skyMat));

const hemi = new THREE.HemisphereLight(0xffffff, 0x9aa8b8, 0.66);
scene.add(hemi);

const fillLight = new THREE.DirectionalLight(0xeef5ff, 0.75);
fillLight.position.set(10, 4.5, -6);
fillLight.target.position.set(-8, 1.0, 0);
scene.add(fillLight, fillLight.target);

const sun = new THREE.DirectionalLight(0xfff3df, 2.75);
sun.position.set(22, 30, 12);
sun.castShadow = true;
const sc_ = sun.shadow.camera;
sc_.left = -38; sc_.right = 38; sc_.top = 38; sc_.bottom = -38; sc_.near = 1; sc_.far = 90;
sun.shadow.bias = -0.00026;
sun.shadow.normalBias = 0.032;
sun.target.position.set(6, 0, 0);
scene.add(sun, sun.target);

const ceilingLights = [];
for (const x of [-2.2, -5.6, -9]) {
  for (const z of [-3.4, 0, 3.4]) {
    const l = new THREE.PointLight(0xfff5e6, 13.5, 12.0, 1.35);
    l.position.set(x, 3.5, z);
    l._isCore = (z === 0 && (x === -2.2 || x === -9));
    scene.add(l);
    ceilingLights.push(l);
  }
}
const toolFillA = new THREE.PointLight(0xf4f8ff, 7.5, 9.5, 1.3);
toolFillA.position.set(-7.6, 1.45, 2.5);
toolFillA._isDetail = true;
scene.add(toolFillA);
ceilingLights.push(toolFillA);

const toolFillB = new THREE.PointLight(0xf4f8ff, 7.5, 9.5, 1.3);
toolFillB.position.set(-7.6, 1.45, -2.2);
toolFillB._isDetail = true;
scene.add(toolFillB);
ceilingLights.push(toolFillB);

const cam = new THREE.PerspectiveCamera(68, stageW() / stageH(), 0.05, 420);
let yaw = START.yaw, pitch = -0.02;
const pos = new THREE.Vector3(START.x, 1.6, START.z);

/* ============================================================================
   REALISTIC PROCEDURAL PBR & 3D BUMP SHADER SUITE
   ============================================================================ */
const GLSL_COMMON = `
uniform float uQuality;
float h21(vec2 p){p=fract(p*vec2(123.34,456.21));p+=dot(p,p+45.32);return fract(p.x*p.y);}
float h31(vec3 p){p=fract(p*vec3(123.34,456.21,789.18));p+=dot(p,p+45.32);return fract(p.x*p.y*p.z);}
float vn(vec2 p){vec2 i=floor(p),f=fract(p);f=f*f*(3.-2.*f);return mix(mix(h21(i),h21(i+vec2(1,0)),f.x),mix(h21(i+vec2(0,1)),h21(i+vec2(1,1)),f.x),f.y);}
float vn3(vec3 p){
  vec3 i=floor(p),f=fract(p);f=f*f*(3.-2.*f);
  float n00=mix(h31(i),h31(i+vec3(1,0,0)),f.x);
  float n10=mix(h31(i+vec3(0,1,0)),h31(i+vec3(1,1,0)),f.x);
  float n01=mix(h31(i+vec3(0,0,1)),h31(i+vec3(1,0,1)),f.x);
  float n11=mix(h31(i+vec3(0,1,1)),h31(i+vec3(1,1,1)),f.x);
  return mix(mix(n00,n10,f.y),mix(n01,n11,f.y),f.z);
}
float fbm(vec2 p){
  float a=.5,s=0.;
  for(int i=0;i<2;i++){s+=a*vn(p);p*=2.03;a*=.5;}
  if(uQuality > 0.5){
    for(int j=0;j<3;j++){s+=a*vn(p);p*=2.07;a*=.5;}
  }
  return s;
}
float fbm3(vec3 p){
  float a=.5,s=0.;
  s+=a*vn3(p); p*=2.05; a*=.5;
  s+=a*vn3(p); p*=2.07; a*=.5;
  if(uQuality > 0.5){
    s+=a*vn3(p); p*=2.09; a*=.5;
    s+=a*vn3(p);
  }
  return s;
}
float ln(float v,float w){return 1.-smoothstep(w*.5,w,abs(v-floor(v+.5)));}
vec2 triUV(vec3 p, vec3 n){
  vec3 an = abs(n);
  if(an.x > an.y && an.x > an.z) return p.zy;
  if(an.y > an.z) return p.xz;
  return p.xy;
}
vec3 perturbBumpView(vec3 surfNorm, vec3 viewPos, float h, float scale){
  vec3 dpdx = dFdx(viewPos);
  vec3 dpdy = dFdy(viewPos);
  vec3 r1 = cross(dpdy, surfNorm);
  vec3 r2 = cross(surfNorm, dpdx);
  float det = dot(dpdx, r1);
  if(abs(det) < 1e-7) return surfNorm;
  float dhdx = dFdx(h);
  float dhdy = dFdy(h);
  vec3 grad = sign(det) * (dhdx * r1 + dhdy * r2);
  return normalize(abs(det) * surfNorm - scale * grad);
}
`;

function patch(mat, kind) {
  mat.onBeforeCompile = sh => {
    sh.uniforms.uQuality = uQuality;
    sh.vertexShader = 'varying vec3 vWP; varying vec3 vWN; varying vec3 vLP; varying vec3 vLN;\n' +
      sh.vertexShader.replace('#include <project_vertex>', `#include <project_vertex>
      vLP = transformed;
      vLN = normalize(objectNormal);
      vec4 wp_ = vec4(transformed,1.0); vec3 n_ = objectNormal;
      #ifdef USE_INSTANCING
        wp_ = instanceMatrix*wp_; n_ = mat3(instanceMatrix)*n_;
      #endif
      vWP = (modelMatrix*wp_).xyz; vWN = normalize(mat3(modelMatrix)*n_);`);

    let body = '';

    /* Facade paint: PJE workshop (x < 2.5) = navy ACP cladding + PJE blue band + white coping + charcoal plinth.
       Buildings across the street get a varied soft paint palette per block. */
    if (kind === 'facade') body = `
      vec2 uv_ = abs(vWN.x)>.5 ? vec2(vWP.z,vWP.y) : vec2(vWP.x,vWP.y);
      float vert_ = step(abs(vWN.y), .5);
      float panel = max(ln(uv_.x/1.2,.028), ln(uv_.y/1.2,.028)) * vert_;
      float nF_ = fbm(uv_*3.2);
      float isPJE = 1.0 - step(2.5, vWP.x);

      vec3 navy   = vec3(0.010, 0.045, 0.150);
      vec3 brand  = vec3(0.000, 0.200, 0.950);
      vec3 coping = vec3(0.800, 0.820, 0.850);
      vec3 plinth = vec3(0.045, 0.048, 0.055);
      float band = step(3.32, vWP.y) * step(vWP.y, 3.62);
      float cop  = step(5.45, vWP.y);
      float low  = 1.0 - step(0.55, vWP.y);
      vec3 pje = mix(navy, brand, band);
      pje = mix(pje, coping, cop);
      pje = mix(pje, plinth, low);
      pje = mix(pje, coping * 0.9, 1.0 - vert_);

      float bid = h21(vec2(floor(vWP.z/9.0), floor(vWP.x/11.0)));
      vec3 other = bid < .25 ? vec3(.86,.84,.80) : (bid < .5 ? vec3(.72,.76,.80) : (bid < .75 ? vec3(.80,.70,.58) : vec3(.62,.70,.74)));
      other = mix(other, other * 0.55, low);

      diffuseColor.rgb = mix(other, pje, isPJE);
      float ao_ = mix(1.0, 0.84 + 0.16*smoothstep(0.0, 0.45, vWP.y), uQuality);
      diffuseColor.rgb *= (0.95 + 0.08*nF_) * (1.0 - mix(0.15, 0.30, isPJE) * panel) * ao_;
      metalnessFactor_ = isPJE * ((1.0 - band) * (1.0 - cop) * (1.0 - low) * 0.35 + band * 0.15);
      roughnessFactor_ = mix(0.55 + 0.10*nF_, mix(0.24, 0.32, band) + 0.30*panel, isPJE);
      if(uQuality > 0.5){
        bumpH_ = -0.5*panel + 0.06*nF_;
        bumpS_ = 0.014;
      }`;

    if (kind === 'nb') body = `
      diffuseColor.rgb = vec3(.81,.78,.74);
      float side_ = step(abs(vWN.y),.5); vec2 uv_ = abs(vWN.x)>.5 ? vec2(vWP.z,vWP.y) : vec2(vWP.x,vWP.y);
      diffuseColor.rgb *= 0.92+0.12*fbm(uv_*2.5);
      vec2 c_ = vec2(uv_.x/3.2, (uv_.y-1.1)/3.0); vec2 f_ = fract(c_)-.5;
      float win = step(abs(f_.x),.30)*step(abs(f_.y),.26)*step(1.0,uv_.y)*side_*step(c_.y,2.4);
      float frame_ = step(abs(f_.x),.33)*step(abs(f_.y),.29)*step(1.0,uv_.y)*side_*step(c_.y,2.4)-win;
      vec3 glass_ = mix(vec3(.16,.24,.34), vec3(.45,.60,.75), smoothstep(.0,1.,f_.y+.5));
      diffuseColor.rgb = mix(diffuseColor.rgb, vec3(.78), frame_*.6); diffuseColor.rgb = mix(diffuseColor.rgb, glass_, win);
      if(uQuality > 0.5 && win > 0.5) roughnessFactor_ = 0.08;`;

    if (kind === 'paving') body = `
      diffuseColor.rgb = vec3(.53,.49,.45);
      vec2 q_ = vWP.xz*vec2(1./.22,1./.11); float row_ = floor(q_.y); q_.x += row_*.5; vec2 b_ = fract(q_); vec2 id_ = floor(q_);
      float g_ = step(b_.x,.045)+step(b_.y,.09); float v_ = h21(id_);
      float gr_ = clamp(g_,0.,1.);
      float nP_ = fbm(vWP.xz*4.2);
      diffuseColor.rgb *= (.83+.28*v_) * (1.-.45*gr_) * (.95+.10*nP_);
      if(uQuality > 0.5){
        roughnessFactor_ = mix(0.62 + 0.14*v_, 0.92, gr_);
        bumpH_ = (1.0 - gr_)*0.6 + 0.18*nP_;
        bumpS_ = 0.018;
      }`;

    if (kind === 'asphalt') body = `
      diffuseColor.rgb = vec3(.10,.105,.115);
      float nA_ = fbm(vWP.xz*9.);
      float grit_ = h21(floor(vWP.xz*64.));
      diffuseColor.rgb *= .80+.34*nA_ + (.08 + .06*uQuality)*grit_;
      if(uQuality > 0.5){
        roughnessFactor_ = clamp(0.72 + 0.18*nA_ - 0.08*grit_, 0.48, 0.95);
        bumpH_ = 0.5*nA_ + 0.35*grit_;
        bumpS_ = 0.012;
      }`;

    if (kind === 'wall') body = `
      diffuseColor.rgb = vec3(.92,.93,.95);
      vec2 wuv_ = abs(vWN.x)>.5 ? vWP.zy : vWP.xy;
      float wao_ = mix(1.0, 0.80 + 0.20*smoothstep(0.0, 0.42, vWP.y), uQuality);
      float topao_ = mix(1.0, 0.88 + 0.12*smoothstep(4.2, 3.2, vWP.y), uQuality);
      diffuseColor.rgb *= (.95+.07*fbm(wuv_*3.0)) * wao_ * topao_;
      if(uQuality > 0.5) roughnessFactor_ = 0.46 + 0.10*fbm(wuv_*9.0);`;

    if (kind === 'floor') body = `
      diffuseColor.rgb = vec3(.54,.58,.62);
      float j_ = max(ln(vWP.x/2.0,.011), ln(vWP.z/2.0,.011));
      float micro_ = fbm(vWP.xz*2.4);
      float fine_ = uQuality > 0.5 ? fbm(vWP.xz*14.0) : 0.5;
      diffuseColor.rgb *= (.96+.06*micro_)*(1.-.22*j_);
      roughnessFactor_ = mix(.20+.10*micro_, clamp(.08 + .08*micro_ + .03*fine_ + .36*j_, .06, .55), uQuality);
      if(uQuality > 0.5){ bumpH_ = -0.6*j_ + 0.06*fine_; bumpS_ = 0.006; }`;

    if (kind === 'tire') body = `
      vec2 wheelRad = vec2(abs(vLP.x) - 0.7934, vLP.y);
      float r_ = length(wheelRad);
      float ang_ = atan(wheelRad.y, wheelRad.x);
      float sideMask = smoothstep(0.32, 0.62, abs(vLN.z));
      float crownMask = 1.0 - sideMask;

      float grooveDepthAO = mix(1.0, smoothstep(0.1945, 0.2052, r_), crownMask);
      float geomCurv = clamp(length(fwidth(vLN)) * 3.2, 0.0, 1.0);
      float grain_ = fbm3(vLP * 140.0);
      float sipe_ = sin(ang_ * 72.0 + vLP.z * 38.0);
      float fineSipes = smoothstep(0.86, 0.96, abs(sipe_)) * crownMask * smoothstep(0.202, 0.2055, r_);

      float ring1 = ln((r_ - 0.142) * 115.0, 0.14);
      float ring2 = ln((r_ - 0.178) * 115.0, 0.14);
      float ring3 = ln((r_ - 0.191) * 130.0, 0.12);
      float knurlBand = smoothstep(0.148, 0.153, r_) * smoothstep(0.175, 0.170, r_);
      float knurl = (0.5 + 0.5 * sin(ang_ * 196.0)) * knurlBand;
      float sideRelief = sideMask * (0.55 * max(max(ring1, ring2), ring3) + 0.45 * knurl);

      vec3 treadBase = vec3(0.088, 0.092, 0.098) * (0.86 + 0.24 * grain_);
      treadBase = mix(treadBase, vec3(0.118, 0.122, 0.128), crownMask * smoothstep(0.2042, 0.2065, r_) * 0.55);
      treadBase *= (0.15 + 0.85 * grooveDepthAO);
      treadBase *= (1.0 - 0.45 * fineSipes);
      treadBase += vec3(0.026) * geomCurv * grooveDepthAO * crownMask;

      vec3 sideBase = vec3(0.052, 0.055, 0.060) * (0.90 + 0.18 * grain_);
      sideBase += vec3(0.020) * sideRelief;

      diffuseColor.rgb = mix(treadBase, sideBase, sideMask);
      roughnessFactor_ = mix(
        clamp(0.64 + 0.14 * grain_ - 0.10 * geomCurv, 0.44, 0.84),
        clamp(0.35 + 0.12 * grain_ - 0.08 * sideRelief, 0.24, 0.54),
        sideMask
      );
      bumpH_ = sideRelief * 0.85 - fineSipes * 0.65 + grain_ * (0.14 + 0.16 * uQuality);
      bumpS_ = mix(0.008, 0.017, uQuality);`;

    if (kind === 'brake_disc') body = `
      vec2 dRad = vec2(abs(vLP.x) - 0.889, vLP.y);
      float r_ = length(dRad);
      float ang_ = atan(dRad.y, dRad.x);
      float faceMask = smoothstep(0.4, 0.8, abs(vLN.z));
      float grooves = 0.5 + 0.5 * sin(r_ * 520.0);
      float slotWave = abs(sin(ang_ * 10.0 - r_ * 26.0));
      float slot = (1.0 - smoothstep(0.0, 0.09, slotWave)) * smoothstep(0.10, 0.12, r_) * smoothstep(0.195, 0.18, r_) * faceMask;
      vec3 steelCol = vec3(0.46, 0.49, 0.53) * (0.86 + 0.22 * grooves);
      diffuseColor.rgb = mix(steelCol, vec3(0.05, 0.055, 0.06), slot);
      metalnessFactor_ = mix(0.88, 0.25, slot);
      roughnessFactor_ = mix(0.20 + 0.14 * (1.0 - grooves), 0.75, slot);
      bumpH_ = grooves * 0.35 - slot * 1.2;
      bumpS_ = mix(0.006, 0.014, uQuality);`;

    if (kind === 'diamond_plate') body = `
      vec3 baseCol = diffuseColor.rgb;
      float isRed = step(0.45, baseCol.r) * step(baseCol.g, 0.15);
      baseCol = isRed > 0.5 ? vec3(0.68, 0.04, 0.05) : vec3(0.36, 0.40, 0.46);
      vec2 puv = vWP.xz * 26.0;
      vec2 cell = floor(puv);
      vec2 f = fract(puv) - 0.5;
      float alt = mod(cell.x + cell.y, 2.0);
      vec2 rf = alt > 0.5 ? vec2(f.x + f.y, f.y - f.x) : vec2(f.x - f.y, f.x + f.y);
      float lug = (1.0 - smoothstep(0.10, 0.17, abs(rf.x))) * (1.0 - smoothstep(0.28, 0.38, abs(rf.y)));
      lug *= smoothstep(0.35, 0.75, abs(vWN.y));
      float wear = fbm(vWP.xz * 3.5);
      float scuff = fbm(vWP.xz * 18.0);
      vec3 lugCol = isRed > 0.5 ? mix(baseCol * 1.18, vec3(0.62, 0.65, 0.70), 0.38 * wear) : baseCol * 1.28;
      diffuseColor.rgb = mix(baseCol * (0.80 + 0.22 * wear), lugCol, lug) * (0.94 + 0.10 * scuff);
      metalnessFactor_ = isRed > 0.5 ? mix(0.38, 0.72, lug * 0.6) : mix(0.68, 0.88, lug);
      roughnessFactor_ = clamp(mix(0.44, 0.20, lug) + 0.10 * (1.0 - wear), 0.15, 0.62);
      bumpH_ = lug * 0.95 + 0.08 * scuff;
      bumpS_ = mix(0.010, 0.022, uQuality);`;

    if (kind === 'machine_coat') body = `
      vec2 muv = triUV(vWP, vWN);
      float peel = fbm3(vWP * 72.0);
      float macro = fbm(muv * 4.5);
      float edgeCurv = clamp(length(fwidth(vWN)) * 2.4, 0.0, 1.0);
      float vertSide = step(abs(vWN.y), 0.35);
      float panelSeam = max(ln(muv.x * 2.6, 0.018), ln(muv.y * 2.2, 0.018)) * vertSide * 0.55;
      float louverZone = vertSide * smoothstep(0.20, 0.23, vWP.y) * smoothstep(0.48, 0.45, vWP.y) * step(fract(muv.x * 1.6), 0.55);
      float louver = louverZone * (0.5 + 0.5 * sin(vWP.y * 190.0));
      float floorAO = 0.76 + 0.24 * smoothstep(0.0, 0.32, vWP.y);

      diffuseColor.rgb *= (0.94 + 0.10 * macro) * (1.0 - 0.25 * panelSeam) * (1.0 - 0.32 * louver) * floorAO;
      diffuseColor.rgb = mix(diffuseColor.rgb, mix(diffuseColor.rgb * 1.35, vec3(0.75, 0.78, 0.82), 0.28), edgeCurv * 0.45);
      metalnessFactor_ = clamp(0.26 + 0.22 * edgeCurv, 0.15, 0.65);
      roughnessFactor_ = clamp(0.18 + 0.11 * peel - 0.05 * edgeCurv + 0.22 * panelSeam, 0.11, 0.52);
      bumpH_ = 0.22 * peel - 0.75 * panelSeam - 0.65 * louver;
      bumpS_ = mix(0.005, 0.013, uQuality);`;

    if (kind === 'machined_metal') body = `
      vec2 muv = triUV(vWP, vWN);
      vec2 tcRad = vWP.xz - vec2(-9.70, 2.30);
      float isTurntable = step(length(tcRad), 0.45) * smoothstep(0.5, 0.85, abs(vWN.y));
      float latheRings = 0.5 + 0.5 * sin(length(tcRad) * 340.0);
      float clampSlot = (1.0 - smoothstep(0.0, 0.035, min(abs(tcRad.x), abs(tcRad.y)))) * step(0.06, length(tcRad)) * step(length(tcRad), 0.31) * isTurntable;

      float brush = 0.5 + 0.5 * sin((muv.x * 180.0 + muv.y * 25.0) + fbm(muv * 22.0) * 2.5);
      float microM = fbm3(vWP * 95.0);
      float edgeCurv = clamp(length(fwidth(vWN)) * 2.2, 0.0, 1.0);

      float grainMix = mix(brush, latheRings, isTurntable);
      diffuseColor.rgb = max(diffuseColor.rgb, vec3(0.24, 0.26, 0.30));
      diffuseColor.rgb *= (0.90 + 0.18 * grainMix) * (1.0 - 0.55 * clampSlot);
      diffuseColor.rgb += vec3(0.06) * edgeCurv;
      metalnessFactor_ = mix(0.88, 0.35, clampSlot);
      roughnessFactor_ = clamp(0.16 + 0.12 * (1.0 - grainMix) + 0.06 * microM + 0.35 * clampSlot, 0.08, 0.55);
      bumpH_ = 0.28 * grainMix + 0.12 * microM - 1.1 * clampSlot;
      bumpS_ = mix(0.004, 0.011, uQuality);`;

    if (kind === 'dark_industrial') body = `
      vec2 duv = triUV(vWP, vWN);
      float castGrain = fbm3(vWP * 90.0);
      float edgeCurv = clamp(length(fwidth(vWN)) * 2.8, 0.0, 1.0);
      float floorAO = 0.78 + 0.22 * smoothstep(0.0, 0.30, vWP.y);

      vec3 lifted = max(diffuseColor.rgb, vec3(0.072, 0.076, 0.084));
      float isLiftPost = step(abs(abs(vWP.x + 5.6) - 1.8), 0.9) * step(abs(vWN.y), 0.25) * step(0.35, vWP.y) * step(vWP.y, 2.1);
      float safetyRack = isLiftPost * step(abs(fract(duv.x * 4.0) - 0.5), 0.12) * smoothstep(0.4, 0.8, sin(vWP.y * 52.0));

      diffuseColor.rgb = lifted * (0.88 + 0.24 * castGrain) * (1.0 - 0.35 * safetyRack) * floorAO;
      diffuseColor.rgb += vec3(0.048, 0.052, 0.058) * edgeCurv;
      roughnessFactor_ = clamp(0.42 + 0.18 * castGrain - 0.12 * edgeCurv, 0.22, 0.74);
      bumpH_ = 0.35 * castGrain - 0.7 * safetyRack;
      bumpS_ = mix(0.006, 0.014, uQuality);`;

    sh.fragmentShader = 'varying vec3 vWP; varying vec3 vWN; varying vec3 vLP; varying vec3 vLN;\n' +
      GLSL_COMMON +
      sh.fragmentShader
        .replace('#include <color_fragment>', '#include <color_fragment>\nfloat roughnessFactor_=-1.; float metalnessFactor_=-1.; float bumpH_=0.; float bumpS_=0.;\n' + body)
        .replace('#include <roughnessmap_fragment>', '#include <roughnessmap_fragment>\nif(roughnessFactor_>=0.) roughnessFactor = roughnessFactor_;')
        .replace('#include <metalnessmap_fragment>', '#include <metalnessmap_fragment>\nif(metalnessFactor_>=0.) metalnessFactor = metalnessFactor_;')
        .replace('#include <normal_fragment_maps>', '#include <normal_fragment_maps>\nif(bumpS_ > 0.0) normal = perturbBumpView(normal, -vViewPosition, bumpH_, bumpS_);');
  };
  mat.customProgramCacheKey = () => 'pje_v3_' + kind;
  mat.needsUpdate = true;
}

const KIND = [
  [/^BKM_Fasad/, 'facade'],
  [/^BKM_Nb/, 'nb'],
  [/^BKM_Paving/, 'paving'],
  [/^BK_Aspal/, 'asphalt'],
  [/^BKM_DindingDalam/, 'wall'],
  [/^BKM_Epoxy/, 'floor'],
  [/^Karet$/, 'tire'],
  [/^Cakram$/, 'brake_disc'],
  [/^(L_Diamond|L_MerahDiamond)$/, 'diamond_plate'],
  [/^(TC_Merah|TC_Kuning|P_Biru|P_BiruTua|P_Merah|P_Kuning|L_BiruPJE|L_Merah|L_Kuning|Kaliper_Teal|BKM_Merah|BKM_Kuning)$/, 'machine_coat'],
  [/^(TC_Alu|TC_Baja|TC_Pedal|P_Baja$|P_Zinc|L_Zinc|Alloy|Velg_Grafit|Perak|BKM_Baja)$/, 'machined_metal'],
  [/^(TC_Hitam|TC_Abu|TC_Abu2|TC_Gelap|TC_Karet|TC_Tombol|P_Hitam|P_Abu|P_BajaGelap|P_Selang|L_Baja|L_Hitam|L_Karet|R2$|BK_Hitam|Trim_Hitam|Plastik_Hitam|Celah)$/, 'dark_industrial']
];

const reactiveMaterials = [];
const allShadowMeshes = [];

function enhance(root) {
  root.traverse(o => {
    if (!o.isMesh || !o.material) return;
    const m = o.material;
    const mName = m.name || '';
    if (/^BKM_Daun/.test(mName)) m.color.setRGB(0.14, 0.42, 0.17);
    // Teal accent trim -> PJE brand blue so it matches the facade paint
    if (mName === 'BKM_Teal') {
      m.color.setRGB(0.0, 0.18, 0.85);
      if (m.emissive) m.emissive.setRGB(0.0, 0.06, 0.28);
    }

    for (const tex of [m.map, m.emissiveMap]) {
      if (tex) {
        tex.anisotropy = maxAniso;
        tex.needsUpdate = true;
      }
    }
    if (/^(scr_align_m|scr_bal_m|scr_scan_m|BKM_TV|BKM_EV|BKM_Papan)/.test(mName) && m.emissiveMap) {
      m.emissiveIntensity = 0.58;
      m.roughness = 0.12;
    }

    const canCast = !m.transparent;
    o.castShadow = canCast;
    o.receiveShadow = true;
    if (canCast) {
      o.geometry.computeBoundingSphere();
      const rad = o.geometry.boundingSphere ? o.geometry.boundingSphere.radius : 1;
      allShadowMeshes.push({ mesh: o, radius: rad });
    }

    const k = KIND.find(([re]) => re.test(mName));
    if (k && !m._pje) {
      m._pje = 1;
      const kindName = k[1];
      patch(m, kindName);
      m._pjeKind = kindName;
      reactiveMaterials.push(m);
      return;
    }

    if (!m._pjePbr) {
      m._pjePbr = 1;
      m._origRough = m.roughness ?? 0.4;
      m._origMetal = m.metalness ?? 0.0;
      m._isCarPaint = /^(Cat_|Hitam_Kilap|Atap_Hitam)/.test(mName);
      m._isChrome = /(Krom|Kuningan)/.test(mName);
      m._isGlass = /(Kaca|Lensa)/.test(mName);
      reactiveMaterials.push(m);
    }
  });
}

function applyQuality() {
  uQuality.value = 0.0;

  baseDpr = Math.min(devicePixelRatio || 1, coarse ? 1.0 : 1.2);
  dprScale = 1;
  applyDpr();
  R.toneMappingExposure = 1.06;

  const targetShadow = coarse ? 1024 : 1536;
  R.shadowMap.type = THREE.PCFShadowMap;
  if (sun.shadow.mapSize.x !== targetShadow) {
    sun.shadow.mapSize.set(targetShadow, targetShadow);
    if (sun.shadow.map) {
      sun.shadow.map.dispose();
      sun.shadow.map = null;
    }
  }
  R.shadowMap.needsUpdate = true;

  scene.environmentIntensity = 0.72;
  sun.intensity = 2.65;
  hemi.intensity = 0.65;
  fillLight.intensity = 0.70;
  ceilingLights.forEach(l => {
    if (l._isDetail) {
      l.visible = !coarse;
    } else {
      l.visible = !!l._isCore;
      l.intensity = 21.0;
    }
  });

  allShadowMeshes.forEach(({ mesh, radius }) => {
    mesh.castShadow = radius > 0.35;
  });

  reactiveMaterials.forEach(m => {
    if (m._pjeKind === 'floor') {
      m.envMapIntensity = 1.15;
      m.metalness = 0.02;
    } else if (m._pjeKind === 'tire') {
      m.envMapIntensity = 1.1;
      m.metalness = 0.04;
    } else if (m._pjeKind === 'brake_disc' || m._pjeKind === 'machined_metal' || m._pjeKind === 'diamond_plate') {
      m.envMapIntensity = 1.35;
    } else if (m._pjeKind === 'machine_coat') {
      m.envMapIntensity = 1.2;
    } else if (m._pjeKind === 'dark_industrial') {
      m.envMapIntensity = 1.05;
    } else if (m._isCarPaint) {
      m.roughness = 0.12;
      m.metalness = 0.18;
      m.envMapIntensity = 1.35;
    } else if (m._isChrome) {
      m.roughness = Math.max(0.06, m._origRough * 0.8);
      m.metalness = Math.max(0.85, m._origMetal);
      m.envMapIntensity = 1.35;
    } else if (m._isGlass) {
      m.envMapIntensity = 1.25;
    } else {
      m.envMapIntensity = 1.0;
    }
  });

  requestRender();
  const hudLbl = document.getElementById('srHudModeLabel');
  if (hudLbl) {
    hudLbl.textContent = 'Katalog Bengkel Interaktif';
  }
}

applyQuality();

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

/* ---- Weighted Model Loader (Served via Laravel Binary Asset Route) ---- */
const solids = [];
const solidBoxes = [];

/* BVH-accelerated raycasting (three-mesh-bvh). Loaded non-blocking; falls back to default raycast if CDN fails. */
let bvhApi = null;
const bvhQueue = [];
function scheduleBVHBuild() {
  if (!bvhApi) return;
  bvhQueue.length = 0;
  solids.forEach(m => { if (!m.geometry.boundsTree) bvhQueue.push(m); });
  const step = () => {
    const t0 = performance.now();
    while (bvhQueue.length && performance.now() - t0 < 8) {
      const m = bvhQueue.shift();
      if (m.geometry.boundsTree) continue;
      try { m.geometry.boundsTree = new bvhApi.MeshBVH(m.geometry); } catch (e) { /* keep default raycast */ }
    }
    if (bvhQueue.length) setTimeout(step, 0);
  };
  step();
}
import('three-mesh-bvh').then(mod => {
  bvhApi = mod;
  THREE.Mesh.prototype.raycast = mod.acceleratedRaycast;
  if (loadedCount >= 3) scheduleBVHBuild();
}).catch(() => {});
const lifts = {
  A: {h: 1.95, h0: 1.95, to: 1.95, g: null},
  B: {h: 0, h0: 0, to: 0, g: null}
};
const FILE_WEIGHTS = {static: 1.85, liftA: 0.83, liftB: 0.83};
const TOTAL_WEIGHT = 1.85 + 0.83 + 0.83;
const prog = {static: 0, liftA: 0, liftB: 0};

const upd = () => {
  let sum = 0;
  for (const [k, w] of Object.entries(FILE_WEIGHTS)) sum += (prog[k] || 0) * w;
  const p = Math.min(100, Math.round((sum / TOTAL_WEIGHT) * 100));
  const barFill = document.querySelector('#srBar i');
  const pctEl = document.getElementById('srPct');
  if (barFill) barFill.style.width = p + '%';
  if (pctEl) pctEl.textContent = 'Memuat showroom 3D… ' + p + '%';
};

const loader = new GLTFLoader();
loader.setMeshoptDecoder(MeshoptDecoder);

let loadedCount = 0;
const fin = () => {
  if (++loadedCount === 3) {
    applyQuality();
    scheduleBVHBuild();
    // Pre-compile all shaders before revealing so the first look-around doesn't hitch
    const finishLoad = () => {
      const l = document.getElementById('srLoad');
      if (l) {
        l.style.opacity = 0;
        setTimeout(() => l.remove(), 550);
      }
      R.shadowMap.needsUpdate = true;
      requestRender();
    };
    if (typeof R.compileAsync === 'function') {
      R.compileAsync(scene, cam).then(finishLoad).catch(finishLoad);
    } else {
      finishLoad();
    }
  }
};

const loadModel = (key, url, done) => loader.load(
  url,
  g => {
    prog[key] = 1;
    upd();
    enhance(g.scene);
    scene.add(g.scene);
    g.scene.updateMatrixWorld(true);
    const liftKey = key === 'liftA' ? 'A' : (key === 'liftB' ? 'B' : null);
    g.scene.traverse(o => {
      if (o.isMesh && o.material && !o.material.transparent && !(o.material.transmission > 0)) {
        solids.push(o);
        solidBoxes.push({ mesh: o, box: new THREE.Box3().setFromObject(o), lift: liftKey });
      }
    });
    done(g.scene);
    requestRender();
  },
  e => {
    if (e.total) {
      prog[key] = Math.min(1, e.loaded / e.total);
      upd();
    }
  },
  err => {
    const pctEl = document.getElementById('srPct');
    if (pctEl) pctEl.textContent = 'Gagal memuat model 3D (' + key + '): ' + (err?.message || 'Error');
  }
);

loadModel('static', GLB_URLS.static, fin);
loadModel('liftA', GLB_URLS.liftA, g => { lifts.A.g = g; fin(); });
loadModel('liftB', GLB_URLS.liftB, g => { lifts.B.g = g; fin(); });

/* ---- Hotspots & Catalog Card UI (Scoped to Stage) ---- */
const card = document.getElementById('srCard');
const lc = document.getElementById('srLiftCtrl');
const lr = document.getElementById('srLiftRange');
const lh = document.getElementById('srLiftHeight');
const bu = document.getElementById('srLiftUp');
const bd = document.getElementById('srLiftDn');
let cur = null;
let hsEls = [];

function syncJumpChips(activeId) {
  document.querySelectorAll('.sr-jump-chip').forEach(chip => {
    chip.classList.toggle('is-active', parseInt(chip.getAttribute('data-spot-id'), 10) === activeId);
  });
}

function rebuildHotspots(items) {
  hsEls.forEach(el => el.remove());
  hsEls = [];
  HOTSPOTS = items.map((item, idx) => {
    const h = Object.assign({}, item);
    h.id = h.id || (idx + 1);
    const p = h.pos || h.p || [0, 1.2, 0];
    h.pos = p;
    h.v = new THREE.Vector3(p[0], p[1], p[2]);
    h.y0 = p[1];
    const b = document.createElement('div');
    b.className = 'sr-hs';
    b.innerHTML = h.id + '<span>' + (h.short_label || h.title) + '</span>';
    b.onclick = e => { e.stopPropagation(); openSpot(h); };
    stage.appendChild(b);
    hsEls.push(b);
    return h;
  });
}

rebuildHotspots(HOTSPOTS);

let fly = null;

function openSpot(h) {
  if (!h) return;
  cur = h;
  hsEls.forEach((el, idx) => el.classList.toggle('is-selected', HOTSPOTS[idx] === h));
  syncJumpChips(h.id);

  const imgEl = document.getElementById('srCardImg');
  imgEl.src = h.image || '/images/cat-four-post-lift.png';
  imgEl.alt = h.title || 'Produk PJE';
  document.getElementById('srCardBadge').textContent = h.badge || 'Katalog PJE';
  document.getElementById('srCardTitle').textContent = h.title || '';
  document.getElementById('srCardDesc').textContent = h.spec || '';
  document.getElementById('srCardLink').href = h.url || '/products';
  document.getElementById('srCardCat').href = h.category_url || '/products';

  card.style.display = 'block';
  lc.style.display = h.lift ? 'block' : 'none';
  if (h.lift) syncLiftUI();

  let to;
  if (Array.isArray(h.cam)) {
    to = new THREE.Vector3(h.cam[0], 1.6, h.cam[2]);
  } else {
    const dir = new THREE.Vector3(pos.x - h.v.x, 0, pos.z - h.v.z);
    if (dir.lengthSq() < 0.01) dir.set(1, 0, 0);
    dir.normalize();
    to = new THREE.Vector3(h.v.x + dir.x * 3.2, 1.6, h.v.z + dir.z * 3.2);
  }
  const targetLook = Array.isArray(h.look) ? new THREE.Vector3(...h.look) : h.v;
  const dx = targetLook.x - to.x;
  const dz = targetLook.z - to.z;
  const dist2d = Math.max(0.5, Math.hypot(dx, dz));
  fly = {
    from: pos.clone(),
    to,
    y0: yaw,
    y1: Math.atan2(-dx, -dz),
    p1: Math.atan2(targetLook.y - 1.6, dist2d),
    t: 0
  };
}

function closeSpot() {
  card.style.display = 'none';
  cur = null;
  hsEls.forEach(el => el.classList.remove('is-selected'));
  syncJumpChips(0);
}

window.focusShowroomSpot = function(id) {
  const found = HOTSPOTS.find(h => h.id === id);
  if (found) openSpot(found);
  const rect = stage.getBoundingClientRect();
  if (rect.top < 60 || rect.bottom > window.innerHeight) {
    stage.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
  stage.focus({ preventScroll: true });
};

function syncLiftUI() {
  if (!cur || !cur.lift) return;
  const L = lifts[cur.lift];
  lr.value = Math.round((L.to / LIFT_MAX) * 100);
  lh.textContent = L.h.toFixed(2).replace('.', ',') + ' m';
  bu.classList.toggle('on', L.to >= LIFT_MAX - 0.01);
  bd.classList.toggle('on', L.to <= 0.01);
}

bu.onclick = () => { if (cur?.lift) { lifts[cur.lift].to = LIFT_MAX; syncLiftUI(); } };
bd.onclick = () => { if (cur?.lift) { lifts[cur.lift].to = 0; syncLiftUI(); } };
lr.oninput = () => { if (cur?.lift) { lifts[cur.lift].to = (lr.value / 100) * LIFT_MAX; syncLiftUI(); } };
document.getElementById('srCardClose').onclick = closeSpot;

/* ---- Scoped First-Person Controls, Picking & Collision ---- */
const keys = {};
let stageHovered = false;
stage.addEventListener('pointerenter', () => { stageHovered = true; });
stage.addEventListener('pointerleave', () => { stageHovered = false; });

addEventListener('keydown', e => {
  const tag = (document.activeElement && document.activeElement.tagName) || '';
  if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return;
  if (e.key === 'Escape' && cur) {
    closeSpot();
    return;
  }
  if ((stageHovered || document.activeElement === stage || document.fullscreenElement === stage) &&
      ['ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight'].includes(e.code)) {
    e.preventDefault();
  }
  keys[e.code] = true;
});
addEventListener('keyup', e => { keys[e.code] = false; });
addEventListener('blur', () => { for (const k in keys) keys[k] = false; });

let drag = null, joy = null;
const joyEl = document.getElementById('srJoy');
const knob = joyEl.firstElementChild;
if (coarse) joyEl.style.display = 'block';

const ray = new THREE.Raycaster();
function fadeHelp() {
  const helpEl = document.getElementById('srHelp');
  if (helpEl) helpEl.style.opacity = 0;
}

R.domElement.addEventListener('pointerdown', e => {
  stage.focus({ preventScroll: true });
  try { R.domElement.setPointerCapture(e.pointerId); } catch (_) {}
  drag = {x: e.clientX, y: e.clientY, id: e.pointerId, moved: 0};
  fadeHelp();
});
R.domElement.addEventListener('pointermove', e => {
  if (!drag || e.pointerId !== drag.id) return;
  const dx = e.clientX - drag.x, dy = e.clientY - drag.y;
  drag.x = e.clientX; drag.y = e.clientY;
  drag.moved += Math.abs(dx) + Math.abs(dy);
  yaw += dx * 0.0042;
  pitch = Math.max(-1.18, Math.min(1.18, pitch + dy * 0.0035));
  if (drag.moved > 6) fly = null;
  requestRender();
});
function endDrag(e) {
  if (!drag || (e && e.pointerId !== undefined && e.pointerId !== drag.id)) return;
  if (e && e.type === 'pointerup' && drag.moved < 6) pick3D(e.clientX, e.clientY);
  drag = null;
}
R.domElement.addEventListener('pointerup', endDrag);
R.domElement.addEventListener('pointercancel', endDrag);

function pick3D(clientX, clientY) {
  const rect = R.domElement.getBoundingClientRect();
  if (!rect.width || !rect.height) return;
  const ndcX = ((clientX - rect.left) / rect.width) * 2 - 1;
  const ndcY = -((clientY - rect.top) / rect.height) * 2 + 1;
  ray.setFromCamera(new THREE.Vector2(ndcX, ndcY), cam);
  ray.far = 24;
  ray.firstHitOnly = true;
  for (const k of ['A', 'B']) {
    if (lifts[k].g && ray.intersectObject(lifts[k].g, true).length) {
      openSpot(HOTSPOTS.find(h => h.lift === k));
      return;
    }
  }
  const hits = ray.intersectObjects(solids, false);
  if (hits.length) {
    const pt = hits[0].point;
    let best = null, bestDist = 1.65;
    for (const h of HOTSPOTS) {
      const d = pt.distanceTo(h.v);
      if (d < bestDist) { bestDist = d; best = h; }
    }
    if (best) openSpot(best);
  }
}

joyEl.addEventListener('pointerdown', e => {
  try { joyEl.setPointerCapture(e.pointerId); } catch (_) {}
  joy = {id: e.pointerId, x: 0, y: 0};
  upJoy(e);
  fadeHelp();
});
joyEl.addEventListener('pointermove', e => { if (joy && e.pointerId === joy.id) upJoy(e); });
function endJoy(e) {
  if (!joy || (e && e.pointerId !== undefined && e.pointerId !== joy.id)) return;
  joy = null;
  knob.style.transform = '';
}
joyEl.addEventListener('pointerup', endJoy);
joyEl.addEventListener('pointercancel', endJoy);

function upJoy(e) {
  const r = joyEl.getBoundingClientRect();
  const half = r.width / 2;
  let x = (e.clientX - r.left - half) / (half * 0.82);
  let y = (e.clientY - r.top - half) / (half * 0.82);
  const m = Math.hypot(x, y);
  if (m > 1) { x /= m; y /= m; }
  joy.x = x; joy.y = y;
  knob.style.transform = `translate(${x * 32}px,${y * 32}px)`;
  fly = null;
}

function syncStageSize() {
  const w = stageW(), h = stageH();
  R.setSize(w, h);
  cam.aspect = w / h;
  cam.updateProjectionMatrix();
  requestRender();
}
addEventListener('resize', syncStageSize);
if (typeof ResizeObserver !== 'undefined') {
  new ResizeObserver(syncStageSize).observe(stage);
}

const rayW = new THREE.Raycaster();
rayW.firstHitOnly = true;
const colOrigin = new THREE.Vector3();
const colDir = new THREE.Vector3();
const nearSolids = [];

// Only test meshes whose world bounding box is near the player (body height 0.3–1.2 m)
function gatherNear(px, pz, r) {
  nearSolids.length = 0;
  for (const s of solidBoxes) {
    const b = s.box;
    let off = 0;
    if (s.lift) off = lifts[s.lift].h - lifts[s.lift].h0;
    if (b.max.x < px - r || b.min.x > px + r || b.max.z < pz - r || b.min.z > pz + r) continue;
    if (b.max.y + off < 0.3 || b.min.y + off > 1.2) continue;
    nearSolids.push(s.mesh);
  }
}

function blocked(dx, dz) {
  const len = Math.hypot(dx, dz);
  if (len < 1e-6 || !nearSolids.length) return false;
  colDir.set(dx / len, 0, dz / len);
  rayW.far = Math.max(0.55, len + 0.42);
  for (const hY of [0.45, 1.05]) {
    colOrigin.set(pos.x, hY, pos.z);
    rayW.set(colOrigin, colDir);
    if (rayW.intersectObjects(nearSolids, false).length > 0) return true;
  }
  return false;
}

function tryMove(dx, dz) {
  gatherNear(pos.x, pos.z, 1.3);
  const nx = Math.min(BOUNDS.x1, Math.max(BOUNDS.x0, pos.x + dx));
  const nz = Math.min(BOUNDS.z1, Math.max(BOUNDS.z0, pos.z + dz));
  if (!blocked(nx - pos.x, 0)) pos.x = nx;
  if (!blocked(0, nz - pos.z)) pos.z = nz;
}

const q = new URLSearchParams(location.search);
if (q.has('x')) {
  pos.x = +q.get('x');
  pos.z = +q.get('z');
  yaw = +(q.get('yaw') || 0);
  pitch = +(q.get('pitch') || 0);
}
for (const k of ['A', 'B']) {
  if (q.has(k.toLowerCase())) lifts[k].to = lifts[k].h = +q.get(k.toLowerCase());
}

/* ---- Render Loop ---- */
const clock = new THREE.Clock();
const projVec = new THREE.Vector3();
let perfAcc = 0, perfN = 0;

// Pause rendering when the stage is scrolled off-screen or the tab is hidden
if (typeof IntersectionObserver !== 'undefined') {
  new IntersectionObserver(entries => {
    stageVisible = entries[0] ? entries[0].isIntersecting : true;
    if (stageVisible) requestRender();
  }, { threshold: 0.01 }).observe(stage);
}
document.addEventListener('visibilitychange', () => { if (!document.hidden) requestRender(); });

function loop() {
  requestAnimationFrame(loop);
  const rawDt = clock.getDelta();
  const dt = Math.min(rawDt, 0.05);
  if (!stageVisible || document.hidden) return;
  let liftMoving = false, moving = false;

  for (const k of ['A', 'B']) {
    const L = lifts[k];
    if (Math.abs(L.to - L.h) > 1e-3) {
      liftMoving = true;
      L.h += Math.sign(L.to - L.h) * Math.min(Math.abs(L.to - L.h), 0.34 * dt);
      if (cur && cur.lift === k) {
        lh.textContent = L.h.toFixed(2).replace('.', ',') + ' m';
      }
    }
    if (L.g) L.g.position.y = L.h - L.h0;
  }

  if (fly) {
    fly.t = Math.min(1, fly.t + dt / 1.15);
    const k = fly.t * fly.t * (3 - 2 * fly.t);
    pos.lerpVectors(fly.from, fly.to, k);
    const dy = (((fly.y1 - fly.y0 + Math.PI) % (2 * Math.PI)) + 2 * Math.PI) % (2 * Math.PI) - Math.PI;
    yaw = fly.y0 + dy * k;
    pitch += (fly.p1 - pitch) * 0.12;
    moving = true;
    if (fly.t >= 1) fly = null;
  } else {
    const tag = (document.activeElement && document.activeElement.tagName) || '';
    const typing = tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT';
    let f = typing ? 0 : ((keys.KeyW || keys.ArrowUp ? 1 : 0) - (keys.KeyS || keys.ArrowDown ? 1 : 0));
    let s = typing ? 0 : ((keys.KeyD || keys.ArrowRight ? 1 : 0) - (keys.KeyA || keys.ArrowLeft ? 1 : 0));
    if (joy) { f -= joy.y; s += joy.x; }
    const sp = (keys.ShiftLeft || keys.ShiftRight ? 4.2 : 2.4) * dt;
    const m = Math.max(Math.hypot(f, s), 1);
    if (f || s) {
      fadeHelp();
      moving = true;
      const fx = -Math.sin(yaw), fz = -Math.cos(yaw);
      const rx = Math.cos(yaw), rz = -Math.sin(yaw);
      tryMove(((fx * f + rx * s) / m) * sp, ((fz * f + rz * s) / m) * sp);
    }
  }

  if (liftMoving) R.shadowMap.needsUpdate = true;
  const active = moving || liftMoving;
  if (!active && !needsRender) return; // nothing changed -> skip GPU work
  needsRender = false;

  cam.position.copy(pos);
  cam.rotation.set(pitch, yaw, 0, 'YXZ');

  const sw = stageW(), sh = stageH();
  for (let i = 0; i < hsEls.length; i++) {
    const el = hsEls[i];
    const h = HOTSPOTS[i];
    if (h.lift) {
      h.v.y = h.y0 + lifts[h.lift].h * 0.85;
    }
    projVec.copy(h.v).project(cam);
    const dist = pos.distanceTo(h.v);
    const vis = projVec.z < 1 && Math.abs(projVec.x) < 1.04 && Math.abs(projVec.y) < 1.04 && dist < 24;
    el.style.display = vis ? 'flex' : 'none';
    if (vis) {
      el.style.left = (projVec.x * 0.5 + 0.5) * sw + 'px';
      el.style.top = (-projVec.y * 0.5 + 0.5) * sh + 'px';
    }
  }

  R.render(scene, cam);

  // Adaptive resolution: drop pixel ratio when sustained FPS < ~40, recover when > ~56
  if (active) {
    perfAcc += rawDt;
    perfN++;
    if (perfN >= 40) {
      const avg = perfAcc / perfN;
      if (avg > 1 / 40 && dprScale > 0.6) {
        dprScale = Math.max(0.6, dprScale - 0.15);
        applyDpr();
      } else if (avg < 1 / 56 && dprScale < 1) {
        dprScale = Math.min(1, dprScale + 0.05);
        applyDpr();
      }
      perfAcc = 0;
      perfN = 0;
    }
  } else {
    perfAcc = 0;
    perfN = 0;
  }
}
loop();
</script>
@endsection
