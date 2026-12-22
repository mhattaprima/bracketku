<?php

namespace App\Http\Resources;

use App\Models\Tournament;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Tournament
 */
class TournamentDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            ...(new TournamentResource($this->resource))->toArray($request),
            'participants_count' => $this->participants->count(),
            'matches_count' => $this->matches->count(),
            'participants' => ParticipantResource::collection($this->whenLoaded('participants')),
        ];
    }
}
