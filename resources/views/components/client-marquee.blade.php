@php
    $marqueeClients = isset($clients) ? $clients : \App\Models\Client::active()->ordered()->get();

    $resolveClientSrc = function ($c) {
        $logo = ltrim((string) ($c->logo ?? ''), '/');
        if ($logo !== '' && file_exists(public_path('storage/' . $logo))) {
            return asset('storage/' . $logo);
        }
        if ($logo !== '' && file_exists(public_path('images/' . $logo))) {
            return asset('images/' . $logo);
        }
        $slugFile = 'images/clients/' . \Illuminate\Support\Str::slug((string) $c->name) . '.png';
        if (file_exists(public_path($slugFile))) {
            return asset($slugFile);
        }
        return null;
    };

    $dbLogoClients = $marqueeClients->map(function ($c) use ($resolveClientSrc) {
        $src = $resolveClientSrc($c);
        return $src ? [
            'src'  => $src,
            'alt'  => $c->auto_alt,
            'name' => $c->name,
        ] : null;
    })->filter()->values();

    $displayClients = $dbLogoClients->count() >= 18
        ? $dbLogoClients
        : collect(\Database\Seeders\ClientSeeder::clientData())->map(fn($c) => [
            'src'  => asset('images/clients/' . $c['slug'] . '.png'),
            'alt'  => 'Logo ' . $c['name'] . ' customer ' . (\App\Models\Setting::get('company_name', 'Panca Jaya Equipment')),
            'name' => $c['name'],
        ]);

    $clientSectionBg = \App\Models\Setting::get('page_home_client_bg') ?? '#FFFFFF';
@endphp

@if($displayClients->count() > 0)
    <style>
        .cv-clients-section {
            background: #ffffff;
            padding: 1.15rem 0 1.25rem;
            border-top: 1px solid #F1F5F9;
            border-bottom: 1px solid #F1F5F9;
            overflow: hidden;
            position: relative;
        }
        .cv-marquee-container {
            width: 100%;
            overflow: hidden;
            position: relative;
            display: flex;
        }
        .cv-marquee-container::before,
        .cv-marquee-container::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 140px;
            z-index: 2;
            pointer-events: none;
        }
        .cv-marquee-container::before {
            left: 0;
            background: linear-gradient(to right, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0));
        }
        .cv-marquee-container::after {
            right: 0;
            background: linear-gradient(to left, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0));
        }
        @keyframes scrollLeftSlow {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .cv-marquee-track {
            display: flex;
            align-items: center;
            gap: 4rem;
            padding: 0.5rem 1rem;
            width: max-content;
            animation: scrollLeftSlow 35s linear infinite;
        }
        .cv-marquee-container:hover .cv-marquee-track {
            animation-play-state: paused;
        }
        .cv-client-minimal-item {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 48px;
            padding: 0 0.5rem;
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }
        .cv-client-logo-img {
            max-height: 44px;
            max-width: 150px;
            width: auto;
            height: auto;
            object-fit: contain;
            filter: grayscale(100%);
            opacity: 0.6;
            transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            display: block;
        }
        .cv-client-minimal-item:hover .cv-client-logo-img {
            filter: grayscale(0%);
            opacity: 1;
            transform: scale(1.08);
        }
        @media (max-width: 768px) {
            .cv-clients-section {
                padding: 0.9rem 0 1rem;
            }
            .cv-marquee-track {
                gap: 2.25rem;
                animation-duration: 25s;
            }
            .cv-client-minimal-item {
                height: 38px;
            }
            .cv-client-logo-img {
                max-height: 36px;
                max-width: 120px;
            }
            .cv-marquee-container::before,
            .cv-marquee-container::after {
                width: 50px;
            }
        }
    </style>
    <section class="cv-clients-section" style="background: {{ $clientSectionBg }};">
        <div class="cv-marquee-container">
            <div class="cv-marquee-track">
                @foreach([1, 2] as $loopGroup)
                    @foreach($displayClients as $client)
                        <div class="cv-client-minimal-item">
                            <img src="{{ $client['src'] }}" alt="{{ $client['alt'] }}"
                                class="cv-client-logo-img" title="{{ $client['name'] }}" loading="lazy">
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </section>
@endif
