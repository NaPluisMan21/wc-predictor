<?php

namespace App\Livewire;

use App\Actions\ScoreMatch;
use App\Models\Fixture;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Component;

class FixturePredictionsModal extends Component
{
    public ?int $fixtureId = null;

    public bool $editingScore = false;

    public ?int $homeScore = null;

    public ?int $awayScore = null;

    #[Computed]
    public function fixture()
    {
        if ($this->fixtureId === null) {
            return null;
        }

        return Fixture::with(['homeTeam', 'awayTeam'])
            ->with(['predictions' => function ($query) {
                $query->with('user');

                if (! auth()->user()->show_ai_predictions) {
                    $query->whereHas('user', fn ($q) => $q->where('is_ai', false));
                }
            }])
            ->find($this->fixtureId);
    }

    public function open(int $fixtureId): void
    {
        $this->fixtureId = $fixtureId;
        $this->editingScore = false;
        $this->homeScore = null;
        $this->awayScore = null;
        $this->modal('fixture-predictions')->show();
    }

    public function startEditingScore(): void
    {
        $this->homeScore = $this->fixture->home_score;
        $this->awayScore = $this->fixture->away_score;
        $this->editingScore = true;
    }

    public function saveScore(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $this->validate([
            'homeScore' => ['required', 'integer', 'min:0', 'max:99'],
            'awayScore' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $fixture = $this->fixture;

        $fixture->update([
            'home_score' => $this->homeScore,
            'away_score' => $this->awayScore,
        ]);

        $fixture->refresh()->load('predictions');
        (new ScoreMatch)->execute($fixture);

        $this->editingScore = false;
        unset($this->fixture);

        Flux::toast(variant: 'success', text: __('Score saved.'));
    }
}
