<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Quiz\Services;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Enums\QuizType;
use App\Core\Quiz\Events\AnswersheetCorrected;
use App\Core\Quiz\Events\QuizEnded;
use App\Core\Quiz\Exceptions\QuizExceptions;
use App\Core\Quiz\Repositories\AnswersheetRepository;
use App\Core\User\Entities\User;
use Carbon\Carbon;

class AnswersheetService
{
    public function __construct(
        private AnswersheetRepository $answersheetRepository
    ) {
    }

    public function startAnswersheet(User $user, int $quizId): Answersheet
    {
        $answersheet = $this->answersheetRepository
            ->where('quiz_id', $quizId)
            ->where('user_id', $user->id)
            ->first()
        ;

        if ($answersheet && AnswersheetStatus::Inprogress !== $answersheet->status) {
            throw QuizExceptions::answersheetNotInProgress();
        }

        if (!$answersheet) {
            $answersheet = Answersheet::create([
                'quiz_id'   => $quizId,
                'user_id'   => $user->id,
                'status'    => AnswersheetStatus::Inprogress,
                'starts_at' => now(),
            ]);
        }

        return $answersheet;
    }

    public function endAnswersheet(Answersheet $answersheet): Answersheet
    {
        if ($answersheet->ends_at) {
            return $answersheet;
        }
        $quiz = $answersheet->quiz;

        $endsAt = now();
        if ($quiz->max_duration
            && Carbon::parse($answersheet->starts_at)->addSeconds($quiz->max_duration)->isPast()
        ) {
            $endsAt = Carbon::parse($answersheet->starts_at)->addSeconds($quiz->max_duration);
        }

        $answersheet = $this->answersheetRepository->update([
            'ends_at' => $endsAt,
            'status'  => AnswersheetStatus::AwaitingCorrection,
        ], $answersheet->id);

        if ($answersheet->ends_at) {
            event(new QuizEnded($answersheet, $answersheet->user));
        }

        return $answersheet;
    }

    public function correction(Answersheet $answersheet, ?User $corrector = null, ?string $note = null): void
    {
        if (in_array($answersheet->status, [AnswersheetStatus::Passed, AnswersheetStatus::Failed])) {
            return;
        }
        $sumPoint = $answersheet->answers->sum('point');
        $status   = $this->getStatus($answersheet);

        $data = [
            'status' => $status,
            'point'  => $sumPoint,
        ];

        if (!$answersheet->corrected_by && $corrector) {
            $data['corrected_by'] = $corrector->getKey();
        }
        if (!$answersheet->corrected_at
            && \in_array($status, [AnswersheetStatus::Passed, AnswersheetStatus::Failed], true)
        ) {
            $data['corrected_at'] = now();
        }
        if ($note) {
            $data['note'] = $note;
        }

        $answersheet = $this->answersheetRepository->update($data, $answersheet->id);

        if ($answersheet->corrected_at) {
            event(new AnswersheetCorrected($answersheet, $answersheet->user));
        }
    }

    private function getStatus(Answersheet $answersheet): AnswersheetStatus
    {
        $answers   = $answersheet->answers;
        $quiz      = $answersheet->quiz;
        $questions = $quiz->questions;

        if ($answers->where('status', AnswerStatus::Pending)->first()) {
            return AnswersheetStatus::AwaitingCorrection;
        }

        if (QuizType::MultiChoice === $quiz->type && !$answersheet->ends_at) {
            return AnswersheetStatus::Inprogress;
        }

        $passingPercent = $quiz->passing_percent;
        $sumEarnPoint   = $answers->sum('point');

        $earnPercent = (int) PercentageCalculation::part($sumEarnPoint)
            ->whole($questions->sum('max_point'))
            ->calculate()
        ;

        if ($earnPercent >= $passingPercent) {
            return AnswersheetStatus::Passed;
        }

        return AnswersheetStatus::Failed;
    }
}
