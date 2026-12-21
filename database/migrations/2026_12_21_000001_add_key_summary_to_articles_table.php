<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('articles', 'key_summary')) {
            Schema::table('articles', function (Blueprint $table) {
                $table->text('key_summary')->nullable()->after('excerpt');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('articles', 'key_summary')) {
            Schema::table('articles', function (Blueprint $table) {
                $table->dropColumn('key_summary');
            });
        }
    }
};
