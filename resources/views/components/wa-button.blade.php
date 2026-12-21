{{-- Floating WhatsApp Button (Pill + CS Avatar) --}}
@php
    $wa = \App\Models\WaSetting::primary();
    $rawWa = $wa ? $wa->nomor_wa : (\App\Models\Setting::get('company_whatsapp') ?? \App\Models\Setting::get('phone') ?? '6282134000565');
    $cleanWa = preg_replace('/[^0-9]/', '', $rawWa);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $isHomeWa = request()->routeIs('home');
@endphp
<style>
    .wa-float {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 0.7rem;
        font-family: 'Montserrat', sans-serif;
        transition: opacity 0.32s ease, transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.32s ease;
    }
    .wa-float.wa-float--home-hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(18px);
    }
    .wa-float-pill {
        background: #FFFFFF;
        color: #0F172A;
        border: 1px solid #EEF2F6;
        border-radius: 9999px;
        padding: 0.65rem 1.25rem;
        font-size: 0.84rem;
        font-weight: 600;
        font-family: 'Montserrat', sans-serif;
        white-space: nowrap;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14);
        cursor: pointer;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, color 0.2s ease;
    }
    .wa-float:hover .wa-float-pill {
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.18);
        color: #0084FF;
    }
    .wa-float-avatar-btn {
        position: relative;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        padding: 3px;
        background: linear-gradient(135deg, #0084FF 0%, #0066CC 100%);
        border: none;
        cursor: pointer;
        box-shadow: 0 10px 26px rgba(0, 132, 255, 0.32);
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
        flex-shrink: 0;
    }
    .wa-float:hover .wa-float-avatar-btn {
        transform: scale(1.06);
        box-shadow: 0 14px 34px rgba(0, 132, 255, 0.42);
    }
    .wa-float-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        overflow: hidden;
        background: #FFFFFF;
        border: 2px solid #FFFFFF;
    }
    .wa-float-avatar-inner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
    }
    .wa-float-online {
        position: absolute;
        bottom: 1px;
        right: 1px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #0084FF;
        border: 2.5px solid #FFFFFF;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
    }
    @media (max-width: 639px) {
        .wa-float {
            bottom: 1.1rem;
            right: 1rem;
            gap: 0.5rem;
        }
        .wa-float-pill {
            padding: 0.52rem 0.95rem;
            font-size: 0.76rem;
        }
        .wa-float-avatar-btn {
            width: 50px;
            height: 50px;
        }
    }
</style>

<div id="pjeWaFloat" class="wa-float {{ $isHomeWa ? 'wa-float--home-hidden' : '' }}" aria-label="Chat WhatsApp">
    <button
        type="button"
        onclick="typeof openOrderModal === 'function' ? openOrderModal('Floating Button') : window.open('https://wa.me/{{ $cleanWa }}', '_blank')"
        class="wa-float-pill">
        Konsultasi Gratis
    </button>
    <button
        type="button"
        onclick="typeof openOrderModal === 'function' ? openOrderModal('Floating Button') : window.open('https://wa.me/{{ $cleanWa }}', '_blank')"
        class="wa-float-avatar-btn"
        aria-label="Chat via WhatsApp">
        <div class="wa-float-avatar-inner">
            <img src="{{ asset('images/wa-cs-pje.jpg') }}" alt="Customer Service Panca Jaya Equipment" width="52" height="52" data-no-blur>
        </div>
        <span class="wa-float-online" aria-hidden="true"></span>
    </button>
</div>

@if($isHomeWa)
<script>
(function() {
    var waEl = document.getElementById('pjeWaFloat');
    if (!waEl) return;

    function syncHomeWaFloat() {
        var heroEl = document.querySelector('main section, .pje-hero-section, .hero-section');
        var threshold = heroEl ? Math.max(260, heroEl.offsetHeight - 140) : 420;
        var shouldShow = (window.scrollY || window.pageYOffset || 0) >= threshold;
        waEl.classList.toggle('wa-float--home-hidden', !shouldShow);
    }

    window.addEventListener('scroll', syncHomeWaFloat, { passive: true });
    document.addEventListener('DOMContentLoaded', syncHomeWaFloat);
    syncHomeWaFloat();
})();
</script>
@endif
