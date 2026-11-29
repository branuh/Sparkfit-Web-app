<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('activity_type_id')->constrained()->cascadeOnDelete();
            $table->date('logged_on');                        // the day it happened
            $table->decimal('value', 10, 2);                  // e.g. 30 (minutes), 12 (pages)
            $table->unsignedInteger('xp_earned')->default(0); // XP this entry gave
            $table->text('notes')->nullable();                // optional comment
            $table->timestamps();

            $table->index(['user_id', 'logged_on']);          // makes weekly/monthly lookups fast
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};