<div x-data class="mx-auto flex max-w-4xl flex-col gap-8 px-1">
    <nav class="flex gap-1 border-b border-zinc-700">
        @foreach (['upcoming' => __('Upcoming'), 'results' => __('Results')] as $key => $label)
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

    @php $stages = $tab === 'upcoming' ? $this->upcomingStages : $this->resultStages; @endphp

    @forelse ($stages as $stage)
        <section>
            <flux:heading size="xl" class="mb-4">{{ $stage->code->label() }}</flux:heading>

            {{-- Desktop: table layout --}}
            <div class="hidden md:block overflow-x-auto rounded-lg border border-zinc-700">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-zinc-700 bg-zinc-900 text-left text-xs font-medium uppercase text-zinc-400">
                            <th class="px-4 py-3">Kickoff (CEST)</th>
                            @if ($stage->code->isGroupStage())
                                <th class="px-4 py-3">Group</th>
                            @endif
                            <th class="px-4 py-3 text-right">Home</th>
                            <th class="px-4 py-3 text-center">Score</th>
                            <th class="px-4 py-3">Away</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @foreach ($stage->fixtures as $fixture)
                            <x-fixture.row :fixture="$fixture" :show-group="$stage->code->isGroupStage()" />
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile: card layout --}}
            <div class="flex flex-col gap-3 md:hidden">
                @foreach ($stage->fixtures as $fixture)
                    <x-fixture.card :fixture="$fixture" :show-group="$stage->code->isGroupStage()" />
                @endforeach
            </div>
        </section>
    @empty
        <flux:text class="py-12 text-center text-zinc-400">
            {{ $tab === 'upcoming' ? __('No upcoming fixtures.') : __('No results yet.') }}
        </flux:text>
    @endforelse

    @livewire('fixture-predictions-modal')
</div>
