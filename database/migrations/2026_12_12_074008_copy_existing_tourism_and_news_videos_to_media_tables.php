<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Preserve existing Tourism videos.
        $destinations = DB::table('tourism_destinations')->get();

        foreach ($destinations as $destination) {
            if (
                empty($destination->video_path) &&
                empty($destination->video_url)
            ) {
                continue;
            }

            DB::table('tourism_destination_media')->insert([
                'tourism_destination_id' => $destination->id,
                'type' => 'video',
                'file_path' => $destination->video_path ?: null,
                'video_url' => $destination->video_url ?: null,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Preserve existing News videos.
        $articles = DB::table('news')->get();

        foreach ($articles as $article) {
            if (
                empty($article->video_path) &&
                empty($article->video_url)
            ) {
                continue;
            }

            DB::table('news_media')->insert([
                'news_id' => $article->id,
                'type' => 'video',
                'file_path' => $article->video_path ?: null,
                'video_url' => $article->video_url ?: null,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Intentionally leave copied media records intact.
    }
};