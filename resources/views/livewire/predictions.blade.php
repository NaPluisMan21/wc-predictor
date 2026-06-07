<div class="flex min-h-full flex-col gap-8">
    <div class="mx-auto flex w-full max-w-4xl flex-col gap-8 px-1">
        @foreach ($this->stages as $stage)
            <section>
                <flux:heading size="xl" class="mb-4">{{ $stage->code->label() }}</flux:heading>

                <div class="overflow-x-auto rounded-lg border border-zinc-700">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-zinc-700 bg-zinc-900 text-left text-xs font-medium uppercase text-zinc-400">
                                <th class="px-4 py-3">Kickoff (CEST)</th>
                                @if ($stage->code->isGroupStage())
                                    <th class="px-4 py-3">Group</th>
                                @endif
                                <th class="px-4 py-3 text-right">Home</th>
                                <th class="px-4 py-3 text-center">Prediction</th>
                                <th class="px-4 py-3">Away</th>
                                <th class="px-4 py-3 text-center">Result</th>
                                <th class="px-4 py-3 text-center">Pts</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800">
                            @foreach ($stage->fixtures as $fixture)
                                @php $locked = $fixture->kickoff_at <= now(); @endphp
                                <tr class="bg-zinc-800/50">
                                    <td class="whitespace-nowrap px-4 py-3 text-zinc-400">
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
                                    @php
                                        $predHome = $predictions[$fixture->id]['home_score'] ?? null;
                                        $predAway = $predictions[$fixture->id]['away_score'] ?? null;
                                        $isPerfect = $fixture->isPerfectScore($predHome, $predAway);
                                    @endphp
                                    <td class="px-4 py-3 text-center font-mono font-semibold text-zinc-300" @style(['color: var(--color-perfect)' => $isPerfect])>
                                        @if ($locked)
                                            @if ($predHome !== null && $predAway !== null)
                                                {{ $predHome }}–{{ $predAway }}
                                            @else
                                                —
                                            @endif
                                        @else
                                            <div class="flex items-center justify-center gap-1">
                                                <input
                                                    type="number"
                                                    min="0"
                                                    max="99"
                                                    wire:model="predictions.{{ $fixture->id }}.home_score"
                                                    class="w-12 rounded border border-zinc-600 bg-zinc-900 px-2 py-1 text-center text-sm font-mono [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                                                />
                                                <span class="text-zinc-400">–</span>
                                                <input
                                                    type="number"
                                                    min="0"
                                                    max="99"
                                                    wire:model="predictions.{{ $fixture->id }}.away_score"
                                                    class="w-12 rounded border border-zinc-600 bg-zinc-900 px-2 py-1 text-center text-sm font-mono [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                                                />
                                            </div>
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
                                    <td class="px-4 py-3 text-center font-mono font-semibold text-zinc-300">
                                        @if ($fixture->home_score !== null && $fixture->away_score !== null)
                                            {{ $fixture->home_score }}–{{ $fixture->away_score }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @php $pts = $predictions[$fixture->id]['points'] ?? null; @endphp
                                        @if ($pts !== null)
                                            <flux:badge size="sm" variant="{{ $pts > 0 ? 'solid' : 'outline' }}">
                                                {{ $pts }}
                                            </flux:badge>
                                        @else
                                            <span class="text-zinc-400">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endforeach
    </div>

    <div class="sticky bottom-0 mt-auto -mx-6 -mb-6 border-t border-zinc-700 bg-zinc-900/90 px-6 py-3 backdrop-blur lg:-mx-8 lg:-mb-8 lg:px-8">
        <div class="mx-auto flex max-w-4xl justify-end px-1">
            <flux:button variant="primary" wire:click="save" class="cursor-pointer">{{ __('Save predictions') }}</flux:button>
        </div>
    </div>
</div>
