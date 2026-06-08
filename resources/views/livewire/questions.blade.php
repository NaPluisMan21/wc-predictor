<div class="flex min-h-full flex-col gap-8">
    <div class="mx-auto flex w-full max-w-2xl flex-col gap-8 px-1">
        <nav class="flex gap-1 border-b border-zinc-700">
            @foreach (['questions' => __('Questions'), 'results' => __('Results')] as $key => $label)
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

        @php $editable = $tab === 'questions'; @endphp

        @forelse ($this->visibleSections as $section)
            <section class="flex flex-col gap-4">
                <div class="flex items-baseline justify-between gap-4">
                    <flux:heading size="xl">{{ $section['title'] }}</flux:heading>
                    @if ($editable && $section['deadline'])
                        <flux:text class="shrink-0 text-sm text-zinc-400">
                            {{ __('Locks') }}
                            {{ $section['deadline']->timezone('Europe/Amsterdam')->format('D j M · H:i') }}
                        </flux:text>
                    @endif
                </div>

                <div class="rounded-lg border border-zinc-700 bg-zinc-800/50 px-5 py-2">
                @foreach ($section['questions'] as $question)
                    @php $answer = $answers[$question->id] ?? []; @endphp

                    <div class="py-3" wire:key="q-{{ $question->id }}">
                        <div class="mb-4 flex items-start justify-between gap-4">
                            <flux:text class="text-base font-medium text-zinc-100">{{ $question->question }}</flux:text>
                            <div class="flex shrink-0 items-center gap-2">
                                <flux:badge size="sm" variant="outline">{{ $question->max_selections > 1 ? 'max ' : '' }}{{ $question->points * $question->max_selections }} pts</flux:badge>
                            </div>
                        </div>

                        @if ($editable)
                            @if ($question->type === \App\Enums\QuestionType::Team && $question->max_selections > 1)
                                @php $teamOptions = $this->teams->map(fn ($t) => ['id' => $t->id, 'label' => $t->name])->values()->all(); @endphp
                                <div class="grid gap-2 sm:grid-cols-2">
                                    @for ($i = 0; $i < $question->max_selections; $i++)
                                        <x-searchable-select
                                            :options="$teamOptions"
                                            :selected-id="$answers[$question->id]['team_ids'][$i] ?? ''"
                                            wire-model="answers.{{ $question->id }}.team_ids.{{ $i }}"
                                            :placeholder="__('Team :n', ['n' => $i + 1])"
                                        />
                                    @endfor
                                </div>
                                @error("answers.{$question->id}.team_ids")
                                    <flux:text class="mt-2 text-sm text-red-400">{{ $message }}</flux:text>
                                @enderror
                            @elseif ($question->type === \App\Enums\QuestionType::Team)
                                @php $teamOptions = $this->teams->map(fn ($t) => ['id' => $t->id, 'label' => $t->name])->values()->all(); @endphp
                                <x-searchable-select
                                    :options="$teamOptions"
                                    :selected-id="$answers[$question->id]['team_id'] ?? ''"
                                    wire-model="answers.{{ $question->id }}.team_id"
                                    :placeholder="__('Select a team…')"
                                />
                            @elseif ($question->type === \App\Enums\QuestionType::Player)
                                @php
                                    $playerList = $question->section === \App\Enums\QuestionSection::Netherlands ? $this->dutchPlayers : $this->players;
                                    $playerOptions = $playerList->map(fn ($p) => [
                                        'id' => $p->id,
                                        'label' => $question->section === \App\Enums\QuestionSection::Netherlands
                                            ? $p->name
                                            : $p->name.' ('.$p->team->code.')',
                                    ])->values()->all();
                                @endphp
                                <x-searchable-select
                                    :options="$playerOptions"
                                    :selected-id="$answers[$question->id]['player_id'] ?? ''"
                                    wire-model="answers.{{ $question->id }}.player_id"
                                    :placeholder="__('Select a player…')"
                                    :min-chars="$question->section === \App\Enums\QuestionSection::Netherlands ? 0 : 2"
                                />
                            @elseif ($question->type === \App\Enums\QuestionType::Numeric)
                                <flux:input type="number" min="0" wire:model="answers.{{ $question->id }}.numeric_answer" placeholder="0" class="w-32" />
                            @elseif ($question->type === \App\Enums\QuestionType::Stage)
                                <flux:select wire:model="answers.{{ $question->id }}.stage_id" placeholder="{{ __('Select…') }}">
                                    @foreach ($this->stageOptions as $option)
                                        <flux:select.option value="{{ $option['id'] }}">{{ $option['label'] }}</flux:select.option>
                                    @endforeach
                                </flux:select>
                            @endif
                        @else
                            <div class="flex items-center justify-between gap-4">
                                @if ($question->type === \App\Enums\QuestionType::Team && $question->max_selections > 1)
                                    @php $selectedTeams = collect($answer['team_ids'] ?? [])->filter()->map(fn ($id) => $this->teams->find($id))->filter(); @endphp
                                    @if ($selectedTeams->isNotEmpty())
                                        <div class="flex flex-col gap-1">
                                            @foreach ($selectedTeams as $team)
                                                <x-fixture.team :team="$team" :flagFirst="false" />
                                            @endforeach
                                        </div>
                                    @else
                                        <flux:text class="text-zinc-300">—</flux:text>
                                    @endif
                                @elseif ($question->type === \App\Enums\QuestionType::Team)
                                    @php $team = $this->teams->find($answer['team_id'] ?? null); @endphp
                                    @if ($team)
                                        <x-fixture.team :team="$team" :flagFirst="false" />
                                    @else
                                        <flux:text class="text-zinc-300">—</flux:text>
                                    @endif
                                @elseif ($question->type === \App\Enums\QuestionType::Player)
                                    @php $player = $this->players->find($answer['player_id'] ?? null); @endphp
                                    @if ($player)
                                        <div class="flex items-center gap-2 font-medium">
                                            {{ $player->name }}
                                            @if ($question->section !== \App\Enums\QuestionSection::Netherlands)
                                                <span class="fi fi-{{ $player->team->iso_code }} overflow-hidden rounded-sm text-xl"></span>
                                            @endif
                                        </div>
                                    @else
                                        <flux:text class="text-zinc-300">—</flux:text>
                                    @endif
                                @else
                                    <flux:text class="text-zinc-300">
                                        @if ($question->type === \App\Enums\QuestionType::Numeric)
                                            {{ $answer['numeric_answer'] ?? '—' }}
                                        @elseif ($question->type === \App\Enums\QuestionType::Stage)
                                            {{ $this->stageOptions->firstWhere('id', $answer['stage_id'] ?? null)['label'] ?? '—' }}
                                        @endif
                                    </flux:text>
                                @endif
                                <x-fixture.points-badge :points="$answer['points'] ?? null" suffix=" pts" />
                            </div>
                        @endif
                    </div>
                @endforeach
                </div>
            </section>
        @empty
            <flux:text class="py-12 text-center text-zinc-400">
                {{ $editable ? __('No questions are open right now.') : __('Nothing has locked yet.') }}
            </flux:text>
        @endforelse
    </div>

    @if ($editable && $this->questions->contains(fn ($q) => $q->lock_at?->isFuture() ?? true))
        <div class="sticky bottom-0 mt-auto -mx-6 -mb-6 border-t border-zinc-700 bg-zinc-900/90 px-6 py-3 backdrop-blur lg:-mx-8 lg:-mb-8 lg:px-8">
            <div class="mx-auto flex max-w-2xl justify-end px-1">
                <flux:button variant="primary" wire:click="save" class="cursor-pointer">{{ __('Save answers') }}</flux:button>
            </div>
        </div>
    @endif
</div>
