<?php

namespace App\Core\EntityCustomType\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Lesson;

// TODO: develop LessonPolicy.
class LessonPolicy
{
    // AccessResponse::deny('message', 'routeName');
    public function viewAny(User $user)
    {
        return AccessResponse::allow();
    }

    public function create(User $user)
    {
        return AccessResponse::allow();
    }

    public function update(User $user, Lesson $lesson)
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Lesson $lesson)
    {
        return AccessResponse::allow();
    }
}
