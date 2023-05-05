<?php

namespace App\Core\Quiz\Enums;

enum DifficultyLevel: string
{
    case Easy = 'easy';
    case Normal = 'normal';
    case Hard = 'hard';
    case Challenging = 'challenging';
}
