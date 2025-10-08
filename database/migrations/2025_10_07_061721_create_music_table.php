<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('music', function (Blueprint $table) {
            $table->id();
            $table->string('title');            // Music title
            $table->string('artist')->nullable();
            $table->string('file_path');        // Full path / URL
            $table->boolean('is_trending')->default(0); // Trending music
            $table->string('category')->nullable()->after('artist'); // love, sad, party, trending, etc.

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('music');
    }
};
