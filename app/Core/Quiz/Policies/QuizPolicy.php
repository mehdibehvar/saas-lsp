<?php

namespace App\Core\Quiz\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;

class QuizPolicy extends Policy
{
    public function viewAny(User $user)
    {
        if ($this->hasAccessByRole($user, RoleLevel::Reader)) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny(self::forbiddenMessage);
    }

    public function manage(User $user)
    {
        if (
            $this->hasAccessByRole($user, RoleLevel::Editor) ||
            has_min_access(RoleLevel::Editor, 'lms', $user)
        ) {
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

    public function participate(User $user, Quiz $quiz)
    {
        if ($quiz->entity_type == 'hlms_sections' && $quiz->isUserParticipated($user->getKey())) {
            return AccessResponse::deny('شما قبلا پاسخ خود را ارسال کرده اید.');
        }

        return AccessResponse::allow();
    }
}
