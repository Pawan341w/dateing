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
        Schema::create('reel_comment_replies', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('reel_comment_id');
    $table->unsignedBigInteger('user_id');
    $table->text('reply');
    $table->timestamps();

    $table->foreign('reel_comment_id')->references('id')->on('reel_comments')->onDelete('cascade');
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reel_comment_replies');
    }
};
