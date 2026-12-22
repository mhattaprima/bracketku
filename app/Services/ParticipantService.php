<?php

namespace App\Services;

use App\Contracts\Repositories\ParticipantRepositoryInterface;
use App\Enums\TournamentStatus;
use App\Models\Participant;
use App\Models\Tournament;
use App\Strategies\Bracket\SingleEliminationStrategy;
use DomainException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ParticipantService
{
    public function __construct(
        private readonly ParticipantRepositoryInterface $participants,
    ) {}

    /**
     * Add a new participant at the next seed position.
     *
     * @throws DomainException|InvalidArgumentException
     */
    public function add(Tournament $tournament, string $rawName): Participant
    {
        $this->ensureEditable($tournament);

        $name = trim($rawName);
        if ($name === '') {
            throw new InvalidArgumentException('Nama tim/peserta tidak boleh kosong.');
        }

        if ($this->participants->countByTournament($tournament) >= SingleEliminationStrategy::MAX_PARTICIPANTS) {
            throw new DomainException('Maksimal '.SingleEliminationStrategy::MAX_PARTICIPANTS.' peserta per turnamen.');
        }

        if ($this->participants->nameExists($tournament, $name)) {
            throw new InvalidArgumentException("Peserta '{$name}' sudah terdaftar di turnamen ini.");
        }

        $nextSeed = $this->participants->maxSeed($tournament) + 1;

        return $this->participants->create($tournament, [
            'name' => $name,
            'seed' => $nextSeed,
            'is_eliminated' => false,
        ]);
    }

    /**
     * Rename an existing participant inside a draft tournament.
     *
     * @throws DomainException|InvalidArgumentException
     */
    public function rename(Tournament $tournament, Participant $participant, string $rawName): Participant
    {
        $this->ensureEditable($tournament);
        $this->ensureBelongsToTournament($tournament, $participant);

        $name = trim($rawName);
        if ($name === '') {
            throw new InvalidArgumentException('Nama tim/peserta tidak boleh kosong.');
        }

        if ($this->participants->nameExists($tournament, $name, $participant->id)) {
            throw new InvalidArgumentException("Peserta '{$name}' sudah terdaftar di turnamen ini.");
        }

        return $this->participants->update($participant, ['name' => $name]);
    }

    /**
     * Remove a participant and compact remaining seeds sequentially (1..N).
     *
     * @throws DomainException
     */
    public function remove(Tournament $tournament, Participant $participant): void
    {
        $this->ensureEditable($tournament);
        $this->ensureBelongsToTournament($tournament, $participant);

        DB::transaction(function () use ($tournament, $participant): void {
            $this->participants->delete($participant);
            $this->reindexSeeds($tournament, shuffle: false);
        });
    }

    /**
     * Randomize seed ordering across all registered participants (1..N).
     *
     * @throws DomainException
     */
    public function shuffleSeeds(Tournament $tournament): void
    {
        $this->ensureEditable($tournament);

        DB::transaction(function () use ($tournament): void {
            $this->reindexSeeds($tournament, shuffle: true);
        });
    }

    private function reindexSeeds(Tournament $tournament, bool $shuffle): void
    {
        $list = $this->participants->listByTournament($tournament);

        if ($shuffle) {
            $list = $list->shuffle();
        }

        foreach ($list->values() as $index => $participant) {
            $newSeed = $index + 1;
            if ($participant->seed !== $newSeed) {
                $this->participants->update($participant, ['seed' => $newSeed]);
            }
        }
    }

    private function ensureEditable(Tournament $tournament): void
    {
        if ($tournament->status !== TournamentStatus::Draft) {
            throw new DomainException('Daftar peserta hanya dapat diubah saat turnamen berstatus Draft.');
        }
    }

    private function ensureBelongsToTournament(Tournament $tournament, Participant $participant): void
    {
        if ($participant->tournament_id !== $tournament->id) {
            throw new DomainException('Peserta tidak terdaftar pada turnamen ini.');
        }
    }
}
