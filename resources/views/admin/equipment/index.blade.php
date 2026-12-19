@extends('layouts.admin')
@section('title','Kelola Peralatan')
@section('page-title','Kelola Peralatan')
@section('content')

{{-- PAGE HEADER --}}
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;">
  <div>
    <h1 style="font-size:1.5rem;font-weight:800;color:#1E293B;margin:0 0 .25rem;letter-spacing:-.02em;">Kelola Peralatan</h1>
    <p style="font-size:.875rem;color:#94A3B8;margin:0;">{{ $items->count() }} peralatan terdaftar</p>
  </div>
  <a href="{{ route('admin.equipment.create') }}" style="display:inline-flex;align-items:center;gap:.5rem;background:#0084ff;color:#fff;font-size:.875rem;font-weight:700;padding:.625rem 1.25rem;border-radius:12px;text-decoration:none;transition:all .2s;box-shadow:0 4px 14px rgba(0, 132, 255,0.35);" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Tambah Peralatan
  </a>
</div>

{{-- FLASH MESSAGES --}}
@if(session('success'))
  <div style="background:#D1FAE5;border:1px solid #6EE7B7;border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.75rem;color:#065F46;font-weight:600;font-size:.875rem;">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    {{ session('success') }}
  </div>
@endif

{{-- STATS --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:1rem;margin-bottom:1.75rem;">
  <div style="background:#fff;border-radius:16px;padding:1.25rem 1.5rem;box-shadow:0 2px 12px rgba(0,0,0,0.04);display:flex;align-items:center;gap:1rem;">
    <div style="width:44px;height:44px;background:rgba(0, 132, 255,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <svg width="20" height="20" fill="none" stroke="#0084ff" stroke-width="2" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
    </div>
    <div>
      <div style="font-size:1.5rem;font-weight:800;color:#1E293B;line-height:1;">{{ $items->count() }}</div>
      <div style="font-size:.75rem;color:#94A3B8;font-weight:600;margin-top:.15rem;">Total Alat</div>
    </div>
  </div>
  <div style="background:#fff;border-radius:16px;padding:1.25rem 1.5rem;box-shadow:0 2px 12px rgba(0,0,0,0.04);display:flex;align-items:center;gap:1rem;">
    <div style="width:44px;height:44px;background:rgba(16,185,129,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <svg width="20" height="20" fill="none" stroke="#10B981" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    </div>
    <div>
      <div style="font-size:1.5rem;font-weight:800;color:#1E293B;line-height:1;">{{ $items->where('is_active',true)->count() }}</div>
      <div style="font-size:.75rem;color:#94A3B8;font-weight:600;margin-top:.15rem;">Aktif</div>
    </div>
  </div>
  <div style="background:#fff;border-radius:16px;padding:1.25rem 1.5rem;box-shadow:0 2px 12px rgba(0,0,0,0.04);display:flex;align-items:center;gap:1rem;">
    <div style="width:44px;height:44px;background:rgba(245,158,11,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <svg width="20" height="20" fill="none" stroke="#F59E0B" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
    </div>
    <div>
      <div style="font-size:1.5rem;font-weight:800;color:#1E293B;line-height:1;">{{ $items->where('is_featured',true)->count() }}</div>
      <div style="font-size:.75rem;color:#94A3B8;font-weight:600;margin-top:.15rem;">Featured</div>
    </div>
  </div>
  <div style="background:#fff;border-radius:16px;padding:1.25rem 1.5rem;box-shadow:0 2px 12px rgba(0,0,0,0.04);display:flex;align-items:center;gap:1rem;">
    <div style="width:44px;height:44px;background:rgba(99,102,241,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
      <svg width="20" height="20" fill="none" stroke="#6366F1" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
    </div>
    <div>
      <div style="font-size:1.5rem;font-weight:800;color:#1E293B;line-height:1;">{{ $items->pluck('category')->unique()->filter()->count() }}</div>
      <div style="font-size:.75rem;color:#94A3B8;font-weight:600;margin-top:.15rem;">Kategori</div>
    </div>
  </div>
</div>

{{-- TABLE --}}
<div style="background:#fff;border-radius:20px;box-shadow:0 2px 16px rgba(0,0,0,0.05);overflow:hidden;">
  <div style="overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="background:#F8FAFC;border-bottom:2px solid #E2E8F0;">
          <th style="padding:.875rem 1.25rem;text-align:left;font-size:.75rem;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;white-space:nowrap;">Foto</th>
          <th style="padding:.875rem 1.25rem;text-align:left;font-size:.75rem;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;">Brand / Nama</th>
          <th style="padding:.875rem 1.25rem;text-align:left;font-size:.75rem;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;">Tipe / Model</th>
          <th style="padding:.875rem 1.25rem;text-align:left;font-size:.75rem;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;">Kategori</th>
          <th style="padding:.875rem 1.25rem;text-align:center;font-size:.75rem;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;">Status</th>
          <th style="padding:.875rem 1.25rem;text-align:center;font-size:.75rem;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;">Urutan</th>
          <th style="padding:.875rem 1.25rem;text-align:right;font-size:.75rem;font-weight:800;color:#64748B;text-transform:uppercase;letter-spacing:.06em;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $item)
        <tr style="border-bottom:1px solid #F1F5F9;transition:background .15s;" onmouseover="this.style.background='#FAFAFA'" onmouseout="this.style.background='transparent'">
          {{-- Image --}}
          <td style="padding:.875rem 1.25rem;">
            <div style="width:64px;height:48px;border-radius:8px;overflow:hidden;flex-shrink:0;background:#F1F5F9;">
              @if(!empty($item->image))
                @php
                  $src = str_starts_with($item->image,'http') ? $item->image : (str_starts_with($item->image,'images/') ? asset($item->image) : asset('storage/'.$item->image));
                @endphp
                <img src="{{ $src }}" alt="{{ $item->name }}" style="width:100%;height:100%;object-fit:cover;">
              @else
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                  <svg width="20" height="20" fill="none" stroke="#CBD5E1" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                </div>
              @endif
            </div>
          </td>
          {{-- Brand / Name --}}
          <td style="padding:.875rem 1.25rem;">
            <div style="font-size:.875rem;font-weight:700;color:#1E293B;">{{ $item->brand }}</div>
            <div style="font-size:.8rem;color:#64748B;margin-top:.15rem;">{{ $item->name }}</div>
          </td>
          {{-- Model --}}
          <td style="padding:.875rem 1.25rem;">
            <div style="font-size:.8rem;color:#0084ff;font-weight:600;">{{ $item->model_type ?? '—' }}</div>
          </td>
          {{-- Category --}}
          <td style="padding:.875rem 1.25rem;">
            @if($item->category)
              <span style="display:inline-flex;align-items:center;font-size:.7rem;font-weight:700;padding:.25rem .625rem;border-radius:0;background:#0F172A;color:#fff;border-left:3px solid #0084ff;">{{ $item->category }}</span>
            @else
              <span style="color:#94A3B8;font-size:.8rem;">—</span>
            @endif
          </td>
          {{-- Status --}}
          <td style="padding:.875rem 1.25rem;text-align:center;">
            @if($item->is_active)
              <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.7rem;font-weight:700;padding:.25rem .625rem;border-radius:100px;background:rgba(16,185,129,0.1);color:#059669;border:1px solid rgba(16,185,129,0.3);">
                <span style="width:5px;height:5px;background:#10B981;border-radius:50%;"></span>Aktif
              </span>
            @else
              <span style="display:inline-flex;align-items:center;gap:.3rem;font-size:.7rem;font-weight:700;padding:.25rem .625rem;border-radius:100px;background:#F1F5F9;color:#64748B;">
                <span style="width:5px;height:5px;background:#94A3B8;border-radius:50%;"></span>Nonaktif
              </span>
            @endif
            @if($item->is_featured)
              <div style="margin-top:.3rem;">
                <span style="display:inline-flex;align-items:center;gap:.25rem;font-size:.65rem;font-weight:700;padding:.2rem .5rem;border-radius:6px;background:rgba(245,158,11,0.1);color:#D97706;">
                  <svg width="10" height="10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>Featured
                </span>
              </div>
            @endif
          </td>
          {{-- Order --}}
          <td style="padding:.875rem 1.25rem;text-align:center;">
            <span style="font-size:.875rem;font-weight:600;color:#64748B;">{{ $item->order ?? 0 }}</span>
          </td>
          {{-- Actions --}}
          <td style="padding:.875rem 1.25rem;text-align:right;">
            <div style="display:flex;gap:.5rem;justify-content:flex-end;align-items:center;">
              <a href="{{ route('admin.equipment.edit', $item->id) }}" style="display:inline-flex;align-items:center;gap:.35rem;padding:.45rem .875rem;background:#3B82F6;color:#fff;border-radius:8px;font-size:.8rem;font-weight:600;text-decoration:none;transition:all .2s;" onmouseover="this.style.background='#2563EB'" onmouseout="this.style.background='#3B82F6'">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit
              </a>
              <form method="POST" action="{{ route('admin.equipment.destroy', $item->id) }}" onsubmit="return confirm('Hapus peralatan ini?')">
                @csrf @method('DELETE')
                <button type="submit" style="display:inline-flex;align-items:center;gap:.35rem;padding:.45rem .875rem;background:#FEF2F2;color:#0084ff;border:1px solid #FECACA;border-radius:8px;font-size:.8rem;font-weight:600;cursor:pointer;transition:all .2s;" onmouseover="this.style.background='#0084ff';this.style.color='#fff'" onmouseout="this.style.background='#FEF2F2';this.style.color='#0084ff'">
                  <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
                  Hapus
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" style="padding:4rem;text-align:center;color:#94A3B8;">
            <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 1rem;display:block;opacity:.4;"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
            <div style="font-size:1.1rem;font-weight:600;color:#1E293B;margin-bottom:.5rem;">Belum ada peralatan</div>
            <a href="{{ route('admin.equipment.create') }}" style="display:inline-block;margin-top:.75rem;padding:.5rem 1.25rem;background:#0084ff;color:#fff;border-radius:8px;text-decoration:none;font-size:.875rem;font-weight:600;">+ Tambah Sekarang</a>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div style="margin-top:1rem;text-align:right;font-size:.8rem;color:#94A3B8;">
  Data dari database lokal. Kunjungi <a href="{{ route('equipment') }}" target="_blank" style="color:#0084ff;text-decoration:none;">halaman publik</a> untuk melihat tampilan frontend.
</div>

@endsection
