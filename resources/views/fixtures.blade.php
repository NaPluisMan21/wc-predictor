<x-layouts::app :title="__('Fixtures')">
    <div x-data class="mx-auto flex max-w-4xl flex-col gap-8 px-1">
        @foreach ($stages as $stage)
            <section>
                <flux:heading size="xl" class="mb-4">{{ $stage->code->label() }}</flux:heading>

                <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-zinc-200 bg-zinc-50 text-left text-xs font-medium uppercase text-zinc-500 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-400">
                                <th class="px-4 py-3">Kickoff (CEST)</th>
                                @if ($stage->code->isGroupStage())
                                    <th class="px-4 py-3">Group</th>
                                @endif
                                <th class="px-4 py-3 text-right">Home</th>
                                <th class="px-4 py-3 text-center">Score</th>
                                <th class="px-4 py-3">Away</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach ($stage->fixtures as $fixture)
                                <tr
                                    x-on:click="$dispatch('select-fixture', { id: {{ $fixture->id }} })"
                                    class="cursor-pointer bg-white transition-colors hover:bg-zinc-50 dark:bg-zinc-800/50 dark:hover:bg-zinc-700/50"
                                >
                                    <td class="whitespace-nowrap px-4 py-3 text-zinc-500 dark:text-zinc-400">
                                        {{ $fixture->kickoff_at->timezone('Europe/Amsterdam')->format('D j M · H:i') }}
                                    </td>
                                    @if ($stage->code->isGroupStage())
                                        <td class="px-4 py-3">
                                            <flux:badge size="sm" variant="outline">{{ $fixture->homeTeam?->group->value }}</flux:badge>
                                        </td>
                                    @endif
                                    <td class="px-4 py-3 text-right font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            {{ $fixture->homeTeam?->name ?? 'TBD' }}
                                            @if ($fixture->homeTeam)
                                                <span class="fi fi-{{ $fixture->homeTeam->iso_code }} overflow-hidden rounded-sm text-xl"></span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center font-mono font-semibold text-zinc-700 dark:text-zinc-300">
                                        @if ($fixture->home_score !== null && $fixture->away_score !== null)
                                            {{ $fixture->home_score }}–{{ $fixture->away_score }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 font-medium">
                                        <div class="flex items-center gap-2">
                                            @if ($fixture->awayTeam)
                                                <span class="fi fi-{{ $fixture->awayTeam->iso_code }} overflow-hidden rounded-sm text-xl"></span>
                                            @endif
                                            {{ $fixture->awayTeam?->name ?? 'TBD' }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endforeach
    </div>

    @livewire('fixture-predictions-modal')
</x-layouts::app>
