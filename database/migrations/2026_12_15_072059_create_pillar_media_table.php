<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pillar_media', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pillar_id')
                ->constrained('pillars')
                ->cascadeOnDelete();

            $table->string('type');
            $table->string('file_path')->nullable();
            $table->string('video_url', 2048)->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });

        // Preserve existing pillar cover images.
        $pillars = DB::table('pillars')->get();

        foreach ($pillars as $pillar) {
            if (!empty($pillar->cover_image)) {
                DB::table('pillar_media')->insert([
                    'pillar_id' => $pillar->id,
                    'type' => 'image',
                    'file_path' => $pillar->cover_image,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if (
                Schema::hasColumn('pillars', 'video_path') &&
                !empty($pillar->video_path)
            ) {
                DB::table('pillar_media')->insert([
                    'pillar_id' => $pillar->id,
                    'type' => 'video',
                    'file_path' => $pillar->video_path,
                    'sort_order' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if (
                Schema::hasColumn('pillars', 'video_url') &&
                !empty($pillar->video_url)
            ) {
                DB::table('pillar_media')->insert([
                    'pillar_id' => $pillar->id,
                    'type' => 'video',
                    'video_url' => $pillar->video_url,
                    'sort_order' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pillar_media');
    }
};