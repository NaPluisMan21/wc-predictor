<?php

namespace App\Models;

use App\Enums\TeamGroup;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code', 'iso_code', 'group'])]
class Team extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'group' => TeamGroup::class,
        ];
    }

    public function players(): HasMany
    {
        return $this->hasMany(Player::class);
    }

    public function fixtures(): Builder
    {
        return Fixture::where(fn ($q) => $q
            ->where('home_team_id', $this->id)
            ->orWhere('away_team_id', $this->id)
        );
    }
}
