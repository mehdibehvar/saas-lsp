<?php

namespace App\Core\Persona\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Persona\Entities\UserQuestion;
use App\Core\User\Entities\User;

// TODO: develop UserQuestionPolicies.
class UserQuestionPolicy
{
    // AccessResponse::deny('message', 'routeName');
    public function viewAny(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function view(User $user, UserQuestion $userQuestion): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(User $user, UserQuestion $userQuestion): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, UserQuestion $userQuestion): AccessResponse
    {
        return AccessResponse::allow();
    }
}
