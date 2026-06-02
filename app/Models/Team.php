<?php

namespace App\Models;

use App\Enums\Group;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'code', 'group'])]
class Team extends Model
{
    public $timestamps = false;

    protected $casts = [
        'group' => Group::class,
    ];
}
