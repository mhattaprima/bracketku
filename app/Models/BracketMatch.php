<?php

namespace App\Models;

use App\Enums\MatchStatus;
use Database\Factories\BracketMatchFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tournament_id',
    'round',
    'match_number',
    'next_match_id',
    'next_slot',
    'participant1_id',
    'participant2_id',
    'score1',
    'score2',
    'winner_id',
    'is_bye',
    'status',
    'played_at',
])]
class BracketMatch extends Model
{
    /** @use HasFactory<BracketMatchFactory> */
    use HasFactory;

    protected $table = 'matches';

    /**
     * Get the tournament this match belongs to.
     *
     * @return BelongsTo<Tournament, $this>
     */
    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    /**
     * Get the participant in slot 1.
     *
     * @return BelongsTo<Participant, $this>
     */
    public function participant1(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'participant1_id');
    }

    /**
     * Get the participant in slot 2.
     *
     * @return BelongsTo<Participant, $this>
     */
    public function participant2(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'participant2_id');
    }

    /**
     * Get the winning participant.
     *
     * @return BelongsTo<Participant, $this>
     */
    public function winner(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'winner_id');
    }

    /**
     * Get the next-round match that receives this match's winner.
     *
     * @return BelongsTo<BracketMatch, $this>
     */
    public function nextMatch(): BelongsTo
    {
        return $this->belongsTo(self::class, 'next_match_id');
    }

    /**
     * Get the previous-round matches that feed into this match.
     *
     * @return HasMany<BracketMatch, $this>
     */
    public function previousMatches(): HasMany
    {
        return $this->hasMany(self::class, 'next_match_id');
    }

    /**
     * Check whether scores can currently be submitted for this match.
     */
    public function isPlayable(): bool
    {
        return ! $this->is_bye
            && $this->participant1_id !== null
            && $this->participant2_id !== null
            && $this->status !== MatchStatus::Completed;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'round' => 'integer',
            'match_number' => 'integer',
            'next_slot' => 'integer',
            'score1' => 'integer',
            'score2' => 'integer',
            'is_bye' => 'boolean',
            'status' => MatchStatus::class,
            'played_at' => 'datetime',
        ];
    }
}
