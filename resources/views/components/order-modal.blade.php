{{-- Request Order Modal (Redesigned) --}}
@php $services = \App\Models\Service::active()->ordered()->pluck('name')->toArray(); @endphp

{{-- Overlay --}}
<style>
    #order-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        box-sizing: border-box;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }

    #order-modal-overlay.active {
        opacity: 1;
        pointer-events: auto;
    }

    .modal-box-light {
        background: #ffffff;
        width: 100%;
        max-width: 600px;
        max-height: 90vh;
        border-radius: 22px;
        border: 1px solid #EEF2F6;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
        transform: translateY(20px) scale(0.96);
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        font-family: 'Montserrat', sans-serif;
    }

    #order-modal-overlay.active .modal-box-light {
        transform: translateY(0) scale(1);
    }

    .order-modal-header {
        padding: 1.5rem 1.75rem 1.25rem;
        background: #ffffff;
        border-bottom: 1px solid #EEF2F6;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        position: relative;
        flex-shrink: 0;
    }

    .order-modal-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: #EAF4FF;
        color: #0F172A;
        border: 1px solid rgba(0, 132, 255, 0.18);
        border-radius: 9999px;
        padding: 0.25rem 0.75rem;
        font-size: 0.72rem;
        font-weight: 600;
        margin-bottom: 0.55rem;
    }

    .order-modal-pill-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #0084FF;
    }

    .order-modal-body {
        padding: 1.4rem 1.75rem 1.75rem;
        overflow-y: auto;
        flex: 1 1 auto;
        min-height: 0;
        -webkit-overflow-scrolling: touch;
        display: flex;
        flex-direction: column;
        gap: 1.05rem;
    }

    .order-modal-body::-webkit-scrollbar {
        width: 6px;
    }

    .order-modal-body::-webkit-scrollbar-thumb {
        background: #CBD5E1;
        border-radius: 9999px;
    }

    .modal-close-btn {
        background: #F1F5F9;
        border: none;
        color: #64748B;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.2s;
    }

    .modal-close-btn:hover {
        background: #E2E8F0;
        color: #0F172A;
        transform: rotate(90deg);
    }

    .light-input {
        width: 100%;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #0F172A;
        font-size: 0.875rem;
        border-radius: 14px;
        outline: none;
        padding: 0.78rem 1rem;
        transition: all 0.2s;
        font-family: 'Montserrat', sans-serif;
    }

    .light-input:focus {
        background: #ffffff;
        border-color: #0084FF;
        box-shadow: 0 0 0 3px rgba(0, 132, 255, 0.14);
    }

    .light-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #0F172A;
        margin-bottom: 0.4rem;
        display: block;
    }

    .order-quick-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-bottom: 0.55rem;
    }

    .order-chip-btn {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 9999px;
        padding: 0.3rem 0.72rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: #475569;
        font-family: 'Montserrat', sans-serif;
        cursor: pointer;
        transition: all 0.18s;
    }

    .order-chip-btn:hover,
    .order-chip-btn.is-selected {
        background: #EAF4FF;
        border-color: #0084FF;
        color: #0084FF;
    }

    .order-submit-btn-light {
        background: #0084FF;
        color: #fff;
        width: 100%;
        padding: 0.95rem 1.25rem;
        border: none;
        font-size: 0.9rem;
        font-weight: 600;
        font-family: 'Montserrat', sans-serif;
        border-radius: 9999px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        box-shadow: 0 8px 22px rgba(0, 132, 255, 0.26);
    }

    .order-submit-btn-light:hover {
        background: #006CE0;
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(0, 132, 255, 0.34);
    }

    .order-gps-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        padding: 0.28rem 0.72rem;
        margin-bottom: 0.5rem;
        border-radius: 9999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: #0084FF;
        font-size: 0.72rem;
        font-weight: 600;
        font-family: 'Montserrat', sans-serif;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .order-gps-pill:hover {
        background: #0084FF;
        border-color: #0084FF;
        color: #ffffff;
    }
    .order-gps-pill:disabled {
        opacity: 0.65;
        cursor: wait;
    }

    @media(max-width: 600px) {
        #order-modal-overlay {
            align-items: center;
            padding: max(10px, env(safe-area-inset-top)) 10px max(10px, env(safe-area-inset-bottom)) 10px;
        }

        .modal-box-light {
            border-radius: 20px;
            max-height: 90vh;
            max-height: calc(100dvh - 20px - env(safe-area-inset-top) - env(safe-area-inset-bottom));
        }

        .order-modal-header {
            padding: 1.15rem 1.15rem 0.95rem;
        }

        .order-modal-body {
            padding: 1rem 1.15rem 1.25rem;
            gap: 0.85rem;
        }

        .light-input {
            padding: 0.72rem 0.9rem;
            font-size: 16px;
        }

        .order-submit-btn-light {
            padding: 0.9rem 1rem;
        }
    }
</style>

<div id="order-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-title"
    onclick="if(event.target===this)closeOrderModal()">
    <div class="modal-box-light" onclick="event.stopPropagation()">
        {{-- Header --}}
        <div class="order-modal-header">
            <div>
                <h2 id="modal-title"
                    style="font-size:clamp(1.1rem, 4vw, 1.35rem);font-weight:600;color:#0F172A;margin:0 0 0.2rem;letter-spacing:-0.02em;">
                    Konsultasi &amp; Order</h2>
                <p style="font-size:0.84rem;font-weight:400;color:#64748B;margin:0;">Terhubung otomatis ke tim marketing kami via WhatsApp.</p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeOrderModal()" aria-label="Tutup">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path d="M18 6L6 18M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Form --}}
        <form id="order-form" class="order-modal-body">
            @csrf
            <input type="hidden" name="source" id="order-source" value="Website">
            <input type="hidden" name="latitude" id="order-latitude" value="">
            <input type="hidden" name="longitude" id="order-longitude" value="">
            <input type="hidden" name="full_location" id="order-full-location" value="">

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:1.25rem;">
                <div>
                    <label class="light-label" for="order-name">Nama Lengkap <span
                            style="color:#0084ff;">*</span></label>
                    <input class="light-input" type="text" id="order-name" name="name" placeholder="Nama Anda" required
                        autocomplete="name">
                </div>
                <div>
                    <label class="light-label" for="order-phone">Telepon / WhatsApp <span
                            style="color:#0084ff;">*</span></label>
                    <input class="light-input" type="tel" id="order-phone" name="phone" placeholder="08xxxxxxxxxx"
                        required autocomplete="tel">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));gap:1.25rem;">
                <div>
                    <label class="light-label" for="order-company">Perusahaan / Instansi <span
                            style="color:#0084ff;">*</span></label>
                    <input class="light-input" type="text" id="order-company" name="company"
                        placeholder="Nama instansi/perusahaan" required autocomplete="organization">
                </div>
                <div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;">
                        <label class="light-label" for="order-location" style="margin-bottom:0.5rem;">Lokasi / Kota <span
                                style="color:#0084ff;">*</span></label>
                        <button type="button" id="order-gps-btn" class="order-gps-pill" onclick="requestOrderGpsLocation(true)">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <circle cx="12" cy="11" r="3"/>
                            </svg>
                            <span id="order-gps-btn-text">Lokasi via GPS</span>
                        </button>
                    </div>
                    <input class="light-input" type="text" id="order-location" name="location"
                        placeholder="Contoh: Surabaya, Jawa Timur" required autocomplete="address-level2">
                    <div id="order-gps-status" style="margin-top:4px;font-size:0.7rem;color:#64748B;">Aktifkan lokasi agar diarahkan ke tim terdekat.</div>
                </div>
            </div>

            <div>
                <label class="light-label" for="order-message">Pesan / Kebutuhan <span
                        style="color:#0084ff;">*</span></label>
                <textarea class="light-input" id="order-message" name="message" rows="3" required
                    placeholder="Contoh: Saya membutuhkan penawaran Two Post Lift / Tyre Changer / Spooring 3D..." style="resize:vertical;min-height:88px;"></textarea>
            </div>

            {{-- Error --}}
            <div id="order-error"
                style="display:none;background:#FEF2F2;border:1px solid #FECACA;color:#DC2626;font-size:0.84rem;padding:0.78rem 1rem;border-radius:14px;">
            </div>

            {{-- Submit --}}
            <div>
                <button type="submit" id="order-submit" class="order-submit-btn-light">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                    </svg>
                    Kirim & Lanjut ke WhatsApp
                </button>
                <p style="text-align:center;font-size:0.75rem;color:#94A3B8;margin:0.75rem 0 0;">Data Anda 100% aman dan
                    dirahasiakan.</p>
            </div>
        </form>
    </div>
</div>

<script>
    async function trackModalWaClick() {
        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            await fetch('/track/wa_click', {
                method: 'POST',
                keepalive: true,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ url: window.location.href })
            });
        } catch (e) { }
    }

    @php
        $currentLeadMode = \App\Models\Setting::get('lead_mode', 'popup');
    @endphp
    const CURRENT_LEAD_MODE = "{{ $currentLeadMode }}";

    let orderGpsRequested = false;

    async function reverseGeocodeOrder(lat, lng) {
        // 1. Prioritize Nominatim for complete Indonesian administrative hierarchy (Desa -> Kecamatan -> Kota/Kab -> Provinsi)
        try {
            const r2 = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&accept-language=id&addressdetails=1`);
            if (r2.ok) {
                const d2 = await r2.json();
                const addr = d2.address || {};
                const village  = addr.village || addr.suburb || addr.neighbourhood || addr.hamlet || '';
                const district = addr.city_district || addr.district || '';
                const regency  = addr.city || addr.town || addr.county || addr.municipality || '';
                const province = addr.state || '';
                const cc = (addr.country_code || 'id').toUpperCase();

                const parts = [];
                [village, district, regency, province].forEach(p => {
                    const clean = (p || '').trim();
                    if (clean && !parts.some(ex => ex.toLowerCase() === clean.toLowerCase())) {
                        parts.push(clean);
                    }
                });
                const fullLabel = parts.join(', ');
                const publicLabel = regency || province || village;
                if (fullLabel) {
                    return { publicLabel: publicLabel, label: fullLabel, city: regency || province || village, countryCode: cc };
                }
            }
        } catch (e) {}

        // 2. Fallback to BigDataCloud (extracting full administrative hierarchy if available)
        try {
            const r = await fetch(`https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${encodeURIComponent(lat)}&longitude=${encodeURIComponent(lng)}&localityLanguage=id`);
            if (r.ok) {
                const d = await r.json();
                const admins = (d.localityInfo && Array.isArray(d.localityInfo.administrative)) ? d.localityInfo.administrative : [];
                const provObj = admins.find(a => a.adminLevel === 4) || null;
                const regObj  = admins.find(a => a.adminLevel === 5 || a.adminLevel === 6) || null;
                const distObj = admins.find(a => a.adminLevel === 7) || null;
                const vilObj  = admins.find(a => a.adminLevel === 8 || a.adminLevel === 9) || null;

                const parts = [];
                [vilObj?.name || d.locality, distObj?.name, regObj?.name || d.city, provObj?.name || d.principalSubdivision].forEach(p => {
                    const clean = (p || '').trim();
                    if (clean && clean.toLowerCase() !== 'indonesia' && clean.toLowerCase() !== 'jawa' && !parts.some(ex => ex.toLowerCase() === clean.toLowerCase())) {
                        parts.push(clean);
                    }
                });
                const cc = d.countryCode || 'ID';
                const fullLabel = parts.join(', ');
                const publicLabel = regObj?.name || d.city || provObj?.name || '';
                if (fullLabel) {
                    return { publicLabel: publicLabel, label: fullLabel, city: publicLabel, countryCode: cc };
                }
            }
        } catch (e) {}

        return { publicLabel: '', label: `${lat.toFixed(5)}, ${lng.toFixed(5)}`, city: '', countryCode: 'ID' };
    }

    function requestOrderGpsLocation(force = false) {
        const statusEl = document.getElementById('order-gps-status');
        const locInput = document.getElementById('order-location');
        const latInput = document.getElementById('order-latitude');
        const lngInput = document.getElementById('order-longitude');
        const gpsBtn   = document.getElementById('order-gps-btn');

        if (!navigator.geolocation) {
            if (statusEl) {
                statusEl.textContent = 'Silakan ketik kota Anda.';
                statusEl.style.color = '#64748B';
            }
            return;
        }

        if (orderGpsRequested && !force && latInput?.value) {
            return;
        }
        orderGpsRequested = true;

        if (statusEl) {
            statusEl.textContent = 'Mendeteksi lokasi Anda...';
            statusEl.style.color = '#3B82F6';
        }
        if (gpsBtn) gpsBtn.disabled = true;

        navigator.geolocation.getCurrentPosition(
            async function (pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                if (latInput) latInput.value = lat.toFixed(7);
                if (lngInput) lngInput.value = lng.toFixed(7);

                const geo = await reverseGeocodeOrder(lat, lng);
                const fullLocInput = document.getElementById('order-full-location');
                if (fullLocInput) {
                    fullLocInput.value = geo.label || '';
                }
                if (locInput && (force || !locInput.value.trim())) {
                    locInput.value = geo.publicLabel || geo.city || geo.label;
                }
                if (statusEl) {
                    statusEl.textContent = '✓ Lokasi GPS terisi otomatis.';
                    statusEl.style.color = '#10B981';
                }
                if (gpsBtn) {
                    gpsBtn.disabled = false;
                    var gpsTxt = document.getElementById('order-gps-btn-text');
                    if (gpsTxt) gpsTxt.textContent = 'Lokasi via GPS';
                }

                // Autotrack resolved GPS city to analytics
                try {
                    const token = document.querySelector('meta[name="csrf-token"]')?.content;
                    fetch('/track/gps_location', {
                        method: 'POST',
                        keepalive: true,
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({
                            city: geo.city,
                            country_code: geo.countryCode,
                            location: geo.label,
                            latitude: lat,
                            longitude: lng
                        })
                    }).catch(() => {});
                } catch (e) {}
            },
            function () {
                if (statusEl) {
                    statusEl.textContent = 'Silakan ketik kota Anda secara manual.';
                    statusEl.style.color = '#64748B';
                }
                if (gpsBtn) {
                    gpsBtn.disabled = false;
                    var gpsTxtErr = document.getElementById('order-gps-btn-text');
                    if (gpsTxtErr) gpsTxtErr.textContent = 'Lokasi via GPS';
                }
            },
            { enableHighAccuracy: true, timeout: 8000, maximumAge: 300000 }
        );
    }

    async function openOrderModal(source = 'Website', customMessage = '') {
        trackModalWaClick();
        if (typeof window.__pjFlushUxStep === 'function') {
            window.__pjFlushUxStep('wa_click');
        }

        if (CURRENT_LEAD_MODE === 'wa_code') {
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.content;
                const res = await fetch('/request-order-wa', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        source: source,
                        page_url: window.location.href,
                        page_title: document.title,
                        visitor_uid: window.__pjVisitorUid || ''
                    })
                });
                const data = await res.json();
                if (data.success && data.wa_url) {
                    if (typeof window.__pjTrackConversion === 'function') window.__pjTrackConversion('lead', { content_name: source });
                    window.open(data.wa_url, '_blank') || (window.location.href = data.wa_url);
                    return;
                }
            } catch (e) {
                console.error('WA redirect error:', e);
            }
        }

        const o = document.getElementById('order-modal-overlay');
        const sourceInput = document.getElementById('order-source');
        const msgInput = document.getElementById('order-message');
        if (sourceInput) sourceInput.value = source;
        if (msgInput) {
            if (customMessage && String(customMessage).trim() !== '') {
                msgInput.value = String(customMessage).trim();
            } else if (typeof source === 'string' && source.indexOf('Produk:') === 0) {
                var prodName = source.replace(/^Produk:\s*/i, '').trim();
                msgInput.value = 'Halo Panca Jaya Equipment, saya membutuhkan penawaran harga & spesifikasi lengkap untuk produk: ' + prodName + '.';
            }
        }
        o.classList.add('active');
        document.body.style.overflow = 'hidden';
        requestOrderGpsLocation(false);
        if (window.innerWidth > 768) {
            setTimeout(() => document.getElementById('order-name')?.focus(), 300);
        }
    }
    function selectOrderTopic(btn, topic) {
        const msgEl = document.getElementById('order-message');
        document.querySelectorAll('.order-chip-btn').forEach(b => b.classList.remove('is-selected'));
        btn.classList.add('is-selected');
        if (msgEl) {
            msgEl.value = 'Halo Panca Jaya Equipment, saya membutuhkan informasi harga & spesifikasi untuk ' + topic + '.';
            msgEl.focus();
        }
    }

    function closeOrderModal() {
        document.getElementById('order-modal-overlay').classList.remove('active');
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeOrderModal(); });

    // Form submit
    document.getElementById('order-form').addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = document.getElementById('order-submit');
        const err = document.getElementById('order-error');
        err.style.display = 'none';

        if (!this.checkValidity()) {
            this.reportValidity();
            return;
        }

        const name = (document.getElementById('order-name')?.value || '').trim();
        const phone = (document.getElementById('order-phone')?.value || '').trim();
        const company = (document.getElementById('order-company')?.value || '').trim();
        const location = (document.getElementById('order-location')?.value || '').trim();
        const message = (document.getElementById('order-message')?.value || '').trim();

        if (!name || !phone || !company || !location || !message) {
            err.textContent = 'Harap isi semua kolom formulir (Nama Lengkap, Telepon/WA, Perusahaan, Lokasi, dan Pesan).';
            err.style.display = 'block';
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Mengirim...';

        const data = new FormData(this);
        if (window.__pjVisitorUid) {
            data.append('visitor_uid', window.__pjVisitorUid);
        }
        window.__pjActionEvent = 'form_submit';

        try {
            const res = await fetch('/request-order', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                body: data,
            });
            const json = await res.json();

            if (json.success && json.wa_url) {
                if (typeof window.__pjTrackConversion === 'function') window.__pjTrackConversion('lead', { content_name: message || 'Order Modal' });
                closeOrderModal();
                this.reset();

                window.pendingWaUrl = null;
                let finalUrl = json.wa_url;

                // Small delay so modal closes first
                setTimeout(() => { window.open(finalUrl, '_blank', 'noopener,noreferrer'); }, 200);
            } else {
                throw new Error(json.message ?? (json.errors ? Object.values(json.errors).flat().join(' ') : 'Terjadi kesalahan.'));
            }
        } catch (ex) {
            err.textContent = ex.message || 'Gagal mengirim. Coba lagi atau hubungi WA langsung.';
            err.style.display = 'block';
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg> Kirim & Lanjut ke WhatsApp';
        }
    });
</script>