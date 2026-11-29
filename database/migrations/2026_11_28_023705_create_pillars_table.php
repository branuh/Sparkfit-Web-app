<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pillars', function (Blueprint $table) {
            $table->id();
            $table->string('name');              // e.g. Physical
            $table->string('slug')->unique();    // e.g. physical (used in URLs)
            $table->string('color', 7);          // e.g. #6D28D9
            $table->string('icon');              // e.g. bi-heart-pulse
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pillars');
    }
};