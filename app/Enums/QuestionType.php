<?php

namespace App\Enums;

enum QuestionType: string
{
    case Team = 'team';
    case Numeric = 'numeric';
    case Player = 'player';
}
