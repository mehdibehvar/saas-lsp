<?php

namespace App\Core\Quiz\Services;

use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Services\UserProductService;

class QuizAccessService
{
    public function access(Quiz $quiz, User $user): bool
    {
        if (! $quiz->productItem || ! $quiz->productItem->product) {
            return false;
        }
        $service = (new UserProductService());
        $enrollment = $service->getEnrollment($quiz->productItem->product, $user);
        if (! $enrollment) {
            $enrollment = $service->getEnrollment($quiz->productItem, $user);
        }

        return (bool) $enrollment;
    }
}