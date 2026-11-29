<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pillar_id')->constrained()->cascadeOnDelete();
            $table->string('name');                         // e.g. Run
            $table->string('unit');                         // e.g. minutes, pages, KES
            $table->string('icon')->default('bi-activity'); // e.g. bi-lightning
            $table->unsignedInteger('xp_per_unit')->default(1); // XP earned per unit logged
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_types');
    }
};