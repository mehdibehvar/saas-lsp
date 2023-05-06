<?php

namespace App\Core\Quiz\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;

// TODO: develop PersonaPolicies.
class QuizPolicy
{
    // AccessResponse::deny('message', 'routeName');
    public function manage(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Quiz $quiz): AccessResponse
    {
        return AccessResponse::allow();
    }
}
