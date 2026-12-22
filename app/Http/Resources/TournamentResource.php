<?php

namespace App\Http\Resources;

use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Tournament
 */
class TournamentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => $this->category,
            'description' => $this->description,
            'format' => $this->format->value,
            'seeding_mode' => $this->seeding_mode->value,
            'status' => $this->status->value,
            'start_date' => $this->start_date?->toDateString(),
            'organizer' => $this->whenLoaded('organizer', fn () => $this->organizer->name),
            'participants_count' => $this->whenCounted('participants'),
            'matches_count' => $this->whenCounted('matches'),
            'winner' => $this->whenLoaded('winner', fn () => $this->winner ? [
                'id' => $this->winner->id,
                'name' => $this->winner->name,
            ] : null),
            'public_url' => route('public.tournaments.show', $this->slug),
        ];
    }
}
