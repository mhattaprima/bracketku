<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('round');
            $table->unsignedSmallInteger('match_number');
            $table->foreignId('next_match_id')->nullable()->constrained('matches')->nullOnDelete();
            $table->unsignedTinyInteger('next_slot')->nullable();
            $table->foreignId('participant1_id')->nullable()->constrained('participants')->nullOnDelete();
            $table->foreignId('participant2_id')->nullable()->constrained('participants')->nullOnDelete();
            $table->unsignedInteger('score1')->nullable();
            $table->unsignedInteger('score2')->nullable();
            $table->foreignId('winner_id')->nullable()->constrained('participants')->nullOnDelete();
            $table->boolean('is_bye')->default(false);
            $table->string('status', 32)->default('pending');
            $table->timestamp('played_at')->nullable();
            $table->timestamps();

            $table->unique(['tournament_id', 'round', 'match_number']);
            $table->index(['tournament_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
