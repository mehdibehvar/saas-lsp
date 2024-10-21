<?php

namespace App\Core\Quiz\Observers;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\AnswerLog;
use App\Core\Quiz\Services\QuestionService;

class AnswerObserver
{
    public function __construct(private QuestionService $questionService)
    {
    }

    public function saved(Answer $answer)
    {
        AnswerLog::log($answer);
        $this->questionService->checkFinishAnswering($answer);
    }
}
