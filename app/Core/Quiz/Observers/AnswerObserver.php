<?php

namespace App\Core\Quiz\Observers;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\AnswerLog;

class AnswerObserver
{
    public function saved(Answer $answer)
    {
        AnswerLog::log($answer);
    }

    public function created(Answer $answer)
    {
        AnswerLog::log($answer);
    }

    public function updated(Answer $answer)
    {
        AnswerLog::log($answer);
    }
}
