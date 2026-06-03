<?php

namespace App\Livewire\Admin;

use App\Actions\ScoreMatch;
use App\Models\Fixture;
use App\Models\Stage;
use Flux\Flux;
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
    public function stages()
    {
        return Stage::orderBy('sort_order')
            ->with(['fixtures' => fn ($q) => $q
                ->where('kickoff_at', '<=', now())
                ->where(function ($q) {
                    $q->whereNull('home_score')->orWhereNull('away_score');
                })
                ->with(['homeTeam', 'awayTeam'])
                ->orderBy('kickoff_at'),
            ])
            ->get()
            ->filter(fn ($stage) => $stage->fixtures->isNotEmpty());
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
