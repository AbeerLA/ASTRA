<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_media', function (Blueprint $table) {
            $table->id();

            $table->foreignId('about_section_id')
                ->constrained('about_sections')
                ->cascadeOnDelete();

            $table->string('type'); // image or video

            $table->string('file_path')->nullable();

            $table->string('video_url', 2048)->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_media');
    }
};