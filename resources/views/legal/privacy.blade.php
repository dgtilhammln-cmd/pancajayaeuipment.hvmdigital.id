@extends('layouts.app')

@section('content')

@include('components.page-hero', [
    'pageTitle' => 'Kebijakan Privasi',
    'crumbs'    => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Kebijakan Privasi']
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
    background: #F0FDF4;
    border-left: 3px solid #16A34A;
    padding: 1.25rem 1.5rem;
    margin: 1.75rem 0;
    color: #166534;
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
            <span>Kebijakan Privasi Resmi {{ $comp }}</span>
        </div>

        <div class="legal-content">
            <p><strong>{{ $comp }}</strong> (selanjutnya disebut "Perusahaan", "Kami", atau "PJE") sangat menghargai privasi Anda dan berkomitmen melindungi setiap data pribadi atau informasi bisnis yang Anda percayakan kepada kami.</p>

            <h2>1. Informasi yang Kami Kumpulkan</h2>
            <p>Kami mengumpulkan data ketika Anda mengisi formulir kontak, melakukan permohonan penawaran harga (RFQ), berkonsultasi via WhatsApp, atau melakukan transaksi pengadaan peralatan dengan kami:</p>
            <ul>
                <li><strong>Informasi Kontak:</strong> Nama lengkap, nama bengkel/perusahaan/instansi, alamat email, nomor telepon/WhatsApp, dan alamat pengiriman/instalasi.</li>
                <li><strong>Informasi Kebutuhan Peralatan:</strong> Jenis peralatan bengkel, kapasitas bengkel, spesifikasi teknis yang dibutuhkan, serta lokasi instalasi untuk analisis rekomendasi produk dan layanan purna jual.</li>
                <li><strong>Data Kunjungan Situs:</strong> Data statistik anonim melalui log server (IP address anonim, tipe peramban, halaman yang dikunjungi) semata-mata untuk analitik kinerja dan keamanan situs.</li>
            </ul>

            <h2>2. Penggunaan Informasi</h2>
            <p>Informasi yang terkumpul digunakan untuk tujuan:</p>
            <ul>
                <li>Menyusun rekomendasi produk dan penawaran harga peralatan bengkel.</li>
                <li>Koordinasi pengiriman, jadwal instalasi, dan pelatihan teknis oleh tim kami.</li>
                <li>Layanan purna jual, perawatan berkala, perbaikan, dan penyediaan suku cadang.</li>
                <li>Meningkatkan kualitas pelayanan pelanggan serta keandalan sistem kami.</li>
            </ul>

            <h2>3. Kerahasiaan Data Pelanggan</h2>
            <div class="legal-highlight">
                <strong>Komitmen Kerahasiaan:</strong> Kami tidak pernah menjual, menyewakan, atau menyebarkan data kontak, data pengadaan, maupun informasi bisnis klien kepada pihak ketiga mana pun tanpa persetujuan tertulis resmi.
            </div>

            <h2>4. Keamanan Data</h2>
            <p>Kami menerapkan protokol keamanan data berstandar industri dengan enkripsi SSL/TLS di situs web, akses database terenkripsi, serta pembatasan akses data hanya kepada personel teknis yang berkepentingan langsung dengan proyek Anda.</p>

            <h2>5. Hak Anda atas Data</h2>
            <p>Anda berhak meminta konfirmasi, pembaruan, atau penghapusan data kontak Anda dari database korespondensi kami kapan saja dengan menghubungi kami.</p>

            <h2>6. Kontak Perlindungan Data</h2>
            <p>Jika ada pertanyaan atau permintaan terkait kebijakan privasi ini, silakan hubungi kami:</p>
            <ul>
                <li><strong>Email:</strong> {{ str_ireplace('pancajayaequipment.hvmdigital.id', 'pancajayaequipment.com', $settings['email'] ?? 'info@pancajayaequipment.com') }}</li>
                <li><strong>Telepon / WhatsApp:</strong> {{ $settings['phone'] ?? '0821-3400-0565' }}</li>
                <li><strong>Alamat Kantor:</strong> {{ $settings['address'] ?? 'Jl. Ambengan 1P-Q, Surabaya, Jawa Timur 60272' }}</li>
            </ul>
        </div>
    </div>
</section>

@endsection
