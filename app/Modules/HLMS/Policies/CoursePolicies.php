<?php

namespace App\Modules\HLMS\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course;

// TODO: develop CoursePolicies.
class CoursePolicies
{
    // AccessResponse::deny('message', 'routeName');
    public function viewAny(User $user)
    {
        return AccessResponse::allow();
    }

    public function view(User $user, Course $course)
    {
        return AccessResponse::allow();
    }

    public function create(User $user)
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Course $course)
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Course $course)
    {
        return AccessResponse::allow();
    }

    public function show(User $user, Course $course)
    {
        if (
            $course->isUserSubscribe($user->id) ||
            $user->hasRole(['hlms_manager', 'hlms_supervisor', 'hlms_editor', 'hlms_author', 'hlms_reader'])
        ) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny('شما به این دوره دسترسی ندارید');
    }
}
