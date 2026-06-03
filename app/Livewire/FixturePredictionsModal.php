<?php

namespace App\Livewire;

use App\Models\Fixture;
use Livewire\Attributes\Computed;
use Livewire\Component;

class FixturePredictionsModal extends Component
{
    public ?int $fixtureId = null;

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
        $this->modal('fixture-predictions')->show();
    }
}
