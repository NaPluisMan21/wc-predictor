@props([
    'stage',
    'predictions' => [],
])

<section>
    <flux:heading size="xl" class="mb-4">{{ $stage->code->label() }}</flux:heading>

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
</section>
