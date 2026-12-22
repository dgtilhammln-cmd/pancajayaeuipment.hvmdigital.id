<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsEvent;
use App\Models\VisitorJourney;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class TrackingController extends Controller
{
    private array $allowedTypes = ['wa_click', 'phone_click', 'email_click', 'contact_form', 'ai_visit', 'gps_location'];

    public function trackUxStep(Request $request)
    {
        $ip = $request->ip() ?? 'unknown';
        if (RateLimiter::tooManyAttempts('ux_step:' . $ip, 60)) {
            return response()->json(['ok' => false], 429);
        }
        RateLimiter::hit('ux_step:' . $ip, 60);

        $data = $request->all();
        if (empty($data)) {
            $raw = json_decode((string) $request->getContent(), true);
            if (is_array($raw)) {
                $data = $raw;
            }
        }

        $uid = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($data['visitor_uid'] ?? ''));
        $path = '/' . ltrim(substr((string) ($data['page_path'] ?? '/'), 0, 250), '/');
        if ($uid === '' || str_starts_with($path, '/admin')) {
            return response()->json(['ok' => false], 400);
        }

        $ua = strtolower((string) $request->userAgent());
        $device = preg_match('/tablet|ipad/i', $ua) ? 'tablet' : (preg_match('/mobile|android|iphone/i', $ua) ? 'mobile' : 'desktop');
        $browser = str_contains($ua, 'edg') ? 'Edge' : (str_contains($ua, 'chrome') ? 'Chrome' : (str_contains($ua, 'safari') ? 'Safari' : (str_contains($ua, 'firefox') ? 'Firefox' : 'Lainnya')));
        $os = str_contains($ua, 'android') ? 'Android' : (preg_match('/iphone|ipad|ios/i', $ua) ? 'iOS' : (str_contains($ua, 'windows') ? 'Windows' : (str_contains($ua, 'mac') ? 'macOS' : 'Lainnya')));

        $refRaw = strtolower((string) ($data['referrer'] ?? ''));
        $refSource = 'Direct';
        if (str_contains($refRaw, 'google.')) $refSource = 'Google';
        elseif (str_contains($refRaw, 'instagram.') || str_contains($refRaw, 'l.instagram')) $refSource = 'Instagram';
        elseif (str_contains($refRaw, 'facebook.') || str_contains($refRaw, 'fb.')) $refSource = 'Facebook';
        elseif (str_contains($refRaw, 'tiktok.')) $refSource = 'TikTok';
        elseif (str_contains($refRaw, 'chatgpt') || str_contains($refRaw, 'perplexity') || str_contains($refRaw, 'claude')) $refSource = 'AI Search';
        elseif ($refRaw !== '' && !str_contains($refRaw, strtolower($request->getHost()))) $refSource = 'Referral';
        elseif (str_contains($refRaw, strtolower($request->getHost()))) $refSource = 'Internal';

        $duration = max(0, min(3600, (int) ($data['duration_sec'] ?? 0)));
        $scroll   = max(0, min(100, (int) ($data['scroll_pct'] ?? 0)));
        $action   = $data['action_event'] ?? null;
        $action   = in_array($action, ['wa_click', 'form_submit'], true) ? $action : null;

        $screen = preg_replace('/[^0-9x]/', '', (string) ($data['screen_res'] ?? ''));
        $ipHash = substr(hash('sha256', (string) $ip . '|' . config('app.key')), 0, 8);

        VisitorJourney::create([
            'visitor_uid'     => substr($uid, 0, 40),
            'ip_hash'         => $ipHash,
            'device_type'     => $device,
            'screen_res'      => substr($screen, 0, 20) ?: null,
            'browser'         => $browser,
            'os'              => $os,
            'referrer_source' => $refSource,
            'city'            => session('detected_city') ?: null,
            'page_path'       => $path,
            'page_title'      => substr(trim((string) ($data['page_title'] ?? '')), 0, 180) ?: null,
            'duration_sec'    => $duration,
            'scroll_pct'      => $scroll,
            'action_event'    => $action,
            'created_at'      => now(),
        ]);

        // Lightweight probabilistic auto-clean (runs ~1 in 25 writes, zero cron needed)
        if (random_int(1, 25) === 1) {
            VisitorJourney::pruneOldRecords();
        }

        return response()->json(['ok' => true]);
    }

    public function track(Request $request, string $type)
    {
        $ip = $request->ip() ?? 'unknown';
        if (RateLimiter::tooManyAttempts('track:' . $ip, 60)) {
            return response()->json(['ok' => false, 'message' => 'Too many requests'], 429);
        }
        RateLimiter::hit('track:' . $ip, 60);

        if (!in_array($type, $this->allowedTypes)) {
            return response()->json(['ok' => false], 400);
        }

        if ($type === 'gps_location') {
            $city        = trim((string) $request->input('city', ''));
            $countryCode = strtoupper(trim((string) $request->input('country_code', 'ID')));
            $label       = $city !== '' ? ($city . ', ' . ($countryCode ?: 'ID')) : trim((string) $request->input('location', ''));

            if ($label !== '') {
                AnalyticsEvent::updateGpsLocation($label);
            }

            return response()->json(['ok' => true, 'location' => $label]);
        }

        if ($type === 'ai_visit') {
            $url      = $request->input('url', $request->header('referer'));
            $referrer = $request->input('referrer', $request->header('referer'));
            $aiSource = AnalyticsEvent::detectAiSource($url, $referrer);

            if (!$aiSource) {
                return response()->json(['ok' => true, 'ai_source' => null]);
            }

            $ip = AnalyticsEvent::resolveVisitorIp();
            $alreadyRecorded = AnalyticsEvent::ofType('pageview')
                ->where('ip_address', $ip)
                ->where('ai_source', $aiSource)
                ->where('created_at', '>=', now()->subSeconds(30))
                ->exists();

            if (!$alreadyRecorded) {
                AnalyticsEvent::record('pageview', $url, [
                    'referrer'  => $referrer,
                    'ai_source' => $aiSource,
                ]);
            }

            return response()->json(['ok' => true, 'ai_source' => $aiSource]);
        }

        AnalyticsEvent::record($type, $request->input('url', $request->header('referer')));

        return response()->json(['ok' => true]);
    }
}
