<?php

namespace App\Livewire\Questions;

use App\Concerns\InteractsWithQuestionAnswers;
use App\Enums\QuestionSection;
use App\Models\Question;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Results extends Component
{
    use InteractsWithQuestionAnswers;

    public User $user;

    /**
     * Only locked questions may be shown — open answers must never be exposed.
     *
     * @return Collection<int, Question>
     */
    #[Computed]
    public function lockedQuestions(): Collection
    {
        return Question::orderBy('id', 'asc')
            ->get()
            ->reject(fn (Question $q) => $q->lock_at?->isFuture() ?? true)
            ->values();
    }

    /**
     * @return Collection<int, array{title: string, questions: Collection<int, Question>}>
     */
    #[Computed]
    public function sections(): Collection
    {
        $questions = $this->lockedQuestions;

        return collect(QuestionSection::cases())
            ->map(fn (QuestionSection $section) => [
                'title' => $section->name,
                'questions' => $questions->filter(fn (Question $q) => $q->section === $section)->values(),
            ])
            ->filter(fn (array $section) => $section['questions']->isNotEmpty())
            ->values();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    #[Computed]
    public function answers(): array
    {
        return $this->buildAnswers($this->user, $this->lockedQuestions);
    }

    public function render(): View
    {
        return view('livewire.questions.results');
    }
}
