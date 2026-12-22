<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('visitor_journeys')) {
            Schema::create('visitor_journeys', function (Blueprint $table) {
                $table->id();
                $table->string('visitor_uid', 40)->index();
                $table->string('ip_hash', 12)->nullable()->index();
                $table->string('device_type', 16)->default('desktop')->index();
                $table->string('screen_res', 20)->nullable();
                $table->string('browser', 30)->nullable();
                $table->string('os', 30)->nullable();
                $table->string('referrer_source', 60)->nullable();
                $table->string('city', 80)->nullable();
                $table->string('page_path', 255)->index();
                $table->string('page_title', 180)->nullable();
                $table->unsignedInteger('duration_sec')->default(0);
                $table->unsignedTinyInteger('scroll_pct')->default(0);
                $table->string('action_event', 32)->nullable();
                $table->timestamp('created_at')->useCurrent()->index();
            });
        }

        if (Schema::hasTable('leads') && !Schema::hasColumn('leads', 'visitor_uid')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->string('visitor_uid', 40)->nullable()->index()->after('device_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('leads') && Schema::hasColumn('leads', 'visitor_uid')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->dropColumn('visitor_uid');
            });
        }
        Schema::dropIfExists('visitor_journeys');
    }
};
