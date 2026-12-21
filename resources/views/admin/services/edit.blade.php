@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')
@section('content')
@php $s = $service; @endphp

{{-- PAGE HEADER --}}
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:2rem;">
  <a href="{{ route('admin.services.index') }}" style="display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#fff;border:1.5px solid #E4E7F0;border-radius:10px;color:#64748B;text-decoration:none;flex-shrink:0;transition:all .2s;" onmouseover="this.style.borderColor='#3B82F6';this.style.color='#3B82F6'" onmouseout="this.style.borderColor='#E4E7F0';this.style.color='#64748B'">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
  </a>
  <div style="flex:1;">
    <h1 style="font-size:1.375rem;font-weight:800;color:#1E293B;margin:0 0 .1rem;letter-spacing:-.02em;">Edit Produk</h1>
    <p style="font-size:.8rem;color:#94A3B8;margin:0;">Perbarui informasi dan konten: <strong style="color:#3B82F6;">{{ $s->name }}</strong></p>
  </div>
  <a href="{{ url('/services/'.$s->slug) }}" target="_blank" style="display:inline-flex;align-items:center;gap:.375rem;font-size:.8rem;font-weight:700;color:#8B5CF6;background:rgba(139,92,246,0.08);padding:.5rem 1rem;border-radius:10px;text-decoration:none;transition:all .2s;" onmouseover="this.style.background='rgba(139,92,246,0.15)'" onmouseout="this.style.background='rgba(139,92,246,0.08)'">
    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
    Preview
  </a>
</div>

<form method="POST" action="{{ route('admin.services.update',$s) }}" enctype="multipart/form-data" id="svc-form">
@csrf @method('PUT')

<div style="display:grid;grid-template-columns:1fr 340px;gap:1.75rem;align-items:start;">

{{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• LEFT COLUMN â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
<div style="display:flex;flex-direction:column;gap:1.5rem;">

  {{-- Informasi Produk --}}
  <div style="background:#fff;border-radius:20px;padding:1.75rem;box-shadow:0 2px 20px rgba(0,0,0,0.04);">
    <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:1.5rem;">
      <div style="width:32px;height:32px;background:rgba(59,130,246,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;">
        <svg width="16" height="16" fill="none" stroke="#3B82F6" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
      </div>
      <h3 style="font-size:.875rem;font-weight:800;color:#1E293B;margin:0;">Informasi Produk</h3>
    </div>
    <div style="display:flex;flex-direction:column;gap:1.125rem;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Nama Produk <span style="color:#334155;">*</span></label>
        <input type="text" name="name" id="svc-name" value="{{ old('name',$s->name) }}" required oninput="svcAutoSlug()"
          style="width:100%;padding:.75rem 1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;transition:border-color .2s;"
          onfocus="this.style.borderColor='#3B82F6';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'"
          placeholder="Contoh: Cat Industri CV-60">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">
          Slug (URL) <span style="font-weight:500;color:#94A3B8;font-size:.75rem;">â€” Kosongkan untuk otomatis</span>
        </label>
        <div style="display:flex;align-items:center;gap:0;border:1.5px solid #E4E7F0;border-radius:10px;overflow:hidden;background:#F8FAFC;transition:border-color .2s;" id="slug-wrapper">
          <span style="padding:.75rem .875rem;font-size:.8rem;color:#94A3B8;background:#F1F5F9;border-right:1px solid #E4E7F0;white-space:nowrap;">/services/</span>
          <input type="text" name="slug" id="svc-slug" value="{{ old('slug',$s->slug) }}" pattern="[a-z0-9\-]*"
            style="flex:1;padding:.75rem .875rem;background:transparent;border:none;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;"
            onfocus="document.getElementById('slug-wrapper').style.borderColor='#3B82F6'" onblur="document.getElementById('slug-wrapper').style.borderColor='#E4E7F0'"
            placeholder="contoh-slug-url">
        </div>
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Deskripsi Singkat <span style="font-weight:500;color:#94A3B8;font-size:.75rem;">max 500 karakter</span></label>
        <textarea name="short_desc" rows="3" maxlength="500"
          style="width:100%;padding:.75rem 1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;resize:vertical;box-sizing:border-box;transition:border-color .2s;"
          onfocus="this.style.borderColor='#3B82F6';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'"
          placeholder="Deskripsi singkat tampil di halaman listing...">{{ old('short_desc',$s->short_desc) }}</textarea>
      </div>
      {{-- Category --}}
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Kategori Produk</label>
        <select name="service_category_id"
          style="width:100%;padding:.75rem 1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;transition:border-color .2s;"
          onfocus="this.style.borderColor='#3B82F6';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'">
          <option value="">-- Tanpa Kategori --</option>
          @foreach(\App\Models\ServiceCategory::orderBy('name')->get() as $cat)
            <option value="{{ $cat->id }}" {{ old('service_category_id', $s->service_category_id) == $cat->id ? 'selected' : '' }}>
              {{ $cat->name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>
  </div>

  {{-- Harga, Rating & Link E-Commerce (Opsional) --}}
  <div style="background:#fff;border-radius:20px;padding:1.75rem;box-shadow:0 2px 20px rgba(0,0,0,0.04);">
    <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:1.5rem;">
      <div style="width:32px;height:32px;background:rgba(16,185,129,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;">
        <svg width="16" height="16" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
      </div>
      <div>
        <h3 style="font-size:.875rem;font-weight:800;color:#1E293B;margin:0;">Harga, Rating & Link E-Commerce</h3>
        <span style="font-size:.72rem;color:#94A3B8;">Opsional â€” Kosongkan jika tidak ingin ditampilkan</span>
      </div>
    </div>
    
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.125rem;margin-bottom:1.25rem;">
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Harga Produk (Rp)</label>
        <input type="number" name="price" value="{{ old('price', $s->price) }}" step="100" min="0" placeholder="Contoh: 45000"
          style="width:100%;padding:.75rem 1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;"
          onfocus="this.style.borderColor='#10B981';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Rating (1.0 - 5.0)</label>
        <input type="number" name="rating" value="{{ old('rating', $s->rating) }}" step="0.1" min="1" max="5" placeholder="Contoh: 4.9"
          style="width:100%;padding:.75rem 1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;"
          onfocus="this.style.borderColor='#10B981';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Telah Terjual</label>
        <input type="text" name="sold_count" value="{{ old('sold_count', $s->sold_count) }}" placeholder="Contoh: 1.2rb+ terjual"
          style="width:100%;padding:.75rem 1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;"
          onfocus="this.style.borderColor='#10B981';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'">
      </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:1.125rem;">
      <div>
        <label style="display:flex;align-items:center;gap:.5rem;font-size:.8rem;font-weight:700;color:#EE4D2D;margin-bottom:.5rem;">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          Link Shopee (Opsional)
        </label>
        <input type="url" name="shopee_link" value="{{ old('shopee_link', $s->shopee_link) }}" placeholder="https://shopee.co.id/product/..."
          style="width:100%;padding:.75rem 1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;"
          onfocus="this.style.borderColor='#EE4D2D';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'">
      </div>

      <div>
        <label style="display:flex;align-items:center;gap:.5rem;font-size:.8rem;font-weight:700;color:#03AC0E;margin-bottom:.5rem;">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          Link Tokopedia (Opsional)
        </label>
        <input type="url" name="tokopedia_link" value="{{ old('tokopedia_link', $s->tokopedia_link) }}" placeholder="https://www.tokopedia.com/..."
          style="width:100%;padding:.75rem 1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;"
          onfocus="this.style.borderColor='#03AC0E';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'">
      </div>

      <div>
        <label style="display:flex;align-items:center;gap:.5rem;font-size:.8rem;font-weight:700;color:#FE2C55;margin-bottom:.5rem;">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          Link TikTok Shop (Opsional)
        </label>
        <input type="url" name="tiktok_link" value="{{ old('tiktok_link', $s->tiktok_link) }}" placeholder="https://www.tiktok.com/@.../product/..."
          style="width:100%;padding:.75rem 1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;"
          onfocus="this.style.borderColor='#FE2C55';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'">
      </div>
    </div>
  </div>

  {{-- Rich Text Editor --}}
  <div style="background:#fff;border-radius:20px;box-shadow:0 2px 20px rgba(0,0,0,0.04);overflow:hidden;">
    <div style="padding:1.25rem 1.75rem;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;gap:.625rem;">
      <div style="width:32px;height:32px;background:rgba(139,92,246,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;">
        <svg width="16" height="16" fill="none" stroke="#8B5CF6" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </div>
      <h3 style="font-size:.875rem;font-weight:800;color:#1E293B;margin:0;">Deskripsi Lengkap</h3>
    </div>
    <div style="padding:1.25rem 1.75rem;">
      @include('admin.partials.rich-editor', ['name'=>'description','value'=>old('description',$s->description??''),'height'=>'320px'])
    </div>
  </div>

  {{-- Spesifikasi Produk --}}
  @php
    $specs    = old('spec_keys',    is_array($s->specifications) ? array_column($s->specifications, 'key')   : []);
    $specVals = old('spec_values',  is_array($s->specifications) ? array_column($s->specifications, 'value') : []);
  @endphp
  <div style="background:#fff;border-radius:20px;padding:1.75rem;box-shadow:0 2px 20px rgba(0,0,0,0.04);">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
      <div style="display:flex;align-items:center;gap:.625rem;">
        <div style="width:32px;height:32px;background:rgba(245,158,11,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;">
          <svg width="16" height="16" fill="none" stroke="#F59E0B" stroke-width="2" viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
        </div>
        <h3 style="font-size:.875rem;font-weight:800;color:#1E293B;margin:0;">Spesifikasi Produk</h3>
      </div>
      <button type="button" onclick="addSpec()" style="display:inline-flex;align-items:center;gap:.375rem;font-size:.78rem;font-weight:700;color:#3B82F6;background:rgba(59,130,246,0.08);border:none;border-radius:8px;padding:.4rem .875rem;cursor:pointer;transition:background .2s;" onmouseover="this.style.background='rgba(59,130,246,0.15)'" onmouseout="this.style.background='rgba(59,130,246,0.08)'">
        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Baris
      </button>
    </div>
    <div id="specs-container" style="display:flex;flex-direction:column;gap:.625rem;">
      @forelse($specs as $idx => $k)
      <div class="spec-row" style="display:flex;gap:.625rem;align-items:center;">
        <input type="text" name="spec_keys[]" value="{{ $k }}" placeholder="Label (misal: Dimensi)" style="flex:1;padding:.625rem .875rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:8px;font-size:.875rem;color:#1E293B;font-family:inherit;outline:none;" onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E4E7F0'">
        <input type="text" name="spec_values[]" value="{{ $specVals[$idx] ?? '' }}" placeholder="Nilai (misal: 24 inch)" style="flex:2;padding:.625rem .875rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:8px;font-size:.875rem;color:#1E293B;font-family:inherit;outline:none;" onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E4E7F0'">
        <button type="button" onclick="this.parentElement.remove()" style="flex-shrink:0;width:32px;height:32px;background:rgba(15, 23, 42,0.08);border:none;border-radius:8px;color:#334155;cursor:pointer;display:flex;align-items:center;justify-content:center;" onmouseover="this.style.background='rgba(15, 23, 42,0.16)'" onmouseout="this.style.background='rgba(15, 23, 42,0.08)'">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
      @empty
      <div id="specs-empty" style="text-align:center;padding:2rem;color:#94A3B8;font-size:.875rem;border:2px dashed #E4E7F0;border-radius:10px;">
        Belum ada spesifikasi. Klik "Tambah Baris" untuk mulai.
      </div>
      @endforelse
    </div>
  </div>

  {{-- FAQ --}}
  @php
    $faqs  = old('faq_qs', is_array($s->faqs) ? array_column($s->faqs, 'q') : []);
    $faqAs = old('faq_as', is_array($s->faqs) ? array_column($s->faqs, 'a') : []);
  @endphp
  <div style="background:#fff;border-radius:20px;padding:1.75rem;box-shadow:0 2px 20px rgba(0,0,0,0.04);">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
      <div style="display:flex;align-items:center;gap:.625rem;">
        <div style="width:32px;height:32px;background:rgba(16,185,129,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;">
          <svg width="16" height="16" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <h3 style="font-size:.875rem;font-weight:800;color:#1E293B;margin:0;">Tanya Jawab (FAQ)</h3>
      </div>
      <button type="button" onclick="addFaq()" style="display:inline-flex;align-items:center;gap:.375rem;font-size:.78rem;font-weight:700;color:#10B981;background:rgba(16,185,129,0.08);border:none;border-radius:8px;padding:.4rem .875rem;cursor:pointer;transition:background .2s;" onmouseover="this.style.background='rgba(16,185,129,0.15)'" onmouseout="this.style.background='rgba(16,185,129,0.08)'">
        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah FAQ
      </button>
    </div>
    <div id="faq-container" style="display:flex;flex-direction:column;gap:.875rem;">
      @forelse($faqs as $idx => $q)
      <div class="faq-row" style="display:flex;flex-direction:column;gap:.5rem;padding:1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:12px;position:relative;">
        <button type="button" onclick="this.parentElement.remove()" style="position:absolute;top:.625rem;right:.625rem;width:24px;height:24px;background:rgba(15, 23, 42,0.08);border:none;border-radius:6px;color:#334155;cursor:pointer;display:flex;align-items:center;justify-content:center;" onmouseover="this.style.background='rgba(15, 23, 42,0.16)'" onmouseout="this.style.background='rgba(15, 23, 42,0.08)'">
          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <input type="text" name="faq_qs[]" value="{{ $q }}" placeholder="Pertanyaan?" style="width:100%;padding:.625rem .875rem;background:#fff;border:1.5px solid #E4E7F0;border-radius:8px;font-size:.875rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;padding-right:2.5rem;" onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E4E7F0'">
        <textarea name="faq_as[]" rows="2" placeholder="Jawaban lengkap..." style="width:100%;padding:.625rem .875rem;background:#fff;border:1.5px solid #E4E7F0;border-radius:8px;font-size:.875rem;color:#1E293B;font-family:inherit;outline:none;resize:vertical;box-sizing:border-box;" onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E4E7F0'">{{ $faqAs[$idx] ?? '' }}</textarea>
      </div>
      @empty
      <div style="text-align:center;padding:2rem;color:#94A3B8;font-size:.875rem;border:2px dashed #E4E7F0;border-radius:10px;">Belum ada FAQ. Klik "Tambah FAQ" untuk mulai.</div>
      @endforelse
    </div>
  </div>

  {{-- Smart Search (Bahasa Bengkel) & Skenario Usaha --}}
  <div style="background:#fff;border-radius:20px;padding:1.75rem 2rem;box-shadow:0 2px 20px rgba(0,0,0,0.04);">
    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1.25rem;padding-bottom:1rem;border-bottom:1px solid #F1F5F9;">
      <div style="width:36px;height:36px;background:rgba(0,132,255,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;">
        <svg width="18" height="18" fill="none" stroke="#0084FF" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      </div>
      <div>
        <h3 style="font-size:.95rem;font-weight:800;color:#1E293B;margin:0;">Smart Search (Bahasa Bengkel) &amp; Skenario Usaha</h3>
        <p style="font-size:.75rem;color:#94A3B8;margin:0;">Sinonim pencarian lapangan &amp; pengelompokan 7 skenario usaha bengkel</p>
      </div>
    </div>

    <div style="margin-bottom:1.25rem;">
      <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.45rem;">Sinonim Bahasa Bengkel <span style="font-weight:400;color:#94A3B8;">(pisahkan dengan koma)</span></label>
      <textarea name="search_aliases" rows="3" placeholder="contoh: alat kuras oli matic, mesin kuras oli matic, alat flushing oli matic"
        style="width:100%;padding:.75rem 1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.875rem;color:#1E293B;font-family:inherit;outline:none;resize:vertical;box-sizing:border-box;">{{ old('search_aliases', $s->search_aliases ?? '') }}</textarea>
    </div>

    <div>
      <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.55rem;">Skenario Usaha Relevan</label>
      @php $selectedScenarios = old('business_scenarios', is_array($s->business_scenarios ?? null) ? $s->business_scenarios : []); @endphp
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:.55rem;">
        @foreach(\App\Services\ProductSmartSearchService::SCENARIOS as $sc)
          <label style="display:flex;align-items:center;gap:.55rem;padding:.55rem .75rem;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;cursor:pointer;font-size:.8rem;font-weight:600;color:#334155;">
            <input type="checkbox" name="business_scenarios[]" value="{{ $sc['slug'] }}" {{ in_array($sc['slug'], $selectedScenarios, true) ? 'checked' : '' }} style="accent-color:#0084FF;width:16px;height:16px;">
            <span>{{ $sc['name'] }}</span>
          </label>
        @endforeach
      </div>
    </div>
  </div>

  @include('admin.partials.seo-fields', ['item'=>$s])
</div>

{{-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• RIGHT COLUMN â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• --}}
<div style="display:flex;flex-direction:column;gap:1.5rem;position:sticky;top:1.5rem;">

  {{-- Tombol Simpan --}}
  <div style="background:#fff;border-radius:20px;padding:1.25rem;box-shadow:0 2px 20px rgba(0,0,0,0.04);">
    <button type="submit" style="width:100%;display:flex;align-items:center;justify-content:center;gap:.5rem;background:#3B82F6;color:#fff;font-size:.9rem;font-weight:700;padding:.875rem 1.5rem;border-radius:12px;border:none;cursor:pointer;transition:all .2s;box-shadow:0 4px 14px rgba(59,130,246,0.3);" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 6px 20px rgba(59,130,246,0.4)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 14px rgba(59,130,246,0.3)'">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
      Update Produk
    </button>
    <a href="{{ route('admin.services.index') }}" style="display:flex;align-items:center;justify-content:center;margin-top:.625rem;font-size:.85rem;font-weight:600;color:#64748B;text-decoration:none;padding:.625rem;border-radius:10px;transition:background .2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">Batal</a>
  </div>

  {{-- Status & Urutan --}}
  <div style="background:#fff;border-radius:20px;padding:1.5rem;box-shadow:0 2px 20px rgba(0,0,0,0.04);">
    <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:1.25rem;">
      <div style="width:32px;height:32px;background:rgba(16,185,129,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;">
        <svg width="16" height="16" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
      <h3 style="font-size:.875rem;font-weight:800;color:#1E293B;margin:0;">Status & Urutan</h3>
    </div>
    <div style="display:flex;flex-direction:column;gap:1rem;">
      <label style="display:flex;align-items:center;justify-content:space-between;cursor:pointer;padding:.875rem 1rem;background:#F8FAFC;border-radius:12px;border:1.5px solid #E4E7F0;">
        <div>
          <div style="font-size:.875rem;font-weight:700;color:#1E293B;">Aktif</div>
          <div style="font-size:.75rem;color:#94A3B8;margin-top:.1rem;">Tampil di website publik</div>
        </div>
        <div style="position:relative;">
          <input type="hidden" name="is_active" value="0">
          <input type="checkbox" name="is_active" value="1" {{ old('is_active',$s->is_active)?'checked':'' }} id="is_active_toggle" style="position:absolute;opacity:0;width:0;height:0;" onchange="updateToggle(this)">
          <div id="toggle-track" onclick="document.getElementById('is_active_toggle').click()" style="width:44px;height:24px;border-radius:100px;cursor:pointer;transition:background .2s;position:relative;background:{{ old('is_active',$s->is_active)?'#3B82F6':'#E4E7F0' }};">
            <div id="toggle-thumb" style="position:absolute;top:3px;left:{{ old('is_active',$s->is_active)?'23px':'3px' }};width:18px;height:18px;background:#fff;border-radius:50%;transition:left .2s;box-shadow:0 1px 4px rgba(0,0,0,0.15);"></div>
          </div>
        </div>
      </label>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Urutan Tampil</label>
        <input type="number" name="order" value="{{ old('order',$s->order??0) }}" min="0"
          style="width:100%;padding:.625rem .875rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.9rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;" onfocus="this.style.borderColor='#3B82F6';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'">
      </div>
      <div>
        <label style="display:block;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">Icon (opsional)</label>
        <input type="text" name="icon" value="{{ old('icon',$s->icon) }}" placeholder="crane, hoist, lift..."
          style="width:100%;padding:.625rem .875rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:10px;font-size:.875rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;" onfocus="this.style.borderColor='#3B82F6';this.style.background='#fff'" onblur="this.style.borderColor='#E4E7F0';this.style.background='#F8FAFC'">
        <p style="font-size:.72rem;color:#94A3B8;margin:.375rem 0 0;">Nama ikon atau SVG path identifier</p>
      </div>
    </div>
  </div>

  {{-- Foto Utama --}}
  @include('admin.partials.image-upload', ['item'=>$s,'field'=>'image','label'=>'Foto Utama Produk'])

  {{-- Brosur --}}
  <div style="background:#fff;border-radius:20px;padding:1.5rem;box-shadow:0 2px 20px rgba(0,0,0,0.04);">
    <div style="display:flex;align-items:center;gap:.625rem;margin-bottom:1.25rem;">
      <div style="width:32px;height:32px;background:rgba(15, 23, 42,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;">
        <svg width="16" height="16" fill="none" stroke="#334155" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      </div>
      <h3 style="font-size:.875rem;font-weight:800;color:#1E293B;margin:0;">File Brosur</h3>
    </div>
    @if($s->brochure)
    <a href="{{ asset('storage/'.$s->brochure) }}" target="_blank" style="display:inline-flex;align-items:center;gap:.375rem;font-size:.78rem;font-weight:700;color:#3B82F6;background:rgba(59,130,246,0.08);padding:.4rem .875rem;border-radius:8px;text-decoration:none;margin-bottom:.875rem;transition:background .2s;" onmouseover="this.style.background='rgba(59,130,246,0.15)'" onmouseout="this.style.background='rgba(59,130,246,0.08)'">
      <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
      Lihat Brosur Saat Ini
    </a>
    @endif
    <label style="display:flex;flex-direction:column;align-items:center;gap:.5rem;padding:1.25rem;border:2px dashed #E4E7F0;border-radius:12px;cursor:pointer;transition:all .2s;text-align:center;" onmouseover="this.style.borderColor='#3B82F6';this.style.background='#F8FAFF'" onmouseout="this.style.borderColor='#E4E7F0';this.style.background='transparent'">
      <svg width="24" height="24" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
      <span style="font-size:.8rem;color:#64748B;font-weight:600;">{{ $s->brochure ? 'Ganti Brosur' : 'Upload Brosur' }}</span>
      <span style="font-size:.72rem;color:#94A3B8;">PDF, JPG, PNG â€” Maks 10MB</span>
      <input type="file" name="brochure" accept=".pdf,image/*" style="display:none;">
    </label>
  </div>

  {{-- Gallery --}}
  @include('admin.partials.gallery-upload', ['item'=>$s])

</div>
</div>
</form>

<script>
var svcSlugManual = true; // edit mode: slug sudah ada
document.getElementById('svc-slug').addEventListener('input',()=>svcSlugManual=true);
function svcAutoSlug() {
  if(svcSlugManual) return;
  document.getElementById('svc-slug').value = document.getElementById('svc-name').value.toLowerCase().replace(/[^a-z0-9\s\-]/g,'').trim().replace(/\s+/g,'-');
}
document.getElementById('svc-form').addEventListener('submit',function(){
  document.querySelectorAll('textarea[style*="display:none"]').forEach(t=>t.style.display='block');
});
function updateToggle(chk) {
  document.getElementById('toggle-track').style.background = chk.checked ? '#3B82F6' : '#E4E7F0';
  document.getElementById('toggle-thumb').style.left = chk.checked ? '23px' : '3px';
}
function addSpec() {
  const empty = document.getElementById('specs-empty');
  if(empty) empty.remove();
  document.getElementById('specs-container').insertAdjacentHTML('beforeend', `
    <div class="spec-row" style="display:flex;gap:.625rem;align-items:center;">
      <input type="text" name="spec_keys[]" placeholder="Label (misal: Dimensi)" style="flex:1;padding:.625rem .875rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:8px;font-size:.875rem;color:#1E293B;font-family:inherit;outline:none;" onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E4E7F0'">
      <input type="text" name="spec_values[]" placeholder="Nilai (misal: 24 inch)" style="flex:2;padding:.625rem .875rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:8px;font-size:.875rem;color:#1E293B;font-family:inherit;outline:none;" onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E4E7F0'">
      <button type="button" onclick="this.parentElement.remove()" style="flex-shrink:0;width:32px;height:32px;background:rgba(15, 23, 42,0.08);border:none;border-radius:8px;color:#334155;cursor:pointer;display:flex;align-items:center;justify-content:center;" onmouseover="this.style.background='rgba(15, 23, 42,0.16)'" onmouseout="this.style.background='rgba(15, 23, 42,0.08)'">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>`);
}
function addFaq() {
  document.getElementById('faq-container').insertAdjacentHTML('beforeend', `
    <div class="faq-row" style="display:flex;flex-direction:column;gap:.5rem;padding:1rem;background:#F8FAFC;border:1.5px solid #E4E7F0;border-radius:12px;position:relative;">
      <button type="button" onclick="this.parentElement.remove()" style="position:absolute;top:.625rem;right:.625rem;width:24px;height:24px;background:rgba(15, 23, 42,0.08);border:none;border-radius:6px;color:#334155;cursor:pointer;display:flex;align-items:center;justify-content:center;">
        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
      <input type="text" name="faq_qs[]" placeholder="Pertanyaan?" style="width:100%;padding:.625rem .875rem;background:#fff;border:1.5px solid #E4E7F0;border-radius:8px;font-size:.875rem;color:#1E293B;font-family:inherit;outline:none;box-sizing:border-box;padding-right:2.5rem;" onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E4E7F0'">
      <textarea name="faq_as[]" rows="2" placeholder="Jawaban lengkap..." style="width:100%;padding:.625rem .875rem;background:#fff;border:1.5px solid #E4E7F0;border-radius:8px;font-size:.875rem;color:#1E293B;font-family:inherit;outline:none;resize:vertical;box-sizing:border-box;" onfocus="this.style.borderColor='#3B82F6'" onblur="this.style.borderColor='#E4E7F0'"></textarea>
    </div>`);
}
</script>
@endsection
