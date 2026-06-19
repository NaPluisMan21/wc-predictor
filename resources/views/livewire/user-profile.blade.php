<div class="mx-auto flex w-full max-w-4xl flex-col gap-8 px-1">
    <div class="flex flex-col gap-4">
        <a href="{{ route('dashboard') }}" wire:navigate class="text-sm text-zinc-400 transition hover:text-zinc-200">
            ← {{ __('Leaderboard') }}
        </a>

        <div class="flex items-center justify-between gap-4 rounded-lg border border-zinc-700 bg-zinc-800/50 px-5 py-4">
            <div class="flex min-w-0 flex-col gap-1">
                <flux:heading size="xl">
                    <x-user-label :user="$user" />
                </flux:heading>
                @if ($user->champion)
                    <div class="flex items-center gap-2 text-sm text-zinc-400">
                        <span class="fi fi-{{ $user->champion->iso_code }} overflow-hidden rounded-sm text-base"></span>
                        {{ $user->champion->name }}
                    </div>
                @endif
            </div>

            <div class="flex shrink-0 items-center gap-6 text-right">
                <div>
                    <div class="font-mono text-xl font-semibold tabular-nums text-zinc-100">{{ $this->totalPoints }}</div>
                    <div class="text-xs uppercase text-zinc-500">{{ __('Points') }}</div>
                </div>
                <div>
                    <div class="font-mono text-xl font-semibold tabular-nums text-zinc-100">{{ $this->rank ? '#'.$this->rank : '—' }}</div>
                    <div class="text-xs uppercase text-zinc-500">{{ __('Rank') }}</div>
                </div>
            </div>
        </div>
    </div>

    <nav class="flex gap-1 border-b border-zinc-700">
        @foreach (['predictions' => __('Predictions'), 'questions' => __('Questions')] as $key => $label)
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

    @if ($tab === 'questions')
        @forelse ($this->lockedSections as $section)
            <section class="flex flex-col gap-4">
                <flux:heading size="xl">{{ $section['title'] }}</flux:heading>

                <div class="rounded-lg border border-zinc-700 bg-zinc-800/50 px-5 py-2">
                    @foreach ($section['questions'] as $question)
                        <div class="py-3" wire:key="q-{{ $question->id }}">
                            <div class="mb-4 flex items-start justify-between gap-4">
                                <flux:text class="text-base font-medium text-zinc-100">{{ $question->question }}</flux:text>
                                <div class="flex shrink-0 items-center gap-2">
                                    <flux:badge size="sm" variant="outline">{{ $question->max_selections > 1 ? 'max ' : '' }}{{ $question->points * $question->max_selections }} pts</flux:badge>
                                </div>
                            </div>

                            <x-question-result
                                :question="$question"
                                :answer="$this->answers[$question->id] ?? []"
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
    @else
        @livewire('prediction-results', ['user' => $user])
    @endif

    @livewire('fixture-predictions-modal')
</div>
