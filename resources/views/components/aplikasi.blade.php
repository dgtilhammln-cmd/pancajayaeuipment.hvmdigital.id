@php
    if (!isset($settings)) {
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
    }

    $segmentsList = [
        [
            'title' => 'Bengkel Umum',
            'tag'   => 'Servis & Tyre Shop',
            'desc'  => 'Penyediaan car lift, tyre changer, wheel balancer, spooring 3D, nitrogen generator, dan peralatan servis harian.',
            'icon'  => '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
        ],
        [
            'title' => 'Bengkel Resmi & ATPM',
            'tag'   => 'Dealer Nasional',
            'desc'  => 'Partner peralatan service station berstandar internasional untuk dealer resmi Toyota, Mitsubishi, Suzuki, Daihatsu, dan Honda.',
            'icon'  => '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m4 0h1m-5 4h1m4 0h1m-5 4h1m4 0h1"/></svg>',
        ],
        [
            'title' => 'Lembaga Pelatihan',
            'tag'   => 'Workshop Training',
            'desc'  => 'Alat peraga keterampilan mekanik, sistem diagnostik kendaraan, dan perlengkapan pelatihan kerja otomotif.',
            'icon'  => '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>',
        ],
        [
            'title' => 'SMK & Universitas',
            'tag'   => 'Pendidikan Kejuruan',
            'desc'  => 'Engine trainer, perkakas teknik, dan alat praktik bengkel modern untuk institusi pendidikan otomotif & mesin.',
            'icon'  => '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
        ],
        [
            'title' => 'Fabrikasi & Industri',
            'tag'   => 'Industrial Equipment',
            'desc'  => 'Mesin bubut, milling, air compressor, peralatan hidrolik, pneumatic tools, serta suku cadang untuk industri.',
            'icon'  => '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>',
        ],
    ];
@endphp

<section class="pje-seg-section" id="aplikasi">
    <div class="pje-seg-inner">
        <h2 class="pje-seg-watermark" aria-label="Segmen Pelanggan">Segmen Pelanggan</h2>

        <div class="pje-seg-track" id="pjeSegTrack">
            @foreach($segmentsList as $sIdx => $seg)
                <article class="pje-seg-card" data-aos="fade-up" data-aos-delay="{{ $sIdx * 80 }}">
                    <div class="pje-seg-glow"></div>
                    <div class="pje-seg-icon-wrap" aria-hidden="true">
                        {!! $seg['icon'] !!}
                    </div>
                    <p class="pje-seg-quote">{{ $seg['desc'] }}</p>
                    <div class="pje-seg-author">
                        <div class="pje-seg-name">{{ $seg['title'] }}</div>
                        <div class="pje-seg-role">{{ $seg['tag'] }}</div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pje-seg-progress-wrap" aria-hidden="true">
            <div class="pje-seg-progress-bar" id="pjeSegProgress"></div>
        </div>
    </div>

    <style>
        .pje-seg-section {
            background: linear-gradient(180deg, #0084ff 0%, #005ec4 55%, #003b82 100%) !important;
            padding: 5.5rem 0 4.5rem;
            position: relative;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
        }
        .pje-seg-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
            position: relative;
        }
        .pje-seg-watermark {
            text-align: center;
            font-size: clamp(2.6rem, 8.2vw, 6.25rem);
            font-weight: 700;
            letter-spacing: -0.04em;
            line-height: 0.94;
            margin: 0;
            color: #FFFFFF !important;
            user-select: none;
            -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 20%, rgba(0, 0, 0, 0.15) 95%);
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 20%, rgba(0, 0, 0, 0.15) 95%);
        }
        .pje-seg-track {
            display: flex;
            gap: 1.15rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding: 2.25rem 0.25rem 1.25rem;
            margin-top: -1.55rem;
            position: relative;
            z-index: 2;
        }
        .pje-seg-track::-webkit-scrollbar {
            display: none;
        }
        .pje-seg-card {
            flex: 0 0 calc(20% - 0.92rem);
            min-width: 220px;
            scroll-snap-align: start;
            position: relative;
            background: rgba(0, 32, 74, 0.42);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            padding: 3.1rem 1.25rem 1.85rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            min-height: 295px;
            transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
        }
        .pje-seg-card:hover {
            transform: translateY(-4px);
            background: rgba(0, 32, 74, 0.58);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 18px 40px rgba(0, 25, 65, 0.45), 0 0 26px rgba(255, 255, 255, 0.14);
        }
        .pje-seg-glow {
            position: absolute;
            inset: 0;
            border-radius: 14px;
            background: radial-gradient(ellipse at 50% 0%, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0.04) 48%, transparent 75%);
            pointer-events: none;
        }
        .pje-seg-icon-wrap {
            position: absolute;
            top: -22px;
            left: 50%;
            transform: translateX(-50%);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #38bdf8, #0058b8 85%);
            border: 1.5px solid rgba(255, 255, 255, 0.65);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            z-index: 3;
        }
        .pje-seg-quote {
            position: relative;
            z-index: 2;
            font-size: 0.88rem;
            line-height: 1.62;
            color: #F1F5F9 !important;
            margin: 0 0 1.75rem;
            font-weight: 400;
        }
        .pje-seg-author {
            position: relative;
            z-index: 2;
            margin-top: auto;
        }
        .pje-seg-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #FFFFFF !important;
            margin-bottom: 0.2rem;
        }
        .pje-seg-role {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.75) !important;
            line-height: 1.4;
        }
        .pje-seg-progress-wrap {
            width: 100%;
            height: 2px;
            background: rgba(255, 255, 255, 0.2);
            margin-top: 2rem;
            position: relative;
            overflow: hidden;
            border-radius: 99px;
        }
        .pje-seg-progress-bar {
            width: 28%;
            height: 100%;
            background: #FFFFFF;
            border-radius: 99px;
            transform: translateX(0%);
            transition: transform 0.15s ease-out;
        }

        @media (max-width: 1024px) {
            .pje-seg-card {
                flex: 0 0 calc(50% - 0.625rem);
                min-width: 240px;
            }
        }
        @media (max-width: 640px) {
            .pje-seg-section {
                padding: 3.75rem 0 3.25rem;
            }
            .pje-seg-watermark {
                font-size: 2.35rem;
            }
            .pje-seg-track {
                margin-top: -0.85rem;
                padding-top: 2rem;
                gap: 1rem;
            }
            .pje-seg-card {
                flex: 0 0 82vw;
                min-width: 82vw;
                min-height: 265px;
                padding: 3rem 1.25rem 1.75rem;
            }
            .pje-seg-quote {
                font-size: 0.875rem;
            }
        }
    </style>

    <script>
        (function() {
            var track = document.getElementById('pjeSegTrack');
            var bar   = document.getElementById('pjeSegProgress');
            if (!track || !bar) return;
            function updateSegProgress() {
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
            track.addEventListener('scroll', updateSegProgress, { passive: true });
            window.addEventListener('resize', updateSegProgress);
            window.addEventListener('load', updateSegProgress);
            updateSegProgress();
        })();
    </script>
</section>
