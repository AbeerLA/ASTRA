<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();

            // Main Section
            $table->string('image_path')->nullable();
            $table->string('badge_text')->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();

            // Vision
            $table->string('vision_title')->nullable();
            $table->text('vision_content')->nullable();

            // Mission
            $table->string('mission_title')->nullable();
            $table->text('mission_content')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};