<?php

namespace App\Actions;

use App\Models\Fixture;

class ScoreMatch
{
    public function execute(Fixture $fixture): void
    {
        if ($fixture->home_score === null || $fixture->away_score === null) {
            return;
        }

        $fixture->loadMissing('stage');

        $actualOutcome = $this->outcome($fixture->home_score, $fixture->away_score);
        $isGroupStage = $fixture->stage->code->isGroupStage();

        foreach ($fixture->predictions as $prediction) {
            if ($prediction->home_score === null || $prediction->away_score === null) {
                continue;
            }

            $points = $this->calculate(
                $prediction->home_score,
                $prediction->away_score,
                $fixture->home_score,
                $fixture->away_score,
                $actualOutcome,
                $isGroupStage,
            );

            $prediction->update(['points' => $points]);
        }
    }

    private function calculate(
        int $predictedHome,
        int $predictedAway,
        int $actualHome,
        int $actualAway,
        string $actualOutcome,
        bool $isGroupStage,
    ): int {
        $perfect = $predictedHome === $actualHome && $predictedAway === $actualAway;
        $outcomeCorrect = $this->outcome($predictedHome, $predictedAway) === $actualOutcome;
        $oneScoreMatches = $predictedHome === $actualHome || $predictedAway === $actualAway;

        $points = match (true) {
            $perfect => 10,
            $outcomeCorrect && $actualOutcome === 'draw' => 7,
            $outcomeCorrect && $oneScoreMatches => 7,
            $outcomeCorrect => 5,
            $oneScoreMatches => 2,
            default => 0,
        };

        return $isGroupStage ? $points : $points * 2;
    }

    /** @return 'home'|'draw'|'away' */
    private function outcome(int $home, int $away): string
    {
        return match (true) {
            $home > $away => 'home',
            $home < $away => 'away',
            default => 'draw',
        };
    }
}
