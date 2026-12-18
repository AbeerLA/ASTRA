
<?php use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::table('pillars', function (Blueprint $table) {
            $table->string('video_path')->nullable();
            $table->string('video_url')->nullable();});
        Schema::table('facilities', function (Blueprint $table) {
            $table->string('video_path')->nullable();
            $table->string('video_url')->nullable(); });
        Schema::table('tourism_destinations', function (Blueprint $table) {
            $table->string('video_path')->nullable();
            $table->string('video_url')->nullable(); });
        Schema::table('news', function (Blueprint $table) {
            $table->string('video_path')->nullable();
            $table->string('video_url')->nullable(); });
        Schema::table('about_sections', function (Blueprint $table) {
            $table->string('video_path')->nullable();
            $table->string('video_url')->nullable(); }); }
    public function down(): void
    {
        Schema::table('pillars', function (Blueprint $table) {
            $table->dropColumn(['video_path', 'video_url']);});
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn(['video_path', 'video_url']); });
        Schema::table('tourism_destinations', function (Blueprint $table) {
            $table->dropColumn(['video_path', 'video_url']); });
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['video_path', 'video_url']); });
        Schema::table('about_sections', function (Blueprint $table) {
            $table->dropColumn(['video_path', 'video_url']); }); }
};
