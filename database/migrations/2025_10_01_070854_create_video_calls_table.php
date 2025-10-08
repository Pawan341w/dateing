<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('video_calls', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('caller_id');
        $table->unsignedBigInteger('receiver_id');
        $table->string('channel_name'); // Agora channel
        $table->string('token');        // Agora token
        $table->enum('status', ['pending', 'accepted', 'rejected', 'ended'])->default('pending');
        $table->timestamp('started_at')->nullable();
        $table->timestamp('ended_at')->nullable();
        $table->timestamps();

        $table->foreign('caller_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('receiver_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('video_calls');
}

};
