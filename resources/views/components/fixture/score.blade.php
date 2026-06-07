@props(['fixture'])

@if ($fixture->home_score !== null && $fixture->away_score !== null)
    {{ $fixture->home_score }}–{{ $fixture->away_score }}
@else
    —
@endif
