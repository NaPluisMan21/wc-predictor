<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class SidebarNav extends Component
{
    public int $unpredictedCount = 0;

    public int $unansweredCount = 0;

    public function mount(): void
    {
        $this->unpredictedCount = Auth::user()->unpredictedFixturesCount();
        $this->unansweredCount = Auth::user()->unansweredQuestionsCount();
    }

    #[On('prediction-saved')]
    public function refreshPredictionBadge(): void
    {
        $this->unpredictedCount = Auth::user()->unpredictedFixturesCount();
    }

    #[On('answer-saved')]
    public function refreshAnswerBadge(): void
    {
        $this->unansweredCount = Auth::user()->unansweredQuestionsCount();
    }

    public function render()
    {
        return view('livewire.sidebar-nav');
    }
}
