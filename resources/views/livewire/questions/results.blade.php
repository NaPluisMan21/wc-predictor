<div class="flex flex-col gap-8">
    @forelse ($this->sections as $section)
        <section class="flex flex-col gap-4">
            <flux:heading size="xl">{{ $section['title'] }}</flux:heading>

            <div class="rounded-lg border border-zinc-700 bg-zinc-800/50 px-5 py-2">
                @foreach ($section['questions'] as $question)
                    @php $answer = $this->answers[$question->id] ?? []; @endphp
                    <div class="py-3" wire:key="q-{{ $question->id }}">
                        <div class="mb-4 flex items-start justify-between gap-4">
                            <flux:text class="text-base font-medium text-zinc-100">
                                {{ $question->question }}
                                <span class="font-normal text-zinc-500">({{ $question->max_selections > 1 ? 'max ' : '' }}{{ $question->points * $question->max_selections }} pts)</span>
                            </flux:text>
                            @if (($answer['points'] ?? null) !== null)
                                <div class="shrink-0">
                                    <x-fixture.points-badge :points="$answer['points']" suffix=" pts" />
                                </div>
                            @endif
                        </div>

                        <x-question-result
                            :question="$question"
                            :answer="$answer"
                            :teams="$this->teams"
                            :players="$this->players"
                            :stage-options="$this->stageOptions"
                        />
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <flux:text class="py-12 text-center text-zinc-400">{{ __('Nothing has locked yet.') }}</flux:text>
    @endforelse
</div>
