<?php

namespace App\Enums;

enum StageCode: string
{
    case GroupR1 = 'group_r1';
    case GroupR2 = 'group_r2';
    case GroupR3 = 'group_r3';
    case RoundOf32 = 'round_of_32';
    case RoundOf16 = 'round_of_16';
    case QuarterFinals = 'quarter_finals';
    case SemiFinals = 'semi_finals';
    case BronzeFinal = 'bronze_final';
    case Final = 'final';

    public function label(): string
    {
        return match ($this) {
            self::GroupR1 => 'Group Stage - Round 1',
            self::GroupR2 => 'Group Stage - Round 2',
            self::GroupR3 => 'Group Stage - Round 3',
            self::RoundOf32 => 'Round of 32',
            self::RoundOf16 => 'Round of 16',
            self::QuarterFinals => 'Quarter-finals',
            self::SemiFinals => 'Semi-finals',
            self::BronzeFinal => 'Bronze Final',
            self::Final => 'Final',
        };
    }

    public function isGroupStage(): bool
    {
        return in_array($this, [self::GroupR1, self::GroupR2, self::GroupR3]);
    }
}
