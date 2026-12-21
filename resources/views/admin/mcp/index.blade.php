@extends('layouts.admin')
@section('title', 'MCP Integrasi (Claude & Gemini)')

@section('content')
<div style="max-width:1200px;margin:0 auto;display:flex;flex-direction:column;gap:1.5rem;">
    @if(session('success'))
        <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:0.9rem 1.15rem;border-radius:12px;font-weight:600;font-size:0.88rem;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('new_mcp_token'))
        <div style="background:#eff6ff;border:1.5px solid #0084ff;padding:1.15rem 1.25rem;border-radius:14px;">
            <div style="font-weight:800;color:#0f172a;margin-bottom:0.4rem;">Token MCP Baru (Salin Sekarang — Tidak Ditampilkan Lagi)</div>
            <div style="display:flex;gap:0.6rem;align-items:center;flex-wrap:wrap;">
                <code id="newMcpTokenVal" style="background:#0f172a;color:#38bdf8;padding:0.55rem 0.9rem;border-radius:8px;font-size:0.86rem;word-break:break-all;flex:1;">{{ session('new_mcp_token') }}</code>
                <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('newMcpTokenVal').textContent);this.textContent='Tersalin!';" style="background:#0084ff;color:#fff;border:none;padding:0.55rem 1rem;border-radius:8px;font-weight:700;cursor:pointer;">Salin Token</button>
            </div>
        </div>
    @endif

    {{-- Header + Endpoint Info --}}
    <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
        <div>
            <div style="font-size:0.72rem;font-weight:800;letter-spacing:0.08em;text-transform:uppercase;color:#0084ff;margin-bottom:0.25rem;">SUPER ADMIN ONLY · MULTI-LAYER SECURITY</div>
            <h1 style="font-size:1.35rem;font-weight:800;color:#0f172a;margin:0 0 0.35rem;">Integrasi MCP Server (Claude &amp; Gemini)</h1>
            <p style="font-size:0.84rem;color:#64748b;margin:0;">Kelola koneksi Model Context Protocol untuk CRUD Produk, Kategori, Artikel, Klien, Testimoni &amp; Settings dengan keamanan berlapis.</p>
        </div>
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:0.75rem 1rem;">
            <div style="font-size:0.72rem;font-weight:700;color:#64748b;margin-bottom:0.25rem;">Endpoint URL MCP (Streamable HTTP)</div>
            <div style="display:flex;align-items:center;gap:0.5rem;">
                <code id="mcpEndpointUrl" style="font-size:0.84rem;font-weight:700;color:#0f172a;">{{ $mcpUrl }}</code>
                <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('mcpEndpointUrl').textContent);this.textContent='OK';" style="background:#eff6ff;color:#0084ff;border:none;padding:0.25rem 0.6rem;border-radius:6px;font-size:0.75rem;font-weight:700;cursor:pointer;">Salin</button>
            </div>
        </div>
    </div>

    {{-- Layer Keamanan & Settings --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
        <form method="POST" action="{{ route('admin.mcp.settings') }}" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;">
            @csrf
            <h2 style="font-size:1.05rem;font-weight:800;color:#0f172a;margin:0 0 1rem;">Pengaturan Keamanan Berlapis</h2>

            <label style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.85rem;cursor:pointer;">
                <input type="checkbox" name="mcp_enabled" value="1" {{ ($settings['mcp_enabled'] ?? '0') === '1' ? 'checked' : '' }}>
                <span style="font-weight:700;color:#0f172a;font-size:0.88rem;">Aktifkan Endpoint MCP Server (Master Switch)</span>
            </label>

            <label style="display:flex;align-items:center;gap:0.6rem;margin-bottom:1rem;cursor:pointer;">
                <input type="checkbox" name="mcp_require_session_login" value="1" {{ ($settings['mcp_require_session_login'] ?? '1') === '1' ? 'checked' : '' }}>
                <span style="font-weight:700;color:#0f172a;font-size:0.88rem;">Wajib Sesi Login (<code>mcp_auth_login</code>) Setelah Konek</span>
            </label>

            <div style="margin-bottom:1rem;">
                <label style="display:block;font-size:0.8rem;font-weight:700;color:#334155;margin-bottom:0.35rem;">Durasi Sesi Login MCP</label>
                @php $currTtl = (int) ($settings['mcp_session_ttl_minutes'] ?? 120); @endphp
                <select name="mcp_session_ttl_minutes" style="width:100%;padding:0.55rem 0.75rem;border:1px solid #cbd5e1;border-radius:8px;font-size:0.86rem;background:#fff;">
                    <option value="120" {{ $currTtl === 120 ? 'selected' : '' }}>2 Jam (120 Menit)</option>
                    <option value="1440" {{ $currTtl === 1440 ? 'selected' : '' }}>1 Hari (24 Jam)</option>
                    <option value="10080" {{ $currTtl === 10080 ? 'selected' : '' }}>7 Hari (Mingguan)</option>
                    <option value="43200" {{ $currTtl === 43200 ? 'selected' : '' }}>30 Hari (Bulanan)</option>
                    <option value="129600" {{ $currTtl === 129600 ? 'selected' : '' }}>90 Hari (3 Bulan)</option>
                    <option value="525600" {{ $currTtl === 525600 ? 'selected' : '' }}>1 Tahun (365 Hari)</option>
                </select>
            </div>

            <div style="margin-bottom:1.15rem;">
                <label style="display:block;font-size:0.8rem;font-weight:700;color:#334155;margin-bottom:0.35rem;">IP Allowlist (Opsional, pisahkan koma)</label>
                <input type="text" name="mcp_allowed_ips" value="{{ $settings['mcp_allowed_ips'] ?? '' }}" placeholder="Kosongkan untuk semua IP, atau misal: 103.10.20.1, 36.77.12.5" style="width:100%;padding:0.55rem 0.75rem;border:1px solid #cbd5e1;border-radius:8px;font-size:0.86rem;">
            </div>

            <button type="submit" style="background:#0084ff;color:#fff;border:none;padding:0.65rem 1.25rem;border-radius:10px;font-weight:700;cursor:pointer;font-size:0.86rem;">Simpan Pengaturan Keamanan</button>
        </form>

        {{-- Buat Token Baru --}}
        <form method="POST" action="{{ route('admin.mcp.tokens.store') }}" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;">
            @csrf
            <h2 style="font-size:1.05rem;font-weight:800;color:#0f172a;margin:0 0 1rem;">Buat Bearer Token MCP Baru</h2>

            <div style="margin-bottom:0.9rem;">
                <label style="display:block;font-size:0.8rem;font-weight:700;color:#334155;margin-bottom:0.35rem;">Nama Koneksi / Client *</label>
                <input type="text" name="name" required placeholder="Contoh: Claude Desktop Kantor / Gemini CLI" style="width:100%;padding:0.55rem 0.75rem;border:1px solid #cbd5e1;border-radius:8px;font-size:0.86rem;">
            </div>

            <div style="margin-bottom:0.9rem;">
                <label style="display:block;font-size:0.8rem;font-weight:700;color:#334155;margin-bottom:0.35rem;">Hak Akses Token (Scopes)</label>
                <div style="display:flex;gap:1rem;flex-wrap:wrap;font-size:0.85rem;">
                    <label><input type="checkbox" name="scopes[]" value="read" checked> Read (Lihat)</label>
                    <label><input type="checkbox" name="scopes[]" value="write" checked> Write (Tambah/Edit)</label>
                    <label><input type="checkbox" name="scopes[]" value="delete" checked> Delete (Hapus)</label>
                </div>
            </div>

            <div style="margin-bottom:1.15rem;">
                <label style="display:block;font-size:0.8rem;font-weight:700;color:#334155;margin-bottom:0.35rem;">Kadaluarsa Token (Opsional)</label>
                <input type="date" name="expires_at" style="width:100%;padding:0.55rem 0.75rem;border:1px solid #cbd5e1;border-radius:8px;font-size:0.86rem;">
            </div>

            <button type="submit" style="background:#0f172a;color:#fff;border:none;padding:0.65rem 1.25rem;border-radius:10px;font-weight:700;cursor:pointer;font-size:0.86rem;">+ Generate Token Baru</button>
        </form>
    </div>

    {{-- Panduan Koneksi Claude & Gemini --}}
    @php $displayTok = session('new_mcp_token') ?: 'TOKEN_ANDA'; @endphp
    <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;">
        <h2 style="font-size:1.05rem;font-weight:800;color:#0f172a;margin:0 0 0.75rem;">Konfigurasi Koneksi Claude &amp; Gemini (1-Klik Salin)</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:1.25rem;">
            <div>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;margin-bottom:0.4rem;">
                    <span style="font-size:0.82rem;font-weight:700;color:#334155;">Claude Desktop / Claude Code (<code>mcp-remote</code>)</span>
                    <button type="button" onclick="copyMcpBlock('mcpCfgClaude', this)" style="padding:0.28rem 0.65rem;background:#0084ff;color:#fff;border:none;border-radius:7px;font-size:0.72rem;font-weight:700;cursor:pointer;">Salin Config</button>
                </div>
                <pre id="mcpCfgClaude" style="background:#0f172a;color:#e2e8f0;padding:0.9rem;border-radius:10px;font-size:0.75rem;overflow:auto;margin:0;">{
  "mcpServers": {
    "panca-jaya": {
      "command": "npx",
      "args": [
        "-y", "mcp-remote", "{{ $mcpUrl }}",
        "--header", "Authorization: Bearer {{ $displayTok }}"
      ]
    }
  }
}</pre>
            </div>
            <div>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;margin-bottom:0.4rem;">
                    <span style="font-size:0.82rem;font-weight:700;color:#334155;">Gemini CLI / Antigravity (<code>mcp_config.json</code>)</span>
                    <button type="button" onclick="copyMcpBlock('mcpCfgGemini', this)" style="padding:0.28rem 0.65rem;background:#0084ff;color:#fff;border:none;border-radius:7px;font-size:0.72rem;font-weight:700;cursor:pointer;">Salin Config</button>
                </div>
                <pre id="mcpCfgGemini" style="background:#0f172a;color:#e2e8f0;padding:0.9rem;border-radius:10px;font-size:0.75rem;overflow:auto;margin:0;">{
  "mcpServers": {
    "panca-jaya": {
      "httpUrl": "{{ $mcpUrl }}",
      "headers": {
        "Authorization": "Bearer {{ $displayTok }}"
      }
    }
  }
}</pre>
            </div>
        </div>
        <p style="font-size:0.78rem;color:#64748b;margin:0.85rem 0 0;">
            * Setelah terhubung, cukup bilang ke AI: <em>"Login ke MCP Panca Jaya dengan email &amp; password admin saya"</em> (AI akan memanggil <code>mcp_auth_login</code>), lalu siap CRUD produk, kategori, artikel, klien, testimoni, dan settings.
        </p>
        <script>
        function copyMcpBlock(id, btn) {
            var el = document.getElementById(id);
            if (!el) return;
            navigator.clipboard.writeText(el.innerText).then(function() {
                var old = btn.textContent;
                btn.textContent = 'Tersalin!';
                setTimeout(function() { btn.textContent = old; }, 1800);
            });
        }
        </script>
    </div>

    {{-- Daftar Token --}}
    <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;">
        <h2 style="font-size:1.05rem;font-weight:800;color:#0f172a;margin:0 0 1rem;">Daftar Bearer Token ({{ $tokens->count() }})</h2>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:0.84rem;">
                <thead>
                    <tr style="border-bottom:1.5px solid #e2e8f0;text-align:left;color:#64748b;">
                        <th style="padding:0.6rem;">Nama</th>
                        <th style="padding:0.6rem;">Prefix</th>
                        <th style="padding:0.6rem;">Scopes</th>
                        <th style="padding:0.6rem;">Status</th>
                        <th style="padding:0.6rem;">Terakhir Dipakai</th>
                        <th style="padding:0.6rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tokens as $t)
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:0.65rem;font-weight:700;color:#0f172a;">{{ $t->name }}</td>
                            <td style="padding:0.65rem;"><code>{{ $t->token_prefix }}</code></td>
                            <td style="padding:0.65rem;">{{ implode(', ', $t->scopes ?? ['read','write','delete']) }}</td>
                            <td style="padding:0.65rem;">
                                <span style="padding:0.2rem 0.55rem;border-radius:999px;font-size:0.74rem;font-weight:700;background:{{ $t->is_active ? '#ecfdf5' : '#fef2f2' }};color:{{ $t->is_active ? '#059669' : '#dc2626' }};">
                                    {{ $t->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td style="padding:0.65rem;color:#64748b;">{{ $t->last_used_at ? $t->last_used_at->diffForHumans() : 'Belum pernah' }}</td>
                            <td style="padding:0.65rem;display:flex;gap:0.4rem;">
                                <form method="POST" action="{{ route('admin.mcp.tokens.toggle', $t) }}">@csrf
                                    <button type="submit" style="background:#f1f5f9;border:none;padding:0.35rem 0.65rem;border-radius:6px;font-size:0.75rem;font-weight:600;cursor:pointer;">{{ $t->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.mcp.tokens.destroy', $t) }}" onsubmit="return confirm('Hapus token ini?')">@csrf @method('DELETE')
                                    <button type="submit" style="background:#fef2f2;color:#dc2626;border:none;padding:0.35rem 0.65rem;border-radius:6px;font-size:0.75rem;font-weight:600;cursor:pointer;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="padding:1.25rem;text-align:center;color:#94a3b8;">Belum ada token MCP. Buat token di atas untuk mulai menghubungkan Claude atau Gemini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sesi Login Aktif & Audit Log --}}
    <div style="display:grid;grid-template-columns:1fr 1.3fr;gap:1.5rem;">
        <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;">
            <h2 style="font-size:1.05rem;font-weight:800;color:#0f172a;margin:0 0 1rem;">Sesi Login MCP Aktif ({{ $sessions->count() }})</h2>
            @forelse($sessions as $s)
                <div style="border:1px solid #f1f5f9;border-radius:10px;padding:0.75rem;margin-bottom:0.6rem;display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">
                    <div>
                        <div style="font-weight:700;font-size:0.84rem;color:#0f172a;">{{ $s->user->name ?? '-' }} ({{ $s->user->role ?? '-' }})</div>
                        <div style="font-size:0.74rem;color:#64748b;">IP: {{ $s->ip_address }} · Exp: {{ $s->expires_at->format('H:i d/m') }}</div>
                    </div>
                    <form method="POST" action="{{ route('admin.mcp.sessions.revoke', $s) }}">@csrf @method('DELETE')
                        <button type="submit" style="background:#fef2f2;color:#dc2626;border:none;padding:0.35rem 0.65rem;border-radius:6px;font-size:0.74rem;font-weight:700;cursor:pointer;">Putus Sesi</button>
                    </form>
                </div>
            @empty
                <div style="font-size:0.82rem;color:#94a3b8;">Tidak ada sesi login MCP aktif.</div>
            @endforelse
        </div>

        <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:1.5rem;">
            <h2 style="font-size:1.05rem;font-weight:800;color:#0f172a;margin:0 0 1rem;">Audit Log Aktivitas MCP (30 Terakhir)</h2>
            <div style="max-height:260px;overflow-y:auto;font-size:0.78rem;">
                @forelse($logs as $log)
                    <div style="padding:0.5rem 0;border-bottom:1px solid #f1f5f9;display:flex;justify-content:space-between;gap:0.5rem;">
                        <div>
                            <strong style="color:#0f172a;">{{ $log->action }}</strong>
                            <span style="color:#64748b;">({{ $log->user->email ?? 'guest' }} · {{ $log->ip_address }})</span>
                            @if($log->details)<div style="color:#64748b;font-size:0.72rem;">{{ $log->details }}</div>@endif
                        </div>
                        <span style="font-weight:700;color:{{ $log->status === 'ok' ? '#059669' : '#dc2626' }};flex-shrink:0;">{{ strtoupper($log->status) }}</span>
                    </div>
                @empty
                    <div style="color:#94a3b8;">Belum ada log aktivitas.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
