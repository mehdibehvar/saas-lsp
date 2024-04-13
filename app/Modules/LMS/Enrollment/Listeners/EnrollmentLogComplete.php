<?php

namespace App\Modules\LMS\Enrollment\Listeners;

use App\Core\Quiz\Events\AnswersheetUpdated;
use App\Core\Quiz\Events\AnswerStored;
use App\Core\Quiz\Repositories\AnswerRepository;
use App\Core\Quiz\Repositories\QuestionRepository;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use Carbon\Carbon;

class EnrollmentLogComplete
{
    public function __construct(private EnrollmentLogService $enrollmentLogService)
    {
    }

    public function handle(AnswersheetUpdated $event)
    {
        $quiz = $event->answersheet->quiz;
        $user = $event->answersheet->user;

        if ($quiz->entity_type !== 'lms_product_items') {
            return;
        }

        $questionCount = resolve(QuestionRepository::class)
            ->where('quiz_id', $quiz->id)
            ->count();

        $userAnsweredQuestionCount = resolve(AnswerRepository::class)
            ->where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->count();

        if (
            $questionCount === $userAnsweredQuestionCount ||
            ($quiz->max_duration && Carbon::parse($event->answersheet->starts_at)->addSeconds($quiz->max_duration)->isPast())
        ) {
            $enrollmentLogDto = new EnrollmentLogDTO(
                $quiz->entity->product,
                $quiz->entity,
                $user,
                request()->ip(),
                EnrollmentLogType::Completed,
            );
            $this->enrollmentLogService->log($enrollmentLogDto);
        }
    }
}
