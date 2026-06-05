<div class="mx-auto flex max-w-4xl flex-col gap-8 px-1">
    <flux:heading size="xl">{{ __('Admin') }}</flux:heading>

    @forelse ($this->stages as $stage)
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
                            <th class="px-4 py-3 text-center">Score</th>
                            <th class="px-4 py-3">Away</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800">
                        @foreach ($stage->fixtures as $fixture)
                            <tr wire:key="{{ $fixture->id }}" class="bg-zinc-800/50">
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
                                <td class="px-4 py-3 text-center font-mono font-semibold text-zinc-300">
                                    <div class="flex items-center justify-center gap-1">
                                        <input
                                            type="number"
                                            min="0"
                                            max="99"
                                            wire:model="scores.{{ $fixture->id }}.home_score"
                                            class="w-12 rounded border border-zinc-600 bg-zinc-900 px-2 py-1 text-center text-sm font-mono [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                                        />
                                        <span class="text-zinc-400">–</span>
                                        <input
                                            type="number"
                                            min="0"
                                            max="99"
                                            wire:model="scores.{{ $fixture->id }}.away_score"
                                            class="w-12 rounded border border-zinc-600 bg-zinc-900 px-2 py-1 text-center text-sm font-mono [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                                        />
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-medium">
                                    <div class="flex items-center gap-2">
                                        @if ($fixture->awayTeam)
                                            <span class="fi fi-{{ $fixture->awayTeam->iso_code }} overflow-hidden rounded-sm text-xl"></span>
                                        @endif
                                        {{ $fixture->awayTeam?->name ?? 'TBD' }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <flux:text>All results are up to date.</flux:text>
    @endforelse

    @if ($this->stages->isNotEmpty())
        <div class="flex justify-end">
            <flux:button variant="primary" wire:click="save" class="cursor-pointer">{{ __('Save scores') }}</flux:button>
        </div>
    @endif

    <section class="pb-8">
        <flux:heading size="xl" class="mb-4">Pending Approvals</flux:heading>

        <div class="overflow-x-auto rounded-lg border border-zinc-700">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-zinc-700 bg-zinc-900 text-left text-xs font-medium uppercase text-zinc-400">
                        <th class="px-4 py-3">Username</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Joined</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @forelse ($this->pendingUsers as $user)
                        <tr wire:key="user-{{ $user->id }}" class="bg-zinc-800/50">
                            <td class="px-4 py-3"><x-user-label :user="$user" /></td>
                            <td class="px-4 py-3 text-zinc-400">{{ $user->email }}</td>
                            <td class="px-4 py-3 text-zinc-400">{{ $user->created_at->format('j M Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <flux:button size="sm" icon="check" wire:click="approve({{ $user->id }})" />
                                    <flux:button size="sm" icon="x-mark" wire:click="reject({{ $user->id }})" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-zinc-500">No pending approvals.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
