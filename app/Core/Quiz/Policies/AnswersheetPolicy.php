<?php

namespace App\Core\Quiz\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Answersheet;
use App\Core\User\Entities\User;

// TODO: develop AnswerPolicy.
class AnswersheetPolicy
{
    public function viewAny(User $user)
    {
        return AccessResponse::allow();
    }

    public function view(User $user)
    {
        return AccessResponse::allow();
    }

    public function update(User $user)
    {
        return AccessResponse::allow();
    }
}
