<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Repositories\TournamentReadRepositoryInterface;
use App\Enums\TournamentStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\MatchResource;
use App\Http\Resources\TournamentDetailResource;
use App\Http\Resources\TournamentResource;
use App\Services\RoundLabelFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TournamentApiController extends Controller
{
    public function __construct(
        private readonly TournamentReadRepositoryInterface $tournaments,
        private readonly RoundLabelFormatter $roundLabels,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = max(1, min(50, $request->integer('per_page', 12)));
        $category = $request->string('category')->trim()->toString();
        $statusRaw = $request->string('status')->trim()->toString();
        $status = $statusRaw !== '' ? TournamentStatus::tryFrom($statusRaw) : null;

        $paginator = $this->tournaments->paginatePublic(
            perPage: $perPage,
            category: $category !== '' ? $category : null,
            status: $status,
        );

        return TournamentResource::collection($paginator);
    }

    public function show(string $slug): TournamentDetailResource
    {
        $tournament = $this->tournaments->findBySlugWithBracket($slug);
        abort_if($tournament === null, 404, 'Turnamen tidak ditemukan.');

        return new TournamentDetailResource($tournament);
    }

    public function bracket(string $slug): JsonResponse
    {
        $tournament = $this->tournaments->findBySlugWithBracket($slug);
        abort_if($tournament === null, 404, 'Turnamen tidak ditemukan.');

        $grouped = $tournament->matches->groupBy('round')->sortKeys();
        $totalRounds = (int) ($grouped->keys()->max() ?? 0);

        $rounds = [];
        foreach ($grouped as $roundNumber => $matches) {
            $round = (int) $roundNumber;
            $rounds[] = [
                'round' => $round,
                'label' => $this->roundLabels->format($round, $totalRounds),
                'matches' => MatchResource::collection($matches)->resolve(),
            ];
        }

        return response()->json([
            'data' => [
                'tournament' => [
                    'id' => $tournament->id,
                    'name' => $tournament->name,
                    'slug' => $tournament->slug,
                    'format' => $tournament->format->value,
                    'status' => $tournament->status->value,
                    'winner' => $tournament->winner ? [
                        'id' => $tournament->winner->id,
                        'name' => $tournament->winner->name,
                    ] : null,
                ],
                'total_rounds' => $totalRounds,
                'rounds' => $rounds,
            ],
        ]);
    }
}
