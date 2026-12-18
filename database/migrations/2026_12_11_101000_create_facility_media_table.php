<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facility_media', function (Blueprint $table) {
            $table->id();

            $table->foreignId('facility_id')
                ->constrained('facilities')
                ->cascadeOnDelete();

            $table->string('type'); // image or video

            $table->string('file_path')->nullable();

            $table->string('video_url', 2048)->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });

        // Migrate existing facility images and videos.
        $facilities = DB::table('facilities')->get();

        foreach ($facilities as $facility) {
            $sortOrder = 0;

            if ($facility->image_path) {
                DB::table('facility_media')->insert([
                    'facility_id' => $facility->id,
                    'type' => 'image',
                    'file_path' => $facility->image_path,
                    'sort_order' => $sortOrder++,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if ($facility->video_path) {
                DB::table('facility_media')->insert([
                    'facility_id' => $facility->id,
                    'type' => 'video',
                    'file_path' => $facility->video_path,
                    'sort_order' => $sortOrder++,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if ($facility->video_url) {
                DB::table('facility_media')->insert([
                    'facility_id' => $facility->id,
                    'type' => 'video',
                    'video_url' => $facility->video_url,
                    'sort_order' => $sortOrder++,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('facility_media');
    }
};
