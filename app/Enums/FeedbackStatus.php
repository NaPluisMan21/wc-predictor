<?php

namespace App\Enums;

enum FeedbackStatus: string
{
    case Open = 'open';
    case Handled = 'handled';
}
