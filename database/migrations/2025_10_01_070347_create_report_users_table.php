<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('report_users', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('reporter_id');   // who reported
        $table->unsignedBigInteger('reported_id');   // who is being reported
        $table->string('reason')->nullable();        // short reason
        $table->text('details')->nullable();         // optional extra info
        $table->timestamps();

        $table->foreign('reporter_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('reported_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('report_users');
}

};
