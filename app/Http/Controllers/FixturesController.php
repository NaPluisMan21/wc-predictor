<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use Illuminate\View\View;

class FixturesController extends Controller
{
    public function __invoke(): View
    {
        $stages = Stage::orderBy('sort_order')
            ->with(['fixtures' => fn ($q) => $q->with(['homeTeam', 'awayTeam'])->orderBy('kickoff_at')])
            ->get();

        return view('fixtures', compact('stages'));
    }
}
