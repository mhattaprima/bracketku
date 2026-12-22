<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('seed');
            $table->boolean('is_eliminated')->default(false);
            $table->timestamps();

            $table->unique(['tournament_id', 'name']);
            $table->index(['tournament_id', 'seed']);
        });

        Schema::table('tournaments', function (Blueprint $table) {
            $table->foreign('winner_participant_id')
                ->references('id')
                ->on('participants')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropForeign(['winner_participant_id']);
        });

        Schema::dropIfExists('participants');
    }
};
