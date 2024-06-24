<?php

namespace App\Core\BI\View\Widgets;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\Support\Entities\Topic;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class UserInsight extends Component
{
    public function render()
    {
        /** @var User $user */
        $user = Auth::user();
        $data = [
            'coursesCount' => Enrollment::query()
                ->where('user_id', '=', $user->id)
                ->count(),
            'topicsCount' => Topic::query()
                ->where('creator_id', '=', $user->id)
                ->count(),
            'commentsCount' => Comment::query()
                ->where('author_id', '=', $user->id)
                ->count(),
            'companionshipDaysCount' => now()->diffInDays($user->created_at),
        ];

        return WebResponse::view(
            'modules.dashboard.widgets.user-insight',
                $data
        );
    }
}
