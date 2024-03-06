<?php

namespace App\Core\Quiz\Services;

use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Enums\AnswersheetStatus;
use App\Core\Quiz\Enums\AnswerStatus;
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
            return $this->answersheetRepository->create($data);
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
        $answersheet = $answersheet->load(['answers.question', 'quiz']);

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
    }

    private function getStatus(Answersheet $answersheet): AnswersheetStatus
    {
        $answers = $answersheet->answers;
        $quiz = $answersheet->quiz;

        if ($answers->where('status', AnswerStatus::Pending)->first()) {
            return AnswersheetStatus::AwaitingCorrection;
        }

        $passingPercent = $quiz->passing_percent;
        $sumEarnPercent = 0;

        foreach ($answers as $answer) {
            $sumEarnPercent += $this->getEarnPercent($answer);
        }
        $earnPercent = $sumEarnPercent / $answers->count();

        if ($earnPercent >= $passingPercent) {
            return AnswersheetStatus::Passed;
        }

        return AnswersheetStatus::Failed;
    }

    private function getEarnPercent(Answer $answer): int|float
    {
        // If point zero or null
        if (! $answer->point) {
            return 0;
        }

        return ($answer->point * 100) / $answer->question->max_point;
    }
}