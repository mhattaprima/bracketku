<?php

namespace App\Strategies\Bracket;

use App\Contracts\Repositories\MatchRepositoryInterface;
use App\Contracts\Strategies\BracketStrategyInterface;
use App\Enums\MatchStatus;
use App\Enums\TournamentFormat;
use App\Models\BracketMatch;
use App\Models\Participant;
use App\Models\Tournament;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class SingleEliminationStrategy implements BracketStrategyInterface
{
    public const MIN_PARTICIPANTS = 2;

    public const MAX_PARTICIPANTS = 32;

    public function __construct(
        private readonly MatchRepositoryInterface $matches,
    ) {}

    public function format(): TournamentFormat
    {
        return TournamentFormat::SingleElimination;
    }

    public function generate(Tournament $tournament, Collection $orderedParticipants): Collection
    {
        $participants = $orderedParticipants->values();
        $count = $participants->count();

        if ($count < self::MIN_PARTICIPANTS || $count > self::MAX_PARTICIPANTS) {
            throw new InvalidArgumentException(
                sprintf(
                    'Jumlah peserta harus antara %d sampai %d tim.',
                    self::MIN_PARTICIPANTS,
                    self::MAX_PARTICIPANTS,
                )
            );
        }

        $bracketSize = $this->nextPowerOfTwo($count);
        $totalRounds = (int) log($bracketSize, 2);

        /** @var array<int, array<int, BracketMatch>> $matchesByRound */
        $matchesByRound = [];

        // Build matches from Final down to Round 1 so next_match_id is known immediately.
        for ($round = $totalRounds; $round >= 1; $round--) {
            $matchCount = (int) ($bracketSize / (2 ** $round));
            $matchesByRound[$round] = [];

            for ($matchNumber = 1; $matchNumber <= $matchCount; $matchNumber++) {
                $nextMatchId = null;
                $nextSlot = null;

                if ($round < $totalRounds) {
                    $parentNumber = (int) ceil($matchNumber / 2);
                    $nextMatchId = $matchesByRound[$round + 1][$parentNumber]->id;
                    $nextSlot = ($matchNumber % 2 === 1) ? 1 : 2;
                }

                $matchesByRound[$round][$matchNumber] = $this->matches->create([
                    'tournament_id' => $tournament->id,
                    'round' => $round,
                    'match_number' => $matchNumber,
                    'next_match_id' => $nextMatchId,
                    'next_slot' => $nextSlot,
                    'status' => MatchStatus::Pending,
                ]);
            }
        }

        $seedOrder = $this->buildStandardSeedOrder($bracketSize);

        /** @var array<int, BracketMatch> $roundTwoMatches */
        $roundTwoMatches = $matchesByRound[2] ?? [];

        foreach ($matchesByRound[1] as $matchNumber => $match) {
            $seedA = $seedOrder[($matchNumber - 1) * 2];
            $seedB = $seedOrder[($matchNumber - 1) * 2 + 1];

            /** @var Participant|null $participantA */
            $participantA = $participants->get($seedA - 1);
            /** @var Participant|null $participantB */
            $participantB = $participants->get($seedB - 1);

            $isBye = ($participantA === null) !== ($participantB === null);

            if ($isBye) {
                $advancing = $participantA ?? $participantB;

                $match = $this->matches->update($match, [
                    'participant1_id' => $participantA?->id,
                    'participant2_id' => $participantB?->id,
                    'winner_id' => $advancing?->id,
                    'is_bye' => true,
                    'status' => MatchStatus::Completed,
                    'played_at' => now(),
                ]);
                $matchesByRound[1][$matchNumber] = $match;

                if ($advancing !== null && $match->next_match_id !== null && $match->next_slot !== null) {
                    $parentNumber = (int) ceil($matchNumber / 2);
                    $slotColumn = $match->next_slot === 1 ? 'participant1_id' : 'participant2_id';

                    $roundTwoMatches[$parentNumber] = $this->matches->update(
                        $roundTwoMatches[$parentNumber],
                        [$slotColumn => $advancing->id],
                    );
                }

                continue;
            }

            $matchesByRound[1][$matchNumber] = $this->matches->update($match, [
                'participant1_id' => $participantA?->id,
                'participant2_id' => $participantB?->id,
                'is_bye' => false,
                'status' => ($participantA !== null && $participantB !== null)
                    ? MatchStatus::Ready
                    : MatchStatus::Pending,
            ]);
        }

        // Promote any Round 2 match that already received both BYE advancers to Ready.
        foreach ($roundTwoMatches as $matchNumber => $roundTwoMatch) {
            if ($roundTwoMatch->participant1_id !== null && $roundTwoMatch->participant2_id !== null) {
                $matchesByRound[2][$matchNumber] = $this->matches->update($roundTwoMatch, [
                    'status' => MatchStatus::Ready,
                ]);
            }
        }

        $created = collect();
        for ($round = 1; $round <= $totalRounds; $round++) {
            foreach ($matchesByRound[$round] as $match) {
                $created->push($match);
            }
        }

        return $created;
    }

    /**
     * Compute the smallest power of two >= $count.
     */
    private function nextPowerOfTwo(int $count): int
    {
        $size = 2;
        while ($size < $count) {
            $size *= 2;
        }

        return $size;
    }

    /**
     * Build standard balanced seeding order (e.g. 8 -> [1, 8, 4, 5, 2, 7, 3, 6]).
     *
     * @return list<int>
     */
    private function buildStandardSeedOrder(int $bracketSize): array
    {
        $seeds = [1, 2];

        while (count($seeds) < $bracketSize) {
            $nextSize = count($seeds) * 2;
            $expanded = [];

            foreach ($seeds as $seed) {
                $expanded[] = $seed;
                $expanded[] = $nextSize + 1 - $seed;
            }

            $seeds = $expanded;
        }

        return $seeds;
    }
}
