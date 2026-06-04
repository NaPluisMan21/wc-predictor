<div class="flex flex-col gap-4">
    @if ($this->entries->isNotEmpty())
        <flux:heading size="xl">Leaderboard</flux:heading>

        <div class="overflow-x-auto rounded-lg border border-zinc-700">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-700 bg-zinc-900 text-left text-xs font-medium uppercase text-zinc-400">
                        <th class="w-12 px-4 py-3">#</th>
                        <th class="px-4 py-3">Player</th>
                        <th class="px-4 py-3 text-right">Points</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @foreach ($this->entries as $rank => $user)
                        <tr class="bg-zinc-800/50">
                            <td class="px-4 py-3 tabular-nums text-zinc-500">
                                {{ $rank + 1 }}
                            </td>
                            <td class="px-4 py-3">
                                <x-user-label :user="$user" />
                            </td>
                            <td class="px-4 py-3 text-right font-mono font-semibold tabular-nums text-zinc-300">
                                {{ $user->predictions_sum_points ?? 0 }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <flux:heading size="xl">Players</flux:heading>

        <ul class="divide-y divide-zinc-800 overflow-hidden rounded-lg border border-zinc-700">
            @foreach ($this->players as $user)
                <li class="bg-zinc-800/50 px-4 py-3 text-sm">
                    <x-user-label :user="$user" />
                </li>
            @endforeach
        </ul>
    @endif
</div>
