<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('webapp'); // webapp, company, landing
            $table->string('badge_label');
            $table->text('summary');
            $table->text('description');
            $table->json('tech_stack');
            $table->string('demo_url')->nullable();
            $table->string('repo_url')->nullable();
            $table->string('accent_color')->default('rose'); // rose, orange, cyan, emerald
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
