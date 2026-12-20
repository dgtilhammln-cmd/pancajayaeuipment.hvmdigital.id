@extends('layouts.admin')
@section('title', 'Kelola Produk')
@section('page-title', 'Produk')
@section('content')

  {{-- PAGE HEADER --}}
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.25rem;">
    <div>
      <h1 style="font-size:1.5rem;font-weight:800;color:#1E293B;margin:0 0 .25rem;letter-spacing:-.02em;">Kelola Produk
      </h1>
      <p style="font-size:.875rem;color:#94A3B8;margin:0;">{{ $services->count() }} Produk terdaftar</p>
    </div>
    <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
      <button onclick="document.getElementById('importModal').style.display='flex'"
        style="display:inline-flex;align-items:center;gap:.5rem;background:#10B981;color:#fff;font-size:.875rem;font-weight:700;padding:.625rem 1.25rem;border-radius:12px;border:none;cursor:pointer;transition:all .2s;box-shadow:0 4px 14px rgba(16,185,129,0.35);"
        onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(16,185,129,0.4)'"
        onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 14px rgba(16,185,129,0.35)'">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12" />
        </svg>
        Import CSV
      </button>
      <a href="{{ route('admin.services.create') }}"
        style="display:inline-flex;align-items:center;gap:.5rem;background:#0084FF;color:#fff;font-size:.875rem;font-weight:700;padding:.625rem 1.25rem;border-radius:12px;text-decoration:none;transition:all .2s;box-shadow:0 4px 14px rgba(0,132,255,0.32);"
        onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(0,132,255,0.4)'"
        onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 14px rgba(0,132,255,0.32)'">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <line x1="12" y1="5" x2="12" y2="19" />
          <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
        Tambah Produk
      </a>
    </div>
  </div>

  {{-- TOOLBAR: SEARCH + VIEW SWITCHER (GRID / LIST) --}}
  <div class="adm-prod-toolbar">
    <div class="adm-prod-search">
      <svg width="15" height="15" fill="none" stroke="#94A3B8" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>
      <input type="text" id="admProdSearch" placeholder="Cari produk berdasarkan nama atau slug..." autocomplete="off">
    </div>

    <div class="adm-prod-view-right">
      <span id="admProdVisibleCount" style="font-size:.8rem;color:#64748B;font-weight:500;">
        Menampilkan <strong>{{ $services->count() }}</strong> produk
      </span>
      <div class="adm-view-toggle" role="group" aria-label="Tampilan produk">
        <button type="button" id="btnViewGrid" class="adm-view-btn is-active" onclick="setAdminProductView('grid')" title="Tampilan Grid">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
            <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
            <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
            <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
          </svg>
          Grid
        </button>
        <button type="button" id="btnViewList" class="adm-view-btn" onclick="setAdminProductView('list')" title="Tampilan List">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <line x1="8" y1="6" x2="21" y2="6"></line>
            <line x1="8" y1="12" x2="21" y2="12"></line>
            <line x1="8" y1="18" x2="21" y2="18"></line>
            <circle cx="4" cy="6" r="1"></circle>
            <circle cx="4" cy="12" r="1"></circle>
            <circle cx="4" cy="18" r="1"></circle>
          </svg>
          List
        </button>
      </div>
    </div>
  </div>

  {{-- GRID VIEW (DEFAULT: 5 CARDS PER ROW, SERAGAM DENGAN /product) --}}
  <div id="admProductsGrid" class="adm-sv-grid">
    @forelse($services as $s)
      <div class="adm-sv-card adm-prod-item" data-search="{{ strtolower($s->name . ' ' . $s->slug) }}">
        <a href="{{ route('admin.services.edit', $s) }}" class="adm-sv-thumb" title="Edit {{ $s->name }}">
          <span class="adm-sv-order">#{{ $s->order }}</span>
          <span class="adm-sv-status {{ $s->is_active ? 'is-active' : 'is-inactive' }}">
            <span class="adm-sv-status-dot"></span>{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}
          </span>
          <img src="{{ $s->image_url }}" alt="{{ $s->name }}" loading="lazy">
        </a>

        <div class="adm-sv-body">
          <a href="{{ route('admin.services.edit', $s) }}" class="adm-sv-title" title="{{ $s->name }}">
            {{ $s->name }}
          </a>

          <div class="adm-sv-slug" title="/{{ $s->slug }}">
            /{{ $s->slug }}
          </div>

          <div class="adm-sv-actions">
            <a href="{{ route('products.show', $s->slug) }}" target="_blank" class="adm-sv-detail-btn">
              Lihat Detail &rarr;
            </a>

            <div class="adm-sv-btn-group">
              <a href="{{ route('admin.services.edit', $s) }}" title="Edit" class="adm-sv-icon-btn is-edit">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                  <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                </svg>
              </a>
              <form method="POST" action="{{ route('admin.services.destroy', $s) }}" style="margin:0;"
                onsubmit="return confirm('Hapus Produk ini? Tindakan tidak dapat dibatalkan.')">
                @csrf @method('DELETE')
                <button type="submit" title="Hapus" class="adm-sv-icon-btn is-del">
                  <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6" />
                    <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2" />
                  </svg>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div style="grid-column:1 / -1;background:#fff;border-radius:20px;padding:4rem;text-align:center;border:1px solid #f1f5f9;">
        <div style="width:56px;height:56px;background:#F1F5F9;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
          <svg width="24" height="24" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24">
            <path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" />
          </svg>
        </div>
        <div style="font-size:.9rem;font-weight:700;color:#334155;">Belum ada Produk</div>
        <div style="font-size:.8rem;color:#94A3B8;margin-top:.25rem;">Klik tombol "Tambah Produk" untuk mulai.</div>
      </div>
    @endforelse
  </div>

  {{-- LIST VIEW (TABLE CARD) --}}
  <div id="admProductsList" style="display:none;background:#fff;border-radius:24px;box-shadow:0 2px 20px rgba(0,0,0,0.04);overflow-x:auto;">
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr style="background:#F8FAFC;">
          <th
            style="padding:1rem 1.5rem;text-align:left;font-size:.75rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
            No</th>
          <th
            style="padding:1rem 1.5rem;text-align:left;font-size:.75rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
            Gambar</th>
          <th
            style="padding:1rem 1.5rem;text-align:left;font-size:.75rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
            Nama Produk</th>
          <th
            style="padding:1rem 1.5rem;text-align:left;font-size:.75rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
            Slug</th>
          <th
            style="padding:1rem 1.5rem;text-align:center;font-size:.75rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
            Urutan</th>
          <th
            style="padding:1rem 1.5rem;text-align:center;font-size:.75rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
            Status</th>
          <th
            style="padding:1rem 1.5rem;text-align:center;font-size:.75rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9;">
            Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($services as $s)
          <tr class="adm-prod-item" data-search="{{ strtolower($s->name . ' ' . $s->slug) }}"
            style="border-bottom:1px solid #F8FAFC;transition:background .15s;"
            onmouseover="this.style.background='#FAFBFF'" onmouseout="this.style.background='transparent'">
            <td style="padding:1.25rem 1.5rem;">
              <span style="font-size:.8rem;font-weight:700;color:#CBD5E1;">{{ $loop->iteration }}</span>
            </td>
            <td style="padding:1.25rem 1.5rem;">
              <img src="{{ $s->image_url }}" alt="{{ $s->name }}"
                style="width:60px;height:44px;object-fit:cover;border-radius:10px;border:1px solid #E4E7F0;">
            </td>
            <td style="padding:1.25rem 1.5rem;">
              <div style="font-size:.9rem;font-weight:700;color:#1E293B;">{{ $s->name }}</div>
              @if($s->short_desc)
                <div
                  style="font-size:.75rem;color:#94A3B8;margin-top:.2rem;max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                  {{ $s->short_desc }}
                </div>
              @endif
            </td>
            <td style="padding:1.25rem 1.5rem;">
              <code
                style="font-size:.75rem;background:#F1F5F9;color:#3B82F6;padding:.25rem .625rem;border-radius:6px;font-family:'Courier New',monospace;">/{{ $s->slug }}</code>
            </td>
            <td style="padding:1.25rem 1.5rem;text-align:center;">
              <span style="font-size:.875rem;font-weight:700;color:#334155;">{{ $s->order }}</span>
            </td>
            <td style="padding:1.25rem 1.5rem;text-align:center;">
              @if($s->is_active)
                <span
                  style="display:inline-flex;align-items:center;gap:.375rem;font-size:.75rem;font-weight:700;padding:.3rem .875rem;border-radius:100px;background:rgba(16,185,129,0.1);color:#10B981;">
                  <span style="width:6px;height:6px;background:#10B981;border-radius:50%;"></span>Aktif
                </span>
              @else
                <span
                  style="display:inline-flex;align-items:center;gap:.375rem;font-size:.75rem;font-weight:700;padding:.3rem .875rem;border-radius:100px;background:rgba(15, 23, 42,0.1);color:#334155;">
                  <span style="width:6px;height:6px;background:#334155;border-radius:50%;"></span>Nonaktif
                </span>
              @endif
            </td>
            <td style="padding:1.25rem 1.5rem;text-align:center;">
              <div style="display:inline-flex;gap:.5rem;align-items:center;">
                <a href="{{ route('admin.services.edit', $s) }}" title="Edit"
                  style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;background:rgba(59,130,246,0.08);border-radius:8px;color:#3B82F6;text-decoration:none;transition:all .2s;"
                  onmouseover="this.style.background='rgba(59,130,246,0.16)'"
                  onmouseout="this.style.background='rgba(59,130,246,0.08)'">
                  <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                  </svg>
                </a>
                <a href="{{ route('products.show', $s->slug) }}" target="_blank" title="Lihat"
                  style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;background:rgba(139,92,246,0.08);border-radius:8px;color:#8B5CF6;text-decoration:none;transition:all .2s;"
                  onmouseover="this.style.background='rgba(139,92,246,0.16)'"
                  onmouseout="this.style.background='rgba(139,92,246,0.08)'">
                  <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                  </svg>
                </a>
                <form method="POST" action="{{ route('admin.services.destroy', $s) }}"
                  onsubmit="return confirm('Hapus Produk ini? Tindakan tidak dapat dibatalkan.')">
                  @csrf @method('DELETE')
                  <button type="submit" title="Hapus"
                    style="display:flex;align-items:center;justify-content:center;width:34px;height:34px;background:rgba(15, 23, 42,0.08);border-radius:8px;color:#334155;border:none;cursor:pointer;transition:all .2s;"
                    onmouseover="this.style.background='rgba(15, 23, 42,0.16)'"
                    onmouseout="this.style.background='rgba(15, 23, 42,0.08)'">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <polyline points="3 6 5 6 21 6" />
                      <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2" />
                    </svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
        @if($services->count() === 0)
          <tr>
            <td colspan="7" style="padding:4rem;text-align:center;">
              <div
                style="width:56px;height:56px;background:#F1F5F9;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                <svg width="24" height="24" fill="none" stroke="#94A3B8" stroke-width="1.5" viewBox="0 0 24 24">
                  <path
                    d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" />
                </svg>
              </div>
              <div style="font-size:.9rem;font-weight:700;color:#334155;">Belum ada Produk</div>
              <div style="font-size:.8rem;color:#94A3B8;margin-top:.25rem;">Klik tombol "Tambah Produk" untuk mulai.</div>
            </td>
          </tr>
        @endif
      </tbody>
    </table>
  </div>

  {{-- CSV IMPORT MODAL --}}
  <div id="importModal"
    style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.6);z-index:9999;align-items:center;justify-content:center;backdrop-filter:blur(4px);">
    <div
      style="background:#fff;width:100%;max-width:500px;border-radius:24px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);overflow:hidden;animation:modalIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);">
      <div
        style="padding:1.5rem 2rem;border-bottom:1px solid #F1F5F9;display:flex;justify-content:space-between;align-items:center;">
        <h3 style="margin:0;font-size:1.1rem;font-weight:800;color:#0F172A;">Import Produk via CSV</h3>
        <button onclick="document.getElementById('importModal').style.display='none'"
          style="background:none;border:none;color:#94A3B8;cursor:pointer;padding:4px;"
          onmouseover="this.style.color='#334155'" onmouseout="this.style.color='#94A3B8'">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div style="padding:2rem;">
        <div
          style="background:#F8FAFC;border:1px dashed #CBD5E1;border-radius:12px;padding:1.25rem;text-align:center;margin-bottom:1.5rem;">
          <p style="margin:0 0 .625rem;font-size:.875rem;color:#475569;">Gunakan template CSV agar struktur kolom dan format kategori sesuai.
          </p>
          <a href="{{ route('admin.services.template') }}"
            style="display:inline-flex;align-items:center;gap:.375rem;font-size:.8rem;font-weight:700;color:#3B82F6;text-decoration:none;padding:.5rem 1rem;background:#EFF6FF;border-radius:8px;border:1px solid rgba(59,130,246,0.2);">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            Unduh Template CSV Terbaru</a>
          <div style="font-size:.72rem;color:#64748B;line-height:1.4;margin-top:.75rem;text-align:left;background:#fff;padding:.625rem .75rem;border-radius:8px;border:1px solid #E2E8F0;">
            <strong style="color:#1E293B;">Kolom CSV:</strong> <code>name</code>, <code>category</code>, <code>price</code>, <code>short_desc</code>, <code>description</code>, <code>rating</code>, <code>sold_count</code>, <code>shopee_link</code>, <code>tokopedia_link</code>, <code>specs</code>, <code>faqs</code>.<br>
            <span style="color:#10B981;font-weight:600;">âœ“</span> Kolom <code>category</code> otomatis mencocokkan atau membuat kategori baru di database.
          </div>
        </div>

        <form action="{{ route('admin.services.import') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div style="margin-bottom:1.5rem;">
            <label style="display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.5rem;">File
              CSV</label>
            <input type="file" name="csv_file" accept=".csv, .txt" required
              style="width:100%;padding:.75rem;border:1px solid #E2E8F0;border-radius:12px;font-size:.875rem;background:#F8FAFC;">
          </div>

          <div style="display:flex;gap:.75rem;justify-content:flex-end;">
            <button type="button" onclick="document.getElementById('importModal').style.display='none'"
              style="padding:.75rem 1.25rem;border:none;background:#F1F5F9;color:#64748B;font-weight:600;border-radius:10px;cursor:pointer;">Batal</button>
            <button type="submit"
              style="padding:.75rem 1.25rem;border:none;background:#3B82F6;color:#fff;font-weight:700;border-radius:10px;cursor:pointer;box-shadow:0 4px 12px rgba(59,130,246,0.3);">Upload
              & Import</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <style>
    .adm-prod-toolbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      flex-wrap: wrap;
      margin-bottom: 1.25rem;
    }

    .adm-prod-search {
      position: relative;
      flex: 1;
      min-width: 240px;
      max-width: 400px;
      display: flex;
      align-items: center;
    }

    .adm-prod-search svg {
      position: absolute;
      left: .9rem;
      pointer-events: none;
    }

    .adm-prod-search input {
      width: 100%;
      height: 40px;
      padding: 0 1rem 0 2.45rem;
      border-radius: 12px;
      border: 1px solid #E2E8F0;
      background: #FFFFFF;
      font-size: .82rem;
      color: #0F172A;
      outline: none;
      transition: all .2s ease;
    }

    .adm-prod-search input:focus {
      border-color: #0084FF;
      box-shadow: 0 0 0 3px rgba(0, 132, 255, 0.12);
    }

    .adm-prod-view-right {
      display: flex;
      align-items: center;
      gap: .85rem;
      flex-wrap: wrap;
    }

    .adm-view-toggle {
      display: inline-flex;
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 12px;
      padding: 3px;
      gap: 3px;
    }

    .adm-view-btn {
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      padding: .42rem .8rem;
      border: none;
      border-radius: 9px;
      background: transparent;
      color: #64748B;
      font-size: .78rem;
      font-weight: 600;
      cursor: pointer;
      transition: all .2s ease;
    }

    .adm-view-btn:hover {
      color: #0F172A;
      background: #F8FAFC;
    }

    .adm-view-btn.is-active {
      background: #0084FF;
      color: #FFFFFF;
      box-shadow: 0 2px 8px rgba(0, 132, 255, 0.25);
    }

    /* Grid View: 5 Cards per row (Seragam dengan /product) */
    .adm-sv-grid {
      display: grid;
      grid-template-columns: repeat(5, minmax(0, 1fr));
      gap: 1rem;
    }

    .adm-sv-card {
      display: flex;
      flex-direction: column;
      background: #FFFFFF;
      border: 1px solid #F1F5F9;
      border-radius: 14px;
      padding: .75rem;
      transition: all .24s ease;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .adm-sv-card:hover {
      transform: translateY(-3px);
      border-color: #BFDBFE;
      box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
    }

    .adm-sv-thumb {
      position: relative;
      width: 100%;
      aspect-ratio: 1 / 1;
      background: #F8FAFC;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: .85rem;
      margin-bottom: .75rem;
      overflow: hidden;
      text-decoration: none;
    }

    .adm-sv-thumb img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
      transition: transform .3s ease;
    }

    .adm-sv-card:hover .adm-sv-thumb img {
      transform: scale(1.04);
    }

    .adm-sv-order {
      position: absolute;
      top: 7px;
      left: 7px;
      font-size: .68rem;
      font-weight: 700;
      color: #64748B;
      background: rgba(255, 255, 255, 0.92);
      border: 1px solid #E2E8F0;
      padding: .15rem .45rem;
      border-radius: 6px;
      z-index: 2;
    }

    .adm-sv-status {
      position: absolute;
      top: 7px;
      right: 7px;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-size: .66rem;
      font-weight: 700;
      padding: .18rem .5rem;
      border-radius: 100px;
      z-index: 2;
    }

    .adm-sv-status.is-active {
      background: rgba(236, 253, 245, 0.95);
      color: #059669;
      border: 1px solid rgba(16, 185, 129, 0.25);
    }

    .adm-sv-status.is-inactive {
      background: rgba(241, 245, 249, 0.95);
      color: #475569;
      border: 1px solid #E2E8F0;
    }

    .adm-sv-status-dot {
      width: 5px;
      height: 5px;
      border-radius: 50%;
      background: currentColor;
    }

    .adm-sv-body {
      display: flex;
      flex-direction: column;
      flex: 1;
      padding: 0 .15rem .1rem;
    }

    .adm-sv-title {
      font-size: .82rem;
      font-weight: 600;
      line-height: 1.4;
      color: #0F172A;
      margin: 0 0 .35rem;
      text-decoration: none;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      min-height: 2.3rem;
    }

    .adm-sv-title:hover {
      color: #0084FF;
    }

    .adm-sv-slug {
      font-size: .7rem;
      color: #64748B;
      background: #F8FAFC;
      border: 1px solid #F1F5F9;
      border-radius: 6px;
      padding: .2rem .45rem;
      font-family: 'Courier New', monospace;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      margin-bottom: .65rem;
    }

    .adm-sv-actions {
      margin-top: auto;
      padding-top: .55rem;
      border-top: 1px solid #F1F5F9;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .4rem;
    }

    .adm-sv-detail-btn {
      font-size: .73rem;
      font-weight: 700;
      color: #0084FF;
      text-decoration: none;
      transition: transform .2s ease;
    }

    .adm-sv-card:hover .adm-sv-detail-btn {
      transform: translateX(2px);
    }

    .adm-sv-btn-group {
      display: inline-flex;
      align-items: center;
      gap: .3rem;
    }

    .adm-sv-icon-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 28px;
      height: 28px;
      border-radius: 7px;
      border: none;
      cursor: pointer;
      text-decoration: none;
      transition: all .18s ease;
    }

    .adm-sv-icon-btn.is-edit {
      background: rgba(59, 130, 246, 0.08);
      color: #2563EB;
    }

    .adm-sv-icon-btn.is-edit:hover {
      background: rgba(59, 130, 246, 0.16);
    }

    .adm-sv-icon-btn.is-del {
      background: rgba(15, 23, 42, 0.06);
      color: #475569;
    }

    .adm-sv-icon-btn.is-del:hover {
      background: rgba(239, 68, 68, 0.12);
      color: #DC2626;
    }

    @media (max-width: 1279px) {
      .adm-sv-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
      }
    }

    @media (max-width: 1023px) {
      .adm-sv-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
      }
    }

    @media (max-width: 640px) {
      .adm-sv-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .75rem;
      }
    }

    @keyframes modalIn {
      from {
        opacity: 0;
        transform: translateY(20px) scale(0.95);
      }

      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
  </style>

  <script>
    function setAdminProductView(mode) {
      var grid = document.getElementById('admProductsGrid');
      var list = document.getElementById('admProductsList');
      var btnGrid = document.getElementById('btnViewGrid');
      var btnList = document.getElementById('btnViewList');

      if (!grid || !list) return;

      if (mode === 'list') {
        grid.style.display = 'none';
        list.style.display = 'block';
        btnGrid.classList.remove('is-active');
        btnList.classList.add('is-active');
      } else {
        grid.style.display = 'grid';
        list.style.display = 'none';
        btnList.classList.remove('is-active');
        btnGrid.classList.add('is-active');
      }

      try {
        localStorage.setItem('pje_admin_products_view', mode);
      } catch (e) {}
    }

    document.addEventListener('DOMContentLoaded', function () {
      var saved = 'grid';
      try {
        saved = localStorage.getItem('pje_admin_products_view') || 'grid';
      } catch (e) {}
      setAdminProductView(saved);

      var searchInput = document.getElementById('admProdSearch');
      var countEl = document.getElementById('admProdVisibleCount');

      if (searchInput) {
        searchInput.addEventListener('input', function () {
          var q = (this.value || '').trim().toLowerCase();
          var gridCards = document.querySelectorAll('#admProductsGrid .adm-prod-item');
          var listRows = document.querySelectorAll('#admProductsList .adm-prod-item');
          var visibleCount = 0;

          gridCards.forEach(function (el) {
            var hay = el.getAttribute('data-search') || '';
            var match = !q || hay.indexOf(q) !== -1;
            el.style.display = match ? '' : 'none';
            if (match) visibleCount++;
          });

          listRows.forEach(function (el) {
            var hay = el.getAttribute('data-search') || '';
            var match = !q || hay.indexOf(q) !== -1;
            el.style.display = match ? '' : 'none';
          });

          if (countEl) {
            countEl.innerHTML = 'Menampilkan <strong>' + visibleCount + '</strong> produk';
          }
        });
      }
    });
  </script>
@endsection
