<?php

namespace Database\Seeders;

use App\Enums\QuestionType;
use App\Models\Fixture;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $beforeTournament = [
            ['key' => 'champion', 'name' => 'Champion', 'type' => QuestionType::Team, 'question' => 'Which team will win the World Cup?', 'points' => 50],
            ['key' => 'top_scorer', 'name' => 'Top Scorer', 'type' => QuestionType::Player, 'question' => 'Who will be the top scorer of the tournament?', 'points' => 25],
            ['key' => 'most_goals_in_match', 'name' => 'Most Goals in a Match', 'type' => QuestionType::Numeric, 'question' => 'What is the most goals scored in a single match?', 'points' => 10],
            ['key' => 'penalty_shootouts', 'name' => 'Penalty Shootouts', 'type' => QuestionType::Numeric, 'question' => 'How many penalty shootouts will there be?', 'points' => 10],
            ['key' => 'red_cards', 'name' => 'Red Cards', 'type' => QuestionType::Numeric, 'question' => 'How many red cards will be shown?', 'points' => 10],
            ['key' => 'own_goals', 'name' => 'Own Goals', 'type' => QuestionType::Numeric, 'question' => 'How many own goals will be scored?', 'points' => 10],
            ['key' => 'top_scorer_goals', 'name' => 'Goals by Top Scorer', 'type' => QuestionType::Numeric, 'question' => 'How many goals will the top scorer score?', 'points' => 10],
            ['key' => 'total_goals', 'name' => 'Total Goals', 'type' => QuestionType::Numeric, 'question' => 'How many goals will be scored in total?', 'points' => 10],
            ['key' => 'yellow_cards', 'name' => 'Yellow Cards', 'type' => QuestionType::Numeric, 'question' => 'How many yellow cards will be shown?', 'points' => 10],
            ['key' => 'top_group_stage_team', 'name' => 'Top Group-Stage Scorers', 'type' => QuestionType::Team, 'question' => 'Which country scores the most goals in the group stage?', 'points' => 10],
            ['key' => 'nl_top_scorer', 'name' => 'Netherlands Top Scorer', 'type' => QuestionType::Player, 'question' => 'Who will be the top scorer for the Netherlands?', 'points' => 10, 'is_netherlands_only' => true],
            ['key' => 'nl_first_scorer', 'name' => 'First Dutch Goalscorer', 'type' => QuestionType::Player, 'question' => 'Who will score the first goal for the Netherlands?', 'points' => 10, 'is_netherlands_only' => true],
            ['key' => 'nl_progress', 'name' => 'How Far Do the Dutch Go?', 'type' => QuestionType::Stage, 'question' => 'How far will the Netherlands get?', 'points' => 10, 'is_netherlands_only' => true],
            ['key' => 'nl_distinct_scorers', 'name' => 'Different Dutch Goalscorers', 'type' => QuestionType::Numeric, 'question' => 'How many different Dutch players will score (excluding own goals)?', 'points' => 10, 'is_netherlands_only' => true],
        ];

        $afterGroupStage = [
            ['key' => 'semi_finalists', 'name' => 'Semi-finalists', 'type' => QuestionType::Team, 'question' => 'Which 4 teams will reach the semi-finals?', 'points' => 10, 'max_selections' => 4],
            ['key' => 'finalists', 'name' => 'Finalists', 'type' => QuestionType::Team, 'question' => 'Which 2 teams will reach the final?', 'points' => 20, 'max_selections' => 2],
        ];

        $groupStageStart = Fixture::groupStageStartTime();
        $knockoutStart = Fixture::knockoutStartTime();

        foreach ($beforeTournament as $data) {
            Question::create([...$data, 'lock_at' => $groupStageStart]);
        }

        foreach ($afterGroupStage as $data) {
            Question::create([...$data, 'lock_at' => $knockoutStart]);
        }
    }
}
