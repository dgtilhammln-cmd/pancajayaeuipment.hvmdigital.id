{{-- ═════════════════════════════════════════════════════════════════════
GEOMETRIC INDUSTRIAL FOOTER COMPONENT
100% Matches Reference Design (Map Embed + Red CTA + Industrial Body + Red Bottom Bar)
═════════════════════════════════════════════════════════════════════ --}}
@php
    $s = \App\Models\Setting::getAllAsArray();
    $companyName = $s['company_name'] ?? 'Panca Jaya Equipment';

    // 1. Google Maps Embed URL (Jl. Ambengan 1P-Q, Surabaya)
    $mapsEmbed = !empty($s['maps_embed']) ? $s['maps_embed'] : 'https://www.google.com/maps?q=-7.2559626,112.7495876&hl=id&z=17&output=embed';
    $mapsHeight = !empty($s['footer_maps_height']) ? (int) $s['footer_maps_height'] : 480;
    $mapsFilter = $s['footer_maps_filter'] ?? 'grayscale';

    // 2. Red Floating CTA Banner
    $ctaTitle = !empty($s['footer_cta_title']) ? $s['footer_cta_title'] : 'Hubungi Kami untuk Konsultasi Gratis & Penawaran Harga';
    $ctaPhone = !empty($s['footer_cta_phone']) ? $s['footer_cta_phone'] : (!empty($s['phone']) ? $s['phone'] : '+62 821-3400-0565');
    $ctaEmailRaw = !empty($s['footer_cta_email']) ? $s['footer_cta_email'] : (!empty($s['email']) ? $s['email'] : 'info@pancajayaequipment.com');
    $ctaEmail = str_ireplace('pancajayaequipment.hvmdigital.id', 'pancajayaequipment.com', $ctaEmailRaw);

    // WA Setting
    $wa = \App\Models\WaSetting::primary() ?? \App\Models\WaSetting::where('is_active', true)->first();
    $waNumber = $wa?->nomor_wa ?? ($s['company_whatsapp'] ?? ($s['phone'] ?? '6282134000565'));
    $cleanWa = preg_replace('/[^0-9]/', '', $waNumber);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $displayPhone = preg_replace('/^62(\d{3})(\d{4})(\d+)$/', '+62 $1-$2-$3', $cleanWa) ?: ('+' . $cleanWa);
    $defaultWaUrl = 'https://wa.me/' . $cleanWa . '?text=' . urlencode('Halo Panca Jaya Equipment, saya ingin konsultasi peralatan bengkel.');
    $ctaWaUrl = !empty($s['footer_cta_wa_url']) ? $s['footer_cta_wa_url'] : $defaultWaUrl;
    $ctaWaLabel = !empty($s['footer_cta_wa_label']) ? $s['footer_cta_wa_label'] : 'WHATSAPP';

    $ctaEmailUrl = (!empty($s['footer_cta_email_url']) && !str_contains($s['footer_cta_email_url'], 'mse.co.id')) ? $s['footer_cta_email_url'] : ('mailto:' . $ctaEmail);
    $ctaEmailLabel = !empty($s['footer_cta_email_label']) ? $s['footer_cta_email_label'] : 'EMAIL';
    $ctaBg = !empty($s['footer_cta_bg']) ? $s['footer_cta_bg'] : '#0084ff';

    // 3. Col 1: Brand, Bio, Socials, Engineer
    $footerLogo = !empty($s['footer_logo']) ? $s['footer_logo'] : (!empty($s['logo']) ? $s['logo'] : 'images/footer-logo-mse.png');
    $footerBio = !empty($s['footer_brand_bio']) ? $s['footer_brand_bio'] : (!empty($s['footer_desc']) ? $s['footer_desc'] : "Distributor peralatan bengkel otomotif, peralatan teknik, industrial, dan suku cadang terpercaya di Indonesia sejak 2004.");

    // Centralized Social Media (max 4, synced with Navbar)
    $candidateSocials = [
        [
            'type'  => 'wa',
            'title' => 'WhatsApp',
            'show'  => ($s['show_social_wa'] ?? '1') === '1',
            'url'   => $wa?->nomor_wa ? ('https://wa.me/' . $cleanWa) : ($s['footer_social_wa'] ?? ($s['company_whatsapp'] ?? ('https://wa.me/' . $cleanWa))),
        ],
        [
            'type'  => 'instagram',
            'title' => 'Instagram',
            'show'  => ($s['show_social_ig'] ?? '1') === '1',
            'url'   => $s['footer_social_ig'] ?? ($s['instagram'] ?? 'https://instagram.com/pje_sby'),
        ],
        [
            'type'  => 'tiktok',
            'title' => 'TikTok',
            'show'  => ($s['show_social_tiktok'] ?? '1') === '1',
            'url'   => $s['footer_social_tiktok'] ?? ($s['tiktok'] ?? 'https://tiktok.com/@pancajayaequipment'),
        ],
        [
            'type'  => 'facebook',
            'title' => 'Facebook',
            'show'  => ($s['show_social_fb'] ?? '0') === '1',
            'url'   => $s['footer_social_fb'] ?? ($s['facebook'] ?? ''),
        ],
        [
            'type'  => 'linkedin',
            'title' => 'LinkedIn',
            'show'  => ($s['show_social_linkedin'] ?? '0') === '1',
            'url'   => $s['footer_social_linkedin'] ?? ($s['linkedin'] ?? ''),
        ],
        [
            'type'  => 'youtube',
            'title' => 'YouTube',
            'show'  => ($s['show_social_youtube'] ?? '0') === '1',
            'url'   => $s['footer_social_youtube'] ?? ($s['youtube'] ?? ''),
        ],
        [
            'type'  => 'twitter',
            'title' => 'X (Twitter)',
            'show'  => ($s['show_social_twitter'] ?? '0') === '1',
            'url'   => $s['footer_social_twitter'] ?? ($s['twitter'] ?? ''),
        ],
    ];

    $activeSosmedList = [];
    foreach ($candidateSocials as $soc) {
        if ($soc['show'] && !empty(trim($soc['url'] ?? ''))) {
            $formattedUrl = $soc['url'];
            if ($soc['type'] === 'wa') {
                if (!str_starts_with($formattedUrl, 'http')) {
                    $cWa = preg_replace('/[^0-9]/', '', $formattedUrl);
                    if (str_starts_with($cWa, '0')) { $cWa = '62' . substr($cWa, 1); }
                    $formattedUrl = 'https://wa.me/' . $cWa;
                }
            }
            $soc['href'] = $formattedUrl;
            $activeSosmedList[] = $soc;
            if (count($activeSosmedList) >= 4) {
                break;
            }
        }
    }

    $engineerImg = !empty($s['footer_engineer_image']) ? $s['footer_engineer_image'] : 'images/footer-engineer-transparent.png';
    $showEngineer = ($s['footer_engineer_show'] ?? '1') === '1';

    // 4. Columns: Useful Links & Quick Services (Bahasa Indonesia & Canonical URLs)
    $col1Title = !empty($s['footer_col_1_title']) ? $s['footer_col_1_title'] : 'Akses Cepat';
    $defaultCol1Raw = "Tentang Kami | /about\nKatalog Produk | /product\nGaleri Proyek | /gallery\nPeralatan Kerja | /equipment\nArtikel & Berita | /articles\nHubungi Kami | /contact";
    $col1Raw = !empty($s['footer_col_1_links']) ? $s['footer_col_1_links'] : $defaultCol1Raw;
    if (!str_contains(strtolower($col1Raw), 'equipment')) {
        $col1Raw .= "\nPeralatan Kerja | /equipment";
    }

    $col2Title = !empty($s['footer_col_2_title']) ? $s['footer_col_2_title'] : 'Kategori Utama';
    $defaultCol2Raw = "Two Post Lift | /products/two-post-lift-556588\nFour Post Lift | /products/four-post-lift-556594\nMesin Pembuka Ban | /products/mesin-pembuka-ban-tyre-changer-556669\nMesin Balancing | /products/mesin-balancing-wheel-balancer-556657\nMesin Spooring | /products/mesin-spooring-wheel-alignment-556680";
    $col2Raw = (!empty($s['footer_col_2_links']) && str_contains($s['footer_col_2_links'], '/products/'))
        ? $s['footer_col_2_links']
        : $defaultCol2Raw;

    // Helper parser for link lists
    $parseLinks = function ($text) {
        $lines = explode("\n", str_replace("\r", "", (string) $text));
        $res = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if (!$line)
                continue;
            $parts = explode('|', $line, 2);
            $lbl = trim(ltrim(trim($parts[0]), '-'));
            $url = isset($parts[1]) ? trim($parts[1]) : '#';
            $res[] = ['label' => $lbl, 'url' => $url];
        }
        return $res;
    };
    $col1Links = $parseLinks($col1Raw);
    $col2Links = $parseLinks($col2Raw);

    // 5. Column 4: Contact Info
    $col3Title = !empty($s['footer_col_3_title']) ? $s['footer_col_3_title'] : 'Kontak & Lokasi';
    $contactAddress = !empty($s['footer_contact_address']) ? $s['footer_contact_address'] : (!empty($s['address_full']) ? $s['address_full'] : 'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah, Kel. Ketabang, Kec. Genteng, Surabaya 60272, Jawa Timur');
    $contactHours = !empty($s['footer_contact_hours']) ? $s['footer_contact_hours'] : "Senin - Jumat: 08:00 - 17:00 WIB\nSabtu: 08:00 - 15:00 WIB";

    // 6. Footer Colors & Bottom Bar
    $footerBgColor = !empty($s['footer_bg_color']) ? $s['footer_bg_color'] : '#FFFFFF';
    $bottomBgColor = !empty($s['footer_bottom_bg']) ? $s['footer_bottom_bg'] : '#0084ff';
    $footerCopyright = !empty($s['footer_copyright']) ? $s['footer_copyright'] : ('© 2004-' . date('Y') . ' Panca Jaya Equipment (PJE Group). All rights reserved.');

    $defaultBottomLinks = "Syarat & Ketentuan | /terms-and-conditions\nKebijakan Privasi | /privacy-policy\nHubungi Kami | /contact";
    $bottomLinksRaw = !empty($s['footer_bottom_links']) ? $s['footer_bottom_links'] : $defaultBottomLinks;
    $bottomLinks = $parseLinks($bottomLinksRaw);

    // Clean phone for tel link
    $cleanCtaPhone = preg_replace('/[^0-9+]/', '', $ctaPhone);
@endphp

<style>
    /* ══════════════════════════════════════════════════
       MSE GEOMETRIC INDUSTRIAL FOOTER STYLES
       ══════════════════════════════════════════════════ */
    .mse-footer-wrapper {
        position: relative;
        width: 100%;
        background:
            {{ $footerBgColor }}
        ;
        overflow: hidden;
        font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    /* ── 1. GOOGLE MAPS EMBED ───────────────────────── */
    .mse-footer-map-wrap {
        width: 100%;
        height: {{ max(480, (int) $mapsHeight) }}px;
        min-height: 450px;
        position: relative;
        background: #1E293B;
        overflow: hidden;
        z-index: 1;
    }

    .mse-footer-map-iframe {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
        @if($mapsFilter === 'grayscale')
            filter: grayscale(100%) contrast(92%) brightness(96%);
        @endif
    }

    /* ── 2. TRANSITION WINGS & FLOATING RED CTA (Identik 100% Image 2) ─────── */
    .mse-footer-transition-wrap {
        position: relative;
        width: 100%;
        z-index: 20;
        margin-top: -85px;
        /* Floats bottom of banner smoothly over Google Maps with ample visible map above */
    }

    /* Industrial Angled Wings Cutout rising from the black footer behind the lower half of banner */
    .mse-footer-angled-backdrop {
        position: absolute;
        top: 85px;
        /* Starts ~60% down the banner - NO BLACK ROOF ABOVE BANNER! */
        bottom: 0;
        left: 0;
        right: 0;
        background: {{ $footerBgColor }};
        -webkit-clip-path: polygon(0 38px, 6% 0, 94% 0, 100% 38px, 100% 100%, 0 100%);
        clip-path: polygon(0 38px, 6% 0, 94% 0, 100% 38px, 100% 100%, 0 100%);
        z-index: 1;
        pointer-events: none;
    }

    .mse-footer-cta-container {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 1.25rem;
        position: relative;
        z-index: 5;
    }

    /* Floating CTA Box - Curved */
    .mse-footer-cta-banner {
        background: linear-gradient(135deg, {{ $ctaBg }} 0%, #0066CC 100%);
        border-radius: 22px;
        padding: 2.25rem 3.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
        box-shadow: 0 18px 40px rgba(0, 132, 255, 0.25);
        position: relative;
        z-index: 10;
        min-height: 145px;
    }

    .mse-footer-cta-left {
        display: flex;
        align-items: center;
        gap: 1.75rem;
        flex: 1;
    }

    /* Circle Phone Icon Badge */
    .mse-footer-cta-icon-circle {
        width: 62px;
        height: 62px;
        border: 2.5px solid #FFFFFF;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .mse-footer-cta-banner:hover .mse-footer-cta-icon-circle {
        transform: scale(1.06) rotate(-6deg);
    }

    .mse-footer-cta-info {
        display: flex;
        flex-direction: column;
    }

    .mse-footer-cta-title {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(1.25rem, 2.3vw, 1.55rem);
        font-weight: 700;
        color: #ffffff;
        line-height: 1.28;
        margin: 0 0 0.65rem 0;
        letter-spacing: -0.01em;
    }

    .mse-footer-cta-contacts {
        display: flex;
        align-items: center;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .mse-footer-cta-contact-link {
        font-family: 'Montserrat', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.92rem;
        transition: opacity 0.2s;
    }

    .mse-footer-cta-contact-link:hover {
        opacity: 0.85;
    }

    /* CTA Buttons Right */
    .mse-footer-cta-right {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-shrink: 0;
    }

    .mse-footer-pill-btn {
        font-family: 'Montserrat', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.82rem 1.85rem;
        border-radius: 9999px;
        font-weight: 700;
        font-size: 0.82rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        white-space: nowrap;
    }

    /* WhatsApp Button - White Pill */
    .mse-footer-btn-wa {
        background: #FFFFFF;
        color: #0F172A;
        border: 2px solid #FFFFFF;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.14);
    }

    .mse-footer-btn-wa:hover {
        background: #F8FAFC;
        border-color: #F8FAFC;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
        color: #0066CC;
    }

    /* Email Button - White Outline Pill */
    .mse-footer-btn-email {
        background: transparent;
        color: #ffffff;
        border: 1.8px solid #ffffff;
    }

    .mse-footer-btn-email:hover {
        background: #ffffff;
        color: {{ $ctaBg }};
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(255, 255, 255, 0.25);
    }

    /* ── 3. FOOTER MAIN BODY (4 COLUMNS) ────────────── */
    .mse-footer-body {
        background: {{ $footerBgColor }};
        color: #94A3B8;
        padding: 2.5rem 1.25rem 5rem;
        position: relative;
    }

    .mse-footer-container {
        max-width: 1080px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.45fr 1fr 1fr 1.35fr;
        gap: 3.5rem;
        position: relative;
        align-items: start;
    }

    /* Col 1: Brand & Bio */
    .mse-footer-col-brand {
        position: relative;
    }

    .mse-footer-logo-wrap {
        display: block;
        margin-bottom: 1.35rem;
    }

    .mse-footer-logo-img {
        max-width: 52px;
        max-height: 52px;
        object-fit: contain;
        display: block;
        border-radius: 4px;
    }

    .mse-footer-logo-box {
        width: 48px;
        height: 48px;
        border: 2px solid #0084ff;
        background: #FFFFFF;
        color: #0084ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        letter-spacing: -0.05em;
        border-radius: 4px;
    }

    .mse-footer-bio {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.875rem;
        line-height: 1.7;
        color: #475569;
        margin: 0 0 1.5rem 0;
        max-width: 320px;
        font-weight: 400;
    }

    .mse-footer-socials {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 1rem;
    }

    .mse-footer-soc-circle {
        width: 38px;
        height: 38px;
        border: 1.5px solid #CBD5E1;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0F172A;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .mse-footer-soc-circle:hover {
        border-color: #0084ff;
        background: #0084ff;
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 132, 255, 0.35);
    }

    /* Cutout Lady Engineer Photo */
    .mse-footer-engineer-wrap {
        position: absolute;
        bottom: -72px;
        left: -32px;
        width: 145px;
        pointer-events: none;
        z-index: 15;
    }

    .mse-footer-engineer-img {
        width: 100%;
        height: auto;
        display: block;
        filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.6));
    }

    /* Col Headings */
    .mse-footer-col-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 1.5rem 0;
        letter-spacing: -0.01em;
    }

    /* Links Lists */
    .mse-footer-link-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .mse-footer-link-list a {
        font-family: 'Montserrat', sans-serif;
        color: #475569;
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
        display: inline-block;
    }

    .mse-footer-link-list a:hover {
        color: #0084ff;
        transform: translateX(4px);
    }

    /* Col 4: Contact Info Details */
    .mse-footer-contact-row {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
        margin-bottom: 1.15rem;
        font-size: 0.875rem;
        align-items: flex-start;
    }

    .mse-footer-contact-lbl {
        font-family: 'Montserrat', sans-serif;
        color: #64748B;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .mse-footer-contact-val {
        font-family: 'Montserrat', sans-serif;
        color: #0F172A;
        font-weight: 500;
        font-size: 0.875rem;
        line-height: 1.65;
        word-break: break-word;
    }

    .mse-footer-mini-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-top: 0.45rem;
        padding: 0.32rem 0.72rem;
        border-radius: 8px;
        border: 1px solid #E2E8F0;
        background: #F8FAFC;
        color: #334155;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.72rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .mse-footer-mini-btn:hover {
        border-color: #0084FF;
        background: #EFF6FF;
        color: #0084FF;
        transform: translateY(-1px);
    }

    /* ── 4. FOOTER BOTTOM RED BAR ───────────────────── */
    .mse-footer-bottom-bar {
        background: {{ $bottomBgColor }};
        color: #ffffff;
        padding: 1.15rem 1.25rem;
        position: relative;
        z-index: 10;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .mse-footer-bottom-container {
        max-width: 1080px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        position: relative;
    }

    .mse-footer-copyright {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.825rem;
        font-weight: 500;
        color: #ffffff;
        letter-spacing: 0.01em;
    }

    .mse-footer-bottom-right-wrap {
        display: flex;
        align-items: center;
        gap: 2rem;
    }

    .mse-footer-legal-links {
        display: flex;
        align-items: center;
        gap: 1.75rem;
    }

    .mse-footer-legal-links a {
        font-family: 'Montserrat', sans-serif;
        color: #ffffff;
        font-size: 0.825rem;
        font-weight: 500;
        text-decoration: none;
        transition: opacity 0.2s;
        white-space: nowrap;
    }

    .mse-footer-legal-links a:hover {
        opacity: 0.85;
        text-decoration: underline;
    }

    /* Floating Scroll To Top Circle Button */
    .mse-footer-backtop {
        width: 44px;
        height: 44px;
        background: #0084ff;
        border: 2px solid rgba(255, 255, 255, 0.45);
        border-radius: 50%;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        flex-shrink: 0;
    }

    .mse-footer-backtop:hover {
        background: #0084ff;
        border-color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
    }

    /* ══════════════════════════════════════════════════
       RESPONSIVE MOBILE FRIENDLY
       ══════════════════════════════════════════════════ */
    @media (max-width: 1024px) {
        .mse-footer-container {
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }

        .mse-footer-engineer-wrap {
            display: none;
            /* Hide cutout on mid & small screens to preserve pristine mobile UX */
        }
    }

    @media (max-width: 860px) {
        .mse-footer-map-wrap {
            height: 380px !important;
            min-height: 350px !important;
        }

        .mse-footer-transition-wrap {
            margin-top: -65px;
        }

        .mse-footer-angled-backdrop {
            display: none;
        }

        .mse-footer-cta-banner {
            flex-direction: column;
            align-items: stretch;
            padding: 1.45rem 1.25rem;
            margin-top: 0;
            gap: 1.25rem;
            border-radius: 0;
        }

        .mse-footer-cta-left {
            flex-direction: row;
            align-items: center;
            gap: 1rem;
            width: 100%;
        }

        .mse-footer-cta-icon-circle {
            width: 50px;
            height: 50px;
            min-width: 50px;
            border-width: 2px;
            flex-shrink: 0;
        }

        .mse-footer-cta-icon-circle svg {
            width: 22px;
            height: 22px;
        }

        .mse-footer-cta-info {
            flex: 1;
            min-width: 0;
        }

        .mse-footer-cta-title {
            font-size: clamp(0.95rem, 3.8vw, 1.12rem);
            font-weight: 700;
            line-height: 1.25;
            margin: 0;
            letter-spacing: -0.01em;
        }

        .mse-footer-cta-contacts {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.65rem;
        }

        .mse-footer-cta-right {
            width: 100%;
            flex-direction: column;
            gap: 0.75rem;
        }

        .mse-footer-pill-btn {
            width: 100%;
            justify-content: center;
            padding: 0.85rem 1.25rem;
            font-weight: 700;
        }

        .mse-footer-body {
            padding: 2.5rem 1.25rem 3.5rem;
        }
    }

    @media (max-width: 640px) {
        .mse-footer-container {
            grid-template-columns: 1fr;
            gap: 2.25rem;
        }

        .mse-footer-bottom-container {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 1.25rem;
        }

        .mse-footer-bottom-right-wrap {
            flex-direction: column;
            gap: 1.25rem;
            width: 100%;
        }

        .mse-footer-legal-links {
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem 1.25rem;
        }
    }
</style>

{{-- ══════════════════════════════════════════════════
HTML MARKUP — INDUSTRIAL FOOTER
══════════════════════════════════════════════════ --}}
<footer class="mse-footer-wrapper" role="contentinfo">

    {{-- 1. Full-Width Google Maps Embed (Lazy Loaded on Scroll) --}}
    <div class="mse-footer-map-wrap" id="mse-footer-map-container">
        <iframe data-src="{{ $mapsEmbed }}" class="mse-footer-map-iframe" loading="lazy" allowfullscreen
            referrerpolicy="no-referrer-when-downgrade" title="Lokasi Kantor {{ $companyName }}"></iframe>
    </div>
    <script>
    (function(){
        const mapWrap = document.getElementById('mse-footer-map-container');
        if (!mapWrap) return;
        const iframe = mapWrap.querySelector('iframe');
        if (!iframe) return;
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (iframe.dataset.src) {
                            iframe.src = iframe.dataset.src;
                            iframe.removeAttribute('data-src');
                        }
                        obs.unobserve(mapWrap);
                    }
                });
            }, { rootMargin: '300px' });
            observer.observe(mapWrap);
        } else {
            iframe.src = iframe.dataset.src;
        }
    })();
    </script>

    {{-- 2. Transition Bridge & Red Industrial Floating CTA Banner (Identik 100% Image 2) --}}
    @if(($s['section_show_footer_cta'] ?? '1') === '1')
        <div class="mse-footer-transition-wrap">
            {{-- The Black Angled Shape Wings behind/below the banner --}}
            <div class="mse-footer-angled-backdrop"></div>

            <div class="mse-footer-cta-container">
                <div class="mse-footer-cta-banner">
                    {{-- Left: Circle Phone Badge + Title + Contacts --}}
                    <div class="mse-footer-cta-left">
                        <div class="mse-footer-cta-icon-circle">
                            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.5 12.05a19.79 19.79 0 01-3.07-8.67A2 2 0 012.41 1.5h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 9.4a16 16 0 006.69 6.69l1.27-.76a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
                            </svg>
                        </div>
                        <div class="mse-footer-cta-info">
                            <p class="mse-footer-cta-title" style="margin:0;">
                                @if(str_contains($ctaTitle, 'dan Informasi'))
                                    {!! str_replace('dan Informasi', '<br>dan Informasi', e($ctaTitle)) !!}
                                @else
                                    {{ $ctaTitle }}
                                @endif
                            </p>

                        </div>
                    </div>

                    {{-- Right: WhatsApp Pill & Email Pill --}}
                    <div class="mse-footer-cta-right">
                        <a href="{{ $ctaWaUrl }}" target="_blank" rel="noopener"
                            class="mse-footer-pill-btn mse-footer-btn-wa">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            <span>{{ $ctaWaLabel }}</span>
                        </a>
                        <a href="{{ $ctaEmailUrl }}" class="mse-footer-pill-btn mse-footer-btn-email">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,12 2,6" />
                            </svg>
                            <span>{{ $ctaEmailLabel }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- 3. Main Footer Body (4 Columns) --}}
    <div class="mse-footer-body">
        <div class="mse-footer-container">

            {{-- Column 1: Brand & Bio & Socials --}}
            <div class="mse-footer-col mse-footer-col-brand">
                <a href="{{ route('home') }}" class="mse-footer-logo-wrap" title="{{ $companyName }}">
                    @if(!empty($footerLogo))
                        <img src="{{ Str::startsWith($footerLogo, ['http', 'images/', 'storage/']) ? asset($footerLogo) : asset('storage/' . $footerLogo) }}"
                            alt="{{ $companyName }}" class="mse-footer-logo-img">
                    @else
                        <div class="mse-footer-logo-box">
                            <span>MSE</span>
                        </div>
                    @endif
                </a>

                <p class="mse-footer-bio">
                    {{ $footerBio }}
                </p>

                <div class="mse-footer-socials">
                    @foreach($activeSosmedList as $soc)
                        <a href="{{ $soc['href'] }}" class="mse-footer-soc-circle" title="{{ $soc['title'] }}" target="_blank" rel="noopener">
                            @if($soc['type'] === 'wa')
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            @elseif($soc['type'] === 'instagram')
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            @elseif($soc['type'] === 'tiktok')
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64c.29 0 .58.04.85.12V9.4a6.33 6.33 0 00-1-.08A6.34 6.34 0 003 15.66a6.34 6.34 0 0010.82 4.48 6.34 6.34 0 001.88-4.48V8.78a8.18 8.18 0 004.89 1.62v-3.71z"/></svg>
                            @elseif($soc['type'] === 'facebook')
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            @elseif($soc['type'] === 'linkedin')
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            @elseif($soc['type'] === 'youtube')
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            @elseif($soc['type'] === 'twitter')
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            @endif
                        </a>
                    @endforeach
                </div>


            </div>

            {{-- Column 2: Useful Links --}}
            <div class="mse-footer-col">
                <p class="mse-footer-col-title">{{ $col1Title }}</p>
                <ul class="mse-footer-link-list">
                    @foreach($col1Links as $lnk)
                        <li><a href="{{ $lnk['url'] }}">- {{ $lnk['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            {{-- Column 3: Quick Services --}}
            <div class="mse-footer-col">
                <p class="mse-footer-col-title">{{ $col2Title }}</p>
                <ul class="mse-footer-link-list">
                    @foreach($col2Links as $lnk)
                        <li><a href="{{ $lnk['url'] }}">- {{ $lnk['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            {{-- Column 4: Contact Info --}}
            <div class="mse-footer-col mse-footer-col-contact">
                <p class="mse-footer-col-title">{{ $col3Title }}</p>

                <div class="mse-footer-contact-row">
                    <div class="mse-footer-contact-lbl">Telepon / WhatsApp</div>
                    <div class="mse-footer-contact-val">
                        <a href="tel:+{{ $cleanWa }}" style="color:#0F172A; text-decoration:none; font-weight:700; white-space:nowrap;" data-track="phone">{{ $displayPhone }}</a>
                        <div>
                            <a href="{{ route('contact') }}" class="mse-footer-mini-btn">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" />
                                </svg>
                                Halaman Kontak &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mse-footer-contact-row">
                    <div class="mse-footer-contact-lbl">Alamat</div>
                    <div class="mse-footer-contact-val">
                        {{ $contactAddress }}
                        <div>
                            <a href="https://maps.google.com/maps?ll=-7.255963,112.749588&z=17&t=m&hl=id&gl=US&mapclient=embed&q=7%C2%B015%2721.5%22S%20112%C2%B044%2758.5%22E%20-7.255963%2C%20112.749588@-7.255962599999999,112.7495876"
                               target="_blank" rel="noopener noreferrer" class="mse-footer-mini-btn">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <circle cx="12" cy="11" r="3" />
                                </svg>
                                Buka via Maps &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- 4. Footer Bottom Red Bar --}}
    <div class="mse-footer-bottom-bar">
        <div class="mse-footer-bottom-container">
            <div class="mse-footer-copyright">
                {{ $footerCopyright }}
                <span class="mse-footer-hvm-credit" style="display:inline-block; margin-left: 8px; opacity: 0.95;">
                    | <a href="https://hvm-digital.id/layanan/jasa-website/jasa-pembuatan-website-surabaya" target="_blank" rel="noopener" style="color: #ffffff; text-decoration: underline;" title="Jasa Pembuatan Website Surabaya">HVM Digital | Jasa Pembuatan Website Surabaya</a>
                </span>
            </div>

            <div class="mse-footer-bottom-right-wrap">
                <div class="mse-footer-legal-links">
                    @foreach($bottomLinks as $bl)
                        <a href="{{ $bl['url'] }}">{{ $bl['label'] }}</a>
                    @endforeach
                </div>


            </div>
        </div>
    </div>

</footer>