<?php

namespace App\Http\Controllers;

use App\Models\McpAuditLog;
use App\Models\McpSession;
use App\Models\McpToken;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class McpOAuthController extends Controller
{
    public function protectedResource()
    {
        $issuer = rtrim(url('/'), '/');
        return response()->json([
            'resource'                 => $issuer . '/mcp',
            'authorization_servers'    => [$issuer],
            'bearer_methods_supported' => ['header'],
            'scopes_supported'         => ['read', 'write', 'delete'],
        ]);
    }

    public function authorizationServer()
    {
        $issuer = rtrim(url('/'), '/');
        return response()->json([
            'issuer'                                => $issuer,
            'authorization_endpoint'                => $issuer . '/oauth/authorize',
            'token_endpoint'                        => $issuer . '/oauth/token',
            'registration_endpoint'                 => $issuer . '/oauth/register',
            'response_types_supported'              => ['code'],
            'grant_types_supported'                 => ['authorization_code'],
            'code_challenge_methods_supported'      => ['S256', 'plain'],
            'token_endpoint_auth_methods_supported' => ['none', 'client_secret_post', 'client_secret_basic'],
            'scopes_supported'                      => ['read', 'write', 'delete'],
        ]);
    }

    public function register(Request $request)
    {
        $data = $request->json()->all();
        if (empty($data)) {
            $data = $request->all();
        }

        $clientId = 'pje_oauth_' . Str::random(24);
        $clientData = [
            'client_id'                 => $clientId,
            'client_name'               => (string) ($data['client_name'] ?? 'MCP Connector'),
            'redirect_uris'             => (array) ($data['redirect_uris'] ?? []),
            'token_endpoint_auth_method'=> (string) ($data['token_endpoint_auth_method'] ?? 'none'),
            'created_at'                => time(),
        ];

        Cache::put('mcp_oauth_client:' . $clientId, $clientData, now()->addDays(90));

        return response()->json([
            'client_id'                  => $clientId,
            'client_name'                => $clientData['client_name'],
            'redirect_uris'              => $clientData['redirect_uris'],
            'grant_types'                => ['authorization_code'],
            'response_types'             => ['code'],
            'token_endpoint_auth_method' => 'none',
        ], 201);
    }

    public function showAuthorize(Request $request)
    {
        if (Setting::get('mcp_enabled', '0') !== '1') {
            abort(503, 'MCP Server sedang dinonaktifkan oleh Super Admin.');
        }

        return view('mcp.oauth-authorize', [
            'clientId'            => (string) $request->query('client_id', ''),
            'redirectUri'         => (string) $request->query('redirect_uri', ''),
            'state'               => (string) $request->query('state', ''),
            'codeChallenge'       => (string) $request->query('code_challenge', ''),
            'codeChallengeMethod' => (string) $request->query('code_challenge_method', 'S256'),
            'scope'               => (string) $request->query('scope', 'read write delete'),
        ]);
    }

    public function approveAuthorize(Request $request)
    {
        $request->validate([
            'email'        => 'required|email',
            'password'     => 'required|string',
            'redirect_uri' => 'required|url',
        ]);

        $user = User::where('email', $request->input('email'))->where('is_active', true)->first();
        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => 'Email atau password admin tidak valid.']);
        }

        $code = 'pje_code_' . Str::random(36);
        Cache::put('mcp_oauth_code:' . $code, [
            'user_id'               => $user->id,
            'client_id'             => (string) $request->input('client_id', ''),
            'redirect_uri'          => (string) $request->input('redirect_uri'),
            'code_challenge'        => (string) $request->input('code_challenge', ''),
            'code_challenge_method' => (string) $request->input('code_challenge_method', 'S256'),
            'scope'                 => (string) $request->input('scope', 'read write delete'),
        ], now()->addMinutes(10));

        $redirectUri = (string) $request->input('redirect_uri');
        $sep = str_contains($redirectUri, '?') ? '&' : '?';
        $target = $redirectUri . $sep . http_build_query(array_filter([
            'code'  => $code,
            'state' => $request->input('state'),
        ], fn ($v) => $v !== null && $v !== ''));

        return redirect()->away($target);
    }

    public function token(Request $request)
    {
        $grantType = (string) $request->input('grant_type', '');
        if ($grantType !== 'authorization_code') {
            return response()->json(['error' => 'unsupported_grant_type'], 400);
        }

        $code = (string) $request->input('code', '');
        $payload = Cache::pull('mcp_oauth_code:' . $code);
        if (!$payload) {
            return response()->json(['error' => 'invalid_grant', 'error_description' => 'Authorization code invalid or expired.'], 400);
        }

        $redirectUri = (string) $request->input('redirect_uri', '');
        if ($redirectUri !== '' && $redirectUri !== $payload['redirect_uri']) {
            return response()->json(['error' => 'invalid_grant', 'error_description' => 'Redirect URI mismatch.'], 400);
        }

        // Verify PKCE if code_challenge was supplied
        if (!empty($payload['code_challenge'])) {
            $verifier = (string) $request->input('code_verifier', '');
            if ($verifier === '') {
                return response()->json(['error' => 'invalid_grant', 'error_description' => 'Missing code_verifier.'], 400);
            }
            $method = strtoupper((string) ($payload['code_challenge_method'] ?? 'S256'));
            $computed = $method === 'S256'
                ? rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=')
                : $verifier;

            if (!hash_equals($payload['code_challenge'], $computed)) {
                return response()->json(['error' => 'invalid_grant', 'error_description' => 'PKCE verification failed.'], 400);
            }
        }

        $scopes = array_values(array_intersect(
            ['read', 'write', 'delete'],
            preg_split('/[\s,]+/', trim((string) ($payload['scope'] ?: 'read write delete')))
        ));
        if (empty($scopes)) {
            $scopes = ['read', 'write', 'delete'];
        }

        $ttlMinutes = max(60, (int) Setting::get('mcp_session_ttl_minutes', 43200));
        $plainToken = 'pje_mcp_' . Str::random(40);

        $token = McpToken::create([
            'user_id'      => $payload['user_id'],
            'name'         => 'OAuth Connector (' . ($payload['client_id'] ? substr($payload['client_id'], 0, 18) : 'Gemini/Claude') . ')',
            'token_hash'   => hash('sha256', $plainToken),
            'token_prefix' => substr($plainToken, 0, 12) . '...',
            'scopes'       => $scopes,
            'is_active'    => true,
            'expires_at'   => now()->addMinutes($ttlMinutes),
        ]);

        // Auto-create authenticated MCP session since user just logged in on /oauth/authorize
        McpSession::create([
            'session_id'       => 'mcpsess_' . Str::random(40),
            'mcp_token_id'     => $token->id,
            'user_id'          => $payload['user_id'],
            'ip_address'       => $request->ip(),
            'user_agent'       => substr((string) $request->userAgent(), 0, 250),
            'expires_at'       => now()->addMinutes($ttlMinutes),
            'last_activity_at' => now(),
        ]);

        McpAuditLog::create([
            'user_id'      => $payload['user_id'],
            'mcp_token_id' => $token->id,
            'action'       => 'oauth_authorize',
            'status'       => 'ok',
            'ip_address'   => $request->ip(),
            'details'      => 'OAuth 2.0 PKCE token & session issued.',
        ]);

        return response()->json([
            'access_token' => $plainToken,
            'token_type'   => 'Bearer',
            'expires_in'   => $ttlMinutes * 60,
            'scope'        => implode(' ', $scopes),
        ]);
    }
}
