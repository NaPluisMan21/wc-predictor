<?php

use App\Http\Controllers\FixturesController;
use App\Http\Controllers\GroupsController;
use App\Livewire\Predictions;
use App\Models\Fixture;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $kickoff = Fixture::orderBy('kickoff_at')->first()?->kickoff_at;

    return view('countdown', ['kickoff' => $kickoff]);
})->name('countdown');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('fixtures', FixturesController::class)->name('fixtures');

    Route::get('groups', GroupsController::class)->name('groups');

    Route::livewire('predictions', Predictions::class)->name('predictions');
});

require __DIR__.'/settings.php';
