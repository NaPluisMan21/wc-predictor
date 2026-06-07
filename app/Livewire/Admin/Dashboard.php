<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Admin'])]
class Dashboard extends Component
{
    #[Url]
    public string $tab = 'overview';
}
