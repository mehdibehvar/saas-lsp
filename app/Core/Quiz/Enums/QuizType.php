<?php

namespace App\Core\Quiz\Enums;

enum QuizType: string
{
    case MultiChoice = 'multi_choice';
    case Descriptive = 'descriptive';
    case Hybrid = 'hybrid';
}
