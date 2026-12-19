@extends('layouts.app')
@section('title', 'Halaman Tidak Ditemukan - 404 | ' . $companyName)
@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root {
    --c-bg:     #ffffff;
    --c-surface:#F8FAFC;
    --c-border: #E2E8F0;
    --c-text:   #0F172A;
    --c-muted:  #64748B;
    --c-accent: #0F172A;
    --c-accent-hover: #1E293B;
    --font:     'Montserrat', sans-serif;
}
body { background: var(--c-bg); font-family: var(--font); }

.err-page {
    min-height: 80vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 6rem 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
    background: var(--c-surface);
}
.err-page::before {
    content: '';
    position: absolute;
    top: -150px; right: -100px;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(14,165,233,0.06) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}
.err-page::after {
    content: '';
    position: absolute;
    bottom: -150px; left: -100px;
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(14,165,233,0.04) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
}
.err-inner { position: relative; z-index: 2; max-width: 600px; }

/* Breadcrumb */
.err-breadcrumb {
    display: flex; align-items: center; justify-content: center; gap: 0.5rem;
    font-size: 0.75rem; font-weight: 500; color: var(--c-muted);
    margin-bottom: 3rem; font-family: var(--font);
}
.err-breadcrumb a { color: var(--c-muted); text-decoration: none; transition: color 0.2s; }
.err-breadcrumb a:hover { color: var(--c-accent); }
.err-breadcrumb-sep { font-size: 0.6rem; opacity: 0.5; }
.err-breadcrumb-current { color: var(--c-text); font-weight: 600; }

/* Code */
.err-code {
    font-size: clamp(4.5rem, 12vw, 7.5rem);
    font-weight: 400;
    letter-spacing: -0.03em;
    line-height: 1;
    color: #0F172A;
    margin-bottom: 1.25rem;
    font-family: var(--font);
}

.err-label {
    display: inline-flex; align-items: center; gap: 0.5rem;
    font-size: 0.75rem; font-weight: 700; letter-spacing: 0.15em;
    text-transform: uppercase; color: #0084ff;
    margin-bottom: 1rem;
}
.err-label::before {
    content: ''; display: block; width: 6px; height: 6px;
    background: #0084ff; border-radius: 1px;
}

.err-title {
    font-size: clamp(1.5rem, 4vw, 2.25rem);
    font-weight: 700; color: var(--c-text);
    line-height: 1.2; letter-spacing: -0.02em;
    margin-bottom: 1rem; font-family: var(--font);
}
.err-desc {
    font-size: 1rem; color: var(--c-muted); line-height: 1.7;
    margin-bottom: 2.5rem; font-family: var(--font);
}
.err-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
.err-btn-primary {
    display: inline-flex; align-items: center; gap: 0.5rem;
    background: #0084ff; color: #fff; font-family: var(--font);
    font-size: 0.9375rem; font-weight: 600; padding: 0.875rem 2rem;
    border-radius: 2px; text-decoration: none !important;
    transition: all 0.3s; box-shadow: 0 4px 14px rgba(0, 132, 255,0.25);
}
.err-btn-primary:hover { background: #0084ff; transform: translateY(-2px); color: #fff !important; }
.err-btn-outline {
    display: inline-flex; align-items: center; gap: 0.5rem;
    background: transparent; color: var(--c-text); font-family: var(--font);
    font-size: 0.9375rem; font-weight: 600; padding: 0.875rem 2rem;
    border-radius: 2px; border: 1.5px solid var(--c-border); text-decoration: none !important;
    transition: all 0.3s;
}
.err-btn-outline:hover { border-color: #0084ff; color: #0084ff !important; }
</style>

<section class="err-page">
    <div class="err-inner">

        <div class="err-code">404</div>
        <div class="err-label">Halaman Tidak Ditemukan</div>
        <h1 class="err-title">Ups! Halaman ini<br>tidak ada.</h1>
        <p class="err-desc">
            Halaman yang Anda cari mungkin telah dihapus, dipindahkan,
            atau memang tidak pernah ada. Coba kembali ke beranda.
        </p>

        <div class="err-btns">
            <a href="{{ route('home') }}" class="err-btn-primary">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Kembali ke Beranda
            </a>
            <a href="{{ route('contact') }}" class="err-btn-outline">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Hubungi Kami
            </a>
        </div>

    </div>
</section>

@endsection
