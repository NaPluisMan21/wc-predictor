<div class="mx-auto flex w-full max-w-4xl flex-col gap-4 px-1">
    @if (auth()->user()?->status === \App\Enums\UserStatus::Pending)
        <div class="rounded-lg border border-yellow-700/30 bg-yellow-900/10 px-4 py-3 text-sm text-yellow-400">
            Your account is pending approval — you can predict, but won't appear here until approved
        </div>
    @else
        @if ($this->unpredictedUpcomingCount > 0)
            <div class="rounded-lg border border-yellow-700/30 bg-yellow-900/10 px-4 py-3 text-sm text-yellow-400">
                You have upcoming matches without a prediction.
                <a href="{{ route('predictions') }}" class="underline">Go to predictions</a>
            </div>
        @endif

        @if ($this->unansweredQuestionsCount > 0)
            <div class="rounded-lg border border-yellow-700/30 bg-yellow-900/10 px-4 py-3 text-sm text-yellow-400">
                You have unanswered questions.
                <a href="{{ route('questions') }}" class="underline">Go to questions</a>
            </div>
        @endif
    @endif

    @if ($this->entries->isNotEmpty())
        <flux:heading size="xl">Leaderboard</flux:heading>

        <div class="overflow-x-auto rounded-lg border border-zinc-700">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-700 bg-zinc-900 text-left text-xs font-medium uppercase text-zinc-400">
                        <th class="w-12 px-4 py-3">#</th>
                        <th class="px-4 py-3">Player</th>
                        <th class="px-4 py-3"><span class="hidden sm:inline">Champion</span></th>
                        <th class="px-4 py-3 text-right">Points</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @php $prevScore = null; @endphp
                    @foreach ($this->entries as $rank => $user)
                        @php
                            $champion = $user->champion;
                            $score = ($user->predictions_sum_points ?? 0) + ($user->answers_sum_points ?? 0);
                            $isTied = $score === $prevScore;
                            $prevScore = $score;
                        @endphp
                        <tr
                            x-data
                            @click="Livewire.navigate('{{ route('users.show', $user) }}')"
                            class="cursor-pointer bg-zinc-800/50 transition hover:bg-zinc-700/50"
                        >
                            <td class="px-4 py-3 tabular-nums text-zinc-500">
                                {{ $isTied ? '—' : $rank + 1 }}
                            </td>
                            <td class="max-w-[8rem] px-4 py-3 sm:max-w-none">
                                <x-user-label :user="$user" />
                            </td>
                            <td class="px-4 py-3">
                                @if ($champion)
                                    <div class="flex items-center gap-2">
                                        <span class="fi fi-{{ $champion->iso_code }} overflow-hidden rounded-sm text-base"></span>
                                        <span class="hidden sm:inline">{{ $champion->name }}</span>
                                    </div>
                                @else
                                    <span class="text-zinc-500">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right font-mono font-semibold tabular-nums text-zinc-300">
                                {{ $score }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <flux:heading size="xl">Players</flux:heading>

        <div class="overflow-x-auto rounded-lg border border-zinc-700">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-700 bg-zinc-900 text-left text-xs font-medium uppercase text-zinc-400">
                        <th class="px-4 py-3">Player</th>
                        <th class="px-4 py-3"><span class="hidden sm:inline">Champion</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @foreach ($this->players as $user)
                        @php $champion = $user->champion; @endphp
                        <tr
                            x-data
                            @click="Livewire.navigate('{{ route('users.show', $user) }}')"
                            class="cursor-pointer bg-zinc-800/50 transition hover:bg-zinc-700/50"
                        >
                            <td class="max-w-[8rem] px-4 py-3 sm:max-w-none">
                                <x-user-label :user="$user" />
                            </td>
                            <td class="px-4 py-3">
                                @if ($champion)
                                    <div class="flex items-center gap-2">
                                        <span class="fi fi-{{ $champion->iso_code }} overflow-hidden rounded-sm text-base"></span>
                                        <span class="hidden sm:inline">{{ $champion->name }}</span>
                                    </div>
                                @else
                                    <span class="text-zinc-500">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
