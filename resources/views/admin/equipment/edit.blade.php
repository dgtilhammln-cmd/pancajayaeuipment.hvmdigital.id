@extends('layouts.admin')
@section('title','Edit Peralatan')
@section('page-title','Edit Peralatan')
@section('content')

<style>
  .eq-form-label { display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.4rem; }
  .eq-form-input {
    width:100%;padding:.65rem .875rem;border:1.5px solid #E2E8F0;border-radius:10px;
    font-size:.9rem;color:#1E293B;background:#fff;outline:none;transition:border-color .2s;
    box-sizing:border-box;font-family:'Montserrat',sans-serif;
  }
  .eq-form-input:focus { border-color:#0084ff;box-shadow:0 0 0 3px rgba(0, 132, 255,0.08); }
  .eq-form-textarea { resize:vertical;min-height:100px; }
  .eq-form-hint { font-size:.75rem;color:#94A3B8;margin-top:.35rem; }
  .eq-form-error { font-size:.75rem;color:#0084ff;margin-top:.35rem;font-weight:600; }
  .eq-toggle-wrap { display:flex;align-items:center;gap:.75rem; }
  .eq-toggle { position:relative;display:inline-block;width:48px;height:26px; }
  .eq-toggle input { opacity:0;width:0;height:0; }
  .eq-toggle-slider {
    position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;
    background:#E2E8F0;border-radius:26px;transition:.3s;
  }
  .eq-toggle-slider::before {
    position:absolute;content:'';height:20px;width:20px;left:3px;bottom:3px;
    background:#fff;border-radius:50%;transition:.3s;box-shadow:0 2px 4px rgba(0,0,0,0.2);
  }
  .eq-toggle input:checked + .eq-toggle-slider { background:#0084ff; }
  .eq-toggle input:checked + .eq-toggle-slider::before { transform:translateX(22px); }
</style>

<div style="max-width:900px;">
  {{-- Breadcrumb --}}
  <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.5rem;font-size:.8rem;color:#94A3B8;">
    <a href="{{ route('admin.equipment.index') }}" style="color:#94A3B8;text-decoration:none;">Peralatan</a>
    <span>/</span>
    <span style="color:#1E293B;font-weight:600;">Edit: {{ $equipment->brand }} {{ $equipment->name }}</span>
  </div>

  @if($errors->any())
    <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;">
      <div style="font-size:.875rem;font-weight:700;color:#0084ff;margin-bottom:.5rem;">Ada kesalahan:</div>
      <ul style="margin:0;padding-left:1.25rem;font-size:.8rem;color:#0084ff;">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('admin.equipment.update', $equipment->id) }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">

      {{-- LEFT COLUMN --}}
      <div style="display:flex;flex-direction:column;gap:1.25rem;">

        <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 2px 12px rgba(0,0,0,0.04);">
          <div style="font-size:1rem;font-weight:800;color:#1E293B;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:1px solid #F1F5F9;">Informasi Dasar</div>

          <div style="margin-bottom:1rem;">
            <label class="eq-form-label">Brand / Merek <span style="color:#0084ff">*</span></label>
            <input type="text" name="brand" class="eq-form-input" value="{{ old('brand', $equipment->brand) }}" required>
            @error('brand')<div class="eq-form-error">{{ $message }}</div>@enderror
          </div>

          <div style="margin-bottom:1rem;">
            <label class="eq-form-label">Nama / Fungsi Alat <span style="color:#0084ff">*</span></label>
            <input type="text" name="name" class="eq-form-input" value="{{ old('name', $equipment->name) }}" required>
            @error('name')<div class="eq-form-error">{{ $message }}</div>@enderror
          </div>

          <div style="margin-bottom:1rem;">
            <label class="eq-form-label">Tipe / Model</label>
            <input type="text" name="model_type" class="eq-form-input" value="{{ old('model_type', $equipment->model_type) }}">
            @error('model_type')<div class="eq-form-error">{{ $message }}</div>@enderror
          </div>

          <div style="margin-bottom:1rem;">
            <label class="eq-form-label">Kategori <span style="color:#0084ff">*</span></label>
            <input type="text" name="category" class="eq-form-input" value="{{ old('category', $equipment->category) }}" list="eq-cat-list" required>
            <datalist id="eq-cat-list">
              @foreach($categories as $cat)<option value="{{ $cat }}">@endforeach
            </datalist>
            @error('category')<div class="eq-form-error">{{ $message }}</div>@enderror
          </div>

          <div style="margin-bottom:1rem;">
            <label class="eq-form-label">Urutan Tampil</label>
            <input type="number" name="order" class="eq-form-input" value="{{ old('order', $equipment->order ?? 0) }}" min="0">
          </div>
        </div>

        <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 2px 12px rgba(0,0,0,0.04);">
          <div style="font-size:1rem;font-weight:800;color:#1E293B;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:1px solid #F1F5F9;">Detail Teknis</div>

          <div style="margin-bottom:1rem;">
            <label class="eq-form-label">Spesifikasi Teknis</label>
            <textarea name="specs" class="eq-form-input eq-form-textarea">{{ old('specs', $equipment->specs) }}</textarea>
          </div>

          <div style="margin-bottom:1rem;">
            <label class="eq-form-label">Deskripsi</label>
            <textarea name="description" class="eq-form-input eq-form-textarea" style="min-height:120px;">{{ old('description', $equipment->description) }}</textarea>
          </div>

          <div style="margin-bottom:1rem;">
            <label class="eq-form-label">Status Kalibrasi</label>
            <input type="text" name="calibration_status" class="eq-form-input" value="{{ old('calibration_status', $equipment->calibration_status ?? 'Terkalibrasi Berkala') }}">
          </div>

          <div>
            <label class="eq-form-label">Kepemilikan</label>
            <input type="text" name="ownership" class="eq-form-input" value="{{ old('ownership', $equipment->ownership ?? 'Milik Sendiri') }}">
          </div>
        </div>

      </div>

      {{-- RIGHT COLUMN --}}
      <div style="display:flex;flex-direction:column;gap:1.25rem;">

        <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 2px 12px rgba(0,0,0,0.04);">
          <div style="font-size:1rem;font-weight:800;color:#1E293B;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:1px solid #F1F5F9;">Foto Peralatan</div>

          @php
            $currentImg = null;
            if (!empty($equipment->image)) {
              if (str_starts_with($equipment->image, 'http')) {
                $currentImg = $equipment->image;
              } elseif (str_starts_with($equipment->image, 'images/')) {
                $currentImg = asset($equipment->image);
              } else {
                $currentImg = asset('storage/' . $equipment->image);
              }
            }
          @endphp

          {{-- Current image --}}
          @if($currentImg)
            <div style="margin-bottom:1rem;">
              <div style="font-size:.75rem;font-weight:600;color:#64748B;margin-bottom:.5rem;">Foto Saat Ini:</div>
              <div style="width:100%;aspect-ratio:4/3;border-radius:10px;overflow:hidden;border:1px solid #E2E8F0;">
                <img src="{{ $currentImg }}" alt="{{ $equipment->name }}" style="width:100%;height:100%;object-fit:cover;">
              </div>
            </div>
          @endif

          <div id="imgPreviewWrap" style="width:100%;aspect-ratio:4/3;border:2px dashed #E2E8F0;border-radius:12px;overflow:hidden;margin-bottom:1rem;display:{{ $currentImg ? 'none' : 'flex' }};align-items:center;justify-content:center;background:#F8FAFC;cursor:pointer;" onclick="document.getElementById('imageInput').click()">
            <img id="imgPreview" src="" alt="" style="width:100%;height:100%;object-fit:cover;display:none;">
            <div id="imgPlaceholder" style="text-align:center;color:#94A3B8;">
              <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto .75rem;display:block;"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              <div style="font-size:.85rem;font-weight:600;">Foto Baru</div>
            </div>
          </div>

          <input type="file" id="imageInput" name="image" accept="image/*" style="display:none;" onchange="previewImg(this)">
          <button type="button" onclick="document.getElementById('imageInput').click()" style="width:100%;padding:.6rem;background:#F1F5F9;border:1.5px solid #E2E8F0;border-radius:10px;font-size:.85rem;font-weight:600;color:#374151;cursor:pointer;transition:all .2s;" onmouseover="this.style.borderColor='#0084ff'" onmouseout="this.style.borderColor='#E2E8F0'">
            {{ $currentImg ? 'Ganti Foto' : 'Pilih Foto' }}
          </button>
          <div style="font-size:.75rem;color:#94A3B8;margin-top:.35rem;">Kosongkan jika tidak ingin mengganti foto. Akan dikonversi ke WebP otomatis.</div>
          @error('image')<div class="eq-form-error">{{ $message }}</div>@enderror
        </div>

        <div style="background:#fff;border-radius:16px;padding:1.5rem;box-shadow:0 2px 12px rgba(0,0,0,0.04);">
          <div style="font-size:1rem;font-weight:800;color:#1E293B;margin-bottom:1.25rem;padding-bottom:.75rem;border-bottom:1px solid #F1F5F9;">Pengaturan Visibilitas</div>

          <div style="margin-bottom:1rem;">
            <div class="eq-toggle-wrap">
              <label class="eq-toggle">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $equipment->is_active) ? 'checked' : '' }}>
                <span class="eq-toggle-slider"></span>
              </label>
              <div>
                <div style="font-size:.875rem;font-weight:700;color:#1E293B;">Tampilkan di Publik</div>
                <div style="font-size:.75rem;color:#94A3B8;">Alat akan muncul di halaman Equipment</div>
              </div>
            </div>
          </div>

          <div>
            <div class="eq-toggle-wrap">
              <label class="eq-toggle">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $equipment->is_featured) ? 'checked' : '' }}>
                <span class="eq-toggle-slider"></span>
              </label>
              <div>
                <div style="font-size:.875rem;font-weight:700;color:#1E293B;">Featured</div>
                <div style="font-size:.75rem;color:#94A3B8;">Tampil di highlight / featured section</div>
              </div>
            </div>
          </div>
        </div>

        {{-- Submit --}}
        <div style="display:flex;gap:.75rem;">
          <a href="{{ route('admin.equipment.index') }}" style="flex:1;display:flex;align-items:center;justify-content:center;padding:.8rem;border:1.5px solid #E2E8F0;border-radius:12px;color:#64748B;text-decoration:none;font-size:.9rem;font-weight:600;transition:all .2s;" onmouseover="this.style.borderColor='#0084ff';this.style.color='#0084ff'" onmouseout="this.style.borderColor='#E2E8F0';this.style.color='#64748B'">
            Batal
          </a>
          <button type="submit" style="flex:2;padding:.8rem;background:linear-gradient(135deg,#0084ff 0%,#0084ff 100%);color:#fff;border:none;border-radius:12px;font-size:.9rem;font-weight:700;cursor:pointer;transition:all .2s;box-shadow:0 4px 14px rgba(0, 132, 255,0.35);" onmouseover="this.style.transform='translateY(-1px)'" onmouseout="this.style.transform='translateY(0)'">
            Update Peralatan
          </button>
        </div>
      </div>

    </div>
  </form>
</div>

<script>
function previewImg(input) {
  const file = input.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = e => {
      const wrap = document.getElementById('imgPreviewWrap');
      const img  = document.getElementById('imgPreview');
      const ph   = document.getElementById('imgPlaceholder');
      img.src = e.target.result;
      img.style.display = 'block';
      ph.style.display  = 'none';
      wrap.style.display = 'flex';
    };
    reader.readAsDataURL(file);
  }
}
</script>

@endsection
