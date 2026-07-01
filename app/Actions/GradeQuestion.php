<?php

namespace App\Actions;

use App\Enums\QuestionType;
use App\Models\Question;

class GradeQuestion
{
    /**
     * Award points to every user answer for the question based on the
     * question's stored correct answers. Wrong answers are graded 0 (not left
     * null) so the results view renders a points badge. Idempotent.
     */
    public function execute(Question $question): void
    {
        $question->loadMissing('correctAnswers', 'answers');

        $toInts = fn (string $column) => $question->correctAnswers->pluck($column)->filter()->map(fn ($id) => (int) $id)->all();

        $correctTeamIds = $toInts('team_id');
        $correctPlayerIds = $toInts('player_id');
        $correctStageIds = $toInts('stage_id');
        $correctNumeric = $question->correctAnswers->first()?->numeric_answer;

        foreach ($question->answers as $answer) {
            $isCorrect = match ($question->type) {
                QuestionType::Team => in_array((int) $answer->team_id, $correctTeamIds, true),
                QuestionType::Player => in_array((int) $answer->player_id, $correctPlayerIds, true),
                QuestionType::Stage => in_array((int) $answer->stage_id, $correctStageIds, true),
                QuestionType::Numeric => $correctNumeric !== null && $answer->numeric_answer === $correctNumeric,
            };

            $answer->update(['points' => $isCorrect ? $question->points : 0]);
        }
    }
}
