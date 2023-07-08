<?php

namespace App\Modules\HLMS\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Lesson;
use App\Modules\HLMS\Entities\Module;
use App\Modules\HLMS\Entities\Section;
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

    public function show(User $user, Course $course, Lesson $lesson)
    {
        if (! $course->isUserSubscribe($user->id) && ! $user->hasRole(['hlms_manager', 'hlms_supervisor', 'hlms_editor', 'hlms_author', 'hlms_reader'])) {
            return AccessResponse::deny('شما به این دوره دسترسی ندارید.');
        }
        if (!$lesson->module->is_active || !$lesson->is_published || !$lesson->is_active) {
            return AccessResponse::deny('این درس هنوز منتشر نشده است.');
        }

        if ($course->is_sequential) {
            $course->loadActiveRelations();
            $logs = $course->logs;
            $currentModule = $lesson->module;
            /* @var ?Lesson $previousLesson */
            $previousLesson = $currentModule->previousLesson($lesson);
            if (!$previousLesson) {
                $previousModule = $course->previousModule($lesson->module);
                if ($previousModule && !$previousModule->isCompleted($logs)) {
                    return AccessResponse::deny('شما هنوز درس قبلی را تکمیل نکرده اید.');
                }
            }
            if ($previousLesson && !$previousLesson->isCompleted($logs)) {
                return AccessResponse::deny('شما هنوز درس قبلی را تکمیل نکرده اید.');
            }
        }

        return AccessResponse::allow();
    }

    public function completed(User $user, Section $section, Course $course)
    {
        $response = Gate::inspect('show', [Course::class, $course, $section->lesson]);
        if (! $response->allowed()) {
            return AccessResponse::deny($response->message(), $response->getRouteName());
        }

        $course->loadUserLogs(UserService::userId());
        $logs = $course->logs;

        return $course->isCompleted($logs) ?
            AccessResponse::allow() : AccessResponse::deny('شما هنوز این دوره را به اتمام نرسانده اید.');
    }

    public function bookmarks(User $user, Course $course)
    {
        if (! $course->isUserSubscribe($user->id) && ! $user->hasRole(['hlms_manager', 'hlms_supervisor', 'hlms_editor', 'hlms_author', 'hlms_reader'])) {
            return AccessResponse::deny('شما به این دوره دسترسی ندارید.');
        }

        return AccessResponse::allow();
    }
}
