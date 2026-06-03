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

        return Fixture::with(['homeTeam', 'awayTeam', 'predictions.user'])
            ->find($this->fixtureId);
    }

    public function open(int $fixtureId): void
    {
        $this->fixtureId = $fixtureId;
        $this->modal('fixture-predictions')->show();
    }
}
