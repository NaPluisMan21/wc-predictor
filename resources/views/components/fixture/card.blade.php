@props([
    'fixture',
    'showGroup' => false,
    'showKickoff' => true,
])

<div
    wire:key="fixture-card-{{ $fixture->id }}"
    x-on:click="$dispatch('select-fixture', { id: {{ $fixture->id }} })"
    class="cursor-pointer rounded-lg border border-zinc-700 bg-zinc-800/50 p-4 transition-colors hover:bg-zinc-700/50"
>
    @if ($showKickoff || $showGroup)
        <div class="mb-3 flex items-center justify-between text-xs text-zinc-400">
            <span>@if ($showKickoff){{ $fixture->kickoff_label }}@endif</span>
            @if ($showGroup)
                <x-fixture.group-badge :group="$fixture->homeTeam?->group" prefix="Group " />
            @endif
        </div>
    @endif

    <div class="flex items-center justify-between gap-3">
        <div class="flex flex-1 flex-col gap-2">
            <x-fixture.team :team="$fixture->homeTeam" />
            <x-fixture.team :team="$fixture->awayTeam" />
        </div>
        <div class="font-mono text-lg font-semibold text-zinc-300">
            <x-fixture.score :fixture="$fixture" />
        </div>
    </div>

    {{ $slot }}
</div>
