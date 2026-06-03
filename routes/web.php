<?php

use App\Models\Fixture;
use App\Models\Stage;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $kickoff = Fixture::orderBy('kickoff_at')->first()?->kickoff_at;

    return view('countdown', ['kickoff' => $kickoff]);
})->name('countdown');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('fixtures', function () {
        $stages = Stage::orderBy('sort_order')
            ->with(['fixtures' => fn ($q) => $q->with(['homeTeam', 'awayTeam'])->orderBy('kickoff_at')])
            ->get();

        return view('fixtures', compact('stages'));
    })->name('fixtures');
});

require __DIR__.'/settings.php';
