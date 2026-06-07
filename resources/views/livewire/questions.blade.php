<div class="flex min-h-full flex-col gap-8">
    <div class="mx-auto flex w-full max-w-2xl flex-col gap-4 px-1">
        @foreach ($this->questions as $question)
            @php $locked = $question->lock_at->isPast(); @endphp

            <div class="rounded-lg border border-zinc-700 bg-zinc-800/50 p-5" wire:key="{{ $question->id }}">
                <div class="mb-4 flex items-start justify-between gap-4">
                    <flux:text class="text-base font-medium text-zinc-100">{{ $question->question }}</flux:text>
                    <div class="flex shrink-0 items-center gap-2">
                        @if ($locked)
                            <flux:badge size="sm" color="zinc">{{ __('Locked') }}</flux:badge>
                        @endif
                        <flux:badge size="sm" variant="outline">{{ $question->points }} pts</flux:badge>
                    </div>
                </div>

                @if ($locked)
                    @php $saved = $answers[$question->id] ?? []; @endphp
                    <flux:text class="text-zinc-400">
                        @if ($question->type === \App\Enums\QuestionType::Team)
                            {{ $this->teams->find($saved['team_id'] ?? null)?->name ?? '—' }}
                        @elseif ($question->type === \App\Enums\QuestionType::Numeric)
                            {{ $saved['numeric_answer'] ?? '—' }}
                        @endif
                    </flux:text>
                @else
                    @if ($question->type === \App\Enums\QuestionType::Team)
                        <flux:select wire:model="answers.{{ $question->id }}.team_id" placeholder="{{ __('Select a team…') }}">
                            @foreach ($this->teams as $team)
                                <flux:select.option value="{{ $team->id }}">{{ $team->name }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    @elseif ($question->type === \App\Enums\QuestionType::Numeric)
                        <flux:input
                            type="number"
                            min="0"
                            wire:model="answers.{{ $question->id }}.numeric_answer"
                            placeholder="0"
                            class="w-32"
                        />
                    @endif
                @endif
            </div>
        @endforeach
    </div>

    @if ($this->questions->contains(fn ($q) => $q->lock_at->isFuture()))
        <div class="sticky bottom-0 mt-auto -mx-6 -mb-6 border-t border-zinc-700 bg-zinc-900/90 px-6 py-3 backdrop-blur lg:-mx-8 lg:-mb-8 lg:px-8">
            <div class="mx-auto flex max-w-2xl justify-end px-1">
                <flux:button variant="primary" wire:click="save" class="cursor-pointer">{{ __('Save answers') }}</flux:button>
            </div>
        </div>
    @endif
</div>
