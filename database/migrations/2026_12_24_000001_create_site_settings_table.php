<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_greeting')->default('Hey There!');
            $table->string('hero_intro_prefix')->default("I'm Willy, a");
            $table->json('hero_typed_roles');
            $table->string('hero_location')->default('Based in Indonesia');
            $table->string('whatsapp_number')->default('6281234567890');
            $table->string('contact_email')->default('willyrahma@example.com');
            $table->string('github_url')->default('https://github.com');
            $table->string('instagram_url')->default('https://instagram.com');
            $table->string('linkedin_url')->default('https://linkedin.com');
            $table->string('footer_cta_title')->default('SIAP MEWUJUDKAN WEBSITE IMPIANMU?');
            $table->string('copyright_text')->default('© 2026 Willy Rahma Wijaya. All rights reserved.');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
