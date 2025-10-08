<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follows', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');        // who is following
            $table->unsignedBigInteger('followed_user_id'); // who is being followed
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('followed_user_id')->references('id')->on('users')->onDelete('cascade');

            $table->unique(['user_id', 'followed_user_id']); // avoid duplicate follows
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follows');
    }
};
