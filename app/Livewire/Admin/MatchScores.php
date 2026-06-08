<?php

namespace App\Livewire\Admin;

use App\Actions\ScoreMatch;
use App\Models\Fixture;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class MatchScores extends Component
{
    public array $scores = [];

    public function mount(): void
    {
        foreach ($this->fixtures as $fixture) {
            $this->scores[$fixture->id] = ['home_score' => null, 'away_score' => null];
        }
    }

    #[Computed]
    public function fixtures(): Collection
    {
        return Fixture::where('kickoff_at', '<=', now())
            ->where(function ($q) {
                $q->whereNull('home_score')->orWhereNull('away_score');
            })
            ->with(['homeTeam', 'awayTeam'])
            ->orderBy('kickoff_at', 'asc')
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
}
