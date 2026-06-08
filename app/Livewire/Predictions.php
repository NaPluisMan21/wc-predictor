<?php

namespace App\Livewire;

use App\Models\Fixture;
use App\Models\Prediction;
use App\Models\Stage;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Predictions'])]
class Predictions extends Component
{
    public array $predictions = [];

    #[Url]
    public string $tab = 'predict';

    public function mount(): void
    {
        foreach (Fixture::pluck('id') as $fixtureId) {
            $this->predictions[$fixtureId] = ['home_score' => null, 'away_score' => null];
        }

        foreach (Auth::user()->predictions as $prediction) {
            $this->predictions[$prediction->fixture_id] = [
                'home_score' => $prediction->home_score,
                'away_score' => $prediction->away_score,
                'points' => $prediction->points,
            ];
        }
    }

    #[Computed]
    public function stages()
    {
        return Stage::orderBy('sort_order', 'asc')
            ->with(['fixtures' => fn ($q) => $q->with(['homeTeam', 'awayTeam'])->orderBy('kickoff_at', 'asc')])
            ->get();
    }

    #[Computed]
    public function visibleStages()
    {
        $editable = $this->tab === 'predict';

        return $this->stages
            ->map(function (Stage $stage) use ($editable) {
                $stage = clone $stage;
                $stage->setRelation('fixtures', $stage->fixtures->filter(
                    fn (Fixture $fixture) => $fixture->kickoff_at->isFuture() === $editable
                )->values());

                return $stage;
            })
            ->filter(fn (Stage $stage) => $stage->fixtures->isNotEmpty())
            ->values();
    }

    public function save(): void
    {
        try {
            $this->validate([
                'predictions.*.home_score' => ['nullable', 'integer', 'min:0', 'max:99'],
                'predictions.*.away_score' => ['nullable', 'integer', 'min:0', 'max:99'],
            ]);
        } catch (ValidationException) {
            Flux::toast(variant: 'danger', text: __('Scores must be between 0 and 99.'));

            return;
        }

        $openFixtureIds = Fixture::where('kickoff_at', '>', now())->pluck('id')->all();

        $data = [];

        foreach ($this->predictions as $fixtureId => $scores) {
            if (! in_array((int) $fixtureId, $openFixtureIds)) {
                continue;
            }

            if ($scores['home_score'] === null || $scores['away_score'] === null) {
                continue;
            }

            $data[] = [
                'user_id' => Auth::id(),
                'fixture_id' => (int) $fixtureId,
                'home_score' => (int) $scores['home_score'],
                'away_score' => (int) $scores['away_score'],
            ];
        }

        if (empty($data)) {
            return;
        }

        Prediction::upsert($data, ['user_id', 'fixture_id'], ['home_score', 'away_score']);

        $this->dispatch('prediction-saved');

        Flux::toast(variant: 'success', text: __('Predictions saved.'));
    }
}
