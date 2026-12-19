{{-- Pengaturan Tipe Tampilan & Grid Produk --}}
<div style="background:#ffffff; border:1.5px solid #E2E8F0; border-radius:12px; padding:1.25rem; margin-bottom:1.5rem; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
  <div style="font-size:0.95rem; font-weight:800; color:#0F172A; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;">
    <svg width="18" height="18" fill="none" stroke="#0084ff" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
    Pengaturan Tampilan Produk Homepage
  </div>

  <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:1.25rem; margin-bottom:1.25rem;">
    {{-- 0. Card Style --}}
    <div style="grid-column: 1 / -1;">
      <label class="pm-label">Pilih Tampilan Desain Card (Card Style)</label>
      @php $curCardStyle = $settings['product_card_style'] ?? 'style1'; @endphp
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1rem;">
        <label style="display:flex; align-items:flex-start; gap:0.75rem; border:2px solid {{ $curCardStyle === 'style1' ? '#0084ff' : '#E2E8F0' }}; border-radius:10px; padding:1rem; cursor:pointer; background:#fff; transition:border-color 0.2s;" onclick="document.querySelectorAll('.card-style-opt').forEach(el=>el.style.borderColor='#E2E8F0'); this.style.borderColor='#0084ff';" class="card-style-opt">
          <input type="radio" name="product_card_style" value="style1" {{ $curCardStyle === 'style1' ? 'checked' : '' }} style="accent-color:#0084ff; margin-top:3px;">
          <div>
            <div style="font-weight:800; color:#0F172A; font-size:0.9rem;">Style 1 — Kotak Industrial 1:1</div>
            <div style="font-size:0.775rem; color:#64748B; margin-top:2px;">Kartu putih, foto persegi 1:1 di atas, deskripsi ringkas, tombol panah kanan di pojok bawah.</div>
          </div>
        </label>
        <label style="display:flex; align-items:flex-start; gap:0.75rem; border:2px solid {{ $curCardStyle === 'style2' ? '#0084ff' : '#E2E8F0' }}; border-radius:10px; padding:1rem; cursor:pointer; background:#fff; transition:border-color 0.2s;" onclick="document.querySelectorAll('.card-style-opt').forEach(el=>el.style.borderColor='#E2E8F0'); this.style.borderColor='#0084ff';" class="card-style-opt">
          <input type="radio" name="product_card_style" value="style2" {{ $curCardStyle === 'style2' ? 'checked' : '' }} style="accent-color:#0084ff; margin-top:3px;">
          <div>
            <div style="font-weight:800; color:#0F172A; font-size:0.9rem;">Style 2 — Landscape Polygon (Sesuai Gambar Referensi)</div>
            <div style="font-size:0.775rem; color:#64748B; margin-top:2px;">Kartu polygon sudut miring atas, nomor merah melayang (01, 02..), foto landscape 16:9 (1280x720) di bawah, floating black icon &amp; tombol panah ↗ merah. Swipe horizontal di mobile.</div>
          </div>
        </label>
      </div>
      <div class="pm-help" style="margin-top:0.5rem;">Pilih Style 2 untuk tampilan kartu polygon sudut miring dengan foto landscape 16:9 (1280×720) dan swipe horizontal di HP.</div>
    </div>

    {{-- 1. Tipe Pemilihan Produk --}}
    <div>
      <label class="pm-label">Sumber / Tipe Produk</label>
      @php
        $curDisplayType = $settings['product_display_type'] ?? 'latest';
      @endphp
      <select name="product_display_type" id="product_display_type" class="pm-input" onchange="toggleManualProductSelection(this.value)">
        <option value="latest" {{ $curDisplayType === 'latest' ? 'selected' : '' }}>Otomatis: Ambil Produk Terbaru</option>
        <option value="manual" {{ $curDisplayType === 'manual' ? 'selected' : '' }}>Manual: Pilih Produk Tertentu</option>
      </select>
      <div class="pm-help">Pilih apakah produk diambil otomatis terbaru atau dipilih manual.</div>
    </div>

    {{-- 2. Jumlah Baris (Rows) --}}
    <div>
      <label class="pm-label">Jumlah Baris (Rows)</label>
      <input type="number" name="product_grid_rows" id="product_grid_rows" class="pm-input" min="1" max="10" 
        value="{{ $settings['product_grid_rows'] ?? 2 }}" oninput="updateGridTotalPreview()">
      <div class="pm-help">Berapa baris ke bawah (default: 2 baris). Style 2 selalu 1 baris di mobile (swipe).</div>
    </div>

    {{-- 3. Jumlah Kotak per Baris (Cols) --}}
    <div>
      <label class="pm-label">Kotak per Baris (Kolom)</label>
      @php
        $curCols = (int)($settings['product_grid_cols'] ?? 4);
      @endphp
      <select name="product_grid_cols" id="product_grid_cols" class="pm-input" onchange="updateGridTotalPreview()">
        <option value="2" {{ $curCols === 2 ? 'selected' : '' }}>2 Kotak per baris</option>
        <option value="3" {{ $curCols === 3 ? 'selected' : '' }}>3 Kotak per baris (Disarankan Style 2)</option>
        <option value="4" {{ $curCols === 4 ? 'selected' : '' }}>4 Kotak per baris (Default)</option>
        <option value="5" {{ $curCols === 5 ? 'selected' : '' }}>5 Kotak per baris</option>
        <option value="6" {{ $curCols === 6 ? 'selected' : '' }}>6 Kotak per baris</option>
      </select>
      <div class="pm-help">Berapa kotak dalam 1 baris di desktop (default: 4 kotak).</div>
    </div>
  </div>

  {{-- Summary Badge --}}
  <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px; padding:0.75rem 1rem; font-size:0.85rem; color:#475569; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.5rem;">
    <span>Total produk yang tampil di Homepage: <strong id="grid-total-calc" style="color:#0084ff; font-size:1rem;">{{ ((int)($settings['product_grid_rows'] ?? 2)) * ((int)($settings['product_grid_cols'] ?? 4)) }}</strong> produk</span>
    <a href="{{ route('admin.services.index') }}" target="_blank" style="color:#2563EB; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:4px; font-size:0.8rem;">
      Kelola Seluruh Produk &raquo;
    </a>
  </div>

  {{-- 4. Manual Product Selector Container --}}
  @php
    $selectedManualIds = [];
    if (!empty($settings['product_manual_ids'])) {
      $selectedManualIds = is_array($settings['product_manual_ids']) 
        ? $settings['product_manual_ids'] 
        : (json_decode($settings['product_manual_ids'], true) ?: []);
    }
  @endphp
  <div id="manual_product_box" style="margin-top:1.25rem; padding-top:1.25rem; border-top:1.5px dashed #E2E8F0; {{ $curDisplayType === 'manual' ? '' : 'display:none;' }}">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.75rem; flex-wrap:wrap; gap:0.5rem;">
      <label class="pm-label" style="margin-bottom:0;">Pilih Produk yang Ingin Ditampilkan (<span id="selected-prod-count">{{ count($selectedManualIds) }}</span> terpilih)</label>
      <input type="text" id="manual_prod_search" placeholder="Cari nama produk..." class="pm-input" style="max-width:240px; padding:0.4rem 0.75rem; font-size:0.8125rem;" oninput="filterManualProducts(this.value)">
    </div>
    <div style="max-height:280px; overflow-y:auto; border:1px solid #E2E8F0; border-radius:8px; padding:0.75rem; background:#FAFAFA; display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:0.6rem;" id="manual_product_list">
      @foreach(($allServices ?? []) as $srv)
        @php
          $isChecked = in_array((string)$srv->id, array_map('strval', $selectedManualIds));
        @endphp
        <label class="manual-prod-item" data-name="{{ strtolower($srv->name) }}" style="display:flex; align-items:center; gap:0.6rem; background:#fff; border:1px solid {{ $isChecked ? '#0084ff' : '#E2E8F0' }}; border-radius:6px; padding:0.5rem 0.75rem; cursor:pointer; font-size:0.8125rem; transition:border-color 0.2s;">
          <input type="checkbox" name="product_manual_ids[]" value="{{ $srv->id }}" {{ $isChecked ? 'checked' : '' }} onchange="onManualProductToggle(this)" style="accent-color:#0084ff; width:16px; height:16px;">
          @if($srv->image_url)
            <img src="{{ $srv->image_url }}" alt="" style="width:34px; height:34px; object-fit:cover; border-radius:4px; flex-shrink:0;">
          @endif
          <span style="font-weight:600; color:#0F172A; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $srv->name }}">{{ $srv->name }}</span>
        </label>
      @endforeach
    </div>
    <div class="pm-help" style="margin-top:0.5rem;">Centang produk yang ingin Anda tampilkan. Jika produk yang dipilih melebihi kapasitas grid, sistem akan menampilkan sebanyak kapasitas grid (Baris &times; Kotak).</div>
  </div>
</div>

<script>
  function toggleManualProductSelection(val) {
    const box = document.getElementById('manual_product_box');
    if (box) box.style.display = (val === 'manual') ? 'block' : 'none';
  }
  function updateGridTotalPreview() {
    const r = parseInt(document.getElementById('product_grid_rows')?.value || 2);
    const c = parseInt(document.getElementById('product_grid_cols')?.value || 4);
    const el = document.getElementById('grid-total-calc');
    if (el) el.textContent = (r * c);
  }
  function filterManualProducts(query) {
    query = (query || '').toLowerCase().trim();
    document.querySelectorAll('.manual-prod-item').forEach(item => {
      const name = item.getAttribute('data-name') || '';
      item.style.display = name.includes(query) ? 'flex' : 'none';
    });
  }
  function onManualProductToggle(cb) {
    const parent = cb.closest('.manual-prod-item');
    if (parent) parent.style.borderColor = cb.checked ? '#0084ff' : '#E2E8F0';
    const checkedCount = document.querySelectorAll('input[name="product_manual_ids[]"]:checked').length;
    const countEl = document.getElementById('selected-prod-count');
    if (countEl) countEl.textContent = checkedCount;
  }
</script>
