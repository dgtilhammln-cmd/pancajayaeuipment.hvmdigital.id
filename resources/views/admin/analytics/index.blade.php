@extends('layouts.admin')
@section('title', 'Analytics')
@section('page-title', 'Analytics & Statistik')
@section('content')

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        @keyframes pulse-dot {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.4;
                transform: scale(0.8);
            }
        }

        .an-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0.875rem;
            margin-bottom: 1rem;
        }

        .an-grid-2-1 {
            display: grid;
            grid-template-columns: minmax(0, 1.75fr) minmax(0, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .an-grid-2 {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .an-grid-2-1>*,
        .an-grid-2>* {
            min-width: 0;
        }

        .an-card {
            background: #FFFFFF;
            border-radius: 14px;
            padding: 1rem 1.15rem;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
            border: 1px solid #EEF2F6;
            min-width: 0;
            overflow: hidden;
        }

        .an-kpi-card {
            background: #FFFFFF;
            border-radius: 14px;
            padding: 0.9rem 1rem;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
            border: 1px solid #EEF2F6;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            transition: transform 0.2s;
        }

        .an-kpi-card:hover {
            transform: translateY(-2px);
        }

        .an-kpi-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .an-loc-row {
            padding: 0.35rem 0.5rem;
            border-radius: 9px;
            cursor: pointer;
            transition: background 0.18s;
        }

        .an-loc-row:hover {
            background: #F8FAFC;
        }

        .pje-map-pin {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.25);
            border: 2.5px solid var(--pin-color, #0084FF);
        }

        .pje-map-pin-inner {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--pin-color, #0084FF);
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 800;
            font-family: 'Montserrat', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 1024px) {
            .an-grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .an-grid-2-1,
            .an-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .an-grid-4 {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div
        style="margin-bottom:0.85rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
        <div>
            <h1 style="font-size:1.22rem;font-weight:700;color:var(--text1);margin:0 0 .15rem;letter-spacing:-.02em;">
                Analytics &amp; Statistik</h1>
            <p style="font-size:.78rem;color:var(--text3);margin:0;">Laporan performa website, AI Search, &amp; sebaran
                kontak (GPS/Form)</p>
        </div>
        <div
            style="display:flex; gap:0.4rem; align-items:center; flex-wrap:wrap; background:#FFFFFF; padding:0.35rem 0.5rem; border-radius:10px; border:1px solid #EEF2F6;">
            <input type="date" id="date-from"
                style="padding:0.3rem 0.45rem; font-size:0.75rem; background:var(--bg3); border:1px solid var(--border); border-radius:6px; color:var(--text1); font-family:inherit; font-weight:600; outline:none;">
            <span style="color:var(--text3); font-weight:600; font-size:0.75rem;">s/d</span>
            <input type="date" id="date-to"
                style="padding:0.3rem 0.45rem; font-size:0.75rem; background:var(--bg3); border:1px solid var(--border); border-radius:6px; color:var(--text1); font-family:inherit; font-weight:600; outline:none;">
            <button onclick="loadCustomData()"
                style="padding:0.35rem 0.75rem; font-size:0.75rem; background:#0084FF; color:#fff; border:none; border-radius:6px; font-weight:600; cursor:pointer;">Filter</button>
            <div style="border-left:1px solid var(--border); margin:0 0.25rem; height:22px;"></div>
            <button onclick="downloadReport('xls')"
                style="padding:0.35rem 0.7rem; font-size:0.75rem; background:rgba(16,185,129,0.1); color:#10B981; border:none; border-radius:6px; font-weight:700; cursor:pointer;">↓
                XLS</button>
            <button onclick="downloadReport('pdf')"
                style="padding:0.35rem 0.7rem; font-size:0.75rem; background:rgba(15,23,42,0.08); color:#334155; border:none; border-radius:6px; font-weight:700; cursor:pointer;">↓
                PDF</button>
        </div>
    </div>

    <div style="display:flex;gap:0.5rem;margin-bottom:1rem;flex-wrap:wrap;align-items:center;">
        <span style="font-size:0.76rem;color:var(--text3);font-weight:700;">Periode:</span>
        @foreach(['7' => '7 Hari', '30' => '30 Hari', '365' => '1 Tahun'] as $p => $l)
            <button onclick="loadData('{{ $p }}')" id="btn-{{ $p }}"
                style="padding:0.3rem 0.8rem;font-size:0.75rem;font-weight:700;border:1px solid #EEF2F6;background:{{ $p === '30' ? 'rgba(0,132,255,0.1)' : '#FFFFFF' }};color:{{ $p === '30' ? '#0084FF' : 'var(--text3)' }};border-radius:100px;cursor:pointer;transition:all 0.2s;">{{ $l }}</button>
        @endforeach
    </div>

    {{-- Summary Cards --}}
    <div class="an-grid-4">
        <div class="an-kpi-card">
            <div class="an-kpi-icon" style="background:rgba(0,132,255,0.1);">
                <svg width="20" height="20" fill="none" stroke="#0084FF" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                </svg>
            </div>
            <div>
                <div
                    style="font-size:.68rem;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.15rem;">
                    Visitor</div>
                <div id="stat-pageview" style="font-size:1.3rem;font-weight:800;color:var(--text1);line-height:1;">—</div>
            </div>
        </div>

        <div class="an-kpi-card">
            <div class="an-kpi-icon" style="background:rgba(16,185,129,0.1);">
                <svg width="20" height="20" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" viewBox="0 0 24 24">
                    <path
                        d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                </svg>
            </div>
            <div>
                <div
                    style="font-size:.68rem;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.15rem;">
                    Klik WA</div>
                <div id="stat-wa" style="font-size:1.3rem;font-weight:800;color:var(--text1);line-height:1;">—</div>
            </div>
        </div>

        <div class="an-kpi-card">
            <div class="an-kpi-icon" style="background:rgba(245,158,11,0.1);">
                <svg width="20" height="20" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
                </svg>
            </div>
            <div>
                <div
                    style="font-size:.68rem;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.15rem;">
                    Leads</div>
                <div id="stat-leads" style="font-size:1.3rem;font-weight:800;color:var(--text1);line-height:1;">—</div>
            </div>
        </div>

        <div class="an-kpi-card">
            <div class="an-kpi-icon" style="background:rgba(139,92,246,0.1);">
                <svg width="20" height="20" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                </svg>
            </div>
            <div>
                <div
                    style="font-size:.68rem;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.15rem;">
                    CTR Leads</div>
                <div id="stat-ctr" style="font-size:1.3rem;font-weight:800;color:var(--text1);line-height:1;">—</div>
            </div>
        </div>
    </div>

    {{-- Chart + Top Pages --}}
    <div class="an-grid-2-1">
        <div style="display:flex;flex-direction:column;gap:1rem;">
            <div class="an-card">
                <div
                    style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.85rem;gap:0.5rem;flex-wrap:wrap;">
                    <div>
                        <div
                            style="font-size:.7rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.08em;">
                            Grafik Performa</div>
                        <div id="chart-period-label"
                            style="font-size:1.05rem;font-weight:700;color:#1E293B;line-height:1.2;">30 Hari Terakhir</div>
                    </div>
                    <div
                        style="display:flex;gap:.75rem;align-items:center;padding:.35rem .75rem;background:#F8FAFC;border-radius:10px;">
                        <div
                            style="display:flex;align-items:center;gap:.35rem;font-size:.72rem;font-weight:700;color:#475569;">
                            <span
                                style="display:inline-block;width:9px;height:9px;background:#1E3A8A;border-radius:3px;"></span>Visitor
                        </div>
                        <div
                            style="display:flex;align-items:center;gap:.35rem;font-size:.72rem;font-weight:700;color:#475569;">
                            <span
                                style="display:inline-block;width:9px;height:9px;background:#38BDF8;border-radius:3px;"></span>WA
                        </div>
                        <div
                            style="display:flex;align-items:center;gap:.35rem;font-size:.72rem;font-weight:700;color:#475569;">
                            <span
                                style="display:inline-block;width:9px;height:9px;background:repeating-linear-gradient(-45deg,#0084FF,#0084FF 2px,#60A5FA 2px,#60A5FA 4px);border-radius:3px;"></span>Leads
                        </div>
                    </div>
                </div>
                <canvas id="visits-chart" height="74"></canvas>
            </div>

            <div class="an-card">
                <h3
                    style="font-size:.78rem;font-weight:800;color:var(--text1);text-transform:uppercase;letter-spacing:.05em;margin:0 0 0.75rem;">
                    Tipe Perangkat</h3>
                <div id="device-breakdown" style="display:flex;flex-direction:column;gap:0.65rem;">
                    <div style="text-align:center;padding:0.75rem;color:var(--text3);font-size:0.8rem;">Memuat...</div>
                </div>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:1rem;">
            <div class="an-card" style="flex:1;">
                <h3
                    style="font-size:.78rem;font-weight:800;color:var(--text1);text-transform:uppercase;letter-spacing:.05em;margin:0 0 0.75rem;">
                    Top Halaman</h3>
                <div id="top-pages" style="display:flex;flex-direction:column;gap:0.55rem;">
                    <div style="text-align:center;padding:1.25rem;color:var(--text3);font-size:0.8rem;">Memuat...</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Map & AI Search Tracking --}}
    <div class="an-grid-2">
        {{-- Interactive Location Map --}}
        <div class="an-card" style="display:flex;flex-direction:column;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.85rem;gap:0.5rem;">
                <div>
                    <h3
                        style="font-size:.78rem;font-weight:800;color:#1E293B;text-transform:uppercase;letter-spacing:.05em;margin:0 0 .15rem;">
                        Peta Sebaran Wilayah Kontak</h3>
                    <p style="font-size:.72rem;color:#64748B;margin:0;">Dari GPS &amp; Form User (normalisasi typo otomatis)
                    </p>
                </div>
                <div
                    style="display:flex;align-items:center;gap:0.35rem;background:rgba(0,132,255,0.08);padding:.28rem .65rem;border-radius:100px;flex-shrink:0;">
                    <span style="width:6px;height:6px;background:#0084FF;border-radius:50%;"></span>
                    <span style="font-size:.66rem;font-weight:700;color:#0084FF;">GPS + FORM</span>
                </div>
            </div>
            <div id="analytics-map"
                style="width:100%;height:230px;border-radius:12px;border:1px solid #EEF2F6;margin-bottom:0.85rem;z-index:1;">
            </div>
            <div
                style="display:flex;align-items:center;justify-content:space-between;font-size:0.68rem;color:#64748B;margin-bottom:0.75rem;padding:0 0.25rem;">
                <span>Intensitas warna:</span>
                <div style="display:flex;align-items:center;gap:0.65rem;">
                    <span style="display:inline-flex;align-items:center;gap:4px;"><span
                            style="width:8px;height:8px;border-radius:50%;background:#60A5FA;"></span>Rendah</span>
                    <span style="display:inline-flex;align-items:center;gap:4px;"><span
                            style="width:8px;height:8px;border-radius:50%;background:#0084FF;"></span>Sedang</span>
                    <span style="display:inline-flex;align-items:center;gap:4px;"><span
                            style="width:9px;height:9px;border-radius:50%;background:#EF4444;"></span>Tersering</span>
                </div>
            </div>
            <div id="location-list"
                style="display:flex;flex-direction:column;gap:0.45rem;max-height:190px;overflow-y:auto;">
                <div style="text-align:center;padding:1rem;color:#94A3B8;font-size:0.8rem;">Memuat data lokasi...</div>
            </div>
        </div>

        {{-- AI Search Tracking --}}
        <div class="an-card" style="display:flex;flex-direction:column;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.85rem;gap:0.5rem;">
                <div>
                    <h3
                        style="font-size:.78rem;font-weight:800;color:#1E293B;text-transform:uppercase;letter-spacing:.05em;margin:0 0 .15rem;">
                        AI Search Tracking</h3>
                    <p style="font-size:.72rem;color:#64748B;margin:0;">Trafik AI via UTM &amp; Referrer (ChatGPT, Gemini,
                        Perplexity, Claude)</p>
                </div>
                <div
                    style="display:flex;align-items:center;gap:0.35rem;background:rgba(139,92,246,0.1);padding:.28rem .65rem;border-radius:100px;flex-shrink:0;">
                    <span
                        style="width:6px;height:6px;background:#8B5CF6;border-radius:50%;animation:pulse-dot 1.5s infinite;"></span>
                    <span style="font-size:.66rem;font-weight:700;color:#8B5CF6;">AI</span>
                </div>
            </div>
            <div
                style="display:flex;align-items:center;justify-content:center;flex-direction:column;gap:0.2rem;padding:0.5rem 0 0.85rem;border-bottom:1px solid #F1F5F9;margin-bottom:0.75rem;">
                <div id="ai-total-count" style="font-size:2.1rem;font-weight:800;color:#1E293B;line-height:1;">—</div>
                <div style="font-size:.75rem;color:#64748B;font-weight:600;">Total kunjungan dari AI Search</div>
            </div>
            <div id="ai-source-list" style="display:flex;flex-direction:column;gap:0.55rem;margin-bottom:0.75rem;">
                <div style="text-align:center;padding:0.75rem;color:#94A3B8;font-size:0.8rem;">Memuat data AI Search...
                </div>
            </div>
            <div id="ai-recent-list"
                style="display:flex;flex-direction:column;gap:0.4rem;max-height:160px;overflow-y:auto;margin-top:auto;">
            </div>
        </div>
    </div>

    {{-- User Experience & Visitor Journey --}}
    <div class="an-card" style="margin-bottom:1.25rem;padding:0.95rem 1.05rem;">
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:0.65rem;margin-bottom:0.8rem;">
            <div style="display:flex;align-items:center;gap:0.55rem;">
                <div style="width:30px;height:30px;border-radius:9px;background:#EFF6FF;color:#0084FF;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                </div>
                <div>
                    <h2 style="font-size:0.88rem;font-weight:700;color:#0F172A;margin:0;line-height:1.25;">User Experience &amp; Visitor Journey</h2>
                    <p style="font-size:0.7rem;color:#64748B;margin:0.1rem 0 0;">Alur halaman, durasi aktif, scroll depth &amp; auto-clean</p>
                </div>
            </div>
            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.35rem;">
                <select id="ux-filter-device" onchange="loadUxJourney()" style="padding:0.28rem 0.5rem;font-size:0.71rem;border:1px solid #E2E8F0;border-radius:7px;background:#F8FAFC;font-weight:600;color:#334155;">
                    <option value="all">Semua Device</option>
                    <option value="mobile">Mobile</option>
                    <option value="desktop">Desktop</option>
                    <option value="tablet">Tablet</option>
                </select>
                <select id="ux-filter-days" onchange="loadUxJourney()" style="padding:0.28rem 0.5rem;font-size:0.71rem;border:1px solid #E2E8F0;border-radius:7px;background:#F8FAFC;font-weight:600;color:#334155;">
                    <option value="7">7 Hari</option>
                    <option value="14" selected>14 Hari</option>
                    <option value="30">30 Hari</option>
                    <option value="90">90 Hari</option>
                </select>
                <select id="ux-retention-days" title="Jadwal Auto-Clean" style="padding:0.28rem 0.5rem;font-size:0.71rem;border:1px solid #E2E8F0;border-radius:7px;background:#F8FAFC;font-weight:600;color:#334155;">
                    <option value="7">Clean: 7 Hari</option>
                    <option value="14">Clean: 14 Hari</option>
                    <option value="30">Clean: 30 Hari</option>
                    <option value="60">Clean: 60 Hari</option>
                    <option value="90">Clean: 90 Hari</option>
                    <option value="0">Clean: Manual</option>
                </select>
                <button type="button" onclick="applyUxPrune('retention')" style="display:inline-flex;align-items:center;gap:0.3rem;padding:0.29rem 0.6rem;font-size:0.71rem;font-weight:600;border:1px solid #E2E8F0;background:#FFFFFF;color:#0F172A;border-radius:7px;cursor:pointer;">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                    Bersihkan
                </button>
                <button type="button" onclick="downloadUxPdf()" style="display:inline-flex;align-items:center;gap:0.3rem;padding:0.3rem 0.65rem;font-size:0.71rem;font-weight:600;border:none;background:#0084FF;color:#FFFFFF;border-radius:7px;cursor:pointer;">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    PDF UX
                </button>
            </div>
        </div>

        <div class="an-grid-4" style="gap:0.65rem;margin-bottom:0.8rem;">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;background:#F8FAFC;border:1px solid #EEF2F6;border-radius:10px;padding:0.55rem 0.75rem;">
                <div>
                    <div style="font-size:0.67rem;color:#64748B;font-weight:600;">Total Sesi</div>
                    <div id="ux-kpi-sessions" style="font-size:1.02rem;font-weight:700;color:#0F172A;margin-top:0.1rem;">—</div>
                </div>
                <div style="width:28px;height:28px;border-radius:8px;background:#FFFFFF;border:1px solid #E2E8F0;color:#0084FF;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                </div>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;background:#F8FAFC;border:1px solid #EEF2F6;border-radius:10px;padding:0.55rem 0.75rem;">
                <div>
                    <div style="font-size:0.67rem;color:#64748B;font-weight:600;">Mobile / Desktop</div>
                    <div id="ux-kpi-device" style="font-size:1.02rem;font-weight:700;color:#0084FF;margin-top:0.1rem;">—</div>
                </div>
                <div style="width:28px;height:28px;border-radius:8px;background:#FFFFFF;border:1px solid #E2E8F0;color:#0084FF;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                </div>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;background:#F8FAFC;border:1px solid #EEF2F6;border-radius:10px;padding:0.55rem 0.75rem;">
                <div>
                    <div style="font-size:0.67rem;color:#64748B;font-weight:600;">Rata-rata Durasi</div>
                    <div id="ux-kpi-duration" style="font-size:1.02rem;font-weight:700;color:#0F172A;margin-top:0.1rem;">—</div>
                </div>
                <div style="width:28px;height:28px;border-radius:8px;background:#FFFFFF;border:1px solid #E2E8F0;color:#0084FF;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;background:#F8FAFC;border:1px solid #EEF2F6;border-radius:10px;padding:0.55rem 0.75rem;">
                <div>
                    <div style="font-size:0.67rem;color:#64748B;font-weight:600;">Scroll &amp; Konversi</div>
                    <div id="ux-kpi-scroll" style="font-size:1.02rem;font-weight:700;color:#10B981;margin-top:0.1rem;">—</div>
                </div>
                <div style="width:28px;height:28px;border-radius:8px;background:#FFFFFF;border:1px solid #E2E8F0;color:#10B981;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:0.74rem;min-width:640px;">
                <thead>
                    <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;text-align:left;color:#64748B;font-size:0.7rem;">
                        <th style="padding:0.5rem 0.65rem;">Waktu &amp; ID</th>
                        <th style="padding:0.5rem 0.65rem;">Device</th>
                        <th style="padding:0.5rem 0.65rem;">Kota &amp; Sumber</th>
                        <th style="padding:0.5rem 0.65rem;">Ringkasan Alur</th>
                        <th style="padding:0.5rem 0.65rem;text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="ux-journey-tbody">
                    <tr><td colspan="5" style="padding:1rem;text-align:center;color:#94A3B8;">Memuat data UX Journey...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Detail UX Journey --}}
    <div id="ux-detail-modal" onclick="if(event.target===this)closeUxDetail()" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,0.45);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:1rem;box-sizing:border-box;">
        <div style="background:#FFFFFF;width:100%;max-width:620px;max-height:86vh;border-radius:18px;border:1px solid #E2E8F0;box-shadow:0 24px 60px rgba(15,23,42,0.22);display:flex;flex-direction:column;overflow:hidden;">
            <div style="padding:0.95rem 1.2rem;border-bottom:1px solid #EEF2F6;display:flex;align-items:center;justify-content:space-between;gap:0.75rem;">
                <div>
                    <h3 id="ux-modal-title" style="margin:0;font-size:0.95rem;font-weight:700;color:#0F172A;">Detail Perjalanan Pengunjung</h3>
                    <div id="ux-modal-sub" style="font-size:0.72rem;color:#64748B;margin-top:0.15rem;"></div>
                </div>
                <button type="button" onclick="closeUxDetail()" style="width:30px;height:30px;border-radius:50%;border:none;background:#F1F5F9;color:#475569;cursor:pointer;font-weight:700;">✕</button>
            </div>
            <div id="ux-modal-body" style="padding:1rem 1.2rem;overflow-y:auto;display:flex;flex-direction:column;gap:0.55rem;"></div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            let chart = null;
            let currentPeriod = '30';
            let pjeMap = null;
            let pjeMapLayer = null;
            let pjeMarkers = {};
            const pjeBoundaryCache = {};

            async function loadCustomData() {
                const from = document.getElementById('date-from').value;
                const to = document.getElementById('date-to').value;
                if (!from || !to) return alert('Pilih tanggal mulai dan selesai');

                currentPeriod = 'custom';
                ['7', '30', '365'].forEach(p => {
                    const btn = document.getElementById('btn-' + p);
                    btn.style.background = '#FFFFFF';
                    btn.style.color = 'var(--text3)';
                });

                const res = await fetch('/admin/analytics/data?period=custom&from=' + from + '&to=' + to);
                const data = await res.json();
                renderData(data);
            }

            function syncDateInputs(daysCount) {
                const end = new Date();
                const start = new Date();
                start.setDate(end.getDate() - (parseInt(daysCount, 10) - 1));
                const fmt = d => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
                const fromEl = document.getElementById('date-from');
                const toEl = document.getElementById('date-to');
                if (fromEl) fromEl.value = fmt(start);
                if (toEl) toEl.value = fmt(end);
            }

            async function loadData(period) {
                currentPeriod = period;
                syncDateInputs(period);
                // Update button styles
                ['7', '30', '365'].forEach(p => {
                    const btn = document.getElementById('btn-' + p);
                    btn.style.background = p === period ? 'rgba(59, 130, 246, 0.1)' : '#FFFFFF';
                    btn.style.color = p === period ? '#3B82F6' : 'var(--text3)';
                });

                const res = await fetch('/admin/analytics/data?period=' + period);
                const data = await res.json();
                renderData(data);
            }

            function createPjeStripePattern(bgColor, stripeColor) {
                const pCanvas = document.createElement('canvas');
                pCanvas.width = 10;
                pCanvas.height = 10;
                const pCtx = pCanvas.getContext('2d');
                pCtx.fillStyle = bgColor;
                pCtx.fillRect(0, 0, 10, 10);
                pCtx.strokeStyle = stripeColor;
                pCtx.lineWidth = 2.2;
                pCtx.beginPath();
                pCtx.moveTo(-2, 10);
                pCtx.lineTo(10, -2);
                pCtx.moveTo(0, 12);
                pCtx.lineTo(12, 0);
                pCtx.stroke();
                return pCtx.createPattern(pCanvas, 'repeat');
            }

            function renderData(data) {
                // Stats
                document.getElementById('stat-pageview').textContent = (data.summary.pageview || 0).toLocaleString();
                document.getElementById('stat-wa').textContent = (data.summary.wa_click || 0).toLocaleString();
                document.getElementById('stat-leads').textContent = (data.summary.leads || 0).toLocaleString();
                document.getElementById('stat-ctr').textContent = (data.summary.ctr || 0) + '%';

                // Chart — Segmented Rounded Stacked Bar (Blue Theme)
                if (chart) chart.destroy();
                const canvasEl = document.getElementById('visits-chart');
                const chartCtx = canvasEl.getContext('2d');
                const leadsStripePattern = createPjeStripePattern('#0084FF', 'rgba(255,255,255,0.34)');

                // Update period label
                const periods = { '7': '7 Hari Terakhir', '30': '30 Hari Terakhir', '365': '1 Tahun Terakhir', 'custom': 'Rentang Kustom' };
                const lbl = document.getElementById('chart-period-label');
                if (lbl) lbl.textContent = periods[currentPeriod] || '30 Hari Terakhir';

                chart = new Chart(chartCtx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [
                            {
                                label: 'Visitor',
                                data: data.visitorValues,
                                backgroundColor: '#1E3A8A',
                                borderColor: '#FFFFFF',
                                borderWidth: 3,
                                borderRadius: 9,
                                borderSkipped: false,
                                maxBarThickness: 28,
                                barPercentage: 0.72,
                                categoryPercentage: 0.8,
                            },
                            {
                                label: 'WA',
                                data: data.waValues,
                                backgroundColor: '#38BDF8',
                                borderColor: '#FFFFFF',
                                borderWidth: 3,
                                borderRadius: 9,
                                borderSkipped: false,
                                maxBarThickness: 28,
                                barPercentage: 0.72,
                                categoryPercentage: 0.8,
                            },
                            {
                                label: 'Leads',
                                data: data.leadsValues,
                                backgroundColor: leadsStripePattern,
                                borderColor: '#FFFFFF',
                                borderWidth: 3,
                                borderRadius: 9,
                                borderSkipped: false,
                                maxBarThickness: 28,
                                barPercentage: 0.72,
                                categoryPercentage: 0.8,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: true,
                                backgroundColor: '#FFFFFF',
                                titleColor: '#1E293B',
                                bodyColor: '#475569',
                                borderColor: '#E4E7F0',
                                borderWidth: 1,
                                padding: { x: 14, y: 10 },
                                cornerRadius: 12,
                                titleFont: { size: 12, weight: '700' },
                                bodyFont: { size: 12, weight: '600' },
                                callbacks: {
                                    label: function (ctx) {
                                        return `  ${ctx.parsed.y}  ${ctx.dataset.label}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                stacked: true,
                                grid: { display: false },
                                border: { display: false },
                                ticks: { color: '#94A3B8', font: { size: 11, weight: '500' }, maxRotation: 0, maxTicksLimit: 10 }
                            },
                            y: {
                                stacked: true,
                                beginAtZero: true,
                                grid: { color: '#EEF2F6', lineWidth: 1 },
                                border: { display: false, dash: [4, 4] },
                                ticks: {
                                    color: '#94A3B8',
                                    font: { size: 11, weight: '500' },
                                    padding: 8,
                                    precision: 0,
                                    callback: function (value) {
                                        if (value === 0) return '00';
                                        if (value >= 1000) return (value / 1000) + 'k';
                                        return value;
                                    }
                                }
                            }
                        }
                    }
                });

                // Top Pages
                const topPagesEl = document.getElementById('top-pages');
                if (data.top_pages && data.top_pages.length) {
                    topPagesEl.innerHTML = data.top_pages.map(p => {
                        const path = p.path || (p.page_url ? (new URL(p.page_url, window.location.origin)).pathname : '/');
                        return `<div style="display:flex;justify-content:space-between;align-items:center;gap:0.65rem;padding:0.48rem 0;border-bottom:1px solid var(--border);font-size:0.78rem;min-width:0;">
                                                                                        <span style="color:var(--text2);font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;flex:1;min-width:0;" title="${path}">${path}</span>
                                                                                        <span style="font-weight:700;color:#0084FF;flex-shrink:0;">${parseInt(p.views).toLocaleString()}</span>
                                                                                    </div>`;
                    }).join('');
                } else {
                    topPagesEl.innerHTML = '<p style="color:var(--text3);text-align:center;padding:1rem;">Belum ada data.</p>';
                }

                // Device Breakdown
                const deviceEl = document.getElementById('device-breakdown');
                if (data.devices && Object.keys(data.devices).length) {
                    const total = Object.values(data.devices).reduce((a, b) => a + b, 0);
                    deviceEl.innerHTML = Object.entries(data.devices).map(([dev, count]) => {
                        const pct = Math.round((count / total) * 100);
                        const icon = dev.toLowerCase() === 'desktop'
                            ? '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>'
                            : '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>';
                        return `
                                                                                    <div style="margin-bottom:1rem;">
                                                                                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.375rem;font-size:0.875rem;">
                                                                                            <div style="display:flex;align-items:center;gap:0.375rem;color:var(--text1);font-weight:600;">
                                                                                                ${icon} <span style="text-transform:capitalize;">${dev}</span>
                                                                                            </div>
                                                                                            <div style="font-weight:700;color:var(--text2);">${pct}% <span style="color:var(--text3);font-size:0.75rem;font-weight:500;">(${count})</span></div>
                                                                                        </div>
                                                                                        <div style="width:100%;background:var(--bg3);border-radius:100px;height:6px;overflow:hidden;">
                                                                                            <div style="height:100%;background:#3B82F6;border-radius:100px;width:${pct}%;"></div>
                                                                                        </div>
                                                                                    </div>`;
                    }).join('');
                } else {
                    deviceEl.innerHTML = '<p style="color:var(--text3);text-align:center;padding:1rem;">Belum ada data.</p>';
                }

                // Location Breakdown & Interactive Intensity Map
                const locEl = document.getElementById('location-list');
                const mapItems = Array.isArray(data.map_locations) ? data.map_locations : [];

                if (typeof window.initPjeAnalyticsMap === 'function') {
                    window.initPjeAnalyticsMap(mapItems);
                }

                if (mapItems.length) {
                    const totalLoc = mapItems.reduce((a, b) => a + (b.count || 0), 0);
                    const maxLoc = Math.max(...mapItems.map(m => m.count || 0), 1);
                    locEl.innerHTML = mapItems.map((item) => {
                        const count = item.count || 0;
                        const pct = totalLoc > 0 ? Math.round((count / totalLoc) * 100) : 0;
                        const intensity = count / maxLoc;
                        const color = intensity >= 0.75 ? '#EF4444' : (intensity >= 0.4 ? '#0084FF' : '#60A5FA');
                        const clickAttr = (item.lat && item.lng) ? `onclick="window.focusPjeMapCity(${item.lat}, ${item.lng}, '${item.label.replace(/'/g, "\\'")}')"` : '';
                        return `
                                                                                    <div class="an-loc-row" ${clickAttr}>
                                                                                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.25rem;">
                                                                                            <div style="display:flex;align-items:center;gap:.5rem;min-width:0;">
                                                                                                <span style="width:9px;height:9px;background:${color};border-radius:50%;flex-shrink:0;"></span>
                                                                                                <span style="font-size:.8rem;font-weight:700;color:#1E293B;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${item.label}</span>
                                                                                            </div>
                                                                                            <div style="display:flex;align-items:center;gap:.4rem;flex-shrink:0;">
                                                                                                <span style="font-size:.76rem;font-weight:700;color:${color};">${count.toLocaleString()}</span>
                                                                                                <span style="font-size:.68rem;color:#94A3B8;">(${pct}%)</span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div style="width:100%;background:#F1F5F9;border-radius:100px;height:4px;overflow:hidden;">
                                                                                            <div style="height:100%;background:${color};border-radius:100px;width:${pct}%;transition:width .5s ease;"></div>
                                                                                        </div>
                                                                                    </div>`;
                    }).join('');
                } else {
                    locEl.innerHTML = '<p style="color:#94A3B8;text-align:center;padding:0.85rem;font-size:.78rem;margin:0;">Belum ada data lokasi dari GPS / Form Leads pada periode ini.</p>';
                }

                // AI Search Tracking
                const aiTotalEl = document.getElementById('ai-total-count');
                const aiSourceEl = document.getElementById('ai-source-list');
                const aiRecentEl = document.getElementById('ai-recent-list');
                const aiTotalVal = data.ai_total || 0;
                if (aiTotalEl) aiTotalEl.textContent = aiTotalVal.toLocaleString();

                if (aiSourceEl) {
                    const aiMeta = [
                        { name: 'ChatGPT', color: '#10A37F', icon: '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2a4 4 0 014 4v1h1a4 4 0 010 8h-1v1a4 4 0 01-8 0v-1H7a4 4 0 010-8h1V6a4 4 0 014-4z"/></svg>' },
                        { name: 'Google Gemini', color: '#4285F4', icon: '<svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L14.8 9.2 22 12l-7.2 2.8L12 22l-2.8-7.2L2 12l7.2-2.8L12 2z"/></svg>' },
                        { name: 'Perplexity AI', color: '#20808D', icon: '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>' },
                        { name: 'Claude', color: '#D97757', icon: '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3v18M4.2 7.5l15.6 9M19.8 7.5l-15.6 9"/></svg>' },
                        { name: 'Microsoft Copilot', color: '#0078D4', icon: '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="4"/><circle cx="9" cy="12" r="1.5" fill="currentColor"/><circle cx="15" cy="12" r="1.5" fill="currentColor"/></svg>' }
                    ];
                    const srcMap = data.ai_sources || {};
                    const merged = aiMeta.map(m => ({ ...m, count: srcMap[m.name] || 0 }));
                    Object.entries(srcMap).forEach(([k, v]) => {
                        if (!merged.some(m => m.name === k)) {
                            merged.push({ name: k, color: '#8B5CF6', count: v, icon: '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/></svg>' });
                        }
                    });
                    aiSourceEl.innerHTML = merged.map(m => {
                        const pct = aiTotalVal > 0 ? Math.round((m.count / aiTotalVal) * 100) : 0;
                        return `
                                        <div>
                                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.25rem;">
                                                <div style="display:flex;align-items:center;gap:.45rem;">
                                                    <span style="width:24px;height:24px;border-radius:7px;background:${m.color}18;color:${m.color};display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">${m.icon}</span>
                                                    <span style="font-size:.78rem;font-weight:700;color:#1E293B;">${m.name}</span>
                                                </div>
                                                <div style="display:flex;align-items:center;gap:.35rem;flex-shrink:0;">
                                                    <span style="font-size:.76rem;font-weight:700;color:${m.count > 0 ? m.color : '#64748B'};">${m.count.toLocaleString()}</span>
                                                    <span style="font-size:.68rem;color:#94A3B8;">(${pct}%)</span>
                                                </div>
                                            </div>
                                            <div style="width:100%;background:#F1F5F9;border-radius:100px;height:4px;overflow:hidden;">
                                                <div style="height:100%;background:${m.color};border-radius:100px;width:${pct}%;transition:width .5s ease;"></div>
                                            </div>
                                        </div>`;
                    }).join('');
                }

                if (aiRecentEl) {
                    if (data.ai_recent && data.ai_recent.length) {
                        aiRecentEl.innerHTML = data.ai_recent.map(item => `
                                                                                        <div style="display:flex;align-items:center;justify-content:space-between;gap:.625rem;padding:.5rem .75rem;background:#F8FAFC;border-radius:10px;">
                                                                                            <div style="display:flex;align-items:center;gap:.5rem;min-width:0;">
                                                                                                <span style="width:7px;height:7px;background:#8B5CF6;border-radius:50%;flex-shrink:0;"></span>
                                                                                                <span style="font-size:.75rem;font-weight:700;color:#1E293B;white-space:nowrap;">${item.source}</span>
                                                                                                <span style="font-size:.72rem;color:#64748B;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${item.path}</span>
                                                                                            </div>
                                                                                            <span style="font-size:.68rem;font-weight:600;color:#94A3B8;white-space:nowrap;flex-shrink:0;">${item.via} · ${item.time_ago}</span>
                                                                                        </div>
                                                                                    `).join('');
                    } else {
                        aiRecentEl.innerHTML = '';
                    }
                }
            }

            window.initPjeAnalyticsMap = async function (items) {
                const mapEl = document.getElementById('analytics-map');
                if (!mapEl || typeof L === 'undefined') return;

                if (!pjeMap) {
                    pjeMap = L.map('analytics-map', {
                        scrollWheelZoom: true,
                        attributionControl: false
                    }).setView([-2.5, 114.5], 4);
                    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 18
                    }).addTo(pjeMap);
                    pjeMapLayer = L.layerGroup().addTo(pjeMap);
                }

                pjeMapLayer.clearLayers();
                pjeMarkers = {};

                const valid = items.filter(i => i.lat && i.lng);
                if (!valid.length) return;

                const maxCount = Math.max(...valid.map(i => i.count || 1), 1);
                const bounds = [];

                for (const item of valid) {
                    const ratio = (item.count || 1) / maxCount;
                    const fillColor = ratio >= 0.75 ? '#EF4444' : (ratio >= 0.4 ? '#0084FF' : '#60A5FA');

                    // 1. Fetch & draw real administrative polygon boundary (Kabupaten / Kota tracing)
                    try {
                        if (!(item.label in pjeBoundaryCache)) {
                            const res = await fetch('/admin/analytics/boundary?q=' + encodeURIComponent(item.label));
                            const data = await res.json();
                            pjeBoundaryCache[item.label] = data.geojson || null;
                        }
                        const feature = pjeBoundaryCache[item.label];
                        if (feature && pjeMapLayer) {
                            const polyLayer = L.geoJSON(feature, {
                                style: {
                                    color: fillColor,
                                    weight: 2,
                                    opacity: 0.85,
                                    fillColor: fillColor,
                                    fillOpacity: 0.16 + (ratio * 0.22)
                                }
                            }).bindPopup(`<strong>${item.label}</strong><br>${item.count} Kontak / Leads`).addTo(pjeMapLayer);
                            if (polyLayer.getBounds && polyLayer.getBounds().isValid()) {
                                bounds.push(polyLayer.getBounds().getNorthEast(), polyLayer.getBounds().getSouthWest());
                            }
                        }
                    } catch (e) { }

                    // 2. Numbered double-ring pin marker (matching reference)
                    const icon = L.divIcon({
                        className: '',
                        html: `<div class="pje-map-pin" style="--pin-color:${fillColor}"><div class="pje-map-pin-inner">${item.count}</div></div>`,
                        iconSize: [34, 34],
                        iconAnchor: [17, 17]
                    });

                    const marker = L.marker([item.lat, item.lng], { icon })
                        .bindTooltip('Klik untuk detail: ' + item.label, { direction: 'top', offset: [0, -14] })
                        .bindPopup(`<strong>${item.label}</strong><br>${item.count} Kontak / Leads`)
                        .addTo(pjeMapLayer);

                    pjeMarkers[item.label] = marker;
                    bounds.push([item.lat, item.lng]);
                }

                if (bounds.length) {
                    pjeMap.fitBounds(bounds, { padding: [24, 24], maxZoom: 9 });
                }
            };

            window.focusPjeMapCity = function (lat, lng, label) {
                if (!pjeMap) return;
                pjeMap.flyTo([lat, lng], 9, { duration: 0.6 });
                if (pjeMarkers[label]) {
                    setTimeout(() => pjeMarkers[label].openPopup(), 350);
                }
            };

            // Load on page init
            loadData('30');

            // Auto-refresh active data every 60s
            setInterval(() => {
                if (currentPeriod === 'custom') {
                    loadCustomData();
                } else {
                    loadData(currentPeriod);
                }
            }, 60000);

            function downloadReport(format) {
                const start = document.getElementById('date-from').value;
                const end = document.getElementById('date-to').value;
                if (!start || !end) {
                    alert('Mohon isi rentang tanggal (s/d) lalu klik Filter terlebih dahulu!');
                    return;
                }
                const url = `/admin/analytics/export/${format}?start_date=${start}&end_date=${end}`;
                if (format === 'pdf') {
                    window.open(url, '_blank');
                } else {
                    window.location.href = url;
                }
            }

            function escUx(str) {
                const d = document.createElement('div');
                d.textContent = str || '';
                return d.innerHTML;
            }

            function loadUxJourney() {
                const device = document.getElementById('ux-filter-device')?.value || 'all';
                const days = document.getElementById('ux-filter-days')?.value || '14';
                fetch(`/admin/analytics/ux-data?days=${days}&device=${device}`)
                    .then(r => r.json())
                    .then(res => {
                        document.getElementById('ux-kpi-sessions').textContent = res.sessions_count ?? 0;
                        document.getElementById('ux-kpi-device').textContent = `${res.mobile_pct ?? 0}% / ${res.desktop_pct ?? 0}%`;
                        document.getElementById('ux-kpi-duration').textContent = `${res.avg_duration ?? 0} dtk`;
                        document.getElementById('ux-kpi-scroll').textContent = `${res.avg_scroll ?? 0}% (${res.converted_cnt ?? 0} lead)`;

                        const retSel = document.getElementById('ux-retention-days');
                        if (retSel && res.retention_days !== undefined) {
                            retSel.value = String(res.retention_days);
                        }

                        const tbody = document.getElementById('ux-journey-tbody');
                        const list = res.sessions || [];
                        if (!list.length) {
                            tbody.innerHTML = '<tr><td colspan="5" style="padding:1.25rem;text-align:center;color:#94A3B8;">Belum ada perjalanan pengunjung terekam pada periode ini.</td></tr>';
                            return;
                        }

                        window.__uxSessionsMap = {};
                        tbody.innerHTML = list.map((s, idx) => {
                            window.__uxSessionsMap[idx] = s;
                            const convBadge = s.converted ? ' <span style="background:#ECFDF5;color:#059669;padding:0.12rem 0.45rem;border-radius:999px;font-size:0.68rem;font-weight:700;">Converted</span>' : '';
                            const flowSummary = s.entry_page === s.exit_page
                                ? `<strong>${escUx(s.entry_page)}</strong>`
                                : `<strong>${escUx(s.entry_page)}</strong> <span style="color:#94A3B8;">&rarr;</span> <strong>${escUx(s.exit_page)}</strong>`;
                            return `<tr style="border-bottom:1px solid #F1F5F9;">
                                <td style="padding:0.55rem 0.65rem;white-space:nowrap;color:#475569;">${escUx(s.started_at)}<div style="font-size:0.66rem;font-family:monospace;color:#64748B;">ID: #${escUx(s.short_id)}</div></td>
                                <td style="padding:0.55rem 0.65rem;"><strong>${escUx(s.device_type)}</strong> <span style="font-size:0.68rem;color:#64748B;">(${escUx(s.screen_res)})</span><div style="font-size:0.69rem;color:#94A3B8;">${escUx(s.browser)} / ${escUx(s.os)} · IP:${escUx(s.ip_hash)}</div></td>
                                <td style="padding:0.55rem 0.65rem;">${escUx(s.city)}<div style="font-size:0.69rem;color:#0084FF;font-weight:600;">${escUx(s.source)}${convBadge}</div></td>
                                <td style="padding:0.55rem 0.65rem;line-height:1.5;">
                                    ${flowSummary}
                                    <div style="font-size:0.69rem;color:#64748B;margin-top:0.15rem;">${s.steps_count} halaman · ${s.total_sec} dtk · max ${s.max_scroll}% scroll</div>
                                </td>
                                <td style="padding:0.55rem 0.65rem;text-align:right;white-space:nowrap;">
                                    <button type="button" onclick="openUxDetail(${idx})" style="padding:0.3rem 0.65rem;font-size:0.71rem;font-weight:600;border:1px solid #BFDBFE;background:#EFF6FF;color:#0084FF;border-radius:7px;cursor:pointer;">Lihat Detail &rarr;</button>
                                </td>
                            </tr>`;
                        }).join('');
                    })
                    .catch(() => {});
            }

            function openUxDetail(idx) {
                const s = (window.__uxSessionsMap || {})[idx];
                if (!s) return;
                document.getElementById('ux-modal-title').textContent = `Visitor #${s.short_id} (${s.device_type})`;
                document.getElementById('ux-modal-sub').textContent = `${s.browser} / ${s.os} · Layar ${s.screen_res} · IP:${s.ip_hash} · ${s.city} (${s.source})`;
                document.getElementById('ux-modal-body').innerHTML = (s.steps || []).map((st, i) => {
                    const act = st.action ? ` <span style="background:#ECFDF5;color:#059669;padding:0.1rem 0.45rem;border-radius:999px;font-size:0.66rem;font-weight:700;">${escUx(st.action)}</span>` : '';
                    return `<div style="display:flex;align-items:center;justify-content:space-between;gap:0.75rem;padding:0.6rem 0.8rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;font-size:0.78rem;">
                        <div style="min-width:0;">
                            <div style="font-weight:700;color:#0F172A;word-break:break-all;">${i + 1}. ${escUx(st.path)}${act}</div>
                        </div>
                        <div style="white-space:nowrap;font-weight:700;color:#0084FF;font-size:0.74rem;">${st.sec} dtk · ${st.scroll}% scroll</div>
                    </div>`;
                }).join('');
                document.getElementById('ux-detail-modal').style.display = 'flex';
            }

            function closeUxDetail() {
                document.getElementById('ux-detail-modal').style.display = 'none';
            }

            function applyUxPrune(mode) {
                const days = document.getElementById('ux-retention-days')?.value || '14';
                const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
                fetch('/admin/analytics/ux-prune', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                    body: JSON.stringify({ mode: mode, retention_days: days })
                })
                .then(r => r.json())
                .then(res => {
                    alert(res.message || 'Auto-clean berhasil diperbarui.');
                    loadUxJourney();
                })
                .catch(() => alert('Gagal memperbarui auto-clean.'));
            }

            function downloadUxPdf() {
                const device = document.getElementById('ux-filter-device')?.value || 'all';
                const days = document.getElementById('ux-filter-days')?.value || '14';
                window.open(`/admin/analytics/ux-pdf?days=${days}&device=${device}`, '_blank');
            }

            document.addEventListener('DOMContentLoaded', loadUxJourney);
        </script>
    @endpush
@endsection