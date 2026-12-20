@extends('layouts.app')
@php
    $addressFull = $settings['address_full'] ?? ($settings['address_street'] ?? '');
    $rawTel = preg_replace('/[^0-9]/', '', $wa?->nomor_wa ?: ($settings['company_whatsapp'] ?? ($settings['phone'] ?? '6282134000565')));
    if (str_starts_with($rawTel, '0')) {
        $rawTel = '62' . substr($rawTel, 1);
    }
    $dispTel = preg_replace('/^62(\d{3})(\d{4})(\d+)$/', '+62 $1-$2-$3', $rawTel) ?: ('+' . $rawTel);
    $contactEmail = !empty($settings['company_email']) ? $settings['company_email'] : ($settings['email'] ?? '');
    if (empty($contactEmail) || str_contains($contactEmail, 'mse.co.id')) {
        $contactEmail = 'info@' . (parse_url(config('app.url'), PHP_URL_HOST) ?: 'pancajayaequipment.com');
    }
    $contactHours = !empty($settings['footer_contact_hours']) ? $settings['footer_contact_hours'] : 'Senin - Jumat: 08:00 - 17:00 WIB · Sabtu: 08:00 - 15:00 WIB';
@endphp
@section('content')

    <style>
        :root {
            --ct-bg: #ffffff;
            --ct-surface: #F8FAFC;
            --ct-border: #E2E8F0;
            --ct-border-soft: #EEF2F6;
            --ct-text: #0F172A;
            --ct-muted: #64748B;
            --ct-blue: #0084FF;
            --ct-blue-soft: #EAF4FF;
            --ct-font: 'Montserrat', sans-serif;
            --ct-ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ct-page {
            background: var(--ct-bg);
            font-family: var(--ct-font);
            color: var(--ct-text);
            padding: 2rem 1.5rem 4.5rem;
        }

        .ct-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ════ HEADER (MATCHING /articles) ════ */
        .ct-header {
            margin-bottom: 2.25rem;
            max-width: 720px;
        }

        .ct-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: var(--ct-blue-soft);
            color: var(--ct-text);
            border: 1px solid rgba(0, 132, 255, 0.18);
            border-radius: 9999px;
            padding: 0.3rem 0.85rem;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.9rem;
        }

        .ct-pill-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ct-blue);
            flex-shrink: 0;
        }

        .ct-title {
            font-size: clamp(1.65rem, 3vw, 2.35rem);
            font-weight: 600;
            line-height: 1.24;
            letter-spacing: -0.025em;
            color: var(--ct-text);
            margin: 0 0 0.65rem;
        }

        .ct-subtitle {
            font-size: 0.98rem;
            line-height: 1.68;
            color: var(--ct-muted);
            margin: 0;
        }

        /* ════ MAIN GRID ════ */
        .ct-main-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
            gap: 2rem;
            align-items: start;
        }

        /* Form Card */
        .ct-form-card {
            background: var(--ct-surface);
            border: 1px solid var(--ct-border-soft);
            border-radius: 22px;
            padding: 2rem;
        }

        .ct-form-title {
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--ct-text);
            margin: 0 0 0.35rem;
        }

        .ct-form-sub {
            font-size: 0.875rem;
            color: var(--ct-muted);
            margin: 0 0 1.5rem;
            line-height: 1.6;
        }

        .ct-success {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.9rem 1.1rem;
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            border-radius: 14px;
            margin-bottom: 1.25rem;
            color: #166534;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .ct-success p {
            margin: 0;
        }

        .ct-form {
            display: flex;
            flex-direction: column;
            gap: 1.1rem;
        }

        .ct-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .ct-field {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .ct-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--ct-text);
        }

        .ct-required {
            color: var(--ct-blue);
        }

        .ct-input,
        .ct-textarea {
            width: 100%;
            background: #ffffff;
            border: 1px solid var(--ct-border);
            border-radius: 14px;
            padding: 0.78rem 1rem;
            font-size: 0.875rem;
            font-family: var(--ct-font);
            color: var(--ct-text);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .ct-input:focus,
        .ct-textarea:focus {
            border-color: var(--ct-blue);
            box-shadow: 0 0 0 3px rgba(0, 132, 255, 0.14);
        }

        .ct-textarea {
            min-height: 135px;
            resize: vertical;
            line-height: 1.6;
        }

        .ct-error {
            font-size: 0.75rem;
            color: #DC2626;
            font-weight: 500;
        }

        .ct-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            align-self: flex-start;
            background: var(--ct-blue);
            color: #ffffff;
            border: 1px solid var(--ct-blue);
            border-radius: 9999px;
            padding: 0.85rem 1.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            font-family: var(--ct-font);
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(0, 132, 255, 0.24);
            transition: transform 0.25s var(--ct-ease), box-shadow 0.25s var(--ct-ease);
        }

        .ct-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(0, 132, 255, 0.3);
        }

        /* Sidebar */
        .ct-sidebar {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .ct-info-card {
            background: var(--ct-surface);
            border: 1px solid var(--ct-border-soft);
            border-radius: 20px;
            padding: 1.2rem 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            transition: border-color 0.25s var(--ct-ease), transform 0.25s var(--ct-ease);
        }

        .ct-info-card:hover {
            border-color: rgba(0, 132, 255, 0.28);
            transform: translateY(-2px);
        }

        .ct-info-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: var(--ct-blue-soft);
            color: var(--ct-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ct-info-body {
            min-width: 0;
            flex: 1;
        }

        .ct-info-label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--ct-muted);
            margin-bottom: 0.25rem;
        }

        .ct-info-value {
            display: block;
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--ct-text);
            text-decoration: none !important;
            line-height: 1.45;
            word-break: break-word;
            transition: color 0.2s;
        }

        a.ct-info-value:hover {
            color: var(--ct-blue);
        }

        .ct-info-sub {
            font-size: 0.78rem;
            color: var(--ct-muted);
            margin-top: 0.25rem;
            line-height: 1.5;
        }

        /* WA Card */
        .ct-wa-card {
            background: linear-gradient(135deg, #0F172A 0%, #0A3A75 55%, #0084FF 100%);
            border-radius: 22px;
            padding: 1.5rem;
            color: #ffffff;
            box-shadow: 0 18px 36px rgba(0, 132, 255, 0.16);
        }

        .ct-wa-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin: 0.75rem 0 0.35rem;
            color: #ffffff;
        }

        .ct-wa-sub {
            font-size: 0.84rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.84);
            margin: 0 0 1.15rem;
        }

        .ct-wa-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            background: #ffffff;
            color: var(--ct-text);
            border: none;
            border-radius: 9999px;
            padding: 0.7rem 1.35rem;
            font-size: 0.84rem;
            font-weight: 600;
            font-family: var(--ct-font);
            cursor: pointer;
            transition: transform 0.2s;
        }

        .ct-wa-btn:hover {
            transform: translateY(-2px);
        }

        /* ════ FAQ SECTION ════ */
        .ct-faq-section {
            margin-top: 3.75rem;
            padding-top: 3rem;
            border-top: 1px solid var(--ct-border-soft);
        }

        .ct-faq-header {
            margin-bottom: 1.5rem;
        }

        .ct-faq-title {
            font-size: clamp(1.3rem, 2.2vw, 1.6rem);
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--ct-text);
            margin: 0;
        }

        .ct-faq-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .ct-faq-item {
            background: var(--ct-surface);
            border: 1px solid var(--ct-border-soft);
            border-radius: 16px;
            overflow: hidden;
            transition: border-color 0.25s;
        }

        .ct-faq-item[open],
        .ct-faq-item:hover {
            border-color: rgba(0, 132, 255, 0.35);
        }

        .ct-faq-item summary {
            padding: 1.05rem 1.25rem;
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--ct-text);
            cursor: pointer;
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            user-select: none;
        }

        .ct-faq-item summary::-webkit-details-marker {
            display: none;
        }

        .ct-faq-chevron {
            flex-shrink: 0;
            color: var(--ct-blue);
            transition: transform 0.25s var(--ct-ease);
        }

        .ct-faq-item[open] .ct-faq-chevron {
            transform: rotate(180deg);
        }

        .ct-faq-answer {
            padding: 0 1.25rem 1.15rem;
            font-size: 0.875rem;
            color: var(--ct-muted);
            line-height: 1.7;
        }

        /* ════ RESPONSIVE ════ */
        @media (max-width: 1023px) {
            .ct-page {
                padding: 1.5rem 1.25rem 4rem;
            }

            .ct-main-grid {
                grid-template-columns: 1fr;
                gap: 1.75rem;
            }

            .ct-sidebar {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 1rem;
            }

            .ct-wa-card {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 639px) {
            .ct-page {
                padding: 1.25rem 1rem 3.5rem;
            }

            .ct-form-card {
                padding: 1.35rem 1.15rem;
                border-radius: 18px;
            }

            .ct-row {
                grid-template-columns: 1fr;
            }

            .ct-submit {
                width: 100%;
            }

            .ct-sidebar {
                grid-template-columns: 1fr;
            }

            .ct-wa-card {
                border-radius: 18px;
                padding: 1.25rem;
            }

            .ct-wa-btn {
                width: 100%;
            }

            .ct-faq-section {
                margin-top: 2.75rem;
                padding-top: 2.25rem;
            }
        }
    </style>

    <section class="ct-page">
        <div class="ct-container">

            {{-- Header --}}
            <header class="ct-header" data-aos="fade-up">
                <span class="ct-pill">
                    <span class="ct-pill-dot"></span>
                    Hubungi Kami
                </span>
                <h1 class="ct-title">Konsultasi &amp; Penawaran Peralatan Bengkel</h1>
                <p class="ct-subtitle">
                    Tim {{ $settings['company_name'] ?? 'Panca Jaya Equipment' }} siap membantu konsultasi pemilihan alat, spesifikasi teknis, hingga pengadaan &amp; instalasi ke seluruh Indonesia.
                </p>
            </header>

            {{-- Main Form + Info Grid --}}
            <div class="ct-main-grid">

                {{-- Form Card --}}
                <div class="ct-form-card" data-aos="fade-up">
                    <h2 class="ct-form-title">Kirim Pesan</h2>
                    <p class="ct-form-sub">Isi formulir di bawah ini, tim kami akan merespons secepatnya.</p>

                    @if(session('success'))
                        <div class="ct-success">
                            <svg width="20" height="20" fill="none" stroke="#16A34A" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}" class="ct-form">
                        @csrf
                        <div class="ct-row">
                            <div class="ct-field">
                                <label class="ct-label" for="ct-name">Nama Lengkap <span class="ct-required">*</span></label>
                                <input id="ct-name" type="text" name="name" value="{{ old('name') }}" class="ct-input" placeholder="Nama Anda" required>
                                @error('name')<span class="ct-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ct-field">
                                <label class="ct-label" for="ct-company">Perusahaan / Bengkel</label>
                                <input id="ct-company" type="text" name="company" value="{{ old('company') }}" class="ct-input" placeholder="Nama bengkel atau perusahaan">
                            </div>
                        </div>

                        <div class="ct-row">
                            <div class="ct-field">
                                <label class="ct-label" for="ct-email">Email <span class="ct-required">*</span></label>
                                <input id="ct-email" type="email" name="email" value="{{ old('email') }}" class="ct-input" placeholder="email@anda.com" required>
                                @error('email')<span class="ct-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="ct-field">
                                <label class="ct-label" for="ct-phone">Telepon / WhatsApp <span class="ct-required">*</span></label>
                                <input id="ct-phone" type="tel" name="phone" value="{{ old('phone') }}" class="ct-input" placeholder="08xxxxxxxxxx" required>
                                @error('phone')<span class="ct-error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="ct-field">
                            <label class="ct-label" for="ct-message">Pesan <span class="ct-required">*</span></label>
                            <textarea id="ct-message" name="message" class="ct-textarea" placeholder="Ceritakan kebutuhan peralatan bengkel Anda, lokasi pengiriman, atau pertanyaan teknis lainnya." required>{{ old('message') }}</textarea>
                            @error('message')<span class="ct-error">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" class="ct-submit">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <line x1="22" y1="2" x2="11" y2="13" />
                                <polygon points="22 2 15 22 11 13 2 9 22 2" />
                            </svg>
                            Kirim Pesan
                        </button>
                    </form>
                </div>

                {{-- Sidebar Info --}}
                <div class="ct-sidebar">
                    <div class="ct-info-card" data-aos="fade-up" data-aos-delay="40">
                        <div class="ct-info-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.68A2 2 0 012 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 8.9a16 16 0 006.18 6.18l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
                            </svg>
                        </div>
                        <div class="ct-info-body">
                            <div class="ct-info-label">Telepon / WhatsApp</div>
                            <a href="tel:+{{ $rawTel }}" class="ct-info-value" data-track="phone">{{ $dispTel }}</a>
                            <div class="ct-info-sub">{{ $contactHours }}</div>
                        </div>
                    </div>

                    <div class="ct-info-card" data-aos="fade-up" data-aos-delay="80">
                        <div class="ct-info-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </div>
                        <div class="ct-info-body">
                            <div class="ct-info-label">Email</div>
                            <a href="mailto:{{ $contactEmail }}" class="ct-info-value" data-track="email">{{ $contactEmail }}</a>
                            <div class="ct-info-sub">Balasan maksimal 1&times;24 jam kerja</div>
                        </div>
                    </div>

                    <div class="ct-info-card" data-aos="fade-up" data-aos-delay="120">
                        <div class="ct-info-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>
                        <div class="ct-info-body">
                            <div class="ct-info-label">Office &amp; Showroom</div>
                            <span class="ct-info-value">{{ $addressFull ?: 'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah, Surabaya, Jawa Timur 60272' }}</span>
                            <div class="ct-info-sub">Kunjungi showroom kami pada jam kerja</div>
                        </div>
                    </div>

                    <div class="ct-wa-card" data-aos="fade-up" data-aos-delay="160">
                        <svg width="28" height="28" fill="rgba(255,255,255,0.9)" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                        <h3 class="ct-wa-title">Chat WhatsApp Langsung</h3>
                        <p class="ct-wa-sub">Respons lebih cepat untuk konsultasi alat bengkel &amp; penawaran harga.</p>
                        <button type="button" onclick="openOrderModal('Halaman Kontak')" class="ct-wa-btn" data-track="wa">
                            Chat Sekarang &rarr;
                        </button>
                    </div>
                </div>
            </div>

            {{-- FAQ --}}
            @if(!empty($faq) && count($faq))
                <section class="ct-faq-section" aria-labelledby="ct-faq-title" data-aos="fade-up">
                    <div class="ct-faq-header">
                        <span class="ct-pill">
                            <span class="ct-pill-dot"></span>
                            FAQ
                        </span>
                        <h2 id="ct-faq-title" class="ct-faq-title">Pertanyaan yang Sering Ditanya</h2>
                    </div>

                    <div class="ct-faq-list">
                        @foreach($faq as $f)
                            <details class="ct-faq-item">
                                <summary>
                                    <span>{{ $f['q'] }}</span>
                                    <svg class="ct-faq-chevron" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                        <polyline points="6 9 12 15 18 9" />
                                    </svg>
                                </summary>
                                <div class="ct-faq-answer">{!! nl2br(strip_tags($f['a'], '<a><strong><em><br>')) !!}</div>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif

        </div>
    </section>

@endsection
