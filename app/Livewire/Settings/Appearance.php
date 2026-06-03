<?php

namespace App\Livewire\Settings;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Appearance settings')]
class Appearance extends Component
{
    public bool $showAiPredictions = true;

    public function mount(): void
    {
        $this->showAiPredictions = auth()->user()->show_ai_predictions;
    }

    public function updatedShowAiPredictions(bool $value): void
    {
        auth()->user()->update(['show_ai_predictions' => $value]);
    }
}
