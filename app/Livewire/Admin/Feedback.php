<?php

namespace App\Livewire\Admin;

use App\Enums\FeedbackStatus;
use App\Models\Feedback as FeedbackModel;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Feedback extends Component
{
    #[Computed]
    public function feedback(): Collection
    {
        return FeedbackModel::where('status', FeedbackStatus::Open)
            ->with('user')
            ->latest()
            ->get();
    }

    public function handle(int $feedbackId): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $feedback = FeedbackModel::findOrFail($feedbackId);
        $feedback->update(['status' => FeedbackStatus::Handled]);
        unset($this->feedback);
        Flux::toast(variant: 'success', text: __('Feedback marked as handled.'));
    }
}
