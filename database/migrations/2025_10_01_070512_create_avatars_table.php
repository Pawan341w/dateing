<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('avatars', function (Blueprint $table) {
        $table->id();
        $table->string('name');              // avatar name (e.g. "Cool Cat")
        $table->string('image');             // image path or URL
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('avatars');
}

};
