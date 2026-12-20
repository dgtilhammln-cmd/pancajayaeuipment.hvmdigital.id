@if(isset($testimonials) && $testimonials->filter(fn($t) => !empty($t->content) || !empty($t->name))->count() > 0)
    @php
        $testiItems = $testimonials->filter(fn($t) => !empty($t->content) || !empty($t->name))->values();
        $testiIcons = [
            '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
            '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>',
            '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
            '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        ];
    @endphp

    <section class="pje-testi-section" id="testimonials">
        <div class="pje-testi-inner">
            <h2 class="pje-testi-watermark" aria-label="Testimonials">Testimonials</h2>

            <div class="pje-testi-google-wrap" data-aos="fade-up">
                <div class="pje-testi-google-badge">
                    <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" style="flex-shrink:0;">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span class="pje-testi-rating-val">4.6</span>
                    <span class="pje-testi-stars" aria-label="Rating 4.6 dari 5">
                        @for($st = 1; $st <= 5; $st++)
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="{{ $st <= 4 ? '#FBBF24' : 'rgba(251,191,36,0.45)' }}"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        @endfor
                    </span>
                    <span class="pje-testi-google-label">Google Reviews</span>
                </div>
            </div>

            <div class="pje-testi-track" id="pjeTestiTrack">
                @foreach($testiItems as $tIdx => $tItem)
                    @php
                        $tIcon = $testiIcons[$tIdx % count($testiIcons)];
                        $tSub  = trim(($tItem->position ?? '') . (!empty($tItem->position) && !empty($tItem->company) ? ' · ' : '') . ($tItem->company ?? ''));
                        $hasPhoto = !empty($tItem->photo);
                    @endphp
                    <article class="pje-testi-card" data-aos="fade-up" data-aos-delay="{{ $tIdx * 80 }}">
                        <div class="pje-testi-glow"></div>
                        <div class="pje-testi-icon-wrap">
                            @if($hasPhoto)
                                <img src="{{ asset('storage/' . ltrim($tItem->photo, '/')) }}"
                                     alt="{{ $tItem->name }}"
                                     class="pje-testi-photo" loading="lazy">
                            @else
                                {!! $tIcon !!}
                            @endif
                        </div>
                        <p class="pje-testi-quote">{{ $tItem->content }}</p>
                        <div class="pje-testi-author">
                            <div class="pje-testi-name">{{ $tItem->name }}</div>
                            @if($tSub)
                                <div class="pje-testi-role">{{ $tSub }}</div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pje-testi-progress-wrap" aria-hidden="true">
                <div class="pje-testi-progress-bar" id="pjeTestiProgress"></div>
            </div>
        </div>
    </section>

    <style>
        .pje-testi-section {
            background: linear-gradient(180deg, #0084ff 0%, #005ec4 55%, #003b82 100%) !important;
            padding: 5.5rem 0 4.5rem;
            position: relative;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }
        .pje-testi-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
            position: relative;
        }
        .pje-testi-watermark {
            text-align: center;
            font-size: clamp(3rem, 9.5vw, 7.25rem);
            font-weight: 700;
            letter-spacing: -0.04em;
            line-height: 0.92;
            margin: 0;
            color: #FFFFFF;
            user-select: none;
            -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 20%, rgba(0, 0, 0, 0.15) 95%);
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 20%, rgba(0, 0, 0, 0.15) 95%);
        }
        .pje-testi-google-wrap {
            display: flex;
            justify-content: center;
            margin: 0.75rem 0 0.5rem;
            position: relative;
            z-index: 4;
        }
        .pje-testi-google-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.42rem 0.95rem;
            border-radius: 99px;
            background: rgba(0, 32, 74, 0.45);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow: 0 6px 20px rgba(0, 20, 60, 0.25);
        }
        .pje-testi-rating-val {
            font-size: 0.85rem;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 1;
        }
        .pje-testi-stars {
            display: inline-flex;
            align-items: center;
            gap: 0.12rem;
        }
        .pje-testi-google-label {
            font-size: 0.75rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.88);
            padding-left: 0.35rem;
            border-left: 1px solid rgba(255, 255, 255, 0.22);
            line-height: 1;
        }
        .pje-testi-track {
            display: flex;
            gap: 1.25rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            padding: 2.25rem 0.25rem 1.25rem;
            margin-top: 0.5rem;
            position: relative;
            z-index: 2;
        }
        .pje-testi-track::-webkit-scrollbar {
            display: none;
        }
        .pje-testi-card {
            flex: 0 0 calc(25% - 0.9375rem);
            min-width: 265px;
            scroll-snap-align: start;
            position: relative;
            background: rgba(0, 32, 74, 0.42);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            padding: 3.25rem 1.5rem 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            min-height: 310px;
            transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
        }
        .pje-testi-card:hover {
            transform: translateY(-4px);
            background: rgba(0, 32, 74, 0.58);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 18px 40px rgba(0, 25, 65, 0.45), 0 0 26px rgba(255, 255, 255, 0.14);
        }
        .pje-testi-glow {
            position: absolute;
            inset: 0;
            border-radius: 14px;
            background: radial-gradient(ellipse at 50% 0%, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0.04) 48%, transparent 75%);
            pointer-events: none;
        }
        .pje-testi-icon-wrap {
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
            overflow: hidden;
            z-index: 3;
        }
        .pje-testi-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 50%;
        }
        .pje-testi-quote {
            position: relative;
            z-index: 2;
            font-size: 0.92rem;
            line-height: 1.65;
            color: #E2E8F0;
            margin: 0 0 2rem;
            font-weight: 400;
        }
        .pje-testi-author {
            position: relative;
            z-index: 2;
            margin-top: auto;
        }
        .pje-testi-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #FFFFFF;
            margin-bottom: 0.2rem;
        }
        .pje-testi-role {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.4;
        }
        .pje-testi-progress-wrap {
            width: 100%;
            height: 2px;
            background: rgba(255, 255, 255, 0.2);
            margin-top: 2rem;
            position: relative;
            overflow: hidden;
            border-radius: 99px;
        }
        .pje-testi-progress-bar {
            width: 28%;
            height: 100%;
            background: #FFFFFF;
            border-radius: 99px;
            transform: translateX(0%);
            transition: transform 0.15s ease-out;
        }

        @media (max-width: 1024px) {
            .pje-testi-card {
                flex: 0 0 calc(50% - 0.625rem);
            }
        }
        @media (max-width: 640px) {
            .pje-testi-section {
                padding: 3.75rem 0 3.25rem;
            }
            .pje-testi-watermark {
                font-size: 2.75rem;
            }
            .pje-testi-track {
                margin-top: 0.25rem;
                padding-top: 2rem;
                gap: 1rem;
            }
            .pje-testi-card {
                flex: 0 0 82vw;
                min-width: 82vw;
                min-height: 275px;
                padding: 3rem 1.25rem 1.75rem;
            }
            .pje-testi-quote {
                font-size: 0.875rem;
            }
        }
    </style>

    <script>
        (function() {
            var track = document.getElementById('pjeTestiTrack');
            var bar   = document.getElementById('pjeTestiProgress');
            if (!track || !bar) return;
            function updateProgress() {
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
            track.addEventListener('scroll', updateProgress, { passive: true });
            window.addEventListener('resize', updateProgress);
            window.addEventListener('load', updateProgress);
            updateProgress();
        })();
    </script>
@endif
