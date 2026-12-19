@php
    $historyItems = [
        [
            'year' => '2004',
            'l1'   => 'Awal Perjalanan di Surabaya',
            'l2'   => 'Fokus penyediaan peralatan bengkel otomotif',
        ],
        [
            'year' => '2012',
            'l1'   => 'Menjadi Usaha Mandiri (UD)',
            'l2'   => 'Berdiri independen sebagai agen alat bengkel',
        ],
        [
            'year' => '2015',
            'l1'   => 'Top Distributor Award',
            'l2'   => 'Sole distributor resmi Lawrence Auto Machinery USA',
        ],
        [
            'year' => '2018',
            'l1'   => 'Transformasi Menjadi CV',
            'l2'   => 'Penguatan struktur usaha & kepercayaan klien',
        ],
        [
            'year' => '2022',
            'l1'   => 'Berkembang Menjadi PJE Group',
            'l2'   => 'Menaungi beberapa badan usaha & perluasan pasar',
        ],
        [
            'year' => 'Saat Ini',
            'l1'   => 'Trusted Workshop Partner',
            'l2'   => 'Ekspansi produk, instalasi & purna jual nasional',
        ],
    ];
    $historyImg = asset('images/pje-company-history.jpg') . '?v=' . (file_exists(public_path('images/pje-company-history.jpg')) ? filemtime(public_path('images/pje-company-history.jpg')) : '1');
@endphp

<section class="pje-hist-section" id="history">
    <style>
        .pje-hist-section {
            background: #FFFFFF;
            padding: 5.5rem 0;
            border-top: 1px solid #E2E8F0;
            position: relative;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
        }
        .pje-hist-wrap {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: 3.5rem;
            align-items: center;
        }
        .pje-hist-left {
            display: flex;
            flex-direction: column;
        }
        .pje-hist-head {
            padding: 0 1.5rem 0 2.5rem;
            margin-bottom: 2.25rem;
        }
        .pje-hist-title-row {
            display: flex;
            align-items: baseline;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-bottom: 0.65rem;
        }
        .pje-hist-title {
            font-size: clamp(2.6rem, 4.8vw, 4rem);
            font-weight: 700;
            line-height: 0.96;
            letter-spacing: -0.04em;
            color: #0F172A;
            margin: 0;
            -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 45%, rgba(0, 0, 0, 0.55) 100%);
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 45%, rgba(0, 0, 0, 0.55) 100%);
        }
        .pje-hist-tag {
            font-size: 0.85rem;
            font-weight: 600;
            color: #0084ff;
        }
        .pje-hist-sub {
            font-size: 0.92rem;
            color: #64748B;
            line-height: 1.6;
            margin: 0;
        }
        .pje-hist-pill-img {
            width: 100%;
            height: 360px;
            border-radius: 0 220px 220px 0;
            overflow: hidden;
            position: relative;
            background: #0F172A;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.12);
        }
        .pje-hist-pill-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .pje-hist-pill-img::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0, 132, 255, 0.18) 0%, transparent 65%);
            pointer-events: none;
        }

        /* Right: Clean Vertical Timeline */
        .pje-hist-right {
            padding: 0 2rem 0 0.5rem;
        }
        .pje-hist-list {
            display: flex;
            flex-direction: column;
            gap: 1.65rem;
            position: relative;
        }
        .pje-hist-row {
            display: grid;
            grid-template-columns: 112px 26px 1fr;
            align-items: center;
            gap: 1rem;
            position: relative;
        }
        /* Continuous vertical connector line through the dot column */
        .pje-hist-row:not(:last-child)::after {
            content: '';
            position: absolute;
            left: calc(112px + 1rem + 12px);
            top: 50%;
            height: calc(100% + 1.65rem);
            width: 1.5px;
            background: #CBD5E1;
            z-index: 1;
        }
        .pje-hist-year {
            background: linear-gradient(135deg, #0084ff 0%, #0066cc 100%);
            color: #FFFFFF;
            font-size: 0.82rem;
            font-weight: 700;
            text-align: center;
            padding: 0.45rem 0.75rem;
            border-radius: 99px;
            box-shadow: 0 6px 16px rgba(0, 132, 255, 0.25);
            white-space: nowrap;
        }
        .pje-hist-dot-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
        }
        .pje-hist-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #FFFFFF;
            border: 2.5px solid #0084ff;
        }
        .pje-hist-lines {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }
        .pje-hist-line {
            display: flex;
            align-items: baseline;
            gap: 0.55rem;
            font-size: 0.86rem;
            line-height: 1.45;
        }
        .pje-hist-num {
            font-size: 0.72rem;
            font-weight: 700;
            color: #0084ff;
            flex-shrink: 0;
        }
        .pje-hist-l1 {
            font-weight: 600;
            color: #0F172A;
        }
        .pje-hist-l2 {
            color: #64748B;
            font-weight: 400;
        }

        @media (max-width: 960px) {
            .pje-hist-section {
                padding: 3.75rem 0;
            }
            .pje-hist-wrap {
                grid-template-columns: 1fr;
                gap: 2.25rem;
            }
            .pje-hist-head {
                padding: 0 1.25rem;
                margin-bottom: 1.5rem;
            }
            .pje-hist-pill-img {
                height: 230px;
                width: 92%;
                border-radius: 0 140px 140px 0;
            }
            .pje-hist-right {
                padding: 0 1.25rem;
            }
            .pje-hist-row {
                grid-template-columns: 96px 22px 1fr;
                gap: 0.75rem;
            }
            .pje-hist-row:not(:last-child)::after {
                left: calc(96px + 0.75rem + 10px);
            }
            .pje-hist-year {
                font-size: 0.76rem;
                padding: 0.4rem 0.5rem;
            }
            .pje-hist-line {
                font-size: 0.82rem;
            }
        }
    </style>

    <div class="pje-hist-wrap">
        {{-- Left Column: Title + Short Sub + Half-Pill Workshop Image --}}
        <div class="pje-hist-left" data-aos="fade-right">
            <div class="pje-hist-head">
                <div class="pje-hist-title-row">
                    <h2 class="pje-hist-title">Company History</h2>
                    <span class="pje-hist-tag">PJE Group</span>
                </div>
                <p class="pje-hist-sub">
                    Lebih dari 20 tahun bertumbuh sebagai partner peralatan bengkel terpercaya di Indonesia.
                </p>
            </div>
            <div class="pje-hist-pill-img">
                <img src="{{ $historyImg }}" alt="Sejarah Panca Jaya Equipment" loading="lazy">
            </div>
        </div>

        {{-- Right Column: Concise Vertical Timeline --}}
        <div class="pje-hist-right" data-aos="fade-left">
            <div class="pje-hist-list">
                @foreach($historyItems as $hIdx => $item)
                    <div class="pje-hist-row" data-aos="fade-up" data-aos-delay="{{ $hIdx * 50 }}">
                        <div class="pje-hist-year">{{ $item['year'] }}</div>
                        <div class="pje-hist-dot-wrap" aria-hidden="true">
                            <span class="pje-hist-dot"></span>
                        </div>
                        <div class="pje-hist-lines">
                            <div class="pje-hist-line">
                                <span class="pje-hist-num">01</span>
                                <span class="pje-hist-l1">{{ $item['l1'] }}</span>
                            </div>
                            <div class="pje-hist-line">
                                <span class="pje-hist-num">02</span>
                                <span class="pje-hist-l2">{{ $item['l2'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
