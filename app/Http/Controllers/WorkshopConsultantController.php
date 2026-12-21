<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;
use App\Services\ProductSmartSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkshopConsultantController extends Controller
{
    public function index(Request $request)
    {
        $settings = Setting::getAllAsArray();
        $comp     = $settings['company_name'] ?? 'Panca Jaya Equipment';
        $scenarios = ProductSmartSearchService::SCENARIOS;

        $scenario = (string) $request->query('scenario', 'servis-berkala-matic');
        if (!isset($scenarios[$scenario])) {
            $scenario = 'servis-berkala-matic';
        }
        $ceiling = (string) $request->query('ceiling', 'high');
        $power   = (string) $request->query('power', '3phase');
        $scale   = (string) $request->query('scale', 'growing');

        $result = $this->buildRecommendation($scenario, $ceiling, $power, $scale);

        $seo = [
            'title'       => 'Konsultan Kebutuhan Bengkel | ' . $comp,
            'description' => 'Simulasi dan rekomendasi peralatan bengkel otomotif sesuai jenis usaha, tinggi plafon, daya listrik, dan skala bay bengkel Anda.',
            'keywords'    => 'konsultan alat bengkel, kalkulator kebutuhan bengkel, paket peralatan bengkel, panca jaya equipment',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/' . $settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/' . $settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => route('workshop.consultant'),
        ];

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'WebApplication',
            'name'     => 'Konsultan Kebutuhan Bengkel - ' . $comp,
            'url'      => route('workshop.consultant'),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem'     => 'All',
            'description'         => $seo['description'],
        ]);

        return view('consultant.index', [
            'settings'  => $settings,
            'scenarios' => $scenarios,
            'selected'  => compact('scenario', 'ceiling', 'power', 'scale'),
            'result'    => $result,
            'seo'       => $seo,
            'schema'    => $schema,
        ]);
    }

    public function recommend(Request $request): JsonResponse
    {
        $scenarios = ProductSmartSearchService::SCENARIOS;
        $scenario  = (string) $request->query('scenario', 'servis-berkala-matic');
        if (!isset($scenarios[$scenario])) {
            $scenario = 'servis-berkala-matic';
        }
        $ceiling = (string) $request->query('ceiling', 'high');
        $power   = (string) $request->query('power', '3phase');
        $scale   = (string) $request->query('scale', 'growing');

        return response()->json($this->buildRecommendation($scenario, $ceiling, $power, $scale));
    }

    private function buildRecommendation(string $scenario, string $ceiling, string $power, string $scale): array
    {
        $scenarios = ProductSmartSearchService::SCENARIOS;
        $scenarioInfo = $scenarios[$scenario];

        $all = Service::active()->catalog()->ordered()->get();

        // Filter products belonging to the selected business scenario
        $matched = $all->filter(function (Service $s) use ($scenario) {
            $list = is_array($s->business_scenarios) ? $s->business_scenarios : [];
            return in_array($scenario, $list, true);
        })->values();

        // Apply ceiling / lift suitability rules
        if ($ceiling === 'low') {
            $matched = $matched->reject(function (Service $s) {
                $slug = strtolower($s->slug);
                return str_contains($slug, 'clear-base') || str_contains($slug, 'four-post-lift');
            })->values();
        } elseif ($ceiling === 'medium') {
            $matched = $matched->reject(function (Service $s) {
                return str_contains(strtolower($s->slug), 'clear-base');
            })->values();
        }

        // Prioritize lift type matching ceiling height at the top
        $matched = $matched->sortByDesc(function (Service $s) use ($ceiling) {
            $slug = strtolower($s->slug);
            if ($ceiling === 'low' && (str_contains($slug, 'scissor') || str_contains($slug, 'mid-rise') || str_contains($slug, 'base-frame'))) {
                return 3;
            }
            if ($ceiling === 'medium' && (str_contains($slug, 'base-frame') || str_contains($slug, 'scissor'))) {
                return 3;
            }
            if ($ceiling === 'high' && (str_contains($slug, 'two-post-lift') || str_contains($slug, 'four-post-lift'))) {
                return 3;
            }
            if ($ceiling === 'outdoor' && (str_contains($slug, 'single-post') || str_contains($slug, 'cuci'))) {
                return 3;
            }
            return 1;
        })->values();

        $limit = match ($scale) {
            'starter'    => 6,
            'enterprise' => 12,
            default      => 8,
        };

        $recommended = $matched->take($limit)->values();

        // Build practical engineering advisories
        $advisories = [];

        if ($scenario === 'bengkel-sepeda-motor') {
            $advisories[] = 'Untuk area servis motor, disarankan jarak antar bike lift minimal 1,8 meter agar ruang gerak mekanik tetap leluasa.';
        } elseif ($ceiling === 'low') {
            $advisories[] = 'Plafon di bawah 3,5 meter tidak disarankan memakai Two Post Lift Clear Base. Rekomendasi otomatis dialihkan ke Scissor Lift atau lift profil rendah.';
        } elseif ($ceiling === 'medium') {
            $advisories[] = 'Plafon 3,5–3,9 meter lebih aman memakai Two Post Lift tipe Base Frame (kabel/pipa di bawah) atau Scissor Lift agar bagian atap mobil tidak mentok.';
        } elseif ($ceiling === 'high') {
            $advisories[] = 'Plafon 4 meter ke atas sudah ideal untuk Two Post Lift Clear Base (lantai rata bebas palang) maupun Four Post Lift spooring.';
        } elseif ($ceiling === 'outdoor') {
            $advisories[] = 'Untuk area cuci/terbuka, gunakan Single Post Lift hidrolik tahan air serta lengkapi saluran drainase & oil trap.';
        }

        if ($power === '1phase') {
            $advisories[] = 'Listrik 1 Phase (220V) cocok untuk banyak tire changer, balancer, dan spooring 3D. Untuk car lift atau kompresor besar, tim teknis kami akan menyesuaikan unit 220V atau rekomendasi upgrade daya.';
        } else {
            $advisories[] = 'Listrik 3 Phase (380V) sudah siap mendukung car lift kapasitas besar, kompresor industri, dan oven cat tanpa risiko drop tegangan.';
        }

        if (in_array($scenario, ['servis-berkala-matic', 'bengkel-ban-spooring', 'bengkel-truk-diesel'], true)) {
            $advisories[] = 'Lantai tempat pemasangan car lift wajib cor beton minimal tebal 15–20 cm (mutu K-250/K-300) agar baut anchor mencengkeram aman.';
        }

        $ceilingLabel = [
            'low'     => '< 3,5 Meter (Rendah)',
            'medium'  => '3,5 – 3,9 Meter (Standar)',
            'high'    => '≥ 4,0 Meter (Tinggi / Luas)',
            'outdoor' => 'Area Terbuka / Cuci Mobil',
        ][$ceiling] ?? $ceiling;

        $powerLabel = $power === '1phase' ? '1 Phase (220V)' : '3 Phase (380V)';
        $scaleLabel = [
            'starter'    => '1–2 Bay (Pemula)',
            'growing'    => '3–5 Bay (Berkembang)',
            'enterprise' => '6+ Bay / Dealer / Pengadaan',
        ][$scale] ?? $scale;

        $topNames = $recommended->take(4)->pluck('name')->implode(', ');
        $waText = "Halo Panca Jaya Equipment, saya baru menggunakan Konsultan Bengkel dengan profil:\n"
            . "- Jenis Usaha: {$scenarioInfo['name']}\n"
            . "- Tinggi Plafon / Area: {$ceilingLabel}\n"
            . "- Daya Listrik: {$powerLabel}\n"
            . "- Skala Bengkel: {$scaleLabel}\n"
            . ($topNames ? "- Alat yang direkomendasikan: {$topNames}\n" : '')
            . "Mohon konsultasi & estimasi paket terbaiknya.";

        return [
            'scenario'   => $scenarioInfo,
            'advisories' => $advisories,
            'wa_text'    => $waText,
            'total'      => $recommended->count(),
            'products'   => $recommended->map(function (Service $s) {
                $reviewCount = $s->sold_count && $s->sold_count >= 1000
                    ? (int) $s->sold_count
                    : (1050 + (($s->id * 137) % 1950));
                return [
                    'id'       => $s->id,
                    'name'     => $s->name,
                    'slug'     => $s->slug,
                    'url'      => route('products.show', $s->slug),
                    'image'    => $s->image_url,
                    'alt'      => $s->alt_text,
                    'rating'   => number_format($s->rating ?: 4.8, 1),
                    'reviews'  => number_format($reviewCount, 0, ',', '.'),
                ];
            })->values(),
        ];
    }
}
