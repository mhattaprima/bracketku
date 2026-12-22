<?php

namespace Tests\Unit;

use App\Contracts\Repositories\MatchRepositoryInterface;
use App\Enums\MatchStatus;
use App\Models\BracketMatch;
use App\Models\Participant;
use App\Models\Tournament;
use App\Services\RoundLabelFormatter;
use App\Strategies\Bracket\SingleEliminationStrategy;
use App\Strategies\Seeding\RandomOrderStrategy;
use App\Strategies\Seeding\SeededOrderStrategy;
use DateTimeInterface;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SingleEliminationStrategyTest extends TestCase
{
    #[DataProvider('participantCountsProvider')]
    public function test_generates_balanced_single_elimination_bracket_with_byes(
        int $count,
        int $expectedSize,
        int $expectedByes,
        int $expectedReady,
    ): void {
        $repo = $this->createInMemoryMatchRepository();
        $strategy = new SingleEliminationStrategy($repo);

        $tournament = new Tournament;
        $tournament->id = 1;

        $participants = $this->makeParticipants($count);
        $matches = $strategy->generate($tournament, $participants);

        $this->assertCount($expectedSize - 1, $matches);
        $this->assertSame($expectedByes, $matches->where('is_bye', true)->count());
        $this->assertSame($expectedReady, $matches->where('status', MatchStatus::Ready)->count());

        $roundOne = $matches->where('round', 1);
        foreach ($roundOne as $match) {
            $this->assertFalse(
                $match->participant1_id === null && $match->participant2_id === null,
                "Round 1 must never contain a double-BYE match for N={$count}."
            );

            if ($match->is_bye) {
                $parent = $matches->firstWhere('id', $match->next_match_id);
                $this->assertNotNull($parent);
                $slotValue = $match->next_slot === 1 ? $parent->participant1_id : $parent->participant2_id;
                $this->assertSame($match->winner_id, $slotValue);
            }
        }
    }

    /**
     * @return array<string, array{int, int, int, int}>
     */
    public static function participantCountsProvider(): array
    {
        return [
            '2 teams' => [2, 2, 0, 1],
            '3 teams' => [3, 4, 1, 1],
            '5 teams' => [5, 8, 3, 2],
            '6 teams' => [6, 8, 2, 2],
            '8 teams' => [8, 8, 0, 4],
            '10 teams' => [10, 16, 6, 4],
            '16 teams' => [16, 16, 0, 8],
            '32 teams' => [32, 32, 0, 16],
        ];
    }

    #[DataProvider('invalidCountsProvider')]
    public function test_rejects_out_of_range_participant_counts(int $count): void
    {
        $strategy = new SingleEliminationStrategy($this->createInMemoryMatchRepository());
        $tournament = new Tournament;
        $tournament->id = 1;

        $this->expectException(InvalidArgumentException::class);
        $strategy->generate($tournament, $this->makeParticipants($count));
    }

    /**
     * @return array<string, array{int}>
     */
    public static function invalidCountsProvider(): array
    {
        return [
            'too few' => [1],
            'too many' => [33],
        ];
    }

    public function test_seeding_strategies_preserve_all_participants(): void
    {
        $participants = $this->makeParticipants(6)->reverse()->values();

        $seeded = (new SeededOrderStrategy)->order($participants);
        $this->assertSame([1, 2, 3, 4, 5, 6], $seeded->pluck('seed')->all());

        $random = (new RandomOrderStrategy)->order($participants);
        $this->assertEqualsCanonicalizing(
            $participants->pluck('id')->all(),
            $random->pluck('id')->all()
        );
    }

    public function test_round_label_formatter(): void
    {
        $formatter = new RoundLabelFormatter;

        $this->assertSame('Perempat Final', $formatter->format(1, 3));
        $this->assertSame('Semifinal', $formatter->format(2, 3));
        $this->assertSame('Final', $formatter->format(3, 3));
        $this->assertSame('16 Besar', $formatter->format(1, 4));
    }

    /**
     * @return Collection<int, Participant>
     */
    private function makeParticipants(int $count): Collection
    {
        $items = collect();

        for ($i = 1; $i <= $count; $i++) {
            $participant = new Participant(['name' => "Team {$i}", 'seed' => $i]);
            $participant->id = $i;
            $items->push($participant);
        }

        return $items;
    }

    private function createInMemoryMatchRepository(): MatchRepositoryInterface
    {
        return new class implements MatchRepositoryInterface
        {
            /** @var array<int, BracketMatch> */
            private array $rows = [];

            private int $nextId = 1;

            public function listByTournament(Tournament $tournament): Collection
            {
                return collect(array_values($this->rows));
            }

            public function findByIdForUpdate(int $matchId): ?BracketMatch
            {
                return $this->rows[$matchId] ?? null;
            }

            public function create(array $attributes): BracketMatch
            {
                $match = new BracketMatch($attributes);
                $match->id = $this->nextId++;
                $this->rows[$match->id] = $match;

                return $match;
            }

            public function update(BracketMatch $match, array $attributes): BracketMatch
            {
                foreach ($attributes as $key => $value) {
                    if ($value instanceof DateTimeInterface) {
                        $attributes[$key] = $value->format('Y-m-d H:i:s');
                    }
                }

                $match->setRawAttributes(array_merge($match->getAttributes(), $attributes));
                $this->rows[$match->id] = $match;

                return $match;
            }

            public function deleteByTournament(Tournament $tournament): void
            {
                $this->rows = [];
            }

            public function countByTournament(Tournament $tournament): int
            {
                return count($this->rows);
            }

            public function countUnfinishedByTournament(Tournament $tournament): int
            {
                return count(array_filter(
                    $this->rows,
                    fn (BracketMatch $m) => $m->status !== MatchStatus::Completed
                ));
            }
        };
    }
}
