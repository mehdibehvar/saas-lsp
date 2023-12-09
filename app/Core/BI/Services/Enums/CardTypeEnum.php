<?php

namespace App\Core\BI\Services\Enums;

enum CardTypeEnum: string
{
    case Text = 'text';
    case Rate = 'rate';
    case Percent = 'percent';
    case Score = 'score';
}