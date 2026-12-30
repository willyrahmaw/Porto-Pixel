<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('step_number', 10);
            $table->string('badge', 50);
            $table->string('title');
            $table->text('description');
            $table->json('tags');
            $table->string('icon_class');
            $table->string('accent_color')->default('rose'); // rose, orange, cyan, emerald
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
