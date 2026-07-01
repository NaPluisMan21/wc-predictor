<?php

namespace App\Models;

use App\Enums\QuestionSection;
use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['key', 'name', 'type', 'question', 'points', 'section', 'max_selections', 'points_awarded_at'])]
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

    public function correctAnswers(): HasMany
    {
        return $this->hasMany(CorrectAnswer::class);
    }

    protected function lockAt(): Attribute
    {
        return Attribute::make(get: fn () => $this->section->lockAt());
    }

    protected function casts(): array
    {
        return [
            'type' => QuestionType::class,
            'points' => 'integer',
            'section' => QuestionSection::class,
            'max_selections' => 'integer',
            'points_awarded_at' => 'date',
        ];
    }
}
