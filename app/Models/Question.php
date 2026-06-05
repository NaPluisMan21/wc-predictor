<?php

namespace App\Models;

use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['key', 'name', 'type', 'question', 'points', 'lock_at', 'points_awarded_at'])]
class Question extends Model
{
    public static function champion(): ?static
    {
        return static::where('key', 'champion')->first();
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    protected function casts(): array
    {
        return [
            'type' => QuestionType::class,
            'points' => 'integer',
            'lock_at' => 'datetime',
            'points_awarded_at' => 'date',
        ];
    }
}
