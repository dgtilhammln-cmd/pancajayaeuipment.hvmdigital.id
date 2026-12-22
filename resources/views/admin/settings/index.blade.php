@extends('layouts.admin')
@section('title', 'Pengaturan Situs')
@section('page-title', 'Pengaturan Situs')

@section('content')
@php
    $g = fn(string $key, string $default = '') => \App\Models\Setting::get($key, $default);
    $appUrl = rtrim(\App\Models\Setting::getAppUrl(), '/');

    $defaultLlms = <<<'TXT'
# Panca Jaya Equipment
> Distributor resmi peralatan bengkel otomotif, car lift, mesin spooring 3D, wheel balancer, tire changer, dan perlengkapan workshop terpercaya di Indonesia sejak 2004.

## Informasi Utama
- Website: https://pancajayaequipment.com
- Alamat: Jl. Ambengan 1P-Q, Surabaya, Jawa Timur
- Fokus Produk: Two Post Lift, Four Post Lift, Scissor Lift, Mesin Spooring 3D, Wheel Balancer, Tyre Changer, ATF Exchanger, Kompresor & Perlengkapan Bengkel Resmi.
TXT;

    $seoPages = [
        'home'     => ['label' => 'Beranda (Home)', 'title_ph' => 'Panca Jaya Equipment | Distributor Peralatan Bengkel Resmi', 'desc_ph' => 'Distributor resmi peralatan bengkel otomotif modern di Indonesia sejak 2004.'],
        'about'    => ['label' => 'Tentang Kami', 'title_ph' => 'Tentang Panca Jaya Equipment | Sejak 2004', 'desc_ph' => 'Profil perusahaan distributor peralatan bengkel ATPM, dealer resmi, dan bengkel umum.'],
        'services' => ['label' => 'Katalog Produk', 'title_ph' => 'Katalog Peralatan Bengkel Lengkap | Panca Jaya Equipment', 'desc_ph' => 'Temukan car lift, mesin spooring, tire changer, wheel balancer, dan alat servis berkala.'],
        'articles' => ['label' => 'Artikel & Panduan', 'title_ph' => 'Artikel & Panduan Peralatan Bengkel | Panca Jaya Equipment', 'desc_ph' => 'Tips memilih peralatan bengkel, panduan perawatan alat, dan edukasi teknis otomotif.'],
        'contact'  => ['label' => 'Kontak Kami', 'title_ph' => 'Hubungi Panca Jaya Equipment | Konsultasi Alat Bengkel', 'desc_ph' => 'Hubungi tim marketing & teknis Panca Jaya Equipment untuk penawaran alat bengkel.'],
    ];

    $socials = [
        'wa'        => ['label' => 'WhatsApp',  'placeholder' => 'https://wa.me/6282134000565', 'color' => '#16a34a'],
        'instagram' => ['label' => 'Instagram', 'placeholder' => 'https://instagram.com/pancajayaequipment', 'color' => '#e1306c'],
        'tiktok'    => ['label' => 'TikTok',    'placeholder' => 'https://tiktok.com/@pancajayaequipment', 'color' => '#0f172a'],
        'facebook'  => ['label' => 'Facebook',  'placeholder' => 'https://facebook.com/pancajayaequipment', 'color' => '#1877f2'],
        'linkedin'  => ['label' => 'LinkedIn',  'placeholder' => 'https://linkedin.com/company/panca-jaya-equipment', 'color' => '#0a66c2'],
        'youtube'   => ['label' => 'YouTube',   'placeholder' => 'https://youtube.com/@pancajayaequipment', 'color' => '#dc2626'],
        'twitter'   => ['label' => 'X / Twitter', 'placeholder' => 'https://x.com/pancajayaequip', 'color' => '#0f172a'],
    ];
@endphp

<style>
.pj-settings-wrap {
    max-width: 1120px;
    margin: 0 auto;
    padding-bottom: 5.5rem;
}

.pj-settings-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.pj-settings-subtitle {
    margin: 0.25rem 0 0;
    font-size: 0.875rem;
    color: #64748b;
}

.pj-tabs-nav {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: #ffffff;
    padding: 0.4rem;
    border-radius: 16px;
    border: 1px solid #eef2f7;
    box-shadow: 0 2px 16px rgba(15, 23, 42, 0.04);
    margin-bottom: 1.5rem;
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.pj-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.65rem 1.15rem;
    border-radius: 12px;
    border: none;
    background: transparent;
    color: #64748b;
    font-size: 0.875rem;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.2s ease;
}

.pj-tab-btn:hover {
    color: #0f172a;
    background: #f8fafc;
}

.pj-tab-btn.active {
    background: #0f172a;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.16);
}

.pj-tab-panel {
    display: none;
    flex-direction: column;
    gap: 1.25rem;
}

.pj-tab-panel.active {
    display: flex;
}

.pj-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #eef2f7;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.04);
    padding: 1.5rem;
}

.pj-card-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 1rem;
    padding-bottom: 1rem;
    margin-bottom: 1.25rem;
    border-bottom: 1px solid #f1f5f9;
}

.pj-card-title {
    margin: 0;
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 0.55rem;
}

.pj-card-title .pj-dot {
    width: 9px;
    height: 9px;
    border-radius: 999px;
    background: #0084FF;
    flex-shrink: 0;
}

.pj-card-desc {
    margin: 0.25rem 0 0;
    font-size: 0.8125rem;
    color: #64748b;
}

.pj-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem 1.25rem;
}

.pj-col-full {
    grid-column: 1 / -1;
}

.pj-field {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.pj-label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}

.pj-label {
    font-size: 0.8125rem;
    font-weight: 600;
    color: #334155;
}

.pj-counter {
    font-size: 0.75rem;
    font-weight: 600;
    color: #94a3b8;
}

.pj-counter.warn {
    color: #d97706;
}

.pj-counter.over {
    color: #dc2626;
}

.pj-input,
.pj-textarea {
    width: 100%;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.68rem 0.9rem;
    font-size: 0.875rem;
    color: #0f172a;
    background: #f8fafc;
    transition: border-color 0.2s, background-color 0.2s, box-shadow 0.2s;
    box-sizing: border-box;
}

.pj-input:focus,
.pj-textarea:focus {
    outline: none;
    background: #ffffff;
    border-color: #0084FF;
    box-shadow: 0 0 0 4px rgba(0, 132, 255, 0.1);
}

.pj-textarea {
    resize: vertical;
    min-height: 88px;
    line-height: 1.5;
}

.pj-textarea-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.8125rem;
    min-height: 120px;
}

.pj-hint {
    font-size: 0.75rem;
    color: #64748b;
    line-height: 1.45;
}

.pj-upload-box {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.85rem 1rem;
    border: 1.5px dashed #cbd5e1;
    border-radius: 14px;
    background: #f8fafc;
}

.pj-upload-preview {
    width: 64px;
    height: 64px;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

.pj-upload-preview img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.pj-upload-meta {
    flex: 1;
    min-width: 0;
}

.pj-upload-meta input[type="file"] {
    width: 100%;
    font-size: 0.8125rem;
    color: #475569;
}

.pj-seo-links {
    display: flex;
    flex-wrap: wrap;
    gap: 0.65rem;
}

.pj-seo-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.5rem 0.9rem;
    border-radius: 999px;
    background: #f1f5f9;
    color: #0f172a;
    font-size: 0.8125rem;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.2s, color 0.2s;
}

.pj-seo-chip:hover {
    background: #e0f2fe;
    color: #0284c7;
}

.pj-meta-group {
    padding: 1rem;
    border-radius: 14px;
    background: #f8fafc;
    border: 1px solid #eef2f7;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.pj-meta-group-title {
    font-size: 0.875rem;
    font-weight: 700;
    color: #0f172a;
}

.pj-info-banner {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: 1rem 1.25rem;
    border-radius: 16px;
    background: #f0f9ff;
    border: 1px solid #bae6fd;
}

.pj-info-banner-text {
    font-size: 0.85rem;
    color: #0c4a6e;
    line-height: 1.5;
}

.pj-btn-outline {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.55rem 1rem;
    border-radius: 10px;
    background: #ffffff;
    border: 1px solid #bae6fd;
    color: #0284c7;
    font-size: 0.8125rem;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
}

.pj-btn-outline:hover {
    background: #0284c7;
    color: #ffffff;
}

.pj-social-row {
    display: grid;
    grid-template-columns: 160px minmax(0, 1fr);
    align-items: center;
    gap: 0.85rem;
    padding: 0.75rem 0.9rem;
    border-radius: 14px;
    background: #f8fafc;
    border: 1px solid #eef2f7;
}

.pj-social-toggle {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    font-size: 0.85rem;
    font-weight: 600;
    color: #0f172a;
    cursor: pointer;
    user-select: none;
}

.pj-social-toggle input[type="checkbox"] {
    width: 17px;
    height: 17px;
    accent-color: #0084FF;
    cursor: pointer;
}

.pj-badge-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.3rem 0.75rem;
    border-radius: 999px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 0.75rem;
    font-weight: 700;
}

.pj-save-bar {
    position: sticky;
    bottom: 1rem;
    z-index: 30;
    margin-top: 1.5rem;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 0.85rem 1.25rem;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.pj-save-note {
    font-size: 0.8125rem;
    color: #64748b;
}

.pj-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.72rem 1.5rem;
    border: none;
    border-radius: 12px;
    background: #0084FF;
    color: #ffffff;
    font-size: 0.875rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0, 132, 255, 0.28);
    transition: transform 0.15s ease, background-color 0.2s ease;
}

.pj-btn-primary:hover {
    background: #0070d9;
    transform: translateY(-1px);
}

.pj-alert {
    padding: 0.9rem 1.15rem;
    border-radius: 14px;
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 1.25rem;
}

.pj-alert-success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
}

.pj-alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}

@media (max-width: 768px) {
    .pj-card {
        padding: 1.1rem;
        border-radius: 16px;
    }

    .pj-grid-2,
    .pj-social-row {
        grid-template-columns: 1fr;
    }

    .pj-tabs-nav {
        width: 100%;
    }

    .pj-save-bar {
        flex-direction: column;
        align-items: stretch;
        bottom: 0.65rem;
    }

    .pj-save-note {
        text-align: center;
    }

    .pj-btn-primary {
        width: 100%;
    }
}
</style>

<div class="pj-settings-wrap">
    <div class="pj-settings-header">
        <div>
            <p class="pj-settings-subtitle">Kelola identitas perusahaan, SEO, script pelacakan, kontak utama, dan media sosial dari satu sumber terpusat.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="pj-alert pj-alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="pj-alert pj-alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="pj-tabs-nav" role="tablist" aria-label="Tab Pengaturan Situs">
        <button type="button" class="pj-tab-btn active" data-tab="general" role="tab" aria-selected="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.79 1 1.51 1H21a2 2 0 1 1 0 4h-.09c-.72 0-1.25.4-1.51 1z"/></svg>
            Umum
        </button>
        <button type="button" class="pj-tab-btn" data-tab="seo" role="tab" aria-selected="false">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            SEO &amp; Head Scripts
        </button>
        <button type="button" class="pj-tab-btn" data-tab="contact" role="tab" aria-selected="false">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            Kontak &amp; Sosmed
        </button>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf

        {{-- ================= TAB 1: UMUM ================= --}}
        <div class="pj-tab-panel active" id="tab-general" role="tabpanel">
            <div class="pj-card">
                <div class="pj-card-head">
                    <div>
                        <h2 class="pj-card-title"><span class="pj-dot"></span>Identitas Perusahaan</h2>
                        <p class="pj-card-desc">Digunakan pada header, footer, copyright, dan metadata entitas.</p>
                    </div>
                </div>

                <div class="pj-grid-2">
                    <div class="pj-field">
                        <label class="pj-label" for="company_name">Nama Perusahaan</label>
                        <input class="pj-input" id="company_name" type="text" name="company_name" value="{{ $g('company_name', 'Panca Jaya Equipment') }}" placeholder="Panca Jaya Equipment">
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="founding_year">Tahun Berdiri</label>
                        <input class="pj-input" id="founding_year" type="text" name="founding_year" value="{{ $g('founding_year', '2004') }}" placeholder="2004">
                    </div>

                    <div class="pj-field pj-col-full">
                        <label class="pj-label" for="company_tagline">Tagline Perusahaan</label>
                        <input class="pj-input" id="company_tagline" type="text" name="company_tagline" value="{{ $g('company_tagline', 'Distributor Resmi Peralatan Bengkel Otomotif') }}" placeholder="Distributor Resmi Peralatan Bengkel Otomotif">
                    </div>

                    <div class="pj-field pj-col-full">
                        <label class="pj-label" for="footer_desc">Deskripsi Singkat Footer</label>
                        <textarea class="pj-textarea" id="footer_desc" name="footer_desc" placeholder="Deskripsi singkat perusahaan di footer...">{{ $g('footer_desc') }}</textarea>
                    </div>

                    <div class="pj-field pj-col-full">
                        <label class="pj-label" for="copyright">Teks Copyright</label>
                        <input class="pj-input" id="copyright" type="text" name="copyright" value="{{ $g('copyright', '© ' . date('Y') . ' Panca Jaya Equipment. All Rights Reserved.') }}">
                    </div>
                </div>
            </div>

            <div class="pj-card">
                <div class="pj-card-head">
                    <div>
                        <h2 class="pj-card-title"><span class="pj-dot"></span>Logo &amp; Favicon</h2>
                        <p class="pj-card-desc">Unggah file gambar baru untuk mengganti logo utama atau ikon tab browser.</p>
                    </div>
                </div>

                <div class="pj-grid-2">
                    <div class="pj-field">
                        <label class="pj-label" for="logo">Logo Website</label>
                        <div class="pj-upload-box">
                            <div class="pj-upload-preview">
                                @if ($g('logo'))
                                    @php $logoPath = ltrim($g('logo'), '/'); $logoVer = file_exists(public_path('storage/' . $logoPath)) ? filemtime(public_path('storage/' . $logoPath)) : time(); @endphp
                                    <img src="{{ asset('storage/' . $logoPath) }}?v={{ $logoVer }}" alt="Logo saat ini">
                                @else
                                    <span class="pj-hint">Logo</span>
                                @endif
                            </div>
                            <div class="pj-upload-meta">
                                <input id="logo" type="file" name="logo" accept="image/*">
                                <div class="pj-hint" style="margin-top:0.35rem;">Format PNG/WEBP transparan disarankan.</div>
                            </div>
                        </div>
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="favicon">Favicon Browser</label>
                        <div class="pj-upload-box">
                            <div class="pj-upload-preview">
                                @if ($g('favicon'))
                                    @php $favPath = ltrim($g('favicon'), '/'); $favVer = file_exists(public_path('storage/' . $favPath)) ? filemtime(public_path('storage/' . $favPath)) : time(); @endphp
                                    <img src="{{ asset('storage/' . $favPath) }}?v={{ $favVer }}" alt="Favicon saat ini">
                                @else
                                    <span class="pj-hint">Icon</span>
                                @endif
                            </div>
                            <div class="pj-upload-meta">
                                <input id="favicon" type="file" name="favicon" accept="image/*,.ico">
                                <div class="pj-hint" style="margin-top:0.35rem;">Ukuran ideal 64x64 px (PNG/ICO).</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pj-card">
                <div class="pj-card-head">
                    <div>
                        <h2 class="pj-card-title"><span class="pj-dot"></span>Alamat Kantor (Single Source of Truth)</h2>
                        <p class="pj-card-desc">Tersinkronisasi otomatis ke topbar, footer, halaman kontak, dan schema JSON-LD.</p>
                    </div>
                </div>

                <div class="pj-grid-2">
                    <div class="pj-field pj-col-full">
                        <label class="pj-label" for="address_street">Alamat Singkat (Topbar &amp; Ringkas)</label>
                        <input class="pj-input" id="address_street" type="text" name="address_street" value="{{ $g('address_street', 'Jl. Ambengan 1P-Q, Surabaya') }}" placeholder="Jl. Ambengan 1P-Q, Surabaya">
                    </div>

                    <div class="pj-field pj-col-full">
                        <label class="pj-label" for="address_full">Alamat Lengkap (Footer, Kontak &amp; Schema)</label>
                        <textarea class="pj-textarea" id="address_full" name="address_full" placeholder="Jl. Ambengan 1P-Q, Ketabang, Kec. Genteng, Surabaya, Jawa Timur 60272">{{ $g('address_full', 'Jl. Ambengan 1P-Q, Surabaya, Jawa Timur') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= TAB 2: SEO & HEAD SCRIPTS ================= --}}
        <div class="pj-tab-panel" id="tab-seo" role="tabpanel">
            <div class="pj-card">
                <div class="pj-card-head">
                    <div>
                        <h2 class="pj-card-title"><span class="pj-dot"></span>Domain &amp; Konfigurasi Utama</h2>
                        <p class="pj-card-desc">Mengatur canonical URL, Open Graph, dan endpoint teknis mesin pencari.</p>
                    </div>
                </div>

                <div class="pj-grid-2">
                    <div class="pj-field">
                        <label class="pj-label" for="app_url">Domain / Base URL (APP_URL)</label>
                        <input class="pj-input" id="app_url" type="url" name="app_url" value="{{ $g('app_url', config('app.url')) }}" placeholder="https://pancajayaequipment.com">
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="app_name">Nama Aplikasi (APP_NAME)</label>
                        <input class="pj-input" id="app_name" type="text" name="app_name" value="{{ $g('app_name', config('app.name', 'Panca Jaya Equipment')) }}" placeholder="Panca Jaya Equipment">
                    </div>

                    <div class="pj-field pj-col-full">
                        <span class="pj-label">Endpoint SEO Aktif</span>
                        <div class="pj-seo-links">
                            <a href="{{ $appUrl }}/sitemap.xml" target="_blank" rel="noopener" class="pj-seo-chip">sitemap.xml ↗</a>
                            <a href="{{ $appUrl }}/robots.txt" target="_blank" rel="noopener" class="pj-seo-chip">robots.txt ↗</a>
                            <a href="{{ $appUrl }}/llms.txt" target="_blank" rel="noopener" class="pj-seo-chip">llms.txt ↗</a>
                        </div>
                    </div>

                    <div class="pj-field pj-col-full">
                        <label class="pj-label" for="llms_txt">Konten <code>/llms.txt</code> (AI / GEO Readiness)</label>
                        <textarea class="pj-textarea pj-textarea-code" id="llms_txt" name="llms_txt" rows="7">{{ $g('llms_txt', $defaultLlms) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="pj-card">
                <div class="pj-card-head">
                    <div>
                        <h2 class="pj-card-title"><span class="pj-dot"></span>Integrasi Google &amp; OG Image Default</h2>
                        <p class="pj-card-desc">ID pelacakan analitik dan gambar cadangan saat halaman dibagikan.</p>
                    </div>
                </div>

                <div class="pj-grid-2">
                    <div class="pj-field">
                        <label class="pj-label" for="google_analytics_id">Google Analytics (GA4 ID)</label>
                        <input class="pj-input" id="google_analytics_id" type="text" name="google_analytics_id" value="{{ $g('google_analytics_id') }}" placeholder="G-XXXXXXXXXX">
                        <span class="pj-hint">Kosongkan jika GA4 sudah dipasang di dalam container GTM (mencegah double-tracking).</span>
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="google_tag_manager_id">Google Tag Manager ID</label>
                        <input class="pj-input" id="google_tag_manager_id" type="text" name="google_tag_manager_id" value="{{ $g('google_tag_manager_id') }}" placeholder="GTM-XXXXXXX">
                        <span class="pj-hint">Format: <code>GTM-XXXXXXX</code>. Otomatis terpasang di &lt;head&gt; &amp; &lt;body&gt;.</span>
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="google_search_console">Google Search Console Verification</label>
                        <input class="pj-input" id="google_search_console" type="text" name="google_search_console" value="{{ $g('google_search_console') }}" placeholder="Kode meta content verifikasi">
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="meta_pixel_id">Meta Pixel ID (Facebook / IG Ads)</label>
                        <input class="pj-input" id="meta_pixel_id" type="text" name="meta_pixel_id" value="{{ $g('meta_pixel_id') }}" placeholder="123456789012345">
                        <span class="pj-hint">Angka 10–20 digit. Otomatis melacak PageView, ViewContent produk &amp; Lead WA/Form.</span>
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="google_ads_id">Google Ads Tag ID</label>
                        <input class="pj-input" id="google_ads_id" type="text" name="google_ads_id" value="{{ $g('google_ads_id') }}" placeholder="AW-XXXXXXXXXX">
                        <span class="pj-hint">Berbagi 1 script <code>gtag.js</code> dengan GA4 tanpa bentrok / double-load.</span>
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="google_ads_conversion_label">Google Ads Conversion Label (Opsional)</label>
                        <input class="pj-input" id="google_ads_conversion_label" type="text" name="google_ads_conversion_label" value="{{ $g('google_ads_conversion_label') }}" placeholder="AbCdEfGhIjKlMnOpQr">
                        <span class="pj-hint">Dipakai saat event konversi Lead (WA / Form Kontak) terkirim.</span>
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="og_image_default">Default OG Image (1200×630 px)</label>
                        <div class="pj-upload-box">
                            <div class="pj-upload-preview">
                                @if ($g('og_image_default'))
                                    <img src="{{ asset('storage/' . ltrim($g('og_image_default'), '/')) }}" alt="OG Image default">
                                @else
                                    <span class="pj-hint">OG</span>
                                @endif
                            </div>
                            <div class="pj-upload-meta">
                                <input id="og_image_default" type="file" name="og_image_default" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pj-card">
                <div class="pj-card-head">
                    <div>
                        <h2 class="pj-card-title"><span class="pj-dot"></span>Meta Title &amp; Description per Halaman</h2>
                        <p class="pj-card-desc">Disarankan Title ≤ 60 karakter dan Description ≤ 160 karakter.</p>
                    </div>
                </div>

                <div class="pj-grid-2">
                    @foreach ($seoPages as $slug => $meta)
                        <div class="pj-meta-group {{ $slug === 'home' ? 'pj-col-full' : '' }}">
                            <div class="pj-meta-group-title">{{ $meta['label'] }}</div>

                            <div class="pj-field">
                                <div class="pj-label-row">
                                    <label class="pj-label" for="meta_title_{{ $slug }}">Meta Title</label>
                                    <span class="pj-counter" data-counter-for="meta_title_{{ $slug }}" data-limit="60">0 / 60</span>
                                </div>
                                <input class="pj-input js-char-watch" id="meta_title_{{ $slug }}" type="text" name="meta_title_{{ $slug }}" value="{{ $g('meta_title_' . $slug) }}" placeholder="{{ $meta['title_ph'] }}">
                            </div>

                            <div class="pj-field">
                                <div class="pj-label-row">
                                    <label class="pj-label" for="meta_desc_{{ $slug }}">Meta Description</label>
                                    <span class="pj-counter" data-counter-for="meta_desc_{{ $slug }}" data-limit="160">0 / 160</span>
                                </div>
                                <textarea class="pj-textarea js-char-watch" id="meta_desc_{{ $slug }}" name="meta_desc_{{ $slug }}" rows="2" placeholder="{{ $meta['desc_ph'] }}">{{ $g('meta_desc_' . $slug) }}</textarea>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pj-card">
                <div class="pj-card-head">
                    <div>
                        <h2 class="pj-card-title"><span class="pj-dot"></span>Custom Head &amp; Body Scripts</h2>
                        <p class="pj-card-desc">Sisipkan kode pixel, chat widget, atau tag pihak ketiga dengan hati-hati.</p>
                    </div>
                </div>

                <div class="pj-grid-2">
                    <div class="pj-field">
                        <label class="pj-label" for="head_scripts">Scripts di dalam <code>&lt;head&gt;</code></label>
                        <textarea class="pj-textarea pj-textarea-code" id="head_scripts" name="head_scripts" placeholder="<!-- Meta Pixel / custom head script -->">{{ $g('head_scripts') }}</textarea>
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="body_scripts">Scripts sebelum <code>&lt;/body&gt;</code></label>
                        <textarea class="pj-textarea pj-textarea-code" id="body_scripts" name="body_scripts" placeholder="<!-- Custom body script -->">{{ $g('body_scripts') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= TAB 3: KONTAK & SOSMED ================= --}}
        <div class="pj-tab-panel" id="tab-contact" role="tabpanel">
            <div class="pj-info-banner">
                <div class="pj-info-banner-text">
                    <strong>Nomor WhatsApp Marketing &amp; Auto-Rotasi Lead</strong> dikelola terpisah agar tidak terjadi duplikasi data.
                </div>
                <a href="{{ route('admin.wa.index') }}" class="pj-btn-outline">Kelola Nomor WhatsApp →</a>
            </div>

            <div class="pj-card">
                <div class="pj-card-head">
                    <div>
                        <h2 class="pj-card-title"><span class="pj-dot"></span>Kontak Resmi &amp; Peta Lokasi</h2>
                        <p class="pj-card-desc">Email &amp; telepon tersinkronisasi otomatis ke topbar, footer, halaman kontak, dan schema.</p>
                    </div>
                </div>

                <div class="pj-grid-2">
                    <div class="pj-field">
                        <label class="pj-label" for="phone">Telepon Kantor</label>
                        <input class="pj-input" id="phone" type="text" name="phone" value="{{ $g('phone', '(031) 5312345') }}" placeholder="(031) 5312345">
                    </div>

                    <div class="pj-field">
                        <label class="pj-label" for="email">Email Resmi</label>
                        <input class="pj-input" id="email" type="email" name="email" value="{{ $g('email', 'info@pancajayaequipment.com') }}" placeholder="info@pancajayaequipment.com">
                    </div>

                    <div class="pj-field pj-col-full">
                        <label class="pj-label" for="business_hours">Jam Operasional</label>
                        <input class="pj-input" id="business_hours" type="text" name="business_hours" value="{{ $g('business_hours', 'Senin - Jumat: 08:00 - 17:00 WIB | Sabtu: 08:00 - 15:00 WIB') }}" placeholder="Senin - Jumat: 08:00 - 17:00 WIB | Sabtu: 08:00 - 15:00 WIB">
                    </div>

                    <div class="pj-field pj-col-full">
                        <label class="pj-label" for="maps_embed">URL Embed Google Maps (atau kode iframe)</label>
                        <textarea class="pj-textarea" id="maps_embed" name="maps_embed" rows="2" placeholder="https://www.google.com/maps/embed?pb=...">{{ $g('maps_embed') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="pj-card">
                <div class="pj-card-head">
                    <div>
                        <h2 class="pj-card-title"><span class="pj-dot"></span>Media Sosial Resmi</h2>
                        <p class="pj-card-desc">Centang media sosial yang ingin ditampilkan di topbar &amp; footer (maksimal 4 aktif).</p>
                    </div>
                    <span class="pj-badge-pill" id="pj-social-count">0 / 4 aktif</span>
                </div>

                <div style="display:flex; flex-direction:column; gap:0.75rem;">
                    @foreach ($socials as $key => $item)
                        @php $isChecked = $g('social_show_' . $key) === '1'; @endphp
                        <div class="pj-social-row">
                            <label class="pj-social-toggle">
                                <input type="hidden" name="social_show_{{ $key }}" value="0">
                                <input type="checkbox" class="js-social-check" name="social_show_{{ $key }}" value="1" {{ $isChecked ? 'checked' : '' }}>
                                <span style="color: {{ $item['color'] }};">{{ $item['label'] }}</span>
                            </label>
                            <input class="pj-input" type="url" name="social_{{ $key }}" value="{{ $g('social_' . $key) }}" placeholder="{{ $item['placeholder'] }}">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="pj-save-bar">
            <span class="pj-save-note">Semua perubahan di 3 tab tersimpan sekaligus saat tombol Simpan diklik.</span>
            <button type="submit" class="pj-btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabBtns = document.querySelectorAll('.pj-tab-btn');
    const tabPanels = document.querySelectorAll('.pj-tab-panel');
    const storageKey = 'pj_admin_settings_tab';

    function activateTab(tabName) {
        tabBtns.forEach(btn => {
            const active = btn.dataset.tab === tabName;
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        tabPanels.forEach(panel => {
            panel.classList.toggle('active', panel.id === 'tab-' + tabName);
        });
        try {
            localStorage.setItem(storageKey, tabName);
        } catch (e) {}
    }

    const urlTab = new URLSearchParams(window.location.search).get('tab');
    let initialTab = 'general';
    try {
        initialTab = urlTab || localStorage.getItem(storageKey) || 'general';
    } catch (e) {
        initialTab = urlTab || 'general';
    }
    if (!document.getElementById('tab-' + initialTab)) {
        initialTab = 'general';
    }
    activateTab(initialTab);

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => activateTab(btn.dataset.tab));
    });

    // Character counters for SEO fields
    document.querySelectorAll('.js-char-watch').forEach(input => {
        const counter = document.querySelector('[data-counter-for="' + input.id + '"]');
        if (!counter) return;
        const limit = parseInt(counter.dataset.limit || '160', 10);

        const updateCount = () => {
            const len = input.value.length;
            counter.textContent = len + ' / ' + limit;
            counter.classList.remove('warn', 'over');
            if (len > limit) {
                counter.classList.add('over');
            } else if (len > limit * 0.85) {
                counter.classList.add('warn');
            }
        };
        updateCount();
        input.addEventListener('input', updateCount);
    });

    // Max 4 active social media guard
    const socialChecks = document.querySelectorAll('.js-social-check');
    const socialBadge = document.getElementById('pj-social-count');

    function syncSocialCount(changedInput) {
        const checked = Array.from(socialChecks).filter(c => c.checked);
        if (checked.length > 4 && changedInput) {
            changedInput.checked = false;
            alert('Maksimal 4 media sosial aktif agar tampilan topbar & footer tetap rapi.');
        }
        const finalCount = Array.from(socialChecks).filter(c => c.checked).length;
        if (socialBadge) {
            socialBadge.textContent = finalCount + ' / 4 aktif';
        }
    }

    syncSocialCount(null);
    socialChecks.forEach(chk => {
        chk.addEventListener('change', () => syncSocialCount(chk));
    });
});
</script>
@endsection
