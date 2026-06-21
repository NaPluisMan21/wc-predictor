<?php

namespace App\Models;

use App\Enums\StageCode;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['stage_id', 'home_team_id', 'away_team_id', 'kickoff_at', 'home_score', 'away_score'])]
class Fixture extends Model
{
    protected function casts(): array
    {
        return [
            'kickoff_at' => 'datetime',
            'home_score' => 'integer',
            'away_score' => 'integer',
        ];
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('kickoff_at', '>', now());
    }

    public function scopePlayed(Builder $query): Builder
    {
        return $query->where('kickoff_at', '<=', now());
    }

    public function scopeKnockout(Builder $query): Builder
    {
        $stages = collect(StageCode::cases())
            ->filter(fn ($stage) => ! $stage->isGroupStage())
            ->map->value
            ->all();

        return $query->whereHas('stage', fn ($q) => $q->whereIn('code', $stages));
    }

    public function isUpcoming(): bool
    {
        return $this->kickoff_at->isFuture();
    }

    public function hasKickedOff(): bool
    {
        return ! $this->isUpcoming();
    }

    protected function kickoffLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->kickoff_at->timezone('Europe/Amsterdam')->format('D j M · H:i'),
        );
    }

    public static function groupStageStartTime(): ?CarbonInterface
    {
        return static::orderBy('kickoff_at', 'asc')->first()?->kickoff_at;
    }

    public static function knockoutStartTime(): ?CarbonInterface
    {
        return static::knockout()
            ->orderBy('kickoff_at', 'asc')
            ->first()?->kickoff_at;
    }

    public static function netherlandsStartTime(): ?CarbonInterface
    {
        $netherlandsId = Team::where('code', 'NED')->value('id');

        return static::where(fn ($q) => $q->where('home_team_id', $netherlandsId)->orWhere('away_team_id', $netherlandsId))
            ->orderBy('kickoff_at', 'asc')
            ->first()?->kickoff_at;
    }

    public function isPerfectScore(int|string|null $homeScore, int|string|null $awayScore): bool
    {
        if ($this->home_score === null || $this->away_score === null) {
            return false;
        }

        if (! is_numeric($homeScore) || ! is_numeric($awayScore)) {
            return false;
        }

        return (int) $homeScore === $this->home_score
            && (int) $awayScore === $this->away_score;
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function predictions(): HasMany
    {
        return $this->hasMany(Prediction::class);
    }
}
