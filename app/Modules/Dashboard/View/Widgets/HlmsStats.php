<?php

namespace App\Modules\Dashboard\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\View\Component;

class HlmsStats extends Component
{
    public function render()
    {
        /* @var User $user */
        $user = UserService::user();
        $courses = $user->hlmsCourses();
        $courses->load('modules');

        return WebResponse::view(
            'modules.dashboard.widgets.hlms-stats',
            compact('courses', 'user')
        );
    }
}
