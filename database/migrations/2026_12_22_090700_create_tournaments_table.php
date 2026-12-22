<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 64)->default('Esports');
            $table->text('description')->nullable();
            $table->string('format', 32)->default('single_elimination');
            $table->string('seeding_mode', 32)->default('seeded');
            $table->string('status', 32)->default('draft');
            $table->date('start_date')->nullable();
            $table->unsignedBigInteger('winner_participant_id')->nullable()->index();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
