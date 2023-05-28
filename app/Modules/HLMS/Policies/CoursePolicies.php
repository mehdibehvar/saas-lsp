<?php

namespace App\Modules\HLMS\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\UserSection;
use Illuminate\Support\Facades\Gate;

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

        return AccessResponse::deny('شما به این دوره دسترسی ندارید.');
    }

    public function completed(User $user, Course $course)
    {
        $response = Gate::inspect('show', $course);
        if (!$response->allowed()) {
            return AccessResponse::deny($response->message(), $response->getRouteName());
        }

        $logs = UserSection::query()
            ->where('user_id', '=', UserService::userId())
            ->where('course_id', '=', $course->id)
            ->get();

        return $course->isCompleted($logs) ? AccessResponse::allow() : AccessResponse::deny('شما هنوز این دوره را به اتمام نرسانده اید.');
    }
}
