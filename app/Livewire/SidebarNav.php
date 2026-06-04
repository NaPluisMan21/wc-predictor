<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class SidebarNav extends Component
{
    public int $unpredictedCount = 0;

    public function mount(): void
    {
        $this->unpredictedCount = Auth::user()->unpredictedFixturesCount();
    }

    #[On('prediction-saved')]
    public function refreshBadge(): void
    {
        $this->unpredictedCount = Auth::user()->unpredictedFixturesCount();
    }

    public function render()
    {
        return view('livewire.sidebar-nav');
    }
}
