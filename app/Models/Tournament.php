<?php

namespace App\Models;

use App\Enums\SeedingMode;
use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use Database\Factories\TournamentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'name',
    'slug',
    'category',
    'description',
    'format',
    'seeding_mode',
    'status',
    'start_date',
    'winner_participant_id',
])]
class Tournament extends Model
{
    /** @use HasFactory<TournamentFactory> */
    use HasFactory;

    /**
     * Get the organizer who owns this tournament.
     *
     * @return BelongsTo<User, $this>
     */
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get all participants ordered by seed.
     *
     * @return HasMany<Participant, $this>
     */
    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class)->orderBy('seed');
    }

    /**
     * Get all bracket matches ordered by round and position.
     *
     * @return HasMany<BracketMatch, $this>
     */
    public function matches(): HasMany
    {
        return $this->hasMany(BracketMatch::class)
            ->orderBy('round')
            ->orderBy('match_number');
    }

    /**
     * Get the champion participant when completed.
     *
     * @return BelongsTo<Participant, $this>
     */
    public function winner(): BelongsTo
    {
        return $this->belongsTo(Participant::class, 'winner_participant_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'format' => TournamentFormat::class,
            'seeding_mode' => SeedingMode::class,
            'status' => TournamentStatus::class,
            'start_date' => 'date',
        ];
    }
}
