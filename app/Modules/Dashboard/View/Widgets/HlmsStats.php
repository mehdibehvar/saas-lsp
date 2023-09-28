<?php

namespace App\Modules\Dashboard\View\Widgets;

use App\Core\Announcement\Entities\Announcement;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\Component;

class HlmsStats extends Component
{
    public function render()
    {
        /* @var User $user */
        $user = UserService::user();
        $courses = $user->hlmsCourses();
        $courses->load('modules');

        $announcements = Announcement::query()
            ->whereDate('starts_at', '<=', now())
            ->whereDate('expires_at', '>', now())
            ->where(function (Builder $query) use ($user) {
                $query->whereNull('just_for_users')
                    ->orWhereJsonContains('just_for_users', "$user->id");
            })
            ->where(function (Builder $query) use ($user) {
                $query->whereNull('just_for_positions')
                    ->orWhereJsonContains('just_for_positions', $user->position?->name_en);
            })
            ->get();

        return WebResponse::view(
            'modules.dashboard.widgets.hlms-stats',
            compact('courses', 'user', 'announcements')
        );
    }
}
