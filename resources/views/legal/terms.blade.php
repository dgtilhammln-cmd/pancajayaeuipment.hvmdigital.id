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
    border-left: 3px solid #DC2626;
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
    border-left: 3px solid #DC2626;
    padding: 1.25rem 1.5rem;
    margin: 1.75rem 0;
    color: #991B1B;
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
            <p>Selamat datang di situs resmi <strong>{{ $comp }}</strong> (selanjutnya disebut "Perusahaan", "Kami", atau "MSE"). Dengan mengakses, menelusuri situs ini, atau menggunakan jasa rekayasa kelistrikan dan maintenance transformator kami, Anda menyatakan setuju untuk terikat oleh Syarat dan Ketentuan berikut.</p>

            <h2>1. Ruang Lingkup Layanan</h2>
            <p>{{ $comp }} bergerak di bidang kontraktor rekayasa kelistrikan tegangan menengah dan tinggi, dengan fokus layanan:</p>
            <ul>
                <li>Filtrasi, dehidrasi, degasifikasi, dan rekondisi minyak transformator online (tanpa padam) maupun offline.</li>
                <li>Pengujian laboratorium minyak trafo (DGA, tegangan tembus, kadar air, interfacial tension, keasaman).</li>
                <li>Testing, commissioning, dan overhaul gardu induk serta peralatan switchgear.</li>
                <li>Pekerjaan konstruksi mekanikal dan elektrikal (M&amp;E) industri.</li>
            </ul>

            <h2>2. Penawaran Harga &amp; Kontrak Kerja</h2>
            <p>Semua penawaran teknis dan komersial (quotation) yang diterbitkan melalui situs web, email resmi, atau dokumen tercetak berlaku selama jangka waktu yang tertera pada masing-masing penawaran.</p>
            <ul>
                <li>Pekerjaan resmi dimulai setelah penerbitan Surat Pesanan Kerja (PO / SPK) atau penandatanganan kontrak bersama.</li>
                <li>Jadwal pelaksanaan di lapangan disepakati bersama dengan mempertimbangkan kondisi operasional jaringan dan perizinan terkait.</li>
            </ul>

            <h2>3. Keselamatan Kerja (K3 &amp; HSE)</h2>
            <div class="legal-highlight">
                <strong>Standar HSE Mutlak:</strong> Seluruh personel MSE memegang sertifikasi K3 resmi dan bekerja sesuai protokol ISO 45001:2018, ISO 9001:2015, dan ISO 14001:2015 demi mewujudkan Zero Accident di lokasi kerja.
            </div>
            <p>Klien berkewajiban menyediakan akses aman, izin kerja (Working Permit), dan informasi kondisi gardu atau instalasi listrik sebelum pekerjaan dimulai di lapangan.</p>

            <h2>4. Garansi &amp; Jaminan Kualitas</h2>
            <p>Kami menjamin mutu pelaksanaan pekerjaan teknis sesuai standar internasional (IEEE, IEC, ASTM, SPLN) serta parameter uji kelayakan yang disepakati dalam spesifikasi teknis.</p>

            <h2>5. Hak Kekayaan Intelektual</h2>
            <p>Seluruh materi dalam situs web ini, termasuk logo, teks, grafis, dokumen teknis, gambar armada, dan artikel, merupakan hak milik intelektual {{ $comp }} dan dilindungi undang-undang hak cipta Republik Indonesia.</p>

            <h2>6. Hubungi Kami</h2>
            <p>Untuk pertanyaan mengenai syarat dan ketentuan ini, hubungi kantor kami melalui:</p>
            <ul>
                <li><strong>Email:</strong> {{ $settings['email'] ?? 'info@pancajayaequipment.hvmdigital.id' }}</li>
                <li><strong>Telepon / WhatsApp:</strong> {{ $settings['phone'] ?? '0821-3400-0565' }}</li>
                <li><strong>Alamat Kantor:</strong> {{ $settings['address'] ?? 'Jl. Ambengan 1P-Q, Surabaya, Jawa Timur 60272' }}</li>
            </ul>
        </div>
    </div>
</section>

@endsection
