<?php

namespace App\Modules\Dashboard\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\HLMS\Entities\Course;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\Component;

class HlmsUserCourses extends Component
{
    public function render()
    {
        /* @var User $user */
        $user = UserService::user();
        $courses = Course::query()
            ->whereHas('subscriptions', function (Builder $query) use ($user) {
                $query->where('user_id', '=', $user->id);
            })
            ->with(['logs' => function($query) use ($user) {
                $query->where('user_id', '=', $user->id);
            }])
            ->select(['id', 'name_en', 'name_fa', 'slug'])
            ->get();

        return WebResponse::view(
            'modules.dashboard.widgets.hlms-user-courses',
            compact('courses', 'user')
        );
    }
}
