@extends('layouts.app')

@section('content')

@include('components.page-hero', [
    'pageTitle' => 'Syarat & Ketentuan',
    'crumbs'    => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Syarat & Ketentuan']
    ],
    'heroSettingPrefix' => 'global'
])

<style>
.legal-section {
    padding: 4rem 1.5rem 5rem;
    background: #F8FAFC;
    min-height: 60vh;
}
.legal-container {
    max-width: 900px;
    margin: 0 auto;
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    border-radius: 0;
    padding: 3rem 2.5rem;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}
.legal-meta {
    font-size: 0.85rem;
    color: #64748B;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #E2E8F0;
}
.legal-content h2 {
    font-size: 1.35rem;
    font-weight: 700;
    color: #0F172A;
    margin: 2.25rem 0 0.875rem;
    border-left: 3px solid #0084ff;
    padding-left: 0.75rem;
    letter-spacing: -0.01em;
}
.legal-content h3 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0F172A;
    margin: 1.5rem 0 0.65rem;
}
.legal-content p {
    font-size: 0.95rem;
    line-height: 1.8;
    color: #334155;
    margin-bottom: 1.25rem;
}
.legal-content ul, .legal-content ol {
    margin: 0 0 1.25rem;
    padding-left: 1.5rem;
    color: #334155;
    font-size: 0.95rem;
    line-height: 1.8;
}
.legal-content li {
    margin-bottom: 0.5rem;
}
.legal-highlight {
    background: #FEF2F2;
    border-left: 3px solid #0084ff;
    padding: 1.25rem 1.5rem;
    margin: 1.75rem 0;
    color: #0084ff;
    font-size: 0.925rem;
    line-height: 1.7;
}
@media (max-width: 640px) {
    .legal-section { padding: 2.5rem 1rem 3.5rem; }
    .legal-container { padding: 2rem 1.25rem; }
}
</style>

<section class="legal-section">
    <div class="legal-container">
        <div class="legal-meta">
            <span>Terakhir Diperbarui: 30 November 2026</span>
            <span style="margin: 0 0.5rem;">·</span>
            <span>Dokumen Resmi {{ $comp }}</span>
        </div>

        <div class="legal-content">
            <p>Selamat datang di situs resmi <strong>{{ $comp }}</strong> (selanjutnya disebut "Perusahaan", "Kami", atau "PJE"). Dengan mengakses, menelusuri situs ini, atau menggunakan layanan pengadaan peralatan bengkel kami, Anda menyatakan setuju untuk terikat oleh Syarat dan Ketentuan berikut.</p>

            <h2>1. Ruang Lingkup Layanan</h2>
            <p>{{ $comp }} bergerak di bidang distribusi peralatan bengkel otomotif, peralatan teknik, industrial, dan suku cadang, dengan fokus layanan:</p>
            <ul>
                <li>Konsultasi pemilihan dan pengadaan peralatan bengkel (car lift, tyre changer, wheel balancer, spooring, scanner, compressor, car wash, workshop tools).</li>
                <li>Pemasangan/instalasi peralatan bengkel serta pelatihan operasional (training) untuk mekanik.</li>
                <li>Perawatan berkala (maintenance) dan perbaikan (service) peralatan bengkel.</li>
                <li>Penyediaan suku cadang (sparepart) resmi dan aksesori pendukung.</li>
            </ul>

            <h2>2. Penawaran Harga &amp; Pemesanan</h2>
            <p>Semua penawaran harga (quotation) yang diterbitkan melalui situs web, WhatsApp resmi, atau dokumen tercetak berlaku sesuai ketentuan dan masa berlaku yang tertera pada masing-masing penawaran.</p>
            <ul>
                <li>Pengadaan dan instalasi diproses setelah konfirmasi pemesanan (PO / DP) disepakati bersama.</li>
                <li>Jadwal pengiriman dan instalasi di lokasi disepakati bersama dengan mempertimbangkan kesiapan area bengkel.</li>
            </ul>

            <h2>3. Instalasi &amp; Keselamatan Kerja</h2>
            <div class="legal-highlight">
                <strong>Standar Instalasi &amp; Keamanan:</strong> Seluruh tim teknis PJE bekerja sesuai prosedur standar instalasi pabrikan untuk memastikan peralatan bengkel beroperasi aman dan optimal.
            </div>
            <p>Klien berkewajiban menyediakan kesiapan lokasi (lantai beton, sumber daya listrik, dan akses kerja) sebelum tim teknis memulai instalasi di lapangan.</p>

            <h2>4. Garansi &amp; Layanan Purna Jual</h2>
            <p>Kami memberikan jaminan kualitas produk serta dukungan purna jual berupa instalasi, pelatihan, perawatan, perbaikan, dan ketersediaan suku cadang sesuai ketentuan masing-masing produk.</p>

            <h2>5. Hak Kekayaan Intelektual</h2>
            <p>Seluruh materi dalam situs web ini, termasuk logo, teks, grafis, dokumen teknis, gambar armada, dan artikel, merupakan hak milik intelektual {{ $comp }} dan dilindungi undang-undang hak cipta Republik Indonesia.</p>

            <h2>6. Hubungi Kami</h2>
            <p>Untuk pertanyaan mengenai syarat dan ketentuan ini, hubungi kantor kami melalui:</p>
            <ul>
                <li><strong>Email:</strong> {{ str_ireplace('pancajayaequipment.hvmdigital.id', 'pancajayaequipment.com', $settings['email'] ?? 'info@pancajayaequipment.com') }}</li>
                <li><strong>Telepon / WhatsApp:</strong> {{ $settings['phone'] ?? '0821-3400-0565' }}</li>
                <li><strong>Alamat Kantor:</strong> {{ $settings['address'] ?? 'Jl. Ambengan 1P-Q, Surabaya, Jawa Timur 60272' }}</li>
            </ul>
        </div>
    </div>
</section>

@endsection
