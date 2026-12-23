<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsEvent;
use App\Models\Article;
use App\Models\Client;
use App\Models\Lead;
use App\Models\McpAuditLog;
use App\Models\McpSession;
use App\Models\McpToken;
use App\Models\SearchLog;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\VisitorJourney;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class McpController extends Controller
{
    public function info(Request $request)
    {
        $authHeader = $request->header('Authorization', '');
        if (!str_starts_with($authHeader, 'Bearer ')) {
            return response()->json([
                'error'   => 'unauthorized',
                'message' => 'OAuth 2.0 or Bearer authentication required.',
            ], 401)->header(
                'WWW-Authenticate',
                'Bearer resource_metadata="' . rtrim(url('/'), '/') . '/.well-known/oauth-protected-resource"'
            );
        }

        return response()->json([
            'name'     => 'Panca Jaya Equipment MCP Server',
            'protocol' => 'MCP JSON-RPC 2.0 (Streamable HTTP)',
            'auth'     => 'OAuth 2.0 PKCE + Bearer Token',
            'status'   => Setting::get('mcp_enabled', '0') === '1' ? 'online' : 'disabled',
        ]);
    }

    public function handle(Request $request)
    {
        $ip = $request->ip();

        // Layer 1: Master Kill-Switch
        if (Setting::get('mcp_enabled', '0') !== '1') {
            return $this->rpcError(null, -32000, 'MCP Server dinonaktifkan oleh Super Admin.', 503);
        }

        // Layer 2: Rate Limiting (60 req/min per IP)
        $rateKey = 'mcp_rate:' . $ip;
        if (RateLimiter::tooManyAttempts($rateKey, 60)) {
            $this->logAudit(null, null, 'rate_limit', 'blocked', $ip, 'Terlalu banyak permintaan.');
            return $this->rpcError(null, -32001, 'Rate limit terlampaui. Coba lagi sebentar.', 429);
        }
        RateLimiter::hit($rateKey, 60);

        // Layer 3: IP Allowlist (if configured)
        $allowedIpsRaw = trim((string) Setting::get('mcp_allowed_ips', ''));
        if ($allowedIpsRaw !== '') {
            $allowed = array_filter(array_map('trim', explode(',', $allowedIpsRaw)));
            if (!in_array($ip, $allowed, true)) {
                $this->logAudit(null, null, 'ip_blocked', 'denied', $ip, 'IP tidak ada di allowlist.');
                return $this->rpcError(null, -32002, 'Akses ditolak: IP Anda tidak terdaftar pada allowlist.', 403);
            }
        }

        // Layer 4: Bearer Token Validation
        $authHeader = $request->header('Authorization', '');
        $metaHeader = 'Bearer resource_metadata="' . rtrim(url('/'), '/') . '/.well-known/oauth-protected-resource"';
        if (!str_starts_with($authHeader, 'Bearer ')) {
            return $this->rpcError(null, -32003, 'Authorization Bearer token wajib disertakan.', 401)
                ->header('WWW-Authenticate', $metaHeader);
        }
        $plainToken = trim(substr($authHeader, 7));
        $token = McpToken::where('token_hash', hash('sha256', $plainToken))->first();
        if (!$token || !$token->isValid()) {
            $this->logAudit(null, $token?->id, 'invalid_token', 'denied', $ip, 'Bearer token tidak valid atau kadaluarsa.');
            return $this->rpcError(null, -32003, 'Bearer token tidak valid, dicabut, atau sudah kadaluarsa.', 401)
                ->header('WWW-Authenticate', $metaHeader);
        }
        $token->update(['last_used_at' => now()]);

        // Parse JSON-RPC payload
        $payload = $request->json()->all();
        $id      = $payload['id'] ?? null;
        $method  = $payload['method'] ?? '';
        $params  = $payload['params'] ?? [];

        if ($method === 'initialize') {
            $reqProto = $params['protocolVersion'] ?? '2024-11-05';
            $proto = in_array($reqProto, ['2024-11-05', '2025-03-26', '2025-06-18'], true) ? $reqProto : '2024-11-05';
            $this->logAudit($token->user_id, $token->id, 'initialize', 'ok', $ip, 'Client connected (' . $proto . ').');
            return response()->json([
                'jsonrpc' => '2.0',
                'id'      => $id,
                'result'  => [
                    'protocolVersion' => $proto,
                    'capabilities'    => ['tools' => (object) []],
                    'serverInfo'      => [
                        'name'    => 'panca-jaya-equipment-mcp',
                        'version' => '1.1.0',
                    ],
                ],
            ]);
        }

        if ($method === 'notifications/initialized' || $method === 'notifications/cancelled') {
            return response('', 202);
        }

        if ($method === 'ping') {
            return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => (object) []]);
        }

        if ($method === 'tools/list') {
            return response()->json([
                'jsonrpc' => '2.0',
                'id'      => $id,
                'result'  => ['tools' => $this->toolDefinitions()],
            ]);
        }

        if ($method === 'tools/call') {
            $toolName = $params['name'] ?? '';
            $args     = $params['arguments'] ?? [];
            return $this->dispatchTool($id, $toolName, $args, $token, $request);
        }

        return $this->rpcError($id, -32601, "Method '{$method}' tidak ditemukan.", 404);
    }

    private function dispatchTool($id, string $toolName, array $args, McpToken $token, Request $request)
    {
        $ip = $request->ip();

        // Auth tools do not require an existing login session
        if ($toolName === 'mcp_auth_login') {
            return $this->handleAuthLogin($id, $args, $token, $request);
        }
        if ($toolName === 'mcp_auth_status') {
            $session = $this->resolveSession($request, $token, $args);
            return $this->toolOk($id, [
                'require_session_login' => Setting::get('mcp_require_session_login', '1') === '1',
                'authenticated'         => (bool) $session,
                'session_id'            => $session?->session_id,
                'user'                  => $session ? ['id' => $session->user->id, 'name' => $session->user->name, 'email' => $session->user->email, 'role' => $session->user->role] : null,
                'expires_at'            => $session?->expires_at?->toIso8601String(),
            ]);
        }
        if ($toolName === 'mcp_auth_logout') {
            $session = $this->resolveSession($request, $token, $args);
            if ($session) {
                $this->logAudit($session->user_id, $token->id, 'mcp_auth_logout', 'ok', $ip, 'Session closed.');
                $session->delete();
            }
            return $this->toolOk($id, ['logged_out' => true]);
        }

        // Layer 5: Mandatory Login Session Check
        $requireLogin = Setting::get('mcp_require_session_login', '1') === '1';
        $activeUser   = null;
        if ($requireLogin) {
            $session = $this->resolveSession($request, $token, $args);
            if (!$session) {
                $this->logAudit($token->user_id, $token->id, $toolName, 'denied', $ip, 'Belum login sesi MCP.');
                return $this->toolErr($id, 'Sesi login wajib dilakukan terlebih dahulu. Panggil tool `mcp_auth_login` dengan `email` dan `password` akun admin yang berhak.');
            }
            $session->update(['last_activity_at' => now()]);
            $activeUser = $session->user;
        } else {
            $activeUser = $token->user;
        }

        if (!$activeUser || !$activeUser->is_active) {
            return $this->toolErr($id, 'Akun pengguna tidak aktif.');
        }

        // Layer 6: Scope & RBAC Permission Check + Execution
        try {
            $res = $this->executeCrudTool($toolName, $args, $token, $activeUser);
            $this->logAudit($activeUser->id, $token->id, $toolName, 'ok', $ip, json_encode(array_keys($args)));
            return $this->toolOk($id, $res);
        } catch (\Throwable $e) {
            $this->logAudit($activeUser->id, $token->id, $toolName, 'error', $ip, $e->getMessage());
            return $this->toolErr($id, $e->getMessage());
        }
    }

    private function handleAuthLogin($id, array $args, McpToken $token, Request $request)
    {
        $ip       = $request->ip();
        $email    = trim((string) ($args['email'] ?? ''));
        $password = (string) ($args['password'] ?? '');

        if ($email === '' || $password === '') {
            return $this->toolErr($id, 'Parameter `email` dan `password` wajib diisi.');
        }

        // Brute-force lock per IP+email (5 attempts / 5 min)
        $bfKey = 'mcp_login_bf:' . sha1($ip . '|' . strtolower($email));
        if (RateLimiter::tooManyAttempts($bfKey, 5)) {
            $this->logAudit(null, $token->id, 'mcp_auth_login', 'blocked', $ip, "Brute-force lock: {$email}");
            return $this->toolErr($id, 'Terlalu banyak percobaan login gagal. Coba lagi dalam 5 menit.');
        }

        $user = User::where('email', $email)->first();
        if (!$user || !$user->is_active || !Hash::check($password, $user->password)) {
            RateLimiter::hit($bfKey, 300);
            $this->logAudit($user?->id, $token->id, 'mcp_auth_login', 'denied', $ip, "Login gagal untuk {$email}");
            return $this->toolErr($id, 'Email atau password salah, atau akun tidak aktif.');
        }

        RateLimiter::clear($bfKey);
        $ttlMinutes = max(5, min(525600, (int) Setting::get('mcp_session_ttl_minutes', 43200)));

        $session = McpSession::create([
            'session_id'       => 'mcpsess_' . Str::random(40),
            'mcp_token_id'     => $token->id,
            'user_id'          => $user->id,
            'ip_address'       => $ip,
            'user_agent'       => substr((string) $request->userAgent(), 0, 250),
            'expires_at'       => now()->addMinutes($ttlMinutes),
            'last_activity_at' => now(),
        ]);

        $this->logAudit($user->id, $token->id, 'mcp_auth_login', 'ok', $ip, "Login berhasil ({$user->role}).");

        return response()->json([
            'jsonrpc' => '2.0',
            'id'      => $id,
            'result'  => [
                'content' => [[
                    'type' => 'text',
                    'text' => json_encode([
                        'authenticated' => true,
                        'session_id'    => $session->session_id,
                        'user'          => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'role' => $user->role],
                        'expires_at'    => $session->expires_at->toIso8601String(),
                        'note'          => 'Sesi login aktif. Anda sekarang dapat menjalankan tool CRUD sesuai hak akses role.',
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                ]],
            ],
        ])->header('Mcp-Session-Id', $session->session_id);
    }

    private function resolveSession(Request $request, McpToken $token, array $args): ?McpSession
    {
        $sid = $request->header('Mcp-Session-Id') ?: ($args['session_id'] ?? null);
        if ($sid) {
            $s = McpSession::where('session_id', $sid)->where('mcp_token_id', $token->id)->first();
            return ($s && $s->isValid()) ? $s : null;
        }
        // Fallback: latest active session bound to this OAuth/Bearer token (cloud MCP clients rotate outbound IPs)
        $s = McpSession::where('mcp_token_id', $token->id)
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();
        return ($s && $s->isValid()) ? $s : null;
    }

    private function requireAccess(McpToken $token, User $user, string $scope, string $module): void
    {
        if (!$token->hasScope($scope)) {
            throw new \RuntimeException("Token MCP tidak memiliki scope '{$scope}'.");
        }
        if (!$user->hasPermission($module)) {
            throw new \RuntimeException("Akun {$user->email} (role: {$user->role}) tidak memiliki izin modul '{$module}'.");
        }
    }

    private function executeCrudTool(string $tool, array $args, McpToken $token, User $user)
    {
        switch ($tool) {
            // ── PRODUK (services) ───────────────────────────────────────────
            case 'list_products':
                $this->requireAccess($token, $user, 'read', 'services');
                $q = Service::with('category')->ordered();
                if (!empty($args['search'])) {
                    $s = $args['search'];
                    $q->where(fn($w) => $w->where('name', 'like', "%{$s}%")->orWhere('slug', 'like', "%{$s}%"));
                }
                if (!empty($args['category_id'])) {
                    $q->where('service_category_id', (int) $args['category_id']);
                }
                $limit = min(50, max(1, (int) ($args['limit'] ?? 20)));
                return $q->limit($limit)->get(['id', 'service_category_id', 'name', 'slug', 'is_active', 'show_in_catalog', 'rating', 'sold_count']);

            case 'get_product':
                $this->requireAccess($token, $user, 'read', 'services');
                $p = !empty($args['id']) ? Service::findOrFail((int) $args['id']) : Service::where('slug', $args['slug'] ?? '')->firstOrFail();
                return $p->load('category');

            case 'create_product':
                $this->requireAccess($token, $user, 'write', 'services');
                $catId = $args['service_category_id'] ?? null;
                if (!$catId && !empty($args['category_slug'])) {
                    $catId = ServiceCategory::where('slug', $args['category_slug'])->value('id');
                }
                $p = Service::create([
                    'service_category_id' => $catId,
                    'name'                => $args['name'],
                    'slug'                => $args['slug'] ?? Str::slug($args['name']),
                    'short_desc'          => $args['short_desc'] ?? '',
                    'description'         => $args['description'] ?? '',
                    'specifications'      => $args['specifications'] ?? null,
                    'faqs'                => $args['faqs'] ?? null,
                    'price'               => $args['price'] ?? null,
                    'rating'              => $args['rating'] ?? 4.8,
                    'sold_count'          => $args['sold_count'] ?? 1200,
                    'is_active'           => $args['is_active'] ?? true,
                    'show_in_catalog'     => $args['show_in_catalog'] ?? true,
                    'meta_title'          => $args['meta_title'] ?? null,
                    'meta_desc'           => $args['meta_desc'] ?? null,
                    'meta_keywords'       => $args['meta_keywords'] ?? null,
                ]);
                Cache::forget('services_page_data');
                Cache::forget('sitemap_xml_content');
                return $p;

            case 'update_product':
                $this->requireAccess($token, $user, 'write', 'services');
                $p = Service::findOrFail((int) $args['id']);
                $fields = array_intersect_key($args, array_flip([
                    'service_category_id', 'name', 'slug', 'short_desc', 'description',
                    'specifications', 'faqs', 'price', 'rating', 'sold_count',
                    'is_active', 'show_in_catalog', 'meta_title', 'meta_desc', 'meta_keywords',
                ]));
                $p->update($fields);
                Cache::forget('services_page_data');
                Cache::forget('sitemap_xml_content');
                return $p->fresh();

            case 'delete_product':
                $this->requireAccess($token, $user, 'delete', 'services');
                $p = Service::findOrFail((int) $args['id']);
                $p->delete();
                Cache::forget('services_page_data');
                Cache::forget('sitemap_xml_content');
                return ['deleted' => true, 'id' => (int) $args['id']];

            // ── KATEGORI (service_categories) ───────────────────────────────
            case 'list_categories':
                $this->requireAccess($token, $user, 'read', 'service_categories');
                return ServiceCategory::withCount('services')->orderBy('id')->get();

            case 'create_category':
                $this->requireAccess($token, $user, 'write', 'service_categories');
                $c = ServiceCategory::create([
                    'name'          => $args['name'],
                    'slug'          => $args['slug'] ?? Str::slug($args['name']),
                    'description'   => $args['description'] ?? '',
                    'meta_title'    => $args['meta_title'] ?? null,
                    'meta_desc'     => $args['meta_desc'] ?? null,
                    'meta_keywords' => $args['meta_keywords'] ?? null,
                ]);
                Cache::forget('services_page_data');
                return $c;

            case 'update_category':
                $this->requireAccess($token, $user, 'write', 'service_categories');
                $c = ServiceCategory::findOrFail((int) $args['id']);
                $c->update(array_intersect_key($args, array_flip(['name', 'slug', 'description', 'meta_title', 'meta_desc', 'meta_keywords'])));
                Cache::forget('services_page_data');
                return $c->fresh();

            case 'delete_category':
                $this->requireAccess($token, $user, 'delete', 'service_categories');
                ServiceCategory::findOrFail((int) $args['id'])->delete();
                Cache::forget('services_page_data');
                return ['deleted' => true, 'id' => (int) $args['id']];

            // ── ARTIKEL (articles) ──────────────────────────────────────────
            case 'list_articles':
                $this->requireAccess($token, $user, 'read', 'articles');
                $limit = min(50, max(1, (int) ($args['limit'] ?? 20)));
                return Article::latest('id')->limit($limit)->get(['id', 'title', 'slug', 'category', 'is_published', 'published_at']);

            case 'get_article':
                $this->requireAccess($token, $user, 'read', 'articles');
                return !empty($args['id']) ? Article::findOrFail((int) $args['id']) : Article::where('slug', $args['slug'] ?? '')->firstOrFail();

            case 'create_article':
                $this->requireAccess($token, $user, 'write', 'articles');
                $a = Article::create([
                    'title'        => $args['title'],
                    'slug'         => $args['slug'] ?? Str::slug($args['title']),
                    'category'     => $args['category'] ?? 'Tips Bengkel',
                    'excerpt'      => $args['excerpt'] ?? Str::limit(strip_tags($args['content'] ?? ''), 150),
                    'content'      => $args['content'] ?? '',
                    'is_published' => $args['is_published'] ?? true,
                    'published_at' => $args['published_at'] ?? now(),
                    'meta_title'   => $args['meta_title'] ?? $args['title'],
                    'meta_desc'    => $args['meta_desc'] ?? null,
                ]);
                Cache::forget('sitemap_xml_content');
                return $a;

            case 'update_article':
                $this->requireAccess($token, $user, 'write', 'articles');
                $a = Article::findOrFail((int) $args['id']);
                $a->update(array_intersect_key($args, array_flip(['title', 'slug', 'category', 'excerpt', 'content', 'is_published', 'meta_title', 'meta_desc'])));
                Cache::forget('sitemap_xml_content');
                return $a->fresh();

            case 'delete_article':
                $this->requireAccess($token, $user, 'delete', 'articles');
                Article::findOrFail((int) $args['id'])->delete();
                Cache::forget('sitemap_xml_content');
                return ['deleted' => true, 'id' => (int) $args['id']];

            // ── KLIEN (clients) ─────────────────────────────────────────────
            case 'list_clients':
                $this->requireAccess($token, $user, 'read', 'clients');
                return Client::ordered()->get();

            case 'create_client':
                $this->requireAccess($token, $user, 'write', 'clients');
                return Client::create([
                    'name'      => $args['name'],
                    'alt_text'  => $args['alt_text'] ?? ($args['name'] . ' customer Panca Jaya Equipment'),
                    'city'      => $args['city'] ?? null,
                    'industry'  => $args['industry'] ?? null,
                    'order'     => $args['order'] ?? 0,
                    'is_active' => $args['is_active'] ?? true,
                ]);

            case 'update_client':
                $this->requireAccess($token, $user, 'write', 'clients');
                $cl = Client::findOrFail((int) $args['id']);
                $cl->update(array_intersect_key($args, array_flip(['name', 'alt_text', 'city', 'industry', 'order', 'is_active'])));
                return $cl->fresh();

            case 'delete_client':
                $this->requireAccess($token, $user, 'delete', 'clients');
                Client::findOrFail((int) $args['id'])->delete();
                return ['deleted' => true, 'id' => (int) $args['id']];

            // ── TESTIMONI (testimonials) ────────────────────────────────────
            case 'list_testimonials':
                $this->requireAccess($token, $user, 'read', 'testimonials');
                return Testimonial::ordered()->get();

            case 'create_testimonial':
                $this->requireAccess($token, $user, 'write', 'testimonials');
                return Testimonial::create([
                    'name'      => $args['name'],
                    'company'   => $args['company'] ?? '',
                    'content'   => $args['content'],
                    'rating'    => $args['rating'] ?? 5,
                    'is_active' => $args['is_active'] ?? true,
                ]);

            case 'delete_testimonial':
                $this->requireAccess($token, $user, 'delete', 'testimonials');
                Testimonial::findOrFail((int) $args['id'])->delete();
                return ['deleted' => true, 'id' => (int) $args['id']];

            // ── ANALYTICS, REPORTS & UX JOURNEY (Read-Only) ───────────────
            case 'get_analytics_summary':
                $this->requireAccess($token, $user, 'read', 'analytics');
                $days = max(1, min(365, (int) ($args['days'] ?? 30)));
                $from = !empty($args['start_date']) ? \Carbon\Carbon::parse($args['start_date'])->startOfDay() : now()->subDays($days)->startOfDay();
                $to   = !empty($args['end_date']) ? \Carbon\Carbon::parse($args['end_date'])->endOfDay() : now()->endOfDay();

                $pageviews   = AnalyticsEvent::ofType('pageview')->whereBetween('created_at', [$from, $to])->count();
                $waClicks    = AnalyticsEvent::ofType('wa_click')->whereBetween('created_at', [$from, $to])->count();
                $phoneClicks = AnalyticsEvent::ofType('phone_click')->whereBetween('created_at', [$from, $to])->count();
                $emailClicks = AnalyticsEvent::ofType('email_click')->whereBetween('created_at', [$from, $to])->count();
                $leadsCount  = Lead::whereBetween('created_at', [$from, $to])->count();

                return [
                    'period'          => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
                    'pageviews'       => $pageviews,
                    'wa_clicks'       => $waClicks,
                    'phone_clicks'    => $phoneClicks,
                    'email_clicks'    => $emailClicks,
                    'leads_count'     => $leadsCount,
                    'conversion_rate' => $waClicks > 0 ? round(($leadsCount / $waClicks) * 100, 2) : 0,
                    'ai_sources'      => AnalyticsEvent::aiSourceBreakdown($from, $to),
                    'top_pages'       => AnalyticsEvent::topPagesByPath($from, $to, 15),
                ];

            case 'get_ux_journeys':
                $this->requireAccess($token, $user, 'read', 'analytics');
                $days   = max(1, min(180, (int) ($args['days'] ?? 14)));
                $limit  = max(1, min(100, (int) ($args['limit'] ?? 30)));
                $device = (string) ($args['device'] ?? 'all');

                $q = VisitorJourney::where('created_at', '>=', now()->subDays($days));
                if (in_array($device, ['mobile', 'desktop', 'tablet'], true)) {
                    $q->where('device_type', $device);
                }
                $rows = $q->orderBy('id', 'asc')->limit(2000)->get();

                $grouped = $rows->groupBy('visitor_uid')->map(function ($steps, $uid) {
                    $first = $steps->first();
                    $last  = $steps->last();
                    return [
                        'short_id'    => strtoupper(substr(str_replace(['pj_', '_'], '', $uid), -6)),
                        'ip_hash'     => $first->ip_hash ?: '-',
                        'device_type' => $first->device_type,
                        'screen_res'  => $first->screen_res ?: '-',
                        'browser'     => $first->browser,
                        'os'          => $first->os,
                        'city'        => $steps->pluck('city')->filter()->first() ?: '-',
                        'source'      => $first->referrer_source ?: 'Direct',
                        'entry_page'  => $first->page_path,
                        'exit_page'   => $last->page_path,
                        'steps_count' => $steps->count(),
                        'total_sec'   => (int) $steps->sum('duration_sec'),
                        'max_scroll'  => (int) $steps->max('scroll_pct'),
                        'converted'   => $steps->contains(fn ($s) => !empty($s->action_event)),
                        'started_at'  => $first->created_at?->toIso8601String(),
                        'last_ts'     => $last->created_at?->timestamp ?? 0,
                        'steps'       => $steps->map(fn ($s) => [
                            'path'   => $s->page_path,
                            'sec'    => $s->duration_sec,
                            'scroll' => $s->scroll_pct,
                            'action' => $s->action_event,
                        ])->values()->all(),
                    ];
                })->sortByDesc('last_ts')->values();

                $totalSess = $grouped->count();
                return [
                    'retention_days' => (int) Setting::get('ux_retention_days', '14'),
                    'sessions_count' => $totalSess,
                    'mobile_pct'     => $totalSess > 0 ? round(($grouped->where('device_type', 'mobile')->count() / $totalSess) * 100) : 0,
                    'desktop_pct'    => $totalSess > 0 ? round(($grouped->where('device_type', 'desktop')->count() / $totalSess) * 100) : 0,
                    'avg_duration'   => $rows->count() > 0 ? round($rows->avg('duration_sec')) : 0,
                    'avg_scroll'     => $rows->count() > 0 ? round($rows->avg('scroll_pct')) : 0,
                    'converted_cnt'  => $grouped->where('converted', true)->count(),
                    'sessions'       => $grouped->take($limit)->values()->all(),
                ];

            case 'list_leads':
                $this->requireAccess($token, $user, 'read', 'leads');
                $limit = max(1, min(100, (int) ($args['limit'] ?? 30)));
                $q = Lead::latest();
                if (!empty($args['status'])) {
                    $q->where('status', $args['status']);
                }
                if (!empty($args['days'])) {
                    $q->where('created_at', '>=', now()->subDays(max(1, (int) $args['days'])));
                }
                return $q->limit($limit)->get(['id', 'ref_code', 'lead_type', 'name', 'company', 'location', 'phone', 'product', 'source', 'device_type', 'wa_number', 'status', 'utm_source', 'utm_campaign', 'created_at'])
                    ->map(function (Lead $l) {
                        $row = $l->toArray();
                        $row['marketing_name'] = \App\Models\WaSetting::findMarketingNameByNumber($l->wa_number);
                        return $row;
                    });

            case 'get_lead':
                $this->requireAccess($token, $user, 'read', 'leads');
                $lead = Lead::findOrFail((int) $args['id']);
                $journey = !empty($lead->visitor_uid)
                    ? VisitorJourney::where('visitor_uid', $lead->visitor_uid)->orderBy('id')->get(['page_path', 'duration_sec', 'scroll_pct', 'action_event', 'created_at'])
                    : [];
                return [
                    'lead'           => $lead,
                    'marketing_name' => \App\Models\WaSetting::findMarketingNameByNumber($lead->wa_number),
                    'ux_journey'     => $journey,
                ];

            case 'list_search_logs':
                $this->requireAccess($token, $user, 'read', 'analytics');
                $limit = max(1, min(100, (int) ($args['limit'] ?? 30)));
                $q = SearchLog::query();
                if (!empty($args['only_zero_results'])) {
                    $q->where('results_count', 0);
                }
                return $q->selectRaw('query, COUNT(*) as search_count, MAX(results_count) as results_count, MAX(created_at) as last_searched_at')
                    ->groupBy('query')
                    ->orderByDesc('search_count')
                    ->limit($limit)
                    ->get();

            default:
                throw new \RuntimeException("Tool '{$tool}' tidak dikenal.");
        }
    }

    private function logAudit(?int $userId, ?int $tokenId, string $action, string $status, ?string $ip, string $details = ''): void
    {
        McpAuditLog::create([
            'user_id'      => $userId,
            'mcp_token_id' => $tokenId,
            'action'       => $action,
            'status'       => $status,
            'ip_address'   => $ip,
            'details'      => substr($details, 0, 500),
        ]);
    }

    private function toolOk($id, $data)
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id'      => $id,
            'result'  => [
                'content' => [[
                    'type' => 'text',
                    'text' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                ]],
            ],
        ]);
    }

    private function toolErr($id, string $msg)
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id'      => $id,
            'result'  => [
                'isError' => true,
                'content' => [['type' => 'text', 'text' => $msg]],
            ],
        ]);
    }

    private function rpcError($id, int $code, string $message, int $httpStatus = 400)
    {
        return response()->json([
            'jsonrpc' => '2.0',
            'id'      => $id,
            'error'   => ['code' => $code, 'message' => $message],
        ], $httpStatus);
    }

    private function toolDefinitions(): array
    {
        $obj = fn(array $props, array $req = []) => [
            'type'       => 'object',
            'properties' => empty($props) ? (object) [] : $props,
            'required'   => $req,
        ];
        $str = fn(string $d) => ['type' => 'string', 'description' => $d];
        $int = fn(string $d) => ['type' => 'integer', 'description' => $d];
        $bool = fn(string $d) => ['type' => 'boolean', 'description' => $d];

        return [
            ['name' => 'mcp_auth_login', 'description' => 'Wajib dipanggil pertama kali setelah konek untuk login sesi admin.', 'inputSchema' => $obj(['email' => $str('Email admin'), 'password' => $str('Password admin')], ['email', 'password'])],
            ['name' => 'mcp_auth_status', 'description' => 'Cek status sesi login MCP saat ini.', 'inputSchema' => $obj([])],
            ['name' => 'mcp_auth_logout', 'description' => 'Akhiri sesi login MCP.', 'inputSchema' => $obj([])],

            ['name' => 'list_products', 'description' => 'Lihat daftar produk.', 'inputSchema' => $obj(['search' => $str('Kata kunci'), 'category_id' => $int('ID kategori'), 'limit' => $int('Maksimal data')])],
            ['name' => 'get_product', 'description' => 'Detail 1 produk via id atau slug.', 'inputSchema' => $obj(['id' => $int('ID produk'), 'slug' => $str('Slug produk')])],
            ['name' => 'create_product', 'description' => 'Tambah produk baru.', 'inputSchema' => $obj(['name' => $str('Nama produk'), 'service_category_id' => $int('ID kategori'), 'short_desc' => $str('Deskripsi singkat'), 'description' => $str('Deskripsi HTML'), 'show_in_catalog' => $bool('Tampil di /product')], ['name'])],
            ['name' => 'update_product', 'description' => 'Update produk berdasarkan id.', 'inputSchema' => $obj(['id' => $int('ID produk'), 'name' => $str('Nama produk'), 'short_desc' => $str('Deskripsi singkat'), 'description' => $str('Deskripsi HTML'), 'is_active' => $bool('Aktif'), 'show_in_catalog' => $bool('Tampil di /product')], ['id'])],
            ['name' => 'delete_product', 'description' => 'Hapus produk berdasarkan id.', 'inputSchema' => $obj(['id' => $int('ID produk')], ['id'])],

            ['name' => 'list_categories', 'description' => 'Lihat semua kategori produk.', 'inputSchema' => $obj([])],
            ['name' => 'create_category', 'description' => 'Tambah kategori produk baru.', 'inputSchema' => $obj(['name' => $str('Nama kategori'), 'slug' => $str('Slug URL'), 'description' => $str('Deskripsi')], ['name'])],
            ['name' => 'update_category', 'description' => 'Update kategori produk.', 'inputSchema' => $obj(['id' => $int('ID kategori'), 'name' => $str('Nama'), 'slug' => $str('Slug'), 'description' => $str('Deskripsi')], ['id'])],
            ['name' => 'delete_category', 'description' => 'Hapus kategori produk.', 'inputSchema' => $obj(['id' => $int('ID kategori')], ['id'])],

            ['name' => 'list_articles', 'description' => 'Lihat daftar artikel.', 'inputSchema' => $obj(['limit' => $int('Maksimal data')])],
            ['name' => 'get_article', 'description' => 'Detail artikel via id atau slug.', 'inputSchema' => $obj(['id' => $int('ID artikel'), 'slug' => $str('Slug artikel')])],
            ['name' => 'create_article', 'description' => 'Buat artikel baru.', 'inputSchema' => $obj(['title' => $str('Judul artikel'), 'category' => $str('Kategori'), 'content' => $str('Konten HTML'), 'is_published' => $bool('Publish')], ['title', 'content'])],
            ['name' => 'update_article', 'description' => 'Update artikel.', 'inputSchema' => $obj(['id' => $int('ID artikel'), 'title' => $str('Judul'), 'content' => $str('Konten HTML'), 'is_published' => $bool('Publish')], ['id'])],
            ['name' => 'delete_article', 'description' => 'Hapus artikel.', 'inputSchema' => $obj(['id' => $int('ID artikel')], ['id'])],

            ['name' => 'list_clients', 'description' => 'Lihat daftar klien.', 'inputSchema' => $obj([])],
            ['name' => 'create_client', 'description' => 'Tambah klien baru.', 'inputSchema' => $obj(['name' => $str('Nama klien'), 'alt_text' => $str('Alt text logo'), 'city' => $str('Kota')], ['name'])],
            ['name' => 'update_client', 'description' => 'Update data klien.', 'inputSchema' => $obj(['id' => $int('ID klien'), 'name' => $str('Nama klien'), 'alt_text' => $str('Alt text')], ['id'])],
            ['name' => 'delete_client', 'description' => 'Hapus klien.', 'inputSchema' => $obj(['id' => $int('ID klien')], ['id'])],

            ['name' => 'list_testimonials', 'description' => 'Lihat daftar testimoni.', 'inputSchema' => $obj([])],
            ['name' => 'create_testimonial', 'description' => 'Tambah testimoni baru.', 'inputSchema' => $obj(['name' => $str('Nama'), 'company' => $str('Perusahaan/Bengkel'), 'content' => $str('Isi testimoni')], ['name', 'content'])],
            ['name' => 'delete_testimonial', 'description' => 'Hapus testimoni.', 'inputSchema' => $obj(['id' => $int('ID testimoni')], ['id'])],

            ['name' => 'get_analytics_summary', 'description' => 'Baca ringkasan laporan analytics (pageview, klik WA/telp/email, leads, konversi, AI search, top pages).', 'inputSchema' => $obj(['days' => $int('Jumlah hari terakhir (default 30)'), 'start_date' => $str('Tanggal mulai YYYY-MM-DD'), 'end_date' => $str('Tanggal akhir YYYY-MM-DD')])],
            ['name' => 'get_ux_journeys', 'description' => 'Baca lengkap data User Experience & Visitor Journey (mobile/desktop, durasi aktif, scroll depth, alur halaman per visitor).', 'inputSchema' => $obj(['days' => $int('Jumlah hari terakhir (default 14)'), 'device' => $str('Filter: all, mobile, desktop, tablet'), 'limit' => $int('Maksimal sesi (default 30)')])],
            ['name' => 'list_leads', 'description' => 'Baca daftar laporan leads masuk & rotasi WA marketing.', 'inputSchema' => $obj(['status' => $str('Filter status: new, contacted, closed'), 'days' => $int('Filter N hari terakhir'), 'limit' => $int('Maksimal data (default 30)')])],
            ['name' => 'get_lead', 'description' => 'Detail lengkap 1 lead beserta riwayat halaman UX Journey sebelum menghubungi.', 'inputSchema' => $obj(['id' => $int('ID lead')], ['id'])],
            ['name' => 'list_search_logs', 'description' => 'Baca log pencarian produk pengunjung (termasuk kata kunci tanpa hasil).', 'inputSchema' => $obj(['only_zero_results' => $bool('Hanya pencarian 0 hasil'), 'limit' => $int('Maksimal data')])],
        ];
    }
}
