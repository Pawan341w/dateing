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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nickname');
            $table->string('phone')->unique();
            $table->enum('gender',['male','female'])->default('male');
            $table->string('photo');
            $table->string('primary_language');
            $table->string('secondary_language')->nullable();
            $table->date('dob')->nullable();
            $table->enum('role',['viewer','taker']);
            $table->string('avatar');
            $table->string('wallet')->default(0);
            $table->json('rate')->default(json_encode([0 => 0, 1 => 0, 2 => 0]));
            $table->string('lat')->nullable();
            $table->string('long')->nullable();
            $table->boolean('audio_verify')->default(false);
            $table->boolean('selfie_verify')->default(false);
            $table->boolean('is_online')->default(false);
            $table->boolean('is_blocked')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
