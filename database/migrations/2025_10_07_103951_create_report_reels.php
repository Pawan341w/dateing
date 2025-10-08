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
        Schema::create('report_reels', function (Blueprint $table) {
            $table->id();
        $table->unsignedBigInteger('reporter_id');   // who reported
        $table->unsignedBigInteger('reel_id');   // who is being reported
        $table->string('reason')->nullable();        // short reason
        $table->text('details')->nullable();         // optional extra info
        $table->timestamps();

        $table->foreign('reporter_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('reel_id')->references('id')->on('reels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_reels');
    }
};
