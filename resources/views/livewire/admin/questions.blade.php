<section>
    <div class="flex flex-col gap-6">
        @foreach ($this->questions->groupBy(fn ($question) => $question->section->value) as $questions)
            <div>
                <flux:heading size="lg" class="mb-3 text-zinc-300">{{ $questions->first()->section->name }}</flux:heading>

                <div class="flex flex-col gap-3">
                    @foreach ($questions as $question)
                        @php($answer = $this->correctAnswerLabel($question))
                        <div wire:key="question-{{ $question->id }}" class="flex items-center justify-between gap-4 rounded-lg border border-zinc-700 bg-zinc-800/50 p-4">
                            <div class="min-w-0">
                                <div class="flex items-start gap-2">
                                    <flux:heading size="lg">{{ $question->question }}</flux:heading>
                                    <flux:badge size="sm" color="zinc" class="mt-0.5 shrink-0">{{ $question->max_selections > 1 ? __('max ') : '' }}{{ $question->points * $question->max_selections }} {{ __('pts') }}</flux:badge>
                                </div>
                                @if ($answer !== null && $answer !== '')
                                    <p class="mt-1 text-sm text-zinc-300">{{ $answer }}@if ($question->points_awarded_at) <span class="text-zinc-500">({{ $question->points_awarded_at->format('D j M') }})</span>@endif</p>
                                @endif
                            </div>
                            <flux:button
                                size="sm"
                                variant="{{ $question->points_awarded_at ? 'ghost' : 'primary' }}"
                                wire:click="openGrade({{ $question->id }})"
                                class="shrink-0"
                            >
                                {{ $question->points_awarded_at ? __('Edit') : __('Set answer') }}
                            </flux:button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <flux:modal name="grade-question" class="md:w-[500px]">
        @if ($this->editingQuestion)
            @php($question = $this->editingQuestion)
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">{{ $question->name }}</flux:heading>
                    <flux:text class="mt-1">{{ $question->question }}</flux:text>
                </div>

                <div class="space-y-3">
                    @switch($question->type)
                        @case(\App\Enums\QuestionType::Team)
                            <flux:text class="text-sm text-zinc-400">{{ __('Add every correct team — a pick matching any of these scores.') }}</flux:text>
                            @foreach ($teamIds as $i => $teamId)
                                <div wire:key="grade-{{ $question->id }}-team-{{ $i }}">
                                    <x-searchable-select
                                        :options="$this->teamOptions"
                                        :selected-id="$teamIds[$i] ?? ''"
                                        wire-model="teamIds.{{ $i }}"
                                        :clearable="true"
                                        :placeholder="__('Select team')"
                                    />
                                </div>
                            @endforeach
                            <flux:button size="sm" variant="ghost" icon="plus" wire:click="addTeamSlot">{{ __('Add option') }}</flux:button>
                            @break

                        @case(\App\Enums\QuestionType::Player)
                            <flux:text class="text-sm text-zinc-400">{{ __('Add every correct player — a pick matching any of these scores.') }}</flux:text>
                            @foreach ($playerIds as $i => $playerId)
                                <div wire:key="grade-{{ $question->id }}-player-{{ $i }}">
                                    <x-searchable-select
                                        :options="$this->playerOptions"
                                        :selected-id="$playerIds[$i] ?? ''"
                                        wire-model="playerIds.{{ $i }}"
                                        :clearable="true"
                                        :placeholder="__('Select player')"
                                    />
                                </div>
                            @endforeach
                            <flux:button size="sm" variant="ghost" icon="plus" wire:click="addPlayerSlot">{{ __('Add option') }}</flux:button>
                            @break

                        @case(\App\Enums\QuestionType::Stage)
                            <flux:select wire:model="stageId" :placeholder="__('Select stage')">
                                @foreach ($this->stageOptions as $option)
                                    <flux:select.option :value="$option['id']">{{ $option['label'] }}</flux:select.option>
                                @endforeach
                            </flux:select>
                            @break

                        @case(\App\Enums\QuestionType::Numeric)
                            <flux:input type="number" wire:model="numericAnswer" :label="__('Correct number')" min="0" max="9999" />
                            @break
                    @endswitch

                    @error('teamIds') <flux:text class="text-sm text-red-400">{{ $message }}</flux:text> @enderror
                    @error('teamIds.*') <flux:text class="text-sm text-red-400">{{ $message }}</flux:text> @enderror
                    @error('playerIds') <flux:text class="text-sm text-red-400">{{ $message }}</flux:text> @enderror
                    @error('playerIds.*') <flux:text class="text-sm text-red-400">{{ $message }}</flux:text> @enderror
                    @error('stageId') <flux:text class="text-sm text-red-400">{{ $message }}</flux:text> @enderror
                    @error('numericAnswer') <flux:text class="text-sm text-red-400">{{ $message }}</flux:text> @enderror
                </div>

                <div>
                    <flux:input
                        type="date"
                        wire:model="pointsAwardedAt"
                        :label="__('Points awarded at')"
                        max="{{ now()->format('Y-m-d') }}"
                    />
                    @error('pointsAwardedAt') <flux:text class="mt-1 text-sm text-red-400">{{ $message }}</flux:text> @enderror
                </div>

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost">{{ __('Cancel') }}</flux:button>
                    </flux:modal.close>
                    <flux:button variant="primary" wire:click="saveGrade">{{ __('Save & grade') }}</flux:button>
                </div>
            </div>
        @endif
    </flux:modal>
</section>
