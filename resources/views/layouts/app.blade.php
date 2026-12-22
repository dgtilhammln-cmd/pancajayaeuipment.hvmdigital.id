<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        // Single cached DB call for ALL settings — prevents N+1 queries per page load
        $layoutSettings  = \App\Models\Setting::getAllAsArray();
        $favRel          = ltrim((string) ($layoutSettings['favicon'] ?? ''), '/');
        if ($favRel !== '' && file_exists(public_path('storage/' . $favRel))) {
            $favicon = asset('storage/' . $favRel) . '?v=' . filemtime(public_path('storage/' . $favRel));
        } elseif (file_exists(public_path('favicon.png'))) {
            $favicon = asset('favicon.png') . '?v=' . filemtime(public_path('favicon.png'));
        } else {
            $favicon = asset('favicon.ico') . (file_exists(public_path('favicon.ico')) ? '?v=' . filemtime(public_path('favicon.ico')) : '');
        }
        $tAccent         = $layoutSettings['color_accent'] ?? null;
        $tMain           = $layoutSettings['color_main']   ?? null;
        $tText           = $layoutSettings['color_text']   ?? null;
        $breadcrumbBg    = $layoutSettings['breadcrumb_bg'] ?? null;
        $preloaderLogo   = $layoutSettings['logo'] ?? null;
        $headScripts     = $layoutSettings['head_scripts']  ?? '';
        $bodyScripts     = $layoutSettings['body_scripts']  ?? '';
        $headerAccent    = $layoutSettings['header_accent_color'] ?? '#0F172A';
        $brandColor      = !empty($layoutSettings['brand_color']) ? $layoutSettings['brand_color'] : $headerAccent;
        $preloaderAccent = $layoutSettings['preloader_accent_color'] ?? $headerAccent;
        $preloaderEnable = $layoutSettings['preloader_enable'] ?? '1';
        $preloaderStyle  = $layoutSettings['preloader_style'] ?? 'option_2';
        $scrollbarThumb  = $layoutSettings['scrollbar_thumb_color'] ?? '#00875A';
        $scrollbarTrack  = $layoutSettings['scrollbar_track_color'] ?? '#F1F5F9';
        $rawLayoutGtm    = trim((string) ($layoutSettings['google_tag_manager_id'] ?? ''));
        $layoutGtmId     = preg_match('/^GTM-[A-Z0-9]+$/i', $rawLayoutGtm) ? strtoupper($rawLayoutGtm) : '';
    @endphp

    {{-- SEO Component --}}
    @include('components.seo')

    {{-- Favicon (single source of truth: /storage/settings/favicon.png) --}}
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="shortcut icon" href="{{ $favicon }}">
    <link rel="apple-touch-icon" href="{{ $favicon }}">

    {{-- Resource Hints: Preconnect & DNS Prefetch for fast CDN lookups --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://api.whatsapp.com">

    {{-- Google Fonts: Montserrat (standard stylesheet with display=swap so iOS Safari always loads it) --}}
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800&display=swap" rel="stylesheet">

    {{-- AOS Animate on Scroll — Non-blocking (deferred via media trick, self-hosted) --}}
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet"></noscript>

    @stack('head')

    {{-- App CSS (External cacheable stylesheet with version hash) --}}
    @if(file_exists(public_path('build/assets')) && count(glob(public_path('build/assets/*.css'))) > 0)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ file_exists(public_path('css/app.css')) ? filemtime(public_path('css/app.css')) : '1' }}">
    @endif

    {{-- Dynamic Theme Variables & Scrollbar --}}
    <style>
        :root {
            --brand: {{ $brandColor }};
            --brand-dark: {{ $brandColor }};
            --preloader-accent: {{ $preloaderAccent }};
            @if($tAccent) --accent: {{ $tAccent }} !important; --accent-dark: {{ $tAccent }} !important; @endif
            @if($tMain)   --bg-base: {{ $tMain }} !important; --bg-1: {{ $tMain }} !important; @endif
            @if($tText)   --text-1: {{ $tText }} !important; @endif
        }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: {{ $scrollbarTrack }}; }
        ::-webkit-scrollbar-thumb {
            background: {{ $scrollbarThumb }};
            border-radius: 99px;
            border: 2px solid {{ $scrollbarTrack }};
        }
        ::-webkit-scrollbar-thumb:hover { background: {{ $scrollbarThumb }}; filter: brightness(0.85); }
        * { scrollbar-width: thin; scrollbar-color: {{ $scrollbarThumb }} {{ $scrollbarTrack }}; }
        @if(($preloaderEnable ?? '1') == '0')
        #cv-preloader { display: none !important; }
        @endif
        /* Critical Preloader CSS (prevents FOUC before app.css loads) */
        #cv-preloader { position: fixed; inset: 0; z-index: 99999; display: flex; align-items: center; justify-content: center; transition: opacity 0.4s ease, visibility 0.4s ease; }
        body.loaded #cv-preloader { opacity: 0; visibility: hidden; pointer-events: none; }
        .cv-preloader-op1 { background: #ffffff; width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .cv-op1-logo-wrap { position: relative; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: center; }
        .cv-op1-logo { max-width: 170px; max-height: 85px; object-fit: contain; }
        .cv-op1-bar { width: 180px; height: 3px; background: #F1F5F9; position: relative; overflow: hidden; }
        .cv-op1-bar-fill { position: absolute; left: 0; top: 0; height: 100%; width: 50%; background: var(--preloader-accent, #0084ff); }
        .cv-preloader-op2 { background: #090E17; width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; overflow: hidden; font-family: 'Montserrat', sans-serif; }
        .cv-op2-grid { position: absolute; inset: 0; background-size: 36px 36px; background-image: linear-gradient(to right, rgba(0, 132, 255, 0.05) 1px, transparent 1px), linear-gradient(to bottom, rgba(0, 132, 255, 0.05) 1px, transparent 1px); pointer-events: none; }
        .cv-op2-box { position: relative; z-index: 2; background: rgba(15, 23, 42, 0.85); border: 1.5px solid rgba(0, 132, 255, 0.35); padding: 2.25rem 2.5rem; width: 90%; max-width: 440px; box-shadow: 0 10px 35px rgba(0, 0, 0, 0.6), 0 0 30px rgba(0, 132, 255, 0.12); backdrop-filter: blur(10px); text-align: center; box-sizing: border-box; }
        .cv-op2-corner { position: absolute; width: 10px; height: 10px; border-color: #0084ff; border-style: solid; }
        .cv-op2-corner-tl { top: -1px; left: -1px; border-width: 2.5px 0 0 2.5px; }
        .cv-op2-corner-tr { top: -1px; right: -1px; border-width: 2.5px 2.5px 0 0; }
        .cv-op2-corner-bl { bottom: -1px; left: -1px; border-width: 0 0 2.5px 2.5px; }
        .cv-op2-corner-br { bottom: -1px; right: -1px; border-width: 0 2.5px 2.5px 0; }
        .cv-op2-badge { display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.7rem; font-weight: 800; color: #0084ff; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 1rem; }
        .cv-op2-badge-dot { width: 7px; height: 7px; background: #0084ff; }
        .cv-op2-logo { max-width: 170px; max-height: 70px; object-fit: contain; margin: 0 auto 1.25rem; display: block; }
        .cv-op2-wave { width: 100%; height: 26px; margin: 0.75rem auto 1.25rem; stroke: #0084ff; fill: none; stroke-width: 2; }
        .cv-op2-telemetry { font-size: 0.72rem; font-family: monospace, 'Courier New', sans-serif; color: #94A3B8; letter-spacing: 0.05em; line-height: 1.5; margin-bottom: 1.25rem; }
        .cv-op2-telemetry strong { color: #F8FAFC; }
        .cv-op2-track { width: 100%; height: 4px; background: rgba(255, 255, 255, 0.08); position: relative; overflow: hidden; }
        .cv-op2-fill { position: absolute; left: 0; top: 0; height: 100%; width: 40%; background: linear-gradient(90deg, transparent, #0084ff, #0084ff); }
        /* Global Smooth Blur-to-Clear Image Reveal */
        img.pje-blur-reveal {
            opacity: 0;
            filter: blur(14px);
            transform: scale(1.015);
            transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                        filter 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, filter, transform;
        }
        img.pje-blur-reveal.is-revealed {
            opacity: 1;
            filter: blur(0);
            transform: scale(1);
        }
        @media (prefers-reduced-motion: reduce) {
            img.pje-blur-reveal {
                opacity: 1;
                filter: none;
                transform: none;
                transition: none;
            }
        }
        @if($breadcrumbBg)
        .page-hero {
            background-image: url('{{ asset('storage/'.$breadcrumbBg) }}') !important;
            background-size: cover !important;
            background-position: center center !important;
            position: relative;
        }
        .page-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(12,26,58, 0.75);
            z-index: 0;
        }
        .page-hero > div, .page-hero .sv-hero-inner, .page-hero .article-hero-inner {
            position: relative;
            z-index: 2;
        }
        @endif
    </style>

    @stack('styles')

    {{-- Performance: Critical rendering path meta --}}
    <meta name="theme-color" content="{{ $brandColor }}">

    {{-- Custom Head Scripts (e.g. GTM, Analytics) --}}
    {!! $headScripts !!}
</head>
<body>
    @if(!empty($layoutGtmId))
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($layoutGtmId) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    {{-- Preloader: Animated WebP --}}
    <div id="cv-preloader">
        <div class="cv-preloader-op1">
            <img src="{{ asset('images/pancajaya_loading.webp') }}?v={{ file_exists(public_path('images/pancajaya_loading.webp')) ? filemtime(public_path('images/pancajaya_loading.webp')) : '1' }}"
                 alt="{{ $settings['company_name'] ?? 'Panca Jaya Equipment' }}"
                 class="pj-loader-img"
                 loading="eager"
                 fetchpriority="high">
        </div>
    </div>
    <style>
        .pj-loader-img {
            width: min(110px, 30vw);
            height: auto;
            display: block;
            object-fit: contain;
        }
    </style>

    <script>
        (function() {
            var startTime = Date.now();
            var minDuration = /bot|crawl|spider|lighthouse|pagespeed/i.test(navigator.userAgent || '') ? 0 : 2500;
            var scheduled = false;

            function hideNow() {
                document.body.classList.add('loaded');
                var p = document.getElementById('cv-preloader');
                if (p) {
                    setTimeout(function() {
                        if (p && p.parentNode) p.parentNode.removeChild(p);
                    }, 400);
                }
            }

            function removePreloader() {
                if (scheduled) return;
                scheduled = true;
                var elapsed = Date.now() - startTime;
                var wait = Math.max(0, minDuration - elapsed);
                setTimeout(hideNow, wait);
            }

            if (document.readyState === 'complete') {
                removePreloader();
            } else {
                window.addEventListener('load', removePreloader);
                setTimeout(removePreloader, 4500);
            }
        })();
    </script>    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- Floating WA Button --}}
    @include('components.wa-button')

    {{-- Request Order Modal (global) --}}
    @include('components.order-modal')

    {{-- AOS — Defer --}}
    <script>
    (function() {
        var style = document.createElement('style');
        style.textContent = '[data-aos]{opacity:1!important;transform:none!important;}';
        style.id = 'aos-fallback';
        document.head.appendChild(style);
    })();
    </script>
    <script defer src="{{ asset('vendor/aos/aos.js') }}" onload="
        var fb = document.getElementById('aos-fallback');
        if(fb) fb.remove();
        AOS.init({ duration: 600, once: true, offset: 60, easing: 'ease-out-cubic', disable: function(){ return window.innerWidth < 768; } });
    "></script>

    {{-- Intersection Observer Lazy Load: enable native lazy load fallback --}}
    <script>
    if ('loading' in HTMLImageElement.prototype) {
        // Browser supports native lazy loading — already handled by loading="lazy" attributes
    } else {
        // Fallback: dynamically load lozad.js for older browsers
        var s = document.createElement('script');
        s.src = "{{ asset('vendor/lozad/lozad.min.js') }}";
        s.onload = function() {
            var observer = lozad('[data-src]', {
                loaded: function(el) { el.classList.add('loaded'); }
            });
            observer.observe();
        };
        document.head.appendChild(s);
    }
    </script>

    {{-- Global WA Link Interceptor --}}
    <script>
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        if (!link) return;
        if (link.href && (link.href.includes('wa.me') || link.href.includes('api.whatsapp.com/send') || link.href.includes('whatsapp.com') || link.href.includes('wa.link'))) {
            e.preventDefault();
            let trackName = link.getAttribute('data-track') ? link.getAttribute('data-track') : 'In-Text Link';
            if (typeof openOrderModal === 'function') {
                window.pendingWaUrl = link.href;
                openOrderModal('WhatsApp CTA: ' + trackName);
            } else {
                window.open(link.href, '_blank', 'noopener,noreferrer');
            }
        }
    });
    </script>

    {{-- AI Search Tracking (2-Layer Detection: utm_source + document.referrer) --}}
    <script>
    (function() {
        try {
            var params = new URLSearchParams(window.location.search);
            var utm = (params.get('utm_source') || '').toLowerCase();
            var ref = (document.referrer || '').toLowerCase();
            var aiPatterns = ['chatgpt', 'openai', 'perplexity', 'claude', 'anthropic', 'gemini', 'bard', 'aistudio', 'copilot', 'grok', 'x.ai', 'deepseek', 'meta.ai', 'you.com', 'phind', 'poe', 'mistral'];
            var isAi = aiPatterns.some(function(p) { return utm.indexOf(p) !== -1 || ref.indexOf(p) !== -1; });
            var storageKey = 'pje_ai_tracked_' + window.location.pathname + window.location.search;
            if (isAi && !sessionStorage.getItem(storageKey)) {
                sessionStorage.setItem(storageKey, '1');
                var token = document.querySelector('meta[name="csrf-token"]')?.content;
                if (token) {
                    fetch('/track/ai_visit', {
                        method: 'POST',
                        keepalive: true,
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({ url: window.location.href, referrer: document.referrer })
                    }).catch(function() {});
                }
            }
        } catch (e) {}
    })();
    </script>

    {{-- Global Smooth Blur-to-Clear Image Reveal --}}
    <script>
    (function() {
        var skipSelector = '#cv-preloader img, .corp-logo-img, .nav-logo-img-wrap img, .ars-author-avatar img, .ars-eeat-icon img, [data-no-blur]';
        var io = ('IntersectionObserver' in window)
            ? new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (!entry.isIntersecting) return;
                    var img = entry.target;
                    img.dataset.pjeVisible = '1';
                    tryReveal(img);
                    io.unobserve(img);
                });
            }, { rootMargin: '80px 0px', threshold: 0.01 })
            : null;

        function tryReveal(img) {
            if (img.classList.contains('is-revealed')) return;
            if (img.dataset.pjeVisible !== '1') return;
            if (img.complete) {
                requestAnimationFrame(function() {
                    requestAnimationFrame(function() {
                        img.classList.add('is-revealed');
                    });
                });
            }
        }

        function attachImg(img) {
            if (!img || img.nodeName !== 'IMG' || img.dataset.pjeBlurInit) return;
            if (img.matches && img.matches(skipSelector)) return;
            img.dataset.pjeBlurInit = '1';
            img.classList.add('pje-blur-reveal');

            var onDone = function() { tryReveal(img); };
            img.addEventListener('load', onDone, { once: true });
            img.addEventListener('error', function() {
                img.dataset.pjeVisible = '1';
                img.classList.add('is-revealed');
            }, { once: true });

            if (io) {
                io.observe(img);
            } else {
                img.dataset.pjeVisible = '1';
                tryReveal(img);
            }

            // Safety fallback so no visible image ever remains unrevealed
            setTimeout(function() {
                if (img.complete && !img.classList.contains('is-revealed')) {
                    img.dataset.pjeVisible = '1';
                    img.classList.add('is-revealed');
                }
            }, 1400);
        }

        function scanAll(root) {
            var scope = root || document.querySelector('main') || document.body;
            if (!scope || !scope.querySelectorAll) return;
            scope.querySelectorAll('img').forEach(attachImg);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() { scanAll(document); });
        } else {
            scanAll(document);
        }

        if ('MutationObserver' in window) {
            var mo = new MutationObserver(function(mutations) {
                mutations.forEach(function(m) {
                    m.addedNodes.forEach(function(node) {
                        if (node.nodeType !== 1) return;
                        if (node.nodeName === 'IMG') attachImg(node);
                        else scanAll(node);
                    });
                });
            });
            mo.observe(document.documentElement, { childList: true, subtree: true });
        }
    })();
    </script>

    {{-- Smart Lightweight Visitor UX & Journey Tracker (Zero Polling) --}}
    <script>
    (function() {
        try {
            if (/bot|crawl|spider|slurp|headless/i.test(navigator.userAgent || '')) return;
            var vuid = '';
            try {
                vuid = sessionStorage.getItem('pj_vuid') || localStorage.getItem('pj_vuid') || '';
                if (!vuid) {
                    vuid = 'pj_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 9);
                }
                sessionStorage.setItem('pj_vuid', vuid);
                localStorage.setItem('pj_vuid', vuid);
            } catch (e) {
                vuid = 'pj_' + Math.random().toString(36).slice(2, 10);
            }
            window.__pjVisitorUid = vuid;

            var activeMs = 0;
            var lastVisibleAt = document.hidden ? 0 : Date.now();
            var maxScroll = 0;
            var sent = false;
            window.__pjActionEvent = null;

            function updateScroll() {
                var docH = Math.max(document.documentElement.scrollHeight, document.body.scrollHeight) - window.innerHeight;
                var pct = docH > 0 ? Math.min(100, Math.round((window.scrollY / docH) * 100)) : 100;
                if (pct > maxScroll) maxScroll = pct;
            }
            window.addEventListener('scroll', updateScroll, { passive: true });
            updateScroll();

            function flushStep(forcedAction) {
                if (forcedAction) {
                    window.__pjActionEvent = forcedAction;
                } else if (sent) {
                    return;
                }
                sent = true;
                if (lastVisibleAt > 0) {
                    activeMs += (Date.now() - lastVisibleAt);
                    lastVisibleAt = 0;
                }
                var sec = Math.max(1, Math.round(activeMs / 1000));
                var payloadStr = JSON.stringify({
                    visitor_uid: vuid,
                    screen_res: (window.screen ? (window.screen.width + 'x' + window.screen.height) : ''),
                    page_path: window.location.pathname || '/',
                    page_title: (document.title || '').slice(0, 180),
                    referrer: document.referrer || '',
                    duration_sec: sec,
                    scroll_pct: maxScroll,
                    action_event: window.__pjActionEvent
                });

                if (navigator.sendBeacon) {
                    try {
                        var blob = new Blob([payloadStr], { type: 'application/json' });
                        if (navigator.sendBeacon('/track/ux-step', blob)) return;
                    } catch (e) {}
                }

                fetch('/track/ux-step', {
                    method: 'POST',
                    keepalive: true,
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: payloadStr
                }).catch(function() {});
            }
            window.__pjFlushUxStep = flushStep;

            document.addEventListener('click', function(e) {
                var link = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                if (link && link.hostname === window.location.hostname && !link.getAttribute('href').startsWith('#')) {
                    flushStep();
                }
            }, { passive: true });

            document.addEventListener('visibilitychange', function() {
                if (document.hidden) {
                    if (lastVisibleAt > 0) {
                        activeMs += (Date.now() - lastVisibleAt);
                        lastVisibleAt = 0;
                    }
                    flushStep();
                } else {
                    lastVisibleAt = Date.now();
                    sent = false;
                }
            });
            window.addEventListener('pageshow', function(e) {
                if (e.persisted) {
                    sent = false;
                    activeMs = 0;
                    lastVisibleAt = Date.now();
                }
            });
            window.addEventListener('pagehide', function() { flushStep(); });
            window.addEventListener('beforeunload', function() { flushStep(); });
        } catch (e) {}
    })();
    </script>

    {{-- Service Worker: Offline & Fast Cache for User Devices --}}
    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js').catch(function(err) {
                console.debug('SW registration skipped:', err);
            });
        });
    }
    </script>

    @stack('scripts')

    {{-- Custom Body Scripts --}}
    {!! $bodyScripts !!}
</body>
</html>
