<?php

namespace App\Livewire\Admin;

use App\Models\Fixture;
use App\Models\Team;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class MatchTeams extends Component
{
    /**
     * @var array<int, array{home_team_id: int|null, away_team_id: int|null}>
     */
    public array $assignments = [];

    public function mount(): void
    {
        foreach ($this->fixtures as $fixture) {
            $this->assignments[$fixture->id] = [
                'home_team_id' => $fixture->home_team_id,
                'away_team_id' => $fixture->away_team_id,
            ];
        }
    }

    #[Computed]
    public function fixtures(): Collection
    {
        return Fixture::knockout()
            ->with('stage')
            ->orderBy('kickoff_at')
            ->get();
    }

    /**
     * @return array<int, array{id: int, label: string}>
     */
    #[Computed]
    public function teamOptions(): array
    {
        return Team::orderBy('name')
            ->get()
            ->map(fn (Team $team) => [
                'id' => $team->id,
                'label' => $team->name.' ('.$team->group->value.')',
            ])
            ->all();
    }

    #[On('save-teams')]
    public function save(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $this->validate([
            'assignments.*.home_team_id' => ['nullable', 'integer', Rule::exists('teams', 'id')],
            'assignments.*.away_team_id' => ['nullable', 'integer', Rule::exists('teams', 'id')],
        ]);

        $fixtures = Fixture::knockout()
            ->whereIn('id', array_keys($this->assignments))
            ->get()
            ->keyBy('id');

        foreach ($this->assignments as $fixtureId => $teams) {
            $fixture = $fixtures->get($fixtureId);

            if (! $fixture) {
                continue;
            }

            $homeTeamId = $teams['home_team_id'] !== null && $teams['home_team_id'] !== '' ? (int) $teams['home_team_id'] : null;
            $awayTeamId = $teams['away_team_id'] !== null && $teams['away_team_id'] !== '' ? (int) $teams['away_team_id'] : null;

            if ($homeTeamId !== null && $homeTeamId === $awayTeamId) {
                $this->addError("assignments.{$fixtureId}.away_team_id", __('Home and away team must differ.'));

                continue;
            }

            $fixture->update([
                'home_team_id' => $homeTeamId,
                'away_team_id' => $awayTeamId,
            ]);
        }

        if ($this->getErrorBag()->isNotEmpty()) {
            return;
        }

        Flux::toast(variant: 'success', text: __('Teams saved.'));
    }
}
