<section>
    <flux:heading size="xl" class="mb-4">{{ __('Knockout Teams') }}</flux:heading>

    @forelse ($this->fixtures->groupBy(fn ($fixture) => $fixture->stage->code->value) as $fixtures)
        <div class="mb-6">
            <flux:heading size="lg" class="mb-3 text-zinc-300">{{ $fixtures->first()->stage->code->label() }}</flux:heading>

            <div class="flex flex-col gap-4">
                @foreach ($fixtures as $fixture)
                    <div wire:key="{{ $fixture->id }}" class="rounded-lg border border-zinc-700 bg-zinc-800/50 p-4">
                        <p class="mb-2 text-xs font-medium uppercase text-zinc-400">{{ $fixture->kickoff_label }}</p>
                        <div class="grid gap-2 sm:grid-cols-2">
                            <x-searchable-select
                                :options="$this->teamOptions"
                                :selected-id="$assignments[$fixture->id]['home_team_id'] ?? ''"
                                wire-model="assignments.{{ $fixture->id }}.home_team_id"
                                :clearable="true"
                                :placeholder="__('Home (TBD)')"
                            />
                            <x-searchable-select
                                :options="$this->teamOptions"
                                :selected-id="$assignments[$fixture->id]['away_team_id'] ?? ''"
                                wire-model="assignments.{{ $fixture->id }}.away_team_id"
                                :clearable="true"
                                :placeholder="__('Away (TBD)')"
                            />
                        </div>
                        @error("assignments.{$fixture->id}.away_team_id")
                            <flux:text class="mt-2 text-sm text-red-400">{{ $message }}</flux:text>
                        @enderror
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <flux:text class="text-zinc-500">{{ __('No knockout fixtures found.') }}</flux:text>
    @endforelse
</section>
