<?php

namespace App\Services;

use App\Models\SearchLog;
use App\Models\Service;
use Illuminate\Support\Collection;

class ProductSmartSearchService
{
    public const SCENARIOS = [
        'bengkel-ban-spooring' => [
            'slug'  => 'bengkel-ban-spooring',
            'name'  => 'Paket Bengkel Ban, Spooring & Kaki-Kaki',
            'short' => 'Ban & Spooring',
            'desc'  => 'Spooring 3D, Balancing, Tire Changer Mobil, Nitrogen, Scissor Lift, Strut Compressor, Chassis Simulator & Alat Tambal Ban',
        ],
        'usaha-cuci-mobil-motor' => [
            'slug'  => 'usaha-cuci-mobil-motor',
            'name'  => 'Paket Usaha Cuci Mobil & Motor',
            'short' => 'Cuci Mobil & Motor',
            'desc'  => 'Single Post Lift, Wash Lift Motor, High Pressure Cleaner, Tabung Salju, Automatic Car Wash & Kompresor',
        ],
        'servis-berkala-matic' => [
            'slug'  => 'servis-berkala-matic',
            'name'  => 'Paket Bengkel Servis Berkala & Matic',
            'short' => 'Servis & Matic',
            'desc'  => '2-Post Lift, ATF Exchanger, Oil Suction/Drain, Brake Lathe, Brake Fluid Exchanger, Injector Cleaner, Flushing AC & Gas Analyzer',
        ],
        'bengkel-truk-diesel' => [
            'slug'  => 'bengkel-truk-diesel',
            'name'  => 'Paket Bengkel Truk, Bus & Diesel',
            'short' => 'Truk & Diesel',
            'desc'  => 'Truck Tire Changer, Nitrogen FS8000, Diesel Pump Test Bench, Diesel Smoke Opacity, Grease Pump, Dongkrak Buaya 5 Ton & Tire Branding',
        ],
        'body-repair-oven-cat' => [
            'slug'  => 'body-repair-oven-cat',
            'name'  => 'Paket Bengkel Body Repair & Cat Oven',
            'short' => 'Body & Cat Oven',
            'desc'  => 'Oven Cat Heshbon, Infrared Lamp, Spot Welding, Frame Straightener, Body Repair Kit, Air Dryer & Kompresor',
        ],
        'bengkel-sepeda-motor' => [
            'slug'  => 'bengkel-sepeda-motor',
            'name'  => 'Paket Bengkel Sepeda Motor',
            'short' => 'Bengkel Motor',
            'desc'  => 'Lift Motor Heshbon/Westco, Tire Changer Motor, Scanner Motor & Special Tools Honda/Yamaha/Suzuki',
        ],
        'pengadaan-smk-blk' => [
            'slug'  => 'pengadaan-smk-blk',
            'name'  => 'Paket Pengadaan Lab SMK Otomotif & BLK',
            'short'  => 'Lab SMK & BLK',
            'desc'  => 'Trainer Otomotif, Hand Tools Set, Trolley Cabinet, Timing Light, Tune-Up Analyzer, 2-Post Lift & Lift Motor',
        ],
    ];

    /**
     * Normalize query text (lowercase, clean punctuation, canonicalize workshop spelling variants).
     */
    public function normalizeQuery(string $raw): string
    {
        $q = mb_strtolower(trim($raw), 'UTF-8');
        $q = preg_replace('/[^\p{L}\p{N}\s\-]/u', ' ', $q) ?? $q;
        $q = str_replace('-', ' ', $q);
        $q = preg_replace('/\s+/', ' ', $q) ?? $q;
        $q = trim($q);

        // Canonical replacements (Bahasa Bengkel & variasi ejaan umum)
        $replacements = [
            '/\b2\s*post\b/u'              => 'two post',
            '/\b4\s*post\b/u'              => 'four post',
            '/\b3\s+d\b/u'                 => '3d',
            '/\btyre\b/u'                  => 'tire',
            '/\bscissors\b/u'              => 'scissor',
            '/\bhidrolis\b/u'              => 'hidrolik',
            '/\bsporing\b/u'               => 'spooring',
            '/\bbalansing\b/u'             => 'balancing',
            '/\bmatik\b/u'                 => 'matic',
            '/\bbosch\s*pump\b/u'          => 'bospom',
            '/\bboschpump\b/u'             => 'bospom',
            '/\binjektor\b/u'              => 'injector',
            '/\bkompresor\b/u'             => 'compressor',
            '/\bpelek\b/u'                 => 'velg',
            '/\bshockbreaker\b/u'          => 'sokbreker',
        ];

        foreach ($replacements as $pattern => $replace) {
            $q = preg_replace($pattern, $replace, $q) ?? $q;
        }

        return trim(preg_replace('/\s+/', ' ', $q) ?? $q);
    }

    /**
     * Normalize target field text using the same canonical rules so "two post" <-> "2 post" match identically.
     */
    private function normalizeTarget(string $text): string
    {
        return $this->normalizeQuery($text);
    }

    /**
     * Search active products with multi-token relevance scoring and optional scenario/category filters.
     *
     * @return Collection<int, array{service: Service, score: int, matched_alias: ?string}>
     */
    public function search(string $rawQuery = '', array $options = []): Collection
    {
        $catalogOnly  = (bool) ($options['catalog_only'] ?? false);
        $categorySlug = $options['category_slug'] ?? null;
        $scenarioSlug = $options['scenario'] ?? null;
        $limit        = $options['limit'] ?? null;

        $query = Service::active()->with('category')->ordered();

        if ($catalogOnly) {
            $query->catalog();
        }

        if (!empty($categorySlug)) {
            $query->whereHas('category', fn ($cq) => $cq->where('slug', $categorySlug));
        }

        $services = $query->get();

        // Filter by Business Scenario if provided
        if (!empty($scenarioSlug) && isset(self::SCENARIOS[$scenarioSlug])) {
            $services = $services->filter(function (Service $s) use ($scenarioSlug) {
                $scenarios = is_array($s->business_scenarios) ? $s->business_scenarios : [];
                return in_array($scenarioSlug, $scenarios, true);
            })->values();
        }

        $normalizedQuery = $this->normalizeQuery($rawQuery);

        // No search keyword -> return ordered list
        if ($normalizedQuery === '') {
            $mapped = $services->map(fn (Service $s) => [
                'service'       => $s,
                'score'         => 0,
                'matched_alias' => null,
            ]);

            return $limit ? $mapped->take((int) $limit)->values() : $mapped->values();
        }

        $tokens = array_values(array_filter(explode(' ', $normalizedQuery), fn ($t) => mb_strlen($t) >= 2));
        if (empty($tokens)) {
            $tokens = [$normalizedQuery];
        }

        $scored = collect();

        foreach ($services as $service) {
            $normName = $this->normalizeTarget((string) $service->name);
            $normSlug = $this->normalizeTarget(str_replace('-', ' ', (string) $service->slug));
            $normCat  = $this->normalizeTarget((string) ($service->category->name ?? ''));
            $rawAliases = (string) ($service->search_aliases ?? '');
            $aliasList  = array_values(array_filter(array_map('trim', explode(',', $rawAliases))));
            $normAliasesFull = $this->normalizeTarget($rawAliases);
            $normDesc   = $this->normalizeTarget(strip_tags((string) ($service->short_desc . ' ' . $service->description)));

            $score = 0;
            $matchedAlias = null;

            // Score 100: Exact phrase in name or slug
            if (str_contains($normName, $normalizedQuery) || str_contains($normSlug, $normalizedQuery)) {
                $score = 100;
            }

            // Check individual aliases for exact/close match & matched_alias hint
            foreach ($aliasList as $alias) {
                $normAlias = $this->normalizeTarget($alias);
                if ($normAlias === '') {
                    continue;
                }
                if (str_contains($normAlias, $normalizedQuery) || str_contains($normalizedQuery, $normAlias)) {
                    if ($score < 80) {
                        $score = 80;
                    }
                    if ($matchedAlias === null) {
                        $matchedAlias = $alias;
                    }
                }
            }

            // Score 80 fallback: phrase across normalized aliases string
            if ($score < 80 && $normAliasesFull !== '' && str_contains($normAliasesFull, $normalizedQuery)) {
                $score = 80;
                $matchedAlias = $this->findBestAliasForTokens($aliasList, $tokens);
            }

            // Score 50: All tokens found across name + aliases + category
            if ($score < 50) {
                $combined = trim($normName . ' ' . $normSlug . ' ' . $normAliasesFull . ' ' . $normCat);
                $allFound = true;
                foreach ($tokens as $tok) {
                    if (!str_contains($combined, $tok)) {
                        $allFound = false;
                        break;
                    }
                }
                if ($allFound) {
                    $score = 50;
                    if ($matchedAlias === null) {
                        $matchedAlias = $this->findBestAliasForTokens($aliasList, $tokens);
                    }
                }
            }

            // Score 20: Partial token match in aliases or description
            if ($score < 20) {
                $partialHay = trim($normAliasesFull . ' ' . $normDesc . ' ' . $normName);
                $hits = 0;
                foreach ($tokens as $tok) {
                    if (str_contains($partialHay, $tok)) {
                        $hits++;
                    }
                }
                if ($hits > 0 && ($hits >= count($tokens) || (count($tokens) >= 2 && $hits >= ceil(count($tokens) / 2)))) {
                    $score = 20 + $hits;
                    if ($matchedAlias === null) {
                        $matchedAlias = $this->findBestAliasForTokens($aliasList, $tokens);
                    }
                }
            }

            if ($score > 0) {
                $scored->push([
                    'service'       => $service,
                    'score'         => $score,
                    'matched_alias' => $matchedAlias,
                ]);
            }
        }

        $sorted = $scored->sort(function ($a, $b) {
            if ($a['score'] !== $b['score']) {
                return $b['score'] <=> $a['score'];
            }
            $ordA = $a['service']->order ?? 9999;
            $ordB = $b['service']->order ?? 9999;
            if ($ordA !== $ordB) {
                return $ordA <=> $ordB;
            }
            return $a['service']->id <=> $b['service']->id;
        })->values();

        return $limit ? $sorted->take((int) $limit)->values() : $sorted;
    }

    private function findBestAliasForTokens(array $aliasList, array $tokens): ?string
    {
        $bestAlias = null;
        $bestHits = 0;

        foreach ($aliasList as $alias) {
            $norm = $this->normalizeTarget($alias);
            $hits = 0;
            foreach ($tokens as $tok) {
                if (str_contains($norm, $tok)) {
                    $hits++;
                }
            }
            if ($hits > $bestHits) {
                $bestHits = $hits;
                $bestAlias = $alias;
            }
        }

        return $bestAlias;
    }

    public function logSearch(string $rawQuery, int $resultsCount, ?string $detectedCity = null): void
    {
        $clean = mb_strtolower(trim(preg_replace('/\s+/', ' ', $rawQuery) ?? $rawQuery), 'UTF-8');
        if (mb_strlen($clean) < 3) {
            return;
        }

        try {
            SearchLog::create([
                'query'         => mb_substr($clean, 0, 255),
                'results_count' => max(0, $resultsCount),
                'detected_city' => $detectedCity ? mb_substr(trim($detectedCity), 0, 120) : null,
                'created_at'    => now(),
            ]);
        } catch (\Throwable $e) {
            // Fail silently if table not yet migrated
        }
    }
}
