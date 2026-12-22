<?php

namespace App\Policies;

use App\Enums\TournamentStatus;
use App\Models\Tournament;
use App\Models\User;

class TournamentPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Tournament $tournament): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Tournament $tournament): bool
    {
        return $this->owns($user, $tournament);
    }

    public function delete(User $user, Tournament $tournament): bool
    {
        return $this->owns($user, $tournament);
    }

    public function manageParticipants(User $user, Tournament $tournament): bool
    {
        return $this->owns($user, $tournament)
            && $tournament->status === TournamentStatus::Draft;
    }

    public function generateBracket(User $user, Tournament $tournament): bool
    {
        return $this->owns($user, $tournament)
            && $tournament->status === TournamentStatus::Draft;
    }

    public function resetBracket(User $user, Tournament $tournament): bool
    {
        return $this->owns($user, $tournament)
            && $tournament->status !== TournamentStatus::Draft;
    }

    public function submitScore(User $user, Tournament $tournament): bool
    {
        return $this->owns($user, $tournament)
            && $tournament->status === TournamentStatus::Ongoing;
    }

    private function owns(User $user, Tournament $tournament): bool
    {
        return $tournament->user_id === $user->id;
    }
}
