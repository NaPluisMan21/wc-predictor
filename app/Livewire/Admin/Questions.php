<?php

namespace App\Livewire\Admin;

use App\Actions\GradeQuestion;
use App\Concerns\InteractsWithQuestionAnswers;
use App\Enums\QuestionType;
use App\Models\CorrectAnswer;
use App\Models\Player;
use App\Models\Question;
use App\Models\Team;
use Flux\Flux;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Questions extends Component
{
    use InteractsWithQuestionAnswers;

    public ?int $editingQuestionId = null;

    /** @var array<int, int|string> */
    public array $teamIds = [];

    /** @var array<int, int|string> */
    public array $playerIds = [];

    public int|string $stageId = '';

    public ?int $numericAnswer = null;

    public string $pointsAwardedAt = '';

    #[Computed]
    public function questions(): Collection
    {
        return Question::query()
            ->with(['correctAnswers.team', 'correctAnswers.player.team', 'correctAnswers.stage'])
            ->orderBy('id')
            ->get();
    }

    /**
     * The stored correct answer for a question rendered as a display label, or
     * null when it has not been set yet.
     */
    public function correctAnswerLabel(Question $question): ?string
    {
        $correct = $question->correctAnswers;

        if ($correct->isEmpty()) {
            return null;
        }

        return match ($question->type) {
            QuestionType::Team => $correct->map(fn (CorrectAnswer $c) => $c->team?->name)->filter()->implode(', ') ?: null,
            QuestionType::Player => $correct->map(fn (CorrectAnswer $c) => $c->player ? $c->player->team->name.' — '.$c->player->name : null)->filter()->implode(', ') ?: null,
            QuestionType::Stage => $correct->first()->stage?->code->label(),
            QuestionType::Numeric => (string) $correct->first()->numeric_answer,
        };
    }

    #[Computed]
    public function editingQuestion(): ?Question
    {
        if ($this->editingQuestionId === null) {
            return null;
        }

        return $this->questions->firstWhere('id', $this->editingQuestionId);
    }

    /**
     * @return array<int, array{id: int, label: string}>
     */
    #[Computed]
    public function teamOptions(): array
    {
        return $this->teams
            ->map(fn (Team $team) => ['id' => $team->id, 'label' => $team->name])
            ->all();
    }

    /**
     * @return array<int, array{id: int, label: string}>
     */
    #[Computed]
    public function playerOptions(): array
    {
        return $this->players
            ->map(fn (Player $player) => ['id' => $player->id, 'label' => $player->team->name.' — '.$player->name])
            ->all();
    }

    public function openGrade(int $questionId): void
    {
        $question = Question::with('correctAnswers')->findOrFail($questionId);

        $this->resetErrorBag();
        $this->editingQuestionId = $question->id;
        $this->pointsAwardedAt = $question->points_awarded_at?->format('Y-m-d') ?? now()->format('Y-m-d');
        $this->stageId = '';
        $this->numericAnswer = null;

        $correct = $question->correctAnswers;

        // Team/Player accept any number of correct answers (a user's single pick
        // matching any one of them scores); pad Team to the user's pick limit.
        $teamIds = $correct->pluck('team_id')->filter()->values()->all();
        $this->teamIds = array_pad($teamIds, max($question->max_selections, count($teamIds), 1), '');

        $playerIds = $correct->pluck('player_id')->filter()->values()->all();
        $this->playerIds = array_pad($playerIds, max(count($playerIds), 1), '');

        if ($question->type === QuestionType::Stage) {
            $this->stageId = $correct->first()?->stage_id ?? '';
        } elseif ($question->type === QuestionType::Numeric) {
            $this->numericAnswer = $correct->first()?->numeric_answer;
        }

        $this->modal('grade-question')->show();
    }

    public function addTeamSlot(): void
    {
        $this->teamIds[] = '';
    }

    public function addPlayerSlot(): void
    {
        $this->playerIds[] = '';
    }

    public function saveGrade(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $question = Question::findOrFail($this->editingQuestionId);

        $this->validate($this->rulesFor($question));

        $rows = $this->correctRowsFor($question);

        if (empty($rows)) {
            $field = $question->type === QuestionType::Player ? 'playerIds' : 'teamIds';
            $this->addError($field, __('Set at least one correct answer.'));

            return;
        }

        $question->correctAnswers()->delete();
        $question->correctAnswers()->createMany($rows);

        $question->update(['points_awarded_at' => $this->pointsAwardedAt]);

        new GradeQuestion()->execute($question->load('correctAnswers', 'answers'));

        unset($this->questions);
        $this->modal('grade-question')->close();

        Flux::toast(variant: 'success', text: __('Answer saved and graded.'));
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rulesFor(Question $question): array
    {
        $rules = ['pointsAwardedAt' => ['required', 'date', 'before_or_equal:today']];

        return match ($question->type) {
            QuestionType::Team => [
                ...$rules,
                'teamIds' => ['array'],
                'teamIds.*' => ['nullable', 'integer', Rule::exists('teams', 'id')],
            ],
            QuestionType::Player => [
                ...$rules,
                'playerIds' => ['array'],
                'playerIds.*' => ['nullable', 'integer', Rule::exists('players', 'id')],
            ],
            QuestionType::Stage => [
                ...$rules,
                'stageId' => ['required', 'integer', Rule::exists('stages', 'id')],
            ],
            QuestionType::Numeric => [
                ...$rules,
                'numericAnswer' => ['required', 'integer', 'min:0', 'max:9999'],
            ],
        };
    }

    /**
     * @return array<int, array<string, int>>
     */
    private function correctRowsFor(Question $question): array
    {
        return match ($question->type) {
            QuestionType::Team => collect($this->teamIds)
                ->filter(fn ($id) => $id !== '' && $id !== null)
                ->unique()
                ->map(fn ($id) => ['team_id' => (int) $id])
                ->values()
                ->all(),
            QuestionType::Player => collect($this->playerIds)
                ->filter(fn ($id) => $id !== '' && $id !== null)
                ->unique()
                ->map(fn ($id) => ['player_id' => (int) $id])
                ->values()
                ->all(),
            QuestionType::Stage => [['stage_id' => (int) $this->stageId]],
            QuestionType::Numeric => [['numeric_answer' => (int) $this->numericAnswer]],
        };
    }
}
