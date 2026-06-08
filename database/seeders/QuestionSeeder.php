<?php

namespace Database\Seeders;

use App\Enums\QuestionSection;
use App\Enums\QuestionType;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $tournament = [
            ['key' => 'champion', 'name' => 'Champion', 'type' => QuestionType::Team, 'question' => 'Which team will win the World Cup?', 'points' => 50, 'section' => QuestionSection::Tournament],
            ['key' => 'top_scorer', 'name' => 'Top Scorer', 'type' => QuestionType::Player, 'question' => 'Who will be the top scorer of the tournament?', 'points' => 25, 'section' => QuestionSection::Tournament],
            ['key' => 'most_goals_in_match', 'name' => 'Most Goals in a Match', 'type' => QuestionType::Numeric, 'question' => 'What is the most goals scored in a single match?', 'points' => 10, 'section' => QuestionSection::Tournament],
            ['key' => 'top_scorer_goals', 'name' => 'Goals by Top Scorer', 'type' => QuestionType::Numeric, 'question' => 'How many goals will the top scorer score?', 'points' => 10, 'section' => QuestionSection::Tournament],
            ['key' => 'top_group_stage_team', 'name' => 'Top Group-Stage Scorers', 'type' => QuestionType::Team, 'question' => 'Which country scores the most goals in the group stage?', 'points' => 10, 'section' => QuestionSection::Tournament],
        ];

        $netherlands = [
            ['key' => 'nl_top_scorer', 'name' => 'Netherlands Top Scorer', 'type' => QuestionType::Player, 'question' => 'Who will be the top scorer for the Netherlands?', 'points' => 10, 'section' => QuestionSection::Netherlands],
            ['key' => 'nl_first_scorer', 'name' => 'First Dutch Goalscorer', 'type' => QuestionType::Player, 'question' => 'Who will score the first goal for the Netherlands?', 'points' => 10, 'section' => QuestionSection::Netherlands],
            ['key' => 'nl_progress', 'name' => 'How Far Do the Dutch Go?', 'type' => QuestionType::Stage, 'question' => 'How far will the Netherlands get?', 'points' => 10, 'section' => QuestionSection::Netherlands],
            ['key' => 'nl_distinct_scorers', 'name' => 'Different Dutch Goalscorers', 'type' => QuestionType::Numeric, 'question' => 'How many different Dutch players will score?', 'points' => 10, 'section' => QuestionSection::Netherlands],
        ];

        $knockouts = [
            ['key' => 'penalty_shootouts', 'name' => 'Penalty Shootouts', 'type' => QuestionType::Numeric, 'question' => 'How many penalty shootouts will there be?', 'points' => 10, 'section' => QuestionSection::Knockouts],
            ['key' => 'semi_finalists', 'name' => 'Semi-finalists', 'type' => QuestionType::Team, 'question' => 'Which four teams will reach the semi-finals?', 'points' => 10, 'max_selections' => 4, 'section' => QuestionSection::Knockouts],
            ['key' => 'finalists', 'name' => 'Finalists', 'type' => QuestionType::Team, 'question' => 'Which two teams will reach the final?', 'points' => 20, 'max_selections' => 2, 'section' => QuestionSection::Knockouts],
        ];

        foreach ([...$tournament, ...$netherlands, ...$knockouts] as $data) {
            Question::create($data);
        }
    }
}
