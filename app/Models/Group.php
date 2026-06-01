<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Group extends Model
{
    public $timestamps = false;

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }
}
