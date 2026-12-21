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

    .sv-breadcrumb-bar {
        max-width: 1340px;
        width: 100%;
        box-sizing: border-box;
        margin: 0 auto;
        padding: 1.15rem 1.5rem 0.25rem;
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
    .sv-breadcrumb-bar a:hover {
        color: #0084ff;
    }
    .sv-breadcrumb-bar .sv-bc-sep {
        color: #cbd5e1;
    }
    .sv-breadcrumb-bar .sv-bc-curr {
        color: #0f172a;
        font-weight: 600;
    }

    .wk-wrap {
        max-width: 1340px;
        width: 100%;
        box-sizing: border-box;
        margin: 0 auto;
        padding: 0.75rem 1.5rem 4.5rem;
    }

    .wk-head {
        margin-bottom: 1.5rem;
    }
    .wk-title {
        margin: 0 0 0.45rem;
        font-size: clamp(1.45rem, 2.5vw, 2rem);
        font-weight: 600;
        color: #0f172a;
        letter-spacing: -0.02em;
    }
    .wk-subtitle {
        margin: 0;
        font-size: 0.92rem;
        color: #64748b;
        max-width: 720px;
        line-height: 1.6;
    }

    .wk-layout {
        display: grid;
        grid-template-columns: 360px minmax(0, 1fr);
        gap: 2rem;
        align-items: start;
    }

    .wk-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 1.35rem;
        position: sticky;
        top: 96px;
        box-shadow: 0 4px 24px rgba(15, 23, 42, 0.04);
    }

    .wk-step {
        margin-bottom: 1.25rem;
    }
    .wk-step:last-of-type {
        margin-bottom: 0;
    }
    .wk-step-label {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.6rem;
    }
    .wk-step-num {
        width: 20px;
        height: 20px;
        border-radius: 999px;
        background: #eff6ff;
        color: #0084ff;
        font-size: 0.72rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .wk-options {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
    }
    .wk-pill {
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #334155;
        border-radius: 10px;
        padding: 0.48rem 0.75rem;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.16s ease;
        text-align: left;
        line-height: 1.3;
    }
    .wk-pill:hover {
        border-color: #93c5fd;
        background: #eff6ff;
        color: #0f172a;
    }
    .wk-pill.active {
        background: #0084ff;
        border-color: #0084ff;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(0, 132, 255, 0.22);
    }

    .wk-advisory-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.15rem 1.25rem;
        margin-bottom: 1.35rem;
    }
    .wk-advisory-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }
    .wk-advisory-title {
        margin: 0;
        font-size: 0.96rem;
        font-weight: 700;
        color: #0f172a;
    }
    .wk-wa-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.56rem 1.05rem;
        border-radius: 10px;
        border: none;
        background: #0084ff;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(0, 132, 255, 0.24);
        transition: background-color 0.18s ease, transform 0.15s ease;
    }
    .wk-wa-btn:hover {
        background: #0070d9;
        transform: translateY(-1px);
    }

    .wk-advisory-list {
        margin: 0;
        padding-left: 1.1rem;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        font-size: 0.82rem;
        color: #475569;
        line-height: 1.55;
    }

    .wk-result-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
        font-size: 0.82rem;
        color: #64748b;
    }

    /* Product grid & cards matching /product 1:1 */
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
    .sv-card:hover .sv-card-thumb img {
        transform: scale(1.03);
    }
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
    .sv-card-stars {
        display: inline-flex;
        align-items: center;
        gap: 1px;
    }
    .sv-card-reviews {
        font-size: 0.7rem;
        color: #64748b;
    }
    .sv-card-meta {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 0.65rem;
    }
    .sv-card-action {
        margin-top: auto;
    }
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
        .wk-layout {
            grid-template-columns: 1fr;
            gap: 1.35rem;
        }
        .wk-panel {
            position: static;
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
        .sv-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }
        .wk-wa-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<nav class="sv-breadcrumb-bar" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Beranda</a>
    <span class="sv-bc-sep">/</span>
    <span class="sv-bc-curr">Konsultan Bengkel</span>
</nav>

<main class="wk-wrap">
    <header class="wk-head">
        <h1 class="wk-title">Konsultan Kebutuhan Bengkel</h1>
        <p class="wk-subtitle">Pilih jenis usaha, kondisi ruangan, daya listrik, dan skala bengkel Anda untuk mendapatkan rekomendasi alat yang tepat serta catatan instalasi teknis.</p>
    </header>

    <div class="wk-layout">
        {{-- Left Configurator Panel --}}
        <aside class="wk-panel" aria-label="Profil Bengkel Anda">
            <div class="wk-step">
                <div class="wk-step-label"><span class="wk-step-num">1</span> Jenis Usaha Bengkel</div>
                <div class="wk-options" data-group="scenario">
                    @foreach($scenarios as $slug => $sc)
                        <button type="button"
                                class="wk-pill {{ $selected['scenario'] === $slug ? 'active' : '' }}"
                                data-value="{{ $slug }}">
                            {{ $sc['short'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="wk-step">
                <div class="wk-step-label"><span class="wk-step-num">2</span> Tinggi Plafon / Area</div>
                <div class="wk-options" data-group="ceiling">
                    <button type="button" class="wk-pill {{ $selected['ceiling'] === 'low' ? 'active' : '' }}" data-value="low">&lt; 3,5 m (Rendah)</button>
                    <button type="button" class="wk-pill {{ $selected['ceiling'] === 'medium' ? 'active' : '' }}" data-value="medium">3,5 – 3,9 m</button>
                    <button type="button" class="wk-pill {{ $selected['ceiling'] === 'high' ? 'active' : '' }}" data-value="high">&ge; 4,0 m (Tinggi)</button>
                    <button type="button" class="wk-pill {{ $selected['ceiling'] === 'outdoor' ? 'active' : '' }}" data-value="outdoor">Area Terbuka / Cuci</button>
                </div>
            </div>

            <div class="wk-step">
                <div class="wk-step-label"><span class="wk-step-num">3</span> Daya Listrik Tersedia</div>
                <div class="wk-options" data-group="power">
                    <button type="button" class="wk-pill {{ $selected['power'] === '1phase' ? 'active' : '' }}" data-value="1phase">1 Phase (220V)</button>
                    <button type="button" class="wk-pill {{ $selected['power'] === '3phase' ? 'active' : '' }}" data-value="3phase">3 Phase (380V)</button>
                </div>
            </div>

            <div class="wk-step">
                <div class="wk-step-label"><span class="wk-step-num">4</span> Skala / Jumlah Bay</div>
                <div class="wk-options" data-group="scale">
                    <button type="button" class="wk-pill {{ $selected['scale'] === 'starter' ? 'active' : '' }}" data-value="starter">1–2 Bay (Pemula)</button>
                    <button type="button" class="wk-pill {{ $selected['scale'] === 'growing' ? 'active' : '' }}" data-value="growing">3–5 Bay (Berkembang)</button>
                    <button type="button" class="wk-pill {{ $selected['scale'] === 'enterprise' ? 'active' : '' }}" data-value="enterprise">6+ Bay / Dealer / SMK</button>
                </div>
            </div>
        </aside>

        {{-- Right Recommendation Output --}}
        <section aria-live="polite">
            <div class="wk-advisory-box">
                <div class="wk-advisory-top">
                    <h2 class="wk-advisory-title" id="wkScenarioTitle">{{ $result['scenario']['name'] }}</h2>
                    <button type="button" id="wkWaCta" class="wk-wa-btn">
                        Konsultasi Hasil via WhatsApp &rarr;
                    </button>
                </div>
                <ul class="wk-advisory-list" id="wkAdvisoryList">
                    @foreach($result['advisories'] as $adv)
                        <li>{{ $adv }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="wk-result-meta">
                <span>Menampilkan <strong id="wkCount">{{ $result['total'] }}</strong> alat yang sesuai dengan profil bengkel Anda</span>
                <a href="{{ route('products') }}" style="color:#0084ff;font-weight:600;text-decoration:none;">Lihat Semua Katalog &rarr;</a>
            </div>

            <div class="sv-grid" id="wkProductsGrid">
                @foreach($result['products'] as $prod)
                    <a href="{{ $prod['url'] }}" class="sv-card">
                        <div class="sv-card-thumb">
                            <img src="{{ $prod['image'] }}" alt="{{ $prod['alt'] }}" loading="lazy">
                        </div>
                        <div class="sv-card-body">
                            <h3 class="sv-card-title">{{ $prod['name'] }}</h3>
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
        </section>
    </div>
</main>

<script>
(function () {
    var state = @json($selected);
    var waText = @json($result['wa_text']);
    var apiUrl = @json(route('workshop.consultant.recommend'));
    var waBtn = document.getElementById('wkWaCta');
    var titleEl = document.getElementById('wkScenarioTitle');
    var advEl = document.getElementById('wkAdvisoryList');
    var countEl = document.getElementById('wkCount');
    var gridEl = document.getElementById('wkProductsGrid');

    function esc(str) {
        var d = document.createElement('div');
        d.textContent = str || '';
        return d.innerHTML;
    }

    function renderResult(data) {
        if (!data) return;
        waText = data.wa_text || waText;
        titleEl.textContent = (data.scenario && data.scenario.name) ? data.scenario.name : '';
        countEl.textContent = data.total || 0;

        advEl.innerHTML = (data.advisories || []).map(function (item) {
            return '<li>' + esc(item) + '</li>';
        }).join('');

        var starSvg = '<svg width="12" height="12" viewBox="0 0 24 24" fill="#f59e0b"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
        var starsHtml = starSvg + starSvg + starSvg + starSvg + starSvg;

        gridEl.innerHTML = (data.products || []).map(function (p) {
            return '<a href="' + esc(p.url) + '" class="sv-card">'
                + '<div class="sv-card-thumb"><img src="' + esc(p.image) + '" alt="' + esc(p.alt) + '" loading="lazy"></div>'
                + '<div class="sv-card-body">'
                + '<h3 class="sv-card-title">' + esc(p.name) + '</h3>'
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
            .catch(function () {
                gridEl.style.opacity = '1';
            });
    }

    document.querySelectorAll('.wk-options').forEach(function (group) {
        var key = group.getAttribute('data-group');
        group.querySelectorAll('.wk-pill').forEach(function (btn) {
            btn.addEventListener('click', function () {
                group.querySelectorAll('.wk-pill').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                state[key] = btn.getAttribute('data-value');
                updateRecommendations();
            });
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
