<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class McpToken extends Model
{
    protected $fillable = [
        'user_id', 'name', 'token_hash', 'token_prefix',
        'scopes', 'is_active', 'expires_at', 'last_used_at',
    ];

    protected $casts = [
        'scopes'       => 'array',
        'is_active'    => 'boolean',
        'expires_at'   => 'datetime',
        'last_used_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hasScope(string $scope): bool
    {
        $scopes = $this->scopes ?? ['read', 'write', 'delete'];
        return in_array($scope, $scopes, true);
    }

    public function isValid(): bool
    {
        if (!$this->is_active) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        return $this->user && $this->user->is_active;
    }
}
