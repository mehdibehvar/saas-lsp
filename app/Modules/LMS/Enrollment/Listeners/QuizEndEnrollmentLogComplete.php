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

namespace App\Modules\LMS\Enrollment\Listeners;

use App\Core\Quiz\Events\AnswersheetCorrected;
use App\Modules\LMS\Enrollment\DTOs\EnrollmentLogDTO;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Services\EnrollmentLogService;
use App\Modules\LMS\Product\Entities\ProductItem;

class QuizEndEnrollmentLogComplete
{
    public function __construct(
        private EnrollmentLogService $enrollmentLogService
    ) {
    }

    public function handle(AnswersheetCorrected $event): void
    {
        $quiz = $event->answersheet->quiz;
        if (
            $quiz->entity_type !== (new ProductItem())->getMorphClass() ||
            !$event->answersheet->ends_at
        ) {
            return;
        }

        $user = $event->answersheet->user;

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
