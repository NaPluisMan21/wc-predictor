@props(['question', 'answer', 'teams', 'players', 'stageOptions'])

<div class="flex items-center justify-between gap-4">
    @php
        $graded = ($answer['points'] ?? null) !== null;
        $isCorrect = ($answer['points'] ?? 0) > 0;
        $isWrong = $graded && ! $isCorrect;
    @endphp
    @if ($question->type === \App\Enums\QuestionType::Team && $question->max_selections > 1)
        @php $selectedTeams = collect($answer['team_ids'] ?? [])->filter()->map(fn ($id) => $teams->find($id))->filter(); @endphp
        @if ($selectedTeams->isNotEmpty())
            <div class="flex flex-col gap-1">
                @foreach ($selectedTeams as $team)
                    @php $teamCorrect = in_array($team->id, $answer['correct_team_ids'] ?? []); @endphp
                    <x-fixture.team :team="$team" :flagFirst="false" @style(['color: var(--color-perfect)' => $teamCorrect, 'color: var(--color-wrong)' => $graded && ! $teamCorrect]) />
                @endforeach
            </div>
        @else
            <flux:text class="text-zinc-300">—</flux:text>
        @endif
    @elseif ($question->type === \App\Enums\QuestionType::Team)
        @php $team = $teams->find($answer['team_id'] ?? null); @endphp
        @if ($team)
            <x-fixture.team :team="$team" :flagFirst="false" @style(['color: var(--color-perfect)' => $isCorrect, 'color: var(--color-wrong)' => $isWrong]) />
        @else
            <flux:text class="text-zinc-300">—</flux:text>
        @endif
    @elseif ($question->type === \App\Enums\QuestionType::Player)
        @php $player = $players->find($answer['player_id'] ?? null); @endphp
        @if ($player)
            <div class="flex items-center gap-2 font-medium" @style(['color: var(--color-perfect)' => $isCorrect, 'color: var(--color-wrong)' => $isWrong])>
                {{ $player->name }}
                @if ($question->section !== \App\Enums\QuestionSection::Netherlands)
                    <span class="fi fi-{{ $player->team->iso_code }} overflow-hidden rounded-sm text-xl"></span>
                @endif
            </div>
        @else
            <flux:text class="text-zinc-300">—</flux:text>
        @endif
    @else
        <flux:text class="text-zinc-300" @style(['color: var(--color-perfect)' => $isCorrect, 'color: var(--color-wrong)' => $isWrong])>
            @if ($question->type === \App\Enums\QuestionType::Numeric)
                {{ $answer['numeric_answer'] ?? '—' }}
            @elseif ($question->type === \App\Enums\QuestionType::Stage)
                {{ $stageOptions->firstWhere('id', $answer['stage_id'] ?? null)['label'] ?? '—' }}
            @endif
        </flux:text>
    @endif
    <x-fixture.points-badge :points="$answer['points'] ?? null" suffix=" pts" />
</div>
