@props([
    'fixture',
    'showGroup' => false,
])

<div class="rounded-lg border border-zinc-700 bg-zinc-800/50 p-4">
    <div class="mb-3 flex items-center justify-between text-xs text-zinc-400">
        <span>{{ $fixture->kickoff_label }}</span>
        @if ($showGroup)
            <x-fixture.group-badge :group="$fixture->homeTeam?->group" prefix="Group " />
        @endif
    </div>

    <div class="flex flex-col gap-2">
        <div class="flex items-center justify-between gap-2">
            <x-fixture.team :team="$fixture->homeTeam" />
            <x-fixture.score-input wire:model="predictions.{{ $fixture->id }}.home_score" />
        </div>
        <div class="flex items-center justify-between gap-2">
            <x-fixture.team :team="$fixture->awayTeam" />
            <x-fixture.score-input wire:model="predictions.{{ $fixture->id }}.away_score" />
        </div>
    </div>
</div>
