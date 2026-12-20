<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsEvent;
use Illuminate\Http\Request;

class AdminAnalyticsController extends Controller
{
    public function index()
    {
        return view('admin.analytics.index');
    }

    public function realtime()
    {
        $since = now()->subMinutes(60);
        $active = AnalyticsEvent::ofType('pageview')
            ->where('created_at', '>=', $since)
            ->count();

        $locations = \App\Models\Lead::where('created_at', '>=', $since)
            ->whereNotNull('location')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get(['location', 'latitude', 'longitude'])
            ->map(fn($l) => \App\Support\LocationNormalizer::normalize($l->location, $l->latitude ? (float)$l->latitude : null, $l->longitude ? (float)$l->longitude : null)['label'] ?? null)
            ->filter()
            ->unique()
            ->take(5)
            ->values();

        return response()->json([
            'active'    => $active,
            'locations' => $locations,
        ]);
    }

    public function boundary(Request $request)
    {
        $raw = trim((string) $request->input('q', ''));
        if ($raw === '') {
            return response()->json(['geojson' => null]);
        }

        // Convert "Lamongan - Jawa Timur" -> "Lamongan, Jawa Timur, Indonesia"
        $searchQuery = str_replace(' - ', ', ', $raw) . ', Indonesia';
        $cacheKey = 'geo_boundary_' . md5(strtolower($searchQuery));

        $geojson = \Illuminate\Support\Facades\Cache::remember($cacheKey, now()->addDays(30), function () use ($searchQuery) {
            try {
                $res = \Illuminate\Support\Facades\Http::timeout(8)
                    ->withHeaders(['User-Agent' => 'PancaJayaEquipmentAdmin/1.0'])
                    ->get('https://nominatim.openstreetmap.org/search', [
                        'q'               => $searchQuery,
                        'format'          => 'geojson',
                        'polygon_geojson' => 1,
                        'limit'           => 1,
                    ]);
                if ($res->successful()) {
                    $json = $res->json();
                    if (!empty($json['features'][0]['geometry'])) {
                        $geom = $json['features'][0]['geometry'];
                        if (in_array($geom['type'] ?? '', ['Polygon', 'MultiPolygon'], true)) {
                            return $json['features'][0];
                        }
                    }
                }
            } catch (\Throwable $e) {
            }
            return null;
        });

        return response()->json(['geojson' => $geojson]);
    }

    public function data(Request $request)
    {
        $period = $request->input('period', '30');
        $from   = match($period) {
            '7'      => now()->subDays(6)->startOfDay(),
            '30'     => now()->subDays(29)->startOfDay(),
            '365'    => now()->subDays(364)->startOfDay(),
            'custom' => \Carbon\Carbon::parse($request->input('from'))->startOfDay(),
            default  => now()->subDays(29)->startOfDay(),
        };
        $to = $period === 'custom'
            ? \Carbon\Carbon::parse($request->input('to'))->endOfDay()
            : now()->endOfDay();

        $types = ['pageview', 'wa_click'];
        $summary = [];
        foreach ($types as $type) {
            $summary[$type] = AnalyticsEvent::ofType($type)->whereBetween('created_at', [$from, $to])->count();
        }

        $leadsCount = \App\Models\Lead::whereBetween('created_at', [$from, $to])->count();
        $summary['leads'] = $leadsCount;
        $summary['ctr'] = $summary['wa_click'] > 0 ? round(($leadsCount / $summary['wa_click']) * 100, 2) : 0;

        // Daily chart pageviews
        $daily = AnalyticsEvent::ofType('pageview')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')->orderBy('date')
            ->pluck('count', 'date');

        // Daily chart wa clicks
        $waDaily = AnalyticsEvent::ofType('wa_click')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')->orderBy('date')
            ->pluck('count', 'date');

        // Daily chart leads
        $leadsDaily = \App\Models\Lead::whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')->orderBy('date')
            ->pluck('count', 'date');

        $days   = (int) $from->diffInDays($to) + 1;
        $labels = [];
        $visitorValues = [];
        $waValues = [];
        $leadsValues = [];
        for ($i = 0; $i < $days; $i++) {
            $date     = $from->copy()->addDays($i)->format('Y-m-d');
            $labels[] = $from->copy()->addDays($i)->format('d/m');
            $visitorValues[] = $daily[$date] ?? 0;
            $waValues[] = $waDaily[$date] ?? 0;
            $leadsValues[] = $leadsDaily[$date] ?? 0;
        }

        // Device breakdown
        $devices = AnalyticsEvent::ofType('pageview')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('device_type, COUNT(*) as count')
            ->groupBy('device_type')
            ->pluck('count', 'device_type');

        // Top pages (normalized by path so http/https/domains/UTM don't split '/')
        $topPages = AnalyticsEvent::topPagesByPath($from, $to, 10);

        // Top Locations from GPS & Lead Form (Smart Normalized: sby/surabay -> Surabaya - Jawa Timur)
        $leadRows = \App\Models\Lead::whereBetween('created_at', [$from, $to])
            ->where(function ($q) {
                $q->whereNotNull('location')->where('location', '!=', '')
                  ->orWhere(function ($q2) {
                      $q2->whereNotNull('latitude')->whereNotNull('longitude');
                  });
            })
            ->get(['location', 'latitude', 'longitude']);

        $locBuckets = [];
        foreach ($leadRows as $lr) {
            $norm = \App\Support\LocationNormalizer::normalize(
                $lr->location,
                $lr->latitude !== null ? (float) $lr->latitude : null,
                $lr->longitude !== null ? (float) $lr->longitude : null
            );
            if (!$norm || empty($norm['label'])) continue;
            $lbl = $norm['label'];
            if (!isset($locBuckets[$lbl])) {
                $locBuckets[$lbl] = [
                    'label' => $lbl,
                    'count' => 0,
                    'lat'   => $norm['lat'],
                    'lng'   => $norm['lng'],
                ];
            }
            $locBuckets[$lbl]['count']++;
            if ($locBuckets[$lbl]['lat'] === null && $norm['lat'] !== null) {
                $locBuckets[$lbl]['lat'] = $norm['lat'];
                $locBuckets[$lbl]['lng'] = $norm['lng'];
            }
        }

        uasort($locBuckets, fn($a, $b) => $b['count'] <=> $a['count']);
        $topLocBuckets = array_slice(array_values($locBuckets), 0, 12);
        $locations = collect($topLocBuckets)->pluck('count', 'label');
        $mapLocations = $topLocBuckets;

        // AI Search Tracking breakdown & recent entries
        $aiSources = AnalyticsEvent::aiSourceBreakdown($from, $to);

        $aiTotal = $aiSources->sum();

        $aiRecent = AnalyticsEvent::ofType('pageview')
            ->whereBetween('created_at', [$from, $to])
            ->whereNotNull('ai_source')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get(['ai_source', 'page_url', 'utm_source', 'referrer', 'created_at'])
            ->map(function ($row) {
                $path = parse_url($row->page_url ?? '/', PHP_URL_PATH) ?: '/';
                return [
                    'source'   => $row->ai_source,
                    'path'     => $path,
                    'via'      => $row->utm_source ? 'UTM: ' . $row->utm_source : 'Referrer',
                    'time_ago' => $row->created_at ? $row->created_at->diffForHumans() : '-',
                ];
            });

        return response()->json([
            'summary'       => $summary,
            'labels'        => $labels,
            'visitorValues' => $visitorValues,
            'waValues'      => $waValues,
            'leadsValues'   => $leadsValues,
            'devices'       => $devices,
            'top_pages'     => $topPages,
            'locations'     => $locations,
            'map_locations' => $mapLocations,
            'ai_total'      => $aiTotal,
            'ai_sources'    => $aiSources,
            'ai_recent'     => $aiRecent,
        ]);
    }

    public function exportXls(Request $request)
    {
        if (!$request->start_date || !$request->end_date) {
            return back()->with('error', 'Silakan filter periode tanggal terlebih dahulu sebelum men-download laporan.');
        }

        $from = \Carbon\Carbon::parse($request->start_date)->startOfDay();
        $to   = \Carbon\Carbon::parse($request->end_date)->endOfDay();
        $days = (int) $from->diffInDays($to) + 1;

        $pageviews = AnalyticsEvent::ofType('pageview')->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')->pluck('count', 'date');
            
        $waClicks = AnalyticsEvent::ofType('wa_click')->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')->pluck('count', 'date');

        $leads = \App\Models\Lead::whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')->pluck('count', 'date');

        $compName = \Illuminate\Support\Str::slug(\App\Models\Setting::get('company_name', config('app.name')));
        $filename = "Laporan_{$compName}_{$from->format('Ymd')}_{$to->format('Ymd')}.csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($days, $from, $pageviews, $waClicks, $leads) {
            $file = fopen('php://output', 'w');
            
            // Watermark / Info
            fputcsv($file, ['Generated By:', 'System hvmdigital.id']);
            fputcsv($file, ['Periode:', $from->format('d/M/Y') . ' - ' . $from->copy()->addDays($days-1)->format('d/M/Y')]);
            fputcsv($file, []);

            fputcsv($file, ['Tanggal', 'Bulan', 'Tahun', 'Visitor', 'Klik WA', 'Leads', 'CTR Conversi Leads (%)']);

            for ($i = 0; $i < $days; $i++) {
                $dateObj = $from->copy()->addDays($i);
                $dateStr = $dateObj->format('Y-m-d');

                $v = $pageviews[$dateStr] ?? 0;
                $w = $waClicks[$dateStr] ?? 0;
                $l = $leads[$dateStr] ?? 0;
                $c = $w > 0 ? round(($l / $w) * 100, 2) : 0;

                fputcsv($file, [
                    $dateObj->format('d'),
                    $dateObj->format('M'),
                    $dateObj->format('Y'),
                    $v,
                    $w,
                    $l,
                    $c
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        if (!$request->start_date || !$request->end_date) {
            return back()->with('error', 'Silakan filter periode tanggal terlebih dahulu sebelum men-download laporan.');
        }

        $from = \Carbon\Carbon::parse($request->start_date)->startOfDay();
        $to   = \Carbon\Carbon::parse($request->end_date)->endOfDay();
        $days = (int) $from->diffInDays($to) + 1;

        $pageviews = AnalyticsEvent::ofType('pageview')->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')->pluck('count', 'date');
            
        $waClicks = AnalyticsEvent::ofType('wa_click')->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')->pluck('count', 'date');

        $leads = \App\Models\Lead::whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')->pluck('count', 'date');

        $data = [];
        $totals = ['v' => 0, 'w' => 0, 'l' => 0];

        for ($i = 0; $i < $days; $i++) {
            $dateObj = $from->copy()->addDays($i);
            $dateStr = $dateObj->format('Y-m-d');

            $v = $pageviews[$dateStr] ?? 0;
            $w = $waClicks[$dateStr] ?? 0;
            $l = $leads[$dateStr] ?? 0;
            $c = $w > 0 ? round(($l / $w) * 100, 2) : 0;

            $totals['v'] += $v;
            $totals['w'] += $w;
            $totals['l'] += $l;

            $data[] = [
                'date'  => $dateObj->format('d/m/Y'),
                'label' => $dateObj->format('d/m'),
                'tgl'   => $dateObj->format('d'),
                'bln'   => $dateObj->format('M'),
                'thn'   => $dateObj->format('Y'),
                'v'     => $v,
                'w'     => $w,
                'l'     => $l,
                'c'     => $c
            ];
        }

        $totals['c'] = $totals['w'] > 0 ? round(($totals['l'] / $totals['w']) * 100, 2) : 0;

        $topPages  = AnalyticsEvent::topPagesByPath($from, $to, 5);
        $aiSources = AnalyticsEvent::aiSourceBreakdown($from, $to);
        $aiTotal   = $aiSources->sum();

        return view('admin.exports.analytics_pdf', compact('data', 'totals', 'topPages', 'aiSources', 'aiTotal', 'from', 'to'));
    }
}
