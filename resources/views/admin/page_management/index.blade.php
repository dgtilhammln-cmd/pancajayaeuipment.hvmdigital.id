@extends('layouts.admin')
@section('title', 'Page Management')
@section('page-title', 'Page Management')
@section('content')

  <style>
    /* ===== PREMIUM ADMIN PAGE MANAGEMENT STYLES ===== */
    .pm-card {
      background: #ffffff !important;
      border-radius: 20px !important;
      padding: 1.75rem !important;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03) !important;
      border: 1px solid #E2E8F0 !important;
      margin-bottom: 1.5rem !important;
    }

    .pm-card-header {
      display: flex !important;
      align-items: center !important;
      gap: .75rem !important;
      margin-bottom: 1.5rem !important;
      padding-bottom: 0.75rem !important;
      border-bottom: 1px solid #F1F5F9 !important;
    }

    .pm-card-title {
      font-size: .95rem !important;
      font-weight: 800 !important;
      color: #0F172A !important;
      letter-spacing: normal !important;
    }

    .pm-input {
      width: 100% !important;
      padding: .75rem 1rem !important;
      background: #F8FAFC !important;
      border: 1.5px solid #E2E8F0 !important;
      border-radius: 12px !important;
      font-size: .875rem !important;
      color: #0F172A !important;
      font-family: 'Montserrat', sans-serif !important;
      font-weight: 500 !important;
      outline: none !important;
      box-sizing: border-box !important;
      transition: all .2s !important;
    }

    .pm-input:focus {
      border-color: #3B82F6 !important;
      background: #ffffff !important;
      box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
    }

    .pm-label {
      display: block !important;
      font-size: .8125rem !important;
      font-weight: 700 !important;
      color: #334155 !important;
      margin-bottom: .4rem !important;
    }

    .pm-help {
      font-size: .75rem;
      color: #64748B;
      margin-top: .3rem;
    }

    .pm-color-picker-wrap {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .pm-color-picker-wrap input[type="color"] {
      -webkit-appearance: none;
      border: 1.5px solid #E2E8F0;
      width: 42px;
      height: 42px;
      border-radius: 10px;
      cursor: pointer;
      padding: 2px;
      background: #ffffff;
    }

    .pm-color-picker-wrap input[type="color"]::-webkit-color-swatch-wrapper {
      padding: 0;
    }

    .pm-color-picker-wrap input[type="color"]::-webkit-color-swatch {
      border: none;
      border-radius: 8px;
    }

    .pm-main-tab-btn {
      padding: 0.75rem 1.5rem;
      font-size: 0.9rem;
      font-weight: 700;
      border-radius: 14px;
      border: 1.5px solid #E2E8F0;
      background: #ffffff;
      color: #64748B;
      cursor: pointer;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-family: 'Montserrat', sans-serif;
    }

    .pm-main-tab-btn.active {
      background: #0F172A;
      color: #ffffff;
      border-color: #0F172A;
      box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2);
    }

    .pm-sub-tab-btn {
      padding: 0.5rem 1rem;
      font-size: 0.8125rem;
      font-weight: 600;
      border-radius: 100px;
      border: none;
      background: #F1F5F9;
      color: #475569;
      cursor: pointer;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 0.375rem;
      font-family: 'Montserrat', sans-serif;
    }

    /* ── Section Visibility Toggle ── */
    .pm-section-toggle-bar {
      display: flex;
      align-items: center;
      gap: 1rem;
      background: linear-gradient(90deg, #EFF6FF 0%, #F0FDF4 100%);
      border: 1.5px solid #BFDBFE;
      border-radius: 14px;
      padding: 0.85rem 1.25rem;
      margin-bottom: 1.25rem;
    }

    .pm-section-toggle-bar.is-hidden {
      background: linear-gradient(90deg, #FEF2F2 0%, #FFF7ED 100%);
      border-color: #FECACA;
    }

    .pm-toggle-label {
      font-size: 0.875rem;
      font-weight: 700;
      color: #0F172A;
      flex: 1;
    }

    .pm-toggle-label span {
      display: block;
      font-size: 0.75rem;
      font-weight: 400;
      color: #64748B;
      margin-top: 2px;
    }

    .pm-toggle-switch {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 0.6rem;
      cursor: pointer;
      user-select: none;
    }

    .pm-toggle-switch input[type=checkbox] {
      position: absolute;
      opacity: 0;
      width: 0;
      height: 0;
    }

    .pm-toggle-track {
      width: 48px;
      height: 26px;
      background: #CBD5E1;
      border-radius: 999px;
      transition: background 0.25s;
      position: relative;
      flex-shrink: 0;
    }

    .pm-toggle-switch input:checked~.pm-toggle-track {
      background: #22C55E;
    }

    .pm-toggle-thumb {
      position: absolute;
      top: 3px;
      left: 3px;
      width: 20px;
      height: 20px;
      background: #fff;
      border-radius: 50%;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
      transition: transform 0.25s cubic-bezier(.4, 0, .2, 1);
    }

    .pm-toggle-switch input:checked~.pm-toggle-track .pm-toggle-thumb {
      transform: translateX(22px);
    }

    .pm-toggle-status {
      font-size: 0.8125rem;
      font-weight: 700;
      min-width: 72px;
      text-align: center;
      padding: 0.25rem 0.75rem;
      border-radius: 999px;
    }

    .pm-toggle-status.on {
      background: #DCFCE7;
      color: #15803D;
    }

    .pm-toggle-status.off {
      background: #e0f2fe;
      color: #0084ff;
    }

    .pm-sub-tab-btn.active {
      background: #3B82F6;
      color: #ffffff;
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
    }

    .pm-hero-slide-card {
      background: #F8FAFC;
      border: 1.5px solid #E2E8F0;
      border-radius: 16px;
      padding: 1.25rem;
      display: flex;
      align-items: center;
      gap: 1.25rem;
      transition: all .2s;
    }

    .pm-hero-slide-card:hover {
      border-color: #3B82F6;
      background: #ffffff;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
    }

    /* Modal Overlay */
    .pm-modal {
      position: fixed;
      inset: 0;
      z-index: 9999;
      background: rgba(15, 23, 42, 0.6);
      backdrop-filter: blur(4px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }

    .pm-modal.active {
      display: flex;
    }

    .pm-modal-content {
      background: #ffffff;
      border-radius: 24px;
      width: 100%;
      max-width: 720px;
      max-height: 90vh;
      overflow-y: auto;
      padding: 2rem;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }
  </style>

  @if(session('success'))
    <div
      style="background:#ECFDF5; border:1px solid #A7F3D0; color:#047857; padding:.875rem 1.25rem; border-radius:12px; margin-bottom:1.5rem; font-size:.875rem; font-weight:600; display:flex; align-items:center; gap:.5rem;">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <polyline points="20 6 9 17 4 12" />
      </svg>
      {{ session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div
      style="background:#F8FAFC; border:1px solid #FECACA; color:#1E293B; padding:.875rem 1.25rem; border-radius:12px; margin-bottom:1.5rem; font-size:.875rem; font-weight:600;">
      {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ route('admin.page_management.update') }}" enctype="multipart/form-data"
    id="page-management-form">
    @csrf
    <input type="hidden" name="active_tab" id="active_tab_input" value="{{ $activeTab ?? 'sect-hero' }}">

    {{-- Header --}}
    <div
      style="margin-bottom:1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
      <div>
        <h1 style="font-size:1.5rem;font-weight:800;color:#0F172A;margin:0 0 .25rem;letter-spacing:-.02em;">Page
          Management</h1>
        <p style="font-size:.85rem;color:#64748B;margin:0;">Kustomisasi seluruh konten, warna, font, background, dan hero
          slide per halaman secara dinamis.</p>
      </div>
      <div style="display:flex;gap:.75rem;align-items:center;">
        <a href="{{ route('home') }}" target="_blank"
          style="display:inline-flex;align-items:center;gap:.375rem;padding:.625rem 1.25rem;font-size:.85rem;font-weight:600;background:#ffffff;border:1.5px solid #E2E8F0;color:#475569;border-radius:12px;text-decoration:none;transition:all .2s;">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6" />
            <polyline points="15 3 21 3 21 9" />
            <line x1="10" y1="14" x2="21" y2="3" />
          </svg>
          Preview Website
        </a>
        <button type="button" onclick="document.getElementById('page-management-form').submit()"
          style="display:inline-flex;align-items:center;gap:.375rem;padding:.625rem 1.5rem;font-size:.875rem;font-weight:700;background:#3B82F6;color:#ffffff;border:none;border-radius:12px;cursor:pointer;transition:all .2s;font-family:'Montserrat',sans-serif;box-shadow:0 4px 14px rgba(59,130,246,0.3);">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
            <polyline points="17 21 17 13 7 13 7 21" />
            <polyline points="7 3 7 8 15 8" />
          </svg>
          Simpan Perubahan
        </button>
      </div>
    </div>

    @php
      $isHeaderTab = in_array($activeTab ?? '', ['sect-header', 'header']);
      $isAboutTab = in_array($activeTab ?? '', ['sect-about', 'about']);
      $isProdukTab = in_array($activeTab ?? '', ['sect-produk', 'sect-product', 'produk', 'product']);
      $isArtikelTab = in_array($activeTab ?? '', ['sect-artikel', 'sect-article', 'artikel', 'articles']);
      $isKontakTab = in_array($activeTab ?? '', ['sect-kontak', 'sect-contact', 'kontak', 'contact']);
      $isHomepageTab = !$isHeaderTab && !$isAboutTab && !$isProdukTab && !$isArtikelTab && !$isKontakTab;
    @endphp

    {{-- MAIN PAGE TABS --}}
    <div style="display:flex; gap:0.75rem; margin-bottom:1.5rem; flex-wrap:wrap;">
      <button type="button" class="pm-main-tab-btn {{ $isHeaderTab ? 'active' : '' }}" onclick="switchMainTab('header')"
        id="main-tab-header">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        Header & Preloader
      </button>
      <button type="button" class="pm-main-tab-btn {{ $isHomepageTab ? 'active' : '' }}"
        onclick="switchMainTab('homepage')" id="main-tab-homepage">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path
            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
        Homepage
      </button>
      <button type="button" class="pm-main-tab-btn {{ $isAboutTab ? 'active' : '' }}" onclick="switchMainTab('about')"
        id="main-tab-about">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        About
      </button>
      <button type="button" class="pm-main-tab-btn {{ $isProdukTab ? 'active' : '' }}" onclick="switchMainTab('produk')"
        id="main-tab-produk">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
        Layanan
      </button>
      <button type="button" class="pm-main-tab-btn {{ $isArtikelTab ? 'active' : '' }}" onclick="switchMainTab('artikel')"
        id="main-tab-artikel">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path
            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6m-6 4h6" />
        </svg>
        Artikel
      </button>
      <button type="button" class="pm-main-tab-btn {{ $isKontakTab ? 'active' : '' }}" onclick="switchMainTab('kontak')"
        id="main-tab-kontak">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path
            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
        </svg>
        Kontak
      </button>
    </div>

    {{-- HEADER & PRELOADER MAIN CONTAINER --}}
    <div id="page-header" style="{{ $isHeaderTab ? 'display:block;' : 'display:none;' }}">
      {{-- CARD 0: Pilihan Model Tampilan Header --}}
      <div class="pm-card mb-4">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
            <rect x="2" y="3" width="20" height="18" rx="2" ry="2" />
            <line x1="2" y1="9" x2="22" y2="9" />
            <line x1="2" y1="15" x2="22" y2="15" />
          </svg>
          <div>
            <div class="pm-card-title">Pilihan Model Tampilan Header Navigasi</div>
            <div class="pm-help">Pilih gaya header yang ingin ditampilkan pada seluruh halaman website.</div>
          </div>
        </div>

        @php
          $headerModel = $settings['header_model'] ?? 'model_1';
        @endphp

        <div
          style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:1.25rem; margin-bottom:1.25rem;">
          {{-- Option 1 --}}
          <label
            style="border: 2px solid {{ $headerModel === 'model_1' ? '#2563EB' : '#E2E8F0' }}; background: {{ $headerModel === 'model_1' ? '#EFF6FF' : '#FFFFFF' }}; border-radius:12px; padding:1.25rem; cursor:pointer; display:block; transition:all 0.2s;">
            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.75rem;">
              <input type="radio" name="header_model" value="model_1" {{ $headerModel === 'model_1' ? 'checked' : '' }}
                onchange="toggleHeaderModelSettings(this.value)">
              <div style="font-weight:800; font-size:0.95rem; color:#0F172A;">Model 1: Floating Pill Navbar</div>
            </div>
            <div style="font-size:0.8rem; color:#64748B; line-height:1.5;">
              Header model kapsul melayang (floating pill) modern di tengah atas dengan transisi blur saat di-scroll.
            </div>
          </label>

          {{-- Option 2 --}}
          <label
            style="border: 2px solid {{ $headerModel === 'model_2' ? '#2563EB' : '#E2E8F0' }}; background: {{ $headerModel === 'model_2' ? '#EFF6FF' : '#FFFFFF' }}; border-radius:12px; padding:1.25rem; cursor:pointer; display:block; transition:all 0.2s;">
            <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.75rem;">
              <input type="radio" name="header_model" value="model_2" {{ $headerModel === 'model_2' ? 'checked' : '' }}
                onchange="toggleHeaderModelSettings(this.value)">
              <div style="font-weight:800; font-size:0.95rem; color:#0F172A;">Model 2: Corporate Topbar + Navbar (Sesuai
                Referensi)</div>
            </div>
            <div style="font-size:0.8rem; color:#64748B; line-height:1.5;">
              Header korporat penuh: Topbar hitam (Email, Alamat, Social Icons) + Navbar putih penuh dengan indikator
              garis merah aktif, search, dan tombol Request Quote.
            </div>
          </label>
        </div>

        {{-- Detail Pengaturan Khusus Model 2 --}}
        <div id="header-model-2-fields"
          style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:1.25rem; {{ $headerModel === 'model_2' ? 'display:block;' : 'display:none;' }}">
          <div
            style="font-weight:700; font-size:0.85rem; color:#0F172A; margin-bottom:1rem; display:flex; align-items:center; gap:6px;">
            <svg width="18" height="18" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
              <path d="M12 20h9" />
              <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
            </svg>
            Detail Konten Topbar Header Model 2
          </div>

          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1rem;">
            <div>
              <label class="pm-label">Email di Topbar</label>
              <input type="email" name="header_topbar_email" class="pm-input"
                value="{{ $settings['header_topbar_email'] ?? ($settings['company_email'] ?? 'office@mse.co.id') }}"
                placeholder="office@mse.co.id">
            </div>

            <div>
              <label class="pm-label">Alamat / Lokasi di Topbar</label>
              <input type="text" name="header_topbar_address" class="pm-input"
                value="{{ $settings['header_topbar_address'] ?? ($settings['company_address'] ?? 'Jl. Tenggilis Lama IV No 54, Surabaya.') }}"
                placeholder="Jl. Tenggilis Lama IV No 54, Surabaya.">
            </div>

            <div>
              <label class="pm-label">Teks Pengantar Media Sosial</label>
              <input type="text" name="header_topbar_social_text" class="pm-input"
                value="{{ $settings['header_topbar_social_text'] ?? 'Follow us:' }}" placeholder="Follow us:">
            </div>

            <div>
              <label class="pm-label">Tampilkan Tombol Search (Icon Kaca Pembesar)</label>
              <select name="header_model2_search_show" class="pm-input">
                <option value="1" {{ ($settings['header_model2_search_show'] ?? '1') === '1' ? 'selected' : '' }}>Ya,
                  Tampilkan Tombol Search</option>
                <option value="0" {{ ($settings['header_model2_search_show'] ?? '1') === '0' ? 'selected' : '' }}>
                  Sembunyikan</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <script>
        function toggleHeaderModelSettings(val) {
          const m2Box = document.getElementById('header-model-2-fields');
          if (m2Box) {
            m2Box.style.display = (val === 'model_2') ? 'block' : 'none';
          }
        }
      </script>
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#0F172A" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
          </svg>
          <div>
            <div class="pm-card-title">Warna & Aksent Merah Header</div>
            <div class="pm-help">Atur warna utama (merah), hover button, dan aksen navigasi pada header website.</div>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
          <div>
            <label class="pm-label">Warna Utama Header (Red Accent)</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ $settings['header_accent_color'] ?? '#0F172A' }}"
                onchange="document.getElementById('c_header_accent').value=this.value">
              <input type="text" name="header_accent_color" id="c_header_accent" class="pm-input"
                value="{{ $settings['header_accent_color'] ?? '#0F172A' }}">
            </div>
            <div class="pm-help">Default: #0F172A (Merah solid untuk tombol CTA & aksen)</div>
          </div>

          <div>
            <label class="pm-label">Warna Hover Tombol CTA Header</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ $settings['header_cta_hover_color'] ?? '#1E293B' }}"
                onchange="document.getElementById('c_header_cta_hover').value=this.value">
              <input type="text" name="header_cta_hover_color" id="c_header_cta_hover" class="pm-input"
                value="{{ $settings['header_cta_hover_color'] ?? '#1E293B' }}">
            </div>
            <div class="pm-help">Default: #1E293B (Merah lebih gelap saat hover)</div>
          </div>
        </div>
      </div>

      {{-- CARD 2: Animasi Loading (Preloader) --}}
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#0F172A" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          <div>
            <div class="pm-card-title">Efek Animasi Loading (Preloader Website)</div>
            <div class="pm-help">Atur animasi loading awal saat pengunjung membuka website beserta warna aksen.</div>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
          <div>
            <label class="pm-label">Pilihan Gaya Animasi (Model Loading)</label>
            <select name="preloader_style" class="pm-input">
              <option value="option_2" {{ ($settings['preloader_style'] ?? 'option_2') === 'option_2' ? 'selected' : '' }}>
                Opsi 2: Engineering & Technical Telemetry (Circuit Grid, AC 50Hz Wave & High-Voltage HUD)
              </option>
              <option value="option_1" {{ ($settings['preloader_style'] ?? 'option_2') === 'option_1' ? 'selected' : '' }}>
                Opsi 1: Klasik Minimalis (Logo & Clean Bar)
              </option>
            </select>
            <div class="pm-help">Pilih animasi loading bergaya teknik tinggi (Opsi 2) atau simpel klasik (Opsi 1).</div>
          </div>

          <div>
            <label class="pm-label">Status Preloader Loading</label>
            <select name="preloader_enable" class="pm-input">
              <option value="1" {{ ($settings['preloader_enable'] ?? '1') == '1' ? 'selected' : '' }}>Aktif (Tampilkan
                Animasi Loading)</option>
              <option value="0" {{ ($settings['preloader_enable'] ?? '1') == '0' ? 'selected' : '' }}>Nonaktifkan Preloader
              </option>
            </select>
            <div class="pm-help">Aktifkan efek animasi loading awal website</div>
          </div>

          <div>
            <label class="pm-label">Warna Aksen Animasi Loading</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ $settings['preloader_accent_color'] ?? '#0084ff' }}"
                onchange="document.getElementById('c_preloader_accent').value=this.value">
              <input type="text" name="preloader_accent_color" id="c_preloader_accent" class="pm-input"
                value="{{ $settings['preloader_accent_color'] ?? '#0084ff' }}">
            </div>
            <div class="pm-help">Default: #0084ff (Aksen merah khas teknik MSE)</div>
          </div>
        </div>
      </div>

      {{-- CARD 3: Warna Scrollbar Global --}}
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#6366F1" stroke-width="2" viewBox="0 0 24 24">
            <rect x="17" y="2" width="5" height="20" rx="2.5" />
            <rect x="2" y="6" width="5" height="12" rx="2.5" />
            <line x1="19.5" y1="6" x2="19.5" y2="10" />
          </svg>
          <div>
            <div class="pm-card-title">Warna Scrollbar Global</div>
            <div class="pm-help">Atur warna scrollbar (thumb & track) yang tampil di semua halaman website.</div>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
          <div>
            <label class="pm-label">Warna Thumb Scrollbar (Batang)</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ $settings['scrollbar_thumb_color'] ?? '#00875A' }}"
                onchange="document.getElementById('c_scrollbar_thumb').value=this.value">
              <input type="text" name="scrollbar_thumb_color" id="c_scrollbar_thumb" class="pm-input"
                value="{{ $settings['scrollbar_thumb_color'] ?? '#00875A' }}">
            </div>
            <div class="pm-help">Warna batang geser scrollbar. Default: hijau brand #00875A</div>
          </div>

          <div>
            <label class="pm-label">Warna Track Scrollbar (Latar)</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ $settings['scrollbar_track_color'] ?? '#F1F5F9' }}"
                onchange="document.getElementById('c_scrollbar_track').value=this.value">
              <input type="text" name="scrollbar_track_color" id="c_scrollbar_track" class="pm-input"
                value="{{ $settings['scrollbar_track_color'] ?? '#F1F5F9' }}">
            </div>
            <div class="pm-help">Warna latar track/rel scrollbar. Default: abu muda #F1F5F9</div>
          </div>
        </div>
      </div>

      {{-- CARD: Banner Breadcrumb / Header Halaman (Page Hero) --}}
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
            <line x1="3" y1="9" x2="21" y2="9" />
            <line x1="9" y1="21" x2="9" y2="9" />
          </svg>
          <div>
            <div class="pm-card-title">Banner Breadcrumb / Header Halaman (Page Hero)</div>
            <div class="pm-help">Atur gambar background, warna dasar / overlay, serta kepekatan (opacity) gambar untuk
              banner judul & alur breadcrumb di semua halaman (Equipment, Layanan, Tentang Kami, Artikel, Galeri, Kontak).
            </div>
          </div>
        </div>

        @php
          $bgImgHero = $settings['page_hero_global_bg_image'] ?? ($settings['breadcrumb_bg'] ?? null);
          $heroBgColor = $settings['page_hero_global_bg_color'] ?? '#0F172A';
          $heroImgOp = $settings['page_hero_global_img_opacity'] ?? 85;
          $heroOverlayOp = $settings['page_hero_global_overlay_opacity'] ?? 65;
        @endphp

        {{-- Live Preview Box --}}
        <div style="margin-bottom:1.5rem;">
          <label class="pm-label" style="margin-bottom:0.4rem;">Pratinjau Tampilan Banner Breadcrumb (Live Real-Time
            Preview)</label>
          <div id="ph_preview_box"
            style="position:relative; border-radius:10px; overflow:hidden; min-height:120px; display:flex; align-items:center; padding:1.75rem 2rem; background:#0F172A; border:1px solid #CBD5E1;">
            <div id="ph_preview_img"
              style="position:absolute; inset:0; background-size:cover; background-position:center; {{ $bgImgHero ? 'background-image:url(\'' . asset('storage/' . $bgImgHero) . '\');' : '' }} opacity:{{ $heroImgOp / 100 }}; z-index:0; transition:all 0.2s;">
            </div>
            <div id="ph_preview_overlay"
              style="position:absolute; inset:0; background:{{ $heroBgColor }}; opacity:{{ $heroOverlayOp / 100 }}; z-index:1; transition:all 0.2s;">
            </div>
            <div style="position:relative; z-index:2; text-align:left;">
              <div
                style="font-family:'Montserrat',sans-serif; font-size:1.6rem; font-weight:700; color:#FFFFFF; margin-bottom:0.35rem; line-height:1.2; text-shadow:0 2px 8px rgba(0,0,0,0.3);">
                Equipment</div>
              <div
                style="font-family:'Montserrat',sans-serif; font-size:0.85rem; font-weight:500; color:rgba(255,255,255,0.75); display:flex; align-items:center; gap:0.4rem;">
                <span style="color:rgba(255,255,255,0.65);">Beranda</span>
                <span style="color:rgba(255,255,255,0.4); font-size:0.7rem;">/</span>
                <span style="color:#FFFFFF; font-weight:700;">Equipment</span>
              </div>
            </div>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:1.5rem;">
          {{-- 1. Upload Gambar Background --}}
          <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:1.25rem;">
            <label class="pm-label">Foto / Gambar Background Banner</label>
            @if($bgImgHero)
              <div style="margin-bottom:0.75rem; display:flex; align-items:center; gap:0.75rem;">
                <img src="{{ asset('storage/' . $bgImgHero) }}" alt="Preview"
                  style="height:60px; width:100px; object-fit:cover; border-radius:6px; border:1px solid #CBD5E1;">
                <div>
                  <div style="font-size:0.75rem; color:#475569; margin-bottom:0.25rem;">Gambar aktif tersimpan</div>
                  <label
                    style="display:inline-flex; align-items:center; gap:0.35rem; font-size:0.75rem; color:#0084ff; cursor:pointer;">
                    <input type="checkbox" name="delete_page_hero_global_bg_image" value="1"
                      onchange="togglePreviewImg(this.checked)"> Hapus gambar (gunakan warna saja)
                  </label>
                </div>
              </div>
            @endif
            <input type="file" name="page_hero_global_bg_image" accept="image/*" class="pm-input" style="padding:0.4rem;"
              onchange="previewHeroFile(this)">
            <div class="pm-help">Format: WebP/JPG/PNG. Disarankan rasio lebar (1920x600 atau 1600x500px). Otomatis
              dioptimasi ke WebP.</div>
          </div>

          {{-- 2. Warna Background / Lapisan Overlay --}}
          <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:1.25rem;">
            <label class="pm-label">Warna Dasar / Lapisan Overlay Banner</label>
            <div class="pm-color-picker-wrap" style="margin-bottom:0.6rem;">
              <input type="color" id="hero_bg_color_picker" value="{{ $heroBgColor }}"
                oninput="updateHeroBgColor(this.value)">
              <input type="text" name="page_hero_global_bg_color" id="c_hero_bg_color" class="pm-input"
                value="{{ $heroBgColor }}" oninput="updateHeroBgColor(this.value)">
            </div>
            <div style="display:flex; gap:0.4rem; flex-wrap:wrap;">
              <button type="button" onclick="setHeroColor('#0F172A')"
                style="font-size:0.7rem; padding:0.2rem 0.5rem; background:#0F172A; color:#fff; border:none; border-radius:4px; cursor:pointer;">Dark
                Navy</button>
              <button type="button" onclick="setHeroColor('#1E293B')"
                style="font-size:0.7rem; padding:0.2rem 0.5rem; background:#1E293B; color:#fff; border:none; border-radius:4px; cursor:pointer;">Slate</button>
              <button type="button" onclick="setHeroColor('#7F1D1D')"
                style="font-size:0.7rem; padding:0.2rem 0.5rem; background:#7F1D1D; color:#fff; border:none; border-radius:4px; cursor:pointer;">Deep
                Red</button>
              <button type="button" onclick="setHeroColor('#000000')"
                style="font-size:0.7rem; padding:0.2rem 0.5rem; background:#000000; color:#fff; border:none; border-radius:4px; cursor:pointer;">Black</button>
            </div>
            <div class="pm-help" style="margin-top:0.4rem;">Warna dasar atau lapisan warna di atas foto agar teks putih
              selalu kontras terbaca.</div>
          </div>
        </div>

        {{-- 3. Slider Opacity Gambar & Opacity Overlay --}}
        <div
          style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:1.5rem; margin-top:1.25rem;">
          {{-- Slider Opacity Gambar --}}
          <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:1.25rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.4rem;">
              <label class="pm-label" style="margin:0;">Kepekatan Gambar (Image Opacity)</label>
              <span id="badge_hero_img_op"
                style="font-weight:800; font-size:0.85rem; color:#0084ff; background:#FEF2F2; padding:2px 8px; border-radius:6px; border:1px solid #FECACA;">{{ $heroImgOp }}%</span>
            </div>
            <input type="range" name="page_hero_global_img_opacity" min="0" max="100" value="{{ $heroImgOp }}"
              class="pm-input" style="padding:0; height:8px; accent-color:#0084ff; cursor:pointer;"
              oninput="updateHeroImgOp(this.value)">
            <div class="pm-help">Atur seberapa dominan foto background terlihat (0% = tersembunyi, 100% = gambar sangat
              dominan & jelas).</div>
          </div>

          {{-- Slider Opacity Overlay --}}
          <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:1.25rem;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.4rem;">
              <label class="pm-label" style="margin:0;">Kepekatan Lapisan Warna (Overlay Opacity)</label>
              <span id="badge_hero_overlay_op"
                style="font-weight:800; font-size:0.85rem; color:#2563EB; background:#EFF6FF; padding:2px 8px; border-radius:6px; border:1px solid #BFDBFE;">{{ $heroOverlayOp }}%</span>
            </div>
            <input type="range" name="page_hero_global_overlay_opacity" min="0" max="100" value="{{ $heroOverlayOp }}"
              class="pm-input" style="padding:0; height:8px; accent-color:#2563EB; cursor:pointer;"
              oninput="updateHeroOverlayOp(this.value)">
            <div class="pm-help">Lapisan warna gelap di atas foto agar teks putih tidak silau dan terbaca sempurna.</div>
          </div>
        </div>

        <script>
          function updateHeroImgOp(val) {
            const b = document.getElementById('badge_hero_img_op');
            if (b) b.innerText = val + '%';
            const img = document.getElementById('ph_preview_img');
            if (img) img.style.opacity = (val / 100);
          }
          function updateHeroOverlayOp(val) {
            const b = document.getElementById('badge_hero_overlay_op');
            if (b) b.innerText = val + '%';
            const overlay = document.getElementById('ph_preview_overlay');
            if (overlay) overlay.style.opacity = (val / 100);
          }
          function updateHeroBgColor(val) {
            const p = document.getElementById('hero_bg_color_picker');
            if (p) p.value = val;
            const c = document.getElementById('c_hero_bg_color');
            if (c) c.value = val;
            const overlay = document.getElementById('ph_preview_overlay');
            if (overlay) overlay.style.backgroundColor = val;
          }
          function setHeroColor(col) {
            updateHeroBgColor(col);
          }
          function togglePreviewImg(isDeleted) {
            const img = document.getElementById('ph_preview_img');
            if (img) img.style.display = isDeleted ? 'none' : 'block';
          }
          function previewHeroFile(input) {
            if (input.files && input.files[0]) {
              const reader = new FileReader();
              reader.onload = function (e) {
                const img = document.getElementById('ph_preview_img');
                if (img) {
                  img.style.backgroundImage = 'url(' + e.target.result + ')';
                  img.style.display = 'block';
                }
              }
              reader.readAsDataURL(input.files[0]);
            }
          }
        </script>
      </div>

      {{-- CARD 4: Pengaturan Navigasi Header (Tambah, Sembunyikan, Edit Menu & Tujuan) --}}
      <div class="pm-card">
        <div class="pm-card-header" style="justify-content:space-between;">
          <div style="display:flex; align-items:center; gap:.75rem;">
            <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
              <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <div>
              <div class="pm-card-title">Manajemen Menu Navigasi Header</div>
              <div class="pm-help">Tambah menu baru, ubah label, atur link tujuan, serta kelola item dropdown (hover/klik) di setiap menu header.</div>
            </div>
          </div>
          <button type="button" onclick="addHeaderMenuItem()"
            style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;font-size:.8125rem;font-weight:700;background:#0F172A;color:#ffffff;border:none;border-radius:10px;cursor:pointer;transition:all .2s;">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <line x1="12" y1="5" x2="12" y2="19" />
              <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Tambah Menu Header
          </button>
        </div>

        <input type="hidden" name="header_menus_present" value="1">
        <datalist id="pm-header-url-suggestions">
          <option value="/">Beranda</option>
          <option value="/about">Tentang Kami</option>
          <option value="/product">Semua Layanan / Produk</option>
          <option value="/equipment">Equipment</option>
          <option value="/gallery">Galeri</option>
          <option value="/articles">Artikel</option>
          <option value="/contact">Kontak</option>
          @foreach($allServices ?? [] as $srvOpt)
            <option value="/product/{{ $srvOpt->slug }}">{{ $srvOpt->name }}</option>
          @endforeach
        </datalist>

        @php
          $rawMenus = $settings['header_menus'] ?? null;
          $defaultNavs = [
            ['label' => 'Beranda', 'url' => route('home'), 'show' => '1', 'children' => []],
            ['label' => 'Tentang', 'url' => route('about'), 'show' => '1', 'children' => []],
            ['label' => 'Layanan', 'url' => route('products'), 'show' => '1', 'children' => []],
            ['label' => 'Galeri', 'url' => route('gallery'), 'show' => '1', 'children' => []],
            ['label' => 'Artikel', 'url' => route('articles'), 'show' => '1', 'children' => []],
            ['label' => 'Kontak', 'url' => route('contact'), 'show' => '1', 'children' => []],
          ];
          if (!empty($rawMenus)) {
            $headerMenus = is_string($rawMenus) ? json_decode($rawMenus, true) : $rawMenus;
            if (!is_array($headerMenus) || count($headerMenus) === 0) {
              $headerMenus = $defaultNavs;
            }
          } else {
            $headerMenus = $defaultNavs;
          }
        @endphp

        <div id="header-menu-container" style="display:flex; flex-direction:column; gap:0.85rem;">
          @foreach($headerMenus as $idx => $m)
            @php $subChildren = is_array($m['children'] ?? null) ? $m['children'] : []; @endphp
            <div class="pm-menu-item-row" data-parent-idx="{{ $idx }}" data-sub-idx="{{ count($subChildren) }}"
              style="background:#F8FAFC; padding:0.9rem 1rem; border-radius:12px; border:1px solid #E2E8F0; display:flex; flex-direction:column; gap:0.75rem;">
              <div style="display:grid; grid-template-columns: 2fr 2.6fr 1.1fr auto 40px; gap:0.75rem; align-items:end;">
                <div>
                  <label class="pm-label" style="font-size:0.75rem;">Label Menu</label>
                  <input type="text" name="header_menus[{{ $idx }}][label]" class="pm-input" value="{{ $m['label'] ?? '' }}"
                    placeholder="Nama Menu">
                </div>
                <div>
                  <label class="pm-label" style="font-size:0.75rem;">Tujuan Link / URL</label>
                  <input type="text" name="header_menus[{{ $idx }}][url]" list="pm-header-url-suggestions" class="pm-input" value="{{ $m['url'] ?? '' }}"
                    placeholder="https://... atau /route">
                </div>
                <div>
                  <label class="pm-label" style="font-size:0.75rem;">Status Tampil</label>
                  <select name="header_menus[{{ $idx }}][show]" class="pm-input" style="padding:.75rem .5rem !important;">
                    <option value="1" {{ ($m['show'] ?? '1') == '1' ? 'selected' : '' }}>Tampil</option>
                    <option value="0" {{ ($m['show'] ?? '1') == '0' ? 'selected' : '' }}>Sembunyi</option>
                  </select>
                </div>
                <div>
                  <button type="button" onclick="addHeaderSubmenuItem(this)"
                    style="height:42px; padding:0 0.75rem; background:#EFF6FF; border:1px solid #BFDBFE; color:#1D4ED8; border-radius:10px; font-size:0.75rem; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:0.35rem; white-space:nowrap;"
                    title="Tambah Submenu Dropdown">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                      <line x1="12" y1="5" x2="12" y2="19" />
                      <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    Dropdown
                  </button>
                </div>
                <div>
                  <button type="button" onclick="this.closest('.pm-menu-item-row').remove()"
                    style="background:#F1F5F9; border:none; color:#334155; width:36px; height:42px; border-radius:10px; cursor:pointer; display:flex; align-items:center; justify-content:center;"
                    title="Hapus Menu">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div>
              </div>

              {{-- Submenu / Dropdown Items --}}
              <div class="pm-submenu-list" style="display:{{ count($subChildren) ? 'flex' : 'none' }}; flex-direction:column; gap:0.5rem; margin-left:1rem; padding-left:0.9rem; border-left:2px solid #CBD5E1;">
                <div style="font-size:0.7rem; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.06em;">
                  Submenu Dropdown ({{ $m['label'] ?? 'Menu' }})
                </div>
                @foreach($subChildren as $cIdx => $child)
                  <div class="pm-submenu-item-row"
                    style="display:grid; grid-template-columns: 2fr 3fr 36px; gap:0.65rem; align-items:center; background:#FFFFFF; padding:0.55rem 0.75rem; border-radius:8px; border:1px solid #E2E8F0;">
                    <input type="text" name="header_menus[{{ $idx }}][children][{{ $cIdx }}][label]" class="pm-input"
                      value="{{ $child['label'] ?? '' }}" placeholder="Nama Dropdown (mis: Purifikasi Oil)" style="padding:0.5rem 0.7rem !important; font-size:0.8125rem !important;">
                    <input type="text" name="header_menus[{{ $idx }}][children][{{ $cIdx }}][url]" list="pm-header-url-suggestions" class="pm-input"
                      value="{{ $child['url'] ?? '' }}" placeholder="/product/... atau https://..." style="padding:0.5rem 0.7rem !important; font-size:0.8125rem !important;">
                    <button type="button" onclick="removeHeaderSubmenuItem(this)"
                      style="background:#FEF2F2; border:1px solid #FECACA; color:#0084ff; width:34px; height:34px; border-radius:8px; cursor:pointer; display:flex; align-items:center; justify-content:center;"
                      title="Hapus Dropdown">
                      <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                      </svg>
                    </button>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>

      {{-- CARD 4: Tombol Aksi (CTA) Header --}}
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
          </svg>
          <div>
            <div class="pm-card-title">Tombol Aksi Utama Header (CTA Button)</div>
            <div class="pm-help">Atur teks, tipe aksi (WhatsApp/URL direct), dan tujuan tombol utama di kanan header.
            </div>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem;">
          <div>
            <label class="pm-label">Status Tombol Header CTA</label>
            <select name="header_cta_show" class="pm-input">
              <option value="1" {{ ($settings['header_cta_show'] ?? '1') == '1' ? 'selected' : '' }}>Tampilkan Tombol
              </option>
              <option value="0" {{ ($settings['header_cta_show'] ?? '1') == '0' ? 'selected' : '' }}>Sembunyikan Tombol
              </option>
            </select>
          </div>

          <div>
            <label class="pm-label">Teks Tombol CTA</label>
            <input type="text" name="header_cta_text" class="pm-input"
              value="{{ $settings['header_cta_text'] ?? 'Hubungi Kami' }}" placeholder="Hubungi Kami">
          </div>

          <div>
            <label class="pm-label">Tipe Aksi Tombol</label>
            <select name="header_cta_type" class="pm-input">
              <option value="wa" {{ ($settings['header_cta_type'] ?? 'wa') == 'wa' ? 'selected' : '' }}>Buka WhatsApp (Modal
                Order)</option>
              <option value="url" {{ ($settings['header_cta_type'] ?? 'wa') == 'url' ? 'selected' : '' }}>URL Langsung
              </option>
            </select>
          </div>

          <div>
            <label class="pm-label">Tujuan Link URL (jika tipe URL)</label>
            <input type="text" name="header_cta_url" class="pm-input"
              value="{{ $settings['header_cta_url'] ?? route('contact') }}" placeholder="{{ route('contact') }}">
          </div>
        </div>
      </div>
    </div>

    {{-- HOMEPAGE MAIN CONTAINER --}}
    <div id="page-homepage" style="{{ $isHomepageTab ? 'display:block;' : 'display:none;' }}">
      {{-- SUB TABS NAVBAR --}}
      <div
        style="background:#ffffff; border-radius:16px; padding:0.75rem 1rem; border:1px solid #E2E8F0; margin-bottom:1.5rem; display:flex; gap:0.5rem; flex-wrap:wrap; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
        @php
          $subTabs = [
            'sect-hero' => ['Hero Section & Slide', 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
            'sect-client' => ['Client Marquee & Logo', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            'sect-about' => ['About Us Section', 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            'sect-product' => ['Product Section', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
            'sect-gallery' => ['Galeri Section & Page', 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
            'sect-value' => ['Value & Keunggulan', 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
            'sect-aplikasi' => ['Aplikasi & Use Case', 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
            'sect-kota' => ['Coverage Kota', 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
            'sect-edukasi' => ['Edukasi & Standar', 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.747 0-3.332.477-4.5 1.253'],
            'sect-footer' => ['Footer Section', 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5z M4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6z M16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z'],
            'sect-seo' => ['SEO, AEO & GEO Schema', 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
          ];
        @endphp

        @foreach($subTabs as $sKey => [$sLabel, $sIcon])
          <button type="button" class="pm-sub-tab-btn {{ ($activeTab ?? 'sect-hero') === $sKey ? 'active' : '' }}"
            onclick="switchSubTab('{{ $sKey }}')" id="sub-btn-{{ $sKey }}">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="{{ $sIcon }}" />
            </svg>
            {{ $sLabel }}
          </button>
        @endforeach
      </div>

      {{-- SUB TAB 1: SECT HERO --}}
      <div id="sub-sect-hero" class="sub-tab-content"
        style="{{ ($activeTab ?? 'sect-hero') === 'sect-hero' ? '' : 'display:none;' }}">

        {{-- ═ SECTION VISIBILITY TOGGLE ═ --}}
        @php $heroShow = ($settings['section_show_hero'] ?? '1') === '1'; @endphp
        <div class="pm-section-toggle-bar {{ $heroShow ? '' : 'is-hidden' }}" id="toggle-bar-hero">
          <div class="pm-toggle-label">
            Tampilkan Section Hero di Halaman Utama
            <span>Jika dimatikan, section Hero tidak akan muncul di website.</span>
          </div>
          <label class="pm-toggle-switch">
            <input type="hidden" name="section_show_hero" value="0">
            <input type="checkbox" name="section_show_hero" value="1" {{ $heroShow ? 'checked' : '' }}
              onchange="updateToggleBar('toggle-bar-hero','status-hero',this.checked)">
            <span class="pm-toggle-track"><span class="pm-toggle-thumb"></span></span>
          </label>
          <span class="pm-toggle-status {{ $heroShow ? 'on' : 'off' }}"
            id="status-hero">{{ $heroShow ? 'TAMPIL' : 'HIDDEN' }}</span>
        </div>

        {{-- ═ PILIHAN MODEL TAMPILAN HERO SECTION ═ --}}
        @php
          $heroModel = $settings['hero_model'] ?? 'model_1';
        @endphp
        <div class="pm-card mb-4" style="border: 2px solid #3B82F6;">
          <div class="pm-card-header" style="background:#EFF6FF;">
            <svg width="22" height="22" fill="none" stroke="#2563EB" stroke-width="2" viewBox="0 0 24 24">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
              <line x1="3" y1="9" x2="21" y2="9" />
              <line x1="9" y1="21" x2="9" y2="9" />
            </svg>
            <div>
              <div class="pm-card-title" style="color:#1E40AF;">Pilihan Model Tampilan Hero Section</div>
              <div class="pm-help" style="color:#3B82F6;">Pilih salah satu dari 2 opsi model Hero Section di halaman utama
                website Anda.</div>
            </div>
          </div>
          <div class="pm-card-body">
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap:1.25rem;">
              {{-- Opsi 1: Model 1 --}}
              <label id="hero-model-card-1"
                style="border: 2px solid {{ $heroModel === 'model_1' ? '#2563EB' : '#E2E8F0' }}; background: {{ $heroModel === 'model_1' ? '#F0F7FF' : '#FFFFFF' }}; border-radius:12px; padding:1.25rem; cursor:pointer; display:block; transition:all 0.2s;">
                <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.75rem;">
                  <input type="radio" name="hero_model" value="model_1" {{ $heroModel === 'model_1' ? 'checked' : '' }}
                    onchange="switchHeroModelSettings(this.value)">
                  <div>
                    <div style="font-weight:800; font-size:0.95rem; color:#0F172A;">Model 1: Split Form & Foto Banner
                    </div>
                    <span
                      style="font-size:0.72rem; font-weight:700; color:#2563EB; background:#DBEAFE; padding:2px 8px; border-radius:4px;">Hero
                      Biru / Form Penawaran</span>
                  </div>
                </div>
                <div style="font-size:0.8rem; color:#64748B; line-height:1.5;">
                  Model hero dengan background biru/gradient, headline di atas, foto di kiri, dan formulir request
                  penawaran resmi di sebelah kanan.
                </div>
              </label>

              {{-- Opsi 2: Model 2 --}}
              <label id="hero-model-card-2"
                style="border: 2px solid {{ $heroModel === 'model_2' ? '#0084ff' : '#E2E8F0' }}; background: {{ $heroModel === 'model_2' ? '#FEF2F2' : '#FFFFFF' }}; border-radius:12px; padding:1.25rem; cursor:pointer; display:block; transition:all 0.2s;">
                <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.75rem;">
                  <input type="radio" name="hero_model" value="model_2" {{ $heroModel === 'model_2' ? 'checked' : '' }}
                    onchange="switchHeroModelSettings(this.value)">
                  <div>
                    <div style="font-weight:800; font-size:0.95rem; color:#0F172A;">Model 2: Modern Editorial & Big Slider
                    </div>
                    <span
                      style="font-size:0.72rem; font-weight:700; color:#0084ff; background:#e0f2fe; padding:2px 8px; border-radius:4px;">Sesuai
                      Referensi Gambar Baru</span>
                  </div>
                </div>
                <div style="font-size:0.8rem; color:#64748B; line-height:1.5;">
                  Model editorial modern: Headline besar dengan icon badge dan kotak highlight (default merah), deskripsi
                  & link di kanan, serta banner slider touch-friendly di bawahnya.
                </div>
              </label>
            </div>
          </div>
        </div>

        {{-- ══════════════════════════════════════════════════════
        KONTROL PENGATURAN HERO MODEL 1 (SPLIT FORM & FOTO)
        ══════════════════════════════════════════════════════ --}}
        <div id="hero-model-1-section" style="{{ $heroModel === 'model_1' ? '' : 'display:none;' }}">

          {{-- ═ CARD 1: TEKS & HEADLINE HERO ═ --}}
          <div class="pm-card mb-4">
            <div class="pm-card-header">
              <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
              </svg>
              <div class="pm-card-title">Teks Utama & Headline Hero Section</div>
            </div>
            <div class="pm-card-body">
              <div class="pm-row" style="margin-bottom:1rem;">
                <div class="pm-col">
                  <label class="pm-label">Judul Utama Hero (Headline) <small class="text-muted">(Gunakan baris baru untuk
                      pemisah teks)</small></label>
                  <textarea name="page_home_hero_title" class="pm-input"
                    rows="2">{{ $settings['page_home_hero_title'] ?? "Solusi Rekayasa & Perawatan\nTransformator Andal di Indonesia" }}</textarea>
                </div>
              </div>
              <div class="pm-row" style="margin-bottom:1rem;">
                <div class="pm-col">
                  <label class="pm-label">Deskripsi Singkat Hero</label>
                  <textarea name="page_home_hero_desc" class="pm-input"
                    rows="3">{{ $settings['page_home_hero_desc'] ?? "PT. Mardika Sarana Engineering menyediakan layanan profesional uji lab oli trafo, purifikasi, overhaul, dan instalasi gardu listrik berstandar keselamatan tinggi untuk efisiensi sistem industri Anda." }}</textarea>
                </div>
              </div>
              <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap:1.25rem;">
                <div>
                  <label class="pm-label">Teks Badge Bulat Kanan Atas <small class="text-muted">(Tombol panah
                      melingkar)</small></label>
                  <input type="text" name="page_home_hero_badge_text" class="pm-input"
                    value="{{ $settings['page_home_hero_badge_text'] ?? 'Konsultasi Cepat' }}">
                </div>
                <div>
                  <label class="pm-label">Background Section Biru (Gradient / Hex)</label>
                  <div style="display:flex; gap:0.5rem; align-items:center;">
                    <input type="color" id="hero_bg_picker"
                      value="{{ (isset($settings['page_home_hero_bg']) && preg_match('/^#[a-fA-F0-9]{6}$/', $settings['page_home_hero_bg'])) ? $settings['page_home_hero_bg'] : '#072B61' }}"
                      onchange="document.getElementById('page_home_hero_bg_input').value=this.value"
                      style="width:48px; height:40px; padding:2px; border:1px solid #CBD5E1; border-radius:8px; cursor:pointer; flex-shrink:0;">
                    <input type="text" name="page_home_hero_bg" id="page_home_hero_bg_input" class="pm-input"
                      value="{{ $settings['page_home_hero_bg'] ?? 'linear-gradient(135deg, #072B61 0%, #0B4592 50%, #083474 100%)' }}"
                      placeholder="linear-gradient(...) atau #072B61">
                  </div>
                  <div style="display:flex; gap:0.4rem; flex-wrap:wrap; margin-top:0.5rem;">
                    <button type="button"
                      onclick="document.getElementById('page_home_hero_bg_input').value='linear-gradient(135deg, #072B61 0%, #0B4592 50%, #083474 100%)'"
                      style="font-size:0.72rem; padding:0.25rem 0.6rem; background:#EFF6FF; border:1px solid #BFDBFE; color:#1E40AF; border-radius:6px; cursor:pointer;">Default
                      Gradient Biru</button>
                    <button type="button"
                      onclick="document.getElementById('page_home_hero_bg_input').value='#072B61'; document.getElementById('hero_bg_picker').value='#072B61';"
                      style="font-size:0.72rem; padding:0.25rem 0.6rem; background:#F8FAFC; border:1px solid #CBD5E1; color:#0F172A; border-radius:6px; cursor:pointer;">Navy
                      Solid (#072B61)</button>
                    <button type="button"
                      onclick="document.getElementById('page_home_hero_bg_input').value='#0A3B82'; document.getElementById('hero_bg_picker').value='#0A3B82';"
                      style="font-size:0.72rem; padding:0.25rem 0.6rem; background:#F8FAFC; border:1px solid #CBD5E1; color:#0F172A; border-radius:6px; cursor:pointer;">Royal
                      Blue (#0A3B82)</button>
                    <button type="button"
                      onclick="document.getElementById('page_home_hero_bg_input').value='#0F172A'; document.getElementById('hero_bg_picker').value='#0F172A';"
                      style="font-size:0.72rem; padding:0.25rem 0.6rem; background:#F8FAFC; border:1px solid #CBD5E1; color:#0F172A; border-radius:6px; cursor:pointer;">Dark
                      Slate (#0F172A)</button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- ═ CARD 2: BACKGROUND HERO & KONTROL OPACITY ═ --}}
          <div class="pm-card mb-4">
            <div class="pm-card-header" style="justify-content:space-between; align-items:center;">
              <div style="display:flex; align-items:center; gap:0.75rem;">
                <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
                  <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                  <circle cx="8.5" cy="8.5" r="1.5" />
                  <polyline points="21 15 16 10 5 21" />
                </svg>
                <div>
                  <div class="pm-card-title">Background Hero & Pengaturan Opacity Transparansi</div>
                  <div class="pm-help">Upload foto latar hero (bisa lebih dari 1 gambar). Gambar akan otomatis berganti /
                    crossfade lembut dan memiliki efek fadeout ke bawah ke warna putih.</div>
                </div>
              </div>
            </div>
            <div class="pm-card-body">
              {{-- Multiple Image Uploaders --}}
              <div
                style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
                @for($b = 1; $b <= 4; $b++)
                  @php 
                                    $bgKey = 'hero_bg_image_' . $b;
                    $bgVal = $settings[$bgKey] ?? null;
                  @endphp
                  <div
                    style="background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:14px; padding:1.25rem; text-align:center;">
                    <div style="font-weight:700; font-size:0.85rem; color:#0F172A; margin-bottom:0.75rem;">Background Image
                      #{{ $b }}</div>
                    <div
                      style="height:110px; border-radius:8px; border:2px solid #CBD5E1; margin:0 auto 0.75rem; overflow:hidden; background:#072B61; display:flex; align-items:center; justify-content:center;">
                      @if(!empty($bgVal))
                        <img
                          src="{{ Str::startsWith($bgVal, ['http', 'images/', 'storage/']) ? asset($bgVal) : asset('storage/' . $bgVal) }}"
                          alt="BG {{ $b }}" style="width:100%; height:100%; object-fit:cover;">
                      @else
                        <div style="text-align:center; padding:0.5rem;">
                          <svg width="24" height="24" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24"
                            style="margin:0 auto 0.25rem;">
                            <path
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                          </svg>
                          <span style="font-size:0.72rem; color:#94A3B8; font-weight:600;">(Belum Ada Gambar)</span>
                        </div>
                      @endif
                    </div>
                    <label class="pm-label" style="font-size:0.75rem; margin-bottom:0.35rem;">Pilih File (Auto WebP)</label>
                    <input type="file" name="{{ $bgKey }}" class="pm-input" accept="image/*"
                      style="font-size:0.75rem; padding:0.4rem;">
                  </div>
                @endfor
              </div>

              {{-- Kekuatan Opacity / Transparansi Controls --}}
              <div style="background:#F1F5F9; border:1px solid #CBD5E1; border-radius:12px; padding:1.25rem;">
                <div
                  style="font-weight:700; font-size:0.9rem; color:#0F172A; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;">
                  <svg width="18" height="18" fill="none" stroke="#2563EB" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="5" />
                    <line x1="12" y1="1" x2="12" y2="3" />
                    <line x1="12" y1="21" x2="12" y2="23" />
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
                    <line x1="1" y1="12" x2="3" y2="12" />
                    <line x1="21" y1="12" x2="23" y2="12" />
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36" />
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22" />
                  </svg>
                  Pengaturan Kekuatan Transparansi & Fadeout Hero
                </div>

                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
                  {{-- 1. Opacity Gambar Background --}}
                  <div>
                    @php $bgImgOp = $settings['hero_bg_image_opacity'] ?? 35; @endphp
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.4rem;">
                      <label class="pm-label" style="margin:0;">Kekuatan Gambar Background</label>
                      <span id="hero_bg_img_op_badge"
                        style="font-weight:800; font-size:0.85rem; color:#2563EB; background:#EFF6FF; padding:2px 8px; border-radius:6px; border:1px solid #BFDBFE;">{{ $bgImgOp }}%</span>
                    </div>
                    <input type="range" name="hero_bg_image_opacity" min="0" max="100" value="{{ $bgImgOp }}"
                      class="pm-input" style="padding:0; height:8px; accent-color:#2563EB; cursor:pointer;"
                      oninput="document.getElementById('hero_bg_img_op_badge').innerText=this.value+'%'">
                    <div class="pm-help">Atur kepekatan gambar latar belakang hero (Default: 35%).</div>
                  </div>

                  {{-- 2. Opacity Lapisan Biru (Overlay) --}}
                  <div>
                    @php $overlayOp = $settings['hero_overlay_opacity'] ?? 85; @endphp
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.4rem;">
                      <label class="pm-label" style="margin:0;">Kepekatan Overlay Biru (Overlay)</label>
                      <span id="hero_overlay_op_badge"
                        style="font-weight:800; font-size:0.85rem; color:#2563EB; background:#EFF6FF; padding:2px 8px; border-radius:6px; border:1px solid #BFDBFE;">{{ $overlayOp }}%</span>
                    </div>
                    <input type="range" name="hero_overlay_opacity" min="0" max="100" value="{{ $overlayOp }}"
                      class="pm-input" style="padding:0; height:8px; accent-color:#2563EB; cursor:pointer;"
                      oninput="document.getElementById('hero_overlay_op_badge').innerText=this.value+'%'">
                    <div class="pm-help">Kepekatan lapisan gradasi biru radial di atas gambar (Default: 85%).</div>
                  </div>

                  {{-- 3. Ketinggian Fadeout Putih ke Bawah --}}
                  <div>
                    <label class="pm-label">Ketinggian Fadeout ke Bawah</label>
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                      <input type="number" name="hero_fadeout_height" min="100" max="450"
                        value="{{ $settings['hero_fadeout_height'] ?? 240 }}" class="pm-input" style="max-width:120px;">
                      <span style="font-size:0.82rem; font-weight:700; color:#64748B;">Pixel (Default: 240px)</span>
                    </div>
                    <div class="pm-help">Ketebalan gradasi putih halus di bagian bawah section hero.</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- ═ CARD 3: FOTO UTAMA / VBANNER (KOLOM KIRI HERO) & PENGATURAN RASIO ═ --}}
          <div class="pm-card mb-4">
            <div class="pm-card-header">
              <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
                <path
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <div class="pm-card-title">Foto Utama / vBanner (Kolom Kiri Hero)</div>
            </div>
            <div class="pm-card-body">
              @php
                $featHero = !empty($settings['hero_featured_image'])
                  ? asset('storage/' . $settings['hero_featured_image'])
                  : (isset($heroSlides) && $heroSlides->count() > 0 && !empty($heroSlides->first()->image)
                    ? asset('storage/' . $heroSlides->first()->image)
                    : asset('images/about-featured-default.jpg'));
              @endphp
              <div style="display:grid; grid-template-columns: 260px 1fr; gap:1.5rem; align-items:flex-start;">
                <div>
                  <div style="font-size:0.8rem; font-weight:700; color:#475569; margin-bottom:0.5rem;">Preview Banner
                    Utama:</div>
                  <img src="{{ $featHero }}" alt="Hero Featured"
                    style="width:100%; aspect-ratio: 4/3; max-height:220px; object-fit:cover; border:2px solid #E2E8F0; border-radius:0; box-shadow:0 4px 12px rgba(0,0,0,0.06);">
                </div>
                <div>
                  <div class="pm-row">
                    <div class="pm-col">
                      <label class="pm-label">Upload & Ganti Foto Utama / vBanner <small class="text-muted">(Foto 4:3
                          Landscape, otomatis dikonversi WebP)</small></label>
                      <input type="file" name="hero_featured_image" class="pm-input" accept="image/*">
                      <div class="pm-help" style="margin-top:0.4rem; line-height:1.5;">
                        Foto ini tampil di sebelah kiri formulir request penawaran harga dengan rasio 4:3 landscape, sudut
                        tajam presisi tanpa outline hitam.
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- ═ CARD 4: FORM REQUEST PENAWARAN (KOLOM KANAN HERO) ═ --}}
          <div class="pm-card mb-4">
            <div class="pm-card-header">
              <svg width="22" height="22" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
                <path
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <div class="pm-card-title">Pengaturan Formulir Request Penawaran (Kolom Kanan Hero)</div>
            </div>
            <div class="pm-card-body">
              <div
                style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:1.25rem; margin-bottom:1rem;">
                <div>
                  <label class="pm-label">Judul Formulir Penawaran</label>
                  <input type="text" name="hero_form_title" class="pm-input"
                    value="{{ $settings['hero_form_title'] ?? 'Request Penawaran Harga' }}">
                </div>
                <div>
                  <label class="pm-label">Teks Tombol Submit (Warna Merah)</label>
                  <input type="text" name="hero_form_btn_text" class="pm-input"
                    value="{{ $settings['hero_form_btn_text'] ?? 'KIRIM REQUEST PENAWARAN' }}">
                </div>
              </div>
              <div class="pm-row" style="margin-bottom:1rem;">
                <div class="pm-col">
                  <label class="pm-label">Subjudul / Deskripsi Formulir</label>
                  <input type="text" name="hero_form_desc" class="pm-input"
                    value="{{ $settings['hero_form_desc'] ?? 'Isi data proyek Anda untuk mendapatkan estimasi biaya dan proposal resmi dari teknisi kami.' }}">
                </div>
              </div>
              <div
                style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:10px; padding:0.875rem 1rem; font-size:0.82rem; color:#1E40AF; line-height:1.6; display:flex; align-items:flex-start; gap:0.6rem;">
                <svg width="20" height="20" fill="none" stroke="#2563EB" stroke-width="2" viewBox="0 0 24 24"
                  style="flex-shrink:0; margin-top:2px;">
                  <circle cx="12" cy="12" r="10" />
                  <line x1="12" y1="16" x2="12" y2="12" />
                  <line x1="12" y1="8" x2="12.01" y2="8" />
                </svg>
                <div>
                  <strong>Informasi Struktur Field Form Penawaran:</strong>
                  <br>Formulir secara otomatis memuat 5 input wajib diisi:
                  <strong>1. Nama Lengkap</strong>, <strong>2. Perusahaan / Pabrik</strong>, <strong>3. Lokasi /
                    Kota</strong>, <strong>4. No. WhatsApp</strong>, dan <strong>5. Kebutuhan Layanan Trafo</strong>.
                  <br>Ketika pengunjung mengklik tombol submit merah, data tersimpan otomatis ke database Lead Manajemen
                  dan browser langsung membuka WhatsApp teknisi/admin dengan template pesan terformat rapi.
                </div>
              </div>
            </div>
          </div>

        </div> {{-- END #hero-model-1-section --}}

        {{-- ══════════════════════════════════════════════════════
        KONTROL PENGATURAN HERO MODEL 2 (MODERN EDITORIAL & BIG SLIDER)
        ══════════════════════════════════════════════════════ --}}
        <div id="hero-model-2-section" style="{{ $heroModel === 'model_2' ? '' : 'display:none;' }}">

          {{-- CARD 1: HEADLINE, KOTAK SHAPE HIGHLIGHT & ICON BADGE --}}
          <div class="pm-card mb-4" style="border-top: 3px solid #0084ff;">
            <div class="pm-card-header">
              <svg width="22" height="22" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
              </svg>
              <div>
                <div class="pm-card-title">Headline Utama, Icon Badge & Shape Kotak (Model 2)</div>
                <div class="pm-help">Atur kalimat headline baris 1, prefix baris 2, serta kata yang diberi kotak shape
                  (default warna merah).</div>
              </div>
            </div>
            <div class="pm-card-body">
              {{-- UKURAN FONT & POSISI SHAPE KOTAK --}}
              <div
                style="display:grid; grid-template-columns: 1fr 1fr; gap:1.25rem; margin-bottom:1.25rem; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:1.25rem;">
                <div>
                  <label class="pm-label">Ukuran Font Headline <small class="text-muted">(Pilih 'Sedang' agar pas 2
                      baris)</small></label>
                  @php $h2Fs = $settings['hero_model2_font_size'] ?? 'medium'; @endphp
                  <select name="hero_model2_font_size" class="pm-input">
                    <option value="medium" {{ $h2Fs === 'medium' ? 'selected' : '' }}>Sedang (Rekomendasi 2 Baris
                      Proporsional)</option>
                    <option value="small" {{ $h2Fs === 'small' ? 'selected' : '' }}>Ringkas / Kecil</option>
                    <option value="large" {{ $h2Fs === 'large' ? 'selected' : '' }}>Besar</option>
                  </select>
                </div>
                <div>
                  <label class="pm-label">Posisi & Penggunaan Shape Kotak Merah</label>
                  @php $h2Shape = $settings['hero_model2_has_shape'] ?? 'highlight'; @endphp
                  <select name="hero_model2_has_shape" class="pm-input">
                    <option value="highlight" {{ $h2Shape === 'highlight' ? 'selected' : '' }}>Hanya pada Teks Highlight
                      (Kata Akhir)</option>
                    <option value="line1" {{ $h2Shape === 'line1' ? 'selected' : '' }}>Hanya pada Baris 1</option>
                    <option value="both" {{ $h2Shape === 'both' ? 'selected' : '' }}>Pada Baris 1 & Teks Highlight</option>
                    <option value="none" {{ $h2Shape === 'none' ? 'selected' : '' }}>Nonaktifkan Shape Kotak (Teks Tanpa
                      Kotak)</option>
                  </select>
                </div>
              </div>

              {{-- KUSTOMISASI KETEBALAN TEKS (BOLD vs NORMAL) --}}
              <div
                style="background:#F1F5F9; border:1px solid #CBD5E1; border-radius:12px; padding:1.25rem; margin-bottom:1.25rem;">
                <div style="font-weight:700; font-size:0.85rem; color:#1E293B; margin-bottom:0.75rem;">
                  Format Ketebalan Teks (Pilih mana yang Tebal / Bold dan mana yang Reguler / Normal):
                </div>
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1rem;">
                  <div>
                    <label class="pm-label">Baris 1</label>
                    @php $l1b = $settings['hero_model2_line1_bold'] ?? '0'; @endphp
                    <select name="hero_model2_line1_bold" class="pm-input">
                      <option value="0" {{ $l1b === '0' ? 'selected' : '' }}>Normal / Reguler (Seperti Referensi)</option>
                      <option value="1" {{ $l1b === '1' ? 'selected' : '' }}>Tebal / Bold</option>
                    </select>
                  </div>
                  <div>
                    <label class="pm-label">Baris 2 (Sebelum Kotak)</label>
                    @php $pfxb = $settings['hero_model2_prefix_bold'] ?? '1'; @endphp
                    <select name="hero_model2_prefix_bold" class="pm-input">
                      <option value="1" {{ $pfxb === '1' ? 'selected' : '' }}>Tebal / Bold (Seperti Referensi)</option>
                      <option value="0" {{ $pfxb === '0' ? 'selected' : '' }}>Normal / Reguler</option>
                    </select>
                  </div>
                  <div>
                    <label class="pm-label">Teks Kotak Highlight</label>
                    @php $hlb = $settings['hero_model2_highlight_bold'] ?? '1'; @endphp
                    <select name="hero_model2_highlight_bold" class="pm-input">
                      <option value="1" {{ $hlb === '1' ? 'selected' : '' }}>Tebal / Bold (Seperti Referensi)</option>
                      <option value="0" {{ $hlb === '0' ? 'selected' : '' }}>Normal / Reguler</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="pm-row" style="margin-bottom:1rem;">
                <div class="pm-col">
                  <label class="pm-label">Headline Baris 1 <small class="text-muted">(Contoh: We design solutions atau
                      Solusi Rekayasa Trafo)</small></label>
                  <input type="text" name="hero_model2_line1" class="pm-input"
                    value="{{ $settings['hero_model2_line1'] ?? 'We design solutions' }}"
                    placeholder="We design solutions">
                </div>
              </div>

              <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
                <div>
                  <label class="pm-label">Teks Baris 2 - Sebelum Kotak <small class="text-muted">(Contoh: that drive atau
                      untuk Keandalan)</small></label>
                  <input type="text" name="hero_model2_prefix" class="pm-input"
                    value="{{ $settings['hero_model2_prefix'] ?? 'that drive' }}" placeholder="that drive">
                </div>
                <div>
                  <label class="pm-label">Kata / Teks dengan Shape Kotak <small class="text-muted">(Contoh: business. atau
                      Industri Anda.)</small></label>
                  <input type="text" name="hero_model2_highlight" class="pm-input"
                    value="{{ $settings['hero_model2_highlight'] ?? 'business.' }}" placeholder="business.">
                </div>
              </div>

              <div
                style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:1.25rem; margin-bottom:1.25rem;">
                <div>
                  <label class="pm-label">Warna Background Shape Kotak <small class="text-muted">(Default: Merah
                      #0084ff)</small></label>
                  <div style="display:flex; gap:0.5rem; align-items:center;">
                    <input type="color" id="h2_hl_color_picker"
                      value="{{ $settings['hero_model2_highlight_color'] ?? '#0084ff' }}"
                      onchange="document.getElementById('hero_model2_highlight_color_input').value=this.value"
                      style="width:48px; height:40px; padding:2px; border:1px solid #CBD5E1; border-radius:8px; cursor:pointer; flex-shrink:0;">
                    <input type="text" name="hero_model2_highlight_color" id="hero_model2_highlight_color_input"
                      class="pm-input" value="{{ $settings['hero_model2_highlight_color'] ?? '#0084ff' }}"
                      placeholder="#0084ff">
                  </div>
                </div>

                <div>
                  <label class="pm-label">Warna Teks di Dalam Kotak <small class="text-muted">(Default: Putih
                      #FFFFFF)</small></label>
                  <div style="display:flex; gap:0.5rem; align-items:center;">
                    <input type="color" id="h2_hl_text_picker"
                      value="{{ $settings['hero_model2_highlight_text_color'] ?? '#FFFFFF' }}"
                      onchange="document.getElementById('hero_model2_highlight_text_color_input').value=this.value"
                      style="width:48px; height:40px; padding:2px; border:1px solid #CBD5E1; border-radius:8px; cursor:pointer; flex-shrink:0;">
                    <input type="text" name="hero_model2_highlight_text_color" id="hero_model2_highlight_text_color_input"
                      class="pm-input" value="{{ $settings['hero_model2_highlight_text_color'] ?? '#FFFFFF' }}"
                      placeholder="#FFFFFF">
                  </div>
                </div>
              </div>

              {{-- PENGATURAN ICON BADGE BULAT --}}
              <div style="background:#FFF5F5; border:1.5px solid #93c5fd; border-radius:12px; padding:1.25rem;">
                <div
                  style="font-weight:800; font-size:0.9rem; color:#0084ff; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;">
                  <svg width="20" height="20" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z" fill="#0084ff" />
                  </svg>
                  Pengaturan Icon Badge Bulat (Samping Teks Baris 2)
                </div>

                <div
                  style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem; margin-bottom:1rem;">
                  <div>
                    <label class="pm-label">Pilihan Icon</label>
                    @php $iconT = $settings['hero_model2_icon_type'] ?? 'sparkle'; @endphp
                    <select name="hero_model2_icon_type" id="hero_model2_icon_type_select" class="pm-input"
                      onchange="toggleCustomSvgField(this.value)">
                      <option value="sparkle" {{ $iconT === 'sparkle' ? 'selected' : '' }}>Sparkle / Bintang 4 Sisi (Default
                        Referensi)</option>
                      <option value="bolt" {{ $iconT === 'bolt' ? 'selected' : '' }}>Petir Trafo Listrik (High Voltage)
                      </option>
                      <option value="shield" {{ $iconT === 'shield' ? 'selected' : '' }}>Perisai Keamanan (Safety Standard)
                      </option>
                      <option value="check" {{ $iconT === 'check' ? 'selected' : '' }}>Centang Garansi (Verified)</option>
                      <option value="gear" {{ $iconT === 'gear' ? 'selected' : '' }}>Roda Gigi (Engineering)</option>
                      <option value="custom" {{ $iconT === 'custom' ? 'selected' : '' }}>Custom Kode SVG</option>
                    </select>
                  </div>

                  <div>
                    <label class="pm-label">Warna Background Icon Bulat</label>
                    <div style="display:flex; gap:0.5rem; align-items:center;">
                      <input type="color" id="h2_ic_bg_picker" value="{{ $settings['hero_model2_icon_bg'] ?? '#0084ff' }}"
                        onchange="document.getElementById('hero_model2_icon_bg_input').value=this.value"
                        style="width:48px; height:40px; padding:2px; border:1px solid #CBD5E1; border-radius:8px; cursor:pointer; flex-shrink:0;">
                      <input type="text" name="hero_model2_icon_bg" id="hero_model2_icon_bg_input" class="pm-input"
                        value="{{ $settings['hero_model2_icon_bg'] ?? '#0084ff' }}" placeholder="#0084ff">
                    </div>
                  </div>

                  <div>
                    <label class="pm-label">Warna Icon Dalam Bulatan</label>
                    <div style="display:flex; gap:0.5rem; align-items:center;">
                      <input type="color" id="h2_ic_color_picker"
                        value="{{ $settings['hero_model2_icon_color'] ?? '#FFFFFF' }}"
                        onchange="document.getElementById('hero_model2_icon_color_input').value=this.value"
                        style="width:48px; height:40px; padding:2px; border:1px solid #CBD5E1; border-radius:8px; cursor:pointer; flex-shrink:0;">
                      <input type="text" name="hero_model2_icon_color" id="hero_model2_icon_color_input" class="pm-input"
                        value="{{ $settings['hero_model2_icon_color'] ?? '#FFFFFF' }}" placeholder="#FFFFFF">
                    </div>
                  </div>
                </div>

                <div id="h2-custom-svg-wrap" style="{{ $iconT === 'custom' ? 'display:block;' : 'display:none;' }}">
                  <label class="pm-label">Paste Kode SVG Custom Anda <small class="text-muted">(Contoh: &lt;svg viewBox="0
                      0 24 24" ...&gt;...&lt;/svg&gt;)</small></label>
                  <textarea name="hero_model2_icon_svg" class="pm-input" rows="2"
                    placeholder='<svg viewBox="0 0 24 24" fill="currentColor">...</svg>'>{{ $settings['hero_model2_icon_svg'] ?? '' }}</textarea>
                </div>
              </div>
            </div>
          </div>

          {{-- CARD 2: DESKRIPSI KANAN & LINK AKSI --}}
          <div class="pm-card mb-4">
            <div class="pm-card-header">
              <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
                <path d="M4 6h16M4 12h16M4 18h7" />
              </svg>
              <div class="pm-card-title">Deskripsi Kanan & Link Aksi (Model 2)</div>
            </div>
            <div class="pm-card-body">
              <div class="pm-row" style="margin-bottom:1rem;">
                <div class="pm-col">
                  <label class="pm-label">Deskripsi Paragraf Kanan</label>
                  <textarea name="hero_model2_desc" class="pm-input"
                    rows="3">{{ $settings['hero_model2_desc'] ?? 'At Opus, we help companies build stronger brands, better products, and websites that actually perform.' }}</textarea>
                </div>
              </div>

              <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.25rem;">
                <div>
                  <label class="pm-label">Teks Link Aksi <small class="text-muted">(Dengan icon panah ↗)</small></label>
                  <input type="text" name="hero_model2_link_text" class="pm-input"
                    value="{{ $settings['hero_model2_link_text'] ?? 'Browse our services' }}"
                    placeholder="Browse our services">
                </div>
                <div>
                  <label class="pm-label">URL Tujuan Link Aksi</label>
                  <input type="text" name="hero_model2_link_url" class="pm-input"
                    value="{{ $settings['hero_model2_link_url'] ?? route('products') }}"
                    placeholder="{{ route('products') }}">
                </div>
              </div>
            </div>
          </div>

          {{-- CARD 3: BACKGROUND SECTION & SETTING SLIDER --}}
          <div class="pm-card mb-4">
            <div class="pm-card-header">
              <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
                <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18" />
                <line x1="7" y1="2" x2="7" y2="22" />
                <line x1="17" y1="2" x2="17" y2="22" />
                <line x1="2" y1="12" x2="22" y2="12" />
                <line x1="2" y1="7" x2="7" y2="7" />
                <line x1="2" y1="17" x2="7" y2="17" />
                <line x1="17" y1="17" x2="22" y2="17" />
                <line x1="17" y1="7" x2="22" y2="7" />
              </svg>
              <div class="pm-card-title">Background Section & Pengaturan Slider (Model 2)</div>
            </div>
            <div class="pm-card-body">
              <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem;">
                <div>
                  <label class="pm-label">Warna Background Section Hero</label>
                  <div style="display:flex; gap:0.5rem; align-items:center;">
                    <input type="color" id="h2_bg_picker" value="{{ $settings['hero_model2_bg'] ?? '#FAF9F6' }}"
                      onchange="document.getElementById('hero_model2_bg_input').value=this.value"
                      style="width:48px; height:40px; padding:2px; border:1px solid #CBD5E1; border-radius:8px; cursor:pointer; flex-shrink:0;">
                    <input type="text" name="hero_model2_bg" id="hero_model2_bg_input" class="pm-input"
                      value="{{ $settings['hero_model2_bg'] ?? '#FAF9F6' }}" placeholder="#FAF9F6">
                  </div>
                </div>

                <div>
                  <label class="pm-label">Radius Sudut Bingkai Slider</label>
                  <select name="hero_model2_slider_radius" class="pm-input">
                    @php $rad = $settings['hero_model2_slider_radius'] ?? '16px'; @endphp
                    <option value="16px" {{ $rad === '16px' ? 'selected' : '' }}>Melengkung Halus (16px - Sesuai Referensi)
                    </option>
                    <option value="12px" {{ $rad === '12px' ? 'selected' : '' }}>Melengkung Sedang (12px)</option>
                    <option value="8px" {{ $rad === '8px' ? 'selected' : '' }}>Melengkung Minimalis (8px)</option>
                    <option value="0px" {{ $rad === '0px' ? 'selected' : '' }}>Sudut Tajam Presisi (0px - Industrial)
                    </option>
                  </select>
                </div>

                <div>
                  <label class="pm-label">Kecepatan Autoplay Slider</label>
                  <div style="display:flex; align-items:center; gap:0.5rem;">
                    <input type="number" name="hero_model2_slider_autoplay" min="1" max="30"
                      value="{{ $settings['hero_model2_slider_autoplay'] ?? 5 }}" class="pm-input"
                      style="max-width:110px;">
                    <span style="font-size:0.85rem; font-weight:700; color:#64748B;">Detik (Default: 5)</span>
                  </div>
                </div>

                <div>
                  <label class="pm-label">Sertakan Foto dari Hero Slide Database</label>
                  <select name="hero_model2_include_hero_slides" class="pm-input">
                    @php $incHS = $settings['hero_model2_include_hero_slides'] ?? '1'; @endphp
                    <option value="1" {{ $incHS === '1' ? 'selected' : '' }}>Ya, Sertakan Foto Aktif dari Hero Slides
                    </option>
                    <option value="0" {{ $incHS === '0' ? 'selected' : '' }}>Hanya Foto Khusus Model 2 di Bawah</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          {{-- CARD 4: UPLOAD FOTO SLIDER BANNER KHUSUS MODEL 2 --}}
          <div class="pm-card mb-4">
            <div class="pm-card-header">
              <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                <circle cx="8.5" cy="8.5" r="1.5" />
                <polyline points="21 15 16 10 5 21" />
              </svg>
              <div>
                <div class="pm-card-title">Upload Foto Slider Banner Utama (Model 2)</div>
                <div class="pm-help">Upload foto banner besar beresolusi tinggi (rasio 16:9 / landscape). Otomatis
                  dikonversi ke WebP dan 100% mobile touch-swipe friendly.</div>
              </div>
            </div>
            <div class="pm-card-body">
              <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem;">
                @for($s = 1; $s <= 4; $s++)
                  @php
                    $sKey = 'hero_model2_slide_' . $s;
                    $sVal = $settings[$sKey] ?? null;
                  @endphp
                  <div
                    style="background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:14px; padding:1.25rem; text-align:center;">
                    <div style="font-weight:700; font-size:0.85rem; color:#0F172A; margin-bottom:0.75rem;">Slider Banner
                      #{{ $s }}</div>
                    <div
                      style="height:120px; border-radius:8px; border:2px solid #CBD5E1; margin:0 auto 0.75rem; overflow:hidden; background:#F1F5F9; display:flex; align-items:center; justify-content:center;">
                      @if(!empty($sVal))
                        <img
                          src="{{ Str::startsWith($sVal, ['http', 'images/', 'storage/']) ? asset($sVal) : asset('storage/' . $sVal) }}"
                          alt="Slider {{ $s }}" style="width:100%; height:100%; object-fit:cover;">
                      @else
                        <div style="text-align:center; padding:0.5rem;">
                          <svg width="26" height="26" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24"
                            style="margin:0 auto 0.25rem;">
                            <path
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                          </svg>
                          <span style="font-size:0.72rem; color:#94A3B8; font-weight:600;">(Belum Ada Gambar)</span>
                        </div>
                      @endif
                    </div>
                    <label class="pm-label" style="font-size:0.75rem; margin-bottom:0.35rem;">Pilih File (Auto WebP)</label>
                    <input type="file" name="{{ $sKey }}" class="pm-input" accept="image/*"
                      style="font-size:0.75rem; padding:0.4rem;">
                  </div>
                @endfor
              </div>
            </div>
          </div>

        </div> {{-- END #hero-model-2-section --}}

        <script>
          function switchHeroModelSettings(val) {
            const m1Sec = document.getElementById('hero-model-1-section');
            const m2Sec = document.getElementById('hero-model-2-section');
            const c1 = document.getElementById('hero-model-card-1');
            const c2 = document.getElementById('hero-model-card-2');
            if (val === 'model_2') {
              if (m1Sec) m1Sec.style.display = 'none';
              if (m2Sec) m2Sec.style.display = 'block';
              if (c1) { c1.style.borderColor = '#E2E8F0'; c1.style.background = '#FFFFFF'; }
              if (c2) { c2.style.borderColor = '#0084ff'; c2.style.background = '#FEF2F2'; }
            } else {
              if (m1Sec) m1Sec.style.display = 'block';
              if (m2Sec) m2Sec.style.display = 'none';
              if (c1) { c1.style.borderColor = '#2563EB'; c1.style.background = '#F0F7FF'; }
              if (c2) { c2.style.borderColor = '#E2E8F0'; c2.style.background = '#FFFFFF'; }
            }
          }

          function toggleCustomSvgField(val) {
            const wrap = document.getElementById('h2-custom-svg-wrap');
            if (wrap) {
              wrap.style.display = val === 'custom' ? 'block' : 'none';
            }
          }
        </script>

      </div>

      {{-- SUB TAB 2: SECT CLIENT MARQUEE --}}
      <div id="sub-sect-client" class="sub-tab-content"
        style="{{ ($activeTab ?? '') === 'sect-client' ? '' : 'display:none;' }}">

        {{-- ═ SECTION VISIBILITY TOGGLE ═ --}}
        @php $clientShow = ($settings['section_show_client'] ?? '1') === '1'; @endphp
        <div class="pm-section-toggle-bar {{ $clientShow ? '' : 'is-hidden' }}" id="toggle-bar-client">
          <div class="pm-toggle-label">
            Tampilkan Section Client Marquee di Halaman Utama
            <span>Jika dimatikan, logo dan marquee klien tidak muncul di website.</span>
          </div>
          <label class="pm-toggle-switch">
            <input type="hidden" name="section_show_client" value="0">
            <input type="checkbox" name="section_show_client" value="1" {{ $clientShow ? 'checked' : '' }}
              onchange="updateToggleBar('toggle-bar-client','status-client',this.checked)">
            <span class="pm-toggle-track"><span class="pm-toggle-thumb"></span></span>
          </label>
          <span class="pm-toggle-status {{ $clientShow ? 'on' : 'off' }}"
            id="status-client">{{ $clientShow ? 'TAMPIL' : 'HIDDEN' }}</span>
        </div>

        {{-- Section General Options --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <div class="pm-card-title">Kustomisasi Section Client & Partner Marquee</div>
          </div>

          <div style="display:grid; grid-template-columns: 1fr 2fr; gap:1.25rem;">
            <div>
              <label class="pm-label">Background Section Client</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_client_bg'] ?? '#FFFFFF' }}"
                  onchange="document.getElementById('c_cli_bg').value=this.value">
                <input type="text" name="page_home_client_bg" id="c_cli_bg" class="pm-input"
                  value="{{ $settings['page_home_client_bg'] ?? '#FFFFFF' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Teks Label Judul Section</label>
              <input type="text" name="client_section_label" class="pm-input"
                value="{{ $settings['client_section_label'] ?? 'DIPERCAYA OLEH PERUSAHAAN TERKEMUKA' }}"
                placeholder="DIPERCAYA OLEH PERUSAHAAN TERKEMUKA">
            </div>
          </div>
        </div>

        {{-- Form Tambah Klien Baru --}}
        <div class="pm-card" style="margin-bottom:1.5rem; background:#F8FAFC; border:1px solid #E2E8F0;">
          <div style="font-weight:700; color:#0F172A; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;">
            <svg width="18" height="18" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24">
              <path d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Logo / Nama Klien Baru</span>
          </div>

          <form action="{{ route('admin.clients.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display:grid; grid-template-columns: 1.5fr 1.5fr 1.5fr 1fr; gap:0.85rem; align-items:end;">
              <div>
                <label class="pm-label">Nama Perusahaan Klien *</label>
                <input type="text" name="name" class="pm-input" placeholder="Contoh: Auto2000 Astra" required>
              </div>
              <div>
                <label class="pm-label">Alt Text Logo (SEO)</label>
                <input type="text" name="alt_text" class="pm-input" placeholder="Contoh: Logo Auto2000 Astra - Klien Panca Jaya Equipment">
              </div>
              <div>
                <label class="pm-label">Logo Image (Auto WebP)</label>
                <input type="file" name="logo" class="pm-input" accept="image/*">
              </div>
              <div>
                <button type="submit" class="btn-primary"
                  style="width:100%; height:42px; display:inline-flex; align-items:center; justify-content:center; gap:0.5rem; background:#0084ff; border-color:#0084ff; color:#fff; font-weight:600; border-radius:10px;">
                  + Tambah Klien
                </button>
              </div>
            </div>
            <div style="font-size:0.75rem; color:#64748B; margin-top:0.5rem;">
              * Jika <code>Alt Text</code> dikosongkan, otomatis terisi:
              <code>[Nama Klien] customer {{ $settings['company_name'] ?? 'Panca Jaya Equipment' }}</code>.
            </div>
          </form>
        </div>

        {{-- Daftar Klien --}}
        <div class="pm-card">
          <div
            style="font-weight:700; color:#0F172A; margin-bottom:1.25rem; display:flex; justify-content:space-between; align-items:center;">
            <span>Daftar Klien ({{ count($clients) }} Item)</span>
            <span style="font-size:0.8rem; color:#64748B;">Total: {{ count($clients) }} Mitra</span>
          </div>

          @if(count($clients) === 0)
            <div style="text-align:center; padding:3rem 1rem; color:#94A3B8;">
              Belum ada logo klien yang ditambahkan. Silakan tambah logo klien di atas.
            </div>
          @else
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(310px, 1fr)); gap:1rem;">
              @foreach($clients as $cli)
                <div
                  style="background:#ffffff; border:1px solid #E2E8F0; border-radius:12px; padding:1rem; box-shadow:0 1px 3px rgba(0,0,0,0.03);">
                  <div style="display:flex; gap:0.85rem; align-items:center; justify-content:space-between;">
                    <div style="display:flex; align-items:center; gap:0.85rem; overflow:hidden;">
                      <div
                        style="width:60px; height:45px; background:#F1F5F9; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0; overflow:hidden; border:1px solid #E2E8F0;">
                        @if($cli->logo)
                          <img src="{{ asset('storage/' . $cli->logo) }}" alt="{{ $cli->auto_alt }}"
                            style="max-width:100%; max-height:100%; object-fit:contain;">
                        @else
                          <span style="font-size:0.62rem; font-weight:700; color:#64748B; text-align:center;">BELUM UP LOGO</span>
                        @endif
                      </div>
                      <div style="overflow:hidden;">
                        <div
                          style="font-weight:600; font-size:0.9rem; color:#0F172A; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"
                          title="{{ $cli->name }}">
                          {{ $cli->name }}
                        </div>
                        <div
                          style="font-size:0.725rem; color:#64748B; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"
                          title="{{ $cli->auto_alt }}">
                          Alt: {{ $cli->auto_alt }}
                        </div>
                      </div>
                    </div>

                    <div style="display:flex; align-items:center; gap:0.35rem; flex-shrink:0;">
                      <button type="button"
                        onclick="const f = document.getElementById('cli-edit-{{ $cli->id }}'); f.style.display = f.style.display === 'none' ? 'block' : 'none';"
                        style="background:#EFF6FF; color:#0084ff; border:none; padding:0.4rem 0.65rem; border-radius:8px; cursor:pointer; font-size:0.75rem; font-weight:600;">
                        Up Logo / Edit
                      </button>
                      <form action="{{ route('admin.clients.destroy', $cli->id) }}" method="POST"
                        onsubmit="return confirm('Hapus logo/klien {{ addslashes($cli->name) }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                          style="background:#F1F5F9; color:#334155; border:none; padding:0.4rem 0.6rem; border-radius:8px; cursor:pointer; font-size:0.75rem; font-weight:600;">
                          Hapus
                        </button>
                      </form>
                    </div>
                  </div>

                  {{-- Inline Edit & Upload Logo Form --}}
                  <form id="cli-edit-{{ $cli->id }}" action="{{ route('admin.clients.update', $cli->id) }}" method="POST" enctype="multipart/form-data"
                    style="display:none; margin-top:0.85rem; padding-top:0.85rem; border-top:1px dashed #E2E8F0;">
                    @csrf
                    @method('PUT')
                    <div style="display:grid; gap:0.55rem;">
                      <div>
                        <label class="pm-label" style="font-size:0.72rem;">Nama Klien *</label>
                        <input type="text" name="name" value="{{ $cli->name }}" class="pm-input" required style="padding:0.45rem 0.65rem; font-size:0.8rem;">
                      </div>
                      <div>
                        <label class="pm-label" style="font-size:0.72rem;">Alt Text Logo (SEO)</label>
                        <input type="text" name="alt_text" value="{{ $cli->alt_text }}" class="pm-input" placeholder="Logo {{ $cli->name }} - Klien Panca Jaya Equipment" style="padding:0.45rem 0.65rem; font-size:0.8rem;">
                      </div>
                      <div>
                        <label class="pm-label" style="font-size:0.72rem;">Upload / Ganti Logo (Auto WebP)</label>
                        <input type="file" name="logo" class="pm-input" accept="image/*" style="padding:0.35rem 0.5rem; font-size:0.78rem;">
                      </div>
                      <button type="submit"
                        style="background:#0084ff; color:#fff; border:none; padding:0.5rem; border-radius:8px; font-size:0.78rem; font-weight:600; cursor:pointer;">
                        Simpan Perubahan
                      </button>
                    </div>
                  </form>
                </div>
              @endforeach
            </div>
          @endif
        </div>

      </div>

      {{-- SUB TAB 2: SECT ABOUT --}}
      <div id="sub-sect-about" class="sub-tab-content">
        <input type="hidden" name="section" value="about">

        {{-- ═ SECTION VISIBILITY TOGGLE ═ --}}
        @php $aboutShow = ($settings['section_show_about'] ?? '1') === '1'; @endphp
        <div class="pm-section-toggle-bar {{ $aboutShow ? '' : 'is-hidden' }}" id="toggle-bar-about">
          <div class="pm-toggle-label">
            Tampilkan Section About Us di Halaman Utama
            <span>Jika dimatikan, section Who We Are/About tidak akan muncul di website.</span>
          </div>
          <label class="pm-toggle-switch">
            <input type="hidden" name="section_show_about" value="0">
            <input type="checkbox" name="section_show_about" value="1" {{ $aboutShow ? 'checked' : '' }}
              onchange="updateToggleBar('toggle-bar-about','status-about',this.checked)">
            <span class="pm-toggle-track"><span class="pm-toggle-thumb"></span></span>
          </label>
          <span class="pm-toggle-status {{ $aboutShow ? 'on' : 'off' }}"
            id="status-about">{{ $aboutShow ? 'TAMPIL' : 'HIDDEN' }}</span>
        </div>

        {{-- CARD 1: Teks Utama --}}
        <div class="pm-card mb-4">
          <div class="pm-card-header">
            <div class="pm-card-title">Teks Utama About Section</div>
          </div>
          <div class="pm-card-body">
            <div class="pm-row">
              <div class="pm-col">
                <label class="pm-label">Badge Teks <small class="text-muted">(mis. "Who We Are")</small></label>
                <input type="text" name="about_badge_text" class="pm-input"
                  value="{{ $settings['about_badge_text'] ?? 'Who We Are' }}">
              </div>
            </div>
            <div class="pm-row">
              <div class="pm-col">
                <label class="pm-label">Heading Baris 1</label>
                <input type="text" name="about_heading_line1" class="pm-input"
                  value="{{ $settings['about_heading_line1'] ?? 'Partner Peralatan' }}">
              </div>
              <div class="pm-col">
                <label class="pm-label">Heading Baris 2 <small class="text-muted">(bold)</small></label>
                <input type="text" name="about_heading_line2" class="pm-input"
                  value="{{ $settings['about_heading_line2'] ?? 'Bengkel Terpercaya' }}">
              </div>
            </div>
            <div class="pm-row">
              <div class="pm-col">
                <label class="pm-label">Deskripsi Perusahaan</label>
                <textarea name="about_desc" class="pm-input"
                  rows="4">{{ $settings['about_desc'] ?? 'PT Mardika Sarana Engineering menyediakan layanan perawatan dan pemeliharaan transformator berkualitas tinggi.' }}</textarea>
              </div>
            </div>
            <div class="pm-row">
              <div class="pm-col">
                <label class="pm-label">Tagline di Bawah Logo Klien</label>
                <input type="text" name="about_client_tagline" class="pm-input"
                  value="{{ $settings['about_client_tagline'] ?? 'Dipercaya ratusan klien industri dan utilitas di seluruh Indonesia' }}">
              </div>
            </div>
            <div class="pm-row">
              <div class="pm-col">
                <label class="pm-label">Background Section <small class="text-muted">(color hex)</small></label>
                <div style="display:flex;gap:8px;align-items:center;">
                  <input type="color" name="page_home_about_bg" value="{{ $settings['page_home_about_bg'] ?? '#ffffff' }}"
                    style="width:48px;height:36px;padding:2px;border:1px solid #ddd;border-radius:4px;cursor:pointer;">
                  <input type="text" name="page_home_about_bg_text" class="pm-input"
                    value="{{ $settings['page_home_about_bg'] ?? '#ffffff' }}" placeholder="#ffffff"
                    style="max-width:120px;"
                    oninput="document.querySelector('[name=page_home_about_bg]').value=this.value">
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- CARD 2: 4 Avatar / Logo Klien (Lingkaran Di Bawah Deskripsi) --}}
        <div class="pm-card mb-4">
          <div class="pm-card-header" style="justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:0.75rem;">
              <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
                <path
                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <div>
                <h3 class="pm-card-title">Upload Foto Avatar Klien (4 Lingkaran di Bawah Deskripsi)</h3>
                <div class="pm-help">Upload foto klien / profesional / logo untuk 4 lingkaran kecil di bawah teks
                  deskripsi About.</div>
              </div>
            </div>
          </div>
          <div class="pm-card-body">
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1.25rem;">
              @for($i = 1; $i <= 4; $i++)
                @php $avKey = 'about_client_avatar_' . $i; @endphp
                <div
                  style="background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:14px; padding:1.25rem; text-align:center;">
                  <div style="font-weight:700; font-size:0.85rem; color:#0F172A; margin-bottom:0.75rem;">Avatar Klien
                    #{{ $i }}</div>
                  <div
                    style="width:72px; height:72px; border-radius:50%; border:2px solid #3B82F6; margin:0 auto 0.75rem; overflow:hidden; background:#ffffff; display:flex; align-items:center; justify-content:center;">
                    @if(!empty($settings[$avKey]))
                      <img
                        src="{{ Str::startsWith($settings[$avKey], ['http', 'images/', 'storage/']) ? asset($settings[$avKey]) : asset('storage/' . $settings[$avKey]) }}"
                        alt="Avatar {{ $i }}" style="width:100%; height:100%; object-fit:contain; padding:4px;">
                    @else
                      <span style="font-weight:800; font-size:1.25rem; color:#64748B;">{{ $i }}</span>
                    @endif
                  </div>
                  <label class="pm-label" style="font-size:0.75rem;">Ganti Logo / Foto</label>
                  <input type="file" name="{{ $avKey }}" class="pm-input" accept="image/*"
                    style="font-size:0.75rem; padding:0.4rem;">
                </div>
              @endfor
            </div>
          </div>
        </div>

        {{-- CARD 3: Gambar Featured --}}
        <div class="pm-card mb-4">
          <div class="pm-card-header">
            <h3 class="pm-card-title">Gambar Featured Utama (Kolom Kanan)</h3>
          </div>
          <div class="pm-card-body">
            <div style="display:grid; grid-template-columns: 240px 1fr; gap:1.5rem; align-items:flex-start;">
              <div>
                <div style="font-size:0.8rem; font-weight:700; color:#475569; margin-bottom:0.5rem;">Preview Gambar Saat
                  Ini:</div>
                @php
                  $featImg = !empty($settings['about_featured_image']) ? asset('storage/' . $settings['about_featured_image']) : asset('images/about-featured-default.jpg');
                @endphp
                <img src="{{ $featImg }}" alt="Featured"
                  style="width:100%; max-height:180px; object-fit:cover; border:2px solid #E2E8F0; border-radius:8px;">
              </div>
              <div>
                <div class="pm-row">
                  <div class="pm-col">
                    <label class="pm-label">Upload & Ganti Foto Featured <small class="text-muted">(disarankan 4:3
                        landscape, otomatis dikonversi WebP)</small></label>
                    <input type="file" name="about_featured_image" class="pm-input" accept="image/*">
                  </div>
                </div>
                <div class="pm-row" style="margin-top:0.75rem;">
                  <div class="pm-col">
                    <label class="pm-label">Teks Floating Badge <small class="text-muted">(badge merah di pojok kanan
                        bawah gambar)</small></label>
                    <input type="text" name="about_floating_badge_text" class="pm-input"
                      value="{{ $settings['about_floating_badge_text'] ?? 'Layanan Trafo Terpercaya Sejak 2013' }}">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- CARD 3: 5 Kartu Counter Statistik & Efek Hover (Image 1 & 3) --}}
        <div class="pm-card mb-4">
          <div class="pm-card-header">
            <h3 class="pm-card-title">5 Kartu Counter Statistik (Sudut Lancip &amp; Hover Image)</h3>
          </div>
          <div class="pm-card-body">
            <div class="pm-row">
              <div class="pm-col">
                <label class="pm-label">Counter 1 — Nilai</label>
                <input type="text" name="about_stat1_val" class="pm-input"
                  value="{{ $settings['about_stat1_val'] ?? '44+' }}">
              </div>
              <div class="pm-col">
                <label class="pm-label">Counter 1 — Label</label>
                <input type="text" name="about_stat1_label" class="pm-input"
                  value="{{ $settings['about_stat1_label'] ?? 'Years Experience' }}">
              </div>
            </div>

            <div class="pm-row">
              <div class="pm-col">
                <label class="pm-label">Counter 2 — Nilai</label>
                <input type="text" name="about_stat2_val" class="pm-input"
                  value="{{ $settings['about_stat2_val'] ?? '500+' }}">
              </div>
              <div class="pm-col">
                <label class="pm-label">Counter 2 — Label</label>
                <input type="text" name="about_stat2_label" class="pm-input"
                  value="{{ $settings['about_stat2_label'] ?? 'Projects Completed' }}">
              </div>
            </div>

            <div class="pm-row">
              <div class="pm-col">
                <label class="pm-label">Counter 3 — Nilai</label>
                <input type="text" name="about_stat3_val" class="pm-input"
                  value="{{ $settings['about_stat3_val'] ?? '173+' }}">
              </div>
              <div class="pm-col">
                <label class="pm-label">Counter 3 — Label</label>
                <input type="text" name="about_stat3_label" class="pm-input"
                  value="{{ $settings['about_stat3_label'] ?? 'Total Clients' }}">
              </div>
            </div>

            <div class="pm-row">
              <div class="pm-col">
                <label class="pm-label">Counter 4 — Nilai</label>
                <input type="text" name="about_stat4_val" class="pm-input"
                  value="{{ $settings['about_stat4_val'] ?? '0' }}">
              </div>
              <div class="pm-col">
                <label class="pm-label">Counter 4 — Label</label>
                <input type="text" name="about_stat4_label" class="pm-input"
                  value="{{ $settings['about_stat4_label'] ?? 'Projects On Going' }}">
              </div>
            </div>

            <div class="pm-row">
              <div class="pm-col">
                <label class="pm-label">Counter 5 — Nilai</label>
                <input type="text" name="about_stat5_val" class="pm-input"
                  value="{{ $settings['about_stat5_val'] ?? '258+' }}">
              </div>
              <div class="pm-col">
                <label class="pm-label">Counter 5 — Label</label>
                <input type="text" name="about_stat5_label" class="pm-input"
                  value="{{ $settings['about_stat5_label'] ?? 'Total Locations' }}">
              </div>
            </div>

            <div class="pm-row">
              <div class="pm-col">
                @if(!empty($settings['about_stats_hover_bg']))
                  <div class="mb-2">
                    <img src="{{ asset('storage/' . $settings['about_stats_hover_bg']) }}" alt="Hover Background"
                      style="max-height:120px;object-fit:cover;border:1px solid #ddd;border-radius:0;">
                    <small class="d-block text-muted">Gambar latar saat hover saat ini</small>
                  </div>
                @endif
                <label class="pm-label">Upload Gambar Background Hover Card <small class="text-muted">(tema konstruksi /
                    industri, otomatis WebP)</small></label>
                <input type="file" name="about_stats_hover_bg" class="pm-input" accept="image/*">
              </div>
            </div>
          </div>
        </div>
        <div class="pm-form-footer">
          <button type="button" onclick="document.getElementById('page-management-form').submit()"
            class="pm-btn pm-btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
              <polyline points="17 21 17 13 7 13 7 21" />
              <polyline points="7 3 7 8 15 8" />
            </svg>
            Simpan About Section
          </button>
        </div>
      </div>

      <div id="sub-sect-product" class="sub-tab-content"
        style="{{ ($activeTab ?? '') === 'sect-product' ? '' : 'display:none;' }}">

        {{-- ═ SECTION VISIBILITY TOGGLE ═ --}}
        @php $productShow = ($settings['section_show_product'] ?? '1') === '1'; @endphp
        <div class="pm-section-toggle-bar {{ $productShow ? '' : 'is-hidden' }}" id="toggle-bar-product">
          <div class="pm-toggle-label">
            Tampilkan Section Layanan di Halaman Utama
            <span>Jika dimatikan, section layanan tidak akan muncul di website.</span>
          </div>
          <label class="pm-toggle-switch">
            <input type="hidden" name="section_show_product" value="0">
            <input type="checkbox" name="section_show_product" value="1" {{ $productShow ? 'checked' : '' }}
              onchange="updateToggleBar('toggle-bar-product','status-product',this.checked)">
            <span class="pm-toggle-track"><span class="pm-toggle-thumb"></span></span>
          </label>
          <span class="pm-toggle-status {{ $productShow ? 'on' : 'off' }}"
            id="status-product">{{ $productShow ? 'TAMPIL' : 'HIDDEN' }}</span>
        </div>

        <div class="pm-card">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
              <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <div class="pm-card-title">Kustomisasi Section Layanan</div>
          </div>

          @include('admin.page_management.partials.product_settings')

          <div
            style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
            <div>
              <label class="pm-label">Background Section (Warna)</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_product_bg'] ?? '#0F172A' }}"
                  onchange="document.getElementById('c_prod_bg').value=this.value">
                <input type="text" name="page_home_product_bg" id="c_prod_bg" class="pm-input"
                  value="{{ $settings['page_home_product_bg'] ?? '#0F172A' }}">
              </div>
              <div class="pm-help">Warna background section layanan.</div>
            </div>
            <div style="grid-column: span 2;">
              <label class="pm-label">Background Section — Upload Gambar (Auto WebP)</label>
              @if(!empty($settings['page_home_product_bg_image']))
                <div style="display:flex; align-items:center; gap:1rem; margin-bottom:0.75rem;">
                  <div
                    style="width:120px; height:70px; border-radius:8px; overflow:hidden; border:1px solid #E2E8F0; flex-shrink:0;">
                    <img src="{{ asset('storage/' . $settings['page_home_product_bg_image']) }}"
                      style="width:100%;height:100%;object-fit:cover;">
                  </div>
                  <div>
                    <span style="font-size:.75rem; color:#10B981; font-weight:700;">&#10003; Gambar aktif</span>
                    <div class="pm-help" style="margin-top:4px;">Upload baru untuk mengganti gambar saat ini.</div>
                  </div>
                </div>
              @endif
              <input type="file" name="page_home_product_bg_image" class="pm-input" accept="image/*">
              <div class="pm-help">Gambar akan ditampilkan sebagai background section. Otomatis dikonversi ke WebP. Warna
                di atas tetap aktif sebagai overlay.</div>
            </div>
            <div>
              <label class="pm-label">Opacity Gambar Background (0.0 – 1.0)</label>
              <input type="number" name="page_home_product_bg_opacity" class="pm-input" min="0" max="1" step="0.05"
                value="{{ $settings['page_home_product_bg_opacity'] ?? '0.25' }}" placeholder="0.25">
              <div class="pm-help">Misal: 0.15 = gambar samar, 0.5 = setengah transparan, 1.0 = penuh. Default 0.25.</div>
            </div>
            <div>
              <label class="pm-label">Background Card Layanan</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_product_card_bg'] ?? '#1E293B' }}"
                  onchange="document.getElementById('c_prod_card_bg').value=this.value">
                <input type="text" name="page_home_product_card_bg" id="c_prod_card_bg" class="pm-input"
                  value="{{ $settings['page_home_product_card_bg'] ?? '#1E293B' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Judul / Title</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_product_title_color'] ?? '#FFFFFF' }}"
                  onchange="document.getElementById('c_prod_title').value=this.value">
                <input type="text" name="page_home_product_title_color" id="c_prod_title" class="pm-input"
                  value="{{ $settings['page_home_product_title_color'] ?? '#FFFFFF' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Teks Deskripsi</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_product_desc_color'] ?? '#94A3B8' }}"
                  onchange="document.getElementById('c_prod_desc').value=this.value">
                <input type="text" name="page_home_product_desc_color" id="c_prod_desc" class="pm-input"
                  value="{{ $settings['page_home_product_desc_color'] ?? '#94A3B8' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Teks Note Kecil</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_product_note_color'] ?? '#64748B' }}"
                  onchange="document.getElementById('c_prod_note').value=this.value">
                <input type="text" name="page_home_product_note_color" id="c_prod_note" class="pm-input"
                  value="{{ $settings['page_home_product_note_color'] ?? '#64748B' }}">
              </div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
            <div>
              <label class="pm-label">Judul Section Layanan</label>
              <input type="text" name="product_section_title" class="pm-input"
                value="{{ $settings['product_section_title'] ?? 'Layanan Kami' }}">
            </div>
            <div>
              <label class="pm-label">Catatan Kecil Kanan</label>
              <input type="text" name="product_section_note" class="pm-input"
                value="{{ $settings['product_section_note'] ?? 'Tersedia berbagai varian dan spesifikasi' }}">
            </div>
            <div style="grid-column: span 2;">
              <label class="pm-label">Deskripsi / Subtitle Section Layanan</label>
              <textarea name="product_section_desc" class="pm-input"
                rows="2">{{ $settings['product_section_desc'] ?? 'Solusi komprehensif pemeliharaan transformator, filtrasi minyak trafo, dan pengadaan perlengkapan trafo industri.' }}</textarea>
            </div>
          </div>

          {{-- Single CTA Button Settings --}}
          <div style="background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px; padding:1rem; margin-top:1rem;">
            <div style="font-size:.8rem; font-weight:700; color:#0F172A; margin-bottom:.85rem;">&#128279; Tombol CTA
              Section Layanan</div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
              <div>
                <label class="pm-label">Teks Tombol</label>
                <input type="text" name="product_cta1_text" class="pm-input"
                  value="{{ $settings['product_cta1_text'] ?? 'Lihat Semua Layanan' }}">
              </div>
              <div>
                <label class="pm-label">URL Tujuan Tombol</label>
                <input type="text" name="product_cta1_url" class="pm-input"
                  value="{{ $settings['product_cta1_url'] ?? '' }}" placeholder="/product atau URL lengkap">
                <div class="pm-help">Kosongkan = otomatis ke halaman layanan.</div>
              </div>
              <div>
                <label class="pm-label">Warna Teks Tombol</label>
                <div class="pm-color-picker-wrap">
                  <input type="color" value="{{ $settings['page_home_product_btn_text'] ?? '#ffffff' }}"
                    onchange="document.getElementById('c_btn_text').value=this.value">
                  <input type="text" name="page_home_product_btn_text" id="c_btn_text" class="pm-input"
                    value="{{ $settings['page_home_product_btn_text'] ?? '#ffffff' }}">
                </div>
              </div>
              <div>
                <label class="pm-label">Warna Background Tombol</label>
                <div class="pm-color-picker-wrap">
                  <input type="color" value="{{ $settings['page_home_product_btn_bg'] ?? 'rgba(255,255,255,0.15)' }}"
                    onchange="document.getElementById('c_btn_bg').value=this.value">
                  <input type="text" name="page_home_product_btn_bg" id="c_btn_bg" class="pm-input"
                    value="{{ $settings['page_home_product_btn_bg'] ?? '' }}" placeholder="default: transparan putih">
                </div>
              </div>
              <div style="grid-column:span 2;">
                <label class="pm-label">Warna Border Tombol</label>
                <div class="pm-color-picker-wrap">
                  <input type="color" value="{{ $settings['page_home_product_btn_border'] ?? 'rgba(255,255,255,0.45)' }}"
                    onchange="document.getElementById('c_btn_border').value=this.value">
                  <input type="text" name="page_home_product_btn_border" id="c_btn_border" class="pm-input"
                    value="{{ $settings['page_home_product_btn_border'] ?? '' }}" placeholder="default: putih 45%">
                </div>
                <div class="pm-help">Saat hover: tombol berubah jadi warna teks sebagai background dan background jadi
                  warna teks.</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- SUB TAB: SECT GALLERY --}}
      <div id="sub-sect-gallery" class="sub-tab-content"
        style="{{ ($activeTab ?? '') === 'sect-gallery' ? '' : 'display:none;' }}">

        {{-- ═ SECTION VISIBILITY TOGGLE ═ --}}
        @php $galleryShow = ($settings['section_show_gallery'] ?? '1') === '1'; @endphp
        <div class="pm-section-toggle-bar {{ $galleryShow ? '' : 'is-hidden' }}" id="toggle-bar-gallery">
          <div class="pm-toggle-label">
            Tampilkan Section Galeri di Halaman Utama
            <span>Jika dimatikan, section galeri foto tidak akan muncul di halaman utama.</span>
          </div>
          <label class="pm-toggle-switch">
            <input type="hidden" name="section_show_gallery" value="0">
            <input type="checkbox" name="section_show_gallery" value="1" {{ $galleryShow ? 'checked' : '' }}
              onchange="updateToggleBar('toggle-bar-gallery','status-gallery',this.checked)">
            <span class="pm-toggle-track"><span class="pm-toggle-thumb"></span></span>
          </label>
          <span class="pm-toggle-status {{ $galleryShow ? 'on' : 'off' }}"
            id="status-gallery">{{ $galleryShow ? 'TAMPIL' : 'HIDDEN' }}</span>
        </div>

        <div class="pm-card">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <div class="pm-card-title">Kustomisasi Section & Halaman Galeri</div>
          </div>

          {{-- Info & Link Pengelolaan Foto Galeri --}}
          <div
            style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:12px; padding:1.1rem 1.25rem; margin-bottom:1.5rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:0.75rem;">
              <div
                style="width:38px; height:38px; border-radius:10px; background:#2563EB; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
              <div>
                <div style="font-size:0.9rem; font-weight:700; color:#1E3A8A;">Pengelolaan Foto & Proyek Galeri</div>
                <div style="font-size:0.8125rem; color:#1E40AF;">Tambah, edit, dan hapus foto/proyek galeri dikelola
                  melalui halaman CRUD Galeri. Di sini Anda dapat mengkustomisasi warna, judul, hover overlay, dan button
                  filter.</div>
              </div>
            </div>
            <a href="{{ route('admin.gallery.index') }}" target="_blank"
              style="display:inline-flex; align-items:center; gap:0.5rem; background:#2563EB; color:#ffffff; font-weight:600; font-size:0.85rem; padding:0.6rem 1.2rem; border-radius:10px; text-decoration:none; white-space:nowrap; box-shadow:0 2px 6px rgba(37,99,235,0.25);">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 4v16m8-8H4" />
              </svg>
              Kelola Foto & Proyek Galeri
            </a>
          </div>

          <div
            style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
            <div>
              <label class="pm-label">Background Section Homepage</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_gallery_bg'] ?? '#FFFFFF' }}"
                  onchange="document.getElementById('c_gal_bg').value=this.value">
                <input type="text" name="page_home_gallery_bg" id="c_gal_bg" class="pm-input"
                  value="{{ $settings['page_home_gallery_bg'] ?? '#FFFFFF' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Shadow Overlay Hover (Biru/Custom)</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_gallery_hover_overlay'] ?? '#0EA5E9' }}"
                  onchange="document.getElementById('c_gal_hov').value=this.value">
                <input type="text" name="page_gallery_hover_overlay" id="c_gal_hov" class="pm-input"
                  value="{{ $settings['page_gallery_hover_overlay'] ?? '#0EA5E9' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Button Filter (Custom)</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_gallery_active_badge_bg'] ?? '#334155' }}"
                  onchange="document.getElementById('c_gal_badge_bg').value=this.value">
                <input type="text" name="page_gallery_active_badge_bg" id="c_gal_badge_bg" class="pm-input"
                  value="{{ $settings['page_gallery_active_badge_bg'] ?? '#334155' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Teks Button Filter Aktif</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_gallery_active_badge_text'] ?? '#FFFFFF' }}"
                  onchange="document.getElementById('c_gal_badge_txt').value=this.value">
                <input type="text" name="page_gallery_active_badge_text" id="c_gal_badge_txt" class="pm-input"
                  value="{{ $settings['page_gallery_active_badge_text'] ?? '#FFFFFF' }}">
              </div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns:1fr 2fr; gap:1.25rem;">
            <div>
              <label class="pm-label">Badge Label Atas</label>
              <input type="text" name="gallery_section_label" class="pm-input"
                value="{{ $settings['gallery_section_label'] ?? 'GALERI' }}">
            </div>
            <div>
              <label class="pm-label">Judul Section / Halaman Galeri</label>
              <input type="text" name="gallery_section_title" class="pm-input"
                value="{{ $settings['gallery_section_title'] ?? 'Bukti Nyata di Lapangan' }}">
            </div>
            <div style="grid-column: span 2;">
              <label class="pm-label">Deskripsi / Subtitle Section Galeri</label>
              <textarea name="gallery_section_desc" class="pm-input"
                rows="2">{{ $settings['gallery_section_desc'] ?? 'Dokumentasi proyek pengerjaan konstruksi gardu induk, komisioning GIS/AIS, dan maintenance transformator oleh PT. Mardika Sarana Engineering di seluruh Indonesia.' }}</textarea>
            </div>
          </div>
        </div>
      </div>

      {{-- SUB TAB 4: SECT VALUE --}}
      <div id="sub-sect-value" class="sub-tab-content"
        style="{{ ($activeTab ?? '') === 'sect-value' ? '' : 'display:none;' }}">

        {{-- ═ SECTION VISIBILITY TOGGLE ═ --}}
        @php $valueShow = ($settings['section_show_value'] ?? '1') === '1'; @endphp
        <div class="pm-section-toggle-bar {{ $valueShow ? '' : 'is-hidden' }}" id="toggle-bar-value">
          <div class="pm-toggle-label">
            Tampilkan Section Value & Keunggulan di Halaman Utama
            <span>Jika dimatikan, section nilai unggulan tidak akan muncul di website.</span>
          </div>
          <label class="pm-toggle-switch">
            <input type="hidden" name="section_show_value" value="0">
            <input type="checkbox" name="section_show_value" value="1" {{ $valueShow ? 'checked' : '' }}
              onchange="updateToggleBar('toggle-bar-value','status-value',this.checked)">
            <span class="pm-toggle-track"><span class="pm-toggle-thumb"></span></span>
          </label>
          <span class="pm-toggle-status {{ $valueShow ? 'on' : 'off' }}"
            id="status-value">{{ $valueShow ? 'TAMPIL' : 'HIDDEN' }}</span>
        </div>
        <div class="pm-card">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
            </svg>
            <div class="pm-card-title">Kustomisasi Section Keunggulan (Value)</div>
          </div>

          <div
            style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
            <div>
              <label class="pm-label">Background Section</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_value_bg'] ?? '#FFFFFF' }}"
                  onchange="document.getElementById('c_val_bg').value=this.value">
                <input type="text" name="page_home_value_bg" id="c_val_bg" class="pm-input"
                  value="{{ $settings['page_home_value_bg'] ?? '#FFFFFF' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Card Item Default</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_value_card_bg'] ?? '#F8FAFC' }}"
                  onchange="document.getElementById('c_val_card_bg').value=this.value">
                <input type="text" name="page_home_value_card_bg" id="c_val_card_bg" class="pm-input"
                  value="{{ $settings['page_home_value_card_bg'] ?? '#F8FAFC' }}">
              </div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns:1fr 2fr; gap:1.25rem; margin-bottom:1.5rem;">
            <div>
              <label class="pm-label">Badge Label Atas</label>
              <input type="text" name="value_section_label" class="pm-input"
                value="{{ $settings['value_section_label'] ?? 'KEUNGGULAN' }}">
            </div>
            <div>
              <label class="pm-label">Judul Section Keunggulan</label>
              <input type="text" name="value_section_title" class="pm-input"
                value="{{ $settings['value_section_title'] ?? 'Mengapa Pilih PT. Mardika Sarana Engineering?' }}">
            </div>
            <div style="grid-column: span 2;">
              <label class="pm-label">Deskripsi Section Keunggulan</label>
              <textarea name="value_section_desc" class="pm-input"
                rows="2">{{ $settings['value_section_desc'] ?? 'Layanan konstruksi kelistrikan dan pemeliharaan transformator berkualitas tinggi untuk industri besar, utilitas, dan infrastruktur di seluruh Indonesia.' }}</textarea>
            </div>
          </div>

          <hr style="border:0; border-top:1px solid #E2E8F0; margin: 2rem 0;">

          <h3 style="font-size:1.1rem; font-weight:700; color:#1E293B; margin-bottom:1.25rem;">
            Pengaturan 7 Card Keunggulan (Lengkap: Teks, Font Color, Bg Color, Icon Preset / Custom Upload)
          </h3>

          @php
            $cardDefs = [
              1 => ['num' => '#1', 'title' => 'Berpengalaman Sejak 1982', 'desc' => 'Lebih dari 40 tahun melayani konstruksi kelistrikan dan maintenance transformator untuk industri besar Indonesia.', 'bg' => '#0F172A', 'num_color' => '#ffffff', 'title_color' => '#ffffff', 'desc_color' => 'rgba(255,255,255,0.75)', 'icon_key' => 'shield', 'icon_bg' => '#0F172A', 'icon_color' => '#ffffff', 'span' => '1'],
              2 => ['num' => '', 'title' => 'Bersertifikat ISO', 'desc' => 'Proses kerja berstandar ISO dengan SOP keselamatan K3 kelistrikan yang ketat pada setiap proyek lapangan.', 'bg' => '#F1F5F9', 'num_color' => '#0F172A', 'title_color' => '#0F172A', 'desc_color' => '#64748B', 'icon_key' => 'check', 'icon_bg' => '#F1F5F9', 'icon_color' => '#0F172A', 'span' => '1'],
              3 => ['num' => '', 'title' => 'Teknisi Berpengalaman', 'desc' => 'Tim engineer dan teknisi tersertifikasi dengan keahlian di bidang tegangan tinggi, GIS, AIS, dan trafo daya.', 'bg' => '#F1F5F9', 'num_color' => '#0F172A', 'title_color' => '#0F172A', 'desc_color' => '#64748B', 'icon_key' => 'award', 'icon_bg' => '#F1F5F9', 'icon_color' => '#0F172A', 'span' => '1'],
              4 => ['num' => '300+', 'title' => 'Klien Industri Nasional', 'desc' => 'Dipercaya PT. PLN, Pertamina, Krakatau Steel, Pelindo, dan ratusan klien industri utilitas di seluruh Indonesia.', 'bg' => '#0F172A', 'num_color' => '#ffffff', 'title_color' => 'rgba(255,255,255,0.9)', 'desc_color' => 'rgba(255,255,255,0.75)', 'icon_key' => 'users', 'icon_bg' => 'rgba(255,255,255,0.2)', 'icon_color' => '#ffffff', 'span' => '1'],
              5 => ['num' => '', 'title' => 'Layanan Komprehensif', 'desc' => 'Dari filtrasi minyak trafo online, pengujian laboratorium, hingga konstruksi gardu induk GIS/AIS skala besar.', 'bg' => '#F1F5F9', 'num_color' => '#334155', 'title_color' => '#0F172A', 'desc_color' => '#64748B', 'icon_key' => 'tag', 'icon_bg' => '#F1F5F9', 'icon_color' => '#0F172A', 'span' => '1'],
              6 => ['num' => '', 'title' => 'Konsultasi Teknis Gratis', 'desc' => 'Tim engineer kami siap mendampingi survei lapangan, analisis kondisi trafo, dan estimasi biaya pemeliharaan.', 'bg' => '#F1F5F9', 'num_color' => '#0F172A', 'title_color' => '#0F172A', 'desc_color' => '#64748B', 'icon_key' => 'chat', 'icon_bg' => '#F1F5F9', 'icon_color' => '#0F172A', 'span' => '1'],
              7 => ['num' => '', 'title' => 'Respon & Mobilisasi Cepat', 'desc' => 'Siap mobilisasi teknisi ke seluruh wilayah Indonesia dalam waktu singkat untuk penanganan darurat transformator.', 'bg' => '#F1F5F9', 'num_color' => '#0F172A', 'title_color' => '#0F172A', 'desc_color' => '#64748B', 'icon_key' => 'star', 'icon_bg' => '#F1F5F9', 'icon_color' => '#0F172A', 'span' => '2'],
            ];
            $iconOptions = [
              'shield' => 'Shield (Perisai)',
              'check' => 'Checkmark (Centang)',
              'clock' => 'Clock (Jam)',
              'users' => 'Users (Grup/Orang)',
              'tag' => 'Tag (Harga/Label)',
              'chat' => 'Chat (Pesan/Diskusi)',
              'star' => 'Star (Bintang)',
              'truck' => 'Truck (Pengiriman)',
              'globe' => 'Globe (Dunia/Jangkauan)',
              'award' => 'Award (Penghargaan/Resmi)',
              'box' => 'Box (Produk/Kemasan)',
              'heart' => 'Heart (Cinta/Kualitas)',
              'zap' => 'Zap (Kilat/Cepat)',
              'building' => 'Building (Gedung/Pabrik)',
              'leaf' => 'Leaf (Ramah/Eco)',
              'diamond' => 'Diamond (Mewah/Premium)'
            ];
          @endphp

          @for ($i = 1; $i <= 7; $i++)
            @php $def = $cardDefs[$i]; @endphp
            <div
              style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:14px; padding:1.25rem; margin-bottom:1.25rem;">
              <div
                style="font-weight:700; color:#0F172A; margin-bottom:1rem; display:flex; align-items:center; justify-content:space-between;">
                <span>Card {{ $i }} @if($i == 1)(Hitam / Utama)@elseif($i == 4)(Merah / HORECA)@elseif($i == 7)(Lebar 2
                Kolom)@endif</span>
                <span style="font-size:0.75rem; color:#64748B; font-weight:normal;">Key: value_card_{{ $i }}</span>
              </div>

              <div style="display:grid; grid-template-columns: 1fr 2fr 1fr; gap:1rem; margin-bottom:1rem;">
                <div>
                  <label class="pm-label">Stat / Angka (#1 / HORECA)</label>
                  <input type="text" name="value_card_{{ $i }}_num" class="pm-input"
                    value="{{ $settings["value_card_{$i}_num"] ?? $def['num'] }}" placeholder="Contoh: #1 atau HORECA">
                </div>
                <div>
                  <label class="pm-label">Judul Card</label>
                  <input type="text" name="value_card_{{ $i }}_title" class="pm-input"
                    value="{{ $settings["value_card_{$i}_title"] ?? $def['title'] }}">
                </div>
                <div>
                  <label class="pm-label">Lebar Grid Span</label>
                  <select name="value_card_{{ $i }}_span" class="pm-input">
                    <option value="1" {{ ($settings["value_card_{$i}_span"] ?? $def['span']) == '1' ? 'selected' : '' }}>1
                      Kolom</option>
                    <option value="2" {{ ($settings["value_card_{$i}_span"] ?? $def['span']) == '2' ? 'selected' : '' }}>2
                      Kolom (Wide)</option>
                  </select>
                </div>
              </div>

              <div style="margin-bottom:1rem;">
                <label class="pm-label">Deskripsi Card</label>
                <textarea name="value_card_{{ $i }}_desc" class="pm-input"
                  rows="2">{{ $settings["value_card_{$i}_desc"] ?? $def['desc'] }}</textarea>
              </div>

              <div
                style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:1rem; margin-bottom:1rem;">
                <div>
                  <label class="pm-label">Background Card</label>
                  <div class="pm-color-picker-wrap">
                    <input type="color" value="{{ $settings["value_card_{$i}_bg"] ?? $def['bg'] }}"
                      onchange="document.getElementById('c_card_{{ $i }}_bg').value=this.value">
                    <input type="text" name="value_card_{{ $i }}_bg" id="c_card_{{ $i }}_bg" class="pm-input"
                      value="{{ $settings["value_card_{$i}_bg"] ?? $def['bg'] }}">
                  </div>
                </div>
                <div>
                  <label class="pm-label">Warna Stat/Angka</label>
                  <div class="pm-color-picker-wrap">
                    <input type="color"
                      value="{{ str_contains($settings["value_card_{$i}_num_color"] ?? $def['num_color'], '#') ? ($settings["value_card_{$i}_num_color"] ?? $def['num_color']) : '#0F172A' }}"
                      onchange="document.getElementById('c_card_{{ $i }}_num_color').value=this.value">
                    <input type="text" name="value_card_{{ $i }}_num_color" id="c_card_{{ $i }}_num_color" class="pm-input"
                      value="{{ $settings["value_card_{$i}_num_color"] ?? $def['num_color'] }}">
                  </div>
                </div>
                <div>
                  <label class="pm-label">Warna Judul</label>
                  <div class="pm-color-picker-wrap">
                    <input type="color"
                      value="{{ str_contains($settings["value_card_{$i}_title_color"] ?? $def['title_color'], '#') ? ($settings["value_card_{$i}_title_color"] ?? $def['title_color']) : '#0F172A' }}"
                      onchange="document.getElementById('c_card_{{ $i }}_title_color').value=this.value">
                    <input type="text" name="value_card_{{ $i }}_title_color" id="c_card_{{ $i }}_title_color"
                      class="pm-input" value="{{ $settings["value_card_{$i}_title_color"] ?? $def['title_color'] }}">
                  </div>
                </div>
                <div>
                  <label class="pm-label">Warna Deskripsi</label>
                  <div class="pm-color-picker-wrap">
                    <input type="color"
                      value="{{ str_contains($settings["value_card_{$i}_desc_color"] ?? $def['desc_color'], '#') ? ($settings["value_card_{$i}_desc_color"] ?? $def['desc_color']) : '#64748B' }}"
                      onchange="document.getElementById('c_card_{{ $i }}_desc_color').value=this.value">
                    <input type="text" name="value_card_{{ $i }}_desc_color" id="c_card_{{ $i }}_desc_color"
                      class="pm-input" value="{{ $settings["value_card_{$i}_desc_color"] ?? $def['desc_color'] }}">
                  </div>
                </div>
              </div>

              <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:1rem;">
                <div>
                  <label class="pm-label">Pilih Icon Preset (16 Opsi)</label>
                  <select name="value_card_{{ $i }}_icon_key" class="pm-input">
                    @foreach($iconOptions as $key => $name)
                      <option value="{{ $key }}" {{ ($settings["value_card_{$i}_icon_key"] ?? $def['icon_key']) === $key ? 'selected' : '' }}>
                        {{ $name }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div>
                  <label class="pm-label">Atau Upload Icon (Auto WebP)</label>
                  <input type="file" name="value_card_{{ $i }}_icon_img" class="pm-input" accept="image/*">
                  @if(!empty($settings["value_card_{$i}_icon_img"]))
                    <div style="font-size:0.75rem; color:#10B981; margin-top:4px;">Icon Custom Terpasang</div>
                  @endif
                </div>
                <div>
                  <label class="pm-label">Warna Background Icon</label>
                  <div class="pm-color-picker-wrap">
                    <input type="color"
                      value="{{ str_contains($settings["value_card_{$i}_icon_bg"] ?? $def['icon_bg'], '#') ? ($settings["value_card_{$i}_icon_bg"] ?? $def['icon_bg']) : '#0F172A' }}"
                      onchange="document.getElementById('c_card_{{ $i }}_icon_bg').value=this.value">
                    <input type="text" name="value_card_{{ $i }}_icon_bg" id="c_card_{{ $i }}_icon_bg" class="pm-input"
                      value="{{ $settings["value_card_{$i}_icon_bg"] ?? $def['icon_bg'] }}">
                  </div>
                </div>
                <div>
                  <label class="pm-label">Warna Fill / Line Icon</label>
                  <div class="pm-color-picker-wrap">
                    <input type="color"
                      value="{{ str_contains($settings["value_card_{$i}_icon_color"] ?? $def['icon_color'], '#') ? ($settings["value_card_{$i}_icon_color"] ?? $def['icon_color']) : '#ffffff' }}"
                      onchange="document.getElementById('c_card_{{ $i }}_icon_color').value=this.value">
                    <input type="text" name="value_card_{{ $i }}_icon_color" id="c_card_{{ $i }}_icon_color"
                      class="pm-input" value="{{ $settings["value_card_{$i}_icon_color"] ?? $def['icon_color'] }}">
                  </div>
                </div>
              </div>
            </div>
          @endfor

        </div>
      </div>

      {{-- SUB TAB 5: SECT APLIKASI --}}
      <div id="sub-sect-aplikasi" class="sub-tab-content"
        style="{{ ($activeTab ?? '') === 'sect-aplikasi' ? '' : 'display:none;' }}">

        {{-- ═ SECTION VISIBILITY TOGGLE ═ --}}
        @php $aplikasiShow = ($settings['section_show_aplikasi'] ?? '1') === '1'; @endphp
        <div class="pm-section-toggle-bar {{ $aplikasiShow ? '' : 'is-hidden' }}" id="toggle-bar-aplikasi">
          <div class="pm-toggle-label">
            Tampilkan Section Aplikasi & Use Case di Halaman Utama
            <span>Jika dimatikan, section aplikasi tidak akan muncul di website.</span>
          </div>
          <label class="pm-toggle-switch">
            <input type="hidden" name="section_show_aplikasi" value="0">
            <input type="checkbox" name="section_show_aplikasi" value="1" {{ $aplikasiShow ? 'checked' : '' }}
              onchange="updateToggleBar('toggle-bar-aplikasi','status-aplikasi',this.checked)">
            <span class="pm-toggle-track"><span class="pm-toggle-thumb"></span></span>
          </label>
          <span class="pm-toggle-status {{ $aplikasiShow ? 'on' : 'off' }}"
            id="status-aplikasi">{{ $aplikasiShow ? 'TAMPIL' : 'HIDDEN' }}</span>
        </div>
        <div class="pm-card">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            <div class="pm-card-title">Kustomisasi Section Aplikasi & Use Case</div>
          </div>

          <div
            style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
            <div>
              <label class="pm-label">Background Section</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_aplikasi_bg'] ?? '#0A1930' }}"
                  onchange="document.getElementById('c_apk_bg').value=this.value">
                <input type="text" name="page_home_aplikasi_bg" id="c_apk_bg" class="pm-input"
                  value="{{ $settings['page_home_aplikasi_bg'] ?? '#0A1930' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Background Card</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_aplikasi_card_bg'] ?? '#1E293B' }}"
                  onchange="document.getElementById('c_apk_card_bg').value=this.value">
                <input type="text" name="page_home_aplikasi_card_bg" id="c_apk_card_bg" class="pm-input"
                  value="{{ $settings['page_home_aplikasi_card_bg'] ?? '#1E293B' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Teks Card</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_aplikasi_card_text'] ?? '#FFFFFF' }}"
                  onchange="document.getElementById('c_apk_card_text').value=this.value">
                <input type="text" name="page_home_aplikasi_card_text" id="c_apk_card_text" class="pm-input"
                  value="{{ $settings['page_home_aplikasi_card_text'] ?? '#FFFFFF' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Badge Label</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_aplikasi_label_color'] ?? '#E2E8F0' }}"
                  onchange="document.getElementById('c_apk_label').value=this.value">
                <input type="text" name="page_home_aplikasi_label_color" id="c_apk_label" class="pm-input"
                  value="{{ $settings['page_home_aplikasi_label_color'] ?? '#E2E8F0' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Judul Section</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_aplikasi_title_color'] ?? '#FFFFFF' }}"
                  onchange="document.getElementById('c_apk_title').value=this.value">
                <input type="text" name="page_home_aplikasi_title_color" id="c_apk_title" class="pm-input"
                  value="{{ $settings['page_home_aplikasi_title_color'] ?? '#FFFFFF' }}">
              </div>
            </div>
            <div>
              <label class="pm-label">Warna Deskripsi Section</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ $settings['page_home_aplikasi_desc_color'] ?? '#E2E8F0' }}"
                  onchange="document.getElementById('c_apk_desc').value=this.value">
                <input type="text" name="page_home_aplikasi_desc_color" id="c_apk_desc" class="pm-input"
                  value="{{ $settings['page_home_aplikasi_desc_color'] ?? '#E2E8F0' }}">
              </div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns:1fr 2fr; gap:1.25rem; margin-bottom:1.5rem;">
            <div>
              <label class="pm-label">Badge Label Atas</label>
              <input type="text" name="aplikasi_section_label" class="pm-input"
                value="{{ $settings['aplikasi_section_label'] ?? 'APLIKASI' }}">
            </div>
            <div>
              <label class="pm-label">Judul Section Aplikasi</label>
              <input type="text" name="aplikasi_section_title" class="pm-input"
                value="{{ $settings['aplikasi_section_title'] ?? 'Cocok untuk Berbagai Industri' }}">
            </div>
            <div style="grid-column: span 2;">
              <label class="pm-label">Deskripsi Section Aplikasi</label>
              <textarea name="aplikasi_section_desc" class="pm-input"
                rows="2">{{ $settings['aplikasi_section_desc'] ?? 'PT. Mardika Sarana Engineering menyediakan layanan konstruksi kelistrikan, pemeliharaan transformator, filtrasi minyak trafo, dan testing commissioning yang dirancang untuk berbagai sektor industri dan utilitas.' }}</textarea>
            </div>
          </div>

          {{-- 4 Image Uploads for Applications --}}
          <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:1.25rem;">
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1.25rem; border-radius:14px;">
              <label class="pm-label">1. Gambar Card 1 (Hotel, Resort & Villa)</label>
              @if(!empty($settings['app_img_restoran']))
                <img src="{{ asset('storage/' . $settings['app_img_restoran']) }}"
                  style="width:100px; height:60px; object-fit:cover; border-radius:8px; margin-bottom:.5rem;">
              @endif
              <input type="file" name="app_img_restoran" class="pm-input" accept="image/*">
            </div>
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1.25rem; border-radius:14px;">
              <label class="pm-label">2. Gambar Card 2 (Restoran, Kafe & Bistro)</label>
              @if(!empty($settings['app_img_pabrik']))
                <img src="{{ asset('storage/' . $settings['app_img_pabrik']) }}"
                  style="width:100px; height:60px; object-fit:cover; border-radius:8px; margin-bottom:.5rem;">
              @endif
              <input type="file" name="app_img_pabrik" class="pm-input" accept="image/*">
            </div>
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1.25rem; border-radius:14px;">
              <label class="pm-label">3. Gambar Card 3 (Catering & Event Organizers)</label>
              @if(!empty($settings['app_img_gor']))
                <img src="{{ asset('storage/' . $settings['app_img_gor']) }}"
                  style="width:100px; height:60px; object-fit:cover; border-radius:8px; margin-bottom:.5rem;">
              @endif
              <input type="file" name="app_img_gor" class="pm-input" accept="image/*">
            </div>
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1.25rem; border-radius:14px;">
              <label class="pm-label">4. Gambar Card 4 (Grosir & Toko Piranti Dapur)</label>
              @if(!empty($settings['app_img_dapur']))
                <img src="{{ asset('storage/' . $settings['app_img_dapur']) }}"
                  style="width:100px; height:60px; object-fit:cover; border-radius:8px; margin-bottom:.5rem;">
              @endif
              <input type="file" name="app_img_dapur" class="pm-input" accept="image/*">
            </div>
          </div>
        </div>
      </div>

      {{-- SUB TAB 6: SECT KOTA (COVERAGE & JANGKAUAN) --}}
      <div id="sub-sect-kota" class="sub-tab-content"
        style="{{ ($activeTab ?? '') === 'sect-kota' ? '' : 'display:none;' }}">

        {{-- ═ SECTION VISIBILITY TOGGLE ═ --}}
        @php $kotaShow = ($settings['section_show_kota'] ?? '1') === '1'; @endphp
        <div class="pm-section-toggle-bar {{ $kotaShow ? '' : 'is-hidden' }}" id="toggle-bar-kota">
          <div class="pm-toggle-label">
            Tampilkan Section Coverage Kota di Halaman Utama
            <span>Jika dimatikan, section jangkauan/peta kota tidak akan muncul di website.</span>
          </div>
          <label class="pm-toggle-switch">
            <input type="hidden" name="section_show_kota" value="0">
            <input type="checkbox" name="section_show_kota" value="1" {{ $kotaShow ? 'checked' : '' }}
              onchange="updateToggleBar('toggle-bar-kota','status-kota',this.checked)">
            <span class="pm-toggle-track"><span class="pm-toggle-thumb"></span></span>
          </label>
          <span class="pm-toggle-status {{ $kotaShow ? 'on' : 'off' }}"
            id="status-kota">{{ $kotaShow ? 'TAMPIL' : 'HIDDEN' }}</span>
        </div>

        {{-- CARD 1: Tampilan & Skema Warna Section --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <div>
              <div class="pm-card-title">1. Tampilan & Skema Warna Section (Background & Icon)</div>
              <div class="pm-help">Atur tipe background, gradasi warna, warna judul, warna deskripsi, dan warna icon stat.
              </div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem;">
            <div>
              <label class="pm-label">Tipe Background Section</label>
              <select name="kota_bg_type" id="kota_bg_type" class="pm-input" onchange="toggleGradBuilder('kota')">
                <option value="solid" {{ ($settings['kota_bg_type'] ?? 'solid') === 'solid' ? 'selected' : '' }}>Warna Solid
                  Single</option>
                <option value="gradient" {{ ($settings['kota_bg_type'] ?? 'solid') === 'gradient' ? 'selected' : '' }}>
                  Gradasi CSS (Gradient Interaktif)</option>
              </select>
            </div>

            <div id="kota_solid_wrap"
              style="{{ ($settings['kota_bg_type'] ?? 'solid') === 'gradient' ? 'display:none;' : '' }}">
              <label class="pm-label">Warna Background Solid</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ strtok($settings['page_home_kota_bg'] ?? '#0F172A', ' ') }}"
                  onchange="document.getElementById('c_kota_bg').value=this.value">
                <input type="text" name="page_home_kota_bg" id="c_kota_bg" class="pm-input"
                  value="{{ $settings['page_home_kota_bg'] ?? '#0F172A' }}">
              </div>
            </div>

            <div id="kota_grad_wrap"
              style="grid-column: 1 / -1; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 1.25rem; {{ ($settings['kota_bg_type'] ?? 'solid') === 'gradient' ? '' : 'display:none;' }}">
              <div
                style="font-weight: 700; font-size: 0.9rem; color: #0F172A; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <svg width="18" height="18" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
                  <path
                    d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                </svg>
                Builder Gradasi Interaktif (Jangkauan Kota)
              </div>

              <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                <div>
                  <label class="pm-label" style="font-size: 0.8rem;">Warna Gradasi 1 (Awal)</label>
                  <div class="pm-color-picker-wrap">
                    <input type="color" id="kota_c1_picker" value="#0F172A"
                      onchange="syncGradColor('kota', 1, this.value)">
                    <input type="text" id="kota_c1_txt" class="pm-input" value="#0F172A"
                      onchange="syncGradColor('kota', 1, this.value)">
                  </div>
                </div>
                <div>
                  <label class="pm-label" style="font-size: 0.8rem;">Warna Gradasi 2 (Akhir)</label>
                  <div class="pm-color-picker-wrap">
                    <input type="color" id="kota_c2_picker" value="#1E293B"
                      onchange="syncGradColor('kota', 2, this.value)">
                    <input type="text" id="kota_c2_txt" class="pm-input" value="#1E293B"
                      onchange="syncGradColor('kota', 2, this.value)">
                  </div>
                </div>
                <div>
                  <label class="pm-label" style="font-size: 0.8rem;">Arah / Angle Gradasi</label>
                  <select id="kota_grad_dir" class="pm-input" onchange="updateGradResult('kota')">
                    <option value="135deg">Diagonal (135°)</option>
                    <option value="180deg">Atas ke Bawah (180°)</option>
                    <option value="90deg">Kiri ke Kanan (90°)</option>
                    <option value="45deg">Diagonal Naik (45°)</option>
                    <option value="radial">Melingkar (Radial Glow)</option>
                  </select>
                </div>
              </div>

              <div style="margin-bottom: 1rem;">
                <label class="pm-label" style="font-size: 0.75rem; color: #64748B; margin-bottom: 0.375rem;">Preset
                  Gradasi Cepat:</label>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                  <button type="button" class="pm-btn-sm"
                    onclick="applyGradPreset('kota', '#0F172A', '#1E293B', '135deg')"
                    style="background: linear-gradient(135deg, #0F172A, #1E293B); color: #fff; border: none; padding: 0.35rem 0.75rem; border-radius: 6px; font-size: 0.75rem;">🌌
                    Dark Navy</button>
                  <button type="button" class="pm-btn-sm"
                    onclick="applyGradPreset('kota', '#0284C7', '#0F172A', '135deg')"
                    style="background: linear-gradient(135deg, #0284C7, #0F172A); color: #fff; border: none; padding: 0.35rem 0.75rem; border-radius: 6px; font-size: 0.75rem;">🌊
                    Deep Blue</button>
                  <button type="button" class="pm-btn-sm"
                    onclick="applyGradPreset('kota', '#18181B', '#27272A', '135deg')"
                    style="background: linear-gradient(135deg, #18181B, #27272A); color: #fff; border: none; padding: 0.35rem 0.75rem; border-radius: 6px; font-size: 0.75rem;">🌑
                    Midnight Charcoal</button>
                  <button type="button" class="pm-btn-sm"
                    onclick="applyGradPreset('kota', '#064E3B', '#0F172A', '135deg')"
                    style="background: linear-gradient(135deg, #064E3B, #0F172A); color: #fff; border: none; padding: 0.35rem 0.75rem; border-radius: 6px; font-size: 0.75rem;">🌿
                    Emerald Dark</button>
                  <button type="button" class="pm-btn-sm"
                    onclick="applyGradPreset('kota', '#4C1D95', '#0F172A', '135deg')"
                    style="background: linear-gradient(135deg, #4C1D95, #0F172A); color: #fff; border: none; padding: 0.35rem 0.75rem; border-radius: 6px; font-size: 0.75rem;">🔮
                    Royal Purple</button>
                </div>
              </div>

              <div>
                <label class="pm-label" style="font-size: 0.8rem;">Pratinjau Hasil Gradasi (Live Preview):</label>
                <div id="kota_bg_preview"
                  style="height: 50px; border-radius: 8px; border: 1px solid #CBD5E1; background: {{ $settings['kota_bg_gradient'] ?? 'linear-gradient(135deg, #0F172A 0%, #1E293B 100%)' }}; margin-bottom: 0.5rem; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 600; text-shadow: 0 1px 3px rgba(0,0,0,0.5); font-size: 0.85rem;">
                  Hasil Gradasi Background Section
                </div>
                <input type="text" name="kota_bg_gradient" id="kota_bg_gradient" class="pm-input"
                  value="{{ $settings['kota_bg_gradient'] ?? 'linear-gradient(135deg, #0F172A 0%, #1E293B 100%)' }}"
                  placeholder="linear-gradient(135deg, #0F172A 0%, #1E293B 100%)"
                  onchange="document.getElementById('kota_bg_preview').style.background=this.value">
              </div>
            </div>

            <div>
              <label class="pm-label">Warna Judul Utama</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ strtok($settings['page_home_kota_title_color'] ?? '#FFFFFF', ' ') }}"
                  onchange="document.getElementById('c_kota_title').value=this.value">
                <input type="text" name="page_home_kota_title_color" id="c_kota_title" class="pm-input"
                  value="{{ $settings['page_home_kota_title_color'] ?? '#FFFFFF' }}">
              </div>
            </div>

            <div>
              <label class="pm-label">Warna Deskripsi Paragraf</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ strtok($settings['kota_desc_color'] ?? '#94A3B8', ' ') }}"
                  onchange="document.getElementById('c_kota_desc').value=this.value">
                <input type="text" name="kota_desc_color" id="c_kota_desc" class="pm-input"
                  value="{{ $settings['kota_desc_color'] ?? '#94A3B8' }}">
              </div>
            </div>

            <div>
              <label class="pm-label">Warna Icon SVG Stat</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ strtok($settings['kota_stat_icon_color'] ?? '#38BDF8', ' ') }}"
                  onchange="document.getElementById('c_kota_stat_icon').value=this.value">
                <input type="text" name="kota_stat_icon_color" id="c_kota_stat_icon" class="pm-input"
                  value="{{ $settings['kota_stat_icon_color'] ?? '#38BDF8' }}">
              </div>
            </div>

            <div>
              <label class="pm-label">Warna Judul Stat Box</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ strtok($settings['kota_stat_title_color'] ?? '#E2E8F0', ' ') }}"
                  onchange="document.getElementById('c_kota_stat_title').value=this.value">
                <input type="text" name="kota_stat_title_color" id="c_kota_stat_title" class="pm-input"
                  value="{{ $settings['kota_stat_title_color'] ?? '#E2E8F0' }}">
              </div>
            </div>

            <div>
              <label class="pm-label">Warna Subtext / Deskripsi Stat</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ strtok($settings['kota_stat_sub_color'] ?? '#64748B', ' ') }}"
                  onchange="document.getElementById('c_kota_stat_sub').value=this.value">
                <input type="text" name="kota_stat_sub_color" id="c_kota_stat_sub" class="pm-input"
                  value="{{ $settings['kota_stat_sub_color'] ?? '#64748B' }}">
              </div>
            </div>
          </div>
        </div>

        {{-- CARD 2: Copywriting Judul & Deskripsi --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            <div>
              <div class="pm-card-title">2. Copywriting Judul Utama & Paragraf</div>
              <div class="pm-help">Ubah teks headline dan deskripsi jangkauan pengiriman.</div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns:1fr; gap:1.25rem;">
            <div>
              <label class="pm-label">Judul Utama Jangkauan Kota</label>
              <input type="text" name="kota_section_title" class="pm-input"
                value="{{ $settings['kota_section_title'] ?? 'Melayani Proyek di Seluruh Indonesia' }}">
            </div>
            <div>
              <label class="pm-label">Deskripsi Paragraf Jangkauan Kota</label>
              <textarea name="kota_section_desc" class="pm-input"
                rows="3">{{ $settings['kota_section_desc'] ?? 'PT. Mardika Sarana Engineering siap memobilisasi tim engineer, peralatan uji berstandar internasional, dan unit oil purifier ke lokasi gardu induk dan fasilitas industri Anda di seluruh Nusantara.' }}</textarea>
            </div>
          </div>
        </div>

        {{-- CARD 3: Stat Items (3 Kartu Keunggulan Jangkauan) --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#F59E0B" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
            </svg>
            <div>
              <div class="pm-card-title">3. Teks 3 Kartu Keunggulan (Stat Items)</div>
              <div class="pm-help">Ubah judul dan deskripsi 3 poin statistik di bawah headline.</div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
            {{-- Stat 1 --}}
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1rem; border-radius:10px;">
              <div style="font-weight:700; font-size:.8rem; color:#475569; margin-bottom:.5rem;">Stat #1</div>
              <label class="pm-label" style="font-size:.75rem;">Judul Stat 1</label>
              <input type="text" name="kota_stat_1_title" class="pm-input" style="margin-bottom:.5rem;"
                value="{{ $settings['kota_stat_1_title'] ?? ('Berdiri Sejak ' . (\App\Models\Setting::get('founding_year') ?? '1982')) }}">
              <label class="pm-label" style="font-size:.75rem;">Deskripsi Stat 1</label>
              <textarea name="kota_stat_1_sub" class="pm-input"
                rows="2">{{ $settings['kota_stat_1_sub'] ?? 'Berpengalaman lebih dari empat dekade dalam bidang konstruksi kelistrikan dan maintenance trafo.' }}</textarea>
            </div>

            {{-- Stat 2 --}}
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1rem; border-radius:10px;">
              <div style="font-weight:700; font-size:.8rem; color:#475569; margin-bottom:.5rem;">Stat #2</div>
              <label class="pm-label" style="font-size:.75rem;">Judul Stat 2</label>
              <input type="text" name="kota_stat_2_title" class="pm-input" style="margin-bottom:.5rem;"
                value="{{ $settings['kota_stat_2_title'] ?? '300+ Klien Industri' }}">
              <label class="pm-label" style="font-size:.75rem;">Deskripsi Stat 2</label>
              <textarea name="kota_stat_2_sub" class="pm-input"
                rows="2">{{ $settings['kota_stat_2_sub'] ?? 'Dipercaya oleh PLN, BUMN, dan perusahaan manufaktur terkemuka di seluruh Indonesia.' }}</textarea>
            </div>

            {{-- Stat 3 --}}
            <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1rem; border-radius:10px;">
              <div style="font-weight:700; font-size:.8rem; color:#475569; margin-bottom:.5rem;">Stat #3</div>
              <label class="pm-label" style="font-size:.75rem;">Judul Stat 3</label>
              <input type="text" name="kota_stat_3_title" class="pm-input" style="margin-bottom:.5rem;"
                value="{{ $settings['kota_stat_3_title'] ?? 'Garansi Pecah Ganti Baru' }}">
              <label class="pm-label" style="font-size:.75rem;">Deskripsi Stat 3</label>
              <textarea name="kota_stat_3_sub" class="pm-input"
                rows="2">{{ $settings['kota_stat_3_sub'] ?? 'Jaminan garansi ganti baru jika terdapat kerusakan atau pecah saat pengiriman.' }}</textarea>
            </div>
          </div>
        </div>

        {{-- CARD 4: Upload Peta --}}
        <div class="pm-card">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#8B5CF6" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
            </svg>
            <div>
              <div class="pm-card-title">4. Upload Vektor Peta Indonesia</div>
              <div class="pm-help">Upload gambar peta jangkauan format PNG atau SVG.</div>
            </div>
          </div>

          <div>
            @if(!empty($settings['coverage_map']))
              <div style="max-width:260px; margin-bottom:.75rem;">
                <img src="{{ asset('storage/' . $settings['coverage_map']) }}"
                  style="width:100%; border-radius:8px; border:1px solid #E2E8F0; background:#0F172A; padding:.5rem;">
              </div>
            @endif
            <input type="file" name="coverage_map" class="pm-input" accept="image/*">
          </div>
        </div>

      </div>

      {{-- SUB TAB: SECT EDUKASI & STANDAR TEKNIS (100% INDUSTRIAL REF IMAGE) --}}
      <div id="sub-sect-edukasi" class="sub-tab-content"
        style="{{ ($activeTab ?? '') === 'sect-edukasi' ? '' : 'display:none;' }}">

        {{-- ═ SECTION VISIBILITY TOGGLE ═ --}}
        @php $edukasiShow = ($settings['section_show_edukasi'] ?? '1') === '1'; @endphp
        <div class="pm-section-toggle-bar {{ $edukasiShow ? '' : 'is-hidden' }}" id="toggle-bar-edukasi">
          <div class="pm-toggle-label">
            Tampilkan Section Edukasi & Standar Teknis di Halaman Utama
            <span>Jika dimatikan, section showcase edukasi & standar teknik ini tidak akan muncul di beranda.</span>
          </div>
          <label class="pm-toggle-switch">
            <input type="hidden" name="section_show_edukasi" value="0">
            <input type="checkbox" name="section_show_edukasi" value="1" {{ $edukasiShow ? 'checked' : '' }}
              onchange="updateToggleBar('toggle-bar-edukasi','status-edukasi',this.checked)">
            <span class="pm-toggle-track"><span class="pm-toggle-thumb"></span></span>
          </label>
          <span class="pm-toggle-status {{ $edukasiShow ? 'on' : 'off' }}"
            id="status-edukasi">{{ $edukasiShow ? 'TAMPIL' : 'HIDDEN' }}</span>
        </div>

        {{-- CARD 1: Judul & Skema Warna Section --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
              <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.747 0-3.332.477-4.5 1.253" />
            </svg>
            <div>
              <div class="pm-card-title">1. Judul & Skema Warna Section</div>
              <div class="pm-help">Atur warna latar belakang, badge teks, judul utama, dan deskripsi pengantar section.</div>
            </div>
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
            <div>
              <label class="pm-label">Warna Background Section</label>
              <div style="display:flex; gap:0.5rem; align-items:center;">
                <input type="color" name="edukasi_section_bg" value="{{ $settings['edukasi_section_bg'] ?? '#F8FAFC' }}"
                  style="width:44px; height:40px; padding:2px; border:1px solid #CBD5E1; border-radius:6px; cursor:pointer;"
                  onchange="this.nextElementSibling.value = this.value">
                <input type="text" class="pm-input" value="{{ $settings['edukasi_section_bg'] ?? '#F8FAFC' }}"
                  onchange="this.previousElementSibling.value = this.value" placeholder="#F8FAFC">
              </div>
            </div>
            <div>
              <label class="pm-label">Badge Label Teks</label>
              <input type="text" name="edukasi_badge" class="pm-input" value="{{ $settings['edukasi_badge'] ?? 'Edukasi & Standar Teknis' }}" placeholder="Edukasi & Standar Teknis">
            </div>
          </div>
          <div style="margin-bottom:1.25rem;">
            <label class="pm-label">Judul Utama H2</label>
            <input type="text" name="edukasi_title" class="pm-input" value="{{ $settings['edukasi_title'] ?? 'Standar Keandalan & Edukasi Teknis Transformator' }}" placeholder="Standar Keandalan & Edukasi Teknis Transformator">
          </div>
          <div>
            <label class="pm-label">Deskripsi Pengantar (Sebelah Kanan Judul)</label>
            <textarea name="edukasi_desc" class="pm-input" rows="3" placeholder="Deskripsi pengantar">{{ $settings['edukasi_desc'] ?? 'Penerapan standar internasional IEC 60422, IEEE, dan SPLN PLN oleh teknisi bersertifikasi menjamin trafo daya Anda beroperasi aman tanpa resiko pemadaman tak terduga.' }}</textarea>
          </div>
        </div>

        {{-- CARD 2: Kartu Unggulan Utama / Tengah (Featured Hero Card) --}}
        <div class="pm-card" style="margin-bottom:1.5rem; border-left: 4px solid #0084ff;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
              <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
              <circle cx="8.5" cy="8.5" r="1.5"/>
              <polyline points="21 15 16 10 5 21"/>
            </svg>
            <div>
              <div class="pm-card-title">2. Kartu Unggulan Tengah (Featured Hero Card)</div>
              <div class="pm-help">Kartu vertikal tinggi dengan foto latar, dark gradient, badge sertifikasi, dan kutipan teknis.</div>
            </div>
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
            <div>
              <label class="pm-label">Foto Utama Kartu Tengah (Transformer / Engineer)</label>
              @if(!empty($settings['edukasi_center_image']))
                <div style="margin-bottom:0.75rem;">
                  <img src="{{ asset('storage/' . $settings['edukasi_center_image']) }}"
                    style="max-height:160px; width:auto; border-radius:6px; border:1px solid #E2E8F0; object-fit:cover;">
                </div>
              @endif
              <input type="file" name="edukasi_center_image" class="pm-input" accept="image/*">
              <span class="pm-help">Format: JPG, PNG, WebP (Rekomendasi rasio vertikal 3:4 atau 4:5).</span>
            </div>
            <div>
              <label class="pm-label">Badge Label Kartu Tengah</label>
              <input type="text" name="edukasi_center_badge" class="pm-input" value="{{ $settings['edukasi_center_badge'] ?? 'IEC 60422 & SPLN' }}" placeholder="IEC 60422 & SPLN">
              <div style="margin-top:1rem;">
                <label class="pm-label">Avatar / Foto Profil Engineer</label>
                @if(!empty($settings['edukasi_center_avatar']))
                  <div style="margin-bottom:0.5rem;">
                    <img src="{{ asset('storage/' . $settings['edukasi_center_avatar']) }}" style="width:48px; height:48px; border-radius:4px; object-fit:cover;">
                  </div>
                @endif
                <input type="file" name="edukasi_center_avatar" class="pm-input" accept="image/*">
              </div>
            </div>
          </div>
          <div style="margin-bottom:1.25rem;">
            <label class="pm-label">Pernyataan / Kutipan Teknis Utama</label>
            <textarea name="edukasi_center_quote" class="pm-input" rows="3">{{ $settings['edukasi_center_quote'] ?? 'Purifikasi minyak trafo secara online menjaga kontinuitas listrik pabrik 24/7 dengan tegangan tembus minyak kembali optimal >60 kV.' }}</textarea>
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
            <div>
              <label class="pm-label">Nama Personel / Pakar</label>
              <input type="text" name="edukasi_center_name" class="pm-input" value="{{ $settings['edukasi_center_name'] ?? 'Drs. Eko Prasetyo' }}">
            </div>
            <div>
              <label class="pm-label">Jabatan / Spesialisasi</label>
              <input type="text" name="edukasi_center_role" class="pm-input" value="{{ $settings['edukasi_center_role'] ?? 'Field Engineering Director' }}">
            </div>
          </div>
        </div>

        {{-- CARD 3: Kartu Sisi Kiri (Card 1 & Card 2) --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#2563EB" stroke-width="2" viewBox="0 0 24 24">
              <path d="M4 6h16M4 12h16M4 18h7"/>
            </svg>
            <div>
              <div class="pm-card-title">3. Kartu Sisi Kiri (Card 1 Atas & Card 2 Bawah)</div>
              <div class="pm-help">Dua kartu informasi teknis di kolom sebelah kiri. Sudut lancip dengan aksen merah.</div>
            </div>
          </div>
          
          {{-- Item 1 --}}
          <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1.25rem; border-left:3px solid #0084ff; margin-bottom:1.25rem;">
            <div style="font-weight:700; color:#0F172A; margin-bottom:0.75rem; font-size:0.95rem;">• Card 1 (Kiri Atas - Uji Dielektrik)</div>
            <div style="margin-bottom:0.75rem;">
              <label class="pm-label">Teks Kutipan / Edukasi</label>
              <textarea name="edukasi_c1_quote" class="pm-input" rows="2">{{ $settings['edukasi_c1_quote'] ?? 'Uji dielektrik minyak trafo wajib dilakukan berkala untuk mendeteksi kontaminasi kelembapan dan partikel sebelum terjadi breakdown isolasi listrik.' }}</textarea>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:0.75rem;">
              <div>
                <label class="pm-label">Nama</label>
                <input type="text" name="edukasi_c1_name" class="pm-input" value="{{ $settings['edukasi_c1_name'] ?? 'Ir. Hendra Kusuma' }}">
              </div>
              <div>
                <label class="pm-label">Jabatan</label>
                <input type="text" name="edukasi_c1_role" class="pm-input" value="{{ $settings['edukasi_c1_role'] ?? 'Lead High Voltage Specialist' }}">
              </div>
              <div>
                <label class="pm-label">Foto Avatar (Opsional)</label>
                <input type="file" name="edukasi_c1_avatar" class="pm-input" accept="image/*">
              </div>
            </div>
          </div>

          {{-- Item 2 --}}
          <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1.25rem; border-left:3px solid #0084ff;">
            <div style="font-weight:700; color:#0F172A; margin-bottom:0.75rem; font-size:0.95rem;">• Card 2 (Kiri Bawah - DGA Analysis)</div>
            <div style="margin-bottom:0.75rem;">
              <label class="pm-label">Teks Kutipan / Edukasi</label>
              <textarea name="edukasi_c2_quote" class="pm-input" rows="2">{{ $settings['edukasi_c2_quote'] ?? 'Analisis Dissolved Gas Analysis (DGA) metode Duval Triangle membaca fenomena thermal fault dan partial discharge secara presisi tanpa memadamkan operasi.' }}</textarea>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:0.75rem;">
              <div>
                <label class="pm-label">Nama</label>
                <input type="text" name="edukasi_c2_name" class="pm-input" value="{{ $settings['edukasi_c2_name'] ?? 'Bambang Sutrisno' }}">
              </div>
              <div>
                <label class="pm-label">Jabatan</label>
                <input type="text" name="edukasi_c2_role" class="pm-input" value="{{ $settings['edukasi_c2_role'] ?? 'DGA Diagnostic Engineer' }}">
              </div>
              <div>
                <label class="pm-label">Foto Avatar (Opsional)</label>
                <input type="file" name="edukasi_c2_avatar" class="pm-input" accept="image/*">
              </div>
            </div>
          </div>
        </div>

        {{-- CARD 4: Kartu Sisi Kanan (Card 3 & Card 4) --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24">
              <path d="M4 6h16M4 12h16M4 18h7"/>
            </svg>
            <div>
              <div class="pm-card-title">4. Kartu Sisi Kanan (Card 3 Atas & Card 4 Bawah)</div>
              <div class="pm-help">Dua kartu informasi teknis di kolom sebelah kanan. Sudut lancip dengan aksen merah.</div>
            </div>
          </div>
          
          {{-- Item 3 --}}
          <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1.25rem; border-left:3px solid #0084ff; margin-bottom:1.25rem;">
            <div style="font-weight:700; color:#0F172A; margin-bottom:0.75rem; font-size:0.95rem;">• Card 3 (Kanan Atas - Standar IEC Kelembapan)</div>
            <div style="margin-bottom:0.75rem;">
              <label class="pm-label">Teks Kutipan / Edukasi</label>
              <textarea name="edukasi_c3_quote" class="pm-input" rows="2">{{ $settings['edukasi_c3_quote'] ?? 'Standar IEC 60422 menetapkan batas kritis kelembapan oli <15 ppm. Filtrasi vakum ganda kami mampu memurnikan kelembapan hingga level prima <10 ppm.' }}</textarea>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:0.75rem;">
              <div>
                <label class="pm-label">Nama</label>
                <input type="text" name="edukasi_c3_name" class="pm-input" value="{{ $settings['edukasi_c3_name'] ?? 'Faisal Rahman' }}">
              </div>
              <div>
                <label class="pm-label">Jabatan</label>
                <input type="text" name="edukasi_c3_role" class="pm-input" value="{{ $settings['edukasi_c3_role'] ?? 'Quality Assurance Tech' }}">
              </div>
              <div>
                <label class="pm-label">Foto Avatar (Opsional)</label>
                <input type="file" name="edukasi_c3_avatar" class="pm-input" accept="image/*">
              </div>
            </div>
          </div>

          {{-- Item 4 --}}
          <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:1.25rem; border-left:3px solid #0084ff;">
            <div style="font-weight:700; color:#0F172A; margin-bottom:0.75rem; font-size:0.95rem;">• Card 4 (Kanan Bawah - Gasket Overhaul)</div>
            <div style="margin-bottom:0.75rem;">
              <label class="pm-label">Teks Kutipan / Edukasi</label>
              <textarea name="edukasi_c4_quote" class="pm-input" rows="2">{{ $settings['edukasi_c4_quote'] ?? 'Penggantian packing & gasket NBR anti-bocor berkualitas tinggi mencegah rembesan oli dan degradasi oksidasi udara luar secara permanen.' }}</textarea>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:0.75rem;">
              <div>
                <label class="pm-label">Nama</label>
                <input type="text" name="edukasi_c4_name" class="pm-input" value="{{ $settings['edukasi_c4_name'] ?? 'Andi Wijaya, S.T.' }}">
              </div>
              <div>
                <label class="pm-label">Jabatan</label>
                <input type="text" name="edukasi_c4_role" class="pm-input" value="{{ $settings['edukasi_c4_role'] ?? 'Transformer Overhaul Lead' }}">
              </div>
              <div>
                <label class="pm-label">Foto Avatar (Opsional)</label>
                <input type="file" name="edukasi_c4_avatar" class="pm-input" accept="image/*">
              </div>
            </div>
          </div>
        </div>

      </div>

      {{-- SUB TAB 7: SECT FOOTER (ROMBAK TOTAL 100% INDUSTRIAL GEOMETRIC) --}}
      <div id="sub-sect-footer" class="sub-tab-content"
        style="{{ ($activeTab ?? '') === 'sect-footer' ? '' : 'display:none;' }}">

        {{-- ═ SECTION VISIBILITY TOGGLE (CTA FOOTER BANNER) ═ --}}
        @php $footerCtaShow = ($settings['section_show_footer_cta'] ?? '1') === '1'; @endphp
        <div class="pm-section-toggle-bar {{ $footerCtaShow ? '' : 'is-hidden' }}" id="toggle-bar-footer-cta">
          <div class="pm-toggle-label">
            Tampilkan Banner CTA Merah di Footer (Hubungi Kami)
            <span>Jika dimatikan, banner merah "Hubungi Kami" tidak muncul di atas footer.</span>
          </div>
          <label class="pm-toggle-switch">
            <input type="hidden" name="section_show_footer_cta" value="0">
            <input type="checkbox" name="section_show_footer_cta" value="1" {{ $footerCtaShow ? 'checked' : '' }}
              onchange="updateToggleBar('toggle-bar-footer-cta','status-footer-cta',this.checked)">
            <span class="pm-toggle-track"><span class="pm-toggle-thumb"></span></span>
          </label>
          <span class="pm-toggle-status {{ $footerCtaShow ? 'on' : 'off' }}"
            id="status-footer-cta">{{ $footerCtaShow ? 'TAMPIL' : 'HIDDEN' }}</span>
        </div>

        {{-- CARD 1: Google Maps Embed --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
              <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
              <circle cx="12" cy="9" r="2.5" />
            </svg>
            <div>
              <div class="pm-card-title">1. Google Maps Embed (Header Footer)</div>
              <div class="pm-help">URL peta ditarik & tersinkronisasi otomatis dengan <strong>Admin Settings → URL Google
                  Maps Embed</strong>.</div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns: 2fr 1fr 1fr; gap:1.25rem;">
            <div style="grid-column: 1 / -1;">
              <label class="pm-label">URL Google Maps Embed (iframe src)</label>
              <input type="text" name="maps_embed" class="pm-input" value="{{ $settings['maps_embed'] ?? '' }}"
                placeholder="https://www.google.com/maps/embed?pb=...">
              <p style="font-size:.75rem; color:#64748B; margin-top:.35rem;">
                Tersinkron dengan <em>/admin/settings</em>. Jika dikosongkan, otomatis menggunakan lokasi kantor Jl.
                Tenggilis Lama IV No. 54 Surabaya.
              </p>
            </div>

            <div>
              <label class="pm-label">Tinggi Peta (px)</label>
              <input type="number" name="footer_maps_height" class="pm-input"
                value="{{ $settings['footer_maps_height'] ?? '480' }}" placeholder="480">
            </div>

            <div>
              <label class="pm-label">Filter Tampilan Peta</label>
              <select name="footer_maps_filter" class="pm-input">
                <option value="grayscale" {{ ($settings['footer_maps_filter'] ?? 'grayscale') === 'grayscale' ? 'selected' : '' }}>Grayscale Industrial (Monokrom)</option>
                <option value="normal" {{ ($settings['footer_maps_filter'] ?? '') === 'normal' ? 'selected' : '' }}>Warna
                  Asli Google Maps</option>
              </select>
            </div>
          </div>
        </div>

        {{-- CARD 2: Red Floating CTA Banner --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            <div>
              <div class="pm-card-title">2. Red Floating CTA Banner (Box Merah Melayang)</div>
              <div class="pm-help">Banner merah melayang di perbatasan antara Google Maps dan body footer hitam.</div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
            <div style="grid-column: 1 / -1;">
              <label class="pm-label">Judul Banner CTA</label>
              <input type="text" name="footer_cta_title" class="pm-input"
                value="{{ $settings['footer_cta_title'] ?? 'Hubungi Kami untuk Konsultasi dan Informasi Lebih Lanjut' }}">
            </div>

            <div>
              <label class="pm-label">Nomor Telepon CTA (Sub-baris)</label>
              <input type="text" name="footer_cta_phone" class="pm-input"
                value="{{ $settings['footer_cta_phone'] ?? ($settings['phone'] ?? '+62 82241162788') }}">
            </div>

            <div>
              <label class="pm-label">Email Kontak CTA (Sub-baris)</label>
              <input type="email" name="footer_cta_email" class="pm-input"
                value="{{ $settings['footer_cta_email'] ?? ($settings['email'] ?? 'office@mse.co.id') }}">
            </div>

            <div>
              <label class="pm-label">Teks Tombol WhatsApp</label>
              <input type="text" name="footer_cta_wa_label" class="pm-input"
                value="{{ $settings['footer_cta_wa_label'] ?? 'WHATSAPP' }}">
            </div>

            <div>
              <label class="pm-label">Link Khusus WhatsApp (Opsional)</label>
              <input type="text" name="footer_cta_wa_url" class="pm-input"
                value="{{ $settings['footer_cta_wa_url'] ?? '' }}" placeholder="Kosongkan untuk otomatis pakai nomor WA">
            </div>

            <div>
              <label class="pm-label">Teks Tombol Email</label>
              <input type="text" name="footer_cta_email_label" class="pm-input"
                value="{{ $settings['footer_cta_email_label'] ?? 'EMAIL' }}">
            </div>

            <div>
              <label class="pm-label">Link Khusus Email</label>
              <input type="text" name="footer_cta_email_url" class="pm-input"
                value="{{ $settings['footer_cta_email_url'] ?? 'mailto:office@mse.co.id' }}"
                placeholder="mailto:office@mse.co.id">
            </div>

            <div>
              <label class="pm-label">Warna Background Banner CTA</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ strtok($settings['footer_cta_bg'] ?? '#0084ff', ' ') }}"
                  onchange="document.getElementById('c_ftr_cta_bg').value=this.value">
                <input type="text" name="footer_cta_bg" id="c_ftr_cta_bg" class="pm-input"
                  value="{{ $settings['footer_cta_bg'] ?? '#0084ff' }}">
              </div>
            </div>
          </div>
        </div>

        {{-- CARD 3: Kolom 1 (Brand Logo, Bio & Socials & Cutout Engineer) --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <div>
              <div class="pm-card-title">3. Kolom 1: Brand, Bio Perusahaan & Media Sosial</div>
              <div class="pm-help">Logo, deskripsi singkat visi perusahaan, link sosial media, dan foto cutout teknisi.
              </div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
            <div style="grid-column: 1 / -1;">
              <label class="pm-label">Deskripsi / Bio Perusahaan di Kolom 1</label>
              <textarea name="footer_brand_bio" class="pm-input"
                rows="3">{{ $settings['footer_brand_bio'] ?? ($settings['footer_desc'] ?? "we're committed to elevating the construction experience for our clients. With a passion for innovation and quality craftsmanship,") }}</textarea>
            </div>

            <div>
              <label class="pm-label">Upload Logo Khusus Footer (Opsional)</label>
              <input type="file" name="footer_logo" class="pm-input" accept="image/*">
              @if(!empty($settings['footer_logo']))
                <div style="margin-top:0.5rem; display:flex; align-items:center; gap:0.5rem;">
                  <img src="{{ asset('storage/' . $settings['footer_logo']) }}"
                    style="height:36px; border-radius:4px; border:1px solid #ddd; padding:2px;">
                  <span style="font-size:0.75rem; color:#64748B;">Logo aktif tersimpan</span>
                </div>
              @endif
            </div>

            <div>
              <label class="pm-label">Tampilkan Foto Engineer di Bawah Kolom 1</label>
              <select name="footer_engineer_show" class="pm-input">
                <option value="1" {{ ($settings['footer_engineer_show'] ?? '1') === '1' ? 'selected' : '' }}>Ya, Tampilkan
                  Cutout Engineer</option>
                <option value="0" {{ ($settings['footer_engineer_show'] ?? '') === '0' ? 'selected' : '' }}>Sembunyikan
                </option>
              </select>
            </div>

            <div>
              <label class="pm-label">Upload Foto Cutout Engineer Baru (PNG Transparan)</label>
              <input type="file" name="footer_engineer_image" class="pm-input" accept="image/png,image/webp">
              <p style="font-size:0.75rem; color:#64748B; margin-top:0.25rem;">Format PNG transparan atau WebP.</p>
            </div>

            <div>
              <label class="pm-label">Link Media Sosial - WhatsApp</label>
              <input type="text" name="footer_social_wa" class="pm-input"
                value="{{ $settings['footer_social_wa'] ?? '' }}" placeholder="https://wa.me/...">
            </div>

            <div>
              <label class="pm-label">Link Media Sosial - Instagram</label>
              <input type="text" name="footer_social_ig" class="pm-input"
                value="{{ $settings['footer_social_ig'] ?? ($settings['instagram'] ?? 'https://instagram.com') }}">
            </div>

            <div>
              <label class="pm-label">Link Media Sosial - TikTok</label>
              <input type="text" name="footer_social_tiktok" class="pm-input"
                value="{{ $settings['footer_social_tiktok'] ?? ($settings['tiktok'] ?? 'https://tiktok.com') }}">
            </div>

            <div>
              <label class="pm-label">Link Media Sosial - Facebook</label>
              <input type="text" name="footer_social_fb" class="pm-input"
                value="{{ $settings['footer_social_fb'] ?? ($settings['facebook'] ?? 'https://facebook.com') }}">
            </div>
          </div>
        </div>

        {{-- CARD 4: Kolom 2 (Useful Links) & Kolom 3 (Quick Services) --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
            </svg>
            <div>
              <div class="pm-card-title">4. Kolom 2 (Useful Links) & Kolom 3 (Quick Services)</div>
              <div class="pm-help">Format satu tautan per baris: <code>Nama Label | /url-tujuan</code>.</div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.5rem;">
            <div>
              <label class="pm-label">Judul Kolom 2</label>
              <input type="text" name="footer_col_1_title" class="pm-input"
                value="{{ $settings['footer_col_1_title'] ?? 'Useful Links' }}" style="margin-bottom:0.75rem;">

              <label class="pm-label">Daftar Link Kolom 2 (Useful Links)</label>
              <textarea name="footer_col_1_links" class="pm-input"
                rows="6">{{ $settings['footer_col_1_links'] ?? "About Us | /tentang-kami\nOur Projects | /galeri\nLayanan | /product\nOur Blogs | /artikel\nContact Us | /kontak" }}</textarea>
              <p style="font-size:0.75rem; color:#64748B; margin-top:0.35rem;">Satu baris per link. Contoh:
                <code>About Us | /tentang-kami</code></p>
            </div>

            <div>
              <label class="pm-label">Judul Kolom 3</label>
              <input type="text" name="footer_col_2_title" class="pm-input"
                value="{{ $settings['footer_col_2_title'] ?? 'Quick Services' }}" style="margin-bottom:0.75rem;">

              <label class="pm-label">Daftar Link Kolom 3 (Quick Services)</label>
              <textarea name="footer_col_2_links" class="pm-input"
                rows="6">{{ $settings['footer_col_2_links'] ?? "About Company | /tentang-kami\nOur Projects | /galeri\nLatest news | /artikel\nContact Us | /kontak" }}</textarea>
              <p style="font-size:0.75rem; color:#64748B; margin-top:0.35rem;">Satu baris per link. Contoh:
                <code>Latest news | /artikel</code></p>
            </div>
          </div>
        </div>

        {{-- CARD 5: Kolom 4 (Contact Info) --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#F59E0B" stroke-width="2" viewBox="0 0 24 24">
              <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <div>
              <div class="pm-card-title">5. Kolom 4: Contact Info (Alamat & Jam Operasional)</div>
              <div class="pm-help">Informasi detail lokasi kantor dan jam kerja pelayanan.</div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1.25rem;">
            <div style="grid-column: 1 / -1;">
              <label class="pm-label">Judul Kolom 4</label>
              <input type="text" name="footer_col_3_title" class="pm-input"
                value="{{ $settings['footer_col_3_title'] ?? 'Contact info' }}">
            </div>

            <div>
              <label class="pm-label">Alamat Lengkap</label>
              <textarea name="footer_contact_address" class="pm-input"
                rows="3">{{ $settings['footer_contact_address'] ?? ($settings['address_full'] ?? 'Jl. Tenggilis Lama IV No 54, Surabaya.') }}</textarea>
            </div>

            <div>
              <label class="pm-label">Jam Operasional / Kerja</label>
              <textarea name="footer_contact_hours" class="pm-input"
                rows="3">{{ $settings['footer_contact_hours'] ?? "Senin - Jumat: 08:00 - 17:00 WIB\nSabtu: 08:00 - 13:00 WIB" }}</textarea>
            </div>
          </div>
        </div>

        {{-- CARD 6: Bottom Bar (Copyright, Legal Links & Background Colors) --}}
        <div class="pm-card" style="margin-bottom:1.5rem;">
          <div class="pm-card-header">
            <svg width="22" height="22" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            <div>
              <div class="pm-card-title">6. Bottom Bar (Copyright, Tautan Legal & Warna Footer)</div>
              <div class="pm-help">Teks copyright bawah, tautan legal terms & privacy, dan warna tema background.</div>
            </div>
          </div>

          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
            <div style="grid-column: 1 / -1;">
              <label class="pm-label">Teks Copyright Bawah</label>
              <input type="text" name="footer_copyright" class="pm-input"
                value="{{ $settings['footer_copyright'] ?? ('©' . date('Y') . ' HVM Digital ID. All rights reserved.') }}">
            </div>

            <div style="grid-column: 1 / -1;">
              <label class="pm-label">Tautan Legal Bar Bawah (Format: <code>Label | /url</code>)</label>
              <textarea name="footer_bottom_links" class="pm-input"
                rows="3">{{ $settings['footer_bottom_links'] ?? "Terms & Condition | #\nPrivacy Policy | #\nContact Us | /kontak" }}</textarea>
            </div>

            <div>
              <label class="pm-label">Warna Background Footer Utama (Body)</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ strtok($settings['footer_bg_color'] ?? '#0A0A0C', ' ') }}"
                  onchange="document.getElementById('c_ftr_bg_sol').value=this.value">
                <input type="text" name="footer_bg_color" id="c_ftr_bg_sol" class="pm-input"
                  value="{{ $settings['footer_bg_color'] ?? '#0A0A0C' }}">
              </div>
            </div>

            <div>
              <label class="pm-label">Warna Background Bar Bawah (Copyright)</label>
              <div class="pm-color-picker-wrap">
                <input type="color" value="{{ strtok($settings['footer_bottom_bg'] ?? '#0084ff', ' ') }}"
                  onchange="document.getElementById('c_ftr_bot_bg').value=this.value">
                <input type="text" name="footer_bottom_bg" id="c_ftr_bot_bg" class="pm-input"
                  value="{{ $settings['footer_bottom_bg'] ?? '#0084ff' }}">
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    {{-- SUB TAB 8: SECT SEO (SEO, AEO & GEO SCHEMA) --}}
    <div id="sub-sect-seo" class="sub-tab-content"
      style="{{ ($activeTab ?? 'sect-hero') === 'sect-seo' ? '' : 'display:none;' }}">

      @php
        $primaryWa = \App\Models\WaSetting::primary() ?? \App\Models\WaSetting::where('is_active', true)->first();
        $rawWaPhone = $primaryWa?->nomor_wa ?? ($settings['phone'] ?? ($settings['whatsapp'] ?? '087832505656'));
        $cleanWaPhone = preg_replace('/[^0-9]/', '', $rawWaPhone);
        if (str_starts_with($cleanWaPhone, '0')) {
          $cleanWaPhone = '62' . substr($cleanWaPhone, 1);
        }
        $defaultPhoneIntl = '+' . ltrim($cleanWaPhone, '+');

        $defaultCity = $settings['address_city'] ?? 'Surabaya';
        if (is_numeric($defaultCity) || preg_match('/^[0-9]+$/', trim($defaultCity))) {
          $defaultCity = 'Surabaya';
        }

        $defaultProv = $settings['address_province'] ?? 'Jawa Timur';
        if (is_numeric($defaultProv) || preg_match('/^[0-9]+$/', trim($defaultProv))) {
          $defaultProv = 'Jawa Timur';
        }

        $defaultStreet = $settings['address_full'] ?? ($settings['address_street'] ?? 'Jl. Tenggilis Lama IV No. 54, Surabaya');
        $defaultPostal = $settings['address_postal'] ?? '60292';
      @endphp

      {{-- CARD 1: Local SEO & Alamat Presisi (Tekstual & Koordinat) --}}
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#2563EB" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <div>
            <div class="pm-card-title">1. Local SEO & Data Lokasi Presisi (GEO)</div>
            <div class="pm-help">Perbaiki kode wilayah menjadi nama kota & provinsi resmi, format telepon +62, serta
              koordinat peta. Jika dikosongkan, otomatis menggunakan data Pengaturan Umum / WhatsApp.</div>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
          <div>
            <label class="pm-label">Nama Kota / Kabupaten (addressLocality)</label>
            <input type="text" name="address_city_name" class="pm-input"
              value="{{ $settings['address_city_name'] ?? '' }}" placeholder="Fallback: {{ $defaultCity }}">
            <div class="pm-help">Gunakan teks nama kota resmi. Kosongkan untuk fallback ke database utama
              ({{ $defaultCity }})</div>
          </div>

          <div>
            <label class="pm-label">Nama Provinsi (addressRegion)</label>
            <input type="text" name="address_province_name" class="pm-input"
              value="{{ $settings['address_province_name'] ?? '' }}" placeholder="Fallback: {{ $defaultProv }}">
            <div class="pm-help">Gunakan teks nama provinsi resmi. Kosongkan untuk fallback ke database utama
              ({{ $defaultProv }})</div>
          </div>

          <div>
            <label class="pm-label">Alamat Jalan Lengkap (streetAddress)</label>
            <input type="text" name="address_street_full" class="pm-input"
              value="{{ $settings['address_street_full'] ?? '' }}" placeholder="Fallback: {{ $defaultStreet }}">
            <div class="pm-help">Kosongkan untuk fallback ke alamat di Pengaturan Umum</div>
          </div>

          <div>
            <label class="pm-label">Kode Pos (postalCode)</label>
            <input type="text" name="address_postal_code" class="pm-input"
              value="{{ $settings['address_postal_code'] ?? '' }}" placeholder="Fallback: {{ $defaultPostal }}">
            <div class="pm-help">Kosongkan untuk fallback ke kode pos Pengaturan Umum</div>
          </div>

          <div>
            <label class="pm-label">Telepon Format Internasional (telephone)</label>
            <input type="text" name="phone_international" class="pm-input"
              value="{{ $settings['phone_international'] ?? '' }}" placeholder="Fallback: {{ $defaultPhoneIntl }}">
            <div class="pm-help">Format +62. Kosongkan untuk fallback otomatis dari nomor WhatsApp/Telepon utama
              ({{ $defaultPhoneIntl }})</div>
          </div>

          <div>
            <label class="pm-label">Koordinat Latitude (geo.latitude)</label>
            <input type="text" name="geo_latitude" class="pm-input" value="{{ $settings['geo_latitude'] ?? '-7.3184' }}"
              placeholder="-7.3184">
          </div>

          <div>
            <label class="pm-label">Koordinat Longitude (geo.longitude)</label>
            <input type="text" name="geo_longitude" class="pm-input"
              value="{{ $settings['geo_longitude'] ?? '112.7540' }}" placeholder="112.7540">
          </div>

          <div>
            <label class="pm-label">Link Google Maps (hasMap)</label>
            <input type="text" name="google_maps_url" class="pm-input"
              value="{{ $settings['google_maps_url'] ?? 'https://maps.app.goo.gl/B4bV2z6g4mX3uEsq5' }}"
              placeholder="https://maps.app.goo.gl/...">
          </div>
        </div>
      </div>

      {{-- CARD 2: SameAs Profil Eksternal (Social & Marketplace Entitas) --}}
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#8B5CF6" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
          </svg>
          <div>
            <div class="pm-card-title">2. Identitas Entitas Eksternal (sameAs)</div>
            <div class="pm-help">Masukkan link profil media sosial, Google Business Profile, dan Marketplace (1 URL per
              baris) agar mesin AI (Gemini/ChatGPT/Perplexity) dapat memverifikasi otoritas entitas.</div>
          </div>
        </div>

        <div>
          <label class="pm-label">Daftar Link Profil Eksternal (sameAs)</label>
          <textarea name="seo_same_as_urls" class="pm-input" rows="5"
            placeholder="https://g.co/kgs/... (Google Business Profile)&#10;https://instagram.com/ptmardikasaranaengineering&#10;https://www.linkedin.com/company/pt-mardika-sarana-engineering">{{ $settings['seo_same_as_urls'] ?? '' }}</textarea>
          <div class="pm-help">Pisahkan setiap URL dengan baris baru (Enter).</div>
        </div>
      </div>

      {{-- CARD 3: Tipe Bisnis, Penawaran & E-E-A-T (SEO & GEO) --}}
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m3 0h1m-1-4h.01M9 16h.01M9 12h.01M9 8h.01M15 16h.01M15 12h.01M15 8h.01" />
          </svg>
          <div>
            <div class="pm-card-title">3. Tipe Bisnis, Penawaran & E-E-A-T (SEO & GEO Graph)</div>
            <div class="pm-help">Definisikan tipe bisnis spesifik, rentang harga rupiah, topik keahlian, dan pemilik
              entitas.</div>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
          <div>
            <label class="pm-label">Tipe Spesifik Bisnis Schema.org (@type)</label>
            <input type="text" name="seo_business_type" class="pm-input"
              value="{{ $settings['seo_business_type'] ?? '[\"LocalBusiness\", \"ProfessionalService\", \"Electrician\"]' }}"
              placeholder='["LocalBusiness", "ProfessionalService", "Electrician"]'>
            <div class="pm-help">Default: ["LocalBusiness", "ProfessionalService", "Electrician"]</div>
          </div>

          <div>
            <label class="pm-label">Rentang Harga Layanan (priceRange)</label>
            <input type="text" name="seo_price_range" class="pm-input"
              value="{{ $settings['seo_price_range'] ?? 'Rp1.500.000 - Rp150.000.000' }}" placeholder="Rp1.500.000 - Rp150.000.000">
          </div>

          <div>
            <label class="pm-label">Area Layanan (areaServed)</label>
            <input type="text" name="seo_area_served" class="pm-input"
              value="{{ $settings['seo_area_served'] ?? 'Surabaya, Jawa Timur, Jakarta, Jawa Barat, Jawa Tengah, Seluruh Indonesia' }}"
              placeholder="Surabaya, Jawa Timur, Seluruh Indonesia">
          </div>

          <div>
            <label class="pm-label">Slogan Bisnis (slogan)</label>
            <input type="text" name="seo_slogan" class="pm-input"
              value="{{ $settings['seo_slogan'] ?? 'Solusi Kelistrikan & Maintenance Transformator Terpercaya' }}"
              placeholder="Solusi Kelistrikan & Maintenance Transformator Terpercaya">
          </div>

          <div>
            <label class="pm-label">Tahun Pendirian (foundingDate)</label>
            <input type="text" name="seo_founding_date" class="pm-input"
              value="{{ $settings['seo_founding_date'] ?? '1982' }}" placeholder="1982">
          </div>

          <div>
            <label class="pm-label">Nama Pendiri / Founder / EEAT (founder)</label>
            <input type="text" name="seo_founder_name" class="pm-input"
              value="{{ $settings['seo_founder_name'] ?? 'PT. Mardika Sarana Engineering' }}" placeholder="PT. Mardika Sarana Engineering">
          </div>

          <div>
            <label class="pm-label">Nama Legal Perusahaan (legalName)</label>
            <input type="text" name="company_legal_name" class="pm-input"
              value="{{ $settings['company_legal_name'] ?? 'PT. Mardika Sarana Engineering' }}" placeholder="PT. Mardika Sarana Engineering">
            <div class="pm-help">Disimpan untuk Schema.org legalName.
            </div>
          </div>

          <div style="grid-column: span 2;">
            <label class="pm-label">Topik Keahlian Entitas (knowsAbout)</label>
            <input type="text" name="seo_knows_about" class="pm-input"
              value="{{ $settings['seo_knows_about'] ?? 'Maintenance Trafo, Filtrasi Minyak Trafo Online, Purifikasi Oli Trafo, Gardu Induk GIS AIS, Testing Commissioning, Overhaul Trafo, Konstruksi Kelistrikan' }}"
              placeholder="Maintenance Trafo, Filtrasi Minyak Trafo Online, Gardu Induk">
            <div class="pm-help">Pisahkan setiap kata kunci keahlian dengan koma.</div>
          </div>

          <div>
            <label class="pm-label">Nilai Rating Ulasan (ratingValue - optional)</label>
            <input type="text" name="seo_rating_value" class="pm-input" value="{{ $settings['seo_rating_value'] ?? '' }}"
              placeholder="Contoh: 4.9">
          </div>

          <div>
            <label class="pm-label">Jumlah Ulasan Terverifikasi (reviewCount - optional)</label>
            <input type="text" name="seo_rating_count" class="pm-input" value="{{ $settings['seo_rating_count'] ?? '' }}"
              placeholder="Contoh: 128">
          </div>
        </div>
      </div>

      {{-- CARD 4: Jam Operasional (OpeningHoursSpecification) --}}
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#D97706" stroke-width="2" viewBox="0 0 24 24">
            <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div>
            <div class="pm-card-title">4. Jam Operasional Terstruktur (OpeningHoursSpecification)</div>
            <div class="pm-help">Format terstruktur jam buka dan tutup toko untuk Google Local Pack dan AI Search.</div>
          </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem;">
          <div>
            <label class="pm-label">Hari Operasional (dayOfWeek)</label>
            <input type="text" name="seo_opening_days" class="pm-input"
              value="{{ $settings['seo_opening_days'] ?? 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday' }}"
              placeholder="Monday,Tuesday,Wednesday,Thursday,Friday,Saturday">
            <div class="pm-help">Bahasa Inggris terpisah koma (Monday, Tuesday, dst)</div>
          </div>

          <div>
            <label class="pm-label">Jam Buka (opens)</label>
            <input type="text" name="seo_opening_time" class="pm-input"
              value="{{ $settings['seo_opening_time'] ?? '08:00' }}" placeholder="08:00">
          </div>

          <div>
            <label class="pm-label">Jam Tutup (closes)</label>
            <input type="text" name="seo_closing_time" class="pm-input"
              value="{{ $settings['seo_closing_time'] ?? '17:00' }}" placeholder="17:00">
          </div>
        </div>
      </div>

      {{-- CARD 5: AEO FAQPage Schema Manager --}}
      <div class="pm-card">
        <div class="pm-card-header" style="justify-content:space-between;">
          <div style="display:flex; align-items:center; gap:.75rem;">
            <svg width="22" height="22" fill="none" stroke="#EC4899" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
              <div class="pm-card-title">5. AEO FAQ Schema Manager (Featured Snippet & Voice Search)</div>
              <div class="pm-help">Tambah & kelola pertanyaan dan jawaban yang sering ditanyakan untuk tampil langsung di
                Google Search & Jawaban AI.</div>
            </div>
          </div>
          <button type="button" onclick="addFaqSchemaItem()"
            style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;font-size:.8125rem;font-weight:700;background:#0F172A;color:#ffffff;border:none;border-radius:10px;cursor:pointer;transition:all .2s;">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <line x1="12" y1="5" x2="12" y2="19" />
              <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Tambah FAQ Baru
          </button>
        </div>

        @php
          $rawFaqs = $settings['seo_faq_json'] ?? null;
          $defaultFaqs = [
            [
              'question' => 'Apa saja layanan yang disediakan PT. Mardika Sarana Engineering?',
              'answer' => 'Kami menyediakan jasa konstruksi gardu induk GIS/AIS, filtrasi dan purifikasi minyak transformator (online maupun offline sesuai evaluasi teknis), testing & commissioning proteksi kelistrikan, serta pengujian laboratorium minyak isolasi.',
              'show' => '1'
            ],
            [
              'question' => 'Apakah proses filtrasi minyak trafo memerlukan pemadaman listrik?',
              'answer' => 'Penentuan metode kerja, termasuk apakah filtrasi dapat dilakukan secara online atau memerlukan shutdown, ditentukan tim teknis kami setelah memeriksa kondisi trafo dan minyak isolasi.',
              'show' => '1'
            ],
            [
              'question' => 'Apakah PT. Mardika Sarana Engineering melayani proyek di luar Jawa?',
              'answer' => 'Ya, tim engineer kami melayani survei, commissioning, dan pekerjaan pemeliharaan transformator di seluruh wilayah Indonesia dari Sabang sampai Merauke.',
              'show' => '1'
            ],
            [
              'question' => 'Bagaimana cara berkonsultasi atau meminta penawaran teknis?',
              'answer' => 'Anda dapat menghubungi tim teknis kami melalui WhatsApp di 0818-0589-0181, email ke office@mse.co.id, atau melalui form kontak di website kami.',
              'show' => '1'
            ]
          ];
          if (!empty($rawFaqs)) {
            $seoFaqs = is_string($rawFaqs) ? json_decode($rawFaqs, true) : $rawFaqs;
            if (!is_array($seoFaqs) || count($seoFaqs) === 0) {
              $seoFaqs = $defaultFaqs;
            }
          } else {
            $seoFaqs = $defaultFaqs;
          }
        @endphp

        <div id="seo-faq-container" style="display:flex; flex-direction:column; gap:0.75rem;">
          @foreach($seoFaqs as $fIdx => $fq)
            <div class="pm-faq-item-row"
              style="background:#F8FAFC; padding:1rem; border-radius:14px; border:1px solid #E2E8F0; display:flex; flex-direction:column; gap:0.75rem;">
              <div style="display:grid; grid-template-columns: 1fr 120px 40px; gap:0.75rem; align-items:center;">
                <div>
                  <label class="pm-label" style="font-size:0.75rem;">Pertanyaan (Question)</label>
                  <input type="text" name="seo_faq_json[{{ $fIdx }}][question]" class="pm-input"
                    value="{{ $fq['question'] ?? '' }}" placeholder="Pertanyaan FAQ">
                </div>
                <div>
                  <label class="pm-label" style="font-size:0.75rem;">Status</label>
                  <select name="seo_faq_json[{{ $fIdx }}][show]" class="pm-input" style="padding:.75rem .5rem !important;">
                    <option value="1" {{ ($fq['show'] ?? '1') == '1' ? 'selected' : '' }}>Tampil</option>
                    <option value="0" {{ ($fq['show'] ?? '1') == '0' ? 'selected' : '' }}>Sembunyi</option>
                  </select>
                </div>
                <div style="padding-top:1.25rem;">
                  <button type="button" onclick="this.closest('.pm-faq-item-row').remove()"
                    style="background:#F1F5F9; border:none; color:#334155; width:36px; height:36px; border-radius:10px; cursor:pointer; display:flex; align-items:center; justify-content:center;"
                    title="Hapus FAQ">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div>
              </div>
              <div>
                <label class="pm-label" style="font-size:0.75rem;">Jawaban (Answer)</label>
                <textarea name="seo_faq_json[{{ $fIdx }}][answer]" class="pm-input" rows="2"
                  placeholder="Jawaban lengkap FAQ">{{ $fq['answer'] ?? '' }}</textarea>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>{{-- /page-homepage --}}

    {{-- ABOUT PAGE CONTAINER --}}
    <div id="page-about" style="{{ $isAboutTab ? 'display:block;' : 'display:none;' }}">
      {{-- Banner Quick Switch --}}
      <div
        style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:14px; padding:1rem 1.25rem; margin-bottom:1.5rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
        <div style="display:flex; align-items:center; gap:0.75rem;">
          <svg width="24" height="24" fill="none" stroke="#2563EB" stroke-width="2" viewBox="0 0 24 24">
            <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div style="font-size:0.875rem; color:#1E3A8A; font-weight:600;">
            Pengaturan Section About di Halaman Depan & Halaman /about sudah terintegrasi di sini.
          </div>
        </div>
        <button type="button" onclick="switchMainTab('homepage'); switchSubTab('sect-about');"
          style="background:#2563EB; color:#fff; border:none; padding:0.5rem 1rem; border-radius:8px; font-weight:700; font-size:0.8rem; cursor:pointer;">
          Buka Tab Homepage About &rarr;
        </button>
      </div>

      {{-- CARD: Hero Header Halaman About --}}
      <div class="pm-card" style="margin-bottom:1.5rem;">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
            <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div>
            <div class="pm-card-title">Halaman About Us (Tentang Kami) - Hero Header</div>
            <div class="pm-help">Kustomisasi judul, badge label, dan deskripsi hero section pada halaman /about.</div>
          </div>
        </div>
        <div style="display:grid; grid-template-columns: 1fr; gap:1.25rem;">
          <div>
            <label class="pm-label">Label / Badge Hero (Di atas Judul)</label>
            <input type="text" name="page_about_hero_label" class="pm-input"
              value="{{ $settings['page_about_hero_label'] ?? 'PROFIL PERUSAHAAN' }}"
              placeholder="Contoh: PROFIL PERUSAHAAN">
          </div>
          <div>
            <label class="pm-label">Judul Utama Hero (Gunakan Enter untuk Baris Baru)</label>
            <textarea name="page_about_hero_title" class="pm-input" rows="2"
              placeholder="Judul halaman about">{{ $settings['page_about_hero_title'] ?? "Mitra Solusi Maintenance Trafo & Kelistrikan Terpercaya" }}</textarea>
          </div>
          <div>
            <label class="pm-label">Deskripsi / Subtitle Hero</label>
            <textarea name="page_about_hero_desc" class="pm-input" rows="3"
              placeholder="Deskripsi halaman about">{{ $settings['page_about_hero_desc'] ?? 'PT Mardika Sarana Engineering hadir untuk menjawab kebutuhan perawatan transformator berkualitas di seluruh wilayah Indonesia dengan standar keselamatan tinggi.' }}</textarea>
          </div>
        </div>
      </div>

      {{-- CARD: Upload 4 Foto Avatar Klien --}}
      <div class="pm-card" style="margin-bottom:1.5rem;">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <div>
            <h3 class="pm-card-title">Upload Foto Avatar Klien (4 Lingkaran di Bawah Deskripsi)</h3>
            <div class="pm-help">Upload foto profil klien / profesional / logo instansi untuk 4 lingkaran kecil di section
              About.</div>
          </div>
        </div>
        <div class="pm-card-body">
          <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1.25rem;">
            @for($i = 1; $i <= 4; $i++)
              @php $avKey = 'about_client_avatar_' . $i; @endphp
              <div
                style="background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:14px; padding:1.25rem; text-align:center;">
                <div style="font-weight:700; font-size:0.85rem; color:#0F172A; margin-bottom:0.75rem;">Avatar Klien
                  #{{ $i }}</div>
                <div
                  style="width:72px; height:72px; border-radius:50%; border:2px solid #3B82F6; margin:0 auto 0.75rem; overflow:hidden; background:#E2E8F0; display:flex; align-items:center; justify-content:center;">
                  @if(!empty($settings[$avKey]))
                    <img
                      src="{{ Str::startsWith($settings[$avKey], ['http', 'images/', 'storage/']) ? asset($settings[$avKey]) : asset('storage/' . $settings[$avKey]) }}"
                      alt="Avatar {{ $i }}" style="width:100%; height:100%; object-fit:cover;">
                  @else
                    <span style="font-weight:800; font-size:1.25rem; color:#64748B;">{{ $i }}</span>
                  @endif
                </div>
                <label class="pm-label" style="font-size:0.75rem;">Ganti Foto (1:1 Bulat)</label>
                <input type="file" name="{{ $avKey }}" class="pm-input" accept="image/*"
                  style="font-size:0.75rem; padding:0.4rem;">
              </div>
            @endfor
          </div>
        </div>
      </div>

      {{-- CARD: Gambar Featured Utama Kolom Kanan --}}
      <div class="pm-card" style="margin-bottom:1.5rem;">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          <div>
            <h3 class="pm-card-title">Gambar Featured Utama (Kolom Kanan)</h3>
            <div class="pm-help">Foto besar di sisi kanan section About Us.</div>
          </div>
        </div>
        <div class="pm-card-body">
          <div style="display:grid; grid-template-columns: 240px 1fr; gap:1.5rem; align-items:flex-start;">
            <div>
              <div style="font-size:0.8rem; font-weight:700; color:#475569; margin-bottom:0.5rem;">Preview Gambar Saat
                Ini:</div>
              @php
                $featImg2 = !empty($settings['about_featured_image']) ? asset('storage/' . $settings['about_featured_image']) : asset('images/about-featured-default.jpg');
              @endphp
              <img src="{{ $featImg2 }}" alt="Featured"
                style="width:100%; max-height:180px; object-fit:cover; border:2px solid #E2E8F0; border-radius:8px;">
            </div>
            <div>
              <label class="pm-label">Upload & Ganti Foto Featured <small class="text-muted">(disarankan 4:3 landscape,
                  otomatis dikonversi WebP)</small></label>
              <input type="file" name="about_featured_image" class="pm-input" accept="image/*">
              <div style="margin-top:0.75rem;">
                <label class="pm-label">Teks Floating Badge <small class="text-muted">(badge merah pojok kanan
                    bawah)</small></label>
                <input type="text" name="about_floating_badge_text" class="pm-input"
                  value="{{ $settings['about_floating_badge_text'] ?? 'Layanan Trafo Terpercaya Sejak 2013' }}">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- LAYANAN PAGE CONTAINER --}}
    <div id="page-produk" style="{{ $isProdukTab ? 'display:block;' : 'display:none;' }}">
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
            <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
          </svg>
          <div>
            <div class="pm-card-title">Halaman Layanan</div>
            <div class="pm-help">Kustomisasi judul, badge label, dan deskripsi hero section pada halaman /product (layanan
              kami).</div>
          </div>
        </div>
        <div style="display:grid; grid-template-columns: 1fr; gap:1.25rem;">
          <div>
            <label class="pm-label">Label / Badge Hero (Di atas Judul)</label>
            <input type="text" name="page_product_hero_label" class="pm-input"
              value="{{ $settings['page_product_hero_label'] ?? 'LAYANAN KAMI' }}" placeholder="Contoh: LAYANAN KAMI">
          </div>
          <div>
            <label class="pm-label">Judul Utama Hero (Gunakan Enter untuk Baris Baru)</label>
            <textarea name="page_product_hero_title" class="pm-input" rows="2"
              placeholder="Judul layanan">{{ $settings['page_product_hero_title'] ?? "Layanan Maintenance Trafo & Rekayasa Kelistrikan" }}</textarea>
          </div>
          <div>
            <label class="pm-label">Deskripsi / Subtitle Hero</label>
            <textarea name="page_product_hero_desc" class="pm-input" rows="3"
              placeholder="Deskripsi layanan">{{ $settings['page_product_hero_desc'] ?? 'Solusi pemeliharaan transformator komprehensif, filtrasi minyak trafo online, overhaul, dan pengujian gardu induk berstandar internasional.' }}</textarea>
          </div>
        </div>
      </div>
    </div>

    {{-- ARTIKEL PAGE CONTAINER --}}
    <div id="page-artikel" style="{{ $isArtikelTab ? 'display:block;' : 'display:none;' }}">
      {{-- CARD 1: Hero Section Artikel --}}
      <div class="pm-card" style="margin-bottom:1.5rem;">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6m-6 4h6" />
          </svg>
          <div>
            <div class="pm-card-title">1. Hero Section Artikel</div>
            <div class="pm-help">Kustomisasi judul, badge label, dan deskripsi hero section pada halaman /articles.</div>
          </div>
        </div>
        <div style="display:grid; grid-template-columns: 1fr; gap:1.25rem;">
          <div>
            <label class="pm-label">Label / Badge Hero (Di atas Judul)</label>
            <input type="text" name="page_article_hero_label" class="pm-input"
              value="{{ $settings['page_article_hero_label'] ?? 'INFORMASI & TEKNIS' }}"
              placeholder="Contoh: INFORMASI & TEKNIS">
          </div>
          <div>
            <label class="pm-label">Judul Utama Hero (Gunakan Enter untuk Baris Baru)</label>
            <textarea name="page_article_hero_title" class="pm-input" rows="2"
              placeholder="Judul halaman artikel">{{ $settings['page_article_hero_title'] ?? "Wawasan & Artikel Maintenance Transformator" }}</textarea>
          </div>
          <div>
            <label class="pm-label">Deskripsi / Subtitle Hero</label>
            <textarea name="page_article_hero_desc" class="pm-input" rows="3"
              placeholder="Deskripsi halaman artikel">{{ $settings['page_article_hero_desc'] ?? 'Pelajari panduan teknis purifikasi oli trafo, prosedur testing & commissioning gardu induk, standar pengujian laboratorium, dan K3 kelistrikan dari PT. Mardika Sarana Engineering.' }}</textarea>
          </div>
        </div>
      </div>

      {{-- CARD 2: Card CTA Samping (Sidebar Mini CTA) --}}
      <div class="pm-card" style="margin-bottom:1.5rem;">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#00A664" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="16" rx="2" />
            <path d="M16 2v4M8 2v4M3 10h18" />
          </svg>
          <div>
            <div class="pm-card-title">2. Card CTA Samping (Sidebar Mini CTA)</div>
            <div class="pm-help">Pengaturan copywriting, tombol, dan warna gradasi card konsultasi di sidebar artikel.
            </div>
          </div>
        </div>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem;">
          <div>
            <label class="pm-label">Label / Subtitle Card</label>
            <input type="text" name="page_articles_side_card_label" class="pm-input"
              value="{{ $settings['page_articles_side_card_label'] ?? 'KONSULTASI TEKNIS' }}">
          </div>
          <div>
            <label class="pm-label">Judul Card Samping</label>
            <input type="text" name="page_articles_side_card_title" class="pm-input"
              value="{{ $settings['page_articles_side_card_title'] ?? 'Butuh Layanan Maintenance Trafo?' }}">
          </div>
          <div style="grid-column: 1 / -1;">
            <label class="pm-label">Deskripsi Card Samping</label>
            <textarea name="page_articles_side_card_desc" class="pm-input"
              rows="2">{{ $settings['page_articles_side_card_desc'] ?? 'Tim engineer PT. Mardika Sarana Engineering siap membantu perawatan, filtrasi oli trafo (online maupun offline sesuai inspeksi teknis), dan pengujian gardu induk di lokasi Anda.' }}</textarea>
          </div>
          <div>
            <label class="pm-label">Teks Tombol Card</label>
            <input type="text" name="page_articles_side_card_btn_text" class="pm-input"
              value="{{ $settings['page_articles_side_card_btn_text'] ?? 'Hubungi Kami' }}">
          </div>
          <div>
            <label class="pm-label">Link/URL Tombol Card</label>
            <input type="text" name="page_articles_side_card_btn_url" class="pm-input"
              value="{{ $settings['page_articles_side_card_btn_url'] ?? '/kontak' }}">
          </div>
          <div>
            <label class="pm-label">Card Background: Start Color</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ strtok($settings['page_articles_side_card_bg_start'] ?? '#0F172A', ' ') }}"
                onchange="document.getElementById('c_art_side_bg_start').value=this.value">
              <input type="text" name="page_articles_side_card_bg_start" id="c_art_side_bg_start" class="pm-input"
                value="{{ $settings['page_articles_side_card_bg_start'] ?? '#0F172A' }}">
            </div>
          </div>
          <div>
            <label class="pm-label">Card Background: End Color (Gradasi)</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ strtok($settings['page_articles_side_card_bg_end'] ?? '#1E293B', ' ') }}"
                onchange="document.getElementById('c_art_side_bg_end').value=this.value">
              <input type="text" name="page_articles_side_card_bg_end" id="c_art_side_bg_end" class="pm-input"
                value="{{ $settings['page_articles_side_card_bg_end'] ?? '#1E293B' }}">
            </div>
          </div>
          <div>
            <label class="pm-label">Sudut Gradasi Card Samping</label>
            <input type="text" name="page_articles_side_card_bg_dir" class="pm-input"
              value="{{ $settings['page_articles_side_card_bg_dir'] ?? '135deg' }}" placeholder="135deg">
          </div>
          <div>
            <label class="pm-label">Warna Teks Card Samping</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ $settings['page_articles_side_card_text_color'] ?? '#FFFFFF' }}"
                onchange="document.getElementById('c_art_side_text_color').value=this.value">
              <input type="text" name="page_articles_side_card_text_color" id="c_art_side_text_color" class="pm-input"
                value="{{ $settings['page_articles_side_card_text_color'] ?? '#FFFFFF' }}">
            </div>
          </div>
        </div>
      </div>

      {{-- CARD 3: Warna Card Artikel (Grid List) --}}
      <div class="pm-card">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#6366F1" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="18" height="18" rx="2" />
            <path d="M3 9h18M9 21V9" />
          </svg>
          <div>
            <div class="pm-card-title">3. Warna Card Artikel (Grid List)</div>
            <div class="pm-help">Pengaturan warna background card artikel dan warna font teks.</div>
          </div>
        </div>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem;">
          <div>
            <label class="pm-label">Card Artikel Background: Start Color</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ strtok($settings['page_articles_card_bg_start'] ?? '#FFFFFF', ' ') }}"
                onchange="document.getElementById('c_art_card_bg_start').value=this.value">
              <input type="text" name="page_articles_card_bg_start" id="c_art_card_bg_start" class="pm-input"
                value="{{ $settings['page_articles_card_bg_start'] ?? '#FFFFFF' }}">
            </div>
          </div>
          <div>
            <label class="pm-label">Card Artikel Background: End Color (Gradasi)</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ strtok($settings['page_articles_card_bg_end'] ?? '#FFFFFF', ' ') }}"
                onchange="document.getElementById('c_art_card_bg_end').value=this.value">
              <input type="text" name="page_articles_card_bg_end" id="c_art_card_bg_end" class="pm-input"
                value="{{ $settings['page_articles_card_bg_end'] ?? '#FFFFFF' }}">
            </div>
          </div>
          <div>
            <label class="pm-label">Warna Teks Judul & Excerpt Artikel</label>
            <div class="pm-color-picker-wrap">
              <input type="color" value="{{ $settings['page_articles_card_text_color'] ?? '#0F172A' }}"
                onchange="document.getElementById('c_art_card_text_color').value=this.value">
              <input type="text" name="page_articles_card_text_color" id="c_art_card_text_color" class="pm-input"
                value="{{ $settings['page_articles_card_text_color'] ?? '#0F172A' }}">
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- KONTAK PAGE CONTAINER --}}
    <div id="page-kontak" style="{{ $isKontakTab ? 'display:block;' : 'display:none;' }}">
      <div class="pm-card" style="margin-bottom:1.5rem;">
        <div class="pm-card-header">
          <svg width="22" height="22" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24">
            <path
              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
          <div>
            <div class="pm-card-title">1. Hero Section Halaman Kontak Kami</div>
            <div class="pm-help">Kustomisasi judul, badge label, dan deskripsi hero section pada halaman /contact.</div>
          </div>
        </div>
        <div style="display:grid; grid-template-columns: 1fr; gap:1.25rem;">
          <div>
            <label class="pm-label">Label / Badge Hero (Di atas Judul)</label>
            <input type="text" name="page_contact_hero_label" class="pm-input"
              value="{{ $settings['page_contact_hero_label'] ?? 'KONTAK KAMI' }}" placeholder="Contoh: KONTAK KAMI">
          </div>
          <div>
            <label class="pm-label">Judul Utama Hero (Gunakan Enter untuk Baris Baru)</label>
            <textarea name="page_contact_hero_title" class="pm-input" rows="2"
              placeholder="Judul halaman kontak">{{ $settings['page_contact_hero_title'] ?? "Kontak Kami" }}</textarea>
          </div>
          <div>
            <label class="pm-label">Deskripsi / Subtitle Hero</label>
            <textarea name="page_contact_hero_desc" class="pm-input" rows="3"
              placeholder="Deskripsi halaman kontak">{{ $settings['page_contact_hero_desc'] ?? 'Tim PT. Mardika Sarana Engineering siap membantu kebutuhan proyek dan pemeliharaan transformator Anda. Hubungi kami untuk konsultasi teknis, penawaran harga, dan kunjungan lapangan.' }}</textarea>
          </div>
        </div>
      </div>

      {{-- CARD 2: FAQ Manager Halaman Kontak (Maksimal 5 FAQ) --}}
      <div class="pm-card">
        <div class="pm-card-header" style="justify-content:space-between;">
          <div style="display:flex; align-items:center; gap:.75rem;">
            <svg width="22" height="22" fill="none" stroke="#8B5CF6" stroke-width="2" viewBox="0 0 24 24">
              <path
                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
              <div class="pm-card-title">2. Kelola FAQ Halaman Kontak (Maksimal 5 FAQ)</div>
              <div class="pm-help">Pertanyaan dan jawaban ini tampil di halaman kontak dan terhubung langsung ke Schema
                FAQPage (AI & Google Search).</div>
            </div>
          </div>
          <button type="button" onclick="addContactFaqItem()"
            style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;font-size:.8125rem;font-weight:700;background:#0F172A;color:#ffffff;border:none;border-radius:10px;cursor:pointer;transition:all .2s;">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <line x1="12" y1="5" x2="12" y2="19" />
              <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Tambah FAQ Kontak
          </button>
        </div>

        @php
          $rawContactFaqs = $settings['contact_faq_json'] ?? null;
          $defaultContactFaqs = [
            [
              'q' => 'Apakah proses filtrasi minyak trafo selalu dilakukan tanpa pemadaman listrik?',
              'a' => 'Metode filtrasi — baik secara online maupun offline saat shutdown — ditentukan oleh tim teknis kami setelah inspeksi dan uji kondisi minyak transformator.',
              'show' => '1'
            ],
            [
              'q' => 'Layanan apa saja yang disediakan untuk pemeliharaan gardu induk dan trafo?',
              'a' => 'Kami melayani konstruksi gardu induk GIS/AIS, testing & commissioning relai proteksi, pengujian tegangan tembus minyak isolasi (breakdown voltage), uji DGA, pengujian tahanan isolasi/winding, pengujian gas SF6, dan overhaul transformator tenaga.',
              'show' => '1'
            ],
            [
              'q' => 'Apakah PT. Mardika Sarana Engineering memiliki sertifikasi resmi?',
              'a' => 'Ya, perusahaan kami beroperasi dengan sistem manajemen mutu dan keselamatan kerja bersertifikat ISO, serta didukung oleh tenaga engineer dan teknisi berpengalaman di bidang tegangan tinggi dan bersertifikat keahlian.',
              'show' => '1'
            ],
            [
              'q' => 'Apakah melayani proyek atau panggilan darurat di luar wilayah Jawa Timur?',
              'a' => 'Tentu. Kami melayani proyek di seluruh wilayah Indonesia dari Sabang sampai Merauke, dan tim kami siap dimobilisasi dengan cepat untuk kebutuhan penanganan darurat maupun pemeliharaan preventif berkala.',
              'show' => '1'
            ],
            [
              'q' => 'Bagaimana cara meminta penawaran harga (quotation) atau survei teknis lapangan?',
              'a' => 'Anda dapat menghubungi tim teknis kami melalui tombol WhatsApp yang tersedia, mengirim email ke office@mse.co.id, atau mengisi form kontak di halaman ini. Tim kami akan segera menindaklanjuti untuk jadwal survei dan penawaran teknis.',
              'show' => '1'
            ]
          ];
          if (!empty($rawContactFaqs)) {
            $contactFaqsArr = is_string($rawContactFaqs) ? json_decode($rawContactFaqs, true) : $rawContactFaqs;
            if (!is_array($contactFaqsArr) || count($contactFaqsArr) === 0) {
              $contactFaqsArr = $defaultContactFaqs;
            }
          } else {
            $contactFaqsArr = $defaultContactFaqs;
          }
        @endphp

        <div id="contact-faq-list-container" style="display:flex; flex-direction:column; gap:1rem;">
          @foreach($contactFaqsArr as $index => $faqItem)
            <div class="contact-faq-item-row"
              style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:1.25rem; position:relative;">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.75rem;">
                <span
                  style="font-size:.75rem; font-weight:800; color:#475569; text-transform:uppercase; letter-spacing:.05em;">FAQ
                  Kontak #<span class="contact-faq-num">{{ $index + 1 }}</span></span>
                <div style="display:flex; align-items:center; gap:1rem;">
                  <label
                    style="display:flex; align-items:center; gap:.375rem; font-size:.75rem; font-weight:600; color:#475569; cursor:pointer;">
                    <input type="checkbox" name="contact_faq[{{ $index }}][show]" value="1" {{ ($faqItem['show'] ?? '1') == '1' ? 'checked' : '' }}> Tampilkan di Halaman Kontak
                  </label>
                  <button type="button" onclick="removeContactFaqRow(this)"
                    style="background:none; border:none; color:#0084ff; cursor:pointer; font-size:.8rem; font-weight:700; display:flex; align-items:center; gap:.25rem;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg> Hapus
                  </button>
                </div>
              </div>
              <div style="display:grid; grid-template-columns:1fr; gap:.75rem;">
                <div>
                  <label class="pm-label" style="font-size:.75rem;">Pertanyaan (Q)</label>
                  <input type="text" name="contact_faq[{{ $index }}][q]" class="pm-input"
                    value="{{ $faqItem['q'] ?? ($faqItem['question'] ?? '') }}" placeholder="Tuliskan pertanyaan...">
                </div>
                <div>
                  <label class="pm-label" style="font-size:.75rem;">Jawaban (A)</label>
                  <textarea name="contact_faq[{{ $index }}][a]" class="pm-input" rows="2"
                    placeholder="Tuliskan jawaban lengkap...">{{ $faqItem['a'] ?? ($faqItem['answer'] ?? '') }}</textarea>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

  </form>

  {{-- HERO SLIDE MODAL (ADD / EDIT) --}}
  <div class="pm-modal" id="hero-slide-modal">
    <div class="pm-modal-content">
      <div
        style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; padding-bottom:.75rem; border-bottom:1px solid #E2E8F0;">
        <h3 id="modal-title" style="font-size:1.1rem; font-weight:800; color:#0F172A; margin:0;">Tambah Hero Slide</h3>
        <button type="button" onclick="closeHeroModal()"
          style="background:none; border:none; color:#64748B; cursor:pointer; font-size:1.5rem; line-height:1;">&times;</button>
      </div>

      <form method="POST" action="{{ route('admin.hero_slides.store') }}" enctype="multipart/form-data"
        id="hero-slide-form">
        @csrf
        <input type="hidden" name="_method" id="hero-form-method" value="POST">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
          <div style="grid-column: span 2;">
            <label class="pm-label">Judul Utama Slide * (Gunakan Enter untuk buat 2 baris)</label>
            <textarea name="title" id="slide_title" class="pm-input" rows="2" required
              placeholder="Contoh: Solusi Konstruksi & Maintenance&#10;Transformator Terpercaya"></textarea>
          </div>
          <div>
            <label class="pm-label">Subtitle / Badge Tagline Atas</label>
            <input type="text" name="subtitle" id="slide_subtitle" class="pm-input"
              placeholder="Contoh: PT. Mardika Sarana Engineering">
          </div>
          <div>
            <label class="pm-label">Urutan Tampil (Order)</label>
            <input type="number" name="order" id="slide_order" class="pm-input" value="1" min="1" max="5">
          </div>
          <div style="grid-column: span 2;">
            <label class="pm-label">Deskripsi Ringkas Banner</label>
            <textarea name="description" id="slide_description" class="pm-input" rows="2"
              placeholder="Deskripsi singkat slide hero..."></textarea>
          </div>
          <div style="grid-column: span 2;">
            <label class="pm-label">Tag Chips (Pisahkan dengan koma)</label>
            <input type="text" name="tags" id="slide_tags" class="pm-input"
              placeholder="Maintenance Trafo, Filtrasi Minyak, Gardu Induk, ISO Certified">
          </div>
          <div style="grid-column: span 2;">
            <label class="pm-label">Gambar Slide Hero Desktop (WebP / JPG / PNG)</label>
            <div id="slide_img_preview" style="margin-bottom:.5rem; display:none;">
              <img id="slide_img_src" src="" style="max-height:120px; border-radius:10px; border:1px solid #E2E8F0;">
            </div>
            <input type="file" name="image" class="pm-input" accept="image/*">
            <div
              style="font-size:0.75rem; color:#64748B; margin-top:0.4rem; display:flex; align-items:center; gap:0.35rem; background:#F8FAFC; padding:0.5rem 0.75rem; border-radius:8px; border:1px solid #E2E8F0;">
              <svg width="14" height="14" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24"
                style="flex-shrink:0;">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="16" x2="12" y2="12" />
                <line x1="12" y1="8" x2="12.01" y2="8" />
              </svg>
              <span><strong>Rekomendasi Ukuran Banner Desktop:</strong> <strong>3448 x 914 px</strong> (Rasio ~3.77:1),
                maks 10MB.</span>
            </div>
          </div>

          <div style="grid-column: span 2;">
            <label class="pm-label">Gambar Banner Mobile (WebP / JPG / PNG) - (Opsional)</label>
            <div id="slide_img_mobile_preview" style="margin-bottom:.5rem; display:none;">
              <img id="slide_img_mobile_src" src=""
                style="max-height:120px; border-radius:10px; border:1px solid #E2E8F0;">
            </div>
            <input type="file" name="image_mobile" class="pm-input" accept="image/*">
            <div
              style="font-size:0.75rem; color:#64748B; margin-top:0.4rem; display:flex; align-items:center; gap:0.35rem; background:#F8FAFC; padding:0.5rem 0.75rem; border-radius:8px; border:1px solid #E2E8F0;">
              <svg width="14" height="14" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24"
                style="flex-shrink:0;">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="16" x2="12" y2="12" />
                <line x1="12" y1="8" x2="12.01" y2="8" />
              </svg>
              <span><strong>Rekomendasi Banner Mobile:</strong> <strong>1080 x 1080 px</strong> atau <strong>800 x 1000
                  px</strong> (Maks 10MB). Tampil khusus pada smartphone. Kosongkan jika ingin memakai banner
                desktop.</span>
            </div>
          </div>

          {{-- Hidden Stat fields (Deprecate stats on hero UI) --}}
          <input type="hidden" name="stat_1_value" id="slide_stat_1_value">
          <input type="hidden" name="stat_1_label" id="slide_stat_1_label">
          <input type="hidden" name="stat_2_value" id="slide_stat_2_value">
          <input type="hidden" name="stat_2_label" id="slide_stat_2_label">
          <input type="hidden" name="stat_3_value" id="slide_stat_3_value">
          <input type="hidden" name="stat_3_label" id="slide_stat_3_label">

          <div style="grid-column: span 2; display:flex; align-items:center; gap:.5rem;">
            <input type="checkbox" name="is_active" id="slide_is_active" value="1" checked
              style="width:18px; height:18px; cursor:pointer;">
            <label for="slide_is_active" style="font-size:.875rem; font-weight:700; color:#0F172A; cursor:pointer;">Status
              Aktif (Tampilkan slide di beranda)</label>
          </div>
        </div>

        <div
          style="display:flex; justify-content:flex-end; gap:.75rem; border-top:1px solid #E2E8F0; padding-top:1.25rem;">
          <button type="button" onclick="closeHeroModal()"
            style="padding:.6rem 1.2rem; font-size:.85rem; font-weight:700; background:#F1F5F9; color:#475569; border:none; border-radius:10px; cursor:pointer;">Batal</button>
          <button type="submit"
            style="padding:.6rem 1.5rem; font-size:.85rem; font-weight:700; background:#3B82F6; color:#ffffff; border:none; border-radius:10px; cursor:pointer; font-family:'Montserrat',sans-serif;">Simpan
            Slide</button>
        </div>
      </form>
    </div>
  </div>

  {{-- DELETE SLIDE FORM --}}
  <form id="delete-slide-form" method="POST" action="" style="display:none;">
    @csrf @method('DELETE')
  </form>

  <script>
    function switchMainTab(tabKey) {
      document.querySelectorAll('.pm-main-tab-btn').forEach(btn => btn.classList.remove('active'));
      const activeBtn = document.getElementById('main-tab-' + tabKey);
      if (activeBtn) activeBtn.classList.add('active');

      const pages = ['header', 'homepage', 'about', 'produk', 'artikel', 'kontak'];
      pages.forEach(p => {
        const el = document.getElementById('page-' + p);
        if (el) el.style.display = (p === tabKey) ? 'block' : 'none';
      });

      document.getElementById('active_tab_input').value = 'sect-' + tabKey;
    }

    function updateToggleBar(barId, statusId, isChecked) {
      const bar = document.getElementById(barId);
      const status = document.getElementById(statusId);
      if (!bar || !status) return;
      if (isChecked) {
        bar.classList.remove('is-hidden');
        status.classList.remove('off');
        status.classList.add('on');
        status.textContent = 'TAMPIL';
      } else {
        bar.classList.add('is-hidden');
        status.classList.remove('on');
        status.classList.add('off');
        status.textContent = 'HIDDEN';
      }
    }

    let headerMenuIndex = {{ isset($headerMenus) ? count($headerMenus) : 10 }};
    function addHeaderMenuItem() {
      const container = document.getElementById('header-menu-container');
      if (!container) return;
      const idx = headerMenuIndex++;
      const row = document.createElement('div');
      row.className = 'pm-menu-item-row';
      row.setAttribute('data-parent-idx', idx);
      row.setAttribute('data-sub-idx', '0');
      row.style.cssText = 'background:#F8FAFC; padding:0.9rem 1rem; border-radius:12px; border:1px solid #E2E8F0; display:flex; flex-direction:column; gap:0.75rem;';
      row.innerHTML = `
        <div style="display:grid; grid-template-columns: 2fr 2.6fr 1.1fr auto 40px; gap:0.75rem; align-items:end;">
          <div>
            <label class="pm-label" style="font-size:0.75rem;">Label Menu</label>
            <input type="text" name="header_menus[${idx}][label]" class="pm-input" value="" placeholder="Menu Baru">
          </div>
          <div>
            <label class="pm-label" style="font-size:0.75rem;">Tujuan Link / URL</label>
            <input type="text" name="header_menus[${idx}][url]" list="pm-header-url-suggestions" class="pm-input" value="#" placeholder="/halaman-tujuan">
          </div>
          <div>
            <label class="pm-label" style="font-size:0.75rem;">Status Tampil</label>
            <select name="header_menus[${idx}][show]" class="pm-input" style="padding:.75rem .5rem !important;">
              <option value="1" selected>Tampil</option>
              <option value="0">Sembunyi</option>
            </select>
          </div>
          <div>
            <button type="button" onclick="addHeaderSubmenuItem(this)"
              style="height:42px; padding:0 0.75rem; background:#EFF6FF; border:1px solid #BFDBFE; color:#1D4ED8; border-radius:10px; font-size:0.75rem; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:0.35rem; white-space:nowrap;"
              title="Tambah Submenu Dropdown">
              <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <line x1="12" y1="5" x2="12" y2="19" /><line x1="5" y1="12" x2="19" y2="12" />
              </svg>
              Dropdown
            </button>
          </div>
          <div>
            <button type="button" onclick="this.closest('.pm-menu-item-row').remove()"
              style="background:#F1F5F9; border:none; color:#334155; width:36px; height:42px; border-radius:10px; cursor:pointer; display:flex; align-items:center; justify-content:center;" title="Hapus Menu">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
          </div>
        </div>
        <div class="pm-submenu-list" style="display:none; flex-direction:column; gap:0.5rem; margin-left:1rem; padding-left:0.9rem; border-left:2px solid #CBD5E1;">
          <div style="font-size:0.7rem; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.06em;">
            Submenu Dropdown
          </div>
        </div>
      `;
      container.appendChild(row);
    }

    function addHeaderSubmenuItem(btn) {
      const parentRow = btn.closest('.pm-menu-item-row');
      if (!parentRow) return;
      const parentIdx = parentRow.getAttribute('data-parent-idx');
      let subIdx = parseInt(parentRow.getAttribute('data-sub-idx') || '0', 10);
      parentRow.setAttribute('data-sub-idx', subIdx + 1);

      const list = parentRow.querySelector('.pm-submenu-list');
      if (!list) return;
      list.style.display = 'flex';

      const subRow = document.createElement('div');
      subRow.className = 'pm-submenu-item-row';
      subRow.style.cssText = 'display:grid; grid-template-columns: 2fr 3fr 36px; gap:0.65rem; align-items:center; background:#FFFFFF; padding:0.55rem 0.75rem; border-radius:8px; border:1px solid #E2E8F0;';
      subRow.innerHTML = `
        <input type="text" name="header_menus[${parentIdx}][children][${subIdx}][label]" class="pm-input"
          value="" placeholder="Nama Dropdown (mis: Purifikasi Oil)" style="padding:0.5rem 0.7rem !important; font-size:0.8125rem !important;">
        <input type="text" name="header_menus[${parentIdx}][children][${subIdx}][url]" list="pm-header-url-suggestions" class="pm-input"
          value="" placeholder="/product/... atau https://..." style="padding:0.5rem 0.7rem !important; font-size:0.8125rem !important;">
        <button type="button" onclick="removeHeaderSubmenuItem(this)"
          style="background:#FEF2F2; border:1px solid #FECACA; color:#0084ff; width:34px; height:34px; border-radius:8px; cursor:pointer; display:flex; align-items:center; justify-content:center;"
          title="Hapus Dropdown">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <line x1="18" y1="6" x2="6" y2="18" /><line x1="6" y1="6" x2="18" y2="18" />
          </svg>
        </button>
      `;
      list.appendChild(subRow);
      subRow.querySelector('input')?.focus();
    }

    function removeHeaderSubmenuItem(btn) {
      const subRow = btn.closest('.pm-submenu-item-row');
      const list = btn.closest('.pm-submenu-list');
      if (subRow) subRow.remove();
      if (list && list.querySelectorAll('.pm-submenu-item-row').length === 0) {
        list.style.display = 'none';
      }
    }

    let seoFaqIndex = {{ isset($seoFaqs) ? count($seoFaqs) : 10 }};
    function addFaqSchemaItem() {
      const container = document.getElementById('seo-faq-container');
      if (!container) return;
      const row = document.createElement('div');
      row.className = 'pm-faq-item-row';
      row.style.cssText = 'background:#F8FAFC; padding:1rem; border-radius:14px; border:1px solid #E2E8F0; display:flex; flex-direction:column; gap:0.75rem;';
      row.innerHTML = `
                  <div style="display:grid; grid-template-columns: 1fr 120px 40px; gap:0.75rem; align-items:center;">
                    <div>
                      <label class="pm-label" style="font-size:0.75rem;">Pertanyaan (Question)</label>
                      <input type="text" name="seo_faq_json[${seoFaqIndex}][question]" class="pm-input" value="" placeholder="Pertanyaan FAQ Baru">
                    </div>
                    <div>
                      <label class="pm-label" style="font-size:0.75rem;">Status</label>
                      <select name="seo_faq_json[${seoFaqIndex}][show]" class="pm-input" style="padding:.75rem .5rem !important;">
                        <option value="1" selected>Tampil</option>
                        <option value="0">Sembunyi</option>
                      </select>
                    </div>
                    <div style="padding-top:1.25rem;">
                      <button type="button" onclick="this.closest('.pm-faq-item-row').remove()"
                        style="background:#F1F5F9; border:none; color:#334155; width:36px; height:36px; border-radius:10px; cursor:pointer; display:flex; align-items:center; justify-content:center;" title="Hapus FAQ">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                      </button>
                    </div>
                  </div>
                  <div>
                    <label class="pm-label" style="font-size:0.75rem;">Jawaban (Answer)</label>
                    <textarea name="seo_faq_json[${seoFaqIndex}][answer]" class="pm-input" rows="2" placeholder="Jawaban lengkap FAQ"></textarea>
                  </div>
                `;
      container.appendChild(row);
      seoFaqIndex++;
    }

    let contactFaqIndex = {{ isset($contactFaqsArr) ? count($contactFaqsArr) : 10 }};
    function addContactFaqItem() {
      const container = document.getElementById('contact-faq-list-container');
      if (!container) return;

      const rowCount = container.querySelectorAll('.contact-faq-item-row').length;
      if (rowCount >= 5) {
        alert('Maksimal 5 FAQ untuk halaman kontak.');
        return;
      }

      const row = document.createElement('div');
      row.className = 'contact-faq-item-row';
      row.style.cssText = 'background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:1.25rem; position:relative;';
      row.innerHTML = `
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.75rem;">
                <span style="font-size:.75rem; font-weight:800; color:#475569; text-transform:uppercase; letter-spacing:.05em;">FAQ Kontak #<span class="contact-faq-num">${rowCount + 1}</span></span>
                <div style="display:flex; align-items:center; gap:1rem;">
                  <label style="display:flex; align-items:center; gap:.375rem; font-size:.75rem; font-weight:600; color:#475569; cursor:pointer;">
                    <input type="checkbox" name="contact_faq[${contactFaqIndex}][show]" value="1" checked> Tampilkan di Halaman Kontak
                  </label>
                  <button type="button" onclick="removeContactFaqRow(this)" style="background:none; border:none; color:#0084ff; cursor:pointer; font-size:.8rem; font-weight:700; display:flex; align-items:center; gap:.25rem;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg> Hapus
                  </button>
                </div>
              </div>
              <div style="display:grid; grid-template-columns:1fr; gap:.75rem;">
                <div>
                  <label class="pm-label" style="font-size:.75rem;">Pertanyaan (Q)</label>
                  <input type="text" name="contact_faq[${contactFaqIndex}][q]" class="pm-input" value="" placeholder="Tuliskan pertanyaan...">
                </div>
                <div>
                  <label class="pm-label" style="font-size:.75rem;">Jawaban (A)</label>
                  <textarea name="contact_faq[${contactFaqIndex}][a]" class="pm-input" rows="2" placeholder="Tuliskan jawaban lengkap..."></textarea>
                </div>
              </div>
            `;
      container.appendChild(row);
      contactFaqIndex++;
      updateContactFaqNumbers();
    }

    function removeContactFaqRow(btn) {
      btn.closest('.contact-faq-item-row').remove();
      updateContactFaqNumbers();
    }

    function updateContactFaqNumbers() {
      const container = document.getElementById('contact-faq-list-container');
      if (!container) return;
      const rows = container.querySelectorAll('.contact-faq-item-row');
      rows.forEach((r, idx) => {
        const numEl = r.querySelector('.contact-faq-num');
        if (numEl) numEl.innerText = idx + 1;
      });
    }

    function switchSubTab(subKey) {
      document.querySelectorAll('.pm-sub-tab-btn').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.sub-tab-content').forEach(content => content.style.display = 'none');

      const subBtn = document.getElementById('sub-btn-' + subKey);
      if (subBtn) subBtn.classList.add('active');
      const subContent = document.getElementById('sub-' + subKey);
      if (subContent) subContent.style.display = 'block';
      document.getElementById('active_tab_input').value = subKey;
    }

    function toggleGradBuilder(prefix) {
      const selectEl = document.getElementById(prefix + '_bg_type');
      const solidWrap = document.getElementById(prefix + '_solid_wrap');
      const gradWrap = document.getElementById(prefix + '_grad_wrap');
      if (!selectEl || !solidWrap || !gradWrap) return;

      if (selectEl.value === 'gradient') {
        solidWrap.style.display = 'none';
        gradWrap.style.display = 'block';
        updateGradResult(prefix);
      } else {
        solidWrap.style.display = 'block';
        gradWrap.style.display = 'none';
      }
    }

    function syncGradColor(prefix, num, val) {
      const picker = document.getElementById(prefix + '_c' + num + '_picker');
      const txt = document.getElementById(prefix + '_c' + num + '_txt');
      if (picker) picker.value = val;
      if (txt) txt.value = val;
      updateGradResult(prefix);
    }

    function updateGradResult(prefix) {
      const c1 = document.getElementById(prefix + '_c1_txt')?.value || '#0F172A';
      const c2 = document.getElementById(prefix + '_c2_txt')?.value || '#1E293B';
      const dir = document.getElementById(prefix + '_grad_dir')?.value || '135deg';

      let gradStr = '';
      if (dir === 'radial') {
        gradStr = `radial-gradient(circle at center, ${c1} 0%, ${c2} 100%)`;
      } else {
        gradStr = `linear-gradient(${dir}, ${c1} 0%, ${c2} 100%)`;
      }

      const inputEl = document.getElementById(prefix + '_bg_gradient');
      const previewEl = document.getElementById(prefix + '_bg_preview');
      if (inputEl) inputEl.value = gradStr;
      if (previewEl) previewEl.style.background = gradStr;
    }

    function applyGradPreset(prefix, c1, c2, dir) {
      if (!dir) dir = '135deg';
      const p1 = document.getElementById(prefix + '_c1_picker');
      const t1 = document.getElementById(prefix + '_c1_txt');
      const p2 = document.getElementById(prefix + '_c2_picker');
      const t2 = document.getElementById(prefix + '_c2_txt');
      const d = document.getElementById(prefix + '_grad_dir');

      if (p1) p1.value = c1;
      if (t1) t1.value = c1;
      if (p2) p2.value = c2;
      if (t2) t2.value = c2;
      if (d) d.value = dir;

      updateGradResult(prefix);
    }

    function openAddModal() {
      document.getElementById('modal-title').innerText = 'Tambah Hero Slide Baru';
      var form = document.getElementById('hero-slide-form');
      form.action = "{{ route('admin.hero_slides.store') }}";
      document.getElementById('hero-form-method').value = 'POST';

      document.getElementById('slide_title').value = '';
      document.getElementById('slide_subtitle').value = '';
      document.getElementById('slide_order').value = '1';
      document.getElementById('slide_description').value = '';
      document.getElementById('slide_tags').value = '';
      document.getElementById('slide_stat_1_value').value = '640+';
      document.getElementById('slide_stat_1_label').value = 'Projects Completed';
      document.getElementById('slide_stat_2_value').value = '25+';
      document.getElementById('slide_stat_2_label').value = 'Years of Experience';
      document.getElementById('slide_stat_3_value').value = '450+';
      document.getElementById('slide_stat_3_label').value = 'Happy Customers';
      document.getElementById('slide_is_active').checked = true;
      document.getElementById('slide_img_preview').style.display = 'none';
      document.getElementById('slide_img_mobile_preview').style.display = 'none';

      document.getElementById('hero-slide-modal').classList.add('active');
    }

    function openEditModal(slide) {
      document.getElementById('modal-title').innerText = 'Edit Hero Slide #' + slide.id;
      var form = document.getElementById('hero-slide-form');
      form.action = "/admin/hero-slides/" + slide.id;
      document.getElementById('hero-form-method').value = 'PUT';

      document.getElementById('slide_title').value = slide.title || '';
      document.getElementById('slide_subtitle').value = slide.subtitle || '';
      document.getElementById('slide_order').value = slide.order || 0;
      document.getElementById('slide_description').value = slide.description || '';
      document.getElementById('slide_tags').value = slide.tags || '';
      document.getElementById('slide_stat_1_value').value = slide.stat_1_value || '';
      document.getElementById('slide_stat_1_label').value = slide.stat_1_label || '';
      document.getElementById('slide_stat_2_value').value = slide.stat_2_value || '';
      document.getElementById('slide_stat_2_label').value = slide.stat_2_label || '';
      document.getElementById('slide_stat_3_value').value = slide.stat_3_value || '';
      document.getElementById('slide_stat_3_label').value = slide.stat_3_label || '';
      document.getElementById('slide_is_active').checked = !!slide.is_active;

      if (slide.image) {
        document.getElementById('slide_img_src').src = "/storage/" + slide.image;
        document.getElementById('slide_img_preview').style.display = 'block';
      } else {
        document.getElementById('slide_img_preview').style.display = 'none';
      }

      if (slide.image_mobile) {
        document.getElementById('slide_img_mobile_src').src = "/storage/" + slide.image_mobile;
        document.getElementById('slide_img_mobile_preview').style.display = 'block';
      } else {
        document.getElementById('slide_img_mobile_preview').style.display = 'none';
      }

      document.getElementById('hero-slide-modal').classList.add('active');
    }

    function closeHeroModal() {
      document.getElementById('hero-slide-modal').classList.remove('active');
    }

    function confirmDeleteSlide(slideId) {
      if (confirm('Yakin ingin menghapus slide ini?')) {
        var form = document.getElementById('delete-slide-form');
        form.action = "/admin/hero-slides/" + slideId;
        form.submit();
      }
    }
  </script>

@endsection