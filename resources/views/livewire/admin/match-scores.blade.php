<section>
    <flux:heading size="xl" class="mb-4">{{ __('Match Scores') }}</flux:heading>

    <div class="overflow-x-auto rounded-lg border border-zinc-700">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-700 bg-zinc-900 text-left text-xs font-medium uppercase text-zinc-400">
                    <th class="px-4 py-3">Kickoff (CEST)</th>
                    <th class="px-4 py-3 text-right">Home</th>
                    <th class="px-4 py-3 text-center">Score</th>
                    <th class="px-4 py-3">Away</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse ($this->fixtures as $fixture)
                    <tr wire:key="{{ $fixture->id }}" class="bg-zinc-800/50">
                        <td class="whitespace-nowrap px-4 py-3 text-zinc-400">{{ $fixture->kickoff_label }}</td>
                        <td class="px-4 py-3 text-right">
                            <x-fixture.team :team="$fixture->homeTeam" :flag-first="false" class="justify-end" />
                        </td>
                        <td class="px-4 py-3 text-center font-mono font-semibold text-zinc-300">
                            <div class="flex items-center justify-center gap-1">
                                <x-fixture.score-input wire:model="scores.{{ $fixture->id }}.home_score" />
                                <span class="text-zinc-400">–</span>
                                <x-fixture.score-input wire:model="scores.{{ $fixture->id }}.away_score" />
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <x-fixture.team :team="$fixture->awayTeam" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-zinc-500">No matches to score.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($this->fixtures->isNotEmpty())
        <div class="mt-4 flex justify-end">
            <flux:button variant="primary" wire:click="save" class="cursor-pointer">{{ __('Save scores') }}</flux:button>
        </div>
    @endif
</section>
