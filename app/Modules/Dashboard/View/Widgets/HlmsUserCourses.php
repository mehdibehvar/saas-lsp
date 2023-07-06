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
    private static string $cacheResult = '';

    public function render()
    {
        if (self::$cacheResult != '') {
            return self::$cacheResult;
        }

        /* @var User $user */
        $user = UserService::user();
        $courses = $user->hlmsCourses();

        self::$cacheResult = WebResponse::view(
            'modules.dashboard.widgets.hlms-user-courses',
            compact('courses', 'user')
        );

        return self::$cacheResult;
    }
}
