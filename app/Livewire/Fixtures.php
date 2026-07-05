<?php

namespace App\Livewire;

use App\Models\Fixture;
use App\Models\Stage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Fixtures'])]
class Fixtures extends Component
{
    #[Url]
    public string $tab = 'upcoming';

    public function mount(): void
    {
        if (! request()->has('tab')) {
            $this->tab = Fixture::upcoming()->exists() ? 'upcoming' : 'results';
        }
    }

    #[Computed]
    public function upcomingStages()
    {
        return Stage::orderBy('sort_order', 'asc')
            ->with(['fixtures' => fn ($q) => $q->upcoming()->with(['homeTeam', 'awayTeam'])->orderBy('kickoff_at', 'asc')])
            ->get()
            ->filter(fn (Stage $stage) => $stage->fixtures->isNotEmpty())
            ->values();
    }

    #[Computed]
    public function resultStages()
    {
        return Stage::orderBy('sort_order', 'desc')
            ->with(['fixtures' => fn ($q) => $q->played()->with(['homeTeam', 'awayTeam'])->orderBy('kickoff_at', 'desc')])
            ->get()
            ->filter(fn (Stage $stage) => $stage->fixtures->isNotEmpty())
            ->values();
    }
}
