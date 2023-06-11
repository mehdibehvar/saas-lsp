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
        $answersheet->status = $this->getStatus($answersheet);
        $answersheet->point = $answersheet->answers_sum_point ?? 0;
        $answersheet->save();
    }

    private function getStatus(Answersheet $answersheet)
    {
        // If there is an answer that has not yet been corrected
        if ($answersheet->answers()->where('status', '=', AnswerStatus::Pending->value)->exists()) {
            return AnswersheetStatus::AwaitingCorrection;
        }

        // If there is an answer whose status is incorrect
        if ($answersheet->answers()->where('status', '=', AnswerStatus::Incorrect->value)->exists()) {
            return AnswersheetStatus::Failed;
        }

        return AnswersheetStatus::Passed;
    }
}
