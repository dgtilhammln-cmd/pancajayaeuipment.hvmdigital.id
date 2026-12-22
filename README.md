# Panca Jaya Equipment — Web Platform & CMS

Platform web resmi **Panca Jaya Equipment** (Distributor Peralatan Bengkel Otomotif sejak 2004, Surabaya) berbasis **Laravel 13.x (PHP 8.3+)**, MySQL, dan Blade.

---

## 1. Tech Stack

| Komponen | Detail |
|---|---|
| **Framework** | Laravel 13.x (`laravel/framework ^13.7`), PHP `^8.3` |
| **Database** | MySQL (production) |
| **Frontend** | Blade + Vanilla CSS/JS, font `Montserrat`, WebP assets |
| **Image Processing** | `intervention/image 4.0` + PHP GD (auto WebP conversion) |
| **Export & Sitemap** | `barryvdh/laravel-dompdf`, `maatwebsite/excel`, `spatie/laravel-sitemap` |
| **Server / Hosting** | Apache / LiteSpeed (`.htaccess` di `public/`) |

---

## 2. Arsitektur & Fitur Utama

### A. Katalog Produk & URL Compatibility
- **Katalog Utama:** `/product` dan `/products` (menampilkan seluruh produk aktif dengan filter kategori, 7 Skenario Usaha, dan Smart Search).
- **Detail Produk:** `/product/{slug}` — foto produk `1:1` (aset HD studio di `public/images/catalog-hd/{slug}.png` sebagai slide utama + gambar asli di `storage/services/pje/` sebagai slide berikutnya untuk menjaga indeks SEO lama), spesifikasi teknis, FAQ tersinkron dengan JSON-LD `Product` schema, serta produk sejenis & artikel terkait.
- **Kategori:** `/products/{slug}` (mendukung URL kategori lama agar peringkat SEO tetap utuh).

### B. Smart Search "Bahasa Bengkel" & 7 Skenario Usaha
- **Service:** `App\Services\ProductSmartSearchService`
- Mencocokkan istilah lapangan bengkel (*"alat kuras oli matic"*, *"mesin tes bospom"*, *"lift 2 tiang"*) terhadap `name`, `slug`, `search_aliases`, dan `business_scenarios`.
- Pencarian dengan 0 hasil dicatat ke tabel `search_logs` untuk evaluasi admin dan menampilkan CTA WhatsApp otomatis.
- **Artisan Command:**
  ```bash
  php artisan products:seed-workshop-aliases
  ```

### C. Konsultan Kebutuhan Bengkel (`/konsultan-bengkel`)
- **Controller:** `App\Http\Controllers\WorkshopConsultantController`
- **View:** `resources/views/consultant/index.blade.php` (gaya iOS segmented control, mendukung input `Custom` untuk tinggi plafon, daya listrik, jumlah bay, dan kata kunci alat).
- Merekomendasikan produk katalog sesuai jenis usaha, tinggi plafon (aturan clearance *Clear Base* vs *Base Frame / Scissor Lift*), daya listrik, dan skala bay + catatan teknis singkat dan tombol konsultasi WA.

### D. Artikel & SEO / AEO / GEO
- **Halaman:** `/articles` dan `/articles/{slug}`
- **Model & Controller:** `App\Models\Article`, `App\Http\Controllers\Admin\AdminArticleController`
- Mendukung kolom terpisah `excerpt` (deskripsi singkat) dan `key_summary` (kotak **Ringkasan Utama**), TOC otomatis, FAQ schema, hotlink image cleaner ke WebP lokal, serta JSON-LD terpusat di `resources/views/components/seo.blade.php`.
- **Integrasi Google & Meta Ads:** `Google Search Console`, `GA4`, `Google Tag Manager` (`<head>` + `<body>` `<noscript>`), `Meta Pixel ID`, dan `Google Ads Tag (AW-XXXX)` + `Conversion Label` dikelola di `/admin/settings` tab **SEO & Head Scripts** (1 script `gtag.js` terpadu anti-konflik) serta otomatis mengirim event `ViewContent` di detail produk dan `Lead` saat klik WA/form kontak.
- **Endpoint Teknis:** `/sitemap.xml`, `/robots.txt`, `/llms.txt`.

### E. WhatsApp Auto-Rotation, Leads Tracker, Analytics & Smart UX Journey
- **Auto-Rotasi Marketing:** Pengaturan nomor WA di `/admin/wa-settings` merotasi lead antar tim marketing secara bergilir dan mencatat tujuan marketing ke `/admin/leads`.
- **Analytics & Peta:** `/admin/analytics` mencatat pageview, klik WA/telepon/email, sumber AI (`ai_visit`), serta lokasi kota.
- **Smart Visitor UX & Journey (`visitor_journeys`):**
  - Merekam `visitor_uid`, tipe device (`Mobile`/`Desktop`/`Tablet`), browser/OS, sumber masuk (`Google`, `Instagram`, `AI Search`, `Direct`), durasi aktif per halaman (jeda otomatis saat tab tidak aktif), dan scroll depth (`%`) via 1 request `fetch(..., { keepalive: true })` saat berpindah/keluar halaman (*zero polling*).
  - **Auto-Clean Fleksibel:** Retensi data dapat dipilih di `/admin/analytics` (`7`, `14`, `30`, `60`, `90`, `180 Hari`, atau `Manual`) + tombol **Terapkan & Bersihkan**.
  - **Export PDF UX:** Unduh laporan PDF A4 landscape melalui `/admin/analytics/ux-pdf`.
  - **Sales Intelligence di `/admin/leads/{id}`:** Setiap lead yang masuk otomatis membawa `visitor_uid` sehingga admin/sales dapat melihat riwayat halaman yang dibaca calon pembeli sebelum menghubungi WA.
  - **Estimasi Akurasi Data UX:** Alur halaman & Device `95–98%`, Durasi Aktif `92–96%`, Scroll Depth `97–99%`, Korelasi Journey→Leads `90–95%`, Sumber Referral `85–92%` (selisih minor hanya terjadi bila user memblokir JS/menggunakan mode incognito lintas sesi).

### F. Integrasi MCP (Claude & Gemini) + OAuth 2.0 PKCE
- **Endpoint MCP:** `POST /mcp` (JSON-RPC 2.0) dan `GET /mcp`
- **OAuth 2.0 + PKCE (RFC 9728 / 8414 / 7591):**
  - `GET /.well-known/oauth-protected-resource`
  - `GET /.well-known/oauth-authorization-server`
  - `POST /oauth/register`
  - `GET/POST /oauth/authorize` (`App\Http\Controllers\McpOAuthController` + `resources/views/mcp/oauth-authorize.blade.php`)
  - `POST /oauth/token`
- **Panel Superadmin:** `/admin/mcp` (kill-switch endpoint, IP allowlist, durasi sesi hingga 1 tahun/bulanan, manajemen Bearer token, audit log, dan tombol salin konfigurasi JSON 1-klik).

### G. Admin Panel (`/admin`)
- **Pengaturan Situs (`/admin/settings`):** 3 tab terpusat (`Umum`, `SEO & Head Scripts`, `Kontak & Sosmed`) dengan sinkronisasi single-source-of-truth untuk email & alamat di `AdminSettingsController`.
- **Loading Screen:** Menggunakan aset `public/images/pancajaya_loading.webp` pada `resources/views/layouts/app.blade.php`.

---

## 3. Keamanan & Optimasi Bandwidth / Server

### Keamanan Berlapis
1. **Admin Auth (`AdminAuth` & `AdminAuthController`):**
   - Rate limit login (`5` percobaan gagal / menit per email + IP).
   - `session()->regenerate()` saat login dan `invalidate() + regenerateToken()` saat logout.
2. **Anti-Scraping & Probe Blocking (`App\Http\Middleware\AntiScrapingMiddleware`):**
   - Didaftarkan sebagai global middleware paling awal di `bootstrap/app.php`.
   - Langsung menolak (`403`) jalur scanner umum (`/wp-login.php`, `/.env`, `/.git`, `xmlrpc.php`, `phpmyadmin`, file `.sql`/`.bak`) tanpa menyentuh Blade atau database.
   - Memblokir UA scraper (`python-requests`, `scrapy`, `curl/`, `wget/`, `playwright`, `puppeteer`, `selenium`, dll.) dan menerapkan rate limit 90 req/menit per IP pada halaman publik, sambil tetap mengizinkan crawler resmi (`Googlebot`, `Bingbot`, `OAI-SearchBot`, `ClaudeBot`, `PerplexityBot`, `WhatsApp`).
3. **Obfuskasi Kontak JS (`OptimizeResponseMiddleware::protectContacts`):**
   - Link `mailto:`, `tel:`, `wa.me/` serta teks email/nomor telepon di `<body>` halaman publik diacak per-request dengan XOR + Base64 dan didekode otomatis di browser (`__pjHydrateContacts`), menjaga JSON-LD `<head>` tetap utuh.
4. **Rate Limiting Endpoint Publik:** `POST /track/{type}` dibatasi 60 req/menit per IP di `TrackingController`.
5. **Proteksi `.htaccess` (`public/.htaccess`):** Menolak akses HTTP ke dotfiles (`.env`, `.git`, `.htaccess`) dan file manifest (`composer.json`, `artisan`, `package.json`), serta memasang header `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, dan `X-Permitted-Cross-Domain-Policies`.
6. **SSRF Guard:** `HandlesImageUpload::downloadOrDecodeImageToWebP()` memblokir rentang IP privat/loopback (`FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE`) dengan batas ukuran 8 MB.

### Optimasi Bandwidth & Beban Server
- **HTTP Caching & `304 Not Modified`:** `OptimizeResponseMiddleware` memakai `Vary: Accept-Encoding` (tidak terpecah oleh `User-Agent`), `Cache-Control: public, max-age=1800, s-maxage=3600`, dan mengembalikan `304 Not Modified` jika `If-None-Match` cocok dengan `ETag`.
- **Kompresi & WebP:** `public/.htaccess` mengaktifkan GZIP/Brotli, cache 1 tahun untuk aset statis (`immutable`), dan auto-serve `.webp` jika tersedia.

---

## 4. Artisan Commands Penting

| Command | Fungsi |
|---|---|
| `php artisan migrate --force` | Menjalankan migrasi database (termasuk kolom `key_summary` artikel & tabel MCP) |
| `php artisan db:seed` | Menjalankan seeder awal |
| `php artisan products:seed-workshop-aliases` | Mengisi `search_aliases` & `business_scenarios` produk |
| `php artisan sitemap:generate` | Generate ulang `sitemap.xml` |
| `php artisan images:optimize` | Optimasi gambar existing ke WebP |
| `php artisan view:clear && php artisan view:cache` | Kompilasi cache seluruh Blade template (mencegah race condition runtime) |
| `php artisan optimize:clear` | Menghapus seluruh cache config, route, view, dan aplikasi |

---

## 5. Checklist Deploy ke Server Production

```bash
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan view:clear
php artisan view:cache
php artisan config:cache
php artisan route:cache
```

Catatan setelah deploy:
- Pastikan `APP_ENV=production` dan `APP_DEBUG=false` di `.env` server.
- Pastikan `public/images/clients/` dan `public/images/catalog-hd/` ikut ter-deploy bersama repository.
- Untuk mengaktifkan konektor Gemini / Claude via OAuth 2.0, pastikan master switch **MCP Server** di `/admin/mcp` dalam keadaan aktif.
