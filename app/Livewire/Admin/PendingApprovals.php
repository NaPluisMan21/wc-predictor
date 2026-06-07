<?php

namespace App\Livewire\Admin;

use App\Enums\UserStatus;
use App\Models\User;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class PendingApprovals extends Component
{
    #[Computed]
    public function pendingUsers(): Collection
    {
        return User::where('status', UserStatus::Pending)
            ->oldest()
            ->get();
    }

    public function approve(int $userId): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $user = User::findOrFail($userId);
        $user->update(['status' => UserStatus::Approved]);
        unset($this->pendingUsers);
        Flux::toast(variant: 'success', text: "{$user->username} approved.");
    }

    public function reject(int $userId): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $user = User::findOrFail($userId);
        $user->update(['status' => UserStatus::Rejected]);
        unset($this->pendingUsers);
        Flux::toast(variant: 'success', text: "{$user->username} rejected.");
    }
}
