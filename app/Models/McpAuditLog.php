<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McpAuditLog extends Model
{
    protected $fillable = [
        'user_id', 'mcp_token_id', 'action', 'status', 'ip_address', 'details',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function token()
    {
        return $this->belongsTo(McpToken::class, 'mcp_token_id');
    }
}
