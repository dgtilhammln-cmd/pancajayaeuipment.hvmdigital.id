<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\McpAuditLog;
use App\Models\McpSession;
use App\Models\McpToken;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminMcpController extends Controller
{
    private function authorizeSuperAdmin(): User
    {
        $user = User::find(session('admin_id'));
        if (!$user || !$user->is_active || $user->role !== 'superadmin') {
            abort(404);
        }
        return $user;
    }

    public function index()
    {
        $this->authorizeSuperAdmin();
        $settings = Setting::getAllAsArray();
        $tokens   = McpToken::with('user')->latest()->get();
        $sessions = McpSession::with(['user', 'token'])->where('expires_at', '>', now())->latest()->get();
        $logs     = McpAuditLog::with(['user', 'token'])->latest()->limit(30)->get();
        $mcpUrl   = url('/mcp');

        return view('admin.mcp.index', compact('settings', 'tokens', 'sessions', 'logs', 'mcpUrl'));
    }

    public function updateSettings(Request $request)
    {
        $this->authorizeSuperAdmin();

        Setting::set('mcp_enabled', $request->boolean('mcp_enabled') ? '1' : '0');
        Setting::set('mcp_require_session_login', $request->boolean('mcp_require_session_login') ? '1' : '0');
        Setting::set('mcp_session_ttl_minutes', (string) max(5, min(525600, (int) $request->input('mcp_session_ttl_minutes', 43200))));
        Setting::set('mcp_allowed_ips', trim((string) $request->input('mcp_allowed_ips', '')));

        return redirect()->route('admin.mcp.index')->with('success', 'Pengaturan keamanan MCP berhasil diperbarui.');
    }

    public function storeToken(Request $request)
    {
        $user = $this->authorizeSuperAdmin();
        $request->validate([
            'name'       => 'required|string|max:120',
            'expires_at' => 'nullable|date',
            'scopes'     => 'nullable|array',
        ]);

        $plain  = 'pje_mcp_' . Str::random(40);
        $scopes = $request->input('scopes', ['read', 'write', 'delete']);

        McpToken::create([
            'user_id'      => $user->id,
            'name'         => $request->input('name'),
            'token_hash'   => hash('sha256', $plain),
            'token_prefix' => substr($plain, 0, 12) . '...',
            'scopes'       => $scopes,
            'is_active'    => true,
            'expires_at'   => $request->input('expires_at') ?: null,
        ]);

        return redirect()->route('admin.mcp.index')
            ->with('success', 'Token MCP baru berhasil dibuat! Salin sekarang karena hanya ditampilkan 1 kali.')
            ->with('new_mcp_token', $plain);
    }

    public function toggleToken(McpToken $token)
    {
        $this->authorizeSuperAdmin();
        $token->update(['is_active' => !$token->is_active]);
        return redirect()->route('admin.mcp.index')->with('success', 'Status token diperbarui.');
    }

    public function destroyToken(McpToken $token)
    {
        $this->authorizeSuperAdmin();
        $token->delete();
        return redirect()->route('admin.mcp.index')->with('success', 'Token MCP dihapus permanen.');
    }

    public function revokeSession(McpSession $session)
    {
        $this->authorizeSuperAdmin();
        $session->delete();
        return redirect()->route('admin.mcp.index')->with('success', 'Sesi login MCP berhasil diputus.');
    }
}
