<?php

namespace App\Enums;

enum StageCode: string
{
    case Group = 'group';
    case RoundOf32 = 'round_of_32';
    case RoundOf16 = 'round_of_16';
    case QuarterFinals = 'quarter_finals';
    case SemiFinals = 'semi_finals';
    case BronzeFinal = 'bronze_final';
    case Final = 'final';

    public function label(): string
    {
        return match ($this) {
            self::Group => 'Group Stage',
            self::RoundOf32 => 'Round of 32',
            self::RoundOf16 => 'Round of 16',
            self::QuarterFinals => 'Quarter-finals',
            self::SemiFinals => 'Semi-finals',
            self::BronzeFinal => 'Bronze Final',
            self::Final => 'Final',
        };
    }
}
