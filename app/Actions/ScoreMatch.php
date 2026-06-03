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

        $actualOutcome = $this->outcome($fixture->home_score, $fixture->away_score);

        foreach ($fixture->predictions as $prediction) {
            if ($prediction->home_score === null || $prediction->away_score === null) {
                continue;
            }

            if (
                $prediction->home_score === $fixture->home_score &&
                $prediction->away_score === $fixture->away_score
            ) {
                $points = 3;
            } elseif ($this->outcome($prediction->home_score, $prediction->away_score) === $actualOutcome) {
                $points = 1;
            } else {
                $points = 0;
            }

            $prediction->update(['points' => $points]);
        }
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
