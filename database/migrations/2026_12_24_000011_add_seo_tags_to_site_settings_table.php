<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('seo_robots')->default('index, follow')->after('seo_og_image');
            $table->string('seo_google_verification')->nullable()->after('seo_robots');
            $table->text('seo_head_tags')->nullable()->after('seo_google_verification');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['seo_robots', 'seo_google_verification', 'seo_head_tags']);
        });
    }
};
