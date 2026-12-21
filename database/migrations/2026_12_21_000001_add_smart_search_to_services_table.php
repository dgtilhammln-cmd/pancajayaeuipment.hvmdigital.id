<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'search_aliases')) {
                $table->text('search_aliases')->nullable()->after('meta_keywords');
            }
            if (!Schema::hasColumn('services', 'business_scenarios')) {
                $table->json('business_scenarios')->nullable()->after('search_aliases');
            }
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasColumn('services', 'business_scenarios')) {
                $table->dropColumn('business_scenarios');
            }
            if (Schema::hasColumn('services', 'search_aliases')) {
                $table->dropColumn('search_aliases');
            }
        });
    }
};
