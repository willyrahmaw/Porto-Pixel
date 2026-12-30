<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->default('02 // Tentang Saya');
            $table->string('heading')->default('FULL STACK DEVELOPER &');
            $table->string('heading_accent')->default('ML ENTHUSIAST.');
            $table->text('bio_paragraph_1');
            $table->text('bio_paragraph_2');
            $table->string('projects_count')->default('24+');
            $table->string('users_count')->default('12K+');
            $table->string('satisfaction_rate')->default('99%');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_profiles');
    }
};
