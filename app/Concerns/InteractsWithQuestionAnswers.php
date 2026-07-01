<?php

namespace App\Concerns;

use App\Enums\StageCode;
use App\Models\Player;
use App\Models\Question;
use App\Models\Stage;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;

trait InteractsWithQuestionAnswers
{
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

    /**
     * Build the per-question answer arrays for a user, keyed by question id.
     *
     * @param  Collection<int, Question>  $questions
     * @return array<int, array<string, mixed>>
     */
    protected function buildAnswers(User $user, Collection $questions): array
    {
        $answers = [];

        foreach ($questions as $question) {
            $answers[$question->id] = [
                'team_id' => '',
                'player_id' => '',
                'numeric_answer' => null,
                'stage_id' => '',
                'team_ids' => array_fill(0, max($question->max_selections, 1), ''),
                'correct_team_ids' => [],
                'points' => null,
            ];
        }

        $grouped = $user->answers->groupBy('question_id');

        foreach ($questions as $question) {
            $rows = $grouped->get($question->id);

            if (! $rows) {
                continue;
            }

            if ($question->max_selections > 1) {
                $teamIds = array_fill(0, $question->max_selections, '');
                foreach (array_slice($rows->pluck('team_id')->filter()->values()->all(), 0, $question->max_selections) as $i => $id) {
                    $teamIds[$i] = $id;
                }
                $answers[$question->id]['team_ids'] = $teamIds;
                $answers[$question->id]['correct_team_ids'] = $rows->where('points', '>', 0)->pluck('team_id')->all();
                $gradedRows = $rows->whereNotNull('points');
                $answers[$question->id]['points'] = $gradedRows->isNotEmpty() ? $gradedRows->sum('points') : null;
            } else {
                $row = $rows->first();
                $answers[$question->id]['team_id'] = $row->team_id ?? '';
                $answers[$question->id]['player_id'] = $row->player_id ?? '';
                $answers[$question->id]['numeric_answer'] = $row->numeric_answer;
                $answers[$question->id]['stage_id'] = $row->stage_id ?? '';
                $answers[$question->id]['points'] = $row->points;
            }
        }

        return $answers;
    }
}
