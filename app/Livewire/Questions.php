<?php

namespace App\Livewire;

use App\Enums\QuestionSection;
use App\Enums\QuestionType;
use App\Enums\StageCode;
use App\Models\Answer;
use App\Models\Player;
use App\Models\Question;
use App\Models\Stage;
use App\Models\Team;
use Flux\Flux;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Questions'])]
class Questions extends Component
{
    public array $answers = [];

    #[Url]
    public string $tab = 'questions';

    public function mount(): void
    {
        foreach ($this->questions as $question) {
            $this->answers[$question->id] = [
                'team_id' => '',
                'player_id' => '',
                'numeric_answer' => null,
                'stage_id' => '',
                'team_ids' => array_fill(0, max($question->max_selections, 1), ''),
                'points' => null,
            ];
        }

        $grouped = Auth::user()->answers->groupBy('question_id');

        foreach ($this->questions as $question) {
            $rows = $grouped->get($question->id);

            if (! $rows) {
                continue;
            }

            if ($question->max_selections > 1) {
                $teamIds = array_fill(0, $question->max_selections, '');
                foreach (array_slice($rows->pluck('team_id')->filter()->values()->all(), 0, $question->max_selections) as $i => $id) {
                    $teamIds[$i] = $id;
                }
                $this->answers[$question->id]['team_ids'] = $teamIds;
                $gradedRows = $rows->whereNotNull('points');
                $this->answers[$question->id]['points'] = $gradedRows->isNotEmpty() ? $gradedRows->sum('points') : null;
            } else {
                $row = $rows->first();
                $this->answers[$question->id]['team_id'] = $row->team_id ?? '';
                $this->answers[$question->id]['player_id'] = $row->player_id ?? '';
                $this->answers[$question->id]['numeric_answer'] = $row->numeric_answer;
                $this->answers[$question->id]['stage_id'] = $row->stage_id ?? '';
                $this->answers[$question->id]['points'] = $row->points;
            }
        }
    }

    #[Computed]
    public function questions(): Collection
    {
        return Question::orderBy('id', 'asc')->get();
    }

    #[Computed]
    public function teams(): Collection
    {
        return Team::orderBy('name', 'asc')->get();
    }

    #[Computed]
    public function players(): Collection
    {
        return Player::with('team')->get()->sortBy(fn (Player $p) => $p->team->name.' '.$p->name)->values();
    }

    #[Computed]
    public function dutchPlayers(): Collection
    {
        return Player::whereHas('team', fn ($q) => $q->where('code', 'NED'))->orderBy('name', 'asc')->get();
    }

    #[Computed]
    public function stageOptions(): Collection
    {
        $labels = [
            StageCode::GroupR3->value => __('Group stage'),
            StageCode::RoundOf32->value => StageCode::RoundOf32->label(),
            StageCode::RoundOf16->value => StageCode::RoundOf16->label(),
            StageCode::QuarterFinals->value => StageCode::QuarterFinals->label(),
            StageCode::SemiFinals->value => StageCode::SemiFinals->label(),
            StageCode::Final->value => StageCode::Final->label(),
        ];

        return Stage::whereIn('code', array_keys($labels))
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(fn (Stage $stage) => ['id' => $stage->id, 'label' => $labels[$stage->code->value]]);
    }

    #[Computed]
    public function sections(): Collection
    {
        $questions = $this->questions;

        return collect(QuestionSection::cases())
            ->map(fn (QuestionSection $section) => [
                'title' => $section->name,
                'deadline' => $section->lockAt(),
                'questions' => $questions->filter(fn (Question $q) => $q->section === $section)->values(),
            ])
            ->filter(fn (array $section) => $section['questions']->isNotEmpty())
            ->values();
    }

    #[Computed]
    public function visibleSections(): Collection
    {
        $editable = $this->tab === 'questions';

        return $this->sections
            ->map(function (array $section) use ($editable) {
                $section['questions'] = $section['questions']
                    ->filter(fn (Question $q) => ($q->lock_at?->isFuture() ?? true) === $editable)
                    ->values();

                return $section;
            })
            ->filter(fn (array $section) => $section['questions']->isNotEmpty())
            ->values();
    }

    public function save(): void
    {
        $openQuestions = $this->questions->filter(fn (Question $q) => $q->lock_at?->isFuture() ?? true);

        if ($openQuestions->isEmpty()) {
            return;
        }

        $dutchPlayerIds = $this->dutchPlayers->pluck('id')->all();
        $stageIds = $this->stageOptions->pluck('id')->all();

        $rules = [];
        foreach ($openQuestions as $question) {
            $key = "answers.{$question->id}";

            if ($question->type === QuestionType::Numeric) {
                $rules["{$key}.numeric_answer"] = ['nullable', 'integer', 'min:0', 'max:9999'];
            } elseif ($question->type === QuestionType::Stage) {
                $rules["{$key}.stage_id"] = ['nullable', 'integer', Rule::in($stageIds)];
            } elseif ($question->type === QuestionType::Player) {
                $rules["{$key}.player_id"] = ['nullable', 'integer', $question->section === QuestionSection::Netherlands ? Rule::in($dutchPlayerIds) : 'exists:players,id'];
            } elseif ($question->max_selections > 1) {
                $rules["{$key}.team_ids"] = ['array', "max:{$question->max_selections}"];
                $rules["{$key}.team_ids.*"] = ['nullable', 'integer', 'exists:teams,id'];
            } else {
                $rules["{$key}.team_id"] = ['nullable', 'integer', 'exists:teams,id'];
            }
        }

        $this->validate($rules);

        $hasMultiTeamErrors = false;
        foreach ($openQuestions as $question) {
            if ($question->type !== QuestionType::Team || $question->max_selections <= 1) {
                continue;
            }

            $picked = collect($this->answers[$question->id]['team_ids'] ?? [])
                ->filter(fn ($id) => $id !== '' && $id !== null);

            if ($picked->isNotEmpty() && $picked->count() < $question->max_selections) {
                $this->addError("answers.{$question->id}.team_ids", __('Fill all :count slots before saving.', ['count' => $question->max_selections]));
                $hasMultiTeamErrors = true;
            } elseif ($picked->count() !== $picked->unique()->count()) {
                $this->addError("answers.{$question->id}.team_ids", __('Pick a different team in each slot.'));
                $hasMultiTeamErrors = true;
            }
        }

        if ($hasMultiTeamErrors) {
            return;
        }

        $userId = Auth::id();

        foreach ($openQuestions as $question) {
            $answer = $this->answers[$question->id] ?? [];

            Answer::where('user_id', $userId)->where('question_id', $question->id)->whereNull('points')->delete();

            foreach ($this->rowsFor($question, $answer) as $row) {
                Answer::create([
                    'user_id' => $userId,
                    'question_id' => $question->id,
                    ...$row,
                ]);
            }
        }

        $championQuestion = $openQuestions->firstWhere('key', 'champion');
        if ($championQuestion) {
            $teamId = $this->answers[$championQuestion->id]['team_id'] ?? null;
            Auth::user()->update(['champion_id' => $teamId !== '' && $teamId !== null ? (int) $teamId : null]);
        }

        $this->dispatch('answer-saved');

        Flux::toast(variant: 'success', text: __('Answers saved.'));
    }

    /**
     * Build the answer rows to persist for a question (one row per selected team for
     * multi-team questions, a single row otherwise).
     *
     * @param  array<string, mixed>  $answer
     * @return array<int, array<string, int>>
     */
    protected function rowsFor(Question $question, array $answer): array
    {
        if ($question->type === QuestionType::Numeric) {
            $value = $answer['numeric_answer'] ?? null;

            return $value !== null && $value !== '' ? [['numeric_answer' => (int) $value]] : [];
        }

        if ($question->type === QuestionType::Stage) {
            return ! empty($answer['stage_id']) ? [['stage_id' => (int) $answer['stage_id']]] : [];
        }

        if ($question->type === QuestionType::Player) {
            return ! empty($answer['player_id']) ? [['player_id' => (int) $answer['player_id']]] : [];
        }

        if ($question->type === QuestionType::Team && $question->max_selections > 1) {
            return collect($answer['team_ids'] ?? [])
                ->filter(fn ($id) => $id !== '' && $id !== null)
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->map(fn (int $id) => ['team_id' => $id])
                ->values()
                ->all();
        }

        return ! empty($answer['team_id']) ? [['team_id' => (int) $answer['team_id']]] : [];
    }
}
