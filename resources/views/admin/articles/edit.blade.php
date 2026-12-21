@extends('layouts.admin')
@section('title', isset($article) ? 'Edit Artikel' : 'Tulis Artikel')
@section('page-title', isset($article) ? 'Edit Artikel' : 'Tulis Artikel Baru')
@section('content')
    @php $a = $article ?? null; @endphp

    <style>
        /* Premium Form Styles */
        .premium-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            border: 1px solid #E2E8F0;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.5rem;
        }

        .premium-card-header {
            font-size: 0.85rem;
            font-weight: 700;
            color: #1E293B;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin: 0 0 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #F1F5F9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.5rem;
        }

        .form-label span.req {
            color: #334155;
        }

        .form-label span.hint {
            font-weight: 400;
            color: #94A3B8;
            font-size: 0.75rem;
            margin-left: 0.25rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            border: 1.5px solid #E2E8F0;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
            color: #1E293B;
            background: #F8FAFC;
            transition: all 0.2s;
            outline: none;
            font-family: inherit;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: #3B82F6;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 80px;
        }

        .char-count {
            font-size: 0.75rem;
            color: #94A3B8;
            margin-top: 0.35rem;
            text-align: right;
        }

        /* 2027 Floating Pill Editor Toolbar */
        .editor-shell {
            background: #FFFFFF;
            border: 1.5px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            margin-bottom: 1.5rem;
        }

        .editor-shell-header {
            padding: 1rem 1.35rem 0.65rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .editor-toolbar {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07);
            padding: 0.32rem 0.45rem;
            margin: 0 0.85rem 0.5rem;
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 0.08rem;
            overflow-x: auto;
            scrollbar-width: none;
            position: sticky;
            top: 76px;
            z-index: 28;
        }

        .editor-toolbar::-webkit-scrollbar {
            display: none;
        }

        .editor-heading-select {
            appearance: none;
            -webkit-appearance: none;
            background: transparent url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' fill='none' stroke='%2364748B' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpath d='M7 15l5 5 5-5M7 9l5-5 5 5'/%3E%3C/svg%3E") no-repeat right 0.35rem center;
            border: none;
            border-radius: 8px;
            padding: 0.32rem 1.2rem 0.32rem 0.45rem;
            font-size: 0.76rem;
            font-weight: 700;
            color: #1E293B;
            cursor: pointer;
            outline: none;
            flex-shrink: 0;
            transition: background 0.15s ease;
        }

        .editor-heading-select:hover,
        .editor-heading-select:focus {
            background-color: #F1F5F9;
        }

        .editor-btn {
            height: 28px;
            min-width: 26px;
            padding: 0 0.32rem;
            background: transparent;
            border: none;
            color: #334155;
            border-radius: 7px;
            cursor: pointer;
            font-size: 0.78rem;
            font-weight: 600;
            flex-shrink: 0;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
            position: relative;
        }

        .editor-btn:hover {
            background: #F1F5F9;
            color: #0F172A;
        }

        .editor-btn.active {
            background: #EFF6FF;
            color: #0084FF;
        }

        .editor-divider {
            width: 1px;
            height: 16px;
            background: #E2E8F0;
            margin: 0 0.14rem;
            flex-shrink: 0;
        }

        .editor-dark-capsule {
            display: inline-flex;
            align-items: center;
            gap: 0.1rem;
            background: #18181B;
            border-radius: 10px;
            padding: 2px 3px;
            margin-left: auto;
            flex-shrink: 0;
            position: relative;
        }

        .editor-dark-btn {
            height: 26px;
            width: 28px;
            border: none;
            background: transparent;
            color: #FFFFFF;
            border-radius: 7px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.15s ease;
        }

        .editor-dark-btn:hover {
            background: rgba(255, 255, 255, 0.16);
        }

        .editor-sparkles-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 245px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.14);
            padding: 0.45rem;
            z-index: 60;
        }

        .editor-sparkles-menu.is-open {
            display: block;
        }

        .editor-sparkles-item {
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            border-radius: 9px;
            padding: 0.5rem 0.65rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: #1E293B;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .editor-sparkles-item:hover {
            background: #EFF6FF;
            color: #0084FF;
        }

        .editor-sparkles-item small {
            font-size: 0.68rem;
            font-weight: 500;
            color: #64748B;
        }

        .editor-area {
            border: none;
            border-top: 1px solid #F1F5F9;
            border-radius: 0 0 16px 16px;
            min-height: 460px;
            padding: 1.5rem 1.75rem;
            font-size: 1rem;
            line-height: 1.8;
            color: #1E293B;
            background: #fff;
            outline: none;
        }

        .editor-seo-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.6rem;
            padding: 0.6rem 1.35rem;
            background: #F8FAFC;
            border-top: 1px solid #F1F5F9;
            border-radius: 0 0 16px 16px;
            font-size: 0.73rem;
            color: #64748B;
            font-weight: 600;
        }

        .editor-area:focus {
            border-color: #3B82F6;
        }

        /* Switch / Checkbox */
        .switch-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
        }

        .switch-input {
            width: 20px;
            height: 20px;
            accent-color: #3B82F6;
            cursor: pointer;
        }

        .switch-text {
            font-size: 0.9rem;
            font-weight: 600;
            color: #334155;
        }

        /* Buttons */
        .btn-primary-new {
            background: #3B82F6;
            color: #fff;
            border: none;
            padding: 0.875rem 1.5rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);
            width: 100%;
        }

        .btn-primary-new:hover {
            background: #2563EB;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }

        .btn-outline-new {
            background: #fff;
            color: #64748B;
            border: 1.5px solid #E2E8F0;
            padding: 0.875rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s;
            width: 100%;
            text-decoration: none;
        }

        .btn-outline-new:hover {
            background: #F8FAFC;
            color: #1E293B;
            border-color: #CBD5E1;
        }

        .img-preview {
            width: 100%;
            aspect-ratio: 16/9;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 0.75rem;
            border: 1px solid #E2E8F0;
        }

        /* Featured Image Dropzone */
        .featured-dropzone {
            border: 2px dashed #CBD5E1;
            border-radius: 12px;
            padding: 1.25rem 1rem;
            text-align: center;
            background: #F8FAFC;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .featured-dropzone:hover,
        .featured-dropzone.is-dragover {
            border-color: #0084FF;
            background: #EFF6FF;
        }

        /* Editor Stage & Drag Drop Overlay */
        .editor-stage {
            position: relative;
        }

        .editor-drop-overlay {
            position: absolute;
            inset: 0;
            background: rgba(239, 246, 255, 0.92);
            border: 2px dashed #0084FF;
            border-radius: 0 0 12px 12px;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 0.5rem;
            z-index: 30;
            pointer-events: none;
            color: #0084FF;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .editor-stage.is-dragover .editor-drop-overlay {
            display: flex;
        }

        .editor-area img {
            cursor: pointer;
            transition: box-shadow 0.15s ease;
        }

        .editor-area img:hover {
            box-shadow: 0 0 0 2px rgba(0, 132, 255, 0.35);
        }

        /* Interactive Image Resizer Overlay (kept outside #editor) */
        .img-resizer-box {
            position: absolute;
            border: 2px solid #0084FF;
            pointer-events: none;
            z-index: 25;
            display: none;
            box-sizing: border-box;
        }

        .img-resize-handle {
            position: absolute;
            width: 11px;
            height: 11px;
            background: #FFFFFF;
            border: 2px solid #0084FF;
            border-radius: 3px;
            pointer-events: auto;
        }

        .img-resize-handle.nw { top: -6px; left: -6px; cursor: nwse-resize; }
        .img-resize-handle.ne { top: -6px; right: -6px; cursor: nesw-resize; }
        .img-resize-handle.sw { bottom: -6px; left: -6px; cursor: nesw-resize; }
        .img-resize-handle.se { bottom: -6px; right: -6px; cursor: nwse-resize; }

        .img-size-badge {
            position: absolute;
            bottom: 8px;
            right: 8px;
            background: rgba(15, 23, 42, 0.82);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 6px;
        }

        .img-float-toolbar {
            position: absolute;
            z-index: 40;
            display: none;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.35rem;
            background: #0F172A;
            color: #fff;
            padding: 0.45rem 0.6rem;
            border-radius: 10px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.28);
            font-size: 0.74rem;
            max-width: min(94%, 560px);
        }

        .img-tb-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #F8FAFC;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-size: 0.72rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .img-tb-btn:hover,
        .img-tb-btn.is-active {
            background: #0084FF;
            border-color: #0084FF;
            color: #fff;
        }

        .img-tb-btn.is-danger:hover {
            background: #EF4444;
            border-color: #EF4444;
        }

        .img-tb-alt {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 6px;
            padding: 0.25rem 0.5rem;
            font-size: 0.72rem;
            width: 145px;
            outline: none;
        }

        .img-tb-alt::placeholder {
            color: #94A3B8;
        }

        .img-tb-alt:focus {
            border-color: #38BDF8;
            background: rgba(255, 255, 255, 0.18);
        }

        .hotlink-btn {
            font-size: 0.76rem;
            gap: 0.35rem;
        }

        .hotlink-btn.has-hotlinks {
            background: #FEF3C7;
            border-color: #F59E0B;
            color: #B45309;
        }

        .hotlink-btn.is-clean {
            background: #ECFDF5;
            border-color: #A7F3D0;
            color: #047857;
        }
    </style>

    <div style="max-width:1080px; margin:0 auto;">
        {{-- PAGE HEADER --}}
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;">
            <div>
                <h1 style="font-size:1.5rem;font-weight:800;color:#1E293B;margin:0 0 .25rem;letter-spacing:-.02em;">
                    {{ isset($article) ? 'Edit Artikel' : 'Tulis Artikel Baru' }}
                </h1>
                <p style="font-size:.875rem;color:#94A3B8;margin:0;">Lengkapi form di bawah ini untuk mempublikasikan konten
                    baru.</p>
            </div>
            <a href="{{ route('admin.articles.index') }}" class="btn-outline-new" style="width:auto;padding:.5rem 1rem;">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        <form method="POST" action="{{ $a ? route('admin.articles.update', $a) : route('admin.articles.store') }}"
            enctype="multipart/form-data" id="article-form">
            @csrf @if($a) @method('PUT') @endif
            <div style="display:grid;grid-template-columns:minmax(0, 1fr) 340px;gap:1.5rem;">

                {{-- LEFT COLUMN --}}
                <div>
                    {{-- Konten Utama --}}
                    <div class="premium-card">
                        <h3 class="premium-card-header">Konten Utama</h3>

                        <div class="form-group">
                            <label class="form-label">Judul Artikel <span class="req">*</span></label>
                            <input type="text" name="title" id="art-title" value="{{ old('title', $a?->title) }}"
                                class="form-input" required oninput="autoSlug()" placeholder="Edit Judul Artikel Disini...">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Slug (URL) <span class="hint">Otomatis dari judul jika
                                    dikosongkan.</span></label>
                            <div
                                style="display:flex;align-items:center;background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:10px;padding:0 1rem;overflow:hidden;focus-within:border-color:#3B82F6;">
                                <span style="font-size:.85rem;color:#94A3B8;white-space:nowrap;">/articles/</span>
                                <input type="text" name="slug" id="art-slug" value="{{ old('slug', $a?->slug) }}"
                                    style="border:none;background:transparent;padding:0.75rem 0;width:100%;font-size:.9rem;color:#1E293B;outline:none;"
                                    pattern="[a-z0-9\-]*" placeholder="auto-dari-judul">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Deskripsi Singkat / Excerpt <span class="hint">(max 160
                                    karakter — tampil di kartu &amp; bawah judul)</span></label>
                            <textarea name="excerpt" class="form-textarea" rows="2" maxlength="500"
                                oninput="document.getElementById('exc-cnt').textContent=this.value.length"
                                placeholder="Tuliskan deskripsi singkat artikel di sini...">{{ old('excerpt', $a?->excerpt) }}</textarea>
                            <div class="char-count"><span
                                    id="exc-cnt">{{ strlen(old('excerpt', $a?->excerpt ?? '')) }}</span>/500</div>
                        </div>

                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">Ringkasan Utama (TL;DR / Poin Inti) <span class="hint">(opsional — tampil di kotak biru Ringkasan Utama)</span></label>
                            <textarea name="key_summary" class="form-textarea" rows="3" maxlength="1500"
                                oninput="document.getElementById('sum-cnt').textContent=this.value.length"
                                placeholder="Tuliskan poin ringkasan utama / kesimpulan cepat untuk pembaca...">{{ old('key_summary', $a?->key_summary ?? '') }}</textarea>
                            <div class="char-count"><span
                                    id="sum-cnt">{{ strlen(old('key_summary', $a?->key_summary ?? '')) }}</span>/1500</div>
                        </div>
                    </div>

                    {{-- Editor Konten (2027 Floating Pill Style + SEO/AEO/GEO) --}}
                    <div class="editor-shell">
                        <div class="editor-shell-header">
                            <h3 style="margin:0;font-size:0.85rem;font-weight:700;color:#1E293B;text-transform:uppercase;letter-spacing:0.05em;">
                                Isi Artikel <span class="req" style="margin-left:3px;">*</span>
                            </h3>
                            <div style="display:flex;align-items:center;gap:0.45rem;">
                                <button type="button" class="editor-btn hotlink-btn is-clean" id="hotlink-clean-btn"
                                    onclick="cleanEditorHotlinks()" style="height:28px;padding:0 0.65rem;border:1px solid #A7F3D0;border-radius:999px;"
                                    title="Unduh & konversi gambar eksternal/base64 menjadi WebP lokal">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                    </svg>
                                    <span id="hotlink-btn-label">Hotlink Bersih</span>
                                </button>
                                <button type="button" class="editor-btn" id="html-btn" onclick="toggleHtml()"
                                    style="height:28px;padding:0 0.65rem;border:1px solid #E2E8F0;border-radius:999px;font-size:0.72rem;color:#64748B;">HTML</button>
                            </div>
                        </div>

                        <div class="editor-toolbar" id="toolbar">
                            {{-- Dropdown Format Heading (H2, H3, H4, P) --}}
                            <select id="heading-select" class="editor-heading-select" onchange="fmtBlock(this.value)" title="Format Teks / Heading">
                                <option value="p">Paragraf</option>
                                <option value="h2">H2</option>
                                <option value="h3">H3</option>
                                <option value="h4">H4</option>
                                <option value="blockquote">Kutipan</option>
                            </select>

                            <div class="editor-divider"></div>

                            {{-- Warna Teks & Stabilo --}}
                            <label class="editor-btn" title="Warna Teks" style="position:relative;overflow:hidden;">
                                <span style="font-weight:700;font-size:0.85rem;border-bottom:2.5px solid #0084FF;line-height:1.05;">A</span>
                                <input type="color" value="#1E293B" onchange="fmtVal('foreColor', this.value)"
                                    style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;">
                            </label>
                            <button type="button" class="editor-btn" onclick="toggleHighlight()" title="Stabilo / Highlight">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path d="M9 11l-6 6v3h9l3-3"/><path d="M22 12l-4.6 4.6a2 2 0 01-2.8 0l-5.2-5.2a2 2 0 010-2.8L14 4"/>
                                </svg>
                            </button>

                            <button type="button" class="editor-btn" onclick="fmt('bold')" title="Tebal (Ctrl+B)" style="font-weight:800;">B</button>
                            <button type="button" class="editor-btn" onclick="fmt('italic')" title="Miring (Ctrl+I)" style="font-style:italic;font-family:Georgia,serif;">I</button>
                            <button type="button" class="editor-btn" onclick="fmt('underline')" title="Garis Bawah (Ctrl+U)" style="text-decoration:underline;">U</button>
                            <button type="button" class="editor-btn" onclick="fmt('strikeThrough')" title="Coret" style="text-decoration:line-through;">S</button>

                            <div class="editor-divider"></div>

                            {{-- Perataan --}}
                            <button type="button" class="editor-btn" onclick="fmt('justifyLeft')" title="Rata Kiri">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="15" y2="12"/><line x1="3" y1="18" x2="18" y2="18"/>
                                </svg>
                            </button>
                            <button type="button" class="editor-btn" onclick="fmt('justifyCenter')" title="Rata Tengah">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="6" y1="12" x2="18" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/>
                                </svg>
                            </button>
                            <button type="button" class="editor-btn" onclick="fmt('justifyRight')" title="Rata Kanan">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="9" y1="12" x2="21" y2="12"/><line x1="6" y1="18" x2="21" y2="18"/>
                                </svg>
                            </button>

                            <div class="editor-divider"></div>

                            {{-- List & Link & Clear --}}
                            <button type="button" class="editor-btn" onclick="fmt('insertOrderedList')" title="Daftar Bernomor">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/>
                                    <path d="M4 6h1v4M4 10h2M6 18H4c0-1 2-2 2-3s-1-1.5-2-1"/>
                                </svg>
                            </button>
                            <button type="button" class="editor-btn" onclick="fmt('insertUnorderedList')" title="Daftar Poin">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <line x1="9" y1="6" x2="20" y2="6"/><line x1="9" y1="12" x2="20" y2="12"/><line x1="9" y1="18" x2="20" y2="18"/>
                                    <circle cx="4.5" cy="6" r="1" fill="currentColor"/><circle cx="4.5" cy="12" r="1" fill="currentColor"/><circle cx="4.5" cy="18" r="1" fill="currentColor"/>
                                </svg>
                            </button>
                            <button type="button" class="editor-btn" onclick="insertLink()" title="Sisipkan Tautan">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/>
                                    <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/>
                                </svg>
                            </button>
                            <button type="button" class="editor-btn" onclick="insertCode()" title="Inline Code" style="font-family:monospace;font-size:0.75rem;">&lt;/&gt;</button>
                            <button type="button" class="editor-btn" onclick="fmt('removeFormat')" title="Bersihkan Format Teks">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M17 10L7 20M7 10l10 10"/><path d="M4 4h16"/>
                                </svg>
                            </button>

                            {{-- Dark Pill Capsule (Image + SEO/AEO/GEO Sparkles) --}}
                            <div class="editor-dark-capsule">
                                <button type="button" class="editor-dark-btn" onclick="insertImage()" title="Sisipkan / Upload Gambar">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <polyline points="21 15 16 10 5 21"/>
                                    </svg>
                                </button>
                                <button type="button" class="editor-dark-btn" id="sparkles-btn" onclick="toggleSparklesMenu(event)" title="Blok SEO / AEO / GEO 2027">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"/>
                                        <path d="M5 3v4M3 5h4M19 17v4M17 19h4"/>
                                    </svg>
                                </button>

                                <div id="sparkles-menu" class="editor-sparkles-menu">
                                    <button type="button" class="editor-sparkles-item" onclick="insertAeoSummaryBox()">
                                        <span>Ringkasan Utama (AEO Box)</span>
                                        <small>Kotak jawaban cepat ramah AI Overviews</small>
                                    </button>
                                    <button type="button" class="editor-sparkles-item" onclick="insertSeoTable()">
                                        <span>Tabel Perbandingan (GEO)</span>
                                        <small>Struktur tabel spesifikasi / komparasi</small>
                                    </button>
                                    <button type="button" class="editor-sparkles-item" onclick="insertQuote()">
                                        <span>Kutipan / Catatan Teknis</span>
                                        <small>Blockquote sorotan ahli bengkel</small>
                                    </button>
                                    <button type="button" class="editor-sparkles-item" onclick="cleanEditorHotlinks()">
                                        <span>Bersihkan Gambar Hotlink</span>
                                        <small>Konversi semua URL luar ke WebP lokal</small>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="editor-stage" class="editor-stage">
                            <div class="editor-drop-overlay" id="editor-drop-overlay">
                                <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12"/>
                                </svg>
                                <span>Lepas gambar untuk mengunggah ke artikel</span>
                            </div>

                            {{-- Floating Image Toolbar (Outside #editor so HTML stays clean) --}}
                            <div id="img-float-toolbar" class="img-float-toolbar">
                                <button type="button" class="img-tb-btn" onclick="setSelectedImgWidth(25)">25%</button>
                                <button type="button" class="img-tb-btn" onclick="setSelectedImgWidth(50)">50%</button>
                                <button type="button" class="img-tb-btn" onclick="setSelectedImgWidth(75)">75%</button>
                                <button type="button" class="img-tb-btn" onclick="setSelectedImgWidth(100)">100%</button>
                                <span style="width:1px;height:14px;background:rgba(255,255,255,0.2);"></span>
                                <button type="button" class="img-tb-btn" onclick="setSelectedImgAlign('left')" title="Rata Kiri">Kiri</button>
                                <button type="button" class="img-tb-btn" onclick="setSelectedImgAlign('center')" title="Rata Tengah">Tengah</button>
                                <button type="button" class="img-tb-btn" onclick="setSelectedImgAlign('right')" title="Rata Kanan">Kanan</button>
                                <span style="width:1px;height:14px;background:rgba(255,255,255,0.2);"></span>
                                <button type="button" class="img-tb-btn" onclick="openCropModal()" title="Crop Gambar">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M6.13 1L6 16a2 2 0 002 2h15"/><path d="M1 6.13L16 6a2 2 0 012 2v15"/>
                                    </svg>
                                    Crop
                                </button>
                                <input type="text" id="img-tb-alt-input" class="img-tb-alt" placeholder="Alt text (opsional)..." oninput="updateSelectedImgAlt(this.value)">
                                <button type="button" class="img-tb-btn is-danger" onclick="removeSelectedImg()" title="Hapus Gambar">Hapus</button>
                            </div>

                            {{-- Selection Resize Box --}}
                            <div id="img-resizer-box" class="img-resizer-box">
                                <span class="img-resize-handle nw" data-dir="nw"></span>
                                <span class="img-resize-handle ne" data-dir="ne"></span>
                                <span class="img-resize-handle sw" data-dir="sw"></span>
                                <span class="img-resize-handle se" data-dir="se"></span>
                                <span id="img-size-badge" class="img-size-badge">100%</span>
                            </div>

                            <div id="editor" class="editor-area" contenteditable="true" oninput="syncContent()">
                                {!! old('content', $a?->content) !!}
                            </div>
                        </div>
                        <textarea id="html-editor" name="content"
                            style="display:none;width:100%;min-height:460px;padding:1.5rem;color:#1E293B;font-size:.85rem;line-height:1.6;font-family:'Fira Code',monospace;background:#F8FAFC;border:none;border-top:1px solid #F1F5F9;border-radius:0;outline:none;resize:vertical;">{{ old('content', $a?->content) }}</textarea>
                        <div class="editor-seo-bar" id="editor-seo-bar">
                            <span>Kata: <strong id="seo-word-count">0</strong> · Estimasi Baca: <strong id="seo-read-time">0 mnt</strong></span>
                            <span>Struktur: <strong id="seo-heading-count">H2: 0 · H3: 0</strong> · Alt Gambar: <strong id="seo-alt-count">0/0</strong></span>
                        </div>
                    </div>

                    {{-- FAQ Section --}}
                    <div class="premium-card">
                        <div class="premium-card-header" style="margin-bottom:1rem;border:none;padding:0;">
                            <h3 style="margin:0;font-size:0.85rem;color:inherit;">FAQ (Pertanyaan & Jawaban)</h3>
                            <button type="button" onclick="addFaq()" class="editor-btn"
                                style="color:#3B82F6;border-color:rgba(59,130,246,0.2);background:rgba(59,130,246,0.05);">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                Tambah FAQ
                            </button>
                        </div>
                        <p style="font-size:.8rem;color:#64748B;margin-bottom:1.25rem;line-height:1.5;">Tambahkan pertanyaan
                            yang sering diajukan untuk meningkatkan SEO (Otomatis generate Schema FAQPage).</p>

                        <div id="faq-list" style="display:flex;flex-direction:column;gap:1rem;">
                            @if($a && $a->faqs)
                                @foreach($a->faqs as $i => $faq)
                                    <div class="faq-item"
                                        style="background:#F8FAFC;border:1px solid #E2E8F0;padding:1.25rem;border-radius:12px;position:relative;">
                                        <button type="button" onclick="this.closest('.faq-item').remove()"
                                            style="position:absolute;top:1rem;right:1rem;background:none;border:none;color:#94A3B8;cursor:pointer;padding:0;">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <line x1="18" y1="6" x2="6" y2="18" />
                                                <line x1="6" y1="6" x2="18" y2="18" />
                                            </svg>
                                        </button>
                                        <input type="text" name="faqs[{{ $i }}][q]" value="{{ $faq['q'] }}" class="form-input"
                                            placeholder="Pertanyaan..."
                                            style="margin-bottom:.75rem;width:calc(100% - 2rem);background:#fff;">
                                        <textarea name="faqs[{{ $i }}][a]" class="form-textarea" rows="2" placeholder="Jawaban..."
                                            style="background:#fff;">{{ $faq['a'] }}</textarea>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    {{-- CTA Button --}}
                    <div class="premium-card">
                        <h3 class="premium-card-header">CTA Button di Artikel</h3>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem;">
                            <div>
                                <label class="form-label">Teks Tombol</label>
                                <input type="text" name="cta_text"
                                    value="{{ old('cta_text', $a?->cta_button['text'] ?? '') }}" class="form-input"
                                    placeholder="cth: Konsultasi Gratis">
                            </div>
                            <div>
                                <label class="form-label">Tipe</label>
                                <select name="cta_type" class="form-select">
                                    <option value="wa" {{ (old('cta_type', $a?->cta_button['type'] ?? 'wa')) === 'wa' ? 'selected' : '' }}>WhatsApp (Otomatis)</option>
                                    <option value="url" {{ (old('cta_type', $a?->cta_button['type'] ?? '')) === 'url' ? 'selected' : '' }}>URL Custom</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label class="form-label">URL <span class="hint">(jika tipe URL Custom)</span></label>
                            <input type="text" name="cta_url" value="{{ old('cta_url', $a?->cta_button['url'] ?? '') }}"
                                class="form-input" placeholder="https://...">
                        </div>
                    </div>

                    {{-- SEO Settings --}}
                    <div class="premium-card">
                        <h3 class="premium-card-header">SEO Settings</h3>
                        <div class="form-group">
                            <label class="form-label">Meta Title <span class="hint">(max 70)</span></label>
                            <input type="text" name="meta_title"
                                value="{{ old('meta_title', $a?->getRawOriginal('meta_title')) }}" class="form-input"
                                maxlength="70" oninput="document.getElementById('mt-cnt').textContent=this.value.length">
                            <div class="char-count"><span
                                    id="mt-cnt">{{ strlen(old('meta_title', $a?->getRawOriginal('meta_title') ?? '')) }}</span>/70
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Meta Description <span class="hint">(max 160)</span></label>
                            <textarea name="meta_desc" class="form-textarea" rows="2" maxlength="160"
                                oninput="document.getElementById('md-cnt').textContent=this.value.length">{{ old('meta_desc', $a?->getRawOriginal('meta_desc')) }}</textarea>
                            <div class="char-count"><span
                                    id="md-cnt">{{ strlen(old('meta_desc', $a?->getRawOriginal('meta_desc') ?? '')) }}</span>/160
                            </div>
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label class="form-label">Meta Keywords <span class="hint">(pisah dengan koma)</span></label>
                            <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $a?->meta_keywords) }}"
                                class="form-input" placeholder="keyword1, keyword2, keyword3, dan setereusnya..">
                        </div>
                    </div>

                </div>{{-- /LEFT COLUMN --}}

                {{-- RIGHT COLUMN --}}
                <div>

                    {{-- Publish Card --}}
                    <div class="premium-card">
                        <h3 class="premium-card-header">Status Publikasi</h3>

                        <div class="form-group">
                            <label class="switch-label">
                                <input type="hidden" name="is_published" value="0">
                                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $a?->is_published) ? 'checked' : '' }} class="switch-input">
                                <span class="switch-text">Publish Sekarang</span>
                            </label>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tanggal Publish</label>
                            <input type="datetime-local" name="published_at"
                                value="{{ old('published_at', $a?->published_at?->format('Y-m-d\TH:i')) }}"
                                class="form-input">
                        </div>
                        <div class="form-group">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.35rem;flex-wrap:wrap;gap:4px;">
                                <label class="form-label" style="margin:0;">Penulis</label>
                                <div style="display:flex;gap:6px;font-size:0.75rem;font-weight:700;">
                                    <button type="button" onclick="promptNewAuthor()" style="color:#3B82F6;background:none;border:none;cursor:pointer;padding:0;" title="Tambah Penulis Baru">+ Tambah</button>
                                    <span style="color:#CBD5E1;">|</span>
                                    <button type="button" onclick="editSelectedAuthor()" style="color:#F59E0B;background:none;border:none;cursor:pointer;padding:0;" title="Edit Penulis Terpilih">Edit</button>
                                    <span style="color:#CBD5E1;">|</span>
                                    <button type="button" onclick="deleteSelectedAuthor()" style="color:#0084ff;background:none;border:none;cursor:pointer;padding:0;" title="Hapus Penulis Terpilih">Hapus</button>
                                </div>
                            </div>
                            <select name="author" id="author-select" class="form-select">
                                @foreach($authors ?? ['Tim Redaksi', 'Admin Utama'] as $auth)
                                    <option value="{{ $auth }}" {{ old('author', $a?->author ?? 'Tim Redaksi') == $auth ? 'selected' : '' }}>
                                        {{ $auth }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.35rem;flex-wrap:wrap;gap:4px;">
                                <label class="form-label" style="margin:0;">Kategori</label>
                                <div style="display:flex;gap:6px;font-size:0.75rem;font-weight:700;">
                                    <button type="button" onclick="promptNewCategory()" style="color:#3B82F6;background:none;border:none;cursor:pointer;padding:0;" title="Tambah Kategori Baru">+ Tambah</button>
                                    <span style="color:#CBD5E1;">|</span>
                                    <button type="button" onclick="editSelectedCategory()" style="color:#F59E0B;background:none;border:none;cursor:pointer;padding:0;" title="Edit Kategori Terpilih">Edit</button>
                                    <span style="color:#CBD5E1;">|</span>
                                    <button type="button" onclick="deleteSelectedCategory()" style="color:#0084ff;background:none;border:none;cursor:pointer;padding:0;" title="Hapus Kategori Terpilih">Hapus</button>
                                </div>
                            </div>
                            <select name="category" id="category-select" class="form-select">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories ?? ['Tips & Panduan', 'Berita & Edukasi', 'Layanan & Solusi'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $a?->category) == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group" style="margin:0;">
                            <label class="form-label">Tags <span class="hint">(pisah dengan koma)</span></label>
                            <input type="text" name="tags"
                                value="{{ old('tags', $a && $a->tags ? implode(', ', $a->tags) : '') }}" class="form-input"
                                placeholder="crane, hoist, instalasi">
                        </div>
                    </div>

                    {{-- Featured Image --}}
                    <div class="premium-card">
                        <h3 class="premium-card-header">Gambar Utama <span class="hint"
                                style="text-transform:none;font-weight:400;margin-left:auto;">16:9 disarankan</span></h3>
                        @if($a?->image)
                            <img src="{{ asset('storage/' . $a->image) }}" id="img-prev" class="img-preview">
                        @else
                            <img id="img-prev" class="img-preview" style="display:none;">
                        @endif
                        <div id="featured-dropzone" class="featured-dropzone" onclick="document.getElementById('featured-image-input').click()">
                            <input type="file" name="image" id="featured-image-input" accept="image/*" style="display:none;" onchange="handleFeaturedFileSelect(this.files)">
                            <svg width="24" height="24" fill="none" stroke="#0084FF" stroke-width="2" viewBox="0 0 24 24" style="margin:0 auto 0.4rem;display:block;">
                                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12"/>
                            </svg>
                            <div style="font-size:0.8rem;font-weight:700;color:#1E293B;">Seret &amp; lepas gambar di sini</div>
                            <div id="featured-file-label" style="font-size:0.72rem;color:#64748B;margin-top:0.2rem;">atau klik untuk memilih file (PNG, JPG, WebP)</div>
                        </div>
                        <p style="font-size:.75rem;color:#94A3B8;margin:.75rem 0 0;line-height:1.5;">Otomatis diubah menjadi
                            WebP dan dijadikan OpenGraph (OG) image secara otomatis.</p>
                    </div>

                    {{-- Options --}}
                    <div class="premium-card">
                        <h3 class="premium-card-header">Opsi Lainnya</h3>
                        <label class="switch-label">
                            <input type="hidden" name="show_toc" value="0">
                            <input type="checkbox" name="show_toc" value="1" {{ old('show_toc', $a ? $a->show_toc : 1) ? 'checked' : '' }} class="switch-input">
                            <span class="switch-text" style="font-size:.85rem;">Tampilkan Table of Contents (Daftar Isi
                                otomatis dari H2/H3)</span>
                        </label>
                    </div>

                    {{-- Action Buttons --}}
                    <div style="display:flex;flex-direction:column;gap:0.75rem;position:sticky;top:6rem;">
                        <button type="submit" class="btn-primary-new">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
                                <polyline points="17 21 17 13 7 13 7 21" />
                            </svg>
                            {{ $a ? 'Simpan Perubahan' : 'Publish Artikel' }}
                        </button>
                        <a href="{{ route('admin.articles.index') }}" class="btn-outline-new">Batalkan</a>
                    </div>

                </div>{{-- /RIGHT COLUMN --}}

            </div>
        </form>
    </div>

    {{-- INTERACTIVE CROP MODAL --}}
    <div id="img-crop-modal"
        style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.72);z-index:9999;align-items:center;justify-content:center;padding:1.25rem;backdrop-filter:blur(4px);">
        <div
            style="background:#fff;border-radius:20px;width:100%;max-width:740px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.35);overflow:hidden;display:flex;flex-direction:column;max-height:92vh;">
            <div
                style="padding:1rem 1.35rem;border-bottom:1px solid #F1F5F9;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;">
                <div>
                    <h3 style="margin:0;font-size:1rem;font-weight:800;color:#0F172A;">Crop Gambar Artikel</h3>
                    <p style="margin:2px 0 0;font-size:0.74rem;color:#64748B;">Seret kotak seleksi atau pojoknya untuk memotong area gambar.</p>
                </div>
                <button type="button" onclick="closeCropModal()"
                    style="background:none;border:none;color:#94A3B8;cursor:pointer;padding:4px;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div style="padding:0.75rem 1.35rem;background:#F8FAFC;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
                <span style="font-size:0.74rem;font-weight:700;color:#475569;margin-right:0.25rem;">Rasio:</span>
                <button type="button" class="editor-btn crop-ratio-btn active" onclick="setCropRatio(0, this)">Bebas</button>
                <button type="button" class="editor-btn crop-ratio-btn" onclick="setCropRatio(16/9, this)">16:9</button>
                <button type="button" class="editor-btn crop-ratio-btn" onclick="setCropRatio(4/3, this)">4:3</button>
                <button type="button" class="editor-btn crop-ratio-btn" onclick="setCropRatio(1, this)">1:1</button>
            </div>

            <div style="padding:1rem;background:#0F172A;display:flex;align-items:center;justify-content:center;overflow:auto;flex:1;min-height:280px;">
                <canvas id="crop-canvas" style="max-width:100%;max-height:56vh;cursor:crosshair;border-radius:6px;"></canvas>
            </div>

            <div style="padding:1rem 1.35rem;border-top:1px solid #F1F5F9;display:flex;justify-content:flex-end;gap:0.65rem;">
                <button type="button" onclick="closeCropModal()"
                    style="padding:0.6rem 1.15rem;border:1px solid #E2E8F0;background:#fff;color:#475569;font-weight:600;border-radius:10px;cursor:pointer;font-size:0.84rem;">Batal</button>
                <button type="button" id="apply-crop-btn" onclick="applyCropAndUpload()"
                    style="padding:0.6rem 1.25rem;border:none;background:#0084FF;color:#fff;font-weight:700;border-radius:10px;cursor:pointer;font-size:0.84rem;box-shadow:0 4px 12px rgba(0,132,255,0.28);">Terapkan Crop</button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let htmlMode = false;
            const editor = document.getElementById('editor');
            const htmlEd = document.getElementById('html-editor');

            function fmt(cmd) { document.execCommand(cmd, false, null); editor.focus(); syncContent(); }
            function fmtVal(cmd, val) { document.execCommand(cmd, false, val); editor.focus(); syncContent(); }
            function fmtBlock(tag) { document.execCommand('formatBlock', false, tag); editor.focus(); syncContent(); }
            function toggleHighlight() {
                const cur = document.queryCommandValue('hiliteColor');
                const next = (cur && cur !== 'transparent' && cur !== 'rgba(0, 0, 0, 0)') ? 'transparent' : '#FEF08A';
                document.execCommand('hiliteColor', false, next);
                editor.focus();
                syncContent();
            }
            function toggleSparklesMenu(e) {
                if (e) e.stopPropagation();
                const menu = document.getElementById('sparkles-menu');
                if (menu) menu.classList.toggle('is-open');
            }
            function insertAeoSummaryBox() {
                document.getElementById('sparkles-menu')?.classList.remove('is-open');
                editor.focus();
                document.execCommand('insertHTML', false, `<div style="background:#EFF6FF;border-left:4px solid #0084FF;padding:1rem 1.25rem;border-radius:10px;margin:1.25rem 0;"><strong>Ringkasan Utama:</strong> Tuliskan jawaban singkat, padat, dan langsung menjawab pertanyaan pembaca di sini.</div><p><br></p>`);
                syncContent();
            }
            function insertSeoTable() {
                document.getElementById('sparkles-menu')?.classList.remove('is-open');
                editor.focus();
                document.execCommand('insertHTML', false, `<table style="width:100%;border-collapse:collapse;margin:1.25rem 0;font-size:0.9rem;"><thead><tr style="background:#F8FAFC;"><th style="border:1px solid #E2E8F0;padding:0.6rem 0.85rem;text-align:left;">Parameter</th><th style="border:1px solid #E2E8F0;padding:0.6rem 0.85rem;text-align:left;">Spesifikasi</th></tr></thead><tbody><tr><td style="border:1px solid #E2E8F0;padding:0.6rem 0.85rem;">Kapasitas</td><td style="border:1px solid #E2E8F0;padding:0.6rem 0.85rem;">Sesuaikan data produk</td></tr><tr><td style="border:1px solid #E2E8F0;padding:0.6rem 0.85rem;">Garansi</td><td style="border:1px solid #E2E8F0;padding:0.6rem 0.85rem;">Resmi Panca Jaya Equipment</td></tr></tbody></table><p><br></p>`);
                syncContent();
            }
            function updateSeoStats() {
                if (!editor) return;
                const text = (editor.innerText || '').trim();
                const words = text ? text.split(/\s+/).length : 0;
                const readMin = Math.max(1, Math.ceil(words / 200));
                const h2 = editor.querySelectorAll('h2').length;
                const h3 = editor.querySelectorAll('h3').length;
                const imgs = Array.from(editor.querySelectorAll('img'));
                const withAlt = imgs.filter(i => (i.getAttribute('alt') || '').trim().length > 0).length;

                const wc = document.getElementById('seo-word-count');
                const rt = document.getElementById('seo-read-time');
                const hc = document.getElementById('seo-heading-count');
                const ac = document.getElementById('seo-alt-count');
                if (wc) wc.textContent = words.toLocaleString();
                if (rt) rt.textContent = (words === 0 ? 0 : readMin) + ' mnt';
                if (hc) hc.textContent = `H2: ${h2} · H3: ${h3}`;
                if (ac) ac.textContent = `${withAlt}/${imgs.length}`;
            }
            function syncHeadingSelect() {
                const sel = document.getElementById('heading-select');
                if (!sel) return;
                const block = (document.queryCommandValue('formatBlock') || 'p').toLowerCase().replace(/[<>]/g, '');
                if (['p', 'h2', 'h3', 'h4', 'blockquote'].includes(block)) {
                    sel.value = block;
                } else {
                    sel.value = 'p';
                }
            }
            function syncContent() {
                htmlEd.value = editor.innerHTML;
                updateHotlinkBadge();
                updateSeoStats();
            }
            document.addEventListener('click', () => {
                document.getElementById('sparkles-menu')?.classList.remove('is-open');
            });
            if (editor) {
                ['keyup', 'mouseup'].forEach(ev => editor.addEventListener(ev, syncHeadingSelect));
                updateSeoStats();
            }

            function insertLink() {
                const url = prompt('URL (https://...):');
                if (!url) return;
                const text = prompt('Teks link:') || url;
                document.execCommand('insertHTML', false, `<a href="${url}" target="_blank" rel="noopener" style="color:#3B82F6;text-decoration:underline;">${text}</a>`);
                editor.focus();
            }

            function uploadEditorFile(file, insertAtCursor = true) {
                const loadingId = 'img-loading-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
                const loadingMarkup = `<span id="${loadingId}" style="color:#0084FF;font-style:italic;">[Mengupload gambar...]</span>`;
                if (insertAtCursor) {
                    editor.focus();
                    document.execCommand('insertHTML', false, loadingMarkup);
                } else {
                    editor.insertAdjacentHTML('beforeend', `<p>${loadingMarkup}</p>`);
                }

                const fd = new FormData();
                fd.append('image', file);
                fd.append('_token', '{{ csrf_token() }}');

                return fetch('{{ route("admin.upload.image") }}', { method: 'POST', body: fd })
                    .then(res => res.json())
                    .then(data => {
                        const loadingEl = document.getElementById(loadingId);
                        if (data.url) {
                            const imgHtml = `<img src="${data.url}" alt="" style="width:100%;max-width:100%;border-radius:10px;margin:1.25rem 0;display:block;">`;
                            if (loadingEl) loadingEl.outerHTML = imgHtml;
                            else editor.insertAdjacentHTML('beforeend', imgHtml);
                            syncContent();
                        } else if (loadingEl) {
                            loadingEl.outerHTML = `<span style="color:#EF4444;">[Gagal upload gambar]</span>`;
                        }
                    })
                    .catch(() => {
                        const loadingEl = document.getElementById(loadingId);
                        if (loadingEl) loadingEl.outerHTML = `<span style="color:#EF4444;">[Error upload]</span>`;
                    });
            }

            function insertImage() {
                const input = document.createElement('input');
                input.type = 'file';
                input.accept = 'image/*';
                input.multiple = true;
                input.onchange = function (e) {
                    Array.from(e.target.files || []).forEach(file => uploadEditorFile(file, true));
                };
                input.click();
            }

            // ─── FEATURED IMAGE DRAG & DROP ───
            function handleFeaturedFileSelect(files) {
                if (!files || !files.length) return;
                const file = files[0];
                if (!file.type.startsWith('image/')) return;
                const input = document.getElementById('featured-image-input');
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    input.files = dt.files;
                } catch (e) {}
                const lbl = document.getElementById('featured-file-label');
                if (lbl) lbl.textContent = `${file.name} (${Math.round(file.size / 1024)} KB)`;
                const prev = document.getElementById('img-prev');
                const reader = new FileReader();
                reader.onload = ev => { prev.src = ev.target.result; prev.style.display = 'block'; };
                reader.readAsDataURL(file);
            }

            (function initFeaturedDropzone() {
                const dz = document.getElementById('featured-dropzone');
                if (!dz) return;
                ['dragenter', 'dragover'].forEach(evt => {
                    dz.addEventListener(evt, e => { e.preventDefault(); e.stopPropagation(); dz.classList.add('is-dragover'); });
                });
                ['dragleave', 'drop'].forEach(evt => {
                    dz.addEventListener(evt, e => { e.preventDefault(); e.stopPropagation(); dz.classList.remove('is-dragover'); });
                });
                dz.addEventListener('drop', e => {
                    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
                        handleFeaturedFileSelect(e.dataTransfer.files);
                    }
                });
            })();

            // ─── BODY EDITOR DRAG & DROP + PASTE + HOTLINK CLEANER ───
            function isHotlinkSrc(src) {
                if (!src) return false;
                const lower = src.trim().toLowerCase();
                if (lower.startsWith('data:image/')) return true;
                if (!lower.startsWith('http://') && !lower.startsWith('https://')) return false;
                try {
                    const u = new URL(src, window.location.origin);
                    return u.host !== window.location.host;
                } catch (e) {
                    return false;
                }
            }

            function updateHotlinkBadge() {
                const btn = document.getElementById('hotlink-clean-btn');
                const lbl = document.getElementById('hotlink-btn-label');
                if (!btn || !lbl || !editor) return;
                const imgs = Array.from(editor.querySelectorAll('img'));
                const hotCount = imgs.filter(img => isHotlinkSrc(img.getAttribute('src'))).length;
                if (hotCount > 0) {
                    btn.classList.remove('is-clean');
                    btn.classList.add('has-hotlinks');
                    lbl.textContent = `Bersihkan Hotlink (${hotCount})`;
                } else {
                    btn.classList.remove('has-hotlinks');
                    btn.classList.add('is-clean');
                    lbl.textContent = 'Hotlink Bersih';
                }
            }

            async function cleanEditorHotlinks(silent = false) {
                const lbl = document.getElementById('hotlink-btn-label');
                const prevText = lbl ? lbl.textContent : '';
                if (lbl && !silent) lbl.textContent = 'Membersihkan...';
                try {
                    const res = await fetch('{{ route("admin.clean.hotlinks") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ html: editor.innerHTML })
                    });
                    const data = await res.json();
                    if (typeof data.html === 'string' && data.html !== '') {
                        editor.innerHTML = data.html;
                        syncContent();
                    }
                    if (!silent && typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: data.failed > 0 ? 'warning' : 'success',
                            title: 'Pembersih Hotlink',
                            text: data.cleaned > 0
                                ? `${data.cleaned} gambar eksternal/base64 berhasil disimpan ke server lokal (WebP).`
                                : 'Semua gambar di body artikel sudah aman (lokal).',
                            confirmButtonColor: '#0084FF'
                        });
                    }
                } catch (e) {
                    if (lbl) lbl.textContent = prevText;
                }
            }

            (function initEditorDragDropAndPaste() {
                const stage = document.getElementById('editor-stage');
                if (!stage || !editor) return;

                ['dragenter', 'dragover'].forEach(evt => {
                    stage.addEventListener(evt, e => {
                        if (e.dataTransfer && Array.from(e.dataTransfer.types || []).includes('Files')) {
                            e.preventDefault();
                            stage.classList.add('is-dragover');
                        }
                    });
                });
                ['dragleave', 'drop'].forEach(evt => {
                    stage.addEventListener(evt, e => {
                        stage.classList.remove('is-dragover');
                    });
                });
                stage.addEventListener('drop', e => {
                    if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
                        const imgFiles = Array.from(e.dataTransfer.files).filter(f => f.type.startsWith('image/'));
                        if (imgFiles.length) {
                            e.preventDefault();
                            e.stopPropagation();
                            imgFiles.forEach(file => uploadEditorFile(file, false));
                        }
                    }
                });

                editor.addEventListener('paste', e => {
                    const items = e.clipboardData ? Array.from(e.clipboardData.items || []) : [];
                    const imageItem = items.find(i => i.type && i.type.startsWith('image/'));
                    if (imageItem) {
                        const file = imageItem.getAsFile();
                        if (file) {
                            e.preventDefault();
                            uploadEditorFile(file, true);
                            return;
                        }
                    }
                    setTimeout(() => {
                        updateHotlinkBadge();
                        const imgs = Array.from(editor.querySelectorAll('img'));
                        if (imgs.some(img => isHotlinkSrc(img.getAttribute('src')))) {
                            cleanEditorHotlinks(true);
                        }
                    }, 80);
                });

                updateHotlinkBadge();
            })();

            // ─── INTERACTIVE BODY IMAGE RESIZE, ALIGN, ALT & CROP ───
            let selectedBodyImg = null;
            const resizerBox = document.getElementById('img-resizer-box');
            const floatToolbar = document.getElementById('img-float-toolbar');
            const sizeBadge = document.getElementById('img-size-badge');
            const altInput = document.getElementById('img-tb-alt-input');

            function positionImgOverlay() {
                if (!selectedBodyImg || !editor.contains(selectedBodyImg)) {
                    deselectBodyImg();
                    return;
                }
                const stageRect = document.getElementById('editor-stage').getBoundingClientRect();
                const imgRect = selectedBodyImg.getBoundingClientRect();
                const edWidth = editor.clientWidth - 48 || 1;
                const pct = Math.min(100, Math.max(10, Math.round((imgRect.width / edWidth) * 100)));

                resizerBox.style.display = 'block';
                resizerBox.style.top = (imgRect.top - stageRect.top) + 'px';
                resizerBox.style.left = (imgRect.left - stageRect.left) + 'px';
                resizerBox.style.width = imgRect.width + 'px';
                resizerBox.style.height = imgRect.height + 'px';
                sizeBadge.textContent = pct + '%';

                floatToolbar.style.display = 'flex';
                const tbTop = Math.max(6, (imgRect.top - stageRect.top) - floatToolbar.offsetHeight - 8);
                const tbLeft = Math.max(8, Math.min(stageRect.width - floatToolbar.offsetWidth - 8, imgRect.left - stageRect.left));
                floatToolbar.style.top = tbTop + 'px';
                floatToolbar.style.left = tbLeft + 'px';
            }

            function selectBodyImg(img) {
                selectedBodyImg = img;
                if (altInput) altInput.value = img.getAttribute('alt') || '';
                positionImgOverlay();
            }

            function deselectBodyImg() {
                selectedBodyImg = null;
                if (resizerBox) resizerBox.style.display = 'none';
                if (floatToolbar) floatToolbar.style.display = 'none';
            }

            editor.addEventListener('click', e => {
                if (e.target && e.target.tagName === 'IMG') {
                    e.stopPropagation();
                    selectBodyImg(e.target);
                } else {
                    deselectBodyImg();
                }
            });

            document.addEventListener('click', e => {
                const stage = document.getElementById('editor-stage');
                if (stage && !stage.contains(e.target)) {
                    deselectBodyImg();
                }
            });

            window.addEventListener('resize', () => {
                if (selectedBodyImg) positionImgOverlay();
            });

            function setSelectedImgWidth(pct) {
                if (!selectedBodyImg) return;
                selectedBodyImg.style.width = pct + '%';
                selectedBodyImg.style.maxWidth = '100%';
                selectedBodyImg.style.height = 'auto';
                syncContent();
                requestAnimationFrame(positionImgOverlay);
            }

            function setSelectedImgAlign(align) {
                if (!selectedBodyImg) return;
                selectedBodyImg.style.display = 'block';
                if (align === 'left') {
                    selectedBodyImg.style.marginLeft = '0';
                    selectedBodyImg.style.marginRight = 'auto';
                } else if (align === 'right') {
                    selectedBodyImg.style.marginLeft = 'auto';
                    selectedBodyImg.style.marginRight = '0';
                } else {
                    selectedBodyImg.style.marginLeft = 'auto';
                    selectedBodyImg.style.marginRight = 'auto';
                }
                syncContent();
                requestAnimationFrame(positionImgOverlay);
            }

            function updateSelectedImgAlt(val) {
                if (!selectedBodyImg) return;
                selectedBodyImg.setAttribute('alt', val);
                syncContent();
            }

            function removeSelectedImg() {
                if (!selectedBodyImg) return;
                selectedBodyImg.remove();
                deselectBodyImg();
                syncContent();
            }

            // Drag corners to resize interactively
            (function initCornerResize() {
                let resizing = false;
                let startX = 0;
                let startW = 0;
                let dir = 'se';

                document.querySelectorAll('.img-resize-handle').forEach(handle => {
                    handle.addEventListener('mousedown', e => {
                        if (!selectedBodyImg) return;
                        e.preventDefault();
                        e.stopPropagation();
                        resizing = true;
                        startX = e.clientX;
                        startW = selectedBodyImg.getBoundingClientRect().width;
                        dir = handle.getAttribute('data-dir') || 'se';
                    });
                });

                document.addEventListener('mousemove', e => {
                    if (!resizing || !selectedBodyImg) return;
                    const dx = (dir === 'nw' || dir === 'sw') ? (startX - e.clientX) : (e.clientX - startX);
                    const edWidth = editor.clientWidth - 48 || 600;
                    const newPx = Math.max(80, Math.min(edWidth, startW + dx));
                    const pct = Math.round((newPx / edWidth) * 100);
                    selectedBodyImg.style.width = pct + '%';
                    selectedBodyImg.style.maxWidth = '100%';
                    selectedBodyImg.style.height = 'auto';
                    positionImgOverlay();
                });

                document.addEventListener('mouseup', () => {
                    if (resizing) {
                        resizing = false;
                        syncContent();
                    }
                });
            })();

            // ─── INTERACTIVE CANVAS CROPPER ───
            let cropImgObj = null;
            let cropBox = { x: 0, y: 0, w: 0, h: 0 };
            let cropRatio = 0;
            let cropDragMode = null;
            let cropStart = { x: 0, y: 0, box: null };

            async function openCropModal() {
                if (!selectedBodyImg) return;
                let src = selectedBodyImg.getAttribute('src');
                if (isHotlinkSrc(src)) {
                    await cleanEditorHotlinks(true);
                    if (!selectedBodyImg) return;
                    src = selectedBodyImg.getAttribute('src');
                }

                const modal = document.getElementById('img-crop-modal');
                const canvas = document.getElementById('crop-canvas');
                const ctx = canvas.getContext('2d');

                cropImgObj = new Image();
                cropImgObj.crossOrigin = 'anonymous';
                cropImgObj.onload = () => {
                    const maxW = 680;
                    const scale = Math.min(1, maxW / cropImgObj.naturalWidth);
                    canvas.width = Math.round(cropImgObj.naturalWidth * scale);
                    canvas.height = Math.round(cropImgObj.naturalHeight * scale);
                    cropBox = {
                        x: Math.round(canvas.width * 0.1),
                        y: Math.round(canvas.height * 0.1),
                        w: Math.round(canvas.width * 0.8),
                        h: Math.round(canvas.height * 0.8),
                    };
                    cropRatio = 0;
                    document.querySelectorAll('.crop-ratio-btn').forEach((b, i) => b.classList.toggle('active', i === 0));
                    drawCropCanvas();
                    modal.style.display = 'flex';
                };
                cropImgObj.onerror = () => {
                    alert('Gambar gagal dimuat untuk crop.');
                };
                cropImgObj.src = src + (src.includes('?') ? '&' : '?') + 't=' + Date.now();
            }

            function closeCropModal() {
                document.getElementById('img-crop-modal').style.display = 'none';
            }

            function setCropRatio(ratio, btn) {
                cropRatio = ratio;
                document.querySelectorAll('.crop-ratio-btn').forEach(b => b.classList.remove('active'));
                if (btn) btn.classList.add('active');
                const canvas = document.getElementById('crop-canvas');
                if (ratio > 0 && canvas.width > 0) {
                    let newW = cropBox.w;
                    let newH = Math.round(newW / ratio);
                    if (cropBox.y + newH > canvas.height) {
                        newH = canvas.height - cropBox.y;
                        newW = Math.round(newH * ratio);
                    }
                    cropBox.w = Math.max(30, newW);
                    cropBox.h = Math.max(30, newH);
                }
                drawCropCanvas();
            }

            function drawCropCanvas() {
                const canvas = document.getElementById('crop-canvas');
                const ctx = canvas.getContext('2d');
                if (!cropImgObj) return;

                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(cropImgObj, 0, 0, canvas.width, canvas.height);

                // Darken outside crop box
                ctx.fillStyle = 'rgba(15, 23, 42, 0.58)';
                ctx.fillRect(0, 0, canvas.width, cropBox.y);
                ctx.fillRect(0, cropBox.y + cropBox.h, canvas.width, canvas.height - (cropBox.y + cropBox.h));
                ctx.fillRect(0, cropBox.y, cropBox.x, cropBox.h);
                ctx.fillRect(cropBox.x + cropBox.w, cropBox.y, canvas.width - (cropBox.x + cropBox.w), cropBox.h);

                // Crop border + corner handles
                ctx.strokeStyle = '#38BDF8';
                ctx.lineWidth = 2;
                ctx.strokeRect(cropBox.x, cropBox.y, cropBox.w, cropBox.h);

                ctx.fillStyle = '#FFFFFF';
                const corners = [
                    [cropBox.x, cropBox.y],
                    [cropBox.x + cropBox.w, cropBox.y],
                    [cropBox.x, cropBox.y + cropBox.h],
                    [cropBox.x + cropBox.w, cropBox.y + cropBox.h],
                ];
                corners.forEach(([cx, cy]) => {
                    ctx.fillRect(cx - 5, cy - 5, 10, 10);
                    ctx.strokeRect(cx - 5, cy - 5, 10, 10);
                });
            }

            (function initCropCanvasEvents() {
                const canvas = document.getElementById('crop-canvas');
                if (!canvas) return;
                const getPos = e => {
                    const rect = canvas.getBoundingClientRect();
                    return {
                        x: (e.clientX - rect.left) * (canvas.width / rect.width),
                        y: (e.clientY - rect.top) * (canvas.height / rect.height),
                    };
                };

                canvas.addEventListener('mousedown', e => {
                    const p = getPos(e);
                    const near = (ax, ay) => Math.abs(p.x - ax) < 12 && Math.abs(p.y - ay) < 12;
                    if (near(cropBox.x + cropBox.w, cropBox.y + cropBox.h)) cropDragMode = 'se';
                    else if (near(cropBox.x, cropBox.y)) cropDragMode = 'nw';
                    else if (near(cropBox.x + cropBox.w, cropBox.y)) cropDragMode = 'ne';
                    else if (near(cropBox.x, cropBox.y + cropBox.h)) cropDragMode = 'sw';
                    else if (p.x >= cropBox.x && p.x <= cropBox.x + cropBox.w && p.y >= cropBox.y && p.y <= cropBox.y + cropBox.h) cropDragMode = 'move';
                    else cropDragMode = null;

                    cropStart = { x: p.x, y: p.y, box: { ...cropBox } };
                });

                window.addEventListener('mousemove', e => {
                    if (!cropDragMode) return;
                    const p = getPos(e);
                    const dx = p.x - cropStart.x;
                    const dy = p.y - cropStart.y;
                    const b = cropStart.box;

                    if (cropDragMode === 'move') {
                        cropBox.x = Math.max(0, Math.min(canvas.width - b.w, b.x + dx));
                        cropBox.y = Math.max(0, Math.min(canvas.height - b.h, b.y + dy));
                    } else if (cropDragMode === 'se') {
                        let w = Math.max(30, Math.min(canvas.width - b.x, b.w + dx));
                        let h = cropRatio > 0 ? w / cropRatio : Math.max(30, Math.min(canvas.height - b.y, b.h + dy));
                        if (b.y + h > canvas.height) { h = canvas.height - b.y; if (cropRatio > 0) w = h * cropRatio; }
                        cropBox.w = Math.round(w); cropBox.h = Math.round(h);
                    } else if (cropDragMode === 'nw') {
                        const nx = Math.max(0, Math.min(b.x + b.w - 30, b.x + dx));
                        const ny = Math.max(0, Math.min(b.y + b.h - 30, b.y + dy));
                        cropBox.w = Math.round(b.w + (b.x - nx));
                        cropBox.h = cropRatio > 0 ? Math.round(cropBox.w / cropRatio) : Math.round(b.h + (b.y - ny));
                        cropBox.x = Math.round(nx);
                        cropBox.y = Math.round(b.y + b.h - cropBox.h);
                    } else if (cropDragMode === 'ne') {
                        const ny = Math.max(0, Math.min(b.y + b.h - 30, b.y + dy));
                        let w = Math.max(30, Math.min(canvas.width - b.x, b.w + dx));
                        let h = cropRatio > 0 ? w / cropRatio : Math.round(b.h + (b.y - ny));
                        cropBox.w = Math.round(w); cropBox.h = Math.round(h);
                        cropBox.y = Math.round(b.y + b.h - cropBox.h);
                    } else if (cropDragMode === 'sw') {
                        const nx = Math.max(0, Math.min(b.x + b.w - 30, b.x + dx));
                        let w = Math.round(b.w + (b.x - nx));
                        let h = cropRatio > 0 ? w / cropRatio : Math.max(30, Math.min(canvas.height - b.y, b.h + dy));
                        cropBox.x = Math.round(nx); cropBox.w = Math.round(w); cropBox.h = Math.round(h);
                    }
                    drawCropCanvas();
                });

                window.addEventListener('mouseup', () => { cropDragMode = null; });
            })();

            function applyCropAndUpload() {
                if (!cropImgObj || !selectedBodyImg) return;
                const canvas = document.getElementById('crop-canvas');
                const scaleX = cropImgObj.naturalWidth / canvas.width;
                const scaleY = cropImgObj.naturalHeight / canvas.height;

                const sx = Math.round(cropBox.x * scaleX);
                const sy = Math.round(cropBox.y * scaleY);
                const sw = Math.max(10, Math.round(cropBox.w * scaleX));
                const sh = Math.max(10, Math.round(cropBox.h * scaleY));

                const outCanvas = document.createElement('canvas');
                outCanvas.width = sw;
                outCanvas.height = sh;
                outCanvas.getContext('2d').drawImage(cropImgObj, sx, sy, sw, sh, 0, 0, sw, sh);

                const btn = document.getElementById('apply-crop-btn');
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                outCanvas.toBlob(blob => {
                    const fd = new FormData();
                    fd.append('image', blob, 'cropped.webp');
                    fd.append('_token', '{{ csrf_token() }}');
                    fetch('{{ route("admin.upload.image") }}', { method: 'POST', body: fd })
                        .then(r => r.json())
                        .then(data => {
                            if (data.url && selectedBodyImg) {
                                selectedBodyImg.src = data.url;
                                syncContent();
                                requestAnimationFrame(positionImgOverlay);
                                closeCropModal();
                            } else {
                                alert('Gagal menyimpan hasil crop.');
                            }
                        })
                        .catch(() => alert('Error upload hasil crop.'))
                        .finally(() => {
                            btn.disabled = false;
                            btn.textContent = 'Terapkan Crop';
                        });
                }, 'image/webp', 0.9);
            }
            function insertQuote() {
                const sel = window.getSelection().toString() || 'Kutipan di sini...';
                document.execCommand('insertHTML', false, `<blockquote style="border-left:4px solid #3B82F6;padding-left:1rem;color:#475569;font-style:italic;margin:1.5rem 0;background:#F8FAFC;padding:1rem;">${sel}</blockquote>`);
                editor.focus();
            }
            function insertCode() {
                const sel = window.getSelection().toString() || 'code';
                document.execCommand('insertHTML', false, `<code style="background:#F1F5F9;padding:0.2rem 0.4rem;border-radius:4px;font-family:monospace;color:#334155;font-size:0.9em;">${sel}</code>`);
                editor.focus();
            }
            function toggleHtml() {
                htmlMode = !htmlMode;
                const btn = document.getElementById('html-btn');
                if (htmlMode) {
                    htmlEd.value = editor.innerHTML;
                    htmlEd.style.display = 'block'; editor.style.display = 'none';
                    btn.style.color = '#fff'; btn.style.backgroundColor = '#1E293B'; btn.style.borderColor = '#1E293B';
                } else {
                    editor.innerHTML = htmlEd.value;
                    editor.style.display = 'block'; htmlEd.style.display = 'none';
                    btn.style.color = '#64748B'; btn.style.backgroundColor = '#fff'; btn.style.borderColor = '#E2E8F0';
                }
            }

            document.getElementById('article-form').addEventListener('submit', function () {
                if (!htmlMode) htmlEd.value = editor.innerHTML;
                htmlEd.style.display = 'block';
            });

            function autoSlug() {
                const title = document.getElementById('art-title').value;
                const slug = document.getElementById('art-slug');
                if (!slug.dataset.manual) {
                    slug.value = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
                }
            }
            document.getElementById('art-slug').addEventListener('input', function () {
                this.dataset.manual = '1';
            });

            function previewImg(input, targetId) {
                const tgt = document.getElementById(targetId);
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = e => { tgt.src = e.target.result; tgt.style.display = 'block'; };
                    reader.readAsDataURL(input.files[0]);
                } else {
                    tgt.src = ''; tgt.style.display = 'none';
                }
            }

            function addFaq() {
                const list = document.getElementById('faq-list');
                const idx = list.children.length;
                const html = `
                        <div class="faq-item" style="background:#F8FAFC;border:1px solid #E2E8F0;padding:1.25rem;border-radius:12px;position:relative;">
                            <button type="button" onclick="this.closest('.faq-item').remove()" style="position:absolute;top:1rem;right:1rem;background:none;border:none;color:#94A3B8;cursor:pointer;padding:0;">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                            <input type="text" name="faqs[${idx}][q]" class="form-input" placeholder="Pertanyaan..." style="margin-bottom:.75rem;width:calc(100% - 2rem);background:#fff;" required>
                            <textarea name="faqs[${idx}][a]" class="form-textarea" rows="2" placeholder="Jawaban..." style="background:#fff;" required></textarea>
                        </div>
                    `;
                list.insertAdjacentHTML('beforeend', html);
            }

            function promptNewAuthor() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Tambah Penulis Baru',
                        input: 'text',
                        inputPlaceholder: 'Ketik nama penulis...',
                        showCancelButton: true,
                        confirmButtonText: 'Tambah',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#3B82F6',
                    }).then((result) => {
                        if (result.isConfirmed && result.value && result.value.trim() !== '') {
                            const name = result.value.trim();
                            const sel = document.getElementById('author-select');
                            let exists = false;
                            for (let opt of sel.options) {
                                if (opt.value.toLowerCase() === name.toLowerCase()) {
                                    opt.selected = true;
                                    exists = true;
                                    break;
                                }
                            }
                            if (!exists) {
                                const newOpt = new Option(name, name, true, true);
                                sel.add(newOpt);
                            }
                        }
                    });
                } else {
                    const val = prompt('Masukkan nama Penulis baru:');
                    if (val && val.trim() !== '') {
                        const name = val.trim();
                        const sel = document.getElementById('author-select');
                        const newOpt = new Option(name, name, true, true);
                        sel.add(newOpt);
                    }
                }
            }

            function promptNewCategory() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Tambah Kategori Baru',
                        input: 'text',
                        inputPlaceholder: 'Ketik nama kategori...',
                        showCancelButton: true,
                        confirmButtonText: 'Tambah',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#3B82F6',
                    }).then((result) => {
                        if (result.isConfirmed && result.value && result.value.trim() !== '') {
                            const name = result.value.trim();
                            const sel = document.getElementById('category-select');
                            let exists = false;
                            for (let opt of sel.options) {
                                if (opt.value.toLowerCase() === name.toLowerCase()) {
                                    opt.selected = true;
                                    exists = true;
                                    break;
                                }
                            }
                            if (!exists) {
                                const newOpt = new Option(name, name, true, true);
                                sel.add(newOpt);
                            }
                        }
                    });
                } else {
                    const val = prompt('Masukkan Kategori baru:');
                    if (val && val.trim() !== '') {
                        const name = val.trim();
                        const sel = document.getElementById('category-select');
                        const newOpt = new Option(name, name, true, true);
                        sel.add(newOpt);
                    }
                }
            }

            function editSelectedAuthor() {
                const sel = document.getElementById('author-select');
                const oldAuthor = sel.value;
                if (!oldAuthor) {
                    if (typeof Swal !== 'undefined') Swal.fire('Perhatian', 'Pilih penulis yang ingin diedit terlebih dahulu.', 'warning');
                    else alert('Pilih penulis yang ingin diedit terlebih dahulu.');
                    return;
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Edit Nama Penulis',
                        input: 'text',
                        inputValue: oldAuthor,
                        showCancelButton: true,
                        confirmButtonText: 'Simpan',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#3B82F6',
                    }).then((result) => {
                        if (result.isConfirmed && result.value && result.value.trim() !== '') {
                            performEditAuthor(oldAuthor, result.value.trim());
                        }
                    });
                } else {
                    const val = prompt('Edit nama penulis:', oldAuthor);
                    if (val && val.trim() !== '') performEditAuthor(oldAuthor, val.trim());
                }
            }

            function performEditAuthor(oldAuthor, newAuthor) {
                if (oldAuthor === newAuthor) return;
                fetch('{{ route("admin.articles.authors.update") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ old_author: oldAuthor, new_author: newAuthor })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        const sel = document.getElementById('author-select');
                        for (let opt of sel.options) {
                            if (opt.value === oldAuthor) {
                                opt.value = newAuthor;
                                opt.text = newAuthor;
                                opt.selected = true;
                            }
                        }
                        if (typeof Swal !== 'undefined') Swal.fire('Sukses', res.message, 'success');
                        else alert(res.message);
                    } else {
                        if (typeof Swal !== 'undefined') Swal.fire('Gagal', res.message || 'Gagal mengubah penulis', 'error');
                        else alert(res.message || 'Gagal mengubah penulis');
                    }
                })
                .catch(() => { if (typeof Swal !== 'undefined') Swal.fire('Error', 'Terjadi kesalahan sistem', 'error'); });
            }

            function deleteSelectedAuthor() {
                const sel = document.getElementById('author-select');
                const author = sel.value;
                if (!author) {
                    if (typeof Swal !== 'undefined') Swal.fire('Perhatian', 'Pilih penulis yang ingin dihapus terlebih dahulu.', 'warning');
                    else alert('Pilih penulis yang ingin dihapus terlebih dahulu.');
                    return;
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Penulis?',
                        text: `Apakah Anda yakin ingin menghapus "${author}"? Penulis pada artikel terkait akan di-reset.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#0084ff',
                    }).then((result) => {
                        if (result.isConfirmed) performDeleteAuthor(author);
                    });
                } else {
                    if (confirm(`Hapus penulis "${author}"?`)) performDeleteAuthor(author);
                }
            }

            function performDeleteAuthor(author) {
                fetch('{{ route("admin.articles.authors.delete") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ author: author })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        const sel = document.getElementById('author-select');
                        for (let i = sel.options.length - 1; i >= 0; i--) {
                            if (sel.options[i].value === author) sel.remove(i);
                        }
                        if (sel.options.length > 0) sel.selectedIndex = 0;
                        if (typeof Swal !== 'undefined') Swal.fire('Sukses', res.message, 'success');
                        else alert(res.message);
                    } else {
                        if (typeof Swal !== 'undefined') Swal.fire('Gagal', res.message || 'Gagal menghapus penulis', 'error');
                        else alert(res.message || 'Gagal menghapus penulis');
                    }
                })
                .catch(() => { if (typeof Swal !== 'undefined') Swal.fire('Error', 'Terjadi kesalahan sistem', 'error'); });
            }

            function editSelectedCategory() {
                const sel = document.getElementById('category-select');
                const oldCat = sel.value;
                if (!oldCat) {
                    if (typeof Swal !== 'undefined') Swal.fire('Perhatian', 'Pilih kategori yang ingin diedit terlebih dahulu.', 'warning');
                    else alert('Pilih kategori yang ingin diedit terlebih dahulu.');
                    return;
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Edit Nama Kategori',
                        input: 'text',
                        inputValue: oldCat,
                        showCancelButton: true,
                        confirmButtonText: 'Simpan',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#3B82F6',
                    }).then((result) => {
                        if (result.isConfirmed && result.value && result.value.trim() !== '') {
                            performEditCategory(oldCat, result.value.trim());
                        }
                    });
                } else {
                    const val = prompt('Edit nama kategori:', oldCat);
                    if (val && val.trim() !== '') performEditCategory(oldCat, val.trim());
                }
            }

            function performEditCategory(oldCat, newCat) {
                if (oldCat === newCat) return;
                fetch('{{ route("admin.articles.categories.update") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ old_category: oldCat, new_category: newCat })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        const sel = document.getElementById('category-select');
                        for (let opt of sel.options) {
                            if (opt.value === oldCat) {
                                opt.value = newCat;
                                opt.text = newCat;
                                opt.selected = true;
                            }
                        }
                        if (typeof Swal !== 'undefined') Swal.fire('Sukses', res.message, 'success');
                        else alert(res.message);
                    } else {
                        if (typeof Swal !== 'undefined') Swal.fire('Gagal', res.message || 'Gagal mengubah kategori', 'error');
                        else alert(res.message || 'Gagal mengubah kategori');
                    }
                })
                .catch(() => { if (typeof Swal !== 'undefined') Swal.fire('Error', 'Terjadi kesalahan sistem', 'error'); });
            }

            function deleteSelectedCategory() {
                const sel = document.getElementById('category-select');
                const cat = sel.value;
                if (!cat) {
                    if (typeof Swal !== 'undefined') Swal.fire('Perhatian', 'Pilih kategori yang ingin dihapus terlebih dahulu.', 'warning');
                    else alert('Pilih kategori yang ingin dihapus terlebih dahulu.');
                    return;
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Kategori?',
                        text: `Apakah Anda yakin ingin menghapus "${cat}"? Kategori pada artikel terkait akan di-reset.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#0084ff',
                    }).then((result) => {
                        if (result.isConfirmed) performDeleteCategory(cat);
                    });
                } else {
                    if (confirm(`Hapus kategori "${cat}"?`)) performDeleteCategory(cat);
                }
            }

            function performDeleteCategory(cat) {
                fetch('{{ route("admin.articles.categories.delete") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ category: cat })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        const sel = document.getElementById('category-select');
                        for (let i = sel.options.length - 1; i >= 0; i--) {
                            if (sel.options[i].value === cat) sel.remove(i);
                        }
                        if (sel.options.length > 0) sel.selectedIndex = 0;
                        if (typeof Swal !== 'undefined') Swal.fire('Sukses', res.message, 'success');
                        else alert(res.message);
                    } else {
                        if (typeof Swal !== 'undefined') Swal.fire('Gagal', res.message || 'Gagal menghapus kategori', 'error');
                        else alert(res.message || 'Gagal menghapus kategori');
                    }
                })
                .catch(() => { if (typeof Swal !== 'undefined') Swal.fire('Error', 'Terjadi kesalahan sistem', 'error'); });
            }
        </script>
    @endpush
@endsection