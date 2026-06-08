<?php

namespace App\Models;

use App\Enums\QuestionSection;
use App\Enums\UserStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['username', 'email', 'password', 'is_ai', 'status', 'show_ai_predictions', 'champion_id'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_ai' => 'boolean',
            'status' => UserStatus::class,
            'show_ai_predictions' => 'boolean',
        ];
    }

    /**
     * Determine if the user is an administrator.
     */
    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    public function isApproved(): bool
    {
        return $this->status === UserStatus::Approved;
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::substr($this->username, 0, 1);
    }

    public function champion(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'champion_id');
    }

    public function predictions(): HasMany
    {
        return $this->hasMany(Prediction::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function unpredictedFixturesCount(): int
    {
        return Fixture::query()
            ->whereNotNull('home_team_id')
            ->whereNotNull('away_team_id')
            ->where('kickoff_at', '>', now())
            ->whereDoesntHave('predictions', fn ($q) => $q->where('user_id', $this->id))
            ->count();
    }

    public function unansweredQuestionsCount(): int
    {
        $openSections = collect(QuestionSection::cases())
            ->filter(fn (QuestionSection $section) => $section->lockAt()?->isFuture() ?? true)
            ->map(fn (QuestionSection $section) => $section->value)
            ->all();

        if (empty($openSections)) {
            return 0;
        }

        return Question::whereIn('section', $openSections)
            ->whereDoesntHave('answers', fn ($q) => $q->where('user_id', $this->id))
            ->count();
    }

    #[Scope]
    protected function visible(Builder $query): void
    {
        $query
            ->when(! auth()->user()?->show_ai_predictions, fn ($q) => $q->where('is_ai', false))
            ->where('status', UserStatus::Approved);
    }
}
