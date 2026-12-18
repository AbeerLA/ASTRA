<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_media', function (Blueprint $table) {
            $table->id();

            $table->foreignId('news_id')
                ->constrained('news')
                ->cascadeOnDelete();

            $table->string('type', 20); // image or video

            $table->string('file_path')->nullable();
            $table->string('video_url', 2048)->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });

        // Preserve existing news featured images.
        $articles = DB::table('news')
            ->whereNotNull('featured_image')
            ->where('featured_image', '!=', '')
            ->get();

        foreach ($articles as $article) {
            DB::table('news_media')->insert([
                'news_id' => $article->id,
                'type' => 'image',
                'file_path' => $article->featured_image,
                'video_url' => null,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('news_media');
    }
};