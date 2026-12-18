<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tourism_destination_media', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tourism_destination_id')
                ->constrained('tourism_destinations')
                ->cascadeOnDelete();

            $table->string('type', 20); // image or video

            $table->string('file_path')->nullable();
            $table->string('video_url', 2048)->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });

        // Preserve existing destination cover images.
        $destinations = DB::table('tourism_destinations')
            ->whereNotNull('cover_image')
            ->where('cover_image', '!=', '')
            ->get();

        foreach ($destinations as $destination) {
            DB::table('tourism_destination_media')->insert([
                'tourism_destination_id' => $destination->id,
                'type' => 'image',
                'file_path' => $destination->cover_image,
                'video_url' => null,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tourism_destination_media');
    }
};