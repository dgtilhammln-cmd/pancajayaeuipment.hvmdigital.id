@forelse($services as $i => $service)
    <a href="{{ route('products.show', $service->slug) }}"
       class="sv-card"
       data-aos="fade-up"
       data-aos-delay="{{ ($i % 3) * 70 }}">

        <div class="sv-card-top">
            <span class="sv-card-arrow" aria-hidden="true">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
            </span>

            <span class="sv-card-cat">
                {{ $service->category?->name ?? 'Peralatan Bengkel' }}
            </span>

            <h2 class="sv-card-name">{{ $service->name }}</h2>
            <p class="sv-card-desc">{{ Str::limit($service->short_desc, 105) }}</p>
        </div>

        <div class="sv-card-visual">
            <div class="sv-card-circle" aria-hidden="true"></div>
            <img src="{{ $service->image_url }}"
                 alt="{{ $service->alt_text }}"
                 class="sv-card-main-img"
                 loading="lazy">
        </div>
    </a>
@empty
    <div class="sv-empty">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <h3>Produk tidak ditemukan</h3>
        <p>Tidak ada produk yang cocok dengan pencarian atau kategori yang Anda pilih.</p>
    </div>
@endforelse
