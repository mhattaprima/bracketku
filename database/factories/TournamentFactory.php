<?php

namespace Database\Factories;

use App\Enums\SeedingMode;
use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tournament>
 */
class TournamentFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(3, true).' Cup';

        return [
            'user_id' => User::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'category' => fake()->randomElement(['MLBB', 'Valorant', 'Futsal', 'Badminton']),
            'description' => fake()->sentence(),
            'format' => TournamentFormat::SingleElimination,
            'seeding_mode' => SeedingMode::Seeded,
            'status' => TournamentStatus::Draft,
            'start_date' => now()->addDays(fake()->numberBetween(1, 30))->toDateString(),
            'winner_participant_id' => null,
        ];
    }

    public function ongoing(): static
    {
        return $this->state(fn () => [
            'status' => TournamentStatus::Ongoing,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn () => [
            'status' => TournamentStatus::Completed,
        ]);
    }
}
