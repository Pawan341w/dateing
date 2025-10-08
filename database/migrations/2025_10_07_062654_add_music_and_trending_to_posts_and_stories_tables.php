<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // Add to posts table
        Schema::table('posts', function (Blueprint $table) {
            $table->unsignedBigInteger('music_id')->nullable()->after('thumbnail');
            $table->boolean('is_trending')->default(0)->after('music_id');

            $table->foreign('music_id')->references('id')->on('music')->onDelete('set null');
        });

        // Add to stories table
        Schema::table('stories', function (Blueprint $table) {
            $table->unsignedBigInteger('music_id')->nullable()->after('thumbnail');
            $table->boolean('is_trending')->default(0)->after('music_id');

            $table->foreign('music_id')->references('id')->on('music')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['music_id']);
            $table->dropColumn(['music_id','is_trending']);
        });

        Schema::table('stories', function (Blueprint $table) {
            $table->dropForeign(['music_id']);
            $table->dropColumn(['music_id','is_trending']);
        });
    }
};
