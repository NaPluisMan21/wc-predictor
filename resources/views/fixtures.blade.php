<x-layouts::app :title="__('Fixtures')">
    <div x-data class="mx-auto flex max-w-4xl flex-col gap-8 px-1">
        @foreach ($stages as $stage)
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
        @endforeach
    </div>

    @livewire('fixture-predictions-modal')
</x-layouts::app>
