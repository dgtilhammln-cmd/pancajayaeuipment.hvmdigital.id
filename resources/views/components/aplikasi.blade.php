@php
    if (!isset($settings)) {
        $settings = \App\Models\Setting::all()->pluck('value', 'key');
    }

    $segmentsList = [
        [
            'title' => 'Bengkel Umum',
            'desc'  => 'Car lift, tyre changer, wheel balancer, spooring 3D, dan peralatan servis harian.',
        ],
        [
            'title' => 'Bengkel Resmi & ATPM',
            'desc'  => 'Standar peralatan service station untuk dealer resmi Toyota, Mitsubishi, Suzuki, Daihatsu, Honda.',
        ],
        [
            'title' => 'Lembaga Pelatihan',
            'desc'  => 'Alat peraga keterampilan mekanik dan perlengkapan workshop pelatihan otomotif.',
        ],
        [
            'title' => 'SMK & Universitas',
            'desc'  => 'Engine trainer, perkakas teknik, dan alat praktik pendidikan kejuruan otomotif & mesin.',
        ],
        [
            'title' => 'Fabrikasi & Industri',
            'desc'  => 'Mesin bubut, milling, air compressor, hidrolik, pneumatic tools, dan suku cadang.',
        ],
    ];
@endphp

<section class="pje-seg-section" id="aplikasi">
    <style>
        .pje-seg-section {
            background: linear-gradient(135deg, #0084ff 0%, #0066cc 58%, #004ea8 100%) !important;
            padding: 5.25rem 1.5rem;
            position: relative;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
        }
        .pje-seg-inner {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .pje-seg-header {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 3.25rem;
        }
        .pje-seg-title {
            font-size: clamp(2rem, 3.5vw, 3rem);
            font-weight: 500;
            color: #FFFFFF !important;
            line-height: 1.15;
            letter-spacing: -0.025em;
            margin: 0 0 0.65rem;
            font-family: 'Montserrat', sans-serif;
        }
        .pje-seg-subtitle {
            font-size: 1.1rem;
            font-weight: 500;
            font-style: italic;
            color: rgba(255, 255, 255, 0.9) !important;
            margin: 0;
        }
        .pje-seg-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 1.15rem;
        }
        .pje-seg-card {
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 10px;
            padding: 1.6rem 1.3rem;
            min-height: 235px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), background 0.3s ease, box-shadow 0.3s ease;
        }
        .pje-seg-card:hover {
            transform: translateY(-6px);
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.45);
            box-shadow: 0 18px 38px rgba(0, 35, 90, 0.28);
        }
        .pje-seg-arrow {
            color: rgba(255, 255, 255, 0.92);
            margin-bottom: 2.25rem;
            display: inline-flex;
            transition: transform 0.25s ease;
        }
        .pje-seg-card:hover .pje-seg-arrow {
            transform: translate(-3px, -3px);
        }
        .pje-seg-card-title {
            font-size: 1.02rem;
            font-weight: 600;
            color: #FFFFFF !important;
            margin: 0 0 0.5rem;
            line-height: 1.3;
        }
        .pje-seg-card-desc {
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.86) !important;
            line-height: 1.55;
            margin: 0;
        }

        @media (max-width: 1024px) {
            .pje-seg-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        @media (max-width: 640px) {
            .pje-seg-section {
                padding: 3.5rem 1.25rem;
            }
            .pje-seg-header {
                margin-bottom: 2rem;
            }
            .pje-seg-subtitle {
                font-size: 0.95rem;
            }
            .pje-seg-grid {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                gap: 0.9rem;
                padding-bottom: 0.75rem;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }
            .pje-seg-grid::-webkit-scrollbar {
                display: none;
            }
            .pje-seg-card {
                flex: 0 0 72vw;
                min-width: 72vw;
                min-height: 210px;
                scroll-snap-align: start;
                padding: 1.4rem 1.2rem;
            }
        }
    </style>

    <div class="pje-seg-inner">
        <div class="pje-seg-header" data-aos="fade-up">
            <h2 class="pje-seg-title">
                {!! nl2br(e($settings['aplikasi_section_title'] ?? 'Segmen Pelanggan')) !!}
            </h2>
            <p class="pje-seg-subtitle">
                {{ $settings['aplikasi_section_label'] ?? 'Solusi Peralatan Bengkel Terpercaya' }}
            </p>
        </div>

        <div class="pje-seg-grid">
            @foreach($segmentsList as $idx => $seg)
                <div class="pje-seg-card" data-aos="fade-up" data-aos-delay="{{ $idx * 70 }}">
                    <div class="pje-seg-arrow" aria-hidden="true">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <line x1="17" y1="17" x2="7" y2="7"></line>
                            <polyline points="7 17 7 7 17 7"></polyline>
                        </svg>
                    </div>
                    <div>
                        <h3 class="pje-seg-card-title">{{ $seg['title'] }}</h3>
                        <p class="pje-seg-card-desc">{{ $seg['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
