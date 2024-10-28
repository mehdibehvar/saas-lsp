<?php

namespace App\Core\Quiz\Services;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Repositories\AnswerRepository;

class AnswerService
{
    public function __construct(private AnswerRepository $repository)
    {
    }

    public function correction(Answer $answer, int $point, ?string $correctedAnswer = null): void
    {
        $earnPercent = PercentageCalculation::part($point)->whole($answer->question->max_point)->calculate();

        if ($earnPercent >= Answer::MIN_PERCENT_CORRECT) {
            $status = AnswerStatus::Correct;
        } elseif ($earnPercent >= Answer::MIN_PERCENT_SEMI_CORRECT) {
            $status = AnswerStatus::SemiCorrect;
        } else {
            $status = AnswerStatus::Incorrect;
        }

        $this->repository->update([
            'status' => $status,
            'point' => $point,
            'corrected_answer' => $correctedAnswer
        ], $answer->id);
    }
}