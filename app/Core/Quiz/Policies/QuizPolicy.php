<?php

namespace App\Core\Quiz\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;

// TODO: develop QuizPolicy.
class QuizPolicy
{
    public function viewAny(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }
    // AccessResponse::deny('message', 'routeName');
    public function manage(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Quiz $quiz): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function participate(User $user, Quiz $quiz): AccessResponse
    {
        if ($quiz->entity_type == 'hlms_sections' && $quiz->isUserParticipated($user->getKey())) {
            return AccessResponse::deny('شما قبلا پاسخ خود را ارسال کرده اید.');
        }

        return AccessResponse::allow();
    }
}
