<?php

namespace App\Modules\LMS\Enrollment\Listeners;

use App\Core\Quiz\Events\AnswerStored;
use App\Core\Quiz\Repositories\AnswerRepository;
use App\Core\Quiz\Repositories\QuestionRepository;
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

        $questionCount = resolve(QuestionRepository::class)
            ->where('quiz_id', $quiz->id)
            ->count();

        $userAnsweredQuestionCount = resolve(AnswerRepository::class)
            ->where('quiz_id', $quiz->id)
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
