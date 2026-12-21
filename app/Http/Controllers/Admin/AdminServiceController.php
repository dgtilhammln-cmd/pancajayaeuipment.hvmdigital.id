<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class AdminServiceController extends Controller
{
    use HandlesImageUpload;

    public function index()
    {
        $services = Service::ordered()->get();
        return view('admin.services.index', compact('services'));
    }

    public function create() { return view('admin.services.create'); }

    public function store(Request $request)
    {
        $v = $request->validate([
            'name'                 => 'required|max:200',
            'service_category_id'  => 'nullable|exists:service_categories,id',
            'slug'          => 'nullable|max:200|regex:/^[a-z0-9\-]*$/',
            'short_desc'    => 'nullable|max:500',
            'description'   => 'nullable',
            'price'          => 'nullable|numeric|min:0',
            'rating'         => 'nullable|numeric|min:0|max:5',
            'sold_count'     => 'nullable|string|max:100',
            'shopee_link'    => 'nullable|url|max:1000',
            'tokopedia_link' => 'nullable|url|max:1000',
            'tiktok_link'    => 'nullable|url|max:1000',
            'icon'          => 'nullable|max:50',
            'order'         => 'nullable|integer|min:0',
            'is_active'     => 'boolean',
            'meta_title'    => 'nullable|max:70',
            'meta_desc'     => 'nullable|max:165',
            'meta_keywords' => 'nullable|max:500',
            'search_aliases' => 'nullable|string|max:2000',
            'business_scenarios' => 'nullable|array',
            'business_scenarios.*' => 'string|max:100',
            'image'         => 'nullable|image|max:5120',
            'brochure'      => 'nullable|mimes:pdf,jpg,jpeg,png|max:10240',
            'og_image'      => 'nullable|image|max:5120',
            'gallery_images.*' => 'nullable|image|max:5120',
            'spec_keys'     => 'nullable|array',
            'spec_keys.*'   => 'nullable|string|max:255',
            'spec_values'   => 'nullable|array',
            'spec_values.*' => 'nullable|string|max:1000',
            'faq_qs'        => 'nullable|array',
            'faq_qs.*'      => 'nullable|string|max:500',
            'faq_as'        => 'nullable|array',
            'faq_as.*'      => 'nullable|string|max:2000',
        ]);

        // Slug
        $slug = Str::slug(!empty($v['slug']) ? $v['slug'] : $v['name']);
        $base = $slug; $i = 1;
        while (Service::where('slug', $slug)->exists()) { $slug = $base.'-'.$i++; }
        $v['slug'] = $slug;

        $v['is_active'] = $request->boolean('is_active', true);
        $v['order']     = $v['order'] ?? 0;
        $v['business_scenarios'] = $request->input('business_scenarios', []);

        if (empty($v['meta_title'])) $v['meta_title'] = $v['name'].' | '.\App\Models\Setting::get('company_name', config('app.name'));
        if (empty($v['meta_desc']))  $v['meta_desc']  = Str::limit(strip_tags($v['short_desc'] ?? ''), 155);

        if ($request->hasFile('image')) {
            $v['image'] = $this->storeWebP($request->file('image'), 'services', 1200, 800);
            if (!$request->hasFile('og_image')) {
                $v['og_image'] = $this->storeOgWebP($request->file('image'), 'services/og');
            }
        }
        if ($request->hasFile('og_image')) {
            $v['og_image'] = $this->storeOgWebP($request->file('og_image'), 'services/og');
        }

        if ($request->hasFile('brochure')) {
            $v['brochure'] = $request->file('brochure')->store('brochures', 'public');
        }

        $gallery = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $gallery[] = $this->storeWebP($file, 'services/gallery', 1200, 800);
            }
        }
        $v['gallery'] = $gallery;

        // Process Specs
        $specs = [];
        $specKeys = $request->input('spec_keys', []);
        $specValues = $request->input('spec_values', []);
        foreach ($specKeys as $idx => $key) {
            if (!empty($key) && isset($specValues[$idx])) {
                $specs[] = ['key' => $key, 'value' => $specValues[$idx]];
            }
        }
        $v['specifications'] = $specs;

        // Process FAQs
        $faqs = [];
        $faqQs = $request->input('faq_qs', []);
        $faqAs = $request->input('faq_as', []);
        foreach ($faqQs as $idx => $q) {
            if (!empty($q) && isset($faqAs[$idx])) {
                $faqs[] = ['q' => $q, 'a' => $faqAs[$idx]];
            }
        }
        $v['faqs'] = $faqs;

        Service::create($v);
        Cache::forget('home_page_data');
        Cache::forget('services_page_data');
        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service) { return view('admin.services.edit', compact('service')); }

    public function update(Request $request, Service $service)
    {
        $v = $request->validate([
            'name'                 => 'required|max:200',
            'service_category_id'  => 'nullable|exists:service_categories,id',
            'slug'          => 'nullable|max:200|regex:/^[a-z0-9\-]*$/',
            'short_desc'    => 'nullable|max:500',
            'description'   => 'nullable',
            'price'          => 'nullable|numeric|min:0',
            'rating'         => 'nullable|numeric|min:0|max:5',
            'sold_count'     => 'nullable|string|max:100',
            'shopee_link'    => 'nullable|url|max:1000',
            'tokopedia_link' => 'nullable|url|max:1000',
            'tiktok_link'    => 'nullable|url|max:1000',
            'icon'          => 'nullable|max:50',
            'order'         => 'nullable|integer|min:0',
            'is_active'     => 'boolean',
            'meta_title'    => 'nullable|max:70',
            'meta_desc'     => 'nullable|max:165',
            'meta_keywords' => 'nullable|max:500',
            'search_aliases' => 'nullable|string|max:2000',
            'business_scenarios' => 'nullable|array',
            'business_scenarios.*' => 'string|max:100',
            'image'         => 'nullable|image|max:5120',
            'brochure'      => 'nullable|mimes:pdf,jpg,jpeg,png|max:10240',
            'og_image'      => 'nullable|image|max:5120',
            'gallery_images.*' => 'nullable|image|max:5120',
            'spec_keys'     => 'nullable|array',
            'spec_keys.*'   => 'nullable|string|max:255',
            'spec_values'   => 'nullable|array',
            'spec_values.*' => 'nullable|string|max:1000',
            'faq_qs'        => 'nullable|array',
            'faq_qs.*'      => 'nullable|string|max:500',
            'faq_as'        => 'nullable|array',
            'faq_as.*'      => 'nullable|string|max:2000',
        ]);

        // Slug update
        if (!empty($v['slug'])) {
            $slug = Str::slug($v['slug']);
            $base = $slug; $i = 1;
            while (Service::where('slug', $slug)->where('id','!=',$service->id)->exists()) { $slug = $base.'-'.$i++; }
            $v['slug'] = $slug;
        }

        $v['is_active'] = $request->boolean('is_active', true);
        $v['order']     = $v['order'] ?? $service->order;
        $v['business_scenarios'] = $request->input('business_scenarios', []);

        if ($request->hasFile('image')) {
            $this->deleteStorageFile($service->image);
            $v['image'] = $this->storeWebP($request->file('image'), 'services', 1200, 800);
            if (!$request->hasFile('og_image') && !$service->og_image) {
                $v['og_image'] = $this->storeOgWebP($request->file('image'), 'services/og');
            }
        }
        if ($request->hasFile('og_image')) {
            $this->deleteStorageFile($service->og_image);
            $v['og_image'] = $this->storeOgWebP($request->file('og_image'), 'services/og');
        }

        if ($request->hasFile('brochure')) {
            $this->deleteStorageFile($service->brochure);
            $v['brochure'] = $request->file('brochure')->store('brochures', 'public');
        }

        $gallery = is_array($service->gallery) ? $service->gallery : [];
        if ($request->has('delete_gallery')) {
            foreach ($request->input('delete_gallery') as $delImg) {
                $this->deleteStorageFile($delImg);
                if (($key = array_search($delImg, $gallery)) !== false) {
                    unset($gallery[$key]);
                }
            }
            $gallery = array_values($gallery);
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $gallery[] = $this->storeWebP($file, 'services/gallery', 1200, 800);
            }
        }
        $v['gallery'] = $gallery;

        // Process Specs
        $specs = [];
        $specKeys = $request->input('spec_keys', []);
        $specValues = $request->input('spec_values', []);
        foreach ($specKeys as $idx => $key) {
            if (!empty($key) && isset($specValues[$idx])) {
                $specs[] = ['key' => $key, 'value' => $specValues[$idx]];
            }
        }
        $v['specifications'] = $specs;

        // Process FAQs
        $faqs = [];
        $faqQs = $request->input('faq_qs', []);
        $faqAs = $request->input('faq_as', []);
        foreach ($faqQs as $idx => $q) {
            if (!empty($q) && isset($faqAs[$idx])) {
                $faqs[] = ['q' => $q, 'a' => $faqAs[$idx]];
            }
        }
        $v['faqs'] = $faqs;

        $service->update($v);
        Cache::forget('home_page_data');
        Cache::forget('services_page_data');
        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $this->deleteStorageFile($service->image);
        $this->deleteStorageFile($service->brochure);
        $this->deleteStorageFile($service->og_image);
        if (is_array($service->gallery)) {
            foreach ($service->gallery as $img) {
                $this->deleteStorageFile($img);
            }
        }
        $service->delete();
        Cache::forget('home_page_data');
        Cache::forget('services_page_data');
        return back()->with('success', 'Layanan berhasil dihapus.');
    }

        /* ─────────────────────────────────────────
     | CSV IMPORT & TEMPLATE (Enhanced with Category & Product Fields)
     ───────────────────────────────────────── */
    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|max:5120',
        ]);

        $file    = $request->file('csv_file');
        $path    = $file->getRealPath();

        // Deteksi delimiter: koma (,) atau titik-koma (;) Excel Indonesia
        $sampleLine = '';
        $fDetect = fopen($path, 'r');
        if ($fDetect) {
            $sampleLine = fgets($fDetect) ?: '';
            fclose($fDetect);
        }
        $delimiter = (substr_count($sampleLine, ';') > substr_count($sampleLine, ',')) ? ';' : ',';

        $handle  = fopen($path, 'r');
        $headers = null;
        $imported = 0;
        $skipped  = 0;
        $errors   = [];
        $order    = Service::max('order') ?? 0;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            // First row = headers
            if (!$headers) {
                // Strip UTF-8 BOM jika ada
                if (isset($row[0])) {
                    $row[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $row[0]);
                }
                $headers = array_map(function($h) {
                    return strtolower(trim($h));
                }, $row);
                continue;
            }

            if (empty(array_filter($row))) {
                continue; // baris kosong
            }

            // Pastikan jumlah kolom cocok
            if (count($headers) > count($row)) {
                $row = array_pad($row, count($headers), '');
            } elseif (count($row) > count($headers)) {
                $row = array_slice($row, 0, count($headers));
            }

            $data = array_combine($headers, $row);

            // Name is required
            $name = trim($data['name'] ?? $data['nama'] ?? $data['nama_produk'] ?? '');
            if (empty($name)) { 
                $skipped++; 
                continue; 
            }

            // Category matching / auto-create
            $categoryName = trim($data['category'] ?? $data['kategori'] ?? $data['kategori_produk'] ?? $data['category_name'] ?? '');
            $categoryId   = null;

            if (!empty($categoryName)) {
                $cat = ServiceCategory::whereRaw('LOWER(name) = ?', [strtolower($categoryName)])
                    ->orWhere('slug', Str::slug($categoryName))
                    ->first();

                if (!$cat) {
                    $cat = ServiceCategory::create([
                        'name'       => $categoryName,
                        'slug'       => Str::slug($categoryName),
                        'meta_title' => $categoryName . ' - ' . config('app.name'),
                    ]);
                }
                $categoryId = $cat->id;
            }

            // Parse Harga (Price)
            $rawPrice = trim($data['price'] ?? $data['harga'] ?? $data['harga_produk'] ?? '');
            $price = null;
            if (!empty($rawPrice)) {
                $cleanPrice = preg_replace('/[^0-9]/', '', $rawPrice);
                if (is_numeric($cleanPrice)) {
                    $price = (float) $cleanPrice;
                }
            }

            // Parse Rating & Sold Count
            $rawRating = trim($data['rating'] ?? '');
            $rating = 5.0;
            if (!empty($rawRating)) {
                $parsedR = (float) str_replace(',', '.', $rawRating);
                if ($parsedR > 0) $rating = min(5.0, $parsedR);
            }

            $rawSold = trim($data['sold_count'] ?? $data['terjual'] ?? '');
            $soldCount = (!empty($rawSold) && is_numeric($rawSold)) ? (int) $rawSold : null;

            // Marketplace links
            $shopeeLink    = trim($data['shopee_link'] ?? $data['shopee'] ?? '');
            $tokopediaLink = trim($data['tokopedia_link'] ?? $data['tokopedia'] ?? '');
            $tiktokLink    = trim($data['tiktok_link'] ?? $data['tiktok'] ?? '');

            // Generate / clean slug
            $slug = !empty($data['slug']) ? Str::slug(trim($data['slug'])) : Str::slug($name);
            $base = $slug; 
            $i = 1;
            while (Service::where('slug', $slug)->exists()) { 
                $slug = $base . '-' . $i++; 
            }

            // Parse Specs (format: Key1:Value1|Key2:Value2 atau dipisah baris)
            $specs = [];
            $rawSpecs = trim($data['specs'] ?? $data['spesifikasi'] ?? '');
            if (!empty($rawSpecs)) {
                $pairs = preg_split('/[|\r\n]+/', $rawSpecs);
                foreach ($pairs as $pair) {
                    $pair = trim($pair);
                    if (!$pair) continue;
                    $kv = explode(':', $pair, 2);
                    if (count($kv) === 2) {
                        $specs[] = ['key' => trim($kv[0]), 'value' => trim($kv[1])];
                    }
                }
            }

            // Parse FAQs (format: Q1:A1|Q2:A2)
            $faqs = [];
            $rawFaqs = trim($data['faqs'] ?? $data['faq'] ?? '');
            if (!empty($rawFaqs)) {
                $pairs = preg_split('/[|\r\n]+/', $rawFaqs);
                foreach ($pairs as $pair) {
                    $pair = trim($pair);
                    if (!$pair) continue;
                    $kv = explode(':', $pair, 2);
                    if (count($kv) === 2) {
                        $faqs[] = ['q' => trim($kv[0]), 'a' => trim($kv[1])];
                    }
                }
            }

            $shortDesc = trim($data['short_desc'] ?? $data['deskripsi_singkat'] ?? '');
            $desc      = trim($data['description'] ?? $data['deskripsi'] ?? '');

            try {
                Service::create([
                    'service_category_id' => $categoryId,
                    'name'                => $name,
                    'slug'                => $slug,
                    'short_desc'          => $shortDesc,
                    'description'         => $desc,
                    'price'               => $price,
                    'rating'              => $rating,
                    'sold_count'          => $soldCount,
                    'shopee_link'         => $shopeeLink ?: null,
                    'tokopedia_link'      => $tokopediaLink ?: null,
                    'tiktok_link'         => $tiktokLink ?: null,
                    'order'               => is_numeric($data['order'] ?? '') ? (int)$data['order'] : ++$order,
                    'is_active'           => true,
                    'meta_title'          => trim($data['meta_title'] ?? '') ?: $name,
                    'meta_desc'           => trim($data['meta_desc'] ?? '') ?: $shortDesc,
                    'meta_keywords'       => trim($data['meta_keywords'] ?? ''),
                    'gallery'             => [],
                    'specifications'      => $specs,
                    'faqs'                => $faqs,
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Baris '$name': " . $e->getMessage();
            }
        }
        fclose($handle);

        Cache::forget('home_page_data');
        Cache::forget('services_page_data');
        Cache::forget('sitemap_xml_content');

        $msg = "Import selesai: $imported produk/layanan berhasil ditambahkan";
        if ($skipped) $msg .= ", $skipped baris dilewati (nama kosong)";
        if ($errors)  $msg .= ". Error: " . implode(' | ', array_slice($errors, 0, 5));

        return redirect()->route('admin.services.index')->with('success', $msg);
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template-produk-layanan.csv"',
        ];

        $columns = [
            'name',
            'category',
            'price',
            'short_desc',
            'description',
            'rating',
            'sold_count',
            'shopee_link',
            'tokopedia_link',
            'tiktok_link',
            'specs',
            'faqs',
            'order',
            'meta_title',
            'meta_desc',
            'meta_keywords',
        ];

        $callback = function () use ($columns) {
            $h = fopen('php://output', 'w');
            // BOM for Excel UTF-8 agar huruf dan tanda baca terbaca rapi
            fprintf($h, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($h, $columns);

            // 3 baris contoh layanan & produk trafo riil
            fputcsv($h, [
                'Jasa Filtrasi Minyak Trafo Online',
                'Maintenance Trafo',
                '0',
                'Layanan purifikasi dan degasifikasi minyak trafo sesuai evaluasi teknis',
                'Treatment minyak transformator daya dan distribusi menggunakan High Vacuum Oil Purifier berstandar IEC.',
                '5.0',
                '120',
                '',
                '',
                '',
                'Metode:High Vacuum Oil Purification (Online/Offline)|Standar:IEC 60296 & 60422|Kapasitas:6000 L/jam',
                'Apakah metode online selalu bisa dilakukan?:Ditentukan tim teknis setelah pemeriksaan kondisi trafo & uji oli|Apakah ada laporan hasil uji?:Ya, lengkap dengan pengujian tegangan tembus',
                '1',
                'Jasa Filtrasi Minyak Trafo Surabaya',
                'Layanan purifikasi minyak transformator online maupun offline sesuai kondisi teknis di seluruh Indonesia.',
                'filtrasi minyak trafo, purifikasi oli trafo, treatment trafo'
            ]);

            fputcsv($h, [
                'Testing & Commissioning Gardu Induk',
                'Gardu Induk',
                '0',
                'Pengujian relai proteksi, gas SF6, dan komisioning bay trafo TM/TT',
                'Pengujian menyeluruh peralatan gardu induk sesuai standar PLN dan sertifikasi kelaikan operasi.',
                '5.0',
                '85',
                '',
                '',
                '',
                'Lingkup:Relai Proteksi, SF6, CT/PT|Standar:IEC 60255 & PLN|Lokasi:Seluruh Indonesia',
                'Apakah melayani pengujian lapangan?:Ya, teknisi kami siap mobilisasi ke lokasi gardu',
                '2',
                'Testing Commissioning Gardu Induk Surabaya',
                'Jasa testing dan komisioning gardu induk GIS AIS terpercaya.',
                'testing commissioning, gardu induk, uji proteksi trafo'
            ]);

            fputcsv($h, [
                'Overhaul & Rewinding Trafo Distribusi',
                'Perbaikan Trafo',
                '0',
                'Perbaikan kumparan, ganti gasket, dan overhaul transformator tenaga',
                'Layanan rekondisi dan overhaul trafo distribusi dan daya untuk mengembalikan performa optimal trafo.',
                '4.9',
                '60',
                '',
                '',
                '',
                'Layanan:Rewinding, Gasket, Cat Ulang, Bushing|Garansi:1 Tahun',
                'Berapa lama proses pengerjaan?:Tergantung kapasitas trafo, umumnya 7-14 hari kerja',
                '3',
                'Jasa Overhaul dan Rewinding Trafo Daya',
                'Perbaikan kumparan dan overhaul trafo distribusi profesional.',
                'overhaul trafo, rewinding trafo, perbaikan transformator'
            ]);

            fclose($h);
        };

        return response()->stream($callback, 200, $headers);
    }
}
