<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('live_streams', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id');      // streamer
        $table->string('title')->nullable();        // live title
        $table->string('channel_name')->unique();   // Agora channel
        $table->string('token');                    // Agora token
        $table->string('theme')->nullable();        // theme/layout name
        $table->enum('status', ['live', 'ended'])->default('live');
        $table->timestamp('started_at')->nullable();
        $table->timestamp('ended_at')->nullable();
        $table->timestamps();

        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('live_streams');
}

};
