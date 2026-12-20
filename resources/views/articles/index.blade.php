@extends('layouts.app')
@section('content')

    <style>
        :root {
            --ar-bg: #ffffff;
            --ar-surface: #F8FAFC;
            --ar-surface-hover: #F1F5F9;
            --ar-border: #E2E8F0;
            --ar-text: #0F172A;
            --ar-muted: #64748B;
            --ar-blue: #0084FF;
            --ar-blue-soft: #EAF4FF;
            --ar-font: 'Montserrat', sans-serif;
            --ar-ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ar-page {
            background: var(--ar-bg);
            font-family: var(--ar-font);
            color: var(--ar-text);
            padding: 2rem 1.5rem 4.5rem;
        }

        .ar-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ════ TOP SPLIT: FEATURED + LATEST POST ════ */
        .ar-top-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.72fr) minmax(0, 1fr);
            gap: 2rem;
            align-items: stretch;
            margin-bottom: 3.5rem;
        }

        /* Featured Card */
        .ar-featured {
            position: relative;
            border-radius: 22px;
            overflow: hidden;
            min-height: 390px;
            display: flex;
            align-items: flex-end;
            text-decoration: none !important;
            background: linear-gradient(135deg, #0F172A 0%, #0A3A75 52%, #0084FF 100%);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            transition: transform 0.35s var(--ar-ease), box-shadow 0.35s var(--ar-ease);
        }

        .ar-featured:hover {
            transform: translateY(-3px);
            box-shadow: 0 24px 50px rgba(0, 132, 255, 0.14);
        }

        .ar-featured-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s var(--ar-ease);
        }

        .ar-featured:hover .ar-featured-img {
            transform: scale(1.03);
        }

        .ar-featured-pattern {
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.14) 0%, transparent 45%),
                radial-gradient(circle at 20% 80%, rgba(0, 132, 255, 0.35) 0%, transparent 50%);
            pointer-events: none;
        }

        .ar-featured-overlay {
            position: relative;
            z-index: 2;
            width: 100%;
            padding: 3.5rem 2.25rem 2rem;
            background: linear-gradient(
                to top,
                rgba(15, 23, 42, 0.94) 0%,
                rgba(15, 23, 42, 0.78) 58%,
                rgba(15, 23, 42, 0) 100%
            );
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        .ar-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: rgba(255, 255, 255, 0.96);
            color: var(--ar-text);
            border-radius: 9999px;
            padding: 0.3rem 0.85rem;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            line-height: 1.2;
        }

        .ar-pill-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ar-blue);
            flex-shrink: 0;
        }

        .ar-featured-title {
            margin: 0.9rem 0 0.65rem;
            font-size: clamp(1.375rem, 2.25vw, 1.875rem);
            font-weight: 600;
            line-height: 1.28;
            letter-spacing: -0.02em;
            color: #ffffff;
        }

        .ar-featured-meta {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.82);
        }

        /* Latest Post Sidebar */
        .ar-latest {
            display: flex;
            flex-direction: column;
        }

        .ar-latest-heading {
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--ar-text);
            margin: 0 0 1rem;
        }

        .ar-latest-list {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            flex: 1;
            justify-content: space-between;
        }

        .ar-latest-item {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            text-decoration: none !important;
            padding: 0.3rem;
            margin: -0.3rem;
            border-radius: 14px;
            transition: background 0.25s var(--ar-ease);
        }

        .ar-latest-item:hover {
            background: var(--ar-surface);
        }

        .ar-latest-thumb {
            width: 66px;
            height: 66px;
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            background: var(--ar-blue-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ar-blue);
        }

        .ar-latest-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s var(--ar-ease);
        }

        .ar-latest-item:hover .ar-latest-thumb img {
            transform: scale(1.06);
        }

        .ar-latest-content {
            min-width: 0;
            flex: 1;
        }

        .ar-latest-title {
            font-size: 0.9375rem;
            font-weight: 600;
            line-height: 1.38;
            color: var(--ar-text);
            margin: 0 0 0.35rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.2s;
        }

        .ar-latest-item:hover .ar-latest-title {
            color: var(--ar-blue);
        }

        .ar-latest-meta {
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--ar-muted);
        }

        /* ════ BOTTOM SECTION: 3-COL GRID / SLIDER ════ */
        .ar-bottom-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .ar-bottom-title {
            font-size: clamp(1.375rem, 2.1vw, 1.625rem);
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--ar-text);
            margin: 0;
        }

        .ar-nav-arrows {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            flex-shrink: 0;
        }

        .ar-arrow-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--ar-border);
            background: #ffffff;
            color: var(--ar-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s var(--ar-ease);
        }

        .ar-arrow-btn:hover {
            border-color: var(--ar-blue);
            color: var(--ar-blue);
            background: var(--ar-blue-soft);
        }

        .ar-arrow-btn:disabled {
            opacity: 0.4;
            cursor: default;
            pointer-events: none;
        }

        /* Category Filter Pills */
        .ar-cats-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            overflow-x: auto;
            scrollbar-width: none;
            padding-bottom: 0.25rem;
            margin-bottom: 1.5rem;
        }

        .ar-cats-bar::-webkit-scrollbar {
            display: none;
        }

        .ar-cat-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.95rem;
            border-radius: 9999px;
            font-size: 0.78rem;
            font-weight: 600;
            font-family: var(--ar-font);
            cursor: pointer;
            text-decoration: none !important;
            white-space: nowrap;
            border: 1px solid var(--ar-border);
            background: #ffffff;
            color: var(--ar-muted);
            transition: all 0.2s;
        }

        .ar-cat-chip:hover {
            border-color: var(--ar-blue);
            color: var(--ar-blue);
        }

        .ar-cat-chip.is-active {
            background: var(--ar-blue);
            border-color: var(--ar-blue);
            color: #ffffff;
        }

        /* Carousel / Grid Track */
        .ar-cards-track {
            display: grid;
            grid-auto-flow: column;
            grid-auto-columns: calc((100% - 3rem) / 3);
            gap: 1.5rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            scrollbar-width: none;
            padding-bottom: 0.5rem;
        }

        .ar-cards-track::-webkit-scrollbar {
            display: none;
        }

        .ar-card {
            scroll-snap-align: start;
            background: var(--ar-surface);
            border: 1px solid #EEF2F6;
            border-radius: 20px;
            padding: 1.125rem;
            display: flex;
            flex-direction: column;
            text-decoration: none !important;
            transition: transform 0.3s var(--ar-ease), box-shadow 0.3s var(--ar-ease), border-color 0.3s var(--ar-ease);
        }

        .ar-card:hover {
            transform: translateY(-4px);
            border-color: rgba(0, 132, 255, 0.28);
            box-shadow: 0 16px 34px rgba(0, 132, 255, 0.08);
        }

        .ar-card-img-wrap {
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #EAF4FF 0%, #DBEAFE 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ar-blue);
        }

        .ar-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.45s var(--ar-ease);
        }

        .ar-card:hover .ar-card-img-wrap img {
            transform: scale(1.04);
        }

        .ar-card-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            align-self: flex-start;
            background: #ffffff;
            border: 1px solid var(--ar-border);
            border-radius: 9999px;
            padding: 0.28rem 0.78rem;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--ar-text);
            margin-bottom: 0.75rem;
        }

        .ar-card-title {
            font-size: 1.0625rem;
            font-weight: 600;
            line-height: 1.38;
            letter-spacing: -0.01em;
            color: var(--ar-text);
            margin: 0 0 0.55rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.2s;
        }

        .ar-card:hover .ar-card-title {
            color: var(--ar-blue);
        }

        .ar-card-excerpt {
            font-size: 0.84rem;
            line-height: 1.6;
            color: var(--ar-muted);
            margin: 0 0 1.125rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .ar-card-meta {
            margin-top: auto;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--ar-muted);
        }

        /* Pagination */
        .ar-pagination {
            margin-top: 2.5rem;
            display: flex;
            justify-content: center;
        }

        /* Empty State */
        .ar-empty {
            text-align: center;
            padding: 5rem 1.5rem;
            background: var(--ar-surface);
            border: 1px solid var(--ar-border);
            border-radius: 22px;
            color: var(--ar-muted);
        }

        /* ════ RESPONSIVE ════ */
        @media (max-width: 1023px) {
            .ar-page {
                padding: 1.5rem 1.25rem 4rem;
            }

            .ar-top-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
                margin-bottom: 3rem;
            }

            .ar-featured {
                min-height: 340px;
            }

            .ar-cards-track {
                grid-auto-columns: calc((100% - 1.25rem) / 2);
                gap: 1.25rem;
            }
        }

        @media (max-width: 639px) {
            .ar-page {
                padding: 1.25rem 1rem 3.5rem;
            }

            .ar-featured {
                min-height: 310px;
                border-radius: 18px;
            }

            .ar-featured-overlay {
                padding: 2.5rem 1.25rem 1.25rem;
            }

            .ar-featured-title {
                font-size: 1.25rem;
            }

            .ar-latest-heading {
                font-size: 1.2rem;
                margin-bottom: 1rem;
            }

            .ar-latest-thumb {
                width: 68px;
                height: 68px;
                border-radius: 12px;
            }

            .ar-latest-title {
                font-size: 0.875rem;
            }

            .ar-nav-arrows {
                display: none;
            }

            .ar-cards-track {
                grid-auto-flow: row;
                grid-template-columns: 1fr;
                grid-auto-columns: unset;
                overflow-x: visible;
                gap: 1rem;
            }

            .ar-card {
                border-radius: 18px;
                padding: 1rem;
            }
        }
    </style>

    <section class="ar-page">
        <div class="ar-container">
            @if($featured || $articles->count())

                {{-- ════ TOP SPLIT: FEATURED + LATEST POST ════ --}}
                <div class="ar-top-grid">
                    @if($featured)
                        <a href="{{ route('articles.show', $featured->slug) }}" class="ar-featured" data-aos="fade-up">
                            @if($featured->image)
                                <img src="{{ $featured->image_url }}" alt="{{ $featured->alt_text }}" class="ar-featured-img" loading="eager">
                            @else
                                <div class="ar-featured-pattern"></div>
                            @endif

                            <div class="ar-featured-overlay">
                                @if($featured->category)
                                    <span class="ar-pill">
                                        <span class="ar-pill-dot"></span>
                                        {{ $featured->category }}
                                    </span>
                                @endif
                                <h1 class="ar-featured-title">{{ $featured->title }}</h1>
                                <div class="ar-featured-meta">
                                    <span>{{ $featured->formatted_date }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $featured->read_time }} min baca</span>
                                </div>
                            </div>
                        </a>
                    @endif

                    <div class="ar-latest" data-aos="fade-up" data-aos-delay="80">
                        <h2 class="ar-latest-heading">Artikel Terbaru</h2>
                        <div class="ar-latest-list">
                            @foreach($latestPosts as $post)
                                <a href="{{ route('articles.show', $post->slug) }}" class="ar-latest-item">
                                    <div class="ar-latest-thumb">
                                        @if($post->image)
                                            <img src="{{ $post->image_url }}" alt="{{ $post->alt_text }}" loading="lazy">
                                        @else
                                            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                                <polyline points="14 2 14 8 20 8"/>
                                                <line x1="16" y1="13" x2="8" y2="13"/>
                                                <line x1="16" y1="17" x2="8" y2="17"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="ar-latest-content">
                                        <h3 class="ar-latest-title">{{ $post->title }}</h3>
                                        <div class="ar-latest-meta">
                                            {{ $post->formatted_date }} &bull; {{ $post->read_time }} min baca
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- ════ BOTTOM SECTION: 3-COL CARDS + PREV/NEXT ARROWS ════ --}}
                <div>
                    <div class="ar-bottom-header" data-aos="fade-up">
                        <h2 class="ar-bottom-title">
                            {{ $activeCategory ? $activeCategory : 'Panduan & Tips Bengkel' }}
                        </h2>

                        @if($articles->count() > 3)
                            <div class="ar-nav-arrows">
                                <button type="button" id="arPrevBtn" class="ar-arrow-btn" aria-label="Artikel sebelumnya">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <line x1="19" y1="12" x2="5" y2="12"/>
                                        <polyline points="12 19 5 12 12 5"/>
                                    </svg>
                                </button>
                                <button type="button" id="arNextBtn" class="ar-arrow-btn" aria-label="Artikel berikutnya">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <line x1="5" y1="12" x2="19" y2="12"/>
                                        <polyline points="12 5 19 12 12 19"/>
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>

                    @if($categories->count() > 1)
                        <div class="ar-cats-bar" data-aos="fade-up">
                            <button type="button" class="ar-cat-chip {{ !$activeCategory ? 'is-active' : '' }}" data-filter="all">
                                Semua Artikel
                            </button>
                            @foreach($categories as $cat)
                                <button type="button" class="ar-cat-chip {{ $activeCategory === $cat ? 'is-active' : '' }}" data-filter="{{ $cat }}">
                                    {{ $cat }}
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="ar-cards-track" id="arCardsTrack">
                        @foreach($articles as $i => $article)
                            <a href="{{ route('articles.show', $article->slug) }}" class="ar-card" data-category="{{ $article->category ?? '' }}" data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 60 }}">
                                <div class="ar-card-img-wrap">
                                    @if($article->image)
                                        <img src="{{ $article->image_url }}" alt="{{ $article->alt_text }}" loading="{{ $i < 3 ? 'eager' : 'lazy' }}">
                                    @else
                                        <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                            <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                                            <polyline points="14 2 14 8 20 8"/>
                                            <line x1="16" y1="13" x2="8" y2="13"/>
                                            <line x1="16" y1="17" x2="8" y2="17"/>
                                        </svg>
                                    @endif
                                </div>

                                @if($article->category)
                                    <span class="ar-card-pill">
                                        <span class="ar-pill-dot"></span>
                                        {{ $article->category }}
                                    </span>
                                @endif

                                <h3 class="ar-card-title">{{ $article->title }}</h3>
                                <p class="ar-card-excerpt">{{ $article->excerpt }}</p>

                                <div class="ar-card-meta">
                                    {{ $article->formatted_date }} &bull; {{ $article->read_time }} min baca
                                </div>
                            </a>
                        @endforeach
                    </div>

                    @if($articles->hasPages())
                        <div class="ar-pagination">
                            {{ $articles->links() }}
                        </div>
                    @endif
                </div>

            @else
                <div class="ar-empty" data-aos="fade-up">
                    <svg width="52" height="52" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 1rem;display:block;">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    <h1 style="font-size:1.35rem;font-weight:600;color:var(--ar-text);margin-bottom:0.5rem;">Belum Ada Artikel</h1>
                    <p style="margin:0;font-size:0.9375rem;">Artikel dan panduan bengkel terbaru akan segera tersedia.</p>
                </div>
            @endif
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const track = document.getElementById('arCardsTrack');
            const prevBtn = document.getElementById('arPrevBtn');
            const nextBtn = document.getElementById('arNextBtn');
            const filterBtns = document.querySelectorAll('.ar-cat-chip[data-filter]');
            const bottomTitle = document.querySelector('.ar-bottom-title');

            const updateButtons = () => {
                if (!track || !prevBtn || !nextBtn) return;
                const maxScroll = track.scrollWidth - track.clientWidth;
                prevBtn.disabled = track.scrollLeft <= 4;
                nextBtn.disabled = track.scrollLeft >= maxScroll - 4;
                const navWrap = prevBtn.closest('.ar-nav-arrows');
                if (navWrap) {
                    const visibleCount = track.querySelectorAll('.ar-card:not([style*="display: none"])').length;
                    navWrap.style.visibility = visibleCount > 3 ? 'visible' : 'hidden';
                }
            };

            if (filterBtns.length && track) {
                filterBtns.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const selected = btn.getAttribute('data-filter');
                        filterBtns.forEach((b) => b.classList.remove('is-active'));
                        btn.classList.add('is-active');

                        track.querySelectorAll('.ar-card').forEach((card) => {
                            const cat = card.getAttribute('data-category') || '';
                            card.style.display = (selected === 'all' || cat === selected) ? '' : 'none';
                        });

                        if (bottomTitle) {
                            bottomTitle.textContent = selected === 'all' ? 'Panduan & Tips Bengkel' : selected;
                        }

                        track.scrollTo({ left: 0, behavior: 'smooth' });
                        setTimeout(updateButtons, 50);
                    });
                });
            }

            if (track && prevBtn && nextBtn) {
                const getStep = () => {
                    const card = track.querySelector('.ar-card:not([style*="display: none"])');
                    if (!card) return 380;
                    const style = window.getComputedStyle(track);
                    const gap = parseFloat(style.columnGap || style.gap || '24') || 24;
                    return card.getBoundingClientRect().width + gap;
                };

                prevBtn.addEventListener('click', () => {
                    track.scrollBy({ left: -getStep(), behavior: 'smooth' });
                });

                nextBtn.addEventListener('click', () => {
                    track.scrollBy({ left: getStep(), behavior: 'smooth' });
                });

                track.addEventListener('scroll', updateButtons, { passive: true });
                window.addEventListener('resize', updateButtons);
                updateButtons();
            }
        });
    </script>

@endsection
