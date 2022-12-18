<?php

namespace App\Core\Persona\Policies;

use App\Services\ResponseFactory\AccessResponse;
use Core\Persona\Entities\UserQuestion;
use Core\User\Entities\User;

// TODO: develop UserQuestionPolicies.
// TODO: remove question mark before User. (?User $user => User $user)
class UserQuestionPolicies
{
    // AccessResponse::deny('message', 'routeName');
    public function viewAny(?User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function create(?User $user): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function view(?User $user, UserQuestion $userQuestion): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function update(?User $user, UserQuestion $userQuestion): AccessResponse
    {
        return AccessResponse::allow();
    }

    public function delete(?User $user, UserQuestion $userQuestion): AccessResponse
    {
        return AccessResponse::allow();
    }
}
