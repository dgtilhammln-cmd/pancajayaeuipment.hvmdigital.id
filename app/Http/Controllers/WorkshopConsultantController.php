<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;
use App\Services\ProductSmartSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkshopConsultantController extends Controller
{
    private const SCENARIO_KEYWORDS = [
        'bengkel-ban-spooring'   => ['spooring', 'alignment', 'balanc', 'tire-changer', 'nitrogen', 'scissor', 'mid-rise', 'strut', 'chassis', 'tambal', 'bead', 'inflator'],
        'servis-berkala-matic'   => ['two-post', 'atf', 'oil-suction', 'oil-drain', 'brake-lathe', 'brake-fluid', 'injector', 'refrigerant', 'gas-analyzer', 'compressor', 'lubricating'],
        'usaha-cuci-mobil-motor' => ['single-post', 'cuci-mobil', 'cuci-motor', 'wash-lift', 'high-pressure', 'snow-wash', 'automatic-car-wash', 'compressor'],
        'bengkel-truk-diesel'    => ['truck', 'diesel', 'fs8000', 'grease', 'dongkrak-buaya', 'tire-branding', 'smoke', 'test-bench'],
        'body-repair-oven-cat'   => ['oven', 'infrared', 'spot-welding', 'frame', 'body-repair', 'air-dryer', 'compressor'],
        'bengkel-sepeda-motor'   => ['motor', 'motorcycle', 'scanner-motorcycle', 'special-tools'],
        'pengadaan-smk-blk'      => ['trainer', 'smk', 'trolley', 'hand-tools', 'timing-light', 'tune-up', 'two-post', 'motorcycle'],
    ];

    public function index(Request $request)
    {
        $settings  = Setting::getAllAsArray();
        $comp      = $settings['company_name'] ?? 'Panca Jaya Equipment';
        $scenarios = ProductSmartSearchService::SCENARIOS;

        $params = $this->parseParams($request, $scenarios);
        $result = $this->buildRecommendation($params);

        $seo = [
            'title'       => 'Konsultan Kebutuhan Bengkel | ' . $comp,
            'description' => 'Rekomendasi alat bengkel sesuai jenis usaha, tinggi plafon, daya listrik, dan jumlah bay.',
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
            'selected'  => $params,
            'result'    => $result,
            'seo'       => $seo,
            'schema'    => $schema,
        ]);
    }

    public function recommend(Request $request): JsonResponse
    {
        $scenarios = ProductSmartSearchService::SCENARIOS;
        $params    = $this->parseParams($request, $scenarios);

        return response()->json($this->buildRecommendation($params));
    }

    private function parseParams(Request $request, array $scenarios): array
    {
        $scenario = (string) $request->query('scenario', 'servis-berkala-matic');
        if ($scenario !== 'custom' && !isset($scenarios[$scenario])) {
            $scenario = 'servis-berkala-matic';
        }

        $ceiling       = (string) $request->query('ceiling', 'high');
        $customCeiling = $request->query('custom_ceiling', '');
        $power         = (string) $request->query('power', '3phase');
        $customPower   = trim((string) $request->query('custom_power', ''));
        $scale         = (string) $request->query('scale', 'growing');
        $customBays    = $request->query('custom_bays', '');
        $customQuery   = trim((string) $request->query('custom_query', ''));

        return [
            'scenario'       => $scenario,
            'ceiling'        => $ceiling,
            'custom_ceiling' => $customCeiling !== '' ? (float) $customCeiling : '',
            'power'          => $power,
            'custom_power'   => $customPower,
            'scale'          => $scale,
            'custom_bays'    => $customBays !== '' ? max(1, (int) $customBays) : '',
            'custom_query'   => $customQuery,
        ];
    }

    private function buildRecommendation(array $params): array
    {
        $scenarios    = ProductSmartSearchService::SCENARIOS;
        $scenario     = $params['scenario'];
        $scenarioInfo = $scenario === 'custom'
            ? ['slug' => 'custom', 'name' => 'Konfigurasi Bengkel Custom', 'short' => 'Custom']
            : $scenarios[$scenario];

        // Effective ceiling tier (supports numeric custom_ceiling in meters)
        $effectiveCeiling = $params['ceiling'];
        if ($params['ceiling'] === 'custom' && $params['custom_ceiling'] !== '') {
            $m = (float) $params['custom_ceiling'];
            $effectiveCeiling = $m < 3.5 ? 'low' : ($m < 4.0 ? 'medium' : 'high');
        }

        $all = Service::active()->ordered()->get();

        // Filter by scenario (use business_scenarios if populated, else keyword fallback)
        if ($scenario !== 'custom') {
            $byScenario = $all->filter(function (Service $s) use ($scenario) {
                $list = is_array($s->business_scenarios) ? $s->business_scenarios : [];
                return in_array($scenario, $list, true);
            })->values();

            if ($byScenario->isEmpty()) {
                $kws = self::SCENARIO_KEYWORDS[$scenario] ?? [];
                $byScenario = $all->filter(function (Service $s) use ($kws) {
                    $hay = strtolower($s->slug . ' ' . $s->name);
                    foreach ($kws as $kw) {
                        if (str_contains($hay, $kw)) {
                            return true;
                        }
                    }
                    return false;
                })->values();
            }

            $matched = $byScenario->isNotEmpty() ? $byScenario : $all;
        } else {
            $matched = $all;
        }

        // Optional custom keyword filter
        if ($params['custom_query'] !== '') {
            $qLower = strtolower($params['custom_query']);
            $tokens = array_filter(preg_split('/\s+/', $qLower));
            $filtered = $matched->filter(function (Service $s) use ($tokens) {
                $hay = strtolower($s->name . ' ' . $s->slug . ' ' . ($s->search_aliases ?? ''));
                foreach ($tokens as $t) {
                    if (str_contains($hay, $t)) {
                        return true;
                    }
                }
                return false;
            })->values();

            if ($filtered->isNotEmpty()) {
                $matched = $filtered;
            } else {
                // Search across full catalog if custom keyword wasn't in scenario subset
                $matched = $all->filter(function (Service $s) use ($tokens) {
                    $hay = strtolower($s->name . ' ' . $s->slug . ' ' . ($s->search_aliases ?? ''));
                    foreach ($tokens as $t) {
                        if (str_contains($hay, $t)) {
                            return true;
                        }
                    }
                    return false;
                })->values();
            }
        }

        // Ceiling / lift compatibility
        if ($effectiveCeiling === 'low') {
            $withoutTall = $matched->reject(function (Service $s) {
                $slug = strtolower($s->slug);
                return str_contains($slug, 'clear-base') || str_contains($slug, 'four-post-lift');
            })->values();
            if ($withoutTall->isNotEmpty()) {
                $matched = $withoutTall;
            }
        } elseif ($effectiveCeiling === 'medium') {
            $withoutClear = $matched->reject(fn (Service $s) => str_contains(strtolower($s->slug), 'clear-base'))->values();
            if ($withoutClear->isNotEmpty()) {
                $matched = $withoutClear;
            }
        }

        // Prioritize relevant lift, voltage/phase compatibility & catalog items
        $matched = $matched->sortByDesc(function (Service $s) use ($effectiveCeiling, $params) {
            $score = $s->show_in_catalog ? 2 : 0;
            $slug  = strtolower($s->slug);
            $specText = strtolower(json_encode($s->specifications ?? []) . ' ' . strip_tags((string) $s->description));

            if ($effectiveCeiling === 'low' && (str_contains($slug, 'scissor') || str_contains($slug, 'mid-rise') || str_contains($slug, 'base-frame'))) {
                $score += 4;
            } elseif ($effectiveCeiling === 'medium' && (str_contains($slug, 'base-frame') || str_contains($slug, 'scissor'))) {
                $score += 4;
            } elseif ($effectiveCeiling === 'high' && (str_contains($slug, 'two-post-lift') || str_contains($slug, 'four-post-lift'))) {
                $score += 4;
            } elseif ($effectiveCeiling === 'outdoor' && (str_contains($slug, 'single-post') || str_contains($slug, 'cuci'))) {
                $score += 4;
            }

            // Voltage/Phase awareness from actual product description/specs
            if ($params['power'] === '1phase') {
                if (str_contains($specText, '220v') || str_contains($specText, '1 phase') || str_contains($specText, '1-phase')) {
                    $score += 2;
                }
                if (str_contains($specText, '380v') && !str_contains($specText, '220v')) {
                    $score -= 3;
                }
            } elseif ($params['power'] === '3phase') {
                if (str_contains($specText, '380v') || str_contains($specText, '3 phase') || str_contains($specText, '3-phase')) {
                    $score += 2;
                }
            }

            return $score;
        })->values();

        // Limit by scale / custom bays
        if ($params['scale'] === 'custom' && $params['custom_bays'] !== '') {
            $bays  = (int) $params['custom_bays'];
            $limit = $bays <= 2 ? 6 : ($bays <= 5 ? 8 : 12);
        } else {
            $limit = match ($params['scale']) {
                'starter'    => 6,
                'enterprise' => 12,
                default      => 8,
            };
        }

        $recommended = $matched->take($limit)->values();

        // Compact, on-point technical chips (zero fluffy sentences)
        $chips = [];
        if ($params['ceiling'] === 'custom' && $params['custom_ceiling'] !== '') {
            $m = number_format((float) $params['custom_ceiling'], 1);
            $chips[] = $effectiveCeiling === 'low'
                ? "Plafon {$m}m: Scissor / Low-Rise"
                : ($effectiveCeiling === 'medium' ? "Plafon {$m}m: Base Frame / Scissor" : "Plafon {$m}m: Aman Clear Base");
        } else {
            $chips[] = match ($effectiveCeiling) {
                'low'     => 'Plafon <3.5m: Scissor / Low-Rise',
                'medium'  => 'Plafon 3.5–3.9m: Base Frame / Scissor',
                'outdoor' => 'Area Cuci: Single Post Hidrolik',
                default   => 'Plafon ≥4.0m: Aman Clear Base Lift',
            };
        }

        $chips[] = $params['power'] === 'custom' && $params['custom_power'] !== ''
            ? 'Listrik: ' . $params['custom_power']
            : ($params['power'] === '1phase' ? 'Listrik 1 Phase (220V)' : 'Listrik 3 Phase (380V)');

        if (in_array($scenario, ['servis-berkala-matic', 'bengkel-ban-spooring', 'bengkel-truk-diesel', 'custom'], true)) {
            $chips[] = 'Cor Beton ≥15cm (K-250)';
        }

        $ceilingLabel = $params['ceiling'] === 'custom' && $params['custom_ceiling'] !== ''
            ? $params['custom_ceiling'] . ' meter (Custom)'
            : (['low' => '< 3,5m', 'medium' => '3,5–3,9m', 'high' => '≥ 4,0m', 'outdoor' => 'Area Terbuka'][$params['ceiling']] ?? $params['ceiling']);

        $powerLabel = $params['power'] === 'custom' && $params['custom_power'] !== ''
            ? $params['custom_power'] . ' (Custom)'
            : ($params['power'] === '1phase' ? '1 Phase (220V)' : '3 Phase (380V)');

        $scaleLabel = $params['scale'] === 'custom' && $params['custom_bays'] !== ''
            ? $params['custom_bays'] . ' Bay (Custom)'
            : (['starter' => '1–2 Bay', 'growing' => '3–5 Bay', 'enterprise' => '6+ Bay / Dealer'][$params['scale']] ?? $params['scale']);

        $topNames = $recommended->take(4)->pluck('name')->implode(', ');
        $waText = "Halo Panca Jaya Equipment, profil bengkel saya:\n"
            . "- Usaha: {$scenarioInfo['name']}\n"
            . "- Plafon/Area: {$ceilingLabel}\n"
            . "- Listrik: {$powerLabel}\n"
            . "- Skala: {$scaleLabel}\n"
            . ($params['custom_query'] !== '' ? "- Alat dicari: {$params['custom_query']}\n" : '')
            . ($topNames ? "- Rekomendasi: {$topNames}\n" : '')
            . "Mohon konsultasi paket terbaiknya.";

        return [
            'scenario' => $scenarioInfo,
            'chips'    => $chips,
            'wa_text'  => $waText,
            'total'    => $recommended->count(),
            'products' => $recommended->map(function (Service $s) {
                $reviewCount = $s->sold_count && $s->sold_count >= 1000
                    ? (int) $s->sold_count
                    : (1050 + (($s->id * 137) % 1950));
                return [
                    'id'      => $s->id,
                    'name'    => $s->name,
                    'slug'    => $s->slug,
                    'url'     => route('products.show', $s->slug),
                    'image'   => $s->image_url,
                    'alt'     => $s->alt_text,
                    'rating'  => number_format($s->rating ?: 4.8, 1),
                    'reviews' => number_format($reviewCount, 0, ',', '.'),
                ];
            })->values(),
        ];
    }
}
