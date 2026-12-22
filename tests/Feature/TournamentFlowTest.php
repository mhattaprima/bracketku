<?php

namespace Tests\Feature;

use App\Enums\MatchStatus;
use App\Enums\TournamentStatus;
use App\Models\BracketMatch;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TournamentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_single_elimination_flow_with_byes_scoring_champion_and_reset(): void
    {
        $organizer = User::factory()->create();

        // 1. Create two tournaments with identical names -> unique slugs
        $this->actingAs($organizer)->post('/tournaments', [
            'name' => 'Cup Futsal SMK',
            'category' => 'Futsal',
        ])->assertRedirect();

        $this->actingAs($organizer)->post('/tournaments', [
            'name' => 'Cup Futsal SMK',
            'category' => 'Futsal',
        ])->assertRedirect();

        $tournament = Tournament::query()->where('slug', 'cup-futsal-smk')->firstOrFail();
        $this->assertDatabaseHas('tournaments', ['slug' => 'cup-futsal-smk-2']);

        // 2. Add 6 participants and reject case-insensitive duplicate
        foreach (['Alpha', 'Beta', 'Gamma', 'Delta', 'Epsilon', 'Zeta'] as $name) {
            $this->actingAs($organizer)
                ->post("/tournaments/{$tournament->id}/participants", ['name' => $name])
                ->assertSessionHasNoErrors();
        }

        $this->actingAs($organizer)
            ->post("/tournaments/{$tournament->id}/participants", ['name' => 'alpha'])
            ->assertSessionHasErrors('participant_name');

        // 3. Generate bracket (6 teams -> 8 slots -> 2 BYEs, 7 matches)
        $this->actingAs($organizer)
            ->post("/tournaments/{$tournament->id}/bracket/generate", ['seeding_mode' => 'seeded'])
            ->assertSessionHasNoErrors();

        $tournament->refresh();
        $this->assertSame(TournamentStatus::Ongoing, $tournament->status);
        $this->assertSame(7, $tournament->matches()->count());
        $this->assertSame(2, $tournament->matches()->where('is_bye', true)->count());

        // 4. Play all playable matches via JSON endpoint until champion is crowned
        $guard = 0;
        while ($tournament->refresh()->status === TournamentStatus::Ongoing && $guard < 10) {
            $readyMatches = $tournament->matches()
                ->where('status', MatchStatus::Ready->value)
                ->where('is_bye', false)
                ->get();

            $this->assertNotEmpty($readyMatches);

            /** @var BracketMatch $match */
            foreach ($readyMatches as $match) {
                // First verify draws are rejected
                $this->actingAs($organizer)
                    ->postJson("/tournaments/{$tournament->id}/matches/{$match->id}/result", [
                        'score1' => 1,
                        'score2' => 1,
                    ])
                    ->assertStatus(422);

                $this->actingAs($organizer)
                    ->postJson("/tournaments/{$tournament->id}/matches/{$match->id}/result", [
                        'score1' => 3,
                        'score2' => 1,
                    ])
                    ->assertOk();
            }

            $guard++;
        }

        $tournament->refresh();
        $this->assertSame(TournamentStatus::Completed, $tournament->status);
        $this->assertNotNull($tournament->winner_participant_id);

        // 5. Public shareable bracket shows tournament & champion
        $this->get("/t/{$tournament->slug}")
            ->assertOk()
            ->assertSee($tournament->name)
            ->assertSee($tournament->winner->name);

        // 6. Reset bracket restores Draft state cleanly
        $this->actingAs($organizer)
            ->post("/tournaments/{$tournament->id}/bracket/reset")
            ->assertSessionHasNoErrors();

        $tournament->refresh();
        $this->assertSame(TournamentStatus::Draft, $tournament->status);
        $this->assertNull($tournament->winner_participant_id);
        $this->assertSame(0, $tournament->matches()->count());
        $this->assertSame(0, $tournament->participants()->where('is_eliminated', true)->count());
    }
}
