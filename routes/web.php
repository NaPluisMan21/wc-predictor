<?php

use App\Models\Fixture;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $kickoff = Fixture::orderBy('kickoff_at')->first()?->kickoff_at;

    return view('countdown', ['kickoff' => $kickoff]);
})->name('countdown');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
