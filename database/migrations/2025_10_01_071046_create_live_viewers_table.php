<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('live_viewers', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('live_stream_id'); // reference to live stream
        $table->unsignedBigInteger('user_id');        // viewer
        $table->timestamps();

        $table->foreign('live_stream_id')->references('id')->on('live_streams')->onDelete('cascade');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

        $table->unique(['live_stream_id','user_id']); // avoid duplicate viewers
    });
}

public function down(): void
{
    Schema::dropIfExists('live_viewers');
}

};
