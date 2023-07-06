<?php

namespace App\Modules\Dashboard\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\View\Component;

class HlmsUserCourses extends Component
{
    public function render()
    {
        return WebResponse::view('modules.dashboard.widgets.hlms-user-courses');
    }
}
