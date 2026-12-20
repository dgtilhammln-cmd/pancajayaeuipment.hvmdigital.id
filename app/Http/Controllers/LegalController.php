<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class LegalController extends Controller
{
    public function terms()
    {
        $settings = Setting::getAllAsArray();
        $comp = $settings['company_name'] ?? 'Panca Jaya Equipment';

        $seo = [
            'title'       => 'Syarat & Ketentuan (Terms & Conditions) | ' . $comp,
            'description' => 'Syarat dan ketentuan layanan serta pengadaan peralatan bengkel otomotif oleh ' . $comp . '.',
            'keywords'    => 'terms and conditions, syarat dan ketentuan, pje, panca jaya equipment',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => url('/terms-and-conditions'),
        ];

        return view('legal.terms', compact('settings', 'seo', 'comp'));
    }

    public function privacy()
    {
        $settings = Setting::getAllAsArray();
        $comp = $settings['company_name'] ?? 'Panca Jaya Equipment';

        $seo = [
            'title'       => 'Kebijakan Privasi (Privacy Policy) | ' . $comp,
            'description' => 'Kebijakan privasi dan perlindungan data pelanggan serta mitra kerja ' . $comp . '.',
            'keywords'    => 'privacy policy, kebijakan privasi, pje, perlindungan data',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => url('/privacy-policy'),
        ];

        return view('legal.privacy', compact('settings', 'seo', 'comp'));
    }
}
