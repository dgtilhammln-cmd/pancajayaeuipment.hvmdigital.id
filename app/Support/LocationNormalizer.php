<?php

namespace App\Support;

class LocationNormalizer
{
    /**
     * Canonical Indonesian cities/regencies with coordinates and known aliases/typos.
     */
    private static function catalog(): array
    {
        return [
            'surabaya'    => ['label' => 'Surabaya - Jawa Timur',            'lat' => -7.2575,  'lng' => 112.7521, 'aliases' => ['sby', 'surabay', 'subaya', 'surobaya', 'suroboyo', 'srubaya']],
            'sidoarjo'    => ['label' => 'Sidoarjo - Jawa Timur',            'lat' => -7.4478,  'lng' => 112.7183, 'aliases' => ['sda', 'sidoharjo', 'sidoardjo']],
            'gresik'      => ['label' => 'Gresik - Jawa Timur',              'lat' => -7.1567,  'lng' => 112.6555, 'aliases' => ['grk', 'gresk', 'gersik']],
            'lamongan'    => ['label' => 'Lamongan - Jawa Timur',            'lat' => -7.1193,  'lng' => 112.4167, 'aliases' => ['lmg', 'lamongn', 'sekaran']],
            'malang'      => ['label' => 'Malang - Jawa Timur',              'lat' => -7.9666,  'lng' => 112.6326, 'aliases' => ['mlg', 'malng', 'batu']],
            'mojokerto'   => ['label' => 'Mojokerto - Jawa Timur',           'lat' => -7.4705,  'lng' => 112.4401, 'aliases' => ['mjk', 'mojokert']],
            'pasuruan'    => ['label' => 'Pasuruan - Jawa Timur',            'lat' => -7.6453,  'lng' => 112.9075, 'aliases' => ['pas']],
            'probolinggo' => ['label' => 'Probolinggo - Jawa Timur',         'lat' => -7.7543,  'lng' => 113.2159, 'aliases' => ['prob']],
            'jember'      => ['label' => 'Jember - Jawa Timur',              'lat' => -8.1845,  'lng' => 113.6681, 'aliases' => ['jbr']],
            'banyuwangi'  => ['label' => 'Banyuwangi - Jawa Timur',          'lat' => -8.2192,  'lng' => 114.3691, 'aliases' => ['bwi']],
            'kediri'      => ['label' => 'Kediri - Jawa Timur',              'lat' => -7.8480,  'lng' => 112.0178, 'aliases' => ['kdr']],
            'blitar'      => ['label' => 'Blitar - Jawa Timur',              'lat' => -8.0955,  'lng' => 112.1609, 'aliases' => []],
            'madiun'      => ['label' => 'Madiun - Jawa Timur',              'lat' => -7.6298,  'lng' => 111.5239, 'aliases' => ['mdn_jatim']],
            'tuban'       => ['label' => 'Tuban - Jawa Timur',               'lat' => -6.8976,  'lng' => 112.0649, 'aliases' => ['tbn']],
            'bojonegoro'  => ['label' => 'Bojonegoro - Jawa Timur',          'lat' => -7.1502,  'lng' => 111.8817, 'aliases' => ['bjn']],
            'jombang'     => ['label' => 'Jombang - Jawa Timur',             'lat' => -7.5460,  'lng' => 112.2331, 'aliases' => ['jbg']],
            'nganjuk'     => ['label' => 'Nganjuk - Jawa Timur',             'lat' => -7.6051,  'lng' => 111.9035, 'aliases' => []],
            'jakarta'     => ['label' => 'Jakarta - DKI Jakarta',            'lat' => -6.2088,  'lng' => 106.8456, 'aliases' => ['jkt', 'dki', 'jakpus', 'jakbar', 'jaksel', 'jaktim', 'jakut', 'jakarta pusat', 'jakarta barat', 'jakarta selatan', 'jakarta timur', 'jakarta utara']],
            'bekasi'      => ['label' => 'Bekasi - Jawa Barat',              'lat' => -6.2383,  'lng' => 106.9756, 'aliases' => ['bks', 'cikarang']],
            'tangerang'   => ['label' => 'Tangerang - Banten',               'lat' => -6.1702,  'lng' => 106.6403, 'aliases' => ['tgr', 'tangsel', 'tangerang selatan', 'bsd']],
            'depok'       => ['label' => 'Depok - Jawa Barat',               'lat' => -6.4025,  'lng' => 106.7942, 'aliases' => ['dpk']],
            'bogor'       => ['label' => 'Bogor - Jawa Barat',               'lat' => -6.5971,  'lng' => 106.8060, 'aliases' => ['bgr']],
            'bandung'     => ['label' => 'Bandung - Jawa Barat',             'lat' => -6.9175,  'lng' => 107.6191, 'aliases' => ['bdg', 'bandug', 'cimahi']],
            'karawang'    => ['label' => 'Karawang - Jawa Barat',            'lat' => -6.3227,  'lng' => 107.3376, 'aliases' => ['krw']],
            'cirebon'     => ['label' => 'Cirebon - Jawa Barat',             'lat' => -6.7320,  'lng' => 108.5523, 'aliases' => ['crb']],
            'semarang'    => ['label' => 'Semarang - Jawa Tengah',           'lat' => -6.9667,  'lng' => 110.4167, 'aliases' => ['smg', 'semrang']],
            'surakarta'   => ['label' => 'Surakarta - Jawa Tengah',          'lat' => -7.5755,  'lng' => 110.8243, 'aliases' => ['solo', 'slo']],
            'yogyakarta'  => ['label' => 'Yogyakarta - DI Yogyakarta',       'lat' => -7.7956,  'lng' => 110.3695, 'aliases' => ['jogja', 'yogya', 'diy', 'sleman', 'bantul']],
            'denpasar'    => ['label' => 'Denpasar - Bali',                  'lat' => -8.6705,  'lng' => 115.2126, 'aliases' => ['dps', 'bali', 'badung', 'gianyar']],
            'medan'       => ['label' => 'Medan - Sumatera Utara',           'lat' => 3.5952,   'lng' => 98.6722,  'aliases' => ['mdn']],
            'palembang'   => ['label' => 'Palembang - Sumatera Selatan',     'lat' => -2.9761,  'lng' => 104.7754, 'aliases' => ['plg']],
            'pekanbaru'   => ['label' => 'Pekanbaru - Riau',                 'lat' => 0.5071,   'lng' => 101.4478, 'aliases' => ['pku']],
            'batam'       => ['label' => 'Batam - Kepulauan Riau',           'lat' => 1.0456,   'lng' => 104.0305, 'aliases' => ['btm']],
            'padang'      => ['label' => 'Padang - Sumatera Barat',          'lat' => -0.9471,  'lng' => 100.4172, 'aliases' => ['pdg']],
            'bandar lampung' => ['label' => 'Bandar Lampung - Lampung',      'lat' => -5.3971,  'lng' => 105.2668, 'aliases' => ['lampung']],
            'balikpapan'  => ['label' => 'Balikpapan - Kalimantan Timur',    'lat' => -1.2379,  'lng' => 116.8529, 'aliases' => ['bpp', 'bpn']],
            'samarinda'   => ['label' => 'Samarinda - Kalimantan Timur',     'lat' => -0.5022,  'lng' => 117.1536, 'aliases' => ['smd']],
            'banjarmasin' => ['label' => 'Banjarmasin - Kalimantan Selatan', 'lat' => -3.3194,  'lng' => 114.5908, 'aliases' => ['bjm']],
            'pontianak'   => ['label' => 'Pontianak - Kalimantan Barat',     'lat' => -0.0263,  'lng' => 109.3425, 'aliases' => ['ptk']],
            'makassar'    => ['label' => 'Makassar - Sulawesi Selatan',      'lat' => -5.1477,  'lng' => 119.4327, 'aliases' => ['mks', 'ujung pandang']],
            'manado'      => ['label' => 'Manado - Sulawesi Utara',          'lat' => 1.4748,   'lng' => 124.8421, 'aliases' => ['mnd']],
            'palu'        => ['label' => 'Palu - Sulawesi Tengah',           'lat' => -0.8917,  'lng' => 119.8707, 'aliases' => []],
            'kendari'     => ['label' => 'Kendari - Sulawesi Tenggara',      'lat' => -3.9985,  'lng' => 122.5129, 'aliases' => []],
            'mataram'     => ['label' => 'Mataram - NTB',                    'lat' => -8.5833,  'lng' => 116.1167, 'aliases' => ['lombok']],
            'kupang'      => ['label' => 'Kupang - NTT',                     'lat' => -10.1772, 'lng' => 123.6070, 'aliases' => []],
            'jayapura'    => ['label' => 'Jayapura - Papua',                 'lat' => -2.5916,  'lng' => 140.6690, 'aliases' => []],
        ];
    }

    /**
     * Normalize raw user/GPS location string into canonical "Kota - Provinsi" + coordinates.
     */
    public static function normalize(?string $rawLocation, ?float $lat = null, ?float $lng = null): ?array
    {
        $raw = trim((string) $rawLocation);
        if ($raw === '' && ($lat === null || $lng === null)) {
            return null;
        }

        $clean = strtolower(preg_replace('/\b(kota|kabupaten|kab\.?|kecamatan|kec\.?|desa|kelurahan|kel\.?|provinsi|prov\.?)\b/i', ' ', $raw));
        $tokens = array_values(array_filter(array_map('trim', preg_split('/[,\/\-\|\n]+/', $clean))));
        $words  = array_values(array_filter(array_map('trim', preg_split('/[^a-z0-9]+/', $clean))));
        $candidates = array_values(array_unique(array_merge($tokens, $words)));

        $catalog = self::catalog();

        // 1. Exact key or alias match (prioritize city-level tokens from right to left / longer phrases)
        foreach ($candidates as $cand) {
            if ($cand === '' || in_array($cand, ['indonesia', 'id', 'jawa', 'jawa timur', 'jawa barat', 'jawa tengah'], true)) {
                continue;
            }
            if (isset($catalog[$cand])) {
                return [
                    'label' => $catalog[$cand]['label'],
                    'lat'   => $lat ?? $catalog[$cand]['lat'],
                    'lng'   => $lng ?? $catalog[$cand]['lng'],
                ];
            }
            foreach ($catalog as $entry) {
                if (in_array($cand, $entry['aliases'], true)) {
                    return [
                        'label' => $entry['label'],
                        'lat'   => $lat ?? $entry['lat'],
                        'lng'   => $lng ?? $entry['lng'],
                    ];
                }
            }
        }

        // 2. Fuzzy Levenshtein match for typos (e.g., "surabay", "subaya", "sidoharjo", "lamongn")
        foreach ($candidates as $cand) {
            if (strlen($cand) < 4) {
                continue;
            }
            $bestDist = 99;
            $bestEntry = null;
            foreach ($catalog as $key => $entry) {
                $d = levenshtein($cand, $key);
                $maxAllowed = strlen($key) >= 7 ? 2 : 1;
                if ($d <= $maxAllowed && $d < $bestDist) {
                    $bestDist = $d;
                    $bestEntry = $entry;
                }
            }
            if ($bestEntry !== null) {
                return [
                    'label' => $bestEntry['label'],
                    'lat'   => $lat ?? $bestEntry['lat'],
                    'lng'   => $lng ?? $bestEntry['lng'],
                ];
            }
        }

        // 3. Fallback: Title-case the cleaned city/region
        $fallbackParts = array_values(array_filter(array_map('trim', explode(',', $raw))));
        $fallbackLabel = !empty($fallbackParts)
            ? ucwords(strtolower(implode(' - ', array_slice($fallbackParts, -2))))
            : 'Lokasi Lainnya';

        return [
            'label' => $fallbackLabel,
            'lat'   => $lat,
            'lng'   => $lng,
        ];
    }
}
