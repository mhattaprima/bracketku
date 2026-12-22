<?php

namespace App\Http\Resources;

use App\Models\BracketMatch;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BracketMatch
 */
class MatchResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'round' => $this->round,
            'match_number' => $this->match_number,
            'next_match_id' => $this->next_match_id,
            'next_slot' => $this->next_slot,
            'participant1' => $this->participant1 ? new ParticipantResource($this->participant1) : null,
            'participant2' => $this->participant2 ? new ParticipantResource($this->participant2) : null,
            'score1' => $this->score1,
            'score2' => $this->score2,
            'winner_id' => $this->winner_id,
            'is_bye' => $this->is_bye,
            'status' => $this->status->value,
            'played_at' => $this->played_at?->toIso8601String(),
        ];
    }
}
