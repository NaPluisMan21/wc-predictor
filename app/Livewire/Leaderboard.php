<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Leaderboard extends Component
{
    #[Computed]
    public function entries(): Collection
    {
        return User::visible()
            ->withSum('predictions', 'points')
            ->with('champion')
            ->whereHas('predictions', fn ($q) => $q->whereNotNull('points'))
            ->orderByDesc('predictions_sum_points')
            ->orderBy('username', 'asc')
            ->get();
    }

    #[Computed]
    public function players(): Collection
    {
        return User::visible()
            ->with('champion')
            ->oldest()
            ->get();
    }

    public function render()
    {
        return view('livewire.leaderboard');
    }
}
