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
        $tournamentStart = Fixture::orderBy('kickoff_at')->value('kickoff_at');

        $questions = [
            // Team
            ['key' => 'champion', 'name' => 'Champion', 'type' => QuestionType::Team, 'question' => 'Which team will win the World Cup?', 'points' => 30],
            ['key' => 'top_scoring_team', 'name' => 'Top Scoring Team', 'type' => QuestionType::Team, 'question' => 'Which team will score the most goals in the tournament?', 'points' => 8],

            // Numeric
            ['key' => 'total_goals', 'name' => 'Total Goals', 'type' => QuestionType::Numeric, 'question' => 'How many goals will be scored in total?', 'points' => 8],
            ['key' => 'red_cards', 'name' => 'Red Cards', 'type' => QuestionType::Numeric, 'question' => 'How many red cards will be shown?', 'points' => 5],
            ['key' => 'penalty_shootouts', 'name' => 'Penalty Shootouts', 'type' => QuestionType::Numeric, 'question' => 'How many penalty shootouts will there be in the knockout rounds?', 'points' => 6],
        ];

        foreach ($questions as $data) {
            Question::create([...$data, 'lock_at' => $tournamentStart]);
        }
    }
}
