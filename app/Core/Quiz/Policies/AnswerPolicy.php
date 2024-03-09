<?php

namespace App\Core\Quiz\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\User\Entities\User;

class AnswerPolicy extends Policy
{
    public function viewAny(User $user)
    {
        if ($this->hasAccessByRole($user, RoleLevel::Reader)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny(self::forbiddenMessage);
    }

    public function correction(User $user, Answer $answer)
    {
        if (
            $answer->quiz->entity_type === 'lms_product_items' &&
            $answer->quiz?->entity?->product &&
            $this->hasAccessByFaculty($user, $answer->quiz->entity->product)
        ) {
            return AccessResponse::allow();
        }

        if ($this->hasAccessByRole($user, RoleLevel::Editor)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny(self::forbiddenMessage);
    }

    public function delete(User $user, Answer $answer)
    {
        return AccessResponse::allow();
    }
}
