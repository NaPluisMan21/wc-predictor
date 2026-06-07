<div class="flex min-h-full flex-col gap-8">
    <div class="mx-auto flex w-full max-w-4xl flex-col gap-8 px-1">
        <nav class="flex gap-1 border-b border-zinc-700">
            @foreach (['predict' => __('Predict'), 'results' => __('Results')] as $key => $label)
                <button
                    type="button"
                    wire:click="$set('tab', '{{ $key }}')"
                    @class([
                        '-mb-px cursor-pointer border-b-2 px-4 py-2 text-sm font-medium transition',
                        'border-white text-white' => $tab === $key,
                        'border-transparent text-zinc-400 hover:text-zinc-200' => $tab !== $key,
                    ])
                >
                    {{ $label }}
                </button>
            @endforeach
        </nav>

        @php $editable = $tab === 'predict'; @endphp

        @forelse ($this->visibleStages as $stage)
            <section>
                <flux:heading size="xl" class="mb-4">{{ $stage->code->label() }}</flux:heading>

                @if ($editable)
                    {{-- Predict: editable, no result/points yet --}}
                    <div class="hidden md:block overflow-x-auto rounded-lg border border-zinc-700">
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
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-800">
                                @foreach ($stage->fixtures as $fixture)
                                    <x-predictions.edit-row :fixture="$fixture" :show-group="$stage->code->isGroupStage()" />
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-3 md:hidden">
                        @foreach ($stage->fixtures as $fixture)
                            <x-predictions.edit-card :fixture="$fixture" :show-group="$stage->code->isGroupStage()" />
                        @endforeach
                    </div>
                @else
                    {{-- Results: read-only, click a row to see everyone's predictions --}}
                    <div class="hidden md:block overflow-x-auto rounded-lg border border-zinc-700">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-zinc-700 bg-zinc-900 text-left text-xs font-medium uppercase text-zinc-400">
                                    @if ($stage->code->isGroupStage())
                                        <th class="px-4 py-3">Group</th>
                                    @endif
                                    <th class="px-4 py-3 text-right">Home</th>
                                    <th class="px-4 py-3 text-center">Result</th>
                                    <th class="px-4 py-3">Away</th>
                                    <th class="px-4 py-3 text-center">Prediction</th>
                                    <th class="px-4 py-3 text-center">Pts</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-800">
                                @foreach ($stage->fixtures as $fixture)
                                    @php
                                        $pred = $predictions[$fixture->id] ?? [];
                                        $predHome = $pred['home_score'] ?? null;
                                        $predAway = $pred['away_score'] ?? null;
                                    @endphp
                                    <x-fixture.row :fixture="$fixture" :show-group="$stage->code->isGroupStage()" :show-kickoff="false">
                                        <td class="px-4 py-3 text-center font-mono font-semibold text-zinc-300" @style(['color: var(--color-perfect)' => $fixture->isPerfectScore($predHome, $predAway)])>
                                            @if ($predHome !== null && $predAway !== null)
                                                {{ $predHome }}–{{ $predAway }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <x-fixture.points-badge :points="$pred['points'] ?? null" />
                                        </td>
                                    </x-fixture.row>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col gap-3 md:hidden">
                        @foreach ($stage->fixtures as $fixture)
                            @php
                                $pred = $predictions[$fixture->id] ?? [];
                                $predHome = $pred['home_score'] ?? null;
                                $predAway = $pred['away_score'] ?? null;
                            @endphp
                            <x-fixture.card :fixture="$fixture" :show-group="$stage->code->isGroupStage()" :show-kickoff="false">
                                <div class="mt-3 flex items-center justify-between border-t border-zinc-700 pt-3 text-sm text-zinc-400">
                                    <span>
                                        Prediction
                                        <span class="font-mono font-semibold text-zinc-300" @style(['color: var(--color-perfect)' => $fixture->isPerfectScore($predHome, $predAway)])>
                                            @if ($predHome !== null && $predAway !== null)
                                                {{ $predHome }}–{{ $predAway }}
                                            @else
                                                —
                                            @endif
                                        </span>
                                    </span>
                                    <x-fixture.points-badge :points="$pred['points'] ?? null" suffix=" pts" />
                                </div>
                            </x-fixture.card>
                        @endforeach
                    </div>
                @endif
            </section>
        @empty
            <flux:text class="py-12 text-center text-zinc-400">
                {{ $editable ? __('No matches are open for predictions right now.') : __('No matches have kicked off yet.') }}
            </flux:text>
        @endforelse
    </div>

    @if ($editable)
        <div class="sticky bottom-0 mt-auto -mx-6 -mb-6 border-t border-zinc-700 bg-zinc-900/90 px-6 py-3 backdrop-blur lg:-mx-8 lg:-mb-8 lg:px-8">
            <div class="mx-auto flex max-w-4xl justify-end px-1">
                <flux:button variant="primary" wire:click="save" class="cursor-pointer">{{ __('Save predictions') }}</flux:button>
            </div>
        </div>
    @endif

    @livewire('fixture-predictions-modal')
</div>
