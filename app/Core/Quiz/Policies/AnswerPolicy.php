<?php

namespace App\Core\Quiz\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\User\Entities\User;

// TODO: develop AnswerPolicy.
class AnswerPolicy
{
    public function correction(User $user, Answer $answer)
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Answer $answer)
    {
        return AccessResponse::allow();
    }
}
