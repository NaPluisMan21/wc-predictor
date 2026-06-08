<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use Illuminate\View\View;

class FixturesController extends Controller
{
    public function __invoke(): View
    {
        $stages = Stage::orderBy('sort_order', 'asc')
            ->with(['fixtures' => fn ($q) => $q->with(['homeTeam', 'awayTeam'])->orderBy('kickoff_at', 'asc')])
            ->get();

        return view('fixtures', compact('stages'));
    }
}
