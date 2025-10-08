<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chats', function (Blueprint $table) {
            $table->id();

            // Sender and receiver
            $table->unsignedBigInteger('sender_id');
            $table->unsignedBigInteger('receiver_id');

            // Message type: text, image, sticker, emoji
            $table->enum('type',['text','image','sticker','emoji'])->default('text');

            // Content for text / emoji / sticker
            $table->text('message')->nullable();

            // Image file path (if type=image)
            $table->string('image')->nullable();

            // Optional metadata (like sticker ID or emoji code)
            $table->json('metadata')->nullable();

            // Message status: sent, delivered, read
            $table->enum('status',['sent','delivered','read'])->default('sent');

            $table->timestamps();

            // Foreign keys
            $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('receiver_id')->references('id')->on('users')->onDelete('cascade');

            // Index for fast retrieval
            $table->index(['sender_id','receiver_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('chats');
    }
};
