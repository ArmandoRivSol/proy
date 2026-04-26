<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->string('video_source')->default('external')->after('video_url');
            $table->string('video_path')->nullable()->after('video_source');
            $table->string('thumbnail_path')->nullable()->after('video_path');
            $table->string('mime_type')->nullable()->after('thumbnail_path');
        });
    }

    public function down(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->dropColumn([
                'video_source',
                'video_path',
                'thumbnail_path',
                'mime_type',
            ]);
        });
    }
};