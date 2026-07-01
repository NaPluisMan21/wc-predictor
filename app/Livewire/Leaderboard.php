<?php

namespace App\Livewire;

use App\Enums\QuestionSection;
use App\Models\Fixture;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Leaderboard extends Component
{
    #[Computed]
    public function unpredictedUpcomingCount(): int
    {
        $user = auth()->user();

        if (! $user?->isApproved()) {
            return 0;
        }

        return Fixture::upcoming()
            ->where('kickoff_at', '<=', now()->addDays(2))
            ->whereNotNull('home_team_id')
            ->whereNotNull('away_team_id')
            ->whereDoesntHave('predictions', fn ($q) => $q->where('user_id', $user->id))
            ->count();
    }

    #[Computed]
    public function unansweredQuestionsCount(): int
    {
        $user = auth()->user();

        if (! $user?->isApproved()) {
            return 0;
        }

        $soonSections = collect(QuestionSection::cases())
            ->filter(fn ($section) => $section->lockAt()?->isBetween(now(), now()->addDays(2)))
            ->map->value
            ->all();

        if (empty($soonSections)) {
            return 0;
        }

        return Question::whereIn('section', $soonSections)
            ->whereDoesntHave('answers', fn ($q) => $q->where('user_id', $user->id))
            ->count();
    }

    #[Computed]
    public function entries(): Collection
    {
        return User::visible()
            ->withSum('predictions', 'points')
            ->withSum('answers', 'points')
            ->with('champion')
            ->where(function ($query) {
                $query
                    ->whereHas('predictions', fn ($q) => $q->whereNotNull('points'))
                    ->orWhereHas('answers', fn ($q) => $q->whereNotNull('points'));
            })
            ->get()
            ->sortBy('username')
            ->sortByDesc(fn (User $user) => ($user->predictions_sum_points ?? 0) + ($user->answers_sum_points ?? 0))
            ->values();
    }

    #[Computed]
    public function players(): Collection
    {
        return User::visible()
            ->with('champion')
            ->oldest()
            ->get();
    }

    public function render()
    {
        return view('livewire.leaderboard');
    }
}
