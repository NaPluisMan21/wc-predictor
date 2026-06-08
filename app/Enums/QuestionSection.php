<?php

namespace App\Enums;

use App\Models\Fixture;
use Carbon\CarbonInterface;

enum QuestionSection: string
{
    case Tournament = 'tournament';
    case Netherlands = 'netherlands';
    case Knockouts = 'knockouts';

    public function lockAt(): ?CarbonInterface
    {
        return once(fn () => match ($this) {
            self::Tournament => Fixture::groupStageStartTime(),
            self::Netherlands => Fixture::netherlandsStartTime(),
            self::Knockouts => Fixture::knockoutStartTime(),
        });
    }
}
