@php
$companyName = \App\Models\Setting::get('company_name') ?? 'Panca Jaya Equipment';
$iconLib = [
    'shield'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
    'check'    => '<path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    'award'    => '<circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>',
    'users'    => '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>',
    'tag'      => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>',
    'chat'     => '<path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>',
    'star'     => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
    'clock'    => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
    'zap'      => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
    'building' => '<path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m4 0h1m-5 4h1m4 0h1m-5 4h1m4 0h1"/>',
    'leaf'     => '<path d="M17 8C8 10 5.9 16.17 3.82 19.5L5.71 18c.68-.43 1.51-.56 2.28-.37C9.58 18.03 10.6 21 14 21c3.86 0 7-3.14 7-7 0-1.61-.53-3.1-1.42-4.29L17 8z"/>',
    'diamond'  => '<path d="M2.7 10.3a2.41 2.41 0 0 0 0 3.41l7.59 7.59a2.41 2.41 0 0 0 3.41 0l7.59-7.59a2.41 2.41 0 0 0 0-3.41L13.7 2.71a2.41 2.41 0 0 0-3.41 0L2.7 10.3z"/>',
];
$cardDefaults = [
    1 => ['num'=>'2004', 'title'=>'Berpengalaman 20+ Tahun',       'desc'=>'Berdiri sejak 2004 di Surabaya sebagai distributor peralatan bengkel otomotif, teknik, dan suku cadang terpercaya.', 'icon_key'=>'shield'],
    2 => ['num'=>'ISO',  'title'=>'Principal Global Terpercaya',   'desc'=>'Produk resmi dari HESHBON, Lawrence, CEMB, HANATECH, EAE, GREENS, KOHANDS, MARUNI, dan TOOLS SPERO.', 'icon_key'=>'award'],
    3 => ['num'=>'PRO',  'title'=>'Tenaga Teknis Andal',           'desc'=>'Tim teknis berpengalaman siap menangani pemasangan, instalasi, training mekanik, perawatan, dan perbaikan.', 'icon_key'=>'users'],
    4 => ['num'=>'500+', 'title'=>'Bengkel, Dealer & Institusi',   'desc'=>'Dipercaya bengkel umum, dealer resmi ATPM (Toyota, Mitsubishi, Suzuki, Daihatsu, Honda), hingga SMK & universitas.', 'icon_key'=>'building'],
    5 => ['num'=>'5in1', 'title'=>'5 Layanan Terpadu',             'desc'=>'Konsultasi pemilihan alat, pengadaan, instalasi & pelatihan, perawatan berkala, hingga penyediaan suku cadang.', 'icon_key'=>'tag'],
    6 => ['num'=>'24/7', 'title'=>'Konsultasi Gratis',             'desc'=>'Pendampingan ramah dan cepat untuk memilih peralatan bengkel yang tepat guna, aman, dan menguntungkan.', 'icon_key'=>'chat'],
];
$cards = [];
foreach ($cardDefaults as $i => $def) {
    $cards[$i] = [
        'num'      => \App\Models\Setting::get("value_card_{$i}_num")      ?? $def['num'],
        'title'    => \App\Models\Setting::get("value_card_{$i}_title")    ?? $def['title'],
        'desc'     => \App\Models\Setting::get("value_card_{$i}_desc")     ?? $def['desc'],
        'icon_key' => \App\Models\Setting::get("value_card_{$i}_icon_key") ?? $def['icon_key'],
        'icon_img' => \App\Models\Setting::get("value_card_{$i}_icon_img") ?? '',
    ];
}
@endphp

<section class="pje-adv-section" id="keunggulan">
    <style>
        .pje-adv-section {
            background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
            padding: 5.5rem 0 4.5rem;
            border-top: 1px solid #E2E8F0;
            position: relative;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
        }
        .pje-adv-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
            position: relative;
        }
        .pje-adv-watermark {
            text-align: center;
            font-size: clamp(3rem, 9vw, 6.5rem);
            font-weight: 700;
            letter-spacing: -0.04em;
            line-height: 0.92;
            margin: 0;
            color: #0F172A;
            user-select: none;
            -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.9) 20%, rgba(0, 0, 0, 0.1) 95%);
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.9) 20%, rgba(0, 0, 0, 0.1) 95%);
        }
        .pje-adv-subhead {
            text-align: center;
            font-size: 1.15rem;
            font-weight: 600;
            color: #0F172A;
            margin: 0.65rem 0 0.35rem;
        }
        .pje-adv-subdesc {
            text-align: center;
            max-width: 640px;
            margin: 0 auto;
            font-size: 0.94rem;
            color: #64748B;
            line-height: 1.6;
        }
        .pje-adv-track {
            display: flex;
            gap: 1.25rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding: 2.5rem 0.25rem 1.25rem;
            margin-top: 0.75rem;
            position: relative;
            z-index: 2;
        }
        .pje-adv-track::-webkit-scrollbar {
            display: none;
        }
        .pje-adv-card {
            flex: 0 0 calc(25% - 0.9375rem);
            min-width: 260px;
            scroll-snap-align: start;
            position: relative;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 3.1rem 1.4rem 1.85rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            min-height: 275px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .pje-adv-card:hover {
            transform: translateY(-4px);
            border-color: #0084ff;
            box-shadow: 0 16px 36px rgba(0, 132, 255, 0.1);
        }
        .pje-adv-glow {
            position: absolute;
            inset: 0;
            border-radius: 14px;
            background: radial-gradient(ellipse at 50% 0%, rgba(0, 132, 255, 0.08) 0%, transparent 65%);
            pointer-events: none;
        }
        .pje-adv-icon-wrap {
            position: absolute;
            top: -22px;
            left: 50%;
            transform: translateX(-50%);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0084ff, #005ec4);
            border: 2px solid #FFFFFF;
            box-shadow: 0 6px 18px rgba(0, 132, 255, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            z-index: 3;
        }
        .pje-adv-icon-wrap img {
            width: 20px;
            height: 20px;
            object-fit: contain;
        }
        .pje-adv-desc {
            position: relative;
            z-index: 2;
            font-size: 0.9rem;
            line-height: 1.65;
            color: #475569;
            margin: 0 0 1.75rem;
        }
        .pje-adv-bottom {
            position: relative;
            z-index: 2;
            margin-top: auto;
        }
        .pje-adv-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 0.25rem;
        }
        .pje-adv-tag {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            color: #0084ff;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .pje-adv-progress-wrap {
            width: 100%;
            height: 2px;
            background: #E2E8F0;
            margin-top: 1.75rem;
            position: relative;
            overflow: hidden;
            border-radius: 99px;
        }
        .pje-adv-progress-bar {
            width: 28%;
            height: 100%;
            background: #0084ff;
            border-radius: 99px;
            transform: translateX(0%);
            transition: transform 0.15s ease-out;
        }

        @media (max-width: 1024px) {
            .pje-adv-card {
                flex: 0 0 calc(50% - 0.625rem);
            }
        }
        @media (max-width: 640px) {
            .pje-adv-section {
                padding: 3.75rem 0 3.25rem;
            }
            .pje-adv-watermark {
                font-size: 2.65rem;
            }
            .pje-adv-subhead {
                font-size: 1rem;
            }
            .pje-adv-track {
                gap: 1rem;
                padding-top: 2.25rem;
            }
            .pje-adv-card {
                flex: 0 0 82vw;
                min-width: 82vw;
                min-height: 245px;
                padding: 2.9rem 1.25rem 1.65rem;
            }
        }
    </style>

    <div class="pje-adv-inner">
        <h2 class="pje-adv-watermark" aria-label="Keunggulan">Keunggulan</h2>
        <p class="pje-adv-subhead">{{ \App\Models\Setting::get('value_section_title') ?? 'Mengapa Pilih ' . $companyName . '?' }}</p>
        <p class="pje-adv-subdesc">{{ \App\Models\Setting::get('value_section_desc') ?? 'Distributor resmi peralatan bengkel otomotif, teknik, dan industri dengan layanan konsultasi, instalasi, pelatihan, serta purna jual profesional sejak 2004.' }}</p>

        <div class="pje-adv-track" id="pjeAdvTrack">
            @foreach($cards as $i => $card)
                @php $iconSvg = $iconLib[$card['icon_key']] ?? $iconLib['star']; @endphp
                <article class="pje-adv-card" data-aos="fade-up" data-aos-delay="{{ ($i - 1) * 70 }}">
                    <div class="pje-adv-glow"></div>
                    <div class="pje-adv-icon-wrap" aria-hidden="true">
                        @if(!empty($card['icon_img']))
                            <img src="{{ asset('storage/' . $card['icon_img']) }}" alt="{{ $card['title'] }}">
                        @else
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                {!! $iconSvg !!}
                            </svg>
                        @endif
                    </div>
                    <p class="pje-adv-desc">{{ $card['desc'] }}</p>
                    <div class="pje-adv-bottom">
                        <div class="pje-adv-title">{{ $card['title'] }}</div>
                        @if(!empty($card['num']))
                            <span class="pje-adv-tag">{{ $card['num'] }}</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pje-adv-progress-wrap" aria-hidden="true">
            <div class="pje-adv-progress-bar" id="pjeAdvProgress"></div>
        </div>
    </div>

    <script>
        (function() {
            var track = document.getElementById('pjeAdvTrack');
            var bar   = document.getElementById('pjeAdvProgress');
            if (!track || !bar) return;
            function updateAdvProgress() {
                var wrap = bar.parentElement;
                var maxScroll = track.scrollWidth - track.clientWidth;
                if (maxScroll <= 2) {
                    if (wrap) wrap.style.display = 'none';
                    return;
                }
                if (wrap) wrap.style.display = '';
                var ratio = Math.min(1, Math.max(0, track.scrollLeft / maxScroll));
                bar.style.width = '28%';
                bar.style.transform = 'translateX(' + (ratio * 257) + '%)';
            }
            track.addEventListener('scroll', updateAdvProgress, { passive: true });
            window.addEventListener('resize', updateAdvProgress);
            window.addEventListener('load', updateAdvProgress);
            updateAdvProgress();
        })();
    </script>
</section>
