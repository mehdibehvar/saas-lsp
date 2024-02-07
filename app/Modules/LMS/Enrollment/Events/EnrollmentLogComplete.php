<?php

namespace App\Modules\LMS\Enrollment\Events;

use App\Core\Quiz\Events\AnswerStored;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;

class EnrollmentLogComplete
{
    public function __construct(private EnrollmentLogService $enrollmentLogService)
    {
    }

    public function handle(AnswerStored $event)
    {
        $quiz = $event->answer->quiz;

        if ($quiz->entity_type !== 'lms_product_items') {
            return;
        }

        $questionCount = $quiz
            ->questions()
            ->count();

        $userAnsweredQuestionCount = $quiz
            ->answers()
            ->where('user_id', $event->user->id)
            ->count();

        if ($questionCount === $userAnsweredQuestionCount) {
            $enrollmentLogDto = new EnrollmentLogDTO(
                $quiz->entity->product,
                $quiz->entity,
                $event->user,
                request()->ip(),
                EnrollmentLogType::Completed,
            );
            $this->enrollmentLogService->log($enrollmentLogDto);
        }
    }
}
