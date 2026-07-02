<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class UserProfile extends Component
{
    public User $user;

    #[Url]
    public string $tab = 'predictions';

    public function mount(User $user): void
    {
        abort_unless(User::visible()->whereKey($user->getKey())->exists(), 404);

        $this->user = $user;
    }

    #[Computed]
    public function totalPoints(): int
    {
        return (int) ($this->user->predictions()->sum('points') + $this->user->answers()->sum('points'));
    }

    #[Computed]
    public function rank(): ?int
    {
        $entries = User::visible()
            ->withSum('predictions', 'points')
            ->withSum('answers', 'points')
            ->where(function ($query) {
                $query
                    ->whereHas('predictions', fn ($q) => $q->whereNotNull('points'))
                    ->orWhereHas('answers', fn ($q) => $q->whereNotNull('points'));
            })
            ->get();

        $total = fn (User $u) => ($u->predictions_sum_points ?? 0) + ($u->answers_sum_points ?? 0);

        $entry = $entries->firstWhere('id', $this->user->id);

        if (! $entry) {
            return null;
        }

        return 1 + $entries
            ->filter(fn (User $u) => $total($u) > $total($entry))
            ->count();
    }

    public function render(): View
    {
        return view('livewire.user-profile')
            ->layout('layouts.app', ['title' => $this->user->username]);
    }
}
