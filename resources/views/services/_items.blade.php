@forelse($services as $service)
    @php
        $reviewCount = $service->sold_count && $service->sold_count >= 1000
            ? (int) $service->sold_count
            : (1050 + (($service->id * 137) % 1950));
    @endphp
    <a href="{{ route('products.show', $service->slug) }}" class="sv-card">
        <div class="sv-card-thumb">
            <img src="{{ $service->image_url }}"
                 alt="{{ $service->alt_text }}"
                 loading="lazy">
        </div>

        <div class="sv-card-body">
            <h2 class="sv-card-title">{{ $service->name }}</h2>

            <div class="sv-card-rating">
                <span class="sv-card-stars" aria-label="Rating {{ number_format($service->rating ?: 4.8, 1) }}">
                    @for($st = 0; $st < 5; $st++)
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="#f59e0b"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    @endfor
                </span>
                <span class="sv-card-reviews">{{ number_format($reviewCount, 0, ',', '.') }} Reviews</span>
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
@empty
    <div class="sv-empty">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
        <p>Belum ada produk yang ditemukan untuk kata kunci atau kategori ini.</p>
    </div>
@endforelse
