<?php

namespace App\Core\Quiz\Services;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
use App\Core\Quiz\Enums\QuizType;
use App\Core\Quiz\Events\AnswersheetUpdated;
use App\Core\Quiz\Jobs\AnswersheetCreatedJob;
use App\Core\Quiz\Repositories\AnswersheetRepository;
use App\Core\User\Entities\User;
use Carbon\Carbon;

class AnswersheetService
{
    public function __construct(private AnswersheetRepository $answersheetRepository)
    {
    }

    public function updateOrCreate(User $user, int $quizId, Carbon|null $startsAt = null, Carbon|null $endsAt = null): Answersheet
    {
        $answersheet = $this->answersheetRepository
            ->where('quiz_id', $quizId)
            ->where('user_id', $user->id)
            ->first();

        $data = [
            'quiz_id' => $quizId,
            'user_id' => $user->id,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'status' => AnswersheetStatus::Inprogress,
        ];

        if (! $answersheet) {
            $answersheet = $this->answersheetRepository->create($data);

            if ($answersheet->quiz->max_duration && ! $answersheet->ends_at) {
                AnswersheetCreatedJob::dispatch($answersheet)->delay(Carbon::parse($startsAt)->addSeconds($answersheet->quiz->max_duration));
            }

            return $answersheet;
        }

        if ($startsAt && ! $answersheet->starts_at) {
            $answersheet->update(['starts_at' => $startsAt,]);
        }

        if ($endsAt) {
            $answersheet->update(['ends_at' => $endsAt,]);
        }

        return $answersheet;
    }

    public function update(Answersheet $answersheet, ?User $corrector = null, ?int $point = null, ?string $note = null)
    {
        $answersheet = $answersheet->load(['answers', 'quiz.questions']);

        $status = $this->getStatus($answersheet);
        $answersSumPoint = $answersheet->answers->sum('point');

        $data = [
            'status' => $status,
            'point' => $point ?? $answersSumPoint,
        ];

        if (! $answersheet->corrected_by && $corrector) {
            $data['corrected_by'] = $corrector->getKey();
        }
        if (! $answersheet->corrected_at && in_array($status, [AnswersheetStatus::Passed, AnswersheetStatus::Failed])) {
            $data['corrected_at'] = now();
        }
        if ($note) {
            $data['note'] = $note;
        }

        $this->answersheetRepository->newQuery()->update($data, $answersheet->id);

        event(new AnswersheetUpdated($answersheet));
    }

    private function getStatus(Answersheet $answersheet): AnswersheetStatus
    {
        $answers = $answersheet->answers;
        $quiz = $answersheet->quiz;
        $questions = $quiz->questions;

        if (
            $quiz->type === QuizType::MultiChoice &&
            $answers->count() < $questions->count() &&
            ($quiz->max_duration && ! Carbon::parse($answersheet->starts_at)->addSeconds($quiz->max_duration)->isPast())
        ) {
            return AnswersheetStatus::Inprogress;
        }

        if ($answers->where('status', AnswerStatus::Pending)->first()) {
            return AnswersheetStatus::AwaitingCorrection;
        }

        $passingPercent = $quiz->passing_percent;
        $sumEarnPoint = 0;

        foreach ($questions as $question) {
            if ($answer = $answers->where('question_id', $question->id)->first()) {
                $sumEarnPoint += $answer->point;
            }
        }

        $earnPercent = (int) PercentageCalculation::part($sumEarnPoint)->whole($questions->sum('max_point'))->calculate();

        if ($earnPercent >= $passingPercent) {
            return AnswersheetStatus::Passed;
        }

        return AnswersheetStatus::Failed;
    }
}