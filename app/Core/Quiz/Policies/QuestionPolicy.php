<?php

namespace App\Core\Quiz\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;

// TODO: develop QuestionPolicy.
class QuestionPolicy
{
    // AccessResponse::deny('message', 'routeName');
    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function toggleStatus(User $user, Question $question): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Question $question): AccessResponse
    {
        return AccessResponse::allow();
    }
}
