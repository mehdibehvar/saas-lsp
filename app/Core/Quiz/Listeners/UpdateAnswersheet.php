<?php

namespace App\Core\Quiz\Listeners;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\User\Entities\User;

class UpdateAnswersheet
{
    public function handle($event)
    {
        /* @var Answer $answer */
        $answer = $event->answer;
        /* @var User $corrector */
        $corrector = $event->user;

        $answersheet = $answer->answersheet;
        $answersheet->loadSum('answers', 'point');
        if (!$answersheet->corrected_by) {
            $answersheet->corrected_by = $corrector->getKey();
        }
        if (!$answersheet->corrected_at) {
            $answersheet->corrected_at = now();
        }
        $answersheet->setStatusAfterCorrection();
        $answersheet->point = $answersheet->answers_sum_point ?? 0;
        $answersheet->save();
    }
}
