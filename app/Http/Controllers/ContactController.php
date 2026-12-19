<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\WaSetting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $settings = Setting::getAllAsArray();
        $wa       = WaSetting::primary();

        $comp    = Setting::get('company_name', config('app.name'));
        $tagline = Setting::get('company_tagline', '');

        $seo = [
            'title'       => $settings['meta_title_contact'] ?? ('Hubungi Kami | ' . $comp),
            'description' => $settings['meta_desc_contact'] ?? ($tagline ?: ('Hubungi ' . $comp . ' untuk konsultasi dan informasi lebih lanjut.')),
            'keywords'    => $settings['meta_keywords_contact'] ?? '',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => route('contact'),
        ];

        $defaultFaqs = [
            [
                'q' => 'Produk apa saja yang disediakan oleh Panca Jaya Equipment?',
                'a' => 'Kami menyediakan peralatan bengkel otomotif lengkap seperti car lift (two post, four post, scissor lift), tyre changer, wheel balancer, spooring 3D, nitrogen generator, engine scanner, car wash equipment, workshop tools, dan suku cadang.'
            ],
            [
                'q' => 'Apakah Panca Jaya Equipment menyediakan layanan instalasi dan pelatihan?',
                'a' => 'Ya, kami memiliki tenaga teknis andal yang melayani pemasangan/instalasi di lokasi bengkel, pelatihan operasional untuk mekanik, perawatan berkala, perbaikan, serta penyediaan suku cadang.'
            ],
            [
                'q' => 'Brand apa saja yang didistribusikan oleh Panca Jaya Equipment?',
                'a' => 'Kami merupakan distributor produk dari brand internasional terpercaya antara lain HESHBON (Korea), Lawrence (USA), CEMB (Italia), HANATECH (Korea), EAE, GREENS, KOHANDS, MARUNI, dan TOOLS SPERO (Taiwan).'
            ],
            [
                'q' => 'Apakah melayani pengiriman dan instalasi di luar Surabaya?',
                'a' => 'Tentu. Berbasis di Surabaya, kami melayani pengadaan, pengiriman, serta instalasi peralatan bengkel untuk bengkel umum, dealer resmi ATPM, dan institusi pendidikan kejuruan di seluruh Indonesia.'
            ],
            [
                'q' => 'Bagaimana cara konsultasi atau meminta penawaran harga?',
                'a' => 'Silakan klik tombol WhatsApp untuk terhubung langsung dengan tim kami (Bp. Yulius 0821-3400-0565 / Bp. David 0811-3295-456), atau kunjungi office & showroom kami di Jl. Ambengan 1P-Q, Surabaya.'
            ]
        ];

        $rawContactFaqs = $settings['contact_faq_json'] ?? null;
        $faq = [];
        if (!empty($rawContactFaqs)) {
            $parsed = is_string($rawContactFaqs) ? json_decode($rawContactFaqs, true) : $rawContactFaqs;
            if (is_array($parsed) && count($parsed) > 0) {
                foreach (array_slice($parsed, 0, 5) as $item) {
                    $q = $item['q'] ?? ($item['question'] ?? '');
                    $a = $item['a'] ?? ($item['answer'] ?? '');
                    $show = $item['show'] ?? '1';
                    if (!empty($q) && !empty($a) && ($show == '1' || $show === true || $show === 'on')) {
                        $faq[] = ['q' => $q, 'a' => $a];
                    }
                }
            }
        }

        if (empty($faq)) {
            $faq = $defaultFaqs;
        }

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'FAQPage',
            'mainEntity' => collect($faq)->map(fn($f) => [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ])->toArray(),
        ]);

        return view('contact.index', compact('settings', 'wa', 'seo', 'faq', 'schema'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|min:2|max:100',
            'company'   => 'nullable|max:100',
            'email'     => 'required|email|max:100',
            'phone'     => 'required|min:8|max:20',
            'product'   => 'nullable|max:100',
            'message'   => 'required|min:10|max:2000',
        ]);

        // Log to database (analytics)
        \App\Models\AnalyticsEvent::record('contact_form', route('contact'), [
            'page_title' => 'Contact Form - ' . $validated['name'],
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim! Tim kami akan menghubungi Anda segera. Atau langsung chat via WhatsApp untuk respon lebih cepat.');
    }
}
