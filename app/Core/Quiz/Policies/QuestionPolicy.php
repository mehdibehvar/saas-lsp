<?php

namespace App\Core\Quiz\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;

class QuestionPolicy extends Policy
{
    public function viewAny(User $user)
    {
        if ($this->hasAccessByRole($user, RoleLevel::Reader)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny(self::forbiddenMessage);
    }

    public function create(User $user, Quiz $quiz)
    {
        if (
            $quiz->entity_type === 'lms_product_items' &&
            $quiz->entity?->product &&
            $this->hasAccessByFaculty($user, $quiz->entity->product)
        ) {
            return AccessResponse::allow();
        }

        if ($this->hasAccessByRole($user, RoleLevel::Editor)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny(self::forbiddenMessage);
    }

    public function update(User $user, Quiz $quiz)
    {
        if (
            $quiz->entity_type === 'lms_product_items' &&
            $quiz->entity?->product &&
            $this->hasAccessByFaculty($user, $quiz->entity->product)
        ) {
            return AccessResponse::allow();
        }

        if ($this->hasAccessByRole($user, RoleLevel::Editor)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny(self::forbiddenMessage);
    }

    public function delete(User $user, Question $question)
    {
        if (
            $question->quiz->entity_type === 'lms_product_items' &&
            $question->quiz->entity?->product &&
            $this->hasAccessByFaculty($user, $question->quiz->entity->product)
        ) {
            return AccessResponse::allow();
        }

        if ($this->hasAccessByRole($user, RoleLevel::Editor)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny(self::forbiddenMessage);
    }
}
