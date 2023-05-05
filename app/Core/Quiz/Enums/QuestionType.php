<?php

namespace App\Core\Quiz\Enums;

enum QuestionType: string
{
    case MultiChoice = 'multi_choice';
    case Descriptive = 'descriptive';
    case Likert = 'likert';
    case Repository = 'repository';
    case File = 'file';
}
