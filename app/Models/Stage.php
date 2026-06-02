<?php

namespace App\Models;

use App\Enums\StageCode;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'sort_order'])]
class Stage extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'code' => StageCode::class,
            'sort_order' => 'integer',
        ];
    }
}
