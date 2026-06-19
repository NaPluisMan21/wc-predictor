<?php

namespace App\Livewire;

use App\Models\Prediction;
use App\Models\Stage;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class PredictionResults extends Component
{
    public User $user;

    #[Computed]
    public function stages(): Collection
    {
        return Stage::orderBy('sort_order', 'desc')
            ->with(['fixtures' => fn ($q) => $q->played()->with(['homeTeam', 'awayTeam'])->orderBy('kickoff_at', 'desc')])
            ->get()
            ->filter(fn (Stage $stage) => $stage->fixtures->isNotEmpty())
            ->values();
    }

    /**
     * Prediction display data keyed by fixture id, limited to fixtures that have
     * already kicked off — predictions for future fixtures must never be exposed.
     *
     * @return array<int, array<string, mixed>>
     */
    #[Computed]
    public function predictionsByFixture(): array
    {
        return $this->user->predictions()
            ->whereHas('fixture', fn ($q) => $q->played())
            ->get()
            ->mapWithKeys(fn (Prediction $prediction) => [$prediction->fixture_id => [
                'home_score' => $prediction->home_score,
                'away_score' => $prediction->away_score,
                'points' => $prediction->points,
            ]])
            ->all();
    }

    public function render(): View
    {
        return view('livewire.prediction-results');
    }
}
