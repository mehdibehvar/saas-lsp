<?php

namespace App\Core\Quiz\Events;

use App\Core\Quiz\Entities\Answer;
use App\Core\User\Entities\User;

class AnswerCorrected
{
    public function __construct(public User $user, public Answer $answer)
    {
    }
}
