<?php

namespace App\Core\Quiz\Observers;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\AnswerLog;
use App\Core\Quiz\Events\AnswerStored;
use App\Core\User\Facades\UserService;

class AnswerObserver
{
    public function saved(Answer $answer)
    {
        AnswerLog::log($answer);
        event(new AnswerStored(UserService::user(), $answer));
    }
}
