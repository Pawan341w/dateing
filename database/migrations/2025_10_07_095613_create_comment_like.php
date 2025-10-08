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

          Schema::create('reel_comments_likes', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('comment_id');
    $table->unsignedBigInteger('user_id');
    $table->text('comment');
    $table->timestamps();

    $table->foreign('comment_id')->references('id')->on('reel_comments')->onDelete('cascade');
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});


  Schema::create('reel_comment_replies_like', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('reel_comment_replie_id');
    $table->unsignedBigInteger('user_id');
    $table->text('comment');
    $table->timestamps();

    $table->foreign('reel_comment_replie_id')->references('id')->on('reel_comment_replies')->onDelete('cascade');
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});


   Schema::create('post_comments_likes', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('comment_id');
    $table->unsignedBigInteger('user_id');
    $table->text('comment');
    $table->timestamps();

    $table->foreign('comment_id')->references('id')->on('post_comments')->onDelete('cascade');
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});


  Schema::create('post_comment_replies_like', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('post_comment_replie_id');
    $table->unsignedBigInteger('user_id');
    $table->text('comment');
    $table->timestamps();

    $table->foreign('post_comment_replie_id')->references('id')->on('post_comment_replies')->onDelete('cascade');
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reel_comments_likes');
                Schema::dropIfExists('reel_comment_replies_like');
                                Schema::dropIfExists('post_comments_likes');

                                Schema::dropIfExists('post_comment_replies_like');


    }
};
