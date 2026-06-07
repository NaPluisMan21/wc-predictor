@props([
    'fixture',
    'showGroup' => false,
])

<tr class="bg-zinc-800/50">
    <td class="whitespace-nowrap px-4 py-3 text-zinc-400">{{ $fixture->kickoff_label }}</td>
    @if ($showGroup)
        <td class="px-4 py-3">
            <x-fixture.group-badge :group="$fixture->homeTeam?->group" />
        </td>
    @endif
    <td class="px-4 py-3 text-right">
        <x-fixture.team :team="$fixture->homeTeam" :flag-first="false" class="justify-end" />
    </td>
    <td class="px-4 py-3 text-center">
        <div class="flex items-center justify-center gap-1">
            <x-fixture.score-input wire:model="predictions.{{ $fixture->id }}.home_score" />
            <span class="text-zinc-400">–</span>
            <x-fixture.score-input wire:model="predictions.{{ $fixture->id }}.away_score" />
        </div>
    </td>
    <td class="px-4 py-3">
        <x-fixture.team :team="$fixture->awayTeam" />
    </td>
</tr>
