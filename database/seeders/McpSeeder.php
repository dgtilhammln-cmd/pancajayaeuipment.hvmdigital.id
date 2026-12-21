<?php

namespace Database\Seeders;

use App\Models\McpToken;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class McpSeeder extends Seeder
{
    public function run(): void
    {
        // Default MCP Server Settings
        Setting::set('mcp_enabled', '1', 'boolean', 'mcp');
        Setting::set('mcp_require_session_login', '1', 'boolean', 'mcp');
        Setting::set('mcp_session_ttl_minutes', '120', 'text', 'mcp');
        if (Setting::get('mcp_allowed_ips') === null) {
            Setting::set('mcp_allowed_ips', '', 'text', 'mcp');
        }

        $superAdmin = User::where('role', 'superadmin')->first() ?? User::first();
        if (!$superAdmin) {
            return;
        }

        // Seed ready-to-connect tokens for Claude & Gemini if none exist yet
        if (McpToken::count() === 0) {
            $defaults = [
                'Claude Desktop / Code',
                'Gemini CLI / Antigravity',
            ];

            foreach ($defaults as $label) {
                $plain = 'pje_mcp_' . Str::random(40);
                McpToken::create([
                    'user_id'      => $superAdmin->id,
                    'name'         => $label,
                    'token_hash'   => hash('sha256', $plain),
                    'token_prefix' => substr($plain, 0, 14) . '...',
                    'scopes'       => ['read', 'write', 'delete'],
                    'is_active'    => true,
                    'expires_at'   => null,
                ]);

                if ($this->command) {
                    $this->command->info("MCP Token [{$label}]: {$plain}");
                }
            }
        }
    }
}
