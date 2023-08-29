<?php

namespace App\Modules\Dashboard\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use Illuminate\View\Component;

class LmsUserCourse extends Component
{
    public function render()
    {
        /* @var User $user */
        $user = UserService::user();
        $query = Enrollment::query()
            ->where('type', '=', EnrollmentType::Product->value)
            ->where('user_id', '=', $user->id)
            ->where('is_active', '=', true);

        $enrolments = $query
            ->with(['entity:id,slug,title,meta'])
            ->select(['id', 'entity_type', 'entity_id', 'progress_percent'])
            ->orderByDesc('last_log_date')
            ->limit(2)
            ->get();
        $enrolmentsCount = $query->count();

        return WebResponse::view(
            'modules.dashboard.widgets.lms-user-course',
            compact('enrolments', 'enrolmentsCount')
        );
    }
}
