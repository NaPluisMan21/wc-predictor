<x-layouts::app :title="__('Groups')">
    <div x-data class="mx-auto max-w-7xl px-1">
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
            @foreach ($groups as $group)
                <section>
                    <flux:heading size="xl" class="mb-3">Group {{ $group['group']->value }}</flux:heading>

                    <div class="mb-3 overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-zinc-200 bg-zinc-50 text-left text-xs font-medium text-zinc-500 uppercase dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-400">
                                    <th class="px-3 py-2">#</th>
                                    <th class="px-3 py-2">Team</th>
                                    <th class="px-3 py-2 text-center">P</th>
                                    <th class="px-3 py-2 text-center">W</th>
                                    <th class="px-3 py-2 text-center">D</th>
                                    <th class="px-3 py-2 text-center">L</th>
                                    <th class="px-3 py-2 text-center">GD</th>
                                    <th class="px-3 py-2 text-center">Pts</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                                @foreach ($group['standings'] as $row)
                                    <tr class="bg-white dark:bg-zinc-800/50">
                                        <td class="px-3 py-2 text-zinc-400 dark:text-zinc-500">{{ $loop->iteration }}</td>
                                        <td class="px-3 py-2 font-medium">
                                            <div class="flex items-center gap-2">
                                                <span class="fi fi-{{ $row['team']->iso_code }} overflow-hidden rounded-sm text-base"></span>
                                                {{ $row['team']->name }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-2 text-center text-zinc-500 dark:text-zinc-400">{{ $row['p'] }}</td>
                                        <td class="px-3 py-2 text-center text-zinc-500 dark:text-zinc-400">{{ $row['w'] }}</td>
                                        <td class="px-3 py-2 text-center text-zinc-500 dark:text-zinc-400">{{ $row['d'] }}</td>
                                        <td class="px-3 py-2 text-center text-zinc-500 dark:text-zinc-400">{{ $row['l'] }}</td>
                                        <td class="px-3 py-2 text-center text-zinc-500 dark:text-zinc-400">
                                            {{ $row['gd'] > 0 ? '+' . $row['gd'] : $row['gd'] }}
                                        </td>
                                        <td class="px-3 py-2 text-center font-semibold">{{ $row['pts'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
                        <table class="w-full text-sm">
                            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                                @foreach ($group['fixtures'] as $fixture)
                                    <tr
                                        x-on:click="$dispatch('select-fixture', { id: {{ $fixture->id }} })"
                                        class="cursor-pointer bg-white transition-colors hover:bg-zinc-50 dark:bg-zinc-800/50 dark:hover:bg-zinc-700/50"
                                    >
                                        <td class="whitespace-nowrap px-3 py-2 text-xs text-zinc-400 dark:text-zinc-500">
                                            {{ $fixture->kickoff_at->timezone('Europe/Amsterdam')->format('D j M · H:i') }}
                                        </td>
                                        <td class="px-3 py-2 text-right font-medium">
                                            <div class="flex items-center justify-end gap-2">
                                                {{ $fixture->homeTeam?->name ?? 'TBD' }}
                                                @if ($fixture->homeTeam)
                                                    <span class="fi fi-{{ $fixture->homeTeam->iso_code }} overflow-hidden rounded-sm text-base"></span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-2 text-center font-mono font-semibold text-zinc-700 dark:text-zinc-300">
                                            @if ($fixture->home_score !== null && $fixture->away_score !== null)
                                                {{ $fixture->home_score }}–{{ $fixture->away_score }}
                                            @else
                                                –
                                            @endif
                                        </td>
                                        <td class="px-3 py-2 font-medium">
                                            <div class="flex items-center gap-2">
                                                @if ($fixture->awayTeam)
                                                    <span class="fi fi-{{ $fixture->awayTeam->iso_code }} overflow-hidden rounded-sm text-base"></span>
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
    </div>

    @livewire('fixture-predictions-modal')
</x-layouts::app>
