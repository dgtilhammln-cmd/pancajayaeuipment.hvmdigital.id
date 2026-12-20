<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('mcp_tokens')) {
            Schema::create('mcp_tokens', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('name', 120);
                $table->string('token_hash', 64)->unique();
                $table->string('token_prefix', 16);
                $table->json('scopes')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('mcp_sessions')) {
            Schema::create('mcp_sessions', function (Blueprint $table) {
                $table->id();
                $table->string('session_id', 80)->unique();
                $table->foreignId('mcp_token_id')->constrained('mcp_tokens')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 255)->nullable();
                $table->timestamp('expires_at');
                $table->timestamp('last_activity_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('mcp_audit_logs')) {
            Schema::create('mcp_audit_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('mcp_token_id')->nullable()->constrained('mcp_tokens')->nullOnDelete();
                $table->string('action', 100);
                $table->string('status', 30)->default('ok');
                $table->string('ip_address', 45)->nullable();
                $table->text('details')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mcp_audit_logs');
        Schema::dropIfExists('mcp_sessions');
        Schema::dropIfExists('mcp_tokens');
    }
};
