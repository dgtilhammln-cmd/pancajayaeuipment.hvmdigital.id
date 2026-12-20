<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McpSession extends Model
{
    protected $fillable = [
        'session_id', 'mcp_token_id', 'user_id',
        'ip_address', 'user_agent', 'expires_at', 'last_activity_at',
    ];

    protected $casts = [
        'expires_at'       => 'datetime',
        'last_activity_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function token()
    {
        return $this->belongsTo(McpToken::class, 'mcp_token_id');
    }

    public function isValid(): bool
    {
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        return $this->user && $this->user->is_active;
    }
}
