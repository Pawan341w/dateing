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
    Schema::create('live_gifts', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('live_stream_id');
        $table->unsignedBigInteger('user_id');      // who sent gift
        $table->string('gift_type');                // e.g., "rose", "car", "diamond"
        $table->integer('amount')->default(0);     // coin amount or value
        $table->timestamps();

        $table->foreign('live_stream_id')->references('id')->on('live_streams')->onDelete('cascade');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('live_gifts');
}

};
