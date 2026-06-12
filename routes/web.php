<?php

use App\Http\Controllers\FixturesController;
use App\Http\Controllers\GroupsController;
use App\Livewire\Admin;
use App\Livewire\Predictions;
use App\Livewire\Questions;
use App\Livewire\UserProfile;
use App\Models\Fixture;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('countdown', ['kickoff' => Fixture::groupStageStartTime()]);
})->name('countdown');

Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('fixtures', FixturesController::class)->name('fixtures');

    Route::get('groups', GroupsController::class)->name('groups');

    Route::livewire('predictions', Predictions::class)->name('predictions');

    Route::livewire('questions', Questions::class)->name('questions');

    Route::livewire('users/{user}', UserProfile::class)->name('users.show');
});

Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::livewire('admin', Admin\Dashboard::class)->name('dashboard');
});

require __DIR__.'/settings.php';
