<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // Add slug column
        Schema::table('facilities', function (Blueprint $table) {
            $table->string('slug')->nullable();
        });

        // Generate unique slugs for existing facilities
        $facilities = DB::table('facilities')
            ->orderBy('id')
            ->get(['id', 'name']);

        $usedSlugs = [];

        foreach ($facilities as $facility) {
            $baseSlug = Str::slug($facility->name) ?: 'facility';

            $slug = $baseSlug;
            $counter = 2;

            while (isset($usedSlugs[$slug])) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $usedSlugs[$slug] = true;

            DB::table('facilities')
                ->where('id', $facility->id)
                ->update(['slug' => $slug]);
        }

        // Make slug unique
        Schema::table('facilities', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};