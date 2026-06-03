<?php

namespace App\Models;

use App\Enums\StageCode;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function fixtures(): HasMany
    {
        return $this->hasMany(Fixture::class);
    }
}
