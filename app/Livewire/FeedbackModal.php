<?php

namespace App\Livewire;

use App\Enums\FeedbackStatus;
use App\Models\Feedback;
use Flux\Flux;
use Livewire\Component;

class FeedbackModal extends Component
{
    public string $message = '';

    public function submit(): void
    {
        $this->validate([
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        Feedback::create([
            'user_id' => auth()->id(),
            'message' => $this->message,
            'status' => FeedbackStatus::Open,
        ]);

        $this->reset('message');
        $this->modal('feedback')->close();

        Flux::toast(variant: 'success', text: __('Thanks for your feedback!'));
    }
}
