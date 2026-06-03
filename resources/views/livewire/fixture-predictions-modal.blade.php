<div x-on:select-fixture.window="$wire.open($event.detail.id)">
    <flux:modal name="fixture-predictions" class="md:w-[600px]">
        @if ($this->fixture)
            <div class="space-y-6">
                <div class="flex flex-col items-center gap-1 text-center">
                    <div class="grid items-center gap-2" style="grid-template-columns: 1fr auto 1fr">
                        <div class="flex items-center justify-end gap-2">
                            <span class="text-base font-semibold">{{ $this->fixture->homeTeam?->name ?? 'TBD' }}</span>
                            @if ($this->fixture->homeTeam)
                                <span class="fi fi-{{ $this->fixture->homeTeam->iso_code }} overflow-hidden rounded-sm text-2xl"></span>
                            @endif
                        </div>

                        <span class="text-center font-mono text-xl font-bold text-zinc-700 dark:text-zinc-300">
                            @if ($this->fixture->home_score !== null && $this->fixture->away_score !== null)
                                {{ $this->fixture->home_score }}–{{ $this->fixture->away_score }}
                            @else
                                –
                            @endif
                        </span>

                        <div class="flex items-center justify-start gap-2">
                            @if ($this->fixture->awayTeam)
                                <span class="fi fi-{{ $this->fixture->awayTeam->iso_code }} overflow-hidden rounded-sm text-2xl"></span>
                            @endif
                            <span class="text-base font-semibold">{{ $this->fixture->awayTeam?->name ?? 'TBD' }}</span>
                        </div>
                    </div>

                    <flux:text>
                        {{ $this->fixture->kickoff_at->timezone('Europe/Amsterdam')->format('D j M Y · H:i') }} CEST
                    </flux:text>
                </div>

                @if ($this->fixture->predictions->isEmpty())
                    <flux:text class="text-center">No predictions yet.</flux:text>
                @else
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-zinc-200 text-left text-xs font-medium uppercase text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                                <th class="pb-2">Player</th>
                                <th class="pb-2 text-center">Prediction</th>
                                <th class="pb-2 text-center">Pts</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach ($this->fixture->predictions->sortBy('user.username') as $prediction)
                                <tr>
                                    <td class="py-2">{{ $prediction->user->username }}</td>
                                    <td class="py-2 text-center font-mono font-semibold">
                                        {{ $prediction->home_score }}–{{ $prediction->away_score }}
                                    </td>
                                    <td class="py-2 text-center">
                                        @if ($prediction->points !== null)
                                            <flux:badge size="sm" variant="{{ $prediction->points > 0 ? 'solid' : 'outline' }}">{{ $prediction->points }}</flux:badge>
                                        @else
                                            <span class="text-zinc-400">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        @endif
    </flux:modal>
</div>
