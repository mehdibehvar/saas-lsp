<?php

namespace App\Core\Quiz\Services;

use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Services\UserProductService;

class QuizAccessService
{
    public function access(Quiz $quiz, User $user): bool
    {
        return match ($quiz->entity_type) {
            (new ProductItem())->getMorphClass() => $this->userHasEnrollment($quiz, $user),
            default => false
        };
    }

    private function userHasEnrollment(Quiz $quiz, User $user): bool
    {
        if (! $quiz->entity || ! $quiz->entity->product) {
            return false;
        }
        $service = (new UserProductService());
        $enrollment = $service->getEnrollment($quiz->entity->product, $user);
        if (! $enrollment) {
            $enrollment = $service->getEnrollment($quiz->entity, $user);
        }

        return (bool) $enrollment;
    }
}