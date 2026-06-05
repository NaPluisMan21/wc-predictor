<?php

namespace App\Livewire;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Team;
use Flux\Flux;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app', ['title' => 'Questions'])]
class Questions extends Component
{
    public array $answers = [];

    public function mount(): void
    {
        foreach (Question::all() as $question) {
            $this->answers[$question->id] = [
                'team_id' => '',
                'numeric_answer' => null,
            ];
        }

        foreach (Auth::user()->answers as $answer) {
            $this->answers[$answer->question_id] = [
                'team_id' => $answer->team_id ?? '',
                'numeric_answer' => $answer->numeric_answer,
            ];
        }
    }

    #[Computed]
    public function questions(): Collection
    {
        return Question::orderBy('id')->get();
    }

    #[Computed]
    public function teams(): Collection
    {
        return Team::orderBy('name')->get();
    }

    public function save(): void
    {
        $openQuestions = Question::where('lock_at', '>', now())->get(['id', 'key']);
        $openQuestionIds = $openQuestions->pluck('id')->all();

        $this->validate(
            collect($openQuestionIds)->flatMap(fn ($id) => [
                "answers.{$id}.numeric_answer" => ['nullable', 'integer', 'min:0', 'max:9999'],
                "answers.{$id}.team_id" => ['nullable', 'integer', 'exists:teams,id'],
            ])->all()
        );

        $data = [];
        foreach ($this->answers as $questionId => $answer) {
            if (! in_array((int) $questionId, $openQuestionIds)) {
                continue;
            }

            $teamId = $answer['team_id'] !== '' && $answer['team_id'] !== null ? (int) $answer['team_id'] : null;
            $numericAnswer = $answer['numeric_answer'] !== null ? (int) $answer['numeric_answer'] : null;

            if ($teamId === null && $numericAnswer === null) {
                continue;
            }

            $data[] = [
                'user_id' => Auth::id(),
                'question_id' => (int) $questionId,
                'team_id' => $teamId,
                'numeric_answer' => $numericAnswer,
            ];
        }

        if (empty($data)) {
            return;
        }

        Answer::upsert($data, ['user_id', 'question_id'], ['team_id', 'numeric_answer']);

        $championId = $openQuestions->firstWhere('key', 'champion')?->id;
        foreach ($data as $row) {
            if ($row['question_id'] === $championId) {
                Auth::user()->update(['champion_id' => $row['team_id']]);
                break;
            }
        }

        $this->dispatch('answer-saved');

        Flux::toast(variant: 'success', text: __('Answers saved.'));
    }
}
