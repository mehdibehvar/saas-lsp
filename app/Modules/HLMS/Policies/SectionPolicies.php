<?php

namespace App\Modules\HLMS\Policies;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\Quiz\Entities\Quiz;
use App\Core\User\Entities\User;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Section;
use Illuminate\Support\Facades\Gate;

// TODO: develop SectionPolicies.
class SectionPolicies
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

    public function update(User $user, Section $section)
    {
        return AccessResponse::allow();
    }

    public function delete(User $user, Section $section)
    {
        return AccessResponse::allow();
    }

    public function completed(User $user, Section $section, Course $course)
    {
        $response = Gate::inspect('show', [$course, $section->lesson]);
        if (!$response->allowed()) {
            return AccessResponse::deny($response->message(), $response->getRouteName());
        }

        $quiz = Quiz::query()->where('entity_type', '=', 'hlms_sections')
            ->where('entity_id', '=', $section->id)->first();
        if (!$quiz) {
            return AccessResponse::allow();
        }

        if ($quiz->answersheets()->where('user_id', '=', $user->id)->exists()) {
            return AccessResponse::allow();
        }

        return AccessResponse::deny('باید به تمام سوالات این بخش پاسخ دهید!');
    }
}
