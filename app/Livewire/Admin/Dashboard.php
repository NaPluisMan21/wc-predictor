<?php

namespace App\Livewire\Admin;

use App\Actions\ScoreMatch;
use App\Enums\FeedbackStatus;
use App\Enums\UserStatus;
use App\Models\Feedback;
use App\Models\Fixture;
use App\Models\User;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Admin'])]
class Dashboard extends Component
{
    /** @var array<int, array{home_score: int|null, away_score: int|null}> */
    public array $scores = [];

    public function mount(): void
    {
        $pending = Fixture::where('kickoff_at', '<=', now())
            ->where(function ($q) {
                $q->whereNull('home_score')->orWhereNull('away_score');
            })
            ->get();

        foreach ($pending as $fixture) {
            $this->scores[$fixture->id] = ['home_score' => null, 'away_score' => null];
        }
    }

    #[Computed]
    public function pendingUsers(): Collection
    {
        return User::where('status', UserStatus::Pending)
            ->oldest()
            ->get();
    }

    #[Computed]
    public function feedback(): Collection
    {
        return Feedback::where('status', FeedbackStatus::Open)
            ->with('user')
            ->latest()
            ->get();
    }

    #[Computed]
    public function fixtures(): Collection
    {
        return Fixture::where('kickoff_at', '<=', now())
            ->where(function ($q) {
                $q->whereNull('home_score')->orWhereNull('away_score');
            })
            ->with(['homeTeam', 'awayTeam'])
            ->orderBy('kickoff_at')
            ->get();
    }

    public function save(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $this->validate([
            'scores.*.home_score' => ['nullable', 'integer', 'min:0', 'max:99'],
            'scores.*.away_score' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);

        $action = new ScoreMatch;

        $fixtures = Fixture::findMany(array_keys($this->scores))->keyBy('id');

        foreach ($this->scores as $fixtureId => $score) {
            $fixture = $fixtures->get($fixtureId);

            if (! $fixture || $fixture->kickoff_at->isAfter(now())) {
                continue;
            }

            if ($score['home_score'] === null || $score['away_score'] === null) {
                continue;
            }

            $fixture->update([
                'home_score' => (int) $score['home_score'],
                'away_score' => (int) $score['away_score'],
            ]);

            $fixture->refresh()->load('predictions');
            $action->execute($fixture);
        }

        Flux::toast(variant: 'success', text: __('Scores saved.'));
    }

    public function approve(int $userId): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $user = User::findOrFail($userId);
        $user->update(['status' => UserStatus::Approved]);
        unset($this->pendingUsers);
        Flux::toast(variant: 'success', text: "{$user->username} approved.");
    }

    public function reject(int $userId): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $user = User::findOrFail($userId);
        $user->update(['status' => UserStatus::Rejected]);
        unset($this->pendingUsers);
        Flux::toast(variant: 'success', text: "{$user->username} rejected.");
    }

    public function handle(int $feedbackId): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $feedback = Feedback::findOrFail($feedbackId);
        $feedback->update(['status' => FeedbackStatus::Handled]);
        unset($this->feedback);
        Flux::toast(variant: 'success', text: __('Feedback marked as handled.'));
    }
}
