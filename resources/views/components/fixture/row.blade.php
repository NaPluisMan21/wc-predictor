@props([
    'fixture',
    'showGroup' => false,
    'showKickoff' => true,
])

<tr
    wire:key="fixture-{{ $fixture->id }}"
    x-on:click="$dispatch('select-fixture', { id: {{ $fixture->id }} })"
    class="cursor-pointer bg-zinc-800/50 transition-colors hover:bg-zinc-700/50"
>
    @if ($showKickoff)
        <td class="whitespace-nowrap px-4 py-3 text-zinc-400">{{ $fixture->kickoff_label }}</td>
    @endif
    @if ($showGroup)
        <td class="px-4 py-3">
            <x-fixture.group-badge :group="$fixture->homeTeam?->group" />
        </td>
    @endif
    <td class="px-4 py-3 text-right">
        <x-fixture.team :team="$fixture->homeTeam" :flag-first="false" class="justify-end" />
    </td>
    <td class="px-4 py-3 text-center font-mono font-semibold text-zinc-300">
        <x-fixture.score :fixture="$fixture" />
    </td>
    <td class="px-4 py-3">
        <x-fixture.team :team="$fixture->awayTeam" />
    </td>
    {{ $slot }}
</tr>
